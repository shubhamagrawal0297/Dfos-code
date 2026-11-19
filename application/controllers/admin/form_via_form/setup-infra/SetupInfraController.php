<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class SetupInfraController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialModel');
        $this->load->model('ImageUpload');

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
    }

    /* site infra */
    public function fvfMainInfraView($fvf_main_form_id)
    {
        
        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        /* end */

        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,fvf_main_lines,is_fvf_main_line,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_sku_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,is_fvf_main_sku,fvf_main_skus,is_sku_planning")[0] ?? "";
        $data['mainform_data'] = $mainform;
        $fvf_main_sites = explode(',', $data['mainform_data']->fvf_main_sites);
        
        //get all sites for dropdown
        $where = array("deleted_at" => "0000-00-00 00:00:00", "company_id"=>$this->company_id);
        // $data['site_list'] = $this->Sitefunction->getAllSites($where, $fvf_main_sites);
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
        
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['sku_list'] = $this->MaterialModel->getAssignedSKUDropdown($array_arg);
        /* get Added sites for list */
        $addedSites = [];
        $this->db->where_in("site_id",$fvf_main_sites);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$this->company_id);
        $res = $this->db->get("sites");
        if($res->num_rows() > 0){
            $addedSites = $res->result_array();
        }
        $data['allAddedSites'] = $addedSites;
        // echo '<pre>'; print_r($data); die;
        $this->load->view('form_via_form/setup-infra/site-infra',$data);
    }

    /* post site infra */
    public function siteInfraStore()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_sites = $this->input->post("fvf_main_sites");

        if(!$fvf_main_form_id || !$fvf_main_sites){
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);die();
        }

        $fvf_main_sites = is_array($fvf_main_sites) ? array_filter($fvf_main_sites) : [];

        $currentList = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_sites")[0] ?? "";
        array_push($fvf_main_sites, $currentList->fvf_main_sites);
        
        $update_check = array("fvf_main_sites"=>$fvf_main_sites ? implode(',', $fvf_main_sites) : "");
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_check);
        if($updated){
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);
    }//end

    /*
    Plant Infra
    */
    public function getAllPlantBySiteId($fvf_main_form_id, $site_ids)
    {
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,fvf_main_lines,is_fvf_main_line,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_sku_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,is_fvf_main_sku,fvf_main_skus,is_sku_planning")[0] ?? "";
        $data['mainform_data'] = $mainform;
        $fvf_main_plants = explode(',', $data['mainform_data']->fvf_main_plants);
        
        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        /* end */

        //get all plans according to siteid
        $data['result'] = [];
        if($site_ids) {
            $this->db->where(array("site_id"=>$site_ids, "deleted_at"=>"0000-00-00 00:00:00", "plant_status"=>0));
            $this->db->where_not_in('plant_id', $fvf_main_plants);
            $res = $this->db->get("plants");
            if($res->num_rows() > 0){
                $data['result'] = $res->result();
            }
        }
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        
        /* get Added sites for list */
        $allPlans = [];        
        if($data['mainform_data']->fvf_main_plants)
        {
            $this->db->where_in("plant_id",$fvf_main_plants);
            $this->db->where("site_id",$site_ids);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $res = $this->db->get("plants");
            
            if($res->num_rows() > 0){
                $allPlans = $res->result_array();
            }
        }
        $data['allPlans'] = $allPlans;
        $siteQuery = $this->db->select('site_name')->where('site_id', $site_ids)->get('sites')->row();
        if(!empty($siteQuery)){
            $data['site_name'] = $siteQuery->site_name;
        }
        $this->load->view('form_via_form/setup-infra/plant-infra',$data);
    }

    public function storePlantInfra()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_plants = $this->input->post("fvf_main_plants");

        if(!$fvf_main_form_id || !$fvf_main_plants){
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);die();
        }

        $currentList = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_plants")[0] ?? "";
        array_push($fvf_main_plants, $currentList->fvf_main_plants);
        
        $fvf_main_plants = is_array($fvf_main_plants) ? array_filter($fvf_main_plants) : [];
        $update_check = array(
            "fvf_main_plants"=>$fvf_main_plants ? implode(',', $fvf_main_plants) : "",
        );
        
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_check);
        if($updated){
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);
    }
    //End plant section

    
    /*
    Area Infra
    */
    public function getAllAreaByPlantId($fvf_main_form_id, $plant_ids)
    {
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,fvf_main_lines,is_fvf_main_line,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_sku_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,is_fvf_main_sku,fvf_main_skus,is_sku_planning")[0] ?? "";
        $data['mainform_data'] = $mainform;
        $fvf_main_areas = explode(',', $data['mainform_data']->fvf_main_areas);
    
        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        /* end */
        
        $data['result'] = [];
        if($plant_ids)
        {
            // $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
            // if($module_id){
            //     $this->db->where("FIND_IN_SET('".$module_id."',area_modules) !=", 0);
            // }
            
            //get areas of plant for dropdown-box
            $this->db->where("plant_id",$plant_ids);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            // $this->db->where("status",0);
            $this->db->where_not_in('department_id', $fvf_main_areas);
            $res = $this->db->get("departments");
            if($res->num_rows() > 0){
                $data['result'] = $res->result();
            }
        }
        // echo $this->db->last_query(); die;
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        
        /* Aet all added Areas to show in table list */
        $resultData = [];        
        if($data['mainform_data']->fvf_main_areas)
        {
            $this->db->where_in("department_id",$fvf_main_areas);
            $this->db->where("plant_id",$plant_ids);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $res = $this->db->get("departments");
            if($res->num_rows() > 0){
                $resultData = $res->result_array();
            }
        }
        $data['allData'] = $resultData;

        $sql = $this->db->select("site_id,plant_name")->from("plants")->where("plant_id",$plant_ids)->get();
       
        if($sql->num_rows() > 0){
            $getSiteId = $sql->row();
            $data['site_id'] = $getSiteId->site_id;
            $data['plant_name'] = $getSiteId->plant_name;
        }
        $this->load->view('form_via_form/setup-infra/area-infra',$data);
    }
    
    public function storeAreaInfra()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_areas = $this->input->post("fvf_main_areas");

        if(!$fvf_main_form_id || !$fvf_main_areas){
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);die();
        }

        // $checksheet_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"is_min_max_avg")[0] ?? "";
        $currentList = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_areas")[0] ?? "";
        $currentListArray = explode(',', $currentList->fvf_main_areas);
        array_push($fvf_main_areas, $currentList->fvf_main_areas);

        $fvf_main_areas = is_array($fvf_main_areas) ? array_filter($fvf_main_areas) : [];
        $update_check = array(
            "fvf_main_areas"=>$fvf_main_areas ? implode(',', $fvf_main_areas) : "",
        );
        
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_check);
        if($updated){
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);
    }//End Area section

    /*
    Line Infra
    */
    public function getAllLinesByAreaId($fvf_main_form_id, $area_ids)
    {
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,fvf_main_lines,is_fvf_main_line,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_sku_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,is_fvf_main_sku,fvf_main_skus,is_sku_planning")[0] ?? "";
        $data['mainform_data'] = $mainform;
        $fvf_main_lines = explode(',', $data['mainform_data']->fvf_main_lines);
        
        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        /* end */
       
        $data['result'] = [];
        if($area_ids)
        {
            //get lines of area for dropdown-box
            $this->db->where("department_id",$area_ids);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("status",0);
            $this->db->where_not_in("line_id", $fvf_main_lines);
            $res = $this->db->get("lines");
            if($res->num_rows() > 0){
                $data['result'] = $res->result();
            }
        }
        
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        
        /* Aet all added Lines to show in table list */
        $resultData = [];        
        if($data['mainform_data']->fvf_main_lines)
        {
            $this->db->where_in("line_id",$fvf_main_lines);
            $this->db->where("department_id",$area_ids);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $res = $this->db->get("lines");
            if($res->num_rows() > 0){
                $resultData = $res->result_array();
            }
        }
        $data['allData'] = $resultData;
        $sql = $this->db->select("plant_id,department_name")->from("departments")->where("department_id",$area_ids)->get();
       
        if($sql->num_rows() > 0){
            $getSiteId = $sql->row();
            $data['plant_id'] = $getSiteId->plant_id;
            $data['area_name'] = $getSiteId->department_name;
        }
        
        // echo '<pre>'; print_r($data['allData']); die;
        $this->load->view('form_via_form/setup-infra/line-infra',$data);
    }
    
    public function storeLineInfra()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_lines = $this->input->post("fvf_main_lines");
              
        if(!$fvf_main_form_id || !$fvf_main_lines) {
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);die();
        }
        
        $currentList = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_lines")[0] ?? "";
        $currentListArray = explode(',', $currentList->fvf_main_lines);
        array_push($fvf_main_lines, $currentList->fvf_main_lines);
        
        $fvf_main_lines = is_array($fvf_main_lines) ? array_filter($fvf_main_lines) : [];
        $update_check = array(
            "fvf_main_lines"=>$fvf_main_lines ? implode(',', $fvf_main_lines) : "",
        );
        
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_check);
        if($updated){
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);
    }//End Line section

    /*
    Resource Infra
    */
    public function storeResourceInfra()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");//Its main form-id
        $fvf_main_resources = $this->input->post("fvf_main_resources");//selected resources
        $fvf_main_lines = $this->input->post("fvf_main_lines");//we'll get line when resource comes from line
        $fvf_main_areas = $this->input->post("fvf_main_areas");//we'll get line when resource comes from area
              
        if(!$fvf_main_form_id || !$fvf_main_resources) {
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);die();
        }
        
        $currentList = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_resources")[0] ?? "";
        $currentListArray = explode(',', $currentList->fvf_main_resources);
        array_push($fvf_main_resources, $currentList->fvf_main_resources);
        
        $fvf_main_resources = is_array($fvf_main_resources) ? array_filter($fvf_main_resources) : [];
        
        $post_data['fvf_main_resources'] = $fvf_main_resources ? implode(',', $fvf_main_resources) : "";
        if(!empty($fvf_main_areas)){
            $post_data['fvf_main_areas'] = $fvf_main_areas;
        }
        if(!empty($fvf_main_lines)){
            $post_data['fvf_main_lines'] = $fvf_main_lines;
        }
        
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$post_data);
        if($updated){
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);
    }

    /* Get Area wise resources */
    public function getAllResourcesByAreaId($fvf_main_form_id, $department_id)
    {
        if($department_id)
        {
            $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,fvf_main_lines,is_fvf_main_line,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_sku_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,is_fvf_main_sku,fvf_main_skus,is_sku_planning")[0] ?? "";
            $data['mainform_data'] = $mainform;
            $fvf_main_resources = explode(',', $data['mainform_data']->fvf_main_resources);
            
            /* dynamic label */
            $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
            /* end */
        
            $data['result'] = [];
            $is_report = 1;
            
            //get area wise resource for dropdown-box
            // $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
            // if($module_id){
            //     $this->db->where("location_id IN (SELECT location_id FROM machine_maps WHERE module_id = '".$module_id."')");
            // }

            // $this->db->select("location_id,location_name");
            // if($is_report){
            //     $this->db->where("(department_id IN ($department_id))");
            // }else{
            //     $this->db->where("(department_id IN ($department_id) OR department_id = 0)");
            // }
            // $this->db->where("deleted_at","0000-00-00 00:00:00");
            // $this->db->where("location_status",1);
            // $this->db->where_not_in("location_id",$fvf_main_resources);
            // $res = $this->db->get("locations");

            // commented by maulik@07-11-2024
            // $this->db->select('l.location_id,l.location_name');
            // $this->db->join('locations l','l.location_id = mm.location_id');
            // $this->db->where(array('mm.area_id'=>$department_id,'mm.line_id'=>0,'l.deleted_at' => '0000-00-00 00:00:00'));
            // $res = $this->db->group_by('mm.location_id')->get('machine_maps mm');                
            // if($res->num_rows() > 0){
            //     $data['result'] = $res->result();
            // }//end of dropdown-section

            //@maulik@07112024 - ##remove condition mm.line_id and add l.company_id in where clause
            $this->db->select('l.location_id,l.location_name');
            $this->db->join('locations l','l.location_id = mm.location_id');
            $this->db->where('mm.area_id', $department_id);
            $this->db->where('l.company_id', $this->company_id);
            $this->db->where('l.deleted_at', '0000-00-00 00:00:00');
            $res = $this->db->group_by('mm.location_id')->get('machine_maps mm');  
            if($res->num_rows() > 0){
                $data['result'] = $res->result();
            }
            // end

            /* Aet all added Resources to show in table list */
            $resultData = [];        
            if($data['mainform_data']->fvf_main_resources)
            {
                $this->db->select("locations.*, departments.department_name");
                $this->db->join('departments','locations.department_id = departments.department_id', 'left');
                $this->db->where_in("location_id",$fvf_main_resources);
                $this->db->where("locations.department_id",$department_id);
                $this->db->where("locations.deleted_at","0000-00-00 00:00:00");
                $this->db->where("location_status",1);
                $res = $this->db->get("locations");
                // echo $this->db->last_query();
                if($res->num_rows() > 0){
                    $resultData = $res->result_array();
                }
            }
            $data['allData'] = $resultData;
            $data['fvf_main_form_id'] = $fvf_main_form_id;
            $data['fvf_main_areas'] = $department_id;
            $data['fvf_main_lines'] = '';
            
            if(!empty($data['fvf_main_areas'])){
                $sql = $this->db->select("plant_id,department_name")->from("departments")->where("department_id",$data['fvf_main_areas'])->get();
                if($sql->num_rows() > 0){
                    $getResultId = $sql->row();
                    $data['backToUrl'] = "admin/formviaform/main/field/setup-infra-new-area/".$fvf_main_form_id."/".$getResultId->plant_id;
                    $data['source_name'] = $getResultId->department_name;
                }
            }
            $this->load->view('form_via_form/setup-infra/resource-infra',$data);
        }
    }

    /* Get Line wise resources */
    public function getAllResourcesByLineId($fvf_main_form_id, $line_ids)
    {
        if($line_ids)
        {
            $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,fvf_main_lines,is_fvf_main_line,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_sku_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,is_fvf_main_sku,fvf_main_skus,is_sku_planning")[0] ?? "";
            // echo $this->db->last_query(); die;
            $data['mainform_data'] = $mainform;
            $fvf_main_resources = explode(',', $data['mainform_data']->fvf_main_resources);

            /* dynamic label */
            $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
            /* end */
            
            $data['result'] = [];
            // $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
            // if($module_id){
            //     $this->db->where("location_id IN (SELECT location_id FROM machine_maps WHERE module_id = '".$module_id."')");
            // }
            // $this->db->select("location_id,location_name");
            // $is_report = 1;
            // if($is_report){
            //     $this->db->where("(line_id IN ($line_ids))");
            // }else{
            //     $this->db->where("(line_id IN ($line_ids) OR line_id = 0)");
            // }
            // $this->db->where("deleted_at","0000-00-00 00:00:00");
            // $this->db->where("location_status",1);
            // $this->db->where("line_id",$line_ids);
            // $this->db->where_not_in("location_id",$fvf_main_resources);
            // $res = $this->db->get("locations");

            $this->db->select('l.location_id,l.location_name');
            $this->db->join('locations l','l.location_id = mm.location_id');
            $res = $this->db->where('mm.line_id',$line_ids)->group_by('mm.location_id')->get('machine_maps mm');
           // echo $this->db->last_query(); die;
            if($res->num_rows() > 0){
                $data['result'] = $res->result();
            }//End of dropdown section

            /* Aet all added Resources to show in table list */
            $resultData = [];
            if($data['mainform_data']->fvf_main_resources)
            {
                $this->db->select("locations.*, lines.line_name, departments.department_name");
                $this->db->join('lines','locations.line_id = lines.line_id', 'left');
                $this->db->join('departments','lines.department_id = departments.department_id','left');
                $this->db->where_in("location_id",$fvf_main_resources);
                $this->db->where("locations.line_id",$line_ids);
                $this->db->where("locations.deleted_at","0000-00-00 00:00:00");
                $this->db->where("location_status",1);
                $res = $this->db->get("locations");
                // echo $this->db->last_query(); die;
                if($res->num_rows() > 0){
                    $resultData = $res->result_array();
                }
            }

            $data['allData'] = $resultData;
            $data['fvf_main_form_id'] = $fvf_main_form_id;
            $data['fvf_main_areas'] = '';
            $data['fvf_main_lines'] = $line_ids;
            if(!empty($data['fvf_main_lines'])){
                $sql = $this->db->select("department_id, line_name")->from("lines")->where("line_id",$data['fvf_main_lines'])->get();
                if($sql->num_rows() > 0){
                    $getResultId = $sql->row();
                    $data['backToUrl'] = "admin/formviaform/main/field/setup-infra-new-line/".$fvf_main_form_id."/".$getResultId->department_id;
                    $data['source_name'] = $getResultId->line_name;
                }
            }
            $this->load->view('form_via_form/setup-infra/resource-infra',$data);
        }
    }
    
    public function addResourceQuestion()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_resource_question = $this->input->post("fvf_main_resource_question");
        
        if(!$fvf_main_form_id){
            $this->session->set_flashdata('error', 'Please fill resource question field.');
            redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);die();
        }
        
        $update_data = array("fvf_main_resource_question"=>$fvf_main_resource_question ? $fvf_main_resource_question : "");
        
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_data);
        if($updated){
            $response = array('success'=>true, 'message' => 'Resource added Successfully.');
        }else{
            $response = array('success'=>false, 'message' => 'Something went wrong.');
        }
        echo json_encode($response);
    }
    //End Resource section



     /*
    Sub-Resource Infra
    */
    public function getAllSubResourcesByResourceId($fvf_main_form_id, $resource_ids)
    {
        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        /* end */
        $data['result'] = [];
        if($resource_ids)
        {
            $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,fvf_main_lines,is_fvf_main_line,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_sku_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,is_fvf_main_sku,fvf_main_skus,is_sku_planning")[0] ?? "";
            $data['mainform_data'] = $mainform;            
            $fvf_main_subresources = explode(',', $data['mainform_data']->fvf_main_subresources);
            
            $this->db->select("subresource_id,subresource_name");
            $this->db->where("resource_id", $resource_ids);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where_not_in("subresource_id", $fvf_main_subresources);
            $sqlRes = $this->db->get("subresources");
            if($sqlRes->num_rows() > 0){
                $data['result'] = $sqlRes->result();
            }
            
        }
        
        /* Aet all added Lines to show in table list */
        $resultData = [];        
        if($data['mainform_data']->fvf_main_subresources)
        {
            $this->db->select("subresources.*,locations.location_name");
            $this->db->join('locations','subresources.resource_id = locations.location_id', 'left');
            $this->db->where_in("subresource_id", $fvf_main_subresources);
            $this->db->where("subresources.resource_id", $resource_ids);
            $this->db->where("subresources.deleted_at","0000-00-00 00:00:00");
            $sqlRes = $this->db->get("subresources");            
            if($sqlRes->num_rows() > 0){
                $resultData = $sqlRes->result_array();
            }
        }
        $data['allData'] = $resultData;
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_main_resources'] = $fvf_main_resources;
        $type = $this->input->get('type');
        /* for back button functionality */
        if($type == 'L1'){
            //when resource comes from Lines
            $select = 'line_id';
            $backUrl = "admin/formviaform/main/field/setup-infra-new-line-resource/".$fvf_main_form_id;
        }
        if($type == 'A1'){
            //when resource comes from Area
            $select = 'department_id';            
            $backUrl = "admin/formviaform/main/field/setup-infra-new-area-resource/".$fvf_main_form_id;
        }
        $sql = $this->db->select("location_name, $select As backId")->from("locations")->where("location_id",$resource_ids)->get();
        if($sql->num_rows() > 0){
            $getResultId = $sql->row();
            $data['location_name'] = $getResultId->location_name;            
            $data['backToUrl'] = $backUrl."/".$getResultId->backId;// Back to resource with this backId(area_id or line_id)
        }

        $this->load->view('form_via_form/setup-infra/subresource-infra',$data);
    }
    
    public function storeSubResourceInfra()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");//Its main form-id
        $fvf_main_resources = $this->input->post("fvf_main_resources");//selected resources
        $fvf_main_subresources = $this->input->post("fvf_main_subresources");
              
        if(!$fvf_main_form_id || !$fvf_main_subresources) {
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);die();
        }
        
        $currentList = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_subresources,fvf_main_resources")[0] ?? "";
        
        $currentListArray = explode(',', $currentList->fvf_main_subresources);
        array_push($fvf_main_subresources, $currentList->fvf_main_subresources);
        
        $fvf_main_subresources = is_array($fvf_main_subresources) ? array_filter($fvf_main_subresources) : [];
        
        $post_data = [
            'fvf_main_subresources' => $fvf_main_subresources ? implode(',', $fvf_main_subresources) : "",
            // 'fvf_main_resources' => $fvf_main_resources
        ];
        
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$post_data);
        if($updated){
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);
    }//End Sub-Resource

    public function addSubResourceQuestion()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_subresource_question = $this->input->post("fvf_main_subresource_question");
        
        if(!$fvf_main_form_id){
            $this->session->set_flashdata('error', 'Please fill sub-resource question field.');
            redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);die();
        }
        $update_data = array("fvf_main_subresource_question"=>$fvf_main_subresource_question ? $fvf_main_subresource_question : "");
        
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_data);
        if($updated){
            $response = array('success'=>true, 'message' => 'Sub resource added Successfully.');
        }else{
            $response = array('success'=>false, 'message' => 'Something went wrong.');
        }
        echo json_encode($response);
    }//End of add sub-resource question

    public function enableSetupInfra()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $field_name = $this->input->post("field_name");
        $field_value = $this->input->post("field_value");        
        $post_data = array( $field_name => $field_value);
        
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$post_data);
        if($updated){
            $response = array('success'=>true);
        }else{
            $response = array('success'=>false);
        }
        echo json_encode($response);
    }

    public function deleteSetupInfra($id){
        $field = $this->input->post("fvf_main_field");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        $currentList = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),$field." AS field")[0] ?? "";
       
        $currentListArray = explode(',', $currentList->field);
        $indexToRemove = array_search($id, $currentListArray);
        if ($indexToRemove !== false) {
            unset($currentListArray[$indexToRemove]);
        }
        // Convert the array back to a comma-separated string
        $newList = implode(',', $currentListArray);
        $update_data = array( $field => $newList );

        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_data);
        if($updated){
            $response = array('success'=>true);
        }else{
            $response = array('success'=>false);
        }
        echo json_encode($response);
    }

    // #infraproxyandsku @maulik12072024 - store proxy date and sku
    public function infraDetailStore(){
        // echo '<pre>';print_r($_REQUEST); echo '</pre>';exit;
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $is_fvf_main_proxydate = $this->input->post("is_fvf_main_proxydate") ?? NULL;
        $is_enable_proxy = $this->input->post("is_enable_proxy");
        $fvf_main_proxydate_question = $this->input->post("fvf_main_proxydate_question");
        $is_fvf_main_sku = $this->input->post("is_fvf_main_sku");
        $fvf_main_skus = $this->input->post("fvf_main_skus");
        $fvf_main_sku_question = $this->input->post("fvf_main_sku_question");
        $is_sku_planning = $this->input->post('is_sku_planning');

        // Check if fvf_main_proxydate_question is empty and set it to NULL
        if (empty($fvf_main_proxydate_question)) {
            $fvf_main_proxydate_question = NULL;
        }

        $update_check = array(
            "is_fvf_main_proxydate" => ($is_fvf_main_proxydate == 1) ? $is_enable_proxy : 0, //@maulik@10072024
            "fvf_main_proxydate_question"=>$fvf_main_proxydate_question,
            "is_fvf_main_sku"=>$is_fvf_main_sku ? 1 : 0,
            "fvf_main_skus"=>$fvf_main_skus ? implode(',', $fvf_main_skus) : "",
            "fvf_main_sku_question"=>$fvf_main_sku_question ? $fvf_main_sku_question : "",
            "is_sku_planning"=>$is_sku_planning ? 1 : 0
        );
        // echo '<pre>';print_r($update_check); echo '</pre>';exit;
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_check);
        if($updated){
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);
    }
}