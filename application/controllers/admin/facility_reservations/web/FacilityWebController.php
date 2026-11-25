<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FacilityWebController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->load->model('FacilityModel');
    }
    
    public function facilities(){
        $url  = site_url()."api/v2/facilities?user_id=".$this->user_id."&module_id=".$this->module_id;
        $facilities = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['facilities'] = $facilities;
        $this->load->view('facility_reservations/web/facilities/list',$data);
    }

    public function questions($facility_id){
        $url  = site_url()."api/v2/facilities/questions/".$facility_id."?user_id=".$this->user_id;
        $question_data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['questions'] = $question_data->questions;
        $data['other_data'] = $question_data->other_data;
        
        // echo "<pre>";print_r($data['other_data']);exit();
        $this->load->view('facility_reservations/web/questions/list',$data);
    }
    /*@nilesh @10/01/2024*/
    public function userDetails(){
        $user_id = $this->input->get("user_id");
        $data['userdata'] = $this->SitefunctionIot->get_data_by_id("users","user_id",$user_id,"user_id,CONCAT(firstname,' ',lastname) AS name,email,user_type,mobile_number",array(),"","","","row");
        $this->load->view('facility_reservations/web/questions/user_model',$data);
    }
    
    public function reservationStore(){

        $facility_id = $this->input->post("facility_id");
        $date_start = $this->input->post("date_start");
        $date_end = $this->input->post("date_end");
        $time_start = $this->input->post("time_start");
        $time_end = $this->input->post("time_end");
        #vipin@28july2023
        $weekdays = implode(',',$this->input->post("WeekDays"));
        $question_id = $this->input->post("question_id");
        $question_name = $this->input->post("question_name");
        $answer = $this->input->post("answer");
        $facility_type = $this->input->post("facility_type");
        $approved_by = $this->input->post("approved_by");
        $is_time_show = $this->input->post("is_time_show");
        $question_type = $this->input->post("question_type");

        // add condition that enddate and endtime is greater then or equal to  @maulik30012024
        if (!$this->isValidDateTime($date_start, $time_start) || !$this->isValidDateTime($date_end, $time_end)) {
            $this->session->set_flashdata('error', 'Invalid date or time selection.');
            redirect($_SERVER['HTTP_REFERER']);
        }


        if(!$facility_id || !$question_id || !$date_start || !$date_end){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $data_json = array();
        $question_id = array_filter(is_array($question_id)?$question_id:[]);
        foreach($question_id as $key => $value):
            $option_id = "";
            if($question_type[$value] == 'User'){
                $answer_ex = explode("##", $answer[$value]);
                $answer[$value] = $answer_ex[0] ?? "";
                $option_id = $answer_ex[1] ?? 0;
            }
            $field_ar = array(
                "id"=>$value,
                "name"=>$question_name[$value] ?? NULL,
                "answer"=>$answer[$value] ?? NULL,
                "option_id"=> $option_id ?? 0,
            );

            $data_json[] = $field_ar;
        endforeach;
        
        $date_start = date('Y-m-d',strtotime($date_start));
        $date_end = date('Y-m-d',strtotime($date_end));

        // add is_time_show condition #vipin@31july2023
        if($is_time_show == 1){
            $time_start = date('H:i:s',strtotime($time_start));
            $time_end = date('H:i:s',strtotime($time_end));
        }
        else
        {
            $time_start = '00:00:00';
            $time_end = '00:00:00';
        }

        $post_data = array("user_id"=>$this->user_id,"module_id"=>$this->module_id,"facility_id"=>$facility_id,"facility_type"=>$facility_type,"approved_by"=>$approved_by,"date_start"=>$date_start,"date_end"=>$date_end,"time_start"=>$time_start,"time_end"=>$time_end,"weekdays"=>$weekdays,"answer_json"=>json_encode($data_json));
        $url = site_url()."api/v2/facilities/reservations/store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");

        $this->session->set_flashdata($api_response->status, $api_response->message);
        if($api_response->status == 'error'):
            redirect($_SERVER['HTTP_REFERER']);
        endif;
        redirect("admin/facilities/web/reservations");
    }

    public function myReservations(){
        $url  = site_url()."api/v2/facilities/reservations?user_id=".$this->user_id."&module_id=".$this->module_id;
        $reservations = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['reservations'] = $reservations;
        $this->load->view("facility_reservations/web/reservations/list",$data);
    }
    public function myReservationsQuestionList(){
        $reservation_id = $this->input->get("reservation_id");
        $this->data['question_data'] = $this->SitefunctionIot->get_data_by_id("facility_reservation_answers","reservation_id",$reservation_id);
        $this->data['reservation_id'] = $reservation_id;
        $this->load->view("facility_reservations/web/reservations/question_model",$this->data);
    }

    public function reservationsCalendar(){
        $rooms = $this->FacilityModel->getRoomQuestionOptions(array("module_id"=>$this->module_id));
        $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $this->module_id);
        $this->load->view("facility_reservations/web/reservations/calendar_view",["rooms"=>$rooms, "module_data"=>$this->data['module_data']]);
    }
    public function reservationsCalendarFilter(){
        $date = $this->input->get("date");
        $url  = site_url()."api/v2/facilities/reservations/calendar?user_id=".$this->user_id."&module_id=".$this->module_id."&date=".$date;
        // echo "user_id = ".$this->user_id."<br>";
        // echo "module_id = ".$this->module_id."<br>";
        // echo "Authorization = ".$this->Authorization;
        // exit();
        $reservations = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        // echo '<pre>';print_r($reservations); echo '</pre>';exit;
        print_r(json_encode($reservations));
    }
    /*@nilesh @01/12/2023*/
    public function reservationsTableView(){
        $date = date('m-Y');
        $this->data['reservations'] = $this->FacilityModel->getReservationsTableData(array("module_id"=>$this->module_id,"user_id"=>$this->user_id,"date"=>$date));
        $this->load->view("facility_reservations/web/reservations/table_view",$this->data);
    }
    public function tableViewFilter(){
        $fromdate = $this->input->get("fromdate");
        $this->data['reservations'] = $this->FacilityModel->getReservationsTableData(array("module_id"=>$this->module_id,"user_id"=>$this->user_id,"date"=>$fromdate));
        $this->load->view("facility_reservations/web/reservations/table_view_filter",$this->data);
    }
    /*end*/

    public function reservationApprovals(){
        $url  = site_url()."api/v2/facilities/reservations/approvals?user_id=".$this->user_id."&module_id=".$this->module_id;
        $reservations = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['reservations'] = $reservations;
        $this->load->view("facility_reservations/web/reservations/approval",$data);
    }
    public function reservationApprovalStore(){
        $id = $this->input->post('id');
        $approve_status = $this->input->post('approve_status');
        $approver_remark = $this->input->post("approver_remark");
        $facility_id = $this->input->post("facility_id");
        if(!$id || !$approve_status){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $post_data = array("user_id"=>$this->user_id,"id"=>$id,"approve_status"=>$approve_status,"approver_remark"=>$approver_remark,"facility_id"=>$facility_id);

        // echo "<pre>";print_r($post_data);exit();
        
        $url = site_url()."api/v2/facilities/reservations/approvals/store";
        if($approve_status == 3):
            $url = site_url()."api/v2/facilities/reservations/approvals/reopen";
        endif;

        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");
        $this->session->set_flashdata($api_response->status, $api_response->message);
        if($api_response->status == 'error'):
            redirect($_SERVER['HTTP_REFERER']);
        endif;

        redirect('admin/facilities/web/reservations/approvals');
    }

    public function checkAlready(){
        // print_r($this->input->post());
        $facility_id = $this->input->post("facility_id");
        $date_start = $this->input->post("date_start");
        $date_end = $this->input->post("date_end");
        $time_start = $this->input->post("time_start");
        $time_end = $this->input->post("time_end");
        $facility_type = $this->input->post("facility_type");
        $room_question_id = $this->input->post('room_question_id');
        $answer = $this->input->post('answer');
        $WeekDays = implode(',',$this->input->post('WeekDays'));
        $room_question_answer = $answer && $room_question_id ? $answer[$room_question_id] : "";
        $date_start = date('Y-m-d',strtotime($date_start));
        $date_end = date('Y-m-d',strtotime($date_end));
        $time_start = date('H:i:s',strtotime($time_start));
        $time_end = date('H:i:s',strtotime($time_end));
        
        $post_data = array("user_id"=>$this->user_id,"facility_id"=>$facility_id,"date_start"=>$date_start,"date_end"=>$date_end,"time_start"=>$time_start,"time_end"=>$time_end,"facility_type"=>$facility_type,"room_question_id"=>$room_question_id,"room_question_answer"=>$room_question_answer,'WeekDays'=>$WeekDays);
        $url = site_url()."api/v2/facilities/reservations/check-isalready";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");
        if($api_response->status == 'error'):
            print_r($api_response->message);
        endif;
        echo "";
    }

    public function approvalDetail($reservation_id){
        $url  = site_url()."api/v2/facilities/reservations/detail/".$reservation_id."?user_id=".$this->user_id."&is_approvalscreen=1";//@kiran@22032024#checkapproverondetail
        $reservationdata = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['reservationdata'] = $reservationdata;
        $this->load->view("facility_reservations/web/reservations/approval_detail",$data);
    }
    
    public function lockedDates(){
        $date = $this->input->post('date');
        $url  = site_url()."api/v2/facilities/reservations/locked-dates?user_id=".$this->user_id."&module_id=".$this->module_id."&date=".$date;
        $dates = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        print_r($dates);
    }

    public function reservationDetail($reservation_id){
        $url  = site_url()."api/v2/facilities/reservations/detail/".$reservation_id."?user_id=".$this->user_id;
        $reservationdata = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        // echo "<pre>";print_r($reservationdata);exit;
        $data['reservationdata'] = $reservationdata;
        $this->load->view("facility_reservations/web/reservations/reservation_detail",$data);
    }
    
    public function reservationCancelStore(){
        $id = $this->input->post('id');
        if(!$id){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $post_data = array("user_id"=>$this->user_id,"id"=>$id);
        $url = site_url()."api/v2/facilities/reservations/cancel/store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");
        $this->session->set_flashdata($api_response->status, $api_response->message);
        if($api_response->status == 'error'):
            redirect($_SERVER['HTTP_REFERER']);
        endif;
        redirect('admin/facilities/web/reservations');
    }
    /**
    * Edit Booking Date
    * 
    * @return redirect to previoue page
    * @access public
    * Created By : Vipin 
    * Created On : 24 Apr 2023 
    * 
    * This function is used for edit date of booking by approvers and coordinators.
    */
    public function editBookingDate(){
        $facility_id = $this->input->post("facility_id");
        $id = $this->input->post("id");
        $date_start = $this->input->post("date_start");
        $date_end = $this->input->post("date_end");
        $time_start = $this->input->post("time_start");
        $time_end = $this->input->post("time_end");

        if(!$facility_id || !$id || !$date_start || !$date_end){
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $date_start = date('Y-m-d',strtotime($date_start));
        $date_end = date('Y-m-d',strtotime($date_end));
        
        $time_start = date('H:i:s',strtotime($time_start));
        $time_end = date('H:i:s',strtotime($time_end));

        $post_data = array("user_id"=>$this->user_id,"module_id"=>$this->module_id,"id"=>$id,"date_start"=>$date_start,"date_end"=>$date_end,"time_start"=>$time_start,"time_end"=>$time_end);
        $url = site_url()."api/v2/facilities/reservations/edit-booking-date";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");

        $this->session->set_flashdata($api_response->status, $api_response->message);
        redirect($_SERVER['HTTP_REFERER']);
    }

    // Function to validate date and time
    private function isValidDateTime($date, $time)
    {
        $startDateTime = strtotime($date . ' ' . $time);
        return $startDateTime !== false && $startDateTime >= time();
    }
}

?>