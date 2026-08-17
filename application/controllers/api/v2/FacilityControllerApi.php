<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FacilityControllerApi extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        $this->load->model('FacilityModel');
    }

    public function list_get(){

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        $location_qrcode_id = trim($this->input->get("location_qrcode_id"));

        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $facilities = $this->FacilityModel->getFacilitiesApi(array("module_id"=>$module_id,"user_id"=>$user_id,"location_qrcode_id"=>$location_qrcode_id));

        if(!$facilities){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Facilities listed.";
        $techfiles = $facilities;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function questionslist_get($facility_id){

        $user_id = $this->input->get("user_id");

        if(!$facility_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $questions = $this->FacilityModel->getFacilityQuestionsApi(array("facility_id"=>$facility_id));
        
        if(!$questions){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Question listed.";
        $techfiles = $questions;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function reservationStore_post_31012024(){
        
        $user_id = $this->input->post("user_id");
        $module_id = $this->input->post("module_id");
        $facility_id = $this->input->post("facility_id");
        $resource_id = $this->input->post("resource_id");
        $facility_type = $this->input->post("facility_type");
        $date_start = $this->input->post("date_start");
        $date_end = $this->input->post("date_end");
        $weekdays = $this->input->post("weekdays");
        $time_start = $this->input->post("time_start");
        $time_end = $this->input->post("time_end");
        $approved_by = $this->input->post("approved_by");
        $answer_json = $this->input->post("answer_json");
        $answer_json_array = json_decode($answer_json);

        if(!$module_id || !$user_id || !$facility_id || !$answer_json_array){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $facility_data = $this->Sitefunction->fetchData("facilities",array("id"=>$facility_id),"is_approval_flow,approvers,coordinators")[0] ?? "";

        $insert_audit = array(
            "user_id"=>$user_id,
            "module_id"=>$module_id,
            "facility_id"=>$facility_id,
            "facility_type"=>$facility_type ?? 1,
            "date_start"=>$date_start,
            "date_end"=>$date_end,
            "weekdays"=>$weekdays,
            "time_start"=>$time_start,
            "time_end"=>$time_end,
            "approved_by"=>$approved_by ?? NULL,
            "resource_id"=>$resource_id ?? NULL,
            "created_at"=>CURRENT_DATETIME,
            "updated_at"=>CURRENT_DATETIME
        );
        // add approve_status #vipin@18Dec2023
        $approve_status = 0;
        //@kiran added for skip approval flow
        if($facility_data->is_approval_flow != 1):
            $approve_status = 1;
            $insert_audit['approve_status'] = 1;
        endif;
        
        $reservation_id = $this->Sitefunction->insertData("facility_reservations",$insert_audit);

        if(!$reservation_id){
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $coordinator_ids = !empty($facility_data->coordinators) ? explode(",",$facility_data->coordinators) : array();
        $approvers_ids = !empty($facility_data->approvers) ? explode(",",$facility_data->approvers) : array();

        foreach($answer_json_array as $value_ans):

            //get option table data from answer @kiran
            $option_data = $this->Sitefunction->fetchData("facility_question_options",array("name"=>$value_ans->answer,"question_id"=>$value_ans->id,"deleted_at"=>null))[0] ?? "";
            //Store Coordinator id in reservation table
            $update_audit = array();
            if($option_data->coordinator_id > 0 ):
                if(!empty($coordinator_ids) && in_array($option_data->coordinator_id,$coordinator_ids)){
                    $update_audit['coordinator_id']=$option_data->coordinator_id;
                    $update_audit['coordinator_status']= $approve_status; //Pending
                    $coordinator_id = $option_data->coordinator_id;
                }else{
                    $update_audit['coordinator_id'] = $coordinator_ids[0] ?? 0;
                    $update_audit['coordinator_status']= $approve_status; //Pending
                    $coordinator_id = $coordinator_ids[0] ?? 0;
                }
            endif;
            //added by #vipin@20Apr2023
            if($option_data->approver_id > 0):
                if(!empty($approvers_ids) && in_array($option_data->approver_id,$approvers_ids)){
                    $update_audit['approved_by']=$option_data->approver_id;
                    $update_audit['approve_status']= $approve_status; //Pending
                    $approved_by = $option_data->approver_id;
                }else{
                    $update_audit['approved_by']=$approvers_ids[0] ?? 0;
                    $update_audit['approve_status']= $approve_status; //Pending
                    $approved_by = $approvers_ids[0] ?? 0;
                }
               
            endif;
            //end 
            if(!empty($update_audit)){
                $this->Sitefunction->updateData("facility_reservations","id",$reservation_id,$update_audit);
            }
            $insert_ans = array(
                "reservation_id"=>$reservation_id,
                "question_name"=>$value_ans->name,
                "question_id"=>$value_ans->id,
                "answer"=>$value_ans->answer ?? NULL,
                "option_id"=>$option_data->id ?? 0,
                "created_at"=>CURRENT_DATETIME,
                "updated_at"=>CURRENT_DATETIME
            );
            if($value_ans->option_id)://@kiran@100124-User answer type
                $insert_ans['option_id'] = $value_ans->option_id;
            endif;
            $this->Sitefunction->insertData("facility_reservation_answers",$insert_ans);
        endforeach;
        $reservation_data = $this->Sitefunction->fetchData("facility_reservations",array("id"=>$reservation_id))[0] ?? "";
        $this->FacilityModel->mailToApproverOrCoordinator($reservation_data);
         // $arg1 = (object) array("reservation_data"=>$reservation_data);


        $is_approver_send = 0;
        // send mail for coordinator #vipin@20Apr2023
        /*if(!empty($coordinator_id)){
            $co_arg = (object) array("user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"coordinator_id"=>$coordinator_id,"approver_id"=>$approved_by,"module_id"=>$module_id,"facility_id"=>$facility_id,"reservation_data"=>(object)$insert_audit,"answer_json_array" => (object)$answer_json_array);
            $this->FacilityModel->mailToCoordinator($co_arg);
        }
        else if(!empty($approved_by)) // else send mail to approver #vipin@26Apr2023
        {
            $is_approver_send = 1; 
            
            
            $this->FacilityModel->mailToApprover($arg1);
        }*/

        //end of send mail #vipin@20Apr2023

        //Notification
        $approvers = $approved_by ? [$approved_by] : [];
        if(!$approved_by):
            $approvers = $facility_data->approvers ? explode(',',$facility_data->approvers) : [];
        endif;
        foreach($approvers as $apr):
            $arg = (object) array("user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"approved_by"=>$apr,"module_id"=>$module_id,"facility_id"=>$facility_id,"reservation_data"=>(object)$insert_audit);
            $this->FacilityModel->notificationToApprover($arg);
            if(empty($is_approver_send)){
                $is_approver_send = 1;
                $arg1->approved_by = $apr;
                // $this->FacilityModel->mailToApprover($arg1);
            }
        endforeach;
        //End

        $status = "success";
        $message = "Reservation request has been submitted.";
        $techfiles = (object)array("reservation_id"=>$reservation_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    /*
    - @kiran@31012024 - Booking reservation store api
    - Created by @kiran
    */
    public function reservationStore_post(){

        try {
            $user_id = $this->input->post("user_id");
            $module_id = $this->input->post("module_id");
            $facility_id = $this->input->post("facility_id");
            $resource_id = $this->input->post("resource_id");
            $facility_type = $this->input->post("facility_type");
            $date_start = $this->input->post("date_start");
            $date_end = $this->input->post("date_end");
            $weekdays = $this->input->post("weekdays");
            $time_start = $this->input->post("time_start");
            $time_end = $this->input->post("time_end");
            $approved_by = $this->input->post("approved_by");
            $answer_json = $this->input->post("answer_json");
            $answer_json_array = json_decode($answer_json);

            if(!$module_id || !$user_id || !$facility_id || !$answer_json_array){
                $status = 'incomplete';
                $message = 'Please complete all fields.';
                $techfiles = array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
            
            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 403);
            }

            $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
            
            if (!$decodedToken) {
                $status = "invalid";
                $message = SESSION_EXPIRE_MSG;
                $techfiles = array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 403);
            }

            $facility_data = $this->Sitefunction->fetchData("facilities",array("id"=>$facility_id),"is_approval_flow,approvers,coordinators")[0] ?? "";
            if(!$facility_data){
                $status = "error";
                $message = "No record found";
                $techfiles = array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 404);
            }

            $coordinator_ids = !empty($facility_data->coordinators) ? array_filter(explode(",",$facility_data->coordinators)) : array();
            $approvers_ids = !empty($facility_data->approvers) ? array_filter(explode(",",$facility_data->approvers)) : array();

            $approve_status = 0;
            $coordinator_status = 0;
            $approved_by = $approved_by ? $approved_by : 0;
            $approved_at = NULL;
            if($facility_data->is_approval_flow != 1)://Auto approved
                $approve_status = 1;
                $coordinator_status = 1;
                $approved_at = CURRENT_DATETIME;
                $approved_by = !empty($approvers_ids) ? $approvers_ids[0] : 0;
            endif;
            if(empty($coordinator_ids)):
                $coordinator_status = 1;//Auto approved
            endif;

            $insert_audit = array(
                "user_id"=>$user_id,
                "module_id"=>$module_id,
                "facility_id"=>$facility_id,
                "facility_type"=>$facility_type ?? 1,
                "date_start"=>$date_start,
                "date_end"=>$date_end,
                "weekdays"=>$weekdays,
                "time_start"=>$time_start,
                "time_end"=>$time_end,
                "approved_by"=>$approved_by ?? 0,
                "resource_id"=>$resource_id ?? NULL,
                "coordinator_status"=>$coordinator_status,
                "approve_status"=>$approve_status,
                "approved_at"=>$approved_at,
                "created_at"=>CURRENT_DATETIME,
                "updated_at"=>CURRENT_DATETIME
            );
            $reservation_id = $this->Sitefunction->insertData("facility_reservations",$insert_audit);

            $update_reservation = [];

            foreach($answer_json_array as $value_ans):

                $option_data = $this->Sitefunction->fetchData("facility_question_options",array("name"=>$value_ans->answer,"question_id"=>$value_ans->id,"deleted_at"=>null))[0] ?? "";

                //Approval flow enabled
                if($facility_data->is_approval_flow == 1):
                    //Question option level coordinator
                    if($option_data->coordinator_id > 0 && in_array($option_data->coordinator_id,$coordinator_ids)):
                        $update_reservation['coordinator_id'] = $option_data->coordinator_id;
                        $update_reservation['coordinator_status'] = $insert_audit['coordinator_status'];
                    endif;
                    //Question option level approver
                    //if(!$insert_audit['approved_by'] && $option_data->approver_id > 0 && in_array($option_data->approver_id,$approvers_ids)):
                    if(!$insert_audit['approved_by'] && !empty($option_data->approver_id))://@kiran@27032024
                        $update_reservation['approved_by'] = $option_data->approver_id;
                        $update_reservation['approve_status'] = $insert_audit['approve_status'];
                    endif;
                endif;

                $insert_ans = array(
                    "reservation_id"=>$reservation_id,
                    "question_name"=>$value_ans->name,
                    "question_id"=>$value_ans->id,
                    "answer"=>$value_ans->answer ?? NULL,
                    "option_id"=>$option_data->id ?? 0,
                    "created_at"=>CURRENT_DATETIME,
                    "updated_at"=>CURRENT_DATETIME
                );
                //@kiran@100124-User answer type
                if($value_ans->option_id):
                    $insert_ans['option_id'] = $value_ans->option_id;
                endif;
                $this->Sitefunction->insertData("facility_reservation_answers",$insert_ans);

            endforeach;

            //Update reservation for question level approver & coordinator
            if(!empty($update_reservation)):
                $this->Sitefunction->updateData("facility_reservations","id",$reservation_id,$update_reservation);
            endif;

            //Send mail to approver and cooridnator old code @nilesh@10112023
            $reservation_data = $this->Sitefunction->fetchData("facility_reservations",array("id"=>$reservation_id))[0] ?? "";
            $reservation_data->approvers_ids = $approvers_ids; //@kiran@21032024#bookingmailissue - Mail issue on bm module
            $reservation_data->coordinator_ids = $coordinator_ids;//@kiran@21032024#bookingmailissue - Mail issue on bm module
            $this->FacilityModel->mailToApproverOrCoordinator($reservation_data);
            

            //Send Notification to approvers - old code
            if($reservation_data['approve_status'] == 0)://Pending approval
                $approvers = $reservation_data->approved_by ? [$reservation_data->approved_by] : $approvers_ids;
                foreach($approvers as $apr):
                    $arg = (object) array("user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"approved_by"=>$apr,"module_id"=>$module_id,"facility_id"=>$facility_id,"reservation_data"=>$reservation_data);
                    $this->FacilityModel->notificationToApprover($arg);
                endforeach;
            endif;

            $status = "success";
            $message = "Reservation request has been submitted.";
            $techfiles = (object)array("reservation_id"=>$reservation_id);
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    public function reservationList_get(){

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        
        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $reservation_by = $decodedToken->firstname." ".$decodedToken->lastname;
        $reservations = $this->FacilityModel->getReservationsApi(array("user_id"=>$user_id,"module_id"=>$module_id,"reservation_by"=>$reservation_by));
        
        if(!$reservations){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Reservations listed.";
        $techfiles = $reservations;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function calendarReservation_get(){

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        $date = $this->input->get("date");

        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $date = $date ?? date('Y-m-d');
        $reservations = $this->FacilityModel->getReservationsCalendarApi(array("module_id"=>$module_id,"user_id"=>$user_id,"date"=>$date));

        if(!$reservations){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Reservations calendar listed.";
        $techfiles = $reservations;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function approvalList_get(){

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");

        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $approvals = $this->FacilityModel->getReservationsApprovalsApi(array("module_id"=>$module_id,"user_id"=>$user_id));

        if(!$approvals){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Approvals listed.";
        $techfiles = $approvals;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function approvalStore_post(){
        
        $user_id = $this->input->post("user_id");
        $id = $this->input->post("id");
        $approve_status = $this->input->post("approve_status");
        $approver_remark = $this->input->post("approver_remark");

        if(!$user_id || !$id || !$approve_status){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        /*
        Check in reservation table if booking have coordinator flow then first update coordinator status based on below condition then enable approval for approver.
        Coordinator Status : 0 - Pending , 1 - Approved , 2 - Rejected
        */
        $is_coordinator = 0;
        $reservation_data = $this->Sitefunction->fetchData("facility_reservations",array("id"=>$id))[0] ?? "";
        
        //@kiran@07022024
        $facility_data = $this->Sitefunction->fetchData("facilities",array("id"=>$reservation_data->facility_id))[0] ?? "";
        
        if($reservation_data->coordinator_id && $reservation_data->coordinator_status == 0):
            $is_coordinator = 1;
            $apr_audit = array(
                "coordinator_status"=>$approve_status,
                "coordinator_remark"=>$approver_remark ?? NULL,
            );
        elseif($reservation_data->coordinator_status == 0 && $facility_data->coordinators !='' && $facility_data->coordinators !=null):
            //@kiran@07022024
            $is_coordinator = 1;
            $apr_audit = array(
                "coordinator_id"=>$user_id,
                "coordinator_status"=>$approve_status,
                "coordinator_remark"=>$approver_remark ?? NULL,
            );
        else:
            $apr_audit = array(
                "approve_status"=>$approve_status,
                "approved_by"=>$user_id,
                "approver_remark"=>$approver_remark ?? NULL,
                "approved_at"=>CURRENT_DATETIME
            );
        endif;
        
        $is_updated = $this->Sitefunction->updateData("facility_reservations","id",$id,$apr_audit);
        
        if(!$is_updated){
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        /*@Nilesh 09/11/2023*/

        $reservation_data_noti = $this->SitefunctionIot->get_data_by_id("facility_reservations","id",$id,"*",array(),"","","","row") ?? "";
        $reservation_data_noti->approve_status_name = $approve_status == 1 ? 'Approved' : 'Rejected';
        $arg1 = (object) array("reservation_data"=>$reservation_data_noti,"approved_by"=>$user_id);
        $this->FacilityModel->mailToApprover($arg1);

        /*end*/

      /*  if($is_coordinator){
            $reservation_data_new = $this->Sitefunction->fetchData("facility_reservations",array("id"=>$id))[0] ?? "";
            $approve_status_name = $approve_status == 1 ? 'Approved' : 'Rejected';
            $reservation_data->approve_status_name = $approve_status_name;
            // $arg = (object) array("user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"requested_by"=>$reservation_data->user_id,"module_id"=>$reservation_data->module_id,"facility_id"=>$reservation_data->facility_id,"approve_status_name"=>$approve_status_name,"reservation_data"=>$reservation_data,"approve_status"=>$approve_status);
            // echo "<pre>";print_r($arg);exit();

            $arg1 = (object) array("reservation_data"=>$reservation_data,"approved_by"=>$user_id);
            $this->FacilityModel->mailToApprover($arg1);
        }*/
            // echo $is_coordinator;
        //Notification
        if(!$is_coordinator):
            $approve_status_name = $approve_status == 1 ? 'Approved' : 'Rejected';
            $arg = (object) array("user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"requested_by"=>$reservation_data->user_id,"module_id"=>$reservation_data->module_id,"facility_id"=>$reservation_data->facility_id,"approve_status_name"=>$approve_status_name,"reservation_data"=>$reservation_data,"approve_status"=>$approve_status);
            $this->FacilityModel->notificationToRequestor($arg);
        endif;
        //End

        $status = "success";
        $message = "Audit Approved.";
        $techfiles = (object)array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function checkalready_post(){ 
        $user_id = $this->input->post("user_id");
        $facility_id = $this->input->post("facility_id");
        $date_start = $this->input->post("date_start");
        $date_end = $this->input->post("date_end");
        $time_start = $this->input->post("time_start");
        $time_end = $this->input->post("time_end");
        $facility_type = $this->input->post("facility_type");
        $room_question_id = $this->input->post("room_question_id");
        $room_question_answer = $this->input->post("room_question_answer");
        $WeekDays = $this->input->post("WeekDays");

        if(!$user_id || !$facility_id || !$date_start || !$date_end || !$time_start || !$time_end){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        // Additional checks for date and time @maulik31-01-2024
        //Modified @kiran@02022024
        $startDateTimestamp = strtotime($date_start);
        $endDateTimestamp = strtotime($date_end);
        $startTimeTimestamp = strtotime($time_start);
        $endTimeTimestamp = strtotime($time_end);
        if ($endDateTimestamp < $startDateTimestamp || $endTimeTimestamp < $startTimeTimestamp) {
            $status = 'error';
            $message = 'End date and time must be greater than start date and time';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }
        
        $facility_data = $this->Sitefunction->fetchData("facilities",array("id"=>$facility_id),"id,name,is_release_btn")[0] ?? "";
        $arg = array("facility_id"=>$facility_id,"date_start"=>$date_start,"date_end"=>$date_end,"time_start"=>$time_start,"time_end"=>$time_end,"facility_type"=>$facility_type,"room_question_id"=>$room_question_id,"room_question_answer"=>$room_question_answer,"is_release_btn"=>$facility_data->is_release_btn,'WeekDays'=>$WeekDays);
        $is_already = $this->FacilityModel->checkalreadyReservedApi($arg);
        // echo $this->db->last_query();
        if($is_already){
            $status = "error";
            $message = "Booking already exits for given time frame. Are you sure to continue?.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "No booking exits";
        $techfiles = (object)array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function reservationDetail_get($reservation_id){

        $user_id = $this->input->get("user_id");
        $is_approvalscreen = $this->input->get("is_approvalscreen");//@kiran@22032024#checkapproverondetail

        if(!$reservation_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $reservation_detail = $this->FacilityModel->getReservationsDetailApi(array("user_id"=>$user_id,"reservation_id"=>$reservation_id,"is_approvalscreen"=>$is_approvalscreen));//@kiran@22032024#checkapproverondetail

        if(!$reservation_detail){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Detail listed.";
        $techfiles = $reservation_detail;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function lockedDates_get(){

        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        $date = $this->input->get("date");

        if(!$module_id || !$user_id || !$date){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $approvals = $this->FacilityModel->getLockedDatesApi(array("module_id"=>$module_id,"date"=>date('Y-m',strtotime($date))));

        if(!$approvals){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Approvals listed.";
        $techfiles = $approvals;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function approvalReopen_post(){
        
        $user_id = $this->input->post("user_id");
        $id = $this->input->post("id");
        $approve_status = $this->input->post("approve_status");
        $facility_id = $this->input->post("facility_id");

        if(!$user_id || !$id || !$approve_status || !$facility_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $apr_audit = array(
            "approve_status"=>0
        );
        
        $facility_data = $this->Sitefunction->fetchData("facilities",array("id"=>$facility_id),"is_approver_question")[0] ?? "";
        if(!$facility_data->is_approver_question):
            $apr_audit['approved_by'] = NULL;
        endif;

        $is_updated = $this->Sitefunction->updateData("facility_reservations","id",$id,$apr_audit);
        
        if(!$is_updated){
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Booking Re-opened.";
        $techfiles = (object)array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function reservationCancel_post(){

        $user_id = $this->input->post("user_id");
        $id = $this->input->post("id");

        if(!$user_id || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $cancel_up = array(
            "deleted_at"=>CURRENT_DATETIME
        );
        $is_updated = $this->Sitefunction->updateData("facility_reservations","id",$id,$cancel_up);
        $is_updated = $this->Sitefunction->updateData("facility_reservation_answers","reservation_id",$id,$cancel_up);
        
        if(!$is_updated){
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Booking Canceled.";
        $techfiles = (object)array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }


    /**
    * API For edit Booking Date for Facility
    * 
    * @return json data
    * @access public
    * Created By : Vipin 
    * Created On : 24 Apr 2023 
    * 
    * This is a api which is used for edit date of booking of Facility.
    */
    public function editBookingDate_post(){
        
        $user_id = $this->input->post("user_id");
        $module_id = $this->input->post("module_id");
        $id = $this->input->post("id");
        $date_start = $this->input->post("date_start");
        $date_end = $this->input->post("date_end");
        $time_start = $this->input->post("time_start");
        $time_end = $this->input->post("time_end");

        if(!$module_id || !$user_id  || !$id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }


        $update_data = array(
            "date_start"=>$date_start,
            "date_end"=>$date_end,
            "time_start"=>$time_start,
            "time_end"=>$time_end,
            "updated_at"=>CURRENT_DATETIME
        );


        $reservation_id = $this->Sitefunction->updateData("facility_reservations","id",$id,$update_data);
        // $reservation_id = $this->Sitefunction->updateData("facility_reservations",$insert_audit);

        if(!$reservation_id){
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Booking Edited Successfully.";
        $techfiles = (object)array("reservation_id"=>$reservation_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>