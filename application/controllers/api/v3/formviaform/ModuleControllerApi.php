<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
/*
@kiran@03102024#modulelistapiv3
Module listing v3 api

Improvement & changes
- Removed use of below argument parameters : module_type, is_observation , module_department
- Removed parameters in module array : 
    resource_label 
    area_label
    app_labels 
    task_pending 
    task_pending_count
    is_module_expire
    module_expire_msg
    expire_label
    module_expire_msg
    expire_status
*/
class ModuleControllerApi extends REST_Controller{
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
    }

    public function moduleList_get(){
        try {
            
            $input = $this->input->post();
            $requiredFields = [
                'user_id'
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $modules = $this->getModules($decodedToken);

            $data = [];
            
            foreach($modules as $module) {
                $this->findModuleCategory($module,$decodedToken->user_role);
                $this->getModuleImage($module,$decodedToken->company_id);
                $data[] = $module;
            }
            
            $response = [
                'status' => 'success',
                'message' => 'Modules listed successfully.',
                'Root' => $data
            ];
            $this->response($response, 200);

        }catch(Exception $e){
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 500);
        }
    }
    
    private function getModules($userData){

        $this->db->select("md.module_id,md.module_name,md.url,md.module_image,md.module_description,md.module_type,md.selected_tab_id,md.selected_tabweb_id,md.selected_page_id,md.is_aggregator,md.hira_module_status,md.hira_graph_status,md.module_document,md.module_bgcolor,dpt.master_name as module_category,dpt.id as module_category_id");
        $this->db->from("modules md");
        $this->db->join("tbl_department_master dpt","md.module_department = dpt.id AND dpt.deleted_at = '0000-00-00 00:00:00' ","LEFT");
        $this->db->where("md.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("md.module_status", 0);
        $this->db->where("md.company_id", $userData->company_id);
        
        if ($userData->user_role != 2) {
            if($userData->user_role == 7){
                $userData->user_modules = $userData->user_admin_modules;
            }
            $assignedModules = $userData->user_modules ? explode(',',$userData->user_modules) : [];
            $this->db->where_in("module_id", $assignedModules);
        }

        $query = $this->db->get();

        if($query->num_rows() == 0){
            return [];
        }

        return $query->result();
    }

    private function findModuleCategory(&$module,$userRole){
        if(!$module->module_category_id){
            if($userRole == 2) {
                switch ($module->module_type) {
                    case 'audit':
                        $module->module_category = "Things Connect (iOT powered)";
                        $module->module_category_id = "Z";
                        break;
                        
                    case 'form_via_form':
                        $module->module_category = "Digital Process";
                        $module->module_category_id = "Y";
                        break;
                        
                    case 'ttat':
                        $module->module_category = "Truck Trip Around Time";
                        $module->module_category_id = "X";
                        break;
                        
                    case 'mom':
                        $module->module_category = "MoM";
                        $module->module_category_id = "W";
                        break;
        
                    case 'facility_reservations':
                        $module->module_category = "Facility Reservation System";
                        $module->module_category_id = "V";
                        break;
        
                    case 'material_management':
                        $module->module_category = "Material Management";
                        $module->module_category_id = "U";
                        break;
                        
                    case 'man_power_management':
                        $module->module_category = "Man Power Management";
                        $module->module_category_id = "T";
                        break;
                        
                    case 'things_connect_performance':
                        $module->module_category = "Things Connect Performance";
                        $module->module_category_id = "S";
                        break;
                        
                    case 'opd':
                        $module->module_category = "OPD";
                        $module->module_category_id = "R";
                        break;
                        
                    default:
                        $module->module_category = "Other";
                        $module->module_category_id = "A";
                        break;
                }
            }else {
                switch ($module->module_type) {
                    case 'audit':
                        $module->module_category = "Things Connect (iOT powered)";
                        $module->module_category_id = "Z";
                        break;
                        
                    case 'form_via_form':
                        $module->module_category = "Digital Process";
                        $module->module_category_id = "Y";
                        break;
                        
                    case 'ttat':
                        $module->module_category = "Truck Trip Around Time";
                        $module->module_category_id = "X";
                        break;
                        
                    case 'mom':
                        $module->module_category = "MoM";
                        $module->module_category_id = "W";
                        break;
        
                    case 'facility_reservations':
                        $module->module_category = "Facility Reservation System";
                        $module->module_category_id = "V";
                        break;
                        
                    default:
                        $module->module_category = "Other";
                        $module->module_category_id = "U";
                        break;
                }
            }
        }
    }
    private function getModuleImage(&$module,$companyId){
        $image_url = $module->module_image;
        if (strpos($image_url, 'uploads/module_image/') !== false) {
            $image_path = IMAGES_UPLOAD_DISPLAY_PATH . $companyId . '/module-images/';
            $image_name = basename($image_url);
            $module_image_path = $image_path . $image_name;
            if (file_exists($module_image_path)) {
                $module->module_image = site_url() . $module_image_path;
            } else {
                $module->module_image = site_url() . "assets/image_used/module_icons/" . $image_name;
            }
        }
    }
}
?>