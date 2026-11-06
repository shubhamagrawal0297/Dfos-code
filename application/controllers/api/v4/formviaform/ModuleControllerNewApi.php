<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
/*
@kiran@02122025#modulelistapiv3 - Module listing v3 api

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
class ModuleControllerNewApi extends REST_Controller{
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
    }

    public function moduleList_get(){
        try {
            
            $input = $this->input->get();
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

            $decodedToken->filter_module_id = $input['module_id'] ? trim($input['module_id']) : null;
            $modules = $this->getModules($decodedToken);

            //@kiran@27112025#showExpireOnModuleclick - Fetch dynamic label for expiring soon
            $expirySoonDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
                array(
                    'labelKey' => 'module_expiring_soon',
                    'company_id' => $decodedToken->company_id
                )
            );
            //end@kiran
            
            //@kiran@16072024 - Display Module mapped user count in new module list //them_type=1 as old theme
            $module_ids = array_map(function($obj) {
                return $obj->module_id;
            }, $modules);
            $module_ids = $module_ids && is_array($module_ids) ? implode(',', $module_ids) : '';
            $this->load->model('ModuleModel');
            $userCountsArray = $this->ModuleModel->getModuleUsersCount($decodedToken->company_id, $module_ids);
            //end@kiran
            
            $data_modules = []; // This will now hold categories with their modules
            $category_map = []; // To map category_id to index in data_modules array

            foreach($modules as $module) 
            {
                $module->area_label = "Area";
                $module->resource_label = "Resource";
                $module->task_pending_count = "0";

                $this->findModuleCategory($module,$decodedToken->user_role);
                $this->getModuleImage($module,$decodedToken->company_id);

                //@kiran@27112025#showExpireOnModuleclick - Show dynamic label for show expiry alert on module click
                $module->show_expiry_alert_on_click_message = "";
                $module->expiring_soon_message = "";
                if($module->expiring_soon == 1){
                    $module->expiring_soon_message = $expirySoonDynamicName->label_name ? $expirySoonDynamicName->label_name : "Expiring Soon";
                }
                if($module->show_expiry_alert_on_click == 1){
                    $module->show_expiry_alert_on_click_message = $expirySoonDynamicName->label_name ? $expirySoonDynamicName->label_name : "Expiring Soon";
                }
                //end@kiran

                //@kiran@16072024 - Display Module mapped user count in new module list
                $module->user_count = array_reduce($userCountsArray, function($carry, $item) use ($module) {
                    return $item->module_id == $module->module_id ? $item->user_count : $carry;
                }, "0");
                //end@kiran
                
                // Add module to appropriate category in data_modules
                $category_id = $module->module_category_id;
                
                // If this category doesn't exist in data_modules yet, create it
                if (!isset($category_map[$category_id])) {
                    $category_obj = new stdClass();
                    $category_obj->module_category_id = $category_id;
                    $category_obj->module_category = isset($module->module_category) ? $module->module_category : '';
                    $category_obj->category_modules = [];
                    
                    $data_modules[] = $category_obj;
                    $category_map[$category_id] = count($data_modules) - 1; // Store the index
                }
                
                // Add the module to the category's category_modules array
                $category_index = $category_map[$category_id];
                $data_modules[$category_index]->category_modules[] = $module;
            }

            // Optional: Sort modules inside each category by module_id (if needed)
            // foreach ($data_modules as &$category) {
            //     if (isset($category->category_modules) && is_array($category->category_modules)) {
            //         usort($category->category_modules, function($a, $b) {
            //             return $a->module_id <=> $b->module_id; // ASC order
            //             // For DESC order use: return $b->module_id <=> $a->module_id;
            //         });
            //     }
            // }

            $response = [
                'status' => 'success',
                'message' => 'Modules listed successfully.',
                'Root' => [
                    "modules" => $data_modules
                ]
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
    
    private function getModules($userData)
    {
        $this->db->select("
            md.module_id,
            md.module_name,
            md.url,
            md.module_image,
            md.module_description,
            md.module_type,
            md.selected_tab_id,
            md.selected_tabweb_id,
            md.selected_page_id,
            md.is_aggregator,
            md.hira_module_status,
            md.hira_graph_status,
            md.module_document,
            md.module_bgcolor,
            dpt.master_name AS module_category,
            dpt.id AS module_category_id,
            md.module_department,
            md.module_status,
            md.company_id,
            md.expiring_soon,
            md.show_expiry_alert_on_click
        ");
        $this->db->from("modules md");
        $this->db->join(
            "tbl_department_master dpt",
            "md.module_department = dpt.id AND dpt.deleted_at = '0000-00-00 00:00:00'",
            "LEFT"
        );
        $this->db->where("md.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("md.module_status", 0);
        $this->db->where("md.company_id", $userData->company_id);

        //@kiran@02122025#modulelistapiv3 - Added module_id filter
        if($userData->filter_module_id){
            $this->db->where("md.module_id", $userData->filter_module_id);
        }

        // Role-based filtering
        if ($userData->user_role != 2) {
            if ($userData->user_role == 7) {
                $userData->user_modules = $this->mergeCommaSeperatedValues(
                    $userData->user_admin_modules,
                    $userData->user_modules
                );
            }
            $assignedModules = $userData->user_modules ? explode(',', $userData->user_modules) : [];
            if (!empty($assignedModules)) {
                $this->db->where_in("md.module_id", $assignedModules);
            } else {
                $this->db->where("md.module_id", 0);
            }
        }
        
        // FINAL & CORRECT ORDERING based on module_category order_sequence
        $this->db->order_by("CAST(IFNULL(dpt.order_sequence, 99999999) AS UNSIGNED)", "ASC", false);

        $query = $this->db->get();
        return $query->num_rows() ? $query->result() : [];
    }

    private function mergeCommaSeperatedValues($string1,$string2){
        // Convert the strings to arrays
        $array1 = explode(',', $string1);
        $array2 = explode(',', $string2);
        // Merge the arrays
        $mergedArray = array_merge($array1, $array2);
        // Remove duplicates
        $uniqueArray = array_filter(array_unique($mergedArray));
        // Convert the array back to a comma-separated string
        $mergedString = implode(',', $uniqueArray);
        return $mergedString;
    }
    private function findModuleCategory(&$module,$userRole){
        if(!$module->module_category_id){
            $module->module_category = "Others";
            $module->module_category_id = "X";
            return;
        }
        //Below code not used in New UI as all module categories are pre-defined in tbl_department_master and others are mapped to Others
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
    private function getModuleImage(&$module, $companyId)
    {
        $image_name = $module->module_image;
        if($image_name == ''){
            return;
        }
        //Validate if image exists in company folder
        $path = IMAGES_UPLOAD_DISPLAY_PATH . $companyId . '/module-images/'.$image_name;
        if (file_exists($path)) {
            $module->module_image = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $companyId . '/module-images/' . $image_name;
        }else{
            $iconPath = FCPATH . "assets/image_used/module_icons/" . $image_name;
            if (file_exists($iconPath)) {
                $module->module_image = site_url() . "assets/image_used/module_icons/" . $image_name;
            } else {
                $module->module_image = site_url() . "assets/thumbnails/module_thumbnail.png";
            }
        }
    }

    function addUniqueCategory(&$data_categorys, $module) {
        foreach ($data_categorys as $cat) {
            if ($cat['module_category_id'] == $module->module_category_id) {
                return; // Already exists
            }
        }
        $data_categorys[] = [
            "module_category_id" => $module->module_category_id,
            "module_category"    => $module->module_category
        ];
    }
}
?>