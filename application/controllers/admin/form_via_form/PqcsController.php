<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

//@mitesh@06032026#PQCSConfirmation

class PqcsController extends CI_Controller
{

    protected $module_name;
    protected $department;
    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialModel');
        $this->load->model('ImageUpload');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->module_name = $this->session->userdata("is_user_logged_in")['module_name'];
        $this->selected_theme = isset($this->session->userdata("is_user_logged_in")['selected_theme']) ? $this->session->userdata("is_user_logged_in")['selected_theme'] : 1;
        $this->department = isset($this->session->userdata("is_user_logged_in")['department']) ? $this->session->userdata("is_user_logged_in")['department'] : "";
        $this->group_id = $this->session->userdata("is_user_logged_in")['group_id'];
    }

    public function generateMasterForms()
    {
        preg_match('/^\d+/', $this->module_name, $matches);
        $vendorCode = isset($matches[0]) ? $matches[0] : "";
        if($vendorCode)
        {
            $assignedUsers = "";
            $workflow_approve_status = 3;#3 = Draft
            $globalTag = "";

            $data = $this->Sitefunction->fetchData("pqcs_vendor_material_validation", array("scp_vendor" => $vendorCode, "deleted_at" => null));
            foreach($data as $checksheet)
            {
                $checkSheetName = "PQCS - $checksheet->scp_vendor - $checksheet->material";
                //Create new checksheet
                $insertWorkFlow = [
                    "company_id" => $this->company_id,
                    "module_id" => $this->module_id,
                    "parent_node_no" => "1",
                    "fvf_main_form_name" => $checkSheetName,
                    "fvf_main_form_status" => "0",
                    "assigned_users" => $assignedUsers,
                    "user_node" => "1_2",
                    "is_sequence_wise_audit" => 0,
                    "is_signature" => 0,
                    "control_number" => "",
                    "fvf_main_type" => 0,
                    "flowdata" => $this->getWorkFlowData(),
                    "workflow_thumb" => '',
                    "is_section_wise_audit" => 0,
                    "is_ncclose_mandatory" => 0,
                    "nc_types" =>1,
                    "is_hira_checksheet" => 0,
                    "linked_main_form" => NULL,
                    "is_secondary" => 0,
                    "created_at" => CURRENT_DATETIME,
                    "parent_form_id" => null,
                    "workflow_approve_status" => $workflow_approve_status, #3 = Draft
                    "is_schedule_audit_form"=> 1,
                    "global_tag_id"=> $globalTag //@mitesh@12022026#Global_Tag_Static_Value
                ];

                $fvfMainFormId = $this->Sitefunction->insertData("form_via_form_main_forms", $insertWorkFlow);
                if($fvfMainFormId)
                {
                    /** Insert into form_via_form_node_connector */
                    $nodeArray = [
                        [
                            'fvf_main_form_id'=>$fvfMainFormId,
                            'left_node_type'=>'main_form',
                            'left_node_id'=>$fvfMainFormId,
                            'node1'=>'1',
                            'node2'=>'2',
                            'nodeName'=>'users',
                            'created_at'=>CURRENT_DATETIME,
                        ],
                        [
                            'fvf_main_form_id'=>$fvfMainFormId,
                            'left_node_type'=>'main_form',
                            'left_node_id'=>$fvfMainFormId,
                            'node1'=>'1',
                            'node2'=>'3',
                            'nodeName'=>'schedule',
                            'created_at'=>CURRENT_DATETIME,
                        ]
                    ];

                    $this->db->insert_batch('form_via_form_node_connector', $nodeArray);


                    /*Generate QR*/
                    $qrdata = array("fvf_main_form_id" => $fvfMainFormId, "module_id" => $this->module_id);
                    $qrdata['type'] = "main_form";
                    $fvf_main_qrcode = $this->FormViaFormMainModel->generateQRCodeMainForm($qrdata);
                    $update_qr = array("fvf_main_qrcode" => $fvf_main_qrcode);
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvfMainFormId, $update_qr);
                }
            }
        }
        else
        {
            echo "Vendor code not exists";
            die;
        }
    }

    //@mitesh@18082025#PQCS_Create_Checksheet
    function getWorkFlowData()
    {
        $jsonString = '{
                        "drawflow": {
                            "Home": {
                                "data": {
                                    "1": {
                                        "id": 1,
                                        "name": "main_form",
                                        "data": {
                                            "name": "Main Form"
                                        },
                                        "class": "main_form",
                                        "html": "<div class=\"main_form\" id=\"check_sheet\"><div class=\"title-box\"><img src=\"https://devn.dfos.co/app/assets/flowy-master/demo/assets/checksheet.png\" width=\"35px\" class=\"checksheetShow\" data-rel=1><div class=\"checksheet_model modal\" id=\"model_checksheet_1\" data-rel=1 >\n            <div class=\"modal-content\">\n              <span class=\"close\">×</span>\n              <!-- <hr/> -->\n              <div class=\"model-body\" style=\"padding: 0px !important;\">\n                <div class=\"form-group m-form__group\">\n                    <label>Form Name</label>\n                    <input type=\"text\" style=\"display:none\"><!-- @maulik@18092024 ##disableautofill-->\n                    <input type=\"password\" style=\"display:none\"><!-- @maulik@18092024 ##disableautofill-->\n                    <input type=\"text\" name=\"main_form_name[]\" id=\"main_form_name_1\" value=\"\" class=\"form-control\" data-value=\"\"> \n                </div>\n                <span>\n                    <p id=\"codenwdatanw\" style=\"color:red;display:none;\">Please enter form name</p>\n                </span>\n                <div class=\"form-group m-form__group\">\n                    <label class=\"form-label\">Form Type</label>\n                    <select class=\"form-control select2-hidden-accessible\" id=\"fvf_main_type\" name=\"fvf_main_type\" style=\"width: 100%;\" required=\"\" data-select2-id=\"fvf_main_type\" tabindex=\"-1\" aria-hidden=\"true\">\n                      <option value=\"0\" data-select2-id=\"5\">Regular</option>\n                      <option value=\"1\">Store</option>\n                    </select><span class=\"select2 select2-container select2-container--default\" dir=\"ltr\" data-select2-id=\"4\" style=\"width: 100%;\"><span class=\"selection\"><span class=\"select2-selection select2-selection--single\" role=\"combobox\" aria-haspopup=\"true\" aria-expanded=\"false\" tabindex=\"0\" aria-labelledby=\"select2-fvf_main_type-container\"><span class=\"select2-selection__rendered\" id=\"select2-fvf_main_type-container\" role=\"textbox\" aria-readonly=\"true\" title=\"Regular\">Regular</span><span class=\"select2-selection__arrow\" role=\"presentation\"><b role=\"presentation\"></b></span></span></span><span class=\"dropdown-wrapper\" aria-hidden=\"true\"></span></span>\n                </div>\n                <div class=\"form-group m-form__group\">\n                    <label>Control Number</label>\n                    <input type=\"text\" style=\"display:none\"><!-- @maulik@18092024 ##disableautofill-->\n                    <input type=\"password\" style=\"display:none\"><!-- @maulik@18092024 ##disableautofill-->\n                    <input type=\"text\" name=\"control_number\" value=\"\" id=\"control_number\" class=\"form-control\" required=\"\">\n                </div>\n                \n                <div class=\"form-group m-form__group\">\n                    <input type=\"checkbox\" style=\"width: 20px;height: 18px;margin-right: 8px;\" class=\"\" name=\"is_sequence_wise_audit[]\" id=\"is_sequence_wise_audit_1\" value=\"1\" data-value=\"\">Enable Sequence Wise Audit\n                    <input type=\"checkbox\" style=\"width: 20px;height: 18px;margin-right: 8px;margin-left: 10px;\" class=\"\" name=\"is_signature\" id=\"is_signature\" value=\"1\">Enable Signature\n                    <br><input type=\"checkbox\" style=\"width: 20px;height: 18px;margin-right: 8px;\" class=\"\" name=\"is_section_wise_audit\" id=\"is_section_wise_audit\" value=\"1\">Enable Section Wise Audit\n                    <!-- <br><input type=\"checkbox\" style=\"width: 20px;height: 18px;margin-right: 8px;\" class=\"\" name=\"is_ncclose_mandatory\" id=\"is_ncclose_mandatory\" value=\"1\"  >Enable Mandatory NC Close -->\n\n                    <input type=\"checkbox\" name=\"is_hira_checksheet\" id=\"is_hira_checksheet\" value=\"1\" style=\"width: 20px;height: 18px;margin-right: 8px;margin-left: 25px;\">Is Hira Checksheet\n\n                </div>\n                <!-- NC TYPES ADDING FOR NEW STRUCTURE -->                <div class=\"form-group m-form__group ncTypesDiv\">\n                  <input type=\"radio\" style=\"width: 18px;height: 15px;margin-right: 5px;\" class=\"\" name=\"nc_types\" value=\"1\" checked=\"\"><span>Along with NC</span>\n                  <input type=\"radio\" style=\"width: 18px;height: 15px;margin-right: 5px;margin-left: 10px;\" class=\"\" name=\"nc_types\" value=\"2\"><span>Before NC</span>\n                  <input type=\"radio\" style=\"width: 18px;height: 15px;margin-right: 5px; margin-left: 15px;\" class=\"\" name=\"nc_types\" value=\"3\"><span>After NC</span>\n                </div>\n                <!-- END NC TYPES ADDING FOR NEW STRUCTURE -->\n\n                <input type=\"button\" name=\"btn\" value=\"Add\" class=\"btn btn-primary addChecksheet\" style=\"margin-top: 15px;\">\n              </div>\n           </div>\n        </div><span class=\"checksheetShowText ml-2\" data-rel=1>DICE<color class=\"grayColor\"></color></span> </div></div>",
                                        "typenode": false,
                                        "inputs": {},
                                        "outputs": {
                                            "output_1": {
                                                "connections": [
                                                    {
                                                        "node": "2",
                                                        "output": "input_1"
                                                    },
                                                    {
                                                        "node": "3",
                                                        "output": "input_1"
                                                    }
                                                ]
                                            }
                                        },
                                        "pos_x": 176,
                                        "pos_y": 114
                                    },
                                    "2": {
                                        "id": 2,
                                        "name": "users",
                                        "data": {
                                            "name": "Users"
                                        },
                                        "class": "users",
                                        "html": "<div>                                <div class=\"title-box\"><img class=\"usersShow\" src=\"https://devn.dfos.co/app/assets/flowy-master/demo/assets/users.png\" width=\"35px\">                                    <div class=\"user_model modal\" id=\"model_user_2\" data-rel=\"2\" >\n            <div class=\"modal-content\" style=\"width: 862px !important;margin-left: 28%;margin-top: 7%;\">\n                <span class=\"close\">×</span>\n                <div class=\"modal-body\" style=\"padding: 0px !important;\">\n                    <div class=\"form-group m-form__group\">\n                      <label>User Group</label>\n                        <input type=\"text\" style=\"display:none\"> <!-- @maulik@18092024 ##disableautofill -->\n                        <input type=\"password\" style=\"display:none\"> <!-- @maulik@18092024 ##disableautofill -->\n                      <input type=\"text\" name=\"user_group[]\" id=\"user_group\" value=\"\" class=\"form-control\">\n                    </div>\n                     <span>\n                           <p id=\"usercodename\" style=\"color:red;display:none;\">Please enter user group name</p>\n                    </span>\n                    <!-- @pravesh@13062024 - Select all functionality  -->\n                    <div class=\"form-group m-form__group\">\n                        <label class=\"form-label\">Users</label>\n                        <div class=\"fm_select_all_user\"><input type=\"checkbox\" class=\"checked_user\">&nbsp; <span style=\"position: absolute;margin-top:-4px;margin-left: 16px;\">Select All User</span></div>\n                        \n                        <select class=\"form-control all_checked_user select2-hidden-accessible\" id=\"selected_user_id\" name=\"selected_user_id[]\" multiple=\"\" multiselect-select-all=\"true\" data-value=\"\" style=\"width: 100%;\" data-select2-id=\"selected_user_id\" tabindex=\"-1\" aria-hidden=\"true\">\n                            \n                                                        <option value=\"7784\">Gunjan Vaishnav</option>\n                                                        <option value=\"8027\">Shivam Rastog</option>\n                                                       \n                        </select><span class=\"select2 select2-container select2-container--default\" dir=\"ltr\" data-select2-id=\"2\" style=\"width: 100%;\"><span class=\"selection\"><span class=\"select2-selection select2-selection--multiple\" role=\"combobox\" aria-haspopup=\"true\" aria-expanded=\"false\" tabindex=\"-1\"><ul class=\"select2-selection__rendered\"><li class=\"select2-search select2-search--inline\"><input class=\"select2-search__field\" type=\"search\" tabindex=\"0\" autocomplete=\"off\" autocorrect=\"off\" autocapitalize=\"none\" spellcheck=\"false\" role=\"textbox\" aria-autocomplete=\"list\" placeholder=\"Select User\" style=\"width: 100px;\"></li></ul></span></span><span class=\"dropdown-wrapper\" aria-hidden=\"true\"></span></span>\n                    </div> \n                    <input type=\"button\" name=\"btn\" value=\"Add Users\" class=\"btn btn-primary addUsers\" style=\"margin-top: 15px;\">\n                </div>\n            </div>\n        </div>                                <span class=\"ml-2\" data-rel=2>Users <color class=\"grayColor\"></color></span>                                </div>                            </div>                            ",
                                        "typenode": false,
                                        "inputs": {
                                            "input_1": {
                                                "connections": [
                                                    {
                                                        "node": "1",
                                                        "input": "output_1"
                                                    }
                                                ]
                                            }
                                        },
                                        "outputs": {},
                                        "pos_x": 600,
                                        "pos_y": 172
                                    },
                                    "3": {
                                        "id": 3,
                                        "name": "schedule",
                                        "data": {
                                            "channel": "channel_3",
                                            "name": "Schedule"
                                        },
                                        "class": "schedule",
                                        "html": "                    <div>                        <div class=\"title-box scheduleDirect\"> <img class=\"scheduleShow\" src=\"https://devn.dfos.co/app/assets/flowy-master/demo/assets/event.png\" width=\"35px\">                            <div class=\"schedule_model modal\" id=\"model_schedule_1\" data-rel=\"1\" >\n            <div class=\"modal-content\">\n                <span class=\"close\">×</span>\n                <div class=\"modal-body\" style=\"padding: 0px !important;\">\n                    <div class=\"form-group m-form__group\">\n                      <label>Schedule Name</label>\n                      <input type=\"text\" name=\"schedule[]\" id=\"schedule\" value=\"\" class=\"form-control\">\n                    </div>\n                    <span><p id=\"codeschedue\" style=\"color:red;display:none;\">Please enter alphanumeric values only</p></span>\n                    <input type=\"button\" name=\"btn\" value=\"Add Schedule\" class=\"btn btn-primary addSchedule\" style=\"margin-top: 15px;\">\n                </div>\n            </div>\n        </div>                            <span class=\"scheduleShowText ml-2\" data-rel=1>Schedule <color class=\"grayColor\"></color></span>                        </div>                    </div>                ",
                                        "typenode": false,
                                        "inputs": {
                                            "input_1": {
                                                "connections": [
                                                    {
                                                        "node": "1",
                                                        "input": "output_1"
                                                    }
                                                ]
                                            }
                                        },
                                        "outputs": {
                                            "output_1": {
                                                "connections": []
                                            }
                                        },
                                        "pos_x": 597,
                                        "pos_y": 42
                                    }
                                }
                            }
                        }
                    }';

        $oldPrefix = "https://devn.dfos.co/app/";
        $newPrefix = base_url();
        // Replace only the prefix
        $updatedJson = str_replace($oldPrefix, $newPrefix, $jsonString);

        return $updatedJson;
    }
}