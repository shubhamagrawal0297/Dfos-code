<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SetModuleID {

    public function set_module_id() {
        $CI =& get_instance();
        $CI->load->library('session');
        
        // Check if the user is logged in
        if (isset($CI->session->userdata("is_user_logged_in")['USER_ID'])) {
            $moduleIDParameter = "session_module_id";
            $module_id = $CI->input->get($moduleIDParameter);
            if($module_id)
            {
                //@kiran@30092026 - Deleted module must not stay selected in session
                $moduleData = $CI->Sitefunction->fetchDataSingleRow("modules", array("module_id" => $module_id, "deleted_at" => "0000-00-00 00:00:00"), "module_id,module_name,module_type,module_group_id,is_plant_asset,is_aggregator,weld_insight_status,show_expiry_alert_on_click");
                if (!$moduleData) {
                    $this->leaveDeletedModule($CI);
                }
                if($moduleData)
                {
                    //@kiran@01122025#showExpireOnModuleclick - Migration to add 'show_expiry_alert_on_click' column to 'modules' table
                    if($moduleData->show_expiry_alert_on_click == 1){
                        redirect('admin/dashboard/new?clear=1');
                    }
                    //end@kiran

                    $sessionData = $CI->session->userdata("is_user_logged_in");

                    #Set last selected module data into session
                    $sessionData['module_id'] = $moduleData->module_id;
                    $sessionData['module_insert_id'] = $moduleData->module_id;
                    $sessionData['module_name'] = $moduleData->module_name;
                    $sessionData['selected_module'] = $moduleData->module_type;
                    $sessionData['module_type'] = $moduleData->module_type;
                    $sessionData['module_group_id'] = $moduleData->module_group_id;
                    $sessionData['is_plant_asset'] = $moduleData->is_plant_asset;
                    $sessionData['is_aggregator'] = $moduleData->is_aggregator;
                    $sessionData['module_weld_dashboard'] = $moduleData->weld_insight_status;
                    $CI->session->set_userdata('is_user_logged_in' ,$sessionData);
                    
                    #Redirect to current url after removing module_id from query string to prevent too_many_redirection and load proper data of related module after reload
                    $current_url = current_url();
                    $query_string = $_SERVER['QUERY_STRING'];
                    parse_str($query_string, $query_array);
                    unset($query_array[$moduleIDParameter]);
                    // Rebuild the query string without the unset key
                    $new_query_string = http_build_query($query_array);
                    // Combine the current URL with the query string
                    $full_url = $current_url;
                    if ($new_query_string) {
                        $full_url .= '?' . $new_query_string;
                    }
                    redirect($full_url);
                }
            } 
            
            //@kiran@01122025#showExpireOnModuleclick - Migration to add 'show_expiry_alert_on_click' column to 'modules' table
            else if(isset($CI->session->userdata("is_user_logged_in")['module_id']) && $CI->session->userdata("is_user_logged_in")['module_id'] !='') {
                $existing_module_id = $CI->session->userdata("is_user_logged_in")['module_id'];
                //@kiran@30092026 - Deleted module must not stay selected in session
                $moduleData = $CI->Sitefunction->fetchDataSingleRow("modules", array("module_id" => $existing_module_id, "deleted_at" => "0000-00-00 00:00:00"), "show_expiry_alert_on_click");
                if (!$moduleData) {
                    $this->leaveDeletedModule($CI);
                }
                if($moduleData && $moduleData->show_expiry_alert_on_click == 1){
                    $CI->User->setSessionModuleId($CI->session->userdata("is_user_logged_in")['USER_ID'], null);
                    redirect('admin/dashboard/new?clear=1');
                }
            }
            //end@kiran

        }
    }

    //@kiran@30092026 - Deleted module must not stay selected in session
    private function leaveDeletedModule($CI)
    {
        $CI->User->setSessionModuleId($CI->session->userdata("is_user_logged_in")['USER_ID'], null);
        redirect('admin/dashboard/new?clear=1');
    }
}
