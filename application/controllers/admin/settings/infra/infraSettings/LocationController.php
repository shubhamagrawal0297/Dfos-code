<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class LocationController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('LocationModel');
        $this->load->model("GlobalTagsModel");
        $this->load->model('ModuleModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_type = $this->session->userdata("is_user_logged_in")['module_type'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }

    public function locationList($department_id)
    {
        $location_id = $this->input->get("location_id");
        if ($location_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $location_id);
            $data['location_id'] = $location_id;
        }

        $data['department_id'] = $department_id;
        $department_data = $this->Sitefunction->getIdWiseData("departments", "department_id", $department_id);
        $data['site_id'] = $department_data->site_id;
        $data['plant_id'] = $department_data->plant_id;
        $data['location_list'] = $this->Sitefunction->getIdWiseDataAllData("locations", "plant_id", $department_data->plant_id);

        $this->load->view('settings/infra/infraSettings/location/location_list', $data);
    }

    public function locationList_menu_old()
    {
        $location_id = $this->input->get("location_id");
        if ($location_id != '') {
            $data['edit_data'] = $this->LocationModel->getLocationIdWiseData($location_id);
            $data['location_id'] = $location_id;
            $data['edit_data']->resource_owner = $data['edit_data']->resource_owner ? explode(',', $data['edit_data']->resource_owner) : array();
        }

        $data['location_list_menu'] = 'yes';
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites", "company_id", $this->company_id);
        $data['location_list'] = $this->LocationModel->getLocationList($this->company_id);

        $array_arg = array("company_id" => $this->company_id, "global_tag_type" => "resource");
        $module_list = $this->ModuleModel->getModulesFromCompanyIds($this->company_id);
        $data['module_list'] = $module_list;
        $data['plantadmins'] = $this->User->getPlantAdmins($this->company_id);

        $this->load->view('settings/infra/infraSettings/location/location_list', $data);
    }
    public function locationCSV()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $location_id = $this->input->get("location_id");
        if ($location_id != '') {
            $data['edit_data'] = $this->LocationModel->getLocationIdWiseData($location_id);
            $data['location_id'] = $location_id;
            $data['edit_data']->resource_owner = $data['edit_data']->resource_owner ? explode(',', $data['edit_data']->resource_owner) : array();
        }

        // @maulik@28102024 - ## add module selection in machine bulk upload
        if ($this->user_role == 7) {
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
            $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
            $arg = array("company_id" => $this->company_id, 'user_modules' => $user_admin_modules);

            $module_list = $this->ModuleModel->module_list($arg);
        } else {
            $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        }
        $data['module_list'] = $module_list;
        // end
        $data['location_list_menu'] = 'yes';
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites", "company_id", $this->company_id);
        $data['location_list'] = $this->LocationModel->getLocationList($this->company_id);
        $array_arg = array("company_id" => $this->company_id, "global_tag_type" => "resource");
        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        $data['module_list'] = $module_list;

        $data['plantadmins'] = $this->User->getPlantAdmins($this->company_id);
        $data['active_twin'] = 'machine';
        $data['submenu_active'] = 'resource_upload';
        $this->load->view('settings/infra/infraSettings/location/location_csv', $data);
    }

    function moduleListGroupIdFilter()
    {
        $module_group_id = $this->input->get("module_group_id");
        if ($module_group_id) {
            $array_arg = array("id" => $module_group_id);
            $this->load->model("ModuleModel");
            $module_list = $this->ModuleModel->getModulesFromGroupIds($array_arg);
            print_r(json_encode($module_list));
        }
    }

    public function locationInsert_old()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $insertData = $_POST;
        $insertData['resource_modules'] = (isset($_POST['resource_modules']) && $_POST['resource_modules'] != '') ? implode(',', $_POST['resource_modules']) : '';

        if (isset($_POST['resource_owner'])) {
            $insertData['resource_owner'] = implode(',', $_POST['resource_owner']);
        }

        unset($insertData['plant_id']);
        unset($insertData['site_id']);

        $insertData['user_id'] = $this->user_id;
        $array_arg_check = array("table" => "locations", "fieldname" => "location_name", "id" => $_POST['location_name'], "fieldname2" => "department_id", "id2" => $_POST['department_id'], "fieldnotequal" => "location_id", "fieldnotid" => isset($_POST['location_id']) ? $_POST['location_id'] : null);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

        if ($already != '') {
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($url);
        }

        if (isset($_POST['location_id'])) {
            if (!isset($_POST['location_list_menu'])) {
                $url = "admin/location/list/" . $_POST['plant_id'];
            }
            $url = "admin/location/list";
            unset($insertData['location_list_menu']);

            $location_id = $_POST['location_id'];
            $insertData['updated_at'] = CURRENT_DATETIME;
            $id = $this->Sitefunction->updateData("locations", "location_id", $location_id, $insertData);
            $msg = "Updated";
        } else {
            if (isset($_POST['location_list_menu'])) {
                unset($insertData['location_list_menu']);
            }

            $insertData['created_at'] = CURRENT_DATETIME;
            $id = $this->Sitefunction->insertData("locations", $insertData);
            $msg = "Inserted";
            $location_id = $id;
        }
        $resource_qrcode = $this->generateResourceQRCode($location_id);
        $array_up = array("resource_qrcode" => $resource_qrcode);
        $id1 = $this->Sitefunction->updateData("locations", "location_id", $location_id, $array_up);

        $this->session->set_flashdata('error', 'Insert Error.');
        if ($id) {
            $this->session->set_flashdata('success', $msg . ' Successfully.');
        }
        redirect($url);
    }

    public function locationDelete($id)
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $machine = $this->input->get("machine");
        if ($id != '') {

            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("locations", "location_id", $id, $deleteUp);
            $locationData = $this->Sitefunction->fetchData("locations", array("location_id" => $id), "location_name")[0] ?? ""; //@maulik@mixpanel-11/11/2024
            #ActivityLog-start
            $logData = [
                "action" => "delete",
                "table_name" => "locations",
                "table_id" => $id,
                "log_type" => 'location_delete',
                "additional_data" => "location_id = $id",
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            //@maulik@mixpanel-11/11/2024
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Machine deleted',
                array(
                    "Company ID" => $this->company_id,
                    "Machine Id" => $id,
                    "Machine Name" => $locationData->location_name
                )
            );

            $this->session->set_flashdata('success', 'Deleted Successfully.');
            if (!empty($machine) && $machine == 2) {
                $url = "admin/digital/twin?machine=2";
                redirect($url, 'refresh');
            }
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function locationListAjax()
    {
        $department_id = $this->input->get("department_id");
        if (!$department_id) {
            echo "";
            die();
        }

        $location_list = $this->LocationModel->getLocationListTagsTypeWise($department_id);
        if ($this->module_type == "general_module") {
            $location_list = $this->LocationModel->getLocationsFromDepartment($department_id);
        }
        echo json_encode($location_list);
    }

    public function locationListAjaxChecksheet()
    {
        $department_id = $this->input->get("department_id");
        if (!$department_id) {
            echo "";
            die();
        }
        $location_list = $this->LocationModel->getLocationListTagsTypeWise($department_id);
        echo json_encode($location_list);
    }

    public function locationListFromDepartment()
    {
        $department_id = $this->input->get("department_id"); // ex . 1
        if (!$department_id) {
            echo "";
            die();
        }

        $location_list = $this->LocationModel->getLocationListTagsTypeWise($department_id);
        echo json_encode($location_list);
    }

    public function locationListFromDepartmentwise()
    {
        $department_id = $this->input->get("department_id"); // ex . 1
        if ($department_id != '') {
            echo "";
            die();
        }

        $location_list = $this->LocationModel->getLocationListdepartmentWise($department_id);
        echo json_encode($location_list);
    }

    // @maulik@08112024 - allow machines to update modules for same machines through bulk upload
    public function locationCSVStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $url = $_SERVER['HTTP_REFERER'];
        if ($_FILES['location_csv_file']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($url);
            die();
        }

        $ext = pathinfo($_FILES['location_csv_file']['name'], PATHINFO_EXTENSION);
        if ($ext != 'csv') {
            $this->session->set_flashdata('error_csv', 'Please upload file in CSV format.');
            redirect($url);
            die();
        }

        $file = $_FILES['location_csv_file']['tmp_name'];
        $handle = fopen($file, "r");
        $w = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if ($w > 0) {
                $location = addslashes($data[0]);


                $planning_required_status = isset($data[1]) && trim($data[1]) !== '' ? addslashes($data[1]) : 0;
                $planning_required_status = ($planning_required_status == 2) ? 0 : 1;

                $compatibility_status = isset($data[2]) && trim($data[2]) !== '' ? addslashes($data[2]) : 0;
                $compatibility_status = ($compatibility_status == 2) ? 0 : 1;

                $batch_compatible = isset($data[3]) && trim($data[3]) !== '' ? addslashes($data[3]) : 0;
                $batch_compatible = ($batch_compatible == 2) ? 0 : 1;

                // If both are 1, make batch_compatible 0
                if ($batch_compatible == 1 && $compatibility_status == 1) {
                    $batch_compatible = 0;
                }


                if ($location) {
                    // Check if location already exists
                    $loc_arg_check = array(
                        "table" => "locations",
                        "fieldname" => "location_name",
                        "id" => $location,
                        "fieldname2" => "company_id",
                        "id2" => $this->company_id,
                        "fieldnotequal" => "location_id",
                        "fieldnotid" => isset($_POST['location_id']) ? $_POST['location_id'] : null
                    );
                    $localready = $this->Sitefunction->checkAlreadyExitsName($loc_arg_check);

                    if ($localready) {
                        // If location already exists, update module mappings
                        $location_id = $localready->location_id;
                        // echo '<pre>';print_r($location_id);exit;

                        // Remove any existing module mappings for this location
                        // $this->Sitefunction->deleteData("machine_maps", "location_id", $location_id);

                        // Insert new module mappings
                        $assign_machine_modules = $this->input->post('assign_machine_modules');
                        $assign_machine_modules = is_array($assign_machine_modules) ? array_filter($assign_machine_modules) : [];
                        foreach ($assign_machine_modules as $value) {
                            $insert_data = array(
                                "user_id" => $this->user_id,
                                "location_id" => $location_id,
                                "module_id" => $value,
                                "created_at" => CURRENT_DATETIME,
                            );
                            $this->Sitefunction->insertData("machine_maps", $insert_data);
                        }

                        // Optionally update the location status and QR code
                        $resource_qrcode = $this->generateResourceQRCode($location_id);
                        $array_up = array(
                            "resource_qrcode" => $resource_qrcode,
                            "location_status" => 1,
                            "planning_required_status" => $planning_required_status ?? 0,
                            "compatibility_status" => $compatibility_status ?? 0,
                            "batch_compatible" => $batch_compatible ?? 0,

                        );
                        $this->Sitefunction->updateData("locations", "location_id", $location_id, $array_up);
                        if ($batch_compatible != '' && $batch_compatible == 1) {
                            $table_name = "plc_floattable_" . $location_id;
                            $ntable = $table_name . '_history';
                            if ($this->db->table_exists($table_name)) {
                                //     print_r($table_name.' exist');
                                # Some code if table already exist;
                            } else {
                                $success = $this->createTable($table_name);
                                if ($success != '') {
                                    $updateData['plc_table_name'] = $table_name;
                                    $updateData['equivalent_table_name'] = $ntable;
                                    $this->Sitefunction->updateData("locations", "location_id", $location_id, $updateData);
                                }
                            }
                        }

                        if ($compatibility_status != '' && $compatibility_status == 1) {
                            $table_name = "plc_floattable_" . $location_id;
                            $table_name_countbool = "plc_floattable_" . $location_id . "_countbool";
                            $ntable = $table_name . '_history';
                            if ($this->db->table_exists($table_name)) {
                                # Some code if table already exist;
                            } else {
                                $success = $this->createTable($table_name);
                                if ($success != '') {
                                    $updateData['plc_table_name'] = $table_name;
                                    $updateData['equivalent_table_name'] = $ntable;
                                    $this->Sitefunction->updateData("locations", "location_id", $location_id, $updateData);
                                }
                            }
                        }

                        $this->session->set_flashdata('success_csv', 'Resource updated successfully.');
                        // redirect($url);
                    } else {
                        // echo '<pre>';print_r('insert');exit;
                        // If location does not exist, insert a new one
                        $locationInsert = array(
                            'company_id' => $this->company_id,
                            'user_id' => $this->user_id,
                            'location_name' => $location,
                            "planning_required_status" => $planning_required_status ?? 0,
                            "compatibility_status" => $compatibility_status ?? 0,
                            "batch_compatible" => $batch_compatible ?? 0,
                            'created_at' => CURRENT_DATETIME
                        );
                        $data_insert_loc_id = $this->Sitefunction->insertData("locations", $locationInsert);
                        $location_id = $data_insert_loc_id;
                        $base_table_name = "plc_floattable_" . $location_id;
                        $history_table_name = $base_table_name . '_history';
                        $countbool_table_name = $base_table_name . '_countbool';

                        $create_table_needed = false;

                        // Check if either flag is set to 1
                        if (($batch_compatible == 1 || $compatibility_status == 1)) {
                            // Check if the table already exists
                            if (!$this->db->table_exists($base_table_name)) {
                                // Create the table once
                                $success = $this->createTable($base_table_name);

                                if (!empty($success)) {
                                    $updateData['plc_table_name'] = $base_table_name;
                                    $updateData['equivalent_table_name'] = $history_table_name;
                                    $this->Sitefunction->updateData("locations", "location_id", $location_id, $updateData);
                                }
                            }
                        }


                        // Insert module mappings for the new location
                        $assign_machine_modules = $this->input->post('assign_machine_modules');
                        $assign_machine_modules = is_array($assign_machine_modules) ? array_filter($assign_machine_modules) : [];
                        foreach ($assign_machine_modules as $value) {
                            $insert_data = array(
                                "user_id" => $this->user_id,
                                "location_id" => $data_insert_loc_id,
                                "module_id" => $value,
                                "created_at" => CURRENT_DATETIME,
                            );
                            $this->Sitefunction->insertData("machine_maps", $insert_data);
                        }

                        // Generate QR code and update the location record
                        $resource_qrcode = $this->generateResourceQRCode($data_insert_loc_id);
                        $array_up = array("resource_qrcode" => $resource_qrcode, "location_status" => 1);
                        $this->Sitefunction->updateData("locations", "location_id", $data_insert_loc_id, $array_up);
                        $this->session->set_flashdata('success_csv', 'Resource inserted successfully.');
                        // redirect($url);
                    }
                }
            } else {
                // Validate CSV header
                $header_csv = addslashes($data[0]);
                if (!in_array($header_csv, array('location', 'Location', 'Location Name'))) {
                    break;
                }
            }
            $w++;
        }

        fclose($handle);
        if (!isset($data_insert_loc_id) && !$localready) {
            $this->session->set_flashdata('error_csv', 'No resources were inserted/updated..');
        }
        // else {
        //     $this->session->set_flashdata('success_csv', 'Resource inserted/updated successfully.');
        // }
        redirect($url);
    }

    public function locationCSVStore08112024()
    {
        $url = $_SERVER['HTTP_REFERER'];
        if ($_FILES['location_csv_file']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);
            die();
        }

        $ext = pathinfo($_FILES['location_csv_file']['name'], PATHINFO_EXTENSION);
        if ($ext != 'csv') {
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER']);
            die();
        }

        $file = $_FILES['location_csv_file']['tmp_name'];
        $handle = fopen($file, "r");
        $w = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if ($w > 0) {
                $location = addslashes($data[0]);
                if ($location) {
                    $loc_arg_check = array("table" => "locations", "fieldname" => "location_name", "id" => $location, "fieldname2" => "company_id", "id2" => $this->company_id, "fieldnotequal" => "location_id", "fieldnotid" => isset($_POST['location_id']) ? $_POST['location_id'] : null);
                    $localready = $this->Sitefunction->checkAlreadyExitsName($loc_arg_check);
                    // echo '<pre>';print_r($localready);exit;

                    if ($localready) {
                        echo '<pre>';
                        print_r($localready);
                        exit;
                        $locationInsert = array('company_id' => $this->company_id, 'user_id' => $this->user_id, 'location_name' => $location, 'created_at' => CURRENT_DATETIME);
                        $data_insert_loc_id = $this->Sitefunction->insertData("locations", $locationInsert);
                        // @maulik@28102024 - ## add module selection option
                        $assign_machine_modules = $this->input->post('assign_machine_modules');
                        $assign_machine_modules = array_filter($assign_machine_modules);
                        foreach ($assign_machine_modules as $key => $value) {
                            $insert_data = array(
                                "user_id" => $this->user_id,
                                "location_id" => $data_insert_loc_id,
                                "module_id" => $value,
                                "created_at" => CURRENT_DATETIME,
                            );
                            $this->Sitefunction->insertData("machine_maps", $insert_data);
                        }
                        // end
                        $resource_qrcode = $this->generateResourceQRCode($data_insert_loc_id);
                        $array_up = array("resource_qrcode" => $resource_qrcode, "location_status" => 1);
                        $id1 = $this->Sitefunction->updateData("locations", "location_id", $data_insert_loc_id, $array_up);
                    }
                }
            } else {
                // add by #vipin@28Dec2023
                $header_csv = addslashes($data[0]);
                if (!in_array($header_csv, array('location', 'Location', 'Location Name'))) {
                    break;
                }
            }
            $w++;
        }

        fclose($handle);
        if (!isset($data_insert_loc_id)) {
            $this->session->set_flashdata('error_csv', 'Insert Error.');
        } else {
            $this->session->set_flashdata('success_csv', 'Resource inserted successfully.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function auditUserLocationListFromDepartment()
    {
        $department_id = $this->input->get("department_id");
        if (!$department_id) {
            echo "";
            die();
        }

        $array_arg = array("department_id" => $department_id, "user_id" => $this->user_id, "module_type" => "audit", "company_id" => $this->company_id, "module_id" => $this->module_id);
        $location_list = $this->LocationModel->getLocationListApi($array_arg);
        echo json_encode($location_list);
    }

    public function locationAdditionalInfoAdd()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $location_id = $this->input->get("location_id");
        $data['location_id'] = $location_id;
        //get data according to map of modules with form #vipin@28mar2023
        $data['location_data'] = $this->db->select('locations.*,group_concat(ram.module_id) as module_id_list,group_concat(ram.form_id) as form_id_list', false)->join('resource_assigned_modules as ram', 'locations.location_id = ram.resource_id', 'left')->get_where('locations', array('location_id' => $location_id))->row();

        $data['asset_types'] = $this->Sitefunction->getTableData("resource_asset_types");

        $this->load->model("SubResourceModel");
        $data['subresource_list'] = $this->SubResourceModel->getSubResourceListDropdown($location_id);
        //get modules list mapped with machine changes on #vipin@28mar2023
        $moduleqry = $this->db->query("SELECT module_id,module_name,module_type FROM modules WHERE company_id = " . $this->company_id . " AND module_status = 0 AND module_type IN ('form_via_form','facility_reservations') AND module_id IN (select module_id from machine_maps where location_id = $location_id) AND deleted_at = '0000-00-00 00:00:00' ");

        $data['modules'] = $moduleqry->num_rows() > 0 ? $moduleqry->result() : array();
        $data['active_twin'] = 'machine';
        $data['active_info'] = 'basic';
        $this->load->view('settings/infra/infraSettings/location/location_additional_info_add', $data);
    }
    public function locationVendorInfoAdd()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $location_id = $this->input->get("location_id");
        $data['location_id'] = $location_id;
        //get data according to map of modules with form #vipin@28mar2023
        $data['location_data'] = $this->db->select('locations.*,group_concat(ram.module_id) as module_id_list,group_concat(ram.form_id) as form_id_list', false)->join('resource_assigned_modules as ram', 'locations.location_id = ram.resource_id', 'left')->get_where('locations', array('location_id' => $location_id))->row();

        $data['asset_types'] = $this->Sitefunction->getTableData("resource_asset_types");

        $this->load->model("SubResourceModel");
        $data['subresource_list'] = $this->SubResourceModel->getSubResourceListDropdown($location_id);
        //get modules list mapped with machine changes on #vipin@28mar2023
        $moduleqry = $this->db->query("SELECT module_id,module_name,module_type FROM modules WHERE company_id = " . $this->company_id . " AND module_status = 0 AND module_type IN ('form_via_form','facility_reservations') AND module_id IN (select module_id from machine_maps where location_id = $location_id) AND deleted_at = '0000-00-00 00:00:00' ");

        $data['modules'] = $moduleqry->num_rows() > 0 ? $moduleqry->result() : array();
        $data['active_twin'] = 'machine';
        $data['active_info'] = 'vendor';
        $this->load->view('settings/infra/infraSettings/location/location_vendor_info_add', $data);
    }
    public function locationXKonnectInfoAdd()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $location_id = $this->input->get("location_id");
        $data['location_id'] = $location_id;
        //get data according to map of modules with form #vipin@28mar2023
        $data['location_data'] = $this->db->select('locations.*,group_concat(ram.module_id) as module_id_list,group_concat(ram.form_id) as form_id_list', false)->join('resource_assigned_modules as ram', 'locations.location_id = ram.resource_id', 'left')->get_where('locations', array('location_id' => $location_id))->row();

        $data['asset_types'] = $this->Sitefunction->getTableData("resource_asset_types");

        $this->load->model("SubResourceModel");
        $data['subresource_list'] = $this->SubResourceModel->getSubResourceListDropdown($location_id);
        //get modules list mapped with machine changes on #vipin@28mar2023
        $moduleqry = $this->db->query("SELECT module_id,module_name,module_type FROM modules WHERE company_id = " . $this->company_id . " AND module_status = 0 AND module_type IN ('form_via_form','facility_reservations') AND module_id IN (select module_id from machine_maps where location_id = $location_id) AND deleted_at = '0000-00-00 00:00:00' ");

        $data['modules'] = $moduleqry->num_rows() > 0 ? $moduleqry->result() : array();
        $data['active_twin'] = 'machine';
        $data['active_info'] = 'xkonnect';
        $this->load->view('settings/infra/infraSettings/location/location_xkonnect_info_add', $data);
    }

    function moduleForms()
    {
        $module_ids = $this->input->get('module_id');
        // $module_type = $this->input->get('module_type');

        $data = array();
        foreach ($module_ids as $module_id) {
            $module_id_arr = explode('####', $module_id);
            $mdl_id = $module_id_arr[0];
            $module_type = $module_id_arr[1];
            if ($module_type == 'form_via_form'):
                $moduleqry = $this->db->query("SELECT module_id,fvf_main_form_id as form_id,fvf_main_form_name as form_name FROM form_via_form_main_forms WHERE module_id IN (" . $mdl_id . ") AND fvf_main_form_status = 0 AND deleted_at = '0000-00-00 00:00:00' ");
                $data1 = $moduleqry->num_rows() > 0 ? $moduleqry->result() : array();
            endif;
            if ($module_type == 'facility_reservations'):
                $moduleqry = $this->db->query("SELECT module_id,id as form_id,name as form_name FROM facilities WHERE module_id = " . $mdl_id . " AND status = 0 AND deleted_at IS NULL ");
                $data1 = $moduleqry->num_rows() > 0 ? $moduleqry->result() : array();
            endif;
            if (empty($data)) {
                $data = $data1;
            } else {
                foreach ($data1 as $key => $value) {
                    array_push($data, $value);
                }
            }
        }
        echo json_encode($data);
        die();
    }

    public function additionalInfoStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $location_id = $this->input->post("location_id");
        $resource_id = $this->input->post("resource_id");
        $resource_qrcode = $this->input->post("resource_qrcode");
        $resource_status = $this->input->post("resource_status");
        $resource_photo = $this->input->post("resource_photo");
        $resource_asset_type_id = $this->input->post("resource_asset_type_id");
        $purchase_date = $this->input->post("purchase_date");
        $invoice_number = $this->input->post("invoice_number");
        $cost = $this->input->post("cost");
        $vendor_name = $this->input->post("vendor_name");
        $vendor_email = $this->input->post("vendor_email");
        $vendor_phone_number = $this->input->post("vendor_phone_number");
        $vendor_ID = $this->input->post("vendor_ID");
        $asset_current_location = $this->input->post("asset_current_location");
        $asset_location_latitude = $this->input->post("asset_location_latitude");
        $asset_location_longitude = $this->input->post("asset_location_longitude");
        $screen = $this->input->post("screen");
        $primary_category = $this->input->post("primary_category");
        $secondary_category = $this->input->post("secondary_category");
        $machine_planned_time = $this->input->post("machine_planned_time");
        $hourly_target = $this->input->post("hourly_target");
        $default_image_status = $this->input->post("default_image_status");
        $calibration_duedate = $this->input->post("calibration_duedate");
        $po_number = $this->input->post("po_number");
        $form_module_id = $this->input->post("form_module_id");
        $form_id = $this->input->post("form_id");

        // @Nilesh@13052024
        $gateway_id = $this->input->post("gateway_id");
        $gateway_mac_id = $this->input->post("gateway_mac_id");
        $gateway_ip = $this->input->post("gateway_ip");
        $flow_name = $this->input->post("flow_name");
        $ivm_flow_url = $this->input->post("ivm_flow_url");
        $ivm_flow_name = $this->input->post("ivm_flow_name");
        // end

        $data_source = $this->input->post("data_source");
        $data_source_communication_details = $this->input->post("data_source_communication_details");
        $authentication_detail = $this->input->post("authentication_detail");
        $data_source_tag_address = $this->input->post("data_source_tag_address");
        $data_push_row_table = $this->input->post("data_push_row_table");

        $asset_specification = $this->input->post("asset_specification");

        // echo "<pre>";print_r($this->input->post());exit();
        if (!$location_id) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
            die();
        }

        $purchase_date = $purchase_date ? date("Y-m-d", strtotime($purchase_date)) : "0000-00-00";
        $calibration_duedate = $calibration_duedate ? date("Y-m-d", strtotime($calibration_duedate)) : null;
        $update_data = array();
        if (!empty($resource_id)) {
            $update_data['resource_id'] = $resource_id;
        }
        if (!empty($resource_status)) {
            $update_data['resource_status'] = $resource_status;
        }
        if (!empty($resource_asset_type_id)) {
            $update_data['resource_asset_type_id'] = $resource_asset_type_id;
        }
        if (!empty($invoice_number)) {
            $update_data['invoice_number'] = $invoice_number;
        }
        if (!empty($cost)) {
            $update_data['cost'] = $cost;
        }
        if (!empty($asset_current_location)) {
            $update_data['asset_current_location'] = $asset_current_location;
        }
        if (!empty($vendor_phone_number)) {
            $update_data['vendor_phone_number'] = $vendor_phone_number;
        }
        if (!empty($vendor_ID)) {
            $update_data['vendor_ID'] = $vendor_ID;
        }
        if (!empty($asset_location_latitude)) {
            $update_data['asset_location_latitude'] = $asset_location_latitude;
        }
        if (!empty($asset_location_longitude)) {
            $update_data['asset_location_longitude'] = $asset_location_longitude;
        }
        if (!empty($primary_category)) {
            $update_data['primary_category'] = $primary_category;
        }
        if (!empty($secondary_category)) {
            $update_data['secondary_category'] = $secondary_category;
        }
        if (!empty($machine_planned_time)) {
            $update_data['machine_planned_time'] = $machine_planned_time;
        }
        if (!empty($hourly_target)) {
            $update_data['hourly_target'] = $hourly_target;
        }
        if (!empty($po_number)) {
            $update_data['po_number'] = $po_number;
        }
        if (!empty($gateway_id)) {
            $update_data['gateway_id'] = $gateway_id;
        }
        if (!empty($gateway_mac_id)) {
            $update_data['gateway_mac_id'] = $gateway_mac_id;
        }
        if (!empty($gateway_ip)) {
            $update_data['gateway_ip'] = $gateway_ip;
        }
        if (!empty($flow_name)) {
            $update_data['flow_name'] = $flow_name;
        }
        if (!empty($ivm_flow_url)) {
            $update_data['ivm_flow_url'] = $ivm_flow_url;
        }
        if (!empty($ivm_flow_name)) {
            $update_data['ivm_flow_name'] = $ivm_flow_name;
        }
        if (!empty($data_source)) {
            $update_data['data_source'] = $data_source;
        }
        if (!empty($data_source_communication_details)) {
            $update_data['data_source_communication_details'] = $data_source_communication_details;
        }
        if (!empty($authentication_detail)) {
            $update_data['authentication_detail'] = $authentication_detail;
        }
        if (!empty($data_source_tag_address)) {
            $update_data['data_source_tag_address'] = $data_source_tag_address;
        }
        if (!empty($data_push_row_table)) {
            $update_data['data_push_row_table'] = $data_push_row_table;
        }
        if (!empty($calibration_duedate)) {
            $update_data['calibration_duedate'] = $calibration_duedate;
        }
        if (!empty($asset_specification)) {
            $update_data['asset_specification'] = $asset_specification;
        }

        /*$update_data = array(
            "resource_id" => $resource_id,
            "resource_status" => $resource_status,
            "resource_asset_type_id" => $resource_asset_type_id,
            "purchase_date" => $purchase_date,
            "invoice_number" => $invoice_number,
            "cost" => $cost,
            "asset_current_location" => $asset_current_location,
            "vendor_name" => $vendor_name,
            "vendor_email" => $vendor_email,
            "vendor_phone_number" => $vendor_phone_number,
            "vendor_ID" => $vendor_ID,
            "asset_location_latitude" => $asset_location_latitude,
            "asset_location_longitude" => $asset_location_longitude,
            "primary_category" => $primary_category,
            "secondary_category" => $secondary_category,
            "machine_planned_time" => $machine_planned_time ? $machine_planned_time : NULL,
            "hourly_target" => $hourly_target ? $hourly_target : NULL,
            "po_number" => $po_number ?? NULL,
            "calibration_duedate" => $calibration_duedate ?? NULL,
            "gateway_id" => $gateway_id ?? NULL,
            "gateway_mac_id" => $gateway_mac_id ?? NULL,
            "gateway_ip" => $gateway_ip ?? NULL,
            "flow_name" => $flow_name ?? NULL,
            "ivm_flow_url" => $ivm_flow_url ?? NULL,
            "ivm_flow_name" => $ivm_flow_name ?? NULL,
            "data_source" => $data_source ?? NULL,
            "data_source_communication_details" => $data_source_communication_details ?? NULL,
            "authentication_detail" => $authentication_detail ?? NULL,
            "data_source_tag_address" => $data_source_tag_address ?? NULL,
            "data_push_row_table" => $data_push_row_table ?? NULL,
            // "form_module_id"=>$form_module_id ?? NULL,
            // "form_id"=>$form_id ?? NULL,
            "asset_specification" => $asset_specification ?? NULL
        );*/

        if (isset($_FILES['resource_photo']) && $_FILES['resource_photo'] != '' && $_FILES['resource_photo']['name'] != '') {
            $upload_path = 'uploads/resource/resource_photo/';
            if (!file_exists($upload_path)) {
                mkdir($upload_path, DIR_WRITE_MODE, true);
            }
            $this->load->model("ImageUpload");
            $update_data['resource_photo'] = $this->ImageUpload->file_upload($upload_path, 'resource_photo');
        }
        if (isset($_FILES['attached_invoice']) && $_FILES['attached_invoice'] != '' && $_FILES['attached_invoice']['name'] != '') {
            $upload_path = 'uploads/resource/attached_invoice/';
            if (!file_exists($upload_path)) {
                mkdir($upload_path, DIR_WRITE_MODE, true);
            }
            $this->load->model("ImageUpload");
            $update_data['attached_invoice'] = $this->ImageUpload->file_upload($upload_path, 'attached_invoice');
        }

        if (isset($_FILES['attached_asset_img']) && $_FILES['attached_asset_img'] != '' && $_FILES['attached_asset_img']['name'] != '') {
            $upload_path = 'uploads/resource/attached_invoice/';
            if (!file_exists($upload_path)) {
                mkdir($upload_path, DIR_WRITE_MODE, true);
            }
            $this->load->model("ImageUpload");
            $update_data['attached_asset_img'] = $this->ImageUpload->file_upload($upload_path, 'attached_asset_img');
        }


        if (isset($_FILES['attached_data_file']) && $_FILES['attached_data_file'] != '' && $_FILES['attached_data_file']['name'] != '') {
            $upload_path = 'uploads/resource/attached_invoice/';
            if (!file_exists($upload_path)) {
                mkdir($upload_path, DIR_WRITE_MODE, true);
            }
            $this->load->model("ImageUpload");
            $update_data['attached_data_file'] = $this->ImageUpload->file_upload($upload_path, 'attached_data_file');
        }

        if (isset($_FILES['flow_file']) && $_FILES['flow_file'] != '' && $_FILES['flow_file']['name'] != '') {
            $upload_path = 'uploads/resource/flowFile/';
            if (!file_exists($upload_path)) {
                mkdir($upload_path, DIR_WRITE_MODE, true);
            }
            $this->load->model("ImageUpload");
            $update_data['flow_file'] = $this->ImageUpload->file_upload($upload_path, 'flow_file');
        }
        if (isset($_FILES['ivm_flow_file']) && $_FILES['ivm_flow_file'] != '' && $_FILES['ivm_flow_file']['name'] != '') {
            $upload_path = 'uploads/resource/flowFile/';
            if (!file_exists($upload_path)) {
                mkdir($upload_path, DIR_WRITE_MODE, true);
            }
            $this->load->model("ImageUpload");
            $update_data['ivm_flow_file'] = $this->ImageUpload->file_upload($upload_path, 'ivm_flow_file');
        }
        if (isset($_FILES['attached_calibration_certificate_file']) && $_FILES['attached_calibration_certificate_file'] != '' && $_FILES['attached_calibration_certificate_file']['name'] != '') {
            $upload_path = 'uploads/resource/attached_invoice/';
            if (!file_exists($upload_path)) {
                mkdir($upload_path, DIR_WRITE_MODE, true);
            }
            $this->load->model("ImageUpload");
            $update_data['attached_calibration_certificate_file'] = $this->ImageUpload->file_upload($upload_path, 'attached_calibration_certificate_file');
        }

        if (!$resource_qrcode) {
            $update_data['resource_qrcode'] = $this->generateResourceQRCode($location_id);
        }
        $update_data['default_image_status'] = $default_image_status ? $default_image_status : '0';
        $updated = $this->Sitefunction->updateData("locations", "location_id", $location_id, $update_data);
        //if updated then store mapping of module and form with location id #vipin@28mar2023
        if ($updated) {
            $this->db->delete('resource_assigned_modules', array("resource_id" => $location_id));
            foreach ($form_id as $value) {
                $form_id_data = explode('-', $value);
                $insert = array(
                    'resource_id' => $location_id,
                    'module_id' => $form_id_data[0],
                    'form_id' => $form_id_data[1],
                    'created_at' => CURRENT_DATETIME
                );
                $this->db->insert('resource_assigned_modules', $insert);
            }
        }

        $this->session->set_flashdata('success', 'Resource additional info inserted successfully.');
        if ($screen == "assets") {
            redirect("admin/assetsmanagement/resource/list");
            die();
        }
        redirect("admin/location/additionalinfo/add?location_id=" . $location_id);
    }

    function generateResourceQRCode($location_id)
    {
        /* QR Code*/
        $imagedir = QR_CODE_PATH . "resources/";
        if (!file_exists($imagedir)) {
            mkdir($imagedir, DIR_WRITE_MODE, true);
        }

        $image_name = "resource_qr_" . $location_id . ".png";
        $codeContents = "";
        $codeContents .= "location_id:";
        $codeContents .= $location_id;
        $codeContents .= "\n";
        $codeContents .= "type:";
        $codeContents .= 'resource';
        $codeContents .= "\n";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        return $image_name;
        /* End*/
    }

    public function tagsPlantWise()
    {
        $plant_id = $this->input->get("plant_id");
        if (!$plant_id) {
            echo "";
            die();
        }

        $tags_list = $this->GlobalTagsModel->getTagsPlantWiseDropdown($plant_id);
        echo json_encode($tags_list);
    }

    /* New changes kiran */
    public function locationList_menu()
    {
        $location_id = $this->input->get("location_id");
        if ($location_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $location_id);
            $data['location_id'] = $location_id;
        }
        $data['location_list'] = $this->LocationModel->getLocationList($this->company_id);
        $this->load->view('settings/infra/infraSettings/location/location_list', $data);
    }
    public function locationInsert()
    {
        $location_name = $this->input->post("location_name");
        $location_id = $this->input->post("location_id");
        $resource_modules = $this->input->post("resource_modules");

        if (!$location_id) {
            foreach ($_POST['location_name'] as $key => $value) {
                if ($value) {
                    $array_arg_check = array("table" => "locations", "fieldname" => "location_name", "id" => $value, "fieldname2" => "company_id", "id2" => $this->company_id, "fieldnotequal" => "location_id", "fieldnotid" => $location_id);
                    $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

                    if ($already) {
                        $this->session->set_flashdata('error', 'Name is already exits.');
                        redirect('admin/digital/twin?machine=2');
                        die();
                    }

                    $insert_data = array(
                        "location_name" => $value,
                        "user_id" => $this->user_id,
                        "company_id" => $this->company_id,
                    );

                    $insert_data['created_at'] = CURRENT_DATETIME;
                    $id = $this->Sitefunction->insertData("locations", $insert_data);
                    $resource_qrcode = $this->generateResourceQRCode($id);
                    $array_up = array("resource_qrcode" => $resource_qrcode);
                    $id1 = $this->Sitefunction->updateData("locations", "location_id", $id, $array_up);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                }
            }
            redirect('admin/digital/twin?machine=2');
            die();
        }

        $insert_data = array(
            "location_name" => $_POST['location_name'][0],
            "user_id" => $this->user_id,
            "company_id" => $this->company_id,
        );

        $insert_data['updated_at'] = CURRENT_DATETIME;
        $id = $this->Sitefunction->updateData("locations", "location_id", $location_id, $insert_data);
        $resource_qrcode = $this->generateResourceQRCode($location_id);

        $add_array = is_array($resource_modules) ? array_filter($resource_modules) : [];

        if ($add_array) {
            foreach ($add_array as $key => $value) {
                $insert_data = array(
                    "user_id" => $this->user_id,
                    "location_id" => $id,
                    "module_id" => $value,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("machine_maps", $insert_data);
            }
        }

        $array_up = array("resource_qrcode" => $resource_qrcode);
        $id1 = $this->Sitefunction->updateData("locations", "location_id", $location_id, $array_up);
        $this->session->set_flashdata('success', 'Updated Successfully.');
        redirect('admin/location/list');
    }
    public function locationCompatibilityChange()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $status = $this->input->post("status");
        $location_id = $this->input->post("location_id");
        if ($location_id != '') {
            $status = $status == 'Enable' ? '1' : '0';
            $data_up = array(
                "compatibility_status" => $status,
            );
            $status_id = $this->Sitefunction->updateData("locations", "location_id", $location_id, $data_up);

            // $status_id = 1;

            #Add By Ankit
            if ($status_id != '' && $status == 1) {
                $table_name = "plc_floattable_" . $location_id;
                $table_name_countbool = "plc_floattable_" . $location_id . "_countbool";
                // $table_hourlyprod = "plc_floattable_".$location_id."_hourlyprod";
                $ntable = $table_name . '_history';
                // if(!$this->db->table_exists($table_hourlyprod)){
                //     $result = $this->db->query("CREATE TABLE $table_hourlyprod ( `id` int(11) NOT NULL AUTO_INCREMENT, `created_at` timestamp  NOT NULL DEFAULT current_timestamp(),`hour` int(11) DEFAULT NULL,`tag` varchar(255) DEFAULT NULL,`tag_data` varchar(255) DEFAULT NULL,PRIMARY KEY (id))");

                //     if($result==1){
                //         return true;
                //     }else{
                //         return false;
                //     }
                // }
                // @Nilesh@28112024##-stop creating countbool table 
                // if(!$this->db->table_exists($table_name_countbool)){
                // $this->createTable($table_name_countbool);
                // }
                if ($this->db->table_exists($table_name)) {
                    # Some code if table already exist;
                } else {
                    $success = $this->createTable($table_name);
                    if ($success != '') {
                        $updateData['plc_table_name'] = $table_name;
                        $updateData['equivalent_table_name'] = $ntable;
                        //$this->ncreateTable($ntable);
                        // $this->tempTable($table_name.'_temp');
                        // $this->dashboardTable($table_name.'_dashboard'); // 28/09/2023
                        $this->Sitefunction->updateData("locations", "location_id", $location_id, $updateData);
                    }
                }
            }
        }
    }
    /* end */

    /* Ankit Code Start */
    public function shiftList()
    {
        $location_id = $this->uri->segment(5);
        $id = $_GET['id'];

        if ($id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("ank_shift", "shift_id", $id);
            $data['shift_id'] = $id;
        }
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("ank_shift", "company_id", $this->company_id);
        $this->load->view('settings/infra/infraSettings/location/shift_list', $data);
    }

    public function shiftInsert()
    {
        for ($i = 0; $i < count($_POST['shift_name']); $i++) {
            $l_id = $this->input->post("location_id_no");
            $insertData['company_id'] = $this->company_id;
            $insertData['user_id'] = $this->user_id;
            $shift_id = $this->input->post("shift_id"); //Update
            $insertData['location_id'] = $this->input->post("location_id_no");
            $insertData['shift_name'] = $this->input->post("shift_name")[$i];
            $insertData['start_time'] = $this->input->post("start_time")[$i];
            $insertData['end_time'] = $this->input->post("end_time")[$i];
            $insertData['shift_hr'] = $this->input->post("shift_hr")[$i];

            if (!empty($shift_id) && $shift_id > 0) {
                $check_update_data = $this->findExistingShift(
                    $this->input->post("shift_name")[$i],
                    $this->input->post("start_time")[$i],
                    $this->input->post("end_time")[$i],
                    $this->input->post("shift_hr")[$i],
                    $this->input->post("location_id_no"),
                    $shift_id
                );
                if (count($check_update_data) <= 0) {
                    $this->session->set_flashdata('error', 'Shift is already created.');
                    redirect("admin/shift/create/list/" . $l_id . "");
                    die();
                }
                $insertData['updated_at'] = CURRENT_DATETIME;
                $this->Sitefunction->updateData("ank_shift", "shift_id", $shift_id, $insertData);
                $this->session->set_flashdata('success', 'Updated Successfully.');
                redirect("admin/shift/create/list/" . $l_id . "");
            } else {
                $check_data = $this->findExistingShift(
                    $this->input->post("shift_name")[$i],
                    $this->input->post("start_time")[$i],
                    $this->input->post("end_time")[$i],
                    $this->input->post("shift_hr")[$i],
                    $this->input->post("location_id_no")
                );
                if (count($check_data) <= 0) {
                    $insertData['created_at'] = CURRENT_DATETIME;
                    $data_insert_id = $this->Sitefunction->insertData("ank_shift", $insertData);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Shift is already created.');
                }
            }
        }
        redirect("admin/shift/create/list/" . $l_id . "");
    }

    private function findExistingShift($shiftName, $startTime, $endTime, $shiftHr, $locationId, $excludeShiftId = null)
    {
        $this->db->where('shift_name', $shiftName);
        $this->db->where('start_time', $startTime);
        $this->db->where('end_time', $endTime);
        $this->db->where('shift_hr', $shiftHr);
        $this->db->where('company_id', $this->session->userdata('company_data')['company_id']);
        $this->db->where('location_id', $locationId);
        if ($excludeShiftId !== null && $excludeShiftId !== '') {
            $this->db->where('shift_id !=', $excludeShiftId);
        }
        return $this->db->get('ank_shift')->row();
    }

    public function shiftDelete($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("ank_shift", "shift_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    /* End Ankit Code*/
    /*public function machineMapView(){
        $machine_id = $this->input->post("machine_id");
        if($machine_id){
            $machine_data = $this->Sitefunction->getIdWiseData("locations","location_id",$machine_id);
            $machine_map_data = $this->Sitefunction->getIdWiseData("machine_maps","location_id",$machine_id);

            if($machine_map_data) {
                $data['machine_map_id'] = $machine_map_data->machine_map_id;
                $data['module_id'] = $machine_map_data->module_id;
            }
            
            $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
            $data['machine_id'] = $machine_id;
            $data['machine_data'] = $machine_data;
            $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
            $data['module_list'] = $module_list;

            $this->load->view("settings/infra/infraSettings/location/machine_maps",$data);
        }
    }

    public function mapmachineStore(){

        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
        
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata('company_data')['company_id'];

        $user_modules = $this->input->post("user_modules");
        $machine_id = $this->input->post("machine_id");
        
        $id = $this->input->post("machine_map_id");

        $id = $id !='' ? $id : null;

       if($user_modules){
            $user_modules = implode(',', $user_modules);
        }

        $insert_data = array(
            "user_id"=>$user_id,
            "location_id"=>$machine_id,
            "module_id"=>$user_modules ? $user_modules : "",
            "created_at"=>CURRENT_DATETIME,
        );

        if($id !='' && $id !=null){
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $unit_inserted_id = $this->Sitefunction->updateData("machine_maps","machine_map_id",$id,$insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
                       
            }
             else
            {
       
                $id = $this->Sitefunction->insertData("machine_maps",$insert_data);

                $this->session->set_flashdata('success', 'Machine map succesfully.');
           }
        //return redirect($_SERVER['HTTP_REFERER']);
         redirect('admin/digital/twin?machine=2','refresh');
        }
        else
        {
            redirect("login",'refresh');
        } 
    }*/

    public function createTable($table_name)
    {
        // $result = $this->db->query("CREATE TABLE $table_name ( `id` int(11) NOT NULL AUTO_INCREMENT, `created_at` timestamp  NOT NULL DEFAULT current_timestamp(),PRIMARY KEY (id))");

        // @Nilesh@04022025##-partition added
        // Get the current date
        // $currentDate = CURRENT_DATETIME;
        $currentDate = date('Y-m-01');

        // Start building the SQL statement
        $sql = "CREATE TABLE `" . $table_name . "` (
            `id` INT NOT NULL AUTO_INCREMENT,
            `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id`, `created_at`) USING BTREE
        ) PARTITION BY RANGE COLUMNS(created_at) (";

        // Generate partitions for the next 12 months
        for ($i = 1; $i <= 12; $i++) {
            $nextMonth = $currentDate;
            $nextMonth = date("Y-m-01", strtotime("+" . $i . " month", strtotime($nextMonth)));

            $lastMonth = date("Y-m-01", strtotime("+" . ($i - 1) . " month", strtotime($currentDate)));

            $partitionName = "p" . date('Ym', strtotime($lastMonth));
            $nextMonthStart = $nextMonth . " 00:00:00";

            $sql .= "PARTITION $partitionName VALUES LESS THAN ('$nextMonthStart'), ";
        }
        // Add a final partition for MAXVALUE (future-proofing)
        $sql .= "PARTITION pMax VALUES LESS THAN (MAXVALUE) );";

        // echo $sql;exit;

        // Execute the query
        $result = $this->db->query($sql);
        // end

        if ($result == 1) {
            return true;
        } else {
            return false;
        }
    }

    public function ncreateTable($ntable)
    {
        $result = $this->db->query("CREATE TABLE $ntable ( `id` int(11) NOT NULL AUTO_INCREMENT, `tag_id` varchar(255) DEFAULT NULL,`tag_data` varchar(255) DEFAULT NULL,`created_at` datetime  DEFAULT NULL,`hour_no` int(11) DEFAULT NULL,`start_time` time DEFAULT NULL,`end_time` time DEFAULT NULL,`production_date` date DEFAULT NULL,`status_count` int(11) DEFAULT NULL,`tag_timer` int(11) DEFAULT NULL COMMENT 'entry in seconds only',`shift_hr` int(11) DEFAULT NULL,`shift` varchar(3) DEFAULT NULL, PRIMARY KEY (id))");
        if ($result == 1) {
            return true;
        } else {
            return false;
        }
    }

    public function tempTable($tablename)
    {
        $result = $this->db->query("CREATE TABLE $tablename ( `id` INT NOT NULL AUTO_INCREMENT, `created_at` DATETIME NULL DEFAULT current_timestamp, PRIMARY KEY (id))");
        if ($result == 1) {
            return true;
        } else {
            return false;
        }
    }

    public function dashboardTable($tablename)
    {
        $result = $this->db->query("CREATE TABLE $tablename ( `id` INT NOT NULL AUTO_INCREMENT, `shift` varchar(20) DEFAULT NULL,`shift_date` date DEFAULT NULL,`shift_hour` INT DEFAULT NULL,`created_at` DATETIME NULL DEFAULT current_timestamp,`limit_tag` varchar(20) DEFAULT NULL,`limit_value` varchar(20) DEFAULT NULL,`limit_count` varchar(20) DEFAULT NULL,`total_count` int(11) DEFAULT NULL, `remark` LONGTEXT NULL DEFAULT NULL, `Target` FLOAT NULL DEFAULT NULL, PRIMARY KEY (id))");
        if ($result == 1) {
            return true;
        } else {
            return false;
        }
    }

    /* Kiran changed for machine map issue 21-07-2021 */
    public function machineMapView()
    {
        $machine_id = $this->input->get("machine_id");
        if (!$machine_id) {
            return "";
        }
        $machine_data = $this->Sitefunction->getIdWiseData("locations", "location_id", $machine_id);
        $assigned_data = $this->LocationModel->getMachineAssignedModules($machine_id);
        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));

        $data['module_list'] = $module_list;
        $data['modules_assigned'] = $assigned_data->module_assigned;
        $data['machine_data'] = $machine_data;
        $data['machine_id'] = $machine_id;

        $this->load->view("settings/infra/infraSettings/location/machine_maps", $data);
    }

    public function mapmachineStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $user_modules = $this->input->post("user_modules");
        $machine_id = $this->input->post("machine_id");
        $user_area = $this->input->post("user_area");
        $user_line = $this->input->post("user_line");
        $user_area = !empty($user_area) ? $user_area : 0;
        $user_line = !empty($user_line) ? $user_line : 0;
        $user_modules = is_array($user_modules) ? array_filter($user_modules) : [];

        if (!$machine_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            respond_ajax_or_redirect_back('admin/digital-twin-new/machines', array('success' => false, 'error' => 'Please complete all fields.'), 'refresh');
            return;
        }

        if (!$user_modules) {
            $this->Sitefunction->deleteData("machine_maps", "location_id", $machine_id);
            $this->session->set_flashdata('success', 'Material map succesfully.');
            respond_ajax_or_redirect_back('admin/digital-twin-new/machines', array('success' => true), 'refresh');
            return;
        }

        $assigned_data = $this->LocationModel->getMachineAssignedModules($machine_id);
        $assigned_modules = $assigned_data->module_assigned ? explode(',', $assigned_data->module_assigned) : array();

        $add_array = array_diff($user_modules, $assigned_modules);
        $add_array = array_filter($add_array);
        $remove_array = array_diff($assigned_modules, $user_modules);
        $remove_array = array_filter($remove_array);

        if ($add_array) {
            foreach ($add_array as $key => $value) {
                $insert_data = array(
                    "user_id" => $this->user_id,
                    "location_id" => $machine_id,
                    "module_id" => $value,
                    "area_id" => $user_area,
                    "line_id" => $user_line,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("machine_maps", $insert_data);
            }
        }

        if ($remove_array) {
            foreach ($remove_array as $key => $value) {
                $this->db->query("DELETE FROM machine_maps WHERE module_id = '" . $value . "' AND location_id = '" . $machine_id . "'");
            }
        }

        $this->db->update('machine_maps', array('area_id' => $user_area, 'line_id' => $user_line), array('location_id' => $machine_id));

        // @maulik@17012025 update department_id and line_id when mapped resourses
        $this->db->update('locations', array('department_id' => $user_area, 'line_id' => $user_line), array('location_id' => $machine_id));
        //@maulik@mixpanel-11/11/2024
        $locationData = $this->Sitefunction->fetchData("locations", array("location_id" => $machine_id), "location_name")[0] ?? ""; //@maulik@mixpanel-11/11/2024
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Machine mapping changed',
            array(
                "Company ID" => $this->company_id,
                "Machine Id" => $machine_id,
                "Machine Name" => $locationData->location_name,
            )
        );

        $this->session->set_flashdata('success', 'Machine map succesfully.');
        respond_ajax_or_redirect_back('admin/digital-twin-new/machines', array('success' => true), 'refresh');
    }
    /* end */

    public function locationStatusChange()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 1 : 0;
        if ($id) {
            $statusData = array("location_status" => $statusType);
            $this->Sitefunction->updateData("locations", "location_id", $id, $statusData);
        }
    }
    // to update status of QR code Detail in machine #vipin@28mar2023
    public function QRDetailStatusChange()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $is_showdetail_qrcode = ($status == 'Enable') ? 1 : 0;
        if ($id) {
            $statusData = array("is_showdetail_qrcode" => $is_showdetail_qrcode);
            $this->Sitefunction->updateData("locations", "location_id", $id, $statusData);
        }
    }

    public function resoucesAreaWise()
    {

        $area_ids = $this->input->post("area_ids");
        $is_report = $this->input->post("is_report");

        $area_ids = ($area_ids && is_array($area_ids)) ? array_filter($area_ids) : [];
        if (!$area_ids) {
            echo json_encode(array());
            die();
        }
        $area_ids = implode(',', $area_ids);

        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        if ($module_id) {
            $this->db->where("location_id IN (SELECT location_id FROM machine_maps WHERE module_id = '" . $module_id . "')");
        }
        $this->db->select("location_id,location_name");
        if ($is_report) {
            $this->db->where("(department_id IN ($area_ids))");
        } else {
            $this->db->where("(department_id IN ($area_ids) OR department_id = 0)");
        }
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("location_status", 1);
        $res = $this->db->get("locations");
        if ($res->num_rows() == 0) {
            echo json_encode(array());
            die();
        }
        echo json_encode($res->result());
    }

    public function areaResources()
    {
        $department_id = $this->input->get("department_id");
        if (!$department_id) {
            return json_encode(array());
        }
        $this->db->select("location_id,location_name");
        $this->db->where("(department_id = $department_id OR department_id = 0)");
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("location_status", 1);
        $res = $this->db->get("locations");
        if ($res->num_rows() == 0) {
            echo json_encode(array());
            die();
        }
        echo json_encode($res->result());
    }

    public function subResoucesResourceWise()
    {
        $resource_ids = $this->input->post("resource_ids");
        $resource_ids = is_array($resource_ids) ? array_filter($resource_ids) : [];
        if (!$resource_ids) {
            echo json_encode(array());
            die();
        }
        $resource_ids = implode(',', $resource_ids);
        $this->db->select("subresource_id,subresource_name");
        $this->db->where("(resource_id IN ($resource_ids))");
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("subresources");
        if ($res->num_rows() == 0) {
            echo json_encode(array());
            die();
        }
        echo json_encode($res->result());
    }

    /*  Get resource by line for infra-setup
     *   Created By: Vipin
     *   Created At: 08Aug2023
     */
    public function resoucesLineWise()
    {
        $line_ids = $this->input->post("line_ids");
        $is_report = $this->input->post("is_report");
        $line_ids = is_array($line_ids) ? array_filter($line_ids) : [];
        if (!$line_ids) {
            echo json_encode(array());
            die();
        }
        $line_ids = implode(',', $line_ids);

        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        if ($module_id) {
            $this->db->where("location_id IN (SELECT location_id FROM machine_maps WHERE module_id = '" . $module_id . "')");
        }
        $this->db->select("location_id,location_name");
        if ($is_report) {
            $this->db->where("(line_id IN ($line_ids))");
        } else {
            $this->db->where("(line_id IN ($line_ids) OR line_id = 0)");
        }
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("location_status", 1);
        $res = $this->db->get("locations");
        if ($res->num_rows() == 0) {
            echo json_encode(array());
            die();
        }
        echo json_encode($res->result());
    }

    public function machineMapCSV()
    {
        $this->UrlAccessModel->canAcessDigitalTwin();

        $data['active_twin'] = 'machine';
        $data['submenu_active'] = 'machine_map_upload';
        $this->load->view('settings/infra/infraSettings/location/machine_map_csv', $data);
    }

    public function machineMapCSVStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin();

        $url = $_SERVER['HTTP_REFERER'];

        if (empty($_FILES['machine_map_csv_file']['size'])) {
            $this->session->set_flashdata('error_csv', 'Please upload a CSV file.');
            redirect($url);
            die();
        }

        $ext = pathinfo($_FILES['machine_map_csv_file']['name'], PATHINFO_EXTENSION);
        if (strtolower($ext) != 'csv') {
            $this->session->set_flashdata('error_csv', 'Please upload file in CSV format.');
            redirect($url);
            die();
        }

        $file = $_FILES['machine_map_csv_file']['tmp_name'];
        $handle = fopen($file, "r");
        $headers = array_map('trim', fgetcsv($handle, 1000, ","));
        $expected_headers = ['machine_id', 'machine_name', 'area_id', 'line_id', 'module_ids'];

        if ($headers !== $expected_headers) {
            fclose($handle);
            $this->session->set_flashdata('error_csv', 'Invalid CSV format. Please use the sample file.');
            redirect($url);
            die();
        }

        $success_count = 0;
        $error_messages = array();
        $row_number = 1;

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $row_number++;
            $machine_id = isset($data[0]) ? trim($data[0]) : '';
            $machine_name = isset($data[1]) ? trim($data[1]) : '';
            $area_id = isset($data[2]) && trim($data[2]) !== '' ? trim($data[2]) : 0;
            $line_id = isset($data[3]) && trim($data[3]) !== '' ? trim($data[3]) : 0;
            $module_ids_str = isset($data[4]) ? trim($data[4]) : '';

            if ($machine_id === '' && $module_ids_str === '' && $area_id == 0 && $line_id == 0) {
                continue;
            }

            if ($machine_id === '') {
                $error_messages[] = "Row {$row_number}: machine_id is required.";
                continue;
            }

            $machine = $this->Sitefunction->fetchData(
                "locations",
                array(
                    "location_id" => $machine_id,
                    "company_id" => $this->company_id,
                    "deleted_at" => "0000-00-00 00:00:00"
                ),
                "location_id,location_name"
            )[0] ?? "";

            if (!$machine) {
                $error_messages[] = "Row {$row_number}: Machine ID {$machine_id} not found.";
                continue;
            }

            if ($machine_name !== '' && strcasecmp(trim($machine->location_name), $machine_name) !== 0) {
                $error_messages[] = "Row {$row_number}: Machine name '{$machine_name}' does not match Machine ID {$machine_id}.";
                continue;
            }

            if ($area_id != 0) {
                $area = $this->Sitefunction->fetchData(
                    "departments",
                    array("department_id" => $area_id, "deleted_at" => "0000-00-00 00:00:00"),
                    "department_id,plant_id"
                )[0] ?? "";

                if (!$area) {
                    $error_messages[] = "Row {$row_number}: Area ID {$area_id} not found.";
                    continue;
                }

                $area_company = $this->db->query(
                    "SELECT dt.department_id FROM departments dt
                    JOIN plants pl ON pl.plant_id = dt.plant_id
                    JOIN sites st ON st.site_id = pl.site_id
                    WHERE dt.department_id = ? AND st.company_id = ? AND dt.deleted_at = '0000-00-00 00:00:00'
                    AND pl.deleted_at = '0000-00-00 00:00:00'",
                    array($area_id, $this->company_id)
                )->row();

                if (!$area_company) {
                    $error_messages[] = "Row {$row_number}: Area ID {$area_id} does not belong to your company.";
                    continue;
                }
            }

            if ($line_id != 0) {
                if ($area_id == 0) {
                    $error_messages[] = "Row {$row_number}: line_id requires a valid area_id.";
                    continue;
                }

                $line = $this->Sitefunction->fetchData(
                    "lines",
                    array("line_id" => $line_id, "department_id" => $area_id, "deleted_at" => "0000-00-00 00:00:00"),
                    "line_id"
                )[0] ?? "";

                if (!$line) {
                    $error_messages[] = "Row {$row_number}: Line ID {$line_id} not found for Area ID {$area_id}.";
                    continue;
                }
            }

            $user_modules = array();
            if ($module_ids_str !== '') {
                $user_modules = array_filter(array_map('trim', explode('##', $module_ids_str)));
            }

            foreach ($user_modules as $module_id) {
                $module = $this->Sitefunction->fetchData(
                    "modules",
                    array("module_id" => $module_id, "company_id" => $this->company_id, "deleted_at" => "0000-00-00 00:00:00"),
                    "module_id"
                )[0] ?? "";

                if (!$module) {
                    $error_messages[] = "Row {$row_number}: Module ID {$module_id} not found.";
                    continue 2;
                }
            }

            $result = $this->bulkApplyMachineMapping($machine_id, $user_modules, $area_id, $line_id);
            if ($result === true) {
                $success_count++;
            } else {
                $error_messages[] = "Row {$row_number}: {$result}";
            }
        }

        fclose($handle);

        if ($success_count > 0 && empty($error_messages)) {
            $this->session->set_flashdata('success_csv', "{$success_count} machine(s) mapped successfully.");
        } elseif ($success_count > 0 && !empty($error_messages)) {
            $this->session->set_flashdata('success_csv', "{$success_count} machine(s) mapped successfully.");
            $this->session->set_flashdata('error_csv', implode('<br>', array_slice($error_messages, 0, 10)));
        } elseif (!empty($error_messages)) {
            $this->session->set_flashdata('error_csv', implode('<br>', array_slice($error_messages, 0, 10)));
        } else {
            $this->session->set_flashdata('error_csv', 'No machines were mapped.');
        }

        redirect($url);
    }

    private function bulkApplyMachineMapping($machine_id, $user_modules, $user_area, $user_line)
    {
        $user_area = !empty($user_area) ? $user_area : 0;
        $user_line = !empty($user_line) ? $user_line : 0;
        $user_modules = is_array($user_modules) ? array_filter($user_modules) : array();

        if (!$user_modules) {
            $this->Sitefunction->deleteData("machine_maps", "location_id", $machine_id);
            $this->db->update('locations', array('department_id' => $user_area, 'line_id' => $user_line), array('location_id' => $machine_id));
            return true;
        }

        $assigned_data = $this->LocationModel->getMachineAssignedModules($machine_id);
        $assigned_modules = ($assigned_data && $assigned_data->module_assigned) ? explode(',', $assigned_data->module_assigned) : array();

        $add_array = array_diff($user_modules, $assigned_modules);
        $add_array = array_filter($add_array);
        $remove_array = array_diff($assigned_modules, $user_modules);
        $remove_array = array_filter($remove_array);

        if ($add_array) {
            foreach ($add_array as $value) {
                $insert_data = array(
                    "user_id" => $this->user_id,
                    "location_id" => $machine_id,
                    "module_id" => $value,
                    "area_id" => $user_area,
                    "line_id" => $user_line,
                    "created_at" => CURRENT_DATETIME,
                );
                $this->Sitefunction->insertData("machine_maps", $insert_data);
            }
        }

        if ($remove_array) {
            foreach ($remove_array as $value) {
                $this->db->query("DELETE FROM machine_maps WHERE module_id = '" . $value . "' AND location_id = '" . $machine_id . "'");
            }
        }

        $this->db->update('machine_maps', array('area_id' => $user_area, 'line_id' => $user_line), array('location_id' => $machine_id));
        $this->db->update('locations', array('department_id' => $user_area, 'line_id' => $user_line), array('location_id' => $machine_id));

        $locationData = $this->Sitefunction->fetchData("locations", array("location_id" => $machine_id), "location_name")[0] ?? "";
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Machine mapping changed (bulk)',
            array(
                "Company ID" => $this->company_id,
                "Machine Id" => $machine_id,
                "Machine Name" => $locationData->location_name ?? '',
            )
        );

        return true;
    }

}
