<?php

Class ChecksheetModel extends CI_Model
{
    protected $table_checksheets = 'checksheets';
    protected $table_checksheet_department_locations="checksheet_department_locations";
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_questions = "questions";
    protected $table_question_answer_options = "question_answer_options";
    protected $table_user_department_locations = "user_department_locations";
    
    public function CheckSheetList_04122020($company_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->db->select('check.*,st.site_name,pt.plant_name');
        $this->db->from($this->table_checksheets." check");
        $this->db->join("plants pt", 'check.plant_id = pt.plant_id');
        $this->db->join("sites st", 'pt.site_id = st.site_id');

        if($user_role == 4){
            $this->db->where("pt.site_id",$SITE_ID);
        }else if($user_role == 5){
            $this->db->where("check.plant_id",$PLANT_ID);
        }else if($user_role == 6){
            $this->db->where("check.checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE department_id IN (SELECT department_id FROM user_department_locations where user_id = '".$user_id."'))");
        }else{
            $this->db->where("st.company_id",$company_id);
        }

        $this->db->where("check.module_id",$module_id);
        $this->db->where("check.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("check.checksheet_id");

        $res = $this->db->get($this->table_checksheets);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function CheckSheetList($company_id){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->db->select('*');
        $this->db->where("company_id",$company_id);
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_checksheets);
        if ($res->num_rows() > 0){
            return $res->result();
        }else
        {
            return false;
        }
    }

    public function CheckSheetListApi_06122020($array_arg)
    {
        if(isset($array_arg['location_id']) && $array_arg['location_id'] != ''){
            $res = $this->db->query("SELECT * from $this->table_checksheets where checksheet_id IN (SELECT checksheet_id from $this->table_checksheet_department_locations where location_id = ".$array_arg['location_id'].") AND deleted_at ='0000-00-00 00:00:00' AND checksheet_status = 0 AND module_id = ".$array_arg['module_id']." AND (selected_user_id IS NULL OR FIND_IN_SET('".$array_arg['user_id']."', selected_user_id) )");
        }else{
            $res = $this->db->query("SELECT * from $this->table_checksheets where checksheet_id IN (SELECT checksheet_id from $this->table_checksheet_department_locations where department_id IN (SELECT department_id from $this->table_user_department_locations where user_id = '".$array_arg['user_id']."')) AND deleted_at = '0000-00-00 00:00:00' AND checksheet_status = 0 AND module_id = ".$array_arg['module_id']." AND (selected_user_id IS NULL OR FIND_IN_SET('".$array_arg['user_id']."', selected_user_id) )");
        }
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function CheckSheetListApi($array_arg)
    {
		#comitt by ankit
        #$res = $this->db->query("SELECT * from $this->table_checksheets where company_id = '".$array_arg['company_id']."' AND deleted_at = '0000-00-00 00:00:00' AND checksheet_status = 0 AND module_id = ".$array_arg['module_id']." AND (selected_user_id IS NULL OR selected_user_id = '' OR FIND_IN_SET('".$array_arg['user_id']."', selected_user_id) )");
		
		$res = $this->db->query("SELECT `checksheet_id`, `checksheet_name`, `checksheet_qr_code`, `user_id`, `company_id`, `plant_id`, `module_id`, `device_id`, `subresource_id`, `selected_user_id`, `created_at`, `updated_at`, `deleted_at`, `checksheet_status`, `is_section_wise_audit`, `is_signature`, `is_allow_update_audit`, `is_allow_new_audit`, `flowdata`, `checksheet_workflow_users`, `checksheet_monitor_users`, `is_checksheet_flow`, `workflow_thumb`, `checksheet_approvers`, coalesce(checksheet_type,1) as checksheet_type, `control_number` from $this->table_checksheets where company_id = '".$array_arg['company_id']."' AND deleted_at = '0000-00-00 00:00:00' AND checksheet_status = 0 AND module_id = ".$array_arg['module_id']." AND (selected_user_id IS NULL OR selected_user_id = '' OR FIND_IN_SET('".$array_arg['user_id']."', selected_user_id) ) AND is_checksheet_only_access_qrcode = 0");
        //echo $this->db->last_query(); die;
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
    
    public function CheckSheetListApiWithoutDepartLocation($plant_id)
    {
        $res = $this->db->query("SELECT * from $this->table_checksheets where plant_id = ".$plant_id." AND deleted_at ='0000-00-00 00:00:00' AND module_id = 5 AND checksheet_status = 0");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getSelectedDepartmentLocation($checksheet_id)
    {
        $res = $this->db->query("SELECT group_concat(department_id) as department_id, group_concat(location_id) as location_id FROM $this->table_checksheet_department_locations where checksheet_id = '".$checksheet_id."' AND deleted_at ='0000-00-00 00:00:00'");

        if($res->num_rows() > 0)
        {
            return $res->result()[0];
        }
        else
        {
            return false;
        }
    }

    public function getChecksheetSelectedDepartmentName($checksheet_id)
    {
        $res = $this->db->query("SELECT group_concat(department_name) as department_name FROM departments WHERE department_id IN (SELECT department_id FROM $this->table_checksheet_department_locations where checksheet_id = '".$checksheet_id."' AND deleted_at ='0000-00-00 00:00:00')");

        if($res->num_rows() > 0)
        {
            return $res->result()[0]->department_name;
        }
        else
        {
            return false;
        }
    }
    public function getChecksheetSelectedLocationName($checksheet_id)
    {
        $res = $this->db->query("SELECT group_concat(location_name) as location_name FROM locations WHERE location_id IN (SELECT location_id FROM $this->table_checksheet_department_locations where checksheet_id = '".$checksheet_id."' AND deleted_at ='0000-00-00 00:00:00')");
        
        if($res->num_rows() > 0)
        {
            return $res->result()[0]->location_name;
        }
        else
        {
            return false;
        }
    }

    public function getChecksheetApporverList($checksheet_id=null)
    {   
        $res = $this->db->query("SELECT group_concat(approver_id) as approver_id FROM $this->table_checksheet_approvers where checksheet_id = '".$checksheet_id."' AND deleted_at ='0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            return $res->result()[0];
        }
        else
        {
            return false;
        }
    }

    public function getChecksheetApporverName($checksheet_id=null)
    {   
        $res = $this->db->query("SELECT approver_id FROM $this->table_checksheet_approvers where checksheet_id = '".$checksheet_id."' AND deleted_at ='0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            $result = $res->result();

            $data = array();

            foreach ($result as $key => $value) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->approver_id);
                if($user_data !=''){
                    $data[] = $user_data->firstname." ".$user_data->lastname;
                }
            }

            return $data !='' ? implode(',',$data) : "";

            //return $res->result()[0]->approver_name;
        }
        else
        {
            return false;
        }
    }

    public function checksheetListDropdown(){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $company_id = $this->session->userdata('company_data')['company_id'];   
        $this->db->where("company_id",$company_id);
        $this->db->where("checksheet_status",0);
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_checksheets);
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        } 
    }

    public function checksheetDepartmentLocation($checksheet_id)
    {
        $this->db->where("checksheet_id",$checksheet_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_checksheet_department_locations);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }   
    }

    public function getChecksheetQuestionList($checksheet_id)
    {
        $this->db->where("checksheet_id",$checksheet_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        } 
    }

    public function getQuestionOptions($question_id)
    {
        $this->db->where("question_id",$question_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_question_answer_options);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }    
    }

    public function getChecksheetApporverListforClone($checksheet_id)
    {
        $this->db->where("checksheet_id",$checksheet_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_checksheet_approvers);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        } 
    }

    public function generateQRCodeChecksheet($qrdata)
    { 
        $codeContents = json_encode($qrdata);
        $imagedir = QR_CODE_PATH."checksheets/".$qrdata['checksheet_id']."/";
        $array_cmd = array("pathInfo"=>$imagedir);
        $this->Sitefunction->createDirectoryMultiple($array_cmd);
        $image_name = "checksheetqrcode_".$qrdata['checksheet_id'].".png";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        return $image_name;
    }

   public function generateFormQRCode($qrdata)
    {  
        //$openUrl = $qrdata['nc_form_open_url']; 
        //$codeContents = json_encode($openUrl);
        $codeContents = $qrdata['nc_form_open_url']; 
        $imagedir = QR_CODE_PATH."openurlform/".$qrdata['fvf_main_form_id']."/"; 
        $array_cmd = array("pathInfo"=>$imagedir);
        $this->Sitefunction->createDirectoryMultiple($array_cmd);
        $image_name = "openurlformqrcode_".$qrdata['fvf_main_form_id'].".png"; 
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data); 
        return $image_name;
    }

    public function getChecksheetQrCodes($checksheet_id)
    {
        $path = site_url().QR_CODE_PATH."checksheets/".$checksheet_id."/";
        $this->db->select("dt.department_name,la.location_name,CONCAT('".$path."',cdl.checksheet_qrcode) as checksheet_qrcode");
        $this->db->from("checksheet_department_locations cdl");
        $this->db->join("departments dt","dt.department_id = cdl.department_id");
        $this->db->join("locations la","la.location_id = cdl.location_id");
        $this->db->where("cdl.checksheet_id",$checksheet_id);
        $this->db->where("cdl.checksheet_qrcode !=","");
        $this->db->group_by("cdl.checksheet_dep_loc_id");
        $res = $this->db->get($this->table_checksheet_department_locations);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }  

    }

    public function getChecksheetUserListFromLocation($location_id)
    {
        if($location_id !=''){
            $location_id = implode(',',$location_id);
            //$department_id = $department_id ? implode(',',$department_id) : "";

            if($location_id !=''){
                $data = array();

                $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id FROM users WHERE user_id IN (SELECT user_id FROM user_department_locations WHERE location_id IN (".$location_id.") ) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0 group by user_id ");
                if($res->num_rows() > 0){
                    $data['user_list'] = $res->result();
                }else{
                    $data['user_list'] = array();
                }
                
                return $data;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function getSelectedChecksheetUser($ids){

        
        
        $res = $this->db->query("SELECT group_concat(CONCAT(firstname,' ',lastname)) as name FROM users where user_id IN (".$ids.")");
        
        if($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        }
    }

    /* new changes*/
    public function getUserListChecksheet($array_arg)
    {
        $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type FROM users where company_id = '".$array_arg['company_id']."' AND (FIND_IN_SET('".$array_arg['module_id']."', user_modules) OR user_modules = '') AND (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getChecksheetResources($checksheet_id){
        $res = $this->db->query("SELECT group_concat(location_name) as name,group_concat(location_id) as id FROM locations WHERE location_id IN (SELECT location_id FROM $this->table_checksheet_department_locations where checksheet_id = '".$checksheet_id."' AND deleted_at ='0000-00-00 00:00:00' AND (compatibility_status = '1' || batch_compatible = '1'))");
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }
    public function GraphicalSheetList($company_id)
    {
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->db->select('c.*,f.module_flow_id');
        $this->db->from($this->table_checksheets.' c');
        $this->db->join('module_flow f','f.checksheet_id = c.checksheet_id');
        $this->db->where("c.company_id",$company_id);
        $this->db->where("c.module_id",$module_id);
        $this->db->where("c.deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else
        {
            return false;
        }
    }
    /* end*/

    //changed by bhavesh
    public function CheckSheetListFlow($company_id){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->db->select('*');
        $this->db->where("company_id",$company_id);
        $this->db->where("module_id",$module_id);
        $this->db->where("flowdata !=","");
        $this->db->where("flowy_new",0);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","DESC");
        $res = $this->db->get($this->table_checksheets);
        if ($res->num_rows() > 0){
            return $res->result();
        }else
        {
            return false;
        }
    }

    //changed by bhavesh
    public function CheckSheetListFlowNew($company_id){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->db->select('*');
        $this->db->where("company_id",$company_id);
        $this->db->where("module_id",$module_id);
        $this->db->where("flowdata !=","");
        $this->db->where("flowy_new",1);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","DESC");
        $res = $this->db->get($this->table_checksheets);
        if ($res->num_rows() > 0){
            return $res->result();
        }else
        {
            return false;
        }
    }

}

?>
