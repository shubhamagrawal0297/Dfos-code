<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

//@mitesh@06032026#PQCSConfirmation
//@mitesh@16032026#PQCSLinkage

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
        $from=$_GET['from']??0;
        $to=$_GET['to']??10;
        // $allData = $this->db->query("SELECT * FROM pqcs_vendor_material_validation WHERE deleted_at IS NULL AND is_workflow_created = 0 AND scp_vendor = '100431' LIMIT 50")->result();
        $allData = $this->db->query("SELECT * FROM pqcs_vendor_material_validation WHERE deleted_at IS NULL AND is_workflow_created = 0 AND id between $from and $to")->result();
        // $allData = $this->Sitefunction->fetchData("pqcs_vendor_material_validation", array("deleted_at" => null,'is_workflow_created' => 0,'scp_vendor' => '100431'));

        // echo "<pre>";
        // print_r($allData);
        // die;
        if($allData)
        {
            foreach($allData as $checksheet)
            {
                $vendorCode = $checksheet->scp_vendor;
                $material = $checksheet->material;
                $partName = $checksheet->part_name;

                $moduleData = $this->db->query("SELECT * FROM modules WHERE module_name LIKE '$vendorCode - %' AND module_department = 2")->row();
                
                if($moduleData)
                {
                    $module_id = $moduleData->module_id;
                    $this->module_id = $module_id;
                    $this->module_name = $moduleData->module_name;
                    
                    if($vendorCode)
                    {
                        $assignedUsers = "";
                        $workflow_approve_status = 3;#3 = Draft
                        $globalTag = "";
                        
                        $masterForm = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("module_id" => $this->module_id,"workflow_approve_status" => 7, "deleted_at" => '0000-00-00 00:00:00'));

                        if($masterForm)
                        {
                            $form_id = $masterForm->fvf_main_form_id;
                            $select_option = "without_question";
                            $clone_destination = $this->module_id;#Current Module ID
                            $clone_type = "create_a_copy";
                            $remark = "Auto Generated PQCS Form";
                            $clone_assigned_users = "";
                            
                            $checkSheetName = "P_".$vendorCode."_".$material."_".$partName;
                            $isExist = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_name"=>$checkSheetName,"module_id" => $this->module_id, "deleted_at" => '0000-00-00 00:00:00'));
                            if($isExist)
                            {
                                echo "Already Exists ID#".$checksheet->id." #Form name $checkSheetName is already exist for module id = ".$this->module_id."<br>";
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
                            curl_setopt($ch, CURLOPT_VERBOSE, false);

                            $response = curl_exec($ch);
                            $curl_error = curl_error($ch);
                            curl_close($ch);

                            if ($curl_error) {
                                echo "Curl Error for ID = $checksheet->id: ".$curl_error.'<br>';
                            } else {
                                $responseData = json_decode($response, true);

                                $status = $responseData['status'] ?? 0;

                                if($status == 1){
                                    echo "Clone Success for ID = $checksheet->id<br>";
                                    $this->db->query("UPDATE pqcs_vendor_material_validation SET is_workflow_created = 1 WHERE id = $checksheet->id");
                                } else {
                                    echo "<b>Failed</b> => Clone Failed for ID = $checksheet->id<br>";
                                }
                            }
                        }
                        else
                        {
                            echo 'Master file not found for ID#'.$checksheet->id.' #Master file not found for module id = '.$this->module_id.'<br>';
                            log_message("error",'ID#'.$checksheet->id.' #Master file not found for module id = '.$this->module_id);
                        }
                    }
                    else
                    {
                        echo 'Vendor code not exists for ID#'.$checksheet->id.' #Vendor code not exists for module id = '.$this->module_id.'<br>';
                        log_message("error",'ID#'.$checksheet->id.' #Vendor code not exists for module id = '.$this->module_id);
                        die;
                    }
                }
                else
                {
                    echo 'Module not found for ID#'.$checksheet->id.' #Module not found for vendor code = '.$vendorCode.'<br>';
                    log_message("error",'ID#'.$checksheet->id.' #Module not found for vendor code = '.$vendorCode);
                }
            }
        }
        else
        {
            echo 'No data found to be process<br>';
            log_message("error",'No data found to be process');
            die;
        }
    }

    public function backup()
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

    public function saveLinkage()
    {
        $formId = $this->input->post('fvf_main_form_id');
        $pqcsIds = $this->input->post('link_pqcs');

        $status = 'error';
        $message = 'Please select PQCS to be link';
        
        if($formId)
        {
            if($pqcsIds)
            {
                foreach($pqcsIds as $pid)
                {
                    //Update previous workflow status
                    $status = $this->db->query("SELECT workflow_approve_status FROM form_via_form_main_forms WHERE fvf_main_form_id = $pid")->row();
                    if($status->workflow_approve_status != 13)
                    {
                        $query = "UPDATE form_via_form_main_forms set previous_workflow_status = $status->workflow_approve_status WHERE fvf_main_form_id = $pid";
                        $this->db->query($query);
                    }
                }
                $pqcsIds = implode(',', $pqcsIds);
                
                //Revert to the previous status (In case any one form is removed from list)
                $query = "UPDATE form_via_form_main_forms set workflow_approve_status = previous_workflow_status,pqcs_linked_with = NULL WHERE pqcs_linked_with = $formId";
                $this->db->query($query);

                //set new status
                $query = "UPDATE form_via_form_main_forms set workflow_approve_status = 13,pqcs_linked_with = $formId WHERE fvf_main_form_id IN ($pqcsIds)";
                $this->db->query($query);
                
                $status = 'success';
                $message = 'PQCS linked successfully';
            }
            else
            {
                //Revert to the previous status (In case any one form is removed from list)
                $query = "UPDATE form_via_form_main_forms set workflow_approve_status = previous_workflow_status,pqcs_linked_with = NULL WHERE pqcs_linked_with = $formId";
                $this->db->query($query);

                $status = 'success';
                $message = 'PQCS unlinked successfully';
            }

        }
        $this->session->set_flashdata($status, $message);
        redirect(site_url() . 'admin/formviaform/main/field/excel-upload/' . $formId);
    }

    public function getLinkedForms($formId)
    {
        echo $formId;die;
    }
}