<?php

//use PHPMailer\PHPMailer\PHPMailer;//@kiran@12072024#phpmailerRemove


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
    created by Maulik 12March2024
    Use: Created for Module subscription history
*/
class ModuleSubscriptionController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('ImageUpload');
        $this->load->helper('directory');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
    }

    // get module subscriptions page
    public function getSubscriptionPage($module_id)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        $this->data['module_id'] = $module_id;
        $this->data['company_id'] = $this->company_id;

        $arg = array("module_id" => $module_id);
        $module_subscription_list = $this->getModuleSubscriptionList($arg);
        $this->data['highestId'] = $module_subscription_list['highestId'];
        $this->data['active_module'] = 'module_controls';
        // echo '<pre>';print_r($this->data); echo '</pre>';exit;
        $this->load->view('module/module_new/module_subscription', $this->data);
    }

    // module_subscriptions table data insert
    public function moduleSubscriptionStore()
    {
        $setDate = $this->input->post("setDate");
        $expiryDate = $this->input->post("expiry_date");
        $module_id = $this->input->post('module_id');
        $poReceivedDate = $this->input->post('po_received_date');
        $poNumber = $this->input->post('po_number');
        $poAmount = $this->input->post('po_amount');
        $subscription_id = $this->input->post('subscription_id');

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if ($module_id) {
            $update_module_data = array(
                "expiry_date" => date('Y-m-d', strtotime($expiryDate)),
                "updated_at" => CURRENT_DATETIME
            );
            $this->Sitefunction->updateData("modules", "module_id", $module_id, $update_module_data);
        }

        // updating data in module_subscriptions table using subscriptions_id as id
        $insert_module_subs_data = array(
            "module_id" => $module_id,
            "subscription_date" => date('Y-m-d', strtotime($setDate)),
            "expiry_date" =>  date('Y-m-d', strtotime($expiryDate)),
            "po_received_date" =>  date('Y-m-d', strtotime($poReceivedDate)),
            "po_number" => $poNumber,
            "po_amount" => $poAmount,
            "created_at" => CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        );

        if (isset($_FILES['po_upload']) && $_FILES['po_upload']) {
            $date = date('Y-m-d', strtotime(CURRENT_DATETIME));
            $year = date('Y', strtotime($date));
            $month = date('m', strtotime($date));
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/payment-documents/';
            $argFile = (object)array("fileName" => 'po_upload', "upload_path" => $upload_path, "is_date" => 1);
            $payment_temp_file = $this->ImageUpload->imageUploadNew($argFile);
            if ($payment_temp_file) {
                $insert_module_subs_data['po_upload'] = 'uploads/' . $this->company_id .
                    '/payment-documents/' . $year . '/' . $month . '/' . $payment_temp_file ?? '';
            }
        } else {
            $insert_module_subs_data['po_upload'] = null;
        }
        $this->Sitefunction->insertData("module_subscriptions", $insert_module_subs_data);
        $this->session->set_flashdata('success', 'Subscription Added');
        redirect('admin/module/module-subscription/' . $module_id);
    }

    // get list of subscriptions history
    public function getModuleSubscriptionsData()
    {
        $draw = $_POST['draw'];
        $start = $_POST['start'];
        $rowperpage = $_POST['length']; // Rows display per page
        $columnIndex = $_POST['order'][0]['column']; // Column index
        $columnName = $_POST['columns'][$columnIndex]['data']; // Column name
        $searchValue = $_POST['search']['value']; // Search value
        $module_id = $_POST['module_id'];
        // Get total records
        $arg_total = [
            "module_id" => $module_id,
            "is_total" => 1,
        ];
        $totalRecords = $this->getModuleSubscriptionList($arg_total);

        $arg = [
            "module_id" => $module_id,
            "is_limit" => 1,
            "searchValue" => $searchValue,
            "rowperpage" => $rowperpage,
            "start" => $start,
        ];
        $subscriptionsList = $this->getModuleSubscriptionList($arg);

        // Get filtered data
        $arg["is_limit"] = 0;
        $arg["is_total"] = 1;
        $totalRecordsWithFilter = $this->getModuleSubscriptionList($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "data" => $subscriptionsList['subscriptions'],
        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function getModuleSubscriptionList($arg)
    {
        $this->db->select('*');
        $this->db->from("module_subscriptions");
        if ($arg['module_id']) {
            $this->db->where("module_id", $arg['module_id']);
        }
        if ($arg['is_limit']) {
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if ($arg['searchValue']) {
            $this->db->having("(id LIKE '%" . $arg['searchValue'] . "%' OR module_id LIKE '%" . $arg['searchValue'] . "%' OR subscription_date LIKE '%" . $arg['searchValue'] . "%' OR expiry_date LIKE '%" . $arg['searchValue'] . "%' OR po_received_date LIKE '%" . $arg['searchValue'] . "%' OR po_amount LIKE '%" . $arg['searchValue'] . "%' OR po_number LIKE '%" . $arg['searchValue'] . "%')");
        }
        $this->db->order_by('id', 'DESC');
        $res = $this->db->get();

        $result = $res->result();
        if ($arg['is_total']) {
            return count($result);
        }

        // Get the highest ID
        $this->db->select_max('id');
        $this->db->from("module_subscriptions");
        if ($arg['module_id']) {
            $this->db->where("module_id", $arg['module_id']);
        }
        $query = $this->db->get();
        $row = $query->row();
        $highestId = $row->id;

        return array('subscriptions' => $result, 'highestId' => $highestId);
        // return $result;
    }

    // renew subscription mail notification sending function
    public function subscriptionRenewMailNotification($subscriptionId)
    {
        $subscriptionData = $this->Sitefunction->getIdWiseData("module_subscriptions", "id", $subscriptionId);
        $moduleData = $this->Sitefunction->getIdWiseData("modules", "module_id", $subscriptionData->module_id);

        if ($subscriptionData && $moduleData) {
            $module_name = $this->getNameById($subscriptionData->module_id, 'modules');
            $company_name = $this->getNameById($moduleData->company_id, 'companies');

            $email = "info@designx.in";
            $subject = $company_name . ' has requested to re-new subscription for ' . $module_name;

            $email_content = array(
                'company_name' => $company_name,
                'module_name' => $module_name,
            );

            //@kiran@12072024#phpmailerRemove
            //$res = $this->sendEmailV($email, $subject, $email_content);//commented kiran
            $email_message = $this->load->view('emailtemplate/module_subscription_notification', $email_content, true);
            $argmail = (object)array(
                "email" => $email,
                "subject" => $subject,
                "message" => $email_message
            );
            $res = $this->EmailModel->sendMailNew($argmail);
            //end@kiran

            if ($res) {
                $this->session->set_flashdata('success', 'Mail send successfully');
                $arg_lg = array("company_id" => $moduleData->company_id, "module_id" => $subscriptionData->module_id, "email_id" => $email, "type" => "module_renew_subscription", "success_flag" => 1);
                $this->EmailModel->storeEmailLog($arg_lg);
            } else {
                $this->session->set_flashdata('error', 'Something went wrong');
            }
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function getNameById($id, $table_name)
    {
        if ($table_name == 'modules') {
            $query = $this->db->get_where($table_name, array('module_id' => $id));
            $result = $query->row();
            return ($result) ? $result->module_name : NULL; // Assuming 'module_name' is the column you want to retrieve

        } else if ($table_name == 'companies') {
            $query = $this->db->get_where($table_name, array('company_id' => $id));
            $result = $query->row();
            return ($result) ? $result->company_name : NULL; // Assuming 'company_name' is the column you want to retrieve
        }
    }

    public function sendEmailV($email, $email_subject, $data, $cc_users = null, $attach = null)
    {

        /*
        $domain_name = parse_url(base_url(), PHP_URL_HOST);
        // if($domain_name == 'dev.dfos.co'){
        // 	return true;
        // }

        // Load the email template view
        $email_message = $this->load->view('emailtemplate/module_subscription_notification', $data, true);
        //create instnnce
        $mail = new PHPMailer();

        $mail->isSMTP();

        //set smtp configuration
        $mail->Host       = $this->config->item('smtp_host');
        $mail->SMTPAuth   = true;
        $mail->Username   = $this->config->item('smtp_user');
        $mail->Password   = $this->config->item('smtp_pass');
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        //Recipients
        $emailfrom = $this->config->item('emailfrom');
        $fromname = $this->config->item('fromname');
        $mail->setFrom($emailfrom, $fromname);
        // $mail->addAddress('vipin.mangla@designx.in');
        $email = explode(',', $email);
        foreach ($email as $value) {
            //add cc email
            $mail->addAddress($value);
        }
        // $mail->addAddress($email);
        $cc_users = explode(',', $cc_users);
        foreach ($cc_users as $value) {
            //add cc email
            $mail->addCC($value);
        }
        //echo $attach; die;
        if ($attach) {
            $mail->addAttachment($attach, 'new.jpg');
        }
        //set email content to html
        $mail->isHTML(true);
        $mail->Subject = $email_subject;
        $mail->Body    = $email_message;
        // $mail->addEmbeddedImage('https://devn.dfos.co/app/uploads/profile_pic/169572716036.png', 'logo');
        if ($mail->send()) {
            return true;
        } else {
            return false;
            //echo $mail->ErrorInfo;
        }
        */
    }

    // @maulik@10April2024-#module subscription renew form
    public function renewSubscriptionPage($subscriptionId)
    {
        $subscriptionData = $this->Sitefunction->fetchData("module_subscriptions", array("id" => $subscriptionId))[0] ?? '';
        $moduleData = $this->Sitefunction->fetchData("modules", array("module_id" => $subscriptionData->module_id))[0] ?? '';

        $this->data['subscription_id'] = $subscriptionId;
        $this->data['module_data'] = $moduleData;
        $this->data['active_module'] = 'module_controls';
        $this->data['module_id'] = $subscriptionData->module_id;

        // echo '<pre>';print_r($this->data); echo '</pre>';exit;
        $this->load->view('module/module_new/module_subscription_renew', $this->data);
    }
}
