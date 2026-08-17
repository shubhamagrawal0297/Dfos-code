<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ReportController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model('FacilityModel');
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }

    public function reservationReport(){
        $this->load->view('facility_reservations/reports/reservation-report/list');
    }
    public function reservationReportFilter(){

        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"is_total"=>1);
        $totalRecords = $this->FacilityModel->facilityReservationsReport($arg_total);
        
        $arg = array("module_id"=>$this->module_id,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role);
        $records = $this->FacilityModel->facilityReservationsReport($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->FacilityModel->facilityReservationsReport($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }

    public function reservationDetail($reservation_id){
        $arg = array("reservation_id"=>$reservation_id,"user_id"=>$this->user_id);
        $data['reservationdata'] = $this->FacilityModel->getReservationsDetailApi($arg);
        $this->load->view("facility_reservations/reports/reservation-report/detail",$data);
    }

    /* Form Report */
    public function formList(){
        $data['forms'] = $this->Sitefunction->fetchData("facilities",array("module_id"=>$this->module_id,"deleted_at"=>null),"id,name");
        $this->load->view("facility_reservations/reports/form-report/forms",$data);
    }
    public function formBookings($facility_id){
        $formdata = $this->Sitefunction->fetchData("facilities",array("id"=>$facility_id),"id,name,is_release_btn")[0] ?? "";
        $arg = array("facility_id"=>$facility_id,"module_id"=>$this->module_id,"is_release_btn"=>$formdata->is_release_btn);
        $bookings = $this->FacilityModel->formReportBookings($arg);
        $questions = $this->Sitefunction->fetchData("facility_questions",array("facility_id"=>$facility_id,"deleted_at"=>null),"id,name");
        $data['questions'] = $questions;
        $data['bookings'] = $bookings;
        $data['formdata'] = $formdata;
        $this->load->view("facility_reservations/reports/form-report/form_bookings",$data);
    }
    public function releaseBooking($reservation_id){
        $upd = array("is_released"=>1);
        $this->Sitefunction->updateData("facility_reservations","id",$reservation_id,$upd);
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end*/

    /* @kiran Room question and date wise bookings list*/
    public function bookingReport($facility_id){
        $facility_data = $this->Sitefunction->fetchData("facilities",array("id"=>$facility_id),"id,name")[0] ?? "";
        $room_question_data = $this->Sitefunction->fetchData("facility_questions",array("facility_id"=>$facility_id,"deleted_at"=>null,"is_room_question"=>1),"id,name")[0] ?? "";
        if(!$room_question_data){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $rooms = $this->FacilityModel->bookingReportRooms($room_question_data->id);
        $data['rooms'] = $rooms;
        $data['filterMonth'] = date('m');
        $data['filterYear'] = date('Y');
        $data['dates'] = $this->getDates($data['filterMonth'],date('Y'));
        $data['facility_id'] = $facility_id;
        $data['facility_data'] = $facility_data;
        $data['room_question_data'] = $room_question_data;
        $this->load->view("facility_reservations/reports/booking-report/list",$data);
    }
    /*@kiran Booking report filter month wise*/
    public function bookingReportFilter(){
        $facility_id = $this->input->post('facility_id');
        $room_question_id = $this->input->post('room_question_id');
        $filterMonth = $this->input->post('filterMonth');
        $filterYear = $this->input->post('filterYear');
        $rooms = $this->FacilityModel->bookingReportRooms($room_question_id);
        $data['rooms'] = $rooms;
        $data['dates'] = $this->getDates($filterMonth,$filterYear);
        $data['facility_id'] = $facility_id;
        $this->load->view("facility_reservations/reports/booking-report/list-filter",$data);
    }
    /*@kiran created for returing date for filtered month */
    function getDates($month,$year){
        $startDate = date('Y-m-d', strtotime("first day of $year-$month"));
        $endDate = date('Y-m-d', strtotime("last day of $year-$month"));
        $startDate = new DateTime($startDate);
        $endDate = new DateTime($endDate);
        $dateArray = array();
        while ($startDate <= $endDate) {
            $dateArray[] = $startDate->format('Y')."-".$startDate->format('m')."-".$startDate->format('d');
            $startDate->add(new DateInterval('P1D'));
        }
        return $dateArray;
    }
    /* end*/

    //@kiran@31012024 - Delete Booking Reservation-report
    public function deleteReservation($id){
        $data = $this->Sitefunction->fetchData("facility_reservations",["id"=>$id],"id")[0] ?? false;
        if(!$data):
            return false;
        endif;
        $update_reser = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("facility_reservations","id",$id,$update_reser);
        $this->Sitefunction->updateData("facility_reservation_answers","reservation_id",$id,$update_reser);
        return true;
    }
}

?>