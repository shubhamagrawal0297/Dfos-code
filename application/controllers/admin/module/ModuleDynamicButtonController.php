<?php


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
    created by Maulik 25052024
    Use: Dynamic button for report linkage Task to me screen
*/
class ModuleDynamicButtonController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('ImageUpload');
        $this->load->model('v3/BotModel'); // @maulik@31012025 ## bot_credentials
        $this->load->helper('directory');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }

    public function dynamiButtonScreen()
    {
        $module_id = $this->input->get("module_id");
        $modules_url_id = $this->input->get("modules_url_id");
        $button_url_type = $this->input->get("button_url_type");//@kiran@11072024#botforbuttonNew

        //@bhavesh@01072025 - module list dropdown based on new design
        $user_admin_modules = '';
        if ($this->user_role == 5 || $this->user_role == 7) { // @maulik@18072024 - add condition for it admin to get only admin purpose modules list for edit
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
            $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
        }

        $arg = array("company_id" => $this->company_id, 'user_modules' => $user_admin_modules);
        $module_list = $this->ModuleModel->module_list($arg);

        $module_id = $module_id ? $module_id : (!empty($module_list) ? $module_list[0]->module_id : '');
        //End

        //@kiran@26112024#brokenaccesscontrol
        //$this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));//@kiran@31072025 - line commented as this is not required for this screen

        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));//@kiran@23022026#newvapt2026

        //@kiran@11072024#botforbuttonNew - Location Array
        $btnLocationArray = array(
            "1"=>"NC",
            "2"=>"Secondary Form",
            "3"=>"Approval (All)",
            "4"=>"Work Flow",
            "5"=>"Form Audit",
            "12" => "Schedule-card Calendar", //@kiran@03092025#reschedulebutton - 394460 - Feature - Dynamic Button for Schedule (Re-Schedule)
            "13" => "NC Audit Approval", //@mitesh@12092025#TTMDynamicButtonForNCAuditApproval
        );
        //@mitesh@22092026#TtmSendForAcceptanceLocation - option 99 only on Hero
        if ($_SERVER['HTTP_HOST'] === HERO_URL) {
            $btnLocationArray["99"] = "Send for acceptance";
        }
        $botLocationArray = array(
            "6"=>"Audit Approval (BOT)",
            "7"=>"Audit Rejection (BOT)",
            "8"=>"NC approval (BOT)",
            "9"=>"NC Rejection (BOT)",
            "10"=>"Audit-Answer Edit (BOT)",
            "11"=>"Send for approval(BOT)"
        );
        $data['ListLocationArray'] = $btnLocationArray + $botLocationArray;
        $data['btnAddLocationArray'] = $button_url_type == 3 ? $botLocationArray : $btnLocationArray;
        //End
        
        if($modules_url_id){
            $data['modules_url_id'] = $modules_url_id;
            $data['edit_data'] = $this->Sitefunction->fetchData("modules_url",array("module_id"=>$module_id, "modules_url_id"=> $modules_url_id))[0] ?? '';
            
            //@kiran@05072024#botforbutton
            $data['edit_data']->is_button_location_ar = $data['edit_data']->is_button_location ? array_filter(explode(',',$data['edit_data']->is_button_location)) : [];
            if($data['edit_data']->button_url_type == 2 || $data['edit_data']->button_url_type == 3):
                $data['edit_data']->botData = $this->Sitefunction->fetchData("bot_configurations",["modules_url_id"=>$modules_url_id,"deleted_at"=>null])[0] ?? false;
            endif;
            //End@kiran
        }

        $data['checksheet_names'] = $this->Sitefunction->fetchData("form_via_form_main_forms",array("module_id"=>$module_id, "company_id"=>$this->company_id, "is_secondary"=> "0", "deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_name,fvf_main_form_id,created_at","created_at","desc");
        // $data['ttm_data'] = $this->Sitefunction->fetchData("modules_url",array("module_id"=>$module_id, "is_button_location !="=> null),"","created_at","desc");
        //$data['ttm_data'] = $this->Sitefunction->fetchData("modules_url",array("module_id"=>$module_id, "is_button_location !="=> null, "button_url_type !="=> '3'),"","created_at","desc"); // @maulik@12092024##botapinewmenu add condition for not getting button_url_type = 3 data

        $button_url_type = $button_url_type ? $button_url_type : 1;
        $data['ttm_data'] = $this->Sitefunction->fetchData("modules_url",array("module_id"=>$module_id, "is_button_location !="=> null, "button_url_type"=> $button_url_type),"","created_at","desc");//@kiran@31072025
        
        $data['module_id'] = $module_id;
        $data['screen_type'] = "dynamic-button";
        $data['module_list'] = $module_list;
        $data['active_report'] = $button_url_type == 2 ? 'bot' : ($button_url_type == 1 ? 'button' : '');

        // echo '<pre>';print_r($data); echo '</pre>';exit;
        $this->load->view("module/module_new/ttm_dynamic_button",$data);
    }

    public function dynamiButtonStore()
    {
        //echo '<pre>';print_r($_REQUEST); echo '</pre>';exit;
        $moduleId = $this->input->post("module_id");
        $checksheetId = $this->input->post("checksheet_id");
        $buttonTitle = $this->input->post("button_title");
        $reportURL = $this->input->post("report_url");
        $ttmLocation = $this->input->post("tasktome_location");
        $disp_new_tab = $this->input->post("disp_new_tab");

        //@kiran@05072024#botforbutton
        $button_url_type = $this->input->post("button_url_type");
        $disp_new_tab = ($button_url_type == 2 || $button_url_type == 3) ? 2 : $disp_new_tab;
        $bot_conf = $this->input->post("bot_conf");
        $bot_note = $this->input->post("bot_note");
        //End

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$moduleId,"is_page"=>"module"));

        if(!$moduleId || $this->buttonUrlFormIsBlank($button_url_type, $checksheetId, $buttonTitle, $reportURL, $ttmLocation)){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        //@kiran@03092025#reschedulebutton - 394460 - Feature - Dynamic Button for Schedule (Re-Schedule) - Prevent user to create unique button checksheet wise for schedule calendar card
        if(is_array($ttmLocation) && in_array(12,$ttmLocation) && !$modules_url_id){
            $checkalready = $this->db->select('modules_url_id')
                ->from('modules_url')
                ->where('checksheet_id',$checksheetId)
                ->where("FIND_IN_SET(12, is_button_location) > 0")
                ->get()
                ->row();
            if($checkalready){
                $this->session->set_flashdata('error', 'Record already exists for selected location & checksheet.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
        //end

        // tasktome_location array to a string
        $ttmLocationStr = !empty($ttmLocation) ? implode(',', $ttmLocation) : '';
        // echo '<pre>';print_r($ttmLocationStr); echo '</pre>';exit;
        $insert_data = array(
            "module_id"=>$moduleId,
            "title"=>$buttonTitle,
            "url"=>$reportURL,
            "disp_new_tab"=>!empty($disp_new_tab) ? $disp_new_tab : '0',
            "checksheet_id"=>$checksheetId ?? 0,
            // "is_button_location"=>$ttmLocation
            "is_button_location"=>$ttmLocationStr,
            "button_url_type"=>$button_url_type, //@kiran@05072024#botforbutton
            "company_id"=> $this->company_id //@maulik@11092024 ##botapinewmenu
        );

        $modules_url_id = $this->input->post("modules_url_id");
        if($modules_url_id){
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("modules_url","modules_url_id",$modules_url_id,$insert_data);
            $this->session->set_flashdata('success', 'Updated Successfully');
            $url_redirect = 'admin/module/formviaform/ttm-dynamic-button?module_id='.$moduleId."&button_url_type=".$button_url_type;
        } else {
            $insert_data['created_at'] = CURRENT_DATETIME;
            $modules_url_id = $this->Sitefunction->insertData("modules_url",$insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully');
            $url_redirect = $_SERVER['HTTP_REFERER'];
        }

        //@kiran@05072024#botforbutton
        if($button_url_type == 2 || $button_url_type == 3):
            $botData = [];
            $botData['bot_name'] = $buttonTitle;
            $botData['bot_url'] = $reportURL;
            $botData['bot_conf'] = $bot_conf;
            $botData['bot_note'] = $bot_note;
            $botData['form_id'] = $checksheetId ? $checksheetId : null ;
            $botData['modules_url_id'] = $modules_url_id ? $modules_url_id : null;
            $botData["updated_at"] = CURRENT_DATETIME;
            $botExitsData = $this->Sitefunction->fetchData("bot_configurations",["modules_url_id"=>$modules_url_id,"deleted_at"=>null])[0] ?? false;
            if($botExitsData):
                $this->Sitefunction->updateData("bot_configurations","id",$botExitsData->id,$botData);
            else:
                $botData["created_at"] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("bot_configurations",$botData);
            endif;
        endif;
        //End@kiran
        
        redirect($url_redirect);
    }
    
    private function buttonUrlFormIsBlank($buttonUrlType, $checksheetId, $buttonTitle, $reportURL, $ttmLocation)
    {
        if (!in_array((string) $buttonUrlType, array('1', '2'), true)) {
            return false;
        }
        if (trim((string) $checksheetId) === '') {
            return true;
        }
        if (trim((string) $buttonTitle) === '' || trim((string) $reportURL) === '') {
            return true;
        }
        if (!is_array($ttmLocation)) {
            return trim((string) $ttmLocation) === '';
        }
        foreach ($ttmLocation as $location) {
            if (trim((string) $location) !== '') {
                return false;
            }
        }
        return true;
    }

    public function dynamiButtonDelete($modules_url_id)
    {
        if($modules_url_id){
            $this->Sitefunction->deleteData("modules_url","modules_url_id",$modules_url_id);
            $this->session->set_flashdata('success', 'Deleted Successfully');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
}
