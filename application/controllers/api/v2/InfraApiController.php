<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class InfraApiController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $techfiles = array();
    }
    /* Get sku list mapped with form in infra setup
    *   Created By: Vipin
    *   Created At: 26June2023
    */
    public function skuList_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");

        if(!$user_id || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
            //@28022025 uditprajapati dont show disable skus
        // $query = "SELECT 
        //     material_types.materialtype_id AS sku_id, 
        //     material_types.material_type AS sku_name, 
        //     COALESCE(NULLIF(material_types.min_weight, ''), 0) AS min, 
        //     COALESCE(NULLIF(material_types.max_weight, ''), 0) AS max 
        //         FROM material_types 
        //         INNER JOIN materials_description 
        //     ON material_types.materialtype_id = materials_description.materialtype_id 
        // WHERE material_types.deleted_at = '0000-00-00 00:00:00' 
        //     AND materials_description.material_status = 0
        //     AND material_types.company_id = '".$decodedToken->company_id."' 
        //     AND FIND_IN_SET(material_types.materialtype_id, 
        //         (SELECT fvf_main_skus FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$id."'))";
        // $query1 = $this->db->query($query);

        //@kiran@14052024 - SKU selection issue in audit submission infra
        $this->db->select('*, materialtype_id AS sku_id, material_type AS sku_name, COALESCE(NULLIF(material_types.min_weight, ""), 0) AS min, COALESCE(NULLIF(material_types.max_weight, ""), 0) AS max');
        $this->db->from('material_types');
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->where('company_id', $decodedToken->company_id);
        $this->db->where("FIND_IN_SET(materialtype_id, (SELECT fvf_main_skus FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$id."')) >", 0, false);
        $query1 = $this->db->get();
        //end@kiran
        
        $sku_list = $query1->result();

        if(count($sku_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "SKU listed.";
        $techfiles = $sku_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function siteList_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");
        $type = $this->input->get("type");
        $schedule_id = $this->input->get("schedule_id");
        $is_open_url = $this->input->get("is_open_url");

        if(!$user_id || !$type || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
       

        $query  = "SELECT * FROM sites WHERE deleted_at = '0000-00-00 00:00:00' AND site_status = 0 AND company_id = '".$decodedToken->company_id."'";
        if($type == "audit"){
            $query .= " AND FIND_IN_SET(site_id,(SELECT checksheet_sites FROM checksheets WHERE checksheet_id = '".$id."'))";
        }
        if($type == "form_via_form_mainform"){

            if($schedule_id){
                $schedule_data = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$schedule_id),"site_id")[0] ?? "";
                if($schedule_data->site_id):
                    $query .=" AND site_id = ".$schedule_data->site_id."";
                endif;
            }

            $query .= " AND FIND_IN_SET(site_id,(SELECT fvf_main_sites FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$id."'))";
        }

        if(!$is_open_url):
            $query .= " AND site_id IN (SELECT site_id FROM user_plants WHERE user_id = '".$user_id."')";
        endif;
        if($type == "form_via_form_subform"){
            $query .= " AND FIND_IN_SET(site_id,(SELECT fvf_sub_sites FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '".$id."'))";
        }
        $query = $this->db->query($query);
        $site_list = $query->result();

        if(count($site_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Site listed.";
        $techfiles = $site_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function plantList_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");
        $site_id = $this->input->get("site_id");
        $type = $this->input->get("type");
        $schedule_id = $this->input->get("schedule_id");
        $is_open_url = $this->input->get("is_open_url");

        if(!$user_id || !$type || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $query  = "SELECT * FROM plants WHERE deleted_at = '0000-00-00 00:00:00' AND plant_status = 0";
        if($site_id){
            $query .=" AND site_id = '".$site_id."'";
        }
        if($type == "audit"){
            $query .= " AND FIND_IN_SET(plant_id,(SELECT checksheet_plants FROM checksheets WHERE checksheet_id = '".$id."'))";
        }
        if($type == "form_via_form_mainform"){

            if($schedule_id){
                $schedule_data = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$schedule_id),"plant_id")[0] ?? "";
                if($schedule_data->plant_id):
                    $query .=" AND plant_id = ".$schedule_data->plant_id."";
                endif;
            }
            
            $query .= " AND FIND_IN_SET(plant_id,(SELECT fvf_main_plants FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$id."'))";
        }
        if(!$is_open_url):
            $query .= " AND plant_id IN (SELECT plant_id FROM user_plants WHERE user_id = '".$user_id."')";
        endif;
        if($type == "form_via_form_subform"){
            $query .= " AND FIND_IN_SET(plant_id,(SELECT fvf_sub_plants FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '".$id."'))";
        }
        $query = $this->db->query($query);
        $site_list = $query->result();

        if(count($site_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Site listed.";
        $techfiles = $site_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function areaList_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");
        $plant_id = $this->input->get("plant_id");
        $type = $this->input->get("type");
        $schedule_id = $this->input->get("schedule_id");
        $is_open_url = $this->input->get("is_open_url");
        
        if(!$user_id || !$type || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $query  = "SELECT * FROM departments WHERE deleted_at = '0000-00-00 00:00:00' AND status = 0";
        if($plant_id){
            $query .=" AND plant_id = '".$plant_id."'";
        }
        if($type == "audit"){
            $query .= " AND FIND_IN_SET(department_id,(SELECT checksheet_areas FROM checksheets WHERE checksheet_id = '".$id."'))";
        }
        if($type == "form_via_form_mainform"){
            $area_id = "";
            if($schedule_id){
                $schedule_data = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$schedule_id),"area_id");
                $area_id = $schedule_data ? $schedule_data[0]->area_id : "";
            }
            if($area_id){
                $query .=" AND department_id = '".$area_id."'";
            }else{
                $query .= " AND FIND_IN_SET(department_id,(SELECT fvf_main_areas FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$id."'))";
            }
            if(!$is_open_url):
                $query .= " AND department_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."')";
            endif;
        }
        if($type == "form_via_form_subform"){
            $query .= " AND FIND_IN_SET(department_id,(SELECT fvf_sub_areas FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '".$id."'))";
        }
        $query = $this->db->query($query);
        $area_list = $query->result();

        if(count($area_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "area listed.";
        $techfiles = $area_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    /*  Get line map with area/department for checksheet
    *   Created By: Vipin
    *   Created At: 08Aug2023
    */
    public function lineList_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");
        $area_id = $this->input->get("area_id");
        $type = $this->input->get("type");
        $schedule_id = $this->input->get("schedule_id");
        $is_open_url = $this->input->get("is_open_url");
        
        if(!$user_id || !$type || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $query  = "SELECT * FROM `lines` WHERE deleted_at = '0000-00-00 00:00:00' AND status = 0";
        if($area_id){
            $query .=" AND department_id = '".$area_id."'";
        }
        // if($type == "audit"){
        //     $query .= " AND FIND_IN_SET(department_id,(SELECT checksheet_areas FROM checksheets WHERE checksheet_id = '".$id."'))";
        // }
        if($type == "form_via_form_mainform"){
            $area_id = "";
            // if($schedule_id){
            //     $schedule_data = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$schedule_id),"area_id");
            //     $area_id = $schedule_data ? $schedule_data[0]->area_id : "";
            // }
            // if($area_id){
            //     $query .=" AND department_id = '".$area_id."'";
            // }else{
                $query .= " AND FIND_IN_SET(line_id,(SELECT fvf_main_lines FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$id."'))";
            // }

            if(!$is_open_url):
                $query .= " AND line_id IN (SELECT line_id FROM user_lines WHERE user_id = '".$user_id."')";
            endif;
        }
        // if($type == "form_via_form_subform"){
        //     $query .= " AND FIND_IN_SET(department_id,(SELECT fvf_sub_areas FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '".$id."'))";
        // }
        $query = $this->db->query($query);
        $area_list = $query->result();

        if(count($area_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "area listed.";
        $techfiles = $area_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function resourceList_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");
        $area_id = $this->input->get("area_id");
        $type = $this->input->get("type"); //form_via_form_mainform
        $schedule_id = $this->input->get("schedule_id");
        
        if(!$user_id || !$type || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $query  = "SELECT location_id as resource_id,location_name as resource_name FROM locations WHERE deleted_at = '0000-00-00 00:00:00' AND location_status = 1";

        // if($area_id){
        //     $resource_id = "";
        //     if($schedule_id){
        //         $schedule_data = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$schedule_id),"resource_id");
        //         $resource_id = $schedule_data ? $schedule_data[0]->resource_id : "";
        //     }
        //     if($resource_id){
        //         $query .=" AND (location_id = '".$resource_id."')";
        //     }else{
        //         $query .=" AND (department_id = '".$area_id."' OR department_id = 0)";
        //     }
        // }

        //@kiran@22082025 - Bug : QA Server : Resource selected in Schedule is not coming auto selected while auditing.
        $resource_id = "";
        if($schedule_id){
            $schedule_data = $this->Sitefunction->fetchDataSingleRow(
                "form_via_form_schedules",
                array("fvf_schedule_id"=>$schedule_id),
                "resource_id"
            );
            $resource_id = $schedule_data ? $schedule_data->resource_id : "";
        }
        if($resource_id){
            // If resource is set → filter by location_id
            $query .=" AND (location_id = '".$resource_id."')";
        } elseif($area_id){
            // Else if no resource, but area is set → filter by department_id
            $query .=" AND (department_id = '".$area_id."' OR department_id = 0)";
        }
        //end@kiran

        if($type == "form_via_form_mainform"){
            $query .= " AND FIND_IN_SET(location_id,(SELECT fvf_main_resources FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$id."'))";
        }

        $query = $this->db->query($query);

        $resource_list = $query->result();

        if(count($resource_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Resource listed.";
        $techfiles = $resource_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    /*  Get resource map with line for checksheet
    *   Created By: Vipin
    *   Created At: 08Aug2023
    */
    public function resourceLineList_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");
        $line_id = $this->input->get("line_id");
        $type = $this->input->get("type"); //form_via_form_mainform
        $schedule_id = $this->input->get("schedule_id");
        
        if(!$user_id || !$type || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $query  = "SELECT location_id as resource_id,location_name as resource_name FROM locations WHERE deleted_at = '0000-00-00 00:00:00' AND location_status = 1";

        if($line_id){
            //add condition of schedule_id #vipin@02Feb2024
            $resource_id = "";
            if($schedule_id){
                $schedule_data = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$schedule_id),"resource_id");
                $resource_id = $schedule_data ? $schedule_data[0]->resource_id : "";
            }
            if($resource_id){
                $query .=" AND (location_id = '".$resource_id."')";
            }else{
                $query .=" AND (line_id = '".$line_id."' OR line_id = 0)";
            }
        }

        if($type == "form_via_form_mainform"){
            $query .= " AND FIND_IN_SET(location_id,(SELECT fvf_main_resources FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$id."'))";
        }

        $query = $this->db->query($query);

        $resource_list = $query->result();

        if(count($resource_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Resource listed.";
        $techfiles = $resource_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function subresourceList_get()
    {
        $user_id = $this->input->get("user_id");
        $id = $this->input->get("id");
        $resource_id = $this->input->get("resource_id");
        $type = $this->input->get("type"); //form_via_form_mainform
        $schedule_id = $this->input->get("schedule_id");
        
        if(!$user_id || !$type || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $query  = "SELECT subresource_id,subresource_name FROM subresources WHERE deleted_at = '0000-00-00 00:00:00'";

        if($resource_id){
            $subresource_id = "";
            if($schedule_id){
                $schedule_data = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$schedule_id),"subresource_id");
                $subresource_id = $schedule_data ? $schedule_data[0]->subresource_id : "";
            }
            if($subresource_id){
                $query .=" AND (subresource_id = '".$subresource_id."')";
            }else{
                $query .=" AND (resource_id = '".$resource_id."')";
            }
        }

        if($type == "form_via_form_mainform"){
            $query .= " AND FIND_IN_SET(subresource_id,(SELECT fvf_main_subresources FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$id."'))";
        }

        $query = $this->db->query($query);

        $subresource_list = $query->result();

        if(count($subresource_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Sub Resource listed.";
        $techfiles = $subresource_list;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>