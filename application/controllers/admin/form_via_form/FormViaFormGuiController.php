<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class FormViaFormGuiController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('FormViaFormSubModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialModel');
        $this->load->model('ChecksheetModel');
        $this->load->model('FormViaFormScheduleModel');
        $this->load->model('v3/BotModel'); // @maulik@31012025 ## bot_credentials
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'] ?? null;
    }

    public function formViaFormGuiFlow()
    {
        $fvfflowview = $this->input->get("fvfflowview");
        $module_flow_id = $this->input->get('module_flow_id');
        $data['form_list'] = $this->FormViaFormMainModel->formViaFormMainGuiTypeListNew(array("company_id" => $this->company_id, "module_id" => $this->module_id));
        // echo "<pre>";print_r($data['form_list']);exit();
        $data['fvfflowview'] = $fvfflowview;
        $this->load->view('form_via_form/gui/form_via_form_flow', $data);
    }
    public function getModuleWiseUsers()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $data['form_data'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        $data['user_list'] = $this->FormViaFormMainModel->getModuleWiseUsers(array("company_id" => $this->company_id, "module_id" => $this->module_id));
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['active_users'] = !empty($data['form_data']->email_notification_users) ? explode(",", $data['form_data']->email_notification_users) : array();
        // echo "<pre>";print_r($data);exit;
        $this->load->view('form_via_form/gui/form_via_form_notification', $data);
    }

    public function getMqttSetting()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $data['setting'] = $this->FormViaFormMainModel->getFormWiseMqttSetting(array("fvf_main_form_id" => $fvf_main_form_id));
        $data['mqtt_setting'] = !empty($data['setting'][0]) ? $data['setting'][0] : array();
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['form_data'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        $this->load->view('form_via_form/gui/form_via_form_feature_mqtt_setting', $data);
    }

    public function updateMqttSetting()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //echo "<pre>";print_r($this->input->post());exit();
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $ip_address = $this->input->post("ip_address");
        $mqtt_username = $this->input->post("mqtt_username");
        $mqtt_password = $this->input->post("mqtt_password");
        $mqtt_topic = $this->input->post("mqtt_topic");
        $mqtt_payload = $this->input->post("mqtt_payload");
        $is_mqtt_enable = $this->input->post("is_mqtt_enable");
        $mqtt_status = $is_mqtt_enable == 'on' ? 1 : 0;
        if (!empty($fvf_main_form_id) && !empty($ip_address) && !empty($mqtt_username) && !empty($mqtt_password) && !empty($mqtt_topic)) {


            $record_exists = $this->FormViaFormMainModel->getFormWiseMqttSetting(array("fvf_main_form_id" => $fvf_main_form_id));
            if (!$record_exists) {
                $insertArr = array(
                    "ip_address" => $ip_address,
                    "mqtt_username" =>  $mqtt_username,
                    "mqtt_password" =>  $mqtt_password,
                    "mqtt_topic" => $mqtt_topic,
                    "mqtt_payload" => $mqtt_payload,
                    "is_mqtt_enable" => $mqtt_status,
                    "fvf_main_form_id" => $fvf_main_form_id
                );

                $this->Sitefunction->insertData("form_via_form_main_forms_mqtt_setting", $insertArr);
                $this->session->set_flashdata('success', 'Inserted Successfully.');
            } else {

                $updateArr = array(
                    "ip_address" => $ip_address,
                    "mqtt_username" =>  $mqtt_username,
                    "mqtt_password" =>  $mqtt_password,
                    "mqtt_topic" => $mqtt_topic,
                    "mqtt_payload" => $mqtt_payload,
                    "is_mqtt_enable" => $mqtt_status
                );
                $this->Sitefunction->updateData("form_via_form_main_forms_mqtt_setting", "fvf_main_form_id", $fvf_main_form_id, $updateArr);
                $this->session->set_flashdata('success', 'Updated Successfully.');
            }
        } else {
            $this->session->set_flashdata('error', 'Please complete all fields.');
        }
        $this->redirectBackToGuiFlow($fvf_main_form_id, 'refresh');
    }

    public function updateNotificationUser()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        // echo "<pre>";print_r($this->input->post());exit();
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $users_id = $this->input->post("users");
        if (!empty($fvf_main_form_id)) {
            if (empty($users_id)) {
                $notification_users_id = implode(",", $users_id);
            } else {
                $notification_users_id = implode(",", $users_id);
            }
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array("email_notification_users" => $notification_users_id));
            $this->session->set_flashdata('success', 'Updated Successfully.');
        } else {
            $this->session->set_flashdata('error', 'Please complete all fields.');
        }
        $this->redirectBackToGuiFlow($fvf_main_form_id, 'refresh');
    }

    public function form_flow_create_new_10032023()
    {
        $module_flow_id = $this->input->get('module_flow_id');
        $fvf_main_form_id = $this->input->get('fvf_main_form_id');
        $array = array('company_id' => $this->company_id, 'module_flow_id' => $module_flow_id);
        $module_flow = $this->Sitefunction->fetchData("form_module_flow", $array);

        if ($fvf_main_form_id) {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
            $data['edit_sub_form'] = $this->Sitefunction->fetchData("form_via_form_sub_forms", array("fvf_main_form_id" => $fvf_main_form_id, 'deleted_at' => '0000-00-00 00:00:00'));
            $data['fvf_main_form_id'] = $fvf_main_form_id;
            //@mitesh@25052026#FlowyChanges
            $data['node_connectors'] = $this->db
                ->select('*')
                ->from('form_via_form_node_connector')
                ->where('fvf_main_form_id', $fvf_main_form_id)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->order_by('fvf_node_connector_id', 'ASC')
                ->get()->result();
            //end@mitesh@25052026#FlowyChanges
        }
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $userList = $this->User->getUserlistResponsiblity($array_arg);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['user_list'] = $userList;
        $data['resource_list'] = $resource_list;
        $data['material_list'] = $this->MaterialModel->getMaterialListLimit("materials_new", "company_id", $this->company_id);
        $data['location_list'] = $this->LocationModel->getLocationListfilter($this->company_id);

        $this->load->view('form_via_form/gui/form_via_form_flow_create_new', $data);
    }

    public function getTableQuestion()
    {
        $tableName = $this->input->post('table');
        $tableColumn = $this->input->post('table_column');
        $tableId = $this->input->post('table_id');
        $fields = $this->input->post('fields');
        if (!$tableName || !$tableId || !$tableColumn) {
            echo 0;
            die();
        }
        $data = $this->Sitefunction->fetchData1($tableName, array($tableColumn => $tableId, 'deleted_at' => '0000-00-00 00:00:00'), $fields);
        //echo '<pre>'; print_r($data);die();
        echo json_encode($data);
    }

    //@Nilesh@15102026## - Redirect deleted workflow edit URL to the workflow list
    private function redirectDeletedWorkflowEdit($fvfMainFormId)
    {
        $formId = (int)$fvfMainFormId;
        if ($formId < 1 || (int)$this->company_id < 1) {
            return;
        }

        $this->db->reset_query();
        $form = $this->db->select('company_id, deleted_at')
            ->where('fvf_main_form_id', $formId)
            ->limit(1)
            ->get('form_via_form_main_forms')
            ->row();
        if (!$this->isDeletedWorkflowForCurrentCompany($form)) {
            return;
        }

        $this->session->set_flashdata('error', 'This workflow no longer exists.');
        redirect('admin/formviaform/gui/flow', 'refresh');
    }

    //@Nilesh@15102026## - Deleted workflow of the current company only
    private function isDeletedWorkflowForCurrentCompany($form)
    {
        if (!$form || !isset($form->deleted_at)) {
            return false;
        }

        $deletedAt = trim((string)$form->deleted_at);
        if ($deletedAt === '' || $deletedAt === '0000-00-00 00:00:00') {
            return false;
        }

        return (int)$form->company_id === (int)$this->company_id;
    }

    /* Create - Edit Worflow New function created by @kiran 10-03-2023 */
    public function form_flow_create_new()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        //@Nilesh@15102026## - Deleted workflow edit must not open the default 404 page
        $this->redirectDeletedWorkflowEdit($fvf_main_form_id);

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id,'create');

        $totalCountLists = $this->FormViaFormMainModel->formViaFormMainListCount(array("company_id" => $this->company_id, "module_id" => $this->module_id));
        if (!$fvf_main_form_id) {

            $module_detail = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $this->module_id);
            if (($totalCountLists >= $module_detail->workflow_limit_flag)) {

                $msg = "Maximum workflow creation limit exceeded.";
                $this->session->set_flashdata('error', $msg);
                redirect_back('admin/formviaform/gui/flow', 'refresh');
            }
        }

        //@kiran@19-4-23 form shifting from other module issue
        $data['module_id'] = $this->module_id;

        // $botAPIData = $this->db->query("SELECT * FROM modules_url m WHERE (m.module_id={$this->module_id} OR m.module_id IS NULL) AND m.is_button_location IN (6,7,8,9,10,11,12,13,14,15,16,17) ORDER BY m.modules_url_id DESC");
        // $botAPIData = $this->db->query("SELECT * FROM modules_url m WHERE (m.module_id={$this->module_id} OR m.module_id IS NULL) AND m.is_button_location IN (17) ORDER BY m.modules_url_id DESC");
        $botAPIData = $this->db->query("SELECT DISTINCT(m.modules_url_id),m.title,m.url,b.bot_conf,b.bot_note FROM modules_url m JOIN bot_configurations b ON b.modules_url_id = m.modules_url_id WHERE (m.module_id={$this->module_id} OR m.module_id IS NULL) AND m.company_id={$this->company_id} AND m.is_button_location IN (17) AND b.bot_url!='' ORDER BY m.modules_url_id DESC");
        $botAPIData = $botAPIData->num_rows() > 0 ? $botAPIData->result() : false;

        $data['bot_api_data'] = $botAPIData;
        // echo "<pre>";
        // print_r($data);die;
        if ($fvf_main_form_id) {
            $data['edit_data'] = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id, 'deleted_at' => '0000-00-00 00:00:00'))[0] ?? "";
            //@Nilesh@15102026## - Missing workflow on edit goes back to the list with a message
            if (empty($data['edit_data'])) {
                $this->session->set_flashdata('error', 'This workflow no longer exists.');
                redirect('admin/formviaform/gui/flow', 'refresh');
            }

            //@kiran@19-4-23 form shifting from other module issue
            $data['module_id'] = $data['edit_data']->module_id;

            $data['edit_sub_form'] = $this->Sitefunction->fetchData("form_via_form_sub_forms", array("fvf_main_form_id" => $fvf_main_form_id, 'deleted_at' => '0000-00-00 00:00:00'), "fvf_sub_form_id,fvf_sub_form_name,assigned_users,approver_users,control_number_subform,user_node,approver_node,approver_group,user_group,sub_node_no");
            //@mitesh@25052026#FlowyChanges
            $data['node_connectors'] = $this->db
                ->select('*')
                ->from('form_via_form_node_connector')
                ->where('fvf_main_form_id', $fvf_main_form_id)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->order_by('fvf_node_connector_id', 'ASC')
                ->get()->result();
            //end@mitesh@25052026#FlowyChanges
        }
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $user_list = $this->User->getUserlistResponsiblity($array_arg);
        $data['user_list'] = $user_list;

        //start@mitesh@26082025#FlowyUserNodeFilter
        $arrayDepartment = $array_arg;
        $arrayDepartment['column'] = "department";
        $user_department = $this->User->getUserDesignationAndDepartment($arrayDepartment);
        $data['user_department'] = $user_department;
        
        $arrayDesignation = $array_arg;
        $arrayDesignation['column'] = "user_designation";
        $user_designation = $this->User->getUserDesignationAndDepartment($arrayDesignation);
        $data['user_designation'] = $user_designation;
        //end@mitesh@26082025#FlowyUserNodeFilter
        
        $data['fvf_main_form_id'] = $fvf_main_form_id ?? NULL;

        $data['editorRules'] = [
            'squentialApprover' => [ #node name here as key
                /*
                ** Rule No 1 - inputFrom => Can take input from which node
                */
                'inputFrom' => [ #right side node
                    'main_form',
                    'secondary_form'
                ],
                /*
                ** Rule No 2 - maxNoOfConnections => can have only x number of connections, 
                   Note => put -1 in case of infinite connection
                   Example : If sequeantial approver get input from main_form as well as from secondary_form then it should be prevented,
                   if this value set as let say 2... then single sequential appover node can connect with two different parent node (Those node which allowd to connect in rule 1)
                */
                'maxNoOfConnections' => 1,
                /*
                ** Rule No 3 - maxNoOfParentConnections => can connect node with same type with same parent only x number of, 
                   Note => put -1 in case of infinite connection
                   Example : Let say there is two sequential approver node and now they both can connect with same main form or now and if yes then how much times
                   if this value set as let say 2... then main node can connect with 2 different sequential approver
                */
                'maxNoOfParentConnections' => 1
            ],
            'deviation' => [ #deviation = if block
                #Rule No 1 - inputFrom => Can take input from which node
                'inputFrom' => [ #right side node
                    'main_form',
                    'secondary_form',
                    'notify'
                ],
                #Rule No 2 - maxNoOfConnections => can have only x number of connections
                'maxNoOfConnections' => 1,
                #Rule No 3 - maxNoOfParentConnections => can connect node with same type with same parent only x number of
                'maxNoOfParentConnections'=>-1,
                #Rule No 4 - outputTo => Can create connection with, Example.... if block can create output with secondary_form,process categorization etc. 
                'outputTo'=>[ #Left side node
                    'secondary_form',
                    'notify'
                ],
            ],
            //@kiran@23052024#informationForm
            'information_form'=>[
                'inputFrom' => [ #Left side connection rules
                    'main_form'
                ],
            ]
            //End
            ,

            //@kiran@01072024#botApiImplementation
            //@kiran@06082026 - Allow only one bot per form (UI connection rule)
            'bot'=>[
                'inputFrom' => [ #Left side connection rules
                    'main_form',
                    'secondary_form',
                ],
                'maxNoOfConnections' => 1, # one bot node can take input from only one parent form
                'maxNoOfParentConnections' => 1, # one form can connect with only one bot node
            ]
            //End
        ];

        //Generate Custom Csrf Token //@mitesh@25102024
        $data['csrfTime'] = strtotime("now");
        //$csrfCookieName = "custom_csrf_token_fvf_gui_".$data['csrfTime'];
        //$token = generate_csrf_token($csrfCookieName,172800);//This cookie will expire after 48 hour @mitesh@20112024
        //$data['csrf'] = $token;
        $data['csrf'] = '';

        $this->load->view('form_via_form/gui/form_via_form_flow_create_new', $data);
    }

    public function insertOrUpdateSequentialApprover($seqVal, $formId)
    {
        if ($seqVal) {
            $seqNo = 1;
            foreach ($seqVal as $sa) {
                $seqAppoverInsert = [
                    'form_id' => $formId,
                    'approver_id' => $sa,
                    'seq_no' => $seqNo,
                    'created_at' => CURRENT_DATETIME
                ];

                $isExistSAData = $this->Sitefunction->fetchData("form_via_form_main_approvers", array(
                    'form_id' => $formId,
                    'approver_id' => $sa
                ));

                if (count($isExistSAData) == 0) {
                    $id = $this->Sitefunction->insertData("form_via_form_main_approvers", $seqAppoverInsert);
                    // @maulik@13082024#flowylog-sequential approver add
                        $logData = [
                            "action" => "Insert",
                            "table_name" => "form_via_form_main_approvers",
                            "table_id" => $id,
                            "log_type" => "flowy_configuration_insert",
                            "additional_data" =>  "Sequential Approver Added",
                            "existing_entry" => null
                        ];
                        $this->ActivityLogModel->log_activity($logData);
                    #flowylog-end
                } else {
                    $existingSAId = $isExistSAData[0]->id;
                    $updateId = $this->Sitefunction->updateData("form_via_form_main_approvers", "id", $existingSAId, array(
                        'deleted_at' => '0000-00-00 00:00:00',
                        'seq_no' => $seqNo
                    ));
                    // @maulik@13082024#flowylog-sequential approver update
                        $logData = [
                            "action" => "Update",
                            "table_name" => "form_via_form_main_approvers",
                            "table_id" => $updateId,
                            "log_type" => "flowy_configuration_insert",
                            "additional_data" =>  "Sequential Approver Updated",
                            "existing_entry" => null
                        ];
                        $this->ActivityLogModel->log_activity($logData);
                    #flowylog-end
                }
                $seqNo++;
            }
        }
    }

    public function saveSequentialApprover($postData, $formType, $formId, $nodeId)
    {
        unset($postData['flowdata']);

        #Delete already exist data for Sequential approver for secondary form
        $saData = $this->Sitefunction->fetchData("form_via_form_node_connector", array("fvf_main_form_id" => $formId));
        foreach ($saData as $seqApprover) {
            $this->Sitefunction->updateData("form_via_form_main_approvers", "form_id", $seqApprover->fvf_main_form_id, array('deleted_at' => CURRENT_DATETIME));
            if ($seqApprover->typeID) {
                $this->Sitefunction->updateData("form_via_form_main_approvers", "form_id", $seqApprover->typeID, array('deleted_at' => CURRENT_DATETIME));
            }
        }
        #End--Delete already exist data for Sequential approver for secondary form

        if (isset($postData['squential_approver']) && $postData['squential_approver']) {
            if ($formType == 'main') {
                $nodeOfMainForm = array_keys($postData['main_node']);
                if ($nodeOfMainForm) {
                    $nodeOfMainForm = $nodeOfMainForm[0];
                    foreach ($postData['squential_approver'] as $seqKey => $seqVal) {
                        $connectorValue = $nodeOfMainForm . "_" . $seqKey;
                        if (is_array($postData['connector']) && in_array($connectorValue, $postData['connector']) && $nodeOfMainForm == $nodeId) {
                            #Sequential Approver is connected with main form, so save it
                            $seqVal = explode(",", $seqVal);
                            $this->insertOrUpdateSequentialApprover($seqVal, $formId);
                        }
                    }
                }
            } else if ($formType == 'secondary_form') {
                $secondaryFormIndexes = array_keys($postData['node'], 'secondary_form');

                foreach ($secondaryFormIndexes as $secondaryFormNode) {
                    if ($secondaryFormNode) {
                        foreach ($postData['squential_approver'] as $seqKey => $seqVal) {
                            $connectorValue = $secondaryFormNode . "_" . $seqKey;
                            if (is_array($postData['connector']) && in_array($connectorValue, $postData['connector']) && $secondaryFormNode == $nodeId) {
                                #Sequential Approver is connected with secondary form, so save it
                                $seqVal = explode(",", $seqVal);
                                $this->insertOrUpdateSequentialApprover($seqVal, $formId);
                            }
                        }
                    }
                }
            }
        }
    }

    public function formViaFormMainStoreNew()
    {
        //Validate CSRF token
        //$csrfTime = $this->input->post('csrf_time');
        //validateCsrf("custom_csrf_token_fvf_gui_".$csrfTime); //@mitesh@25102024

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        // echo '<pre>';print_r($_REQUEST);exit;
        $this->db->trans_start();
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $flowdata = $this->input->post("flowdata", FALSE);
        // $module_id_new = $this->input->post("module_id");
        $module_id_new = $this->module_id;
        clearstatcache();
        $control_number_subform = $this->input->post("control_number_subform");
        //Main form 

        //@kiran@03072024 - Bug :- Checksheet data is getting transferred to the different module or server if multiple tabs are open.
        if($_POST['fvf_main_form_id'] && $_POST['module_id'] && $_POST['module_id'] != $module_id_new):
            echo "save_error";
            exit();
        endif;
        //End@kiran

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess(0,'create');

        if (empty($_POST['main_node']) || !is_array($_POST['main_node'])) {
            $this->echoFlowyCommitError('Please add a main form and fill the required details before committing.');
        }

        foreach ($_POST['main_node'] as $key => $value) {
            //checking main form assign user
            $connector = $this->input->post("connector");
            $sub_form_name = $this->input->post("sub_form_name");
            $selected_user_id = $this->input->post("selected_user_id");
            $sub_form_name_old = $this->input->post("sub_form_name_old");
            $secondary_form_name = $this->input->post("secondary_form_name");
            $main_form_node = $key;
            

            //subform and secondary form cannot be placed both together in a same main form.
            if ($sub_form_name && $secondary_form_name) {
                echo "conflicts";
                die();
            }
            if ($sub_form_name_old && $secondary_form_name) {
                echo "conflicts";
                die();
            }

            //checking whether user is assigned to sub form or not
            if ($sub_form_name) {
                $selected_user_id_key = array_keys($selected_user_id);
                $is_subform_user = 1;
                foreach ($sub_form_name as $key_sub => $value) { //sub form
                    $userkey_ar = array();
                    foreach ($selected_user_id_key as $key_user => $value_user) {
                        $user_subkey = $key_sub . '_' . $value_user;
                        $userkey_ar[] = $user_subkey;
                    }
                    $intersect_array = array_intersect($userkey_ar, $connector);
                    if (count($intersect_array) == 0) {
                        $is_subform_user = 0;
                        break;
                    }
                }
                if (!$is_subform_user) {
                    echo "users";
                    die();
                }
            }
            if ($sub_form_name_old && count($sub_form_name_old) > 0) { // On Edit Mode
                $selected_user_id_key = array_keys($selected_user_id);
                $is_subform_user_old = 1;
                foreach ($sub_form_name_old as $key_sub => $value) { //sub form
                    $userkey_ar = array();
                    foreach ($selected_user_id_key as $key_user => $value_user) {
                        $user_subkey = $key_sub . '_' . $value_user;
                        $userkey_ar[] = $user_subkey;
                    }
                    $intersect_array = array_intersect($userkey_ar, $connector);
                    if (count($intersect_array) == 0) {
                        $is_subform_user_old = 0;
                        break;
                    }
                }
                if (!$is_subform_user_old) {
                    echo "users";
                    die();
                }
            }
            /* end */

            //List all main nodes
            $fvf_main_form_name = $_REQUEST['main_form_name'][$key];
            $is_sequence_wise_audit = $_REQUEST['is_sequence_wise_audit'][$key];
            $control_number = $_REQUEST['control_number'];
            $is_signature = $_REQUEST['is_signature'];
            $is_hira_checksheet = $_REQUEST['is_hira_checksheet'];

            $fvf_main_type = $_REQUEST['fvf_main_type'];

            $is_section_wise_audit = $_REQUEST['is_section_wise_audit'];

            $is_ncclose_mandatory = $_REQUEST['is_ncclose_mandatory'];
            $secondary_form = $_REQUEST['secondary_form_name'][$key] ?? null;
            // @maulik@09092024 backscreen navigation issue
            $backScreen = $_REQUEST['backScreen'];
            // end@maulik
            //@kiran@05082025-Bug :- Prevent adding Special Character via Copy-Paste
            //$fvf_main_form_name = str_replace("'", " ", $fvf_main_form_name);

            //@kiran@07112025 - Bug - QA - When we are using form name which includes single quote / double quotes, in this case workflow is getting crashed
            $fvf_main_form_name = trim(str_replace(array("'", '"'), ' ', (string) $fvf_main_form_name));

            //@kiran@05022024-main-form-name required
            if ($fvf_main_form_name === '') {
                $this->echoFlowyCommitError('Checksheet name required');
            }

            //$arr = $_REQUEST['node'];
            //$subFormKey = array_filter ($arr, 'sub_form');

            $insert_data = array(
                "fvf_main_form_name" => $fvf_main_form_name,
                "is_sequence_wise_audit" => $is_sequence_wise_audit ? 1 : 0,
                "is_signature" => $is_signature ? 1 : 0,
                "control_number" => $control_number ? $control_number : "",
                "fvf_main_type" => $fvf_main_type ? $fvf_main_type : 0,
                "company_id" => $this->company_id,
                "module_id" => $module_id_new,
                "flowdata" => $flowdata,
                "workflow_thumb" => '',
                "is_section_wise_audit" => $is_section_wise_audit ? 1 : 0,
                "is_ncclose_mandatory" => $is_ncclose_mandatory ? 1 : 0,
                "nc_types" => isset($_REQUEST['nc_types']) ? $_REQUEST['nc_types'] : 1,
                "parent_node_no" => $main_form_node,
                "is_hira_checksheet" => $is_hira_checksheet ? 1 : 0,
                "linked_main_form" => NULL,
                "is_secondary" => 0,
            );

            
            // $array_arg_check = array("fvf_main_form_name" => $fvf_main_form_name, "company_id" => $this->company_id, "module_id" => $module_id_new, "deleted_at" => "0000-00-00 00:00:00");
            // if (isset($_REQUEST['fvf_main_form_id']) && $_REQUEST['fvf_main_form_id'] != '') {
            //     $array_arg_check['fvf_main_form_id !='] = $_REQUEST['fvf_main_form_id'];
            // }

            // //$array_arg_check['fieldname3'] = "module_id";
            // //$array_arg_check['id3'] = $module_id;

            // //Checking whether the name of mail form exists.
            // $alreadyMainForm = $this->Sitefunction->fetchData('form_via_form_main_forms', $array_arg_check, "fvf_main_form_id");
            // if (count($alreadyMainForm) > 0) {
            //     $msg = "Name";
            //     $this->session->set_flashdata('error', $msg . ' is already exits main form. ' . $array_arg_check['fvf_main_form_name']);
            //     redirect($_SERVER['HTTP_REFERER'], 'refresh');
            // }

            //@kiran@19022025 - BUG - On editing and removing users for existing forms in user node, after committing the form it does not updates the users in user node.
            $this->db->select('fvf_main_form_id');
            $this->db->from('form_via_form_main_forms');
            $this->db->where('fvf_main_form_name', $fvf_main_form_name);
            $this->db->where('company_id', $this->company_id);
            $this->db->where('module_id', $module_id_new);
            $this->db->where('deleted_at', '0000-00-00 00:00:00');
            $this->db->where('(linked_main_form IS NULL or linked_main_form = 0)');
            if($_REQUEST['fvf_main_form_id']){
                $this->db->where("fvf_main_form_id !=",$_REQUEST['fvf_main_form_id']);
            }
            $this->db->limit(1);
            $alreadyNameExists = $this->db->get();
            if($alreadyNameExists->num_rows() > 0){
                echo "save_error_alreadyname";exit;
            }
            //end@kiran

            //update else add
            if (isset($_REQUEST['fvf_main_form_id']) && $_REQUEST['fvf_main_form_id'] != '') {
                $insert_data['updated_at'] = CURRENT_DATETIME;
                $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $_POST['fvf_main_form_id'], $insert_data);
                $inserted_id = $_POST['fvf_main_form_id'];
                $this->saveSequentialApprover($_POST, 'main', $inserted_id, $main_form_node);

                //@mitesh@26112025#WorkFlowLogAdded
                $logData = [
                    "action" => "Update",
                    "table_name" => "form_via_form_main_forms",
                    "table_id" => $_POST['fvf_main_form_id'],
                    "log_type" => "workflow_form_updated",
                    "additional_data" =>  json_encode($insert_data),
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                //end@mitesh@26112025

                //@mitesh@mixpanel
                $this->MixPanelModal->trackActivity(
                    $this->user_id,
                    'Admin - Workflow Updated',
                    array(
                        "Module ID" => $this->module_id,
                        "Form Name" => $fvf_main_form_name,
                        "Company ID" =>  $this->company_id
                    )
                );

            } else {
                $insert_data['created_at'] = CURRENT_DATETIME;
                //#vipin@29Jan2024
                $insert_data['is_total_score'] = 0;
                $inserted_id = $this->Sitefunction->insertData("form_via_form_main_forms", $insert_data);
                $this->saveSequentialApprover($_POST, 'main', $inserted_id, $main_form_node);

                //@mitesh@26112025#WorkFlowLogAdded
                $logData = [
                    "action" => "Insert",
                    "table_name" => "form_via_form_main_forms",
                    "table_id" => $inserted_id,
                    "log_type" => "workflow_form_created",
                    "additional_data" =>  json_encode($insert_data),
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                //end@mitesh@26112025
                
                //@mitesh@mixpanel
                $this->MixPanelModal->trackActivity(
                    $this->user_id,
                    'Admin - Workflow Created',
                    array(
                        "Module ID" => $this->module_id,
                        "Form Name" => $fvf_main_form_name,
                        "Company ID" =>  $this->company_id
                    )
                );
            }

            /*Generate QR*/
            $qrdata = array("fvf_main_form_id" => $inserted_id, "module_id" => $module_id_new);
            $qrdata['type'] = "main_form";
            $fvf_main_qrcode = $this->FormViaFormMainModel->generateQRCodeMainForm($qrdata);
            $update_qr = array("fvf_main_qrcode" => $fvf_main_qrcode);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $inserted_id, $update_qr);
            /* end */

            //Create a node connection for all icons
            /*if(isset($_REQUEST['fvf_main_form_id']) && $_REQUEST['fvf_main_form_id'] != ''){
                $this->Sitefunction->deleteData("form_via_form_node_connector", "fvf_main_form_id", $inserted_id);
            }*/
            $removeNode = array();
            foreach ($_POST['main_node'] as $key => $value) {
                if (isset($_POST['selected_user_id']) && $_POST['selected_user_id']) {
                    foreach (array_keys($_POST['selected_user_id']) as $chkUsrkey => $chkUsrvalue) {
                        $removeNode[] = $key . '_' . $chkUsrvalue;
                    }
                }

                if (isset($_POST['selected_approver_id']) && $_POST['selected_approver_id']) {
                    foreach (array_keys($_POST['selected_approver_id']) as $chkApprkey => $chkApprvalue) {
                        $removeNode[] = $key . '_' . $chkApprvalue;
                    }
                }

                if ($sub_form_name) {
                    $selected_user_id_key = array_keys($selected_user_id);
                    foreach ($sub_form_name as $key_sub => $value) { //sub form
                        $removeNode[] = $key . '_' . $key_sub;
                        if (isset($selected_user_id_key)) {
                            foreach ($selected_user_id_key as $key_user => $value_user) {
                                $removeNode[] = $key_sub . '_' . $value_user;
                            }
                        }

                        if (isset($_POST['selected_approver_id'])) {
                            foreach (array_keys($_POST['selected_approver_id']) as $key_appr => $value_appr) {
                                $removeNode[] = $key_sub . '_' . $value_appr;
                            }
                        }
                    }
                }

                if ($sub_form_name_old) {
                    $selected_user_id_key = array_keys($selected_user_id);
                    foreach ($sub_form_name_old as $key_sub_old => $value) { //sub form
                        $removeNode[] = $key . '_' . $key_sub_old;
                        if (isset($selected_user_id_key)) {
                            foreach ($selected_user_id_key as $key_user_old => $value_user_old) {
                                $removeNode[] = $key_sub_old . '_' . $value_user_old;
                            }
                        }

                        if (isset($_POST['selected_approver_id'])) {
                            foreach (array_keys($_POST['selected_approver_id']) as $key_appr_old => $value_appr_old) {
                                $removeNode[] = $key_sub_old . '_' . $value_appr_old;
                            }
                        }
                    }
                }
            }

            //$final_connector = array_diff($_POST['connector'], $removeNode);
            //@mitesh@25052026#FlowyChanges
            $final_connector = array_filter(is_array($_POST['connector']) ? $_POST['connector'] : []);
            $final_connector = $this->_sortConnectorsTopologically($final_connector, isset($_POST['node']) ? $_POST['node'] : array());
            //end@mitesh@25052026#FlowyChanges
            //echo "<pre>";
            // print_r($final_connector);
            // print_r($_POST);
            // die;
            foreach ($final_connector as $ckey => $cval) {
                $list = explode('_', $cval);
                $nodeID = $list[1];
                $outputNodeID = $list[0];
                $leftNodeId = NULL;
                //node1=first node, node2=connector node, nodeName=connector node values.
                $nodeConnectionChk = $this->Sitefunction->fetchData("form_via_form_node_connector", array('fvf_main_form_id' => $inserted_id, 'node1' => $list[0], 'node2' => $list[1], 'nodeName' => $_POST['node'][$nodeID]));

                if (count($nodeConnectionChk) == 0) {

                    $name = '';
                    $typeID = '';
                    $notifyName = NULL;
                    $notifyUser = NULL;
                    $notifyQues = NULL;
                    $leftNodeId = NULL;
                    $leftNodeType = NULL;
                    $notifyTiming = NULL;

                    if ($_POST['node'][$nodeID] == 'machine') {
                        $name = $_POST['machine_name'][$nodeID];
                        $typeID = $_POST['location_id'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'material') {
                        $name = $_POST['material_name'][$nodeID];
                        $typeID = $_POST['material_id'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'method') {
                        $name = $_POST['method'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'notify') {
                        $name = $_POST['notify'][$nodeID];
                        $notifyName = $name;
                        $notifyUser = $_POST['notify_user_group'][$nodeID];
                        $notifyQues = $_POST['notify_ques'][$nodeID];

                        /*if($_POST['node'][$outputNodeID] == 'main_form'){
                            $leftNodeId = $inserted_id;
                            $leftNodeType = 'main_form';
                        }
                        else if($_POST['node'][$outputNodeID] == 'sub_form'){
                            //get sub form id firing query with main_form_id and node_no condition
                            $getLeftSubFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_sub_forms",array("fvf_main_form_id"=>$inserted_id, "sub_node_no"=>$outputNodeID));
                            $leftSubFormID = $getLeftSubFormIDConnector->fvf_sub_form_id ?? null;
                            $leftNodeId = $leftSubFormID;
                            $leftNodeType = 'sub_form';
                        }
                        else if($_POST['node'][$outputNodeID] == 'secondary_form'){
                            //condition with fvf_main_form_id and nodeName and node2 get typeID
                            $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$outputNodeID, "nodeName"=>"secondary_form"));
                            $leftSecondaryFormID = $getLeftSecondaryFormIDConnector->typeID ?? null;
                            $leftNodeId = $leftSecondaryFormID;
                            $leftNodeType = 'secondary_form';
                        }
                        else {
                            $getPreviewFormID = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$outputNodeID));
                            if($getPreviewFormID->left_node_type == 'secondary_form') {
                                $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$getPreviewFormID->node1, "nodeName"=>"secondary_form"));
                                $leftNodeId = $getLeftSecondaryFormIDConnector->typeID ?? null;
                                $leftNodeType = 'secondary_form';
                            } else {
                                $leftNodeId = $getPreviewFormID->left_node_id ?? null;
                                $leftNodeType = $getPreviewFormID->left_node_type ?? null;
                            }
                        }*/
                    }
                    if ($_POST['node'][$nodeID] == 'delayNotify') {
                        $name = $_POST['dnotify'][$nodeID];
                        $notifyName = $name;
                        $notifyUser = $_POST['dnotify_user_group'][$nodeID];
                        $notifyQues = $_POST['dnotify_ques'][$nodeID];
                        $notifyTiming = $_POST['delayTiming'][$nodeID];
                        $notifyFrequency = $_POST['delayFrequency'][$nodeID];

                        /*if($_POST['node'][$outputNodeID] == 'main_form'){
                            $leftNodeId = $inserted_id;
                            $leftNodeType = 'main_form';
                        }
                        else if($_POST['node'][$outputNodeID] == 'sub_form'){
                            //get sub form id firing query with main_form_id and node_no condition
                            $getLeftSubFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_sub_forms",array("fvf_main_form_id"=>$inserted_id, "sub_node_no"=>$outputNodeID));
                            $leftSubFormID = $getLeftSubFormIDConnector->fvf_sub_form_id ?? null;
                            $leftNodeId = $leftSubFormID;
                            $leftNodeType = 'sub_form';
                        }
                        else if($_POST['node'][$outputNodeID] == 'secondary_form'){
                            //condition with fvf_main_form_id and nodeName and node2 get typeID
                            $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$outputNodeID, "nodeName"=>"secondary_form"));
                            $leftSecondaryFormID = $getLeftSecondaryFormIDConnector->typeID ?? null;
                            $leftNodeId = $leftSecondaryFormID;
                            $leftNodeType = 'secondary_form';
                        }
                        else {
                            $getPreviewFormID = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$outputNodeID));
                            if($getPreviewFormID->left_node_type == 'secondary_form') {
                                $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$getPreviewFormID->node1, "nodeName"=>"secondary_form"));
                                $leftNodeId = $getLeftSecondaryFormIDConnector->typeID ?? null;
                                $leftNodeType = 'secondary_form';
                            } else {
                                $leftNodeId = $getPreviewFormID->left_node_id ?? null;
                                $leftNodeType = $getPreviewFormID->left_node_type ?? null;
                            }
                        }*/
                    }
                    if ($_POST['node'][$nodeID] == 'alarm') {
                        $name = $_POST['alarm'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'bulk_uplod') {
                        $name = $_POST['bulk_upload'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'sap') {
                        $name = $_POST['sap'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'bot') {
                        $name = $_POST['bot'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'schedule') {
                        $name = $_POST['schedule'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'non-conformity') {
                        $name = $_POST['process_terminate'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'withdraw') {
                        $name = $_POST['process_cateorisation'][$nodeID];
                    }
                    if ($_POST['node'][$nodeID] == 'deviation') {
                        $name = $_POST['ifb_block_name'][$nodeID];
                    }

                    //Secondary Form, main concept here is to identify which is its actual form id as secondary form itself is a main form.
                    if ($_POST['node'][$nodeID] == 'secondary_form') {

                        $secondaryFormName = $_POST['secondary_form_name'][$nodeID] ?? null;
                        //@kiran@05082025-Bug :- Prevent adding Special Character via Copy-Paste
                        if($secondaryFormName){
                            $secondaryFormName = str_replace("'", " ", $secondaryFormName);
                        }
                        //end@kiran
                        $array_arg_sec_check = array("fvf_main_form_name" => $secondaryFormName, "company_id" => $this->company_id, "module_id" => $module_id_new, "deleted_at" => "0000-00-00 00:00:00");
                        
                        // @Maulik 14-05-24 checking for main form and secondary form name can;t be the same
                        if($fvf_main_form_name === $secondaryFormName){
                            $this->echoFlowyCommitError('Main form and secondary form name should be different.');
                        }

                        //@kiran@07112025 - Bug - QA - When we are using form name which includes single quote / double quotes, in this case workflow is getting crashed
                        $secondaryFormName = $_POST['secondary_form_name'][$nodeID];
                        $secondaryFormName = str_replace(array("'", '"'), ' ', $secondaryFormName);

                        // @Maulik @14-05-2024 Checking whether the secondary form exists.
                        /*
                        $alreadySecForm = $this->Sitefunction->fetchData('form_via_form_main_forms', $array_arg_sec_check, "fvf_main_form_id,fvf_main_form_name");
                        if (count($alreadySecForm) > 0) {
                            $msg = "Name";
                            $this->session->set_flashdata('error',  $msg . ' is already exits secondary form. ' . $array_arg_sec_check['fvf_main_form_name']);
                            redirect($_SERVER['HTTP_REFERER'], 'refresh');
                        }
                        */
                        // end
                        $insert_data['flowdata'] = null;
                        $insert_data['fvf_main_form_name'] = $secondaryFormName ?? null;
                        $insert_data['linked_main_form'] = $inserted_id;
                        $insert_data['is_secondary'] = 1;

                        //@kiran@02072024 - Bug - When we attach Info node and secondary form to the main form in any new module, then secondary form listing is not visible in Workflow listing.
                        $insert_data['is_informationform'] = 0;
                        $insert_data['deleted_at'] = "0000-00-00 00:00:00";
                        //End
                        
                        //#vipin@29Jan2024
                        $insert_data['is_total_score'] = 0;
                        $insert_data['created_at'] = CURRENT_DATETIME;

                        //@kiran@05032026#multiplenodesecondaryform - Validate is form already exists form same node2 connector 
                        //@mitesh@25052026#FlowyChanges
                        $secondaryFormId = null;
                        if (!empty($_POST['secondary_form_typeid'][$nodeID])) {
                            $secondaryFormId = (int) $_POST['secondary_form_typeid'][$nodeID];
                        }
                        if (!$secondaryFormId) {
                            $this->db->select('typeID');
                            $this->db->from('form_via_form_node_connector');
                            $this->db->where('fvf_main_form_id', $inserted_id);
                            $this->db->where('node2', $nodeID);
                            $this->db->where('nodeName', 'secondary_form');
                            $this->db->where('typeID >', 0);
                            $this->db->order_by('fvf_node_connector_id', 'DESC');
                            $this->db->limit(1);
                            $existingNode2Connector = $this->db->get()->row();
                            if ($existingNode2Connector && $existingNode2Connector->typeID) {
                                $secondaryFormId = $existingNode2Connector->typeID;
                            }
                        }
                        if (!$secondaryFormId) {
                        $this->db->select('node1,node2,fvf_node_connector_id,nodeName,typeID');
                        $this->db->group_start();
                        $this->db->where('node2',$nodeID);
                        $this->db->group_end();
                        $this->db->where('nodeName','secondary_form');
                        $this->db->where('typeName',$insert_data['fvf_main_form_name']);
                        $this->db->where('typeID >', 0);
                        $this->db->where('fvf_main_form_id',$inserted_id);
                        $this->db->from('form_via_form_node_connector');
                        $this->db->limit(1);
                        $query = $this->db->get();
                        $already = $query->result();
                        if($already){
                            $secondaryFormId = $already[0]->typeID;
                        }else{
                            $secondaryFormId = $this->Sitefunction->insertData("form_via_form_main_forms", $insert_data);
                        }
                        }
                        //end@mitesh@25052026#FlowyChanges
                        //end@kiran@05032026

                        //create a duplicate entry of main form with relevant changes of secondary form. 
                        //$secondaryFormId = $this->Sitefunction->insertData("form_via_form_main_forms", $insert_data);
                        // #DisableSecondaryChecks - @maulik@25072024 - Disable checks for secondary form that are enabled in main form
                        if($secondaryFormId){
                            $data_array = array(
                                "is_ncclose_mandatory"=>0,
                                "is_section_wise_audit"=>0,
                                "is_signature"=>0,
                            );
                            $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$secondaryFormId,$data_array);
                        }
                        // end@maulik
                        //paasing this in connector
                        $name = $_POST['secondary_form_name'][$nodeID];
                        $typeID = $secondaryFormId;

                        $this->saveSequentialApprover($_POST, 'secondary_form', $secondaryFormId, $nodeID);
                    }

                    //@kiran@23052024#informationForm
                    //Secondary Form, main concept here is to identify which is its actual form id as secondary form itself is a main form.
                    if ($_POST['node'][$nodeID] == 'information_form') {
                        $informationFormName = $_POST['information_form_name'][$nodeID] ?? null;
                        //@kiran@07112025 - Bug - QA - When we are using form name which includes single quote / double quotes, in this case workflow is getting crashed
                        $informationFormName = str_replace(array("'", '"'), ' ', $informationFormName);

                        $array_arg_sec_check = array("fvf_main_form_name" => $informationFormName, "company_id" => $this->company_id, "module_id" => $module_id_new, "deleted_at" => "0000-00-00 00:00:00");
                        $insert_data['flowdata'] = null;
                        $insert_data['fvf_main_form_name'] = $informationFormName ?? null;
                        $insert_data['linked_main_form'] = $inserted_id;
                        $insert_data['is_informationform'] = 1;
                        $insert_data['deleted_at'] = CURRENT_DATETIME;
                        $insert_data['is_total_score'] = 0;
                        $insert_data['created_at'] = CURRENT_DATETIME;
                        $informationFormId = $this->Sitefunction->insertData("form_via_form_main_forms", $insert_data);
                        $name = $_POST['information_form_name'][$nodeID];
                        $typeID = $informationFormId;
                        // @maulik@13082024#flowylog-Information node add 
                            $logData = [
                                "action" => "Insert",
                                "table_name" => "form_via_form_main_forms",
                                "table_id" => $informationFormId,
                                "log_type" => "flowy_configuration_insert",
                                "additional_data" =>  "Information node named ".$informationFormName. " added in flowy",
                                "existing_entry" => null
                            ];
                            $this->ActivityLogModel->log_activity($logData);
                        #flowylog-end
                    }

                    //Left node connector 
                    if ($_POST['node'][$outputNodeID] == 'main_form') {
                        $leftNodeId = $inserted_id;
                        $leftNodeType = 'main_form';
                    } else if ($_POST['node'][$outputNodeID] == 'sub_form') {
                        //get sub form id firing query with main_form_id and node_no condition
                        $getLeftSubFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_sub_forms", array("fvf_main_form_id" => $inserted_id, "sub_node_no" => $outputNodeID));
                        $leftSubFormID = $getLeftSubFormIDConnector->fvf_sub_form_id ?? null;
                        $leftNodeId = $leftSubFormID;
                        $leftNodeType = 'sub_form';
                    } else if ($_POST['node'][$outputNodeID] == 'secondary_form') {
                        //condition with fvf_main_form_id and nodeName and node2 get typeID
                        $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node2" => $outputNodeID, "nodeName" => "secondary_form"));
                        $leftSecondaryFormID = $getLeftSecondaryFormIDConnector->typeID ?? null;

                        //@mitesh@25052026#FlowyChanges
                        if (!$leftSecondaryFormID && isset($_POST['secondary_form_name'][$outputNodeID])) {
                            $secNameFallback = str_replace(array("'", '"'), ' ', $_POST['secondary_form_name'][$outputNodeID]);
                            $fallbackForm = $this->Sitefunction->fetchDataSingleRow(
                                "form_via_form_main_forms",
                                array(
                                    "fvf_main_form_name" => $secNameFallback,
                                    "company_id"         => $this->company_id,
                                    "linked_main_form"   => $inserted_id,
                                    "deleted_at"         => "0000-00-00 00:00:00"
                                )
                            );
                            $leftSecondaryFormID = $fallbackForm->fvf_main_form_id ?? null;
                        }
                        //end@mitesh@25052026#FlowyChanges

                        $leftNodeId = $leftSecondaryFormID;
                        $leftNodeType = 'secondary_form';
                    }else if ($_POST['node'][$outputNodeID] == 'information_form') {
                        //@kiran@23052024#informationForm
                        //condition with fvf_main_form_id and nodeName and node2 get typeID
                        $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node2" => $outputNodeID, "nodeName" => "information_form"));
                        $leftSecondaryFormID = $getLeftSecondaryFormIDConnector->typeID ?? null;
                        $leftNodeId = $leftSecondaryFormID;
                        $leftNodeType = 'information_form';
                    } else {
                        $getPreviewFormID = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node2" => $outputNodeID));
                        if ($getPreviewFormID->left_node_type == 'secondary_form') {
                            $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node2" => $getPreviewFormID->node1, "nodeName" => "secondary_form"));
                            $leftNodeId = $getLeftSecondaryFormIDConnector->typeID ?? null;
                            $leftNodeType = 'secondary_form';
                        } else {
                            $chkNode = $getPreviewFormID->node1;
                            $leftNodeId = ($_POST['main_node'][$chkNode] == 'main_form') ? ($inserted_id) : ($getPreviewFormID->left_node_id ?? null);
                            $leftNodeType = ($_POST['main_node'][$chkNode] == 'main_form') ? ($inserted_id) : ($getPreviewFormID->left_node_type ?? null);
                        }
                    }
                    //

                    $connectorArray = array(
                        'fvf_main_form_id' => $inserted_id,
                        'left_node_type' => $leftNodeType,
                        'left_node_id' => $leftNodeId,
                        'node1' => $list[0],
                        'node2' => $list[1],
                        'nodeName' => $_POST['node'][$nodeID],
                        'typeName' => $name,
                        'typeID' => $typeID,
                        'notification_name' => $notifyName,
                        'notification_user' => $notifyUser,
                        'notification_question' => $notifyQues,
                        'notification_timing' => $notifyTiming,
                        'notification_frequency' => $notifyFrequency
                    );
                    $connectorArray['created_at'] = CURRENT_DATETIME;
                    $node_connector_id = $this->Sitefunction->insertData("form_via_form_node_connector", $connectorArray);
                    
                    // @maulik@13082024#flowylog-Insert new node
                        $logData = [
                            "action" => "Insert",
                            "table_name" => "form_via_form_node_connector",
                            "table_id" => $node_connector_id,
                            "log_type" => "flowy_configuration_insert",
                            "additional_data" =>  $connectorArray["nodeName"]. " node added in flowy",
                            "existing_entry" => null
                        ];
                        $this->ActivityLogModel->log_activity($logData);
                    #flowylog-end
                } else {
                    $name = "";
                    //echo '<pre>'; print_r($nodeConnectionChk[0]->fvf_node_connector_id);die();
                    //Left node connector 
                    if ($_POST['node'][$outputNodeID] == 'main_form') {
                        $leftNodeId = $inserted_id;
                        $leftNodeType = 'main_form';
                    } else if ($_POST['node'][$outputNodeID] == 'sub_form') {
                        //get sub form id firing query with main_form_id and node_no condition
                        $getLeftSubFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_sub_forms", array("fvf_main_form_id" => $inserted_id, "sub_node_no" => $outputNodeID));
                        $leftSubFormID = $getLeftSubFormIDConnector->fvf_sub_form_id ?? null;
                        $leftNodeId = $leftSubFormID;
                        $leftNodeType = 'sub_form';
                    } else if ($_POST['node'][$outputNodeID] == 'secondary_form') {
                        //condition with fvf_main_form_id and nodeName and node2 get typeID
                        $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node2" => $outputNodeID, "nodeName" => "secondary_form"));
                        $leftSecondaryFormID = $getLeftSecondaryFormIDConnector->typeID ?? null;

                        //@mitesh@25052026#FlowyChanges
                        if (!$leftSecondaryFormID && isset($_POST['secondary_form_name'][$outputNodeID])) {
                            $secNameFallback = str_replace(array("'", '"'), ' ', $_POST['secondary_form_name'][$outputNodeID]);
                            $fallbackForm = $this->Sitefunction->fetchDataSingleRow(
                                "form_via_form_main_forms",
                                array(
                                    "fvf_main_form_name" => $secNameFallback,
                                    "company_id"         => $this->company_id,
                                    "linked_main_form"   => $inserted_id,
                                    "deleted_at"         => "0000-00-00 00:00:00"
                                )
                            );
                            $leftSecondaryFormID = $fallbackForm->fvf_main_form_id ?? null;
                        }
                        //end@mitesh@25052026#FlowyChanges

                        $leftNodeId = $leftSecondaryFormID;
                        $leftNodeType = 'secondary_form';
                        
                    } else {
                        $getElsePreviewFormID = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node2" => $outputNodeID));
                        if ($getElsePreviewFormID->left_node_type == 'secondary_form') {
                            $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node2" => $getElsePreviewFormID->node1, "nodeName" => "secondary_form"));
                            $leftNodeId = $getLeftSecondaryFormIDConnector->typeID ?? null;
                            $leftNodeType = 'secondary_form';
                        } else {
                            // echo "Node ID = ".$nodeID."<br>";
                            // echo $_POST['node'][$nodeID]."<br>";

                            // die;
                            $chkNode = $getElsePreviewFormID->node1;
                            $leftNodeId = ($_POST['main_node'][$chkNode] == 'main_form') ? ($inserted_id) : ($getElsePreviewFormID->left_node_id ?? null);
                            $leftNodeType = ($_POST['main_node'][$chkNode] == 'main_form') ? 'main_form' : ($getElsePreviewFormID->left_node_type ?? null);
                        }
                    }

                    if ($_POST['node'][$nodeID] == 'deviation') {
                        $name =  trim($_POST['ifb_block_name'][$nodeID]);
                    }

                    $updateConnectors = array(
                        "left_node_type" => $leftNodeType,
                        "left_node_id" => $leftNodeId
                    );

                    if (isset($name) && $name) {
                        $updateConnectors['typeName'] = $name;
                    }

                    $this->db->where('fvf_main_form_id', $inserted_id);
                    $this->db->where('node2', $nodeID);
                    //@kiran@05032026#multiplenodesecondaryform - Validate is form already exists form same node2 connector
                    if($leftNodeType == 'secondary_form'){
                        $this->db->where('nodeName', 'secondary_form');
                        $this->db->where('node1',$outputNodeID);
                    }
                    //end@kiran@05032026#multiplenodesecondaryform
                    $this->db->update('form_via_form_node_connector', $updateConnectors);

                    if ($_POST['node'][$nodeID] == 'notify') {
                        $this->db->where('fvf_main_form_id', $inserted_id);
                        $this->db->where('node2', $nodeID);
                        $this->db->where('nodeName', 'notify');
                        $this->db->update('form_via_form_node_connector', array("typeName" => $_POST['notify'][$nodeID], "notification_name" => $_POST['notify'][$nodeID], "notification_user" => $_POST['notify_user_group'][$nodeID], "notification_question" => $_POST['notify_ques'][$nodeID]));
                        // @maulik@13082024#flowylog - notification node changes
                            $notifyData = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "nodeName" => "notify"));
                            $logData = [
                                "action" => "Update",
                                "table_name" => "form_via_form_node_connector",
                                "table_id" => $notifyData->fvf_node_connector_id,
                                "log_type" => "flowy_configuration_update",
                                "additional_data" => $notifyData->nodeName." node updated, User ids=".$_POST['notify_user_group'][$nodeID],
                                "existing_entry" => null
                            ];
                            $this->ActivityLogModel->log_activity($logData);
                        #flowylog-end

                        /*if($nodeConnectionChk[0]->left_node_type == '' || $nodeConnectionChk[0]->left_node_id == 0){
                            $getPreviewFormID = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$outputNodeID));
                            if($getPreviewFormID->left_node_type == 'secondary_form') {
                                $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$getPreviewFormID->node1, "nodeName"=>"secondary_form"));
                                $leftNodeIdNotify = $getLeftSecondaryFormIDConnector->typeID ?? null;
                                $leftNodeTypeNotify = 'secondary_form';
                            } else {
                                $leftNodeIdNotify = $getPreviewFormID->left_node_id ?? null;
                                $leftNodeTypeNotify = $getPreviewFormID->left_node_type ?? null;
                            } 
                            
                            $this->db->where('fvf_main_form_id', $inserted_id);
                            $this->db->where('node2', $nodeID);
                            $this->db->where('nodeName', 'notify');
                            $this->db->update('form_via_form_node_connector', array("left_node_type"=>$leftNodeTypeNotify, "left_node_id"=>$leftNodeIdNotify ));  
                        }*/
                    }

                    if ($_POST['node'][$nodeID] == 'delayNotify') {
                        $this->db->where('fvf_main_form_id', $inserted_id);
                        $this->db->where('node2', $nodeID);
                        $this->db->where('nodeName', 'delayNotify');
                        $this->db->update('form_via_form_node_connector', array("typeName" => $_POST['dnotify'][$nodeID], "notification_name" => $_POST['dnotify'][$nodeID], "notification_user" => $_POST['dnotify_user_group'][$nodeID], "notification_question" => $_POST['dnotify_ques'][$nodeID], "notification_timing" => $_POST['delayTiming'][$nodeID], "notification_frequency" => $_POST['delayFrequency'][$nodeID]));
                        
                        // @maulik@13082024#flowylog - notification node changes
                            $logData = [
                                "action" => "Update",
                                "table_name" => "form_via_form_node_connector",
                                "table_id" => $nodeConnectionChk->fvf_node_connector_id,
                                "log_type" => "flowy_configuration_update",
                                "additional_data" => $nodeConnectionChk->nodeName." node updated, User ids=".$_POST['notify_user_group'][$nodeID],
                                "existing_entry" => null
                            ];
                            $this->ActivityLogModel->log_activity($logData);
                        #flowylog-end

                        /*if($nodeConnectionChk[0]->left_node_type == '' || $nodeConnectionChk[0]->left_node_id == 0){
                            $getPreviewFormID = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$outputNodeID));
                            if($getPreviewFormID->left_node_type == 'secondary_form') {
                                $getLeftSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node2"=>$getPreviewFormID->node1, "nodeName"=>"secondary_form"));
                                $leftNodeIdNotify = $getLeftSecondaryFormIDConnector->typeID ?? null;
                                $leftNodeTypeNotify = 'secondary_form';
                            } else {
                                $leftNodeIdNotify = $getPreviewFormID->left_node_id ?? null;
                                $leftNodeTypeNotify = $getPreviewFormID->left_node_type ?? null;
                            } 
                            
                            $this->db->where('fvf_main_form_id', $inserted_id);
                            $this->db->where('node2', $nodeID);
                            $this->db->where('nodeName', 'delayNotify');
                            $this->db->update('form_via_form_node_connector', array("left_node_type"=>$leftNodeTypeNotify, "left_node_id"=>$leftNodeIdNotify ));  
                        }*/
                    }
                }
            }
            //End node connection
            // die();

            // echo $url_txt = site_url() . 'admin/formviaform/gui/flow/create/new?fvf_main_form_id=' . $inserted_id;
            // @maulik@09092024 - pass back screen value in url
            // echo $url_txt = site_url() . 'admin/formviaform/gui/flow/create/new?fvf_main_form_id=' . $inserted_id . '&screen='.$backScreen;
            $this->session->set_flashdata('success', 'Workflow saved successfully.');
            echo $url_txt = site_url() . 'admin/formviaform/gui/flow/create/new?fvf_main_form_id=' . $inserted_id . '&screen=' . (!empty($backScreen) ? $backScreen : 'workflow_list');

            //$insert_data['assigned_users'] = $assigned_users ? implode(',', $assigned_users) : "";
            //$insert_data['approver_users'] = $approver_users ? implode(',', $approver_users) : "";
            //$insert_data['fvfmain_resources'] = $fvfmain_resources ? implode(',', $fvfmain_resources) : "";

            if (isset($_POST['selected_approver_id']) && $_POST['selected_approver_id']) {
                foreach ($_POST['selected_approver_id'] as $akey => $avalue) {
                    $mainApp = $key . '_' . $akey;
                    if (is_array($_POST['connector']) && in_array($mainApp, $_POST['connector'])) {
                        //echo 'Main form approver, main_form_id:'.$key .' Approver_id: '.$avalue;  echo '<br/><br/>';
                        $approver_inserted_id = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $inserted_id, array('approver_users' => $avalue, 'approver_group' => isset($_POST['approver_group'][$akey]) ? $_POST['approver_group'][$akey] : null, 'approver_node' => $mainApp));
                    }
                }
            }

            if (isset($_POST['selected_monitor_id']) && $_POST['selected_monitor_id']) {
                foreach ($_POST['selected_monitor_id'] as $akey => $avalue) {
                    $mainApp = $key . '_' . $akey;
                    if (is_array($_POST['connector']) && in_array($mainApp, $_POST['connector'])) {
                        $approver_inserted_id = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $inserted_id, array('fvf_monitor_users' => $avalue));
                        // @maulik@13082024#flowylog - main forms monitor users add or delete
                        $logData = [
                            "action" => "Update",
                            "table_name" => "form_via_form_main_forms",
                            "table_id" => $inserted_id,
                            "log_type" => "flowy_configuration_update",
                            "additional_data" => "Main forms monitor users updated, User ids=".$avalue,
                            "existing_entry" => null
                        ];
                        $this->ActivityLogModel->log_activity($logData);
                        #flowylog-end
                    }
                }
            }

            if (isset($_POST['selected_user_id'])) {
                foreach ($_POST['selected_user_id'] as $ukey => $uvalue) {
                    $mainUser = $key . '_' . $ukey;
                    if (is_array($_POST['connector']) && in_array($mainUser, $_POST['connector'])) {
                        //echo 'Main form approver, main_form_id:'.$key .' User_id: '.$uvalue;  echo '<br/><br/>';
                        $user_inserted_id = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $inserted_id, array('assigned_users' => $uvalue, 'user_group' => isset($_POST['user_group'][$ukey]) ? $_POST['user_group'][$ukey] : null, 'user_node' => $mainUser));
                        // @maulik@13082024#flowylog - main forms users add or delete
                        $logData = [
                            "action" => "Update",
                            "table_name" => "form_via_form_main_forms",
                            "table_id" => $inserted_id,
                            "log_type" => "flowy_configuration_update",
                            "additional_data" => "Main forms users updates, User ids=".$uvalue,
                            "existing_entry" => null
                        ];
                        $this->ActivityLogModel->log_activity($logData);
                        #flowylog-end
                    }
                }
            }


            /*if(isset($_REQUEST['fvf_main_form_id']) && $_REQUEST['fvf_main_form_id'] != ''){
                $this->Sitefunction->deleteData("form_via_form_sub_forms", "fvf_main_form_id", $inserted_id);
            }*/

            //echo "<pre>";
            //print_r($_POST['sub_form_name']);die();

            //OLD SUBFORM EDIT
            if (isset($_POST['sub_form_name_old']) && $_POST['sub_form_name_old']) {
                foreach ($_POST['sub_form_name_old'] as $skey => $svalue) {
                    //$subStrOld = $key.'_'.$skey;
                    $subFormID = $_POST['sub_form_name_id_old'][$skey];

                    //if(in_array($subStrOld, $_POST['connector'])){
                    //echo 'Sub Form Title: '.$svalue.'   ';
                    //echo $substr;  echo '<br/><br/>';

                    $control_number_subform_input = $control_number_subform[$skey];

                    $sub_form_update_dataArray = array(
                        "fvf_sub_form_name" => $svalue,
                        "control_number_subform" => $control_number_subform_input ? $control_number_subform_input : null,
                        "fvf_main_form_id" => $inserted_id,
                        "company_id" => $this->company_id,
                        "module_id" => $this->module_id,
                        "assigned_users" => '', //$_REQUEST['sub_assigned_user'][$key],
                        "approver_users" => '', //$_REQUEST['sub_approver_users'][$key],
                        "is_allow_multiple_audit" => 0,
                        "sub_node_no" => $skey,
                        "updated_at" => CURRENT_DATETIME
                    );

                    $array_arg_check = array("table" => "form_via_form_sub_forms", "fieldname" => "fvf_sub_form_name", "id" => $svalue, "fieldname2" => "fvf_main_form_id", "id2" => $inserted_id, "fieldnotequal" => "fvf_sub_form_id", "fieldnotid" => $subFormID);

                    $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

                    if ($already != '') {
                        $this->echoFlowyCommitError('Name is already exits subform. ' . $array_arg_check['fvf_sub_form_name']);
                    }

                    //$sub_form_update_dataArray['order_sequence'] = $this->FormViaFormSubModel->getOrderSequenceNumberSubForm($inserted_id);
                    $this->Sitefunction->updateData("form_via_form_sub_forms", "fvf_sub_form_id", $subFormID, $sub_form_update_dataArray);
                    //$sub_inserted_id = $this->Sitefunction->insertData("form_via_form_sub_forms",$sub_form_dataArray);
                    $sub_inserted_id = $subFormID;

                    ///
                    if (isset($_POST['selected_approver_id']) && $_POST['selected_approver_id']) {
                        foreach ($_POST['selected_approver_id'] as $subakey => $subavalue) {
                            //print_r($_POST['selected_approver_id']);
                            $subApp = $skey . '_' . $subakey;
                            if (is_array($_POST['connector']) && in_array($subApp, $_POST['connector'])) {
                                //echo 'Sub form approver, sub_form_id:'.$skey .' Approver_id: '.$subavalue;  echo '<br/><br/>';

                                $this->Sitefunction->updateData("form_via_form_sub_forms", "fvf_sub_form_id", $sub_inserted_id, array('approver_users' => $subavalue, 'approver_group' => isset($_POST['approver_group'][$subakey]) ? $_POST['approver_group'][$subakey] : null, 'approver_node' => $subApp));
                            }
                        }
                    }

                    foreach ($_POST['selected_user_id'] as $subukey => $subuvalue) {
                        $subUser = $skey . '_' . $subukey;
                        if (is_array($_POST['connector']) && in_array($subUser, $_POST['connector'])) {
                            //echo 'Sub form user, sub_form_id:'.$skey .' User_id: '.$subuvalue;  echo '<br/><br/>';

                            $this->Sitefunction->updateData("form_via_form_sub_forms", "fvf_sub_form_id", $sub_inserted_id, array('assigned_users' => $subuvalue, 'user_group' => isset($_POST['user_group'][$subukey]) ? $_POST['user_group'][$subukey] : null, 'user_node' => $subUser));
                        }
                    }
                    ///
                    //}
                }
            }

            //ADD Sub form
            if (isset($_POST['sub_form_name']) && $_POST['sub_form_name']) {
                foreach ($_POST['sub_form_name'] as $skey => $svalue) {

                    //$substr = $key.'_'.$skey;

                    //if(in_array($substr, $_POST['connector'])){
                    //echo 'Sub Form Title: '.$svalue.'   ';
                    //echo $substr;  echo '<br/><br/>';

                    $control_number_subform_input = $control_number_subform[$skey];

                    $sub_form_dataArray = array(
                        "fvf_sub_form_name" => $svalue,
                        "control_number_subform" => $control_number_subform_input ? $control_number_subform_input : null,
                        "fvf_main_form_id" => $inserted_id,
                        "company_id" => $this->company_id,
                        "module_id" => $module_id_new,
                        "assigned_users" => '', //$_REQUEST['sub_assigned_user'][$key],
                        "approver_users" => '', //$_REQUEST['sub_approver_users'][$key],
                        "is_allow_multiple_audit" => 0,
                        "sub_node_no" => $skey,
                        "created_at" => CURRENT_DATETIME,
                        "updated_at" => CURRENT_DATETIME
                    );

                    $array_arg_check = array("table" => "form_via_form_sub_forms", "fieldname" => "fvf_sub_form_name", "id" => $svalue, "fieldname2" => "fvf_main_form_id", "id2" => $inserted_id, "fieldnotequal" => null);

                    $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

                    if ($already != '') {
                        $this->echoFlowyCommitError('Name is already exits.');
                    }
                    $sub_form_dataArray['order_sequence'] = $this->FormViaFormSubModel->getOrderSequenceNumberSubForm($inserted_id);

                    $sub_inserted_id = $this->Sitefunction->insertData("form_via_form_sub_forms", $sub_form_dataArray);

                    ///
                    if (isset($_POST['selected_approver_id']) && $_POST['selected_approver_id']) {
                        foreach ($_POST['selected_approver_id'] as $subakey => $subavalue) {
                            //print_r($_POST['selected_approver_id']);
                            $subApp = $skey . '_' . $subakey;
                            if (is_array($_POST['connector']) && in_array($subApp, $_POST['connector'])) {
                                //echo 'Sub form approver, sub_form_id:'.$skey .' Approver_id: '.$subavalue;  echo '<br/><br/>';

                                $this->Sitefunction->updateData("form_via_form_sub_forms", "fvf_sub_form_id", $sub_inserted_id, array('approver_users' => $subavalue, 'approver_group' => isset($_POST['approver_group'][$subakey]) ? $_POST['approver_group'][$subakey] : null, 'approver_node' => $subApp));
                            }
                        }
                    }

                    if (isset($_POST['selected_user_id']) && $_POST['selected_user_id']) {
                        foreach ($_POST['selected_user_id'] as $subukey => $subuvalue) {
                            $subUser = $skey . '_' . $subukey;
                            if (is_array($_POST['connector']) && in_array($subUser, $_POST['connector'])) {
                                //echo 'Sub form user, sub_form_id:'.$skey .' User_id: '.$subuvalue;  echo '<br/><br/>';

                                $this->Sitefunction->updateData("form_via_form_sub_forms", "fvf_sub_form_id", $sub_inserted_id, array('assigned_users' => $subuvalue, 'user_group' => isset($_POST['user_group'][$subukey]) ? $_POST['user_group'][$subukey] : null, 'user_node' => $subUser));
                            }
                        }
                    }
                    ///

                    //}

                }
            }

            //@mitesh@25052026#FlowyChanges
            // Remove stale connectors that are no longer part of the committed flow
            if (isset($_POST['connector']) && is_array($_POST['connector'])) {
                $postedConnectorPairs = array();
                foreach (array_filter($_POST['connector']) as $postedConnector) {
                    $postedParts = explode('_', $postedConnector);
                    if (count($postedParts) >= 2) {
                        $postedConnectorPairs[] = $postedParts[0] . '_' . $postedParts[1];
                    }
                }
                if ($postedConnectorPairs) {
                    $existingConnectors = $this->Sitefunction->fetchData(
                        "form_via_form_node_connector",
                        array("fvf_main_form_id" => $inserted_id, "deleted_at" => "0000-00-00 00:00:00")
                    );
                    foreach ($existingConnectors as $existingConn) {
                        $existingPair = $existingConn->node1 . '_' . $existingConn->node2;
                        if (!in_array($existingPair, $postedConnectorPairs, true)) {
                            $this->db->where('fvf_node_connector_id', $existingConn->fvf_node_connector_id);
                            $this->db->delete('form_via_form_node_connector');
                        }
                    }
                }
            }
            //end@mitesh@25052026#FlowyChanges

            //UPDATE secondary form user and approver
            if (isset($_POST['secondary_form_name']) && $_POST['secondary_form_name']) {
                foreach ($_POST['secondary_form_name'] as $seckey => $secvalue) {

                    //@kiran@05082025-Bug :- Prevent adding Special Character via Copy-Paste
                    if($secvalue){
                        //$secvalue = str_replace("'", " ", $secvalue);
                        //@kiran@07112025 - Bug - QA - When we are using form name which includes single quote / double quotes, in this case workflow is getting crashed
                        $secvalue = str_replace(array("'", '"'), ' ', $secvalue);
                    }
                    //end@kiran
                    
                    ///
                    //@mitesh@25052026#FlowyChanges
                    $this->db->select('typeID');
                    $this->db->from('form_via_form_node_connector');
                    $this->db->where('fvf_main_form_id', $inserted_id);
                    $this->db->where('node2', $seckey);
                    $this->db->where('nodeName', 'secondary_form');
                    $this->db->where('typeID >', 0);
                    $this->db->order_by('fvf_node_connector_id', 'DESC');
                    $this->db->limit(1);
                    $getSecondaryFormIDConnector = $this->db->get()->row();
                    $secondaryFormID = $getSecondaryFormIDConnector->typeID ?? null;
                    if (!$secondaryFormID && !empty($_POST['secondary_form_typeid'][$seckey])) {
                        $secondaryFormID = (int) $_POST['secondary_form_typeid'][$seckey];
                    }
                    if (!$secondaryFormID || !$secvalue) {
                        continue;
                    }
                    //end@mitesh@25052026#FlowyChanges
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $secondaryFormID, array('fvf_main_form_name' => $secvalue));

                    if (isset($_POST['selected_approver_id']) && $_POST['selected_approver_id']) {
                        foreach ($_POST['selected_approver_id'] as $secakey => $secavalue) {
                            $secApp = $seckey . '_' . $secakey;
                            if (is_array($_POST['connector']) && in_array($secApp, $_POST['connector'])) {
                                $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $secondaryFormID, array('approver_users' => $secavalue, 'approver_group' => isset($_POST['approver_group'][$secakey]) ? $_POST['approver_group'][$secakey] : null, 'approver_node' => $secApp));
                            }
                        }
                    }

                    $this->saveSequentialApprover($_POST, 'secondary_form', $secondaryFormID, $seckey);

                    if (isset($_POST['selected_user_id']) && $_POST['selected_user_id']) {
                        foreach ($_POST['selected_user_id'] as $secukey => $secuvalue) {
                            $secUser = $seckey . '_' . $secukey;
                            if (is_array($_POST['connector']) && in_array($secUser, $_POST['connector'])) {
                                $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $secondaryFormID, array('assigned_users' => $secuvalue, 'user_group' => isset($_POST['user_group'][$secukey]) ? $_POST['user_group'][$secukey] : null, 'user_node' => $secUser));
                                // @maulik@13082024#flowylog - secondary forms users add or delete
                                $logData = [
                                    "action" => "Update",
                                    "table_name" => "form_via_form_main_forms",
                                    "table_id" => $secondaryFormID,
                                    "log_type" => "flowy_configuration_update",
                                    //@mitesh@25052026#FlowyChanges
                                    "additional_data" => "Secondary form named " . $secvalue . " users update, User ids=".$secuvalue,
                                    //end@mitesh@25052026#FlowyChanges
                                    "existing_entry" => null
                                ];
                                $this->ActivityLogModel->log_activity($logData);
                                #flowylog-end

                                //remove user from if block user list if remove assign user from form #vipin@12june2023
                                /*$if_block_data = $this->db->get_where('form_via_form_if_blocks',array('right_form_id' => $secondaryFormID))->result();

                                if(!empty($if_block_data)){
                                    foreach ($if_block_data as $value) {
                                        if(empty($value->if_block_users)){
                                            continue;
                                        }
                                        $new_if_block_users = array_intersect(explode(',', $secuvalue), explode(',', $value->if_block_users));
                                        $new_if_block_users = !empty($new_if_block_users) ? implode(',', $new_if_block_users) : null;
                                        $this->db->update('form_via_form_if_blocks',array('if_block_users' => $new_if_block_users),array('id'=>$value->id));
                                    }
                                }*/
                                //end remove user from if block user list if remove assign user from form

                            }
                        }
                    }
                }
            }

            //@kiran@23052024#informationForm - UPDATE Information form user and approver
            if (isset($_POST['information_form_name']) && $_POST['information_form_name']) {
                foreach ($_POST['information_form_name'] as $seckey => $secvalue) {
                    //@mitesh@25052026#FlowyChanges
                    $getSecondaryFormIDConnector = $this->Sitefunction->fetchDataSingleRow(
                        "form_via_form_node_connector",
                        array(
                            "fvf_main_form_id" => $inserted_id,
                            "node2"            => $seckey,
                            "nodeName"         => "information_form"
                        )
                    );
                    //end@mitesh@25052026#FlowyChanges
                    $informationFormID = $getSecondaryFormIDConnector->typeID ?? null;
                    //@kiran@07112025 - Bug - QA - When we are using form name which includes single quote / double quotes, in this case workflow is getting crashed
                    $secvalue = str_replace(array("'", '"'), ' ', $secvalue);
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $informationFormID, array('fvf_main_form_name' => $secvalue));
                    
                    // @maulik@12082024#flowylog-Information node name change
                        // $logData = [
                        //     "action" => "Update",
                        //     "table_name" => "form_via_form_main_forms",
                        //     "table_id" => $informationFormID,
                        //     "log_type" => "flowy_configuration_update",
                        //     "additional_data" => $getSecondaryFormIDConnector->nodeName." Name changed to ".$secvalue,
                        //     "existing_entry" => NULL
                        // ];
                        // $this->ActivityLogModel->log_activity($logData);
                    #flowylog-end
                }
            }
            //end@kiran@23052024

            //@mitesh@25052026#FlowyChanges
            // ── SECOND PASS: Fix any connector rows where left_node_id is still NULL ──
            $nullLeftConnectors = $this->db
                ->select('*')
                ->from('form_via_form_node_connector')
                ->where('fvf_main_form_id', $inserted_id)
                ->where('left_node_id IS NULL OR left_node_id = 0', null, false)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->get()->result();

            foreach ($nullLeftConnectors as $nlc) {
                $outputNodeID2 = $nlc->node1;
                $nodeType2 = isset($_POST['node'][$outputNodeID2]) ? $_POST['node'][$outputNodeID2] : null;
                if (!$nodeType2) continue;

                $leftNodeId2   = null;
                $leftNodeType2 = null;

                if ($nodeType2 == 'main_form') {
                    $leftNodeId2   = $inserted_id;
                    $leftNodeType2 = 'main_form';
                } elseif ($nodeType2 == 'secondary_form') {
                    $parentConn = $this->Sitefunction->fetchDataSingleRow(
                        "form_via_form_node_connector",
                        array("fvf_main_form_id" => $inserted_id, "node2" => $outputNodeID2, "nodeName" => "secondary_form")
                    );
                    $leftNodeId2   = $parentConn->typeID ?? null;
                    $leftNodeType2 = 'secondary_form';
                } elseif ($nodeType2 == 'sub_form') {
                    $parentSubForm = $this->Sitefunction->fetchDataSingleRow(
                        "form_via_form_sub_forms",
                        array("fvf_main_form_id" => $inserted_id, "sub_node_no" => $outputNodeID2)
                    );
                    $leftNodeId2   = $parentSubForm->fvf_sub_form_id ?? null;
                    $leftNodeType2 = 'sub_form';
                }

                if ($leftNodeId2) {
                    $this->db->where('fvf_node_connector_id', $nlc->fvf_node_connector_id);
                    $this->db->update('form_via_form_node_connector', array(
                        'left_node_id'   => $leftNodeId2,
                        'left_node_type' => $leftNodeType2
                    ));
                }
            }
            // ── END SECOND PASS ──

            // ── RESEQUENCE secondary forms in topological order ──
            $this->_resequenceSecondaryForms($inserted_id);
            // ── END RESEQUENCE ──
            //end@mitesh@25052026#FlowyChanges

            //echo '<pre>';print_r($_POST);die();
            //MainForm Check
            //$this->Sitefunction->fetchData("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "node1"=>$key));
            $updateConnectorData = array("left_node_id" => $inserted_id, "left_node_type" => 'main_form');
            $this->db->where('fvf_main_form_id', $inserted_id);
            $this->db->where('node1', $main_form_node);
            $this->db->update('form_via_form_node_connector', $updateConnectorData);
            //die();
            //Devaiation Process
            $deviationData = $this->Sitefunction->fetchData("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "nodeName" => "deviation"));
            if ($deviationData) { //212
                foreach ($deviationData as $devKey => $deviationValue) {

                    //code_changes
                    $rightNodeIDArr = array();
                    //code_changes

                    $rightNode = $deviationValue->node2; //2
                    $innerNode = $this->Sitefunction->fetchData("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node1" => $rightNode));
                    if ($innerNode) { //214
                        foreach ($innerNode as $innKey => $innValue) {
                            //Leftnode
                            //if(($deviationValue->left_node_id == '' || $deviationValue->left_node_id == NULL) ){
                            $leftNodeno = $deviationValue->node1;
                            $leftNodeData = $this->Sitefunction->fetchData("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node2" => $leftNodeno));
                            $leftNodeID = $leftNodeno;
                            $leftNodeName = $leftNodeData[0]->nodeName;
                            if ($leftNodeData[0]->nodeName == 'sub_form') {
                                $leftSubFormData = $this->Sitefunction->fetchData("form_via_form_sub_forms", array("fvf_main_form_id" => $inserted_id, "sub_node_no" => $leftNodeno));
                                $leftNodeID = $leftSubFormData[0]->fvf_sub_form_id;
                            }
                            if ($leftNodeData[0]->nodeName == 'secondary_form') {
                                $leftNodeID = $leftNodeData[0]->typeID;
                            }

                            if ($leftNodeData[0]->nodeName == 'deviation') {
                                $leftNodeID = $leftNodeData[0]->left_node_id;
                                $leftNodeName = $leftNodeData[0]->left_node_type;
                            }

                            if (count($leftNodeData) > 0) {
                                $leftConnectorData = array("left_node_id" => $leftNodeID, "left_node_type" => $leftNodeName);
                                $this->Sitefunction->updateData("form_via_form_node_connector", "fvf_node_connector_id", $deviationValue->fvf_node_connector_id, $leftConnectorData);
                            }

                            //}

                            //right node value
                            $rightConnectorData = array("right_node_type" => $innValue->nodeName);
                            $rightNodeID = $innValue->node2; //4
                            if ($innValue->nodeName == 'sub_form') {
                                $subFormData = $this->Sitefunction->fetchData("form_via_form_sub_forms", array("fvf_main_form_id" => $inserted_id, "sub_node_no" => $innValue->node2));

                                //code_commented
                                //$rightNodeID = $subFormData[0]->fvf_sub_form_id;
                                //code_changes
                                $rightNodeIDArr[] = $subFormData[0]->fvf_sub_form_id;
                            }

                            if ($innValue->nodeName == 'deviation') {
                                $rightConnectorData['next_connector_id'] = $innValue->fvf_node_connector_id;

                                //update right_node_id as a subform_id instead of deviation node number, for muliple if statement
                                $getNxtSubNode = $this->Sitefunction->fetchData("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node1" => $innValue->node2));
                                if ($getNxtSubNode) {
                                    foreach ($getNxtSubNode as $nsubKey => $nsubValue) {
                                        if ($nsubValue->nodeName == 'sub_form') {
                                            $multiIfSubFormData = $this->Sitefunction->fetchData("form_via_form_sub_forms", array("fvf_main_form_id" => $inserted_id, "sub_node_no" => $nsubValue->node2));

                                            //code_commneted
                                            //$rightNodeID = $multiIfSubFormData[0]->fvf_sub_form_id; 

                                            //code_chnages
                                            $rightNodeIDArr[] = $subFormData[0]->fvf_sub_form_id;
                                        }
                                    }
                                }
                                //End multi if update
                            }
                            $rightConnectorData['right_node_id'] = implode(",", $rightNodeIDArr);

                            $this->Sitefunction->updateData("form_via_form_node_connector", "fvf_node_connector_id", $deviationValue->fvf_node_connector_id, $rightConnectorData);
                            // @maulik@13082024#flowylog-Add new node
                                $logData = [
                                    "action" => "update",
                                    "table_name" => "form_via_form_node_connector",
                                    "table_id" => $deviationValue->fvf_node_connector_id,
                                    "log_type" => "flowy_configuration_update",
                                    "additional_data" => $leftNodeData->nodeName . " node added",
                                    "existing_entry" => null
                                ];
                                $this->ActivityLogModel->log_activity($logData);
                            #flowylog-end
                        }
                    }
                }
            }

            //@kiran@01072024#botApiImplementation
            if ($_POST['bot']) {
                foreach($_POST['bot'] as $nodeKey => $value){
                    $findConnector = $this->Sitefunction->fetchData("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id,"node2"=>$nodeKey,"nodeName"=>"bot"))[0] ?? false;
                    if($findConnector):
                        $botData = [];
                        $name = $value;
                        $botUrl = trim($_POST['bot_url'][$nodeKey] ?? '');
                        $botData['bot_name'] = $name;
                        $botData['bot_url'] = $botUrl;
                        $botData['bot_conf'] = $_POST['bot_conf'][$nodeKey];
                        $botData['bot_note'] = $_POST['bot_note'][$nodeKey];
                        $botData['form_id'] = $findConnector->left_node_id;
                        $botData["updated_at"] = CURRENT_DATETIME;
                        $botExitsData = $this->Sitefunction->fetchData("bot_configurations",["form_id"=>$findConnector->left_node_id,"modules_url_id"=>null,"deleted_at"=>null])[0] ?? false;
                        if($botExitsData):
                            $this->Sitefunction->updateData("bot_configurations","id",$botExitsData->id,$botData);
                            // @maulik@13082024#flowylog - main forms users add or delete
                                $logData = [
                                    "action" => "Update",
                                    "table_name" => "bot_configurations",
                                    "table_id" => $botExitsData->id,
                                    "log_type" => "flowy_configuration_update",
                                    "additional_data" => "Changes in bot ".$name." node",
                                    "existing_entry" => null
                                ];
                                $this->ActivityLogModel->log_activity($logData);
                            #flowylog-end
                        else:
                            $botData["created_at"] = CURRENT_DATETIME;
                            $this->Sitefunction->insertData("bot_configurations",$botData);
                            // @maulik@13082024#flowylog - main forms users add or delete
                                $logData = [
                                    "action" => "Insert",
                                    "table_name" => "bot_configurations",
                                    "table_id" => $findConnector->fvf_node_connector_id ?? 0,
                                    "log_type" => "flowy_configuration_update",
                                    "additional_data" => "Bot Node " .$name. " added",
                                    "existing_entry" => null
                                ];
                                $this->ActivityLogModel->log_activity($logData);
                            #flowylog-end
                        endif;
                    endif;
                }
            }
            //End@kiran@01072024#botApiImplementation

            //@mitesh@25052026#FlowyChanges
            // Soft-delete secondary forms removed from the flow; keep only forms in this commit
            $activeSecondaryFormIds = $this->_getActiveSecondaryFormIdsFromCommit($inserted_id);
            $this->_softDeleteOrphanedSecondaryForms($inserted_id, $activeSecondaryFormIds);
            //end@mitesh@25052026#FlowyChanges

            //Subform Process
            /*$subFormData = $this->Sitefunction->fetchData("form_via_form_node_connector",array("fvf_main_form_id"=>$inserted_id, "nodeName"=>"sub_form"));
            if($subFormData){
                foreach ($subFormData as $subFormKey => $subFormValue) {
                    //Leftnode
                    if($subFormValue->left_node_id == '' || $subFormValue->left_node_id == NULL){

                    }

                    //Rightnode
                    if($subFormValue->right_node_id == '' || $subFormValue->right_node_id == NULL){
                                                
                    }
                }
            }*/

            $this->db->trans_commit();
        }

        //$url = $_SERVER['HTTP_REFERER'];
        /*$flowdata = $this->input->post("flowdata");
        $workflow_thumb = $this->input->post("workflow_thumb");

        if($workflow_thumb){
            $workflow_thumb = substr(explode(";",$workflow_thumb)[1], 7);
            $target=$checksheet_id.'.png';
            @file_put_contents('uploads/checksheet/'.$target, base64_decode($workflow_thumb));
            $insert_array['workflow_thumb']=$target;
        }
        die();
        */
        //redirect($_SERVER['HTTP_REFERER'],'refresh');
    }   

    public function updateFormStyle()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $is_section_wise_audit = $this->input->post("is_section_wise_audit");
        $dashboard_style = $this->input->post("dashboard_style");
        $dataArray = array();
        if (!empty($fvf_main_form_id)) {
            $dataArray["is_section_wise_audit"] = $is_section_wise_audit ? 1 : 0;
            $dataArray["fvf_main_form_style"] = $dashboard_style ? $dashboard_style : 1;
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $dataArray);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }
        $this->redirectBackToGuiFlow($fvf_main_form_id, 'refresh');
    }

    public function formViaFormMainRemoveNode()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        
        $node1 = $this->input->post('node1');
        $node2 = $this->input->post('node2');
        $fvf_main_form_id = $this->input->post('fvf_main_form_id');
        //@mitesh@25052026#FlowyChanges
        $disconnect_only = $this->input->post('disconnect_only');
        //end@mitesh@25052026#FlowyChanges

        //echo 'nodel '.$node1.' ,node2: '.$node2;die();
        $connectorData = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array('fvf_main_form_id' => $fvf_main_form_id, 'node1' => $node1, 'node2' => $node2));

        if ($connectorData) {
            if ($connectorData->nodeName == 'users') {
                if ($connectorData->left_node_type == 'main_form') {
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array('user_node' => NULL, 'assigned_users' => NULL));
                } else if ($connectorData->left_node_type == 'secondary_form') {
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $connectorData->typeID, array('user_node' => NULL, 'assigned_users' => NULL));
                } else {
                    $this->db->where('fvf_main_form_id', $fvf_main_form_id);
                    $this->db->where('sub_node_no', $connectorData->node1);
                    $this->db->update("form_via_form_sub_forms", array('user_node' => NULL, 'assigned_users' => NULL));
                }
            }
            if ($connectorData->nodeName == 'approvers') {
                if ($connectorData->left_node_type == 'main_form') {
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array('approver_node' => NULL, 'approver_users' => NULL));
                } else if ($connectorData->left_node_type == 'secondary_form') {
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $connectorData->typeID, array('approver_node' => NULL, 'approver_users' => NULL));
                } else {
                    $this->db->where('fvf_main_form_id', $fvf_main_form_id);
                    $this->db->where('sub_node_no', $connectorData->node1);
                    $this->db->update("form_via_form_sub_forms", array('approver_node' => NULL, 'approver_users' => NULL));
                }
            }
            //soft deleting relationship table entries for sub form deletion.
            if ($connectorData->nodeName == 'sub_form') {
                /*$this->db->where('fvf_main_form_id',$fvf_main_form_id);
                $this->db->where('sub_node_no',$node2);
                $this->db->update("form_via_form_sub_forms",array('deleted_at'=>CURRENT_DATETIME));  */

                $getSubFormData = $this->Sitefunction->fetchDataSingleRow("form_via_form_sub_forms", array('fvf_main_form_id' => $fvf_main_form_id, 'sub_node_no' => $node2));
                $subForm = $getSubFormData->fvf_sub_form_id;
                $deleteUp = array("deleted_at" => CURRENT_DATETIME);
                $delete_time = CURRENT_DATETIME;
                $this->Sitefunction->updateData("form_via_form_sub_forms", "fvf_sub_form_id", $subForm, $deleteUp);
                $this->Sitefunction->updateData("form_via_form_sub_fields", "fvf_sub_form_id", $subForm, $deleteUp);
                $this->db->query("UPDATE form_via_form_sub_field_options fsfo
                                 JOIN form_via_form_sub_fields fsf 
                                 ON fsfo.fvf_sub_field_id = fsf.fvf_sub_field_id
                                 SET fsfo.deleted_at='" . $delete_time . "'
                                 WHERE fsf.fvf_sub_form_id =" . $subForm);

                $this->db->query("UPDATE form_via_form_sub_audits fsa
                    JOIN form_via_form_sub_forms fsf
                    ON fsa.fvf_sub_form_id = fsf.fvf_sub_form_id
                    SET fsa.deleted_at='" . $delete_time . "'
                    WHERE fsf.fvf_sub_form_id =" . $subForm);

                $this->db->query("UPDATE form_via_form_sub_audit_answers fsa
                    JOIN form_via_form_sub_forms fsf
                    ON fsa.fvf_sub_form_id = fsf.fvf_sub_form_id
                    SET fsa.deleted_at='" . $delete_time . "'
                    WHERE fsf.fvf_sub_form_id =" . $subForm);
            }
            //remove secodary form from main form table
            //soft delete relationship entries from table on secondary form deletion
            //@mitesh@25052026#FlowyChanges
            if ($connectorData->nodeName == 'secondary_form' && $connectorData->typeID && !$disconnect_only) {
                $this->_softDeleteSecondaryFormData($connectorData->typeID, $connectorData->fvf_main_form_id, $connectorData->node2);
            }
            //end@mitesh@25052026#FlowyChanges

            //@kiran@15092023 - Action-node-remove
            if ($connectorData->nodeName == 'action' && $connectorData->left_node_id) {
                //Form-level action
                $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $connectorData->left_node_id, ["fvfmain_workflow_users" => "", "updated_at" => CURRENT_DATETIME]);
                //Question-level
                $update_q = array("fvf_main_field_workflow_is_volunteer" => '', "fvf_main_field_workflow_users" => '', "fvf_main_field_workflow_targetdate" => '', "updated_at" => CURRENT_DATETIME);
                $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_form_id", $connectorData->left_node_id, $update_q);
                //Answer-level
                $this->Sitefunction->deleteData("form_via_form_action_node_conditions", "left_form_id", $connectorData->left_node_id);
                //Option-level
                $this->db->query("UPDATE form_via_form_main_field_options mfo
                    JOIN form_via_form_main_fields mf
                    ON mfo.fvf_main_field_id = mf.fvf_main_field_id
                    SET fvfmain_optionworkflow_users = ''
                    WHERE mf.fvf_main_form_id =" . $connectorData->left_node_id);
            }
            //End@kiran@15092023

            //@kiran@31052024#informationForm - Delete Information node
            if ($connectorData->nodeName == 'information_form' && $connectorData->typeID) {
                $infoForm = $connectorData->typeID;
                $deleteUp = array("deleted_at" => CURRENT_DATETIME);
                $deleteUpForm = array("deleted_at" => CURRENT_DATETIME,"is_informationform"=> 0);
                $delete_time = CURRENT_DATETIME;
                if($infoForm)
                {
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $infoForm, $deleteUpForm);
                    $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_main_form_id", $infoForm, $deleteUp);
                    $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_form_id", $infoForm, $deleteUp);
                    $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_form_id", $infoForm, $deleteUp);
                    $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_form_id", $infoForm, $deleteUp);

                    //@mitesh@16122025#ProcessQueueForFvfCombined
                    $this->Sitefunction->addQueueForDeleteCompany($infoForm,'main_form_id');
                    //end@mitesh@16122025#ProcessQueueForFvfCombined
                    
                    $this->db->query("UPDATE form_via_form_main_field_options mfo
                        JOIN form_via_form_main_fields mf
                        ON mfo.fvf_main_field_id = mf.fvf_main_field_id
                        SET mfo.deleted_at='" . $delete_time . "'
                        WHERE fvf_main_form_id =" . $infoForm);
                    // $this->db->query("UPDATE form_via_form_main_fields_opt_questions fmoq
                    //     JOIN form_via_form_main_fields fmf 
                    //     ON fmoq.question_id = fmf.fvf_main_field_id
                    //     SET fmoq.deleted_at='" . $delete_time . "'
                    //     WHERE fvf_main_form_id =" . $infoForm);
                    // $this->db->query("UPDATE form_via_form_main_fields_opt_question_options mfoqo
                    //     JOIN form_via_form_main_fields_opt_questions fmoq
                    //     ON mfoqo.opt_question_id = fmoq.opt_question_id
                    //     JOIN form_via_form_main_fields fmf 
                    //     SET mfoqo.deleted_at='" . $delete_time . "'
                    //     WHERE fvf_main_form_id =" . $infoForm);
                    // $this->db->query("UPDATE form_via_form_main_opt_quest_audits moqa
                    //     JOIN  form_via_form_main_audit_answers maa
                    //     ON moqa.fvf_main_ans_id = maa.fvf_main_ans_id
                    //     SET moqa.deleted_at='" . $delete_time . "'
                    //     WHERE fvf_main_form_id =" . $infoForm);
                }
            }
            //end@kiran@31052024#informationForm

            //@kiran@08072024#botApiImplementation - Delete Bot node
            if ($connectorData->nodeName == 'bot') {
                // $this->db->query("DELETE FROM bot_configurations WHERE form_id = {$connectorData->left_node_id} AND modules_url_id IS NULL");
                $this->db->query("UPDATE bot_configurations SET deleted_at = NOW() WHERE form_id = {$connectorData->left_node_id} AND modules_url_id IS NULL");
                // @maulik@12082024#flowylog-Node delete logs from flovy
                $logData = [
                    "action" => "Delete",
                    "table_name" => "bot_configurations",
                    "table_id" => $connectorData->fvf_node_connector_id,
                    "log_type" => "flowy_configuration_delete",
                    // "additional_data" => $connectorData->nodeName . " node named " . $connectorData->typeName . " deleted, fvf_node_connector_id=" . $connectorData->fvf_node_connector_id,
                    "additional_data" => $connectorData->nodeName . " node deleted, fvf_node_connector_id=" . $connectorData->fvf_node_connector_id,
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                #flowylog-end
            }
            //end@kiran@31052024#botApiImplementation

            //@kiran@12062025 - Delete non-conformity node //If non-conformity node is deleted then delete all the conditions related to it
            if ($connectorData->nodeName == 'non-conformity' && $connectorData->left_node_id) {
                //Delete Form-level non-conformity conditions
                $this->db->query("DELETE FROM form_via_form_processcate_conditions WHERE left_form_id = {$connectorData->left_node_id} AND form_id = {$connectorData->fvf_main_form_id} AND process_type = 2");
                //Option-level
                $this->db->query("UPDATE form_via_form_main_field_options mfo
                    JOIN form_via_form_main_fields mf
                    ON mfo.fvf_main_field_id = mf.fvf_main_field_id
                    SET is_process_termination = NULL
                    WHERE mf.fvf_main_form_id =" . $connectorData->left_node_id);
            }
            //End@kiran@12062025

            //echo '<pre>'; print_r($connectorData);die();
            $this->db->where('fvf_main_form_id', $fvf_main_form_id);
            $this->db->where('node1', $node1);
            $this->db->where('node2', $node2);
            //$this->db->update("form_via_form_node_connector",array('deleted_at'=>CURRENT_DATETIME));
            $this->db->delete("form_via_form_node_connector");

            // @maulik@12082024#flowylog-Node delete logs from flovy
            $logData = [
                "action" => "Delete",
                "table_name" => "form_via_form_node_connector",
                "table_id" => $connectorData->fvf_node_connector_id,
                "log_type" => "flowy_configuration_delete",
                // "additional_data" => $connectorData->nodeName . " node named " . $connectorData->typeName . " deleted, fvf_node_connector_id=" . $connectorData->fvf_node_connector_id,
                "additional_data" => $connectorData->nodeName . " node deleted, fvf_node_connector_id=" . $connectorData->fvf_node_connector_id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #flowylog-end
        }

        echo $this->security->get_csrf_hash();
    }

    public function mainFormAccessQrcode()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 1 : 0;
        if ($id) {
            $statusData = array("is_fvfmain_only_access_qrcode" => $statusType, "updated_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $statusData);
        }
    }

    public function mainFormAccessCalendar()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 1 : 0;
        if ($id) {
            $statusData = array("is_schedule_audit_form" => $statusType, "updated_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $statusData);
        }
    }

    public function cronjobStatusAction()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 1 : 0;
        if ($id) {
            $statusData = array("cronjob_status" => $statusType);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $statusData);
        }
    }

    /* @shraddha@03062024 - Update- Check sheet display status */
    public function checkSheetDisplayStatus()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        
        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 1 : 0;
        if ($id) {
            $statusData = array("fvf_main_form_status" => $statusType);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $statusData);
        }
    }//End Shraddha code
    
    public function cronjobSetting()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $cronjob_ncremainder_time = $this->input->post("cronjob_ncremainder_time");
        if ($fvf_main_form_id) {
            $statusData = array("cronjob_ncremainder_time" => $cronjob_ncremainder_time);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $statusData);
        }
        $this->redirectBackToGuiFlow($fvf_main_form_id);
    }

    public function subformStatusAction()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        
        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 0 : 1;
        if ($id) {
            $statusData = array("fvf_sub_form_status" => $statusType);
            $this->Sitefunction->updateData("form_via_form_sub_forms", "fvf_sub_form_id", $id, $statusData);
            #ActivityLog-start
            $logData = [
                "action" => "update",
                "table_name" => "form_via_form_sub_forms",
                "table_id" => $id,
                "log_type" => 'sub_form_status_change',
                "additional_data" => "fvf_sub_form_status changed to $status",
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
    }

    public function updateformStatusAction_Detail()
    {

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_section_id = $this->input->post("fvf_section_id");
        $userid = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $status = $this->input->post("status");
        $statusType = ($status == 'true') ? 1 : 0;
        if ($fvf_main_form_id) {


            $dataArray["open_url_status"] = $statusType;
            $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $fvf_section_id, $dataArray);

            /* QR code*/
            $qrdata = array("fvf_main_form_id" => $fvf_main_form_id, "userid" => $userid);
            $url_str = $fvf_main_form_id . '?fvf_section_id=' . $fvf_section_id . '&user_id=' . $userid . '&module_id=' . $module_id . '&company_id=' . $company_id . '&user_role=' . $user_role;
            $encode_url = base64_encode($url_str);

            $qrdata['nc_form_open_url'] = base_url() . '/admin/web/formviaform/openurl/' . $encode_url;

            $openurl_qr_code = $this->ChecksheetModel->generateFormQRCode($qrdata);
            $update_qr = array("openurl_qr_code" => $openurl_qr_code, "nc_form_open_url" => $qrdata['nc_form_open_url']);


            $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $fvf_section_id, $update_qr);

            $data = array();
            if ($statusType == true) {
                $data['status'] = true;
                //$data['in_url'] = $openurl_qr_code;
                //$data['qr_code_url'] = $qrdata['nc_form_open_url']; 
                $data['qr_code_url'] = $openurl_qr_code;
                $data['in_url'] = $qrdata['nc_form_open_url'];


                echo json_encode($data);
                die();
            } else {

                $data['status'] = false;
                $data['qr_code_url'] = '';
                echo json_encode($data);
                die();
            }
            /* QR End*/
        }
    }

    //@pravesh@24052024 - Workflow Update status
    public function updateformStatus17062024(){ 
        $fvf_main_form_id = $this->input->get("fvf_main_form_id"); 
        $status = $this->input->get("status");
        if($status=='approve' || $status=='reject'){
            if($status=='approve'){
                $data = array('workflow_approve_status'=>1);
            }else{
                $data = array('workflow_approve_status'=>2);
            }
            return $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$data);
        }else{
            return 0;
        }
    }
    //@maulik@17062024 - Workflow Update status
    public function updateformStatus(){ 

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->get("fvf_main_form_id"); 
        $status = $this->input->get("status");
        $data = array('workflow_approve_status'=>$status);
        
        $currentRow = $this->Sitefunction->fetchDataSingleRow('form_via_form_main_forms', array('fvf_main_form_id'=>$fvf_main_form_id),['workflow_approve_status']);

        #ActivityLog-start @mitesh@10012025
        $logData = [
            "action"=>"update",
            "table_name"=>"form_via_form_main_forms",
            "table_id"=>$fvf_main_form_id,
            "log_type"=>'workflow_approval',
            "existing_entry"=>json_encode($currentRow),
            "additional_data"=>"Current Status = ".$currentRow->workflow_approve_status.", Updated Status = ".$status
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        return $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$data);
    }

    public function updateformStatusAction(){
        
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_section_id = $this->input->post("fvf_section_id");
        $userid = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $status = $this->input->post("status");
        $statusType = ($status == 'true') ? 1 : 0;
        if ($fvf_main_form_id) {


            $dataArray["open_url_status"] = $statusType;
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $dataArray);
            //$this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $fvf_section_id, $dataArray);

            /* QR code*/
            $qrdata = array("fvf_main_form_id" => $fvf_main_form_id, "userid" => $userid);
            $url_str = $fvf_main_form_id . '?user_id=' . $userid . '&module_id=' . $module_id . '&company_id=' . $company_id . '&user_role=' . $user_role;
            $encode_url = base64_encode($url_str);

            //@kiran@19102023 - Encode / issue resolved
            $encode_url = str_replace('/', '_', $encode_url);

            //https://dev.dfos.co/app/admin/web/formviaform/main/formfields/3538 
            //$qrdata['nc_form_open_url'] = base_url().'/admin/web/formviaform/openurl/'.$encode_url; 
            $qrdata['nc_form_open_url'] = base_url() . '/admin/web/formviaform/openurl/' . $encode_url;
            // @maulik@06-06-2024 - append is_open_url parameter
            if ($statusType == 1) {
                $qrdata['nc_form_open_url'] .= '?is_open_url=1';
            }
            $openurl_qr_code = $this->ChecksheetModel->generateFormQRCode($qrdata);
            $update_qr = array("openurl_qr_code" => $openurl_qr_code, "nc_form_open_url" => $qrdata['nc_form_open_url']);

            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_qr);
            //$this->Sitefunction->updateData("form_via_form_main_sections","fvf_section_id",$fvf_section_id,$update_qr);

            $data = array();
            if ($statusType == true) {
                $data['status'] = true;
                //$data['in_url'] = $openurl_qr_code;
                //$data['qr_code_url'] = $qrdata['nc_form_open_url']; 
                $data['qr_code_url'] = $openurl_qr_code;
                $data['in_url'] = $qrdata['nc_form_open_url'];


                echo json_encode($data);
                die();
            } else {

                $data['status'] = false;
                $data['qr_code_url'] = '';
                echo json_encode($data);
                die();
            }
            /* QR End*/
        }
    }

    public function updateRedirectionStatus()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $status = $this->input->post("status");
        $statusType = ($status == 'true') ? 1 : 0;
        $redirectionURL = $this->input->post("redirectionURL");
        $response = array('status' => 'error', 'message' => 'An error occurred.');

        // Prepare the data array to update
        $dataArray = array(
            "is_redirection_url" => $statusType
        );

        // If redirection URL is provided, process it
        if ($redirectionURL) {
            // Check if the URL already has 'is_open_url=1'
            if (strpos($redirectionURL, 'is_open_url=1') === false) {
                // Check if the URL already has query parameters
                if (strpos($redirectionURL, '?') !== false) {
                    // Append using '&' if there are existing query parameters
                    $redirectionURL .= '&is_open_url=1';
                } else {
                    // Append using '?' if there are no existing query parameters
                    $redirectionURL .= '?is_open_url=1';
                }
            }
            
            // Add the processed URL to the data array
            $dataArray["nc_form_redirect_url"] = $redirectionURL;
        }

        // Update the database with the prepared data array
        if ($fvf_main_form_id) {
            if ($this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $dataArray)) {
                $response['status'] = 'success';
                $response['message'] = 'Record updated successfully.';
            } else {
                $response['message'] = 'Failed to update the record.';
            }
        } else {
            $response['message'] = 'Invalid form ID.';
        }

        echo json_encode($response);
    }

    public function addUniqueNumber()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $form_unique_number = $this->input->post("form_unique_number");

        if (!$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'Form-Id Can not be blank. Please try again.');
            $this->redirectBackToGuiFlow();
        }

        /* @kiran Already check Form number unique disabled 10-04-2023*/
        /*$qcheck = $this->db->query("SELECT form_unique_number FROM form_via_form_main_forms WHERE deleted_at = '0000-00-00 00:00:00' AND form_unique_number LIKE '".$form_unique_number."' AND fvf_main_form_id != $fvf_main_form_id AND module_id = ".$this->module_id."");
        $already = $qcheck->num_rows() > 0 ? $qcheck->row() : "";

        if($already){
            $this->session->set_flashdata('error', 'Unique Number is already exits.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
        }*/

        $statusData = array("form_unique_number" => $form_unique_number);
        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $statusData);

        $this->session->set_flashdata('success', 'Unique Number updated.');
        $this->redirectBackToGuiFlow($fvf_main_form_id);
    }

    public function fun_detail()
    {

        $inserted_id = 2755;

        $deviationData = $this->Sitefunction->fetchData("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "nodeName" => "deviation"));

        //echo count($deviationData); die;  
        if ($deviationData) {

            foreach ($deviationData as $devKey => $deviationValue) {


                //code_added
                $rightNodeIDArr = array();
                //code_added


                $rightNode = $deviationValue->node2;
                $innerNode = $this->Sitefunction->fetchData("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node1" => $rightNode));
                if ($innerNode) {

                    foreach ($innerNode as $innKey => $innValue) {

                        if (($deviationValue->left_node_id == '' || $deviationValue->left_node_id == NULL)) {

                            $leftNodeno = $deviationValue->node1;
                            $leftNodeData = $this->Sitefunction->fetchData("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node2" => $leftNodeno));
                            $leftNodeID = $leftNodeno;
                            $leftNodeName = $leftNodeData[0]->nodeName;
                            if ($leftNodeData[0]->nodeName == 'sub_form') {
                                $leftSubFormData = $this->Sitefunction->fetchData("form_via_form_sub_forms", array("fvf_main_form_id" => $inserted_id, "sub_node_no" => $leftNodeno));
                                $leftNodeID = $leftSubFormData[0]->fvf_sub_form_id;
                            }

                            if ($leftNodeData[0]->nodeName == 'deviation') {
                                $leftNodeID = $leftNodeData[0]->left_node_id;
                                $leftNodeName = $leftNodeData[0]->left_node_type;
                            }

                            $leftConnectorData = array("left_node_id" => $leftNodeID, "left_node_type" => $leftNodeName);
                            $this->Sitefunction->updateData("form_via_form_node_connector", "fvf_node_connector_id", $deviationValue->fvf_node_connector_id, $leftConnectorData);
                        }


                        //echo "entering here"; die;


                        //right node value
                        $rightConnectorData = array("right_node_type" => $innValue->nodeName);
                        //print_r( $rightConnectorData); die;  //subform

                        $rightNodeID = $innValue->node2; //4
                        //print_r( $rightNodeID); die; //4 5 in foreach
                        if ($innValue->nodeName == 'sub_form') {
                            $subFormData = $this->Sitefunction->fetchData("form_via_form_sub_forms", array("fvf_main_form_id" => $inserted_id, "sub_node_no" => $innValue->node2));

                            //echo "<pre>"; print_r($subFormData); die; 
                            //$rightNodeID = $subFormData[0]->fvf_sub_form_id;
                            $rightNodeIDArr[] = $subFormData[0]->fvf_sub_form_id;
                            //$rightNodeID = implode(",",$multiIfSubFormData);      
                        }




                        if ($innValue->nodeName == 'deviation') {
                            $rightConnectorData['next_connector_id'] = $innValue->fvf_node_connector_id;

                            //update right_node_id as a subform_id instead of deviation node number, for muliple if statement
                            $getNxtSubNode = $this->Sitefunction->fetchData("form_via_form_node_connector", array("fvf_main_form_id" => $inserted_id, "node1" => $innValue->node2));
                            if ($getNxtSubNode) {
                                foreach ($getNxtSubNode as $nsubKey => $nsubValue) {
                                    if ($nsubValue->nodeName == 'sub_form') {
                                        $multiIfSubFormData = $this->Sitefunction->fetchData("form_via_form_sub_forms", array("fvf_main_form_id" => $inserted_id, "sub_node_no" => $nsubValue->node2));

                                        $rightNodeID = $multiIfSubFormData[0]->fvf_sub_form_id;
                                    }
                                }
                            }
                            //End multi if update
                        }
                    } //end of foreach


                    $rightConnectorData['right_node_id'] = implode(",", $rightNodeIDArr);

                    $this->Sitefunction->updateData("form_via_form_node_connector", "fvf_node_connector_id", $deviationValue->fvf_node_connector_id, $rightConnectorData);
                } //end of if 
            } //end of for each 
        } //end of if
    }

    public function secondaryformStatusAction()
    {
        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 0 : 1;
        if ($id) {
            $statusData = array("fvf_main_form_status" => $statusType);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $statusData);
            #ActivityLog-start
            $logData = [
                "action" => "update",
                "table_name" => "form_via_form_main_forms",
                "table_id" => $id,
                "log_type" => 'secondary_form_status_change',
                "additional_data" => "fvf_main_form_status changed to $status",
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
    }

    //@kiran@25122023
    public function checksheetSettingStore()
    {   
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_form_style = $this->input->post("fvf_main_form_style");

        // @mitesh@08052026#AuditScreenSettings
        $show_preview_button = $this->input->post("show_preview_button");
        $show_save_as_draft_button = $this->input->post("show_save_as_draft_button");
        $show_clear_button = $this->input->post("show_clear_button");
        $show_cancel_button = $this->input->post("show_cancel_button");
        $submit_button_label = $this->input->post("submit_button_label");
        $save_as_draft_button_label = $this->input->post("save_as_draft_button_label");
        // end@mitesh@08052026#AuditScreenSettings

        if (!$fvf_main_form_id) {
            $this->redirectBackToGuiFlow();
        }

        // @mitesh@08052026#AuditScreenSettings
        $update_data = array(
            "fvf_main_form_style" => $fvf_main_form_style,
            "show_preview_button" => $show_preview_button?1:0,
            "show_save_as_draft_button" => $show_save_as_draft_button?1:0,
            "show_clear_button" => $show_clear_button?1:0,
            "show_cancel_button" => $show_cancel_button?1:0,
            "submit_button_label" => !empty(trim($submit_button_label)) ? trim($submit_button_label) : 'Submit',
            "save_as_draft_button_label" => !empty(trim($save_as_draft_button_label)) ? trim($save_as_draft_button_label) : 'Save as draft'
        );

        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_data);
        $this->redirectBackToGuiFlow($fvf_main_form_id);
    }

    // @maulik@27012025 ## is_allow_share_report
    public function isAllowShareReport()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 1 : 0;
        if ($id) {
            $statusData = array("is_allow_share_report" => $statusType);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $statusData);
        }
    }

    //@mitesh@25052026#FlowyChanges
    /**
     * Sort connector pairs topologically so parent nodes are always processed
     * before their children. This ensures left_node_id lookups always find
     * the parent's DB row already inserted.
     */
    private function _sortConnectorsTopologically($connectors, $nodeTypes)
    {
        $children = array();
        foreach ($connectors as $cval) {
            $parts = explode('_', $cval);
            if (count($parts) < 2) continue;
            $n1 = $parts[0];
            $n2 = $parts[1];
            if (!isset($children[$n1])) {
                $children[$n1] = array();
            }
            $children[$n1][] = $n2;
        }

        $allNodes = array();
        foreach ($connectors as $cval) {
            $parts = explode('_', $cval);
            if (count($parts) < 2) continue;
            $allNodes[] = $parts[0];
            $allNodes[] = $parts[1];
        }
        $allNodes = array_unique($allNodes);

        $inDegree = array_fill_keys($allNodes, 0);
        foreach ($connectors as $cval) {
            $parts = explode('_', $cval);
            if (count($parts) < 2) continue;
            $inDegree[$parts[1]] = ($inDegree[$parts[1]] ?? 0) + 1;
        }

        $queue = array();
        foreach ($allNodes as $node) {
            if (($inDegree[$node] ?? 0) === 0) {
                $queue[] = $node;
            }
        }

        $sortedNodes = array();
        while (!empty($queue)) {
            $node = array_shift($queue);
            $sortedNodes[] = $node;
            if (isset($children[$node])) {
                foreach ($children[$node] as $child) {
                    $inDegree[$child]--;
                    if ($inDegree[$child] === 0) {
                        $queue[] = $child;
                    }
                }
            }
        }

        $nodeOrder = array_flip($sortedNodes);

        usort($connectors, function ($a, $b) use ($nodeOrder) {
            $aParts = explode('_', $a);
            $bParts = explode('_', $b);
            $aPos = isset($nodeOrder[$aParts[0]]) ? $nodeOrder[$aParts[0]] : 9999;
            $bPos = isset($nodeOrder[$bParts[0]]) ? $nodeOrder[$bParts[0]] : 9999;
            if ($aPos == $bPos) {
                return 0;
            }
            return ($aPos < $bPos) ? -1 : 1;
        });

        return $connectors;
    }

    /**
     * Walk the node connector chain for a workflow and resequence
     * secondary forms (fvf_main_forms with linked_main_form = $mainFormId)
     * in their topological order (form_sequence: SF1=1, SF2=2, ...).
     */
    private function _resequenceSecondaryForms($mainFormId)
    {
        if (!$this->db->field_exists('form_sequence', 'form_via_form_main_forms')) {
            return;
        }

        $connectors = $this->Sitefunction->fetchData(
            "form_via_form_node_connector",
            array("fvf_main_form_id" => $mainFormId, "deleted_at" => "0000-00-00 00:00:00")
        );

        if (!$connectors) return;

        $children = array();
        $nodeNames = array();
        $typeIDs   = array();
        foreach ($connectors as $conn) {
            if (!isset($children[$conn->node1])) {
                $children[$conn->node1] = array();
            }
            $children[$conn->node1][] = $conn->node2;
            $nodeNames[$conn->node2]  = $conn->nodeName;
            $typeIDs[$conn->node2]    = $conn->typeID;
        }

        $allNode2 = array();
        foreach ($connectors as $conn) {
            $allNode2[] = $conn->node2;
        }
        $root = null;
        foreach ($connectors as $conn) {
            if (!in_array($conn->node1, $allNode2)) {
                $root = $conn->node1;
                break;
            }
        }
        if (!$root) return;

        $seq = 1;
        $queue = array($root);
        $visited = array();
        while (!empty($queue)) {
            $node = array_shift($queue);
            if (in_array($node, $visited)) continue;
            $visited[] = $node;

            if (isset($nodeNames[$node]) && $nodeNames[$node] === 'secondary_form' && !empty($typeIDs[$node])) {
                $this->Sitefunction->updateData(
                    "form_via_form_main_forms",
                    "fvf_main_form_id",
                    $typeIDs[$node],
                    array("form_sequence" => $seq)
                );
                $seq++;
            }

            if (isset($children[$node])) {
                foreach ($children[$node] as $child) {
                    if (!in_array($child, $visited)) {
                        $queue[] = $child;
                    }
                }
            }
        }
    }

    /**
     * Collect secondary form DB ids present in the current commit POST data.
     */
    private function _getActiveSecondaryFormIdsFromCommit($mainFormId)
    {
        $activeIds = array();
        if (empty($_POST['secondary_form_name']) || !is_array($_POST['secondary_form_name'])) {
            return $activeIds;
        }

        foreach (array_keys($_POST['secondary_form_name']) as $secNodeId) {
            if (($_POST['node'][$secNodeId] ?? '') !== 'secondary_form') {
                continue;
            }

            $formId = !empty($_POST['secondary_form_typeid'][$secNodeId])
                ? (int) $_POST['secondary_form_typeid'][$secNodeId]
                : null;

            if (!$formId) {
                $row = $this->db->select('typeID')
                    ->from('form_via_form_node_connector')
                    ->where('fvf_main_form_id', $mainFormId)
                    ->where('node2', $secNodeId)
                    ->where('nodeName', 'secondary_form')
                    ->where('typeID >', 0)
                    ->order_by('fvf_node_connector_id', 'DESC')
                    ->limit(1)
                    ->get()->row();
                $formId = $row->typeID ?? null;
            }

            if ($formId) {
                $activeIds[] = (int) $formId;
            }
        }

        return array_values(array_unique($activeIds));
    }

    /**
     * Soft-delete secondary forms linked to a main workflow that are no longer in the flow.
     */
    private function _softDeleteOrphanedSecondaryForms($mainFormId, array $activeSecondaryFormIds)
    {
        $this->db->select('fvf_main_form_id');
        $this->db->from('form_via_form_main_forms');
        $this->db->where('linked_main_form', $mainFormId);
        $this->db->where('is_secondary', 1);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        if ($activeSecondaryFormIds) {
            $this->db->where_not_in('fvf_main_form_id', $activeSecondaryFormIds);
        }
        $orphanedForms = $this->db->get()->result();

        foreach ($orphanedForms as $orphanedForm) {
            $this->_softDeleteSecondaryFormData($orphanedForm->fvf_main_form_id, $mainFormId);
        }
    }

    /**
     * Soft-delete a secondary form and its related records.
     */
    private function _softDeleteSecondaryFormData($secFormId, $mainFormId = null, $secondaryNodeId = null)
    {
        if (!$secFormId) {
            return;
        }

        $deleteUp = array("deleted_at" => CURRENT_DATETIME);
        $delete_time = CURRENT_DATETIME;

        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $secFormId, $deleteUp);
        $this->Sitefunction->updateData("form_via_form_sub_forms", "fvf_main_form_id", $secFormId, $deleteUp);
        $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_main_form_id", $secFormId, $deleteUp);
        $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_form_id", $secFormId, $deleteUp);
        $this->Sitefunction->updateData("form_via_form_schedules", "fvf_main_form_id", $secFormId, $deleteUp);
        $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_form_id", $secFormId, $deleteUp);
        $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_form_id", $secFormId, $deleteUp);

        $this->Sitefunction->addQueueForDeleteSchedule($secFormId, 'fvf_main_form_id');
        $this->Sitefunction->addQueueForDeleteCompany($secFormId, 'main_form_id');

        if ($mainFormId) {
            $nodeIds = array();
            if ($secondaryNodeId) {
                $nodeIds[] = (int) $secondaryNodeId;
            }

            $connectorNodes = $this->db->select('node2')
                ->from('form_via_form_node_connector')
                ->where('fvf_main_form_id', $mainFormId)
                ->where('nodeName', 'secondary_form')
                ->where('typeID', $secFormId)
                ->get()->result();
            foreach ($connectorNodes as $connectorNode) {
                $nodeIds[] = (int) $connectorNode->node2;
            }
            $nodeIds = array_values(array_unique(array_filter($nodeIds)));

            foreach ($nodeIds as $nodeId) {
                $this->db->query("DELETE FROM form_via_form_node_connector WHERE node1 = {$nodeId} AND fvf_main_form_id = {$mainFormId}");
            }

            $this->db->where('fvf_main_form_id', $mainFormId);
            $this->db->where('nodeName', 'secondary_form');
            $this->db->where('typeID', $secFormId);
            $this->db->delete('form_via_form_node_connector');
        }

        $this->db->query("UPDATE form_via_form_sub_fields fsf 
            JOIN form_via_form_sub_forms AS sf ON fsf.fvf_sub_form_id = sf.fvf_sub_form_id 
            SET fsf.deleted_at='" . $delete_time . "' 
            WHERE fvf_main_form_id =" . $secFormId);

        $this->db->query("UPDATE form_via_form_main_field_options mfo
            JOIN form_via_form_main_fields mf
            ON mfo.fvf_main_field_id = mf.fvf_main_field_id
            SET mfo.deleted_at='" . $delete_time . "'
            WHERE fvf_main_form_id =" . $secFormId);

        $this->db->query("UPDATE form_via_form_sub_audits fsa
            JOIN form_via_form_sub_forms fsf
            ON fsa.fvf_sub_form_id = fsf.fvf_sub_form_id
            SET fsa.deleted_at='" . $delete_time . "'
            WHERE fvf_main_form_id =" . $secFormId);

        $this->db->query("UPDATE form_via_form_sub_audit_answers fsa
            JOIN form_via_form_sub_forms fsf
            ON fsa.fvf_sub_form_id = fsf.fvf_sub_form_id
            SET fsa.deleted_at='" . $delete_time . "'
            WHERE fvf_main_form_id =" . $secFormId);
    }
    //end@mitesh@25052026#FlowyChanges

    private function echoFlowyCommitError($message)
    {
        echo 'flowy_error::' . $message;
        exit();
    }

    private function redirectBackToGuiFlow($fvf_main_form_id = null, $method = 'auto')
    {
        redirect_back($this->buildGuiFlowFallback($fvf_main_form_id), $method);
    }

    private function buildGuiFlowFallback($fvf_main_form_id = null)
    {
        $formId = (int) $fvf_main_form_id;
        if ($formId <= 0) {
            return 'admin/formviaform/gui/flow';
        }

        $path = 'admin/formviaform/gui/flow-new/view-controls/' . $formId;
        $screen = $this->input->post('screen') ?: $this->input->get('screen');
        $referenceId = $this->input->post('reference_form_id') ?: $this->input->get('reference_form_id');
        $query = array();
        if (!empty($screen)) {
            $query['screen'] = $screen;
        }
        if (!empty($referenceId)) {
            $query['reference_form_id'] = $referenceId;
        }
        if (empty($query)) {
            return $path;
        }
        return $path . '?' . http_build_query($query);
    }
}
