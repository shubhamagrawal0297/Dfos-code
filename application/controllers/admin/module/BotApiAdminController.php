<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');
/*
    created by Maulik 11092024
    Use: ##botapinewmenu boat api new menu
*/
class BotApiAdminController extends CI_Controller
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

    public function botAPIAdd()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $modules_url_id = $this->input->get("modules_url_id");
        $button_url_type = $this->input->get("button_url_type");//@kiran@11072024#botforbuttonNew

        //@kiran@11072024#botforbuttonNew - Location Array
        $botLocationArray = array(
            "6"=>"Audit Approval (BOT)",
            "7"=>"Audit Rejection (BOT)",
            "8"=>"NC approval (BOT)",
            "9"=>"NC Rejection (BOT)",
            "10"=>"Audit-Answer Edit (BOT)",
            "11"=>"Send for approval (BOT)",
            "12"=>"Model Planning (BOT)",
            "13"=>"Send Observation To SAP (BOT)", //@maulik@20092024 - ##sendObservationsBOT add option for send observation
            "14"=>"Model Creation (BOT)", //@maulik@01102024 - ##ModelCreation add option for model creation
            "15"=>"Model Status Change (BOT)", //@maulik@01102024 - ##ModelStatusChange add option for model status change
            "16"=>"Batch Compatibility Excel (BOT)", //@maulik@16102024 - ##Batch Compatibility Excel,
            "18" => "Find Next-FormID (Audit Submit)" //@kiran@20032025#findnextformidbot - In airflow config, Next form id needs to be sent
        );

        
        $data['btnAddLocationArray'] = $botLocationArray;
        //End
        
        if($modules_url_id){
            $data['modules_url_id'] = $modules_url_id;
            $data['edit_data'] = $this->Sitefunction->fetchData("modules_url",array("company_id"=>$this->company_id, "modules_url_id"=> $modules_url_id))[0] ?? '';
            
            //@kiran@05072024#botforbutton
            $data['edit_data']->is_button_location_ar = $data['edit_data']->is_button_location ? array_filter(explode(',',$data['edit_data']->is_button_location)) : [];
            $data['edit_data']->botData = $this->Sitefunction->fetchData("bot_configurations",["modules_url_id"=>$modules_url_id,"deleted_at"=>null])[0] ?? false;
            //End@kiran
        }
        // echo '<pre>';print_r($data);exit;
        $data['boat_api_data'] = $this->Sitefunction->fetchData("modules_url",array("company_id"=>$this->company_id, "button_url_type"=>'3'),"","created_at","desc");
        //$data['modules_list'] = $this->Sitefunction->fetchData("modules",array("company_id"=>$this->company_id),"module_id,company_id,module_name");
        $data['modules_list'] = $this->Sitefunction->fetchData("modules",array("company_id"=>$this->company_id,"deleted_at"=>'0000-00-00 00:00:00',"module_status"=>'0'),"module_id,company_id,module_name"); //@kiran@03022025
        
        // $data['module_id'] = $module_id;
        $data['screen_type'] = "dynamic-button";
        // echo '<pre>';print_r($data);exit;
        $this->load->view("module/module_new/bot_api", $data); 
    }

    public function botAPIAdd_backup_Mitesh_28042025()
    {
        $this->UrlAccessModel->canAcessSettings([2, 7]); //@mitesh@14112024#brokenaccesscontrol
        $modules_url_id = $this->input->get("modules_url_id");
        $button_url_type = $this->input->get("button_url_type"); //@kiran@11072024#botforbuttonNew

        //@kiran@11072024#botforbuttonNew - Location Array
        $botLocationArray = array(
            "6" => "Audit Approval (BOT)",
            "7" => "Audit Rejection (BOT)",
            "8" => "NC approval (BOT)",
            "9" => "NC Rejection (BOT)",
            "10" => "Audit-Answer Edit (BOT)",
            "11" => "Send for approval (BOT)",
            "12" => "Model Planning (BOT)",
            "13" => "Send Observation To SAP (BOT)", //@maulik@20092024 - ##sendObservationsBOT add option for send observation
            "14" => "Model Creation (BOT)", //@maulik@01102024 - ##ModelCreation add option for model creation
            "15" => "Model Status Change (BOT)", //@maulik@01102024 - ##ModelStatusChange add option for model status change
            "16" => "Batch Compatibility Excel (BOT)", //@maulik@16102024 - ##Batch Compatibility Excel
            "17" => "Audit Submission", //@mitesh@08022025#BotAPI
            "18" => "Find Next-FormID (Audit Submit)" //@kiran@20032025#findnextformidbot - In airflow config, Next form id needs to be sent
        );

        $data['btnAddLocationArray'] = $botLocationArray;
        //End

        if ($modules_url_id) {
            $data['modules_url_id'] = $modules_url_id;
            $data['edit_data'] = $this->Sitefunction->fetchData("modules_url", array("company_id" => $this->company_id, "modules_url_id" => $modules_url_id))[0] ?? '';

            //@kiran@05072024#botforbutton
            $data['edit_data']->is_button_location_ar = $data['edit_data']->is_button_location ? array_filter(explode(',', $data['edit_data']->is_button_location)) : [];
            $data['edit_data']->botData = $this->Sitefunction->fetchData("bot_configurations", ["modules_url_id" => $modules_url_id, "deleted_at" => null])[0] ?? false;
            //End@kiran
        }
        // echo '<pre>';print_r($data);exit;
        $data['boat_api_data'] = $this->Sitefunction->fetchData("modules_url", array("company_id" => $this->company_id, "button_url_type" => '3'), "", "created_at", "desc");
        //$data['modules_list'] = $this->Sitefunction->fetchData("modules",array("company_id"=>$this->company_id),"module_id,company_id,module_name");
        $data['modules_list'] = $this->Sitefunction->fetchData("modules", array("company_id" => $this->company_id, "deleted_at" => '0000-00-00 00:00:00', "module_status" => '0'), "module_id,company_id,module_name"); //@kiran@03022025 - BUG : QA Server : On BOT API screen in module dropdown, deleted modules are also visible.

        // $data['module_id'] = $module_id;
        $data['screen_type'] = "dynamic-button";
        // echo '<pre>';print_r($data);exit;
        $this->load->view("module/module_new/bot_api", $data);
    }

    public function botAPIStore()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        // Retrieve form data
        $moduleId = $this->input->post("module_id");
        $buttonTitle = $this->input->post("button_title");
        $reportURL = $this->input->post("report_url");
        $ttmLocation = $this->input->post("tasktome_location");
        $botCredentials = $this->BotModel->botCredentials(); // @maulik@31012025 ## bot_credentials
        $disp_new_tab = 2;
        $bot_conf = $this->input->post("bot_conf");
        $bot_note = $this->input->post("bot_note");
        // $bot_user = $this->input->post("bot_user");
        // $bot_pass = $this->input->post("bot_pass");
        $bot_user = $botCredentials['username']; // @maulik@31012025 ## bot_credentials
        $bot_pass = $botCredentials['password']; // @maulik@31012025 ## bot_credentials

        // Convert tasktome_location array to a string
        $ttmLocationStr = !empty($ttmLocation) ? implode(',', $ttmLocation) : '';

        // Prepare data for insertion
        $insert_data = array(
            "module_id" => !empty($moduleId) && $moduleId != '0' ? $moduleId : null, // If no module selected, set as null
            "title" => $buttonTitle,
            "url" => $reportURL,
            "disp_new_tab" => $disp_new_tab,
            "is_button_location" => $ttmLocationStr,
            "button_url_type" => 3,
            "company_id" => $this->company_id
        );

        // Retrieve modules_url_id to check if we are updating or inserting
        $modules_url_id = $this->input->post("modules_url_id");

        if ($modules_url_id) {
            // Update record
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("modules_url", "modules_url_id", $modules_url_id, $insert_data);
            $this->session->set_flashdata('success', 'Updated Successfully');
            $url_redirect = 'admin/bot-api/add';
            redirect($url_redirect);
        } else {
            // Check for uniqueness based on module_id and company_id
            if ($moduleId != '0') {
                // When module_id is not 0, check uniqueness based on module_id and company_id
                $existingRecord = $this->Sitefunction->fetchData("modules_url", [
                    "is_button_location" => $ttmLocationStr,
                    // "company_id" => $this->company_id,
                    "module_id" => $moduleId // Ensure we check for both module_id and company_id
                ]);
                if ($existingRecord) {
                    // If a record exists, show a specific error message for module_id not being 0
                    $this->session->set_flashdata('error', 'A record with the same bot location and module already exists. Please edit or add a new value.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            } else {
                // When module_id is 0, check uniqueness based only on company_id
                $existingRecord = $this->Sitefunction->fetchData("modules_url", [
                    "is_button_location" => $ttmLocationStr,
                    "company_id" => $this->company_id,
                    "module_id" => NULL // Check for no module_id in this case
                ]);
                if ($existingRecord) {
                    // If a record exists, show a specific error message for module_id being 0
                    $this->session->set_flashdata('error', 'A record with the same bot location and company already exists. Please edit or add a new value.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }
            // end
            
            $insert_data['created_at'] = CURRENT_DATETIME;
            $modules_url_id = $this->Sitefunction->insertData("modules_url", $insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully');
            $url_redirect = $_SERVER['HTTP_REFERER'];
        }

        // Insert or update bot configuration data
        $botData = [
            'bot_name' => $buttonTitle,
            'bot_url' => $reportURL,
            'bot_conf' => $bot_conf,
            'bot_note' => $bot_note,
            'bot_user' => $bot_user,
            'bot_pass' => $bot_pass,
            'form_id' => null,
            'modules_url_id' => $modules_url_id,
            'updated_at' => CURRENT_DATETIME
        ];
        
        $botExitsData = $this->Sitefunction->fetchData("bot_configurations", [
            "modules_url_id" => $modules_url_id,
            "deleted_at" => null
        ])[0] ?? false;
        
        if ($botExitsData) {
            $this->Sitefunction->updateData("bot_configurations", "id", $botExitsData->id, $botData);
        } else {
            $botData["created_at"] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("bot_configurations", $botData);
        }
        
        // Redirect to appropriate page
        redirect($url_redirect);
    }

    public function botAPIStoreBackup11092024()
    {
        // echo '<pre>';print_r($_REQUEST);exit;
        $moduleId = $this->input->post("module_id");
        $buttonTitle = $this->input->post("button_title");
        $reportURL = $this->input->post("report_url");
        $ttmLocation = $this->input->post("tasktome_location");

        $disp_new_tab = 2;
        $bot_conf = $this->input->post("bot_conf");
        $bot_note = $this->input->post("bot_note");
        $bot_user = $this->input->post("bot_user");
        $bot_pass = $this->input->post("bot_pass");

        // tasktome_location array to a string
        $ttmLocationStr = !empty($ttmLocation) ? implode(',', $ttmLocation) : '';
        $insert_data = array(
            "module_id" => !empty($moduleId) ? $moduleId : null,
            "title" => $buttonTitle,
            "url" => $reportURL,
            "disp_new_tab" => !empty($disp_new_tab) ? $disp_new_tab : '0',
            "is_button_location" => $ttmLocationStr,
            "button_url_type" => 3,
            "company_id" => $this->company_id
        );

        // echo '<pre>';print_r(isEmpty($moduleId));exit;
        // Check if a record with the same is_button_location and company_id already exists
        $existingRecord = $this->Sitefunction->fetchData("modules_url", [
            "is_button_location" => $ttmLocationStr,
            "company_id" => $this->company_id,
            "deleted_at" => null // Assuming you have a soft delete mechanism
        ]);
        if ($existingRecord) {
            $this->session->set_flashdata('error', 'Record with the same Location and Company already exists.');
            redirect($_SERVER['HTTP_REFERER']);
        } else {
        }

        $modules_url_id = $this->input->post("modules_url_id");
        if ($modules_url_id) {
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("modules_url", "modules_url_id", $modules_url_id, $insert_data);
            $this->session->set_flashdata('success', 'Updated Successfully');
            $url_redirect = 'admin/bot-api/add?modules_url_id=' . $modules_url_id;
        } else {
            $insert_data['created_at'] = CURRENT_DATETIME;
            $modules_url_id = $this->Sitefunction->insertData("modules_url", $insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully');
            $url_redirect = $_SERVER['HTTP_REFERER'];
        }


        $botData = [];
        $botData['bot_name'] = $buttonTitle;
        $botData['bot_url'] = $reportURL;
        $botData['bot_conf'] = $bot_conf;
        $botData['bot_note'] = $bot_note;
        $botData['bot_user'] = $bot_user;
        $botData['bot_pass'] = $bot_pass;
        $botData['form_id'] = null;
        $botData['modules_url_id'] = $modules_url_id ? $modules_url_id : null;
        $botData["updated_at"] = CURRENT_DATETIME;
        $botExitsData = $this->Sitefunction->fetchData("bot_configurations", ["modules_url_id" => $modules_url_id, "deleted_at" => null])[0] ?? false;
        if ($botExitsData):
            $this->Sitefunction->updateData("bot_configurations", "id", $botExitsData->id, $botData);
        else:
            $botData["created_at"] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("bot_configurations", $botData);
        endif;

        redirect($url_redirect);
    }

    public function botApiDelete($modules_url_id)
    {
        $this->UrlAccessModel->canAcessSettings([2, 7]); //@mitesh@14112024#brokenaccesscontrol
        if ($modules_url_id) {
            $this->Sitefunction->deleteData("modules_url", "modules_url_id", $modules_url_id);
            $this->session->set_flashdata('success', 'Deleted Successfully');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
}
