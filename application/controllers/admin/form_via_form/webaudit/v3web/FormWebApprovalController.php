<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class FormWebApprovalController extends CI_Controller{
    
    // @kiran@06032024#sequenceapproval - Created for audit approval process in web v3

    public function __construct(){
        parent::__construct();
        $this->load->model('AuditDashModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']) && !$is_open_url) {
            redirect("login", 'refresh');die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }
    
    public function approvalList(){
        $activebtn = $this->input->get('activebtn');
        $this->load->view('form_via_form/webaudit/approval/audit_approval_list',["activebtn"=>$activebtn]);
    }
    
    public function approvalListAjax(){
        
        $start = $this->input->post('start_new');
        $length = $this->input->post('length');
        $search = $this->input->post('search');
        $activebtn = $this->input->post('activebtn');
        $offset = $start ? $start : 0;
        
        $url = site_url() . "api/v3/formviaform/task-to-me/audits-approval?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&filter_status=".$activebtn."&offset=".$offset;
        $approvals = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        
        $response = array(
            "draw" => $_POST['draw'],
            "data" => array()
        );
        
        if (!empty($approvals) && is_array($approvals)) {
            foreach ($approvals as $row) {
                $row->activebtn = $activebtn;
                $row->audit_date = date("d/m/Y h:i A",strtotime($row->audit_date));
                $encodedata = $row;
                $row->adata = base64_encode(json_encode($encodedata,true));
                $response['data'][] = $row;
            }
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function approvalStore(){
                
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $approver_remark = $this->input->post("approver_remark");
        $approve_status = $this->input->post("approve_status");

        if (!$this->user_id || !$fvf_main_audit_id || !$approve_status) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("user_id" => $this->user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "approve_status" => $approve_status, "approver_remark" => $approver_remark);

        $url = site_url() . "api/v3/formviaform/approval-store";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $redirectURL = "admin/web/formviaform/tasktome/approval/audit-list";

        //@kiran@11022026#tableviewuisession
        $audit_approval_view_type = $this->session->userdata('audit_approval_view_type');
        if ($audit_approval_view_type && $audit_approval_view_type == 'table_view') {
            $redirectURL = "admin/web/formviaform/tasktome/approval/audit-list-table-view";
        }
        //end@kiran@11022026#tableviewuisession
        
        $this->session->set_flashdata('success', 'Submitted Successfully');
        redirect($redirectURL);
    }

    public function approvalDetail($fvf_main_audit_id){
        $adata = $this->input->get('adata');
        $data['screen'] = $this->input->get('screen')?$this->input->get('screen'):'approval';
        $data['approval_data'] = $adata ? json_decode(base64_decode($adata)) : "";
        if(!$adata){
            $data['approval_data'] = $this->getApprovalDataWeb($fvf_main_audit_id);
        }
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;

        //@kiran@12062025 - 387261 - Audit approval in TTM to be implemented at audit id level. Verify if user is approver for this audit
        $this->checkIsAuditAppprover($fvf_main_audit_id, $this->user_id);
        
        // @Maulik @27052025 show ttm secondary form dynamic buttons
        if($this->module_id){
            $data['approvals_dynamic_buttons'] = $this->Sitefunction->fetchData(
                "modules_url",
                "module_id = " . $this->module_id . " AND FIND_IN_SET(3, is_button_location) > 0 AND checksheet_id = " . $data['approval_data']->fvf_main_form_id,
                "",
                "created_at",
                "desc"
            );
        }
        //End@maul
        
        //@kiran@26052024 - Feature - All the steps of the activity above Audit Approval Screen 
        $linked_mainaudit_id = $data['approval_data']->linked_mainaudit_id ? $data['approval_data']->linked_mainaudit_id : $fvf_main_audit_id;
        $url = site_url() . "api/v4/formviaform/audit-detail-forms-new/".$linked_mainaudit_id."?user_id=" . $this->user_id ."&module_id=".$this->module_id."&screen_name=question_list";

        //@kiran@21012026 - Improvement: Audit Approval Detail Screen - If the approval is for a secondary form, only display the main form and the current secondary form's submission data.
        if($data['approval_data']->linked_mainaudit_id){
            $url .= "&secondary_form_id=".$data['approval_data']->fvf_main_form_id;
        }
        //end@kiran

        $mainFormData = $this->Sitefunction->callAPIv5("GET", $url, "", $this->Authorization);
        $data['main_form'] = $mainFormData;
        if(!isset($data['dynamic_labels'])){
            $data['dynamic_labels'] = $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id);
        }
        //End@kiran
        
        $data['module_id'] = isset($this->module_id) ? $this->module_id : ''; 

        $this->load->view('form_via_form/webaudit/approval/audit_approval_detail',$data);
    }

    //@kiran@12062025 - 387261 - Audit approval in TTM to be implemented at audit id level.
    private function checkIsAuditAppprover($fvf_main_audit_id,$user_id){
        $this->db->select("a.fvf_main_audit_id");
        $this->db->from("form_via_form_main_audits a");
        $this->db->join("form_via_form_main_forms f","a.fvf_main_form_id = f.fvf_main_form_id");
        $this->db->where("a.fvf_main_audit_id", $fvf_main_audit_id);
        $this->db->where("
        (
            (
                a.audit_approvers IS NOT NULL AND a.audit_approvers != '' AND FIND_IN_SET({$user_id}, a.audit_approvers)
            )
            OR
            ( 
                (a.audit_approvers IS NULL OR a.audit_approvers = '') 
                AND 
                ( 
                    (a.area_id > 0 AND a.area_id IN (SELECT area_id FROM user_areas WHERE user_id = {$user_id}) )
                    OR FIND_IN_SET({$user_id}, f.approver_users)
                    OR FIND_IN_SET({$user_id}, (
                        SELECT approver_id 
                        FROM form_via_form_main_approvers 
                        WHERE form_id = a.fvf_main_form_id AND deleted_at = '0000-00-00 00:00:00' AND approver_id NOT IN (
                        SELECT approver_id 
                        FROM form_via_form_main_audit_approvers 
                        WHERE audit_id = a.fvf_main_audit_id
                        )
                        ORDER BY seq_no ASC LIMIT 1
                    ) )
                )
            )
        )
        ");
        $is_approver = $this->db->get()->row();
        if(!$is_approver){
            redirect('admin/web/formviaform/tasktome/approval/audit-list');
        }
    }
    //end@kiran@12062025

    function getApprovalDataWeb($fvf_main_audit_id){
        $this->db->select("a.*,a.created_at as audit_date,f.fvf_main_form_name,CONCAT(ur.firstname,' ',ur.lastname) as audited_by");
        $this->db->from("form_via_form_main_audits a");
        $this->db->join("form_via_form_main_forms f","a.fvf_main_form_id = f.fvf_main_form_id");
        $this->db->join("users ur","a.user_id = ur.user_id","left");
        $this->db->where("a.fvf_main_audit_id",$fvf_main_audit_id);
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row();
        }
    }

    // public function fetchDataNew($table, $where, $select = "*", $order_by = "", $order_direction = "asc") {
    //     $this->db->select($select);
    //     $this->db->from($table);
    //     if (is_array($where)) {
    //         foreach ($where as $key => $value) {
    //             $this->db->where($key, $value);
    //         }
    //     } else {
    //         $this->db->where($where, NULL, FALSE); // Set third parameter to FALSE for raw SQL
    //     }
    //     if ($order_by) {
    //         $this->db->order_by($order_by, $order_direction);
    //     }
    //     $query = $this->db->get();
    //     return $query->result();
    // }

    public function bulkApprovalStore(){
                
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $approver_remark = $this->input->post("approver_remark");
        $approve_status = $this->input->post("approve_status");

        if (!$this->user_id || !$fvf_main_audit_id || !$approve_status) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("user_id" => $this->user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "approve_status" => $approve_status, "approver_remark" => $approver_remark);

        $url = site_url() . "api/v3/formviaform/approval-store";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $this->session->set_flashdata('success', 'Submitted Successfully');
        redirect('admin/web/formviaform/tasktome/approval/audit-list-table-view');
    }
}
?>