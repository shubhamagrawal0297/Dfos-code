<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Writer\Csv;



class DigitalTwinNewMachineController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->load->model('LocationModel');
        $this->load->model('DigitalTwinModel');
        $this->load->model('ImageUpload');
        $this->load->model('DepartmentModel');
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1'); 
    }

    public function digitalTwinMachines()
    {

        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $data['active_twin'] = 'machine';
        $data['user_role'] = $this->user_role;
        $data['user_id'] = $this->user_id;
        $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id)); 
        $data['dylabels'] = $this->Sitefunction->getDynamicLables();


        $this->load->view("digital_twin_new/machines/digital_twin_machines", $data);
    }
    public function machinesFilter()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value
        $module = $postData['module'] ?? '';    //search module

        $arg_total = array("company_id" => $this->company_id, "site_id" => $this->site_id, "user_role" => $this->user_role, "user_id" => $this->user_id, "is_total" => 1,"module" => $module);
        $totalRecords = $this->LocationModel->machinesListDigitalTwinNew($arg_total);

        $arg = array("company_id" => $this->company_id, "user_id" => $this->user_id, "site_id" => $this->site_id, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "user_role" => $this->user_role,"module" => $module);  //@preamshankar@13062024 - To add user_id in arg
        // echo '<pre>';print_r($arg);exit;
        $records = $this->LocationModel->machinesListDigitalTwinNew($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->LocationModel->machinesListDigitalTwinNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }

    public function machineMapView()
    {
        $machine_id = $this->input->get("machine_id");
        if (!$machine_id) {
            return "";
        }
        $machine_data = $this->Sitefunction->fetchData("locations", array("location_id" => $machine_id), 'location_id,location_name')[0] ?? "";
        $assigned_data = $this->LocationModel->getMachineAssignedModules($machine_id);
        // @maulik@02092024 - show module list that are assigned admin purpose if user role is 7: IT Admin
        if ($this->user_role == 7) {
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
            $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
            $arg = array("company_id" => $this->company_id, 'user_modules' => $user_admin_modules);

            $module_list = $this->ModuleModel->module_list($arg);
            // $data['module_list'] = $module_list;    
        } else {
            $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        }
        // end@maulik
        $department_list = $this->DepartmentModel->getAllDepartmentList($this->company_id);
        //echo $this->db->last_query();
        $data['module_list'] = $module_list;
        $data['department_list'] = $department_list;
        $data['modules_assigned'] = $assigned_data->module_assigned;
        $data['machine_data'] = $machine_data;
        $data['machine_id'] = $machine_id;
        $data['assigned_data'] = $assigned_data;

        $this->load->view("digital_twin_new/machines/machine_map_new", $data);
    }
    public function machineOperatorMapView()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $machine_id = $this->input->get("machine_id");
        if (!$machine_id) {
            return "";
        }
        $machine_data = $this->Sitefunction->fetchData("locations", array("location_id" => $machine_id))[0] ?? "";
        $users = $this->SitefunctionIot->get_data_by_id("users", "company_id", $this->company_id, "*", array("user_role" => "3", "deleted_at" => "0000-00-00 00:00:00"));
        // echo "<pre>";print_r($machine_data);exit();
        // operator_assigned
        // $assigned_data = $this->LocationModel->getMachineAssignedModules($machine_id);
        // $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));

        $data['users_list'] = $users;
        // $data['modules_assigned'] = $assigned_data->module_assigned;
        $data['machine_data'] = $machine_data;
        $data['machine_id'] = $machine_id;
        $this->load->view("digital_twin_new/machines/machine_operator_map", $data);
    }
    // to view tag in  machine in digital twin #vipin@23mar2023
    public function tagView()
    {
        $machine_id = $this->input->get("machine_id");
        // echo $machine_id;exit();
        //check if machine is blank
        if (!$machine_id) {
            return "";
        }
        //get all tags created by a company
        // $data['machine_tags'] = $this->Sitefunction->fetchData("machine_tags",array("company_id"=>$this->company_id));
        $data['machine_tags'] = $this->Sitefunction->fetchData("machine_tags", array("machine_id" => $machine_id));
        //get mapped tag with machine
        $data['machine_tag_mappings'] = $this->Sitefunction->fetchData("machine_tag_mappings", array("machine_id" => $machine_id));
        $data['machine_id'] = $machine_id;
        $this->load->view("digital_twin_new/machines/machine_tag_map", $data);
    }
    // map tag to machine #vipin@23mar2023
    public function updateTag()
    {
        //get post data
        $machine_id = $this->input->post("machine_id");
        $tag_assigned = strtolower(trim($this->input->post("tag_assigned")));
        //check if all values are post
        if (!empty($tag_assigned) && !empty($machine_id)) {
            //check if tag is already stored
            $machine_tag = $this->Sitefunction->fetchData("machine_tags", array("company_id" => $this->company_id, "name" => $tag_assigned))[0] ?? '';
            if (!empty($machine_tag)) {
                $tag_id = $machine_tag->id;
            } else {
                // insert new tag
                $insert['company_id'] = $this->company_id;
                $insert['name'] = $tag_assigned;
                $insert['created_at'] = CURRENT_DATETIME;
                $this->db->insert('machine_tags', $insert);
                $tag_id = $this->db->insert_id();
            }
            //check if machine is already mapped
            $machine_tag_mappings = $this->Sitefunction->fetchData("machine_tag_mappings", array("machine_id" => $machine_id))[0] ?? '';
            $insert = array();
            if (!empty($machine_tag_mappings)) {
                //if already mapped then update
                $updated = $this->db->update('machine_tag_mappings', array('machine_tag_id' => $tag_id), array("machine_id" => $machine_id));
            } else {
                //insert new mapping
                $insert['machine_tag_id'] = $tag_id;
                $insert['machine_id'] = $machine_id;
                $insert['created_at'] = CURRENT_DATETIME;
                $this->db->insert('machine_tag_mappings', $insert);
            }
        }
        // echo true;
        $this->session->set_flashdata('success', 'Tag map succesfully.');
        // redirect('admin/digital/twin?machine=2','refresh');
    }
    public function updateOperator()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $machine_id = $this->input->post("machine_id");
        $operator_assigned = $this->input->post("operator_assigned");
        //remove condition to check empty operator assigned #vipin@08june2023
        if (!empty($machine_id)) {
            $insert_data['operator_assigned'] = !empty($operator_assigned) ? implode(",", $operator_assigned) : null;
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $this->db->update("locations", $insert_data, array('location_id' => $machine_id));
        }
        $this->session->set_flashdata('success', 'Machine map succesfully.');
        redirect('admin/digital-twin-new/machines', 'refresh');
    }

    public function machineMetadataView()
    {
        $machine_id = $this->input->get("machine_id");
        if (!$machine_id) {
            return "";
        }
        $machine_data = $this->Sitefunction->fetchData("locations", array("location_id" => $machine_id), 'location_id,location_name')[0] ?? "";
        $data['machine_data'] = $machine_data;
        $data['machine_id'] = $machine_id;
        $this->load->view("digital_twin_new/machines/machine_metadata_view", $data);
    }
    public function dashboardSettingView()
    {
        $machine_id = $this->input->get("machine_id");
        if (!$machine_id) {
            return "";
        }
        $machine_data = $this->Sitefunction->fetchData("locations", array("location_id" => $machine_id), 'location_id,location_name')[0] ?? "";
        $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift_dashboard_setting", "resource_id", $machine_id);
        $data['machine_data'] = $machine_data;
        $data['machine_id'] = $machine_id;
        $data['shift_data'] = $shift_data;
        $this->load->view("digital_twin_new/machines/machine_dashboard_setting_view", $data);
    }
    public function machineAddView()
    {
        $machine_id = $this->input->get('machine_id');
        $data['machine_id'] = $machine_id;
        // @maulik@02092024 - only show modules that are assigned for admin purpose for IT admin role
        if ($this->user_role == 7) {
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
            $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
            $arg = array("company_id" => $this->company_id, 'user_modules' => $user_admin_modules);

            $module_list = $this->ModuleModel->module_list($arg);
            $data['module_list'] = $module_list;
        } else {
            $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        }
        // end@maulik
        if ($machine_id) {
            $machine_data = $this->Sitefunction->fetchData("locations", array("location_id" => $machine_id))[0] ?? "";
            $data['machine_data'] = $machine_data;
        }
        $this->load->view("digital_twin_new/machines/machine_add_new", $data);
    }

    public function machineInsert()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        // echo "<pre>";print_r($this->input->post());exit;
        $machine_name = trim($this->input->post("machine_name"));
        $machine_id = $this->input->post("machine_id");
        $machine_modules = $this->input->post("machine_modules");
        $resource_qrcode = $this->input->post("resource_qrcode");
        $planning_required_status = $this->input->post("planning_required_status");

        $resource_address = $this->input->post("resource_address");
        if (!$machine_name) {
            echo json_encode(array("message" => "Please complete all fields", "status" => 0));
            die();
        }

        $check_condi = array("deleted_at" => "0000-00-00 00:00:00", "company_id" => $this->company_id, "location_name" => $machine_name);
        if ($machine_id):
            $check_condi['location_id !='] = $machine_id;
        endif;
        $location_already = $this->Sitefunction->fetchData("locations", $check_condi, "location_name,location_id")[0] ?? "";

        if ($location_already):
            echo json_encode(array("message" => "Name already exits.", "status" => 0));
            die();
        endif;

        $insert_data = array(
            "location_name" => $machine_name,
            "user_id" => $this->user_id,
            "company_id" => $this->company_id,
            "resource_address" => $resource_address,
            "location_status" => 1,
            "planning_required_status" => $planning_required_status ?? 0,
        );

        if ($machine_id) {
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("locations", "location_id", $machine_id, $insert_data);
            //@maulik@mixpanel-11/11/2024
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Resource Updated',
                array(
                    // "Module ID" => $this->module_id,
                    "Company ID" => $this->company_id,
                    'Resource Id' => $machine_id,
                    'Resource Name' => $machine_name,
                )
            );
        } else {

            $insert_data['created_at'] = CURRENT_DATETIME;
            $machine_id = $this->Sitefunction->insertData("locations", $insert_data);

            /* Machine map code */
            $machine_modules = array_filter(is_array($machine_modules)?$machine_modules:[]);
            foreach ($machine_modules as $key => $value) {
                $insert_data = array(
                    "user_id" => $this->user_id,
                    "location_id" => $machine_id,
                    "module_id" => $value,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("machine_maps", $insert_data);
            }
            /* end machine map */
        }

        if (!$resource_qrcode) {
            $resource_qrcode = $this->generateResourceQRCode($machine_id);
            $array_up = array("resource_qrcode" => $resource_qrcode);
            $this->Sitefunction->updateData("locations", "location_id", $machine_id, $array_up);
        }

        echo json_encode(array("status" => 1));
        die();
    }

    function generateResourceQRCode($location_id)
    {
        /* QR Code*/
        $imagedir = QR_CODE_PATH . "resources/";
        if (!file_exists($imagedir)) {
            mkdir($imagedir, 0777, true);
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

    /* Area Digital twin */
    public function digitalTwinAreas()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $data['active_twin'] = 'area';
        $data['user_role'] = $this->user_role;
        $data['dylabels'] = $this->Sitefunction->getDynamicLables();
        $this->load->view("digital_twin_new/areas/digital_twin_areas", $data);
    }

    /* Line Digital twin 
     *  Created By: Vipin    
     *  Created At: 01july2023
     */
    public function digitalTwinLines()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $data['active_twin'] = 'line';
        $data['user_role'] = $this->user_role;
        $this->load->view("digital_twin_new/lines/digital_twin_lines", $data);
    }
    public function lineOperatorMapView()
    {
        $line_id = $this->input->get("line_id");
        if (!$line_id) {
            return "";
        }
        $line_data = $this->SitefunctionIot->get_data_by_id("lines", "line_id", $line_id)[0] ?? "";
        $users = $this->SitefunctionIot->get_data_by_id("users", "company_id", $this->company_id, "*", array("user_role" => "3", "deleted_at" => "0000-00-00 00:00:00"));
        $data['users_list'] = $users;
        $data['line_data'] = $line_data;
        $data['line_id'] = $line_id;
        $this->load->view("digital_twin_new/lines/line_operator_map", $data);
    }
    public function updateLineOperator()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $line_id = $this->input->post("line_id");
        $operator_assigned = $this->input->post("operator_assigned");
        //remove condition to check empty operator assigned #vipin@08june2023
        if (!empty($line_id)) {
            $insert_data['operator_assigned'] = !empty($operator_assigned) ? implode(",", $operator_assigned) : null;
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $this->db->update("lines", $insert_data, array('line_id' => $line_id));
        }
        $this->session->set_flashdata('success', 'Line Operator map succesfully.');
        redirect('admin/digital-twin-new/lines', 'refresh');
    }
    public function areasFilter()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $this->load->model('DepartmentModel');

        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("company_id" => $this->company_id, "site_id" => $this->site_id, "user_role" => $this->user_role, "is_total" => 1);
        $totalRecords = $this->DepartmentModel->areasListDigitalTwinNew($arg_total);

        $arg = array("company_id" => $this->company_id, "site_id" => $this->site_id, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "user_role" => $this->user_role);
        $records = $this->DepartmentModel->areasListDigitalTwinNew($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->DepartmentModel->areasListDigitalTwinNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    /* Delete lines in digital twin 
     *  Created By: Vipin    
     *  Created At: 02july2023
     */
    public function lineDelete($id)
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        if (!$id) {
            redirect_back('admin/digital-twin-new/lines');
        }
        $deleteUp = array("deleted_at" => CURRENT_DATETIME);
        $this->Sitefunction->updateData("lines", "line_id", $id, $deleteUp);
        #ActivityLog-start
        $logData = [
            "action" => "delete",
            "table_name" => "lines",
            "table_id" => $id,
            "log_type" => 'line_delete',
            "additional_data" => "line_id = $id",
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        //@maulik@mixpanel-11/11/2024
        $lineData = $this->Sitefunction->fetchData("lines", array("line_id" => $id), "line_name")[0] ?? "";

        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Line deleted',
            array(
                // "Module ID" => $this->module_id,
                "Company ID" => $this->company_id,
                'Line Id' => $id,
                'Line Name' => $lineData->line_name
            )
        );

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect_back('admin/digital-twin-new/lines');
    }
    /* Get list of lines in digital twin 
     *  Created By: Vipin    
     *  Created At: 02july2023
     */
    public function LinesFilter()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $this->load->model('LineModel');

        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("company_id" => $this->company_id, "site_id" => $this->site_id, "user_role" => $this->user_role, "is_total" => 1);
        $totalRecords = $this->LineModel->linesListDigitalTwinNew($arg_total);

        $arg = array("company_id" => $this->company_id, "site_id" => $this->site_id, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "user_role" => $this->user_role);
        $records = $this->LineModel->linesListDigitalTwinNew($arg);

        // echo "<pre>";print_r($records);exit();

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->LineModel->linesListDigitalTwinNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }

    /*Map line with resource in digital twin 
     *  Created By: Vipin    
     *  Created At: 02july2023
     */
    public function lineMapView()
    {
        $line_id = $this->input->get("line_id");
        $area_id = $this->input->get("area_id");
        if (!$line_id || !$area_id) {
            return "";
        }

        $array_arg = array("line_id" => $line_id);
        $data['line_resources'] = $this->DigitalTwinModel->digitaltwinLineResources($array_arg);
        $array_arg = array("company_id" => $this->company_id, "area_id" => $area_id);
        $resource_list = $this->DigitalTwinModel->digitaltwinResourcesNotAssignedLine($array_arg);
        // echo $this->db->last_query();exit();
        $data['resource_list'] = $resource_list;
        $data['line_id'] = $line_id;
        $data['line_data'] = $this->Sitefunction->fetchData("lines", array("line_id" => $line_id))[0] ?? "";
        $this->load->view("digital_twin_new/lines/line_map", $data);
    }
    public function areaMapView()
    {
        $area_id = $this->input->get("area_id");
        if (!$area_id) {
            return "";
        }

        $array_arg = array("department_id" => $area_id);
        $data['area_resources'] = $this->DigitalTwinModel->digitaltwinAreaResources($array_arg);
        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        $data['module_list'] = $module_list;
        $array_arg = array("company_id" => $this->company_id);
        $resource_list = $this->DigitalTwinModel->digitaltwinResourcesNotAssigned($array_arg);
        $data['resource_list'] = $resource_list;
        $data['area_id'] = $area_id;
        $data['area_data'] = $this->Sitefunction->fetchData("departments", array("department_id" => $area_id))[0] ?? "";
        $this->load->view("digital_twin_new/areas/area_map_new", $data);
    }
    public function approverMapView()
    {
        $area_id = $this->input->get("area_id");
        if (!$area_id) {
            return "";
        }

        $data['area_id'] = $area_id;

        $q_area = $this->db->query("SELECT user_id,(SELECT GROUP_CONCAT(firstname,' ',lastname) FROM users WHERE user_id = user_areas.user_id) as name FROM user_areas WHERE area_id = '" . $area_id . "' AND user_id IN (SELECT user_id FROM users WHERE user_type = 'Approver')");
        $data['user_areas'] = $q_area->num_rows() > 0 ? $q_area->result() : array();

        $approver_1 = $this->Sitefunction->fetchData("user_areas", array("area_id" => $area_id, "approval_sequence" => 1), "user_id")[0] ?? "";
        $data['approver_1'] = $approver_1->user_id ?? "";

        $approver_2 = $this->Sitefunction->fetchData("user_areas", array("area_id" => $area_id, "approval_sequence" => 2), "user_id")[0] ?? "";
        $data['approver_2'] = $approver_2->user_id ?? "";

        $approver_3 = $this->Sitefunction->fetchData("user_areas", array("area_id" => $area_id, "approval_sequence" => 3), "user_id")[0] ?? "";
        $data['approver_3'] = $approver_3->user_id ?? "";

        $this->load->view("digital_twin_new/areas/area_approver_map_new", $data);
    }
    public function areaDelete($id)
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        if (!$id) {
            redirect_back('admin/digital-twin-new/areas');
        }
        $deleteUp = array("deleted_at" => CURRENT_DATETIME);
        $this->Sitefunction->updateData("departments", "department_id", $id, $deleteUp);

        #ActivityLog-start
        $logData = [
            "action" => "delete",
            "table_name" => "departments",
            "table_id" => $id,
            "log_type" => 'department_delete',
            "additional_data" => "department_id = $id",
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        //@maulik@mixpanel-11/11/2024
        $areaData = $this->Sitefunction->fetchData("departments", array("department_id" => $id), "department_name")[0] ?? "";

        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Area deleted',
            array(
                // "Module ID" => $this->module_id,
                "Company ID" => $this->company_id,
                'Department Id' => $id,
                'Department Name' => $areaData->department_name
            )
        );

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect_back('admin/digital-twin-new/areas');
    }
    public function tableActivationSetting()
    {
        $machine_id = $this->input->get("machine_id");
        if (!$machine_id) {
            return "";
        }
        $machine_data = $this->Sitefunction->fetchData("locations", array("location_id" => $machine_id), 'location_id,location_name')[0] ?? "";
        $data['machine_data'] = $machine_data;
        $data['machine_id'] = $machine_id;
        $this->load->view("digital_twin_new/machines/machine_tbl_activation_setting_view", $data);
    }
    public function tableActivationConfig()
    {
        $machine_id = $this->input->get("machine_id");
        $table_type = $this->input->get("table_type");
        $status = $this->input->get("status");
        $tablename = "";
        if ($table_type == "row") {
            $tablename = "plc_floattable_" . $machine_id;
        } else if ($table_type == "dashboard") {
            $tablename = "plc_floattable_" . $machine_id . "_dashboard";
        } else if ($table_type == "boolean_dashboard") {
            $tablename = "plc_floattable_" . $machine_id . "_boolean_dashboard";
        } else if ($table_type == "countbool") {
            $tablename = "plc_floattable_" . $machine_id . "_countbool";
        }
        if ($tablename != "") {
            if ($status == "InActive") {
                $this->db->query("DROP TABLE " . $tablename);
            } else {
                if (!$this->db->table_exists($tablename)) {
                    if ($table_type == "dashboard") {
                        $this->dashboardTable($tablename);
                    } else {
                        $this->createTable($tablename);
                    }
                }
            }
        }
    }
    public function createTable($table_name)
    {
        // $result = $this->db->query("CREATE TABLE $table_name ( `id` int(11) NOT NULL AUTO_INCREMENT, `created_at` timestamp  NOT NULL DEFAULT current_timestamp(),PRIMARY KEY (id))");

        // @Nilesh@04022025##-partition added
        // Get the current date
        // $currentDate = CURRENT_DATETIME;
        $currentDate = date('Y-m-01');


        // Start building the SQL statement
        $sql = "CREATE TABLE `".$table_name."` (
            `id` INT NOT NULL AUTO_INCREMENT,
            `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id`, `created_at`) USING BTREE
        ) PARTITION BY RANGE COLUMNS(created_at) (";

        // Generate partitions for the next 12 months
        for ($i = 1; $i <= 12; $i++) {
            $nextMonth = date("Y-m-01", strtotime("+".$i." month", strtotime($currentDate)));
            $lastMonth = date("Y-m-01", strtotime("+".($i - 1)." month", strtotime($currentDate)));

            $partitionName = "p" . date('Ym',strtotime($lastMonth));
            $nextMonthStart = $nextMonth." 00:00:00";
            $sql .= "PARTITION $partitionName VALUES LESS THAN ('$nextMonthStart'), ";

        }

        // Add a final partition for MAXVALUE (future-proofing)
        $sql .= "PARTITION pMax VALUES LESS THAN (MAXVALUE) );";
        $result = $this->db->query($sql);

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
    public function exportRowTable()
    {

        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $location_id = $this->input->get("location_id");
        if (!$location_id) {
            return "";
        }
        $tablename = "plc_floattable_" . $location_id;
        if (!$this->db->table_exists($tablename)) {
            return false;
        }

        $columns = $this->db->list_fields($tablename);

        // echo "<pre>";print_r($columns);exit();


        $tagList = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $location_id, "CONCAT('tag',tag_id) AS tag_id,tag_type", array("deleted_at" => "0000-00-00 00:00:00"), "CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN tag_id ELSE order_sequence END", "ASC");

        $object = new Spreadsheet();
        $object->setActiveSheetIndex(0);
        $columnIndex = 1;
        foreach ($tagList as $field) {
            if (in_array($field->tag_id, $columns)) {
                $columnLetter = Coordinate::stringFromColumnIndex($columnIndex); // Convert numeric index to column letter
                $object->getActiveSheet()->setCellValue($columnLetter . '1', $field->tag_type);
                $object->getActiveSheet()->setCellValue($columnLetter . '2', $field->tag_id);
                $columnIndex++;
            }
        }

        $object_writer = IOFactory::createWriter($object, 'Xls');
        ob_start();
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $tablename . '.xls"');
        $object_writer->save('php://output');
        $xlsData = ob_get_contents();
        ob_end_clean();
        $response = array(
            'op' => 'ok',
            'name' => $tablename . '.xls',
            'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData)
        );
        die(json_encode($response));
        return true;
    }
    public function exportTagRef()
    {
        $location_id = $this->input->get("location_id");
        if (!$location_id) {
            return "";
        }

        $tagList = $this->SitefunctionIot->get_data_by_id(
            "ank_tags",
            "resource_id",
            $location_id,
            "*",
            ["deleted_at" => "0000-00-00 00:00:00"],
            "CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN tag_id ELSE order_sequence END",
            "ASC"
        );

        $object = new Spreadsheet();
        $object->setActiveSheetIndex(0);

        // Set header row
        $object->getActiveSheet()->setCellValue('A1', 'Tag Id');
        $object->getActiveSheet()->setCellValue('B1', 'Tag Name');

        $rowIndex = 2; // Start writing data from the second row

        foreach ($tagList as $row) {
            $object->getActiveSheet()->setCellValue('A' . $rowIndex, 'tag' . $row->tag_id);
            $object->getActiveSheet()->setCellValue('B' . $rowIndex, $row->tag_type);
            $rowIndex++;
        }

        $object_writer = IOFactory::createWriter($object, 'Xls'); // Use 'Xls' for compatibility
        ob_start();
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="export_tag_reference.xls"');
        $object_writer->save('php://output');
        $xlsData = ob_get_contents();
        ob_end_clean();

        $response = [
            'op' => 'ok',
            'name' => 'export_tag_reference.xls',
            'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData)
        ];

        die(json_encode($response));
        return true;
    }
    public function uploadMachineData()
    {
       // error_reporting(E_ALL);
       // ini_set('display_errors', 1);
        $data = json_decode($this->input->post("data"));
        $resource_id = $data->resource_id ?? 0;
        if (!$resource_id) {
            return false;
        }
        $tablename = "plc_floattable_" . $resource_id;
        if (!$this->db->table_exists($tablename)) {
            $response = array(
                'status' => 'error',
                'message' => 'Table ' . $tablename . ' does not exist!'
            );
            echo json_encode($response);
            exit;
        }
        if (!isset($_FILES["machine_data_file"]["name"])) {
            $response = array(
                'status' => 'error',
                'message' => 'Please select excel file.'
            );
            echo json_encode($response);
            exit;
        }
        $path = $_FILES["machine_data_file"]["tmp_name"];

        $object = IOFactory::load($path);
        $column = 0;
        $column_array = array();
        $data_array = array();
        $start_date = CURRENT_DATETIME;
        foreach ($object->getWorksheetIterator() as $worksheet) {
            if ($column == 0) {
                foreach ($worksheet->getRowIterator() as $row) {
                    $cellIterator = $row->getCellIterator();
                    foreach ($cellIterator as $cell) {
                        $tag_id = $cell->getCalculatedValue();
                        $tagname = substr($tag_id, 0, 3);
                        if ($tag_id != '' && $tagname == 'tag') {

                            $checkCol = $this->db->query("SHOW COLUMNS FROM `$tablename` LIKE '$tag_id'");
                            if ($checkCol->num_rows() > 0) {
                                $column_array[] = $tag_id;
                            }
                        }
                    }
                }
                $column++;
                // echo "<pre>";print_r($column_array);exit();
            }
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            // if($column > 0){
            for ($row = 3; $row <= $highestRow; $row++) {
                if (!empty($column_array) && count($column_array) > 0) {
                    $count = 1;
                    $data_object = new stdClass();
                    $upload_status = false;
                    foreach ($column_array as $col_key => $col_id) {
                        $columnLetter = Coordinate::stringFromColumnIndex($count); // Convert numeric index to column letter
                      
                        if (Date::isDateTime($worksheet->getCell($columnLetter . $row))) {
                            $tag_data = trim($worksheet->getCell($columnLetter . $row)->getFormattedValue()) ?? '';
                        } else {
                            $tag_data = trim($worksheet->getCell($columnLetter . $row)->getValue()) ?? '';
                        }
                        if ($tag_data != '') {
                            $upload_status = true;
                        }
                        $data_object->$col_id = $tag_data;
                        $count++;
                    }
                    if ($upload_status == true) {
                        $data_object->created_at = CURRENT_DATETIME;
                        $data_array[] = $data_object;
                    }
                }
            }
            // }

        }
        if (!empty($data_array) && count($data_array) > 0) {
            $end_date = CURRENT_DATETIME;

            $this->db->insert_batch($tablename, $data_array);

            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "log_csv/";
            $upload_csv = $this->ImageUpload->file_upload($upload_path, 'machine_data_file');

            $log_data = array(
                "location_id" => $resource_id,
                "start_datetime" => $start_date,
                "end_datetime" => CURRENT_DATETIME,
                "upload_path" => $upload_csv,
                "log_status" => 0,
                "created_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->insertData("tbl_iot_excel_log", $log_data);
        }
        //@maulik@16102024 ##Batch Compatibility Excel
        $this->load->model("v3/BotModel");
        $btnlocationID = 16;
        // @nilesh@01072025## module base conditon added - "module_id" => $this->module_id
        $findBot = $this->Sitefunction->fetchData("modules_url", ["company_id" => $this->company_id, "button_url_type" => '3', "module_id" => $this->module_id, "is_button_location" => $btnlocationID])[0] ?? false;
        if ($findBot):
            $argb = array("param_id" => $resource_id, "audit_date" => CURRENT_DATETIME, "id" => $findBot->modules_url_id);
            $this->BotModel->dynamicButtonBotApi($argb);
        endif;
        //End
        $response = array(
            'status' => 'success',
            'message' => 'data inserted Successfully.'
        );
        echo json_encode($response);
        exit();
    }
    public function locatioBatchnCompatibilityChange()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $status = $this->input->post("status");
        $location_id = $this->input->post("location_id");
        if ($location_id != '') {
            $status = $status == 'Enable' ? '1' : '0';
            $data_up = array(
                "batch_compatible" => $status,
            );
            $status_id = $this->Sitefunction->updateData("locations", "location_id", $location_id, $data_up);

            #Add By Ankit
            if ($status_id != '' && $status == 1) {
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
        }
    }

    public function exportVariable()
    {
        // Enable error reporting for debugging
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        // Get location_id from input
        $location_id = $this->input->get("location_id");
        if (!$location_id) {
            return json_encode(['op' => 'error', 'message' => 'Location ID is missing']);
        }

        // Fetch tag data from the database
        $tagdata = $this->SitefunctionIot->get_data_by_id(
            "ank_tags",
            "resource_id",
            $location_id,
            "*",
            array("deleted_at" => "0000-00-00 00:00:00")
        );



        // If no data found, return error response
        if (empty($tagdata) || $tagdata == false) {
            echo json_encode(['op' => 'error', 'message' => 'No data found for the specified location ID']);
            die;
        }



        // Initialize PhpSpreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Define table headers
        $table_columns = ["Plc Address", "Measurement Unit"];
        $column_letter = 'A';
        foreach ($table_columns as $header) {
            $sheet->setCellValue($column_letter . '1', $header);
            $column_letter++;
        }

        // Populate data rows
        $row_index = 2; // Start from the second row (after headers)
        foreach ($tagdata as $value) {
            if (empty($value->plc_address)) {
                continue;
            }

            $plc_data = explode(" ", $value->plc_address, 2);
            $first_part = $plc_data[0] ?? '';
            $last_part = $plc_data[1] ?? '';
            $last_val = !empty($last_part) ? $last_part . ';tag' . $value->tag_id : '';

            $sheet->setCellValue('A' . $row_index, $first_part);
            $sheet->setCellValue('B' . $row_index, $last_val);

            $row_index++;
        }

        // Create CSV writer
        $writer = new Csv($spreadsheet);
        $writer->setUseBOM(true); // Include BOM for proper encoding

        // Capture the CSV output as a string
        ob_start();
        $writer->save('php://output');
        $csvData = ob_get_contents();
        ob_end_clean();

        // Encode CSV data in base64
        $response = array(
            'op' => 'ok',
            'name' => 'variable_export_' . $location_id . '.csv',
            'file' => 'data:text/csv;base64,' . base64_encode($csvData)
        );

        // Return response as JSON for AJAX
        echo json_encode($response);
        return true;
    }


    // batch setting 
    public function batchSetting()
    {
        $machine_id = $this->input->get("machine_id");
        if ($machine_id) {
            $data['machine_data'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $machine_id);
            $data['batch_machine_data'] = $this->Sitefunction->getIdWiseData("locations", "batch_id", $machine_id);
            // echo $this->db->last_query();
            // echo "<pre>";print_r($data['batch_machine_data']);exit();

            $data['machine_list'] = $this->SitefunctionIot->get_data_by_id("locations", "company_id", $this->company_id, "*", array("deleted_at" => "0000-00-00 00:00:00", "compatibility_status" => "1"));
        }
        $data['machine_id'] = $machine_id;
        $this->load->view("digital_twin_new/machines/machine_batch_setting", $data);
        // $this->load->view("digital_twin_new/machines/machine_batch_setting",$this->data);
    }
    /*@Nilesh 29/6/2023*/
    // resource settings 
    public function resourceSetting()
    {
        $machine_id = $this->input->get("machine_id");
        if ($machine_id) {
            $data['machine_data'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $machine_id);
            $data['users_list'] = $this->SitefunctionIot->get_data_by_id("users", "company_id", $this->company_id, "*", array("user_role" => "3", "deleted_at" => "0000-00-00 00:00:00"));
            $data['operator_data'] = $this->SitefunctionIot->get_data_by_id("location_user_assign", "location_id", $machine_id, "*", array(), "operator_id", "ASC");
            // $data['machine_list'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","compatibility_status"=>"1"));
        }
        $data['machine_id'] = $machine_id;
        $this->load->view("digital_twin_new/machines/machine_role_setting", $data);
    }
    /*@Nilesh 29/06/2023*/
    /*@update user role for machine operation*/
    public function uploadUserRole()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        // echo "<pre>";print_r($this->input->post());exit();
        $machine_id = $this->input->post("machine_id");
        $operator_id = $this->input->post("operator_id");
        $operator_user_id = $this->input->post("operator_user_id");
        $planning_role = $this->input->post("planning_role");
        $rejection_role = $this->input->post("rejection_role");
        $downtime_role = $this->input->post("downtime_role");
        if (!empty($operator_user_id) && count($operator_user_id) > 0 && !empty($machine_id)) {
            foreach ($operator_user_id as $key => $opid) {
                $updateData = array(
                    "location_id" => $machine_id,
                    "operator_user_id" => $opid,
                    "planning_role" => isset($planning_role[$key]) ? $planning_role[$key] : 0,
                    "rejection_role" => isset($rejection_role[$key]) ? $rejection_role[$key] : 0,
                    "downtime_role" => isset($downtime_role[$key]) ? $downtime_role[$key] : 0,
                    "updated_at" => CURRENT_DATETIME
                );
                if (!empty($operator_id[$key]) && $operator_id[$key] > 0) {
                    $this->SitefunctionIot->updateData("location_user_assign", "operator_id", $operator_id[$key], $updateData);
                    $this->session->set_flashdata('success', 'Updated Successfully.');
                } else {
                    $this->SitefunctionIot->insertData("location_user_assign", $updateData);
                    $this->session->set_flashdata('success', 'Updated Successfully.');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'fields must be required!');
        }
        redirect_back('admin/digital-twin-new/machines', 'refresh');
    }
    public function deleteUserRole()
    {
        $operator_id = $this->input->get("id");
        if ($operator_id > 0) {
            $this->SitefunctionIot->deleteData("location_user_assign", "operator_id", $operator_id);
            #ActivityLog-start @Nilesh@05112026 Digital Twin machine role delete
            $logData = [
                "action" => "delete",
                "table_name" => "location_user_assign",
                "table_id" => $operator_id,
                "log_type" => 'machine_user_role_delete',
                "additional_data" => "Digital Twin machine user role delete, operator_id = " . $operator_id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
    }
    /*End*/
    public function updatedBatchData()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        // echo "<pre>";print_r($this->input->post());
        $machine_id = $this->input->post("machine_id");
        $dashboard_status = $this->input->post("hide_machine_dashboard_status");
        $report_status = $this->input->post("hide_machine_report_status");

        $batch_status = $this->input->post("batch_status");
        $batch_resource_id = $this->input->post("batch_resource_id");

        if ($machine_id > 0) {
            $machine_update = array("dashboard_status" => $dashboard_status ?? 0, "report_status" => $report_status ?? 0);
            $this->Sitefunction->updateData("locations", "location_id", $machine_id, $machine_update);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }
        if ($batch_resource_id > 0) {
            $res = $this->Sitefunction->updateData("locations", "batch_id", $machine_id, array("batch_id" => 0, "batch_status" => 0));
            if ($res) {
                $machine_update = array("batch_id" => $machine_id ?? 0, "batch_status" => $batch_status ?? 0);
                $this->Sitefunction->updateData("locations", "location_id", $batch_resource_id, $machine_update);
                $this->session->set_flashdata('success', 'Updated Successfully.');
            }
        }
        redirect_back('admin/digital-twin-new/machines', 'refresh');
    }
    public function machine_log_list()
    {
        $machine_id = $this->input->get("machine_id");
        if ($machine_id) {
            $this->data['log_list'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_excel_log", "location_id", $machine_id);
        }
        $this->load->view("digital_twin_new/machines/import_log_view", $this->data);
        // echo "<pre>";print_r($this->data);exit();
    }
    /* end */

    // @Nilesh@040425##-upload-iot-sample-data-to-row-table
    public function insertIotSampleData()
    {
        $data = json_decode($this->input->post("data"));
        $resource_id = $data->resource_id ?? 0;
        if (!$resource_id) {
            return false;
        }
        $tablename = "plc_floattable_" . $resource_id;
        if (!$this->db->table_exists($tablename)) {
            $response = array(
                'status' => 'error',
                'message' => 'Table ' . $tablename . ' does not exist!'
            );
            echo json_encode($response);
            exit;
        }
        if (!isset($_FILES["machine_data_file"]["name"])) {
            $response = array(
                'status' => 'error',
                'message' => 'Please select excel file.'
            );
            echo json_encode($response);
            exit;
        }
        $path = $_FILES["machine_data_file"]["tmp_name"];

        $object = IOFactory::load($path);
        $column = 0;
        $column_array = array();
        $data_array = array();
        $start_date = CURRENT_DATETIME;
        foreach ($object->getWorksheetIterator() as $worksheet) {
            if ($column == 0) {
                foreach ($worksheet->getRowIterator() as $row) {
                    $cellIterator = $row->getCellIterator();
                    foreach ($cellIterator as $cell) {
                        $tag_id = $cell->getCalculatedValue();
                        $tagname = substr($tag_id, 0, 3);
                        if ($tag_id != '' && $tagname == 'tag') {

                            $checkCol = $this->db->query("SHOW COLUMNS FROM `$tablename` LIKE '$tag_id'");
                            if ($checkCol->num_rows() > 0) {
                                $column_array[] = $tag_id;
                            }
                        }
                    }
                }
                $column++;
            }
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            for ($row = 3; $row <= $highestRow; $row++) {
                if (!empty($column_array) && count($column_array) > 0) {
                    $count = 1;
                    $data_object = new stdClass();
                    $upload_status = false;
                    foreach ($column_array as $col_key => $col_id) {
                        $columnLetter = Coordinate::stringFromColumnIndex($count); // Convert numeric index to column letter
                      
                        if (Date::isDateTime($worksheet->getCell($columnLetter . $row))) {
                            $tag_data = trim($worksheet->getCell($columnLetter . $row)->getFormattedValue()) ?? '';
                        } else {
                            $tag_data = trim($worksheet->getCell($columnLetter . $row)->getValue()) ?? '';
                        }
                        if ($tag_data != '') {
                            $upload_status = true;
                        }
                        $data_object->$col_id = $tag_data;
                        $count++;
                    }
                    if ($upload_status == true) {
                        $data_object->created_at = CURRENT_DATETIME;
                        $data_array[] = $data_object;
                    }
                }
            }

        }
        if (!empty($data_array) && count($data_array) > 0) {
            $end_date = CURRENT_DATETIME;

            $this->db->insert_batch($tablename, $data_array);

        }
        $response = array(
            'status' => 'success',
            'message' => 'data inserted Successfully.'
        );
        echo json_encode($response);
        exit();
    }
    // end

    // @Nilesh@28102025#machine qrcodes downloads as pdf 
    public function machineQRCodePDF(){
        $machine_ids = $this->input->get("machine_ids");
        $off_set = $this->input->get("offset");
        $limit = $this->input->get("limit");
        $this->data['machine_list'] = $this->LocationModel->get_machine_qr_data($this->company_id,$this->user_role,$this->user_id,$limit,$off_set,$machine_ids);
        $this->load->view("digital_twin_new/machines/machine_qr_code_pdf",$this->data);
    }
    /*end*/
    // end
}
