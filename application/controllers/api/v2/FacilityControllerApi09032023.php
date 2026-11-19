<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FacilityControllerApi extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FacilityModel');
    }

    public function list_get()
    {

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");

        if (!$module_id || !$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $facilities = $this->FacilityModel->getFacilitiesApi(array("module_id" => $module_id, "user_id" => $user_id));

        if (!$facilities) {
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Facilities listed.";
        $techfiles = $facilities;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function questionslist_get($facility_id)
    {

        $user_id = $this->input->get("user_id");

        if (!$facility_id || !$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $questions = $this->FacilityModel->getFacilityQuestionsApi(array("facility_id" => $facility_id));

        if (!$questions) {
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Question listed.";
        $techfiles = $questions;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function reservationStore_post()
    {

        $user_id = $this->input->post("user_id");
        $module_id = $this->input->post("module_id");
        $facility_id = $this->input->post("facility_id");
        $resource_id = $this->input->post("resource_id");
        $facility_type = $this->input->post("facility_type");
        $date_start = $this->input->post("date_start");
        $date_end = $this->input->post("date_end");
        $time_start = $this->input->post("time_start");
        $time_end = $this->input->post("time_end");
        $approved_by = $this->input->post("approved_by");
        $answer_json = $this->input->post("answer_json");
        $answer_json_array = json_decode($answer_json);

        if (!$module_id || !$user_id || !$facility_id || !$answer_json_array) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $facility_data = $this->Sitefunction->fetchData("facilities", array("id" => $facility_id), "is_approval_flow,approvers")[0] ?? "";

        $insert_audit = array(
            "user_id" => $user_id,
            "module_id" => $module_id,
            "facility_id" => $facility_id,
            "facility_type" => $facility_type ?? 1,
            "date_start" => $date_start,
            "date_end" => $date_end,
            "time_start" => $time_start,
            "time_end" => $time_end,
            "approved_by" => $approved_by ?? NULL,
            "resource_id" => $resource_id ?? NULL,
            "created_at" => CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        );

        if ($facility_data->is_approval_flow === 0):
            $insert_audit['approve_status'] = 1;
        endif;

        $reservation_id = $this->Sitefunction->insertData("facility_reservations", $insert_audit);

        if (!$reservation_id) {
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        foreach ($answer_json_array as $value_ans):
            $insert_ans = array(
                "reservation_id" => $reservation_id,
                "question_name" => $value_ans->name,
                "question_id" => $value_ans->id,
                "answer" => $value_ans->answer ?? NULL,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME
            );
            $this->Sitefunction->insertData("facility_reservation_answers", $insert_ans);
        endforeach;

        //Notification
        $approvers = $approved_by ? [$approved_by] : [];
        if (!$approved_by):
            $approvers = $facility_data->approvers ? explode(',', $facility_data->approvers) : [];
        endif;
        foreach ($approvers as $apr):
            $arg = (object) array("user_id" => $user_id, "name" => $decodedToken->firstname . " " . $decodedToken->lastname, "approved_by" => $apr, "module_id" => $module_id, "facility_id" => $facility_id, "reservation_data" => (object)$insert_audit);
            $this->FacilityModel->notificationToApprover($arg);
        endforeach;
        //End

        $status = "success";
        $message = "Reservation request has been submitted.";
        $techfiles = (object)array("reservation_id" => $reservation_id);
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function reservationList_get()
    {

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");

        if (!$module_id || !$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $reservation_by = $decodedToken->firstname . " " . $decodedToken->lastname;
        $reservations = $this->FacilityModel->getReservationsApi(array("user_id" => $user_id, "module_id" => $module_id, "reservation_by" => $reservation_by));

        if (!$reservations) {
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Reservations listed.";
        $techfiles = $reservations;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function calendarReservation_get()
    {

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        $date = $this->input->get("date");

        if (!$module_id || !$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $date = $date ?? date('Y-m-d');
        $reservations = $this->FacilityModel->getReservationsCalendarApi(array("module_id" => $module_id, "user_id" => $user_id, "date" => $date));

        if (!$reservations) {
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Reservations calendar listed.";
        $techfiles = $reservations;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function approvalList_get()
    {

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");

        if (!$module_id || !$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $approvals = $this->FacilityModel->getReservationsApprovalsApi(array("module_id" => $module_id, "user_id" => $user_id));

        if (!$approvals) {
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Approvals listed.";
        $techfiles = $approvals;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function approvalStore_post()
    {

        $user_id = $this->input->post("user_id");
        $id = $this->input->post("id");
        $approve_status = $this->input->post("approve_status");
        $approver_remark = $this->input->post("approver_remark");

        if (!$user_id || !$id || !$approve_status) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $apr_audit = array(
            "approve_status" => $approve_status,
            "approved_by" => $user_id,
            "approver_remark" => $approver_remark ?? NULL,
            "approved_at" => CURRENT_DATETIME
        );
        $is_updated = $this->Sitefunction->updateData("facility_reservations", "id", $id, $apr_audit);

        if (!$is_updated) {
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        //Notification
        $reservation_data = $this->Sitefunction->fetchData("facility_reservations", array("id" => $id))[0] ?? "";
        $approve_status_name = $approve_status == 1 ? 'Approved' : 'Rejected';
        $arg = (object) array("user_id" => $user_id, "name" => $decodedToken->firstname . " " . $decodedToken->lastname, "requested_by" => $reservation_data->user_id, "module_id" => $reservation_data->module_id, "facility_id" => $reservation_data->facility_id, "approve_status_name" => $approve_status_name, "reservation_data" => $reservation_data);
        $this->FacilityModel->notificationToRequestor($arg);
        //End

        $status = "success";
        $message = "Audit Approved.";
        $techfiles = (object)array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function checkalready_post()
    {
        $user_id = $this->input->post("user_id");
        $facility_id = $this->input->post("facility_id");
        $date_start = $this->input->post("date_start");
        $date_end = $this->input->post("date_end");
        $time_start = $this->input->post("time_start");
        $time_end = $this->input->post("time_end");
        $facility_type = $this->input->post("facility_type");
        $room_question_id = $this->input->post("room_question_id");
        $room_question_answer = $this->input->post("room_question_answer");

        if (!$user_id || !$facility_id || !$date_start || !$date_end || !$time_start || !$time_end) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $facility_data = $this->Sitefunction->fetchData("facilities", array("id" => $facility_id), "id,name,is_release_btn")[0] ?? "";
        $arg = array("facility_id" => $facility_id, "date_start" => $date_start, "date_end" => $date_end, "time_start" => $time_start, "time_end" => $time_end, "facility_type" => $facility_type, "room_question_id" => $room_question_id, "room_question_answer" => $room_question_answer, "is_release_btn" => $facility_data->is_release_btn);
        $is_already = $this->FacilityModel->checkalreadyReservedApi($arg);

        if ($is_already) {
            $status = "error";
            $message = "Booking already exits for given time frame. Are you sure to continue?.";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "No booking exits";
        $techfiles = (object)array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function reservationDetail_get($reservation_id)
    {

        $user_id = $this->input->get("user_id");

        if (!$reservation_id || !$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $reservation_detail = $this->FacilityModel->getReservationsDetailApi(array("user_id" => $user_id, "reservation_id" => $reservation_id));

        if (!$reservation_detail) {
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Detail listed.";
        $techfiles = $reservation_detail;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function lockedDates_get()
    {

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        $date = $this->input->get("date");

        if (!$module_id || !$user_id || !$date) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $approvals = $this->FacilityModel->getLockedDatesApi(array("module_id" => $module_id, "date" => date('Y-m', strtotime($date))));

        if (!$approvals) {
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Approvals listed.";
        $techfiles = $approvals;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function approvalReopen_post()
    {

        $user_id = $this->input->post("user_id");
        $id = $this->input->post("id");
        $approve_status = $this->input->post("approve_status");
        $facility_id = $this->input->post("facility_id");

        if (!$user_id || !$id || !$approve_status || !$facility_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $apr_audit = array(
            "approve_status" => 0
        );

        $facility_data = $this->Sitefunction->fetchData("facilities", array("id" => $facility_id), "is_approver_question")[0] ?? "";
        if (!$facility_data->is_approver_question):
            $apr_audit['approved_by'] = NULL;
        endif;

        $is_updated = $this->Sitefunction->updateData("facility_reservations", "id", $id, $apr_audit);

        if (!$is_updated) {
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Booking Re-opened.";
        $techfiles = (object)array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function reservationCancel_post()
    {

        $user_id = $this->input->post("user_id");
        $id = $this->input->post("id");

        if (!$user_id || !$id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $cancel_up = array(
            "deleted_at" => CURRENT_DATETIME
        );
        $is_updated = $this->Sitefunction->updateData("facility_reservations", "id", $id, $cancel_up);
        $is_updated = $this->Sitefunction->updateData("facility_reservation_answers", "reservation_id", $id, $cancel_up);

        if (!$is_updated) {
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Booking Canceled.";
        $techfiles = (object)array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
}
