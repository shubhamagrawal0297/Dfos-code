<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class ModuleController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ModuleModel');
        $this->load->model('ImageUpload');
        $this->load->model('AuditDashModel');
        $this->load->model('MaterialModel');
        $this->load->model('LocationModel');
        $this->load->model('IOTModel');
        $this->load->model('ThingsConnectModel');

        $this->load->helper('directory');

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function moduleList()
    {
        $module_id = $this->input->get("module_id");
        if ($module_id != '') {
            $data['edit_data'] = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $module_id);
            $data['module_id'] = $module_id;
        }
        $data['moduletype_list'] = $this->CommonConnectionModel->getTableData("module_static");
        $data['module_list'] = $this->CommonConnectionModel->getTableData("modules");

        $this->load->view('module/module_list', $data);
    }

    public function module_add()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $id = $this->input->post("module_id"); //update
        if ($_POST['module_name'] == '') {
            redirect($url);
            die();
        }

        $insertData = $_POST;
        $array_arg_check = array("table" => "modules", "fieldname" => "module_name", "id" => $_POST['module_name'], "fieldnotequal" => "module_id", "fieldnotid" => $id);
        $already = $this->CommonConnectionModel->checkAlreadyExitsName($array_arg_check);
        if ($already != '') {
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($url);
            die();
        }

        if (isset($_FILES['module_image']) && $_FILES['module_image'] != '' && $_FILES['module_image']['name'] != '') {
            //vipin@19062023
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['module_image']['name'], 'image');
            if ($valid_img) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "module_image/";
                $insertData['module_image'] = $this->ImageUpload->file_upload($upload_path, 'module_image');
            }
        }

        if (isset($id) && $id != '') {
            $insertData['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->CommonConnectionModel->updateData("modules", "module_id", $id, $insertData);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect("admin/module/list");
        } else {
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->CommonConnectionModel->insertData("modules", $insertData);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect($url);
    }

    public function ModuleDelete($id)
    {
        //@mitesh@04112026 - Opening /admin/module/delete/{id} must not delete. POST + CSRF only.
        $this->denyModuleDeleteUnlessPost();

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $id, "is_page" => "module"));

        if ($id != '') {
            $existingModule = $this->Sitefunction->fetchData("modules", array("module_id" => $id))[0] ?? "";
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->CommonConnectionModel->updateData("modules", "module_id", $id, $deleteUp);
            $this->logModuleDeleted($id, $existingModule);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    private function denyModuleDeleteUnlessPost()
    {
        if (strtolower((string) $this->input->method()) === 'post') {
            return;
        }
        show_error('The action you have requested is not allowed.', 403);
    }

    private function logModuleDeleted($moduleId, $moduleData)
    {
        if (!is_object($moduleData)) {
            return;
        }
        $moduleName = isset($moduleData->module_name) ? $moduleData->module_name : '';
        $logData = array(
            "action" => "delete",
            "table_name" => "modules",
            "table_id" => $moduleId,
            "log_type" => "module_delete",
            "additional_data" => "Module deleted - " . $moduleName,
            "existing_entry" => json_encode($moduleData)
        );
        $this->ActivityLogModel->log_activity($logData);
    }

    public function ModuleAssignList($company_id)
    {
        $data['company_id'] = $company_id;
        $data['module_list'] = $this->CommonConnectionModel->getTableData("modules");
        $this->load->view('module/module_assign_list', $data);
    }

    public function assignModuleToCompany()
    {
        $status = $this->input->get("status");
        $company_id = $this->input->get("company_id");
        $module_id = $this->input->get("module_id");

        if ($module_id != '' && $company_id != '') {
            if ($status == 'Enable') {
                $data_insert = array(
                    "company_id" => $company_id,
                    "module_id" => $module_id,
                    "created_at" => CURRENT_DATETIME
                );

                $this->CommonConnectionModel->insertData("module_assigned", $data_insert);
            } else {
                $this->db->query("delete from module_assigned where module_id = '" . $module_id . "' AND company_id = '" . $company_id . "'");
            }
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function ModuleSelectList()
    {
        if (in_array($this->user_role, array(3, 5, 6))) {
            $url  = site_url() . "api/v1/module/list?user_id=" . $this->user_id;
            $data['module_list'] = $this->callAPI("GET", $url, "", $this->Authorization);
        } else {
            $data['module_list'] = $this->ModuleModel->getAssignedModule($this->company_id);
        }

        $this->load->view('module/module_select_list', $data);
    }

    public function ModuleSelectAssign()
    {
        if ($this->input->is_ajax_request()) {
            $module_id = $this->input->post("module_id");
            $module_id_get = $module_id;
            if ($module_id == 111 || $module_id == 222) {
                $module_id = 1;
            }

            $module_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $module_id);
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_session['module_id'] = $module_data->module_id;
            $module_session['module_insert_id'] = $module_data->module_id;
            $module_session['module_name'] = $module_data->module_name;
            $module_session['module_type'] = $module_data->module_type;

            $this->session->set_userdata('is_user_logged_in', $module_session);
            $module_id = $module_data->module_id;

            if ($this->user_role == 1) {
                echo site_url() . "admin/company/list";
            } else if ($this->user_role == 3) {
                if ($module_id_get == 1) {
                    echo site_url() . 'admin/audit/department/list';
                    die();
                } else if ($module_id_get == 3) {
                    echo site_url() . 'admin/audit/department/list';
                } else if ($module_id_get == 5) {
                    echo site_url() . 'admin/audit/checksheet/list';
                } else if ($module_id_get == 111) {
                    echo site_url() . 'admin/audit/schedule/list';
                } else if ($module_id_get == 222) {
                    echo site_url() . 'admin/audit/tasktome/list';
                } else if ($module_id_get == 7) {
                    echo site_url() . 'admin/tags/audit/list';
                } else if ($module_id_get == 2) {
                    echo site_url() . 'admin/mom/web/meetings';
                } else {
                    echo site_url() . 'admin/mom/list';
                }
            } else if ($this->user_role == 5 || $this->user_role == 6) {
                if ($module_id_get == 111) {
                    echo site_url() . 'admin/audit/schedule/list';
                } else if ($module_id_get == 222) {
                    echo site_url() . 'admin/audit/tasktome/list';
                } else {
                    echo site_url() . "admin/dashboard";
                }
            } else {
                echo site_url() . "admin/dashboard";
            }
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function modulePlantWiseList()
    {
        $mp_id = $this->input->get("mp_id");
        if ($mp_id != '') {
            $data['edit_data'] = $this->ModuleModel->getModuleIdWiseData($mp_id);
            $module_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $data['edit_data']->module_id);
            $data['edit_data']->module_group_id = $module_data ? $module_data->module_group_id : "";
            $data['mp_id'] = $mp_id;
        }

        $decodedToken = (object) array("company_id" => $this->company_id);
        $this->load->model("ModuleGroupModel");
        $data['modulegroups_list'] = $this->ModuleGroupModel->getModuleGroupCompanyWiseApi($decodedToken);
        $data['module_plantwise_list'] = $this->ModuleModel->getModulePlantWiseName();
        $this->load->view('module_plantwise/module_plantwise_list', $data);
    }

    public function getModuleListGroupIdWise()
    {
        $module_group_id = $this->input->get("module_group_id");
        if ($module_group_id) {
            $array_arg = array("company_id" => $this->company_id, "module_group_id" => $module_group_id);
            $module_list = $this->ModuleModel->getAssignedModule($array_arg);
            print_r(json_encode($module_list));
        }
    }

    public function modulePlantWise_add()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $id = $this->input->post("mp_id"); //update
        if ($_POST['module_name'] == '') {
            redirect($url);
            die();
        }

        $insertData = $_POST;

        unset($insertData['company_id']);
        unset($insertData['site_id']);

        $already = "";
        if ($id != '') {
            $already = $this->ModuleModel->checkValueAlreadyExitsModulePlantWise("module_plantwise", 'module_id', $_POST['module_id'], $_POST['plant_id'], "mp_id", $id);
        } else {
            $already = $this->ModuleModel->checkValueAlreadyExitsModulePlantWise("module_plantwise", 'module_id', $_POST['module_id'], $_POST['plant_id'], null, null);
        }

        if ($already != '') {
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($url);
            die();
        }

        if (isset($_FILES['module_image']) && $_FILES['module_image'] != '' && $_FILES['module_image']['name'] != '') {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "module_image/";
            $insertData['module_image'] = $this->ImageUpload->file_upload($upload_path, 'module_image');
        }

        if (isset($id) && $id != '') {
            $insertData['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("module_plantwise", "mp_id", $id, $insertData);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect("admin/module/plantwise/list");
        } else {
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("module_plantwise", $insertData);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        redirect($url);
    }

    public function ModulePlantWiseDelete($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->CommonConnectionModel->updateData("module_plantwise", "mp_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    function callAPI($method, $url, $data, $token)
    {
        $curl = curl_init();
        switch ($method) {

            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Authorization:' . $token,
            'Content-Type: multipart/form-data',
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

        // EXECUTE:
        $result = curl_exec($curl);
        // echo "<pre>";print_r($result);die;
        if (!$result) {
            die("Connection Failure");
        }
        curl_close($curl);

        if ($result != '') {
            $result_data = json_decode($result);
            if ($result_data->status == 'success') {
                return $result_data->Root;
            } else {
                return array();
            }
        } else {
            return array();
        }
    }

    public function menuSelectSidebar()
    {
        $module_id = $this->input->get("module_id");
        if ($module_id == '') {
            redirect("admin/dashboard");
            die();
        }

        $module_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $module_id);
        $url = site_url() . "admin/audit/department/list";
        if ($module_data->module_type == "audit") {
            $url_checksheet = $module_data->module_id == 1 ? 'admin/audit/department/list' : 'admin/audit/checksheet/list';
            $url = site_url() . $url_checksheet;
        }
        if ($module_data->module_type == "mom") {
            $url = site_url() . "admin/mom/list";
        }
        if ($module_data->module_type == "tags") {
            $url = site_url() . "admin/tags/audit/list";
        }

        if ($module_data->module_type == "material_management") {
            $url = site_url() . "admin/dash/material/location/list";
        }

        if ($module_id == 111 || $module_id == 222) {
            $module_id = 1;
        }

        $module_session = $this->session->userdata("is_user_logged_in");
        $module_session['module_id'] = $module_data->module_id;
        $module_session['module_insert_id'] = $module_data->module_id;
        $module_session['module_name'] = $module_data->module_name;
        $module_session['module_type'] = $module_data->module_type;

        $this->session->set_userdata('is_user_logged_in', $module_session);

        redirect($url);
    }

    public function moduleSelectDashboard()
    {
        $module_id = $this->input->get("module_id");
        $view_type = $this->input->get("view_type");

        if (!$module_id) {
            redirect("admin/dashboard");
            die();
        }

        // if ($module_id == 1234 || $module_id == 12345 || $module_id == 123456) {
        //     $module_type = "";
        //     $module_name = "";
        //     if ($module_id == 1234) {
        //         $module_type = "general_module";
        //         $module_name = "General Module";
        //     }
        //     if ($module_id == 12345) {
        //         $module_type = "hectos";
        //         $module_name = "Hectos";
        //     }
        //     if ($module_id == 123456) {
        //         $module_type = "IOT";
        //         $module_name = "IOT";
        //     }
        //     $module_group_id = $this->session->userdata("is_user_logged_in")['module_group_id'];
        //     $module_group_id = $module_group_id ? $module_group_id : 0;
        //     $module_data = array("module_id" => 1, "module_name" => $module_name, "module_type" => $module_type, "is_plant_asset" => 0);
        //     $module_data = (object) $module_data;
        // } else {
        // }
        $module_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $module_id);

        if ($module_data->module_type == "audit") {
            $dashboard_list = $this->ModuleModel->audit_dashboard_list($module_id);
            if (!empty($dashboard_list)) {
                if ($dashboard_list[0]->dashboard_id == 9) {
                    $url = site_url() . "admin/audit/dashboard";
                } else {
                    $url = site_url() . $dashboard_list[0]->dashboard_url . "?module_id=" . $module_id;
                }
            } else {
                $url = site_url() . "admin/dashboard/audit";
            }
            // $url = site_url()."admin/audit/dashboard?module_id=".$module_data->module_id;
        }
        if ($module_data->module_type == "tags") {
            $type_name = strtolower($module_data->module_name) == "tags" ? "Tags" : "Incident";
            $url = site_url() . "admin/dashboard/tags?module_id=" . $module_data->module_id . "&type_name=" . $type_name;
        }
        if ($module_data->module_type == "mom") {
            $url = site_url() . "admin/dashboard/mom?module_id=" . $module_data->module_id;
        }
        if ($module_data->module_type == "material_management") {
            $url = site_url() . "admin/dashboard/material_management?module_id=" . $module_data->module_id;
        }
        if ($module_data->module_type == "man_power_management") {
            $url = site_url() . "admin/dashboard/man_power_management?module_id=" . $module_data->module_id;
        }
        if ($module_data->module_type == "training_videos") {
            $url = site_url() . "admin/dashboard/training_videos?module_id=" . $module_data->module_id;
        }
        if ($module_data->module_type == "records") {
            $url = site_url() . "admin/dashboard/records?module_id=" . $module_data->module_id;
        }
        if ($module_data->module_type == "question_audit") {
            $url = site_url() . "admin/question/audit/dashboard?module_id=" . $module_data->module_id;
        }
        if ($module_data->module_type == "computer_vision") {

            $url = site_url() . "admin/dashboard/computer_vision?module_id=" . $module_data->module_id;
        }

        if ($module_data->module_type == "data_upload") {
            $url = site_url() . "admin/dashboard/data_upload?module_id=" . $module_data->module_id;
        }

        if ($module_data->module_type == "form_via_form") {


            /* //@kiran@01052024 - code committed kiran designx 
            if(!empty($module_data->expiry_date) && $this->user_role > 2){
                $is_expire = $this->Sitefunction->CheckExpireDate($module_data->expiry_date);
                if($is_expire){
                    redirect("admin/dashboard");die();
                }
            } */
            if ($module_data->is_aggregator) {
                $url = site_url() . "admin/dashboard/aggregator?module_id=" . $module_data->module_id;
            } else if (isset($view_type) && $view_type == 'iframeview') {
                $url = site_url() . "admin/dashboard/form_via_form?module_id=" . $module_data->module_id . "&view_type=iframeview";
            } else if ($module_data->selected_tabweb_id && $this->user_role > 2) {
                $url = $this->ModuleModel->checkSelectedTabPage($module_data);
            } else {
                $url = site_url() . "admin/dashboard/form_via_form?module_id=" . $module_data->module_id;
                //@kiran@05092024 && @kiran@22012025 - Feature : Default Dashboard Icon to be hidden if the dashboard URL is not Entered in config//@kiran@17092024 - Hero condition added
                $isHero = parse_url(base_url(), PHP_URL_HOST);
                // if ($isHero == 'dfos.azurewebsites.net'):
                if ($isHero == HERO_URL):
                    $checkDasURLQ = $this->db->query("SELECT modules_url_id FROM modules_url WHERE (button_url_type = '0') AND url_status = '1' AND module_id = {$module_data->module_id}");
                else:
                    $checkDasURLQ = $this->db->query("SELECT modules_url_id FROM modules_url WHERE (button_url_type = '0' || button_url_type = '1') AND url_status = '1' AND module_id = {$module_data->module_id}");
                endif;
                if ($checkDasURLQ->num_rows() == 0) {
                    if ($this->user_role == 3 || $this->user_role == 5) { //User,Normal Admin
                        $url = site_url() . "admin/web/formviaform/main/formlist";
                    } else if ($this->user_role == 2 || $this->user_role == 7) { //Companyadmin,ITadmin
                        //$url = site_url(). "admin/formviaform/gui/flow";  //@kiran@10052025
                        //@kiran@10052025 - Bug-QA UAT - Module Admin purpose - If we select three modules for admin purpose and leave one module out of four, user is unable to open that left out module
                        $isModuleAdmin = $this->UrlAccessModel->isModuleAssigned(["module_id" => $module_data->module_id]);
                        if ($isModuleAdmin) {
                            $url = site_url() . "admin/formviaform/gui/flow";
                        } else {
                            $url = site_url() . "admin/web/formviaform/main/formlist";
                        }
                        //end@kiran@10052025
                    }
                }
                //End@kiran@22012025
            }
        }

        if ($module_data->module_type == "raasta") {
            $url = site_url() . "admin/dashboard/raasta?module_id=" . $module_data->module_id;
        }

        if ($module_data->module_type == "things_connect_performance") {
            $module_data_url = $this->SitefunctionIot->get_data_by_id("modules_url", "module_id", $module_data->module_id, "modules_url_id,url,height,title,url_status", array("url_status" => "1"));

            $external_url = $this->SitefunctionIot->get_data_by_id("modules_url", "module_id", $module_data->module_id, "modules_url_id,url,height,title,url_status", array("url_status" => "1"))[0] ?? "";
            if (!empty($external_url)) {
                $url = site_url() . "admin/things/connect/external/dashboard/" . $external_url->modules_url_id;
            } else {
                $dashboard_data = $this->ThingsConnectModel->getDashboardList($module_data->module_id, $this->company_id);
                $active_dashboard = !empty($dashboard_data) ? $dashboard_data[0] : array();
                if (!empty($active_dashboard)) {
                    $dashboard_id = $active_dashboard->dashboard_id ?? 0;
                    if ($dashboard_id == 5 || $dashboard_id == 9) {
                        $url = site_url() . "admin/audit/dashboard?module_id=" . $module_data->module_id . "&type=audit";
                        // $url = site_url()."admin/dashboard/iot?module_id=".$module_data->module_id."&view_type=dashboard";
                    }
                    if ($dashboard_id == 4) {
                        $url = site_url() . "admin/dashboard/things_connect?module_id=" . $module_data->module_id . "&dashboard=performance";
                    }
                    if ($dashboard_id == 1) {
                        $url = site_url() . "admin/dashboard/things_connect/shop/dashboard?module_id=" . $module_data->module_id;
                    }
                    if ($dashboard_id == 6) {
                        $url = site_url() . "admin/things_connect/textile/dashboard?module_id=" . $module_data->module_id;
                    }
                } else {
                    $url = site_url() . "admin/audit/dashboard?module_id=" . $module_data->module_id . "&type=audit";
                    // $url = site_url() . "admin/dashboard/things_connect?module_id=" . $module_data->module_id;
                }
            }
        }
        if ($module_data->module_type == "opd") {
            $url = site_url() . "admin/dashboard/opd?module_id=" . $module_data->module_id;
        }
        if ($module_data->module_type == "general_module") {
            if ($this->user_role == 2) {
                $url = site_url() . "admin/users";
            } else if ($this->user_role == 5) {
                $url = site_url() . "admin/department/list";
            } else {
                $url = site_url() . "admin/location/list";
            }
        }
        if ($module_data->module_type == "hectos") {
            $url = site_url() . "admin/device/type/list";
        }
        if ($module_data->module_type == "IOT") {
            $url = site_url() . "admin/iot/location/list";
        }

        if ($module_data->module_type == "assets_management") {
            $url = site_url() . "admin/dashboard/assets_management?module_id=" . $module_data->module_id;
        }

        if ($module_data->module_type == "ttat") {
            $url = site_url() . "admin/ttat/dashboard?module_id=" . $module_data->module_id;
        }

        if ($module_data->module_type == "facility_reservations") {
            $url = site_url() . "admin/facilities";
        }
        
        $module_session = $this->session->userdata("is_user_logged_in");
        $module_session['module_id'] = strip_tags($module_data->module_id);
        $module_session['module_insert_id'] = strip_tags($module_data->module_id);
        $module_session['module_name'] = strip_tags($module_data->module_name);
        $module_session['module_type'] = strip_tags($module_data->module_type);
        $module_session['module_group_id'] = strip_tags($module_data->module_group_id);
        $module_session['is_plant_asset'] = strip_tags($module_data->is_plant_asset);
        $module_session['is_aggregator'] = strip_tags($module_data->is_aggregator);
        $module_session['module_weld_dashboard'] = strip_tags($module_data->weld_insight_status);
        $module_session['selected_module'] = strip_tags($module_data->module_type);

        if ($this->user_role == 3) {
            if ($module_data->module_type == "audit") {
                // $url = site_url()."admin/audit/myaudit/list";
            } else if ($module_data->module_type == "tags") {
                $url = site_url() . "admin/tags/audit/list";
            } else if ($module_data->module_type == "material_management") {
                $url = site_url() . "admin/dash/material/location/list";
            } else if ($module_data->module_type == "training_videos") {
                $url = site_url() . "admin/training_video/list";
            } else if ($module_data->module_type == "records") {
                $url = site_url() . "admin/records/audit/myaudit/list";
            } else if ($module_data->module_type == "question_audit") {
                $url = site_url() . "admin/question/audit/todays/checkpoint";
            } else if ($module_data->module_type == "assets_management") {
                $url = site_url() . "admin/assetsmanagement/resource/list";
            } else if ($module_data->module_type == "form_via_form") {
                // new change
                if ($module_data->dashboard_style == 3) {
                    $url = site_url() . "admin/web/formviaform/main/formlist";
                    // $api_url  = site_url() . "api/v2/formviaform/mainform/list?user_id=" . $this->user_id . "&module_id=" . $module_data->module_id;
                    // // echo $api_url;exit();
                    // $form_list = $this->Sitefunction->callAPI("GET", $api_url, "", $this->Authorization);

                    // $fvf_main_form_id = !empty($form_list) ? $form_list[0]->fvf_main_form_id : 0;
                    // $url = site_url()."admin/web/formviaform/main/formfields/".$fvf_main_form_id;
                } else {
                    // $url = site_url()."admin/web/formviaform/main/formlist";
                }
            } else if ($module_data->module_type == "ttat") {
                $url = site_url() . "admin/ttat/dashboard?module_id=" . $module_data->module_id;
            } else if ($module_data->module_type == "mom") {
                // $url = site_url()."admin/mom/web/meetings";
            } else if ($module_data->module_type == "facility_reservations") {
                $url = site_url() . "admin/facilities/web/reservations";
            } else {
                $url = site_url() . "admin/audit/myaudit/list";
            }
        }

        if ($module_data->module_type == "facility_reservations" && $this->user_role > 2) {
            $url = $this->ModuleModel->checkSelectedTabPage($module_data);
        }
        #Save-selected module id
        $this->User->setSessionModuleId($this->user_id, $module_data->module_id);
        #End
        $this->session->set_userdata('is_user_logged_in', $module_session);

        //@mitesh@mixpanel
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Module Click',
            array(
                "Module Name" => $module_session['module_name'],
                "Module Id" => $module_session['module_id']
            )
        );

        //@mitesh@01092026#Announcements - show module-scoped popup after module selection
        if (function_exists('enable_module_announcement_popup')) {
            enable_module_announcement_popup($module_id);
        }

        redirect($url);
    }
    public function moduleAggregatorDashboard()
    {
        // echo "Aggregator Dashboard working on it....<br>";
        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
        $array_arg = array("company_id" => $this->company_id, "user_type" => $user_data->user_type, "module_type" => "form_via_form", "user_modules" => $user_data->user_modules);
        $this->data['module_list'] = $this->ModuleModel->getAssignedModule($array_arg);
        $this->data['module_id'] = !empty($this->data['module_list']) ? $this->data['module_list'][0]->module_id : '0';
        $module_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $this->data['module_id']);
        $module_session = $this->session->userdata("is_user_logged_in");
        $module_session['module_id'] = $module_data->module_id;
        $module_session['module_insert_id'] = $module_data->module_id;
        $module_session['module_name'] = $module_data->module_name;
        $module_session['module_type'] = $module_data->module_type;
        $module_session['module_group_id'] = $module_data->module_group_id;
        $module_session['is_plant_asset'] = $module_data->is_plant_asset;

        //new
        $module_session['selected_module'] = $module_data->module_type;
        $this->session->set_userdata('is_user_logged_in', $module_session);
        $this->load->view("dashboard/aggregator_dashboard", $this->data);
        // echo "<pre>";print_r($module_list);
    }

    public function modulePrefixList()
    {
        $mp_id = $this->input->get("mp_id");
        if ($mp_id != '') {
            $data['edit_data'] = $this->ModuleModel->getModulePrefixIdWiseData($mp_id);
            $data['mp_id'] = $mp_id;
        }

        $data['module_list'] = $this->ModuleModel->getAssignedModuleDash($this->company_id);
        $data['module_pList'] = $this->ModuleModel->getModuleWisePrefixList($this->company_id);
        $this->load->view('module/module_prefix_list', $data);
    }

    public function modulePrefix_add()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $id = $this->input->post("mp_id");

        if ($_POST['prefix'] == '') {
            redirect($url);
            die();
        }

        $insertData = $_POST;
        $already = "";
        if ($id == '') {
            $already = $this->ModuleModel->checkPrefixAlreadyExitsForModule("module_prefix", 'module_id', $_POST['module_id']);
        }

        if ($already != '') {
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($url);
            die();
        }

        if ($id != '') {
            $updateData['prefix'] = $_POST['prefix'];
            $updateData['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("module_prefix", "id", $id, $updateData);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect("admin/module/prefix/list");
        } else {
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("module_prefix", $insertData);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect($url);
    }

    public function moduleSelectionFromSchedule()
    {
        $module_id = $this->input->get("module_id");
        $checksheet_id = $this->input->get("checksheet_id");
        $schedule_id = $this->input->get("schedule_id");
        $schedule_date = $this->input->get("schedule_date");
        $module_id = $module_id ? $module_id : 1;

        if ($module_id && $schedule_id && $schedule_date) {
            $module_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $module_id);
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_session['module_id'] = $module_data->module_id;
            $module_session['module_insert_id'] = $module_data->module_id;
            $module_session['module_name'] = $module_data->module_name;
            $module_session['module_type'] = $module_data->module_type;
            $module_session['module_group_id'] = $module_data->module_group_id;
            $module_session['is_plant_asset'] = $module_data->is_plant_asset;
            $module_session['selected_module'] = $module_data->module_type;
            $this->session->set_userdata('is_user_logged_in', $module_session);

            $url = site_url() . "admin/questionwise/audit/question/list?schedule_id=" . $schedule_id . "&schedule_date=" . $schedule_date;
            if ($module_data->module_type != "question_audit") {
                $url = site_url() . "admin/audit/question/list?schedule_id=" . $schedule_id . "&checksheet_id=" . $checksheet_id . "&schedule_date=" . $schedule_date;
            }

            redirect($url);
        }
    }

    /* New changes - 21/12//2020 */
    public function moduleNew_list()
    {
        $module_id = $this->input->get("module_id");
        if ($module_id) {
            $edit_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $module_id);
            $data['edit_data'] = $edit_data;
            $data['module_id'] = $module_id;
        }

        $user_modules = '';
        if ($this->user_role == 5) {
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
            $user_modules = $user_data->user_modules;
        }

        $module_list = $this->ModuleModel->getModulesForCompanyAdmin(array('id' => $this->company_id, 'user_modules' => $user_modules));
        $data['moduletype_list'] = $this->CommonConnectionModel->getTableData("module_static");
        // vipin@28sep2023
        $data['moduledepartment_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_department_master", "company_id", $this->company_id);
        $data['userlist'] = $this->ModuleModel->getUserListModules($this->company_id);
        $data['material_list'] = $this->Sitefunction->getIdWiseDataAllData("materials_new", "company_id", $this->company_id);
        $data['module_list'] = $module_list;
        $data['iot_report'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_list", "report_status", "1", "*", array("module_type" => "audit", "deleted_at" => "0000-00-00 00:00:00"));

        //@mitesh@30102024
        //$token = generate_csrf_token("custom_csrf_token_module_list");
        //$data['csrf'] = $token;

        $this->load->view("module/module_new/list", $data);
    }

    public function getModuleReport()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        // $this->data['report_list'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_list","report_status","1","*",array("module_type"=>"things_connect_performance","deleted_at"=>"0000-00-00 00:00:00"));

        $this->data['report_list'] = $this->ModuleModel->get_iot_report_list($module_id);
        // echo $this->db->last_query();
        // echo "<pre>";print_r($this->data['report_list']);exit();

        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_label", "module_id", $module_id, "*", array("deleted_at" => "0000-00-00 00:00:00"), "id", "ASC");
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/report_modal", $this->data);
    }

    public function getMaterialReport()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['report_list'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_list", "report_status", "1", "*", array("module_type" => "material_management", "deleted_at" => "0000-00-00 00:00:00"));
        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_label", "module_id", $module_id, "*", array("deleted_at" => "0000-00-00 00:00:00", "report_type" => "material_management"));
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/report_modal", $this->data);
    }

    public function getFormReport()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['report_list'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_list", "report_status", "1", "*", array("module_type" => "form_via_form", "deleted_at" => "0000-00-00 00:00:00"));
        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_label", "module_id", $module_id, "*", array("deleted_at" => "0000-00-00 00:00:00", "report_type" => "form_via_form"),"id","ASC");
        // @Nilesh@03032026#get user list module base 

        $this->db->select("user_id,CONCAT(firstname,' ',lastname) AS username");
        $this->db->from('users');
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("user_status", 0);

        // The third parameter 'FALSE' prevents CI from escaping the string
        $this->db->where("FIND_IN_SET('$module_id', user_modules) >", 0, FALSE);

        $query = $this->db->get();
        $this->data['module_users'] = $query->result();
        $this->data['report_type'] = 'form_via_form';
        // echo "<pre>";print_r($this->data['module_users']);exit();
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/report_modal", $this->data);
    }
    public function get_consumption_setting()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['module_id'] = $module_id;
        $this->data['location_list'] = $this->IOTModel->moduleWiseLoction($module_id);
        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_counsumption_setting", "module_id", $module_id);
        //echo "<pre>";print_r($this->data['location_list']);exit();
        $this->load->view("module/module_new/consumption_setting_model", $this->data);
    }
    public function delete_setting()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->SitefunctionIot->deleteData("tbl_counsuption_location_taglist", "row_id", $id);
            $this->SitefunctionIot->deleteData("tbl_counsumption_setting", "id", $id);
        }
    }
    public function get_tag_data()
    {
        $location_id = $this->input->get("location_id");
        $tag_list = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "*", array("parameter_name" => "counter", "deleted_at" => "0000-00-00 00:00:00"));
        $counter_option = $boolean_option = '<option value="">Select Tag</option>';
        if (!empty($tag_list)) {
            foreach ($tag_list as $tk => $tr) {
                $counter_option .= '<option value="' . $tr->tag_id . '" >' . $tr->tag_type . '</option>';
            }
        }
        $boolean_list = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "*", array("parameter_name" => "boolean", "deleted_at" => "0000-00-00 00:00:00"));
        if (!empty($boolean_list)) {
            foreach ($boolean_list as $bk => $br) {
                $boolean_option .= '<option value="' . $br->tag_id . '" >' . $br->tag_type . '</option>';
            }
        }
        echo json_encode(array("counter_option" => $counter_option, "boolean_option" => $boolean_option));
        exit();
    }
    public function addConsumptionSetting()
    {
        $module_id = $this->input->post('module_id');
        $location_id = $this->input->post('location_id');
        $tag_id1 = $this->input->post('tag_id1');
        $tag_id2 = $this->input->post('tag_id2');
        $tag_id3 = $this->input->post('tag_id3');
        $tag_id4 = $this->input->post('tag_id4');
        $tag_id5 = $this->input->post('tag_id5');
        $tag_id6 = $this->input->post('tag_id6');
        $tag_id7 = $this->input->post('tag_id7');
        $tag_id8 = $this->input->post('tag_id8');
        $tag_id9 = $this->input->post('tag_id9');
        $tag_id10 = $this->input->post('tag_id10');
        if (!empty($module_id) && !empty($location_id)) {
            foreach ($location_id as $key => $lid) {
                $tag1 = $tag_id1[$key] ?? '';
                $tag2 = $tag_id2[$key] ?? '';
                $tag3 = $tag_id3[$key] ?? '';
                $tag4 = $tag_id4[$key] ?? '';
                $tag5 = $tag_id5[$key] ?? '';
                $tag6 = $tag_id6[$key] ?? '';
                $tag7 = $tag_id7[$key] ?? '';
                $tag8 = $tag_id8[$key] ?? '';
                $tag9 = $tag_id9[$key] ?? '';
                $tag10 = $tag_id10[$key] ?? '';
                $this->SitefunctionIot->deleteData("tbl_counsuption_location_taglist", "location_id", $lid);
                $cheCon = $this->SitefunctionIot->get_data_by_id("tbl_counsumption_setting", "module_id", $module_id, "*", array("location_id" => $lid), "", "", "", "row");
                $row_id = !empty($cheCon) && $cheCon->id > 0 ? $cheCon->id : 0;
                if ($row_id <= 0) {
                    $insert_arr = array("module_id" => $module_id, "location_id" => $lid, "created_at" => CURRENT_DATETIME, "updated_at" => CURRENT_DATETIME);
                    $row_id = $this->SitefunctionIot->insertData("tbl_counsumption_setting", $insert_arr);
                }
                if ($tag1 != '') {
                    $insert1 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag1, "column_index" => 1, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert1);
                }
                if ($tag2 != '') {
                    $insert2 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag2, "column_index" => 2, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert2);
                }
                if ($tag3 != '') {
                    $insert3 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag3, "column_index" => 3, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert3);
                }
                if ($tag4 != '') {
                    $insert4 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag4, "column_index" => 4, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert4);
                }
                if ($tag5 != '') {
                    $insert5 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag5, "column_index" => 5, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert5);
                }
                if ($tag6 != '') {
                    $insert6 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag6, "column_index" => 6, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert6);
                }
                if ($tag7 != '') {
                    $insert7 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag7, "column_index" => 7, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert7);
                }
                if ($tag8 != '') {
                    $insert8 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag8, "column_index" => 8, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert8);
                }
                if ($tag9 != '') {
                    $insert9 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag9, "column_index" => 9, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert9);
                }
                if ($tag10 != '') {
                    $insert10 = array("row_id" => $row_id, "location_id" => $lid, "tag_id" => $tag10, "column_index" => 10, "created_at" => CURRENT_DATETIME);
                    $this->SitefunctionIot->insertData("tbl_counsuption_location_taglist", $insert10);
                }
            }
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        } else {
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function getModuleDashboard()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['dashboard_list'] = $this->SitefunctionIot->get_data_by_id("tbl_things_connect_dashboard_list", "dashboard_status", "1", "*", array("deleted_at" => "0000-00-00 00:00:00"), "dashboard_id", "ASC");
        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_things_connect_dashboard_labels", "module_id", $module_id, "*", array("deleted_at" => "0000-00-00 00:00:00"), "id", "ASC");
        // echo "<pre>";print_r($this->data['edit_data']);exit();
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/dashboard_modal", $this->data);
    }
    public function addModuleDashboard()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post('module_id');
        $report_status = $this->input->post('report_status');
        $dashboard_id = $this->input->post('dashboard_id');
        $dashboard_disp_name = $this->input->post('dashboard_disp_name');
        $dashboard_back_color = $this->input->post('dashboard_back_color');
        $dashboard_order = $this->input->post('dashboard_order');

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        $id = $this->input->post("id");
        if (!$module_id) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER'], 'refresh');
            return false;
        }
        if (!empty($dashboard_id) && !empty($dashboard_id)) {
            foreach ($dashboard_id as $rkey => $did) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "module_id" => $module_id,
                    "dashboard_id" => $did,
                    "dashboard_disp_name" => !empty($dashboard_disp_name[$rkey]) ? $dashboard_disp_name[$rkey] : '',
                    "dashboard_status" => !empty($report_status[$rkey]) && $report_status[$rkey] == 'on' ? '1' : '0',
                    "dashboard_order" => !empty($dashboard_order[$rkey]) ? $dashboard_order[$rkey] : '0',
                    "dashboard_color" => !empty($dashboard_back_color[$rkey]) ? $dashboard_back_color[$rkey] : '#FFFFFF',
                    "updated_at" => CURRENT_DATETIME
                );
                if (!empty($id[$rkey]) && $id[$rkey] > 0) {
                    $this->Sitefunction->updateData("tbl_things_connect_dashboard_labels", "id", $id[$rkey], $dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully.');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_things_connect_dashboard_labels", $dataArray);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteDashboard()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_things_connect_dashboard_labels", "id", $id);
        }
    }
    public function addThingsReport()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post('module_id');
        $report_status = $this->input->post('report_status');
        $report_id = $this->input->post('report_id');
        $report_name = $this->input->post('report_name');
        $id = $this->input->post("id");

        // @Nilesh@03032026#get user_ids base report
        $user_ids = $this->input->post('user_ids');

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER'], 'refresh');
            return false;
        }
        $module_data = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        // $module_type = $module_data->module_type == 'form_via_form' ? 'form_via_form' : 'things_connect_performance';
        // $module_type = $module_data->module_type;


        if (!empty($report_id) && !empty($report_name)) {
            foreach ($report_id as $rkey => $rid) {
                $report_data = $this->Sitefunction->getIdWiseData("tbl_iot_report_list", "id", $rid);
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "module_id" => $module_id,
                    "report_id" => $rid,
                    "report_name" => !empty($report_name[$rkey]) ? $report_name[$rkey] : '',
                    "report_status" => !empty($report_status[$rkey]) && $report_status[$rkey] == 'on' ? '1' : '0',
                    "report_type" => $report_data->module_type ?? 'audit',
                    "user_ids" => isset($user_ids[$rkey]) ? implode(',', $user_ids[$rkey]) : '', // @Nilesh@03032026#store users ids for access
                    "updated_at" => CURRENT_DATETIME
                );
                if (!empty($id[$rkey]) && $id[$rkey] > 0) {
                    $this->Sitefunction->updateData("tbl_iot_report_label", "id", $id[$rkey], $dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully.');

                    //@kiran@14052025 - Improvement - Store Log Default Report Changes at Module level #ActivityLog-start
                    $logData = [
                        "action" => "update",
                        "table_name" => "tbl_iot_report_label",
                        "table_id" => $id[$rkey],
                        "additional_data" => "module_id = $module_id,report_id=$rid",
                        "log_type" => 'phpreport_update',
                        "existing_entry" => $report_data ? json_encode($report_data) : ''
                    ];
                    $this->ActivityLogModel->log_activity($logData);
                    #ActivityLog-end

                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $inserted_id = $this->Sitefunction->insertData("tbl_iot_report_label", $dataArray);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');

                    //@kiran@14052025 - Improvement - Store Log Default Report Changes at Module level #ActivityLog-start
                    $logData = [
                        "action" => "insert",
                        "table_name" => "tbl_iot_report_label",
                        "table_id" => $inserted_id,
                        "additional_data" => "module_id = $module_id,report_id=$rid",
                        "log_type" => 'phpreport_insert'
                    ];
                    $this->ActivityLogModel->log_activity($logData);
                    #ActivityLog-end

                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function UpdateResourceOrder()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $machine_map_id = $this->input->post('machine_map_id');
        $resource_order = $this->input->post('resource_order');
        $form_status = $this->input->post('form_status');
        $form_id = $this->input->post('form_id');
        // @Nilesh@18072024##-map machine to planning status
        $location_id = $this->input->post('location_id');
        $planning_status = $this->input->post("planning_status");
        // end
        if (!empty($machine_map_id) && !empty($resource_order)) {
            foreach ($machine_map_id as $map_key => $map_id) {
                $machine_array = array();
                $dataArray['machine_order'] = !empty($resource_order[$map_key]) ? $resource_order[$map_key] : 0;
                // $dataArray['form_status'] = !empty($form_status[$map_key]) ? $form_status[$map_key] : 0;
                // $dataArray['form_id'] = !empty($form_id[$map_key]) ? $form_id[$map_key] : 0;
                $this->Sitefunction->updateData("machine_maps", "machine_map_id", $map_id, $dataArray);
                if (!empty($location_id[$map_key]) && $location_id[$map_key] > 0) {
                    // $machine_array['planning_status'] = !empty($planning_status[$map_key]) && $planning_status[$map_key] == 1 ? 1 : 0;
                    //    echo"<pre>"; print_r($dataArray);
                    // $this->SitefunctionIot->updateData("locations", "location_id", $location_id[$map_key], $machine_array);
                }
                $this->session->set_flashdata('success', 'Updated Successfully.');
            }
        } else {
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addIOTReport()
    {
        $module_id = $this->input->post('module_id');
        $report_id = $this->input->post('report_id');
        $report_name = $this->input->post('report_name');
        $id = $this->input->post("id");
        if (!$module_id) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER'], 'refresh');
            return false;
        }
        if (!empty($report_id) && !empty($report_name)) {
            foreach ($report_id as $rkey => $rid) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "module_id" => $module_id,
                    "report_id" => $rid,
                    "report_name" => !empty($report_name[$rkey]) ? $report_name[$rkey] : '',
                    "report_status" => "1",
                    "report_type" => "audit",
                    "updated_at" => CURRENT_DATETIME
                );
                if (!empty($id[$rkey]) && $id[$rkey] > 0) {
                    $this->Sitefunction->updateData("tbl_iot_report_label", "id", $id[$rkey], $dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully.');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_iot_report_label", $dataArray);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteIOT()
    {
        $id = $this->input->get("id");
        if ($id) {
            $data = $this->Sitefunction->fetchDataSingleRow("tbl_iot_report_label", ["id" => $id]);
            if ($data) {
                $this->Sitefunction->deleteData("tbl_iot_report_label", "id", $id);
                //@kiran@14052025 - Improvement - Store Log Default Report Changes at Module level  #ActivityLog-start
                $logData = [
                    "action" => "delete",
                    "table_name" => "tbl_iot_report_label",
                    "table_id" => $id,
                    "additional_data" => "",
                    "log_type" => 'phpreport_delete',
                    "existing_entry" => json_encode($data)
                ];
                $this->ActivityLogModel->log_activity($logData);
                #ActivityLog-end
            }
        }
    }
    public function moduleNew_resource($module_id = 0)
    {

        $this->data['module_id'] = $module_id;
        $this->data['resource_list'] = $this->LocationModel->getLocationList($this->company_id);
        // echo "<pre>";print_r($this->data['resource_list']);exit();
        $this->data['moduleData'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->load->view("module/module_new/resource_list", $this->data);
    }
    public function module_weld_dashboard($module_id = 0)
    {

        $this->data['module_id'] = $module_id;
        $this->data['resource_list'] = $this->LocationModel->getLocationList($this->company_id);
        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_label_config", "module_id", $module_id, "*", array("company_id" => $this->company_id, "deleted_at" => "0000-00-00 00:00:00"));

        // echo "<pre>";print_r($this->data['edit_data']);exit();
        $this->data['moduleData'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->load->view("module/module_new/weld_dashboard_config", $this->data);
    }
    public function getConsumptionTag()
    {
        $resource_id = $this->input->get("resource_id");
        $dataList = array();
        if ($resource_id > 0) {
            $dataList = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $resource_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));
        }
        echo json_encode($dataList);
        exit();
    }
    public function moduleNewresourceList($module_id = 0)
    {

        $this->data['module_id'] = $module_id;
        $this->data['resource_list'] = $this->LocationModel->getLocationList($this->company_id);
        $this->data['moduleData'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->load->view("module/module_new/module_label/resource_list", $this->data);
    }

    public function addModuleReportUsers()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post('module_id');
        $report_name = $this->input->post('report_name');
        $userids = $this->input->post('userids');
        $id = $this->input->post('id');

        if (!empty($report_name) && !empty($userids)) {
            foreach ($report_name as $key => $value) {
                $dataArray = array(
                    'company_id' => $this->company_id,
                    'module_id' => $module_id,
                    'report_type' => $value,
                    'users_ids' => !empty($userids[$key]) ? implode(",", $userids[$key]) : '',
                );
                if (!empty($id[$key]) && $id[$key] > 0) {
                    $dataArray['updated_at'] = CURRENT_DATETIME;
                    $data_insert_id = $this->Sitefunction->updateData("tbl_module_report_users", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully.');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $data_insert_id = $this->Sitefunction->insertData("tbl_module_report_users", $dataArray);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function resourceWiseTag()
    {
        $module_id = $this->input->get("module_id");
        $resource_id = $this->input->get("resource_id");
        $this->data['ank_tags'] = $this->Sitefunction->getIdWiseDataAllData("ank_tags", "resource_id", $resource_id);
        // echo "<pre>";print_r($this->data['ank_tags']);exit();
        $this->data['boolean_tag'] = $this->ModuleModel->getTagListDatatypewise($resource_id);
        $this->data['boolAnalog'] = $this->ModuleModel->newTagList($resource_id);
        $this->data['analogtagList'] = $this->ModuleModel->getTagListDatatypewise($resource_id, 'analog');
        $this->data['counter_tag'] = $this->ModuleModel->getTagListDatatypewise($resource_id, 'counter');
        $this->data['ankTagsLabel'] = $this->ModuleModel->getAnkTagLabel($resource_id, $module_id);
        $this->data['allTag'] = $this->ModuleModel->getAllTagListResourceWise($resource_id);
        // echo $this->db->last_query();exit();

        $this->data['ankTags'] = $this->ModuleModel->getTagListResourceWise($resource_id);
        $this->data['ankTagsAll'] = $this->ModuleModel->getTagListAllType($resource_id, false);
        $this->data['moduleData'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['limit_graph'] = $this->Sitefunction->getIdWiseData("tbl_limit_graph", "resource_id", $resource_id);
        $this->data['ang_edit'] = $this->Sitefunction->getIdWiseDataAllData("ank_tags_label", "resource_id", $resource_id);
        $this->data['label'] = $this->ModuleModel->iotDashboardLabel($resource_id);
        $this->data['graph_label'] = $this->ModuleModel->iotGraphDashboardLabel($resource_id);
        $this->data['graphLabel'] = $this->ModuleModel->getGraphLabel($resource_id, $module_id);
        $this->data['topfill'] = $this->Sitefunction->getIdWiseData("tbl_top_fill_kpi", "resource_id", $resource_id);
        // echo "<pre>";print_r($this->data['topfill']);exit;
        $this->data['module_id'] = $module_id;
        $this->data['resource_id'] = $resource_id;
        $this->data['group_list'] = $this->Sitefunction->getIdWiseDataAllData("module_label_group", "resource_id", $resource_id);
        $this->data['booleanList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_ank_tag_boolean_type", "resource_id", $resource_id);
        $this->data['chart_list'] = $this->ModuleModel->getGroupChartList($module_id, $resource_id);
        // echo "<pre>";print_r($this->data['chart_list']);exit();
        $this->data['resource_list'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        $this->data['labelList'] = $this->ModuleModel->getLabelList($module_id, $resource_id);
        $this->data['booleanLabel'] = $this->Sitefunction->getIdWiseDataAllData("tbl_tag_boolean_kpi", "resource_id", $resource_id);
        $this->data['spcList'] = $this->ModuleModel->getSPCReport($resource_id);
        $this->data['spcListGraph'] = $this->ModuleModel->getSPCReport($resource_id, 'graph');
        // $this->data['unit_graph'] = $this->Sitefunction->getIdWiseDataAllData("tbl_unit_economics_graphs","resource_id",$resource_id);
        $this->data['unit_graph'] = $this->SitefunctionIot->get_data_by_id("tbl_unit_economics_graphs", "resource_id", $resource_id, "*", array("label_type" => "graph"), "id");
        $this->data['unit_kpi'] = $this->SitefunctionIot->get_data_by_id("tbl_unit_economics_graphs", "resource_id", $resource_id, "*", array("label_type" => "kpi"), "id");
        $this->data['boolean_kpi'] = $this->Sitefunction->getIdWiseDataAllData("tbl_boolean_tag_kpi", "resource_id", $resource_id);
        $this->data['status_blink'] = $this->ModuleModel->tagStatusBlikList($resource_id, $module_id);
        $this->data['status_tag'] = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $resource_id, "*", array("parameter_name" => "boolean", "virtual_production_status" => "1", "deleted_at" => "0000-00-00 00:00:00"));
        $this->data['status_kpi_data'] = $this->SitefunctionIot->get_data_by_id("tbl_boolean_status_tag_kpi", "resource_id", $resource_id, "*", array("module_id" => $module_id, "deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
        // echo "<pre>";print_r($this->data['status_tag']);exit;
        $this->load->view("module/module_new/tag_label", $this->data);
    }
    public function resourceWiseKPI($resource_id)
    {
        $module_id = $this->input->get("module_id");

        $this->data['module_id'] = $module_id;
        $this->data['resource_id'] = $resource_id;

        $this->data['resource_list'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        // $this->data['counter_tag'] = $this->ModuleModel->getTagListDatatypewise($resource_id,'counter');
        $this->data['counter_tag'] = $this->ModuleModel->tagListCounterAnalog($resource_id);
        // echo $this->db->last_query();exit();
        $this->data['group_list'] = $this->Sitefunction->getIdWiseDataAllData("module_label_group", "resource_id", $resource_id);
        $this->data['performance_kpi'] = $this->SitefunctionIot->get_data_by_id("tbl_formula_based_kpi", "resource_id", $resource_id, "*", array("module_id" => $module_id, "kpi_type" => "performance", "deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
        $this->data['availablity_kpi'] = $this->SitefunctionIot->get_data_by_id("tbl_formula_based_kpi", "resource_id", $resource_id, "*", array("module_id" => $module_id, "kpi_type" => "availablity", "deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
        $this->data['quality_kpi'] = $this->SitefunctionIot->get_data_by_id("tbl_formula_based_kpi", "resource_id", $resource_id, "*", array("module_id" => $module_id, "kpi_type" => "quality", "deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
        $this->data['oee_kpi'] = $this->SitefunctionIot->get_data_by_id("tbl_formula_based_kpi", "resource_id", $resource_id, "*", array("module_id" => $module_id, "kpi_type" => "oee", "deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
        $this->data['downtime_kpi'] = $this->SitefunctionIot->get_data_by_id("tbl_formula_based_kpi", "resource_id", $resource_id, "*", array("module_id" => $module_id, "kpi_type" => "downtime", "deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
        // echo "<pre>";print_r($this->data['performance_kpi']);exit;
        $this->data['moduleData'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);

        $this->load->view("module/module_new/apq_kpi", $this->data);
    }
    public function addAPQKPI()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $kpi_type = $this->input->post("kpi_type");
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $id = $this->input->post("id");
        $status = $this->input->post("status");
        $mobile_view = $this->input->post("mobile_view");
        $group_id = $this->input->post("group_id");
        $kpi_label = $this->input->post("kpi_label");
        $ideal_production_tag = $this->input->post("ideal_production_tag");
        $actual_production_tag = $this->input->post("actual_production_tag");
        $kpi_order = $this->input->post("kpi_order");
        $top_fill = $this->input->post("top_fill");
        if (!empty($kpi_type) && !empty($module_id) && !empty($resource_id) && !empty($kpi_label)) {
            $dataArray = array(
                "module_id" => $module_id,
                "resource_id" => $resource_id,
                "group_id" => $group_id,
                "kpi_label" => $kpi_label,
                "status" => isset($status) && $status == 'on' ? '1' : '0',
                "mobile_view" => isset($mobile_view) && $mobile_view == 'on' ? '1' : '0',
                "kpi_order" => $kpi_order,
                "kpi_type" => $kpi_type,
                "top_fill" => isset($top_fill) && $top_fill == 'on' ? '1' : '0',
                "updated_at" => CURRENT_DATETIME
            );
            if (isset($kpi_type) && $kpi_type == 'performance') {
                $dataArray['actual_production_tag'] = $actual_production_tag;
                $dataArray['ideal_production_tag'] = $ideal_production_tag;
            }
            if (isset($kpi_type) && $kpi_type == 'availablity') {
                $dataArray['actual_production_tag'] = $actual_production_tag;
            }
            if (isset($kpi_type) && $kpi_type == 'quality') {
                $dataArray['actual_production_tag'] = $actual_production_tag;
            }

            if (isset($id) && $id > 0) {
                $status = $this->Sitefunction->updateData("tbl_formula_based_kpi", "kpi_id", $id, $dataArray);
                $this->session->set_flashdata('success', 'KPI Updated Successfully');
            } else {
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_formula_based_kpi", $dataArray);
                $this->session->set_flashdata('success', 'KPI Added Successfully');
            }
        } else {
            $this->session->set_flashdata('error', 'KPI field must be required!');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function resourceWiseTagEdit()
    {
        $module_id = $this->input->get("module_id");
        $resource_id = $this->input->get("resource_id");
        $this->data['module_id'] = $module_id;
        $this->data['resource_id'] = $resource_id;
        $this->data['boolean_tag'] = $this->ModuleModel->getTagListDatatypewise($resource_id);
        $this->data['moduleData'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['resource_list'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        $this->load->view("module/module_new/module_label/tag_label_add", $this->data);
        // echo $resource_id;exit();
    }
    public function FilterAnkTagsList()
    {
        $module_id = $this->input->get("module_id");
        $resource_id = $this->input->get("resource_id");
        $tag_id = $this->input->get("tag_id");
        // echo "<pre>";print_r($this->input->post());exit();
        $this->data['ank_tags'] = $this->Sitefunction->getIdWiseDataAllData("ank_tags", "resource_id", $resource_id);
        $this->data['group_list'] = $this->Sitefunction->getIdWiseDataAllData("module_label_group", "resource_id", $resource_id);
        $this->data['label'] = $this->ModuleModel->iotDashboardLabel($resource_id, "", $tag_id);
        $this->load->view("module/module_new/tag_label_filter", $this->data);
    }
    public function FilterAnkTagsGraphLabelList()
    {
        $module_id = $this->input->get("module_id");
        $resource_id = $this->input->get("resource_id");
        $tag_id = $this->input->get("tag_id");
        $this->data['ank_tags'] = $this->Sitefunction->getIdWiseDataAllData("ank_tags", "resource_id", $resource_id);
        $this->data['group_list'] = $this->Sitefunction->getIdWiseDataAllData("module_label_group", "resource_id", $resource_id);
        $this->data['graph_label'] = $this->ModuleModel->iotGraphDashboardLabel($resource_id, "", $tag_id);
        $this->load->view("module/module_new/tag_graph_label_filter.php", $this->data);
    }
    public function addKPILabel()
    {
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $label_id = $this->input->post("label_id");
        // echo "<pre>";print_r($this->input->post('label_id'));exit();
        $label_status = $this->input->post("label_status");
        $mobile_view = $this->input->post("mobile_view");
        $label_topfill = $this->input->post("label_topfill");
        $group_id = $this->input->post("group_id");
        $tag_id = $this->input->post("tag_id");
        $label_name = $this->input->post("label_name");
        $tag_dashboard_status = $this->input->post("tag_dashboard_status");
        $label_name_dashboard = $this->input->post("label_name_dashboard");
        $label_name_avg = $this->input->post("label_name_avg");
        $label_name_max = $this->input->post("label_name_max");
        $label_name_min = $this->input->post("label_name_min");
        $label_order = $this->input->post("label_order");
        $label_rul = $this->input->post("label_rul");
        $label_limit = $this->input->post("label_limit");
        $upper_limit = $this->input->post("upper_limit");
        $lowar_limit_per = $this->input->post("lowar_limit_per");
        $uppar_limit_per = $this->input->post("uppar_limit_per");
        $resize = $this->input->post("resize");
        $is_alarm = $this->input->post("is_alarm");
        $is_live = $this->input->post("is_live");
        $tag_label_status = $this->input->post("tag_label_status");
        $tag_avg_status = $this->input->post("tag_avg_status");
        $tag_max_status = $this->input->post("tag_max_status");
        $tag_min_status = $this->input->post("tag_min_status");
        $tags = $this->input->post("tags");
        $default_label = $this->input->post("default_label");

        if (!empty($module_id) && !empty($tag_id)) {
            foreach ($tag_id as $key_id => $row_id) {
                if (!empty($row_id) && $row_id > 0) {
                    $dataArray = array(
                        "tag_id" => $row_id,
                        "resource_id" => $resource_id,
                        "module_id" => isset($module_id) ? $module_id : '',
                        "group_id" => isset($group_id[$key_id]) ? $group_id[$key_id] : 0,
                        "default_label" => isset($default_label[$key_id]) ? $default_label[$key_id] : '',
                        "tag_dashboard" => isset($label_name[$key_id]) ? $label_name[$key_id] : 0,
                        "tag_dashboard_status" => isset($tag_dashboard_status[$key_id]) && $tag_dashboard_status[$key_id] == 'on' ? '1' : '0',
                        "tag_label" => isset($label_name_dashboard[$key_id]) ? $label_name_dashboard[$key_id] : '',
                        "tag_label_status" => isset($tag_label_status[$key_id]) && $tag_label_status[$key_id] == 'on' ? '1' : '0',
                        "tag_avg" => isset($label_name_avg[$key_id]) ? $label_name_avg[$key_id] : '',
                        "tag_avg_status" => isset($tag_avg_status[$key_id]) && $tag_avg_status[$key_id] == 'on' ? '1' : '0',
                        "tag_max" => isset($label_name_max[$key_id]) ? $label_name_max[$key_id] : '',
                        "tag_max_status" => isset($tag_max_status[$key_id]) && $tag_max_status[$key_id] == 'on' ? '1' : '0',
                        "tag_min" => isset($label_name_min[$key_id]) ? $label_name_min[$key_id] : '',
                        "tag_min_status" => isset($tag_min_status[$key_id]) && $tag_min_status[$key_id] == 'on' ? '1' : '0',
                        "is_live" => isset($is_live[$key_id]) && $is_live[$key_id] == 'on' ? '1' : '0',
                        "order" => isset($label_order[$key_id]) ? $label_order[$key_id] : '',
                        "tag_link" => isset($label_rul[$key_id]) ? $label_rul[$key_id] : '',
                        "tags" => !empty($tags[$key_id]) ? $tags[$key_id] : '',
                        "label_limit" => !empty($label_limit[$key_id]) ? $label_limit[$key_id] : '0',
                        "label_limit_max" => !empty($upper_limit[$key_id]) ? $upper_limit[$key_id] : '0',
                        "lowar_limit" => !empty($lowar_limit_per[$key_id]) ? $lowar_limit_per[$key_id] : '',
                        "uppar_limit" => !empty($uppar_limit_per[$key_id]) ? $uppar_limit_per[$key_id] : '',
                        "kpi_resize" => !empty($resize[$key_id]) ? $resize[$key_id] : '',
                        "status" => isset($label_status[$key_id]) && $label_status[$key_id] == 'on' ? '1' : '0',
                        "topfill" => isset($label_topfill[$key_id]) && $label_topfill[$key_id] == 'on' ? '1' : '0',
                        "mobile_view" => isset($mobile_view[$key_id]) && $mobile_view[$key_id] == 'on' ? '1' : '0',
                        "isalarm" => isset($is_alarm[$key_id]) && $is_alarm[$key_id] == 'on' ? '1' : '0',
                        "updated_at" => CURRENT_DATETIME
                    );
                    // echo "<pre>";print_r($label_id[$key_id]);exit();
                    // echo $label_id[$row_id];exit();
                    if (isset($label_id[$key_id]) && $label_id[$key_id] > 0) {
                        $status = $this->Sitefunction->updateData("ank_tags_label", "label_id", $label_id[$key_id], $dataArray);
                        $this->session->set_flashdata('success', 'KPI Labels Updated Successfully');
                    } else {

                        $dataArray['module_id'] = $module_id;
                        $dataArray['created_at'] = CURRENT_DATETIME;
                        $this->Sitefunction->insertData("ank_tags_label", $dataArray);
                        $this->session->set_flashdata('success', 'KPI Labels Added Successfully');
                    }
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function tagLabelUpdate()
    {
        // echo "<pre>";
        // print_r($this->input->post());
        // exit();
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $tag_id = $this->input->post("tag_id");
        $label_id = $this->input->post("label_id");
        $default_label = $this->input->post("default_label");
        $label_name = $this->input->post("label_name");
        $label_name_dashboard = $this->input->post("label_name_dashboard");
        $label_name_avg = $this->input->post("label_name_avg");
        $label_name_max = $this->input->post("label_name_max");
        $label_name_min = $this->input->post("label_name_min");
        $label_order = $this->input->post("label_order");
        $label_rul = $this->input->post("label_rul");
        $label_status = $this->input->post("label_status");
        $tag_dashboard_status = $this->input->post("tag_dashboard_status");
        $tag_label_status = $this->input->post("tag_label_status");
        $tag_avg_status = $this->input->post("tag_avg_status");
        $tag_max_status = $this->input->post("tag_max_status");
        $tag_min_status = $this->input->post("tag_min_status");
        $label_limit = $this->input->post("label_limit");
        $upper_limit = $this->input->post("upper_limit");
        $lowar_limit_per = $this->input->post("lowar_limit_per");
        $uppar_limit_per = $this->input->post("uppar_limit_per");
        $label_topfill = $this->input->post("label_topfill");
        $group_id = $this->input->post("group_id");
        $is_alarm = $this->input->post("is_alarm");
        $tags = $this->input->post("tags");
        $resize = $this->input->post("resize");
        $is_live = $this->input->post("is_live");
        $mobile_view = $this->input->post("mobile_view");
        // echo "<pre>";print_r($label_limit);exit();

        if (!empty($module_id) && !empty($tag_id)) {
            foreach ($tag_id as $key_id => $row_id) {
                $dataArray = array(
                    "tag_id" => $row_id,
                    "resource_id" => $resource_id,
                    "module_id" => isset($module_id) ? $module_id : '',
                    "group_id" => isset($group_id[$row_id]) ? $group_id[$row_id] : 0,
                    "default_label" => isset($default_label[$row_id]) ? $default_label[$row_id] : '',
                    "tag_dashboard" => isset($label_name[$row_id]) ? $label_name[$row_id] : 0,
                    "tag_dashboard_status" => isset($tag_dashboard_status[$row_id]) && $tag_dashboard_status[$row_id] == 'on' ? '1' : '0',
                    "tag_label" => isset($label_name_dashboard[$row_id]) ? $label_name_dashboard[$row_id] : '',
                    "tag_label_status" => isset($tag_label_status[$row_id]) && $tag_label_status[$row_id] == 'on' ? '1' : '0',
                    "tag_avg" => isset($label_name_avg[$row_id]) ? $label_name_avg[$row_id] : '',
                    "tag_avg_status" => isset($tag_avg_status[$row_id]) && $tag_avg_status[$row_id] == 'on' ? '1' : '0',
                    "tag_max" => isset($label_name_max[$row_id]) ? $label_name_max[$row_id] : '',
                    "tag_max_status" => isset($tag_max_status[$row_id]) && $tag_max_status[$row_id] == 'on' ? '1' : '0',
                    "tag_min" => isset($label_name_min[$row_id]) ? $label_name_min[$row_id] : '',
                    "tag_min_status" => isset($tag_min_status[$row_id]) && $tag_min_status[$row_id] == 'on' ? '1' : '0',
                    "is_live" => isset($is_live[$row_id]) && $is_live[$row_id] == 'on' ? '1' : '0',
                    "order" => isset($label_order[$row_id]) ? $label_order[$row_id] : '',
                    "tag_link" => isset($label_rul[$row_id]) ? $label_rul[$row_id] : '',
                    "tags" => !empty($tags[$row_id]) ? $tags[$row_id] : '',
                    "label_limit" => !empty($label_limit[$row_id]) ? $label_limit[$row_id] : '0',
                    "label_limit_max" => !empty($upper_limit[$row_id]) ? $upper_limit[$row_id] : '0',
                    "lowar_limit" => !empty($lowar_limit_per[$row_id]) ? $lowar_limit_per[$row_id] : '',
                    "uppar_limit" => !empty($uppar_limit_per[$row_id]) ? $uppar_limit_per[$row_id] : '',
                    "kpi_resize" => !empty($resize[$row_id]) ? $resize[$row_id] : '',
                    "status" => isset($label_status[$row_id]) && $label_status[$row_id] == 'on' ? '1' : '0',
                    "topfill" => isset($label_topfill[$row_id]) && $label_topfill[$row_id] == 'on' ? '1' : '0',
                    "mobile_view" => isset($mobile_view[$row_id]) && $mobile_view[$row_id] == 'on' ? '1' : '0',
                    "isalarm" => isset($is_alarm[$row_id]) && $is_alarm[$row_id] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($label_id[$row_id]) && $label_id[$row_id] > 0) {
                    // echo "<pre>";print_r($dataArray);exit();
                    $status = $this->Sitefunction->updateData("ank_tags_label", "label_id", $label_id[$row_id], $dataArray);
                } else {

                    $dataArray['module_id'] = $module_id;
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    // echo "<pre>";print_r($dataArray);exit();
                    $this->Sitefunction->insertData("ank_tags_label", $dataArray);
                }
                $this->session->set_flashdata('success', 'Labels Updated Successfully');
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addGraphLabel()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $label_id = $this->input->post("label_id");
        $tag_id = $this->input->post("tag_id");
        $label_status = $this->input->post("label_status");
        $mobile_view = $this->input->post("mobile_view");
        $group_id = $this->input->post("group_id");
        $graph_trend_label = $this->input->post("graph_trend_label");
        $graph_trend_label_status = $this->input->post("graph_trend_label_status");
        $graph_trend_label_second = $this->input->post("graph_trend_label_second");
        $graph_trend_label_second_status = $this->input->post("graph_trend_label_second_status");
        $graph_order = $this->input->post("graph_order");
        $tag_link = $this->input->post("tag_link");
        $is_live = $this->input->post("is_live");

        $default_label = $this->input->post("default_label");
        if (!empty($module_id) && !empty($tag_id)) {
            foreach ($tag_id as $key_id => $row_id) {
                $dataArray = array(
                    "tag_id" => $row_id,
                    "resource_id" => $resource_id,
                    "module_id" => $module_id,
                    "group_id" => isset($group_id[$key_id]) ? $group_id[$key_id] : 0,
                    "default_label" => isset($default_label[$key_id]) ? $default_label[$key_id] : '',
                    "graph_trend_label" => isset($graph_trend_label[$key_id]) ? $graph_trend_label[$key_id] : '',
                    "graph_trend_label_status" => isset($graph_trend_label_status[$key_id]) && $graph_trend_label_status[$key_id] == 'on' ? '1' : '0',
                    "graph_trend_label_second" => isset($graph_trend_label_second[$key_id]) ? $graph_trend_label_second[$key_id] : '',
                    "graph_trend_label_second_status" => isset($graph_trend_label_second_status[$key_id]) && $graph_trend_label_second_status[$key_id] == 'on' ? '1' : '0',
                    "graph_order" => isset($graph_order[$key_id]) ? $graph_order[$key_id] : '',
                    "tag_link" => isset($tag_link[$key_id]) ? $tag_link[$key_id] : '',
                    "is_live" => isset($is_live[$key_id]) && $is_live[$key_id] == 'on' ? '1' : '0',
                    "status" => isset($label_status[$key_id]) && $label_status[$key_id] == 'on' ? '1' : '0',
                    "mobile_view" => isset($mobile_view[$key_id]) && $mobile_view[$key_id] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($label_id[$key_id]) && $label_id[$key_id] > 0) {
                    $status = $this->Sitefunction->updateData("ank_tags_graph_label", "label_id", $label_id[$key_id], $dataArray);
                    $this->session->set_flashdata('success', 'Graph Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("ank_tags_graph_label", $dataArray);
                    $this->session->set_flashdata('success', 'Graph Labels Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function graphLabelAdd()
    {
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $label_id = $this->input->post("label_id");
        $tag_id = $this->input->post("tag_id");
        $label_status = $this->input->post("label_status");
        $default_label = $this->input->post("default_label");
        $graph_trend_label = $this->input->post("graph_trend_label");
        $graph_trend_label_status = $this->input->post("graph_trend_label_status");
        $graph_trend_label_second = $this->input->post("graph_trend_label_second");
        $graph_trend_label_second_status = $this->input->post("graph_trend_label_second_status");
        $graph_order = $this->input->post("graph_order");
        $tag_link = $this->input->post("tag_link");
        $group_id = $this->input->post("group_id");
        $is_live = $this->input->post("is_live");
        $mobile_view = $this->input->post("mobile_view");
        // echo "<pre>";print_r($this->input->post());exit();
        if (!empty($module_id) && !empty($tag_id)) {
            foreach ($tag_id as $key_id => $row_id) {
                $dataArray = array(
                    "tag_id" => $row_id,
                    "resource_id" => $resource_id,
                    "module_id" => $module_id,
                    "group_id" => isset($group_id[$row_id]) ? $group_id[$row_id] : 0,
                    "default_label" => isset($default_label[$row_id]) ? $default_label[$row_id] : '',
                    "graph_trend_label" => isset($graph_trend_label[$row_id]) ? $graph_trend_label[$row_id] : '',
                    "graph_trend_label_status" => isset($graph_trend_label_status[$row_id]) && $graph_trend_label_status[$row_id] == 'on' ? '1' : '0',
                    "graph_trend_label_second" => isset($graph_trend_label_second[$row_id]) ? $graph_trend_label_second[$row_id] : '',
                    "graph_trend_label_second_status" => isset($graph_trend_label_second_status[$row_id]) && $graph_trend_label_second_status[$row_id] == 'on' ? '1' : '0',
                    "graph_order" => isset($graph_order[$row_id]) ? $graph_order[$row_id] : '',
                    "tag_link" => isset($tag_link[$row_id]) ? $tag_link[$row_id] : '',
                    "is_live" => isset($is_live[$row_id]) && $is_live[$row_id] == 'on' ? '1' : '0',
                    "status" => isset($label_status[$row_id]) && $label_status[$row_id] == 'on' ? '1' : '0',
                    "mobile_view" => isset($mobile_view[$row_id]) && $mobile_view[$row_id] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($label_id[$row_id]) && $label_id[$row_id] > 0) {
                    $status = $this->Sitefunction->updateData("ank_tags_graph_label", "label_id", $label_id[$row_id], $dataArray);
                } else {

                    // $dataArray['module_id'] = $module_id;
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("ank_tags_graph_label", $dataArray);
                }
                $this->session->set_flashdata('success', 'Labels Updated Successfully');
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addBooleanTag()
    {
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $tag_status = $this->input->post("tag_status");
        $ank_tags = $this->input->post("ank_tags");
        $operator = $this->input->post("operator");
        $tag_val = $this->input->post("tag_val");
        $tag_color = $this->input->post("tag_color");
        $id = $this->input->post("id");
        // echo "<pre>";print_r($this->input->post());exit();
        if (!empty($module_id) && !empty($ank_tags)) {
            foreach ($ank_tags as $key => $row) {
                if (!empty($row) && $row > 0) {
                    $dataArray = array(
                        "module_id" => $module_id,
                        "resource_id" => $resource_id,
                        "tag_id" => $row,
                        "tag_operator" => isset($operator[$key]) ? $operator[$key] : '',
                        "tag_value" => isset($tag_val[$key]) ? $tag_val[$key] : '',
                        "tag_color" => isset($tag_color[$key]) ? $tag_color[$key] : '',
                        "tag_status" => isset($tag_status[$key]) && $tag_status[$key] == 'on' ? '1' : '0',
                        "updated_at" => CURRENT_DATETIME
                    );
                    if (isset($id[$key]) && $id[$key] > 0) {
                        $this->Sitefunction->updateData("tbl_ank_tag_boolean_type", "id", $id[$key], $dataArray);
                        $this->session->set_flashdata('success', 'Updated Successfully');
                    } else {
                        $dataArray['created_at'] = CURRENT_DATETIME;
                        $this->Sitefunction->insertData("tbl_ank_tag_boolean_type", $dataArray);
                        $this->session->set_flashdata('success', 'Added Successfully');
                    }
                } else {
                    $this->session->set_flashdata('error', 'field must be required!');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'Field must be required!');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addBooleanTagLabel()
    {
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $group_id = $this->input->post("group_id");
        $tag_status = $this->input->post("tag_status");
        $mobile_view = $this->input->post("mobile_view");
        $label_topfill = $this->input->post("label_topfill");
        $tag_id = $this->input->post("ank_tags");
        $kpi_label = $this->input->post("kpi_label");
        $operator_type = $this->input->post("operator_type");
        $kpi_val = $this->input->post("kpi_val");
        $if_value = $this->input->post("if_value");
        $if_color = $this->input->post("if_color");
        $else_value = $this->input->post("else_value");
        $else_color = $this->input->post("else_color");
        $kpi_order = $this->input->post("kpi_order");
        $id = $this->input->post("id");
        if (!empty($module_id) && !empty($tag_id)) {
            foreach ($tag_id as $key => $row) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "resource_id" => $resource_id,
                    "tag_id" => $row,
                    "group_id" => isset($group_id[$key]) ? $group_id[$key] : '',
                    "kpi_label" => isset($kpi_label[$key]) ? $kpi_label[$key] : '',
                    "operator_type" => isset($operator_type[$key]) ? $operator_type[$key] : '',
                    "kpi_value" => isset($kpi_val[$key]) ? $kpi_val[$key] : '',
                    "if_value" => isset($if_value[$key]) ? $if_value[$key] : '',
                    "else_kpi_value" => isset($else_value[$key]) ? $else_value[$key] : '',
                    "else_color" => isset($else_color[$key]) ? $else_color[$key] : '',
                    "if_color" => isset($if_color[$key]) ? $if_color[$key] : '',
                    "kpi_order" => isset($kpi_order[$key]) ? $kpi_order[$key] : '',
                    "kpi_status" => isset($tag_status[$key]) && $tag_status[$key] == 'on' ? '1' : '0',
                    "mobile_view" => isset($mobile_view[$key]) && $mobile_view[$key] == 'on' ? '1' : '0',
                    "topfill" => isset($label_topfill[$key]) && $label_topfill[$key] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                // echo "<pre>";print_r($dataArray);exit();
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_tag_boolean_kpi", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_tag_boolean_kpi", $dataArray);
                    $this->session->set_flashdata('success', 'Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addSPC()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $tag_status = $this->input->post("tag_status");
        $mobile_view = $this->input->post("mobile_view");
        $group_id = $this->input->post("group_id");
        $tag_id = $this->input->post("ank_tags");
        $kpi_label = $this->input->post("kpi_label");
        $report_type = $this->input->post("report_type");
        $report_form_type = $this->input->post("report_form_type");
        $id = $this->input->post("id");

        if (!empty($module_id) && !empty($tag_id)) {
            foreach ($tag_id as $key => $row) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "resource_id" => $resource_id,
                    "tag_id" => $row,
                    "group_id" => isset($group_id[$key]) ? $group_id[$key] : '',
                    "spc_label" => isset($kpi_label[$key]) ? $kpi_label[$key] : '',
                    "report_type" => isset($report_type) ? $report_type : 'kpi',
                    "report_form_type" => isset($report_form_type[$key]) ? $report_form_type[$key] : '',
                    "spc_status" => isset($tag_status[$key]) && $tag_status[$key] == 'on' ? '1' : '0',
                    "mobile_view" => isset($mobile_view[$key]) && $mobile_view[$key] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_spc_report_label", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'SPC Report Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_spc_report_label", $dataArray);
                    $this->session->set_flashdata('success', 'SPC Report Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addStatusKPI()
    {
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $top_fill = $this->input->post("top_fill");
        $kpi_status = $this->input->post("kpi_status");
        $mobile_view = $this->input->post("mobile_view");
        $group_id = $this->input->post("group_id");
        $tag_id = $this->input->post("tag_id");
        $kpi_label = $this->input->post("kpi_label");
        $value_0_label = $this->input->post("value_0_label");
        $value_1_label = $this->input->post("value_1_label");
        $value_2_label = $this->input->post("value_2_label");
        $value_3_label = $this->input->post("value_3_label");
        $value_4_label = $this->input->post("value_4_label");

        $id = $this->input->post("id");
        if (!empty($module_id) && !empty($tag_id) && !empty($resource_id)) {
            $dataArray = array(
                "module_id" => $module_id,
                "resource_id" => $resource_id,
                "group_id" => isset($group_id) ? $group_id : 0,
                "tag_id" => $tag_id,
                "kpi_label" => isset($kpi_label) ? $kpi_label : '',
                "top_fill" => isset($top_fill) && $top_fill == 'on' ? '1' : '0',
                "kpi_status" => isset($kpi_status) && $kpi_status == 'on' ? '1' : '0',
                "mobile_view" => isset($mobile_view) && $mobile_view == 'on' ? '1' : '0',
                "value_0_label" => isset($value_0_label) ? $value_0_label : '',
                "value_1_label" => isset($value_1_label) ? $value_1_label : '',
                "value_2_label" => isset($value_2_label) ? $value_2_label : '',
                "value_3_label" => isset($value_3_label) ? $value_3_label : '',
                "value_4_label" => isset($value_4_label) ? $value_4_label : '',
                "updated_at" => CURRENT_DATETIME
            );

            if (isset($id) && $id > 0) {
                $this->SitefunctionIot->updateData("tbl_boolean_status_tag_kpi", "id", $id, $dataArray);
                $this->session->set_flashdata('success', 'Updated Successfully');
            } else {
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->SitefunctionIot->insertData("tbl_boolean_status_tag_kpi", $dataArray);
                $this->session->set_flashdata('success', 'Added Successfully');
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addStatusBlinkTag()
    {
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $label_topfill = $this->input->post("label_topfill");
        $tag_status = $this->input->post("tag_status");
        $mobile_view = $this->input->post("mobile_view");
        $group_id = $this->input->post("group_id");
        $tag_id = $this->input->post("ank_tags");
        $operator_type = $this->input->post("operator_type");
        $kpi_val = $this->input->post("kpi_val");
        $if_value = $this->input->post("if_value");
        $if_color = $this->input->post("if_color");
        $else_value = $this->input->post("else_value");
        $else_color = $this->input->post("else_color");

        $id = $this->input->post("id");
        // echo "<pre>";print_r($this->input->post());exit();
        if (!empty($module_id) && !empty($tag_id) && !empty($resource_id)) {
            $dataArray = array(
                "module_id" => $module_id,
                "resource_id" => $resource_id,
                "tag_id" => $tag_id,
                "group_id" => isset($group_id) ? $group_id : '',
                "operator_type" => isset($operator_type) ? $operator_type : '',
                "kpi_value" => isset($kpi_val) ? $kpi_val : '',
                "if_value" => isset($if_value) ? $if_value : '',
                "else_kpi_value" => isset($else_value) ? $else_value : '',
                "else_color" => isset($else_color) ? $else_color : '',
                "if_color" => isset($if_color) ? $if_color : '',
                // "kpi_order"=> isset($kpi_order[$key]) ? $kpi_order[$key] : '',
                "kpi_status" => isset($tag_status) && $tag_status == 'on' ? '1' : '0',
                "mobile_view" => isset($mobile_view) && $mobile_view == 'on' ? '1' : '0',
                "topfill" => isset($label_topfill) && $label_topfill == 'on' ? '1' : '0',
                "updated_at" => CURRENT_DATETIME
            );

            if (isset($id) && $id > 0) {
                $this->Sitefunction->updateData("tbl_tag_status_blink", "id", $id, $dataArray);
                $this->session->set_flashdata('success', 'Updated Successfully');
            } else {
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_tag_status_blink", $dataArray);
                $this->session->set_flashdata('success', 'Added Successfully');
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteAnkTagboolean()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_ank_tag_boolean_type", "id", $id);
        }
    }
    public function deleteKPILabel()
    {
        $id = $this->input->get("id");
        if ($id) {
            // echo $id;exit;
            $this->Sitefunction->deleteData("ank_tags_label", "label_id", $id);
        }
    }
    public function deleteGraphLabel()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("ank_tags_graph_label", "label_id", $id);
        }
    }
    public function deleteBooleanLabel()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_tag_boolean_kpi", "id", $id);
        }
    }
    public function deletetblOption()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_option_kpi_label", "id", $id);
        }
    }
    public function deleteMainformGraph()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_form_via_form_main_fields_graph", "id", $id);
        }
    }
    public function deleteTagBaseGraph()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_tag_base_graph_label", "id", $id);
        }
    }
    public function deleteMainFromKPI()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_form_via_form_main_fields_kpi", "id", $id);
        }
    }
    public function deleteSpcReport()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_spc_report_label", "id", $id);
        }
    }
    public function moduleNew_update()
    {
        // echo '<pre>';print_r($_REQUEST); echo '</pre>';exit;

        $module_name = trim((string) $this->input->post("module_name"));
        $module_type = $this->input->post("module_type");
        $module_image = $this->input->post("oldmodule_image");
        $module_bgcolor = $this->input->post("module_bgcolor");
        $module_id = $this->input->post("module_id");
        $url = $this->input->post("url");
        $is_iot_tab = $this->input->post("is_iot_tab");
        $selected_tab_id = $this->input->post("selected_tab_id");
        $selected_tabweb_id = $this->input->post("selected_tabweb_id");
        $selected_page_id = $this->input->post("selected_page_id");
        // add module department @29sep2023
        $module_department = $this->input->post("module_department");
        $is_aggregator = $this->input->post("is_aggregator");
        $is_hierarchical_approval = $this->input->post("is_hierarchical_approval");
        $mail_subject = $this->input->post("mail_subject");
        $uploaded_module_image = $this->input->post("module_image"); // @maulik@01012025 - get uploaded image

        //@kiran@30092026 - Deleted module must not open from a direct URL
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));
        
        if (!$module_name || !$module_type) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $array_arg_check = array("table" => "modules", "fieldname" => "module_name", "id" => $module_name, "fieldname2" => "company_id", "id2" => $this->company_id, "fieldnotequal" => "module_id", "fieldnotid" => $module_id);
        $already = $this->CommonConnectionModel->checkAlreadyExitsName($array_arg_check);

        if ($already) {
            $this->session->set_flashdata('error', 'Name already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $update_data = array(
            "module_name" => $module_name,
            "mail_subject" => $mail_subject,
            "module_type" => $module_type,
            "is_iot_tab" => $is_iot_tab ? 1 : 0,
            "selected_tab_id" => $selected_tab_id ?? 1,
            "selected_tabweb_id" => $selected_tabweb_id ?? 1,
            "selected_page_id" => $selected_page_id ?? null,
            "module_department" => $module_department ?? null,
            "module_bgcolor" => $module_bgcolor ?? null,
            "module_image" => $uploaded_module_image ?? '' // @maulik@01012025 - store module image in table
        );

        // echo '<pre>';print_r($uploaded_module_image);exit;
        // @maulik@01012025 ## copy uploaded image to new directory
        $oldImageDir = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module_logos/'; // @maulik@07012025 - ## move folder in company_id folder
        $newImageDir = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-images/';

        // Construct the full paths for the source and destination
        $oldImagePath = $oldImageDir . $uploaded_module_image;
        $newImagePath = $newImageDir . $uploaded_module_image;

        if (file_exists($oldImagePath)) {
            if ($uploaded_module_image) {
                // Ensure the destination directory exists, or create it
                if (!is_dir($newImageDir)) {
                    if (!mkdir($newImageDir, 0777, true)) {
                        error_log("Failed to create directory: $newImageDir");
                        die("Error: Unable to create destination directory.");
                    }
                    $this->createIndexHtml($newImageDir);
                }
                copy($oldImagePath, $newImagePath);
            }
        }

        if ($module_type == 'form_via_form') {
            $update_data['is_aggregator'] = $is_aggregator ?? 0;
        }

        if ($module_type == 'form_via_form') {
            $update_data['is_hierarchical_approval'] = $is_hierarchical_approval ?? 0;
        }

        // commented by maulik@01012025 ## module image upload from already uploaded in super admin 
        //@gunjan@11062024-Module image update code
        // if (isset($_FILES['module_image']) && $_FILES['module_image']) {
        //     $date = date('Y-m-d', strtotime(CURRENT_DATETIME));
        //     $year = date('Y', strtotime($date));
        //     $month = date('m', strtotime($date));
        //     $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-images/';
        //     $argFile = (object)array("fileName" => 'module_image', "upload_path" => $upload_path, "is_date" => 0); //is_date=>1
        //     $audit_temp_image = $this->ImageUpload->imageUploadNew($argFile);
        //     if ($audit_temp_image) {
        //         $update_data['module_image'] = $audit_temp_image;
        //     }
        // } else {
        //     $update_data['module_image'] = $module_image;
        // }
        //@end

        // @maulik module document upload task
        if (isset($_FILES['moduleDocument']) && $_FILES['moduleDocument']) {
            $date = date('Y-m-d', strtotime(CURRENT_DATETIME));
            $year = date('Y', strtotime($date));
            $month = date('m', strtotime($date));
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-documents/';
            $argFile = (object)array("fileName" => 'moduleDocument', "upload_path" => $upload_path, "is_date" => 1); //is_date=>1
            $audit_temp_image = $this->ImageUpload->imageUploadNew($argFile);
            if ($audit_temp_image) {
                $update_data['module_document'] = 'uploads/' . $this->company_id . '/module-documents/' . $year . '/' . $month . '/' . $audit_temp_image ?? '';
            }
        }

        $update_data['url'] = $url; //print_r($update_data);die;
        $updated = $this->CommonConnectionModel->updateData("modules", "module_id", $module_id, $update_data);
        if (!$updated) {
            $this->session->set_flashdata('error', 'Update error.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Updated Successfully');
        // redirect("admin/module/new/list");
        redirect("admin/module/edit/" . $module_id);
    }

    public function moduleNew_delete()
    {
        //@mitesh@04112026 - CSRF is enforced by csrf_protection on this POST. GET must not delete.
        $this->denyModuleDeleteUnlessPost();
        //validateCsrf("custom_csrf_token_module_list");
        $id = $this->Sitefunction->decrypt($this->input->post('module_id'));

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $id, "is_page" => "module"));

        if ($id) {
            //@maulik@mixpanel-11/11/2024
            $moduleData = $this->Sitefunction->fetchData("modules", array("module_id" => $id))[0] ?? "";
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->CommonConnectionModel->updateData("modules", "module_id", $id, $deleteUp);

            //@kiran@08072025 - Remove module id from users.user_admin_modules column on module deletion
            $this->db->query("UPDATE users SET user_admin_modules = TRIM(BOTH ',' FROM REPLACE(CONCAT(',', user_admin_modules, ','), ',$id,', ',')) WHERE FIND_IN_SET($id, user_admin_modules) > 0");
            $this->logModuleDeleted($id, $moduleData);

            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Module Deleted',
                array(
                    "Company ID" =>  $this->company_id,
                    'Module Id' => $id,
                    'Module Name' => $moduleData->module_name
                )
            );

            $this->session->set_flashdata('success', 'Deleted Successfully.');
            // redirect($_SERVER['HTTP_REFERER']);
            redirect(site_url() . '/admin/module/list/new');
        }
    }

    public function moduleURL()
    {
        //@bhavesh@01072025 - module list dropdown based on new design

        $module_id = $this->input->get("module_id");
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
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($module_id) {
            $edit_data = $this->Sitefunction->fetchData("modules_url", array("module_id" => $module_id, "is_button_location" => null));
            $data['edit_data'] = $edit_data;
            $data['module_data'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        }
        $data['module_id'] = $module_id;
        $data['screen_type'] = "module_url";
        $data['active_report'] = 'dashboard';
        $data['module_list'] = $module_list;
        // echo '<pre>';print_r($data); echo '</pre>';exit;
        $this->load->view("module/module_new/module_url", $data);
    }

    // @maulik@16072024 - updated function for store module urls
    public function moduleURLStore()
    {
        $title = $this->input->post("title");
        $url = $this->input->post("url");
        $height = $this->input->post("height");
        $disp_status = $this->input->post("disp_status");
        $disp_new_tab = $this->input->post("disp_new_tab");
        $module_id = $this->input->post("module_id");
        $modules_url_id = $this->input->post("modules_url_id"); // @maulik@16072024 - modules_url_id

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        foreach ($title as $key => $value) {
            $data = array(
                "module_id" => $module_id,
                "title" => $value,
                "url" => $url[$key],
                "height" => $height[$key],
                "url_status" => !empty($disp_status[$key]) ? $disp_status[$key] : '0',
                "disp_new_tab" => !empty($disp_new_tab[$key]) ? $disp_new_tab[$key] : '0',
                "button_url_type" => '0',
                "created_at" => CURRENT_DATETIME,
                "company_id" => $this->company_id //@maulik@11092024 ##botapinewmenu
            );

            if (!empty($modules_url_id[$key])) {
                $this->Sitefunction->updateData("modules_url", "modules_url_id", $modules_url_id[$key], $data);
                $this->session->set_flashdata('success', 'Data updated successfully');
            } else {
                $this->Sitefunction->insertData("modules_url", $data);
                $this->session->set_flashdata('success', 'Data inserted successfully');
            }
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    // end@maulik

    public function moduleURLStore16072024()
    {
        $title = $this->input->post("title");
        $url = $this->input->post("url");
        $height = $this->input->post("height");
        $disp_status = $this->input->post("disp_status");
        $disp_new_tab = $this->input->post("disp_new_tab");
        $module_id = $this->input->post("module_id");

        if (!$module_id) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->Sitefunction->deleteData("modules_url", "module_id", $module_id);
        foreach ($title as $key => $value) {
            $insert_data = array(
                "module_id" => $module_id,
                "title" => $value,
                "url" => $url[$key],
                "height" => $height[$key],
                "url_status" => !empty($disp_status[$key]) ? $disp_status[$key] : '0',
                "disp_new_tab" => !empty($disp_new_tab[$key]) ? $disp_new_tab[$key] : '0',
                "created_at" => CURRENT_DATETIME
            );
            $updated = $this->Sitefunction->insertData("modules_url", $insert_data);
        }

        $this->session->set_flashdata('success', 'Inserted Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function ModuleURLDelete()
    {
        $modules_url_id = $this->input->get("id");
        if ($modules_url_id) {
            $this->Sitefunction->deleteData("modules_url", "modules_url_id", $modules_url_id);
            #ActivityLog-start @Nilesh@05112026 Settings > Link Dashboard delete
            $logData = [
                "action" => "delete",
                "table_name" => "modules_url",
                "table_id" => $modules_url_id,
                "log_type" => 'module_url_delete',
                "additional_data" => "Settings > Link Dashboard & Reports delete, modules_url_id = " . $modules_url_id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            //@maulik@mixpanel-11/11/2024
            $moduleURLData = $this->Sitefunction->fetchData("modules_url", array("modules_url_id" => $modules_url_id), "title")[0] ?? "";

            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Module Dashboard Deleted',
                array(
                    "Company ID" =>  $this->company_id,
                    'Module Dashboard Id' => $modules_url_id,
                    'Module Dashboard Name' => $moduleURLData->title
                )
            );
        }
    }

    public function moduleStatusChange()
    {
        $status = $this->input->post("status");
        $module_id = $this->input->post("module_id");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($module_id != '') {
            $status = $status == 'Enable' ? 0 : 1;
            $data_up = array(
                "module_status" => $status,
            );
            $this->CommonConnectionModel->updateData("modules", "module_id", $module_id, $data_up);

            #ActivityLog-start @kiran@04102024
            $action = $status == 0 ? 'module_status_enabled' : 'module_status_disabled';
            $logData = [
                "action" => $action,
                "table_name" => "modules",
                "table_id" => $module_id,
                "log_type" => 'module_status_change',
                "additional_data" => "Module staus - " . $action,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            if ($action == 'module_status_disabled') {
                //@maulik@mixpanel-11/11/2024
                $moduleData = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id), "module_name")[0] ?? "";

                $this->MixPanelModal->trackActivity(
                    $this->user_id,
                    'Admin - Module Disabled',
                    array(
                        "Company ID" =>  $this->company_id,
                        'Module Id' => $module_id,
                        'Module Name' => $moduleData->module_name
                    )
                );
            }
        }
    }
    public function moduleNotificationStatus()
    {
        $status = $this->input->post("status");
        $module_id = $this->input->post("module_id");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($module_id != '') {
            $status = $status == 'Enable' ? '1' : '0';
            $data_up = array(
                "notification_status" => $status,
            );
            $this->CommonConnectionModel->updateData("modules", "module_id", $module_id, $data_up);

            #ActivityLog-start @kiran@04102024
            $action = $status == 1 ? 'module_notification_status_enabled' : 'module_notification_status_disabled';
            $logData = [
                "action" => $action,
                "table_name" => "modules",
                "table_id" => $module_id,
                "log_type" => 'module_notification_status_change',
                "additional_data" => "Module Notification staus - " . $action,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
    }
    public function moduleDashboardStatusChange()
    {
        $status = $this->input->post("status");
        $module_id = $this->input->post("module_id");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($module_id != '') {
            $status = $status == 'Enable' ? '0' : '1';
            $data_up = array(
                "module_dashboard_status" => $status,
            );
            $this->CommonConnectionModel->updateData("modules", "module_id", $module_id, $data_up);

            #ActivityLog-start @kiran@04102024
            $action = $status == 0 ? 'module_dashboard_status_enabled' : 'module_dashboard_status_disabled';
            $logData = [
                "action" => $action,
                "table_name" => "modules",
                "table_id" => $module_id,
                "log_type" => 'module_dashboard_status_change',
                "additional_data" => "Module dashboard staus - " . $action,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
        $moduleLableList = $this->Sitefunction->getIdWiseDataAllData("dashboard_div_reports", "module_id", $module_id);

        if (empty($moduleLableList) && $moduleLableList == false) {
            $mainLable = $this->Sitefunction->getTableData("dashboard_div_labels");
            if (!empty($mainLable)) {
                $i_counter = 20;
                foreach ($mainLable as $key => $row) {
                    /* to disable status in dashboard configuration
                        only for KPI
                        #vipin@12Apr2023
                    */
                    $div_status = 0;
                    if ($row->element_type == 'KPI') {
                        $div_status = 1;
                    }
                    $dataArray = array(
                        "div_id" => $row->div_id,
                        "div_display_label" => $row->labels,
                        "div_order" => $row->div_id,
                        "div_status" => $div_status,
                        "module_id" => $module_id,
                        "created_at" => CURRENT_DATETIME,
                    );
                    $this->Sitefunction->insertData("dashboard_div_reports", $dataArray);
                }
            }
        }

        $subFormList = $this->ModuleModel->subFormListModuleWise($module_id);
        if (!empty($subFormList) && $subFormList != false) {
            foreach ($subFormList as $key => $s_row) {
                $subFormExists = $this->ModuleModel->checkModuleSubForm($module_id, $s_row->fvf_sub_form_id, "submitted");
                if (empty($subFormExists) && $subFormExists == false) {
                    $subFormdata = array(
                        "fvf_sub_form_id" => $s_row->fvf_sub_form_id,
                        "div_display_label" => $s_row->fvf_sub_form_name,
                        "div_order" => $key + 1,
                        "div_status" => 0,
                        "report_type" => "submitted",
                        "module_id" => $module_id,
                        "created_at" => CURRENT_DATETIME,
                    );
                    $this->Sitefunction->insertData("dashboard_div_reports_subforms", $subFormdata);
                }
            }
            foreach ($subFormList as $key => $s_row) {
                $subFormExists = $this->ModuleModel->checkModuleSubForm($module_id, $s_row->fvf_sub_form_id, "form_closure");
                if (empty($subFormExists) && $subFormExists == false) {
                    $subFormdata = array(
                        "fvf_sub_form_id" => $s_row->fvf_sub_form_id,
                        "div_display_label" => $s_row->fvf_sub_form_name,
                        "div_order" => $key + 1,
                        "div_status" => 0,
                        "report_type" => "form_closure",
                        "module_id" => $module_id,
                        "created_at" => CURRENT_DATETIME,
                    );
                    $this->Sitefunction->insertData("dashboard_div_reports_subforms", $subFormdata);
                }
            }
            foreach ($subFormList as $key => $s_row) {
                $subFormExists = $this->ModuleModel->checkModuleSubForm($module_id, $s_row->fvf_sub_form_id, "task_closure");
                if (empty($subFormExists) && $subFormExists == false) {
                    $subFormdata = array(
                        "fvf_sub_form_id" => $s_row->fvf_sub_form_id,
                        "div_display_label" => $s_row->fvf_sub_form_name,
                        "div_order" => $key + 1,
                        "div_status" => 0,
                        "report_type" => "task_closure",
                        "module_id" => $module_id,
                        "created_at" => CURRENT_DATETIME,
                    );
                    $this->Sitefunction->insertData("dashboard_div_reports_subforms", $subFormdata);
                }
            }
        }
    }
    public function updateDashboarName()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post('module_id');
        $dashboard_name = $this->input->post('dashboard_name');
        $dashboard_color = $this->input->post('dashboard_color');
        $dashboard_bc = $this->input->post('dashboard_bc');
        $future_dashboard_status = $this->input->post('future_dashboard_status');
        $spc_dashboard_status = $this->input->post('spc_dashboard_status');
        $style_setting = $this->input->post('style_setting');
        $resource_setting = $this->input->post('resource_setting');
        $row_table_reporting = $this->input->post('row_table_reporting');
        // $weld_insight_status = $this->input->post('weld_insight_status');
        // echo $style_setting;exit();

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($module_id != '' && $dashboard_name != '') {
            $dataArray = array(
                "dashboard_name" => $dashboard_name,
                "dashboard_color" => $dashboard_color,
                "dashboard_background_color" => $dashboard_bc,
                // "future_dashboard_status"=>$future_dashboard_status
                "future_dashboard_status" => isset($future_dashboard_status) && $future_dashboard_status == '1' ? '1' : '0',
                "spc_dashboard_status" => isset($spc_dashboard_status) && $spc_dashboard_status == '1' ? '1' : '0',
                "dashboard_style" => isset($style_setting) ? $style_setting : '1',
                "resource_list" => isset($resource_setting) && $resource_setting == '1' ? '1' : '0',
                "row_table_reporting" => isset($row_table_reporting) && $row_table_reporting == '1' ? '1' : '0',
                // "weld_insight_status"=> isset($weld_insight_status) && $weld_insight_status == '1' ? '1' : '0',
            );
            // echo "<pre>";print_r($dataArray);exit();
            $this->Sitefunction->updateData("modules", "module_id", $module_id, $dataArray);
            $this->session->set_flashdata('success', 'Module Updated Successfully');
        } else {
            $this->session->set_flashdata('error', 'Dashboard Name required!');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function updateDashboarStyle()
    {
        $module_id = $this->input->post('module_id');
        $style_setting = $this->input->post('style_setting');
        $hira_module_status = $this->input->post('hira_module_status');
        $hira_graph_status = $this->input->post('hira_graph_status');
        $pm_dashboard_status = $this->input->post('pm_dashboard_status');
        $pm_machine_dashboard_status = $this->input->post('pm_machine_dashboard_status');

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($module_id != '' && $style_setting != '') {
            $dataArray = array(
                "dashboard_style" => isset($style_setting) ? $style_setting : '1',
                "hira_module_status" => isset($hira_module_status) ? $hira_module_status : '0',
                "hira_graph_status" => isset($hira_graph_status) ? $hira_graph_status : '0',
                "pm_dashboard_status" => isset($pm_dashboard_status) ? $pm_dashboard_status : '0',
                "pm_machine_dashboard_status" => isset($pm_machine_dashboard_status) ? $pm_machine_dashboard_status : '0',
            );
            $this->Sitefunction->updateData("modules", "module_id", $module_id, $dataArray);
            $this->session->set_flashdata('success', 'Module Updated Successfully');
        } else {
            $this->session->set_flashdata('error', 'Dashboard Name required!');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function moduleLabelEdit($module_id = 0)
    {
        $this->data['mainLable'] = $this->SitefunctionIot->get_data_by_id("dashboard_div_labels", "div_status", "0", "*", array("element_type" => "Graph"), "created_at", "ASC");
        $this->data['moduleLableList'] = $this->Sitefunction->getIdWiseDataAllData("dashboard_div_reports", "module_id", $module_id);
        $this->data['kpiLabel'] = $this->SitefunctionIot->get_data_by_id("dashboard_div_labels", "div_status", "0", "*", array("element_type" => "KPI"), "created_at", "ASC");
        $this->data['subFormList'] = $this->ModuleModel->getSubFormLabel($module_id);
        $this->data['subform_list'] = $this->ModuleModel->auditSubFormList($module_id, $this->company_id);
        $this->data['not_audit_list'] = $this->ModuleModel->notAuditSubFormList($module_id, $this->company_id);
        // echo $this->db->last_query();exit();
        // echo "<pre>";print_r($this->data['subform_list']);exit();
        $this->data['subFormClosure'] = $this->ModuleModel->getSubFormLabel($module_id, "form_closure");
        $this->data['subTaskClosure'] = $this->ModuleModel->getSubFormLabel($module_id, "task_closure");
        $this->data['subFormNotSubmittedList'] = $this->ModuleModel->getSubFormNotSubmittedLabel($module_id);
        $this->data['moduleData'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['module_group'] = $this->Sitefunction->getIdWiseDataAllData("module_label_group", "module_id", $module_id);
        // $this->data['option_kpi'] = $this->Sitefunction->getIdWiseDataAllData("tbl_option_kpi_label","module_id",$module_id);
        $this->data['option_kpi'] = $this->ModuleModel->getOptionLabels($module_id);
        $this->data['option_kpi_sub'] = $this->ModuleModel->getOptionLabels($module_id, "subform");
        $this->data['formList'] = $this->ModuleModel->getMainFormListModuleWise($module_id);
        if (!empty($this->data['formList'])) {
            $from_id = $this->data['formList'][0]->fvf_main_form_id;
            // $this->data['question'] = $this->ModuleModel->getMainFormQue($from_id);
        }
        $this->data['mainformKpi'] = $this->ModuleModel->getMainFromKpi($module_id);
        if (!empty($this->data['mainformKpi'])) {
            $this->data['mainformQuestionList'] = $this->ModuleModel->getMainFormQue($this->data['mainformKpi'][0]->fvf_main_form_id, "Number");
        }
        $this->data['subformKpi'] = $this->ModuleModel->getMainFromKpi($module_id, "subform");
        if (!empty($this->data['subformKpi'])) {
            // $fvf_main_form_id = $this->data['subformKpi']->
        }
        $this->data['mainform_graph'] = $this->Sitefunction->getIdWiseDataAllData("tbl_form_via_form_main_fields_graph", "module_id", $module_id);
        $this->data['tag_base_graph'] = $this->Sitefunction->getIdWiseDataAllData("tbl_tag_base_graph_label", "module_id", $module_id);
        $this->data['global_tag'] = $this->ModuleModel->getGlobalTagsList($module_id, $this->company_id);
        // echo $this->db->last_query();exit();
        // echo "<pre>";print_r($this->data['mainform_graph']);exit();
        $this->data['module_id'] = $module_id;
        $this->data['active_module'] = 'module_controls';
        $this->load->view("module/module_new/edit_module_label", $this->data);
    }
    public function resourceWiseTagList()
    {
        $resource_id = $this->input->get("resource_id");
        $jsonData = $this->Sitefunction->getIdWiseDataAllData("ank_tags", "resource_id", $resource_id);
        echo json_encode($jsonData);
        exit();
    }
    public function getQuestionList()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $jsonData = $this->ModuleModel->getMainFormQue($fvf_main_form_id);
        echo json_encode($jsonData);
        exit();
    }
    public function getFieldList()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        /*Number*/
        $jsonData = $this->ModuleModel->getMainFormQue($fvf_main_form_id, "Number");
        echo json_encode($jsonData);
        exit();
    }
    public function getSubFormQuestionList()
    {
        $fvf_sub_form_id = $this->input->get("fvf_sub_form_id");
        $jsonData = $this->ModuleModel->getSubFormQue($fvf_sub_form_id);
        echo json_encode($jsonData);
        exit();
    }
    public function getSubFormNumberQuestionList()
    {
        $fvf_sub_form_id = $this->input->get("fvf_sub_form_id");
        $jsonData = $this->ModuleModel->getSubFormQue($fvf_sub_form_id, "Number");
        echo json_encode($jsonData);
        exit();
    }
    public function getSubFormList()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $jsonData = $this->ModuleModel->getMainFormWiseSubForm($fvf_main_form_id);
        echo json_encode($jsonData);
        exit();
    }
    public function getQuestionOptionList()
    {
        $fvf_main_field_id = $this->input->get("fvf_main_field_id");
        $jsonData = $this->ModuleModel->getFormQueOption($fvf_main_field_id);
        echo json_encode($jsonData);
        exit();
    }
    public function getSubQuestionOptionList()
    {
        $fvf_sub_field_id = $this->input->get("fvf_sub_field_id");
        $jsonData = $this->ModuleModel->getSubFormQueOption($fvf_sub_field_id);
        echo json_encode($jsonData);
        exit();
    }
    public function addDynamicOptionLabel()
    {
        // echo "<pre>";print_r($this->input->post());exit;
        $module_id = $this->input->post('module_id');
        $report_type = $this->input->post('report_type');
        $kpi_status = $this->input->post('kpi_status');
        $fvf_main_form_id = $this->input->post('fvf_main_form_id');
        $fvf_main_field_id = $this->input->post('fvf_main_field_id');
        $fvf_main_field_option_id = $this->input->post('fvf_main_field_option_id');
        $kpi_label = $this->input->post('kpi_label');
        $kpi_order = $this->input->post('kpi_order');

        $fvf_sub_form_id = $this->input->post('fvf_sub_form_id');
        $fvf_sub_field_id = $this->input->post('fvf_sub_field_id');
        $fvf_sub_field_option_id = $this->input->post('fvf_sub_field_option_id');


        $id = $this->input->post('id');
        if (!empty($module_id) && !empty($fvf_main_form_id)) {
            foreach ($fvf_main_form_id as $key => $row) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "kpi_type" => isset($report_type) && $report_type != '' ? $report_type : 'mainform',
                    "fvf_main_form_id" => isset($fvf_main_form_id[$key]) ? $fvf_main_form_id[$key] : '',
                    "kpi_label" => isset($kpi_label[$key]) ? $kpi_label[$key] : '',
                    "kpi_order" => isset($kpi_order[$key]) ? $kpi_order[$key] : '',
                    "kpi_status" => isset($kpi_status[$key]) && $kpi_status[$key] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($report_type) && $report_type == 'mainform') {
                    $dataArray['fvf_main_field_id'] = isset($fvf_main_field_id[$key]) ? $fvf_main_field_id[$key] : '';
                    $dataArray['fvf_main_field_option_id'] = isset($fvf_main_field_option_id[$key]) ? $fvf_main_field_option_id[$key] : 0;
                } else {
                    $dataArray['fvf_sub_form_id'] = isset($fvf_sub_form_id[$key]) ? $fvf_sub_form_id[$key] : '';
                    $dataArray['fvf_sub_field_id'] = isset($fvf_sub_field_id[$key]) ? $fvf_sub_field_id[$key] : 0;
                    $dataArray['fvf_sub_field_option_id'] = isset($fvf_sub_field_option_id[$key]) ? $fvf_sub_field_option_id[$key] : 0;
                }
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_option_kpi_label", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $last_div_id = $this->Sitefunction->insertData("tbl_option_kpi_label", $dataArray);
                    $this->session->set_flashdata('success', 'Labels Created Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addMainFormQuestionGraph()
    {
        // echo "<pre>";print_r($this->input->post());exit;
        $module_id = $this->input->post('module_id');
        $graph_status = $this->input->post('kpi_status');
        $fvf_main_form_id = $this->input->post('fvf_main_form_id');
        $fvf_main_form_que = $this->input->post('fvf_main_form_que');
        $graph_label = $this->input->post('kpi_label');
        $graph_order = $this->input->post('kpi_order');

        $id = $this->input->post('id');

        // $report_type = $this->input->post('report_type');
        if (!empty($module_id) && !empty($fvf_main_form_id)) {
            foreach ($fvf_main_form_id as $key => $row) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "fvf_main_form_id" => isset($row) ? $row : '',
                    "fvf_main_form_fields_id" => !empty($fvf_main_form_que[$key]) ? implode(",", $fvf_main_form_que[$key]) : "",
                    "graph_label" => isset($graph_label[$key]) ? $graph_label[$key] : '',
                    "graph_status" => isset($graph_status[$key]) && $graph_status[$key] == 'on' ? '1' : '0',
                    "graph_order" => isset($graph_order[$key]) ? $graph_order[$key] : '',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_form_via_form_main_fields_graph", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $last_div_id = $this->Sitefunction->insertData("tbl_form_via_form_main_fields_graph", $dataArray);
                    $this->session->set_flashdata('success', 'Labels Created Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function storeTagGraphLabel()
    {
        // echo "<pre>";print_r($this->input->post());exit;
        $module_id = $this->input->post('module_id');
        $graph_status = $this->input->post('graph_status');
        $global_tag_id = $this->input->post('global_tag_id');
        $graph_label = $this->input->post('graph_label');
        $graph_order = $this->input->post('graph_order');

        $id = $this->input->post('id');

        if (!empty($module_id) && !empty($global_tag_id[0])) {
            foreach ($global_tag_id as $key => $tag_id) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "user_id" => $this->user_id,
                    "global_tag_id" => $tag_id,
                    "graph_label" => isset($graph_label[$key]) ? $graph_label[$key] : '',
                    "graph_order" => isset($graph_order[$key]) ? $graph_order[$key] : '',
                    "graph_status" => isset($graph_status[$key]) && $graph_status[$key] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_tag_base_graph_label", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $last_div_id = $this->Sitefunction->insertData("tbl_tag_base_graph_label", $dataArray);
                    $this->session->set_flashdata('success', 'Labels Created Successfully');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'Please complete all fields.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addMainFormQueKpi()
    {
        $module_id = $this->input->post('module_id');
        $report_type = $this->input->post('report_type');
        $kpi_status = $this->input->post('kpi_status');
        $fvf_main_form_id = $this->input->post('fvf_main_form_id');
        $fvf_main_field_id = $this->input->post('fvf_main_field_id');
        $kpi_label = $this->input->post('kpi_label');
        $kpi_order = $this->input->post('kpi_order');

        $fvf_subform_id = $this->input->post('fvf_subform_id');
        $fvf_sub_field_id = $this->input->post('fvf_sub_field_id');


        $id = $this->input->post('id');
        if (!empty($module_id) && !empty($fvf_main_form_id)) {
            foreach ($fvf_main_form_id as $key => $row) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "kpi_type" => isset($report_type) && $report_type != '' ? $report_type : 'mainform',
                    "fvf_main_form_id" => isset($fvf_main_form_id[$key]) ? $fvf_main_form_id[$key] : '',
                    "kpi_label" => isset($kpi_label[$key]) ? $kpi_label[$key] : '',
                    "kpi_order" => isset($kpi_order[$key]) ? $kpi_order[$key] : '',
                    "kpi_status" => isset($kpi_status[$key]) && $kpi_status[$key] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($report_type) && $report_type == 'mainform') {
                    $dataArray['fvf_main_field_id'] = isset($fvf_main_field_id[$key]) ? $fvf_main_field_id[$key] : '';
                } else {
                    $dataArray['fvf_sub_form_id'] = isset($fvf_subform_id[$key]) ? $fvf_subform_id[$key] : '';
                    $dataArray['fvf_sub_field_id'] = isset($fvf_sub_field_id[$key]) ? $fvf_sub_field_id[$key] : 0;
                }
                // echo "<pre>";print_r($dataArray);exit();
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_form_via_form_main_fields_kpi", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $last_div_id = $this->Sitefunction->insertData("tbl_form_via_form_main_fields_kpi", $dataArray);
                    $this->session->set_flashdata('success', 'Labels Created Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function updateModuleLabel()
    {
        // echo "<pre>";print_r($this->input->post());exit;
        $label_id = $this->input->post('label_id');
        $label_status = $this->input->post('label_status');
        $label_name = $this->input->post('label_name');
        $label_order = $this->input->post('label_order');
        $label_rul = $this->input->post('label_rul');
        $report_type = $this->input->post('report_type');
        $div_id = $this->input->post('div_id');
        $target_val = $this->input->post('target_val');
        $module_id = $this->input->post('module_id');
        $default_val = $this->input->post('default_val');
        $textalignment = $this->input->post('textalignment');
        $machine_planned_hr = $this->input->post('machine_planned_hr');
        $graph_type = $this->input->post('graph_type');
        $font_color = $this->input->post('font_color');
        $background = $this->input->post('background');

        if (!empty($div_id)) {
            foreach ($div_id as $key_id => $row_id) {
                $dataArray = array(
                    "div_id" => $row_id,
                    "div_display_label" => isset($label_name[$key_id]) ? $label_name[$key_id] : '',
                    "div_order" => isset($label_order[$key_id]) ? $label_order[$key_id] : '',
                    "div_status" => isset($label_status[$key_id]) && $label_status[$key_id] == 'on' ? 0 : 1,
                    "report_type" => isset($report_type[$key_id]) ? $report_type[$key_id] : 0,
                    "link_report" => isset($label_rul[$key_id]) ? $label_rul[$key_id] : '',
                    "target" => isset($target_val[$key_id]) ? $target_val[$key_id] : '',
                    "textalignment" => isset($textalignment[$key_id]) ? $textalignment[$key_id] : '',
                    "graph_type" => isset($graph_type[$key_id]) ? $graph_type[$key_id] : 'bar',
                    "kpi_value" => isset($default_val[$key_id]) ? $default_val[$key_id] : '',
                    "font_color" => isset($font_color[$key_id]) ? $font_color[$key_id] : '#575962',
                    "background_color" => isset($background[$key_id]) ? $background[$key_id] : '#fdffff',
                    "updated_at" => CURRENT_DATETIME
                );
                // echo "<pre>";print_r($dataArray);exit();
                if (isset($label_id[$key_id]) && $label_id[$key_id] > 0) {
                    $status = $this->Sitefunction->updateData("dashboard_div_reports", "Id", $label_id[$key_id], $dataArray);
                    // echo $status;exit();

                    $last_div_id = $label_id[$key_id];
                } else {

                    $dataArray['module_id'] = $module_id;
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $last_div_id = $this->Sitefunction->insertData("dashboard_div_reports", $dataArray);
                }
                if ($row_id == 32 && isset($last_div_id) && !empty($machine_planned_hr)) {
                    $datahr = $this->ModuleModel->getMachinePlannedHR($module_id, $last_div_id, $machine_planned_hr);
                    if (empty($datahr)) {
                        $dataList = array(
                            "tag_id" => $last_div_id,
                            "module_id" => $module_id,
                            "total_hours" => $machine_planned_hr,
                            "created_at" => CURRENT_DATETIME,
                            "updated_at" => CURRENT_DATETIME,
                        );
                        $this->Sitefunction->insertData("machine_planned_hours", $dataList);
                    }
                }
                $this->session->set_flashdata('success', 'Labels Updated Successfully');
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function updateSubFormModuleLabel()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $label_id = $this->input->post('label_id');
        $module_id = $this->input->post('module_id');
        $fvf_sub_form_id = $this->input->post('fvf_sub_form_id');
        $label_status = $this->input->post('label_status');
        $label_name = $this->input->post('label_name');
        $label_order = $this->input->post('label_order');
        $label_rul = $this->input->post('label_rul');
        $report_type = $this->input->post('report_type');
        if (!empty($fvf_sub_form_id)) {
            foreach ($fvf_sub_form_id as $key_id => $subform_id) {
                $dataArray = array(
                    "fvf_sub_form_id" => $subform_id,
                    "module_id" => $module_id,
                    "div_display_label" => isset($label_name[$key_id]) ? $label_name[$key_id] : '',
                    "div_order" => isset($label_order[$key_id]) ? $label_order[$key_id] : '',
                    "div_status" => isset($label_status[$key_id]) && $label_status[$key_id] == 'on' ? 0 : 1,
                    "link_report" => isset($label_rul[$key_id]) ? $label_rul[$key_id] : '',
                    "report_type" => isset($report_type) && $report_type != '' ? $report_type : 'report_type',
                    "updated_at" => CURRENT_DATETIME
                );

                if (!empty($label_id[$key_id]) && $label_id[$key_id] > 0) {
                    $this->Sitefunction->updateData("dashboard_div_reports_subforms", "Id", $label_id[$key_id], $dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $status = $this->Sitefunction->insertData("dashboard_div_reports_subforms", $dataArray);
                    $this->session->set_flashdata('success', 'Inserted Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }

    public function assignUserStore()
    {
        $module_id = $this->input->post("module_id");
        $module_users = $this->input->post("module_users");
        $this->user_ids = $this->input->post("user_ids");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        // echo '<pre>';print_r($module_users); echo '</pre>';exit;
        $this->user_ids = $this->user_ids && is_array($this->user_ids) ? array_filter($this->user_ids) : [];
        $module_users_ex = array();
        if ($module_users) {
            $module_users_ex = explode(',', $module_users);
        }

        $remove_array = array_diff($module_users_ex, $this->user_ids);
        $add_array = array_diff($this->user_ids, $module_users_ex);
        if ($remove_array) {
            foreach ($remove_array as $key => $value) {
                $urquery = $this->db->query("SELECT user_modules FROM users WHERE user_id = '" . $value . "'");
                if ($urquery->num_rows() > 0) {
                    $userdata = $urquery->row();
                    $user_modules = $userdata->user_modules ? array_filter(explode(',', $userdata->user_modules)) : [];
                    unset($user_modules[array_search($module_id, $user_modules)]);
                    $user_modules_imp = implode(',', $user_modules);
                    $update_user = array("user_modules" => $user_modules_imp);
                    $this->CommonConnectionModel->updateData("users", "user_id", $value, $update_user);
                    $this->session->set_flashdata('success', 'User Map Updated succesfully.');
                }
            }
        }

        if ($add_array) {
            foreach ($add_array as $key => $value) {
                $urquery = $this->db->query("SELECT user_modules FROM users WHERE user_id = '" . $value . "'");
                if ($urquery->num_rows() > 0) {
                    $userdata = $urquery->row();
                    $user_modules = $userdata->user_modules ? array_filter(explode(',', $userdata->user_modules)) : [];
                    array_push($user_modules, $module_id);
                    $user_modules_imp = implode(',', $user_modules);
                    $update_user = array("user_modules" => $user_modules_imp);
                    $this->CommonConnectionModel->updateData("users", "user_id", $value, $update_user);
                    $this->session->set_flashdata('success', 'User Map succesfully.');
                }
            }
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    /*public function assignMaterialStore(){
        $module_id = $this->input->post("module_id");
        $module_materials = $this->input->post("module_materials");
        $material_ids = $this->input->post("materials_ids");
        if(!$module_id){
            redirect($_SERVER['HTTP_REFERER']);
        }
         
        $material_ids = $material_ids ? array_filter($material_ids) : array();
        $module_materials_ex = array();
        if($module_materials){
            $module_materials_ex = explode(',', $module_materials);
        }

        $remove_array = array_diff($module_materials_ex, $material_ids);
        $add_array = array_diff($material_ids, $module_materials_ex);
       
        if($remove_array){
            foreach ($remove_array as $key => $value) {
                $urquery = $this->db->query("SELECT module_id FROM material_map WHERE material_id = '".$value."'");
                if ($urquery->num_rows() > 0){
                    $materialdata = $urquery->row();

                    $material_modules = $materialdata->module_id ? array_filter(explode(',', $materialdata->module_id)) : array();
                    unset($material_modules[array_search($module_id,$material_modules)]);
                    $material_modules_imp = implode(',', $material_modules);
                    $update_material = array("module_id"=>$material_modules_imp);
                    $this->Sitefunction->updateData("material_map","material_id",$value,$update_material);
                }
                $this->session->set_flashdata('success', 'Material Map Updated succesfully.');
            }
        }

        if($add_array){
            foreach ($add_array as $key => $value) {
               $urquery = $this->db->query("SELECT module_id FROM material_map WHERE material_id = '".$value."'");
                if ($urquery->num_rows() > 0){
                    $materialdata = $urquery->row();
                    
                    $mat_modules = $materialdata->module_id ? array_filter(explode(',', $materialdata->module_id)) : array();
                     array_push($mat_modules, $module_id);
                     $mat_modules_imp = implode(',', $mat_modules);
                    // print_r($mat_modules_imp); die;
                     $update_material = array("module_id"=>$mat_modules_imp);
                  $this->Sitefunction->updateData("material_map","material_id",$value,$update_material);
                //}
            }
            else
            {   
                 $insert_data = array(
                "user_id"=>$this->user_id,
                "material_id"=>$value,
                "module_id"=>$module_id,
                "created_at"=>CURRENT_DATETIME,
                  );
               
                 $id = $this->Sitefunction->insertData("material_map",$insert_data);
            }
         }
             $this->session->set_flashdata('success', 'Material map succesfully.');
        }

        redirect($_SERVER['HTTP_REFERER']);
    }*/

    public function assignReport()
    {

        $module_id = $this->input->post("module_id");
        $module_form_reports = $this->input->post("module_form_reports");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $module_form_reports = $module_form_reports ? implode(',', $module_form_reports) : "";
        $update_module = array("module_form_reports" => $module_form_reports);
        $this->Sitefunction->updateData("modules", "module_id", $module_id, $update_module);

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function assignMaterialStore()
    {

        $module_id = $this->input->post("module_id");
        $material_ids = $this->input->post("materials_ids");

        $material_ids = is_array($material_ids) ? array_filter($material_ids) : [];

        if (!$module_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        if (!$material_ids) {
            $this->Sitefunction->deleteData("material_map", "module_id", $module_id);
            $this->session->set_flashdata('success', 'Material map succesfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $assigned_materialdata = $this->MaterialModel->getAssignedMaterialsForModule($module_id);
        $material_assigned = $assigned_materialdata ? explode(',', $assigned_materialdata->material_assigned) : array();

        $add_array = array_diff($material_ids, $material_assigned);
        $add_array = is_array($add_array) ? array_filter($add_array) : [];
        $remove_array = array_diff($material_assigned, $material_ids);
        $remove_array = array_filter($remove_array);

        if ($add_array) {
            foreach ($add_array as $key => $value) {
                $insert_data = array(
                    "user_id" => $this->user_id,
                    "material_id" => $value,
                    "module_id" => $module_id,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("material_map", $insert_data);
            }
        }

        if ($remove_array) {
            foreach ($remove_array as $key => $value) {
                $this->Sitefunction->deleteData("material_map", "material_id", $value);
            }
        }

        $this->session->set_flashdata('success', 'Material map succesfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function addModuleGroup($module_id = 0)
    {
        if ($module_id > 0) {

            $this->data['moduleData'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
            $this->data['group_data'] = $this->Sitefunction->getIdWiseDataAllData("module_label_group", "module_id", $module_id);
            $this->data['resource_list'] = $this->LocationModel->getLocationList($this->company_id);
            // echo "<pre>";print_r($this->data['moduleData']);exit();
            $this->data['module_id'] = $module_id;
            $this->data['active_module'] = 'module_controls';
        
            $this->load->view('module/module_new/edit_module_group_label', $this->data);
        }
    }
    public function groupSettingAdd()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $group_label = $this->input->post("group_label");
        $module_id = $this->input->post("module_id");
        $group_id = $this->input->post("group_id");
        $resource_id = $this->input->post("resource_id");
        $background_color = $this->input->post("background_color");
        $group_order = $this->input->post("group_order");
        if (!empty($group_label) && !empty($module_id)) {
            foreach ($group_label as $key => $row) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "group_name" => $row,
                    "background_color" => !empty($background_color[$key]) ? $background_color[$key] : '',
                    "resource_id" => isset($resource_id[$key]) ? $resource_id[$key] : '',
                    "group_order" => isset($group_order[$key]) ? $group_order[$key] : 0,
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($group_id[$key]) && $group_id[$key] > 0) {
                    $this->Sitefunction->updateData("module_label_group", "group_id", $group_id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Group Label Updated succesfully.');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("module_label_group", $dataArray);
                    $this->session->set_flashdata('success', 'Group Label Added succesfully.');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'group label required!.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function removeModuleGroupLabel()
    {
        $id = $this->input->get("group_id");
        if ($id) {
            $this->Sitefunction->deleteData("module_label_group", "group_id", $id);
        }
    }
    public function dynamicTagGraphAdd()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $label_status = $this->input->post("label_status");
        $second_scale = $this->input->post("second_scale");
        $group_id = $this->input->post("group_id");
        $graph_label = $this->input->post("graph_label");
        $ank_tags = $this->input->post("ank_tags");
        $graph_order = $this->input->post("graph_order");
        $limit_min = $this->input->post("limit_min");
        $limit_max = $this->input->post("limit_max");
        $graph_type = $this->input->post("graph_type");
        $mobile_view = $this->input->post("mobile_view");
        $target = $this->input->post("target");

        $id = $this->input->post("id");
        if (!empty($module_id) && !empty($resource_id) && !empty($graph_label) && !empty($ank_tags)) {
            foreach ($graph_label as $key => $row) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "resource_id" => $resource_id,
                    "group_id" => $group_id[$key],
                    "chart_title" => $row,
                    "tags_ids" =>  !empty($ank_tags[$key]) ? implode(",", $ank_tags[$key]) : '',
                    "chart_order" => $graph_order[$key],
                    "limit_min" => !empty($limit_min[$key]) ? $limit_min[$key] : '',
                    "limit_max" => !empty($limit_max[$key]) ? $limit_max[$key] : '',
                    "chart_status" => isset($label_status[$key]) && $label_status[$key] == 'on' ? '1' : '0',
                    "mobile_view" => isset($mobile_view[$key]) && $mobile_view[$key] == 'on' ? '1' : '0',
                    "target_status" => isset($target[$key]) && $target[$key] == 'on' ? '1' : '0',
                    "second_scale" => isset($second_scale[$key]) && $second_scale[$key] == 'on' ? '1' : '0',
                    "graph_type" => !empty($graph_type[$key]) ? $graph_type[$key] : 'row',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("ank_tag_chart", "chart_id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Graph Updated succesfully.');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("ank_tag_chart", $dataArray);
                    $this->session->set_flashdata('success', 'Graph Added succesfully.');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'field must be required!.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteTagsChart()
    {
        $id = $this->input->get("chart_id");
        if ($id) {
            $this->Sitefunction->deleteData("ank_tag_chart", "chart_id", $id);
        }
    }
    public function addAnkTagLabel()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $label_status = $this->input->post("label_status");
        $group_id = $this->input->post("group_id");
        $graph_label = $this->input->post("graph_label");
        $ank_tags = $this->input->post("ank_tags");
        $operator = $this->input->post("operator");
        $tag_value = $this->input->post("tag_value");
        $condition = $this->input->post("condition");
        $display_val = $this->input->post("display_val");
        $else_display_val = $this->input->post("else_display_val");
        $display_label = $this->input->post("display_label");
        $mobile_view = $this->input->post("mobile_view");
        $id = $this->input->post("id");
        if (!empty($module_id) && !empty($resource_id) && !empty($ank_tags)) {
            foreach ($ank_tags as $key => $ank_tag_id) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "resource_id" => $resource_id,
                    "tag_id" => $ank_tag_id,
                    "group_id" => !empty($group_id) ? $group_id : '',
                    "label" =>  !empty($graph_label[$key]) ? $graph_label[$key] : '',
                    "operator" => !empty($operator[$key]) ? $operator[$key] : '',
                    "tag_val" => !empty($tag_value[$key]) ? $tag_value[$key] : '',
                    "tag_condition" => !empty($condition[$key]) ? $condition[$key] : '',
                    "tag_status" => isset($label_status) && $label_status == 'on' ? '1' : '0',
                    "tag_disp_label" => !empty($display_label) ? $display_label : '',
                    "tag_disp_val" => !empty($display_val) ? $display_val : '',
                    "tag_disp_else_val" => !empty($else_display_val) ? $else_display_val : '',
                    "mobile_view" => isset($mobile_view[$key]) && $mobile_view[$key] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_ank_tags_label", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_ank_tags_label", $dataArray);
                    $this->session->set_flashdata('success', 'Added succesfully.');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'field must be required!.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteAnkTagLabel()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_ank_tags_label", "id", $id);
        }
    }
    public function addLimitGraph()
    {
        // echo "<pre>";
        // print_r($this->input->post());
        // exit();

        $module_id = $this->input->post('module_id');
        $resource_id = $this->input->post('resource_id');
        $label_status = $this->input->post('label_status');
        $group_id = $this->input->post('group_id');
        $graph_label = $this->input->post('graph_label');
        $mobile_view = $this->input->post("mobile_view");
        $id = $this->input->post('id');

        if (!empty($resource_id) && !empty($graph_label)) {
            $dataArray = array(
                "resource_id" => $resource_id,
                "group_id" => !empty($group_id) ? $group_id : '',
                "graph_label" =>  !empty($graph_label) ? $graph_label : '',
                "graph_status" => isset($label_status) && $label_status == 'on' ? '1' : '0',
                "mobile_view" => isset($mobile_view) && $mobile_view == 'on' ? '1' : '0',
                "updated_at" => CURRENT_DATETIME
            );

            if (!empty($id) && $id > 0) {
                $this->Sitefunction->updateData("tbl_limit_graph", "id", $id, $dataArray);
                $this->session->set_flashdata('success', 'Updated succesfully.');
            } else {
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_limit_graph", $dataArray);
                $this->session->set_flashdata('success', 'Added succesfully.');
            }
        } else {
            $this->session->set_flashdata('error', 'field must be required!.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function sendReportListToMail()
    {
        $this->load->model("EmailModel");
        $company_id = $this->input->get('company_id');
        if (!empty($company_id) && $company_id > 0) {
            $reportList = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_users", "company_id", $company_id);
            $users_ids = array();
            if (!empty($reportList)) {
                foreach ($reportList as $key => $row) {
                    if ($row->users_ids != '') {
                        $users = explode(",", $row->users_ids);
                        foreach ($users as $ukey => $urow) {
                            if (!in_array($urow, $users_ids)) {
                                $users_ids[] = $urow;
                            }
                        }
                    }
                }
            }
            if (!empty($users_ids)) {

                foreach ($users_ids as $ukey => $u_value) {
                    $message .= "<html>" .
                        "<head>" .
                        "</head>" .
                        "<body>" .
                        "<table width='100%' border='1px' cellspacing='0px'>" .
                        "<tr>" .
                        "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>#</th>" .
                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Report Name</th>" .
                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Date</th>" .
                        "</tr>";
                    $userReportList = $this->ModuleModel->getUserReportList($u_value);
                    // echo"<pre>";print_r($userReportList);exit();
                    if (!empty($userReportList)) {
                        $i_counter = 0;
                        foreach ($userReportList as $urkey => $ur_row) {
                            $redirect_url = "javascript:void(0)";
                            $url_target = "";
                            if ($ur_row->report_type == 'audit_report') {
                                $redirect_url = site_url("admin/formviaform/report/list");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'form_report') {
                                $redirect_url = site_url("admin/formviaform/report/detailed/forms");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'machine_audit_report') {
                                $redirect_url = site_url();
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'checksheet_audit_report') {
                                $redirect_url = site_url("admin/formviaform/report/checksheetaudit/list");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'nc_report') {
                                $redirect_url = site_url("admin/formviaform/report/ncreport/list");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'scheduling_report') {
                                $redirect_url = site_url("admin/formviaform/report/schedulingreport");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'task_open_report') {
                                $redirect_url = site_url("admin/dashboard/form_via_form/form/list?type=open_nc");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'task_closed_report') {
                                $redirect_url = site_url("admin/formviaform/report/machineaudit/list");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'mtbf_report') {
                                $redirect_url = site_url("admin/formviaform/report/mtbfadvanced");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'nc_open_report') {
                                $redirect_url = site_url("admin/formviaform/report/ncreport/list?type=nc_open");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'nc_closed_report') {
                                $redirect_url = site_url("admin/formviaform/report/ncreport/list?type=nc_close");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'mttr_report') {
                                $redirect_url = site_url("admin/formviaform/report/ncreport/list?type=nc_close");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'section_performance_report') {
                                $redirect_url = site_url("admin/formviaform/report/sectionperformance");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'summary_report') {
                                $redirect_url = site_url("admin/formviaform/report/summaryreport");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'scoring_report') {
                                $redirect_url = site_url("admin/formviaform/report/scoringreport");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'schedulingStatus_report') {
                                $redirect_url = site_url("admin/formviaform/report/schedulingstatusreport");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'closuretimeform_report') {
                                $redirect_url = site_url("admin/formviaform/report/closuretime-formreport");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'closuretimetask_report') {
                                $redirect_url = site_url("admin/formviaform/report/closuretime-taskreport");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'mtbf_advanced_report') {
                                $redirect_url = site_url("admin/formviaform/report/mtbfadvanced");
                                $url_target = "_blank";
                            }
                            if ($ur_row->report_type == 'maintenance_schedule_report') {
                                $redirect_url = site_url("admin/formviaform/report/schedulemaitenance");
                                $url_target = "_blank";
                            }
                            $i_counter++;
                            $message .= "<tr>" .
                                "<td align='right' style='padding:5px;'>" . $i_counter . "</td>" .
                                "<td align='right' style='padding:5px;'><a href='" . $redirect_url . "' target='" . $url_target . "'>" . $ur_row->report_type . "</a></td>" .
                                "<td align='center' style='padding:5px;'>" . date("d M, Y", strtotime($ur_row->created_at)) . "</td>" .
                                "</tr>";
                        }
                    }
                    $message .= "</table>" .
                        "</body>" .
                        "</html>";
                    $message .= "<br>Thanks";
                    echo $message;
                    exit();
                    $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $u_value);
                    if ($user_data && $user_data->is_email_notification == 1) {
                        $res = $this->EmailModel->sendEmail($email, null, $subject, $message);
                        if ($res) {
                            echo "Email send successfully";
                        } else {
                            echo "error";
                        }
                    }
                }
            }
        }
        exit();
    }
    public function sendModuleKpiReport()
    {
        // $this->load->model("FormViaFormDashboardModel");
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');


        $this->load->model('FormViaFormDashboardModel');
        // $start_date = date('Y-m-d');
        // $start_date = date('Y-m-d', strtotime('today - 30 days'));
        // $end_date = date('Y-m-d');
        $start_date = "";
        $end_date = "";
        // $month = date('m');
        $month = '09';
        $year = date('Y');

        $company_id = $this->input->get('company_id');
        $users = $this->FormViaFormDashboardModel->getUserModule($company_id);
        if (!empty($users) && $users != false) {
            foreach ($users as $key => $row) {
                $user_uthorization = !empty($row->Authorization) && $row->Authorization != '' ? $row->Authorization : '';
                if (!empty($row->user_modules) && $row->user_modules != '') {
                    $module_ids = explode(",", $row->user_modules);
                    if (!empty($module_ids)) {
                        $message = "<html><head><body><div style='text-align:center;'>";
                        foreach ($module_ids as $m_key => $m_row) {
                            $moduleData = $this->Sitefunction->getIdWiseData("modules", "module_id", $m_row);

                            if (!empty($moduleData) && $moduleData->module_type == 'form_via_form' && $moduleData->module_dashboard_status == '0') {
                                $kpiArray = array();

                                $i_counter = 0;
                                $labelList = $this->FormViaFormDashboardModel->dashboardLableList(array("module_id" => $m_row));
                                $url_list  = site_url() . "api/v2/formviaform/dashboard/count/list?user_id=" . $row->user_id . "&module_id=" . $m_row . "&start_date=" . $start_date . "&end_date=" . $end_date . "&month=" . $month . "&year=" . $year;
                                $data_list = $this->Sitefunction->callAPI("GET", $url_list, "", $user_uthorization);
                                // echo "<pre>";print_r($data_list);exit();
                                if (!empty($labelList) && $labelList != false) {
                                    foreach ($labelList as $l_key => $l_row) {
                                        if ($l_row->div_id == 1) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->total_submission : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                            if (!empty($data_list->subAuditList)) {
                                                foreach ($data_list->subAuditList as $skey => $s_row) {
                                                    $i_counter++;
                                                    $subtarget = isset($s_row->target) ? $s_row->target : '';
                                                    $sub_count = !empty($s_row->total_audit) ? $s_row->total_audit : 0;
                                                    $kpiArray[$i_counter]['kpi_label'] = $s_row->div_display_label;
                                                    $kpiArray[$i_counter]['kpi_value'] = $sub_count;
                                                    $kpiArray[$i_counter]['kpi_target'] = $subtarget;
                                                }
                                            }
                                        } else if ($l_row->div_id == 2) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->nc_marked : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 3) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->open_nc : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 4) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->closed_nc : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 5) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->nc_open_lastdays : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 6) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->critical_nc : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 7) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->active_users : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 8) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->approver_user : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 9) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->submission_pending_approval : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 10) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->submission_approved : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 11) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? ceil($data_list->mtbfCount / 60) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 12) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? ceil($data_list->mttrCount) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 21) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) && !empty($data_list->mainformSKU->total_sku_main_form) ? ceil($data_list->mainformSKU->total_sku_main_form) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 22) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) && isset($data_list->subformSKU->total_sku_sub_form) ? ceil($data_list->subformSKU->total_sku_sub_form) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 24) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? ceil($data_list->mttaCount) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 26) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? ceil($data_list->scheduleCount) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 28) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $month_name = !empty($month) && $month > 0 ? date('F', mktime(0, 0, 0, $month, 10)) : date('F');
                                            $tot_count = $month_name;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 29) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? $data_list->openSubForm : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 30) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->group_count : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 32) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->mtbf_avg : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else if ($l_row->div_id == 33) {
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->subnotsubmited : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        } else {

                                            $tot_count = 0;
                                        }
                                    }
                                }
                                if (!empty($kpiArray)) {
                                    $message .= "<p><strong>" . $moduleData->module_name . "</strong></p>" .
                                        "<table width='50%' border='1px' cellspacing='0px' style='margin-left:auto;margin-right:auto;' >" .
                                        "<tr>" .
                                        "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>S.No</th>" .
                                        "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Label </th>" .
                                        "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Submission</th>" .
                                        "</tr>";
                                    $j_count = 0;
                                    foreach ($kpiArray as $kkey => $kkrow) {
                                        $j_count++;
                                        $message .= "<tr><td>" . $j_count . "</td>" .
                                            "<td>" . $kkrow['kpi_label'] . "</td>" .
                                            "<td>" . $kkrow['kpi_value'] . (!empty($kkrow['kpi_target']) ? '/' . $kkrow['kpi_target'] : '') . "</td></tr>";
                                    }
                                    $message .= "</table>";
                                }

                                // if($m_row == 353){
                                //     echo "<pre>";print_r($message);exit();
                                // }
                            }
                        }
                        $message .= "</div></boday></html>";
                        echo $message;
                        exit;
                        // print_r($message);exit();
                    }
                }
            }
        }
    }
    public function addCustomReport($module_id)
    {
        // echo $module_id;
        $report_id = $this->input->get("report_id");
        if (!empty($report_id) && $report_id > 0) {
            $this->data['reportedit'] = $this->Sitefunction->getIdWiseData("tbl_module_report_list", "id", $report_id);
            if (!empty($this->data['reportedit'])) {
                $this->data['tagList'] = $this->Sitefunction->getIdWiseDataAllData("ank_tags", "resource_id", $this->data['reportedit']->resource_id);
                // echo "<pre>";print_r($this->data['tagList']);exit();
            }
        }
        $this->data['module_id'] = $module_id;
        $this->data['resource_list'] = $this->LocationModel->getLocationList($this->company_id);
        $this->data['report_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_list", "module_id", $module_id);
        $this->load->view('module/custom_report/add_custom_report', $this->data);
    }
    public function deleteReportIdWise()
    {
        $id = $this->input->get('report_id');
        $this->Sitefunction->deleteData("tbl_module_report_list", "id", $id);
        $this->Sitefunction->deleteData("tbl_module_report_tag_list", "report_id", $id);
        $this->session->set_flashdata('success', 'Report Deleted succesfully.');
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }

    public function addModuleCustomReport()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post('module_id');
        $report_name = $this->input->post('report_name');
        $plc_address = $this->input->post('plc_address');
        $resource_id = $this->input->post('resource_id');
        $tag_id = $this->input->post('tag_id');
        $tag_name = $this->input->post('tag_name');
        $id = $this->input->post('id');
        if (!empty($resource_id) && !empty($module_id) && !empty($report_name)) {
            $dataArray = array(
                "module_id" => $module_id,
                "resource_id" => $resource_id,
                "tag_id" => $tag_id,
                "tag_name" => $tag_name,
                "report_name" => $report_name,
                "plc_address" => isset($plc_address) && $plc_address != '' ? $plc_address : '0',
                "updated_at" => CURRENT_DATETIME
            );
            if (isset($id) && $id > 0) {
                $this->Sitefunction->updateData("tbl_module_report_list", "id", $id, $dataArray);
                $this->session->set_flashdata('success', 'Report Updated succesfully.');
            } else {
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_module_report_list", $dataArray);
                $this->session->set_flashdata('success', 'Report Added succesfully.');
            }
        } else {
            $this->session->set_flashdata('error', 'field must be required!.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteTagReport()
    {
        $id = $this->input->get('id');
        $this->Sitefunction->deleteData("tbl_module_report_tag_list", "id", $id);
    }
    public function addReportTagList()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $report_id = $this->input->post('report_id');
        $tag_id = $this->input->post('tag_id');
        $display_name = $this->input->post('display_name');
        $id = $this->input->post('id');
        if (!empty($report_id) && !empty($tag_id) && !empty($display_name)) {
            foreach ($tag_id as $key => $value) {
                $dataArray = array(
                    "report_id" => $report_id,
                    "tag_id" => $value,
                    "tag_name" => !empty($display_name[$key]) ? $display_name[$key] : '',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_module_report_tag_list", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Report Updated succesfully.');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_module_report_tag_list", $dataArray);
                    $this->session->set_flashdata('success', 'Report Added succesfully.');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'field must be required!.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addTopFill()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post('module_id');
        $resource_id = $this->input->post('resource_id');
        $top_status = $this->input->post('top_status');
        $mobile_view = $this->input->post('mobile_view');
        $top_tag_id = $this->input->post('top_tag_id');
        $top_label = $this->input->post('top_label');
        $divided_by = $this->input->post('divided_by');
        $id = $this->input->post('id');
        if (!empty($module_id) && !empty($resource_id) && !empty($top_tag_id) && !empty($top_label)) {
            $dataArray = array(
                "module_id" => $module_id,
                "resource_id" => $resource_id,
                "tag_id" => $top_tag_id,
                "disp_label" => !empty($top_label) ? $top_label : '',
                "divided_by" => !empty($divided_by) ? $divided_by : 0,
                "disp_status" => isset($top_status) && $top_status == 'on' ? '1' : '0',
                "mobile_view" => isset($mobile_view) && $mobile_view == 'on' ? '1' : '0',
                "updated_at" => CURRENT_DATETIME
            );
            if (isset($id) && $id > 0) {
                $this->Sitefunction->updateData("tbl_top_fill_kpi", "id", $id, $dataArray);
                $this->session->set_flashdata('success', 'Report Updated succesfully.');
            } else {
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_top_fill_kpi", $dataArray);
                $this->session->set_flashdata('success', 'Report Added succesfully.');
            }
        } else {
            $this->session->set_flashdata('error', 'field must be required!.');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addMailerReport($module_id = 0)
    {
        $report_id = $this->input->get("report_id");
        if (!empty($report_id)) {
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_auto_mailer_report", "id", $report_id);
            $this->data['edit_data_resource'] = $this->Sitefunction->getIdWiseDataAllData("tbl_auto_mailer_tag", "report_id", $report_id);
            // echo "<pre>";print_r($this->data['edit_data_resource']);exit();
            $resource_id = !empty($this->data['edit_data_resource'][0]->resource_id) ? $this->data['edit_data_resource'][0]->resource_id : '';
            $report_type = !empty($this->data['edit_data']->report_type) ? $this->data['edit_data']->report_type : '1';
            $whereArray = array();
            if ($report_type == '1') {
                $whereArray['parameter_name'] = 'counter';
            } else if ($report_type == '2') {
                $whereArray['parameter_name'] = 'analog';
            } else if ($report_type == '3') {
                $whereArray['parameter_name'] = 'boolean';
            } else {
                $whereArray = array();
            }
            $this->data['condition_array'] = $whereArray;
            // echo $resource_id;exit();
            $this->data['tagList'] = $this->ModuleModel->get_data_by_id("ank_tags", "resource_id", $resource_id, "", $whereArray);
            // echo $this->db->last_query();exit();
            // echo "<pre>";print_r($this->data['tagList']);exit();
        }

        $this->data['module_id'] = $module_id;
        $this->data['module_data'] = $this->SitefunctionIot->get_data_by_id("modules", "module_id", $module_id)[0] ?? "";
        // echo "<pre>"; print_r($this->data['module_data']);exit;
        $this->data['resource_list'] = $this->LocationModel->getLocationList($this->company_id);
        $this->data['userlist'] = $this->ModuleModel->get_data_by_id("users", "company_id", $this->company_id, "", array("user_role" => "5"));
        $this->data['dataList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_auto_mailer_report", "module_id", $module_id);
         $this->data['active_module'] = 'module_controls';
        $this->load->view('module/custom_report/add_mailer_report', $this->data);
    }
    public function getResourceListcompanywisee()
    {
        $resource_list = $this->LocationModel->getLocationList($this->company_id);
        echo json_encode($resource_list);
        exit();
    }
    public function resourceWisecounterTagList()
    {
        $resource_id = $this->input->get("resource_id");
        $report_type = $this->input->get("report_type");
        $whereArray = array();
        if ($report_type == '1') {
            $whereArray['parameter_name'] = 'counter';
        } else if ($report_type == '2') {
            $whereArray['parameter_name'] = 'analog';
        } else if ($report_type == '3') {
            $whereArray['parameter_name'] = 'boolean';
        } else {
            $whereArray = array();
        }

        $jsonData = $this->ModuleModel->get_data_by_id("ank_tags", "resource_id", $resource_id, "", $whereArray);
        echo json_encode($jsonData);
        exit();
    }
    public function addMailReport()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $module_id = $this->input->post('module_id');
        $resource_id = $this->input->post('resource_id');

        $subject_name = $this->input->post('subject_name');
        $tag_id = $this->input->post('tag_id');
        $user_ids = $this->input->post('user_ids');
        $body_content = $this->input->post('body_content');
        $report_type = $this->input->post('report_type');
        $tag_id_new = $this->input->post('tag_id_new');
        $id = $this->input->post('id');
        $edit_id = $this->input->post('edit_id');

        // for Multiresource MIS Production report 
        $location_id = $this->input->post('location_id');
        $frequency_type = $this->input->post('frequency_type');

        if ($report_type == 5 && !empty($location_id)) {
            $dataArray = array(
                "company_id" => $this->company_id,
                "module_id" => $module_id,
                "location_ids" => !empty($location_id) ? implode(",", $location_id) : '',
                "user_ids" => !empty($user_ids) ? implode(",", $user_ids) : '',
                "subject_name" => !empty($subject_name) ? $subject_name : '',
                "body_content" => !empty($body_content) ? $body_content : '',
                "frequency_type" => !empty($frequency_type) ? $frequency_type : '',
                "mail_status" => '1',
                "report_type" => !empty($report_type) ? $report_type : '1',
                "updated_at" => CURRENT_DATETIME
            );
            if (isset($id) && $id > 0) {
                $this->Sitefunction->updateData("tbl_auto_mailer_report", "id", $id, $dataArray);
                $this->session->set_flashdata('success', 'Report Updated succesfully.');
                $last_report_id = $id;
                $url = "admin/module/things_connect/mail/report/send/setting/" . $module_id;
            } else {
                $dataArray['created_at'] = CURRENT_DATETIME;
                $last_report_id = $this->Sitefunction->insertData("tbl_auto_mailer_report", $dataArray);
                $this->session->set_flashdata('success', 'Report Added succesfully.');
            }
        } else {
            if (!empty($resource_id) && !empty($subject_name) && !empty($tag_id) && !empty($user_ids)) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "module_id" => $module_id,
                    // "resource_id" => $resource_id,
                    // "tag_ids" => !empty($tag_id) ? implode(",",$tag_id) : '',
                    "user_ids" => !empty($user_ids) ? implode(",", $user_ids) : '',
                    "subject_name" => !empty($subject_name) ? $subject_name : '',
                    "body_content" => !empty($body_content) ? $body_content : '',
                    "mail_status" => '1',
                    "report_type" => !empty($report_type) ? $report_type : '1',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id) && $id > 0) {
                    $this->Sitefunction->updateData("tbl_auto_mailer_report", "id", $id, $dataArray);
                    $this->session->set_flashdata('success', 'Report Updated succesfully.');
                    $last_report_id = $id;
                    $url = "admin/module/auto/mailer/report/send/" . $module_id;
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $last_report_id = $this->Sitefunction->insertData("tbl_auto_mailer_report", $dataArray);
                    $this->session->set_flashdata('success', 'Report Added succesfully.');
                }
                if ($last_report_id > 0) {
                    foreach ($resource_id as $key => $value) {
                        $dataList = array(
                            "report_id" => $last_report_id,
                            "resource_id" => $value,
                            "tag_ids" => $tag_id[$key] ? implode(",", $tag_id[$key]) : '',
                            "updated_at" => CURRENT_DATETIME,
                        );
                        if (!empty($edit_id[$key]) && $edit_id[$key] > 0) {
                            $this->Sitefunction->updateData("tbl_auto_mailer_tag", "id", $edit_id[$key], $dataList);
                        } else {
                            $dataList['created_at'] = CURRENT_DATETIME;
                            $this->Sitefunction->insertData("tbl_auto_mailer_tag", $dataList);
                        }
                    }
                }
            } else {
                $this->session->set_flashdata('error', 'field must be required!.');
            }
        }
        redirect($url, 'refresh');
    }
    public function removeResourcesTagList()
    {
        $id = $this->input->get("id");
        if ($id) {
            // echo $id;exit;
            $this->Sitefunction->deleteData("tbl_auto_mailer_tag", "id", $id);
        }
    }
    public function deleteMailReport()
    {
        $id = $this->input->get('report_id');
        $this->Sitefunction->deleteData("tbl_auto_mailer_report", "id", $id);
        $this->session->set_flashdata('success', 'Report Deleted succesfully.');
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function sendMailReport()
    {
        $this->load->model('ComputerVisionModel');
        $this->load->library("excel");
        $todate = date('Y-m-d', strtotime("-1 days"));
        $report_id = $this->input->get('report_id');
        if (!empty($report_id)) {
            $report_data = $this->Sitefunction->getIdWiseData("tbl_auto_mailer_report", "id", $report_id);
            if (!empty($report_data)) {
                // echo "<pre>";print_r($report_data);exit();
                $subject = !empty($report_data->subject_name) ? $report_data->subject_name : 'Performance Report';
                $report_type = !empty($report_data->report_type) ? $report_data->report_type : '1';
                $body_content = !empty($report_data->body_content) ? $report_data->body_content : '';
                $resource_id = !empty($report_data->resource_id) ? $report_data->resource_id : '';
                $users_ids = !empty($report_data->user_ids) ? explode(",", $report_data->user_ids) : '';

                $tag_ids = !empty($report_data->tag_ids) ? explode(",", $report_data->tag_ids) : '';

                if (!empty($users_ids) && !empty($tag_ids) && !empty($resource_id)) {
                    $whereArray = array();
                    $select = array();
                    $table_columns = array();
                    if ($report_type == '1' || $report_type == '2') {
                        $table_name = "plc_floattable_" . $resource_id . "_dashboard";
                        $whereArray['DATE(shift_date)'] = $todate;
                        $select = array("shift_date", "shift_hour", "limit_count");
                        $table_columns = array("Date", "Hour", "Limit Count");
                    } else if ($report_type == '3') {
                        $whereArray['DATE(start_at)'] = $todate;
                        $table_name = "plc_floattable_" . $resource_id . "_boolean_dashboard";
                        $tag_ids = !empty($report_data->tag_ids) ? $report_data->tag_ids : 0;
                        $table_columns = array(
                            "Tag Data",
                            "Alias",
                            "Description",
                            "Start Time",
                            "End Time",
                            "Time Span (in minutes)",
                            "Target/Min",
                            "Actual Production",
                            "Efficiency %"
                        );
                    } else if ($report_type == '4') {
                        $select = array("id", "created_at");
                        $table_columns = array("ID", "Date");
                        $whereArray['DATE(created_at)'] = $todate;
                        $table_name = "plc_floattable_" . $resource_id;
                    }
                    if ($report_type == '3') {
                        $columns = "tag" . $tag_ids;
                        $array_arg = array('resource_id' => $resource_id, 'tag_id' => $columns, "fromdate" => date("Y-m-d", strtotime($todate)), "todate" => date("Y-m-d", strtotime($todate)));
                        $dataList = $this->ComputerVisionModel->resourceBooleanDashboardTableData($array_arg);
                        if (!empty($dataList)) {
                            // echo "<pre>";print_r($dataList);exit();
                            $object = new PHPExcel();
                            $object->setActiveSheetIndex(0);
                            $column = 0;
                            foreach ($table_columns as $field) {
                                $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
                                $column++;
                            }

                            $excel_row = 2;
                            foreach ($dataList as $row) {
                                $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id' => $tag_ids, 'actual_value' => $row->tag_data, 'deleted_at' => '0000-00-00 00:00:00'));
                                $efficiency_val = 0;
                                if (!empty($row->actual_production) && !empty($alias) && !empty($alias->minutes_target)) {
                                    $target_d =   ($row->time_span * $alias->minutes_target);
                                    if ($target_d == 0) {
                                        $efficiency_val = "-";
                                    } else {
                                        $efficiency_val = round((($row->actual_production / $target_d) * 100), 2);
                                    }
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row->tag_data);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, ($alias ? $alias->alias_value : ''));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, ($alias ? $alias->description : ''));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row->start_at);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row->end_at);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row->time_span);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, ($alias && $alias->minutes_target != '') ? ($row->time_span * $alias->minutes_target) : 0);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, ($row->actual_production) ? $row->actual_production : 0);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $efficiency_val);

                                $excel_row++;
                            }

                            $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
                            ob_start();
                            $object_writer->save('php://output');
                            $excelOutput = ob_get_contents();
                            ob_end_clean();

                            $message = "<p>Dear Sir/Ma'am,</p>";
                            $message .= $body_content;
                            $attach = $excelOutput;
                            $usersEmailArray = array();
                            foreach ($users_ids as $user_key => $user_v) {
                                $users = $this->Sitefunction->getIdWiseData("users", "user_id", $user_v);
                                if ($users->is_email_notification == 1 && !empty($users->email)) {
                                    $usersEmailArray[] = $users->email;
                                }
                            }
                            if (!empty($usersEmailArray)) {
                                $res = $this->EmailModel->sendAutoEmailReport($users->email, null, $subject, $message, null, $attach, "excel");
                                if ($res) {
                                    $this->session->set_flashdata('success', 'Email send successfully.');
                                    // echo "Email send successfully<br>";
                                } else {
                                    $this->session->set_flashdata('error', 'error.');
                                    // echo "error";
                                }
                            }
                        }
                    } else {
                        $columnsList = $this->IOTModel->fieldList($table_name);
                        $columnsList = is_array($columnsList) ? $columnsList : [];
                        foreach ($tag_ids as $tk => $tv) {
                            $columns = "";
                            if ($report_type == '1') {
                                $columns = "tag" . $tv;
                            } else if ($report_type == '2') {
                                $columns_avg = "tag" . $tv . "_avg";
                                $columns_min = "tag" . $tv . "_min";
                                $columns_max = "tag" . $tv . "_max";
                                if (in_array($columns_avg, $columnsList)) {
                                    $select[] = $columns_avg;
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $tv);
                                    $table_columns[] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? ucfirst($ank_tagsData->tag_type) . '_avg' : $columns_avg;
                                }
                                if (in_array($columns_min, $columnsList)) {
                                    $select[] = $columns_min;
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $tv);
                                    $table_columns[] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? ucfirst($ank_tagsData->tag_type) . '_min' : $columns_min;
                                }
                                if (in_array($columns_max, $columnsList)) {
                                    $select[] = $columns_max;
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $tv);
                                    $table_columns[] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? ucfirst($ank_tagsData->tag_type) . '_max' : $columns_max;
                                }
                            } else if ($report_type == '3') {
                                $columns = "tag" . $tv;
                            } else if ($report_type == '4') {
                                $columns = "tag" . $tv;
                            }
                            if (in_array($columns, $columnsList)) {
                                $select[] = $columns;
                                $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $tv);
                                $table_columns[] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            }
                        }
                        $dataArray = $this->ModuleModel->get_data_by_id($table_name, "", "", $select, $whereArray);
                        // echo "<pre>";print_r($dataArray);exit();
                        if (!empty($table_columns) && !empty($select) && !empty($dataArray)) {
                            $object = new PHPExcel();
                            $object->setActiveSheetIndex(0);
                            $column = 0;
                            foreach ($table_columns as $field) {
                                $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
                                $column++;
                            }
                            $excel_row = 2;
                            foreach ($dataArray as $row) {
                                foreach ($select as $key => $value) {
                                    if ($value == "shift_hour") {
                                        $fromTime = date("H:i", strtotime($row->$value . ":00"));
                                        $toTime = date("H:i", strtotime(1 + $row->$value . ":00"));
                                        $object->getActiveSheet()->setCellValueByColumnAndRow($key, $excel_row, $fromTime . ' - ' . $toTime);
                                    } else {
                                        $object->getActiveSheet()->setCellValueByColumnAndRow($key, $excel_row, $row->$value);
                                    }
                                }
                                $excel_row++;
                            }
                            // send as email
                            $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
                            ob_start();
                            $object_writer->save('php://output');
                            $excelOutput = ob_get_contents();
                            ob_end_clean();
                            $message = "<p>Dear Sir/Ma'am,</p>";
                            $message .= $body_content;
                            $attach = $excelOutput;
                            $email_array = array();
                            // echo $attach;exit();
                            foreach ($users_ids as $user_key => $user_v) {
                                $users = $this->Sitefunction->getIdWiseData("users", "user_id", $user_v);
                                if ($users->is_email_notification == 1 && !empty($users->email)) {
                                    $email_array[] = $users->email;
                                }
                            }
                            if (!empty($email_array)) {
                                $res = $this->EmailModel->sendAutoEmailReport($email_array, null, $subject, $message, null, $attach, "excel");
                                if ($res) {
                                    $this->session->set_flashdata('success', 'Email send successfully.');
                                } else {
                                    $this->session->set_flashdata('error', 'error.');
                                }
                            }
                        } else {
                            $this->session->set_flashdata('error', 'No data found!');
                        }
                    }
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }


    /*add Unit Economics graph */
    public function addUnitGraph()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $graph_status = $this->input->post("graph_status");
        $mobile_view = $this->input->post("mobile_view");
        $group_id = $this->input->post("group_id");
        $tag1 = $this->input->post("tag1");
        $tag2 = $this->input->post("tag2");
        $graph_label = $this->input->post("graph_label");
        $graph_order = $this->input->post("graph_order");
        $legend_label = $this->input->post("legend_label");
        $operator_type = $this->input->post("operator_type");
        $label_type = $this->input->post("label_type");

        $id = $this->input->post("id");

        if (!empty($module_id) && !empty($resource_id) && !empty($tag1) && !empty($tag2) && !empty($graph_label)) {
            foreach ($tag1 as $key_id => $row_id) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "resource_id" => $resource_id,
                    "group_id" => isset($group_id[$key_id]) ? $group_id[$key_id] : 0,
                    "tag1" => $row_id,
                    "tag2" => !empty($tag2[$key_id]) ? $tag2[$key_id] : '',
                    "graph_label" => isset($graph_label[$key_id]) ? $graph_label[$key_id] : '',
                    "legend_label" => isset($legend_label[$key_id]) ? $legend_label[$key_id] : '',
                    "operator_type" => isset($operator_type[$key_id]) ? $operator_type[$key_id] : '',
                    "graph_order" => isset($graph_order[$key_id]) ? $graph_order[$key_id] : '',
                    "label_type" => !empty($label_type) ? $label_type : 'graph',
                    "graph_status" => isset($graph_status[$key_id]) && $graph_status[$key_id] == 'on' ? '1' : '0',
                    "mobile_view" => isset($mobile_view[$key_id]) && $mobile_view[$key_id] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key_id]) && $id[$key_id] > 0) {
                    $status = $this->Sitefunction->updateData("tbl_unit_economics_graphs", "id", $id[$key_id], $dataArray);
                    $this->session->set_flashdata('success', 'Graph Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_unit_economics_graphs", $dataArray);
                    $this->session->set_flashdata('success', 'Graph Labels Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteUnitGraph()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_unit_economics_graphs", "id", $id);
        }
    }
    public function addNewBooleanKPIReport()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $graph_status = $this->input->post("graph_status");
        $group_id = $this->input->post("group_id");
        $boolean_tag = $this->input->post("boolean_tag");
        $boolean_type = $this->input->post("boolean_type");
        $dispaly_label = $this->input->post("dispaly_label");
        $graph_order = $this->input->post("graph_order");
        $label_topfill = $this->input->post("label_topfill");
        $formula = $this->input->post("formula");



        $mobile_view = $this->input->post("mobile_view");
        // $graph_label = $this->input->post("graph_label");
        // $legend_label = $this->input->post("legend_label");

        $id = $this->input->post("id");

        if (!empty($module_id) && !empty($resource_id) && !empty($boolean_tag) && !empty($boolean_type) && !empty($dispaly_label)) {
            foreach ($boolean_tag as $key_id => $row_id) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "resource_id" => $resource_id,
                    "group_id" => isset($group_id[$key_id]) ? $group_id[$key_id] : 0,
                    "tag_id" => $row_id,
                    "display_label" => isset($dispaly_label[$key_id]) ? $dispaly_label[$key_id] : '',
                    "kpi_type" => !empty($boolean_type[$key_id]) ? $boolean_type[$key_id] : '',
                    "tag_formula" => isset($formula[$key_id]) ? $formula[$key_id] : '',
                    "kpi_order" => isset($graph_order[$key_id]) ? $graph_order[$key_id] : '',
                    "kpi_status" => isset($graph_status[$key_id]) && $graph_status[$key_id] == 'on' ? '1' : '0',
                    "label_topfill" => isset($label_topfill[$key_id]) && $label_topfill[$key_id] == 'on' ? '1' : '0',
                    "kpi_mobile_view" => isset($mobile_view[$key_id]) && $mobile_view[$key_id] == 'on' ? '1' : '0',
                    "updated_at" => CURRENT_DATETIME
                );
                // echo "<pre>";print_r($dataArray);exit();
                if (isset($id[$key_id]) && $id[$key_id] > 0) {
                    $status = $this->Sitefunction->updateData("tbl_boolean_tag_kpi", "id", $id[$key_id], $dataArray);
                    $this->session->set_flashdata('success', 'Boolean KPI Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_boolean_tag_kpi", $dataArray);
                    $this->session->set_flashdata('success', 'Boolean KPI Labels Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteBooleanKPI()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_boolean_tag_kpi", "id", $id);
        }
    }
    /*end*/

    /* Kiran : 23022022*/
    public function audit_formstyle($module_id)
    {
        $moduledata = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id), "module_id,module_name,audit_form_style");
        if (!$moduledata) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        $data['moduledata'] = $moduledata[0];
        $this->load->view("module/module_new/module_audit_form_style", $data);
    }
    public function audit_formstyle_store()
    {
        $module_id = $this->input->post("module_id");
        $audit_form_style = $this->input->post("audit_form_style");

        if (!$module_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $moduleupdate = array("audit_form_style" => $audit_form_style);
        $this->Sitefunction->updateData("modules", "module_id", $module_id, $moduleupdate);

        $this->session->set_flashdata('success', 'Audit form style changed successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    /*mom dashboard setting*/
    public function momDashboardSetting($module_id)
    {
        $this->data['module_id'] = $module_id;
        $this->data['moduleData'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['staticLabel'] = $this->SitefunctionIot->get_data_by_id("tbl_mom_default_label", "label_type", "kpi", "*", array("label_status" => "1"));
        $this->data['staticGraph'] = $this->SitefunctionIot->get_data_by_id("tbl_mom_default_label", "label_type", "graph", "*", array("label_status" => "1"));
        // echo "<pre>";print_r($this->data['staticGraph']);exit();
        $this->data['kpiLabels'] = $this->ModuleModel->getMomLabelList($module_id, 'kpi');
        $this->data['graphLabels'] = $this->ModuleModel->getMomLabelList($module_id, 'graph');
        $this->load->view('module/module_new/mom_setting', $this->data);
    }
    public function addMomLabel()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $label_status = $this->input->post("label_status");
        $label_name = $this->input->post("label_name");
        $label_disp_name = $this->input->post("label_disp_name");
        $label_order = $this->input->post("label_order");
        $label_type = $this->input->post("label_type");
        $id = $this->input->post("id");

        $edit_id = $this->input->post("edit_id");
        if (!empty($module_id) && !empty($label_disp_name)) {
            foreach ($edit_id as $key_id => $row_id) {
                $dataArray = array(
                    "module_id" => $module_id,
                    "label_id" => $row_id,
                    "label_disp_name" => isset($label_disp_name[$key_id]) ? $label_disp_name[$key_id] : '',
                    "label_order" => !empty($label_order[$key_id]) ? $label_order[$key_id] : '',
                    "label_status" => isset($label_status[$key_id]) && $label_status[$key_id] == 'on' ? '1' : '0',
                    "label_type" => isset($label_type[$key_id]) ? $label_type[$key_id] : '',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key_id]) && $id[$key_id] > 0) {
                    $status = $this->Sitefunction->updateData("tbl_mom_label_list", "id", $id[$key_id], $dataArray);
                    $this->session->set_flashdata('success', 'KPI Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_mom_label_list", $dataArray);
                    $this->session->set_flashdata('success', 'KPI Labels Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function getResourceList()
    {
        $module_ids = $this->input->get("module_ids");
        if (empty($module_ids)) {
            return false;
        }
        $location_list = $this->ModuleModel->getResourceListModuleWise(implode(",", $module_ids));
        echo json_encode($location_list);
    }
    public function weldModuleConfig()
    {
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');

        $module_id = $this->input->get("module_id");
        $this->data['module'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        // $this->data['dashboard_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_weld_insight_dashboard","dashboard_status",'1');

        $this->data['dashboard_list'] = $this->SitefunctionIot->get_data_by_id("tbl_weld_dashboard", "dashboard_status", '1', "*", array("deleted_at" => "0000-00-00 00:00:00"));
        // echo $this->db->last_query();
        // echo "<pre>";print_r($this->data['dashboard_list']);exit();


        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_dashboard_config", "module_id", $module_id, "*", array("deleted_at" => "0000-00-00 00:00:00"), "dashboard_type", "ASC");

        $this->data['module_id'] = $module_id;

        // $this->load->view("module/module_new/dashboard_modal",$this->data);
        $this->load->view("module/module_new/weld_config_modal", $this->data);
    }
    public function enableWeldInsightGraph()
    {

        $module_id = $this->input->get("module_id");
        $this->data['module'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);

        // $this->data['dashboard_list'] = $this->SitefunctionIot->get_data_by_id("tbl_weld_dashboard","dashboard_status",'1',"*",array("deleted_at"=>"0000-00-00 00:00:00"));


        // $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_dashboard_config","module_id",$module_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"dashboard_type","ASC");

        $this->data['module_id'] = $module_id;

        $this->load->view("module/module_new/weld_insight_modal", $this->data);
    }
    public function add_weld_config()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $dashboard_status = $this->input->post("dashboard_status");
        $dashboard_id = $this->input->post("dashboard_id");
        $dashboard_title = $this->input->post("dashboard_title");
        $bg_color = $this->input->post("bg_color");
        $dashboard_order = $this->input->post("dashboard_order");
        $weld_insight_status = $this->input->post("weld_insight_status");
        $weld_insight_status = isset($weld_insight_status) && $weld_insight_status == "1" ? $weld_insight_status : '0';
        $id = $this->input->post("id");

        if (!empty($module_id) && !empty($dashboard_id[0])) {

            $module_arr = array("weld_insight_status" => $weld_insight_status);
            $this->Sitefunction->updateData("modules", "module_id", $module_id, $module_arr);

            foreach ($dashboard_id as $key => $db_id) {
                $main_labels = $this->Sitefunction->getIdWiseData("tbl_weld_dashboard", "id", $db_id);
                $dashboard_type = !empty($main_labels) && !empty($main_labels->dashboard_type) ? $main_labels->dashboard_type : 'dashboard';
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "module_id" => $module_id,
                    "dashboard_id" => $db_id,
                    "dashboard_type" => $dashboard_type,
                    "dashboard_title" => isset($dashboard_title[$key]) ? $dashboard_title[$key] : '',
                    "dashboard_status" => isset($dashboard_status[$key]) && $dashboard_status[$key] == 'on' ? '1' : '0',
                    "dashboard_order" => !empty($dashboard_order[$key]) ? $dashboard_order[$key] : '',
                    "bg_color" => isset($bg_color[$key]) ? $bg_color[$key] : '',
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key]) && $id[$key] > 0) {
                    $status = $this->Sitefunction->updateData("tbl_weld_insight_dashboard_config", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Dashboard & Report Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_weld_insight_dashboard_config", $dataArray);
                    $this->session->set_flashdata('success', 'Dashboard & Report Labels Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function addWeldDashboardData()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_id");
        $status = $this->input->post("status");
        $is_mobile_view = $this->input->post("is_mobile_view");
        $energy_tag = $this->input->post("energy_tag");
        $wire_tag = $this->input->post("wire_tag");
        $order = $this->input->post("order");
        $id = $this->input->post("id");
        if (!empty($module_id) && !empty($resource_id[0])) {

            foreach ($resource_id as $key => $rid) {
                $checkResourceExists = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_label_config", "resource_id", $rid, "*", array("module_id" => $module_id, "deleted_at" => "0000-00-00 00:00:00", "id !=" => $id[$key]));
                if (!empty($checkResourceExists[0])) {
                    $this->session->set_flashdata('error', 'Resource already exists!');
                    continue;
                }
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "module_id" => $module_id,
                    "resource_id" => $rid,
                    "energy_tag_id" => isset($energy_tag[$key]) ? $energy_tag[$key] : '',
                    "wire_tag_id" => isset($wire_tag[$key]) ? $wire_tag[$key] : '',
                    "mobile_view" => isset($is_mobile_view[$key]) && $is_mobile_view[$key] == 'on' ? '1' : '0',
                    "label_status" => isset($status[$key]) && $status[$key] == 'on' ? '1' : '0',
                    "label_order" => !empty($order[$key]) ? $order[$key] : 0,
                    "updated_at" => CURRENT_DATETIME
                );
                if (isset($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_weld_insight_label_config", "id", $id[$key], $dataArray);
                    $this->session->set_flashdata('success', 'Dashboard & Report Labels Updated Successfully');
                } else {
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_weld_insight_label_config", $dataArray);
                    $this->session->set_flashdata('success', 'Dashboard & Report Labels Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteWeldLabel()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_weld_insight_label_config", "id", $id);
        }
    }
    public function performanceReportSetting($module_id)
    {
        // echo $module_id;
        // $report_id = $this->input->get("report_id");
        // if(!empty($report_id) && $report_id > 0){
        //     $this->data['reportedit'] = $this->Sitefunction->getIdWiseData("tbl_module_report_list","id",$report_id);
        //     if(!empty($this->data['reportedit'])){
        //         $this->data['tagList'] = $this->Sitefunction->getIdWiseDataAllData("ank_tags","resource_id",$this->data['reportedit']->resource_id);
        //         // echo "<pre>";print_r($this->data['tagList']);exit();
        //     }
        // }
        $this->data['module_id'] = $module_id;
        $this->data['resource_list'] = $this->LocationModel->getLocationList($this->company_id);
        $this->data['report_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_performance_setting", "module_id", $module_id);
        $this->load->view('module/custom_report/add_performance_setting', $this->data);
    }
    public function get_tag()
    {
        $resource_id = $this->input->get('resource_id');
        $tag_list = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $resource_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));
        echo json_encode($tag_list);
        exit();
    }
    public function addPerformanceSetting()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $report_name = $this->input->post("report_name");
        $resource_id = $this->input->post("resource_id");
        $tag_ids = $this->input->post("tag_ids");
        $distinct_status = $this->input->post("distinct_status");
        $id = $this->input->post("id");
        if (!empty($resource_id) && !empty($tag_ids)) {
            foreach ($resource_id as $key => $rcid) {
                $data_array = array(
                    "comapny_id" => $this->company_id,
                    "module_id" => $module_id,
                    "report_title" => $report_name,
                    "resource_id" => $rcid,
                    "tag_id" => $tag_ids[$key],
                    "distinct_status" => isset($distinct_status[$key]) && $distinct_status[$key] == 'on' ? 1 : 0,
                    "updated_at" => CURRENT_DATETIME,
                );
                if (!empty($id[$key]) && $id[$key] > 0) {
                    $this->Sitefunction->updateData("tbl_performance_setting", "id", $id[$key], $data_array);
                    $this->session->set_flashdata('success', 'Performance Report Updated Successfully');
                } else {
                    $data_array['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_performance_setting", $data_array);
                    $this->session->set_flashdata('success', 'Performance Report Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function performance_report_delete()
    {
        $id = $this->input->get("id");
        if ($id) {
            // echo $id;exit;
            $this->Sitefunction->deleteData("tbl_performance_setting", "id", $id);
        }
    }
    /* end */
    //to download module setting #vipin@24032023
    public function moduleSettingDownload($module_id)
    {
        //get basic details of module
        $edit_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $module_id);
        $array_arg = array('company_id' => $this->company_id, 'module_id' => $module_id);
        //get all user mapped with module
        $users = $this->ModuleModel->getSelectedUserInModules($array_arg);
        $module_url = $this->Sitefunction->fetchData("modules_url", array("module_id" => $module_id));

        //get all checksheet mapped with module
        $checksheet = $this->db->select('group_concat(fvf_main_form_name) as form_list')->get_where('form_via_form_main_forms', array('module_id' => $module_id, 'deleted_at' => '0000-00-00 00:00:00'))->row();
        // print_r($checksheet);
        // exit;
        $is_module_status = ($edit_data->module_status == 1) ? 'Enable' : 'Disable';
        $is_module_dashboard_status = ($edit_data->module_dashboard_status == 1) ? 'Enable' : 'Disable';
        $is_notification_status = ($edit_data->notification_status == 1) ? 'Enable' : 'Disable';
        $arr[] = array('Module Name', $edit_data->module_name);
        $arr[] = array('Module Type', ucfirst($edit_data->module_type));
        $arr[] = array('Module Status', $is_module_status);
        $arr[] = array('Module Dashboard Status', $is_module_dashboard_status);
        $arr[] = array('Email Notification', $is_notification_status);
        $arr[] = array('Users Mapped', $users->name);
        $arr[] = array('Dashboard URL', $module_url[0]->url);
        $arr[] = array('Checksheet Mapped', $checksheet->form_list);

        $head_data = array('Label', 'Value');
        $row_data = $arr;
        //export to excel
        ob_clean();
        $this->load->library("excel");
        //create object
        $this->excel = new PHPExcel();

        //set excel data
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('Countries');
        $this->excel->getActiveSheet()->fromArray($head_data, null, 'A1');
        $this->excel->getActiveSheet()->getStyle("A1:B1")->getFont()->setBold(true);
        $i = 2;
        foreach ($row_data as $value) {
            $this->excel->getActiveSheet()->fromArray($value, null, 'A' . $i);
            $i++;
        }

        $filename = $edit_data->module_name . ' Module.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache

        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
        // $data['edit_data'] = $edit_data;
        // $data['module_id'] = $module_id;
    }





    //To Do :  set workflow limit flag (subhanshu)

    public function moduleSetting()
    {
        $is_onlyNcDetail = $this->input->post('is_onlyNcDetail');
        $is_message_alert = $this->input->post('is_message_alert'); //@kiran@28092023
        $workflow_limit_flag = $this->input->post('set_workflow_limit');
        $module_id = $this->input->post('module_id');

        //@kiran@04122023
        $is_detailbtn_task = $this->input->post('is_detailbtn_task');
        $is_detailbtn_form = $this->input->post('is_detailbtn_form');

        //#vipin@19Feb2024
        $is_expiry_date = $this->input->post('is_expiry_date');
        $expiry_date = $this->input->post('expiry_date');

        $save_ar = array(
            "is_onlyNcDetail" => $is_onlyNcDetail ?? 0,
            "workflow_limit_flag" => $workflow_limit_flag ? $workflow_limit_flag : 0,
            "is_message_alert" => $is_message_alert ? 1 : 0,
            "is_detailbtn_task" => $is_detailbtn_task ? 1 : 0,
            "is_detailbtn_form" => $is_detailbtn_form ? 1 : 0,
            "expiry_date" => $is_expiry_date ? $expiry_date : null
        );
        $this->Sitefunction->updateData("modules", "module_id", $module_id, $save_ar);
        redirect($_SERVER['HTTP_REFERER']);
    }

    // Nilesh 04/04/2023
    public function autoMailReportSetting($module_id = 0)
    {
        // echo $module_id;exit();
        $report_id = $this->input->get("report_id");
        if (!empty($report_id)) {
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_auto_mailer_report", "id", $report_id);
        }
        $this->data['module_id'] = $module_id;
        $this->data['module_data'] = $this->SitefunctionIot->get_data_by_id("modules", "module_id", $module_id)[0] ?? "";
        $this->data['resource_list'] = $this->IOTModel->machineList_New($module_id);
        // echo "<pre>";print_r($this->data['machine_list']);exit();
        $this->data['userlist'] = $this->ModuleModel->get_data_by_id("users", "company_id", $this->company_id, "", array("user_role" => "5"));
        $this->data['dataList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_auto_mailer_report", "module_id", $module_id);
        $this->load->view('module/custom_report/things_conncet_mail_report', $this->data);
    }

    /*@Nilesh @03/11/2023 Edit Module */
    public function editModule($module_id)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            redirect('admin/module/new/list', 'refresh');
        }
        //@kiran@31072024 - Module edit icon access removed from company admin account : 4217
        if ($this->user_role != 2):
        //redirect("admin/dashboard");//line commented @kiran@06092024
        endif;
        $edit_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $module_id);
        $data['edit_data'] = $edit_data;
        $data['module_id'] = $module_id;
        $data['active_module'] = 'module_edit';
        $data['moduletype_list'] = $this->CommonConnectionModel->getTableData("module_static");
        $data['moduledepartment_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_department_master", "company_id", $this->company_id);
        $this->load->view("module/module_new/module_edit", $data);
    }
    /*@Nilesh @03/11/2023 module list show */
    public function listModule()
    {
        $this->UrlAccessModel->canAcessSettings([2, 7]); //@mitesh@14112024#brokenaccesscontrol
        $data['active_module'] = 'module_list';
        $this->load->view("module/module_new/module_list", $data);
    }
    /*@Nilesh @03/11/2023 module list filter */
    public function listFilter()
    {
        if ($this->user_role == 2 || $this->user_role == 7) {
            $postData = $this->input->post();

            ## Read value
            $draw = $postData['draw'];
            $start = $postData['start'];
            $rowperpage = $postData['length']; // Rows display per page
            $columnIndex = $postData['order'][0]['column']; // Column index
            $columnName = $postData['columns'][$columnIndex]['data']; // Column name
            $searchValue = trim((string) $postData['search']['value']); // Search value 

            $user_modules = '';
            if ($this->user_role == 5 || $this->user_role == 7) { // @maulik@18072024 - add condition for it admin to get only admin purpose modules list for edit
                $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
                //$user_modules = $user_data->user_modules;
                //@kiran@20062024#userAdminModule - Normal admin show assigned modules for admin purpose
                $user_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
            }
            $arg_total = array("company_id" => $this->company_id, "searchValue" => $searchValue, 'user_modules' => $user_modules, "is_total" => 1);

            $totalRecords = $this->ModuleModel->module_list($arg_total);

            $arg = array("company_id" => $this->company_id, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, 'user_modules' => $user_modules);

            $records = $this->ModuleModel->module_list($arg);

            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->ModuleModel->module_list($arg);

            $response = array(
                "draw" => intval($draw),
                "iTotalRecords" => $totalRecords,
                "iTotalDisplayRecords" => $totalRecordsWithFilter,
                "aaData" => $records
            );
            // echo "<pre>";print_r($response);exit();
            echo json_encode($response);
        }
    }
    /*end*/
    /*@Nilesh @06/11/2023 module dashboard setting module show */
    public function formDashboardSetting()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->load->view("module/module_new/module_model/modulesettingmodel", $this->data);
    }
    public function moduleUserModel()
    {
        $module_id = $this->input->get("module_id");
        // $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
        $this->data['userlist'] = $this->ModuleModel->getUserListModules($this->company_id);
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/module_model/moduleuserassign", $this->data);
    }
    public function iotModuleDsahboardStyle()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/module_model/iotdashboardstylemodel", $this->data);
    }
    public function formviaformModuleDsahboardStyle()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/module_model/formviaformdashboardstylemodel", $this->data);
    }
    public function moduleLocationModel()
    {
        $module_id = $this->input->get("module_id");
        // $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/module_model/modulelocationmodel", $this->data);
    }

    public function viewControls($module_id)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($this->user_role == 2 || $this->user_role == 7) {
            $module_data = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
            $module_department_name = '';
            if ($module_data->module_department) {
                $module_department_name = $this->SitefunctionIot->get_data_by_id("tbl_department_master", "id", $module_data->module_department, "master_name", array("deleted_at" => "0000-00-00 00:00:00"), "id", "DESC")[0]->master_name ?? "";
                $this->data['module_department_name'] = $module_department_name;
            }
            $this->data['module_data'] = $module_data;
            $this->data['module_id'] = $module_id;

            //@mitesh@30102024
            //$token = generate_csrf_token("custom_csrf_token_module_list");
            //$this->data['csrf'] = $token;
            $this->data['active_module'] = 'module_controls';
            $this->data['company_id'] = $this->company_id;

            $this->load->view("module/module_new/view_module_controls", $this->data);
        } else {
            show_error('Access Denied', 403);
            die;
        }
    }

    public function moduleSettingsModel()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module_id'] = $module_id;
        $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
        $this->load->view("module/module_new/module_model/module_settings_model", $this->data);
    }
    public function updateModule()
    {
        $default_calender_view = $this->input->post('default_calender_view');
        $module_id = $this->input->post('module_id');

        $save_ar = array(
            "calendar_default_tab_view" => $default_calender_view ?? 1,
        );
        $this->Sitefunction->updateData("modules", "module_id", $module_id, $save_ar);
        $this->session->set_flashdata('success', 'Updated Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function moduleDetails($module_id)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        //@kiran@01042025#moduledetailnewrow
        $module_details_id = $this->input->get('module_details_id');
        $this->data['module_data'] = null;
        //end

        $this->data['module_id'] = $module_id;

        if ($module_id) {
            if ($module_details_id) {
                $this->data['module_data'] = $this->Sitefunction->fetchData('module_details', array("id" => $module_details_id))[0] ?? '';
            }
            $this->data['module_details'] = $this->Sitefunction->fetchData('modules', array("module_id" => $module_id), "module_id,module_name,created_at")[0] ?? '';
        }

        //@kiran@01042025#moduledetailnewrow
        $this->data['list'] = $this->Sitefunction->fetchData('module_details', array("module_id" => $module_id, "deleted_at" => NULL)) ?? [];
        //end
        $this->data['active_module'] = 'module_detail';

        // echo '<pre>';print_r($this->data); echo '</pre>';exit;
        $this->load->view("module/module_new/module_details", $this->data);
    }

    public function storeDetails()
    {
        //error_reporting(E_ALL);
        //ini_set('display_errors', '1');
        $module_id = $this->input->post('module_id');
        $module_details_id = $this->input->post('module_details_id');
        $consultant_email = $this->input->post('consultant_email');
        $po_number = $this->input->post('po_number');
        $start_date = $this->input->post('start_date');
        $client_name = $this->input->post('client_name');
        $location = $this->input->post('location');
        $tag1 = $this->input->post('tag1');
        $tag2 = $this->input->post('tag2');
        $project_type = $this->input->post('project_type');
        $project_status = $this->input->post('project_status');
        $link_design_document = $this->input->post('link_design_document');
        $display_text = $this->input->post('display_text');
        $link_availability = $this->input->post('link_availability');
        $design_document_status = $this->input->post('design_document_status');
        $communication_log_status = $this->input->post('communication_log_status');
        $amc_month = $this->input->post('amc_month');
        $amc_amount = $this->input->post('amc_amount');
        $company_spoc_1 = $this->input->post('company_spoc_1');
        // $company_spoc_2 = $this->input->post('company_spoc_2');

        // echo '<pre>';print_r($project_status);exit;

        // @kiran@03092024
        $amc_module_type = $this->input->post('amc_module_type');
        $last_amc_date = $this->input->post('last_amc_date');
        //End

        $financial_year = $this->input->post('financial_year');

        //@kiran@01042025#moduledetailnewrow
        $alreadyData = null;
        if ($module_details_id) {
            $array_arg = array("id" => $module_details_id);
            $alreadyData = $this->Sitefunction->fetchData("module_details", $array_arg);
        }
        //End

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        //@kiran@07102025 - datepicker change date format
        if($start_date){
            $date = DateTime::createFromFormat('d/m/Y', $start_date);
            $start_date =  $date->format('Y-m-d');
        }
        if($last_amc_date){
            $date = DateTime::createFromFormat('d/m/Y', $last_amc_date);
            $last_amc_date =  $date->format('Y-m-d');
        }
        //end

        if ($alreadyData) {
            $update_module_details_data = array(
                "module_id" => $module_id ?? 0,
                "consultant_name" => $consultant_email ?? null,
                "po_number" => $po_number ?? null,
                "start_date" => $start_date ?? null,
                "client_name" => $client_name ?? null,
                "location" => $location ?? null,
                "tag1" => $tag1 ?? null,
                "tag2" => $tag2 ?? null,
                "project_type" => $project_type ?? null,
                "project_status" => $project_status ?? null,
                "link_design_document" => $link_design_document ?? null,
                "display_text" => $display_text ?? null,
                "link_availability" => $link_availability ?? null,
                "design_document_status" => $design_document_status ?? null,
                "communication_log_status" => $communication_log_status ?? null,
                "amc_month" => $amc_month ?? null,
                "amc_amount" => $amc_amount ?? null,
                "company_spoc1" => $company_spoc_1 ?? null,
                // "company_spoc2" => $company_spoc_2 ?? null,
                "amc_module_type" => $amc_module_type ?? null,
                "last_amc_date" => $last_amc_date ?? null,
                "updated_at" => CURRENT_DATETIME,
            );

            //@kiran@24042025 - Improvement - Allow Multiple attachment 2 upload in module details
            if (isset($_FILES['attachment_file2']) && !empty($_FILES['attachment_file2']['name'])) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/' . $module_id . '/module-attachments/';
                $argFile = (object)array("fileName" => 'attachment_file2', "upload_path" => $upload_path);
                $payment_temp_file = $this->ImageUpload->imageUploadNew($argFile);
                if ($payment_temp_file) {
                    $update_module_details_data['attachment_file2'] = $payment_temp_file;
                    $update_module_details_data['attachment_file2_path'] = $this->company_id . '/' . $module_id . '/module-attachments/' . $payment_temp_file;
                }
            }
            //end

            //@kiran@01042025#moduledetailnewrow
            $update_module_details_data['financial_year'] = $financial_year;
            if (isset($_FILES['attachment_file']) && $_FILES['attachment_file']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/' . $module_id . '/module-attachments/';
                $argFile = (object)array("fileName" => 'attachment_file', "upload_path" => $upload_path);
                $payment_temp_file = $this->ImageUpload->imageUploadNew($argFile);
                if ($payment_temp_file) {
                    $update_module_details_data['attachment_file'] = $payment_temp_file;
                    $update_module_details_data['attachment_file_path'] = $this->company_id . '/' . $module_id . '/module-attachments/' . $payment_temp_file;
                }
            }
            //end

            $this->Sitefunction->updateData("module_details", "id", $module_details_id, $update_module_details_data);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        } else {
            $insert_data = array(
                "module_id" => $module_id ?? 0,
                "consultant_name" => $consultant_email ?? null,
                "po_number" => $po_number ?? null,
                "start_date" => $start_date ?? null,
                "client_name" => $client_name ?? null,
                "location" => $location ?? null,
                "tag1" => $tag1 ?? null,
                "tag2" => $tag2 ?? null,
                "project_type" => $project_type ?? null,
                "project_status" => $project_status ?? null,
                "link_design_document" => $link_design_document ?? null,
                "display_text" => $display_text ?? null,
                "link_availability" => $link_availability ?? null,
                "design_document_status" => $design_document_status ?? null,
                "communication_log_status" => $communication_log_status ?? null,
                "amc_month" => $amc_month ?? null,
                "amc_amount" => $amc_amount ?? null,
                "company_spoc1" => $company_spoc_1 ?? null,
                // "company_spoc2" => $company_spoc_2 ?? null,
                "amc_module_type" => $amc_module_type ?? null,
                "last_amc_date" => $last_amc_date ?? null,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME,
            );

            //@kiran@24042025 - Improvement - Allow Multiple attachment 2 upload in module details
            if (isset($_FILES['attachment_file2']) && $_FILES['attachment_file2']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/' . $module_id . '/module-attachments/';
                $argFile = (object)array("fileName" => 'attachment_file2', "upload_path" => $upload_path);
                $payment_temp_file = $this->ImageUpload->imageUploadNew($argFile);
                if ($payment_temp_file) {
                    $insert_data['attachment_file2'] = $payment_temp_file;
                    $insert_data['attachment_file2_path'] = $this->company_id . '/' . $module_id . '/module-attachments/' . $payment_temp_file;
                }
            }
            //end

            //@kiran@01042025#moduledetailnewrow
            $insert_data['financial_year'] = $financial_year;
            if (isset($_FILES['attachment_file']) && $_FILES['attachment_file']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/' . $module_id . '/module-attachments/';
                $argFile = (object)array("fileName" => 'attachment_file', "upload_path" => $upload_path);
                $payment_temp_file = $this->ImageUpload->imageUploadNew($argFile);
                if ($payment_temp_file) {
                    $insert_data['attachment_file'] = $payment_temp_file;
                    $insert_data['attachment_file_path'] = $this->company_id . '/' . $module_id . '/module-attachments/' . $payment_temp_file;
                }
            }
            //end

            $this->Sitefunction->insertData("module_details", $insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        // redirect('admin/module/edit/' . $module_id);
        //redirect($_SERVER['HTTP_REFERER']);
        redirect("admin/module/details/" . $module_id);
    }

    public function moduleDetailDelete($id)
    {
        if (!$id) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        $moduleData = $this->Sitefunction->fetchDataSingleRow("module_details", ["id" => $id], "id,module_id") ?? false;
        if (!$moduleData) {
            $this->session->set_flashdata('error', 'Record not found.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $deleteData = array("deleted_at" => CURRENT_DATETIME);
        $this->Sitefunction->updateData("module_details", "id", $id, $deleteData);
        $this->session->set_flashdata('success', 'Updated Successfully.');
        redirect("admin/module/details/" . $moduleData->module_id);
    }

    // show machine offline alert details form 
    // @Nilesh@23052024
    public function machineOfflineDataShow()
    {
        $module_id = $this->input->get("module_id");
        // $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
        $this->data['machine_list'] = $this->IOTModel->moduleWiseLoction($module_id);
        $this->data['users'] = $this->SitefunctionIot->userModuleWise($module_id);
        // echo $this->db->last_query();exit;
        $this->data['alert_data'] = $this->SitefunctionIot->get_data_by_id("tbl_machine_offline_alert_data", "module_id", $module_id, "*", array("deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
        if (!empty($this->data['alert_data'])) {
            $this->data['resource_edit_id'] = !empty($this->data['alert_data']->resource_ids) ? explode(",", $this->data['alert_data']->resource_ids) : "";
            $this->data['user_edit_id'] = !empty($this->data['alert_data']->user_ids) ? explode(",", $this->data['alert_data']->user_ids) : "";
        }
        $this->data['module_id'] = $module_id;
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view("module/module_new/offline_alert_model", $this->data);
    }
    // end
    // store offline alert data
    public function alertDataStore()
    {
        $module_id = $this->input->post("module_id");
        $resource_id = $this->input->post("resource_ids");
        $user_id = $this->input->post("user_ids");
        $time_duration = $this->input->post("time_duration");
        $alert_type = $this->input->post("alert_type");
        $id = $this->input->post("id");

        if ($user_id) {
            $user_id = implode(',', $user_id);
        }
        if ($resource_id) {
            $resource_id = implode(',', $resource_id);
        }

        $insert_data = array(
            "company_id" => $this->company_id,
            "module_id" => $module_id,
            "resource_ids" => $resource_id ? $resource_id : "",
            "user_ids" => $user_id ? $user_id : "",
            "time_duration" => $time_duration ?? 0,
            "alert_type" => !empty($alert_type) ? $alert_type : "machine_offline",
            "updated_at" => CURRENT_DATETIME
        );
        if (!empty($id) && $id > 0) {
            $this->SitefunctionIot->updateData("tbl_machine_offline_alert_data", "id", $id, $insert_data);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        } else {
            $insert_data['created_at'] = CURRENT_DATETIME;
            $this->SitefunctionIot->insertData("tbl_machine_offline_alert_data", $insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        // redirect($_SERVER['HTTP_REFERER'],'refresh');
        if (!empty($alert_type) && $alert_type == "plan_expiry") {
            redirect('admin/module/plan/expiry/alert/' . $module_id, 'refresh');
        } else {
            redirect('admin/module/offline/machine/alert/' . $module_id, 'refresh');
        }
    }
    // @Nilesh@12062024 module data download as excel 
    public function downloadModuleExcel($module_id)
    {
        $dataList = $this->ModuleModel->moduleExcelData($module_id);
        if (empty($dataList)) {
            $this->session->set_flashdata('error', 'No Data Found!');
            redirect($_SERVER['HTTP_REFERER']);
        }
        // echo "<pre>";print_r($dataList);exit;
        try {
            // Create Excel file
            $filename = "query_results_" . date('Y-m-d') . ".csv";
            header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header("Cache-Control: max-age=0");

            // Start Excel file
            $output = fopen("php://output", "w");

            // Add headers
            $header = array_keys($dataList[0]);
            fputcsv($output, $header);

            // Add data
            foreach ($dataList as $row) {
                fputcsv($output, $row);
            }

            // Close file
            fclose($output);

            // Prevent further output and redirect
            exit();
            // $this->session->set_flashdata('success', "Excel ganarated successfully.");
            // redirect($_SERVER['HTTP_REFERER']);
        } catch (PDOException $e) {
            $this->session->set_flashdata('error', "An error occurred: " . $e->getMessage());
            redirect($_SERVER['HTTP_REFERER']);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    // end
    // @Nilesh@13062024 machine offilne alert setting 
    public function machineOfflineSetting($module_id)
    {
        $alert_id = $this->input->get('id');
        $this->data['machine_list'] = $this->IOTModel->moduleWiseLoction($module_id);
        $this->data['users'] = $this->SitefunctionIot->userModuleWise($module_id);
        // echo $this->db->last_query();exit;
        $this->data['alert_data'] = $this->SitefunctionIot->get_data_by_id("tbl_machine_offline_alert_data", "module_id", $module_id, "*", array("deleted_at" => "0000-00-00 00:00:00", "alert_type" => "machine_offline"));
        if (!empty($alert_id) && $alert_id > 0) {
            $this->data['id'] = $alert_id;
            $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_machine_offline_alert_data", "id", $alert_id, "*", array("deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
            $this->data['resource_edit_id'] = !empty($this->data['edit_data']->resource_ids) ? explode(",", $this->data['edit_data']->resource_ids) : "";
            $this->data['user_edit_id'] = !empty($this->data['edit_data']->user_ids) ? explode(",", $this->data['edit_data']->user_ids) : "";
        }

        $this->data['module_id'] = $module_id;
         $this->data['active_module'] = 'module_controls';
        // echo "<pre>";print_r($this->data['alert_data']);exit();
        $this->load->view("module/module_new/offline_alert_add", $this->data);
    }
    // end
    // @Nilesh@14062024 offline machine alert delete 
    public function machineOfflineAlertDelete($id)
    {
        if ($id != '') {
            $this->SitefunctionIot->deleteData("tbl_machine_offline_alert_data", "id", $id);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    // end

    // @Nilesh@21062024##plan expiry alert config
    public function planExpiryConfig($module_id)
    {
        $alert_id = $this->input->get('id');
        $this->data['machine_list'] = $this->IOTModel->moduleWiseLoction($module_id);
        $this->data['users'] = $this->SitefunctionIot->userModuleWise($module_id);
        // echo $this->db->last_query();exit;
        $this->data['alert_data'] = $this->SitefunctionIot->get_data_by_id("tbl_machine_offline_alert_data", "module_id", $module_id, "*", array("alert_type" => "plan_expiry")); //"deleted_at"=>"0000-00-00 00:00:00",
        // echo $this->db->last_query();exit;
        if (!empty($alert_id) && $alert_id > 0) {
            $this->data['id'] = $alert_id;
            $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_machine_offline_alert_data", "id", $alert_id, "*", array("alert_type" => "plan_expiry"), "", "", "", "row");
            // "deleted_at"=>"0000-00-00 00:00:00"
            $this->data['resource_edit_id'] = !empty($this->data['edit_data']->resource_ids) ? explode(",", $this->data['edit_data']->resource_ids) : "";
            $this->data['user_edit_id'] = !empty($this->data['edit_data']->user_ids) ? explode(",", $this->data['edit_data']->user_ids) : "";
        }

        $this->data['module_id'] = $module_id;
         $this->data['active_module'] = 'module_controls';
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view("module/module_new/plan_expiry_settings", $this->data);
    }

    // @Nilesh@09072024##linked rejection form 
    public function rejectionFormLink()
    {
        $module_id = $this->input->get("module_id");
        $this->data['form_list'] = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms", "company_id", $this->company_id, "fvf_main_form_id,fvf_main_form_name,open_url_status", array("open_url_status" => 1, "deleted_at" => "0000-00-00 00:00:00"));
        $this->data['module_id'] = $module_id;
        $this->data['module_data'] = $this->SitefunctionIot->get_data_by_id("modules", "module_id", $module_id, "linked_rejection_form_id,linked_downtime_form_id")[0] ?? array();
        // echo "<pre>";print_r($this->data['module_data']);exit();
        $this->load->view("module/module_new/module_linked_main_form_model", $this->data);
    }
    // @Nilesh@09072024##linked rejection form to module submitted
    public function linkedExternalForm()
    {
        $module_id = $this->input->post("module_id");
        $rejection_form_id = $this->input->post("rejection_form_id");
        $downtime_form_id = $this->input->post("downtime_form_id");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ((!empty($rejection_form_id) || !empty($downtime_form_id)) && !empty($module_id)) {
            $insert_data = array(
                "linked_rejection_form_id" => $rejection_form_id,
                "linked_downtime_form_id" => $downtime_form_id,
            );
            $this->SitefunctionIot->updateData("modules", "module_id", $module_id, $insert_data);
            $this->session->set_flashdata('success', 'Link IOT External Forms Successfully.');
        } else {
            $this->session->set_flashdata('error', 'At least one external form must be selected!');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }

    function createIndexHtml($path)
    {
        $directories = explode('/', $path);
        $fixpath = IMAGES_UPLOAD_DISPLAY_PATH; // Adjust the base path as per your requirement
        foreach ($directories as $directory) {
            $fixpath .= $directory . '/';
            $indexPath = $fixpath . 'index.html';
            if (!file_exists($indexPath)) {
                $indexContent = '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>';
                write_file($indexPath, $indexContent);
            }
        }
    }

    /*@Nilesh @13062025 Add/Edit Module Info */
    public function moduleInfoEdit($module_id)
    {
        $id = $this->input->get("id");
        #brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            redirect('admin/module/new/list', 'refresh');
        }

        $edit_data = $this->SitefunctionIot->get_data_by_id("module_info", "id", $id, "*", array(), "", "", "", "row");

        $data['edit_data'] = $edit_data;
        $data['module_id'] = $module_id;
        $data['active_module'] = 'moddule_info';

        $data['list'] = $this->SitefunctionIot->get_data_by_id("module_info", "module_id", $module_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));
        $data['module_details'] = $this->Sitefunction->fetchData('modules', array("module_id" => $module_id), "module_id,module_name,created_at")[0] ?? '';

        // echo "<pre>";print_r($this->data['module_details']);exit;
        $this->load->view("module/module_new/module_info", $data);
    }

    // @Nilesh@13062025## module info store 
    public function moduleInfostore()
    {
        $module_id = $this->input->post('module_id');
        $info_id = $this->input->post('id');
        $info_title = $this->input->post('info_title');
        $info_description = $this->input->post('info_description');

        //@Nilesh@13062025#moduledetailnewrow
        $alreadyData = null;
        if ($info_id) {
            $alreadyData = $this->SitefunctionIot->get_data_by_id("module_info", "id", $info_id, "*", array(), "", "", "", "row");
        }
        //End

        #brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($alreadyData) {
            $update_module_details_data = array(
                "module_id" => $module_id ?? 0,
                "company_id" => $this->company_id,
                "info_title" => $info_title ?? null,
                "info_description" => $info_description ?? null,
                "updated_at" => CURRENT_DATETIME,
            );

            //@Nilesh@01042025#moduledetailnewrow
            if (isset($_FILES['attachment_file']) && $_FILES['attachment_file']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/' . $module_id . '/module-attachments/';
                $argFile = (object)array("fileName" => 'attachment_file', "upload_path" => $upload_path);
                $payment_temp_file = $this->ImageUpload->imageUploadNew($argFile);
                if ($payment_temp_file) {
                    $update_module_details_data['info_attachment'] = $payment_temp_file;
                    $update_module_details_data['info_attachment_file_path'] = $this->company_id . '/' . $module_id . '/module-attachments/' . $payment_temp_file;
                }
            }
            //end

            $this->SitefunctionIot->updateData("module_info", "id", $info_id, $update_module_details_data);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        } else {
            $insert_data = array(
                "module_id" => $module_id ?? 0,
                "company_id" => $this->company_id,
                "info_title" => $info_title ?? null,
                "info_description" => $info_description ?? null,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME,
            );

            //@Nilesh@13062025#moduledetailnewrow
            if (isset($_FILES['attachment_file']) && $_FILES['attachment_file']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/' . $module_id . '/module-attachments/';
                $argFile = (object)array("fileName" => 'attachment_file', "upload_path" => $upload_path);
                $payment_temp_file = $this->ImageUpload->imageUploadNew($argFile);
                if ($payment_temp_file) {
                    $insert_data['info_attachment'] = $payment_temp_file;
                    $insert_data['info_attachment_file_path'] = $this->company_id . '/' . $module_id . '/module-attachments/' . $payment_temp_file;
                }
            }
            //end

            $this->SitefunctionIot->insertData("module_info", $insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect("admin/module/info/" . $module_id);
    }

    // @Nilesh@13062025## delete module info data
    public function moduleInfoDelete($id)
    {
        if (!$id) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        $moduleData = $this->SitefunctionIot->get_data_by_id("module_info", "id", $id, "*", array(), "", "", "", "row") ?? FALSE;
        if (!$moduleData) {
            $this->session->set_flashdata('error', 'Record not found.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $deleteData = array("deleted_at" => CURRENT_DATETIME);
        $this->SitefunctionIot->updateData("module_info", "id", $id, $deleteData);
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect("admin/module/info/" . $moduleData->module_id);
    }

    // @Nilesh@25062025#module info view 
    public function moduleInfoView()
    {
        $this->UrlAccessModel->canAcessSettings(); //@kiran@23022026#newvapt2026

        $this->data['module_list'] = $this->ModuleModel->get_module_list($this->company_id);
        $this->data['active_module'] = 'module_view';
        $this->load->view("module/module_new/module_info_view", $this->data);
    }
    // end

    // @Nilesh@25062025# module info list filter 
    public function moduleInfolistFilter()
    {
        $this->UrlAccessModel->canAcessSettings(); //@kiran@23022026#newvapt2026
        
        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value 
        $module_id = $postData['module_id'];

        $arg_total = array("company_id" => $this->company_id, "searchValue" => $searchValue, "is_total" => 1, "module_id" => $module_id);

        $totalRecords = $this->ModuleModel->module_info_filter($arg_total);

        $arg = array("company_id" => $this->company_id, "searchValue" => $searchValue, "module_id" => $module_id, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start);

        $records = $this->ModuleModel->module_info_filter($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->ModuleModel->module_info_filter($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    // end

    //@kiran@09072025 - send mail button - Send mail to all users of module
    public function sendMailModule()
    {
        try {
            $module_id = $this->input->post("module_id");
            $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id, "deleted_at" => "0000-00-00 00:00:00"))[0] ?? "";
            if (!$module_data) {
                return false;
            }
            $this->load->model('v3/BotModel');
            $botdataarg = array(
                "module_id" => $module_id,
                "url" => site_url()
            );
            $result = $this->BotModel->sendMailModuleBotStatic($botdataarg);
            if (!$result) {
                return false;
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    //end@kiran

    // @Nilesh@09072025#module cr view list
    public function CRView($module_id)
    {
        $id = $this->input->get("id");
        #brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            redirect('admin/module/new/list', 'refresh');
        }

        $edit_data = $this->SitefunctionIot->get_data_by_id("module_cr", "id", $id, "*", array(), "", "", "", "row");

        $data['edit_data'] = $edit_data;
        $data['module_id'] = $module_id;

        $data['list'] = $this->SitefunctionIot->get_data_by_id("module_cr", "module_id", $module_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));
        $data['module_details'] = $this->Sitefunction->fetchData('modules', array("module_id" => $module_id), "module_id,module_name,created_at")[0] ?? '';
        $data['active_module'] = 'module_controls';
        // echo "<pre>";print_r($this->data['module_details']);exit;
        $this->load->view("module/module_new/module_cr/module_cr", $data);
    }
    // @Nilesh@09072025# CR data store
    public function CRStore()
    {
        $module_id = $this->input->post('module_id');
        $cr_id = $this->input->post('id');
        $cr_title = $this->input->post('cr_title');
        $cr_subject = $this->input->post('cr_subject');

        //@kiran@30092026 - Module CR form can be submitted with empty required fields
        $cr_title = trim($cr_title);
        $cr_subject = trim($cr_subject);
        if(!$module_id || !$cr_title || !$cr_subject){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect("admin/module/cr/view/" . $module_id);
        }

        //@Nilesh@13062025#moduledetailnewrow
        $alreadyData = null;
        if ($cr_id) {
            $alreadyData = $this->SitefunctionIot->get_data_by_id("module_cr", "id", $cr_id, "*", array(), "", "", "", "row");
        }
        //End

        #brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($alreadyData) {
            $update_module_details_data = array(
                "module_id" => $module_id ?? 0,
                "company_id" => $this->company_id,
                "cr_title" => $cr_title ?? null,
                "cr_subject" => $cr_subject ?? null,
                "updated_at" => CURRENT_DATETIME,
            );

            $this->SitefunctionIot->updateData("module_cr", "id", $cr_id, $update_module_details_data);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        } else {
            $insert_data = array(
                "module_id" => $module_id ?? 0,
                "company_id" => $this->company_id,
                "cr_title" => $cr_title ?? null,
                "cr_subject" => $cr_subject ?? null,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME,
            );

            $this->SitefunctionIot->insertData("module_cr", $insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect("admin/module/cr/view/" . $module_id);
    }

    // @nilesh@09072025#cr delete 
    public function CRDelete($id)
    {
        if (!$id) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        $moduleData = $this->SitefunctionIot->get_data_by_id("module_cr", "id", $id, "*", array(), "", "", "", "row") ?? FALSE;
        if (!$moduleData) {
            $this->session->set_flashdata('error', 'Record not found.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $deleteData = array("deleted_at" => CURRENT_DATETIME);
        $this->SitefunctionIot->updateData("module_cr", "id", $id, $deleteData);
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect("admin/module/cr/view/" . $moduleData->module_id);
    }
    // @Nilesh@09072025# CR points add 
    public function CRPointAdd($module_id, $cr_id)
    {
        $id = $this->input->get("id");
        #brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            redirect('admin/module/new/list', 'refresh');
        }

        if (!$cr_id) {
            redirect('admin/module/cr/view/' . $module_id, 'refresh');
        }

        $edit_data = $this->SitefunctionIot->get_data_by_id("module_cr_points", "id", $id, "*", array(), "", "", "", "row");

        $data['edit_data'] = $edit_data;
        $data['module_id'] = $module_id;
        $data['cr_id'] = $cr_id;

        $data['list'] = $this->SitefunctionIot->get_data_by_id("module_cr_points", "cr_id", $cr_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));
        $data['cr_data'] = $this->SitefunctionIot->get_data_by_id("module_cr", "id", $cr_id)[0] ?? "";
        $data['module_details'] = $this->Sitefunction->fetchData('modules', array("module_id" => $module_id), "module_id,module_name,created_at")[0] ?? '';

        // echo "<pre>";print_r($data);exit;
        $this->load->view("module/module_new/module_cr/module_cr_points", $data);
    }

    // @Nilesh@09072025#CR Points Store
    public function CRPointsStore()
    {
        $module_id = $this->input->post('module_id');
        $cr_id = $this->input->post("cr_id");
        $point_title = trim((string) $this->input->post('point_title'));
        $point_description = trim((string) $this->input->post('point_description'));
        $point_id = $this->input->post('id');

        //@kiran@30092026 - Module CR points form can be submitted with empty required fields
        if ($point_title === '' || $point_description === '') {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            $backUrl = ($module_id && $cr_id)
                ? "admin/module/cr/points/add/" . $module_id . "/" . $cr_id
                : $_SERVER['HTTP_REFERER'];
            redirect($backUrl);
        }

        //@Nilesh@13062025#moduledetailnewrow
        $alreadyData = null;
        if ($point_id) {
            $alreadyData = $this->SitefunctionIot->get_data_by_id("module_cr_points", "id", $point_id, "*", array(), "", "", "", "row");
        }
        //End

        #brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($alreadyData) {
            $update_module_details_data = array(
                "cr_id" => $cr_id,
                "module_id" => $module_id ?? 0,
                "point_title" => $point_title ?? null,
                "point_description" => $point_description ?? null,
                "updated_at" => CURRENT_DATETIME,
            );

            //@Nilesh@01042025#moduledetailnewrow
            if (isset($_FILES['point_attachment']) && $_FILES['point_attachment']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/' . $module_id . '/module-attachments/';
                $argFile = (object)array("fileName" => 'point_attachment', "upload_path" => $upload_path);
                $payment_temp_file = $this->ImageUpload->imageUploadNew($argFile);
                if ($payment_temp_file) {
                    $update_module_details_data['point_attachment'] = $payment_temp_file;
                    $update_module_details_data['point_attachment_file_path'] = $this->company_id . '/' . $module_id . '/module-attachments/' . $payment_temp_file;
                }
            }
            //end

            $this->SitefunctionIot->updateData("module_cr_points", "id", $point_id, $update_module_details_data);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        } else {
            $insert_data = array(
                "cr_id" => $cr_id,
                "module_id" => $module_id ?? 0,
                "point_title" => $point_title ?? null,
                "point_description" => $point_description ?? null,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME,
            );

            //@Nilesh@13062025#moduledetailnewrow
            if (isset($_FILES['point_attachment']) && $_FILES['point_attachment']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/' . $module_id . '/module-attachments/';
                $argFile = (object)array("fileName" => 'point_attachment', "upload_path" => $upload_path);
                $payment_temp_file = $this->ImageUpload->imageUploadNew($argFile);
                if ($payment_temp_file) {
                    $insert_data['point_attachment'] = $payment_temp_file;
                    $insert_data['point_attachment_file_path'] = $this->company_id . '/' . $module_id . '/module-attachments/' . $payment_temp_file;
                }
            }
            //end

            $this->SitefunctionIot->insertData("module_cr_points", $insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect("admin/module/cr/points/add/" . $module_id . "/" . $cr_id);
    }

    #Nilesh@09072025#delete cr points 
    public function CRPointDelete($id)
    {
        if (!$id) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        $moduleData = $this->SitefunctionIot->get_data_by_id("module_cr_points", "id", $id, "*", array(), "", "", "", "row") ?? FALSE;
        if (!$moduleData) {
            $this->session->set_flashdata('error', 'Record not found.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $deleteData = array("deleted_at" => CURRENT_DATETIME);
        $this->SitefunctionIot->updateData("module_cr_points", "id", $id, $deleteData);
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect("admin/module/cr/points/add/" . $moduleData->module_id . "/" . $moduleData->cr_id);
    }
    // end

    //@kiran@10102025 - 396353 - License expiring message flashing on Module and correction of date format for Project Detail
    public function moduleExpiringSoonStatus(){
        $status = $this->input->post("status");
        $module_id = $this->input->post("module_id");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($module_id != '') {
            $status = $status == 'Enable' ? '1' : '0';
            $data_up = array(
                "expiring_soon" => $status,
            );
            $this->CommonConnectionModel->updateData("modules", "module_id", $module_id, $data_up);

            #ActivityLog-start @kiran@10102025
            $action = $status == 1 ? 'module_expiring_status_enabled' : 'module_expiring_status_disabled';
            $logData = [
                "action" => $action,
                "table_name" => "modules",
                "table_id" => $module_id,
                "log_type" => 'module_expiring_status_change',
                "additional_data" => "Module expiring staus - " . $action,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
    }

    //@kiran@27112025#showExpireOnModuleclick
    function moduleShowExpireyAlertOnClickStatus(){
        $status = $this->input->post("status");
        $module_id = $this->input->post("module_id");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($module_id != '') {
            $status = $status == 'Enable' ? '1' : '0';
            $data_up = array(
                "show_expiry_alert_on_click" => $status,
            );
            $this->CommonConnectionModel->updateData("modules", "module_id", $module_id, $data_up);

            #ActivityLog-start @kiran@10102025
            $action = $status == 1 ? 'module_show_expire_on_click_status_enabled' : 'module_show_expire_on_click_status_disabled';
            $logData = [
                "action" => $action,
                "table_name" => "modules",
                "table_id" => $module_id,
                "log_type" => 'module_show_expire_on_click_status',
                "additional_data" => "Module show expire on click status - " . $action,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
    }

    //@bhavesh - @15122025 Module Machine Model
    public function moduleMachineModel()
    {
        $module_id = $this->input->get("module_id");
        $this->data['machinelist'] = $this->LocationModel->getMachineListFromModules($this->company_id); //$this->ModuleModel->getUserListModules($this->company_id);
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/module_model/module_machine_map", $this->data);
    }

    public function assignMachineStore()
    {
        $module_id = $this->input->post("module_id");
        $module_machine = $this->input->post("module_machine");
        $machine_ids = $this->input->post("machine_ids");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $assigned_machine = $module_machine ? explode(',', $module_machine) : array();

        $add_array = array_diff($machine_ids, $assigned_machine);
        $add_array = array_filter($add_array);
        $remove_array = array_diff($assigned_machine, $machine_ids);
        $remove_array = array_filter($remove_array);

        if ($add_array) {
            foreach ($add_array as $key => $value) {
                $insert_data = array(
                    "user_id" => $this->user_id,
                    "location_id" => $value,
                    "module_id" => $module_id,
                    "area_id" => 0,
                    "line_id" => 0,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("machine_maps", $insert_data);
            }
        }

        if ($remove_array) {
            foreach ($remove_array as $key => $value) {
                $this->db->query("DELETE FROM machine_maps WHERE module_id = '" . $module_id . "' AND location_id = '" . $value . "'");
            }
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    // @Nilesh@16032026##- resource order preview view function
    public function resourceOrderPreview($module_id){
        $this->data['module_id'] = $module_id;

        $this->data['module_data'] = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"module_id,module_name",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
       
        $this->data['resource_list'] = $this->SitefunctionIot->get_machine_order_base($module_id,$this->company_id);

        // echo $this->db->last_query();exit;
        // echo "<pre>";print_r($this->data);exit;

        $this->load->view('module/module_new/module_resource_order_view', $this->data);
    }

    // @Nilesh@16032026##- machine order preview submit/store
    public function changeResourceOrderSequence(){
        $section = array_filter(is_array($_POST['section']) ? $_POST['section'] : []);
        $s = 1;
        foreach ($section as $k => $v) {
            $v['sort'] = !$v['sort'] ? $v['section'] : $v['sort']; 
            $sql = $this->db->query("UPDATE locations SET order_sequence=" . $v['sort'] . " WHERE location_id=" . $v['section']);
        }
    }

    // end Nilesh
    public function moduleStatusTypeModel()
    {
        $module_id = $this->input->get("module_id");
        $this->data['module_data'] = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id), "module_id,module_name,module_status_type")[0] ?? "";
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/module_model/module_status_type_model", $this->data);
    }

    public function updateModuleStatusType()
    {
        $module_id = $this->input->post("module_id");
        $status_type = $this->input->post("module_status_type");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            $this->session->set_flashdata('error', 'Invalid module ID.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $data_up = array(
            "module_status_type" => $status_type,
        );
        $this->CommonConnectionModel->updateData("modules", "module_id", $module_id, $data_up);
        $this->session->set_flashdata('success', 'Module status type updated successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    //@mitesh@18112026#ImageCompression
    public function imageCompressionModel()
    {
        $module_id = $this->input->get("module_id");
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));
        $this->data['module_data'] = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id), "module_id,module_name,image_compression_quality")[0] ?? "";
        $this->data['module_id'] = $module_id;
        $this->load->view("module/module_new/module_model/image_compression_model", $this->data);
    }

    //@mitesh@18112026#ImageCompression
    public function updateImageCompression()
    {
        $module_id = $this->input->post("module_id");
        $quality = $this->input->post("image_compression_quality");
        $quality = $quality === 'compressed' ? 'compressed' : 'original';

        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            $this->session->set_flashdata('error', 'Invalid module ID.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->CommonConnectionModel->updateData("modules", "module_id", $module_id, array(
            "image_compression_quality" => $quality,
        ));
        $this->session->set_flashdata('success', 'Image compression updated successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }


}
