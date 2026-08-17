<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MicroservicesApiController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormScheduleModel');
        $this->load->model('FormViaFormMainModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }

    public function scheduleStore()
    {   
       $airflowQaURL = $this->Sitefunction->getAirflowUrl("qa");

       //print_r($this->request->getPost());
       $url = $airflowQaURL.'/api/v1/dags/HMCL_Scheduling_API/dagRuns'; // Replace with your Python API endpoint

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        if ($response === false) { echo "hello";
            $curlError = curl_error($ch);
            echo "cURL Error: " . $curlError;
            // Handle the error as needed
        }
        curl_close($ch);

        // Process $response as needed
        $data = json_decode($response, true); // Decode JSON response into PHP array

        // Example: Display data
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }

    public function scheduleStore12()
    {   
        $data = json_decode(file_get_contents('php://input'), true);
        print_r( $data);
        echo "hello";die;

        $airflowQaURL = $this->Sitefunction->getAirflowUrl("qa"); //@kiran@18112025#heronewurlchanges

        $url = $airflowQaURL.'/api/v1/dags/HMCL_Scheduling_API/dagRuns'; // Replace with your Python API endpoint

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        // Process $response as needed
        $data = json_decode($response, true); // Decode JSON response into PHP array

        // Example: Display data
        echo '<pre>';
        print_r($data);
        echo '</pre>';
       
        //$json = file_get_contents(FILE_PATH);
        $obj  = json_decode($json);
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_schedule_type = $this->input->post("fvf_schedule_type");
        $fvf_schedule_users = $this->input->post("fvf_schedule_users");
        $fvf_overdue_reminder_users = 0;
        $fvf_schedule_startdate = $this->input->post("fvf_schedule_startdate");
        $fvf_schedule_enddate = $this->input->post("fvf_schedule_enddate");
        $fvf_schedule_frequency = $this->input->post("fvf_schedule_frequency");
        $fvf_schedule_frequency_days = '1';
        $fvf_schedule_frequency_daily = '';
        $company_id = $this->company_id;
        $module_id = $this->module_id;
        $is_allow_once = $this->input->post("is_allow_once");
        $is_not_planned = 0;
        $is_overdue_reminder = 0;
        $area_id = 0;
        $plant_id = 0;
        $site_id = 0;
        $shift_id =0;
        $resource_id = 0;
        $subresource_id = 0;
        //$id = $this->input->post("id");
        // $is_ajax_edit = $this->input->post("is_ajax_edit");
        // $shift_id = $this->input->post("shift_id");

        $fvf_schedule_users = is_array($fvf_schedule_users) ? array_filter($fvf_schedule_users) : [];
die;
        $is_schedule = $this->FormViaFormScheduleModel->checkScheduleEnabled($this->company_id);
            if(!$is_schedule):
                $this->session->set_flashdata('error', 'Schedule feature is not enabled for your company.');
                redirect($_SERVER['HTTP_REFERER']);
            endif;
            
            if(!$fvf_schedule_users || !$fvf_schedule_startdate || !$fvf_main_form_id || !$fvf_schedule_enddate){
                // if($is_ajax_edit){
                    echo json_encode(array("message"=>"Please complete all fields","status"=>0));die();
                // }else{
                //     $this->session->set_flashdata('error', 'Please complete all fields.');
                //     redirect($_SERVER['HTTP_REFERER']);
                // }
            }

            $fvf_schedule_startdate = $fvf_schedule_startdate ? date("Y-m-d",strtotime($fvf_schedule_startdate)) : date("Y-m-d");
            $fvf_schedule_enddate = $fvf_schedule_enddate ? date("Y-m-d",strtotime($fvf_schedule_enddate)) : $fvf_schedule_startdate;

            $fvf_schedule_users_final = array();

            foreach ($fvf_schedule_users as $key => $value) {
                $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"schedule_user_id"=>$value,"id"=>$id,"startdate"=>$fvf_schedule_startdate,"enddate"=>$fvf_schedule_enddate,"area_id"=>$area_id,"resource_id"=>$resource_id,"subresource_id"=>$subresource_id,"shift_id"=>$shift_id);
                $alreadycheck = $this->FormViaFormScheduleModel->checkAlreadyScheduleFvF($array_arg);
                if(!$alreadycheck){
                    $fvf_schedule_users_final[] = $value;
                }
            }
            
            if(!$fvf_schedule_users_final){
                // if($is_ajax_edit){
                //     echo json_encode(array("message"=>"Schedule already exits for this user between date range.","status"=>0));die();
                // }else{
                    $this->session->set_flashdata('error', 'Schedule already exits for this user between date range.');
                    redirect($_SERVER['HTTP_REFERER']);
                //}
            }
            
            $fvf_schedule_users = implode(',', $fvf_schedule_users_final);

            // if($area_id){
            //     $area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$area_id ?? 0),"plant_id")[0] ?? "";
            //     $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$area_data->plant_id ?? 0),"plant_id,site_id")[0] ?? "";
            //     $site_id = $plant_data->site_id;
            //     $plant_id = $plant_data->plant_id;
            // }
            
            $array_insert = array(
                "fvf_schedule_scheduled_by"=>$this->user_id,
                // "module_id"=>$this->module_id,
                // "company_id"=>$this->company_id,
                "module_id"=>$module_id,
                "company_id"=>$company_id,
                "fvf_main_form_id"=>$fvf_main_form_id,
                "fvf_schedule_type"=>$fvf_schedule_type,
                "fvf_schedule_users"=>$fvf_schedule_users,
                "fvf_overdue_reminder_users"=>$fvf_overdue_reminder_users,
                "fvf_schedule_frequency"=>$fvf_schedule_frequency,
                "fvf_schedule_startdate"=>$fvf_schedule_startdate,
                "fvf_schedule_enddate"=>$fvf_schedule_enddate,
                "fvf_schedule_frequency_days"=>$fvf_schedule_frequency_days,
                "is_allow_once"=>$is_allow_once ? 1 : 0,
                "is_not_planned"=>$is_not_planned ? 1 : 0,
                "is_overdue_reminder"=>$is_overdue_reminder ? 1 : 0,
                "site_id"=>$site_id ?? null,
                "plant_id"=>$plant_id ?? null,
                "area_id"=>$area_id ? $area_id : 0,
                "shift_id"=>$shift_id ?? 0,
                "resource_id"=>$resource_id ? $resource_id : 0,
                "subresource_id"=>$subresource_id ? $subresource_id : 0,
                "fvf_schedule_frequency_daily"=>$fvf_schedule_frequency_daily ?? 1
            );
            
            // if($id){
            //     $array_insert['updated_at'] = CURRENT_DATETIME;
            //     $inserted_id = $this->Sitefunction->updateData("form_via_form_schedules","fvf_schedule_id",$id,$array_insert);
            //     $inserted_id = $id;
            // }else{
                $array_insert['created_at'] = CURRENT_DATETIME;
                //$inserted_id = $this->Sitefunction->insertData("form_via_form_schedules",$array_insert);
            //}

            if($fvf_schedule_users_final):
                $scheduledata = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$inserted_id))[0] ?? "";
                /*$scheduledata->add_array = $fvf_schedule_users_final;
                if($scheduledata->is_allow_once):
                    $scheduledata->add_array = [$scheduledata->fvf_schedule_users];
                endif;
                $this->FormViaFormScheduleModel->findInsertFrequencyIntervals($scheduledata);*/
                //@kiran@15092023 - schedule new
                //$date_intervals = $this->FormViaFormScheduleModel->createScheduleIntervals($scheduledata);
            endif;

            if(!$inserted_id){
                // if($is_ajax_edit){
                //     echo json_encode(array("message"=>"Assign error.","status"=>0));die();
                // }else{
                    $this->session->set_flashdata('error', 'Assign error.');
                    redirect($_SERVER['HTTP_REFERER']);
                //}
            }
            
            if($fvf_schedule_users && $fvf_main_form_id){
                $array_noti = array("user_id"=>$this->user_id,"schedule_user"=>$fvf_schedule_users,"module_id"=>$this->module_id,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_schedule_id"=>$inserted_id);
                $this->NotificationModel->sendProcessScheduleUserNotification($array_noti);
            }
            
            // if($is_ajax_edit){
            //     echo json_encode(array("status"=>1));die();
            // }else{
            //     $this->session->set_flashdata('success', 'Successfully assigned.');
            //     redirect("admin/formviaform/schedule/list/".$fvf_main_form_id);
            // }
            echo json_encode(array("message"=>"Schedule sucessfully created.","status"=>0));die();
        // if($id):

        //     if(!$fvf_schedule_users):
        //         if($is_ajax_edit):
        //             echo json_encode(array("message"=>"Please complete all fields","status"=>0));die();
        //         else:
        //             $this->session->set_flashdata('error', 'Please complete all fields.');
        //             redirect($_SERVER['HTTP_REFERER']);
        //         endif;
        //     endif;

        //     $scheduledata = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$id))[0] ?? "";

        //     $fvf_schedule_users_final = array();

        //     foreach ($fvf_schedule_users as $key => $value):
        //         $array_arg = array("fvf_main_form_id"=>$scheduledata->fvf_main_form_id,"schedule_user_id"=>$value,"id"=>$id,"startdate"=>$scheduledata->fvf_schedule_startdate,"enddate"=>$scheduledata->fvf_schedule_enddate,"area_id"=>$scheduledata->area_id,"resource_id"=>$scheduledata->resource_id,"subresource_id"=>$scheduledata->subresource_id,"shift_id"=>$scheduledata->shift_id);
        //         $alreadycheck = $this->FormViaFormScheduleModel->checkAlreadyScheduleFvF($array_arg);
        //         if(!$alreadycheck):
        //             $fvf_schedule_users_final[] = $value;
        //         endif;
        //     endforeach;
        //     if($is_overdue_reminder == 'on'){
        //         $is_overdue_reminder = 1;
        //     }
        //     else
        //     {
        //         $is_overdue_reminder = 0;
        //         $fvf_overdue_reminder_users = null;

        //     }
        //     $update_sc = array("fvf_schedule_users"=>implode(',',$fvf_schedule_users_final),"is_overdue_reminder" => $is_overdue_reminder,"fvf_overdue_reminder_users" => $fvf_overdue_reminder_users);
        //     $this->Sitefunction->updateData("form_via_form_schedules","fvf_schedule_id",$id,$update_sc);
            
        //     if(!$scheduledata->is_allow_once):
        //         $old_users = array_filter(explode(',',$scheduledata->fvf_schedule_users));
        //         $add_array = array_diff($fvf_schedule_users_final, $old_users);
        //         $add_array = array_filter($add_array);
        //         $remove_array = array_diff($old_users, $fvf_schedule_users_final);
        //         $remove_array = array_filter($remove_array);
        //         if($add_array):
        //             /*$scheduledata->add_array = $add_array;
        //             $date_intervals = $this->FormViaFormScheduleModel->findInsertFrequencyIntervals($scheduledata);*/
        //             //@kiran@15092023 - schedule new
        //             $scheduledata->fvf_schedule_users = implode(',',$add_array);
        //             $date_intervals = $this->FormViaFormScheduleModel->createScheduleIntervals($scheduledata);
        //         endif;
        //         if($remove_array):
        //             foreach ($remove_array as $key => $value):
        //                 $this->db->query("DELETE FROM form_via_form_schedule_intervals WHERE fvf_schedule_id = '".$id."' AND user_id = ".$value." ");
        //             endforeach;
        //         endif;
        //     endif;

        //     //Add schedule for users on edit is allow once enable
        //     if($scheduledata->is_allow_once == 1):
        //         $fvf_schedule_users_final_im = implode(',',$fvf_schedule_users_final);
        //         if($fvf_schedule_users_final_im):
        //             $this->db->query("UPDATE form_via_form_schedule_intervals SET user_id = '".$fvf_schedule_users_final_im."' WHERE fvf_schedule_id = ".$id."");
        //         endif;
        //     endif;

        //     if($is_ajax_edit):
        //         echo json_encode(array("status"=>1));die();
        //     else:
        //         $this->session->set_flashdata('success', 'Successfully assigned.');
        //         redirect("admin/formviaform/schedule/list/".$fvf_main_form_id);
        //     endif;

        // else:

        //     $is_schedule = $this->FormViaFormScheduleModel->checkScheduleEnabled($this->company_id);
        //     if(!$is_schedule):
        //         $this->session->set_flashdata('error', 'Schedule feature is not enabled for your company.');
        //         redirect($_SERVER['HTTP_REFERER']);
        //     endif;
            
        //     if(!$fvf_schedule_users || !$fvf_schedule_startdate || !$fvf_main_form_id || !$fvf_schedule_enddate){
        //         if($is_ajax_edit){
        //             echo json_encode(array("message"=>"Please complete all fields","status"=>0));die();
        //         }else{
        //             $this->session->set_flashdata('error', 'Please complete all fields.');
        //             redirect($_SERVER['HTTP_REFERER']);
        //         }
        //     }

        //     $fvf_schedule_startdate = $fvf_schedule_startdate ? date("Y-m-d",strtotime($fvf_schedule_startdate)) : date("Y-m-d");
        //     $fvf_schedule_enddate = $fvf_schedule_enddate ? date("Y-m-d",strtotime($fvf_schedule_enddate)) : $fvf_schedule_startdate;

        //     $fvf_schedule_users_final = array();

        //     foreach ($fvf_schedule_users as $key => $value) {
        //         $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"schedule_user_id"=>$value,"id"=>$id,"startdate"=>$fvf_schedule_startdate,"enddate"=>$fvf_schedule_enddate,"area_id"=>$area_id,"resource_id"=>$resource_id,"subresource_id"=>$subresource_id,"shift_id"=>$shift_id);
        //         $alreadycheck = $this->FormViaFormScheduleModel->checkAlreadyScheduleFvF($array_arg);
        //         if(!$alreadycheck){
        //             $fvf_schedule_users_final[] = $value;
        //         }
        //     }
            
        //     if(!$fvf_schedule_users_final){
        //         if($is_ajax_edit){
        //             echo json_encode(array("message"=>"Schedule already exits for this user between date range.","status"=>0));die();
        //         }else{
        //             $this->session->set_flashdata('error', 'Schedule already exits for this user between date range.');
        //             redirect($_SERVER['HTTP_REFERER']);
        //         }
        //     }
            
        //     $fvf_schedule_users = implode(',', $fvf_schedule_users_final);

        //     if($area_id){
        //         $area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$area_id ?? 0),"plant_id")[0] ?? "";
        //         $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$area_data->plant_id ?? 0),"plant_id,site_id")[0] ?? "";
        //         $site_id = $plant_data->site_id;
        //         $plant_id = $plant_data->plant_id;
        //     }
            
        //     $array_insert = array(
        //         "fvf_schedule_scheduled_by"=>$this->user_id,
        //         "module_id"=>$this->module_id,
        //         "company_id"=>$this->company_id,
        //         "fvf_main_form_id"=>$fvf_main_form_id,
        //         "fvf_schedule_type"=>$fvf_schedule_type,
        //         "fvf_schedule_users"=>$fvf_schedule_users,
        //         "fvf_overdue_reminder_users"=>$fvf_overdue_reminder_users,
        //         "fvf_schedule_frequency"=>$fvf_schedule_frequency,
        //         "fvf_schedule_startdate"=>$fvf_schedule_startdate,
        //         "fvf_schedule_enddate"=>$fvf_schedule_enddate,
        //         "fvf_schedule_frequency_days"=>$fvf_schedule_frequency_days,
        //         "is_allow_once"=>$is_allow_once ? 1 : 0,
        //         "is_not_planned"=>$is_not_planned ? 1 : 0,
        //         "is_overdue_reminder"=>$is_overdue_reminder ? 1 : 0,
        //         "site_id"=>$site_id ?? null,
        //         "plant_id"=>$plant_id ?? null,
        //         "area_id"=>$area_id ? $area_id : 0,
        //         "shift_id"=>$shift_id ?? 0,
        //         "resource_id"=>$resource_id ? $resource_id : 0,
        //         "subresource_id"=>$subresource_id ? $subresource_id : 0,
        //         "fvf_schedule_frequency_daily"=>$fvf_schedule_frequency_daily ?? 1
        //     );
            
        //     if($id){
        //         $array_insert['updated_at'] = CURRENT_DATETIME;
        //         $inserted_id = $this->Sitefunction->updateData("form_via_form_schedules","fvf_schedule_id",$id,$array_insert);
        //         $inserted_id = $id;
        //     }else{
        //         $array_insert['created_at'] = CURRENT_DATETIME;
        //         $inserted_id = $this->Sitefunction->insertData("form_via_form_schedules",$array_insert);
        //     }

        //     if($fvf_schedule_users_final):
        //         $scheduledata = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$inserted_id))[0] ?? "";
        //         /*$scheduledata->add_array = $fvf_schedule_users_final;
        //         if($scheduledata->is_allow_once):
        //             $scheduledata->add_array = [$scheduledata->fvf_schedule_users];
        //         endif;
        //         $this->FormViaFormScheduleModel->findInsertFrequencyIntervals($scheduledata);*/
        //         //@kiran@15092023 - schedule new
        //         $date_intervals = $this->FormViaFormScheduleModel->createScheduleIntervals($scheduledata);
        //     endif;

        //     if(!$inserted_id){
        //         if($is_ajax_edit){
        //             echo json_encode(array("message"=>"Assign error.","status"=>0));die();
        //         }else{
        //             $this->session->set_flashdata('error', 'Assign error.');
        //             redirect($_SERVER['HTTP_REFERER']);
        //         }
        //     }
            
        //     if($fvf_schedule_users && $fvf_main_form_id){
        //         $array_noti = array("user_id"=>$this->user_id,"schedule_user"=>$fvf_schedule_users,"module_id"=>$this->module_id,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_schedule_id"=>$inserted_id);
        //         $this->NotificationModel->sendProcessScheduleUserNotification($array_noti);
        //     }
            
        //     if($is_ajax_edit){
        //         echo json_encode(array("status"=>1));die();
        //     }else{
        //         $this->session->set_flashdata('success', 'Successfully assigned.');
        //         redirect("admin/formviaform/schedule/list/".$fvf_main_form_id);
        //     }

        // endif;
    }
}