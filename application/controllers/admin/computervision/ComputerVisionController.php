<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ComputerVisionController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('AuditDatabaseModel');
        $this->load->model('ComputerVisionModel');
        $this->load->model('DeviceModel');
        $this->load->model('PlantModel');
        $this->load->model('EmailModel');
        $this->load->model('NotificationModel');
        $this->load->model("DigitalTwinModel");
        $this->load->model('IOTModel');
        $this->load->model('ModuleModel');
        $this->load->model('IOTReportModel');
        $this->load->model('ReportColumnDynamicModel');
        $this->load->model('ThingsConnectReportModel');

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        // if (!isset($this->session->userdata("is_user_logged_in")['module_id'])){
        //     $this->module_id = $this->input->get('module_id');
        // }else{
        //     $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        // }
    }

    public function computervision_list()
    {
        $user_data = $this->Sitefunction->getIdWiseData("users", "user_id", $this->user_id);
        $user_data->company_id = $this->company_id;
        $data['department_list'] = $this->AuditDatabaseModel->getDepartmentListAudited($user_data);
        $this->load->view('computer_vision/computer_vision', $data);
    }

    public function locationListDepartmentWise()
    {
        $department_id = $this->input->get("department_id");
        $location_list = $this->AuditDatabaseModel->getLocationListDepartmentWise($department_id);
        print_r(json_encode($location_list));
    }

    public function checksheetListDepartLocatWise()
    {
        $department_id = $this->input->get("department_id");
        $location_id = $this->input->get("location_id");
        $checksheet_list = $this->ComputerVisionModel->getChecksheetListDepartmentLocationWise($department_id, $location_id);
        print_r(json_encode($checksheet_list));
    }

    public function auditFilter()
    {
        $filter_data = $this->input->get("filter_data");
        if ($filter_data && count($filter_data) > 0) {
            $user_data = $this->Sitefunction->getIdWiseData("users", "user_id", $this->user_id);
            $user_data->company_id = $this->company_id;
            $user_data->notok_list = "";
            $user_data->audit_detail = "yes";
            $user_data->department_id = $filter_data['department_id'];
            $user_data->location_id = $filter_data['location_id'];
            $user_data->checksheet_id = $filter_data['checksheet_id'];
            $user_data->module_id = '1';

            if (!$user_data->department_id) {
                $user_data->all_data = "yes";
            }

            $user_data->fromdate = $filter_data['fromdate'] ? date("Y-m-d", strtotime($filter_data['fromdate'])) : "";
            $user_data->todate = $filter_data['todate'] ? date("Y-m-d", strtotime($filter_data['todate'])) : "";

            $data['audit_list'] = $this->ComputerVisionModel->AuditDatabaseFilter($user_data);
            $data['user_data'] = $user_data;
            $this->load->view('audit_database/audit_database_filter', $data);
        }
    }

    /****************************** Ankit Code *******************************************/
    public function plcList()
    {
        $device_id = $this->input->get("id");
        if ($this->input->get("id") != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("device_add", "device_id", $this->input->get("id"));
            $data['device_id'] = $this->input->get("id");
            $data['pc_model_id'] = $data['edit_data']->plc_model_id;
            $check_manual_id = $data['edit_data']->manual_id;
        }

        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites", "company_id", $this->company_id);
        $data['machine_list'] = $this->Sitefunction->getIdWiseDataAllData("device_add", "user_id", $this->user_id);
        $data['device_list'] = $this->DeviceModel->getDeviceList($this->company_id);
        $data['device_brand_list'] = $this->Sitefunction->getTableData("plc_brand");
        $this->load->view('computer_vision/plc_list', $data);
    }

    public function PlcInsert()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $plc_name = $this->input->post("device_name");
        $plc_model_id = $this->input->post("device_brand");
        $time_interval = $this->input->post("data_interval");
        $manual_id = $this->input->post("manual_id");
        $connection = $this->input->post("connection");
        $com_port = $this->input->post("com_port");
        $baud_rate = $this->input->post("baud_rate");
        $parity = $this->input->post("parity");
        $data_bit = $this->input->post("data_bit");
        $stop_bit = $this->input->post("stop_bit");
        $ip_address = $this->input->post("ip_address");
        $port = $this->input->post("port");
        $up_id = $this->input->post("up_id");

        $insertData = array(
            "company_id" => $this->company_id,
            "user_id" => $this->user_id,
            "plc_name" => $plc_name,
            "plc_model_id" => $plc_model_id,
            "time_interval" => $time_interval,
            "manual_id" => $manual_id,
            "connections" => $connection,
            "com_port" => $com_port,
            "baud_rate" => $baud_rate,
            "parity" => $parity,
            "data_bit" => $data_bit,
            "stop_bit" => $stop_bit,
            "ip_address" => $ip_address,
            "port" => $port
        );

        $count = $this->db->get_where('device_add', array('manual_id' => $manual_id))->num_rows();
        if ($count > 0) {
            if (!isset($up_id) || $up_id == '') {
                $this->session->set_flashdata('error', 'PLC Unique ID is already exits.');
                redirect($url);
                die();
            }

            $data_insert['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("device_add", "device_id", $up_id, $insertData);
            $this->session->set_flashdata('success', 'Update Successfully.');
            redirect('admin/computervision/list');
        } else {
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("device_add", $insertData);

            if (!empty($data_insert_id)) {
                $id = $this->db->insert_id();
                $table_name = "plc_floattable_" . $this->db->insert_id();
                $success = $this->createTable($table_name);
                $updateData['plc_table_name'] = $table_name;
                if ($success == 1) {
                    $this->Sitefunction->updateData("device_add", "device_id", $id, $updateData);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                    exit;
                }
            }
        }

        redirect($url);
    }

    public function plcDelete($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("device_add", "device_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function createTable($table_name)
    {
        $result = $this->db->query("CREATE TABLE $table_name ( `id` int(11) NOT NULL AUTO_INCREMENT, `tag_id` varchar(255) DEFAULT NULL,`tag_data` float(2,0) DEFAULT NULL,`created_at` datetime  DEFAULT NULL,PRIMARY KEY (id))");
        if ($result == 1) {
            return true;
        } else {
            return false;
        }
    }

    public function gatewayLlist()
    {
        $gateway_id = $this->uri->segment(4);
        if ($this->uri->segment(4) != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("ank_gateway", "gateway_id", $this->uri->segment(4));
            $data['gateway_id'] = $this->uri->segment(4);
        }
        $data['gateway_list'] = $this->Sitefunction->getIdWiseDataAllData("ank_gateway", "company_id", $this->company_id);

        $this->load->view('computer_vision/gateway_list', $data);
    }

    public function gatewayInsert()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $gateway_name = $this->input->post("gateway_name");
        $gateway_unique_id = $this->input->post("gateway_unique_id");
        $gateway_ip = $this->input->post("gateway_ip");
        $gateway_port = $this->input->post("gateway_port");
        $insertData = array(
            "company_id" => $this->company_id,
            "user_id" => $this->user_id,
            "gateway_name" => $gateway_name,
            "gateway_unique_id" => $gateway_unique_id,
            "gateway_ip" => $gateway_ip,
            "gateway_port" => $gateway_port
        );

        $gateway_id = $this->input->post("gateway_id");
        $count = $this->db->get_where('ank_gateway', array('gateway_id' => $gateway_id))->num_rows();
        if ($count > 0) {
            $company_count = $this->db->get_where('ank_gateway', array('gateway_unique_id' => $gateway_unique_id, "company_id" => $this->company_id))->num_rows();
            if ($company_count > 0) {
                $this->session->set_flashdata('error', 'Gateway Unique ID is already exits.');
                redirect($url);
                die();
            }

            $data_insert['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("ank_gateway", "gateway_id", $gateway_id, $insertData);
            $this->session->set_flashdata('success', 'Update Successfully.');
            redirect('admin/gateway/gateway_list');
            die();
        }

        $insertData['created_at'] = CURRENT_DATETIME;
        $data_insert_id = $this->Sitefunction->insertData("ank_gateway", $insertData);
        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($url);
    }

    public function gatewayDelete($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("ank_gateway", "gateway_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function taggrouplist()
    {
        $tag_group_id = $this->uri->segment(4);
        if ($tag_group_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("ank_tag_groups", "tag_group_id", $tag_group_id);
            $data['tag_group_id'] = $tag_group_id;
        }

        $data['plc_list_name'] = $this->Sitefunction->getTagDeviceName($this->company_id);
        $data['tag_group_list'] = $this->PlantModel->getResouurceNameModeltRowList($this->company_id, $tag_group_id);
        $this->load->view('computer_vision/tag_group_list', $data);
    }

    public function tagslist()
    {
        $tag_id = $this->uri->segment(3);
        if ($tag_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("ank_tag_groups", "tag_group_id", $tag_id);
            $data['tag_id'] = $tag_id;
            $data['edit_selected'] = $this->Sitefunction->getTagEdit($tag_id);
        }
        $data['plc_list_name'] = $this->Sitefunction->getTagDeviceName($this->company_id);
        $data['tags_list'] = $this->PlantModel->getTagModelRowList($this->company_id);
        $this->load->view('computer_vision/tag_list', $data);
    }

    public function TagGroupinsert()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $resource_name_id = $this->input->post("resource_name");
        $tag_group_name = $this->input->post("tag_group_name");
        $fixed_frequency = $this->input->post("fixed_frequency");
        $frequency_sec = "";
        if ($this->input->post("fixed_frequency") != 1) {
            $frequency_sec = $this->input->post("frequency_sec");
        }

        if ($this->company_id == '') {
            redirect('/', 'refresh');
            die();
        }

        $insertData = array(
            "company_id" => $this->company_id,
            "user_id" => $this->user_id,
            "device_id" => $resource_name_id,
            "tag_group_name" => $tag_group_name,
            "collection_method" => $fixed_frequency,
            "frequency_sec" => $frequency_sec,
        );

        $count = $this->db->get_where('ank_tag_groups', array('tag_group_name' => $tag_group_name, 'company_id' => $this->company_id))->num_rows();
        if ($count > 0) {
            $tag_group_id = $this->input->post("tag_group_id");
            if (isset($tag_group_id)) {
                $this->session->set_flashdata('error', 'Parameter Group Name is  already created.');
                redirect('admin/tag_group/list');
                die();
            }

            $insertData['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("ank_tag_groups", "tag_group_id", $tag_group_id, $insertData);
            $this->session->set_flashdata('success', 'Update Successfully.');
            redirect($url);
            die();
        }

        $insertData['created_at'] = CURRENT_DATETIME;
        $data_insert_id = $this->Sitefunction->insertData("ank_tag_groups", $insertData);
        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($url);
    }

    public function TagsInsert()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $tag_group_id = $this->input->post("tag_group_id");
        $tag_type = $this->input->post("tag_type");
        $function_call = $this->input->post("function_call");
        $register_address = $this->input->post("register_address");
        $data_type = $this->input->post("data_type");
        $data_type_endian = $this->input->post("data_type_endian");
        $data_type_byteswap = $this->input->post("data_type_byteswap");
        $data_size = $this->input->post("data_size");
        $multiplication_factor = $this->input->post("multiplication_factor");
        $scaling_1 = $this->input->post("scaling_1");
        $scaling_2 = $this->input->post("scaling_2");
        $scaling_3 = $this->input->post("scaling_3");
        $scaling_4 = $this->input->post("scaling_4");

        if ($this->company_id == '') {
            redirect('/', 'refresh');
            die();
        }

        $insertData = array(
            "company_id" => $this->company_id,
            "user_id" => $this->user_id,
            "tag_group_id" => $tag_group_id,
            "tag_type" => $tag_type,
            "function_call" => $function_call,
            "register_address" => $register_address,
            "data_type" => $data_type,
            "data_type_endian" => $data_type_endian,
            "data_type_byteswap" => $data_type_byteswap,
            "data_size" => $data_size,
            "multiplication_factor" => $multiplication_factor,
            "scaling_1" => $scaling_1,
            "scaling_2" => $scaling_2,
            "scaling_3" => $scaling_3,
            "scaling_4" => $scaling_4,

        );

        $count = $this->db->get_where('ank_tags', array('tag_group_id' => $tag_group_id, 'company_id' => $this->company_id, 'register_address' => $register_address))->num_rows();
        $tag_id = $this->input->post("tag_id");

        if ($tag_id > 0) {
            $insertData['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("ank_tags", "tag_id", $tag_id, $insertData);
            $this->session->set_flashdata('success', 'Update Successfully.');
            redirect('admin/tags/list');
            die();
        }

        if ($count > 0) {
            $this->session->set_flashdata('error', 'Parameter Name is already mapped with register address.');
            redirect($url);
            die();
        }

        $insertData['created_at'] = CURRENT_DATETIME;
        $data_insert_id = $this->Sitefunction->insertData("ank_tags", $insertData);
        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($url);
    }

    public function getResourceListAjax()
    {
        $location_resource_id = $this->input->get("location_resource_id");
        $location_resource_id = $this->PlantModel->getResouurceModeltList($location_resource_id);
        echo json_encode($location_resource_id);
    }

    public function getResourceListNameAjax()
    {
        $device_allocation_id = $this->input->get("device_allocation_id");
        $device_allocation_id = $this->PlantModel->getResouurceNameModeltList($device_allocation_id);
        echo json_encode($device_allocation_id);
    }

    public function pclModelListAjaxAll()
    {
        $device_brand_id = $this->input->get("device_brand_id");
        $pclm_list = $this->PlantModel->getPCLModeltListAll($device_brand_id);
        echo json_encode($pclm_list);
    }

    public function tagGroupDelete($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("ank_tag_groups", "tag_group_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function tagDelete($id)
    {
        if ($id != '') {

            #@Nilesh@19012026#ActivityLog-start
            $logData = [
                "action" => "delete",
                "table_name" => "ank_tags",
                "table_id" => $id,
                "log_type" => 'tag_delete',
                "additional_data" => "deleted tag_id = $id",
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("ank_tags", "tag_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function getTagGroupNameAjax()
    {
        $resource_name = $this->input->get("resource_name");
        $location_resource_id = $this->PlantModel->getTagGroupModeltName($resource_name);
        echo json_encode($location_resource_id);
    }

    public function getTagEditAllData()
    {
        $tag_id = $this->input->get("tag_id");
        $tag_id = $this->Sitefunction->getTagEdit($tag_id);
        echo json_encode($tag_id);
    }

    public function device_list()
    {
        $device_id = $this->input->get("device_id");
        if ($device_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("device_allocation", "device_id", $device_id);
            $data['device_id'] = $device_id;
        }
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites", "company_id", $this->company_id);
        $data['device_brand_list'] = $this->Sitefunction->getTableData("plc_brand");
        $data['plc_brand_list'] = $this->Sitefunction->getPlcBrandList($this->company_id);

        $data['gateway_list'] = $this->Sitefunction->getIdWiseDataAllData("ank_gateway", "company_id", $this->company_id);
        $data['device_list'] = $this->Sitefunction->getPLCResourceAllocation($this->company_id);

        $this->load->view('computer_vision/resource_allocation', $data);
    }

    public function device_add()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $location_id = $this->input->post("location_id");
        $plc_id = $this->input->post("plc_brand_name");
        $gateway_id = $this->input->post("gateway_id");
        $id = $this->input->post("device_id"); //update

        if ($location_id == '' || $plc_id == '') {
            redirect('/', 'refresh');
            die();
        }

        $data_insert = array("user_id" => $this->user_id, "company_id" => $this->company_id, "location_id" => $location_id, "plc_id" => $plc_id, "gateway_id" => $gateway_id);

        $count = $this->db->get_where('ank_device_allocation', array('location_id' => $location_id, 'company_id' => $this->company_id))->num_rows();
        if ($count > 0) {
            if (!isset($id) || $id == '') {
                $this->session->set_flashdata('error', 'PLC is already Mapped is this location.');
                redirect($url);
                die();
            }

            $data_insert['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("ank_device_allocation", "id", $id, $data_insert);
            $this->session->set_flashdata('success', 'Update Successfully.');
            redirect('admin/resource_allocation/list');
            die();
        }

        $data_insert['created_at'] = CURRENT_DATETIME;
        $data_insert_id = $this->Sitefunction->insertData("ank_device_allocation", $data_insert);
        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($url);
    }

    public function resourceAllocationDeletes($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("ank_device_allocation", "device_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function ResourceStatusChange()
    {
        $status = $this->input->post("status");
        $id = $this->input->post("id");

        if ($id != '') {
            $status = $status == 'Enable' ? 0 : 1;
            $data_up = array(
                "status" => $status,
            );

            $this->Sitefunction->updateData("ank_device_allocation", "device_id", $id, $data_up);
        }
    }

    public function dashboard()
    {
        $data['total_site_count'] = $this->Sitefunction->dashboardDataCount("site_id", "site_total_count", $this->company_id, "sites", $this->user_id);
        $data['total_plant_count'] = $this->Sitefunction->dashboardPlantDataCount($this->company_id, $this->user_id);
        $data['total_department_count'] = $this->Sitefunction->dashboardDepartmentDataCount($this->company_id, $this->user_id);

        $data['total_resource_count'] = $this->Sitefunction->dashboardResourceDataCount($this->company_id, $this->user_id);

        $data['total_device_count'] = $this->Sitefunction->dashboardDataCount("device_id", "device_total_count", $this->company_id, "device_add", $this->user_id);

        $data['total_resource_allocation_count'] = $this->Sitefunction->dashboardDataCount("device_id", "total_resource_allocation_count", $this->company_id, "ank_device_allocation", $this->user_id);

        $data['total_tag_group_count'] = $this->Sitefunction->dashboardDataCount("tag_group_id", "total_tag_group_count", $this->company_id, "ank_tag_groups", $this->user_id);
        $data['total_tag_count'] = $this->Sitefunction->dashboardDataCount("tag_id", "total_tag_count", $this->company_id, "ank_tags", $this->user_id);
        //echo $data['total_user_count'] = $this->Sitefunction->companyUserCount();

        $this->load->view('computer_vision/counter_dashboard', $data);
    }

    public function device_list_map()
    {
        $location_id = $this->uri->segment(4);
        if (!empty($location_id) && $location_id != '') {
            $device_id = $this->input->get("device_id");
            if ($device_id != '') {
                $data['edit_data'] = $this->Sitefunction->getIdWiseData("device_allocation", "device_id", $device_id);
                $data['device_id'] = $device_id;
            }
            $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites", "company_id", $this->company_id);
            $data['location_data'] = $this->Sitefunction->getIdWiseDataAllData("locations", "location_id", $location_id);

            $data['device_brand_list'] = $this->Sitefunction->getTableData("plc_brand");
            $data['plc_brand_list'] = $this->Sitefunction->getPlcBrandList($this->company_id);

            $data['gateway_list'] = $this->Sitefunction->getIdWiseDataAllData("ank_gateway", "company_id", $this->company_id);
            $data['device_list'] = $this->Sitefunction->getPLCResourceAllocation($this->company_id, $location_id);

            $this->load->view('computer_vision/resource_allocation_new', $data);
        }
    }

    public function devices_add()
    {
        if ($this->session->userdata('is_user_logged_in')['USER_ROLE'] != 2) {
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect($url);
            die();
        }

        $url = $_SERVER['HTTP_REFERER'];
        $location_id = $this->input->post("location_id");
        $plc_id = $this->input->post("plc_brand_name");
        $gateway_id = $this->input->post("gateway_id");
        $id = $this->input->post("device_id"); //update

        if ($location_id == '' || $plc_id == '') {
            redirect('/', 'refresh');
            die();
        }

        $data_insert = array("user_id" => $this->user_id, "company_id" => $this->company_id, "location_id" => $location_id, "plc_id" => $plc_id, "gateway_id" => $gateway_id);

        $count = $this->db->get_where('ank_device_allocation', array('location_id' => $location_id, 'company_id' => $this->company_id, 'plc_id' => $plc_id))->num_rows();
        if ($count == 0) {
            $data_insert['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("ank_device_allocation", $data_insert);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect($url);
            die();
        }

        if (!isset($id) || $id == '') {
            $this->session->set_flashdata('error', 'PLC is already Mapped is this location.');
            redirect($url);
            die();
        }

        $data_insert['updated_at'] = CURRENT_DATETIME;
        $data_insert_id = $this->Sitefunction->updateData("ank_device_allocation", "id", $id, $data_insert);
        $this->session->set_flashdata('success', 'Update Successfully.');
        redirect('admin/resource_allocation/list');
    }

    public function tagslists()
    {
        if (!empty($_GET)) {
            $location_id = $_GET['location'];
        } else {
            $location_id = $this->uri->segment(4);
        }
        $tag_id = $this->uri->segment(3);
        if (!empty($location_id) && $location_id != '' || $tag_id != '') {
            if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
                $company_id = $this->session->userdata('company_data')['company_id'];
                // $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
                $where['resource_id'] = $location_id;
                $where['deleted_at'] = '0000-00-00 00:00:00';
                if ($tag_id != '') {
                    $data['edit_data'] = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $tag_id);
                    $data['tag_id'] = $data['edit_data']->tag_id;
                    $data['location_edit'] = $this->Sitefunction->getIdWiseDataAllData("locations", "location_id", $data['edit_data']->resource_id);
                    $where['tag_id !='] = $tag_id;
                }
                $data['location_data'] = $this->Sitefunction->getIdWiseDataAllData("locations", "location_id", $location_id);
                // $data['tags_list'] = $this->Sitefunction->getIdWiseDataAllData("ank_tags", "resource_id", $location_id);

                $data['tags_list'] = $this->db->select('*')->from('ank_tags')->where('resource_id',$location_id)->where('deleted_at','0000-00-00 00:00:00')->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN tag_id ELSE order_sequence END", "ASC")->get()->result();

                $data['all_parameter_datatype'] = $this->db->select('group_concat(parameter_datatype) as all_parameter_type')->get_where('ank_tags', $where)->row_array();
                $data['location_id'] = $location_id;
                $data['parameter_dataType'] = $this->Sitefunction->getIdWiseDataAllData("iot_parameter_dataType", "deleted_at", '0000-00-00 00:00:00');
                $data['resourceSensorTags'] = $this->Sitefunction->fetchData("ank_tags", array("resource_id" => $location_id, "tag_classification" => "Sensor", "parameter_name" => "analog", "deleted_at" => '0000-00-00 00:00:00'));
                $data['resource_data'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $location_id);
                $data['active_twin'] = 'machine';
                $this->load->view('computer_vision/tag_list_new', $data);
            } else {
                redirect('/', 'refresh');
            }
        } else {
            redirect('/', 'refresh');
        }
    }
    public function checkAlreadyCounterExists()
    {
        $location_id = $this->input->get("location_id");
        $tag_id = $this->input->get("tag_id");
        $conditon_array = array("parameter_name" => "counter", "parameter_datatype" => "1", "deleted_at" => "0000-00-00 00:00:00");
        if (!empty($tag_id) && $tag_id > 0) {
            $conditon_array['tag_id != '] = $tag_id;
        }
        $checkTag = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "*", $conditon_array);
        // echo $this->db->last_query();exit();
        if (!empty($checkTag) && count($checkTag) > 0) {
            echo 'exist';
        } else {
            echo "notExists";
        }
    }
    public function checkAlreadyBooleanExists()
    {
        $location_id = $this->input->get("location_id");
        $tag_id = $this->input->get("tag_id");
        $conditon_array = array("parameter_name" => "boolean", "virtual_production_status" => "1", "deleted_at" => "0000-00-00 00:00:00");
        if (!empty($tag_id) && $tag_id > 0) {
            $conditon_array['tag_id != '] =  $tag_id;
        }
        $checkTag = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "*", $conditon_array);
        if (!empty($checkTag) && count($checkTag) > 0) {
            echo 'exist';
        } else {
            echo "notExists";
        }
    }
    public function checkAlreadyCycleTimeExists()
    {
        $location_id = $this->input->get("location_id");
        $tag_id = $this->input->get("tag_id");
        $conditon_array = array("parameter_name" => "analog", "cycle_time_status" => 1, "deleted_at" => "0000-00-00 00:00:00");
        if (!empty($tag_id) && $tag_id > 0) {
            $conditon_array['tag_id != '] =  $tag_id;
        }
        $checkTag = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "*", $conditon_array);
        if (!empty($checkTag) && count($checkTag) > 0) {
            echo json_encode('exist');
        } else {
            echo json_encode('notExists');
        }
    }
    public function tagControlLimitHistory($id)
    {
        $location_id = $this->input->get("location");
        if (!empty($location_id) && $id > 0) {
            $this->data['resource_id'] = $location_id;
            $this->data['tag'] = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $id);
            $this->data['control_limit'] = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $id);
            if (!empty($this->data['control_limit'])) {
                $this->data['history_list'] = $this->Sitefunction->getIdWiseDataAllData("analog_control_limits_log", "limit_id", $this->data['control_limit']->id);
            }
            // echo "<pre>";print_r($this->data);exit();
            $this->data['active_twin'] = 'machine';
        }
        $this->load->view('computer_vision/control_limit_log', $this->data);
    }

    public function TagsInserts_new()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            // echo "<pre>";print_r($this->input->post());exit();
            // $url = $_SERVER['HTTP_REFERER'];
            $location_id = $this->input->post("resource_id")[1];
            $url = "admin/resource_allocation/lists/" . $location_id;
            $resource_name = $this->input->post("resource_name");
            $table_name_countbool = "plc_floattable_" . $location_id . "_countbool";
            $tableOnchange = "plc_floattable_" . $location_id . "_onchange";

            $table_name = $this->db->get_where('locations', array('location_id' => $location_id))->row();
            if ($table_name->plc_table_name != '') {
                $tbl_name = $table_name->plc_table_name;
            } else {
                $this->session->set_flashdata('success', 'Somethinng went to wrong.');
                redirect($url, 'refresh');
            }
            foreach ($resource_name as $key => $value) {

                $company_id = $this->session->userdata('company_data')['company_id'];
                $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
                $resource_id = $location_id;    //$this->input->post("resource_id")[$key];
                $tag_type = $this->input->post("tag_type")[$key];
                $plc_address = $this->input->post("plc_address")[$key];
                $parameter_name = $this->input->post("parameter_name")[$key];
                $measurement_unit = $this->input->post("measurement_unit")[$key];
                $parameterDataType = ($parameter_name == 'counter') ? $this->input->post("parameter_data_type")[$key] : NULL;
                $tagClassification = ($parameter_name == 'counter' || $parameter_name == 'analog') ? $this->input->post("tag_classification")[$key] : 'Sensor';
                $virtual_production_status = ($parameter_name == 'boolean') && $this->input->post("virtual_production_status")[$key] == 'on' ? '1' : '0';
                $cycle_time_status = ($parameter_name == 'analog') && $this->input->post("cycle_time_status")[$key] == 'on' ? '1' : '0';
                $data_type = $this->input->post("data_type")[$key];
                $d_length = $this->input->post("d_length")[$key];
                $field_type = ($tagClassification == 'Manual') ? $this->input->post("field_type")[$key] : NULL;
                $ip_address = $this->input->post("ip_address")[$key];

                if ($cycle_time_status == "1" && $parameter_name == 'analog') {
                    $parameterDataType = 24;
                }

                // echo "<pre>";print_r($this->input->post());exit();
                if ($data_type == 'float') {
                    $d_length = !empty($d_length) ? $d_length : 4;
                    $size = 'FLOAT(10,' . $d_length . ')';
                } else if ($data_type == 'int') {
                    $d_length = !empty($d_length) ? $d_length : '11';
                    if ($d_length <= 3) {
                        $size = "TINYINT(" . $d_length . ")";
                    } else {
                        $size = 'INT(' . $d_length . ')';
                    }
                }else if($data_type == 'tinyint'){
                    $size = "TINYINT(" . 3 . ")";
                }else if ($data_type == "varchar") {
                    $d_length = !empty($d_length) ? $d_length : '255';
                    $size = 'VARCHAR(' . $d_length . ')';
                } else if ($data_type == "text") {
                    $size = 'TEXT';
                } else if ($data_type == "long_text") {
                    $size = 'LONGTEXT';
                } else if ($data_type == "date") {
                    $size = 'DATE';
                } else if ($data_type == "time") {
                    $size = 'TIME';
                } else if ($data_type == "date_time") {
                    $size = 'DATETIME';
                } else {
                    $d_length = !empty($d_length) ? $d_length : '255';
                    $size = 'VARCHAR(' . $d_length . ')';
                }
                if ($company_id != '' && $user_id != '') {
                    $insertData = array(
                        "resource_id" => $resource_id,
                        "company_id" => $company_id,
                        "user_id" => $user_id,
                        "tag_type" => $tag_type,
                        "parameter_name" => $parameter_name,
                        "data_type" => $data_type,
                        "data_length" => $data_type == 'tinyint' ? 3 : $d_length,
                        "virtual_production_status" => $virtual_production_status,
                        "cycle_time_status" => $cycle_time_status,
                        "parameter_datatype" => $parameterDataType,
                        "tag_classification" => $tagClassification,
                        "field_type" => $field_type,
                        "plc_address" => $plc_address,
                        "measurement_unit" => $measurement_unit,
                        "ip_address" => $ip_address ?? '',
                    );

                    if ($parameter_name != '' && $tag_type != '') {
                        $count = $this->db->get_where('ank_tags', array('resource_id' => $resource_id, 'company_id' => $company_id, 'tag_type' => $tag_type, 'deleted_at' => '0000-00-00 00:00:00'))->num_rows();
                        $tag_id = $this->input->post("tag_id");
                        if ($tag_id > 0) {
                            $insertData['updated_at'] = CURRENT_DATETIME;
                            $data_insert_id = $this->Sitefunction->updateData("ank_tags", "tag_id", $tag_id, $insertData);
                            if ($data_insert_id != '') {
                                if ($tagClassification == 'Manual') {
                                    $rCheck = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . " LIKE 'tag" . $tag_id . "' ");
                                    if ($rCheck->num_rows() > 0) {
                                        //$this->db->query("ALTER TABLE ".$tbl_name." DROP COLUMN tag".$tag_id);    
                                    }
                                }

                                if ($parameter_name != 'boolean' && $tagClassification == 'Sensor') {
                                    $rCheck = $this->db->query("SHOW COLUMNS FROM $tbl_name LIKE 'tag" . $tag_id . "' ");

                                    if ($rCheck->num_rows() > 0) {
                                        $this->db->query("ALTER TABLE $tbl_name MODIFY COLUMN tag" . $tag_id . "  " . $size . " ");
                                    } else {
                                        $this->db->query("ALTER TABLE $tbl_name ADD COLUMN tag" . $tag_id . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                                    }

                                    // tableOnchange

                                    if ($this->db->table_exists($tableOnchange)) {
                                        $oCheck = $this->db->query("SHOW COLUMNS FROM $tableOnchange LIKE 'tag" . $tag_id . "' ");

                                        if ($oCheck->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE $tableOnchange MODIFY COLUMN tag" . $tag_id . "  " . $size . " ");
                                        } else {
                                            $this->db->query("ALTER TABLE $tableOnchange ADD COLUMN tag" . $tag_id . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                                        }
                                    }
                                }

                                if ($parameter_name != 'TBD') {
                                    if ($this->db->table_exists($tbl_name . "_dashboard")) {
                                        $dCheck = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "' ");
                                        if ($dCheck->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard MODIFY COLUMN tag" . $tag_id . "  " . $size . " ");
                                        } else {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard ADD COLUMN tag" . $tag_id . "  " . $size . " NULL DEFAULT NULL AFTER `Target` ");
                                        }
                                    }
                                }

                                if ($parameter_name == 'counter') {
                                    if ($this->db->table_exists($table_name_countbool)) {
                                        $rcCheck = $this->db->query("SHOW COLUMNS FROM $table_name_countbool LIKE 'tag" . $tag_id . "' ");
                                        if ($rcCheck->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE $table_name_countbool MODIFY COLUMN tag" . $tag_id . "  " . $size . " ");
                                        } else {
                                            $this->db->query("ALTER TABLE $table_name_countbool ADD COLUMN tag" . $tag_id . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                                        }
                                    }
                                    // $check = $this->db->query("SHOW COLUMNS FROM ".$tbl_name."_temp LIKE 'tag".$tag_id."_min' ");
                                    // if($check->num_rows() > 0) {
                                    //     if($tagClassification == 'Manual') {
                                    //         $this->db->query("ALTER TABLE ".$tbl_name."_temp DROP COLUMN tag".$tag_id."_min, DROP COLUMN tag".$tag_id."_lag ");    
                                    //     } else {
                                    //         $this->db->query("ALTER TABLE ".$tbl_name."_temp MODIFY COLUMN tag".$tag_id."_min ".$size.", MODIFY tag".$tag_id."_lag ".$size);    
                                    //     }
                                    // } else {
                                    //     if($tagClassification != 'Manual') {
                                    //         $tempTable = $tbl_name.'_temp';
                                    //         $column1 = 'tag'.$tag_id.'_min '.$size;
                                    //         $column2 = 'tag'.$tag_id.'_lag '.$size;
                                    //         $this->db->query("ALTER TABLE $tempTable ADD COLUMN ".$column1." NULL DEFAULT NULL AFTER `created_at`, ADD COLUMN ".$column2." NULL DEFAULT NULL AFTER tag".$tag_id."_min");    
                                    //     }
                                    // }
                                    if ($this->db->table_exists($tbl_name . "_dashboard")) {
                                        $checkDev = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_dev' ");
                                        if ($checkDev->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard DROP COLUMN tag" . $tag_id . "_lastVal, DROP COLUMN tag" . $tag_id . "_dev ");
                                        }
                                    }
                                }

                                if ($parameter_name != 'counter' && $parameter_name != 'boolean' && $parameter_name != 'analog') {
                                    if ($this->db->table_exists($table_name_countbool)) {
                                        $checktag = $this->db->query("SHOW COLUMNS FROM " . $table_name_countbool . " LIKE 'tag" . $tag_id . "' ");
                                        if ($checktag->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE " . $table_name_countbool . " DROP COLUMN tag" . $tag_id);
                                        }
                                    }
                                }
                                if ($parameter_name == 'analog') {
                                    if ($this->db->table_exists($tbl_name . "_dashboard")) {
                                        $rcheck = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "' ");
                                        if ($rcheck->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard DROP COLUMN tag" . $tag_id);
                                        }
                                    }
                                    if ($this->db->table_exists($table_name_countbool)) {
                                        $acCheck = $this->db->query("SHOW COLUMNS FROM $table_name_countbool LIKE 'tag" . $tag_id . "' ");
                                        if ($acCheck->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE $table_name_countbool MODIFY COLUMN tag" . $tag_id . "  " . $size . " ");
                                        } else {
                                            $this->db->query("ALTER TABLE $table_name_countbool ADD COLUMN tag" . $tag_id . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                                        }
                                    }
                                    if ($this->db->table_exists($tbl_name . "_dashboard")) {
                                        $check = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_avg' ");
                                        if ($check->num_rows() > 0) {
                                            if ($tagClassification == 'Manual') {
                                                $checkcolumns = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_avg' ");
                                                if ($checkcolumns->num_rows() > 0) {

                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard MODIFY tag" . $tag_id . "_avg " . $size);
                                                } else {
                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard ADD COLUMN tag" . $tag_id . "_avg " . $size . " NULL DEFAULT NULL AFTER `Target`");
                                                }
                                            } else {
                                                $fields = $this->db->list_fields($tbl_name);
                                                $min_check = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_min' ");
                                                if ($min_check->num_rows() > 0) {
                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard MODIFY tag" . $tag_id . "_min " . $size);
                                                } else {
                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard ADD COLUMN tag" . $tag_id . "_min  " . $size . " NULL DEFAULT NULL AFTER `Target` ");
                                                }

                                                $max_check = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_max' ");
                                                if ($max_check->num_rows() > 0) {
                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard MODIFY tag" . $tag_id . "_max " . $size);
                                                } else {
                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard ADD COLUMN tag" . $tag_id . "_max  " . $size . " NULL DEFAULT NULL AFTER `Target` ");
                                                }
                                                $avg_check = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_avg' ");
                                                if ($avg_check->num_rows() > 0) {
                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard MODIFY tag" . $tag_id . "_avg " . $size);
                                                } else {
                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard ADD COLUMN tag" . $tag_id . "_avg  " . $size . " NULL DEFAULT NULL AFTER `Target` ");
                                                }
                                                $checkDev = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_dev' ");
                                                if ($checkDev->num_rows() > 0) {
                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard MODIFY COLUMN tag" . $tag_id . "_lastVal " . $size . ", MODIFY tag" . $tag_id . "_dev " . $size);
                                                } else {
                                                    $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard ADD COLUMN tag" . $tag_id . "_lastVal " . $size . " NULL DEFAULT NULL AFTER tag" . $tag_id . "_avg, ADD COLUMN tag" . $tag_id . "_dev " . $size . " NULL DEFAULT NULL AFTER tag" . $tag_id . "_lastVal");
                                                }
                                            }
                                        } else {
                                            if ($tagClassification == 'Manual') {
                                                $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard ADD COLUMN tag" . $tag_id . "_avg " . $size . " NULL DEFAULT NULL AFTER `Target` ");
                                            } else {
                                                $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard ADD COLUMN tag" . $tag_id . "_min " . $size . " NULL DEFAULT NULL AFTER `Target`, ADD COLUMN tag" . $tag_id . "_max " . $size . " NULL DEFAULT NULL AFTER tag" . $tag_id . "_min, ADD COLUMN tag" . $tag_id . "_avg " . $size . " NULL DEFAULT NULL AFTER tag" . $tag_id . "_max, ADD COLUMN tag" . $tag_id . "_lastVal " . $size . " NULL DEFAULT NULL AFTER tag" . $tag_id . "_avg, ADD COLUMN tag" . $tag_id . "_dev " . $size . " NULL DEFAULT NULL AFTER tag" . $tag_id . "_lastVal");
                                            }
                                        }
                                    }
                                }

                                if ($parameter_name != 'analog') {
                                    if ($this->db->table_exists($tbl_name . "_dashboard")) {
                                        $check = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_min' ");
                                        if ($check->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard DROP COLUMN tag" . $tag_id . "_min, DROP COLUMN tag" . $tag_id . "_max, DROP COLUMN tag" . $tag_id . "_avg");
                                        }

                                        $acheck = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_avg' ");
                                        if ($acheck->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard DROP COLUMN tag" . $tag_id . "_avg");
                                        }
                                    }
                                }

                                //Boolean
                                if ($parameter_name == 'boolean') {
                                    $db_name = $this->db->database;
                                    if ($this->db->table_exists($tbl_name . "_boolean_dashboard")) //28/09/2023
                                    {
                                        $checkBooleanTable = $this->db->query("SELECT COUNT(*) as count FROM information_schema.tables  WHERE table_schema = '" . $db_name . "'  AND table_name = '" . $tbl_name . "_boolean_dashboard';");
                                        if ($checkBooleanTable->row()->count == 0) {
                                            $booleanDashboardTable = $tbl_name . '_boolean_dashboard';
                                            $this->db->query("CREATE TABLE $booleanDashboardTable ( `id` INT NOT NULL AUTO_INCREMENT, `tag_data` varchar(100) DEFAULT NULL,`tag` varchar(20) DEFAULT NULL,`count` INT DEFAULT NULL,`start_at` DATETIME NULL DEFAULT NULL,`end_at` DATETIME NULL DEFAULT NULL,`time_span` varchar(20) DEFAULT NULL, `actual_production` varchar(100) DEFAULT NULL, PRIMARY KEY (id))");
                                        }
                                    }

                                    if ($this->db->table_exists($tbl_name . "_dashboard")) {
                                        $checkDev = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_dev' ");
                                        if ($checkDev->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard DROP COLUMN tag" . $tag_id . "_lastVal, DROP COLUMN tag" . $tag_id . "_dev ");
                                        }

                                        $checktag = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "' ");
                                        if ($checktag->num_rows() > 0) {
                                            // $this->db->query("ALTER TABLE ".$tbl_name."_dashboard DROP COLUMN tag".$tag_id." ");
                                            // 01/06/2022 Nilesh Change
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard MODIFY COLUMN tag" . $tag_id . "  " . $size . " ");
                                        } else {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard ADD COLUMN tag" . $tag_id . "  " . $size . " NULL DEFAULT NULL AFTER `Target` ");
                                        }
                                    }
                                    $rtbCheck = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . " LIKE 'tag" . $tag_id . "' ");
                                    if ($rtbCheck->num_rows() > 0) {
                                        $this->db->query("ALTER TABLE " . $tbl_name . " MODIFY COLUMN tag" . $tag_id . "  " . $size . " ");
                                    } else {
                                        $this->db->query("ALTER TABLE " . $tbl_name . " ADD COLUMN tag" . $tag_id . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                                    }
                                    if ($this->db->table_exists($table_name_countbool)) {
                                        $rcCheck = $this->db->query("SHOW COLUMNS FROM $table_name_countbool LIKE 'tag" . $tag_id . "' ");
                                        if ($rcCheck->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE $table_name_countbool MODIFY COLUMN tag" . $tag_id . "  " . $size . " ");
                                        } else {
                                            $this->db->query("ALTER TABLE $table_name_countbool ADD COLUMN tag" . $tag_id . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                                        }
                                    }
                                    if ($this->db->table_exists($tableOnchange)) {
                                        $oCheck = $this->db->query("SHOW COLUMNS FROM $tableOnchange LIKE 'tag" . $tag_id . "' ");

                                        if ($oCheck->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE $tableOnchange MODIFY COLUMN tag" . $tag_id . "  " . $size . " ");
                                        } else {
                                            $this->db->query("ALTER TABLE $tableOnchange ADD COLUMN tag" . $tag_id . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                                        }
                                    }
                                }

                                if ($parameter_name == 'TBD') {
                                    if ($this->db->table_exists($tbl_name . "_dashboard")) {
                                        $dCheck = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "' ");
                                        if ($dCheck->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard DROP COLUMN tag" . $tag_id);
                                        }

                                        $checkDev = $this->db->query("SHOW COLUMNS FROM " . $tbl_name . "_dashboard LIKE 'tag" . $tag_id . "_dev' ");
                                        if ($checkDev->num_rows() > 0) {
                                            $this->db->query("ALTER TABLE " . $tbl_name . "_dashboard DROP COLUMN tag" . $tag_id . "_lastVal, DROP COLUMN tag" . $tag_id . "_dev ");
                                        }
                                    }
                                }
                            }
                            $this->session->set_flashdata('success', 'Update Successfully.');
                            redirect($url, 'refresh');
                        } else {
                            if ($count > 0) {
                                $this->session->set_flashdata('error', 'Parameter Name is already mapped with register address.');
                                redirect($url, 'refresh');
                            } else {
                                $insertData['created_at'] = CURRENT_DATETIME;
                                $data_insert_id = $this->Sitefunction->insertData("ank_tags", $insertData);
                                if ($data_insert_id != '') {
                                    if ($tagClassification != 'Manual') {
                                        $this->db->query("ALTER TABLE $tbl_name ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                        if ($this->db->table_exists($tableOnchange)) {
                                            $this->db->query("ALTER TABLE $tableOnchange ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                        }
                                    }

                                    if ($parameter_name != 'TBD') {
                                        if ($this->db->table_exists($tbl_name . "_dashboard")) {
                                            $dashboardTable = $tbl_name . '_dashboard';
                                            if ($this->db->table_exists($dashboardTable)) {
                                                $this->db->query("ALTER TABLE $dashboardTable ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `Target`");
                                            }
                                        }
                                    }

                                    if ($parameter_name == 'counter') {
                                        if ($this->db->table_exists($table_name_countbool)) {
                                            $this->db->query("ALTER TABLE $table_name_countbool ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                        }
                                        // $tempTable = $tbl_name.'_temp';
                                        // $column1 = 'tag'.$data_insert_id.'_min '.$size;
                                        // $column2 = 'tag'.$data_insert_id.'_lag '.$size;
                                        // if($tagClassification != 'Manual') {
                                        //     $this->db->query("ALTER TABLE $tempTable ADD COLUMN ".$column1." NULL DEFAULT NULL AFTER `created_at`, ADD COLUMN ".$column2." NULL DEFAULT NULL AFTER tag".$data_insert_id."_min");
                                        // }                                   
                                    }

                                    if ($parameter_name == 'analog') {
                                        $column1 = 'tag' . $data_insert_id . '_min ' . $size;
                                        $column2 = 'tag' . $data_insert_id . '_max ' . $size;
                                        $column3 = 'tag' . $data_insert_id . '_avg ' . $size;
                                        $column4 = 'tag' . $data_insert_id . '_lastVal ' . $size;
                                        $column5 = 'tag' . $data_insert_id . '_dev ' . $size;
                                        if ($this->db->table_exists($dashboardTable)) {
                                            if ($tagClassification == 'Manual') {
                                                $this->db->query("ALTER TABLE $dashboardTable ADD COLUMN " . $column3 . " NULL DEFAULT NULL AFTER `Target`");
                                            } else {
                                                $this->db->query("ALTER TABLE $dashboardTable ADD COLUMN " . $column1 . " NULL DEFAULT NULL AFTER `Target`, ADD COLUMN " . $column2 . " NULL DEFAULT NULL AFTER tag" . $data_insert_id . "_min, ADD COLUMN " . $column3 . " NULL DEFAULT NULL AFTER tag" . $data_insert_id . "_max, ADD COLUMN " . $column4 . " NULL DEFAULT NULL AFTER tag" . $data_insert_id . "_avg, ADD COLUMN " . $column5 . " NULL DEFAULT NULL AFTER tag" . $data_insert_id . "_lastVal");
                                            }
                                            $this->db->query("ALTER TABLE $dashboardTable DROP COLUMN tag" . $data_insert_id);
                                        }
                                        if ($this->db->table_exists($table_name_countbool)) {

                                            $this->db->query("ALTER TABLE $table_name_countbool ADD COLUMN tag" . $data_insert_id . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                                        }
                                    }

                                    //Boolean
                                    if ($parameter_name == 'boolean') {
                                        $db_name = $this->db->database;
                                        if ($this->db->table_exists($tbl_name . "_boolean_dashboard")) //28/09/2023
                                        {
                                            $checkBooleanTable = $this->db->query("SELECT COUNT(*) as count FROM information_schema.tables  WHERE table_schema = '" . $db_name . "'  AND table_name = '" . $tbl_name . "_boolean_dashboard';");
                                            if ($checkBooleanTable->row()->count == 0) {
                                                $booleanDashboardTable = $tbl_name . '_boolean_dashboard';
                                                $this->db->query("CREATE TABLE $booleanDashboardTable ( `id` INT NOT NULL AUTO_INCREMENT, `tag_data` varchar(100) DEFAULT NULL,`tag` varchar(20) DEFAULT NULL,`count` INT DEFAULT NULL,`start_at` DATETIME NULL DEFAULT NULL,`end_at` DATETIME NULL DEFAULT NULL,`time_span` varchar(20) DEFAULT NULL, `actual_production` varchar(100) DEFAULT NULL, PRIMARY KEY (id))");
                                            }
                                        }
                                        if ($this->db->table_exists($tableOnchange)) {
                                            $OCCheck = $this->db->query("SHOW COLUMNS FROM " . $tableOnchange . " LIKE 'tag" . $data_insert_id . "' ");
                                            if ($OCCheck->num_rows() > 0) {
                                            } else {
                                                if ($this->db->table_exists($tableOnchange)) {
                                                    $this->db->query("ALTER TABLE $tableOnchange ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                                }
                                            }
                                        }

                                        // $this->db->query("ALTER TABLE ".$tbl_name."_dashboard ADD COLUMN tag".$data_insert_id."  ".$size." NULL DEFAULT NULL AFTER `Target` ");


                                        if ($this->db->table_exists($table_name_countbool)) {
                                            $this->db->query("ALTER TABLE $table_name_countbool ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                        }
                                    }
                                }
                                $this->session->set_flashdata('success', 'Inserted Successfully.');
                            }
                        }
                    }
                } else {
                    redirect('/', 'refresh');
                }
            }
            redirect($url, 'refresh');
        } else {
            redirect('/', 'refresh');
        }
    }
    public function getPlcListWithLocationIdAjax()
    {
        $location_id = $this->input->get("location_id");
        $plc_list_name_data = $this->PlantModel->getPlcNameListWithResourceId($location_id, $this->company_id);
        echo json_encode($plc_list_name_data);
    }

    public function TagsInserts()
    {
        $url = $_SERVER['HTTP_REFERER'];
        for ($i = 0; $i < count($_POST['resource_id']); $i++) {
            $resource_id = $this->input->post("resource_id")[$i];
            $tag_type = $this->input->post("tag_type")[$i];
            $function_call = $this->input->post("function_call")[$i];
            $register_address = $this->input->post("register_address")[$i];
            $data_type = $this->input->post("data_type")[$i];
            $data_type_endian = $this->input->post("data_type_endian")[$i];
            $data_type_byteswap = $this->input->post("data_type_byteswap")[$i];
            $data_size = $this->input->post("data_size")[$i];
            $multiplication_factor = $this->input->post("multiplication_factor")[$i];
            $scaling_1 = $this->input->post("scaling_1")[$i];
            $scaling_2 = $this->input->post("scaling_2")[$i];
            $scaling_3 = $this->input->post("scaling_3")[$i];
            $scaling_4 = $this->input->post("scaling_4")[$i];
            $parameter_name = $this->input->post("parameter_name")[$i];

            if ($this->company_id == '' || $this->user_id == '') {
                redirect('/', 'refresh');
                die();
            }
            $insertData = array(
                "resource_id" => $resource_id,
                "company_id" => $this->company_id,
                "user_id" => $this->user_id,
                "tag_type" => $tag_type,
                "function_call" => $function_call,
                "register_address" => $register_address,
                "data_type" => $data_type,
                "data_type_endian" => $data_type_endian,
                "data_type_byteswap" => $data_type_byteswap,
                "data_size" => $data_size,
                "multiplication_factor" => $multiplication_factor,
                "scaling_1" => $scaling_1,
                "scaling_2" => $scaling_2,
                "scaling_3" => $scaling_3,
                "scaling_4" => $scaling_4,
                "parameter_name" => $parameter_name

            );

            $count = $this->db->get_where('ank_tags', array('resource_id' => $resource_id, 'company_id' => $this->company_id, 'register_address' => $register_address, 'tag_type' => $tag_type))->num_rows();
            $tag_id = $this->input->post("tag_id");
            if ($tag_id > 0) {
                $insertData['updated_at'] = CURRENT_DATETIME;
                $data_insert_id = $this->Sitefunction->updateData("ank_tags", "tag_id", $tag_id, $insertData);
                $this->session->set_flashdata('success', 'Update Successfully.');
                redirect($url, 'refresh');
            } else {
                if ($count > 0) {
                    $this->session->set_flashdata('error', 'Parameter Name is already mapped with register address.');
                    redirect($url);
                    die();
                }

                $insertData['created_at'] = CURRENT_DATETIME;
                $data_insert_id = $this->Sitefunction->insertData("ank_tags", $insertData);
                $this->session->set_flashdata('success', 'Inserted Successfully.');
            }
        }
        redirect($url);
    }

    public function gatewayList()
    {
        $gateway_id = $this->uri->segment(4);
        if ($this->uri->segment(4) != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("ank_gateway", "gateway_id", $this->uri->segment(4));
            $data['gateway_id'] = $this->uri->segment(4);
        }
        $data['gateway_list'] = $this->Sitefunction->getIdWiseDataAllData("ank_gateway", "company_id", $this->company_id);
        $this->load->view('computer_vision/gateway_list_new', $data);
    }

    public function gatewayinserts()
    {
        $url = $_SERVER['HTTP_REFERER'];
        for ($i = 0; $i < count($_POST['gateway_name']); $i++) {
            $gateway_name = $this->input->post("gateway_name")[$i];
            $gateway_unique_id = $this->input->post("gateway_unique_id")[$i];
            $gateway_ip = $this->input->post("gateway_ip")[$i];
            $gateway_port = $this->input->post("gateway_port")[$i];

            $insertData = array(
                "company_id" => $this->company_id,
                "user_id" => $this->user_id,
                "gateway_name" => $gateway_name,
                "gateway_unique_id" => $gateway_unique_id,
                "gateway_ip" => $gateway_ip,
                "gateway_port" => $gateway_port
            );

            $count = $this->db->get_where('ank_gateway', array('gateway_unique_id' => $gateway_unique_id))->num_rows();
            if ($count == 0) {
                $insertData['created_at'] = CURRENT_DATETIME;
                $data_insert_id = $this->Sitefunction->insertData("ank_gateway", $insertData);
                $this->session->set_flashdata('success', 'Inserted Successfully.');
                redirect($url);
                die();
            }

            $gateway_id = $this->input->post("gateway_id");
            if (!isset($gateway_id) || $gateway_id == '') {
                $this->session->set_flashdata('error', 'Gateway Unique ID is already exits.');
                redirect($url);
                die();
            }

            $data_insert['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("ank_gateway", "gateway_id", $gateway_id, $insertData);
            $this->session->set_flashdata('success', 'Update Successfully.');
            redirect('admin/gateway/gateway_list');
        }
    }

    public function plcLists()
    {
        $device_id = $this->input->get("id");
        if ($this->input->get("id") != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("device_add", "device_id", $this->input->get("id"));
            $data['device_id'] = $this->input->get("id");
            $data['pc_model_id'] = $data['edit_data']->plc_model_id;
            $check_manual_id = $data['edit_data']->manual_id;
        }

        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites", "company_id", $this->company_id);
        $data['machine_list'] = $this->Sitefunction->getIdWiseDataAllData("device_add", "user_id", $this->user_id);
        $data['device_list'] = $this->DeviceModel->getDeviceList($this->company_id);
        $data['device_brand_list'] = $this->Sitefunction->getTableData("plc_brand");
        $this->load->view('computer_vision/plc_list_new', $data);
    }

    public function PlcInserts()
    {
        $url = $_SERVER['HTTP_REFERER'];
        for ($i = 0; $i < count($_POST['device_name']); $i++) {
            $plc_name = $this->input->post("device_name")[$i];
            $plc_model_id = $this->input->post("device_brand")[$i];
            $time_interval = $this->input->post("data_interval")[$i];
            $manual_id = $this->input->post("manual_id")[$i];
            $connection = $this->input->post("connection")[$i];
            $com_port = $this->input->post("com_port")[$i];
            $baud_rate = $this->input->post("baud_rate")[$i];
            $parity = $this->input->post("parity")[$i];
            $data_bit = $this->input->post("data_bit")[$i];
            $stop_bit = $this->input->post("stop_bit")[$i];
            $ip_address = $this->input->post("ip_address")[$i];
            $port = $this->input->post("port")[$i];
            $up_id = $this->input->post("up_id")[$i];

            $insertData = array(
                "company_id" => $this->company_id,
                "user_id" => $this->user_id,
                "plc_name" => $plc_name,
                "plc_model_id" => $plc_model_id,
                "time_interval" => $time_interval,
                "manual_id" => $manual_id,
                "connections" => $connection,
                "com_port" => $com_port,
                "baud_rate" => $baud_rate,
                "parity" => $parity,
                "data_bit" => $data_bit,
                "stop_bit" => $stop_bit,
                "ip_address" => $ip_address,
                "port" => $port
            );

            $count = $this->db->get_where('device_add', array('manual_id' => $manual_id))->num_rows();
            if ($count > 0) {
                if (!isset($up_id) || $up_id == '') {
                    $this->session->set_flashdata('error', 'PLC Unique ID is already exits.');
                    redirect($url);
                    die();
                }

                $data_insert['updated_at'] = CURRENT_DATETIME;
                $data_insert_id = $this->Sitefunction->updateData("device_add", "device_id", $up_id, $insertData);
                $this->session->set_flashdata('success', 'Update Successfully.');
                redirect('admin/computervision/list');
                die();
            } else {
                $insertData['created_at'] = CURRENT_DATETIME;
                $data_insert_id = $this->Sitefunction->insertData("device_add", $insertData);

                if (!empty($data_insert_id)) {
                    $id = $this->db->insert_id();
                    $table_name = "plc_floattable_" . $this->db->insert_id();
                    $success = $this->createTable($table_name);
                    $updateData['plc_table_name'] = $table_name;
                    if ($success == 1) {
                        #add new
                        $ntable = $table_name . '_history';
                        $updateData['equivalent_table_name'] = $ntable;
                        $this->db->query("CREATE TABLE $ntable ( `id` int(11) NOT NULL AUTO_INCREMENT, `tag_id` varchar(255) DEFAULT NULL,`tag_data` varchar(255) DEFAULT NULL,`created_at` datetime  DEFAULT NULL,`hour_no` int(11) DEFAULT NULL,`start_time` time DEFAULT NULL,`end_time` time DEFAULT NULL,`production_date` date DEFAULT NULL,`status_count` int(11) DEFAULT NULL,`tag_timer` int(11) DEFAULT NULL COMMENT 'entry in seconds only',`shift_hr` int(11) DEFAULT NULL,`shift` varchar(3) DEFAULT NULL, PRIMARY KEY (id))");
                        #end add new
                        $this->Sitefunction->updateData("device_add", "device_id", $id, $updateData);
                        $this->session->set_flashdata('success', 'Inserted Successfully.');
                    }
                }
            }
        }
        redirect($url);
    }

    public function booleanList()
    {
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        if (!empty($_GET['list_id'])) {
            $list_id = $_GET['list_id'];
            $alarm_id = $_GET['alarm_id'];
        } else {
            $list_id = $this->uri->segment(3);
            $alarm_id = $_GET['alarm_id'];
        }

        //$list_id = $this->uri->segment(3);
        $boolean_id = $this->uri->segment(4);
        if ($boolean_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("ank_analog", "analog_id", $boolean_id);
            $data['boolean_id'] = $boolean_id;
        }
        $alaram_data = $this->Sitefunction->getIdWiseData("alarms", "alarm_id", $alarm_id);
        $location_id = $alaram_data->resource_id ?? 0;
        // echo  $location_id;exit;
        $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));

        // echo "<pre>";print_r($data['edit_data']);exit();
        $data['user_list'] = $this->Sitefunction->getIdWiseDataAllData("users", "company_id", $this->company_id);
        $data['boolean_list'] = $this->Sitefunction->getBooleanListData($this->company_id, $this->user_id, $list_id, $alarm_id);
        // echo $this->db->last_query();exit;
        //exit;
        $this->load->view('computer_vision/boolean_type', $data);
    }

    public function counterList()
    {
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        if (!empty($_GET['list_id'])) {
            $list_id = $_GET['list_id'];
            $alarm_id = $_GET['alarm_id'];
        } else {
            $list_id = $this->uri->segment(3);
            $alarm_id = $_GET['alarm_id'];
        }

        $counter_id = $this->uri->segment(4);
        if ($counter_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("ank_analog", "analog_id", $counter_id);
            $data['counter_id'] = $counter_id;
        }
        $alaram_data = $this->Sitefunction->getIdWiseData("alarms", "alarm_id", $alarm_id);
        $location_id = $alaram_data->resource_id ?? 0;
        $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));

        $data['counter_list'] = $this->Sitefunction->getCounterListData($this->company_id, $this->user_id, $list_id, $alarm_id);
        
        $this->load->view('computer_vision/counter_type', $data);
    }

    public function temperatureList()
    {
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        if (!empty($_GET['list_id'])) {
            $list_id = $_GET['list_id'];
            $alarm_id = $_GET['alarm_id'];
        } else {
            $list_id = $this->uri->segment(3);
            $alarm_id = $_GET['alarm_id'];
        }

        $analog_id = $this->uri->segment(4);
        if ($analog_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("ank_analog", "analog_id", $analog_id);
            $data['analog_id'] = $analog_id;
        }

        $alaram_data = $this->Sitefunction->getIdWiseData("alarms", "alarm_id", $alarm_id);
        $location_id = $alaram_data->resource_id ?? 0;
        $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));
        // echo "<pre>";print_r($data['edit_data']);exit();


        $data['analog_list'] = $this->Sitefunction->getAnalogListData($this->company_id, $this->user_id, $list_id, $alarm_id);
        $this->load->view('computer_vision/temprature_type', $data);
    }

    public function booleanInserts()
    {
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        $url = $_SERVER['HTTP_REFERER'];
        $admin_login_user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $tag_id = $this->input->post("tag_id");
        $counter_type = $this->input->post("counter_type");
        $alarm_id = $this->input->post("alarm_id");
        $trigger_name = $this->input->post("trigger_name");
        $to = $this->input->post("to");
        $counter_time = $this->input->post("counter_time");
        $interval_time_min = $this->input->post("interval_time_min");
        $message = $this->input->post("message");
        $start_time = $this->input->post("start_time");
        $end_time = $this->input->post("end_time");
        $checkWholeDay = $this->input->post("checkWholeDay");
        $delay_minutes = $this->input->post("delay_minutes");
        $tagids = $this->input->post("tagids");

        // @Nilesh@30042024 from and to value for onchanges
        $from_value = $this->input->post("from_value");
        $to_value = $this->input->post("to_value");

        $insertData = array(
            "company_id" => $this->company_id,
            "user_id" => $admin_login_user_id,
            "tag_id" => $tag_id,
            "counter_type" => $counter_type,
            "alarm_id" => $alarm_id,
            "trigger_condition" => $trigger_name,
            "analog_trigger_name" => $to,
            //"to"=>$to,
            "counter_time" => $counter_time,
            "interval_time_min" => $interval_time_min,
            "delay_minutes" => !empty($delay_minutes) ? $delay_minutes : 0,
            "message" => $message,
            "alarm_type" => 'boolean',
            "from_value" => $from_value ?? 0,
            "to_value" => $to_value ?? 0,
            "start_time" => !empty($start_time) && $checkWholeDay == 'on' ? date("H:i", strtotime($start_time)) : NULL,
            "end_time" => !empty($end_time) && $checkWholeDay == 'on' ? date("H:i", strtotime($end_time)) : NULL,
            "tag_ids" => !empty($tagids) ? implode(",", $tagids) : NULL,
        );

        // echo "<pre>";print_r($insertData);exit();

        $count = $this->db->get_where('ank_analog', array('alarm_id' => $alarm_id, 'deleted_at' => '0000-00-00 00:00:00'))->num_rows();
        if ($count > 0) {
            $up_id = $this->input->post("boolean_id");

            if (!isset($up_id) || $up_id == '') {
                $this->session->set_flashdata('success', 'Donot have permission to create another alarm');
                redirect($url);
                die();
            }
            $insertData['counter_time'] = '';
            if ($counter_type != '1') {
                $insertData['trigger_condition'] = '';
                $insertData['counter_value'] = 0;
                $insertData['counter_time'] = $counter_time;
                // $insertData['trigger_name'] = '';
                $insertData['analog_trigger_name'] = '';
            }

            $insertData['updated_at'] = CURRENT_DATETIME;
            //  echo "<pre>";print_r($insertData);exit;             
            $data_insert_id = $this->Sitefunction->updateData("ank_analog", "analog_id", $up_id, $insertData);
            $this->session->set_flashdata('success', 'Update Successfully.');
            redirect("admin/booleanList/" . $tag_id . "?alarm_id=" . $alarm_id . "");
            die();
        }
        $checkExist = $this->db->get_where('ank_analog', array('alarm_id' => $alarm_id, 'deleted_at' => '0000-00-00 00:00:00'))->num_rows();
        if (!empty($checkExist)) {
            $this->session->set_flashdata('success', 'Donot have permission to create another alarm');
            redirect($url);
            die();
        }
        $insertData['created_at'] = CURRENT_DATETIME;
        $data_insert_id = $this->Sitefunction->insertData("ank_analog", $insertData);

        // @Nilesh@22072025 bot call api on create new alarm
        $this->load->model('v3/BotModel');
        $botdataarg = array(
            "alarm_id" => $alarm_id,
            "created_at" => CURRENT_DATETIME,
            "url" => site_url()
        );
        $result = $this->BotModel->createAlarmButtonStatic($botdataarg);
        if (!$result) {
            return false;
        }
        // end

        $this->session->set_flashdata('success', 'Insert Successfully.');
        redirect($url);
    }

    public function counterInserts()
    {
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        $url = $_SERVER['HTTP_REFERER'];
        $tag_id = $this->input->post("tag_id");
        $counter_type = $this->input->post("counter_type");
        $alarm_id = $this->input->post("alarm_id");
        $trigger_name = $this->input->post("trigger_name");
        $counter_value = $this->input->post("counter_value");
        $counter_time = $this->input->post("counter_time");
        $message = $this->input->post("message");
        $interval_time_min = $this->input->post("interval_time_min");
        $counter_id = $this->input->post("counter_id");
        $tags = $this->input->post("dynamic_tag");
        $lower_limit = $this->input->post("lower_limit");
        $upper_limit = $this->input->post("upper_limit");
        $start_time = $this->input->post("start_time");
        $end_time = $this->input->post("end_time");
        $checkWholeDay = $this->input->post("checkWholeDay");
        $delay_minutes = $this->input->post("delay_minutes");
        $tagids = $this->input->post("tagids");
        $insertData = array(
            "company_id" => $this->company_id,
            "user_id" => $this->user_id,
            "tag_id" => $tag_id,
            "counter_type" => $counter_type,
            "alarm_id" => $alarm_id,
            "trigger_condition" => $trigger_name,
            "analog_trigger_name" => $counter_value,
            "counter_time" => $counter_time,
            "interval_time_min" => $interval_time_min,
            "delay_minutes" => !empty($delay_minutes) ? $delay_minutes : 0,
            "message" => $message,
            "tag" => isset($tags) ? $tags : NULL,
            "lower_limit" => isset($lower_limit) ? $lower_limit : NULL,
            "upper_limit" => isset($upper_limit) ? $upper_limit : NULL,
            "start_time" => !empty($start_time) && $checkWholeDay == 'on' ? date("H:i", strtotime($start_time)) : NULL,
            "end_time" => !empty($end_time) && $checkWholeDay == 'on' ? date("H:i", strtotime($end_time)) : NULL,
            "alarm_type" => 'counter',
            "tag_ids" => !empty($tagids) ? implode(",", $tagids) : NULL,
        );
        $count = $this->db->get_where('ank_analog', array('analog_id' => $counter_id, 'deleted_at' => '0000-00-00 00:00:00'))->num_rows();
        if ($count == 0) {
            $checkExist = $this->db->get_where('ank_analog', array('alarm_id' => $alarm_id, 'deleted_at' => '0000-00-00 00:00:00'))->num_rows();
            if (!empty($checkExist)) {
                $this->session->set_flashdata('success', 'Donot have permission to create another alarm');
                redirect($url);
                die();
            }
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("ank_analog", $insertData);
            // @Nilesh@22072025 bot call api on create new alarm
            $this->load->model('v3/BotModel');
            $botdataarg = array(
                "alarm_id" => $alarm_id,
                "created_at" => CURRENT_DATETIME,
                "url" => site_url()
            );
            $result = $this->BotModel->createAlarmButtonStatic($botdataarg);
            if (!$result) {
                return false;
            }
            // end
            $this->session->set_flashdata('success', 'Insert Successfully.');
            redirect($url);
            die();
        }
        $up_id = $this->input->post("counter_id");
        if (isset($up_id) && $up_id != '') {
            $insertData['counter_time'] = '';
            if ($counter_type != '1') {
                $insertData['trigger_condition'] = '';
                $insertData['analog_trigger_name'] = '';
                $insertData['counter_value'] = 0;
                $insertData['counter_time'] = $counter_time;
                $insertData['interval_time_min'] = '';
            }

            $data_insert['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("ank_analog", "analog_id", $up_id, $insertData);
            $this->session->set_flashdata('success', 'Update Successfully.');
            redirect("admin/counterList/" . $tag_id . "?alarm_id=" . $alarm_id . "");
        }
    }

    public function analogInserts()
    {
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        // echo "<pre>";print_r($this->input->post());exit();
        $url = $_SERVER['HTTP_REFERER'];
        $tag_id = $this->input->post("tag_id");
        $counter_type = $this->input->post("counter_type");
        $trigger_condition = $this->input->post("trigger_condition");
        $alarm_id = $this->input->post("alarm_id");
        $analog_trigger_name = $this->input->post("analog_trigger_name");
        $counter_time = $this->input->post("counter_time");
        $message = $this->input->post("message");
        $interval_time_min = $this->input->post("interval_time_min");
        $analog_id = $this->input->post("analog_id");
        $tags = $this->input->post("dynamic_tag");
        $lower_limit = $this->input->post("lower_limit");
        $upper_limit = $this->input->post("upper_limit");
        $start_time = $this->input->post("start_time");
        $end_time = $this->input->post("end_time");
        $checkWholeDay = $this->input->post("checkWholeDay");
        $delay_minutes = $this->input->post("delay_minutes");
        $tagids = $this->input->post("tagids");
        $insertData = array(
            "company_id" => $this->company_id,
            "user_id" => $this->user_id,
            "tag_id" => $tag_id,
            "counter_type" => $counter_type,
            "trigger_condition" => $trigger_condition,
            "alarm_id" => $alarm_id,
            "analog_trigger_name" => $analog_trigger_name,
            "counter_time" => $counter_time,
            "interval_time_min" => $interval_time_min,
            "delay_minutes" => !empty($delay_minutes) ? $delay_minutes : 0,
            "message" => $message,
            "tag" => isset($tags) ? $tags : NULL,
            "lower_limit" => isset($lower_limit) ? $lower_limit : NULL,
            "upper_limit" => isset($upper_limit) ? $upper_limit : NULL,
            "start_time" => !empty($start_time) && $checkWholeDay == 'on' ? date("H:i", strtotime($start_time)) : NULL,
            "end_time" => !empty($end_time) && $checkWholeDay == 'on' ? date("H:i", strtotime($end_time)) : NULL,
            "alarm_type" => 'analog',
            "tag_ids" => !empty($tagids) ? implode(",", $tagids) : NULL,
        );
        // echo "<pre>";print_r($insertData);exit();
        $count = $this->db->get_where('ank_analog', array('analog_id' => $analog_id, 'deleted_at' => '0000-00-00 00:00:00'))->num_rows();
        if ($count == 0) {
            $checkExist = $this->db->get_where('ank_analog', array('alarm_id' => $alarm_id, 'deleted_at' => '0000-00-00 00:00:00'))->num_rows();
            if (!empty($checkExist)) {
                $this->session->set_flashdata('success', 'Donot have permission to create another alarm');
                redirect($url);
                die();
            }
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("ank_analog", $insertData);
            // @Nilesh@22072025 bot call api on create new alarm
            $this->load->model('v3/BotModel');
            $botdataarg = array(
                "alarm_id" => $alarm_id,
                "created_at" => CURRENT_DATETIME,
                "url" => site_url()
            );
            $result = $this->BotModel->createAlarmButtonStatic($botdataarg);
            if (!$result) {
                return false;
            }
            // end
            $this->session->set_flashdata('success', 'Insert Successfully.');
            redirect($url);
            die();
        }

        $up_id = $this->input->post("analog_id");
        if (isset($up_id) && $up_id != '') {
            $insertData['counter_time'] = '';
            if ($counter_type != '1') {
                $insertData['trigger_condition'] = '';
                $insertData['interval_time_min'] = '';
                $insertData['counter_value'] = 0;
                $insertData['counter_time'] = $counter_time;
                $insertData['analog_trigger_name'] = '';
            }
            $insertData['updated_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->updateData("ank_analog", "analog_id", $up_id, $insertData);
            $this->session->set_flashdata('success', 'Update Successfully.');
            redirect("admin/temperatureList/" . $tag_id . "?alarm_id=" . $alarm_id . "");
            die();
        }
    }
    public function booleanDelete()
    {
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        $id = $this->uri->segment(4);
        $deleteUp = array("deleted_at" => CURRENT_DATETIME);
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData('ank_analog', 'analog_id', $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function analogDelete()
    {
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        $id = $this->uri->segment(4);
        $deleteUp = array("deleted_at" => CURRENT_DATETIME);
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData('ank_analog', 'analog_id', $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function counterDelete()
    {
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        $id = $this->uri->segment(4);
        $deleteUp = array("deleted_at" => CURRENT_DATETIME);
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData('ank_analog', 'analog_id', $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function infoModelPopup()
    {
        if (!empty($_POST)) {
            $tagId = $this->input->post("tag_id");
            $alarm_id = $this->input->post("alarm_id"); // exit;
            $get_table = $this->db->query("SELECT `plc_table_name` FROM `view_plc_details_techfiles` where company_id = $this->company_id AND tag_id='$tagId'")->row();
            if (!empty($get_table)) {
                $table_name = $get_table->plc_table_name;
                $resultData = $this->Sitefunction->getTableDataNew(array("tag_id" => $this->input->post("counter_id")), 'id', 'desc', 'plc_floattable_1');
                $response  = '<table border="0" width="100%">';
                $response .=    '<thead>';
                $response .=    '<tr>';
                $response .=    '<th title="Field #2">';
                $response .=    'Value';
                $response .=    '</th>';
                $response .=    '<th title="Field #2">';
                $response .=    'Parameter Name';
                $response .=    '</th>';
                $response .=    '<th title="Field #2">';
                $response .=    'Created at';
                $response .=    '</th>';
                $response .=    '</tr>';
                $response .=    '</thead>';
                $response .=    '<tbody>';
                foreach ($resultData as $responce) {
                    $response .= '<tr>';

                    $response .= '<td>' . $responce->tag_data . '</td>';
                    $response .= '<td>' . $responce->tag_id . '</td>';
                    $response .= '<td>' . $responce->created_at . '</td>';
                    $response .= '</tr>';
                }

                $response .= '</tbody>';
                $response .= '</table>';

                $alaramUser = $this->db->query("select view_plc_details_techfiles.tag_type,view_plc_details_techfiles.plc_table_name, users.email,users.firstname,users.lastname, alarms.alarm_id,alarms.module_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id,alarms.alarm_name,locations.location_name from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) JOIN view_plc_details_techfiles ON view_plc_details_techfiles.tag_id = alarms.parameter_id JOIN locations ON locations.location_id = alarms.resource_id WHERE alarms.parameter_id = $tagId AND  alarms.alarm_id = $alarm_id")->result();
                if (!empty($alaramUser)) {
                    $abc =  count($alaramUser);
                    $rowCnt = 0;
                    $UserID = array();
                    foreach ($alaramUser as $au) {
                        $date = $this->db->query("select * from " . $au->plc_table_name . " where tag_id = '" . $au->tag_type . "' order by id desc")->row();
                        $fullname = $au->firstname . ' ' . $au->lastname;
                        $userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id' => $au->alarm_users));

                        $email = ($userData) ? $userData->email : '';
                        //$email = 'aaravslife@gmail.com';
                        $created_at = $date->created_at;
                        $tag_data = $date->tag_data;
                        $tag_id = $date->tag_id;

                        $subject = $au->alarm_name . ' On ' . $au->location_name;
                        $c_id = $this->input->post("c_id");
                        $userMessage = $this->db->query("select message from ank_counter where counter_id = $c_id")->row();

                        $messageNotification  = $userMessage->message . ' On ' . $au->location_name . ', ' . $date->tag_data . ' at ' . $date->created_at;

                        $message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
						Alarm Name : " . $au->alarm_name . " <br>
						Parameter Name : " . $tag_id . " <br>
						Message : " . $messageNotification . " <br>
						<br>
						Thanks ! <br>";

                        // $res = $this->EmailModel->sendEmail($email,null,$subject,$message);
                        $res = 1;
                        if ($res == 1) {
                            $alarm_id = $au->alarm_id;
                            $this->module_id = $au->module_id;
                            $whereArray = array('user_id' => $au->alarm_users, 'message' => $messageNotification, 'subject' => $subject);
                            $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);

                            $UserID[] = $au->alarm_users;
                        }
                    }

                    $user_imp = implode(',', $UserID);
                    $insertData = array("user_id" => $user_imp, "title" => $subject, "description" => $messageNotification, "alarm_id" => $alarm_id, "module_id" => $this->module_id, "tag_value" => $tag_data, "notification_type" => "manual");
                    $insertData['created_at'] = CURRENT_DATETIME;
                    $data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification", $insertData);

                    echo $response;
                }
            }
        }
    }

    public function sendEmailToCounterUser($subject = '', $email = '', $fullname = '', $tag_id = '', $tag_data = '', $created_at = '', $cc = '', $alaram_name = '')
    {
        $message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
			Parameter Name : " . $tag_id . " <br>
			Value : " . $tag_data . " <br>
			Date Time : " . $created_at . " <br><br>
			Thanks ! <br>";

        $res = $this->EmailModel->sendEmail($email, null, $subject, $message);
        return $res;
    }

    public function infoModelBooleanPopup()
    {
        if (!empty($_POST)) {
            $tagId = $this->input->post("tag_id");
            $get_table = $this->db->query("SELECT `plc_table_name` FROM `view_plc_details_techfiles` where company_id = $this->company_id AND tag_id=$tagId")->row();
            $table_name = $get_table->plc_table_name;
            if (!empty($table_name)) {
                $resultData = $this->Sitefunction->getTableDataNew(array("tag_id" => $this->input->post("counter_id")), 'id', 'desc', $table_name);
                $response  = '<table border="0" width="100%">';
                $response .=    '<thead>';
                $response .=    '<tr>';
                $response .=    '<th title="Field #2">';
                $response .=    'Value';
                $response .=    '</th>';
                $response .=    '<th title="Field #2">';
                $response .=    'Parameter Name';
                $response .=    '</th>';
                $response .=    '<th title="Field #2">';
                $response .=    'Created at';
                $response .=    '</th>';
                $response .=    '</tr>';
                $response .=    '</thead>';
                $response .=    '<tbody>';

                foreach ($resultData as $responce) {

                    $response .= '<tr>';
                    $response .= '<td>' . $responce->tag_data . '</td>';
                    $response .= '<td>' . $responce->tag_id . '</td>';
                    $response .= '<td>' . $responce->created_at . '</td>';
                    $response .= '</tr>';
                }

                $response .= '</tbody>';
                $response .= '</table>';
                $tag_id = $this->input->post("tag_id");
                $alarm_id = $this->input->post("alarm_id");

                $alaramUser = $this->db->query("select view_plc_details_techfiles.tag_type,view_plc_details_techfiles.plc_table_name, users.email,users.firstname,users.lastname, alarms.alarm_id,alarms.module_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id ,alarms.alarm_name,locations.location_name from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) JOIN view_plc_details_techfiles ON view_plc_details_techfiles.tag_id = alarms.parameter_id JOIN locations ON locations.location_id = alarms.resource_id WHERE alarms.parameter_id = $tagId AND  alarms.alarm_id = $alarm_id")->result();
                if (!empty($alaramUser)) {
                    $abc =  count($alaramUser);
                    $rowCnt = 0;
                    $UserID = array();
                    foreach ($alaramUser as $au) {
                        $ank_boolean_id = $this->input->post("ank_boolean_id");
                        $date = $this->db->query("select * from " . $au->plc_table_name . " where tag_id = '" . $au->tag_type . "' order by id desc")->row();
                        $userMessage = $this->db->query("select message from ank_boolean where ank_boolean_id = $ank_boolean_id")->row();
                        $fullname = $au->firstname . ' ' . $au->lastname;

                        $userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id' => $au->alarm_users));

                        $email = ($userData) ? $userData->email : '';
                        $created_at = $date->created_at;
                        $tag_data = $date->tag_data;
                        $tag_id = $date->tag_id;

                        $messageNotification = $userMessage->message . ' On ' . $au->location_name . ' at ' . $created_at;;
                        $subject = $au->alarm_name . ' On ' . $au->location_name;
                        $message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
						Alarm Name : " . $au->alarm_name . " <br>
						Parameter Name : " . $tag_id . " <br>
						Message : " . $messageNotification . " <br>
						<br>
						Thanks ! <br>";

                        // $res = $this->EmailModel->sendEmail($email,null,$subject,$message);
                        $res = 1;
                        if ($res == 1) {
                            $alarm_id = $au->alarm_id;
                            $this->module_id = $au->module_id;
                            $whereArray = array('user_id' => $au->alarm_users, 'message' => $messageNotification, 'subject' => $subject);
                            $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);

                            $UserID[] = $au->alarm_users;
                        }
                    }
                    $user_imp = implode(',', $UserID);
                    $insertData = array("user_id" => $user_imp, "title" => $subject, "description" => $messageNotification, "alarm_id" => $alarm_id, "module_id" => $this->module_id, "tag_value" => $tag_data, "notification_type" => "manual");
                    $insertData['created_at'] = CURRENT_DATETIME;
                    $data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification", $insertData);

                    echo $response;
                }
            }
        }
    }

    public function booleanCronJobEmailNotification()
    {
        $resultData = $this->db->query("select view_plc_details_techfiles.tag_type,view_plc_details_techfiles.plc_table_name,ank_boolean.tag_id,ank_boolean.from,ank_boolean.to,ank_boolean.message,users.user_id, users.firstname,users.lastname,users.email, alarms.alarm_id,alarms.module_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) JOIN ank_boolean ON ank_boolean.tag_id = alarms.parameter_id JOIN view_plc_details_techfiles ON view_plc_details_techfiles.tag_id = alarms.parameter_id")->result();
        if (!empty($resultData)) {
            foreach ($resultData as $values) {
                $table_name = $values->plc_table_name;
                if (!empty($table_name)) {
                    $plc_float_table = $this->db->query("SELECT * FROM " . $table_name . " WHERE `tag_id` = '" . $values->tag_type . "' ORDER BY id DESC limit 2")->result("array");
                    $from_to = array();
                    foreach ($plc_float_table as $val) {
                        #0 element is (to) and 1 element is (from)
                        $from_to[] = $val["tag_data"];
                    }
                    $from = $from_to[1];
                    $to = $from_to[0];

                    $DataInTable = $this->db->query("select view_plc_details_techfiles.tag_type,view_plc_details_techfiles.plc_table_name,ank_boolean.tag_id,ank_boolean.message,ank_boolean.from,ank_boolean.to, users.user_id, users.firstname,users.lastname,users.email, alarms.alarm_id,alarms.module_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) JOIN ank_boolean ON ank_boolean.tag_id = alarms.parameter_id JOIN view_plc_details_techfiles ON view_plc_details_techfiles.tag_id = alarms.parameter_id where ank_boolean.from = '" . $from . "' AND ank_boolean.to = '" . $to . "'")->result();
                    if (!empty($DataInTable)) {
                        foreach ($DataInTable as $fdt) {
                            $subject = "Boolean Trigger";
                            $fullname = $fdt->firstname . ' ' . $fdt->lastname;
                            $tag_id = $fdt->tag_type;
                            //$email = $fdt->email; 
                            $email = 'aaravslife@gmail.com';
                            $tag_data = 'From ' . $from . ' To ' . $to;
                            $created_at = $fdt->created_at;
                            $message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
							Parameter Name : " . $tag_id . " <br>
							Value : " . $tag_data . " <br>
							Date Time : " . $created_at . " <br><br>
							Thanks ! <br>";
                            // $res = $this->EmailModel->sendEmail($email,null,$subject,$message);	
                            $res = 1;
                            if ($res == 1) {
                                $uuid = $fdt->user_id;
                                $alarm_id = $fdt->alarm_id;
                                $this->module_id = $fdt->module_id;
                                $message_notification = $fdt->message;

                                $whereArray = array('user_id' => $uuid, 'message' => $message_notification, 'subject' => $subject);
                                $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);

                                $insertData = array("user_id" => $uuid, "title" => $subject, "description" => $message_notification, "alarm_id" => $alarm_id, "module_id" => $this->module_id, "tag_value" => $to);
                                $insertData['created_at'] = CURRENT_DATETIME;
                                $data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification", $insertData);
                                echo $res;
                            }
                        }
                        exit;
                    }
                }
            }
        }
    }
    /****************************** End Ankit Code *******************************************/

    /*** Bhavesh ***/
    public function iotResourcePerformance($id)
    {
        //GET PLC Table
        $data['resource_id'] = $id;
        $data['plc_dashboard'] = $this->ComputerVisionModel->resourceDashboardTableData($id);
        $data['plc_dashboard_counter'] = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id' => $id, 'parameter' => 'counter'));
        $data['plc_dashboard_analog'] = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id' => $id, 'parameter' => 'analog'));
        $data['resource'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $id);
        // echo "<pre>";print_r($data['resource']);exit();

        $this->load->view('computer_vision/iot_resource_performance', $data);
    }

    public function iotResourcePerformanceFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $resource_id = $this->input->get("resource_id");
        $array_arg = array("fromdate" => date("Y-m-d", strtotime($fromdate)), "todate" => date("Y-m-d", strtotime($todate)));

        $data['resource_id'] = $resource_id;
        $data['plc_dashboard'] = $this->ComputerVisionModel->resourceDashboardTableData($resource_id, $array_arg);
        $data['plc_dashboard_counter'] = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id' => $resource_id, 'parameter' => 'counter'));
        $this->load->view('computer_vision/iot_resource_performance_filter', $data);
    }

    public function iotResourceSPCFilter()
    {
        // echo "<pre>";print_r($this->input->post());exit;
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $resource_id = $this->input->get("resource_id");
        $array_arg = array("fromdate" => date("Y-m-d", strtotime($fromdate)), "todate" => date("Y-m-d", strtotime($todate)));

        $data['resource_id'] = $resource_id;
        $data['plc_dashboard'] = $this->ComputerVisionModel->resourceDashboardTableData($resource_id, $array_arg);
        $data['plc_dashboard_analog'] = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id' => $resource_id, 'parameter' => 'analog'));
        $this->load->view('computer_vision/iot_resource_spc_filter', $data);
    }

    public function tagClassificationManualFieldDropdown()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $tag_id = $this->input->post("tag_id");
        $drop = $this->input->post("drop");
        $dropOld = $this->input->post("dropOld");
        if (isset($dropOld) && count($dropOld) > 0) {
            foreach ($dropOld as $oKey => $oValue) {
                $updateData = array(
                    "dropdown" => $oValue,
                );
                $data_insert_id = $this->Sitefunction->updateData("tag_dropdown", "id", $oKey, $updateData);
            }
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }

        if(isset($drop) && count($drop) > 0) {        
            $arr = array_values(array_filter(is_array($drop)?$drop:[]));
            foreach ($arr as $key => $value) {
                $insertData = array(
                    "tag_id" => $tag_id,
                    "dropdown" => $value,
                );
                $data_insert_id = $this->Sitefunction->insertData("tag_dropdown", $insertData);
            }
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect($url);
    }

    public function dropdownDelete($id)
    {
        if ($id != '') {
            $this->Sitefunction->deleteData("tag_dropdown", "id", $id);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function tagBooleanControlLimitAdd()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $tag_id = $this->input->post("tag_id");
        $resource_id = $this->input->post("resource_id");
        $actual_val = $this->input->post("actual_val");
        $alias = $this->input->post("alias");
        $discription = $this->input->post("discription");
        $target_min = $this->input->post("target_min");
        $id = $this->input->post("id");
        if (!empty($tag_id) && $tag_id > 0 && !empty($resource_id) && $resource_id > 0) {
            foreach ($actual_val as $key => $row) {
                if ($row != '') {
                    $dataArray = array(
                        "tag_id" => $tag_id,
                        "resource_id" => $resource_id,
                        "actual_value" => !empty($row) ? $row : 0,
                        "alias_value" => !empty($alias[$key]) ? $alias[$key] : '',
                        "description" => !empty($discription[$key]) ? $discription[$key] : '',
                        "minutes_target" => !empty($target_min[$key]) ? $target_min[$key] : '',
                        "updated_at" => CURRENT_DATETIME
                    );
                    if (!empty($id[$key]) && $id[$key] > 0) {
                        $data_insert_id = $this->Sitefunction->updateData("tbl_boolean_tag_alias", "id", $id[$key], $dataArray);
                        $this->session->set_flashdata('success', 'Update Successfully.');
                    } else {
                        $data_insert_id = $this->Sitefunction->insertData("tbl_boolean_tag_alias", $dataArray);
                        $this->session->set_flashdata('success', 'Inserted Successfully.');
                    }
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function deleteAlias()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->Sitefunction->deleteData("tbl_boolean_tag_alias", "id", $id);
        }
    }
    public function delete_tag_limit_data()
    {
        $id = $this->input->get("id");
        if ($id) {
            $this->SitefunctionIot->deleteData("analog_control_limits", "id", $id);
        }
    }

    public function tagControlLimitStore()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $tag_id = $this->input->post("tag_id");
        $limit = $this->input->post("limit");
        $tags = $this->input->post("tags");
        $lower_limit = $this->input->post("lower_limit");
        $upper_limit = $this->input->post("upper_limit");
        $islinespeed = $this->input->post("islinespeed");
        $linespeed_limit = $this->input->post("linespeed_limit");
        $is_deviation = $this->input->post("is_deviation");
        $arr = array_values($limit);
        // $arr = array_values(array_filter(is_array($limit)?$limit:[]));
        // if(!empty($tags) || !empty($lower_limit) || !empty($upper_limit) || !empty($arr[0]) || !empty($arr[1])){
        $insertData = array(
            "tag_id" => $tag_id,
            "limit1" => $arr[0],
            "limit2" => $arr[1],
            "limit3" => isset($arr[2]) ? $arr[2] : NULL,
            "limit4" => isset($arr[3]) ? $arr[3] : NULL,
            "limit5" => isset($arr[4]) ? $arr[4] : NULL,
            "tags" => isset($tags) ? $tags : NULL,
            "lower_limit" => isset($lower_limit) ? $lower_limit : NULL,
            "upper_limit" => isset($upper_limit) ? $upper_limit : NULL,
            "islinespeed" => isset($islinespeed) ? '1' : '0',
            "linespeed_limit" => isset($linespeed_limit) ? $linespeed_limit : NULL,
            "is_deviation" => isset($is_deviation) ? '1' : '0',
        );
        $logArray = array(
            "limit1" => $arr[0],
            "limit2" => $arr[1],
            "limit3" => isset($arr[2]) ? $arr[2] : NULL,
            "limit4" => isset($arr[3]) ? $arr[3] : NULL,
            "limit5" => isset($arr[4]) ? $arr[4] : NULL
        );

        $tag_limitControl = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $tag_id);
        if ($tag_limitControl) {
            $this->Sitefunction->updateData("analog_control_limits", "tag_id", $tag_id, $insertData);
            $data_insert_id = !empty($tag_limitControl->id) ? $tag_limitControl->id : 0;
            $this->session->set_flashdata('success', 'Update Successfully.');
        } else {
            $data_insert_id = $this->Sitefunction->insertData("analog_control_limits", $insertData);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        if (isset($data_insert_id) && $data_insert_id > 0) {
            $logArray["limit_id"] = $data_insert_id;
            $logArray["user_id"] = $this->user_id;
            $logArray["created_at"] = CURRENT_DATETIME;
            $logArray["updated_at"] = CURRENT_DATETIME;

            // $logArray = array(
            //     "limit_id"=>$data_insert_id,
            //     "user_id"=>$this->user_id,
            //     "created_at" => CURRENT_DATETIME,
            //     "updated_at" => CURRENT_DATETIME
            // );
            $this->Sitefunction->insertData("analog_control_limits_log", $logArray);
        }
        // }else{
        //     $this->session->set_flashdata('error', 'field must be required!'); 
        // }
        redirect($url);
    }
    public function tagControlLimitStoreNew()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $tag_id = $this->input->post("tag_id");
        $islinespeed = $this->input->post("islinespeed");
        $linespeed_limit = $this->input->post("linespeed_limit");
        // $arr = array_values(array_filter(is_array($limit)?$limit:[]));
        $insertData = array(
            "tag_id" => $tag_id,
            "islinespeed" => isset($islinespeed) ? '1' : '0',
            "linespeed_limit" => isset($linespeed_limit) ? $linespeed_limit : NULL,
        );

        $tag_limitControl = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $tag_id);
        if ($tag_limitControl) {
            $this->Sitefunction->updateData("analog_control_limits", "tag_id", $tag_id, $insertData);
            $data_insert_id = !empty($tag_limitControl->id) ? $tag_limitControl->id : 0;
            $this->session->set_flashdata('success', 'Update Successfully.');
        } else {
            $data_insert_id = $this->Sitefunction->insertData("analog_control_limits", $insertData);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect($url);
    }

    public function editManualDataTagDashboard()
    {
        $tag_id = $this->input->get("id");
        $value = $this->input->get("value");
        $column = $this->input->get("column");
        $resource_id = $this->input->get("resource_id");
        $tbl_name = 'plc_floattable_' . $resource_id;

        $this->db->query("UPDATE " . $tbl_name . "_dashboard SET " . $column . " = " . $value . " WHERE id = " . $tag_id);
    }

    public function BooleanTagDataReportList()
    {
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $data['machine_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
        if (count($data['machine_list']) > 0) {
            $data['tag_list'] = $this->SitefunctionIot->get_data_by_id('ank_tags', 'resource_id', $data['machine_list'][0]->location_id, 'tag_id,tag_type', array('parameter_name' => 'boolean', 'deleted_at' => '0000-00-00 00:00:00'));
            $analogTag = $this->SitefunctionIot->get_data_by_id('ank_tags', 'resource_id', $data['machine_list'][0]->location_id, 'tag_id,tag_type', array('parameter_name' => 'analog'));
            $table_name = "plc_floattable_" . $data['machine_list'][0]->location_id . "_boolean_dashboard";
            $headerList = $this->IOTModel->fieldList($table_name);
            if (!empty($analogTag)) {
                foreach ($analogTag as $key => $value) {
                    if(is_array($headerList) && !in_array('tag'.$value->tag_id,$headerList)){
                        unset($analogTag[$key]);
                    }
                }
            }
            $data['analogTag'] = $analogTag;
        }
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);
        $this->load->view('computer_vision/boolean_tag_report', $data);
    }

    public function BooleanTagDataReportFilter()
    {
        $resource_id = $this->input->get('resource_id');
        $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $shift = $this->input->get('shift');
        $disp_total = $this->input->get('disp_total');
        $disp_tag_data = $this->input->get('disp_tag_data');
        $whereArray = array();
        if (!empty($shift)) {
            foreach ($shift as $sk => $sv) {
                $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift", "shift_id", $sv);
                $whereArray[$sk]['start_time'] = !empty($shift_data) && $shift_data->start_time != '' ? $shift_data->start_time : '';
                $whereArray[$sk]['end_time'] = !empty($shift_data) && $shift_data->end_time != '' ? $shift_data->end_time : '';
            }
        }
        $array_arg = array('resource_id' => $resource_id, 'tag_id' => $tag_id, "fromdate" => date("Y-m-d", strtotime($fromdate)), "todate" => date("Y-m-d", strtotime($todate)));
        $tablename = "plc_floattable_" . $resource_id . "_boolean_dashboard";
        $tableColumnsList = $this->IOTModel->fieldList($tablename);
        $header_list = array();
        $selectedTag = array();
        if (!empty($tableColumnsList)) {
            foreach ($tableColumnsList as $key => $kVal) {
                if ($kVal != 'id' && $kVal != 'tag_data' && $kVal != 'tag' && $kVal != 'count' && $kVal != 'start_at' && $kVal != 'end_at' && $kVal != 'time_span' && $kVal != 'actual_production') {
                    $selectedTag[] = $kVal;
                    $tagName = substr($kVal, 3);
                    $tag_data = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $tagName);
                    $header_list[] = !empty($tag_data) && $tag_data->tag_type != '' ? $tag_data->tag_type : $kVal;
                }
            }
        }
        $data['header_list'] = $header_list;
        $data['selectedTag'] = $selectedTag;

        $dataArrayList = array();
        if (!empty($tag_id) && !empty($resource_id)) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name = "plc_floattable_" . $resource_id;
                $table_countbool = "plc_floattable_" . $resource_id;
            } else {
                $table_name = "plc_floattable_" . $resource_id . "_countbool";
                $table_countbool = "plc_floattable_" . $resource_id . "_countbool";
            }
            $lastRow = $this->db->query("select * from " . $table_countbool . " order by id desc limit 1")->row();
            $lr_data = $this->db->query("SELECT end_at FROM " . $tablename . " ORDER BY id DESC LIMIT 1")->row();

            if (!empty($lastRow)) {
                $lastrowdate = !empty($lr_data) ? $lr_data->end_at : date('Y-m-d', strtotime($lastRow->created_at));
                $lastDate = date('Y-m-d', strtotime($lastRow->created_at));
                $lastBooleanData = $lastRow->$tag_id;
                $startRow = $this->db->query("SELECT * FROM " . $table_countbool . " where " . $tag_id . " = " . $lastBooleanData . " and  created_at > '" . $lastrowdate . "' order by id asc limit 1")->row();
                $end_time = !empty($lastRow) ? $lastRow->created_at : CURRENT_DATETIME;
                $start_time = !empty($startRow) ? $startRow->created_at : CURRENT_DATETIME;
                $lastRow = "SELECT id," . $tag_id . ",created_at FROM " . $table_name . " order by created_at desc limit 1;";
                $last_result = $this->db->query($lastRow)->row();
                $dataArrayList['tagdata'] = $last_result->$tag_id;
                if (!empty($selectedTag)) {
                    foreach ($selectedTag as $st_key => $st_val) {
                        $tagAvg = $this->IOTModel->getSumOfCountrTag($table_countbool, $st_val, $start_time, $end_time);
                        $dataArrayList[$st_val] = $tagAvg;
                    }
                }
                $time_span = 0;
                if (!empty($start_time) && !empty($end_time)) {
                    $d1 = strtotime($start_time);
                    $d2 = strtotime($end_time);
                    $totalSecondsDiff = abs($d1 - $d2);
                    $time_span = round($totalSecondsDiff / 60);
                }
                $dataArrayList['time_span'] = $time_span;
                $dataArrayList['end_time'] = $end_time;
                $dataArrayList['start_time'] = $start_time;
            }
        }
        $data['data_dashboard'] = $dataArrayList;
        $data['result'] = $this->ComputerVisionModel->resourceBooleanDashboardTableData($array_arg, $whereArray);
        $data['resource_id'] = $resource_id;
        $data['tagid'] = substr($tag_id, 3);
        $data['company_id'] = $this->company_id;
        $data['disp_total'] = $disp_total;
        $data['disp_tag_data'] = $disp_tag_data;
        $data['resource'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        $this->load->view('computer_vision/boolean_tag_report_filter', $data);
    }
    public function booleanHourlyReportList()
    {
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $data['machine_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
        $location_id = $data['machine_list'][0]->location_id ?? 0;
        if (count($data['machine_list']) > 0) {
            $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $data['machine_list'][0]->location_id, 'tag_id,tag_type', array("parameter_name" => "boolean", "deleted_at" => "0000-00-00 00:00:00"));
        }
        // $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$location_id,"*",array("table_type"=>"countbool"));
        // $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list", "resource_id", $location_id, "*", array("table_type" => "countbool"), "table_id", "asc");
        // echo "<pre>";print_r($data['quarter_data']);exit();

        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);
        $this->load->view('computer_vision/iot_report/hourly_report', $data);
    }
    public function booleanHourlyReportFilter()
    {
        $resource_id = $this->input->get('resource_id');
        $quarter_table = $this->input->get('quarter_table');
        $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $shift = $this->input->get('shift');
        $disp_total = $this->input->get('disp_total');
        $disp_counter = $this->input->get('disp_counter');
        if ($fromdate) {
            $fromdate = date('Y-m-d', strtotime($fromdate));
        } else {
            $fromdate = date('Y-m-d');
        }
        if (!$resource_id) {
            return false;
        }
        if (!empty($quarter_table) && $quarter_table == "current_q") {
            $tablename = "plc_floattable_" . $resource_id . "_countbool";
        } else {
            if ($this->db->table_exists($quarter_table)) {
                $tablename = $quarter_table;
            } else {
                $tablename = "plc_floattable_" . $resource_id . "_countbool";
            }
        }
        if (!$this->db->table_exists($tablename)) {
            return false;
        }
        $whereArray = array();
        if (!empty($shift)) {
            foreach ($shift as $sk => $sv) {
                $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift", "shift_id", $sv);
                $whereArray[$sk]['start_time'] = !empty($shift_data) && $shift_data->start_time != '' ? $shift_data->start_time : '';
                $whereArray[$sk]['end_time'] = !empty($shift_data) && $shift_data->end_time != '' ? $shift_data->end_time : '';
            }
        }

        $array_arg = array('resource_id' => $resource_id, 'tag_id' => $tag_id, "fromdate" => date("Y-m-d", strtotime($fromdate)), "todate" => date("Y-m-d", strtotime($todate)));

        $productionTagList = $this->Sitefunction->fetchData('ank_tags', array('deleted_at' => '0000-00-00 00:00:00', 'resource_id' => $resource_id, 'parameter_datatype' => 1, 'parameter_name' => 'counter'));
        // echo "<pre>";print_r($productionTagList);exit();
        $sql = "SELECT ";
        $production_tag = array();
        $totalArray = array();
        $header_list = array();
        if ($productionTagList) {
            foreach ($productionTagList as $pkey => $ptag) {
                $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag" . $ptag->tag_id . "' ");
                if ($rCheck->num_rows() > 0) {
                    $sql .= 'SUM(tag' . $ptag->tag_id . ') as tag' . $ptag->tag_id . ',';
                    $production_tag[] = $ptag->tag_id;
                    $totalArray[$ptag->tag_id] = 0;
                    $tag_data = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ptag->tag_id);
                    $header_list[] = !empty($tag_data) && $tag_data->tag_type != '' ? $tag_data->tag_type : 'tag' . $ptag->tag_id;
                }
            }
        }
        // echo "<pre>";print_r($header_list);exit();
        // echo $sql;exit();
        $analogTagList = $this->Sitefunction->fetchData('ank_tags', array('deleted_at' => '0000-00-00 00:00:00', 'resource_id' => $resource_id, 'parameter_name' => 'analog'));

        if ($analogTagList) {
            foreach ($analogTagList as $akey => $atag) {
                $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag" . $atag->tag_id . "' ");
                if ($rCheck->num_rows() > 0) {
                    $sql .= 'round(AVG(tag' . $atag->tag_id . '),2) as tag' . $atag->tag_id . ',';
                    $production_tag[] = $atag->tag_id;
                    $totalArray[$atag->tag_id] = 0;
                    $tag_data = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $atag->tag_id);
                    $header_list[] = !empty($tag_data) && $tag_data->tag_type != '' ? $tag_data->tag_type : 'tag' . $atag->tag_id;
                }
            }
        }


        $and_condi = "";
        if (!empty($whereArray)) {
            $i_counter = 1;
            foreach ($whereArray as $key => $value) {
                if ($i_counter == 1) {
                    if (empty($tag_id)) {
                        $and_condi .= " WHERE (timestamp(created_at) >= '" . $fromdate . " " . $value['start_time'] . "' AND timestamp(created_at) <= '" . $fromdate . " " . $value['end_time'] . "')";
                    } else {
                        $and_condi .= " AND (timestamp(created_at) >= '" . $fromdate . " " . $value['start_time'] . "' AND timestamp(created_at) <= '" . $fromdate . " " . $value['end_time'] . "')";
                    }
                } else {
                    $and_condi .= " OR (timestamp(created_at) >= '" . $fromdate . " " . $value['start_time'] . "' AND timestamp(created_at) <= '" . $fromdate . " " . $value['end_time'] . "')";
                }
                $i_counter++;
            }
        } else {
            if (empty($tag_id)) {
                $and_condi .= " WHERE (DATE(created_at) = '" . $fromdate . "') ";
            } else {
                $and_condi .= " AND (DATE(created_at) = '" . $fromdate . "') ";
            }
        }
        // echo $and_condi;exit();
        if (!empty($production_tag)) {
            if (!empty($tag_id)) {

                $sql .= ' created_at as shift_time,DATE(created_at) AS created_at ,HOUR(created_at) AS created_hour, ' . $tag_id . ' as tag_data, COUNT(' . $tag_id . ') as data_count FROM ' . $tablename . ' WHERE ' . $tag_id . ' IS NOT NULL ' . $and_condi . ' GROUP BY ' . $tag_id . ',DATE(created_at), HOUR(created_at) order by id desc;';
                $this->data['result'] = $this->db->query($sql)->result();
                // echo $this->db->last_query();exit();
            } else {
                $sql .= ' created_at as shift_time,DATE(created_at) AS created_at ,HOUR(created_at) AS created_hour FROM ' . $tablename . ' ' . $and_condi . ' GROUP BY DATE(created_at), HOUR(created_at) order by id desc;';
                // echo $sql;exit();
                $this->data['result'] = $this->db->query($sql)->result();
                // echo $this->db->last_query();exit();
            }
        }

        // echo $sql;exit;
        $this->data['tag_id'] = $tag_id;
        $this->data['header_list'] = $header_list;
        $this->data['selectedTag'] = $production_tag;
        $this->data['totalArray'] = $totalArray;
        $this->data['resource_id'] = $resource_id;
        $this->data['tagid'] = substr($tag_id, 3);
        $this->data['company_id'] = $this->company_id;
        $this->data['disp_total'] = $disp_total;
        $this->data['disp_counter'] = $disp_counter;
        $this->data['resource'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        $this->load->view('computer_vision/iot_report/hourly_report_filter', $this->data);
    }
    public function hourlyProductionReport()
    {
        $static_module_id = $this->input->get("module_id");
        if (!empty($static_module_id)) {
            $this->module_id = $static_module_id;
        }

        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        $resource_id = $this->input->get("resource_id") ?? $this->input->get("location_id");
        $fromdate = $this->input->get("fromdate");
        $tag_id = $this->input->get("tag_id");
        $shift_id = $this->input->get("shift_id");
        $rid = $this->input->get("rid");
        if (!empty($rid)) {
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label", "id", $rid);
        }
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        // $data['machine_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        /*if(!empty($resource_id) && $resource_id > 0){
            $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
        }else{
            if(count($data['machine_list']) > 0) {
                $resource_id = $data['machine_list'][0]->location_id ?? 0;
                $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
            }
        }*/
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        // $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);
        $data['shift_id'] = !empty($shift_id) ? $shift_id : $data['shift_list'][0]->shift_id;
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list", "resource_id", $resource_id, "*", array("table_type" => "countbool"), "table_id", "asc");
        $this->load->view('computer_vision/iot_report/hourly_production/production_report', $data);
    }
    // new Hourly Production Report filter
    public function filterHourlyProductionReport()
    {
        $resource_id = $this->input->get('resource_id');
        $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $shift_id = $this->input->get('shift_id');
        $quarter_table = $this->input->get('quarter_table');
        if ($fromdate) {
            $fromdate = date('Y-m-d', strtotime($fromdate));
        } else {
            $fromdate = date('Y-m-d');
        }
        if (!empty($shift_id)) {
            $shift = $this->Sitefunction->getIdWiseData("tbl_shift", "shift_id", $shift_id);
            $startTime = !empty($shift->start_time) ? $shift->start_time : '00:00:00';
            $endTime = !empty($shift->end_time) ? $shift->end_time : '00:00:00';
            $this->data['shift_hours'] = $this->ComputerVisionModel->shift_Hours_list($this->company_id, $shift_id);
        } else {
            $this->data['shift_hours'] = $this->ComputerVisionModel->shift_Hours_list($this->company_id, 0);
        }
        if (!empty($quarter_table) && $quarter_table != 'current_q') {
            $tablename = $quarter_table;
        } else {
            $tablename = "plc_floattable_" . $resource_id . "_countbool";
        }
        // echo "<pre>";print_r($this->data['shift_hours']);exit();
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at' => '0000-00-00 00:00:00', 'resource_id' => $resource_id, 'parameter_datatype' => 1, 'parameter_name' => 'counter'));
        $production_tag = "";
        if (!empty($productionTagList)) {
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag" . $productionTagList->tag_id . "' ");
            if ($rCheck->num_rows() > 0) {
                $production_tag = "tag" . $productionTagList->tag_id;
            }
        }
        $this->data['fromdate'] = $fromdate;
        $this->data['shift_id'] = $shift_id;
        $this->data['tag_id'] = $tag_id;
        $this->data['resource_id'] = $resource_id;
        $this->data['shift'] = isset($shift) ? $shift : '';
        $this->data['tablename'] = $tablename;
        $this->data['tagid'] = substr($tag_id, 3);
        $this->data['company_id'] = $this->company_id;
        $this->data['production_tag'] = $production_tag;
        $this->data['resource'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        $this->load->view('computer_vision/iot_report/hourly_production/hourly_report_filter', $this->data);
    }
    // @Nilesh rejection report filter 
    public function rejectionFilter()
    {
        $resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get('fromdate');
        $shift_id = $this->input->get('shift_id');
        $quarter_table = $this->input->get('quarter_table');
        if ($fromdate) {
            $fromdate = date('Y-m-d', strtotime($fromdate));
        } else {
            $fromdate = date('Y-m-d');
        }
        if (!empty($quarter_table) && $quarter_table != 'current_q') {
            $tablename = $quarter_table;
        } else {
            $tablename = "plc_floattable_" . $resource_id . "_countbool";
        }
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at' => '0000-00-00 00:00:00', 'resource_id' => $resource_id, 'parameter_datatype' => 1, 'parameter_name' => 'counter'));
        $production_tag = "";
        if (!empty($productionTagList)) {
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag" . $productionTagList->tag_id . "' ");
            if ($rCheck->num_rows() > 0) {
                $production_tag = "tag" . $productionTagList->tag_id;
            }
        }
        $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $resource_id, 'tag_id,tag_type', array("parameter_name" => "boolean", "deleted_at" => "0000-00-00 00:00:00", "virtual_production_status" => "1"), "", "", "", "row");
        $this->data['tag_id'] = "tag" . ($tag_data->tag_id ?? "");
        $this->data['tagid'] =  $tag_data->tag_id ?? "";
        $this->data['company_id'] = $this->company_id;
        $this->data['production_tag'] = $production_tag;
        $this->data['tablename'] = $tablename;
        $this->data['fromdate'] = $fromdate;
        $this->data['resource_id'] = $resource_id;
        $this->data['resource'] = $this->SitefunctionIot->get_data_by_id("locations", "location_id", $resource_id, "location_id,location_name")[0] ?? "";
        $array_arg = array("company_id" => $this->company_id, "shift_id" => $shift_id, "fromdate" => $fromdate);
        $this->data['shift_data'] = $this->ComputerVisionModel->get_shift_data($array_arg);
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('computer_vision/iot_report/hourly_production/rejection_report_filter', $this->data);
    }
    public function hourlyDowntimeReport()
    {
        $static_module_id = $this->input->get("module_id");
        if (!empty($static_module_id)) {
            $this->module_id = $static_module_id;
        }
        $resource_id = $this->input->get("resource_id") ?? $this->input->get("location_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $tag_id = $this->input->get("tag_id");
        $shift_id = $this->input->get("shift_id");
        $rid = $this->input->get("rid");
        if (!empty($rid)) {
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label", "id", $rid);
        }
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        // $data['machine_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);


        if (!empty($resource_id) && $resource_id > 0) {
            // $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
        } else {
            if (count($data['machine_list']) > 0) {
                // $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
                $resource_id = $data['machine_list'][0]->location_id ?? 0;
            }
        }
        $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        // echo "<pre>";print_r($data['quarter_data']);exit();
        // $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$resource_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        $data['resource_id'] = $resource_id;
        // echo "<pre>";print_r($data['resource_id']);exit();
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);
        $data['shift_id'] = !empty($shift_id) ? $shift_id : $data['shift_list'][0]->shift_id;
        $this->load->view('computer_vision/iot_report/hourly_production/downtime_report', $data);
    }
    // new Hourly Production Report filter
    public function filterHourlyDowntimeReport()
    {
        $resource_id = $this->input->get('resource_id');
        $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $shift_id = $this->input->get('shift_id');
        $quarter_table = $this->input->get('quarter_table');
        if ($fromdate) {
            $fromdate = date('Y-m-d', strtotime($fromdate));
        } else {
            $fromdate = date('Y-m-d');
        }
        if (!empty($shift_id)) {
            $shift = $this->Sitefunction->getIdWiseData("tbl_shift", "shift_id", $shift_id);
            $startTime = !empty($shift->start_time) ? $shift->start_time : '00:00:00';
            $endTime = !empty($shift->end_time) ? $shift->end_time : '00:00:00';
            $this->data['shift_hours'] = $this->ComputerVisionModel->shift_Hours_list($this->company_id, $shift_id);
        } else {
            $this->data['shift_hours'] = $this->ComputerVisionModel->shift_Hours_list($this->company_id, 0);
        }
        $this->data['fromdate'] = $fromdate;
        $this->data['shift_id'] = $shift_id;
        // $this->data['tag_id'] = $tag_id;
        $this->data['resource_id'] = $resource_id;
        $this->data['shift'] = $shift;
        // $this->data['tablename'] = $tablename;
        // $this->data['tagid'] = substr($tag_id, 3);
        $this->data['company_id'] = $this->company_id;
        // $this->data['production_tag'] = $production_tag;
        // $this->data['resource'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $this->data['quarter_table'] = $quarter_table;
        $this->load->view('computer_vision/iot_report/hourly_production/downtime_report_filter', $this->data);
    }
    /*@Nilesh 28/12/2023*/
    /*downtime report optimize*/
    public function downtimeFilter()
    {
        $resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get('fromdate');
        $shift_id = $this->input->get('shift_id');
        $quarter_table = $this->input->get('quarter_table');
        if ($fromdate) {
            $fromdate = date('Y-m-d', strtotime($fromdate));
        } else {
            $fromdate = date('Y-m-d');
        }
        $array_arg = array("company_id" => $this->company_id, "shift_id" => $shift_id, "fromdate" => $fromdate);
        $this->data['shift_data'] = $this->ComputerVisionModel->get_shift_data($array_arg);
        // echo "<pre>";print_r($this->data['shift_data']);exit();
        // echo $this->db->last_query();exit();
        $this->data['fromdate'] = $fromdate;
        $this->data['shift_id'] = $shift_id;
        $this->data['resource_id'] = $resource_id;
        // $this->data['shift'] = $shift;
        $this->data['company_id'] = $this->company_id;
        $this->data['quarter_table'] = $quarter_table;
        $this->load->view('computer_vision/iot_report/hourly_production/downtime_filter_new', $this->data);
    }
    /*@Nilesh @19/12/2023*/
    public function updatePlan()
    {
        $plan_id = $this->input->get("plan_id");
        $plan_status = $this->input->get("plan_status");
        $result = $this->SitefunctionIot->updateData("tbl_production_planning_data", "id", $plan_id, array("production_status" => $plan_status));
        if ($result) {
            echo json_encode("success...");
        } else {
            echo json_encode("error....");
        }
    }
    /*end*/
    public function hourlyProductionReportFilter()
    {
        $resource_id = $this->input->get('resource_id');
        $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $shift = $this->input->get('shift');
        $disp_total = $this->input->get('disp_total');
        $disp_counter = $this->input->get('disp_counter');
        if ($fromdate) {
            $fromdate = date('Y-m-d', strtotime($fromdate));
        } else {
            $fromdate = date('Y-m-d');
        }
        $tablename = "plc_floattable_" . $resource_id . "_countbool";
        if (!$this->db->table_exists($tablename)) {
            return false;
        }
        if (!empty($tag_id)) {
            if (!empty($shift)) {
                $shift = $this->Sitefunction->getIdWiseData("tbl_shift", "shift_id", $shift);
                $startTime = !empty($shift->start_time) ? $shift->start_time : '00:00:00';
                $endTime = !empty($shift->end_time) ? $shift->end_time : '00:00:00';

                $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id, "asc");
                $ShiftAstartTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
                $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

                $t1 = strtotime($ShiftAstartTime);
                $t2 = strtotime($startEndTime);
                $duration = abs($t1 - $t2);
                $shiftStartDatetime = $fromdate . " " . $startTime;
                $intervalDate = (strtotime($shiftStartDatetime) + $duration);
                $shiftEndDatetime = date("Y-m-d H:i:s", $intervalDate);
                $shiftStartDatetime = $fromdate . " " . $startTime;
            } else {
                $allShift = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);

                $no_of_shfit = !empty($allShift) ? count($allShift) : 1;
                $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id, "asc");
                $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
                $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

                $t1 = strtotime($startTime);
                $t2 = strtotime($startEndTime);
                $diff1 = abs($t1 - $t2);
                $duration = ($diff1 * $no_of_shfit);

                $shiftStartDatetime = $fromdate . " " . $startTime;
                $intervalDate = (strtotime($shiftStartDatetime) + $duration);
                $shiftEndDatetime = date("Y-m-d H:i:s", $intervalDate);
            }

            $array_arg = array('resource_id' => $resource_id, 'tag_id' => $tag_id, "fromdate" => date("Y-m-d", strtotime($fromdate)), "todate" => date("Y-m-d", strtotime($todate)));

            $productionTagList = $this->Sitefunction->fetchData('ank_tags', array('deleted_at' => '0000-00-00 00:00:00', 'resource_id' => $resource_id, 'parameter_datatype' => 1, 'parameter_name' => 'counter'));
            $sql = "SELECT ";
            $production_tag = array();
            $totalArray = array();
            $header_list = array();
            if ($productionTagList) {
                foreach ($productionTagList as $pkey => $ptag) {
                    $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag" . $ptag->tag_id . "' ");
                    if ($rCheck->num_rows() > 0) {
                        $sql .= 'SUM(tag' . $ptag->tag_id . ') as tag' . $ptag->tag_id . ',';
                        $production_tag[] = $ptag->tag_id;
                        $totalArray[$ptag->tag_id] = 0;
                        $tag_data = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ptag->tag_id);
                        $header_list[] = !empty($tag_data) && $tag_data->tag_type != '' ? $tag_data->tag_type : 'tag' . $ptag->tag_id;
                    }
                }
            }
            // $analogTagList = $this->Sitefunction->fetchData('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id,'parameter_name'=>'analog'));

            // if($analogTagList){
            //     foreach ($analogTagList as $akey => $atag) {
            //         $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$atag->tag_id."' ");
            //         if($rCheck->num_rows() > 0) {
            //             $sql .= 'round(AVG(tag'.$atag->tag_id.'),2) as tag'.$atag->tag_id.',';
            //             $production_tag[] = $atag->tag_id;
            //             $totalArray[$atag->tag_id] = 0;
            //             $tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$atag->tag_id);
            //             $header_list[] = !empty($tag_data) && $tag_data->tag_type != '' ? $tag_data->tag_type : 'tag'.$atag->tag_id;
            //         }
            //     }
            // }

            $and_condi = "";
            if (!empty($shiftStartDatetime) && !empty($shiftEndDatetime)) {
                $and_condi .= " AND (timestamp(created_at) >= '" . $shiftStartDatetime . "' AND timestamp(created_at) <= '" . $shiftEndDatetime . "')";
            } else {
                $and_condi .= " AND (DATE(created_at) = '" . $fromdate . "') ";
            }

            $sql .= ' created_at as shift_time,DATE(created_at) AS created_at ,HOUR(created_at) AS created_hour, ' . $tag_id . ' as tag_data, COUNT(' . $tag_id . ') as data_count FROM ' . $tablename . ' WHERE ' . $tag_id . ' IS NOT NULL ' . $and_condi . ' GROUP BY DATE(created_at), HOUR(created_at) order by id desc';
            // echo  $sql;exit();
            $this->data['result'] = $this->db->query($sql)->result();
        }
        $this->data['fromdate'] = $fromdate;
        $this->data['tag_id'] = $tag_id;
        $this->data['header_list'] = $header_list;
        $this->data['selectedTag'] = $production_tag;
        $this->data['totalArray'] = $totalArray;
        $this->data['resource_id'] = $resource_id;
        $this->data['tagid'] = substr($tag_id, 3);
        $this->data['company_id'] = $this->company_id;
        $this->data['disp_total'] = $disp_total;
        $this->data['disp_counter'] = $disp_counter;
        $this->data['resource'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        $this->load->view('computer_vision/iot_report/hourly_production/production_report_filter', $this->data);
    }
    public function booleanMultiResourceReport()
    {
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $data['machine_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);
        $this->load->view('computer_vision/boolean_multi_resource_report', $data);
    }

    public function booleanMultiResourceReportFilter()
    {
        $resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $shift = $this->input->get("shift");
        // $disp_total = $this->input->get("disp_total");
        $this->data['resource_list'] = $resource_id;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->data['shift'] = $shift;
        $this->data['company_id'] = $this->company_id;
        // $this->data['disp_total'] = $disp_total;
        $this->load->view('computer_vision/boolean_multi_resource_report_filter', $this->data);
    }

    public function BooleanTagReportFilteredData()
    {
        $draw = $_REQUEST['draw'];
        $row = $_REQUEST['start'];
        $rowperpage = $_REQUEST['length']; // Rows display per page
        $columnIndex = $_REQUEST['order'][0]['column']; // Column index
        $columnName = $_REQUEST['columns'][$columnIndex]['data']; // Column name
        $columnSortOrder = $_REQUEST['order'][0]['dir']; // asc or desc

        $resource_id = $this->input->post('resource_id');
        $tag_id = $this->input->post('tag_id');

        $array_arg = array('resource_id' => $resource_id, 'tag_id' => $tag_id, 'limit' => $rowperpage, 'start' => $row);
        $raw_data = $this->ComputerVisionModel->resourceBooleanDashboardTableData($array_arg);
        $total_data = $this->ComputerVisionModel->resourceBooleanDashboardTableData(array('resource_id' => $resource_id, 'tag_id' => $tag_id));

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => count($total_data),
            "iTotalDisplayRecords" => count($total_data),
            "aaData" => $raw_data
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    public function onChangeReport()
    {
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $data['machine_list'] = $this->ModuleModel->getOnChangeActiveLocation($this->module_id);
        // echo "<pre>";print_r($data['machine_list']);exit();
        $data['tags_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $data['machine_list'][0]->location_id, 'tag_id,tag_type', array("deleted_at" => "0000-00-00 00:00:00"));
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list", "resource_id", $data['machine_list'][0]->location_id, "*", array("table_type" => "onchange"), "table_id", "asc");
        $this->load->view('computer_vision/on_change_report/onchange_report', $data);
    }
    public function onChangeReportFilter()
    {
        $resource_id = $this->input->get('resource_id');
        $selTag = $this->input->get("tag_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $quarter_table = $this->input->get("quarter_table");
        if (!empty($quarter_table) && $quarter_table != 'current_q') {
            $table_name = $quarter_table;
        } else {
            $table_name = "plc_floattable_" . $resource_id . "_onchange";
        }
        $array_arg = array('table' => $table_name, 'resource_id' => $resource_id, "fromdate" => date("Y-m-d", strtotime($fromdate)), "todate" => date("Y-m-d", strtotime($todate)));

        $data['raw_header'] = $this->ComputerVisionModel->resourceTableColumns($resource_id);
        $data['raw_data'] = $this->ComputerVisionModel->resourceRawTableDataNew($array_arg);
        // echo $this->db->last_query();exit();
        $data['selTag'] = $selTag;
        $this->load->view('computer_vision/on_change_report/onchange_report_filter', $data);
    }
    public function RawDataReportFilteredData()
    {
        $draw = $_REQUEST['draw'];
        $row = $_REQUEST['start'];
        $rowperpage = $_REQUEST['length']; // Rows display per page
        $columnIndex = $_REQUEST['order'][0]['column']; // Column index
        $columnName = $_REQUEST['columns'][$columnIndex]['data']; // Column name
        $columnSortOrder = $_REQUEST['order'][0]['dir']; // asc or desc

        $resource_id = $this->input->post('resource_id');
        //$selTag = $this->input->post("tag_id");

        $array_arg = array('resource_id' => $resource_id, 'limit' => $rowperpage, 'start' => $row);
        $raw_header = $this->ComputerVisionModel->resourceTableColumns($resource_id);
        $raw_data = $this->ComputerVisionModel->resourceRawTableData($array_arg);
        $total_data = $this->ComputerVisionModel->resourceRawTableDataCount(array('resource_id' => $resource_id));

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $total_data,
            "iTotalDisplayRecords" => $total_data,
            "aaData" => $raw_data
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function lineSpeedTable()
    {
        $location_id = $this->input->get('resource_id');
        if ($location_id > 0) {
            $table_name = "plc_floattable_" . $location_id . "_dashboard";
            $data['location'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $location_id);
            $limittag = $this->IOTModel->getLimitTagData($table_name);
            if (!empty($limittag) && $limittag != false) {
                $tagid = substr($limittag, 3);
                $tagData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $tagid);
                $data['limitTag'] = !empty($tagData) && $tagData->tag_type != '' ? $tagData->tag_type : '';
            }
        }
        $data['location_id'] = $location_id;
        $resourceTags = $this->ComputerVisionModel->chkLinespeedTagAssigned(array('resource_id' => $location_id));

        if (!empty($resourceTags)) {
            $data['tag_id'] = $resourceTags[0]->tag_id;
            $data['linespeed_limit'] = $resourceTags[0]->linespeed_limit;
        } else {
            $resourceTags = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id' => $location_id, 'parameter' => 'analog'));
            $data['tag_id'] = $resourceTags[0]->tag_id;
            $data['linespeed_limit'] = 0;
        }
        $this->load->view('computer_vision/iotLineSpeed', $data);
    }

    public function lineSpeedFilterData()
    {
        $location_id = $this->input->get('resource_id');
        $month = $this->input->get('month');
        $year = $this->input->get('year');
        $data['location_id'] = $location_id;
        $resourceTags = $this->ComputerVisionModel->chkLinespeedTagAssigned(array('resource_id' => $location_id));

        if ($month == date('m')) {
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-01');
            $last_day_of_the_month = date('d');
        } else {
            $a_date = $year . "-" . $month . "-01";
            $last_day_of_the_month = date('t', strtotime($a_date));
            $start_date = date('Y-m-t', strtotime($a_date));
            $end_date = $a_date;
        }
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['last_day_of_the_month'] = $last_day_of_the_month;
        if (!empty($resourceTags)) {
            $data['tag_id'] = $resourceTags[0]->tag_id;
            $data['linespeed_limit'] = $resourceTags[0]->linespeed_limit;
        } else {
            $resourceTags = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id' => $location_id, 'parameter' => 'analog'));
            $data['tag_id'] = $resourceTags[0]->tag_id;
            $data['linespeed_limit'] = 0;
        }

        $this->load->view('computer_vision/iotLineSpeedFilter', $data);
    }

    public function chkLinespeedTagAssigned()
    {
        $tag_id = $this->input->get("tag_id");
        $resource_id = $this->input->get("resource_id");
        $tag_type = $this->input->get("tag_type");

        $res = $this->ComputerVisionModel->chkLinespeedTagAssigned(array('resource_id' => $resource_id, 'tag_id' => $tag_id));
        // 'tag_type'=>$tag_type

        if ($res) {
            echo json_encode(true);
        } else {
            echo json_encode(false);
        }
    }

    public function getResourceTagList()
    {
        $resource_id = $this->input->get("resource_id");
        $report_type = $this->input->get("report_type");
        $array_arg = array("resource_id" => $resource_id, "deleted_at" => "0000-00-00 00:00:00");
        if ($report_type) {
            $array_arg['parameter_name'] = $report_type;
        }
        $tags_list = $this->Sitefunction->fetchData("ank_tags", $array_arg);
        echo json_encode($tags_list);
    }
    public function getBooleanTagVirtualOn()
    {
        $resource_id = $this->input->get("resource_id");
        $tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $resource_id, 'tag_id,tag_type', array("parameter_name" => "boolean", "deleted_at" => "0000-00-00 00:00:00", "virtual_production_status" => "1"));
        echo json_encode($tags_list);
    }
    public function getResourceTagListNew()
    {
        $resource_id = $this->input->get("resource_id");
        $report_type = $this->input->get("report_type");
        $quarter_type = $this->input->get("quarter_type");
        $array_arg = array("resource_id" => $resource_id, "deleted_at" => "0000-00-00 00:00:00");
        if ($report_type) {
            $array_arg['parameter_name'] = $report_type;
        }
        $data_type = array();
        if (!empty($quarter_type)) {
            $data_type['table_type'] = $quarter_type;
        }
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list", "resource_id", $resource_id, "*", $data_type);
        $data['tags_list'] = $this->Sitefunction->fetchData("ank_tags", $array_arg);

        echo json_encode($data);
    }
    public function getResourceActiveTagList()
    {
        $resource_id = $this->input->get("resource_id");
        $report_type = $this->input->get("report_type");

        $array_arg = array("resource_id" => $resource_id, "deleted_at" => "0000-00-00 00:00:00");
        if ($report_type) {
            $array_arg['parameter_name'] = $report_type;
        }
        $tags_list = $this->Sitefunction->fetchData("ank_tags", $array_arg);
        $table_name = "plc_floattable_" . $resource_id . "_boolean_dashboard";
        $headerList = $this->IOTModel->fieldList($table_name);
        if (!empty($tags_list)) {
            foreach ($tags_list as $key => $value) {
                if(is_array($headerList) && !in_array('tag'.$value->tag_id,$headerList)){
                    unset($tags_list[$key]);
                }
            }
        }
        echo json_encode($tags_list);
    }

    public function manualHourDataStore()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $location_id = trim((string) $_REQUEST['location_id']);
        if ($location_id === '' || !ctype_digit($location_id)) {
            $this->session->set_flashdata('error', 'Data table does not exist!');
            redirect($url);
        }
        $raw_dashboard_table = 'plc_floattable_' . ((int) $location_id) . '_dashboard';
        if (!$this->db->table_exists($raw_dashboard_table)) {
            $this->session->set_flashdata('error', $raw_dashboard_table . ' Data table does not exist!');
            redirect($url);
        }
        $data = $_REQUEST;
        unset($data['location_id']);

        $linespeedTag = NULL;
        $linespeedLimit = NULL;
        $linespeedData = $this->ComputerVisionModel->chkLinespeedTagAssigned(array('resource_id' => $location_id));
        if (!empty($linespeedData)) {
            $linespeedTag = 'tag' . $linespeedData[0]->tag_id;
            $linespeedLimit = $linespeedData[0]->linespeed_limit;
        }

        $data['limit_tag'] = $linespeedTag;
        $data['limit_value'] = $linespeedLimit;

        $this->db->reset_query();
        $res = $this->db->select('id')
            ->from($raw_dashboard_table)
            ->where('shift_date', $data['shift_date'])
            ->where('shift_hour', $data['shift_hour'])
            ->get();
        //echo "SELECT id FROM ".$raw_dashboard_table." where shift_date = '".$data['shift_date']."' and shift_hour = ".$data['shift_hour']." ";die();

        if ($res->num_rows() > 0) {
            $this->db->where('id', $res->row()->id);
            $this->db->update($raw_dashboard_table, $data);
            $this->session->set_flashdata('success', 'Data for that hour already exists!');
            redirect($url);
        } else {
            $data_insert_id = $this->db->insert($raw_dashboard_table, $data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect($url);
        }
    }

    public function makeCounterTagProductive()
    {
        $resource_id = $this->input->get("resource_id");
        $tag_id = $this->input->get("tag_id");
        $is_productive = $this->input->get("is_productive");
        $array_arg = array("is_productive" => $is_productive);
        // $alreadyExist = $this->Sitefunction->fetchData("ank_tags",array("resource_id"=>$resource_id, "tag_id !="=>$tag_id, "is_productive"=>1,"deleted_at"=>'0000-00-00 00:00:00'));
        // if(count($alreadyExist) > 0) {
        // echo 'exist';
        // } else {
        $data_insert_id = $this->Sitefunction->updateData("ank_tags", "tag_id", $tag_id, $array_arg);
        $raw_boolean_dashboard_table = 'plc_floattable_' . $resource_id . '_boolean_dashboard';
        $raw_countbool_dashboard_table = 'plc_floattable_' . $resource_id . '_countbool';
        $columnname = 'tag' . $tag_id;
        if ($is_productive == '1') {
            if ($this->db->table_exists($raw_boolean_dashboard_table)) {
                $checkProd = $this->db->query("SHOW COLUMNS FROM " . $raw_boolean_dashboard_table . " LIKE '" . $columnname . "' ");
                if ($checkProd->num_rows() == 0) {
                    $this->db->query("ALTER TABLE $raw_boolean_dashboard_table ADD COLUMN `" . $columnname . "` VARCHAR(100) NULL DEFAULT NULL AFTER `actual_production`");
                }
            }

            // if($this->db->table_exists($raw_countbool_dashboard_table)){
            //     $checkcolexis = $this->db->query("SHOW COLUMNS FROM ".$raw_countbool_dashboard_table." LIKE '".$columnname."' ");
            //     if($checkcolexis->num_rows() == 0) {
            //         $this->db->query("ALTER TABLE $raw_countbool_dashboard_table ADD COLUMN `".$columnname."` VARCHAR(100) NULL DEFAULT NULL AFTER `created_at`");
            //     }
            // }
        } else {
            if ($this->db->table_exists($raw_boolean_dashboard_table)) {
                $checkProd = $this->db->query("SHOW COLUMNS FROM " . $raw_boolean_dashboard_table . " LIKE '" . $columnname . "' ");
                if ($checkProd->num_rows()) {
                    $this->db->query("ALTER TABLE $raw_boolean_dashboard_table DROP COLUMN " . $columnname);
                }
            }
            // if($this->db->table_exists($raw_countbool_dashboard_table)){
            //     $checkCount = $this->db->query("SHOW COLUMNS FROM ".$raw_countbool_dashboard_table." LIKE '".$columnname."' ");
            //     if($checkCount->num_rows()) {
            //         $this->db->query("ALTER TABLE $raw_countbool_dashboard_table DROP COLUMN ".$columnname);
            //     }
            // }
        }
        echo 'success';
        // }
    }
    public function updateTagFlowStatus()
    {
        $resource_id = $this->input->get("resource_id");
        $tag_id = $this->input->get("tag_id");
        $flow_status = $this->input->get("flow_status");
        $array_arg = array("is_disable_flow" => $flow_status);
        $this->Sitefunction->updateData("ank_tags", "tag_id", $tag_id, $array_arg);
        echo "success";
    }
    /* public function updateTagFlowStatus(){
    {
        $resource_id = $this->input->get("resource_id");
        $tag_id = $this->input->get("tag_id");
        $flow_status = $this->input->get("flow_status");
        $array_arg = array("is_disable_flow" => $flow_status);
        $this->Sitefunction->updateData("ank_tags","tag_id",$tag_id,$array_arg);
        // echo 'success';
    }*/
    public function makeAnalogTagProductive()
    {
        // echo "<pre>";print_r($this->input->get());exit;
        $resource_id = $this->input->get("resource_id");
        $tag_id = $this->input->get("tag_id");
        $is_productive = $this->input->get("is_productive");
        $array_arg = array("is_productive" => $is_productive);
        $boolean_table = "plc_floattable_" . $resource_id . "_boolean_dashboard";
        $select = "tag" . $tag_id;
        $columnsList = $this->IOTModel->fieldList($boolean_table);
        if(!empty($columnsList)){
            if(is_array($columnsList) && in_array($select,$columnsList)){
                if($is_productive == '0'){
                    $sql_drop = "ALTER TABLE ".$boolean_table." DROP COLUMN ".$select.";";
                    $this->db->query($sql_drop);
                }
            } else {
                $sql = "ALTER TABLE " . $boolean_table . " ADD COLUMN " . $select . " DOUBLE(16,2) NOT NULL DEFAULT 0.00 AFTER tag;";
                $this->db->query($sql);
            }
            $data_insert_id = $this->Sitefunction->updateData("ank_tags", "tag_id", $tag_id, $array_arg);
            echo 'success';
        } else {
            echo 'exist';
        }



        // $alreadyExist = $this->Sitefunction->fetchData("ank_tags",array("resource_id"=>$resource_id, "tag_id !="=>$tag_id, "is_productive"=>1,"deleted_at"=>'0000-00-00 00:00:00'));
        // if(count($alreadyExist) > 0) {
        //     echo 'exist';
        // } else {
        //     $data_insert_id = $this->Sitefunction->updateData("ank_tags","tag_id",$tag_id,$array_arg);
        //     echo 'success';
        // }
    }

    public function triggerAlarmNotification()
    {
        if (!empty($_GET)) {
            $tag_id = $this->input->get("tag_id");
            $id = $this->input->get("id");
            $alarm_id = $this->input->get("alarm_id");
            $colname = 'tag' . $tag_id;

            $get_table = $this->db->query("SELECT * FROM `view_plc_cron_techfiles` where analog_id = " . $id . "")->row();
            //    echo "<pre>";print_r($get_table);exit();
            if (!empty($get_table)) {
                $table_name = 'plc_floattable_' . $get_table->resource_id;

                if($this->db->field_exists($colname, $table_name)){
                    $resultData = $this->Sitefunction->getTablePlc($colname, 'id', 'desc', $table_name);
                    if ($resultData) {
                        //echo "<pre>";print_r($resultData);exit();

                        $response  = '<table border="0" width="100%">';
                        $response .=    '<thead>';
                        $response .=    '<tr>';
                        $response .=    '<th title="Field #2">';
                        $response .=    'Value';
                        $response .=    '</th>';
                        // $response .= '<th title="Field #2">';
                        // $response .= 'Parameter Name';
                        // $response .= '</th>';
                        $response .=    '<th title="Field #2">';
                        $response .=    'Created at';
                        $response .=    '</th>';
                        $response .=    '</tr>';
                        $response .=    '</thead>';
                        $response .=    '<tbody>';

                        foreach ($resultData as $result) {
                            $response .= '<tr>';
                            $response .= '<td>' . $result->tag_data . '</td>';
                            //$response .= '<td>'.$result->tag_id.'</td>';
                            $response .= '<td>' . $result->created_at . '</td>';
                            $response .= '</tr>';
                        }

                        $response .= '</tbody>';
                        $response .= '</table>';


                        if ($get_table->alarm_users) {
                            $userArr = explode(',', $get_table->alarm_users);
                            $UserID = array();
                            foreach ($userArr as $uKey => $uValue) {
                                $userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id' => $uValue));

                                $email = ($userData) ? $userData->email : '';
                                $created_at = $resultData[0]->created_at;
                                $tag_data = $resultData[0]->tag_data;
                                //$date->parameter_id;

                                $cc = 'er.chandrama@gmail.com';
                                $subject = $get_table->alarm_name . ' On ' . $get_table->location_name;
                                $messageNotification  = $get_table->message . ' On ' . $get_table->location_name . ', ' . $tag_data . ' at ' . $created_at;
                                $message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
                                Alarm Name : " . $get_table->alarm_name . " <br>
                                Parameter Name : " . $get_table->tag_type . " <br>
                                Message : " . $messageNotification . " <br>
                                <br>
                                Thanks ! <br>";

                                // @Nilesh@17042025##-email content showing bug resolved.
                                $arg = (object)array(
                                    "email"=>$email,
                                    "subject"=>$subject,
                                    "message"=>$message,
                                    "cc"=> null
                                );
                                $res = $this->EmailModel->sendMailNew($arg);
                                // end
                                
                                // $this->EmailModel->sendEmailNew($email, null, $subject, $message);
                                $res = 1;
                                if ($res) {
                                    $alarm_id = $get_table->alarm_id;
                                    $module_id = $get_table->module_id;
                                    $whereArray = array('module_id' => $get_table->module_id, 'user_id' => $uValue, 'message' => $messageNotification, 'subject' => $subject);
                                    $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
                                    $UserID[] = $uValue;
                                }
                            }
                            $user_imp = implode(',', $UserID);
                            $insertData = array("user_id" => $user_imp, "title" => $subject, "description" => $messageNotification, "alarm_id" => $alarm_id, "module_id" => $module_id, "tag_value" => $tag_data, "notification_type" => "manual");
                            $insertData['created_at'] = CURRENT_DATETIME;
                            $data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification", $insertData);

                            echo $response;
                        }
                    } else {
                        echo "No record found for trigger";
                    }
                }else{
                    echo 'Tag ID('. $colname . ') has been deleted from the raw table('.$table_name.')';
                }
            }
        }
    }
    public function upTimeReport()
    {
        $fromdate = $this->input->get('fromdate');
        $resource_id = $this->input->get('resource_id');
        $shift_id = $this->input->get('shift_id');
        $rid = $this->input->get("rid");
        if (!empty($rid)) {
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label", "id", $rid);
            $data['rid'] = $rid;
        }
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);

        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);
        $data['fromdate'] = $fromdate;
        $data['resource_id'] = $resource_id;
        $data['shift_id'] = $shift_id;
        $this->load->view('computer_vision/time_report/up_time_report', $data);
    }
    public function upTimeReportFilter()
    {
        $data = array();
        $location_id = $this->input->get('resource_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $shift_id = $this->input->get('shift_id');
        $rid = $this->input->get('rid');
        $data['rid'] = $rid;
        if (!empty($fromdate) && !empty($todate)) {
            $fromdate = date("Y-m-d", strtotime($fromdate));
            $todate = date("Y-m-d", strtotime($todate));
        } else {
            $fromdate = date("Y-m-d");
            $todate = date("Y-m-d", strtotime('-7 days'));
        }
        $startTime = "";
        $endTime = "";
        if (!empty($shift_id)) {
            $shift = $this->Sitefunction->getIdWiseData("tbl_shift", "shift_id", $shift_id);
            $startTime = !empty($shift->start_time) ? $shift->start_time : '00:00:00';
            $endTime = !empty($shift->end_time) ? $shift->end_time : '00:00:00';

            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id, "asc");
            $ShiftAstartTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

            $t1 = strtotime($ShiftAstartTime);
            $t2 = strtotime($startEndTime);
            $duration = abs($t1 - $t2);
            $shiftStartDatetime = $fromdate . " " . $startTime;
            $intervalDate = (strtotime($shiftStartDatetime) + $duration);
            $shiftEndDatetime = date("Y-m-d H:i:s", $intervalDate);
            $shiftStartDatetime = $fromdate . " " . $startTime;
        } else {
            $allShift = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);

            $no_of_shfit = !empty($allShift) ? count($allShift) : 1;
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id, "asc");
            $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

            $t1 = strtotime($startTime);
            $t2 = strtotime($startEndTime);
            $diff1 = abs($t1 - $t2);
            $duration = ($diff1 * $no_of_shfit);

            $shiftStartDatetime = $fromdate . " " . $startTime;
            $intervalDate = (strtotime($shiftStartDatetime) + $duration);
            $shiftEndDatetime = date("Y-m-d H:i:s", $intervalDate);
        }

        if (!empty($location_id)) {
            $data['shot_data'] = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "*", array("parameter_datatype" => 1, "parameter_name" => "counter", "deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
            $data['shot_tag'] = !empty($data['shot_data']) ? 'tag' . $data['shot_data']->tag_id : '';
            $data['location_id'] = $location_id;
            $data['fromdate'] = $fromdate;
            $data['shift_id'] = $shift_id;
            $data['shot_list'] = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning", "location_id", $location_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));

            // echo "<pre>";print_r($data);
            $data['location'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $location_id);
            $table_name = "plc_floattable_" . $location_id . "_boolean_dashboard";
            $array_arg = array("table_name" => $table_name, "fromdate" => $shiftStartDatetime, "todate" => $shiftEndDatetime, "tag_data" => "1");
            $data['result'] = $this->IOTModel->getUptimeData($array_arg);
            // echo $this->db->last_query();exit();
        }
        $this->load->view('computer_vision/time_report/up_time_report_filter', $data);
    }
    public function updateCavitiesData()
    {
        $modal_id = $this->input->get('modal_id');
        $data_id = $this->input->get('data_id');
        $shot_id = $this->input->get('shot_id');
        if (!empty($modal_id) && !empty($data_id)) {
            if (!empty($shot_id) && $shot_id > 0) {
                $dataArray = array("model_id" => $modal_id, "data_id" => $data_id, "updated_at" => CURRENT_DATETIME);
                $this->Sitefunction->updateData("tbl_shots_cavities", "id", $shot_id, $dataArray);
            } else {
                $dataArray = array("model_id" => $modal_id, "data_id" => $data_id, "updated_at" => CURRENT_DATETIME);
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_shots_cavities", $dataArray);
            }
            $this->session->set_flashdata('success', 'Active Cavities updated!');
        }
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }
    public function downTimeReport()
    {
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $resource_id = $this->input->get('resource_id');
        $shift_id = $this->input->get('shift_id');
        $rid = $this->input->get("rid");
        if (!empty($rid)) {
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label", "id", $rid);
        }
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        // echo $this->db->last_query();exit();
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $data['rid'] = $rid;
        $data['resource_id'] = $resource_id;
        $data['shift_id'] = $shift_id;
        // echo "<pre>";print_r($data);exit();
        $this->load->view('computer_vision/time_report/down_time_report', $data);
    }
    public function downTimeReportFilter()
    {
        $data = array();
        $location_id = $this->input->get('resource_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $rid = $this->input->get('rid');
        $shift_id = $this->input->get('shift_id');
        if (!empty($fromdate) && !empty($todate)) {
            $fromdate = date("Y-m-d", strtotime($fromdate));
            $todate = date("Y-m-d", strtotime($todate));
        } else {
            $fromdate = date("Y-m-d");
            $todate = date("Y-m-d", strtotime('-7 days'));
        }

        $table_name = "plc_floattable_" . $location_id . "_boolean_dashboard";

        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift", "company_id", $this->company_id, "SUM(total_hours) as total_hours", array(), "", "", "", "row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id, "desc");
        $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';
        // echo "<pre>";print_r($shiftEnd);exit();
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id, "asc");
        $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
        $date_arr = array();
        $allShift = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);
        $no_of_shfit = !empty($allShift) ? count($allShift) : 1;
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id, "asc");
        $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

        $t1 = strtotime($startTime);
        $t2 = strtotime($startEndTime);
        $diff1 = abs($t1 - $t2);
        $duration = ($diff1 * $no_of_shfit);
        $startTimes = strtotime($fromdate);
        $endTime = strtotime($todate);
        $j = 0;
        $dataList = array();
        for ($i = $startTimes; $i <= $endTime; $i = $i + 86400) {
            $static_date = date('Y-m-d', $i);
            $selected_day = date('l', strtotime($static_date));
            if (in_array($selected_day, $working_days)) {
                $shift_start = $static_date . ' ' . $startTime;
                // $new_time = date("Y-m-d H:i:s", strtotime('+5 hours'))
                $shift_end_datetime = date("Y-m-d H:i:s", strtotime('+' . $shift_hours . ' hours', strtotime($shift_start)));
                $last_date = date("Y-m-d", strtotime($shift_end_datetime));

                $shift_end_date = $last_date . ' ' . $end_time_shift;
                // $intervalDate = (strtotime($shift_start) + $duration);
                // $shift_end = date("Y-m-d H:i:s",$intervalDate);
                // $date_arr[$j]->start_time = $shift_start;
                // $date_arr[$j]->end_time = $shift_end_date;


                $array_arg = array("table_name" => $table_name, "fromdate" => $shift_start, "todate" => $shift_end_date, "tag_data" => "0");
                $last_data = $this->IOTModel->getUptimeData_new($array_arg);
                if (!empty($last_data) && $last_data != false) {
                    $dataList = array_merge($dataList, $last_data);
                }
                $j++;
            }
        }
        $data['result'] = $dataList;
        // echo "<pre>";print_r($data['result']);exit();
        // exit;


        // $shiftStartDatetime = $fromdate." ".$startTime;
        // $intervalDate = (strtotime($shiftStartDatetime) + $duration);
        // $shiftEndDatetime = date("Y-m-d H:i:s",$intervalDate);


        // $startTime = "";
        // $endTime = "";
        // if(!empty($shift_id)){
        //     $shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
        //     $startTime = !empty($shift->start_time) ? $shift->start_time : '00:00:00';
        //     $endTime = !empty($shift->end_time) ? $shift->end_time : '00:00:00';

        //     $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        //     $ShiftAstartTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        //     $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

        //     $t1 = strtotime($ShiftAstartTime);
        //     $t2 = strtotime($startEndTime);
        //     $duration = abs($t1 - $t2);
        //     $shiftStartDatetime = $fromdate." ".$startTime;
        //     $intervalDate = (strtotime($shiftStartDatetime) + $duration);
        //     $shiftEndDatetime = date("Y-m-d H:i:s",$intervalDate);
        //     $shiftStartDatetime = $fromdate." ".$startTime;
        // }else{
        //     $allShift = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        //     $no_of_shfit = !empty($allShift) ? count($allShift) : 1; 
        //     $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        //     $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        //     $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

        //     $t1 = strtotime($startTime);
        //     $t2 = strtotime($startEndTime);
        //     $diff1 = abs($t1 - $t2);
        //     $duration = ($diff1 * $no_of_shfit);

        //     $shiftStartDatetime = $fromdate." ".$startTime;
        //     $intervalDate = (strtotime($shiftStartDatetime) + $duration);
        //     $shiftEndDatetime = date("Y-m-d H:i:s",$intervalDate);
        // }
        if (!empty($location_id)) {
            $data['location'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $location_id);
            $table_name = "plc_floattable_" . $location_id . "_boolean_dashboard";
            $array_arg = array("table_name" => $table_name, "fromdate" => $fromdate, "todate" => $todate, "tag_data" => "0", "date_arr" => $date_arr);
            // echo "<pre>";print_r($array_arg);exit();
            // $data['result'] = $this->IOTModel->getUptimeData_new($array_arg);
            // echo $this->db->last_query();exit();
        }
        $data['rid'] = $rid;
        // echo "<pre>";print_r($data);exit();
        $this->load->view('computer_vision/time_report/down_time_report_filter', $data);
    }

    public function addLimitView()
    {
        $tag_id = $this->input->get("tag_id");
        $resource_id = $this->input->get("resource_id");
        $parameter_name = $this->input->get("parameter_name");
        if (!$tag_id) {
            return "";
        }
        //$tag_limitControl = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$value->tag_id);
        $data['parameter_name'] = $parameter_name;
        $data['resource_id'] = $resource_id;
        $data['tag_id'] = $tag_id;
        //$data['tag_limitControl'] = $tag_limitControl;
        $data['resourceSensorTags'] = $this->Sitefunction->fetchData("ank_tags", array("resource_id" => $resource_id, "tag_classification" => "Sensor", "parameter_name" => "analog", "deleted_at" => '0000-00-00 00:00:00'));

        $this->load->view("computer_vision/addLimitView", $data);
    }
    
    public function addBooleanLimitView()
    {
        $tag_id = $this->input->get("tag_id");
        $resource_id = $this->input->get("resource_id");
        $parameter_name = $this->input->get("parameter_name");
        if (!$tag_id) {
            return "";
        }
        $data['parameter_name'] = $parameter_name;
        $data['resource_id'] = $resource_id;
        $data['tag_id'] = $tag_id;

        $this->load->view("computer_vision/addBooleanLimitView", $data);
    }
    
    public function possibleValueBooleanView()
    {
        $tag_id = $this->input->get("tag_id");
        $resource_id = $this->input->get("resource_id");
        $parameter_name = $this->input->get("parameter_name");
        if (!$resource_id) {
            return "";
        }
        $data['parameter_name'] = $parameter_name;
        $data['resource_id'] = $resource_id;
        $data['tag_id'] = $tag_id;
        $this->load->view("computer_vision/possibleValueBooleanView", $data);
    }

    public function dropdownTypeView()
    {
        $tag_id = $this->input->get("tag_id");
        $resource_id = $this->input->get("resource_id");
        $parameter_name = $this->input->get("parameter_name");
        if (!$resource_id) {
            return "";
        }
        $data['parameter_name'] = $parameter_name;
        $data['resource_id'] = $resource_id;
        $data['tag_id'] = $tag_id;
        $this->load->view("computer_vision/dropdownTypeView", $data);
    }

    // @Nilesh@21072025##tag upload csv
    public function tagCSV()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $data['location_list'] = $this->ThingsConnectReportModel->location_list($this->company_id);
        $data['active_twin'] = 'machine';
        $data['submenu_active'] = 'tag_upload';

        // echo "<pre>";print_r($data);exit;
        $this->load->view('computer_vision/tag_csv', $data);
        // $this->load->view('settings/infra/infraSettings/location/location_csv', $data);
    }

    //@Nilesh@21072025 ## tags csv store 
    public function tagCSVStore(){
        $this->UrlAccessModel->canAcessDigitalTwin(); 
        $resource_id = $this->input->post("resource_id");

        $table_name_countbool = "plc_floattable_" . $resource_id . "_countbool";
        $tableOnchange = "plc_floattable_" . $resource_id . "_onchange";

        $table_name = $this->db->get_where('locations', array('location_id' => $resource_id))->row();
        if ($table_name->plc_table_name != '') {
            $tbl_name = $table_name->plc_table_name;
        } else {
            $this->session->set_flashdata('error_csv', 'Resource Raw table Not found!');
            redirect($url, 'refresh');
        }

        $url = $_SERVER['HTTP_REFERER'];
        if ($_FILES['tag_csv_file']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($url);
            die();
        }

        $ext = pathinfo($_FILES['tag_csv_file']['name'], PATHINFO_EXTENSION);
        if ($ext != 'csv') {
            $this->session->set_flashdata('error_csv', 'Please upload file in CSV format.');
            redirect($url);
            die();
        }

        $file = $_FILES['tag_csv_file']['tmp_name'];
        $handle = fopen($file, "r");
        $w = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if ($w > 0) {

                $tag_type= isset($data[0]) && trim($data[0]) !== '' ? addslashes($data[0]) : "";
                $parameter_name = isset($data[1]) && trim($data[1]) !== '' ? addslashes($data[1]) : "";
                $data_type = isset($data[2]) && trim($data[2]) !== '' ? addslashes($data[2]) : "";
                $d_length = isset($data[3]) && trim($data[3]) !== '' ? addslashes($data[3]) : "";
                $virtual_production_status = isset($data[4]) && trim($data[4]) !== '' ? addslashes($data[4]) : 0;
                $plc_address = isset($data[5]) && trim($data[5]) !== '' ? addslashes($data[5]) : "";
                $ip_address = isset($data[6]) && trim($data[6]) !== '' ? addslashes($data[6]) : "";
                $tag_classification = isset($data[7]) && trim($data[7]) !== '' ? addslashes($data[7]) : "Sensor";
                $parameter_datatype = isset($data[8]) && trim($data[8]) !== '' ? addslashes($data[8]) : null;

                if($virtual_production_status == 1){
                    $check_already_status = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,"*",array("virtual_production_status"=>1,"deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                    if(!empty($check_already_status) && $check_already_status->virtual_production_status == 1){
                        $virtual_production_status = 1;
                    }
                }
                if ($tag_type && $parameter_name) {
                    if ($data_type == 'float') {
                        $d_length = !empty($d_length) ? $d_length : 4;
                        $size = 'FLOAT(10,' . $d_length . ')';
                    } else if ($data_type == 'int') {
                        $d_length = !empty($d_length) ? $d_length : '11';
                        if ($d_length <= 3) {
                            $size = "TINYINT(" . $d_length . ")";
                        } else {
                            $size = 'INT(' . $d_length . ')';
                        }
                    }else if($data_type == 'tinyint'){
                        $size = "TINYINT(" . 3 . ")";
                    }else if ($data_type == "varchar") {
                        $d_length = !empty($d_length) ? $d_length : '255';
                        $size = 'VARCHAR(' . $d_length . ')';
                    } else if ($data_type == "text") {
                        $size = 'TEXT';
                    } else if ($data_type == "long_text") {
                        $size = 'LONGTEXT';
                    } else if ($data_type == "date") {
                        $size = 'DATE';
                    } else if ($data_type == "time") {
                        $size = 'TIME';
                    } else if ($data_type == "date_time") {
                        $size = 'DATETIME';
                    } else {
                        $d_length = !empty($d_length) ? $d_length : '255';
                        $size = 'VARCHAR(' . $d_length . ')';
                    }

                    $insertData = array(
                        "resource_id" => $resource_id,
                        "company_id" => $this->company_id,
                        "user_id" => $this->user_id,
                        "tag_type" => $tag_type,
                        "parameter_name" => $parameter_name,
                        "parameter_datatype" => $parameter_name == 'counter' ? $parameter_datatype : null,
                        "data_type" => $data_type,
                        "data_length" => $data_type == 'tinyint' ? 3 : $d_length,
                        "virtual_production_status" => $parameter_name == 'boolean' ?  $virtual_production_status : 0,
                        // "cycle_time_status" => $cycle_time_status,
                        "tag_classification" => $tag_classification,
                        // "field_type" => $field_type,
                        "plc_address" => $plc_address,
                        // "measurement_unit" => $measurement_unit,
                        "ip_address" => $ip_address ?? '',
                        "updated_at" => CURRENT_DATETIME
                    );
                    

                    $count = $this->db->get_where('ank_tags', array('resource_id' => $resource_id, 'company_id' => $this->company_id, 'tag_type' => $tag_type, 'deleted_at' => '0000-00-00 00:00:00'))->num_rows();

                    if ($count > 0) {
                        $this->session->set_flashdata('error_csv', 'Parameter Name is already mapped with register address.');
                        redirect($url, 'refresh');
                    } else {
                            $insertData['created_at'] = CURRENT_DATETIME;
                            $data_insert_id = $this->Sitefunction->insertData("ank_tags", $insertData);
                            if ($data_insert_id != '') {
                                if ($tag_classification != 'Manual') {
                                    $this->db->query("ALTER TABLE $tbl_name ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                    if ($this->db->table_exists($tableOnchange)) {
                                        $this->db->query("ALTER TABLE $tableOnchange ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                    }
                                }

                                if ($parameter_name != 'TBD') {
                                    if ($this->db->table_exists($tbl_name . "_dashboard")) {
                                        $dashboardTable = $tbl_name . '_dashboard';
                                        if ($this->db->table_exists($dashboardTable)) {
                                            $this->db->query("ALTER TABLE $dashboardTable ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `Target`");
                                        }
                                    }
                                }

                                if ($parameter_name == 'counter') {
                                    if ($this->db->table_exists($table_name_countbool)) {
                                        $this->db->query("ALTER TABLE $table_name_countbool ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                    }                             
                                }

                                if ($parameter_name == 'analog') {
                                    $column1 = 'tag' . $data_insert_id . '_min ' . $size;
                                    $column2 = 'tag' . $data_insert_id . '_max ' . $size;
                                    $column3 = 'tag' . $data_insert_id . '_avg ' . $size;
                                    $column4 = 'tag' . $data_insert_id . '_lastVal ' . $size;
                                    $column5 = 'tag' . $data_insert_id . '_dev ' . $size;
                                    if ($this->db->table_exists($dashboardTable)) {
                                        if ($tagClassification == 'Manual') {
                                            $this->db->query("ALTER TABLE $dashboardTable ADD COLUMN " . $column3 . " NULL DEFAULT NULL AFTER `Target`");
                                        } else {
                                            $this->db->query("ALTER TABLE $dashboardTable ADD COLUMN " . $column1 . " NULL DEFAULT NULL AFTER `Target`, ADD COLUMN " . $column2 . " NULL DEFAULT NULL AFTER tag" . $data_insert_id . "_min, ADD COLUMN " . $column3 . " NULL DEFAULT NULL AFTER tag" . $data_insert_id . "_max, ADD COLUMN " . $column4 . " NULL DEFAULT NULL AFTER tag" . $data_insert_id . "_avg, ADD COLUMN " . $column5 . " NULL DEFAULT NULL AFTER tag" . $data_insert_id . "_lastVal");
                                        }
                                        $this->db->query("ALTER TABLE $dashboardTable DROP COLUMN tag" . $data_insert_id);
                                    }
                                    if ($this->db->table_exists($table_name_countbool)) {

                                        $this->db->query("ALTER TABLE $table_name_countbool ADD COLUMN tag" . $data_insert_id . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                                    }
                                }

                                //Boolean
                                if ($parameter_name == 'boolean') {
                                    $db_name = $this->db->database;
                                    if ($this->db->table_exists($tbl_name . "_boolean_dashboard")) //28/09/2023
                                    {
                                        $checkBooleanTable = $this->db->query("SELECT COUNT(*) as count FROM information_schema.tables  WHERE table_schema = '" . $db_name . "'  AND table_name = '" . $tbl_name . "_boolean_dashboard';");
                                        if ($checkBooleanTable->row()->count == 0) {
                                            $booleanDashboardTable = $tbl_name . '_boolean_dashboard';
                                            $this->db->query("CREATE TABLE $booleanDashboardTable ( `id` INT NOT NULL AUTO_INCREMENT, `tag_data` varchar(100) DEFAULT NULL,`tag` varchar(20) DEFAULT NULL,`count` INT DEFAULT NULL,`start_at` DATETIME NULL DEFAULT NULL,`end_at` DATETIME NULL DEFAULT NULL,`time_span` varchar(20) DEFAULT NULL, `actual_production` varchar(100) DEFAULT NULL, PRIMARY KEY (id))");
                                        }
                                    }
                                    if ($this->db->table_exists($tableOnchange)) {
                                        $OCCheck = $this->db->query("SHOW COLUMNS FROM " . $tableOnchange . " LIKE 'tag" . $data_insert_id . "' ");
                                        if ($OCCheck->num_rows() > 0) {
                                        } else {
                                            if ($this->db->table_exists($tableOnchange)) {
                                                $this->db->query("ALTER TABLE $tableOnchange ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                            }
                                        }
                                    }
                                    if ($this->db->table_exists($table_name_countbool)) {
                                        $this->db->query("ALTER TABLE $table_name_countbool ADD COLUMN tag" . $data_insert_id . " " . $size . " NULL DEFAULT NULL AFTER `created_at`");
                                    }
                                }
                            }
                            $this->session->set_flashdata('success_csv', 'Inserted Successfully.');
                    }
                        // redirect($url);
                   
                }
            } else {
                // Validate CSV header
                $header_csv = addslashes($data[0]);
                if (!in_array($header_csv, array('parameter_name', 'data_length', 'plc_address'))) {
                    break;
                }
            }
            $w++;
        }

        fclose($handle);
        if (!isset($data_insert_id)) {
            // $this->session->set_flashdata('error_csv', 'No resources were inserted/updated..');
        }
        redirect('admin/resource/tag/add');
    }

    #@Nilesh@11/11/2025#sorting parameter order list 
    public function sortParameter($location_id){
        $this->data['location_id'] = $location_id;

        $this->data['resource_data'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $location_id);

        $this->data['section_data'] = $this->db->select('tag_id,resource_id,tag_type,order_sequence')
            ->from('ank_tags')
            ->where('resource_id',$location_id)
            ->where('deleted_at','0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN tag_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();
        $this->data['active_twin'] = 'machine';
        $this->load->view('computer_vision/parameter_sort',$this->data);
    }
    #@Nilesh@11/11/2025#store order sequence in database 
    public function changeTagsOrderSequence(){
        $section = array_filter(is_array($_POST['section']) ? $_POST['section'] : []);
        $s = 1;
        foreach ($section as $k => $v) {
            $v['sort'] = !$v['sort'] ? $v['section'] : $v['sort'];
            $sql = $this->db->query(
                "UPDATE ank_tags SET order_sequence = ? WHERE tag_id = ?",
                array((int) $v['sort'], (int) $v['section'])
            );
        }
    }
    // end
    
}
