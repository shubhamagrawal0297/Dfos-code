<?php


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
    created by Maulik 12March2024
    Use: Created for Module subscription payment
*/
class ModuleSubscriptionPaymentController extends CI_Controller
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

    // @maulik@12April2024-#module subscription payment form
    // #vaptreport - IDOR on Getting Plan Details of Other User's Tenant - tenant ownership enforced below
    public function moduleSubscriptionPayment($subscriptionId)
    {
        $subscriptionData = $this->Sitefunction->fetchData("module_subscriptions", array("id" => $subscriptionId))[0] ?? '';
        $moduleData = $this->Sitefunction->fetchData("modules", array("module_id" => $subscriptionData->module_id ?? 0, "company_id" => $this->company_id))[0] ?? '';

        if (empty($subscriptionData) || empty($moduleData)) {
            show_404();
            return;
        }

        $this->data['subscription_id'] = $subscriptionId;
        $this->data['module_data'] = $moduleData;
        $this->data['active_module'] = 'module_controls';
        $this->data['module_id'] = $subscriptionData->module_id;
        // echo '<pre>';print_r($this->data); echo '</pre>';exit;
        $this->load->view('module/module_new/module_subscription_payment', $this->data);
    }

    // #vaptreport - IDOR on Getting Plan Details of Other User's Tenant - tenant ownership enforced below
    public function getModuleSubscriptionsPaymentData()
    {
        $draw = $_POST['draw'];
        $start = $_POST['start'];
        $rowperpage = $_POST['length']; // Rows display per page
        $columnIndex = $_POST['order'][0]['column']; // Column index
        $columnName = $_POST['columns'][$columnIndex]['data']; // Column name
        $searchValue = $_POST['search']['value']; // Search value
        $module_id = $_POST['module_id'];
        $subscription_id = $_POST['subscription_id'];

        // Reject if the requested module does not belong to the logged-in user's company/tenant
        $ownedModule = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id, "company_id" => $this->company_id))[0] ?? '';
        if (empty($ownedModule)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    "draw" => intval($draw),
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "data" => array(),
                )));
            return;
        }

        // If a subscription_id is supplied, make sure it belongs to this same module
        if (!empty($subscription_id)) {
            $ownedSubscription = $this->Sitefunction->fetchData("module_subscriptions", array("id" => $subscription_id, "module_id" => $module_id))[0] ?? '';
            if (empty($ownedSubscription)) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(array(
                        "draw" => intval($draw),
                        "iTotalRecords" => 0,
                        "iTotalDisplayRecords" => 0,
                        "data" => array(),
                    )));
                return;
            }
        }
        // Get total records
        $arg_total = [
            "module_id" => $module_id,
            "subscription_id" => $subscription_id,
            "is_total" => 1,
        ];
        $totalRecords = $this->getModulePaymentList($arg_total);
        
        $arg = [
            "module_id" => $module_id,
            "subscription_id" => $subscription_id,
            "is_limit" => 1,
            "searchValue" => $searchValue,
            "rowperpage" => $rowperpage,
            "start" => $start,
        ];
        // echo '<pre>';print_r($arg); echo '</pre>';exit;
        $paymentList = $this->getModulePaymentList($arg);
        
        // Get filtered data
        $arg["is_limit"] = 0;
        $arg["is_total"] = 1;
        $totalRecordsWithFilter = $this->getModulePaymentList($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "data" => $paymentList,
        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function getModulePaymentList($arg)
    {
        $this->db->select('*');
        $this->db->from("module_payments");
        if ($arg['module_id']) {
            $this->db->where("module_id", $arg['module_id']);
        }
        if ($arg['subscription_id']) {
            $this->db->where("module_subscription_id", $arg['subscription_id']);
        }
        if ($arg['is_limit']) {
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if ($arg['searchValue']) {
            $like = $this->db->escape('%' . (string) $arg['searchValue'] . '%');
            $this->db->having("(utr_number LIKE $like OR payment_amount LIKE $like OR payment_date LIKE $like)", null, false);
        }
        $this->db->order_by('id', 'DESC');
        $res = $this->db->get();

        $result = $res->result();
        if ($arg['is_total']) {
            return count($result);
        }
        return $result;
    }
    // #vaptreport - IDOR on Getting Plan Details of Other User's Tenant - tenant ownership enforced below
    public function moduleSubscriptionPaymentStore()
    {
        $module_subscription_id = $this->input->post('subscription_id');
        $module_id = $this->input->post('module_id');
        $utr_number = $this->input->post('utr_number');
        $payment_amount = $this->input->post('payment_amount');
        $payment_date = $this->input->post('payment_date');

        // Reject if the posted module does not belong to the logged-in user's company/tenant
        $ownedModule = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id, "company_id" => $this->company_id))[0] ?? '';
        if (empty($ownedModule)) {
            show_404();
            return;
        }
        // Reject if the posted subscription does not belong to that module
        if (!empty($module_subscription_id)) {
            $ownedSubscription = $this->Sitefunction->fetchData("module_subscriptions", array("id" => $module_subscription_id, "module_id" => $module_id))[0] ?? '';
            if (empty($ownedSubscription)) {
                show_404();
                return;
            }
        }

        if(!empty($utr_number) && !empty($payment_amount) && !empty($payment_date)){
            $insert_module_payment_data = array(
                "module_subscription_id" => $module_subscription_id ?? 0,
                "module_id" => $module_id ?? 0,
                "utr_number" => $utr_number ?? null,
                "payment_amount" => $payment_amount ?? 0,
                "payment_date" =>  date('Y-m-d', strtotime($payment_date)) ?? 0,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME
            );
            $this->Sitefunction->insertData("module_payments", $insert_module_payment_data);
            $this->session->set_flashdata('success', 'Payment has been added');
            // redirect('admin/module/module-subscription/' . $module_id);
            redirect($_SERVER['HTTP_REFERER']);
        }  
    }
}
