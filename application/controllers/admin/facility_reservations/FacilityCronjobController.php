<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FacilityCronjobController extends CI_Controller {

    public function __construct(){
        parent::__construct();
    }
    
    public function cronjobBookingNotify(){

        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));//minutes
        $todate = date('Y-m-d H:i:s');

        $bookingquery = $this->db->query("SELECT * FROM facility_reservations WHERE deleted_at IS NULL AND created_at >= '".$fromdate."' AND created_at <=  '".$todate."'");
        $bookings = $bookingquery->num_rows() > 0 ? $bookingquery->result() : array();
        
        if(!$bookings){
            echo "No data";
            return;
        }
        
        foreach ($bookings as $key => $value) {

            $requestor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->user_id,"deleted_at"=>"0000-00-00 00:00:00"),"user_id,CONCAT(firstname,' ',lastname) as name")[0] ?? "";
            if(!$requestor_data){ continue; }

            $facility_data = $this->Sitefunction->fetchData("facilities",array("id"=>$value->facility_id,"deleted_at"=>NULL),"id,name,approvers")[0] ?? "";
            if(!$facility_data){ continue; }

            $approvers = $value->approved_by ? [$value->approved_by] : [];
            if(!$value->approved_by):
                $approvers = $facility_data->approvers ? explode(',',$facility_data->approvers) : [];
            endif;

            $this->db->select("user_id,email,is_email_notification,CONCAT(firstname,' ',lastname) as name");
            $this->db->where_in("user_id",$approvers);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $userquery = $this->db->get("users");
            $users = $userquery->num_rows() > 0 ? $userquery->result() : array();

            if(!$users){
                continue;
            }
            
            $start = date('d/m/Y',strtotime($value->date_start))." - ".date('h:i A',strtotime($value->time_start));
            $end = date('d/m/Y',strtotime($value->date_end))." - ".date('h:i A',strtotime($value->time_end));

            foreach($users as $apr):
                if($apr->email && $apr->is_email_notification == 1){
                    $subject = "Facility Reservation : Booking of ".$facility_data->name." has been requested for ".$start." to ".$end;
                    $message = "";
                    $message .="<p>Dear ".$apr->name."</p>";
                    $message .= "<p>Booking of ".$facility_data->name." has been requested for date & time.</p>";
                    $message .="<p>Requested by : ".$requestor_data->name."</p>";
                    $message .="<p>Facility Name : ".$facility_data->name."</p>";
                    $message .="<p>Click below to approve</p>";
                    $message .="<p><a href='".site_url()."admin/facilities/web/reservations/approvals'>".site_url()."admin/facilities/web/reservations/approvals</a></p>";
                    $res = $this->EmailModel->sendEmail($apr->email,null,$subject,$message);
                    if($res):
                        $arg_lg = array("company_id"=>$apr->company_id,"module_id"=>$value->module_id,"email_id"=>$apr->email,"type"=>"facility_reservations_approval","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);
                    endif;
                }
            endforeach;
        }

        echo "Done";
    }
    /*  Send Mail of all booking from monday to till date approved 
    *   by coordinator to approver on friday.
    *   
    *   Created By: Vipin
    *   Created At: 01 june 2023
    */
    public function cronjobWeeklyNotify(){

        $fromdate = date('Y-m-d 00:00:00', strtotime("this week"));
        $todate = date('Y-m-d 00:00:00 ');
        $facility_id = $_GET['facility_id'];
        $question = $this->db->get_where('facility_questions',array('facility_id' => $facility_id,'deleted_at' => NULL))->result();
        $where = array('facility_id' => $facility_id,'coordinator_id !=' =>'0','coordinator_status' => 1,'deleted_at' => NULL,'created_at >=' =>$fromdate,'created_at <' => $todate);
        $data = $this->db->select('group_concat(id) as t_id,approved_by')->from('facility_reservations')->where($where)->group_by('approved_by')->get()->result();
        // print_r($data);
        foreach ($data as $value) {
            $this->db->select("user_id,email,is_email_notification,CONCAT(firstname,' ',lastname) as name");
            $this->db->where("user_id",$value->approved_by);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $userquery = $this->db->get("users");
            $user = $userquery->num_rows() > 0 ? $userquery->row() : array();
            // print_r($user);
            if(!empty($user) && $user->is_email_notification){
                $msg = '<style>table, th, td {
                      border: 1px solid black;
                      border-collapse: collapse;
                    }</style>
                Please find the below details of slot Booking. <br><br><table><thead><th>Booking Date & Time</th>';
                foreach ($question as $que) {
                    $msg .= '<th>'.htmlspecialchars((string) $que->name, ENT_QUOTES, 'UTF-8').'</th>';
                }
                $msg .='<th>Raised By</th><th>Coordinator</th></thead><tbody>';
            }
            $tt_id = explode(',', $value->t_id);
            foreach ($tt_id as $f_id) {
                $coordintor_data = $this->db->select('*')->from('facility_reservations')->where('id',$f_id)->get()->row();
                $answers = $this->db->select('*')->from('facility_reservation_answers')->where('reservation_id',$f_id)->where('deleted_at',NULL)->get()->result();   
                foreach ($answers as  $ans) {
                    $answ[$ans->question_id] = $ans->answer;
                }
                $msg .= '<tr><td>'.htmlspecialchars((string) $coordintor_data->created_at, ENT_QUOTES, 'UTF-8').'</td>';
                foreach ($question as $que) {
                    $msg .= '<td>'.htmlspecialchars((string) $answ[$que->id], ENT_QUOTES, 'UTF-8').'</td>';
                }
                $this->db->select("CONCAT(firstname,' ',lastname) as name");
                $this->db->where("user_id",$coordintor_data->user_id);
                $user_sub = $this->db->where("deleted_at","0000-00-00 00:00:00")->from('users')->get()->row();

                $this->db->select("CONCAT(firstname,' ',lastname) as name");
                $this->db->where("user_id",$coordintor_data->coordinator_id);
                $coor = $this->db->where("deleted_at","0000-00-00 00:00:00")->from('users')->get()->row();
                $msg .= '<td>'.htmlspecialchars((string) $user_sub->name, ENT_QUOTES, 'UTF-8').'</td><td>'.htmlspecialchars((string) $coor->name, ENT_QUOTES, 'UTF-8').'</td></tr>';
            }

            $msg .= '</tbody></table><br><br>';
            $msg .= '<a href="'.site_url().'admin/facilities/web/reservations/approvals">'.site_url().'admin/facilities/web/reservations/approvals</a>';

            $subject = 'Booking Details for Slots';
            // echo $user->email;
            $res = $this->EmailModel->sendEmailV($user->email,$subject,$msg);
            if($res):
                $arg_lg = array("company_id"=>$user->company_id,"module_id"=>'',"email_id"=>$user->email,"type"=>"facility_reservations_weekly","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
            endif;
            echo $msg;
        }
        exit;

        echo "Done";
    }
}

?>