<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class GlobalTagsController extends CI_Controller {

    protected $table_users = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('GlobalTagsModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata("company_data")['company_id'];
    }

    public function gtags_resource_list()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $global_tag_id = $this->input->get("global_tag_id");

        if($global_tag_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("global_tags","global_tag_id",$global_tag_id);
            $plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$data['edit_data']->plant_id);
            $data['edit_data']->site_id = $plant_data ? $plant_data->site_id : "";
            $data['global_tag_id'] = $global_tag_id;
        }

        $array_arg = array("company_id"=>$this->company_id,"global_tag_type"=>"resource");
        $data['gtags_list'] = $this->GlobalTagsModel->getGlobalTagsList($array_arg);
        $data['tagtype_list'] = $this->CommonConnectionModel->getTableData("module_static");

        $this->load->view('settings/global_tags/global_resource_tags_list',$data);
    }

    public function gtags_resource_store()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $global_tag_name = $this->input->post("global_tag_name");
        $site_id = $this->input->post("site_id");
        $plant_id = $this->input->post("plant_id");
        $module_group_id = $this->input->post("module_group_id");
        $module_id = $this->input->post("module_id");
        $url = $_SERVER['HTTP_REFERER'];
        $id= $this->input->post("global_tag_id"); //update

        if(!$global_tag_name || !$module_id) {
            redirect($url);die();
        }

        $module_id = $module_id ? implode(',', $module_id) : "";
        $global_tag_type = "resource";
        $data_insert = array("global_tag_name"=>$global_tag_name,"module_id"=>$module_id,"status"=>0,"company_id"=>$this->company_id,"plant_id"=>$plant_id,"module_group_id"=>$module_group_id,"global_tag_type"=>$global_tag_type);
        
        $array_arg_check = array("table"=>"global_tags","fieldname"=>"global_tag_name","id"=>$global_tag_name,"fieldname2"=>"plant_id","id2"=>$plant_id,"fieldnotequal"=>"global_tag_id","fieldnotid"=>$id);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        if($already !='') {
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($url);die();
        }
        
        if(isset($id) && $id !='')
        {    
            $data_insert['updated_at'] = CURRENT_DATETIME;                    
            $data_insert_id = $this->Sitefunction->updateData("global_tags","global_tag_id",$id,$data_insert);
            $this->session->set_flashdata('success', 'Site Updated Successfully.'); 
            redirect("admin/global/resource/tag/list");
        }
        else
        {
            $data_insert['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("global_tags",$data_insert);
            $this->session->set_flashdata('success', 'Site Inserted Successfully.'); 
            redirect($url);
        }
    }

    public function gtagsResourceDelete($id)
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("global_tags","global_tag_id",$id,$deleteUp);
            #ActivityLog-start @Nilesh@05112026 Settings > Resource tag delete
            $logData = [
                "action" => "delete",
                "table_name" => "global_tags",
                "table_id" => $id,
                "log_type" => 'resource_tag_delete',
                "additional_data" => "Settings > Resource tag delete, global_tag_id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $this->session->set_flashdata('success', 'Site Deleted Successfully.'); 
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function gtags_question_list()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $global_tag_id = $this->input->get("global_tag_id");
        if($global_tag_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("global_tags","global_tag_id",$global_tag_id);
            $data['global_tag_id'] = $global_tag_id;
        }
        // @maulik@02092024 - show module list that are assigned admin purpose if user role is 7: IT Admin
        $user_role = $this->user_role;
        if($user_role == 7){
            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
            $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
            $arg = array("company_id"=>$this->company_id,'user_modules'=>$user_admin_modules);

            $module_list = $this->ModuleModel->module_list($arg);
            $data['module_list'] = $module_list;    
        } else {
            $data['module_list'] = $this->SitefunctionIot->get_data_by_id("modules","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        }
        // end@maulik
        $array_arg = array("company_id"=>$this->company_id,"global_tag_type_array"=>["question","checksheet","section"]); // @maulik@25092024 - ##sectionTags - add value section in global_tag_type_array
        $data['gtags_list'] = $this->GlobalTagsModel->getGlobalTagsList($array_arg);
        $data['tagtype_list'] = $this->CommonConnectionModel->getTableData("module_static");

        $this->load->view('settings/global_tags/global_question_tags_list',$data);
    }

    public function gtags_question_store()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        // echo '<pre>';print_r($_REQUEST);exit;
        $global_tag_name = $this->input->post("global_tag_name");
        $global_tag_module_type = $this->input->post("global_tag_module_type");
        $global_tag_type = $this->input->post("global_tag_type");
        $module_id = $this->input->post("module_id");
        $url = $_SERVER['HTTP_REFERER'];
        $id= $this->input->post("global_tag_id"); //update

        if(!$global_tag_name)
        {
            redirect($url);die();   
        }
        $module_id = implode(',', $module_id); //@pravesh @10062024 - Multiple module upload
        if(!empty($module_id)){
            $module_data = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
            $global_tag_module_type = !empty($module_data) ? $module_data->module_type : "";
        }else{
            $global_tag_module_type = $global_tag_module_type ? implode(',', $global_tag_module_type) : "";
        }
        
        $global_tag_type = $global_tag_type ?? "question";

        $data_insert = array("global_tag_name"=>$global_tag_name,"global_tag_module_type"=>$global_tag_module_type,"status"=>0,"company_id"=>$this->company_id,"global_tag_type"=>$global_tag_type);
        if(!empty($module_id)){
            $data_insert['module_id'] = $module_id;
        }
        $array_arg_check = array("table"=>"global_tags","fieldname"=>"global_tag_name","id"=>$global_tag_name,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldname3"=>"global_tag_type","id3"=>$global_tag_type,"fieldnotequal"=>"global_tag_id","fieldnotid"=>$id);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        
        if($already !='')
        {
            $this->session->set_flashdata('error', 'Tag Name is already exist.');
            redirect($url);die();
        }
        if(isset($id) && $id !='')
        {    
            $data_insert['updated_at'] = CURRENT_DATETIME;                    
            $data_insert_id = $this->Sitefunction->updateData("global_tags","global_tag_id",$id,$data_insert);
            $this->session->set_flashdata('success', 'Tag Updated Successfully.'); 
            redirect("admin/global/question/tag/list");
        }
        else
        {
            $data_insert['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("global_tags",$data_insert);
            $this->session->set_flashdata('success', 'Tag Inserted Successfully.'); 
            redirect($url);
        }
    }

    public function gtagsQuestionDelete($id)
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("global_tags","global_tag_id",$id,$deleteUp);
            #ActivityLog-start @Nilesh@05112026 Settings > Question tag delete
            $logData = [
                "action" => "delete",
                "table_name" => "global_tags",
                "table_id" => $id,
                "log_type" => 'question_tag_delete',
                "additional_data" => "Settings > Question tag delete, global_tag_id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $this->session->set_flashdata('success', 'Tag Deleted Successfully.'); 
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function moduleGroupPlantWise()
    {
        $plant_id = $this->input->get("plant_id");
        if($plant_id)
        {
            $plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$plant_id);
            
            $data = $this->db->query("SELECT * FROM module_groups WHERE module_group_id IN ($plant_data->module_group_id)");
            $result = $data->result();
            echo json_encode($result);
        }
    }
    public function modulesGroupWise()
    {
        $module_group_id = $this->input->get("module_group_id");
        if($module_group_id)
        {
            
            $data = $this->db->query("SELECT * FROM modules WHERE module_group_id = '".$module_group_id."'");
            $result = $data->result();
            echo json_encode($result);
        }
    }
}

?>