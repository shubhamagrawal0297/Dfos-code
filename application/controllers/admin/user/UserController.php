<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class UserController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ModuleModel');
        $this->load->model('CommonConnectionModel');
        $this->load->model('User');
        $this->load->model('SubResourceModel');
        $this->load->model('ShiftModel');
        $this->load->model('Signup');
        // $this->output->clear_all_cache();

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }

    public function vendorlogin()
    {
        $this->load->view('user/login/vendor_login');
    }


    public function VendorloginAction()
    {
        $email = trim($this->input->post('email'));
        $mom_id = trim($this->input->post('mom_id'));

        if (!isset($email) || $email == '' || !isset($mom_id) || $mom_id == '') {
            $this->session->set_flashdata('error', 'Login Fail.');
            redirect('admin', 'refresh');
            die();
        }

        $res = $this->User->vendor_login($email, $mom_id);
        if (!$res) {
            $this->session->set_flashdata('error', 'Entered email is wrong.');
            redirect('admin', 'refresh');
            die();
        }

        $session_data = array(
            'USER_ID' => $res->mom_p_id,
            'MOM_ID' => $res->mom_id,
            'USER_EMAIL' => $email,
            'module_name' => 'MOM',
            'logged_in' => TRUE,

        );
        $this->session->set_userdata('is_user_logged_in', $session_data);
        $this->session->set_flashdata('success', 'Login Successfully.');
        redirect('admin/vendor_mom_report', 'refresh');
    }

    function assignAuditModuleDefault($module_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        $module_data = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $module_id);
        $module_session = $this->session->userdata("is_user_logged_in");
        $module_session['module_id'] = $module_data->module_id;
        $module_session['module_insert_id'] = $module_data->module_id;
        $module_session['module_name'] = $module_data->module_name;
        $module_session['module_type'] = $module_data->module_type;

        $this->session->set_userdata('is_user_logged_in', $module_session);

        if ($user_role == 1) {
            redirect("admin/company/list");
        } else if ($user_role == 2) {
            redirect("admin/dashboard");
        } else if ($user_role == 3) {
            redirect("admin/dashboard");
        } else if ($user_role == 6) {
            redirect("admin/dashboard");
        } else {
            redirect("admin/dashboard");
        }
    }

    public function save_access_token($user_id, $token)
    {
        $res = $this->db->query("UPDATE users SET Authorization = '" . $token . "' WHERE user_id = '" . $user_id . "'");
    }

    public function userList_old()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            $data['user_list'] = $this->CommonConnectionModel->UserList();
            $this->load->view('user/user_list', $data);
        } else {
            redirect("login", 'refresh');
        }
    }

    public function userAdd_old()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']) && $this->session->userdata('is_user_logged_in')['USER_ROLE'] == 2) {
            $user_id = $this->input->get("user_id");

            if ($user_id) {

                $data['user_id'] = $user_id;
                $data['edit_data'] = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);
                $data['edit_data']->company_department_id = $data['edit_data']->department_id;

                $location_department_id = $this->User->getSelectedDepartmentLocation($user_id);
                $data['edit_data']->location_id = $location_department_id != '' ? $location_department_id->location_id : '';
                $data['edit_data']->department_id = $location_department_id != '' ? $location_department_id->department_id : '';
                $data['edit_data']->subresource_list = $this->SubResourceModel->getSubResourceFromLocationArray($location_department_id->location_id);
            }

            $company_id = $this->session->userdata('company_data')['company_id'];
            $module_list = $this->ModuleModel->getModulesFromCompanyIds($company_id);
            $data['module_list'] = $module_list;

            $data['shift_list'] = $this->ShiftModel->getShiftList($company_id);
            $data['company_department_list'] = $this->Sitefunction->getIdWiseDataAllData("company_department", "company_id", $company_id);

            $this->load->view('user/user_add', $data);
        } else {
            redirect("login", 'refresh');
        }
    }

    public function userInsert_old()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']) && $this->session->userdata('is_user_logged_in')['USER_ROLE'] == 2) {

            $company_id = $this->session->userdata('company_data')['company_id'];

            $insertData = array();

            $this->form_validation->set_rules('user_role', 'User Role', 'required');
            $this->form_validation->set_rules('firstname', 'First Name', 'required');
            $this->form_validation->set_rules('lastname', 'Last Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');
            $this->form_validation->set_rules('user_type', 'User Type', 'required');
            $this->form_validation->set_rules('site_id', 'Site', 'required');
            // $this->form_validation->set_rules('plant_id', 'Plant', 'required');
            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error', $this->form_validation->error_array());
                $i = 0;
                foreach ($this->form_validation->error_array() as $key => $value) {
                    if ($i != 0) {
                        continue;
                    }
                    $this->session->set_flashdata('error', $value);
                    $i++;
                }
                $this->load->view('user/user_add', $data);
                return;
            } else {
                $firstname = strip_tags($this->input->post("firstname"));
                $lastname = strip_tags($this->input->post("lastname"));
                $email = $this->input->post("email");
                $employee_id = strip_tags($this->input->post("employee_id"));
                $user_type = $this->input->post("user_type");

                $insertData['firstname'] = $firstname;
                $insertData['lastname'] = $lastname;
                $insertData['email'] = $email;
                $insertData['employee_id'] = $employee_id;
                $insertData['user_type'] = $user_type;

                $insertData['site_id'] = $_POST['site_id'];
                $insertData['plant_id'] = $_POST['plant_id'];
                $insertData['user_shift'] = $_POST['user_shift'];
                $insertData['gender'] = $_POST['gender'];
                $insertData['subresource_id'] = (isset($_POST['subresource_id']) && $_POST['subresource_id'] != '') ? implode(',', $_POST['subresource_id']) : '';

                //$insertData['module_group_id'] = isset($_POST['module_group_id']) && $_POST['module_group_id'] ? implode(',', $_POST['module_group_id']) : "";

                $insertData['user_modules'] = isset($_POST['user_modules']) && $_POST['user_modules'] ? implode(',', $_POST['user_modules']) : "";
                $insertData['unique_id'] = (isset($_POST['unique_id']) && $_POST['unique_id'] != '') ? $_POST['unique_id'] : '';
                $insertData['department_id'] = (isset($_POST['company_department_id_id']) && $_POST['company_department_id_id'] != '') ? $_POST['company_department_id_id'] : '';

                $user_qrcode = $this->input->post("user_qrcode");

                if ($_POST['user_role'] != '' && $_POST['email'] != '') {

                    $array_arg_check = array("table" => "users", "fieldname" => "email", "id" => $_POST['email'], "fieldnotequal" => "user_id", "fieldnotid" => isset($_POST['user_id']) ? $_POST['user_id'] : null);
                    $already = $this->CommonConnectionModel->checkAlreadyExitsName($array_arg_check);
                    $alreadyUnique = '';
                    if ($_POST['unique_id'] != '') {
                        $unique_id_check = array("table" => "users", "fieldname" => "unique_id", "id" => $_POST['unique_id'], "fieldnotequal" => "user_id", "fieldnotid" => isset($_POST['user_id']) ? $_POST['user_id'] : null);
                        $alreadyUnique = $this->CommonConnectionModel->checkAlreadyExitsName($unique_id_check);
                    }
                    if ($already != '') {
                        $this->session->set_flashdata('error', 'already inserted Name.');
                        redirect($_SERVER['HTTP_REFERER']);
                    } elseif ($alreadyUnique != '') {
                        $this->session->set_flashdata('error', 'Unique ID already exists.');
                        redirect($_SERVER['HTTP_REFERER']);
                    } else {
                        $insertData['user_role'] = isset($_POST['user_role']) ? $_POST['user_role'] : 3;
                        $insertData['company_id'] = $company_id;
                        $insertData['password'] = $this->Sitefunction->hashPassword($_POST['password']);

                        if (isset($_POST['user_id'])) {
                            $user_id = $_POST['user_id'];
                            $insertData['updated_at'] = CURRENT_DATETIME;
                            if ($user_qrcode == '' || $user_qrcode == NULL) {
                                $insertData['user_qrcode'] = $this->generateUserQRCode($user_id, $insertData);
                            }

                            $id = $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $insertData);
                            $id = $user_id;
                            $msg = "Updated";
                        } else {
                            $insertData['created_at'] = CURRENT_DATETIME;
                            $id = $this->CommonConnectionModel->insertData("users", $insertData);

                            $updateData = array();
                            $updateData['user_qrcode'] = $this->generateUserQRCode($id, $insertData);
                            $this->CommonConnectionModel->updateData("users", "user_id", $id, $updateData);

                            $msg = "Inserted";
                        }

                        if (isset($_POST['department_id']) && $_POST['department_id'] != '' && $_POST['location_id'] != '' && ($_POST['user_role'] == 3 || $_POST['user_role'] == 5 || $_POST['user_role'] == 6)) {
                            $this->Sitefunction->deleteData("user_department_locations", "user_id", $id);

                            foreach ($_POST['location_id'] as $key => $value) {

                                $location_data = $this->Sitefunction->getIdWiseData("locations", "location_id", $value);
                                $insert_dl = array("location_id" => $value, "department_id" => $location_data->department_id, "user_id" => $id);

                                $la_inserted = $this->Sitefunction->insertData("user_department_locations", $insert_dl);
                            }
                        }

                        if ($id) {
                            $this->session->set_flashdata('success', $msg . ' Successfully.');
                        } else {
                            $this->session->set_flashdata('error', 'Insert Error.');
                        }
                    }

                    redirect("admin/users");
                } else {

                    $this->session->set_flashdata('error', 'Please fill required field.');
                    redirect("admin/users");
                }
            }
        } else {
            redirect("login", 'refresh');
        }
    }

    function generateUserQRCode($user_id, $userData)
    {
        //print_r($userData['firstname']);die();
        /* QR Code*/
        $imagedir = QR_CODE_PATH . "users/";
        if (!file_exists($imagedir)) {
            mkdir($imagedir, DIR_WRITE_MODE, true);
        }
        $site_name = "";
        if ($userData['site_id']) {
            $site_data = $this->Sitefunction->getIdWiseData("sites", "site_id", $userData['site_id']);
            $site_name = $site_data ? $site_data->site_name : "";
        }
        $plant_name = "";
        if ($userData['plant_id']) {
            $plant_data = $this->Sitefunction->getIdWiseData("plants", "plant_id", $userData['plant_id']);
            $plant_name = $plant_data ? $plant_data->plant_name : "";
        }

        $company_data = $this->CommonConnectionModel->getIdWiseData("companies", "company_id", $userData['company_id']);
        $company_name = $company_data ? $company_data->company_name : "";

        $image_name = "user_qr_" . $user_id . ".png";
        $codeContents = "";
        $codeContents .= "user_id:";
        $codeContents .= $user_id;
        $codeContents .= "\n";
        $codeContents .= "type:";
        $codeContents .= 'user';
        $codeContents .= "\n";
        $codeContents .= "firstname:";
        $codeContents .= $userData['firstname'];
        $codeContents .= "\n";
        $codeContents .= "lastname:";
        $codeContents .= $userData['lastname'];
        $codeContents .= "\n";
        $codeContents .= "email:";
        $codeContents .= $userData['email'];
        $codeContents .= "\n";
        $codeContents .= "company:";
        $codeContents .= $company_name;
        $codeContents .= "\n";
        $codeContents .= "plant:";
        $codeContents .= $plant_name;
        $codeContents .= "\n";
        $codeContents .= "site:";
        $codeContents .= $site_name;
        $codeContents .= "\n";

        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);

        return $image_name;
        /* End*/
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

    public function userDelete($id)
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        //@gunjan@06082024 - Add user role 7(It Admin) and 8 (Machine Manager) to provide access for users deletion.
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']) && ($this->session->userdata('is_user_logged_in')['USER_ROLE'] == 2 || $this->session->userdata('is_user_logged_in')['USER_ROLE'] == 5 || $this->session->userdata('is_user_logged_in')['USER_ROLE'] == 7 || $this->session->userdata('is_user_logged_in')['USER_ROLE'] == 8)) {
            if ($id != '') {
                $userData = $this->Sitefunction->fetchData("users", array("user_id" => $id))[0] ?? ""; //@maulik@mixpanel-11/11/2024
                $deleteUp = array("deleted_at" => CURRENT_DATETIME);
                $this->CommonConnectionModel->updateData("users", "user_id", $id, $deleteUp);
                #ActivityLog-start
                $logData = [
                    "action" => "delete",
                    "table_name" => "users",
                    "table_id" => $id,
                    "log_type" => 'user_delete',
                    "additional_data" => "users_id = $id",
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                #ActivityLog-end

                //@maulik@mixpanel-11/11/2024
                $this->MixPanelModal->trackActivity(
                    $this->user_id,
                    'Admin - User deleted',
                    array(
                        // "Module ID" => $this->module_id,
                        "Company ID" =>  $this->company_id,
                        'User Name' => $userData->firstname . ' ' . $userData->lastname
                    )
                );

                $this->session->set_flashdata('success', 'User Deleted Successfully.');
                redirect_back('admin/digital-twin-new/users');
            }
        }
    }

    public function userCSVupload()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            /* module groups */
            $company_id = $this->session->userdata('company_data')['company_id'];
            $array_arg = array("table" => "module_groups", "fieldname" => "company_id", "id" => $company_id);
            $data['module_groups'] = $this->CommonConnectionModel->getIdWiseDataArrayConditions($array_arg);
            /* end */

            $data['company_department_list'] = $this->Sitefunction->getIdWiseDataAllData("company_department", "company_id", $company_id);
            // get module list #vipin@05Oct2023
            $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
            $data['active_twin'] = 'man';

            $employee_salary_status = $this->SitefunctionIot->get_data_by_id(
                'companies',
                'company_id',
                $company_id,
                'employee_salary_status',
                array(),
                '',
                '',
                '',
                'row'
            )->employee_salary_status ?? 0;

            $showEmployeeSalarySample = $this->canDownloadEmployeeSalarySample($company_id, (int) $employee_salary_status);
            $data['bulk_user_insert_sample'] = $showEmployeeSalarySample
                ? 'user_add_csv_techfiles_with_salary.csv'
                : 'user_add_csv_techfiles.csv';
            $data['bulk_user_mapping_sample'] = $showEmployeeSalarySample
                ? 'user_mapping_update_csv_techfiles_with_salary.csv'
                : 'user_mapping_update_csv_techfiles.csv';
            $data['show_employee_salary_sample'] = $showEmployeeSalarySample;

            $this->load->view('user/user_csv_upload', $data);
        } else {
            redirect("login", 'refresh');
        }
    }

    public function userInsertCSV_old_280422()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $company_id = $this->session->userdata("company_data")['company_id'];

            //$site_id = $this->input->post("site_id");
            //$plant_id = $this->input->post("plant_id");
            //$user_shift =$this->input->post("user_shift");

            // $subresource_id = (isset($_POST['subresource_id']) && $_POST['subresource_id'] != '') ? implode(',', $_POST['subresource_id']) : '';

            // $module_group_id = isset($_POST['module_group_id']) && $_POST['module_group_id'] ? implode(',', $_POST['module_group_id']) : "";
            // $user_modules = isset($_POST['user_modules']) && $_POST['user_modules'] ? implode(',', $_POST['user_modules']) : "";
            // $department_id = (isset($_POST['company_department_id']) && $_POST['company_department_id'] != '') ? $_POST['company_department_id'] : '';


            if ($user_id != '' && $_FILES['user_csv']['size'] > 0) {

                $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);

                if ($ext == 'csv') {

                    $file = $_FILES['user_csv']['tmp_name'];
                    $handle = fopen($file, "r");

                    $w = 0;
                    $second_incre = 1;

                    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                        $duration = "10" . $second_incre;
                        $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));

                        if ($w > 0) {

                            $already = $this->CommonConnectionModel->checkAlreadyInserted("users", 'email', addslashes($data[2]), "company_id", $company_id);

                            if ($already == '') {

                                $password = $this->Sitefunction->hashPassword(addslashes($data[5]));

                                $insert_user = array(
                                    "firstname" => addslashes($data[0]),
                                    "lastname" => addslashes($data[1]),
                                    "email" => addslashes($data[2]),
                                    "user_type" => addslashes($data[4]),
                                    "user_role" => 3,
                                    "company_id" => $company_id,
                                    "password" => $password,
                                    // "site_id"=>$site_id,
                                    // "plant_id"=>$plant_id,
                                    // "user_shift"=>$user_shift,
                                    // "subresource_id"=>$subresource_id,
                                    // "module_group_id"=>$module_group_id,
                                    "user_modules" => "",
                                    // "department_id"=>$department_id,
                                    "created_at" => $current_date
                                );

                                if (addslashes($data[3]) != '') {
                                    $insert_user['employee_id'] = addslashes($data[3]);
                                }

                                $user_id = $this->CommonConnectionModel->insertData("users", $insert_user);

                                $updateData = array();
                                $updateData['user_qrcode'] = $this->generateUserQRCode($user_id, $insert_user);
                                $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $updateData);
                            } else {
                                $user_id = $already->user_id;
                            }

                            /*if($_POST['department_id'] !='' && $_POST['location_id'] !='' && $already =='')
                            {
                                $this->Sitefunction->deleteData("user_department_locations","user_id",$user_id);

                                foreach ($_POST['location_id'] as $key => $value) {
                                    
                                    $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value);
                                    $insert_dl = array("location_id"=>$value,"department_id"=>$location_data->department_id,"user_id"=>$user_id);

                                    $la_inserted = $this->Sitefunction->insertData("user_department_locations",$insert_dl);
                                }
                            }*/
                        }

                        $second_incre++;

                        $w++;
                    }

                    fclose($handle);

                    if ($user_id) {
                        $this->session->set_flashdata('success', 'User inserted successfully.');
                        redirect("admin/users");

                        //redirect("admin/digital/twin");
                    } else {
                        $this->session->set_flashdata('error_csv', 'Insert Error.');
                        redirect($_SERVER['HTTP_REFERER']);
                    }
                } else {
                    $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            } else {
                $this->session->set_flashdata('error_csv', 'Please fill all field.');
            }

            redirect($_SERVER['HTTP_REFERER']);
        } else {
            redirect("/");
        }
    }

    public function profile_edit()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];

            $data['user_id'] = $user_id;
            $data['edit_data'] = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);

            //$token = generate_csrf_token("custom_csrf_token_user_controller");
            //$data['csrf'] = $token;

            // @maulik@26122024 - ## pass company prefix
            $data['emp_id_prefix'] = $this->Sitefunction->fetchData("companies", array("company_id" => $this->company_id), "emp_id_prefix")[0]->emp_id_prefix ?? "";

            $data['is_mobile_verified'] = false;
            $data['masked_mobile'] = '';
            $this->load->model('OtpServiceModel');
            if (!empty($data['edit_data']->mobile_number)
                && $this->OtpServiceModel->isMobileVerifiedViaOtpLogin($user_id)) {
                $data['is_mobile_verified'] = true;
                $data['masked_mobile'] = $this->OtpServiceModel->getMaskedMobileForUser($data['edit_data']);
            }

            $this->load->view('user/user_profile', $data);
        } else {
            redirect("login", 'refresh');
        }
    }

    public function profile_store_old()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            $user_id = $this->input->post("user_id");
            $firstname = $this->input->post("firstname");
            $lastname = $this->input->post("lastname");
            $email = $this->input->post("email");
            $employee_id = $this->input->post("employee_id");
            $change_password = $this->input->post("change_password");

            if ($firstname != '' && $lastname != '' && $email != '') {
                $array_update = array("firstname" => $firstname, "lastname" => $lastname, "employee_id" => $employee_id, "email" => $email, "updated_at" => CURRENT_DATETIME);

                if ($change_password != '') {
                    $array_update['password'] = $this->Sitefunction->hashPassword($change_password);
                }

                if (isset($_FILES['user_avatar']) && $_FILES['user_avatar'] != '' && isset($_FILES['user_avatar']['name']) && $_FILES['user_avatar']['name'] != '') {
                    $this->load->model('ImageUpload');
                    $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/";
                    $array_update['user_avatar'] = $this->ImageUpload->file_upload($upload_path, 'user_avatar');
                }

                $upd = $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $array_update);

                $res = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);

                $session_data = $this->session->userdata("is_user_logged_in");
                $session_data['firstname'] = $res->firstname;
                $session_data['lastname'] = $res->lastname;
                $session_data['user_avatar'] = $res->user_avatar;
                $session_data['email'] = $res->email;
                $session_data['employee_id'] = $res->employee_id;
                $this->session->set_userdata('is_user_logged_in', $session_data);

                redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            redirect("login", 'refresh');
        }
    }

    public function userStatusChange()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $status = $this->input->post("status");
        $user_id = $this->input->post("user_id");

        if ($user_id != '') {

            $status1 = $status == 'Enable' ? 0 : 1;

            $data_up = array(
                "user_status" => $status1,
            );

            //@mitesh@02042025#UserLog
            $existingUser = $this->getUserDetails($user_id);

            $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $data_up);
            // Prepare log data based on status
            if ($status == 'Enable') {
                $logType = 'user_status_enable';
                $additionalData = "User enabled with id $user_id";
            } else {
                $logType = 'user_status_disable';
                $additionalData = "User disabled with id $user_id";
            }

            //@mitesh@02042025#UserLog
            $this->addUserLog('user','update', $user_id, $existingUser);

            // @maulik@01102024 ##ActivityLog-start
            $logData = [
                "action" => "Update",
                "table_name" => "users",
                "table_id" => $user_id,
                "log_type" => $logType,
                "additional_data" => $additionalData,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            // end#ActivityLog-end

            //@maulik@mixpanel-14/11/2024
            $userData = $this->Sitefunction->fetchData("users", array("user_id" => $user_id), "firstname,lastname")[0] ?? "";
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - User Status Changed',
                array(
                    "Company ID" =>  $this->company_id,
                    'User Id' => $user_id,
                    'User Name' => $userData->firstname . ' ' . $userData->lastname,
                )
            );
        }
    }

    public function userAssignedDetail()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']) && ($this->session->userdata('is_user_logged_in')['USER_ROLE'] == 2) || ($this->session->userdata('is_user_logged_in')['USER_ROLE'] == 5)) {
            $company_id = $this->session->userdata('company_data')['company_id'];

            $data['user_list'] = $this->Signup->getCompanyUserList($company_id);
            $array_arg = array("table" => "module_groups", "fieldname" => "company_id", "id" => $company_id);
            $data['module_groups'] = $this->CommonConnectionModel->getIdWiseDataArrayConditions($array_arg);
            $data['company_department_list'] = $this->Sitefunction->getIdWiseDataAllData("company_department", "company_id", $company_id);
            $data['company_id'] = $company_id;

            $this->load->view('user/assigned_user_list', $data);
        } else {
            redirect("login", 'refresh');
        }
    }

    public function userAssignedDetailUpdate()
    {

        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']) && ($this->session->userdata('is_user_logged_in')['USER_ROLE'] == 2) || ($this->session->userdata('is_user_logged_in')['USER_ROLE'] == 5)) {
            $company_id = $this->session->userdata('company_data')['company_id'];
            $user_ids = $this->input->post("user_ids");

            $insertData = array();

            $insertData['user_type'] = $_POST['user_type'];

            $insertData['user_shift'] = $_POST['user_shift'];
            $insertData['subresource_id'] = (isset($_POST['subresource_id']) && $_POST['subresource_id'] != '') ? implode(',', $_POST['subresource_id']) : '';

            $insertData['module_group_id'] = isset($_POST['module_group_id']) && $_POST['module_group_id'] ? implode(',', $_POST['module_group_id']) : "";
            $insertData['user_modules'] = isset($_POST['user_modules']) && $_POST['user_modules'] ? implode(',', $_POST['user_modules']) : "";

            $insertData['department_id'] = (isset($_POST['department_id']) && $_POST['department_id'] != '') ? $_POST['department_id'] : '';

            if (count($user_ids) > 0 && $company_id != '') {

                $user_ids = is_array($user_ids) ? array_filter($user_ids) : [];

                foreach ($user_ids as $key => $value) {
                    //Get user data from temp table
                    $userData = $this->CommonConnectionModel->getIdWiseData('signup_temp', 'id', $value);

                    $insertData['firstname'] = $userData->firstname;
                    $insertData['lastname'] = $userData->lastname;
                    $insertData['email'] = $userData->email;
                    $insertData['employee_id'] = '';
                    $insertData['unique_id'] = $userData->phone;

                    $insertData['user_role'] = isset($_POST['user_role']) ? $_POST['user_role'] : 3;
                    $insertData['company_id'] = $company_id;
                    $insertData['site_id'] = $userData->site_id;
                    $insertData['plant_id'] = $userData->plant_id;
                    $insertData['password'] = $this->Sitefunction->hashPassword('12345');


                    $insertData['created_at'] = CURRENT_DATETIME;
                    //print_r($insertData);die();
                    $id = $this->CommonConnectionModel->insertData("users", $insertData);
                    $msg = "Inserted";


                    if (isset($_POST['department_id']) && $_POST['department_id'] != '' && $_POST['location_id'] != '' && ($_POST['user_role'] == 3 || $_POST['user_role'] == 5 || $_POST['user_role'] == 6)) {
                        $this->Sitefunction->deleteData("user_department_locations", "user_id", $id);

                        foreach ($_POST['location_id'] as $key => $lvalue) {

                            $location_data = $this->Sitefunction->getIdWiseData("locations", "location_id", $lvalue);
                            $insert_dl = array("location_id" => $lvalue, "department_id" => $location_data->department_id, "user_id" => $id);

                            $la_inserted = $this->Sitefunction->insertData("user_department_locations", $insert_dl);
                        }
                    }

                    $this->CommonConnectionModel->deleteData("signup_temp", "id", $value);
                }

                $this->session->set_flashdata('success', 'Added Successfully.');
                redirect('admin/users/assigned/detail', 'refresh');
            } else {

                $this->session->set_flashdata('error', 'Please select users.');
                redirect("admin/users/assigned/detail");
            }
        } else {
            redirect('/', 'refresh');
        }
    }

    public function UserListSitePlantWiseFromTemp()
    {
        $site_id = $this->input->get("site_id");
        $plant_id = $this->input->get("plant_id");

        $parameters = array("site_id" => $site_id, "plant_id" => $plant_id);
        $data['user_list'] = $this->CommonConnectionModel->fetchData("signup_temp", $parameters);

        $this->load->view('user/assigned_user_list_filter', $data);
    }

    function callAPI($method, $url, $data)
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
        $url = str_replace(" ", '%20', $url);

        curl_setopt($curl, CURLOPT_URL, $url);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

        // EXECUTE:
        $result = curl_exec($curl);

        //print_r($result);die();

        if (!$result) {
            die("Connection Failure");
        }
        curl_close($curl);

        if ($result != '') {
            $result_data = json_decode($result);
            if (isset($result_data->status) && $result_data->status == 'success') {
                return $result_data->Root;
            } else {
                return array();
            }
        } else {
            return array();
        }
    }


    /* New changes user create = 01-12-2020 (kiran) */

    public function userList()
    {
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("/login");
        }
        $data['user_list'] = $this->CommonConnectionModel->UserList();
        $this->load->view('user/user_list', $data);
    }

    public function userAdd()
    {

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']) || !in_array($this->session->userdata('is_user_logged_in')['USER_ROLE'], array(2, 5))) {
            redirect("/login");
        }

        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_id = $this->input->get("user_id");
        $type = $this->input->get("type");

        if ($user_id) {
            $data['user_id'] = $user_id;
            $data['edit_data'] = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);
        }
        $data['type'] = !empty($type) ? $type : '';
        $module_list = $this->ModuleModel->getModulesFromCompanyIds($company_id);
        $data['module_list'] = $module_list;

        $this->load->view('user/user_add', $data);
    }

    public function userInsert_19052022()
    {
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("/login");
        }

        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_id = $this->input->post("user_id");
        $firstname = $this->input->post("firstname");
        $lastname = $this->input->post("lastname");
        $password = $this->input->post("password");
        $email = $this->input->post("email");
        $gender = $this->input->post("gender");
        $user_type = $this->input->post("user_type");
        $user_role = $this->input->post("user_role");
        $user_modules = $this->input->post("user_modules");
        $user_qrcode = $this->input->post("user_qrcode");

        //$parameters = $_POST['firstname'];

        /*if(!$firstname || !$email || !$user_role){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $array_arg_check = array("table"=>"users","fieldname"=>"email","id"=>$email,"fieldnotequal"=>"user_id","fieldnotid"=>$user_id);
        $already = $this->CommonConnectionModel->checkAlreadyExitsName($array_arg_check);

        if($already){
            $this->session->set_flashdata('error', 'Email already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $password_en = $this->Sitefunction->hashPassword($password);

        if($user_modules){
            $user_modules = implode(',', $user_modules);
        }*/

        if ($user_id) {
            $password_en = $this->Sitefunction->hashPassword($_POST['password'][0]);

            $array_arg_check = array("table" => "users", "fieldname" => "email", "id" => $_POST['email'][0], "fieldnotequal" => "user_id", "fieldnotid" => $user_id);
            $already = $this->CommonConnectionModel->checkAlreadyExitsName($array_arg_check);

            $already_emp = array();

            if ($_POST['employee_id'][0]) {
                $array_arg_emp_id_check = array("table" => "users", "fieldname" => "employee_id", "id" => $_POST['employee_id'][0], "fieldnotequal" => "user_id", "fieldnotid" => $user_id);
                $already_emp = $this->CommonConnectionModel->checkAlreadyExitsName($array_arg_emp_id_check);
            }

            if ($already || $already_emp) {
                $this->session->set_flashdata('error', 'Either Email OR Employee ID already exists.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $insert_array = array(
                "company_id" => $company_id,
                "employee_id" => $_POST['employee_id'][0],
                "firstname" => $_POST['firstname'][0],
                "lastname" => $_POST['lastname'][0],
                "email" => $_POST['email'][0],
                "password" => $password_en,
                "user_type" => ($user_type) ? $user_type : 'Normal',
                "user_role" => ($user_role) ? $user_role : 3,
                //"user_modules"=>$user_modules ? $user_modules : "",
                "gender" => $_POST['gender'][0]
            );

            $insert_array['updated_at'] = CURRENT_DATETIME;
            if ($user_qrcode == '' || $user_qrcode == NULL) {
                $insert_array['user_qrcode'] = $this->generateUserQRCode($user_id, $insert_array);
            }
            $id = $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $insert_array);
            $id = $user_id;
            $this->session->set_flashdata('success', 'Updated succesfully.');
            //redirect("admin/users");
            redirect("admin/digital/twin");
        } else {
            //print_r($_POST['firstname']);//die();

            $errorMsg = []; //@mitesh@31122024

            foreach ($_POST['firstname'] as $key => $value) {

                if ($value) {
                    $password_en = $this->Sitefunction->hashPassword($_POST['password'][$key]);

                    $array_arg_check = array("table" => "users", "fieldname" => "email", "id" => $_POST['email'][$key], "fieldnotequal" => "user_id", "fieldnotid" => $user_id);
                    $already = $this->CommonConnectionModel->checkAlreadyExitsName($array_arg_check);

                    $already_emp = array();
                    if ($_POST['employee_id'][$key] != '') {
                        $array_arg_emp_id_check = array("table" => "users", "fieldname" => "employee_id", "id" => $_POST['employee_id'][$key], "fieldnotequal" => "user_id", "fieldnotid" => $user_id);
                        $already_emp = $this->CommonConnectionModel->checkAlreadyExitsName($array_arg_emp_id_check);
                    }

                    if (!$already && !$already_emp) {

                        $insert_array = array(
                            "company_id" => $company_id,
                            "employee_id" => $_POST['employee_id'][$key],
                            "firstname" => $value,
                            "lastname" => $_POST['lastname'][$key],
                            "email" => $_POST['email'][$key],
                            "password" => $password_en,
                            "user_type" => $user_type,
                            "user_role" => $user_role,
                            "user_modules" => "",
                            "gender" => $_POST['gender'][$key]
                        );

                        $insert_array['created_at'] = CURRENT_DATETIME;
                        $id = $this->CommonConnectionModel->insertData("users", $insert_array);
                        /*if(!$id){
                            $this->session->set_flashdata('error', 'Inserted Error.');
                            redirect($_SERVER['HTTP_REFERER']);
                        }*/
                        $updateData = array();
                        $updateData['user_qrcode'] = $this->generateUserQRCode($id, $insert_array);
                        $this->CommonConnectionModel->updateData("users", "user_id", $id, $updateData);
                        $errorMsg[] = '';
                    } else {
                        $errorMsg[] = 'exist';
                    }
                }
            }

            if (in_array('exist', $errorMsg)) {
                $this->session->set_flashdata('error', 'Either Email OR Employee ID already exists.');
            } else {
                $this->session->set_flashdata('success', 'Inserted succesfully.');
            }
            //redirect("admin/users");
            redirect("admin/digital/twin");
        }
    }

    public function userMapView()
    {
        $user_id = $this->input->get("user_id");
        if ($user_id) {
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);
            $company_id = $this->session->userdata('company_data')['company_id'];
            $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites", "company_id", $company_id);
            $data['user_id'] = $user_id;
            $data['user_data'] = $user_data;
            $location_department_id = $this->User->getSelectedDepartmentLocation($user_id);
            $data['user_data']->department_id = $location_department_id != '' ? $location_department_id->department_id : '';

            $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $company_id));
            $data['module_list'] = $module_list;

            $audit_list = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $company_id, "module_type" => "audit"));
            $module_ids = array();
            if (!empty($audit_list)) {
                foreach ($audit_list as $key => $value) {
                    $module_ids[] = $value->module_id;
                }
                $data['location_list'] = $this->ModuleModel->getResourceListModuleWise(implode(",", $module_ids));
            }
            $this->load->view("user/user_map", $data);
        }
    }

    /*public function mapuserStore_kiran17062024()
    { //echo "hello";die;

        $user_id = $this->input->post("user_id");
        $site_id = $this->input->post("site_id");
        $plant_id = $this->input->post("plant_id");
        $department_id = $this->input->post("department_id");
        $user_modules = $this->input->post("user_modules");
        $user_role = $this->input->post("user_role");
        $mobile_number = $this->input->post('mobile_number');
        $aggregator_status = $this->input->post('user_aggregator_status');
        $user_resources = $this->input->post("user_resources");
        $user_type = $this->input->post("user_type");

        // echo $aggregator_status;exit();
        if ($user_modules) {
            $user_modules = implode(',', $user_modules);
        }
        if ($user_resources) {
            $user_resources = implode(',', $user_resources);
        }

        $update_user = array(
            //"site_id"=>$site_id,
            //"plant_id"=>$plant_id,
            "user_modules" => $user_modules ? $user_modules : "",
            "user_resources" => $user_resources ? $user_resources : "",
            "user_role" => $user_role,
            "mobile_number" => $mobile_number,
            "user_aggregator_status" => isset($aggregator_status) && $aggregator_status != '' ? $aggregator_status : '0',
        );

        if ($user_type) {
            $update_user['user_type'] = $user_type;
        }

        //echo "<pre>";print_r($update_user);exit();
        $id = $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $update_user);

        if ($department_id) {
            $this->Sitefunction->deleteData("user_department_locations", "user_id", $user_id);
            $department_id = array_filter($department_id);
            foreach ($department_id as $key => $lvalue) {
                $insert_dl = array("location_id" => 0, "department_id" => $lvalue, "user_id" => $user_id);
                $la_inserted = $this->Sitefunction->insertData("user_department_locations", $insert_dl);
            }
        }

        $this->session->set_flashdata('success', 'User map succesfully.');
        return redirect($_SERVER['HTTP_REFERER']);
    }*/

    //Re-created function @kiran@17062024#userAdminModule
    public function mapUserStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $postData = $this->input->post();
        $userId = $postData['user_id'];
        $siteId = $postData['site_id'];
        $plantId = $postData['plant_id'];
        $departmentId = $postData['department_id'];
        $userModules = $postData['user_modules'];
        $userRole = $postData['user_role'];
        $aggregatorStatus = $postData['user_aggregator_status'];
        $userResources = $postData['user_resources'];
        $userType = $postData['user_type'];
        $adminModules = $postData['user_admin_modules'];
        // @maulik@29-08-2024 ##Userpersona
        $user_group = $postData['user_group'];


        // @Nileh@27012025##manpower planning check added
        // $is_man_power_planning = $postData['is_man_power_planning'];
        $is_man_power_planning = $postData['is_man_power_planning'] ? 1 : 0;


        // echo "<pre>";print_r($postData);exit;

        $userModules = $userModules ? implode(',', $userModules) : '';
        $userResources = $userResources ? implode(',', $userResources) : '';

        //@kiran@05052025 - Improvement - Add option to select NA in admin for module purpose
        $module_marked_na = $postData['module_marked_na'] ? 1 : 0;
        if($module_marked_na == 1){
            $adminModules = ['00000'];
        }
        //end

        //@kiran17062024#userAdminModule - Note - This user has now been made an admin for the selected modules, and can therefore view all audits submitted in those modules in activity tab.
        // @maulik@18072024 - Allow user role IT admin to select admin modules.
        // $adminModules = $adminModules && $userRole == 5 ? implode(',', $adminModules) : '';
        $adminModules = $adminModules && ($userRole == 5 || $userRole == 7) ? implode(',', $adminModules) : '';
        // end@maulik
        $user_group = ($user_group == 0) ? null : $user_group; // @maulik@29-08-2024 ##Userpersona
        $updateUser = [
            'user_modules' => $userModules ?: '',
            'user_resources' => $userResources ?: '',
            'user_admin_modules' => $adminModules ?: '',
            'user_role' => $userRole,
            'user_aggregator_status' => isset($aggregatorStatus) && $aggregatorStatus != '' ? $aggregatorStatus : '0',
            'group_id' => $user_group !=='' ? $user_group : null, // @maulik@29-08-2024 ##Userpersona
            'is_man_power_planning' => $is_man_power_planning // @Nilesh@27012025##-manpower planning checked added
        ];

        if ($userType) {
            $updateUser['user_type'] = $userType;
        }

        //@mitesh@02042025#UserLog
        $existingUser = $this->getUserDetails($userId);

        $id = $this->Sitefunction->updateData('users', 'user_id', $userId, $updateUser);
        
        //@mitesh@02042025#UserLog
        $this->addUserLog('user','update', $userId, $existingUser);
        
        if ($departmentId) {
            $this->Sitefunction->deleteData('user_department_locations', 'user_id', $userId);
            $departmentId = is_array($departmentId) ? array_filter($departmentId) : [];
            foreach ($departmentId as $department) {
                $insertData = [
                    'location_id' => 0,
                    'department_id' => $department,
                    'user_id' => $userId,
                ];
                $this->Sitefunction->insertData('user_department_locations', $insertData);
            }
        }
        // @maulik@24102024#user map logs added
        $logData = [
            "action" => "Update",
            "table_name" => "users",
            "table_id" => $userId,
            "log_type" => "user_update",
            "additional_data" =>  "User map screen updated by user id = " . $this->user_id,
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        // end
        $userData = $this->Sitefunction->fetchData("users", array("user_id" => $id))[0] ?? ""; //@maulik@mixpanel-11/11/2024
        //@maulik@mixpanel-11/11/2024

        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - User mapping changed',
            array(
                // "Module ID" => $this->module_id,
                "Company ID" =>  $this->company_id,
                'User Name' => $userData->firstname . ' ' . $userData->lastname
            )
        );

        $this->session->set_flashdata('success', 'User map successfully.');
        $response = array('success' => true, 'message' => 'Created Successfully');
        echo json_encode($response);
        return true;
        // return redirect($_SERVER['HTTP_REFERER']);
    }

    public function userNotificationStatusChange()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        //echo "<pre>"; print_r($_POST); die;
        $status = $this->input->post("status");
        $type = $this->input->post("type");
        $id = $this->input->post("id");
        $status = $status == 'true' ? 1 : 0;
        if ($id) {

            $saveUserLog = false;
            //@mitesh@02042025#UserLog
            $existingUser = $this->getUserDetails($id);

            if ($type == "email") {
                $statusData = array("is_email_notification" => $status);
                $this->Sitefunction->updateData("users", "user_id", $id, $statusData);
                $saveUserLog = true;
            }
            else if($type == "push") {
                $statusData = array("is_push_notification" => $status);
                $this->Sitefunction->updateData("users", "user_id", $id, $statusData);
                $saveUserLog = true;
            }
            
            //@mitesh@02042025#UserLog
            if($saveUserLog)
            {
                $this->addUserLog('user','update', $id, $existingUser);
            }
        }
    }

    public function profile_store()
    {
        //Validate CSRF token
        // validateCsrf("custom_csrf_token_user_controller");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $user_id = $this->input->post("user_id");
        $firstname = $this->input->post("firstname");
        $lastname = $this->input->post("lastname");
        $email = $this->input->post("email");
        $employee_id = $this->input->post("employee_id");
        $employee_id_prefix = $this->input->post("employee_id_prefix"); // @maulik@06012025 - ## add employee prefix along with employee id
        //@kiran@24072026#mobileOtpLogin - Optional mobile + country code on web edit profile
        $mobile_number = trim((string) $this->input->post('mobile_number'));
        $country_code = trim((string) $this->input->post('country_code'));
        $mobile_number = $mobile_number !== '' ? preg_replace('/\D/', '', $mobile_number) : '';
        // $change_password = $this->input->post("change_password");
        // $old_password = $this->input->post("old_password");

        //@gunjan@10092024 - #vaptreport - Account Takeover via IDOR on Profile Update
        $user_id = $this->Sitefunction->decrypt($user_id);

        //@kiran@25082026#mobileOtpLogin - Verified mobile (OTP login) cannot be changed from profile edit
        $this->load->model('OtpServiceModel');
        if ($this->OtpServiceModel->isMobileVerifiedViaOtpLogin((int) $user_id)) {
            $existingMobile = $this->db
                ->select('mobile_number, country_code')
                ->from('users')
                ->where('user_id', (int) $user_id)
                ->limit(1)
                ->get()
                ->row();
            if ($existingMobile) {
                $mobile_number = preg_replace('/\D/', '', (string) ($existingMobile->mobile_number ?? ''));
                $country_code = trim((string) ($existingMobile->country_code ?? ''));
                if ($country_code === '') {
                    $country_code = '+91';
                }
            }
        }
        $logged_in_user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        if ($logged_in_user_id != $user_id) {
            $this->session->set_flashdata('error', 'Unauthorized action detected.');
            redirect($_SERVER['HTTP_REFERER']);
            die();
        }

        //@end

        if (!$firstname) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        //@maulik@06-01-2025 Check if the employee_id already contains the prefix
        if (strpos($employee_id, $employee_id_prefix) !== 0) {
            $employee_id = $employee_id_prefix . $employee_id;
        }
        //end@maulik

        $array_update = array(
            "firstname" => $firstname,//@kiran@26052025 - 385906 - Edit Profile First name & last name to be disabled - API //@kiran@06112025 - Improvement - Allow user to edit first name & last name in my profile screen
            "lastname" => $lastname,//@kiran@26052025 - 385906 - Edit Profile First name & last name to be disabled - API //@kiran@06112025 - Improvement - Allow user to edit first name & last name in my profile screen
            //"employee_id" => $employee_id,//@kiran@10042025 - email & emp edit removed profile
            //"email" => $email, //@kiran@10042025 - email & emp edit removed profile
            "updated_at" => CURRENT_DATETIME
        );

        //@kiran@24072026#mobileOtpLogin - Optional: update only when mobile number is entered
        if ($mobile_number !== '') {
            $mobileValidation = validate_mobile_number($country_code, $mobile_number, [
                'require_country_code' => true,
            ]);
            if ($mobileValidation !== true) {
                $this->session->set_flashdata('error', $mobileValidation);
                redirect($_SERVER['HTTP_REFERER']);
                return;
            }

            //@kiran@28072026#mobileOtpLogin - IT admin (role 7): mobile uniqueness scoped to company_id
            if ($this->User->isMobileNumberAlreadyInUse(
                $mobile_number,
                $user_id,
                $this->user_role,
                $this->company_id
            )) {
                $this->session->set_flashdata('error', 'This mobile number is already in use.');
                redirect($_SERVER['HTTP_REFERER']);
                return;
            }

            $array_update['mobile_number'] = $mobile_number;
            $array_update['country_code'] = $country_code;
        }else{
            $array_update['mobile_number'] = null;
            $array_update['country_code'] = null;
        }

        // @gunjan@20092024 - Call the custom helper function to validate the password
        // if ($change_password) {
        //     $validation = validate_password($change_password);
        //     if ($validation !== true) {
        //         $this->session->set_flashdata('error', $validation);
        //         redirect($_SERVER['HTTP_REFERER']);
        //     }

        //     // @gunjan@01102024 - Mandatory old password if password is not empty
        //     if ($old_password == '') {
        //         $this->session->set_flashdata('error', 'Please enter your Old password.');
        //         redirect($_SERVER['HTTP_REFERER']);
        //     }
        // }
        //@end

        if (isset($_FILES['user_avatar']) && $_FILES['user_avatar']['name']) {
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['user_avatar']['name'], 'image');
            if($valid_img){
                $this->load->model('ImageUpload');
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/";
                $array_update['user_avatar'] = $this->ImageUpload->file_upload($upload_path, 'user_avatar');
            }
        }

        $upd = $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $array_update);

        if (!$upd) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $session_data = $this->session->userdata("is_user_logged_in");
        $session_data['firstname'] = $firstname;
        $session_data['lastname'] = $lastname;
        $session_data['USER_NAME'] = $firstname . " " . $lastname;//@kiran@12052025
        $session_data['email'] = $email;
        $session_data['employee_id'] = $employee_id;
        if($array_update['user_avatar']){//@kiran@14052025 - Profile pic session issue resolved
            $session_data['user_avatar'] = $array_update['user_avatar']; // @maulik@17102024 - update new uploaded image from session
        }

        $this->session->set_userdata('is_user_logged_in', $session_data);

        $this->session->set_flashdata('success', 'Profile data updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function remove_image()
    {
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $array_update['user_avatar'] = '';

        $upd = $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $array_update);

        if (!$upd) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $session_data = $this->session->userdata("is_user_logged_in");
        $session_data['user_avatar'] = $array_update['user_avatar'];
        $this->session->set_userdata('is_user_logged_in', $session_data);

        $this->session->set_flashdata('success', 'Profile Image Remove .');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function mapAreaView()
    {
        $user_id = $this->input->get("user_id");
        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);
        $site_list = $this->Sitefunction->fetchData("sites", array("company_id" => $company_id, "deleted_at" => '0000-00-00 00:00:00'), "site_id,site_name");
        $user_data = $user_data;
        $assigned_data = $this->User->userAssignedAreas($user_id);
        $user_data->assigned_areas = $assigned_data->area_assigned ?? "";
        $this->load->view("user/user_area_map", ["user_id" => $user_id, "user_data" => $user_data, "site_list" => $site_list]);
    }

    public function mapAreaStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol

        $user_id = $this->input->post("user_id");
        $site_id = $this->input->post("site_id");
        $plant_id = $this->input->post("plant_id");
        $area_ids = $this->input->post("area_ids");

        $update_data = array(
            "site_id" => $site_id ?? 0,
            // "plant_id"=>$plant_id ?? 0,
        );

        $users = $this->SitefunctionIot->get_data_by_id("users", "user_id", $user_id, "site_id", array(), "", "", "", "row");
        $user_site = !empty($users) && !empty($users->site_id) ? $users->site_id : 0;
        if (!empty($user_site) && $user_site == $site_id) {
        } else {
            $this->Sitefunction->deleteData("user_areas", "user_id", $user_id);
            $this->Sitefunction->deleteData("user_plants", "user_id", $user_id);
        }

        //@mitesh@02042025#UserLog
        $existingUser = $this->getUserDetails($user_id);

        $this->Sitefunction->updateData("users", "user_id", $user_id, $update_data);
         
        //@mitesh@02042025#UserLog
        $this->addUserLog('user','update', $user_id, $existingUser);

        // if(empty($site_id)){
        // }

        /* $area_ids = array_filter($area_ids);
    
        if(!$area_ids){
            $this->Sitefunction->deleteData("user_areas","user_id",$user_id);
            redirect_back('admin/digital-twin-new/users');
        }

        $assigned_data = $this->User->userAssignedAreas($user_id);
        $assigned_areas = $assigned_data->area_assigned ? explode(',', $assigned_data->area_assigned) : array();

        $add_array = array_diff($area_ids, $assigned_areas);
        $add_array = array_filter($add_array);
        $remove_array = array_diff($assigned_areas, $area_ids);
        $remove_array = array_filter($remove_array);

        if($add_array){
            foreach ($add_array as $key => $value) {
                $insert_data = array(
                    "user_id"=>$user_id,
                    "area_id"=>$value,
                    "created_at"=>CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("user_areas",$insert_data);
            }
        }

        if($remove_array){
            foreach ($remove_array as $key => $value) {
                $this->db->query("DELETE FROM user_areas WHERE area_id = '".$value."' AND user_id = '".$user_id."'");
            }
        }*/

        respond_ajax_or_redirect_back('admin/digital-twin-new/users');
    }
    public function mapPlantView()
    {
        $user_id = $this->input->get("user_id");
        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);
        $site_list = $this->Sitefunction->fetchData("sites", array("company_id" => $company_id, "deleted_at" => '0000-00-00 00:00:00'), "site_id,site_name");
        $user_plants = $this->Sitefunction->getIdWiseDataAllData("user_plants", "user_id", $user_id);
        $plant_list = $this->SitefunctionIot->get_data_by_id("plants", "site_id", $user_data->site_id, "*", array("deleted_at" => "0000-00-00 00:00:00", "plant_status" => "0"));
        $user_area = $this->SitefunctionIot->get_data_by_id("user_areas", "user_id", $user_id, "GROUP_CONCAT(area_id) AS area_ids", array(), "", "", "", "row");
        $selected_area = !empty($user_area) && !empty($user_area->area_ids) ? explode(",", $user_area->area_ids) : array();
        $user_data = $user_data;
        $assigned_data = $this->User->userAssignedPlants($user_id);
        $user_data->assigned_plants = $assigned_data->plant_assigned ?? "";
        $assigneduser_data = $this->User->userAssignedAreas($user_id);
        $user_data->assigned_areas = $assigneduser_data->area_assigned ?? "";
        $this->load->view("user/user_plant_map", ["user_id" => $user_id, "user_data" => $user_data, "site_list" => $site_list, 'user_plants' => $user_plants, 'plant_list' => $plant_list, 'selected_area' => $selected_area]);
    }
    public function mapPlantStore()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        // exit();
        $user_id = $this->input->post("user_id");
        $site_id = $this->input->post("site_id");
        $plant_id = $this->input->post("plant_id");
        $area_ids = $this->input->post("area_ids");

        $update_data = array(
            "site_id" => $site_id ?? 0,
        );

        $this->Sitefunction->updateData("users", "user_id", $user_id, $update_data);

        $plant_id = is_array($plant_id) ? array_filter($plant_id) : [];
        $area_ids = is_array($area_ids) ? array_filter($area_ids) : [];

        if (!$plant_id) {
            $this->Sitefunction->deleteData("user_plants", "user_id", $user_id);
        }
        if (!$area_ids) {
            $this->Sitefunction->deleteData("user_areas", "user_id", $user_id);
        }
        if (!$plant_id && !$area_ids) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        $assigned_data = $this->User->userAssignedPlants($user_id);
        $assigned_plants = $assigned_data->plant_assigned ? explode(',', $assigned_data->plant_assigned) : array();

        $add_array = array_diff($plant_id, $assigned_plants);
        $add_array = array_filter($add_array);
        $remove_array = array_diff($assigned_plants, $plant_id);
        $remove_array = array_filter($remove_array);

        if ($add_array) {
            foreach ($add_array as $key => $value) {
                $insert_data = array(
                    "user_id" => $user_id,
                    "plant_id" => $value,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("user_plants", $insert_data);
            }
        }

        if ($remove_array) {
            foreach ($remove_array as $key => $value) {
                $this->db->query("DELETE FROM user_plants WHERE plant_id = '" . $value . "' AND user_id = '" . $user_id . "'");
            }
        }

        $assigneduser_data = $this->User->userAssignedAreas($user_id);
        $assigned_areas = $assigneduser_data->area_assigned ? explode(',', $assigneduser_data->area_assigned) : array();

        $add_area_array = array_diff($area_ids, $assigned_areas);
        $add_area_array = array_filter($add_area_array);
        $remove_area_array = array_diff($assigned_areas, $area_ids);
        $remove_area_array = array_filter($remove_area_array);

        if ($add_area_array) {
            foreach ($add_area_array as $key => $value) {
                $insert_data = array(
                    "user_id" => $user_id,
                    "area_id" => $value,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("user_areas", $insert_data);
            }
        }

        if ($remove_area_array) {
            foreach ($remove_area_array as $key => $value) {
                $this->db->query("DELETE FROM user_areas WHERE area_id = '" . $value . "' AND user_id = '" . $user_id . "'");
            }
        }


        redirect($_SERVER['HTTP_REFERER']);
    }

    // new add plant + area
    public function mapPlantStore_new()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol

        // echo "<pre>";print_r($_REQUEST);exit();
        // exit();
        $user_id = $this->input->post("user_id");
        $site_id = $this->input->post("site_id");
        $plant_ids = $this->input->post("plant_ids");
        $area_ids = $this->input->post("area_ids");
        $line_ids = $this->input->post("line_ids");
        $id = $this->input->post("id");

        // $update_data = array(
        //     "site_id"=>$site_id ?? 0,
        // );

        // $this->Sitefunction->updateData("users","user_id",$user_id,$update_data);

        $plant_ids = is_array($plant_ids) ? array_filter($plant_ids) : [];
        $area_ids = is_array($area_ids) ? array_filter($area_ids) : [];
        $line_ids = is_array($line_ids) ? array_filter($line_ids) : [];

        $assigned_data = $this->User->userAssignedPlants($user_id);//@mitesh@02042025#UserLog - Code added and commented same line below
        $assigneduser_data = $this->User->userAssignedAreas($user_id);//@mitesh@02042025#UserLog - Code added and commented same line below
        $assignedLine_data = $this->User->userAssignedLines($user_id); //@mitesh@02042025#UserLog - Code added and commented same line below

        if (!$plant_ids) {
            $this->Sitefunction->deleteData("user_plants", "user_id", $user_id);
            $assigned_data->plant_assigned = null;
            $assigned_data->user_id = null;
        }
        if (!$area_ids) {
            $this->Sitefunction->deleteData("user_areas", "user_id", $user_id);
            $assigneduser_data->area_assigned = null;
            $assigneduser_data->user_id = null;
        }
        if (!$line_ids) {
            //$this->Sitefunction->deleteData("user_areas", "user_id", $user_id);
            $this->Sitefunction->deleteData("user_lines", "user_id", $user_id);//@kiran@13052025 - Bug :- Area mapping to user getting disabled if we click on submit again or mapp other area to the user again.
        }
        if (!$plant_ids && !$area_ids && !$area_ids) {
            respond_ajax_or_redirect_back('admin/digital-twin-new/users');
        }
        
        //$assigned_data = $this->User->userAssignedPlants($user_id);//@mitesh@02042025#UserLog - Code commented and moved same line above
        $assigned_plants = $assigned_data->plant_assigned ? explode(',', $assigned_data->plant_assigned) : array();

        $add_array = array_diff($plant_ids, $assigned_plants);
        $add_array = array_filter($add_array);
        $remove_array = array_diff($assigned_plants, $plant_ids);
        $remove_array = array_filter($remove_array);

        if ($add_array) {
            foreach ($add_array as $key => $value) {
                $plantdata = $this->Sitefunction->fetchData("plants", array("plant_id" => $value), "site_id")[0] ?? "";
                $insert_data = array(
                    "user_id" => $user_id,
                    "plant_id" => $value,
                    "site_id" => $plantdata->site_id ?? NULL,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("user_plants", $insert_data);
            }
        }

        //@mitesh@02042025#UserLog
        $additionalData['plants'] = $assigned_data->plant_assigned;

        if ($remove_array) {
            foreach ($remove_array as $key => $value) {
                $this->db->query("DELETE FROM user_plants WHERE plant_id = '" . $value . "' AND user_id = '" . $user_id . "'");
            }
        }

        //$assigneduser_data = $this->User->userAssignedAreas($user_id);//@mitesh@02042025#UserLog - Code commented and moved same line above
        $assigned_areas = $assigneduser_data->area_assigned ? explode(',', $assigneduser_data->area_assigned) : array();

        $add_area_array = array_diff($area_ids, $assigned_areas);
        $add_area_array = array_filter($add_area_array);
        $remove_area_array = array_diff($assigned_areas, $area_ids);
        $remove_area_array = array_filter($remove_area_array);

        if ($add_area_array) {
            foreach ($add_area_array as $key => $value) {
                $insert_data = array(
                    "user_id" => $user_id,
                    "area_id" => $value,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("user_areas", $insert_data);
            }
        }

        if ($remove_area_array) {
            foreach ($remove_area_array as $key => $value) {
                $this->db->query("DELETE FROM user_areas WHERE area_id = '" . $value . "' AND user_id = '" . $user_id . "'");
            }
        }

        //@mitesh@02042025#UserLog
        $additionalData['areas'] = $assigneduser_data->area_assigned;

        //$assignedLine_data = $this->User->userAssignedLines($user_id);//@mitesh@02042025#UserLog - Code commented and moved same line above
        $assigned_lines = $assignedLine_data->line_assigned ? explode(',', $assignedLine_data->line_assigned) : array();

        $add_line_array = array_diff($line_ids, $assigned_lines);
        $add_line_array = array_filter($add_line_array);
        $remove_line_array = array_diff($assigned_lines, $line_ids);
        $remove_line_array = array_filter($remove_line_array);

        if ($add_line_array) {
            foreach ($add_line_array as $key => $value) {
                $insert_data = array(
                    "user_id" => $user_id,
                    "line_id" => $value,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("user_lines", $insert_data);
            }
        }

        if ($remove_line_array) {
            foreach ($remove_line_array as $key => $value) {
                $this->db->query("DELETE FROM user_lines WHERE line_id = '" . $value . "' AND user_id = '" . $user_id . "'");
            }
        }

        //@mitesh@02042025#UserLog
        $additionalData['lines'] = $assignedLine_data->line_assigned;
        $this->addUserLog('plant','update', $user_id,null,$additionalData);

        respond_ajax_or_redirect_back('admin/digital-twin-new/users');
    }

    public function delete_user_plant()
    {
        $id = $this->input->get("id");
        $plant_id = $this->input->get("plant_id");
        $user_id = $this->input->get("user_id");
        if ($id > 0) {
            //@mitesh@02042025#UserLog
            $assigned_data = $this->User->userAssignedPlants($user_id);
            $this->Sitefunction->deleteData("user_plants", "id", $id);
            #ActivityLog-start @Nilesh@05112026 Digital Twin user plant delete
            $logData = [
                "action" => "delete",
                "table_name" => "user_plants",
                "table_id" => $id,
                "log_type" => 'user_plant_delete',
                "additional_data" => "Digital Twin user plant delete, id = " . $id . ", plant_id = " . $plant_id . ", user_id = " . $user_id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            //@mitesh@02042025#UserLog
            $additionalData['plants'] = $assigned_data->plant_assigned;
            $this->addUserLog('plant','delete', $user_id,null,$additionalData);
        }
        if ($plant_id > 0 && $user_id > 0) {
            $area_list = $this->SitefunctionIot->get_data_by_id("departments", "plant_id", $plant_id);
            if ($area_list) {
                foreach ($area_list as $key => $value) {
                    $this->db->query("DELETE FROM user_areas WHERE area_id = '" . $value->area_id . "' AND user_id = '" . $user_id . "'");
                }
            }
        }
    }

    public function userInsertCSV21052024()
    {
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata("company_data")['company_id'];
        // add assign module to user upload #vipin@05Oct2023
        $assign_modules = $this->input->post("assign_modules");
        $user_modules = '';
        if (!empty($assign_modules)) {
            $user_modules = implode(',', $assign_modules);
        }

        if (!$_FILES['user_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);

        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file, "r");
        // @pravesh @20052024 @ check column name of uploaded file
        while (($data = fgetcsv($handle, 10000, ",")) !== FALSE) {
            if ($data[0] !== 'firstname' || $data[1] !== 'lastname' ||  $data[2] !== 'email' ||  $data[3] !== 'employee_id' ||  $data[4] !== 'user_type' ||  $data[5] !== 'password' ||  $data[6] !== 'mobile_number' ||  $data[7] !== 'mobile_number2' ||  $data[8] !== 'land_line_no1' ||  $data[9] !== 'land_line_no2' ||  $data[10] !== 'plant_id' ||  $data[11] !== 'area_id' ||  $data[12] !== 'line_id' ||  $data[13] !== 'resource_id') {
                $this->session->set_flashdata('error', 'Invalid CSV format. Please try correct format.');
                redirect($_SERVER['HTTP_REFERER']);
            }
            break;
        }

        $w = 0;
        $second_incre = 1;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $duration = "10" . $second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));

            if ($w > 0) {

                $firstname = addslashes($data[0]);
                $lastname = addslashes($data[1]);
                $email = addslashes($data[2]);
                $employee_id = addslashes($data[3]);
                // To take only alphabates with space in name #vipin@10Aug2023

                //  echo '<pre>';print_r($data); echo '</pre>';exit;        
                if (!preg_match('/^[A-Za-z\s]+$/', $firstname) || (!preg_match('/^[A-Za-z\s]+$/', $lastname) && !empty($lastname))) {
                    $this->session->set_flashdata('error', 'First Name and Last Name should be only alphabet.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
                // //@kiran@15-5-2023 usertype taking anyname issue resolved
                $user_type = addslashes($data[4]);
                $user_type = ($user_type != 'Approver') ? "Normal" : $user_type;

                $password = addslashes($data[5]) ?? 12345;
                // Add mobile number field #maulik@28Feb2024
                $mobile1 = isset($data[6]) ? addslashes($data[6]) : '';
                // @pravesh @17052024 @add mobile no 2, land-line1 and land-line2
                $mobile2 = isset($data[7]) ? addslashes($data[7]) : '';
                $land_line_no1 = isset($data[8]) ? addslashes($data[8]) : '';
                $land_line_no2 = isset($data[9]) ? addslashes($data[9]) : '';
                // Check if mobile number is either empty or a valid 10-digit number
                if (!empty($mobile1) && !preg_match('/^[0-9]{10}$/', $mobile1)) {
                    continue;
                }
                if (!empty($mobile2) && !preg_match('/^[0-9]{10}$/', $mobile2)) {
                    continue;
                }
                // end
                if (!$email || !$firstname) {
                    continue;
                }



                // resource_id
                $resource_ids_str = isset($data[13]) ? addslashes($data[13]) : '';
                $resource_ids = explode(',', $resource_ids_str);
                $resource_id_exist = true;
                foreach ($resource_ids as $resource_id) {
                    $resource_exists = $this->Sitefunction->fetchData("locations", array("location_id" => $resource_id, "deleted_at" => "0000-00-00 00:00:00"))[0] ?? "";
                    if (!$resource_exists) {
                        $resource_id_exist = false;
                        // $this->session->set_flashdata('error', 'Resource ids is not exist.');
                        continue;
                    }
                }

                $password_new = $this->Sitefunction->hashPassword($password);
                $plant_id = isset($data[10]) ? addslashes($data[10]) : '';
                $plantdata = $this->Sitefunction->fetchData("plants", array("plant_id" => $plant_id), "site_id")[0] ?? "";

                // echo $plant_id;
                // exit;

                $area_ids_str = isset($data[11]) ? addslashes($data[11]) : '';
                $area_ids = explode(',', $area_ids_str);

                $line_ids_str = isset($data[12]) ? addslashes($data[12]) : '';
                $line_ids = explode(',', $line_ids_str);

                $insert_user = array(
                    "firstname" => $firstname ?? '',
                    "lastname" => $lastname ?? '',
                    "email" => $email,
                    "user_type" => $user_type,
                    "user_role" => 3,
                    "company_id" => $company_id,
                    "site_id" => $plant_id ? $plantdata->site_id : $this->site_id,
                    "password" => $password_new,
                    "user_modules" => $user_modules ?? "",
                    "employee_id" => $employee_id ?? "",
                    "created_at" => $current_date,
                    "user_status" => 0,
                    "mobile_number" => $mobile1, //#maulik@28Feb2024 
                    "mobile_number2" => $mobile2, // @praveh @17052024 @add mobile no. 2, land-line-1 and land-line-2
                    "landline1" => $land_line_no1,
                    "landline2" => $land_line_no2,
                    "user_resources" => $resource_id_exist ? $resource_ids_str : null,
                );
                //Add login user site to new created user
                // if ($this->user_role == 5) {
                //     $insert_user['site_id'] = $this->site_id;
                // }

                $email_already = $this->Sitefunction->fetchData("users", array("email" => $email, "deleted_at" => "0000-00-00 00:00:00"), "user_id")[0] ?? "";
                if ($email_already) {
                    $this->Sitefunction->updateData("users", "user_id", $email_already->user_id, array("site_id" => $plant_id ? $plantdata->site_id : $this->site_id));
                    $plant_already = $this->Sitefunction->fetchData("user_plants", array("user_id" => $email_already->user_id, "plant_id" => $plant_id))[0] ?? "";
                    if (!$plant_already) {
                        $this->mapPlantToUser($plant_id, $email_already->user_id);
                    }
                    foreach ($area_ids as $key => $value) {
                        $area_already = $this->Sitefunction->fetchData("user_areas", array("user_id" => $email_already->user_id, "area_id" => $value))[0] ?? "";
                        if (!$area_already) {
                            $this->mapAreasToUser($area_ids, $email_already->user_id);
                        }
                    }
                    foreach ($line_ids as $key => $value) {
                        $line_already = $this->Sitefunction->fetchData("user_lines", array("user_id" => $email_already->user_id, "line_id" => $value))[0] ?? "";
                        if (!$line_already) {
                            $this->mapLinesToUser($line_ids, $email_already->user_id);
                        }
                    }

                    $inserted_id = $email_already->user_id;
                    $this->session->set_flashdata('success', 'User updated successfully');
                } else {
                    $employe_already = $this->Sitefunction->fetchData("users", array("employee_id" => $employee_id, "deleted_at" => "0000-00-00 00:00:00", "company_id" => $company_id), "user_id")[0] ?? "";

                    if ($employe_already) {
                        $this->session->set_flashdata('error', 'Employee id already registered.');
                        continue;
                    }

                    $inserted_id = $this->Sitefunction->insertData("users", $insert_user);
                    if ($inserted_id) {
                        // plant_id
                        $plant_id = addslashes($data[7]);
                        if ($plant_id) {
                            $this->mapPlantToUser($plant_id, $inserted_id);
                        }

                        // area_id

                        if ($area_ids) {
                            $this->mapAreasToUser($area_ids, $inserted_id);
                        }


                        // line_id

                        if ($line_ids) {
                            $this->mapLinesToUser($line_ids, $inserted_id);
                        }
                    }
                    $qrcode_image = $this->generateUserQRCode($inserted_id, $insert_user);
                    $update_qr = array("user_qrcode" => $qrcode_image);
                    $this->Sitefunction->updateData("users", "user_id", $inserted_id, $update_qr);

                    $this->session->set_flashdata('success', 'User inserted successfully.');
                }
            }

            $second_incre++;
            $w++;
        }
        // echo 'rjh';
        // exit;
        fclose($handle);
        if (!$inserted_id) {
            $this->session->set_flashdata('error', 'Insert Error.');
            redirect($_SERVER['HTTP_REFERER']);
        }


        redirect($_SERVER['HTTP_REFERER']);
    }

    //  @pravesh@04062024 - Plant Id should be save in basis of area id in user bulk upload-1
    // @maulik@25-07-2024 - update user data if email is already exist
    public function userInsertCSVmaulik_16122024()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata("company_data")['company_id'];
        $assign_modules = $this->input->post("assign_modules");
        $user_modules = '';
        if (!empty($assign_modules)) {
            $user_modules = implode(',', $assign_modules);
        }
        if (!$_FILES['user_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);

        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file, "r");

        // Validate CSV header
        $headers = fgetcsv($handle, 10000, ",");
        if ($headers !== ['firstname', 'lastname', 'email', 'department', 'employee_id', 'user_type', 'password', 'mobile_number', 'mobile_number2', 'land_line_no1', 'land_line_no2', 'plant_id', 'area_id', 'line_id', 'resource_id']) {
            $this->session->set_flashdata('error', 'Invalid CSV format. Please try correct format.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $second_incre = 1;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $duration = "10" . $second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));

            $firstname = addslashes($data[0]) ?? '';
            $lastname = addslashes($data[1]) ?? '';
            $email = addslashes($data[2]) ?? '';
            $department = addslashes($data[3]) ?? '';
            $employee_id = addslashes($data[4]) ?? '';

            if (!empty($firstname) && !preg_match('/^[A-Za-z\s]+$/', trim($firstname)) || (!empty($lastname) && !preg_match('/^[A-Za-z\s]+$/', trim($lastname)))) {
                $this->session->set_flashdata('error', 'First Name and Last Name should be only alphabet.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $user_type = addslashes($data[5]);
            $user_type = ($user_type != 'Approver') ? "Normal" : $user_type;

            $password = !empty($data[6]) ? addslashes($data[6]) : 12345;
            $mobile1 = isset($data[7]) ? addslashes($data[7]) : '';
            $mobile2 = isset($data[8]) ? addslashes($data[8]) : '';
            $land_line_no1 = isset($data[9]) ? addslashes($data[9]) : '';
            $land_line_no2 = isset($data[10]) ? addslashes($data[10]) : '';

            if (!empty($mobile1) && !preg_match('/^[0-9]{10}$/', $mobile1)) {
                continue;
            }
            if (!empty($mobile2) && !preg_match('/^[0-9]{10}$/', $mobile2)) {
                continue;
            }

            if (!$email || !$firstname) {
                continue;
            }
            // echo '<pre>';print_r($data);exit;
            $password_new = $this->Sitefunction->hashPassword($password);
            $plant_id = !empty($data[11]) ? addslashes($data[11]) : '';

            $area_ids_str = !empty($data[12]) ? addslashes($data[12]) : '';
            $area_ids = explode('##', $area_ids_str);

            $line_ids_str = !empty($data[13]) ? addslashes($data[13]) : '';
            $line_ids = explode('##', $line_ids_str);

            // @maulik@26-07-2024 - append emp_id prefix with emp id
            $prefix = $this->Sitefunction->fetchData("companies", array("company_id" => $company_id))[0] ?? "";
            if (!empty($prefix)) {
                $newEmpId = $prefix->emp_id_prefix . $employee_id;
            }
            $insert_user = array(
                "firstname" => $firstname ?? '',
                "lastname" => $lastname ?? '',
                "email" => $email,
                "user_type" => $user_type,
                "user_role" => 3,
                "company_id" => $company_id,
                "password" => $password_new,
                "user_modules" => $user_modules ?? "",
                // "employee_id" => $employee_id ?? "",
                "employee_id" => $newEmpId ?? "",
                "created_at" => $current_date,
                "user_status" => 0,
                "mobile_number" => $mobile1,
                "mobile_number2" => $mobile2,
                "landline1" => $land_line_no1,
                "landline2" => $land_line_no2,
                "department" => $department,
                "is_new_password" => 1  //@gunjan@26092024 - is_new_password check is on while uploading bulk users for password validation
            );


            $plantdata = $this->Sitefunction->fetchData("plants", array("plant_id" => $plant_id, "deleted_at" => '0000-00-00 00:00:00'), "site_id")[0] ?? "";
            $companyMatch = false;

            if ($plantdata) {
                $sitedata = $this->Sitefunction->fetchData("sites", array("site_id" => $plantdata->site_id, "deleted_at" => '0000-00-00 00:00:00'), "company_id")[0] ?? "";
                if ($company_id == $sitedata->company_id && $sitedata) {
                    $insert_user["site_id"] = $plantdata->site_id;
                    $insert_user["plant_id"] = $plant_id;
                    $companyMatch = true;
                } else {
                    $insert_user["site_id"] = '';
                }
            } else {
                $insert_user["site_id"] = '';
            }

            $email_already = $this->Sitefunction->fetchData("users", array("email" => $email, "deleted_at" => "0000-00-00 00:00:00"), "user_id")[0] ?? "";
            // echo '<pre>';print_r($email_already->user_id);exit;
            $employee_id_already = $this->Sitefunction->fetchData("users", array("employee_id" => $prefix->emp_id_prefix . $employee_id, "deleted_at" => "0000-00-00 00:00:00"), "user_id")[0] ?? "";
            // update records
            if ($email_already) {
                // echo '<pre>';print_r('update');exit;
                $insert = false;
                $plantArray = array("plant_id" => $plant_id);
                $plant_already = $this->Sitefunction->fetchData("user_plants", array("user_id" => $email_already->user_id, "plant_id" => $plant_id))[0] ?? "";
                if (!$plant_already) {
                    $this->mapPlantToUser($plant_id, $email_already->user_id);
                }


                if (!empty($area_ids)) {
                    $areadataToRemove = $this->Sitefunction->fetchData("user_areas", array("user_id" => $email_already->user_id))[0] ?? "";
                    if ($areadataToRemove) {
                        $this->Sitefunction->deleteData("user_areas", "user_id", $email_already->user_id);
                    }
                    foreach ($area_ids as $value) {
                        $area_already = $this->Sitefunction->fetchData("user_areas", array("user_id" => $email_already->user_id, "area_id" => $value));
                        if (!$area_already) {
                            $this->mapAreasToUser($plant_id, $area_ids, $email_already->user_id);
                        }
                    }
                }
                if (!empty($line_ids)) {
                    $lineDataToRemove = $this->Sitefunction->fetchData("user_lines", array("user_id" => $email_already->user_id))[0] ?? "";
                    if ($lineDataToRemove) {
                        $this->Sitefunction->deleteData("user_lines", "user_id", $email_already->user_id);
                    }
                    foreach ($line_ids as $value) {
                        $line_already = $this->Sitefunction->fetchData("user_lines", array("user_id" => $email_already->user_id, "line_id" => $value))[0] ?? "";
                        if (!$line_already) {
                            $this->mapLinesToUser($area_ids, $line_ids, $email_already->user_id);
                        }
                    }
                }

                if (empty($data[11])) {
                    $this->Sitefunction->deleteData("user_plants", "user_id", $email_already->user_id);
                }
                if (empty($data[12])) {
                    $this->Sitefunction->deleteData("user_areas", "user_id", $email_already->user_id);
                }
                if (empty($data[13])) {
                    $this->Sitefunction->deleteData("user_lines", "user_id", $email_already->user_id);
                }
                $this->Sitefunction->updateData("users", "user_id", $email_already->user_id, $insert_user);
                $this->session->set_flashdata('success', 'User updated successfully');
            } else if ($employee_id_already) {
                $this->session->set_flashdata('error', 'Employee id already exist');
                redirect($_SERVER['HTTP_REFERER']);
            } else {
                // inserting user with plant,area and line 
                $insert = true;
                $inserted_id = $this->Sitefunction->insertData("users", $insert_user);

                if ($companyMatch && $insert) {
                    $plant_already = $this->Sitefunction->fetchData("user_plants", array("user_id" => $inserted_id, "plant_id" => $plant_id))[0] ?? "";
                    if (!$plant_already) {
                        $this->mapPlantToUser($plant_id, $inserted_id);
                    }

                    foreach ($area_ids as $value) {
                        $area_already = $this->Sitefunction->fetchData("user_areas", array("user_id" => $inserted_id, "area_id" => $value))[0] ?? "";
                        if (!$area_already) {
                            $this->mapAreasToUser($plant_id, $area_ids, $inserted_id);
                        }
                    }

                    foreach ($line_ids as $value) {
                        $line_already = $this->Sitefunction->fetchData("user_lines", array("user_id" => $inserted_id, "line_id" => $value))[0] ?? "";
                        if (!$line_already) {
                            $this->mapLinesToUser($area_ids, $line_ids, $inserted_id);
                        }
                    }
                }
                $this->session->set_flashdata('success', 'User added successfully');
            }
            $second_incre++;
        }
        fclose($handle);
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function userInsertCSV_25022026()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata("company_data")['company_id'];
        $assign_modules = $this->input->post("assign_modules");
        $user_modules = '';
        if (!empty($assign_modules)) {
            $user_modules = implode(',', $assign_modules);
        }
        if (!$_FILES['user_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);

        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $employee_salary_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"employee_salary_status",array(),"","","","row")->employee_salary_status ?? 0;

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file, "r");

        // Validate CSV header
        $headers = fgetcsv($handle, 10000, ",");
        // @maulik@16122024 - add field user designation, role type and date of joining
        
        if($employee_salary_status == 1){
            // echo "<pre>";print_r($headers);exit;
            if ($headers !== ['firstname', 'lastname', 'email', 'department', 'employee_id', 'user_type', 'password', 'mobile_number', 'land_line_no1', 'plant_id', 'area_id', 'line_id', 'resource_id', 'user_designation', 'role_type', 'date_of_joining(dd/mm/yyyy)', 'employee_salary']) {
                $this->session->set_flashdata('error', 'Invalid CSV format. Please try correct format.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        }else{
            if ($headers !== ['firstname', 'lastname', 'email', 'department', 'employee_id', 'user_type', 'password', 'mobile_number', 'land_line_no1', 'plant_id', 'area_id', 'line_id', 'resource_id', 'user_designation', 'role_type', 'date_of_joining(dd/mm/yyyy)']) 
            {
                if ($headers !== ['firstname', 'lastname', 'email', 'department', 'employee_id', 'user_type', 'password', 'mobile_number', 'land_line_no1', 'plant_id', 'area_id', 'line_id', 'resource_id', 'user_designation', 'role_type', 'date_of_joining(dd/mm/yyyy)', 'employee_salary']) {
                    $this->session->set_flashdata('error', 'Invalid CSV format. Please try correct format.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }
        }

        $second_incre = 1;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // echo '<pre>';print_r($data);exit;
            $duration = "10" . $second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));

            $firstname = addslashes($data[0]) ?? '';
            $lastname = addslashes($data[1]) ?? '';
            $email = addslashes($data[2]) ?? '';
            $department = addslashes($data[3]) ?? '';
            $employee_id = addslashes($data[4]) ?? '';

            if (!empty($firstname) && !preg_match('/^[A-Za-z\s]+$/', trim($firstname)) || (!empty($lastname) && !preg_match('/^[A-Za-z\s]+$/', trim($lastname)))) {
                $this->session->set_flashdata('error', 'First Name and Last Name should be only alphabet.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $user_type = addslashes($data[5]);
            $user_type = ($user_type != 'Approver') ? "Normal" : $user_type;

            $password = !empty($data[6]) ? addslashes($data[6]) : 12345;
            $mobile1 = isset($data[7]) ? addslashes($data[7]) : '';
            $mobile1 = $mobile1 != '' ? sprintf('%.0F', $mobile1) : '';
            // $mobile2 = isset($data[8]) ? addslashes($data[8]) : '';
            $land_line_no1 = isset($data[8]) ? addslashes($data[8]) : '';
            $land_line_no1 = $land_line_no1 != '' ? sprintf('%.0F', $land_line_no1) : '';
            // $land_line_no2 = isset($data[10]) ? addslashes($data[10]) : '';

            if (!empty($mobile1) && !preg_match('/^[0-9]{10}$/', $mobile1)) {
                continue;
            }
            if (!empty($mobile2) && !preg_match('/^[0-9]{10}$/', $mobile2)) {
                continue;
            }

            if (!$email || !$firstname) {
                continue;
            }
            // echo '<pre>';print_r($data);exit;
            $password_new = $this->Sitefunction->hashPassword($password);
            $plant_id = !empty($data[9]) ? addslashes($data[9]) : '';

            $area_ids_str = !empty($data[10]) ? addslashes($data[10]) : '';
            $area_ids = explode('##', $area_ids_str);

            $line_ids_str = !empty($data[11]) ? addslashes($data[11]) : '';
            $line_ids = explode('##', $line_ids_str);

            //@maulik@16122024 - add field user designation, role type and date of joining
            $user_designation = isset($data[13]) ? addslashes($data[13]) : '';
            $role_type = isset($data[14]) ? addslashes($data[14]) : '';
            $doj = isset($data[15]) ? addslashes($data[15]) : '';
            $employee_salary = isset($data[16]) ? addslashes($data[16]) : '';
          
            //@mitesh@17062025
            $date = DateTime::createFromFormat('d/m/Y', $doj);
            if ($date) {
                $doj =  $date->format('Y-m-d H:i:s');
            } else {
                $doj = "";
            }

            // @maulik@26-07-2024 - append emp_id prefix with emp id
            $prefix = $this->Sitefunction->fetchData("companies", array("company_id" => $company_id))[0] ?? "";
            if (!empty($prefix)) {
                $newEmpId = $prefix->emp_id_prefix . $employee_id;
            }
            $insert_user = array(
                "firstname" => $firstname ?? '',
                "lastname" => $lastname ?? '',
                "email" => $email,
                "user_type" => $user_type,
                "user_role" => 3,
                "company_id" => $company_id,
                "password" => $password_new,
                "user_modules" => $user_modules ?? "",
                // "employee_id" => $employee_id ?? "",
                "employee_id" => $newEmpId ?? "",
                "created_at" => $current_date,
                "user_status" => 0,
                "mobile_number" => $mobile1,
                // "mobile_number2" => $mobile2,
                "landline1" => $land_line_no1,
                // "landline2" => $land_line_no2,
                "department" => $department,
                "is_new_password" => 1,  //@gunjan@26092024 - is_new_password check is on while uploading bulk users for password validation
                "user_designation" => $user_designation ?? null,  //@maulik@16122024 - add field user designation, role type and date of joining
                "role_type" => $role_type ?? null,  //@maulik@16122024 - add field user designation, role type and date of joining
                "date_of_joining" => !empty($doj) ? $doj : null,  //@maulik@16122024 - add field user designation, role type and date of joining
                "employee_salary" => $employee_salary ?? null
            );


            $plantdata = $this->Sitefunction->fetchData("plants", array("plant_id" => $plant_id, "deleted_at" => '0000-00-00 00:00:00'), "site_id")[0] ?? "";
            $companyMatch = false;

            if ($plantdata) {
                $sitedata = $this->Sitefunction->fetchData("sites", array("site_id" => $plantdata->site_id, "deleted_at" => '0000-00-00 00:00:00'), "company_id")[0] ?? "";
                if ($company_id == $sitedata->company_id && $sitedata) {
                    $insert_user["site_id"] = $plantdata->site_id;
                    $insert_user["plant_id"] = $plant_id;
                    $companyMatch = true;
                } else {
                    $insert_user["site_id"] = '';
                }
            } else {
                $insert_user["site_id"] = '';
            }

            //@kiran@03092025 - Bug - QA - User is not able to map resources to particular user using bulk upload.
            $resource_ids_str = !empty($data[12]) ? addslashes($data[12]) : '';
            $resource_ids = explode('##', $resource_ids_str);
            $valid_resource_ids = [];
            if (!empty($resource_ids_str)) {
                foreach ($resource_ids as $resource_id) {
                    $resource_exists = $this->Sitefunction->fetchData(
                        "locations",
                        array(
                            "location_id" => $resource_id,
                            "company_id" => $this->company_id,
                            "deleted_at" => "0000-00-00 00:00:00"
                        )
                    )[0] ?? "";
                    if ($resource_exists) {
                        $valid_resource_ids[] = $resource_id;
                    }
                }
                if (!empty($valid_resource_ids)) {
                    $insert_user['user_resources'] = implode(',', $valid_resource_ids);
                }
            }
            //end@kiran


            $email_already = $this->Sitefunction->fetchData("users", array("email" => $email, "deleted_at" => "0000-00-00 00:00:00","company_id"=>$company_id), "user_id,user_modules")[0] ?? "";
            // echo '<pre>';print_r($email_already->user_id);exit;
            $employee_id_already = $this->Sitefunction->fetchData("users", array("employee_id" => $prefix->emp_id_prefix . $employee_id, "deleted_at" => "0000-00-00 00:00:00","company_id"=>$company_id), "user_id")[0] ?? "";
            // update records
            if ($email_already) {
                // echo '<pre>';print_r('update');exit;
                $insert = false;
                $plantArray = array("plant_id" => $plant_id);
                $plant_already = $this->Sitefunction->fetchData("user_plants", array("user_id" => $email_already->user_id, "plant_id" => $plant_id))[0] ?? "";
                if (!$plant_already) {
                    $this->mapPlantToUser($plant_id, $email_already->user_id);
                }


                if (!empty($area_ids)) {
                    $areadataToRemove = $this->Sitefunction->fetchData("user_areas", array("user_id" => $email_already->user_id))[0] ?? "";
                    if ($areadataToRemove) {
                        $this->Sitefunction->deleteData("user_areas", "user_id", $email_already->user_id);
                    }
                    foreach ($area_ids as $value) {
                        $area_already = $this->Sitefunction->fetchData("user_areas", array("user_id" => $email_already->user_id, "area_id" => $value));
                        if (!$area_already) {
                            $this->mapAreasToUser($plant_id, $area_ids, $email_already->user_id);
                        }
                    }
                }
                if (!empty($line_ids)) {
                    $lineDataToRemove = $this->Sitefunction->fetchData("user_lines", array("user_id" => $email_already->user_id))[0] ?? "";
                    if ($lineDataToRemove) {
                        $this->Sitefunction->deleteData("user_lines", "user_id", $email_already->user_id);
                    }
                    foreach ($line_ids as $value) {
                        $line_already = $this->Sitefunction->fetchData("user_lines", array("user_id" => $email_already->user_id, "line_id" => $value))[0] ?? "";
                        if (!$line_already) {
                            $this->mapLinesToUser($area_ids, $line_ids, $email_already->user_id);
                        }
                    }
                }

                if (empty($data[9])) {
                    $this->Sitefunction->deleteData("user_plants", "user_id", $email_already->user_id);
                }
                if (empty($data[10])) {
                    $this->Sitefunction->deleteData("user_areas", "user_id", $email_already->user_id);
                }
                if (empty($data[11])) {
                    $this->Sitefunction->deleteData("user_lines", "user_id", $email_already->user_id);
                }

                //@kiran@26052025-Bug :- I had previously mapped 3 NPD modules to the user Abhineet Garg: (Npd schedule , NPD QAV User Master (IT Use Only), 100141 - MOHINDRA FASTENERS LTD. - N). Now, all NPD modules have been unmapped or removed, and only "Fire & Safety Vendor Maste
                if (!empty($insert_user['user_modules'])) {
                    $existing_modules = explode(',', $email_already->user_modules);
                    $new_modules = explode(',', $insert_user['user_modules']);
                    $combined_modules = array_unique(array_merge($existing_modules, $new_modules));
                    $insert_user['user_modules'] = implode(',', $combined_modules);
                }else{
                    $insert_user['user_modules'] = $email_already->user_modules;
                }
                //end@kiran

                $this->Sitefunction->updateData("users", "user_id", $email_already->user_id, $insert_user);
                $this->session->set_flashdata('success', 'User updated successfully');
            } else if ($employee_id_already) {
                $this->session->set_flashdata('error', 'Employee id already exist');
                redirect($_SERVER['HTTP_REFERER']);
            } else {
                // inserting user with plant,area and line 
                $insert = true;
                $inserted_id = $this->Sitefunction->insertData("users", $insert_user);

                if ($companyMatch && $insert) {
                    $plant_already = $this->Sitefunction->fetchData("user_plants", array("user_id" => $inserted_id, "plant_id" => $plant_id))[0] ?? "";
                    if (!$plant_already) {
                        $this->mapPlantToUser($plant_id, $inserted_id);
                    }

                    foreach ($area_ids as $value) {
                        $area_already = $this->Sitefunction->fetchData("user_areas", array("user_id" => $inserted_id, "area_id" => $value))[0] ?? "";
                        if (!$area_already) {
                            $this->mapAreasToUser($plant_id, $area_ids, $inserted_id);
                        }
                    }

                    foreach ($line_ids as $value) {
                        $line_already = $this->Sitefunction->fetchData("user_lines", array("user_id" => $inserted_id, "line_id" => $value))[0] ?? "";
                        if (!$line_already) {
                            $this->mapLinesToUser($area_ids, $line_ids, $inserted_id);
                        }
                    }
                }
                $this->session->set_flashdata('success', 'User added successfully');
            }
            $second_incre++;
        }
        fclose($handle);
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function userInsertCSV25072024()
    {
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata("company_data")['company_id'];
        $assign_modules = $this->input->post("assign_modules");
        $user_modules = '';
        if (!empty($assign_modules)) {
            $user_modules = implode(',', $assign_modules);
        }
        if (!$_FILES['user_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);

        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file, "r");
        while (($data = fgetcsv($handle, 10000, ",")) !== FALSE) {
            if ($data[0] !== 'firstname' || $data[1] !== 'lastname' ||  $data[2] !== 'email' || $data[3] !== 'department' ||  $data[4] !== 'employee_id' ||  $data[5] !== 'user_type' ||  $data[6] !== 'password' ||  $data[7] !== 'mobile_number' ||  $data[8] !== 'mobile_number2' ||  $data[9] !== 'land_line_no1' ||  $data[10] !== 'land_line_no2' ||  $data[11] !== 'plant_id' ||  $data[12] !== 'area_id' ||  $data[13] !== 'line_id' ||  $data[14] !== 'resource_id') {
                $this->session->set_flashdata('error', 'Invalid CSV format. Please try correct format.');
                redirect($_SERVER['HTTP_REFERER']);
            }
            break;
        }


        $second_incre = 1;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $duration = "10" . $second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));
            $firstname = addslashes($data[0]) ?? '';
            $lastname = addslashes($data[1]) ?? '';
            $email = addslashes($data[2]) ?? '';
            $department = addslashes($data[3]) ?? '';
            $employee_id = addslashes($data[4]) ?? '';

            if (!empty($firstname) && !preg_match('/^[A-Za-z\s]+$/', trim($firstname)) || (!empty($lastname) && !preg_match('/^[A-Za-z\s]+$/', trim($lastname)))) {
                $this->session->set_flashdata('error', 'First Name and Last Name should be only alphabet.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $user_type = addslashes($data[5]);
            $user_type = ($user_type != 'Approver') ? "Normal" : $user_type;

            $password = addslashes($data[6]) ?? 12345;
            $mobile1 = isset($data[7]) ? addslashes($data[7]) : '';
            $mobile2 = isset($data[8]) ? addslashes($data[8]) : '';
            $land_line_no1 = isset($data[9]) ? addslashes($data[9]) : '';
            $land_line_no2 = isset($data[10]) ? addslashes($data[10]) : '';

            if (!empty($mobile1) && !preg_match('/^[0-9]{10}$/', $mobile1)) {
                continue;
            }
            if (!empty($mobile2) && !preg_match('/^[0-9]{10}$/', $mobile2)) {
                continue;
            }

            if (!$email || !$firstname) {
                continue;
            }

            $password_new = $this->Sitefunction->hashPassword($password);
            $plant_id = !empty($data[11]) ? addslashes($data[11]) : '';

            $area_ids_str = !empty($data[12]) ? addslashes($data[12]) : '';
            $area_ids = explode('##', $area_ids_str);

            $line_ids_str = !empty($data[13]) ? addslashes($data[13]) : '';
            $line_ids = explode('##', $line_ids_str);

            $insert_user = array(
                "firstname" => $firstname ?? '',
                "lastname" => $lastname ?? '',
                "email" => $email,
                "user_type" => $user_type,
                "user_role" => 3,
                "company_id" => $company_id,
                // "site_id" => $plantdata ? $plantdata->site_id : $this->site_id,
                "password" => $password_new,
                "user_modules" => $user_modules ?? "",
                "employee_id" => $employee_id ?? "",
                "created_at" => $current_date,
                "user_status" => 0,
                "mobile_number" => $mobile1,
                "mobile_number2" => $mobile2,
                "landline1" => $land_line_no1,
                "landline2" => $land_line_no2,
                // "user_resources" => $resource_id_exist ? $resource_ids_str : null,
                "department" => $department
            );

            $plantdata = $this->Sitefunction->fetchData("plants", array("plant_id" => $plant_id, "deleted_at" => '0000-00-00 00:00:00'), "site_id")[0] ?? "";
            $companyMatch = false;
            $siteMatch = 0;
            if ($plantdata) {
                $sitedata = $this->Sitefunction->fetchData("sites", array("site_id" => $plantdata->site_id, "deleted_at" => '0000-00-00 00:00:00'), "company_id")[0] ?? "";
                if ($company_id == $sitedata->company_id && $sitedata) {
                    $insert_user["site_id"] = $plantdata->site_id;
                    $insert_user["plant_id"] = $plant_id;
                    $companyMatch = true;
                } else {
                    $insert_user["site_id"] = '';
                }
            } else {
                $insert_user["site_id"] = '';
            }
            $email_already = $this->Sitefunction->fetchData("users", array("email" => $email, "deleted_at" => "0000-00-00 00:00:00"), "user_id")[0] ?? "";
            $employe_already = $this->Sitefunction->fetchData("users", array("employee_id" => $employee_id, "deleted_at" => "0000-00-00 00:00:00"), "user_id")[0] ?? "";

            // @maulik@05072024 - make seperate condition for email and employee id if both are unique then user will be added
            if ($email_already) {
                $this->session->set_flashdata('error', 'Email already exist');
                redirect($_SERVER['HTTP_REFERER']);
            } else if ($employe_already) {
                $this->session->set_flashdata('error', 'Employee id already exist');
                redirect($_SERVER['HTTP_REFERER']);
            } else {
                $inserted_id = $this->Sitefunction->insertData("users", $insert_user);
                $this->session->set_flashdata('success', 'User added successfully');
            }
            // end@maulik
            // if ($email_already || $employe_already) {
            //     if($email_already){$inserted_id = $email_already->user_id;}else{$inserted_id = $employe_already->user_id;}
            //     $this->Sitefunction->updateData("users", "user_id", $inserted_id, $insert_user);
            //     $this->session->set_flashdata('success', 'User updated successfully');
            // } else {
            //     $inserted_id = $this->Sitefunction->insertData("users", $insert_user);
            //     $this->session->set_flashdata('success', 'User added successfully');
            // }

            if ($companyMatch) {
                $plant_already = $this->Sitefunction->fetchData("user_plants", array("user_id" => $inserted_id, "plant_id" => $plant_id))[0] ?? "";
                if (!$plant_already) {
                    $this->mapPlantToUser($plant_id, $inserted_id);
                }

                foreach ($area_ids as $value) {
                    $area_already = $this->Sitefunction->fetchData("user_areas", array("user_id" => $inserted_id, "area_id" => $value));
                    if (!$area_already) {
                        $this->mapAreasToUser($plant_id, $area_ids, $inserted_id);
                    }
                }

                foreach ($line_ids as $value) {
                    $line_already = $this->Sitefunction->fetchData("user_lines", array("user_id" => $inserted_id, "line_id" => $value))[0] ?? "";
                    if (!$line_already) {
                        $this->mapLinesToUser($area_ids, $line_ids, $inserted_id);
                    }
                }

                $resource_ids_str = !empty($data[14]) ? addslashes($data[14]) : '';
                $resource_idss = explode('##', $resource_ids_str);

                $resource_ids_match = '';
                if (!empty($resource_idss)) {
                    $count = 0;
                    foreach ($resource_idss as $resource_id) {
                        $this->db->where(["location_id" => $resource_id, "deleted_at" => "0000-00-00 00:00:00"]);
                        $this->db->where_in('line_id', $line_ids);
                        $resource = $this->db->get('locations')->row_array();
                        if (!empty($resource)) {
                            if ($count == 0) {
                                $resource_ids_match .= $resource['location_id'];
                                $count++;
                            } else {
                                $resource_ids_match .= ',' . $resource['location_id'];
                                $count++;
                            }
                        }
                    }
                }


                if (empty($data[11])) {
                    $this->Sitefunction->deleteData("user_plants", "user_id", $inserted_id);
                }
                if (empty($data[12])) {
                    $this->Sitefunction->deleteData("user_areas", "user_id", $inserted_id);
                }
                if (empty($data[13])) {
                    $this->Sitefunction->deleteData("user_lines", "user_id", $inserted_id);
                }

                $checkArea = $this->db->get_where('user_areas', array("user_id" => $inserted_id))->row_array();
                $line_already = $this->db->get_where('user_lines', array("user_id" => $inserted_id))->row_array();
                $plant_already = $this->db->get_where('user_plants', array("user_id" => $inserted_id))->row_array();
                if (empty($checkArea) || empty($line_already) || empty($plant_already)) {
                    $this->db->where(['user_id' => $inserted_id])->delete('user_areas');
                    $this->db->where(['user_id' => $inserted_id])->delete('user_plants');
                    $this->db->where(['user_id' => $inserted_id])->delete('user_lines');
                    $this->Sitefunction->updateData("users", "user_id", $inserted_id, array("site_id" => '', 'plant_id' => ''));
                } else {
                    $this->Sitefunction->updateData("users", "user_id", $inserted_id, array("user_resources" => $resource_ids_match));
                }
            }

            $second_incre++;
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function mapPlantToUser($plant_id, $inserted_id)
    {
        if (!empty($plant_id)) {
            $plantdata = $this->Sitefunction->fetchData("plants", array("plant_id" => $plant_id), "site_id")[0] ?? "";
            if ($plantdata) {
                $insert_data = array(
                    "user_id" => $inserted_id,
                    "plant_id" => $plant_id,
                    "site_id" => $plantdata->site_id ?? NULL,
                    "created_at" => CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("user_plants", $insert_data);
            } else {
                //$this->session->set_flashdata('error', 'Plant id is not exist.');
            }
        }
    }

    public function mapAreasToUser($plant_id, $area_ids, $inserted_id)
    {
        $area_ids = array_filter((is_array($area_ids) ? $area_ids : []), function ($value) {
            return !empty($value);
        });

        if (empty($area_ids)) {
            return; // Return early if area_ids is empty after filtering
        }

        foreach ($area_ids as $key => $value) {
            $areadata = $this->Sitefunction->fetchData("departments", array("department_id" => $value, 'plant_id' => $plant_id))[0] ?? "";
            if ($areadata) {
                $insert_data = array(
                    "user_id" => $inserted_id,
                    "area_id" => $value,
                    "created_at" => CURRENT_DATETIME,
                );
                $this->Sitefunction->insertData("user_areas", $insert_data);
            } else {
                //$this->session->set_flashdata('error', 'Area id does not exist.');
                continue;
            }
        }
    }

    public function mapLinesToUser($area_ids, $line_ids, $inserted_id)
    {
        // Filter out empty values from the area_ids array
        $line_ids = array_filter((is_array($line_ids) ? $line_ids : []), function ($value) {
            return !empty($value);
        });

        if (empty($line_ids)) {
            return; // Return early if area_ids is empty after filtering
        }

        foreach ($line_ids as $key => $value) {
            $this->db->where(["line_id" => $value, "deleted_at" => "0000-00-00 00:00:00"]);
            $this->db->where_in('department_id', $area_ids);
            $linedata = $this->db->get('lines')->row_array();
            if (!empty($linedata)) {
                $insert_data = array(
                    "user_id" => $inserted_id,
                    "line_id" => $value,
                    "created_at" => CURRENT_DATETIME,
                );
                $this->Sitefunction->insertData("user_lines", $insert_data);
            } else {
                // $this->session->set_flashdata('error', 'Line id is not exist.');
                continue;
            }
        }
    }

    public function userInsertCSV_04062024()
    {
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata("company_data")['company_id'];
        $assign_modules = $this->input->post("assign_modules");
        $user_modules = '';
        if (!empty($assign_modules)) {
            $user_modules = implode(',', $assign_modules);
        }

        if (!$_FILES['user_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);

        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file, "r");
        while (($data = fgetcsv($handle, 10000, ",")) !== FALSE) {
            if ($data[0] !== 'firstname' || $data[1] !== 'lastname' ||  $data[2] !== 'email' || $data[3] !== 'department' ||  $data[4] !== 'employee_id' ||  $data[5] !== 'user_type' ||  $data[6] !== 'password' ||  $data[7] !== 'mobile_number' ||  $data[8] !== 'mobile_number2' ||  $data[9] !== 'land_line_no1' ||  $data[10] !== 'land_line_no2' ||  $data[11] !== 'plant_id' ||  $data[12] !== 'area_id' ||  $data[13] !== 'line_id' ||  $data[14] !== 'resource_id') {
                $this->session->set_flashdata('error', 'Invalid CSV format. Please try correct format.');
                redirect($_SERVER['HTTP_REFERER']);
            }
            break;
        }

        $w = 0;
        $second_incre = 1;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $duration = "10" . $second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));
            if ($w >= 0) {
                $firstname = addslashes($data[0]);
                $lastname = addslashes($data[1]);
                $email = addslashes($data[2]);
                $department = addslashes($data[3]);
                $employee_id = addslashes($data[4]);
                if (!preg_match('/^[A-Za-z\s]+$/', $firstname) || (!preg_match('/^[A-Za-z\s]+$|^$/', $lastname))) {
                    $this->session->set_flashdata('error', 'First Name and Last Name should be only alphabet.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
                $user_type = addslashes($data[5]);
                $user_type = ($user_type != 'Approver') ? "Normal" : $user_type;

                $password = addslashes($data[6]) ?? 12345;
                $mobile1 = isset($data[7]) ? addslashes($data[7]) : '';
                $mobile2 = isset($data[8]) ? addslashes($data[8]) : '';
                $land_line_no1 = isset($data[9]) ? addslashes($data[9]) : '';
                $land_line_no2 = isset($data[10]) ? addslashes($data[10]) : '';


                // Check for duplicate contact details @Maulik @02062024
                if (!empty($mobile1) || !empty($mobile2) || !empty($land_line_no1) || !empty($land_line_no2)) {
                    if (($mobile1 == $mobile2) || ($land_line_no1 == $land_line_no2) || ($mobile1 == $land_line_no1) || ($mobile1 == $land_line_no2) || ($mobile2 == $land_line_no1) || ($mobile2 == $land_line_no2)) {
                        $this->session->set_flashdata('error', 'Contact details must be different.');
                        redirect($_SERVER['HTTP_REFERER']);
                        exit;
                    }
                }

                /*$contact_details = [$mobile1, $mobile2, $land_line_no1, $land_line_no2];
                $unique_contact_details = array_unique(array_filter($contact_details));
                if (count($unique_contact_details) < count(array_filter($contact_details))) {
                    $this->session->set_flashdata('error', 'Contact details must be different.');
                        redirect($_SERVER['HTTP_REFERER']);
                        break;
                }*/

                if (!empty($mobile1) && !preg_match('/^[0-9]{10}$/', $mobile1)) {
                    continue;
                }
                if (!empty($mobile2) && !preg_match('/^[0-9]{10}$/', $mobile2)) {
                    continue;
                }


                $resource_ids_str = !empty($data[14]) ? addslashes($data[14]) : '';
                $resource_ids = explode('##', $resource_ids_str);
                $resource_id_exist = true;
                if (!empty($resource_ids_str)) {
                    foreach ($resource_ids as $resource_id) {
                        $resource_exists = $this->Sitefunction->fetchData("locations", array("location_id" => $resource_id, "deleted_at" => "0000-00-00 00:00:00"))[0] ?? "";
                        if (!$resource_exists) {
                            $resource_id_exist = false;
                            $this->session->set_flashdata('error', 'Resource ids do not exist.');
                            continue;
                        }
                    }
                }

                $password_new = $this->Sitefunction->hashPassword($password);
                $plant_id = !empty($data[11]) ? addslashes($data[11]) : '';

                $area_ids_str = !empty($data[12]) ? addslashes($data[12]) : '';
                $area_ids = explode('##', $area_ids_str);

                $line_ids_str = !empty($data[13]) ? addslashes($data[13]) : '';
                $line_ids = explode('##', $line_ids_str);

                $insert_user = array(
                    "firstname" => $firstname ?? '',
                    "lastname" => $lastname ?? '',
                    "email" => $email,
                    "user_type" => $user_type,
                    "user_role" => 3,
                    "company_id" => $company_id,
                    // "site_id" => $plantdata ? $plantdata->site_id : $this->site_id,
                    "password" => $password_new,
                    "user_modules" => $user_modules ?? "",
                    "employee_id" => $employee_id ?? "",
                    "created_at" => $current_date,
                    "user_status" => 0,
                    "mobile_number" => $mobile1,
                    "mobile_number2" => $mobile2,
                    "landline1" => $land_line_no1,
                    "landline2" => $land_line_no2,
                    "user_resources" => $resource_id_exist ? $resource_ids_str : null,
                    "department" => $department
                );

                $email = addslashes($data[2]);
                if (!$email || !$firstname) {
                    continue;
                }
                $email_already = $this->Sitefunction->fetchData("users", array("email" => $email, "deleted_at" => "0000-00-00 00:00:00"), "user_id")[0] ?? "";
                if ($email_already) {
                    // echo '<pre>';
                    // print_r($insert_user);exit;

                    //$this->Sitefunction->updateData("users", "user_id", $email_already->user_id, array("site_id" => $plant_id ? $plantdata->site_id : $this->site_id));
                    // $insert_user["site_id"] = $plant_id ? $plantdata->site_id : $this->site_id;
                    $this->Sitefunction->updateData("users", "user_id", $email_already->user_id, $insert_user);
                    $plant_already = $this->Sitefunction->fetchData("user_plants", array("user_id" => $email_already->user_id, "plant_id" => $plant_id))[0] ?? "";
                    if (!$plant_already) {
                        $this->mapPlantToUser($plant_id, $email_already->user_id);
                    }
                    foreach ($area_ids as $value) {
                        $area_already = $this->Sitefunction->fetchData("user_areas", array("user_id" => $email_already->user_id, "area_id" => $value));
                        if (!$area_already) {
                            $this->mapAreasToUser($area_ids, $email_already->user_id);
                        }
                    }
                    foreach ($line_ids as $value) {
                        $line_already = $this->Sitefunction->fetchData("user_lines", array("user_id" => $email_already->user_id, "line_id" => $value))[0] ?? "";
                        if (!$line_already) {
                            $this->mapLinesToUser($line_ids, $email_already->user_id);
                        }
                    }

                    $inserted_id = $email_already->user_id;
                    $update_user = array(
                        "firstname" => $firstname ?? '',
                        "lastname" => $lastname ?? '',
                        "email" => $email,
                        "user_type" => $user_type,
                        "user_role" => 3,
                        "company_id" => $company_id,
                        "site_id" => $plantdata ? $plantdata->site_id : $this->site_id,
                        "password" => $password_new,
                        "user_modules" => $user_modules ?? "",
                        "employee_id" => $employee_id ?? "",
                        "created_at" => $current_date,
                        "user_status" => 0,
                        "mobile_number" => $mobile1,
                        "mobile_number2" => $mobile2,
                        "landline1" => $land_line_no1,
                        "landline2" => $land_line_no2,
                        "user_resources" => $resource_id_exist ? $resource_ids_str : null,
                    );
                    $this->Sitefunction->updateData("users", "user_id", $inserted_id, $update_user);
                    $this->session->set_flashdata('success', 'User updated successfully');

                    // Remove plant, area, and line mappings if not provided
                    if (empty($data[11])) {
                        $this->Sitefunction->deleteData("user_plants", "user_id", $inserted_id);
                    }
                    if (empty($data[12])) {
                        $this->Sitefunction->deleteData("user_areas", "user_id", $inserted_id);
                    }
                    if (empty($data[13])) {
                        $this->Sitefunction->deleteData("user_lines", "user_id", $inserted_id);
                    }
                } else {
                    // echo 2;
                    // exit;
                    $employe_already = $this->Sitefunction->fetchData("users", array("employee_id" => $employee_id, "deleted_at" => "0000-00-00 00:00:00"), "user_id")[0] ?? "";
                    if ($employe_already) {
                        continue;
                    } else {
                        $inserted_id = $this->Sitefunction->insertData("users", $insert_user);
                        if (!empty($plant_id)) {
                            $this->mapPlantToUser($plant_id, $inserted_id);
                        }
                        if (!empty($area_ids)) {
                            $this->mapAreasToUser($area_ids, $inserted_id);
                        }
                        if (!empty($line_ids)) {
                            $this->mapLinesToUser($line_ids, $inserted_id);
                        }
                        $this->session->set_flashdata('success', 'User added successfully');
                    }
                    if (!empty($area_ids)) {
                        $this->mapAreasToUser($area_ids, $inserted_id);
                    }
                    if (!empty($line_ids)) {
                        $this->mapLinesToUser($line_ids, $inserted_id);
                    }
                    $this->session->set_flashdata('success', 'User added successfully');
                    // }
                }
            }
            $w++;
            $second_incre++;
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    //  @pravesh@04062024 - Plant Id should be save in basis of area id in user bulk upload
    public function userInsertCSV_06062024()
    {
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata("company_data")['company_id'];
        $assign_modules = $this->input->post("assign_modules");
        $user_modules = '';
        if (!empty($assign_modules)) {
            $user_modules = implode(',', $assign_modules);
        }
        if (!$_FILES['user_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);

        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file, "r");
        while (($data = fgetcsv($handle, 10000, ",")) !== FALSE) {
            if ($data[0] !== 'firstname' || $data[1] !== 'lastname' ||  $data[2] !== 'email' || $data[3] !== 'department' ||  $data[4] !== 'employee_id' ||  $data[5] !== 'user_type' ||  $data[6] !== 'password' ||  $data[7] !== 'mobile_number' ||  $data[8] !== 'mobile_number2' ||  $data[9] !== 'land_line_no1' ||  $data[10] !== 'land_line_no2' ||  $data[11] !== 'plant_id' ||  $data[12] !== 'area_id' ||  $data[13] !== 'line_id' ||  $data[14] !== 'resource_id') {
                $this->session->set_flashdata('error', 'Invalid CSV format. Please try correct format.');
                redirect($_SERVER['HTTP_REFERER']);
            }
            break;
        }

        $w = 0;
        $second_incre = 1;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $duration = "10" . $second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));
            if ($w >= 0) {
                $firstname = addslashes($data[0]);
                $lastname = addslashes($data[1]);
                $email = addslashes($data[2]);
                $department = addslashes($data[3]);
                $employee_id = addslashes($data[4]);
                if (!preg_match('/^[A-Za-z\s]+$/', $firstname) || (!preg_match('/^[A-Za-z\s]+$|^$/', $lastname))) {
                    $this->session->set_flashdata('error', 'First Name and Last Name should be only alphabet.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
                $user_type = addslashes($data[5]);
                $user_type = ($user_type != 'Approver') ? "Normal" : $user_type;

                $password = addslashes($data[6]) ?? 12345;
                $mobile1 = isset($data[7]) ? addslashes($data[7]) : '';
                $mobile2 = isset($data[8]) ? addslashes($data[8]) : '';
                $land_line_no1 = isset($data[9]) ? addslashes($data[9]) : '';
                $land_line_no2 = isset($data[10]) ? addslashes($data[10]) : '';

                if (!empty($mobile1) && !preg_match('/^[0-9]{10}$/', $mobile1)) {
                    continue;
                }
                if (!empty($mobile2) && !preg_match('/^[0-9]{10}$/', $mobile2)) {
                    continue;
                }
                if (!$email || !$firstname) {
                    continue;
                }

                $password_new = $this->Sitefunction->hashPassword($password);
                $plant_id = !empty($data[11]) ? addslashes($data[11]) : '';

                $area_ids_str = !empty($data[12]) ? addslashes($data[12]) : '';
                $area_ids = explode('##', $area_ids_str);

                $line_ids_str = !empty($data[13]) ? addslashes($data[13]) : '';
                $line_ids = explode('##', $line_ids_str);

                $insert_user = array(
                    "firstname" => $firstname ?? '',
                    "lastname" => $lastname ?? '',
                    "email" => $email,
                    "user_type" => $user_type,
                    "user_role" => 3,
                    "company_id" => $company_id,
                    // "site_id" => $plantdata ? $plantdata->site_id : $this->site_id,
                    "password" => $password_new,
                    "user_modules" => $user_modules ?? "",
                    "employee_id" => $employee_id ?? "",
                    "created_at" => $current_date,
                    "user_status" => 0,
                    "mobile_number" => $mobile1,
                    "mobile_number2" => $mobile2,
                    "landline1" => $land_line_no1,
                    "landline2" => $land_line_no2,
                    // "user_resources" => $resource_id_exist ? $resource_ids_str : null,
                    "department" => $department
                );

                $plantdata = $this->Sitefunction->fetchData("plants", array("plant_id" => $plant_id), "site_id")[0] ?? "";
                $companyMatch = false;
                $siteMatch = 0;
                if ($plantdata) {
                    $sitedata = $this->Sitefunction->fetchData("sites", array("site_id" => $plantdata->site_id), "company_id")[0] ?? "";
                    if ($company_id == $sitedata->company_id && $sitedata) {
                        $insert_user["site_id"] = $plantdata->site_id;
                        $insert_user["plant_id"] = $plant_id;
                        $companyMatch = true;
                    } else {
                        $insert_user["site_id"] = '';
                    }
                } else {
                    $insert_user["site_id"] = '';
                }
                $email_already = $this->Sitefunction->fetchData("users", array("email" => $email, "deleted_at" => "0000-00-00 00:00:00"), "user_id")[0] ?? "";

                $employe_already = $this->Sitefunction->fetchData("users", array("employee_id" => $employee_id, "deleted_at" => "0000-00-00 00:00:00"), "user_id")[0] ?? "";

                if ($email_already || $employe_already) {
                    if ($email_already) {
                        $inserted_id = $email_already->user_id;
                    } else {
                        $inserted_id = $employe_already->user_id;
                    }
                    $this->Sitefunction->updateData("users", "user_id", $inserted_id, $insert_user);
                    $this->session->set_flashdata('success', 'User updated successfully');
                } else {
                    $inserted_id = $this->Sitefunction->insertData("users", $insert_user);
                    $this->session->set_flashdata('success', 'User added successfully');
                }
                if ($companyMatch) {
                    $plant_already = $this->Sitefunction->fetchData("user_plants", array("user_id" => $inserted_id, "plant_id" => $plant_id))[0] ?? "";
                    if (!$plant_already) {
                        $this->mapPlantToUser($plant_id, $inserted_id);
                    }
                    foreach ($area_ids as $value) {
                        $area_already = $this->Sitefunction->fetchData("user_areas", array("user_id" => $inserted_id, "area_id" => $value));
                        if (!$area_already) {
                            $this->mapAreasToUser($plant_id, $area_ids, $inserted_id);
                        }
                    }
                    foreach ($line_ids as $value) {
                        $line_already = $this->Sitefunction->fetchData("user_lines", array("user_id" => $inserted_id, "line_id" => $value))[0] ?? "";
                        if (!$line_already) {
                            $this->mapLinesToUser($area_ids, $line_ids, $inserted_id);
                        }
                    }

                    $resource_ids_str = !empty($data[14]) ? addslashes($data[14]) : '';
                    $resource_idss = explode('##', $resource_ids_str);

                    $resource_ids_match = '';
                    if (!empty($resource_idss)) {
                        $count = 0;
                        foreach ($resource_idss as $resource_id) {
                            $this->db->where(["location_id" => $resource_id, "deleted_at" => "0000-00-00 00:00:00"]);
                            $this->db->where_in('line_id', $line_ids);
                            $resource = $this->db->get('locations')->row_array();
                            if (!empty($resource)) {
                                if ($count == 0) {
                                    $resource_ids_match .= $resource['location_id'];
                                    $count++;
                                } else {
                                    $resource_ids_match .= ',' . $resource['location_id'];
                                    $count++;
                                }
                            }
                        }
                    }


                    if (empty($data[11])) {
                        $this->Sitefunction->deleteData("user_plants", "user_id", $inserted_id);
                    }
                    if (empty($data[12])) {
                        $this->Sitefunction->deleteData("user_areas", "user_id", $inserted_id);
                    }
                    if (empty($data[13])) {
                        $this->Sitefunction->deleteData("user_lines", "user_id", $inserted_id);
                    }

                    $checkArea = $this->Sitefunction->fetchData("user_areas", array("user_id" => $inserted_id))[0] ?? "";
                    $line_already = $this->Sitefunction->fetchData("user_lines", array("user_id" => $inserted_id))[0] ?? "";
                    $plant_already = $this->Sitefunction->fetchData("user_plants", array("user_id" => $inserted_id))[0] ?? "";
                    if (!$checkArea || !$line_already || $plant_already) {
                        $this->db->where(['user_id' => $inserted_id])->where_in('area_id', $area_ids)->delete('user_areas');
                        $this->db->where(['user_id' => $inserted_id])->where('plant_id', $plant_id)->delete('user_plants');
                        $this->db->where(['user_id' => $inserted_id])->where_in('line_id', $line_ids)->delete('user_lines');
                    } else {
                        $this->Sitefunction->updateData("users", "user_id", $inserted_id, array("user_resources" => $resource_ids_match));
                    }
                }
            }
            $w++;
            $second_incre++;
        }
        redirect($_SERVER['HTTP_REFERER']);
    }



    public function userInsert_19052023_kiran()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->input->post("user_id");
        $firstname = $this->input->post("firstname");
        $lastname = $this->input->post("lastname");
        $password = $this->input->post("password");
        $email = $this->input->post("email");
        $employee_id = $this->input->post("employee_id");
        $user_modules = $this->input->post("user_modules");
        $user_qrcode = $this->input->post("user_qrcode");
        $user_role = $this->input->post("user_role");
        $user_type = $this->input->post("user_type");
        $emp_id_prefix = $this->input->post("emp_id_prefix");
        $mobile_number = $this->input->post("mobile_number");

        if (!$email || !$password) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $condition = array("email" => $email, "deleted_at" => "0000-00-00 00:00:00");
        if ($user_id) {
            $condition['user_id !='] = $user_id;
        }
        $email_already = $this->Sitefunction->fetchData("users", $condition, "user_id")[0] ?? "";

        if ($email_already) {
            $company_data = $this->Sitefunction->fetchData("companies", array("company_id" => $email_already->company_id))[0] ?? "";
            $this->session->set_flashdata('error', 'Email already exits with company name = .' . $company_data->company_name ?? '');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $condition = array("employee_id" => $employee_id, "deleted_at" => "0000-00-00 00:00:00", "company_id" => $company_id);
        if ($user_id) {
            $condition['user_id !='] = $user_id;
        }
        $employe_already = $this->Sitefunction->fetchData("users", $condition, "user_id")[0] ?? "";

        if ($employe_already) {
            $this->session->set_flashdata('error', 'Employee id already exits');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $password_en = $this->Sitefunction->hashPassword($password);
        $user_modules = $user_modules ? implode(',', $user_modules) : "";

        $insert_array = array(
            "company_id" => $company_id,
            "employee_id" => $emp_id_prefix . $employee_id,
            "firstname" => $firstname,
            "lastname" => $lastname,
            "email" => $email,
            "user_role" => empty($user_role) ? 3 : $user_role,
            "user_type" => empty($user_type) ? 'Normal' : $user_type,
            "user_status" => 0,
            "mobile_number" => $mobile_number
        );


        if ($this->user_role == 5) {
            $insert_array['site_id'] = $this->site_id;
        }


        if ($user_modules) {
            $insert_array['user_modules'] = $user_modules;
        }
        if ($password) {
            $insert_array['password'] = $password_en;
        }

        // $user_count = $this->SitefunctionIot->get_data_by_id("users","company_id",$company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","user_role"=>5),"","","","number");

        if ($user_qrcode == '' || $user_qrcode == NULL) {
            $insert_array['user_qrcode'] = $this->generateUserQRCode($user_id, $insert_array);
        }

        // if($user_count < 2){
        if (!$user_id) {
            $insert_array['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("users", $insert_array);

            $qrcode_image = $this->generateUserQRCode($inserted_id, $insert_array);
            $update_qr = array("user_qrcode" => $qrcode_image);
            $this->Sitefunction->updateData("users", "user_id", $inserted_id, $update_qr);

            $this->session->set_flashdata('success', 'Inserted succesfully');
            redirect($_SERVER['HTTP_REFERER']);
        }
        // }
        // if(!$user_id && $user_count < 2){
        //     $this->session->set_flashdata('error', 'Only two admin creations are allowed.');
        // }else{
        $insert_array['updated_at'] = CURRENT_DATETIME;
        $inserted_id = $this->Sitefunction->updateData("users", "user_id", $user_id, $insert_array);
        $this->session->set_flashdata('success', 'Updated succesfully');
        // }
        redirect($_SERVER['HTTP_REFERER']);
    }






    public function userInsertFromTemporary()
    {
        // echo "<pre>";print_r($this->input->post());exit();
        $company_id = $this->input->post("company_id");
        $user_id = $this->input->post("user_id"); // signup_temp.id
        $firstname = $this->input->post("firstname");
        $lastname = $this->input->post("lastname");
        $email = $this->input->post("email");
        $employee_id = $this->input->post("employee_id");
        $user_modules = $this->input->post("user_modules");
        $user_qrcode = $this->input->post("user_qrcode");
        $user_role = $this->input->post("user_role");
        $user_type = $this->input->post("user_type");
        //@kiran@19082026#mobileOtpLogin - Persist signup country code and mobile onto users
        $country_code = trim((string) $this->input->post('country_code'));
        $mobile_number = $this->input->post('mobile_number');
        $mobile_number = $mobile_number !== null && $mobile_number !== '' ? preg_replace('/\D/', '', (string) $mobile_number) : '';

        header('Content-Type: application/json');

        //@kiran@19082026 - Assign company is required before creating the user
        if ($company_id === null || $company_id === '' || $company_id === '0') {
            echo json_encode(array('success' => false, 'error' => 'Please select a company'));
            return;
        }

        $insert_array = array(
            "company_id" => $company_id,
            "firstname" => $firstname,
            "lastname" => $lastname,
            "email" => $email,
            "user_role" => $user_role ?? 3,
            "user_type" => $user_type ?? 'Normal'
        );

        if ($mobile_number !== '') {
            $insert_array['mobile_number'] = $mobile_number;
            $insert_array['country_code'] = $country_code !== '' ? $country_code : '+91';
        }

        //@kiran@22082026#passwordHashMigration - carry the already-hashed password straight from signup_temp; it can no longer be decrypted/re-entered via the approval form
        $signupTemp = $this->Sitefunction->fetchData("signup_temp", array("id" => $user_id))[0] ?? null;
        if ($signupTemp && $signupTemp->password) {
            $insert_array['password'] = $signupTemp->password;
        }

        $insert_array['created_at'] = CURRENT_DATETIME;
        $this->Sitefunction->insertData("users", $insert_array);

        $company_row = $this->Sitefunction->fetchData("companies", array("company_id" => $company_id), "company_name")[0] ?? null;
        $company_name = $company_row->company_name ?? '';
        echo json_encode(array(
            'success' => true,
            'company_name' => $company_name,
            'message' => 'User assigned to ' . $company_name
        ));
    }



    public function subUserDelete($id)
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']) && $this->session->userdata('is_user_logged_in')['USER_ROLE'] == 1) {
            if ($id != '') {
                $deleteUp = array("deleted_at" => CURRENT_DATETIME);
                $this->CommonConnectionModel->updateData("signup_temp", "id", $id, $deleteUp);
                #ActivityLog-start @Nilesh@05112026 Digital Twin app user delete
                $logData = [
                    "action" => "delete",
                    "table_name" => "signup_temp",
                    "table_id" => $id,
                    "log_type" => 'app_user_delete',
                    "additional_data" => "Digital Twin app user delete, id = " . $id,
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                #ActivityLog-end
                $this->session->set_flashdata('success', 'App User Deleted Successfully.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
    }

    public function deleteSubUser()
    {
        $user_id = $this->input->post("user_id");

        if ($user_id != '') {

            $data_up = array(
                "deleted_at" => CURRENT_DATETIME,
            );

            $this->CommonConnectionModel->updateData("signup_temp", "id", $user_id, $data_up);
            #ActivityLog-start @Nilesh@05112026 Digital Twin app user delete
            $logData = [
                "action" => "delete",
                "table_name" => "signup_temp",
                "table_id" => $user_id,
                "log_type" => 'app_user_delete',
                "additional_data" => "Digital Twin app user delete, id = " . $user_id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
    }


    /*@kiran@18-05-23 Re-created function with ajax insert */
    public function userInsert()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol

        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->input->post("user_id");
        //@Nilesh@15102026## - Reject a first name that is only spaces
        $firstname = $this->input->post("firstname");
        $firstname = is_string($firstname) ? trim($firstname) : $firstname;
        if ($firstname === '' || $firstname === null) {
            header('Content-Type: application/json');
            echo json_encode(array('success' => false, 'error' => 'First name is required.'));
            return false;
        }
        $lastname = $this->input->post("lastname");
        $password = $this->input->post("password");
        //@Nilesh@15102026## - Reject an incomplete email such as abc@xyz
        $email = $this->input->post("email");
        $email = is_string($email) ? trim($email) : $email;
        $employee_id = $this->input->post("employee_id");
        $user_modules = $this->input->post("user_modules");
        $user_qrcode = $this->input->post("user_qrcode");
        $user_role = $this->input->post("user_role");
        $user_type = trim($this->input->post("user_type"));
        $emp_id_prefix = $this->input->post("emp_id_prefix");
        $mobile_number = $this->input->post("mobile_number");
        //@kiran@24072026#mobileOtpLogin - Country dial code from Digital Twin user form
        $country_code = trim((string) $this->input->post('country_code'));
        $mobile_number = $mobile_number !== null && $mobile_number !== '' ? preg_replace('/\D/', '', (string) $mobile_number) : '';

        //@kiran@25082026#mobileOtpLogin - Verified mobile (OTP login) cannot be changed from admin edit
        if ($user_id) {
            $this->load->model('OtpServiceModel');
            if ($this->OtpServiceModel->isMobileVerifiedViaOtpLogin((int) $user_id)) {
                $existingMobile = $this->db
                    ->select('mobile_number, country_code')
                    ->from('users')
                    ->where('user_id', (int) $user_id)
                    ->limit(1)
                    ->get()
                    ->row();
                if ($existingMobile) {
                    $mobile_number = preg_replace('/\D/', '', (string) ($existingMobile->mobile_number ?? ''));
                    $country_code = trim((string) ($existingMobile->country_code ?? ''));
                    if ($country_code === '') {
                        $country_code = '+91';
                    }
                }
            }
        }

        // $mobile_number2 = $this->input->post("mobile_number2");
        //@Nilesh@15102026## - Landline stays optional; a filled value must be digits
        $land_line_no1 = $this->input->post("land_line_no1");
        $land_line_no1 = is_string($land_line_no1) ? trim($land_line_no1) : $land_line_no1;
        // $land_line_no2 = $this->input->post("land_line_no2");
        $department = $this->input->post("department"); //@pravesh-03062024-department name field to be added in main field
        $is_new_password = $this->input->post("is_new_password"); // for mandatory password change #vipin@24Apr2024
        // @maulik@13122024 - ## add user designation, role type and date of joining
        $user_designation = $this->input->post("user_designation");
        $role_type = $this->input->post("role_type");
        //@Nilesh@15102026## - Reject a joining date that is not a real date on or before today
        $date_of_joining = $this->input->post("date_of_joining");
        $date_of_joining = is_string($date_of_joining) ? trim($date_of_joining) : $date_of_joining;
        $specialAccess = $this->input->post("special_access");
        $employee_salary = $this->input->post("employee_salary");

        header('Content-Type: application/json');
        if (!$email || (!$password && !$user_id) || !$firstname || !$employee_id) {
            $response = array('success' => false, 'error' => 'Please complete all fields.');
            echo json_encode($response);
            return false;
        }
        if (!$this->isCompleteUserEmail($email)) {
            $response = array('success' => false, 'error' => 'Enter a valid email.');
            echo json_encode($response);
            return false;
        }
        //@maulik23jan2024 Validate mobile number length
        //@kiran@27072026#mobileOtpLogin - Shared country-code mobile validation via custom_helper
        if ($mobile_number !== '') {
            $mobileValidation = validate_mobile_number($country_code, $mobile_number);
            if ($mobileValidation !== true) {
                $response = array('success' => false, 'error' => $mobileValidation);
                echo json_encode($response);
                return false;
            }
        }

        // @gunjan@20092024 - Call the custom helper function to validate the password
        if ($password) {
            $validation = validate_password($password);
            if ($validation !== true) {
                $response = array('success' => false, 'error' => $validation);
                echo json_encode($response);
                return false;
                // $this->session->set_flashdata('error', $validation);
                // redirect($_SERVER['HTTP_REFERER']);
            }
        }
        //@end

        if (is_string($land_line_no1) && $land_line_no1 !== '' && !$this->isDigitsOnlyLandline($land_line_no1)) {
            $response = array('success' => false, 'error' => 'Enter a landline number of 8 to 12 digits.');
            echo json_encode($response);
            return false;
        }
        if ($land_line_no1 !== '' && strlen($land_line_no1) > 12 || $land_line_no2 !== '' && strlen($land_line_no2) > 12) {
            $response = array('success' => false, 'error' => 'Land Line Number should not be greater than 12 digits.');
            echo json_encode($response);
            return false;
        }
        if (is_string($date_of_joining) && $date_of_joining !== '' && !$this->isAllowedJoiningDate($date_of_joining)) {
            $response = array('success' => false, 'error' => 'Enter a valid date of joining.');
            echo json_encode($response);
            return false;
        }

        // @Maulik @30-05-2024 Add check to verify mobile_number,mobile_number2, land_line_no1 and land_line_no2 are not same
        $response = [];
        $errorMessages = [
            [$mobile_number, $land_line_no1, 'Mobile number and land line number must be different.'],
        ];

        foreach ($errorMessages as $error) {
            list($firstVar, $secondVar, $errorMessage) = $error;
            if (!empty($firstVar) && !empty($secondVar) && $firstVar == $secondVar) {
                $response = ['success' => false, 'error' => $errorMessage];
                echo json_encode($response);
                return false;
            }
        }

        /* -------@kiran@14042025 ---*/
        //@kiran@04082026#mobileOtpLogin - Shared email uniqueness (same rules as mobile)
        $target_user_role = empty($user_role) ? 3 : $user_role;
        if ($this->User->isEmailAlreadyInUse(
            $email,
            $user_id ?: null,
            $target_user_role,
            $this->company_id
        )) {
            $response = array(
                'success' => false,
                'error' => 'Email already exists.'
            );
            echo json_encode($response);
            return false;
        }
        //End email

        //@kiran@04082026#mobileOtpLogin - Block insert/update when mobile number already exists
        if ($mobile_number !== '' && $this->User->isMobileNumberAlreadyInUse(
            $mobile_number,
            $user_id ?: null,
            $target_user_role,
            $this->company_id
        )) {
            $response = array(
                'success' => false,
                'error' => 'This mobile number is already in use.'
            );
            echo json_encode($response);
            return false;
        }
        //End mobile

        //Check if employee already exists with join to companies table
        if (strpos($employee_id, $emp_id_prefix) !== 0) {
            $employee_id = $emp_id_prefix . $employee_id;
        }
        $this->db->select('employee_id');
        $this->db->from('users u');
        $this->db->join('companies c','u.company_id = c.company_id','inner');
        $this->db->where('u.employee_id',$employee_id);
        $this->db->where('u.company_id',$company_id);
        $this->db->where('u.deleted_at',"0000-00-00 00:00:00");
        $this->db->where('c.deleted_at',"0000-00-00 00:00:00");
        if ($user_id) {
            $this->db->where('u.user_id !=',$user_id);
        }
        $this->db->limit(1);
        $employee_already = $this->db->get();
        if ($employee_already->num_rows() > 0) {
            $response = array(
                'success' => false, 
                'error' => 'Employee ID already exists.'
            );
            echo json_encode($response);
            return false;
        }
        //End email
        /*---------@kiran@end@14042025-------*/

        if ($password) {
            $password_en = $this->Sitefunction->hashPassword($password);

        }
        $user_modules = $user_modules ? implode(',', $user_modules) : "";



        //@maulik@1102024##AddLogsWhenPasswordChanged Fetch existing user data for password comparison
        $existing_user = $this->Sitefunction->fetchData("users", array("user_id" => $user_id), "password")[0] ?? "";

        //@bhavesh - 26022026 - password history check
        //@kiran@22082026#passwordHashMigration - compare via password_verify(), and pass plaintext to verifyPasswordHistory (oldPassword is already a hash)
        if($password && $existing_user && !$this->Sitefunction->verifyPassword($password, $existing_user->password)){
            $passwordData = [
                'user_id' => $user_id,
                'password' => $password,
                'oldPassword' => $existing_user->password
            ];
            $isPasswordUsed = $this->Sitefunction->verifyPasswordHistory($passwordData);
            if($isPasswordUsed == false){
                $response = array('success' => false, 'error' => 'You cannot use your previous 5 passwords. Please try a different one.');
                echo json_encode($response);
                return false;
            }
        }
        //@bhavesh - 26022026 - password history check end

        $insert_array = array(
            "company_id" => $company_id,
            // "employee_id" => $emp_id_prefix . $employee_id,
            "employee_id" => $employee_id,
            "firstname" => $firstname,
            "lastname" => $lastname,
            "email" => $email,
            "user_role" => empty($user_role) ? 3 : $user_role,
            "user_type" => empty($user_type) ? 'Normal' : $user_type,
            "user_status" => 0,
            "mobile_number" => $mobile_number,
            "mobile_number2" => $mobile_number2,
            "landline1" => $land_line_no1,
            "landline2" => $land_line_no2,
            'department' => $department,
            'user_designation' => $user_designation ?? null,
            // 'role_type' => strtolower($role_type) ?? null,
            'role_type' => isset($role_type) ? $role_type : null,
            //@Nilesh@15102026## - Store the DD/MM/YYYY joining date as Y-m-d
            'date_of_joining' => $this->joiningDateForSave($date_of_joining),
            'employee_salary' => $employee_salary ?? null
        );

        // The user form no longer posts these flags. Write them only when this request includes the field, so an edit does not clear them.
        $postedFields = $this->input->post();
        if (is_array($postedFields) && array_key_exists('special_access', $postedFields)) {
            $insert_array['special_access'] = !empty($specialAccess) ? json_encode($specialAccess) : null;
        }

        //@kiran@24072026#mobileOtpLogin - Persist country code when provided (default +91 on form)
        if ($country_code !== '') {
            $insert_array['country_code'] = $country_code;
        } elseif ($mobile_number !== '') {
            $insert_array['country_code'] = '+91';
        }

        // echo "<pre>";print_r($insert_array);exit;

        if ($this->user_role == 5) {
            $insert_array['site_id'] = $this->site_id;
        }
        if ($user_modules) {
            $insert_array['user_modules'] = $user_modules;
        }
        if ($password) {
            $insert_array['password'] = $password_en;
        }
        // for mandatory password change #vipin@24Apr2024
        // removed user role 2 condition #maulik@08102024
        // Edit form no longer posts is_new_password (managed via list toggle); preserve DB flags on update.
        if (!$user_id || $this->input->post('is_new_password') !== null) {
            $insert_array['is_new_password'] = empty($is_new_password) ? '0' : $is_new_password;
            if (!empty($is_new_password)) {
                $insert_array['Authorization'] = NULL;
            }
        }
        //end

        if (!$user_id) {

            //@kiran@11032025- Improvement - Password to view option to be hidden & Mandatory Change Password Change to be default enabled for new user
            $insert_array['is_new_password'] = 1;
            $insert_array['is_reset_password'] = 1;
            //End

            $insert_array['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("users", $insert_array);
            $qrcode_image = $this->generateUserQRCode($inserted_id, $insert_array);
            $update_qr = array("user_qrcode" => $qrcode_image);
            $this->Sitefunction->updateData("users", "user_id", $inserted_id, $update_qr);
            $response = array('success' => true, 'message' => 'Created Successfully');

            //@mitesh@02042025#UserLog
            $this->addUserLog('user','insert', $inserted_id, null);

            echo json_encode($response);
            return true;
        }

        if ($user_qrcode == '' || $user_qrcode == NULL) {
            $insert_array['user_qrcode'] = $this->generateUserQRCode($user_id, $insert_array);
        }

        $insert_array['updated_at'] = CURRENT_DATETIME;

        //@maulik@01102024##ActivityLog-start Log activity if password is changed
        if ($password && $existing_user && $existing_user->password != $password_en) {

            //@kiran@16102024 - Logout user on change password
            $insert_array['password_updated_at'] = CURRENT_DATETIME;

            $admin_id = $this->user_id;
            $logData = [
                "action" => "Update",
                "table_name" => "users",
                "table_id" => $user_id,
                "log_type" => 'password_changed',
                "additional_data" => "Admin with ID $admin_id changed password of user with ID $user_id",
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
        }
        //end

        //@mitesh@02042025#UserLog
        $existingUser = $this->getUserDetails($user_id);

        $inserted_id = $this->Sitefunction->updateData("users", "user_id", $user_id, $insert_array);

        //@mitesh@02042025#UserLog
        $this->addUserLog('user','update', $user_id, $existingUser);

        //@maulik@mixpanel-11/11/2024
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - User Updated',
            array(
                "Company ID" =>  $this->company_id,
                'User Id' => $user_id,
                'User Name' => $firstname . ' ' . $lastname,
            )
        );

        $response = array('success' => true, 'message' => 'Updated succesfully');
        echo json_encode($response);
        return true;
    }
    /*end*/

    // Saves the same special_access JSON the user edit form used to save, for an IT Admin in this company.
    public function updateSpecialAccess()
    {
        $this->UrlAccessModel->canAcessDigitalTwin();
        header('Content-Type: application/json');

        $userId = (int) $this->input->post('user_id');
        if ($this->findItAdminForSpecialAccess($userId) === null) {
            echo json_encode(array('success' => false, 'error' => 'Special access is available only for an IT Admin user.'));
            return;
        }

        $existingUser = $this->getUserDetails($userId);
        $encoded = $this->encodePostedSpecialAccess();
        $this->Sitefunction->updateData('users', 'user_id', $userId, array(
            'special_access' => $encoded,
            'updated_at' => CURRENT_DATETIME,
        ));
        $this->addUserLog('user', 'update', $userId, $existingUser);

        echo json_encode(array(
            'success' => true,
            'message' => 'Special access updated successfully.',
            'special_access' => $encoded,
        ));
    }

    private function findItAdminForSpecialAccess($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return null;
        }

        $user = $this->db
            ->select('user_id, user_role, company_id')
            ->from('users')
            ->where('user_id', $userId)
            ->where('company_id', $this->company_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();

        if (!$user || (int) $user->user_role !== 7) {
            return null;
        }

        return $user;
    }

    private function encodePostedSpecialAccess()
    {
        $allowed = array(
            'can_access_data_api',
            'can_access_external_bot_api',
            'can_access_data_model_api',
            'can_access_manage_supervisor_jobs',
            'can_access_bulk_assignment',
            'can_access_task_transfer',
            'can_access_bold_report_assign',
        );
        $posted = $this->input->post('special_access');
        $specialAccess = array();
        if (is_array($posted)) {
            foreach ($allowed as $key) {
                if (isset($posted[$key]) && (string) $posted[$key] === '1') {
                    $specialAccess[$key] = '1';
                }
            }
        }
        if (count($specialAccess) === 0) {
            return null;
        }

        return json_encode($specialAccess);
    }

    //@mitesh@01042025#UserLog
    public function addUserLog($callFrom,$type, $user_id, $existingUser = null,$additionalData=null)
    {
        $updatedDetails = $this->Sitefunction->fetchDataSingleRow(
            "users",
            array(
                "user_id" => $user_id
            )
        );

        if($callFrom == "plant")
        {     
            $existingUser = clone $updatedDetails;  // Create a copy of $updatedDetails
            $existingUser->plants_assigned = $additionalData['plants'];     
            $assigned_data = $this->User->userAssignedPlants($user_id);
            $updatedDetails->plants_assigned = $assigned_data->plant_assigned;    

            $existingUser->area_assigned = $additionalData['areas'];     
            $assigneduser_data = $this->User->userAssignedAreas($user_id);
            $updatedDetails->area_assigned = $assigneduser_data->area_assigned;            
            
            $existingUser->line_assigned = $additionalData['lines'];     
            $assignedLine_data = $this->User->userAssignedLines($user_id);
            $updatedDetails->line_assigned = $assignedLine_data->line_assigned;            

            
            // echo "<pre>";
            // print_r($additionalData);
            // print_r($assigned_data);
            // print_r($existingUser->plants_id);
            // echo "<br>";
            // print_r($updatedDetails->plants_id);die;
        }


        $logData = [
            'user_id' => $user_id,
            'operation' => $type,
            'changed_by' => $this->user_id,
            'ip_address' => $this->input->ip_address(),
            'created_at' => CURRENT_DATETIME,
            'updated_at' => CURRENT_DATETIME
        ];

        $changeLog = [];

        $excludeColumns = [
            'updated_at',
            'deleted_at',
            'gmail_id',
            'outlook_id',
            'apple_id',
            'password',
            'device_android',
            'device_iphone',
            'Authorization',
            'unique_id',
            'user_qrcode',
            'outlook_token',
            'web_session_module_id',
        ];

        $chnageValue = [
            'user_modules',
            'user_admin_modules',
            'user_resources',
            'group_id',
            'user_role',
            'site_id',
            'plants_assigned',
            'area_assigned',
            'line_assigned',
            'user_status',
        ];

        foreach ($updatedDetails as $field => $new_value) {
            // Skip excluded columns
            if (in_array($field, $excludeColumns)) {
                continue;
            }

            $new_value_text = '';
            $old_value_text = '';

            if (in_array($field, $chnageValue)) {
                if($field == 'user_modules' || $field == 'user_admin_modules')
                {
                    $new_value_text = $new_value?$this->getUserModulesName($new_value):'';

                    if($existingUser && isset($existingUser->$field) && $existingUser->$field)
                    {
                        $old_value_text = $existingUser->$field?$this->getUserModulesName($existingUser->$field):'';
                    }
                }
                else if($field == 'user_resources')
                {
                    $new_value_text = $new_value?$this->getUserResourceName($new_value):'';

                    if($existingUser && isset($existingUser->$field))
                    {
                        $old_value_text = $existingUser->$field?$this->getUserResourceName($existingUser->$field):'';
                    }
                }
                else if($field == 'group_id')
                {
                    $new_value_text = $new_value?$this->getUserPersonaName($new_value):'';

                    if($existingUser && isset($existingUser->$field))
                    {
                        $old_value_text = $existingUser->$field?$this->getUserPersonaName($existingUser->$field):'';
                    }
                }
                else if($field == 'user_role')
                {
                    $new_value_text = $new_value?$this->getUserRoleName($new_value):'';

                    if($existingUser && isset($existingUser->$field))
                    {
                        $old_value_text = $existingUser->$field?$this->getUserRoleName($existingUser->$field):'';
                    }
                }
                else if($field == 'site_id')
                {
                    $new_value_text = $new_value?$this->getSiteName($new_value):'';

                    if($existingUser && isset($existingUser->$field))
                    {
                        $old_value_text = $existingUser->$field?$this->getSiteName($existingUser->$field):'';
                    }
                }
                else if($field == 'plants_assigned')
                {
                    $new_value_text = $new_value?$this->getPlantName($new_value):'';

                    if($existingUser && isset($existingUser->$field))
                    {
                        $old_value_text = $existingUser->$field?$this->getPlantName($existingUser->$field):'';
                    }
                }
                else if($field == 'area_assigned')
                {
                    $new_value_text = $new_value?$this->getAreaName($new_value):'';

                    if($existingUser && isset($existingUser->$field))
                    {
                        $old_value_text = $existingUser->$field?$this->getAreaName($existingUser->$field):'';
                    }
                }
                else if($field == 'line_assigned')
                {
                    $new_value_text = $new_value?$this->getLineName($new_value):'';

                    if($existingUser && isset($existingUser->$field))
                    {
                        $old_value_text = $existingUser->$field?$this->getLineName($existingUser->$field):'';
                    }
                }
                else if($field == 'user_status')
                {
                    $statusText = $new_value == 0 ?"Active":"Disabled";
                    $new_value_text = $statusText;

                    if($existingUser && isset($existingUser->$field))
                    {
                        $statusText = $existingUser->$field == 0?"Active":"Disabled";
                        $old_value_text = $statusText;
                    }
                }
            }

            if ($existingUser) {
                $old_value = isset($existingUser->$field) ? $existingUser->$field : null;
                // Only log if the value has actually changed
                if ($old_value != $new_value) {
                    $renameLogColumn = $this->renameLogColumn($field);
                    $changeLog[$renameLogColumn] = [
                        'old_value' => $old_value_text?$old_value_text:$old_value,
                        'new_value' => $new_value_text?$new_value_text:$new_value
                    ];
                }
            } else {
                if ($new_value) {
                    $renameLogColumn = $this->renameLogColumn($field);
                    $changeLog[$renameLogColumn] = [
                        'old_value' => "",
                        'new_value' => $new_value_text?$new_value_text:$new_value
                    ];
                }
            }
        }

        if ($changeLog) {
            $logData['change_log'] = json_encode($changeLog);
            $inserted_id = $this->Sitefunction->insertData("operational_logs", $logData);
        }
    }

    public function renameLogColumn($request)
    {
        $renameList = [
            'is_new_password'=>'mandatory_change_password',
            'enable_password'=>'90_days_password'
        ];

        return (isset($renameList[$request])?$renameList[$request]:$request);
    }

    public function getUserModulesName($module_id)
    {
        $module_id = trim($module_id, ',');
        if(!$module_id){
            return '';
        }

        $listQuery = "SELECT GROUP_CONCAT(module_name) AS user_modules FROM modules WHERE module_id IN ($module_id);";
        $result = $this->db->query($listQuery)->row();
        if($result)
        {
            return trim($result->user_modules);
        }
        return '';
    }
    public function getSiteName($site_id)
    {
        $listQuery = "SELECT GROUP_CONCAT(site_name) AS site_name FROM sites WHERE site_id IN ($site_id);";
        $result = $this->db->query($listQuery)->row();
        if($result)
        {
            return trim($result->site_name);
        }
        return '';
    }
    public function getPlantName($plant_id)
    {
        $listQuery = "SELECT GROUP_CONCAT(plant_name) AS plant_name FROM plants WHERE plant_id IN ($plant_id);";
        $result = $this->db->query($listQuery)->row();
        if($result)
        {
            return trim($result->plant_name);
        }
        return '';
    }
    public function getAreaName($department_id)
    {
        $listQuery = "SELECT GROUP_CONCAT(department_name) AS department_name FROM departments WHERE department_id IN ($department_id);";
        $result = $this->db->query($listQuery)->row();
        if($result)
        {
            return trim($result->department_name);
        }
        return '';
    }
    public function getLineName($line_id)
    {
        $listQuery = "SELECT GROUP_CONCAT(line_name) AS line_name FROM `lines` WHERE line_id IN ($line_id);";
        $result = $this->db->query($listQuery)->row();
        if($result)
        {
            return trim($result->line_name);
        }
        return '';
    }
    public function getUserResourceName($id)
    {
        $listQuery = "SELECT GROUP_CONCAT(location_name) AS location_name  FROM locations WHERE location_id IN ($id);";
        $result = $this->db->query($listQuery)->row();
        if($result)
        {
            return trim($result->location_name);
        }
        return '';
    }
    public function getUserPersonaName($id)
    {
        $listQuery = "SELECT GROUP_CONCAT(name) AS name  FROM user_persona_groups WHERE id IN ($id);";
        $result = $this->db->query($listQuery)->row();
        if($result)
        {
            return trim($result->name);
        }
        return '';
    }
    public function getUserRoleName($user_roles)
    {
        // Original array
        $roles = [
            3 => 'User',
            5 => 'Normal Admin',
            8 => 'Machine Manager',
            7 => 'IT Admin',
        ];

        // Convert the comma-separated list into an array
        $user_roles_array = explode(',', $user_roles);

        // Filter the roles array based on the user roles
        $result = array_intersect_key($roles, array_flip($user_roles_array));

        // Get the values
        $result_values = array_values($result);

        // Output the result as a comma-separated string
        return implode(',', $result_values);
    }
    public function getUserDetails($userId)
    {
        return $this->Sitefunction->fetchDataSingleRow(
            "users",
            array(
                "user_id" => $userId
            )
        );
    }
    //End@mitesh@02042025#UserLog

    /*@Nilesh @11/12/2023*/
    /*Inactive users*/
    public function inactiveAccount($user_id)
    {
        if (!empty($user_id) && $user_id > 0) {
            $params = array("user_id" => $user_id);
            $url  = site_url() . "api/v1/user/delete-account";
            $api_response = $this->Sitefunction->callAPI("POST", $url, $params, $this->Authorization, 'response');
            if ($api_response->status == 'success') {
                $this->session->set_flashdata('success', $api_response->message);
                redirect('logout', 'refresh');
            } else {
                $this->session->set_flashdata('error', $api_response->message);
            }
        }
        redirect($_SERVER['HTTP_REFERER'], "refresh");
    }
    /*end*/


    //change password mandatory on requestion from admin #vipin@23Apr2024
    public function mandatoryNewPassword($encrypt_user_id)
    {
        $user_id = $this->Sitefunction->decrypt($encrypt_user_id);
        if (!empty($user_id)) {
            $data['user_id'] = $user_id;

            //Generate Custom Csrf Token
            //$token = generate_csrf_token("custom_csrf_token_user_controller");
            //$data['csrf'] = $token;

            // $this->load->view('user/mandatory_password', $data); //Old UI - @mitesh@12112024
            $this->load->view('login/mandatory_password', $data); //New UI - @mitesh@12112024
        }
    }

    public function mandatoryNewPasswordStore()
    {
        //Validate CSRF token
        //validateCsrf("custom_csrf_token_user_controller");

        // print_r($this->input->post());
        $user_id = $this->input->post("user_id");
        $password = $this->input->post("password");
        $old_password = $this->input->post("old_password");
        // exit;

        // @gunjan@30092024 - Call the custom helper function to validate the password
        $validation = validate_password($password);
        if ($validation !== true) {
            $this->session->set_flashdata('error', $validation);
            redirect($_SERVER['HTTP_REFERER']);
        }
        //@end

        if ($user_id && $password && $old_password) {
            $matchdata = $this->db->query("SELECT password FROM users WHERE user_id = " . $user_id);
            if ($matchdata->num_rows() > 0) {
                $currentPassword = $matchdata->row()->password; //@mitesh@28102024
                //@kiran@22082026#passwordHashMigration - compare via password_verify(), bcrypt hashes are salted and never equality-matchable
                if (!$this->Sitefunction->verifyPassword($password, $currentPassword)) //@mitesh@28102024
                {
                    $this->load->model('AuditDashModel');
                    $this->Authorization = $this->AuditDashModel->getUserAuthToken($user_id);
                    $params = array("user_id" => $user_id, 'oldpassword' => $old_password, 'password' => $password);
                    $url  = site_url() . "api/v1/user/changepass";
                    $api_response = $this->Sitefunction->callAPI("POST", $url, $params, $this->Authorization, 'response');
                    if ($api_response->status == 'success') {
                        $this->session->set_flashdata('success', $api_response->message);
                        redirect("/login");
                    } else {
                        $this->session->set_flashdata('error', $api_response->message);
                        redirect($_SERVER['HTTP_REFERER']);
                    }
                } else {
                    //@mitesh@28102024
                    $this->session->set_flashdata('error', 'The new password cannot be the same as your old password. Please try a different one.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            } else {
                //@mitesh@28102024
                $this->session->set_flashdata('error', 'User not found');
                redirect($_SERVER['HTTP_REFERER']);
            }
            // print_r($api_response);
            // exit;
        } else {
            $this->session->set_flashdata('error', 'Something Went Wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }


    // @maulik@27092024 - ##MFA
    //@kiran@26082026#authFlagsEmail - MFA, reset password, SSO, and 90-day password update all active users by email ID
    private function resolveAuthFlagEmail($email = null, $user_id = null)
    {
        $email = trim((string) $email);
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email;
        }

        if ($user_id) {
            $user = $this->db->select('email')
                ->from('users')
                ->where('user_id', (int) $user_id)
                ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
                ->limit(1)
                ->get()
                ->row();

            $email = trim((string) ($user->email ?? ''));
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $email;
            }
        }

        return null;
    }

    private function respondAuthFlagValidationError($message)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => 'error',
                'message' => $message,
            ]));
    }

    private function respondAuthFlagSuccess($message)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => 'success',
                'message' => $message,
            ]));
    }

    private function getActiveUsersByEmail($email)
    {
        return $this->db->select('user_id, mobile_number')
            ->from('users')
            ->where('email', $email)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->get()
            ->result();
    }

    private function userHasMobileForMfa($users)
    {
        foreach ($users as $user) {
            $mobileNumber = preg_replace('/\D/', '', (string) ($user->mobile_number ?? ''));
            if ($mobileNumber !== '') {
                return true;
            }
        }

        return false;
    }

    private function updateUsersAuthFlagByEmail($email, array $statusData)
    {
        $users = $this->getActiveUsersByEmail($email);
        if (empty($users)) {
            return 0;
        }

        foreach ($users as $user) {
            $existingUser = $this->getUserDetails($user->user_id);
            $this->Sitefunction->updateData('users', 'user_id', $user->user_id, $statusData);
            $this->addUserLog('user', 'update', $user->user_id, $existingUser);
        }

        return count($users);
    }

    public function updateUserMFAStatus()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $mfa_status = (int) $this->input->post("mfa_status");
        $user_id = (int) $this->input->post("user_id");
        $email = $this->resolveAuthFlagEmail($this->input->post("email"), $user_id);

        if (!$email) {
            $this->respondAuthFlagValidationError('Email ID is not added for this user. Please add a valid email address before updating MFA.');
            return;
        }

        if ($mfa_status === 1) {
            $users = $this->getActiveUsersByEmail($email);
            if (!$this->userHasMobileForMfa($users)) {
                $this->respondAuthFlagValidationError('Mobile number is not added for this user. Please add a mobile number before enabling MFA.');
                return;
            }
        }

        $updatedCount = $this->updateUsersAuthFlagByEmail($email, array('enable_mfa' => $mfa_status));
        if ($updatedCount === 0) {
            $this->respondAuthFlagValidationError('No active user found for this email ID.');
            return;
        }

        $this->respondAuthFlagSuccess('MFA status has been updated for all accounts with this email ID.');
    }

    // @maulik@30092024 ##changePasswordNewForm
    public function changePassword()
    {
        //@kiran@10022026 - ##Super Admin can't change password
        if(isset($this->session->userdata("is_user_logged_in")['USER_ROLE']) && $this->session->userdata("is_user_logged_in")['USER_ROLE'] == 1){
            redirect("/admin/dashboard");
        }
        //end@kiran

        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];

            $data['user_id'] = $user_id;

            $data['user_id_new'] = $this->Sitefunction->encrypt($user_id); //@kiran@10022026#impSecurityResetpassword

            //$token = generate_csrf_token("custom_csrf_token_user_controller");
            //$data['csrf'] = $token;

            $this->load->view("user/change_password", $data);
        }
    }

    public function changePasswordStore()
    {
        //@kiran@10022026 - ##Super Admin can't change password
        if(isset($this->session->userdata("is_user_logged_in")['USER_ROLE']) && $this->session->userdata("is_user_logged_in")['USER_ROLE'] == 1){
            redirect("/admin/dashboard");
        }
        //end@kiran

        //Validate CSRF token
        // validateCsrf("custom_csrf_token_user_controller");

        $new_password = $this->input->post("new_password");
        $confirm_password = $this->input->post("confirm_password");
        $old_password = $this->input->post("old_password");
        $user_id = $this->input->post("user_id");

        // @gunjan@03102024 - Call the custom helper function to validate the password
        if ($new_password) {
            $validation = validate_password($new_password);
            if ($validation !== true) {
                $this->session->set_flashdata('error', $validation);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
        //@end
        
        $user_id = $this->Sitefunction->decrypt($user_id); //@kiran@10022026#impSecurityResetpassword

        if ($new_password && $old_password && $confirm_password) {
            //@kiran@22082026#passwordHashMigration - fetch by user_id only, verify old password via password_verify() (bcrypt hashes can't be matched in SQL)
            $matchdata = $this->db->query("SELECT user_id, password FROM users WHERE user_id = " . $user_id);
            if ($matchdata->num_rows() > 0 && $this->Sitefunction->verifyPassword($old_password, $matchdata->row()->password)) {
                $currentPasswordHash = $matchdata->row()->password;
                if (!$this->Sitefunction->verifyPassword($new_password, $currentPasswordHash)) //@mitesh@28102024
                {
                    //@bhavesh - 26022026 - password history check
                    //@kiran@22082026#passwordHashMigration - 'password' is plaintext (verified against history hashes), 'oldPassword' is already a hash
                    $passwordData = [
                        'user_id' => $user_id,
                        'password' => $new_password,
                        'oldPassword' => $currentPasswordHash
                    ];
                    $isPasswordUsed = $this->Sitefunction->verifyPasswordHistory($passwordData);
                    if($isPasswordUsed == false){
                        $this->session->set_flashdata('error', 'You cannot use your previous 5 passwords. Please try a different one.');
                        redirect($_SERVER['HTTP_REFERER']);
                    }
                    //@bhavesh - 26022026 - password history check end

                    $array_update['password'] = $this->Sitefunction->hashPassword($new_password);
                    $array_update['password_updated_at'] = CURRENT_DATETIME;
                    $array_update['is_new_password'] = 0;
                    $array_update['is_reset_password'] = 0;
                    $upd = $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $array_update);
                    $this->session->set_flashdata('success', 'Password Changed Successfully.');
                    //@maulik@01102024 - ##ActivityLog-start
                    $logData = [
                        "action" => "Update",
                        "table_name" => "users",
                        "table_id" => $user_id,
                        "log_type" => 'user_password_change',
                        "additional_data" => "Password has been changed, User id is $user_id",
                        "existing_entry" => null
                    ];
                    $this->ActivityLogModel->log_activity($logData);
                    //@maulik@01102024 ##ActivityLog-end
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    //@mitesh@28102024
                    $this->session->set_flashdata('error', 'The new password cannot be the same as your old password. Please try a different one.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            } else {
                $this->session->set_flashdata('error', 'Old password does not match.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            $this->session->set_flashdata('error', 'Please fill all the fields');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    // end

    // @gunjan@29102024 - ##90 days password
    public function updateUserPasswordStatus()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $password_status = (int) $this->input->post("password_status");
        $user_id = (int) $this->input->post("user_id");
        $email = $this->resolveAuthFlagEmail($this->input->post("email"), $user_id);

        if (!$email) {
            $this->respondAuthFlagValidationError('Email ID is not added for this user. Please add a valid email address before updating 90 days password.');
            return;
        }

        $dateTime = ($password_status == 1) ? date("Y-m-d H:i:s") : null;
        $statusData = array("enable_password" => $password_status, "password_updated_at" => $dateTime);

        $updatedCount = $this->updateUsersAuthFlagByEmail($email, $statusData);
        if ($updatedCount === 0) {
            $this->respondAuthFlagValidationError('No active user found for this email ID.');
            return;
        }

        $this->respondAuthFlagSuccess('90 days password status has been updated for all accounts with this email ID.');
    }
    //@end

    // @gunjan@29102024 - ##mandatory change password
    public function updateUserMandatoryChangePasswordStatus()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $password_status = (int) $this->input->post("password_status");
        $user_id = (int) $this->input->post("user_id");
        $email = $this->resolveAuthFlagEmail($this->input->post("email"), $user_id);

        if (!$email) {
            $this->respondAuthFlagValidationError('Email ID is not added for this user. Please add a valid email address before updating reset password.');
            return;
        }

        $statusData = array(
            "is_new_password"   => $password_status,
            //@kiran@25082026#forcedPasswordReset - 1 = reset required, 0 = cleared
            "is_reset_password" => ($password_status == 1) ? 1 : 0,
        );

        $updatedCount = $this->updateUsersAuthFlagByEmail($email, $statusData);
        if ($updatedCount === 0) {
            $this->respondAuthFlagValidationError('No active user found for this email ID.');
            return;
        }

        $this->respondAuthFlagSuccess('Reset password status has been updated for all accounts with this email ID.');
    }
    //@end

    //@gunjan@11122024 - Mandatory password alert view page
    public function mandatoryPasswordAlert()
    { 
        //$user_id = $this->Sitefunction->decrypt($encrypt_user_id);
        //$user_id = $encrypt_user_id;
        $user_id = $this->Sitefunction->encrypt($this->session->userdata("is_user_logged_in")['USER_ID']);
        if (!empty($user_id)) {
            $data['user_id'] = $user_id;

            $this->load->view('user/mandatoryPasswordAlert', $data);die; //New UI - @mitesh@12112024
        } 
    }
    //@end

    //@kiran@25032025#ssoMultiEmail
    public function updateSSOloginFlag(){
        $this->UrlAccessModel->canAcessDigitalTwin();
        $enable_sso = (int) $this->input->post("enable_sso");
        $user_id = (int) $this->input->post("user_id");
        $email = $this->resolveAuthFlagEmail($this->input->post("email"), $user_id);

        if (!$email) {
            $this->respondAuthFlagValidationError('Email ID is not added for this user. Please add a valid email address before updating SSO.');
            return;
        }

        $updatedCount = $this->updateUsersAuthFlagByEmail($email, array('enable_sso' => $enable_sso));
        if ($updatedCount === 0) {
            $this->respondAuthFlagValidationError('No active user found for this email ID.');
            return;
        }

        $this->respondAuthFlagSuccess('SSO login status has been updated for all accounts with this email ID.');
    }
    //@end

    //@kiran@25022026 - User's plant-site , created_at getting updated in csv issue resolved
    public function userInsertCSV()
    {
        $this->UrlAccessModel->canAcessDigitalTwin();

        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata("company_data")['company_id'];
        $assign_modules = $this->input->post("assign_modules");

        $user_modules = !empty($assign_modules) ? implode(',', $assign_modules) : '';

        if (!$_FILES['user_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect_back('admin/user/csv_upload');
        }

        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);
        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect_back('admin/user/csv_upload');
        }

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file, "r");

        $headers = fgetcsv($handle, 10000, ",");

        $headerCheck = $this->validateBulkInsertCsvHeaders($headers);
        if (!$headerCheck['valid']) {
            fclose($handle);
            $this->session->set_flashdata('error', 'Invalid CSV format. Please download and use the sample file.');
            redirect_back('admin/user/csv_upload');
        }

        $hasSalaryColumn = $headerCheck['has_salary'];
        $canApplySalary = $this->canApplyEmployeeSalaryInBulk();

        $already_exists_users = [];
        $mobile_not_saved = [];
        $inserted_count = 0;
        $second_incre = 1;

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

            $duration = "10" . $second_incre;
            $current_date = date("Y-m-d H:i:s", strtotime("+$duration sec"));

            $firstname = addslashes($data[0] ?? '');
            $lastname = addslashes($data[1] ?? '');
            $email = addslashes($data[2] ?? '');
            $department = addslashes($data[3] ?? '');
            $employee_id = addslashes($data[4] ?? '');

            if (!$firstname || !$email) {
                $second_incre++;
                continue;
            }

            if (!empty($firstname) && !preg_match('/^[A-Za-z\s]+$/', trim($firstname))) {
                $second_incre++;
                continue;
            }

            if (!empty($lastname) && !preg_match('/^[A-Za-z\s]+$/', trim($lastname))) {
                $second_incre++;
                continue;
            }

            $user_type = addslashes($data[5] ?? '');
            $user_type = ($user_type != 'Approver') ? "Normal" : $user_type;

            $password = !empty($data[6]) ? addslashes($data[6]) : 12345;
            $password_new = $this->Sitefunction->hashPassword($password);

            $mobile1 = isset($data[7]) ? sprintf('%.0F', $data[7]) : '';
            $land_line_no1 = isset($data[8]) ? sprintf('%.0F', $data[8]) : '';
            //@kiran@04082026#mobileOtpLogin - country_code is last CSV column (index 17 with salary, 16 without)
            $countryCodeIndex = $hasSalaryColumn ? 17 : 16;
            $country_code = trim((string) ($data[$countryCodeIndex] ?? ''));

            if (!empty($mobile1)) {
                $mobile1 = normalize_mobile_number($mobile1);
                if ($country_code === '') {
                    $country_code = '+91';
                }
                $mobileValidation = validate_mobile_number($country_code, $mobile1);
                if ($mobileValidation !== true) {
                    $second_incre++;
                    continue;
                }
                // Bulk CSV creates Normal users (role 3) — IT-admin mobiles elsewhere must block
                if ($this->User->isMobileNumberAlreadyInUse(
                    $mobile1,
                    null,
                    3,
                    $this->company_id
                )) {
                    $second_incre++;
                    continue;
                }
            }

            $plant_id = addslashes($data[9] ?? '');
            $area_ids = !empty($data[10]) ? explode('##', addslashes($data[10])) : [];
            $line_ids = !empty($data[11]) ? explode('##', addslashes($data[11])) : [];
            $resource_ids = !empty($data[12]) ? explode('##', addslashes($data[12])) : [];

            $user_designation = addslashes($data[13] ?? '');
            $role_type = addslashes($data[14] ?? '');
            $doj_raw = trim($data[15] ?? '');
            $employee_salary_value = '';
            if ($hasSalaryColumn) {
                $employee_salary_value = trim($data[16] ?? '');
            }

            $doj = $this->parseBulkUserDateOfJoining($doj_raw);

            $valid_resource_ids = $this->validateResourceIdsForCompany($resource_ids, $company_id);
            $user_resources_csv = !empty($valid_resource_ids) ? implode(',', $valid_resource_ids) : null;

            $prefix = $this->Sitefunction->fetchData("companies", ["company_id" => $company_id])[0] ?? null;
            $newEmpId = !empty($prefix) ? $prefix->emp_id_prefix . $employee_id : $employee_id;

            $insert_user = [
                "firstname" => $firstname,
                "lastname" => $lastname,
                "email" => $email,
                "user_type" => $user_type,
                "user_role" => 3,
                "company_id" => $company_id,
                "password" => $password_new,
                "user_modules" => $user_modules,
                "employee_id" => $newEmpId,
                "created_at" => $current_date,
                "user_status" => 0,
                "mobile_number" => $mobile1,
                "landline1" => $land_line_no1,
                "department" => $department,
                "is_new_password" => 1,
                "user_designation" => $user_designation ?: null,
                "role_type" => $role_type ?: null,
                "date_of_joining" => $doj,
            ];

            //@kiran@28072026#mobileOtpLogin - Persist country code with mobile
            if ($country_code !== '' && !empty($mobile1)) {
                $insert_user['country_code'] = $country_code;
            }
            
            if ($canApplySalary && $hasSalaryColumn && $employee_salary_value !== '') {
                $insert_user['employee_salary'] = addslashes($employee_salary_value);
            }

            if ($user_resources_csv !== null) {
                $insert_user['user_resources'] = $user_resources_csv;
            }

            // 🔎 Check existing email
            $existing_user = $this->Sitefunction->fetchData(
                "users",
                ["email" => $email, "deleted_at" => "0000-00-00 00:00:00", "company_id"=>$company_id],
                "user_id,user_modules,user_resources"
            )[0] ?? null;

            if ($existing_user) {

                $user_id = $existing_user->user_id;

                $already_exists_users[] = $email;

                $existingUserForLog = $this->getUserDetails($user_id);
                $existingUpdate = [];

                if (!empty($user_modules)) {
                    $existing_modules = $existing_user->user_modules;
                    $existing_array = !empty($existing_modules) ? explode(',', $existing_modules) : [];
                    $new_array = explode(',', $user_modules);
                    $merged_modules = array_unique(
                        array_merge(
                            array_map('trim', $existing_array),
                            array_map('trim', $new_array)
                        )
                    );
                    $existingUpdate['user_modules'] = implode(',', $merged_modules);
                }

                if ($doj !== null) {
                    $existingUpdate['date_of_joining'] = $doj;
                }

                if ($canApplySalary && $hasSalaryColumn && $employee_salary_value !== '') {
                    $existingUpdate['employee_salary'] = addslashes($employee_salary_value);
                }

                if (!empty($mobile1)) {
                    $mobileResolve = $this->resolveBulkMobileForSave($mobile1, $company_id, $user_id);
                    if ($mobileResolve['mobile'] !== null) {
                        $existingUpdate['mobile_number'] = $mobileResolve['mobile'];
                    } elseif ($mobileResolve['warning'] !== null) {
                        $mobile_not_saved[] = $email . ': ' . $mobileResolve['warning'];
                    }
                }

                if (!empty($existingUpdate)) {
                    $this->Sitefunction->updateData('users', 'user_id', $user_id, $existingUpdate);
                    $this->addUserLog('user', 'update', $user_id, $existingUserForLog);
                }

                if (!empty($resource_ids)) {
                    $this->mergeMappingResources(
                        $user_id,
                        array_values(array_filter(array_map('trim', $resource_ids))),
                        $company_id,
                        $existing_user->user_resources ?? ''
                    );
                }

                #ActivityLog-start
                $logData = [
                    "action" => "update",
                    "table_name" => "users",
                    "table_id" => $user_id,
                    "log_type" => 'user_module_added',
                    "additional_data" => "users_id = $user_id",
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                #ActivityLog-end

                $second_incre++;
                continue;
            }

            // 🔎 Check employee ID
            $employee_id_already = $this->Sitefunction->fetchData(
                "users",
                ["employee_id" => $newEmpId, "deleted_at" => "0000-00-00 00:00:00", "company_id"=>$company_id],
                "user_id"
            )[0] ?? null;

            if ($employee_id_already) {
                $second_incre++;
                continue;
            }

            if (!empty($mobile1)) {
                $mobileResolve = $this->resolveBulkMobileForSave($mobile1, $company_id, null);
                if ($mobileResolve['mobile'] !== null) {
                    $insert_user['mobile_number'] = $mobileResolve['mobile'];
                } else {
                    $insert_user['mobile_number'] = '';
                    if ($mobileResolve['warning'] !== null) {
                        $mobile_not_saved[] = $email . ': ' . $mobileResolve['warning'];
                    }
                }
            }

            // ✅ Insert New User
            $inserted_id = $this->Sitefunction->insertData("users", $insert_user);
            $inserted_count++;

            $this->addUserLog('user','insert', $inserted_id, null);
            #ActivityLog-start
            $logData = [
                "action" => "insert",
                "table_name" => "users",
                "table_id" => $inserted_id,
                "log_type" => 'user_module_added',
                "additional_data" => "users_id = $inserted_id",
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            // ✅ Mapping Logic (UNCHANGED)
            if (!empty($plant_id)) {
                $this->mapPlantToUser($plant_id, $inserted_id);
            }
            
            if (!empty($area_ids)) {
                $this->mapAreasToUser($plant_id, $area_ids, $inserted_id);
            }

            if (!empty($line_ids)) {
                $this->mapLinesToUser($area_ids, $line_ids, $inserted_id);
            }

            $second_incre++;
        }

        fclose($handle);

        // ✅ Final Combined Message
        $message = "";

        if ($inserted_count > 0) {
            $message .= $inserted_count . " users inserted successfully.<br><br>";
        }

        if (!empty($already_exists_users)) {
            $message .= count($already_exists_users) . " users already exist. Modules, date of joining, mobile, and resources from the file are merged where provided:<br>";
            $message .= implode("<br>", $already_exists_users);
        }

        if (!empty($mobile_not_saved)) {
            if ($message !== '') {
                $message .= '<br><br>';
            }
            $message .= 'Mobile number could not be saved (already in use):<br>';
            $message .= implode('<br>', $mobile_not_saved);
        }

        if (!empty($message)) {
            $this->session->set_flashdata('success', $message);
        }

        redirect_back('admin/user/csv_upload');
    }

    public function userMappingUpdateCSV()
    {
        $this->UrlAccessModel->canAcessDigitalTwin();

        $company_id = $this->company_id;

        if (empty($_FILES['user_mapping_csv']['size'])) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect_back('admin/user/csv_upload');
        }

        $ext = strtolower(pathinfo($_FILES['user_mapping_csv']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect_back('admin/user/csv_upload');
        }

        $expectedHeadersWithSalary = $this->getBulkMappingCsvHeaders(true);
        $expectedHeadersWithoutSalary = $this->getBulkMappingCsvHeaders(false);

        $file = $_FILES['user_mapping_csv']['tmp_name'];
        $handle = fopen($file, 'r');
        $headers = fgetcsv($handle, 10000, ',');
        if (!empty($headers[0])) {
            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        }

        $hasSalaryColumn = false;
        if ($headers === $expectedHeadersWithSalary) {
            $hasSalaryColumn = true;
        } elseif ($headers !== $expectedHeadersWithoutSalary) {
            fclose($handle);
            $this->session->set_flashdata('error', 'Invalid CSV format. Please use the sample file.');
            redirect_back('admin/user/csv_upload');
        }

        $canApplySalary = $this->canApplyEmployeeSalaryInBulk();

        $prefix = $this->Sitefunction->fetchData('companies', ['company_id' => $company_id])[0] ?? null;
        $companyModuleIds = $this->getCompanyModuleIdList();

        $updatedCount = 0;
        $rowNumber = 1;
        $rowErrors = [];

        while (($data = fgetcsv($handle, 10000, ',')) !== false) {
            $rowNumber++;
            $rowLabel = 'Row ' . $rowNumber;
            $row = $this->mapCsvRowByHeaders($headers, $data);

            if ($this->isBulkMappingCsvRowEmpty($row)) {
                continue;
            }

            $email = trim($row['email'] ?? '');
            $employeeIdRaw = trim($row['employee_id'] ?? '');
            if ($employeeIdRaw !== '' && is_numeric($employeeIdRaw)) {
                $employeeIdRaw = sprintf('%.0F', $employeeIdRaw);
            }

            if ($email === '' && $employeeIdRaw === '') {
                $rowErrors[] = $rowLabel . ': Email or employee ID is required.';
                continue;
            }

            $user = $this->findUserForMappingUpdate($email, $employeeIdRaw, $prefix);
            if (!$user) {
                $identifier = $email !== '' ? $email : $employeeIdRaw;
                $rowErrors[] = $rowLabel . ': User not found for ' . $identifier . '.';
                continue;
            }

            $userId = $user->user_id;
            $rowWarnings = [];
            $rowUpdated = false;

            $profileResult = $this->buildMappingProfileUpdate($row, $company_id, $canApplySalary, $hasSalaryColumn, $userId);
            $profileUpdate = $profileResult['update'];
            if (!empty($profileResult['warnings'])) {
                $rowWarnings = array_merge($rowWarnings, $profileResult['warnings']);
            }
            if (!empty($profileUpdate)) {
                $existingUser = $this->getUserDetails($userId);
                $this->Sitefunction->updateData('users', 'user_id', $userId, $profileUpdate);
                $this->addUserLog('user', 'update', $userId, $existingUser);
                $rowUpdated = true;
            }

            $siteIdsRaw = $this->parseMappingCsvIdList($row['site_id'] ?? '');
            $allowedSiteIds = [];
            foreach ($siteIdsRaw as $siteIdCandidate) {
                $siteIdCandidate = (int) $siteIdCandidate;
                if ($siteIdCandidate <= 0) {
                    continue;
                }
                $site = $this->Sitefunction->fetchData(
                    'sites',
                    ['site_id' => $siteIdCandidate, 'company_id' => $company_id, 'deleted_at' => '0000-00-00 00:00:00']
                )[0] ?? null;
                if ($site) {
                    $allowedSiteIds[] = $siteIdCandidate;
                } else {
                    $rowWarnings[] = 'Invalid site_id ' . $siteIdCandidate . '.';
                }
            }
            $allowedSiteIds = array_values(array_unique($allowedSiteIds));

            if (!empty($allowedSiteIds)) {
                $siteResult = $this->applyMappingSiteUpdate($userId, (string) $allowedSiteIds[0], $company_id);
                if ($siteResult === true) {
                    $rowUpdated = true;
                } elseif ($siteResult !== false) {
                    $rowWarnings[] = $siteResult;
                }
            }

            $plantIds = $this->parseMappingCsvIdList($row['plant_id'] ?? '');
            foreach ($plantIds as $plantId) {
                $plantResult = $this->mergeMappingPlant($userId, $plantId, $company_id, $allowedSiteIds);
                if ($plantResult === true) {
                    $rowUpdated = true;
                } elseif ($plantResult !== false) {
                    $rowWarnings[] = $plantResult;
                }
            }

            $userPlantIds = $this->getUserPlantIds($userId);
            $areaIds = $this->parseMappingCsvIdList($row['area_id'] ?? '');
            foreach ($areaIds as $areaId) {
                $areaResult = $this->mergeMappingArea($userId, $areaId, $userPlantIds);
                if ($areaResult === true) {
                    $rowUpdated = true;
                    $userPlantIds = $this->getUserPlantIds($userId);
                } elseif ($areaResult !== false) {
                    $rowWarnings[] = $areaResult;
                }
            }

            $userAreaIds = $this->getUserAreaIds($userId);
            $lineIds = $this->parseMappingCsvIdList($row['line_id'] ?? '');
            foreach ($lineIds as $lineId) {
                $lineResult = $this->mergeMappingLine($userId, $lineId, $userAreaIds);
                if ($lineResult === true) {
                    $rowUpdated = true;
                    $userAreaIds = $this->getUserAreaIds($userId);
                } elseif ($lineResult !== false) {
                    $rowWarnings[] = $lineResult;
                }
            }

            $moduleIds = $this->parseMappingCsvIdList($row['mapped_modules'] ?? '');
            if (!empty($moduleIds)) {
                $moduleResult = $this->mergeMappingModules($userId, $moduleIds, $companyModuleIds, $user->user_modules ?? '');
                if ($moduleResult === true) {
                    $rowUpdated = true;
                } elseif ($moduleResult !== false) {
                    $rowWarnings[] = $moduleResult;
                }
            }

            $resourceIds = $this->parseMappingCsvIdList($row['mapped_resources'] ?? '');
            if (!empty($resourceIds)) {
                $resourceResult = $this->mergeMappingResources($userId, $resourceIds, $company_id, $user->user_resources ?? '');
                if ($resourceResult === true) {
                    $rowUpdated = true;
                } elseif ($resourceResult !== false) {
                    $rowWarnings[] = $resourceResult;
                }
            }

            if ($rowUpdated) {
                $updatedCount++;
            }

            if (!empty($rowWarnings)) {
                $rowErrors[] = $rowLabel . ': ' . implode(' ', $rowWarnings);
            } elseif (!$rowUpdated) {
                $rowErrors[] = $rowLabel . ': No valid updates found.';
            }
        }

        fclose($handle);

        $message = '';
        if ($updatedCount > 0) {
            $message .= $updatedCount . ' user(s) updated successfully.';
        }

        if (!empty($rowErrors)) {
            if ($message !== '') {
                $message .= '<br><br>';
            }
            $message .= implode('<br>', $rowErrors);
        }

        if ($updatedCount > 0) {
            $this->session->set_flashdata('success', $message);
        } elseif (!empty($rowErrors)) {
            $this->session->set_flashdata('error', $message);
        } else {
            $this->session->set_flashdata('error', 'No records were updated.');
        }

        redirect_back('admin/user/csv_upload');
    }

    private function parseMappingCsvIdList($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode('##', $value)), function ($item) {
            return $item !== '';
        }));
    }

    private function isBulkMappingCsvRowEmpty($row)
    {
        if (!is_array($row) || empty($row)) {
            return true;
        }

        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function getCompanyModuleIdList()
    {
        $modules = $this->ModuleModel->getModulesFromCompanyIds(['id' => $this->company_id]);
        $moduleIds = [];
        foreach ($modules as $module) {
            $moduleIds[] = (string) $module->module_id;
        }

        return $moduleIds;
    }

    private function findUserForMappingUpdate($email, $employeeIdRaw, $prefix)
    {
        if ($email !== '') {
            $user = $this->Sitefunction->fetchData(
                'users',
                ['email' => $email, 'company_id' => $this->company_id, 'deleted_at' => '0000-00-00 00:00:00'],
                'user_id,user_modules,user_resources,site_id'
            )[0] ?? null;
            if ($user) {
                return $user;
            }
        }

        if ($employeeIdRaw === '') {
            return null;
        }

        $employeeId = $employeeIdRaw;
        if (!empty($prefix) && !empty($prefix->emp_id_prefix) && strpos($employeeId, $prefix->emp_id_prefix) !== 0) {
            $employeeId = $prefix->emp_id_prefix . $employeeId;
        }

        return $this->Sitefunction->fetchData(
            'users',
            ['employee_id' => $employeeId, 'company_id' => $this->company_id, 'deleted_at' => '0000-00-00 00:00:00'],
            'user_id,user_modules,user_resources,site_id'
        )[0] ?? null;
    }

    private function buildMappingProfileUpdate($row, $company_id, $canApplySalary = false, $hasSalaryColumn = false, $excludeUserId = null)
    {
        $update = [];
        $warnings = [];

        $firstname = trim($row['firstname'] ?? '');
        if ($firstname !== '' && preg_match('/^[A-Za-z\s]+$/', $firstname)) {
            $update['firstname'] = addslashes($firstname);
        }

        $lastname = trim($row['lastname'] ?? '');
        if ($lastname !== '' && preg_match('/^[A-Za-z\s]+$/', $lastname)) {
            $update['lastname'] = addslashes($lastname);
        }

        $userType = trim($row['user_type'] ?? '');
        if ($userType !== '') {
            $update['user_type'] = ($userType === 'Approver') ? 'Approver' : 'Normal';
        }

        $mobile = trim($row['mobile_number'] ?? '');
        if ($mobile !== '') {
            $mobileResolve = $this->resolveBulkMobileForSave($mobile, $company_id, $excludeUserId);
            if ($mobileResolve['mobile'] !== null) {
                $update['mobile_number'] = $mobileResolve['mobile'];
            } elseif ($mobileResolve['warning'] !== null) {
                $warnings[] = $mobileResolve['warning'];
            }
        }

        $landline = trim($row['landline_number'] ?? '');
        if ($landline !== '') {
            $landline = sprintf('%.0F', $landline);
            if (strlen($landline) <= 12) {
                $update['landline1'] = $landline;
            }
        }

        $designation = trim($row['user_designation'] ?? '');
        if ($designation !== '') {
            $update['user_designation'] = addslashes($designation);
        }

        $department = trim($row['department'] ?? '');
        if ($department !== '') {
            $update['department'] = addslashes($department);
        }

        $roleType = trim($row['role_type'] ?? '');
        if ($roleType !== '') {
            $update['role_type'] = addslashes($roleType);
        }

        if ($canApplySalary && $hasSalaryColumn) {
            $employeeSalary = trim($row['employee_salary'] ?? '');
            if ($employeeSalary !== '') {
                $update['employee_salary'] = addslashes($employeeSalary);
            }
        }

        $dojRaw = trim($row['date_of_joining(dd/mm/yyyy)'] ?? '');
        if ($dojRaw !== '') {
            $doj = $this->parseBulkUserDateOfJoining($dojRaw);
            if ($doj !== null) {
                $update['date_of_joining'] = $doj;
            }
        }

        if (!empty($update)) {
            $update['updated_at'] = CURRENT_DATETIME;
        }

        return ['update' => $update, 'warnings' => $warnings];
    }

    private function applyMappingSiteUpdate($userId, $siteId, $company_id)
    {
        $siteId = (int) $siteId;
        if ($siteId <= 0) {
            return 'Invalid site_id ' . $siteId . '.';
        }

        $site = $this->Sitefunction->fetchData(
            'sites',
            ['site_id' => $siteId, 'company_id' => $company_id, 'deleted_at' => '0000-00-00 00:00:00']
        )[0] ?? null;

        if (!$site) {
            return 'Invalid site_id ' . $siteId . '.';
        }

        $user = $this->SitefunctionIot->get_data_by_id('users', 'user_id', $userId, 'site_id', [], '', '', '', 'row');
        $currentSiteId = !empty($user) && !empty($user->site_id) ? (int) $user->site_id : 0;

        if ($currentSiteId > 0 && $currentSiteId !== $siteId) {
            $this->Sitefunction->deleteData('user_areas', 'user_id', $userId);
            $this->Sitefunction->deleteData('user_plants', 'user_id', $userId);
        }

        $existingUser = $this->getUserDetails($userId);
        $this->Sitefunction->updateData('users', 'user_id', $userId, ['site_id' => $siteId]);
        $this->addUserLog('user', 'update', $userId, $existingUser);

        return true;
    }

    private function getUserPlantIds($userId)
    {
        $assigned = $this->User->userAssignedPlants($userId);
        if (empty($assigned) || empty($assigned->plant_assigned)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $assigned->plant_assigned))));
    }

    private function getUserAreaIds($userId)
    {
        $assigned = $this->User->userAssignedAreas($userId);
        if (empty($assigned) || empty($assigned->area_assigned)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $assigned->area_assigned))));
    }

    private function mergeMappingPlant($userId, $plantId, $company_id, $allowedSiteIds = [])
    {
        $plantId = (int) $plantId;
        if ($plantId <= 0) {
            return 'Invalid plant_id ' . $plantId . '.';
        }

        $plant = $this->Sitefunction->fetchData(
            'plants',
            ['plant_id' => $plantId, 'deleted_at' => '0000-00-00 00:00:00', 'plant_status' => '0']
        )[0] ?? null;

        if (!$plant) {
            return 'Invalid plant_id ' . $plantId . '.';
        }

        $site = $this->Sitefunction->fetchData(
            'sites',
            ['site_id' => $plant->site_id, 'company_id' => $company_id, 'deleted_at' => '0000-00-00 00:00:00']
        )[0] ?? null;

        if (!$site) {
            return 'plant_id ' . $plantId . ' does not belong to company.';
        }

        $allowedSiteIds = is_array($allowedSiteIds) ? array_filter(array_map('intval', $allowedSiteIds)) : [];
        if (!empty($allowedSiteIds) && !in_array((int) $plant->site_id, $allowedSiteIds, true)) {
            return 'plant_id ' . $plantId . ' does not belong to site_id(s) ' . implode('##', $allowedSiteIds) . '.';
        }

        $existing = $this->Sitefunction->fetchData('user_plants', ['user_id' => $userId, 'plant_id' => $plantId])[0] ?? null;
        if ($existing) {
            return false;
        }

        $this->mapPlantToUser($plantId, $userId);
        return true;
    }

    private function mergeMappingArea($userId, $areaId, $userPlantIds)
    {
        $areaId = (int) $areaId;
        if ($areaId <= 0) {
            return 'Invalid area_id ' . $areaId . '.';
        }

        if (empty($userPlantIds)) {
            return 'area_id ' . $areaId . ' skipped because user has no mapped plant.';
        }

        $area = $this->Sitefunction->fetchData('departments', ['department_id' => $areaId])[0] ?? null;
        if (!$area || !in_array((string) $area->plant_id, array_map('strval', $userPlantIds), true)) {
            return 'Invalid area_id ' . $areaId . ' for mapped plant(s).';
        }

        $existing = $this->Sitefunction->fetchData('user_areas', ['user_id' => $userId, 'area_id' => $areaId])[0] ?? null;
        if ($existing) {
            return false;
        }

        $this->mapAreasToUser($area->plant_id, [$areaId], $userId);
        return true;
    }

    private function mergeMappingLine($userId, $lineId, $userAreaIds)
    {
        $lineId = (int) $lineId;
        if ($lineId <= 0) {
            return 'Invalid line_id ' . $lineId . '.';
        }

        if (empty($userAreaIds)) {
            return 'line_id ' . $lineId . ' skipped because user has no mapped area.';
        }

        $this->db->where(['line_id' => $lineId, 'deleted_at' => '0000-00-00 00:00:00']);
        $this->db->where_in('department_id', $userAreaIds);
        $line = $this->db->get('lines')->row();

        if (!$line) {
            return 'Invalid line_id ' . $lineId . ' for mapped area(s).';
        }

        $existing = $this->Sitefunction->fetchData('user_lines', ['user_id' => $userId, 'line_id' => $lineId])[0] ?? null;
        if ($existing) {
            return false;
        }

        $this->mapLinesToUser([$line->department_id], [$lineId], $userId);
        return true;
    }

    private function mergeMappingModules($userId, $moduleIds, $companyModuleIds, $existingModules)
    {
        $validModuleIds = [];
        $invalidModuleIds = [];

        foreach ($moduleIds as $moduleId) {
            if (in_array((string) $moduleId, $companyModuleIds, true)) {
                $validModuleIds[] = (string) $moduleId;
            } else {
                $invalidModuleIds[] = $moduleId;
            }
        }

        if (empty($validModuleIds)) {
            return !empty($invalidModuleIds)
                ? 'Invalid mapped_modules: ' . implode(',', $invalidModuleIds) . '.'
                : false;
        }

        $existing = [];
        if (!empty($existingModules)) {
            $existing = array_values(array_filter(array_map('trim', explode(',', $existingModules))));
        }

        $merged = array_values(array_unique(array_merge($existing, $validModuleIds)));
        if ($merged === $existing) {
            if (!empty($invalidModuleIds)) {
                return 'Invalid mapped_modules skipped: ' . implode(',', $invalidModuleIds) . '.';
            }
            return false;
        }

        $this->Sitefunction->updateData('users', 'user_id', $userId, ['user_modules' => implode(',', $merged)]);

        if (!empty($invalidModuleIds)) {
            return 'Invalid mapped_modules skipped: ' . implode(',', $invalidModuleIds) . '.';
        }

        return true;
    }

    private function mergeMappingResources($userId, $resourceIds, $company_id, $existingResources)
    {
        $validResourceIds = [];
        $invalidResourceIds = [];

        foreach ($resourceIds as $resourceId) {
            $resource = $this->Sitefunction->fetchData(
                'locations',
                [
                    'location_id' => $resourceId,
                    'company_id' => $company_id,
                    'deleted_at' => '0000-00-00 00:00:00',
                ]
            )[0] ?? null;

            if ($resource) {
                $validResourceIds[] = (string) $resourceId;
            } else {
                $invalidResourceIds[] = $resourceId;
            }
        }

        if (empty($validResourceIds)) {
            return !empty($invalidResourceIds)
                ? 'Invalid mapped_resources: ' . implode(',', $invalidResourceIds) . '.'
                : false;
        }

        $existing = [];
        if (!empty($existingResources)) {
            $existing = array_values(array_filter(array_map('trim', explode(',', $existingResources))));
        }

        $merged = array_values(array_unique(array_merge($existing, $validResourceIds)));
        if ($merged === $existing) {
            if (!empty($invalidResourceIds)) {
                return 'Invalid mapped_resources skipped: ' . implode(',', $invalidResourceIds) . '.';
            }
            return false;
        }

        $this->Sitefunction->updateData('users', 'user_id', $userId, ['user_resources' => implode(',', $merged)]);

        if (!empty($invalidResourceIds)) {
            return 'Invalid mapped_resources skipped: ' . implode(',', $invalidResourceIds) . '.';
        }

        return true;
    }

    private function formatBulkUserIdentifier($user)
    {
        if (!empty($user->email)) {
            return $user->email;
        }

        if (!empty($user->employee_id)) {
            return $user->employee_id;
        }

        return 'user #' . ($user->user_id ?? '');
    }

    private function findUserOwningMobileNumber($mobile, $company_id, $exclude_user_id = null)
    {
        $mobile = trim((string) $mobile);
        if ($mobile === '') {
            return null;
        }

        $mobile = sprintf('%.0F', $mobile);
        if (!preg_match('/^[0-9]{10}$/', $mobile)) {
            return null;
        }

        $owners = $this->Sitefunction->fetchData(
            'users',
            [
                'mobile_number' => $mobile,
                'company_id' => $company_id,
                'deleted_at' => '0000-00-00 00:00:00',
            ],
            'user_id,email,employee_id'
        );

        foreach ($owners as $owner) {
            if ($exclude_user_id !== null && (int) $owner->user_id === (int) $exclude_user_id) {
                continue;
            }

            return $owner;
        }

        return null;
    }

    private function getBulkMobileConflictMessage($mobile, $owner)
    {
        $label = $this->formatBulkUserIdentifier($owner);

        return 'Mobile number ' . $mobile . ' is already assigned to user ' . $label . '.';
    }

    private function resolveBulkMobileForSave($mobile, $company_id, $exclude_user_id = null)
    {
        $mobile = trim((string) $mobile);
        if ($mobile === '') {
            return ['mobile' => null, 'warning' => null];
        }

        $mobile = sprintf('%.0F', $mobile);
        if (!preg_match('/^[0-9]{10}$/', $mobile)) {
            return ['mobile' => null, 'warning' => null];
        }

        $owner = $this->findUserOwningMobileNumber($mobile, $company_id, $exclude_user_id);
        if ($owner) {
            return [
                'mobile' => null,
                'warning' => $this->getBulkMobileConflictMessage($mobile, $owner),
            ];
        }

        return ['mobile' => $mobile, 'warning' => null];
    }

    private function isEmployeeSalaryEnabledForCompany($company_id = null)
    {
        $company_id = $company_id ?? $this->company_id;
        $status = $this->SitefunctionIot->get_data_by_id(
            'companies',
            'company_id',
            $company_id,
            'employee_salary_status',
            array(),
            '',
            '',
            '',
            'row'
        )->employee_salary_status ?? 0;

        return (int) $status === 1;
    }

    private function canApplyEmployeeSalaryInBulk()
    {
        return $this->isEmployeeSalaryEnabledForCompany()
            && in_array((int) $this->user_role, [2, 7], true);
    }

    private function canDownloadEmployeeSalarySample($company_id = null, $employeeSalaryStatus = null)
    {
        if ($employeeSalaryStatus === null) {
            $employeeSalaryStatus = $this->SitefunctionIot->get_data_by_id(
                'companies',
                'company_id',
                $company_id ?? $this->company_id,
                'employee_salary_status',
                array(),
                '',
                '',
                '',
                'row'
            )->employee_salary_status ?? 0;
        }

        if ((int) $employeeSalaryStatus !== 1) {
            return false;
        }

        return in_array((int) $this->user_role, [2, 7], true);
    }

    private function getBulkInsertCsvHeaders($withSalary)
    {
        $headers = [
            'firstname',
            'lastname',
            'email',
            'department',
            'employee_id',
            'user_type',
            'password',
            'mobile_number',
            'land_line_no1',
            'plant_id',
            'area_id',
            'line_id',
            'resource_id',
            'user_designation',
            'role_type',
            'date_of_joining(dd/mm/yyyy)',
        ];

        if ($withSalary) {
            $headers[] = 'employee_salary';
        }

        //@kiran@04082026#mobileOtpLogin - country_code is always the last CSV column
        $headers[] = 'country_code';

        return $headers;
    }

    private function getBulkMappingCsvHeaders($withSalary)
    {
        $headers = [
            'email',
            'employee_id',
            'firstname',
            'lastname',
            'user_type',
            'site_id',
            'plant_id',
            'area_id',
            'line_id',
            'mobile_number',
            'landline_number',
            'user_designation',
            'department',
            'role_type',
        ];

        if ($withSalary) {
            $headers[] = 'employee_salary';
        }

        $headers[] = 'date_of_joining(dd/mm/yyyy)';
        $headers[] = 'mapped_modules';
        $headers[] = 'mapped_resources';

        return $headers;
    }

    private function validateBulkInsertCsvHeaders($headers)
    {
        if ($headers === $this->getBulkInsertCsvHeaders(true)) {
            return ['valid' => true, 'has_salary' => true];
        }

        if ($headers === $this->getBulkInsertCsvHeaders(false)) {
            return ['valid' => true, 'has_salary' => false];
        }

        return ['valid' => false, 'has_salary' => false];
    }

    private function mapCsvRowByHeaders($headers, $data)
    {
        $data = array_pad($data, count($headers), '');
        $row = array_combine($headers, $data);

        return is_array($row) ? $row : [];
    }

    private function parseBulkUserDateOfJoining($raw)
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return null;
        }

        $formats = ['d/m/Y', 'd-m-Y', 'd.m.Y'];
        foreach ($formats as $format) {
            $date = DateTime::createFromFormat($format, $raw);
            if ($date instanceof DateTime) {
                $errors = DateTime::getLastErrors();
                if (empty($errors['warning_count']) && empty($errors['error_count'])) {
                    return $date->format('Y-m-d H:i:s');
                }
            }
        }

        return null;
    }

    private function validateResourceIdsForCompany(array $resourceIds, $company_id)
    {
        $validResourceIds = [];

        foreach ($resourceIds as $resourceId) {
            $resourceId = trim((string) $resourceId);
            if ($resourceId === '') {
                continue;
            }

            $resource = $this->Sitefunction->fetchData(
                'locations',
                [
                    'location_id' => $resourceId,
                    'company_id' => $company_id,
                    'deleted_at' => '0000-00-00 00:00:00',
                ]
            )[0] ?? null;

            if ($resource) {
                $validResourceIds[] = (string) $resourceId;
            }
        }

        return array_values(array_unique($validResourceIds));
    }

    //@Nilesh@15102026## - A usable email needs a domain dot and a real ending
    private function isCompleteUserEmail($email)
    {
        if (!is_string($email) || $email === '') {
            return false;
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }
        return preg_match('/\.[A-Za-z]{2,}$/', $email) === 1;
    }

    //@Nilesh@15102026## - A landline value, when present, is 8 to 12 digits
    private function isDigitsOnlyLandline($landline)
    {
        return is_string($landline) && preg_match('/^[0-9]{8,12}$/', $landline) === 1;
    }

    //@Nilesh@15102026## - Joining date is optional; a value must be DD/MM/YYYY on or before today
    private function isAllowedJoiningDate($value)
    {
        $date = $this->parseJoiningDate($value);
        if ($value === '' || $value === null) {
            return true;
        }
        if (!$date) {
            return false;
        }
        $today = new DateTime('today');
        return $date <= $today;
    }

    //@Nilesh@15102026## - Convert a DD/MM/YYYY joining date to the stored Y-m-d value
    private function joiningDateForSave($value)
    {
        $date = $this->parseJoiningDate($value);
        if (!$date) {
            return null;
        }
        return $date->format('Y-m-d');
    }

    //@Nilesh@15102026## - Read a joining date only when it is exactly DD/MM/YYYY
    private function parseJoiningDate($value)
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }
        $value = trim($value);
        $date = DateTime::createFromFormat('!d/m/Y', $value);
        $errors = DateTime::getLastErrors();
        $hasDateError = is_array($errors) && (!empty($errors['warning_count']) || !empty($errors['error_count']));
        if (!$date || $hasDateError || $date->format('d/m/Y') !== $value) {
            return null;
        }
        return $date;
    }

}
