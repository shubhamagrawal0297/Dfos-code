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
            
            $masterForm = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("module_id" => $this->module_id,"workflow_approve_status" => 7, "deleted_at" => '0000-00-00 00:00:00'));

            if($masterForm)
            {
                $form_id = $masterForm->fvf_main_form_id;
                $select_option = "without_question";
                $clone_destination = $this->module_id;#Current Module ID
                $clone_type = "create_a_copy";
                $remark = "Auto Generated PQCS Form";
                $clone_assigned_users = "";
                foreach($data as $checksheet)
                {
                    $checkSheetName = "P - $checksheet->scp_vendor-$checksheet->material";
                    $isExist = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_name"=>$checkSheetName,"module_id" => $this->module_id, "deleted_at" => '0000-00-00 00:00:00'));
                    if($isExist)
                    {
                        echo "Form name $checkSheetName is already exist for module id = ".$this->module_id;
                        continue;
                    }

                    $url = base_url('admin/formviaform/form/clone-checksheet');
                    $data = [
                        'request_from' => 'internal',
                        'module_id' => $this->module_id,
                        'company_id' => $this->company_id,
                        'form_id' => $form_id,
                        'select_option' => $select_option,
                        'clone_destination' => $clone_destination,
                        'clone_type' => $clone_type,
                        'remark' => $remark,
                        'clone_assigned_users' => $clone_assigned_users,
                        'checksheet_name' => $checkSheetName
                    ];

                    // echo $url;
                    $ch = curl_init();

                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_VERBOSE, true);

                    $response = curl_exec($ch);
                    $curl_error = curl_error($ch);
                    curl_close($ch);

                    if ($curl_error) {
                        echo "Curl Error: ".$curl_error;
                    } else {
                        $responseData = json_decode($response, true);

                        $status = $responseData['status'] ?? 0;

                        if($status == 1){
                            echo "Clone Success";
                        } else {
                            echo "Clone Failed";
                        }
                    }


                }
            }
            else
            {
                echo 'Master file not found for module id = '.$this->module_id;
                log_message("error",'Master file not found for module id = '.$this->module_id);
            }
        }
        else
        {
            echo 'Vendor code not exists for module id = '.$this->module_id;
            log_message("error",'Vendor code not exists for module id = '.$this->module_id);
            die;
        }
    }
}