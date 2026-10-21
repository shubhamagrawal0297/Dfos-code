<?php

class FacilityModel extends CI_Model
{
    public function getFacilities($arg)
    {
        $this->db->where("deleted_at", NULL);
        $this->db->where("module_id", $arg['module_id']);
        $res = $this->db->get("facilities");
        if ($res->num_rows() > 0) {
            $result = $res->result();
            $data = array();
            foreach ($result as $value) :
                $value->approver_name = $this->User->getUsernamesFromIds($value->approvers);
                $value->users_name = $this->User->getUsernamesFromIds($value->users);
                $data[] = $value;
            endforeach;
            return $data;
        } else {
            return array();
        }
    }

    public function getFacilityQuestions($arg)
    {
        $this->db->where("deleted_at", NULL);
        $this->db->where("facility_id", $arg['facility_id']);
        $res = $this->db->get("facility_questions");
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }

    public function getFacilityQuestionsApi($arg)
    {
        $this->db->select("id,name,facility_id,question_type,option_users,is_room_question");
        $this->db->where("deleted_at", NULL);
        $this->db->where("facility_id", $arg['facility_id']);
        $this->db->order_by("created_at", "asc");
        $res = $this->db->get("facility_questions");
        if (!$res->num_rows() > 0) {
            return array();
        }
        $result = $res->result();
        $data = array();
        foreach ($result as $value) :
            if ($value->question_type == 'Dropdown') :
                $options = $this->Sitefunction->fetchData("facility_question_options", array("question_id" => $value->id, "deleted_at" => NULL), "id,name") ?? array();
                $value->options = $options;
            endif;
            if ($value->question_type == 'User' && !empty($value->option_users)) :
                $options = $this->getSelectedUsers($value->option_users);
                $value->options = $options;
            endif;
            $data[] = $value;
        endforeach;
        $facility_data = $this->Sitefunction->fetchData("facilities", array("id" => $arg['facility_id']), "name,id,approvers,is_approver_question,is_filter_show,is_recurring,is_recurring_weekly,is_continuous,description,is_filter_type,is_time_show")[0] ?? "";
        $other_data = (object) array("facility_id" => $facility_data->id, "facility_name" => $facility_data->name ?? "", "is_approver_question" => $facility_data->is_approver_question, "is_filter_show" => $facility_data->is_filter_show, "infomessage" => $facility_data->description, "is_filter_type" => $facility_data->is_filter_type, "is_time_show" => $facility_data->is_time_show);
        $other_data->approver_users = array();
        if ($facility_data->is_approver_question && $facility_data->approvers) :
            $other_data->approver_users = $this->User->getUserdataFromIds($facility_data->approvers);
        endif;
        $facilitytype_ar = [];
        if ($facility_data->is_recurring) :
            array_push($facilitytype_ar, array("id" => "1", "name" => "Recurring"));
        endif;
        if ($facility_data->is_continuous) :
            array_push($facilitytype_ar, array("id" => "2", "name" => "Continues"));
        endif;
        if ($facility_data->is_recurring_weekly) :
            array_push($facilitytype_ar, array("id" => "3", "name" => "Weekly Recurring"));
        endif;
        $other_data->facilitytype_ar = $facilitytype_ar;

        return array("questions" => $data, "other_data" => $other_data);
    }

    public function getReservationsApi($arg)
    {
        //add approve_by_name #vipin@14Oct2023
        //add approval_on column #maulik@12Dec2023
        //add approval_on issue resolved @kiran@30012024
        //add coordinator status @kiran@30012024
        $apr_status = " ,brb.approver_remark,CASE WHEN approve_status = 1 THEN 'Approved' WHEN approve_status = 2 THEN 'Rejected' ELSE 'Pending' END as approve_status_name";
        $cordi_status = " ,CASE WHEN coordinator_status = 1 THEN 'Approved' WHEN coordinator_status = 2 THEN 'Rejected' ELSE 'Pending' END as coordinator_status_name";
        $facility_type_qr = " ,CASE WHEN facility_type = 1 THEN 'Recurring' WHEN facility_type = 3 THEN 'Weekly Recurring' ELSE 'Continues' END as facility_type_name";
        $this->db->select("brb.id,brb.facility_id,brb.facility_type,brb.approved_by,CONCAT(u.firstname,' ',u.lastname) as approve_by_name, brb.user_id, brb.date_start, brb.date_end,brb.time_start,brb.time_end,brb.created_at,br.is_approval_flow,br.is_approver_question,brb.coordinator_id,brb.coordinator_status,br.coordinators,br.approvers as approval_on,br.name as facility_name,'" . $arg['reservation_by'] . "' as reservation_by " . $apr_status . " " . $cordi_status . " " . $facility_type_qr . " ");
        $this->db->from("facility_reservations brb");
        $this->db->join("facilities br", "br.id = brb.facility_id");
        // add left in this join #vipin@15Dec2023
        $this->db->join("users u", "u.user_id = brb.approved_by", 'left');
        $this->db->where("brb.deleted_at", NULL);
        $this->db->where("br.deleted_at", NULL);
        $this->db->where("brb.module_id", $arg['module_id']);
        $this->db->where("brb.user_id", $arg['user_id']);
        $this->db->order_by("brb.created_at", "desc");
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        }
        $result = $res->result();
        $data = array();
        foreach ($result as $row) :
            $row->reservation_date = date('d/m/Y', strtotime($row->date_start)) . " - " . date('d/m/Y', strtotime($row->date_end));
            $row->reservation_time = date('h:i A', strtotime($row->time_start)) . " - " . date('h:i A', strtotime($row->time_end));
            if ($row->facility_type == 2) :
                $row->reservation_date = date('d/m/Y', strtotime($row->date_start)) . " " . date('h:i A', strtotime($row->time_start)) . " - " . date('d/m/Y', strtotime($row->date_end)) . " " . date('h:i A', strtotime($row->time_end));
                $row->reservation_time = "";
            endif;

            //#maulik@12Dec2023-get question level approvers if "is_approval_flow" is 1
            /*$row->approvalOn = "";
            if ($row->is_approval_flow) :
                $row->approvalOn = $this->getQuestionLevelApprovers($row->id);
                if(!$row->approvalOn):
                    $row->approvalOn = $this->User->getUsernamesFromIds($row->approval_on);
                endif;
            endif;*/

            //@kiran@30012024-Show approval on my-reservations
            $row->approvalOn = "NA";
            if ($row->is_approval_flow) : //Approval flow enabled
                if ($row->approved_by && $row->approve_status > 0) :
                    $row->approvalOn = $row->approve_by_name;
                endif;
                //@kiran@15022024-question multiple approval
                if ($row->approved_by && $row->approve_status == 0) :
                    $row->approvalOn = $this->User->getUsernamesFromIds($row->approved_by); //Question level approval multiple
                endif;
                //end
                if ($row->approvalOn == "NA") :
                    $row->approvalOn = $this->User->getUsernamesFromIds($row->approval_on); //Facility level approval
                endif;
            endif;
            if ($row->coordinator_id || $row->coordinators) :
                $coordinator_name = $this->User->getUsernamesFromIds($row->coordinator_id ? $row->coordinator_id : $row->coordinators);
                if ($coordinator_name) :
                    $row->coordinator_status_name = $row->coordinator_status_name . " (" . $coordinator_name . ")";
                endif;
            else :
                $row->coordinator_status_name = "NA"; //Not coordinator flow
            endif;
            //End@kiran@30012024-Show coordinator name and status

            $data[] = $row;

        endforeach;
        return $data;
    }

    public function getQuestionLevelApprovers($reservation_id)
    {
        $this->db->select('fqo.approver_id');
        $this->db->from('facility_reservation_answers fra');
        $this->db->join('facility_question_options fqo', 'fqo.id = fra.option_id');
        $this->db->where('fqo.approver_id !=', 0);
        $this->db->where('fra.deleted_at IS NULL');
        $this->db->where('fra.reservation_id', $reservation_id);
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return false;
        }
        return $this->User->getUsernamesFromIds($res->row()->approver_id);
    }

    public function getReservationsApprovalsApi_30012024($arg)
    {
        #add weekly Recurring condtion vipin@12Dec2023
        // $facility_type_qr = " ,CASE WHEN facility_type = 1 THEN 'Recurring' ELSE 'Continues' END as facility_type_name";
        $facility_type_qr = " ,CASE WHEN facility_type = 1 THEN 'Recurring' WHEN facility_type = 3 THEN 'Weekly Recurring' ELSE 'Continues' END as facility_type_name   ";
        $this->db->select("brb.id,brb.facility_id,brb.facility_type,brb.user_id,brb.approved_by,brb.date_start,brb.date_end,brb.time_start,brb.time_end,brb.created_at,brb.approve_status,brb.coordinator_status,brb.coordinator_id,br.name as facility_name  " . $facility_type_qr . "");
        $this->db->from("facility_reservations brb");
        $this->db->join("facilities br", "br.id = brb.facility_id");
        $this->db->where("brb.deleted_at", NULL);
        $this->db->where("br.deleted_at", NULL);

        //commented by vipin@11Apr2023
        // $this->db->where("br.is_approval_flow",1);
        $this->db->where("brb.module_id", $arg['module_id']);

        //Coordinator id available then first priority coordinator @kiran
        $this->db->where("FIND_IN_SET('" . $arg['user_id'] . "',(CASE WHEN br.is_approver_question THEN brb.approved_by WHEN (brb.coordinator_status = 0 OR brb.coordinator_status = 1) THEN brb.coordinator_id WHEN brb.approved_by != 0 THEN brb.approved_by ELSE br.approvers END) ) !=", 0);

        //$this->db->where("brb.approve_status",0);
        $this->db->order_by("brb.created_at", "desc");
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        }
        $result = $res->result();
        $data = array();
        foreach ($result as $kk => $row) :
            if ($row->coordinator_status == 1 && $row->coordinator_id == $arg['user_id']) {
                $row->approve_status = 1;
            }
            $userdata = $this->Sitefunction->fetchData("users", array("user_id" => $row->user_id, "deleted_at" => "0000-00-00 00:00:00"), "user_id,GROUP_CONCAT(firstname,' ',lastname) as name")[0] ?? "";
            $row->reservation_by = $userdata->name ?? "";
            $userdata_approve = $this->Sitefunction->fetchData("users", array("user_id" => $row->approved_by, "deleted_at" => "0000-00-00 00:00:00"), "user_id,GROUP_CONCAT(firstname,' ',lastname) as name")[0] ?? "";
            $row->approved_by = $userdata_approve->name ?? "";
            $row->approve_status_name = "Pending";

            $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " - " . date('d-m-Y', strtotime($row->date_end));
            $row->reservation_time = date('h:i A', strtotime($row->time_start)) . " - " . date('h:i A', strtotime($row->time_end));
            if ($row->facility_type == 2) :
                $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " " . date('h:i A', strtotime($row->time_start)) . " - " . date('d-m-Y', strtotime($row->date_end)) . " " . date('h:i A', strtotime($row->time_end));
                $row->reservation_time = "";
            endif;

            $data[] = $row;
        endforeach;
        return $data;
    }

    /*
    - Created by : @kiran@30012024
    - Approval list api for coordinator and approvers
    - All the code in the function below was created on 30012024.
    */
    public function getReservationsApprovalsApi($arg)
    {

        $user_id = $arg['user_id']; //Login-user

        $this->db->select("brb.id,brb.facility_id,brb.facility_type,brb.user_id,brb.approved_by,brb.date_start,brb.date_end,brb.time_start,brb.time_end,brb.created_at,brb.approve_status,brb.coordinator_status,brb.coordinator_id,br.name as facility_name");
        $this->db->select("CASE WHEN facility_type = 1 THEN 'Recurring' WHEN facility_type = 3 THEN 'Weekly Recurring' ELSE 'Continues' END as facility_type_name");
        $this->db->from("facility_reservations brb");
        $this->db->join("facilities br", "br.id = brb.facility_id");
        $this->db->where("brb.deleted_at", NULL);
        $this->db->where("br.deleted_at", NULL);

        //Approval status 0 means approval action not performed
        //$this->db->where("brb.approve_status",0);

        //If the coordinator has not taken any action, display the booking for approval by the coordinator. If the coordinator has taken any action, such as approving, then the booking goes for approval to the designated approvers. If the approved_by field is populated, only show the booking to the user specified in approved_by; otherwise, display it to all approvers stored in the facility table.
        $this->db->where("FIND_IN_SET('{$user_id}',
            CASE 
                WHEN brb.coordinator_id !=0 AND brb.coordinator_status = 0
                THEN CAST(brb.coordinator_id AS CHAR)
                WHEN brb.coordinator_id = 0 AND brb.coordinator_status = 0 AND br.coordinators !='' AND br.coordinators IS NOT NULL
                THEN CAST(br.coordinators AS CHAR)
                WHEN brb.approved_by != 0 THEN CAST(brb.approved_by AS CHAR)
                ELSE br.approvers
            END) !=", 0);

        //IF not 1 it means booking is auto approved 
        //$this->db->where("br.is_approval_flow",1);

        $this->db->where("brb.module_id", $arg['module_id']);
        $this->db->order_by("brb.created_at", "desc");

        $res = $this->db->get();

        if (!$res->num_rows() > 0) :
            return array();
        endif;

        $result = $res->result();
        $data = array();

        foreach ($result as $row) :

            $userdata = $this->Sitefunction->fetchData("users", array("user_id" => $row->user_id, "deleted_at" => "0000-00-00 00:00:00"), "user_id,GROUP_CONCAT(firstname,' ',lastname) as name")[0] ?? "";
            $row->reservation_by = $userdata->name ?? "";

            $row->approved_by_name = "";
            if ($row->approve_status != 0 && $row->approved_by) :
                $userdata_approve = $this->Sitefunction->fetchData("users", array("user_id" => $row->approved_by, "deleted_at" => "0000-00-00 00:00:00"), "user_id,GROUP_CONCAT(firstname,' ',lastname) as name")[0] ?? "";
                $row->approved_by_name = $userdata_approve->name ?? "";
            endif;

            $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " - " . date('d-m-Y', strtotime($row->date_end));
            $row->reservation_time = date('h:i A', strtotime($row->time_start)) . " - " . date('h:i A', strtotime($row->time_end));
            if ($row->facility_type == 2) : //Continues booking
                $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " " . date('h:i A', strtotime($row->time_start)) . " - " . date('d-m-Y', strtotime($row->date_end)) . " " . date('h:i A', strtotime($row->time_end));
                $row->reservation_time = "";
            endif;

            $row->approve_status_name = "Pending";

            $data[] = $row;

        endforeach;

        return $data;
    }

    public function getReservationsDetailApi($arg)
    {
        // add CONCAT(COALESCE(approvers, '0'),',',COALESCE(coordinators, '0')) AS cor_app_user #vipin@25Apr2023
        $apr_status = ",CASE WHEN approve_status = 1 THEN 'Approved' WHEN approve_status = 2 THEN 'Rejected' ELSE 'Pending' END as approve_status_name";
        $facility_type_qr = " ,CASE WHEN facility_type = 1 THEN 'Recurring' WHEN facility_type = 3 THEN 'Weekly Recurring' ELSE 'Continues' END as facility_type_name";
        $this->db->select("CONCAT(COALESCE(approvers, '0'),',',COALESCE(coordinators, '0')) AS cor_app_user,brb.weekdays,brb.id,brb.resource_id,brb.facility_id,brb.facility_type,brb.user_id,brb.date_start,brb.date_end,brb.time_start,brb.time_end,brb.created_at,brb.approve_status,brb.approved_by,brb.coordinator_id,brb.coordinator_status,brb.coordinator_remark,br.coordinators,br.approvers,br.name as facility_name  " . $facility_type_qr . " " . $apr_status . " ");
        $this->db->from("facility_reservations brb");
        $this->db->join("facilities br", "br.id = brb.facility_id");
        $this->db->where("brb.deleted_at", NULL);
        $this->db->where("br.deleted_at", NULL);
        $this->db->where("brb.id", $arg['reservation_id']);
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return (object) array();
        }
        $row = $res->row();
        $row->is_edit_btn = 0;
        // if user is coordinator or approver
        $c_a_user = explode(',', $row->cor_app_user);
        if (!empty($c_a_user) &&  is_array($c_a_user)) {
            if (in_array($arg['user_id'], $c_a_user)) {
                $row->is_edit_btn = 1;
            }
        }

        $userdata = $this->Sitefunction->fetchData("users", array("user_id" => $row->user_id, "deleted_at" => "0000-00-00 00:00:00"), "user_id,GROUP_CONCAT(firstname,' ',lastname) as name")[0] ?? "";
        $row->reservation_by = $userdata->name ?? "";

        $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " - " . date('d-m-Y', strtotime($row->date_end));
        $row->reservation_time = date('h:i A', strtotime($row->time_start)) . " - " . date('h:i A', strtotime($row->time_end));
        if ($row->facility_type == 2) :
            $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " " . date('h:i A', strtotime($row->time_start)) . " - " . date('d-m-Y', strtotime($row->date_end)) . " " . date('h:i A', strtotime($row->time_end));
            $row->reservation_time = "";
        endif;

        $row->is_apr_rjc_btn = ($row->approve_status == 0) ? 1 : 0;
        $row->is_reopen_apr_btn = ($row->approve_status > 0) ? 1 : 0;
        $row->is_cancel_btn = ($row->approve_status == 0 && $arg['user_id'] == $row->user_id) ? 1 : 0;

        $row->resource_name = "";
        if ($row->resource_id) :
            $row->resource_name = $this->Sitefunction->fetchData("locations", array("location_id" => $row->resource_id), "location_name as resource_name")[0]->resource_name ?? "";
        endif;

        $row->approved_by_name = $this->Sitefunction->fetchData("users", array("user_id" => $row->approved_by), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";

        $answerdata = $this->Sitefunction->fetchData("facility_reservation_answers", array("reservation_id" => $row->id, "deleted_at" => NULL), "question_name,answer");

        //Coordinator data append to answerdata for display in app @kiran
        if ($row->coordinator_id) :
            $coordinator_data = $this->User->getUserdataFromId($row->coordinator_id);
            $coordinator_status_name = $row->coordinator_status == 1 ? 'Approved' : ($row->coordinator_status == 0 ? 'Pending' : 'Rejected');
            array_push($answerdata, (object) array("question_name" => "Coordinator", "answer" => $coordinator_data->name));
            array_push($answerdata, (object) array("question_name" => "Coordinator Status", "answer" => $coordinator_status_name));
            if ($row->coordinator_remark) :
                array_push($answerdata, (object) array("question_name" => "Coordinator Remark", "answer" => $row->coordinator_remark));
            endif;
        endif;

        //@kiran@22032024#checkapproverondetail - Check is approver or coodinator
        if ($arg['is_approvalscreen'] == 1 && $row->is_apr_rjc_btn == 1) :
            if ($row->coordinator_status == 0) :
                if ($row->coordinator_id && $arg['user_id'] != $row->coordinator_id) :
                    $row->is_apr_rjc_btn = 0;
                endif;
                if (!$row->coordinator_id && $row->coordinators && !in_array($arg['user_id'], explode(',', $row->coordinators))) :
                    $row->is_apr_rjc_btn = 0;
                endif;
            endif;
            if ($row->coordinator_status != 0 && $row->approve_status == 0) :
                $approved_by_ex = explode(',', $row->approved_by);
                if ($row->approved_by && !in_array($arg['user_id'], $approved_by_ex)) :
                    $row->is_apr_rjc_btn = 0;
                endif;
                if (!$row->approved_by && $row->approvers && !in_array($arg['user_id'], explode(',', $row->approvers))) :
                    $row->is_apr_rjc_btn = 0;
                endif;
            endif;
        endif;
        //End@kiran@22032024

        $row->answer_object = $answerdata;

        return $row;
    }

    public function getFacilitiesApi($arg)
    {
        $this->db->select("id,name");
        $this->db->where("deleted_at", NULL);
        $this->db->where("FIND_IN_SET('" . $arg['user_id'] . "',users) !=", 0);
        $this->db->where("module_id", $arg['module_id']);
        if ($arg['location_qrcode_id']) :
            $this->db->where("id IN (SELECT form_id FROM resource_assigned_modules WHERE module_id = " . $arg['module_id'] . ")");
        endif;
        $res = $this->db->get("facilities");
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }

    public function checkReservationAlreadyApi($arg) {}

    public function getReservationsCalendarApi($arg)
    {
        $month = date("Y-m", strtotime($arg['date']));
        $this->db->select("fr.id,fr.resource_id,fr.date_start,fr.date_end,fr.time_start,fr.time_end,fr.facility_id,fr.created_at,fr.user_id,fr.approved_by,fr.facility_type,fr.weekdays,fr.approve_status,fr.coordinator_remark,br.name as facility_name,br.approvers,br.is_continuous");
        $this->db->from("facility_reservations fr");
        $this->db->join("facilities br", "br.id = fr.facility_id");
        $this->db->where("fr.deleted_at", NULL);
        $this->db->where("br.deleted_at", NULL);
        $this->db->where("fr.module_id", $arg['module_id']);
        // add `OR FIND_IN_SET('".$arg['user_id']."',(CASE WHEN br.is_approver_question THEN fr.coordinator_id ELSE br.coordinators END))` #vipin@12Dec2023
        $this->db->where("( FIND_IN_SET('" . $arg['user_id'] . "',(CASE WHEN br.is_approver_question THEN fr.approved_by ELSE br.approvers END) ) OR  FIND_IN_SET('" . $arg['user_id'] . "',br.users ) OR FIND_IN_SET('" . $arg['user_id'] . "',(CASE WHEN br.is_approver_question THEN fr.coordinator_id ELSE br.coordinators END)) )");
        //change from current month to month range #vipin@28july2023
        // $this->db->where("MONTH(fr.date_start)",$month);
        // $this->db->where("MONTH(fr.date_start)<=",$month);
        // $this->db->where("MONTH(fr.date_end)>=",$month);

        //change from month range to month range with year #vipin@12Dec2023
        $this->db->where("DATE_FORMAT(fr.date_start, '%Y-%m')<=", $month);
        $this->db->where("DATE_FORMAT(fr.date_end, '%Y-%m')>=", $month);
        //end
        $res = $this->db->get();

        // echo $this->db->last_query();exit();
        if (!$res->num_rows() > 0) {
            return array();
        }
        $result = $res->result();
        // echo "<pre>";print_r($result);exit();
        $data = array();

        foreach ($result as $row) :
            $showWeekdayNumber = explode(',', $row->weekdays);
            $period = $this->createDateRangeArray($row->date_start, $row->date_end);

            $showWeekdays = $this->getWeekDaysName($row->weekdays);
            $daysnames = !empty($showWeekdays) ? explode(",", $showWeekdays) : array();
            foreach ($period as $date) :
                if ($row->facility_type == '3') {
                    /*@Nilesh 05/12/2023*/
                    // $weekdayNumber = date('w', strtotime($date));
                    /*if(!in_array($weekdayNumber, $showWeekdayNumber)){
                        continue;
                    }*/

                    $dateDay = date('l', strtotime($date));
                    if (!in_array($dateDay, $daysnames)) {
                        continue;
                    }
                    /*end*/
                }
                if ($row->is_continuous == 1) {

                    $bk_start = strtotime($row->date_start . ' ' . $row->time_start);
                    $bk_end = strtotime($row->date_end . ' ' . $row->time_end);

                    $time_start1 = $date . ' 08:00:00';
                    $time_end1 = $date . ' 23:59:59';
                    if ($bk_start >= strtotime($time_start1)) {
                        $time_start = $row->date_start . ' ' . $row->time_start;
                    } else {
                        $time_start = $date . ' 08:00:00';
                    }
                    if ($bk_end <= strtotime($time_end1)) {
                        $time_end = $row->date_end . ' ' . $row->time_end;
                    } else {
                        $time_end = $date . ' 23:59:59';
                    }
                } else {
                    $time_start = $date . " " . $row->time_start;
                    $time_end = $date . " " . $row->time_end;
                }
                $shift_start = date("g:iA", strtotime($time_start));
                $shift_start = str_replace(":00", "", $shift_start);
                $shift_start = str_replace("M", "", $shift_start);
                $shift_end = date("g:iA", strtotime($time_end));
                $shift_end = str_replace(":00", "", $shift_end);
                $shift_end = str_replace("M", "", $shift_end);
                $return_object = (object) array("id" => $row->id, "time_start" => $time_start, "time_end" => $time_end, "approve_status" => $row->approve_status, "shift_start" => $shift_start, "shift_end" => $shift_end);
                $return_object->facility_name = $row->facility_name;

                $audit_answers = $this->FacilityModel->reservationAnswerDataCalendar($row->id);

                if ($row->resource_id) :
                    $resource_name = $this->Sitefunction->fetchData("locations", array("location_id" => $row->resource_id), "location_name as resource_name")[0]->resource_name ?? "";
                    $return_object->audit_answers = array_unshift($audit_answers, array("question_name" => "Resource Name", "answer" => $resource_name));
                endif;

                $reservation_by = $this->Sitefunction->fetchData("users", array("user_id" => $row->user_id ?? 0), "GROUP_CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                $return_object->audit_answers = array_unshift($audit_answers, array("question_name" => "Booking By", "answer" => $reservation_by));
                if ($row->approved_by) :
                    $approved_by_name = $this->Sitefunction->fetchData("users", array("user_id" => $row->approved_by), "GROUP_CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    $return_object->audit_answers = array_unshift($audit_answers, array("question_name" => "Approvals", "answer" => $approved_by_name));
                endif;
                //Show Coodinator Remark on schedule calendar
                if ($row->coordinator_remark) :
                    $return_object->audit_answers = array_unshift($audit_answers, array("question_name" => "Coordinator Remark", "answer" => $row->coordinator_remark));
                endif;


                $return_object->is_approval = 0;
                $approvers = $row->approvers ? explode(',', $row->approvers) : array();
                if (($arg['user_id'] == $row->approved_by || in_array($arg['user_id'], $approvers)) && $row->approve_status == 0) {
                    $return_object->is_approval = 1;
                }

                $return_object->audit_answers = $audit_answers;

                $data[] = $return_object;
            endforeach;
        endforeach;
        return $data;
    }
    function reservationAnswerDataCalendar($reservation_id)
    {
        $this->db->select("question_id,question_name,answer");
        $this->db->where("deleted_at", NULL);
        $this->db->where("reservation_id", $reservation_id);
        $this->db->where("question_id IN (SELECT id FROM facility_questions WHERE is_calendar = 1)");
        $res = $this->db->get("facility_reservation_answers");
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }
    function createDateRangeArray($strDateFrom, $strDateTo)
    {
        $aryRange = [];
        $iDateFrom = mktime(1, 0, 0, substr($strDateFrom, 5, 2), substr($strDateFrom, 8, 2), substr($strDateFrom, 0, 4));
        $iDateTo = mktime(1, 0, 0, substr($strDateTo, 5, 2), substr($strDateTo, 8, 2), substr($strDateTo, 0, 4));
        if ($iDateTo >= $iDateFrom) {
            array_push($aryRange, date('Y-m-d', $iDateFrom)); // first entry
            while ($iDateFrom < $iDateTo) {
                $iDateFrom += 86400; // add 24 hours
                array_push($aryRange, date('Y-m-d', $iDateFrom));
            }
        }
        return $aryRange;
    }

    public function checkalreadyReservedApi($arg)
    {

        $this->db->select("id");
        $this->db->where("deleted_at", NULL);
        $this->db->where("approve_status !=", 2);
        $this->db->where("facility_id", $arg['facility_id']);
        if ($arg['facility_type'] == 1) {
            $this->db->where("(date_start <= '" . $arg['date_start'] . "' AND date_end >= '" . $arg['date_end'] . "' AND time_start <= '" . $arg['time_start'] . "' AND time_end >= '" . $arg['time_end'] . "')");
            $this->db->where("facility_type", 1);
        } else if ($arg['facility_type'] == 3) {

            //code Commented @kiran@02022024
            /*$this->db->where("(date_start <= '".$arg['date_start']."' AND date_end >= '".$arg['date_end']."')");
            $this->db->where("facility_type",3);
            $this->db->where_in('weekdays',$arg['WeekDays']);*/

            //@kiran@02022024
            $this->db->where("(
                date_start <= '" . $arg['date_start'] . "'
                AND date_end >= '" . $arg['date_end'] . "'
                AND time_start <= '" . $arg['time_start'] . "'
                AND time_end >= '" . $arg['time_end'] . "'
            )");
            $this->db->where("facility_type", 3);
            if ($arg['WeekDays']) :
                $weekdaysArray = explode(',', $arg['WeekDays']);
                $this->db->group_start();
                foreach ($weekdaysArray as $weekday) :
                    $this->db->or_group_start();
                    $this->db->where('FIND_IN_SET("' . $weekday . '", weekdays)', null, false);
                    $this->db->group_end();
                endforeach;
                $this->db->group_end();
            endif;
            //End

        } else {
            $date_start = $arg['date_start'] . " " . $arg['time_start'];
            $date_end = $arg['date_end'] . " " . $arg['time_end'];
            $this->db->where("((CONCAT(date_start,' ',time_start) BETWEEN '" . $date_start . "' AND '" . $date_end . "') OR (CONCAT(date_end,' ',time_end) BETWEEN '" . $date_start . "' AND '" . $date_end . "'))");
            $this->db->where("facility_type", 2);
        }

        if ($arg['room_question_answer']) {
            $this->db->where("id IN (SELECT reservation_id FROM facility_reservation_answers WHERE question_id = " . $arg['room_question_id'] . " AND answer = '" . $arg['room_question_answer'] . "')");
        }

        if ($arg['is_release_btn']) :
            $this->db->where("is_released", 0);
        endif;

        $res = $this->db->get("facility_reservations");

        //echo $this->db->last_query();die();

        if (!$res->num_rows() > 0) {
            return false;
        }
        return true;
    }

    public function facilityReservationsReport($arg)
    {
        $apr_status = " ,CASE WHEN approve_status = 1 THEN 'Approved' WHEN approve_status = 2 THEN 'Rejected' ELSE 'Pending' END as approve_status_name";
        $facility_type_qr = " ,CASE WHEN facility_type = 1 THEN 'Recurring' ELSE 'Continues' END as facility_type_name";
        $this->db->select("brb.id,brb.user_id,brb.approved_by,brb.facility_id,brb.facility_type,brb.user_id,brb.date_start,brb.date_end,brb.time_start,brb.time_end,brb.created_at,br.name as facility_name," . $apr_status . " " . $facility_type_qr . " ");
        $this->db->from("facility_reservations brb");
        $this->db->join("facilities br", "br.id = brb.facility_id");
        $this->db->where("brb.deleted_at", NULL);
        $this->db->where("br.deleted_at", NULL);
        $this->db->where("brb.module_id", $arg['module_id']);
        $this->db->order_by("brb.created_at", "desc");
        if ($arg['searchValue']) {
            $this->db->where("(brb.facility_type_name LIKE '%" . $arg['searchValue'] . "%' OR br.facility_name LIKE '%" . $arg['searchValue'] . "%')");
        }
        if ($arg['is_limit']) {
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
        if ($arg['is_total']) {
            return count($result);
        }
        $data = array();
        foreach ($result as $row) :

            $row->requested_by = $this->Sitefunction->fetchData("users", array("user_id" => $row->user_id), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
            $row->approved_by = $this->Sitefunction->fetchData("users", array("user_id" => $row->approved_by), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";

            $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " - " . date('d-m-Y', strtotime($row->date_end));
            $row->reservation_time = date('h:i A', strtotime($row->time_start)) . " - " . date('h:i A', strtotime($row->time_end));
            if ($row->facility_type == 2) :
                $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " " . date('h:i A', strtotime($row->time_start)) . " - " . date('d-m-Y', strtotime($row->date_end)) . " " . date('h:i A', strtotime($row->time_end));
                $row->reservation_time = "";
            endif;

            $row->hours_total = "";
            if ($row->facility_type == 1) :
                $arg_diff = (object)array("date_start" => $row->date_start, "date_end" => $row->date_end, "time_start" => $row->time_start, "time_end" => $row->time_end);
                $row->hours_total = $this->getHoursBookings($arg_diff);
            endif;

            $row->answer = $this->roomQuestionAnswer(array("reservation_id" => $row->id));

            $data[] = $row;

        endforeach;

        return $data;
    }

    function roomQuestionAnswer($arg)
    {
        $query = $this->db->query("SELECT answer FROM facility_reservation_answers WHERE reservation_id = " . $arg['reservation_id'] . " AND question_id IN (SELECT id FROM facility_questions WHERE is_room_question = 1 AND deleted_at IS NULL)");
        return $query->num_rows() > 0 ? $query->row()->answer : "";
    }

    function getHoursBookings($arg)
    {
        $query = $this->db->query('SELECT ( HOUR(TIMEDIFF("' . $arg->time_end . '", "' . $arg->time_start . '")) ) * ( datediff("' . $arg->date_end . '", "' . $arg->date_start . '") + 1) as total');
        return $query->num_rows() > 0 ? $query->row()->total . " Hours" : "";
    }

    function daysCount($arg)
    {
        $date_start = strtotime($arg->date_start);
        $date_end = strtotime($arg->date_end);
        $datediff = $date_end - $date_start;
        return round($datediff / (60 * 60 * 24));
    }
    function timeDiffHours($arg)
    {
        $date_start = strtotime($arg->time_start);
        $date_end = strtotime($arg->time_end);
        $difference = round(abs($date_end - $date_start) / 3600, 2);
        return $difference;
    }

    public function notificationToApprover($arg)
    {

        $approver_data = $this->Sitefunction->fetchData("users", array("user_id" => $arg->approved_by), "company_id,user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,email,is_email_notification,is_push_notification")[0] ?? "";

        if (!$approver_data) {
            return;
        }

        $facility_data = $this->Sitefunction->fetchData("facilities", array("id" => $arg->facility_id), "id,name")[0] ?? "";

        $reservation_data = $arg->reservation_data;
        $start = date('d/m/Y', strtotime($reservation_data->date_start)) . " - " . date('h:i A', strtotime($reservation_data->time_start));
        $end = date('d/m/Y', strtotime($reservation_data->date_end)) . " - " . date('h:i A', strtotime($reservation_data->time_end));

        if ($approver_data->is_push_notification == 1) {
            $subject = "Booking of " . $facility_data->name . " has been requested for " . $start . " to " . $end;
            $message = $subject;
            $insert_noti = array("sender_id" => $arg->user_id, "receiver_id" => $approver_data->user_id, "subject" => $subject, "message" => $message, "type" => 'facility_reservations_approval', "module_id" => $arg->module_id);
            if ($approver_data->device_android) {
                $this->NotificationModel->Android($approver_data->device_android, $message);
                $this->NotificationModel->storeNotification($insert_noti);
            }
            if ($approver_data->device_iphone) {
                $this->NotificationModel->Iphone($approver_data->device_iphone, $message);
                $this->NotificationModel->storeNotification($insert_noti);
            }
        }
        // if($approver_data->email && $approver_data->is_email_notification == 1){
        //     $subject = "Facility Reservation : Booking of ".$facility_data->name." has been requested for ".$start." to ".$end;
        //     $message = "";
        //     $message .="<p>Dear ".$approver_data->name."</p>";
        //     $message .= "<p>Booking of ".$facility_data->name." has been requested for date & time.</p>";
        //     $message .="<p>Requested by : ".$arg->name."</p>";
        //     $message .="<p>Facility Name : ".$facility_data->name."</p>";
        //     $message .="<p>Click below to approve</p>";
        //     $message .="<p><a href='".site_url()."admin/facilities/web/reservations/approvals'>".site_url()."admin/facilities/web/reservations/approvals</a></p>";
        //     $res = $this->EmailModel->sendEmail($approver_data->email,null,$subject,$message);
        //     if($res):
        //         $arg_lg = array("company_id"=>$approver_data->company_id,"module_id"=>$arg->module_id,"email_id"=>$approver_data->email,"type"=>"facility_reservations_approval","success_flag"=>1);
        //         $this->EmailModel->storeEmailLog($arg_lg);
        //     endif;
        // }
    }

    public function notificationToRequestor($arg)
    {

        $requestor_data = $this->Sitefunction->fetchData("users", array("user_id" => $arg->requested_by), "company_id,user_id,email,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,is_email_notification,is_push_notification")[0] ?? "";
        if (!$requestor_data) {
            return;
        }

        $facility_data = $this->Sitefunction->fetchData("facilities", array("id" => $arg->facility_id), "id,name")[0] ?? "";

        $reservation_data = $arg->reservation_data;
        $start = date('d/m/Y', strtotime($reservation_data->date_start)) . " - " . date('h:i A', strtotime($reservation_data->time_start));
        $end = date('d/m/Y', strtotime($reservation_data->date_end)) . " - " . date('h:i A', strtotime($reservation_data->time_end));

        if ($requestor_data->is_push_notification == 1) {
            $subject = "Request for Booking of " . $facility_data->name . " has been " . $arg->approve_status_name . " for " . $start . " to " . $end;
            $message = $subject;
            $insert_noti = array("sender_id" => $arg->user_id, "receiver_id" => $requestor_data->user_id, "subject" => $subject, "message" => $message, "type" => 'facility_reservations_approved', "module_id" => $arg->module_id);
            if ($requestor_data->device_android) {
                $this->NotificationModel->Android($requestor_data->device_android, $message);
                $this->NotificationModel->storeNotification($insert_noti);
            }
            if ($requestor_data->device_iphone) {
                $this->NotificationModel->Iphone($requestor_data->device_iphone, $message);
                $this->NotificationModel->storeNotification($insert_noti);
            }
        }

        if ($requestor_data->email && $requestor_data->is_email_notification == 1) {
            //add approver email in cc #vipin @09june2023
            $approver_data = $this->db->get_where('users', array('user_id' => $arg->user_id, 'is_email_notification' => 1))->row();
            $approver_cc = !empty($approver_data->email) ? $approver_data->email : null;

            $subject = "Request for Booking of " . $facility_data->name . " has been " . $arg->approve_status_name . " for " . $start . " to " . $end;
            $message = "";
            $message .= "<p>Dear " . $requestor_data->name . "</p>";
            $message .= "<p>" . $subject . "</p>";
            $message .= "<p>Approved by : " . $arg->name . "</p>";
            if ($arg->approve_status == 2) {
                $message .= "<p>Rejected by : " . $arg->name . "</p>";
            }
            $message .= "<p>Facility Name : " . $facility_data->name . "</p>";
            /*
            @Nilesh @16/11/2023
            $res = $this->EmailModel->sendEmailV($requestor_data->email,$subject,$message,$approver_cc);
            if($res):
                $arg_lg = array("company_id"=>$requestor_data->company_id,"module_id"=>$arg->module_id,"email_id"=>$requestor_data->email,"type"=>"facility_reservations_approved","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
            endif;*/
        }
    }

    public function getLockedDates($arg)
    {
        $this->db->where("module_id", $arg['module_id']);
        $res = $this->db->get("facility_locked_dates");
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }

    public function getLockedDatesApi($arg)
    {
        $this->db->select("locked_date");
        $this->db->where("module_id", $arg['module_id']);
        $this->db->where("DATE_FORMAT(locked_date,'%Y-%m') = '" . $arg['date'] . "'");
        $res = $this->db->get("facility_locked_dates");
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }

    public function getRoomQuestionOptions($arg)
    {
        $this->db->select("name,question_id");
        $this->db->where("question_id IN (SELECT id FROM facility_questions WHERE is_room_question = 1 AND deleted_at IS NULL AND facility_id IN (SELECT id FROM facilities WHERE module_id = " . $arg['module_id'] . " ))");
        $res = $this->db->get("facility_question_options");
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }

    /* Form report*/
    public function formReportBookings($arg)
    {
        $apr_status = " ,CASE WHEN approve_status = 1 THEN 'Approved' WHEN approve_status = 2 THEN 'Rejected' ELSE 'Pending' END as approve_status_name";
        $this->db->select("brb.id,brb.user_id,brb.approved_by,brb.facility_id,brb.facility_type,brb.approve_status,brb.user_id,brb.date_start,brb.date_end,brb.time_start,brb.time_end,brb.is_released,brb.created_at " . $apr_status . " ");
        $this->db->from("facility_reservations brb");
        $this->db->where("brb.deleted_at", NULL);
        $this->db->where("brb.module_id", $arg['module_id']);
        $this->db->order_by("brb.created_at", "desc");
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        }
        $result = $res->result();

        foreach ($result as $row) :

            $row->requested_by = $this->Sitefunction->fetchData("users", array("user_id" => $row->user_id), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
            $row->approved_by = $this->Sitefunction->fetchData("users", array("user_id" => $row->approved_by), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";

            $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " - " . date('d-m-Y', strtotime($row->date_end));
            $row->reservation_time = date('h:i A', strtotime($row->time_start)) . " - " . date('h:i A', strtotime($row->time_end));

            if ($row->facility_type == 2) :
                $row->reservation_date = date('d-m-Y', strtotime($row->date_start)) . " " . date('h:i A', strtotime($row->time_start)) . " - " . date('d-m-Y', strtotime($row->date_end)) . " " . date('h:i A', strtotime($row->time_end));
                $row->reservation_time = "";
            endif;

            $row->is_release_btn = ($row->approve_status == 1 && $arg['is_release_btn'] && !$row->is_released && $row->date_end >= date('Y-m-d')) ? 1 : 0;

            $data[] = $row;

        endforeach;

        return $data;
    }
    /*end*/

    /*@kiran Created for booking report return room questions*/
    public function bookingReportRooms($room_question_id)
    {
        $this->db->select("name,question_id");
        $this->db->where("question_id", $room_question_id);
        $res = $this->db->get("facility_question_options");
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }
    /* @kiran Created for return room question date wise booking time*/
    public function getBookingReportDateBooking($arg)
    {
        $this->db->select("time_start,time_end");
        $this->db->where("facility_type", 1);
        $this->db->where("deleted_at", null);
        $this->db->where("facility_id", $arg->facility_id);
        $this->db->where("id IN (SELECT reservation_id FROM facility_reservation_answers WHERE question_id = " . $arg->room_question_id . ")");
        $this->db->where("('" . $arg->date . "' BETWEEN date_start AND date_end)");
        $res = $this->db->get("facility_reservations");
        if (!$res->num_rows() > 0) {
            return false;
        }
        $data = $res->row();
        $data->time_start = date("h:i A", strtotime($data->time_start));
        $data->time_end = date("h:i A", strtotime($data->time_end));
        $data->time_booking = $data->time_start . " - " . $data->time_end;
        return $data;
    }

    /*  Mail to coodinator
    *      
    *   This function is used to send mail to the coordinator related booking created on Booking Module.
    *   
    *   Created By: Vipin
    *   Created On: 26 April 2023
    */
    public function mailToCoordinator($arg)
    {

        $coordinator_data = $this->Sitefunction->fetchData("users", array("user_id" => $arg->coordinator_id), "company_id,user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,email,is_email_notification,is_push_notification")[0] ?? "";
        $approver_data = $this->Sitefunction->fetchData("users", array("user_id" => $arg->approver_id), "company_id,user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,email,is_email_notification,is_push_notification")[0] ?? "";
        if (!$coordinator_data) {
            return;
        }

        $facility_data = $this->Sitefunction->fetchData("facilities", array("id" => $arg->facility_id), "id,name")[0] ?? "";

        $reservation_data = $arg->reservation_data;
        $start = date('d/m/Y', strtotime($reservation_data->date_start)) . " - " . date('h:i A', strtotime($reservation_data->time_start));
        $end = date('d/m/Y', strtotime($reservation_data->date_end)) . " - " . date('h:i A', strtotime($reservation_data->time_end));

        if ($coordinator_data->email && $coordinator_data->is_email_notification == 1) {

            $module_data = $this->db->get_where('modules', array('module_id' => $arg->module_id))->row();
            $subject = "Facility Reservation : Booking of " . $facility_data->name . " has been requested for " . $start . " to " . $end;
            if (!empty($module_data->mail_subject)) {
                $subject = $module_data->mail_subject;
            }
            $message = "";
            $message .= "<p>Dear Team,</p>";
            $message .= "<p>Please find the below details of booking :-</p>";
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Start Date : " . $start . "</p>";
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'>End Date : " . $end . "</p>";
            foreach ($arg->answer_json_array as $key => $value) {
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>" . $value->name . " : " . $value->answer . "</p>";
            }
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Name of Requester : " . $arg->name . "</p>";
            if (!empty($coordinator_data->name)) {
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Name of Coordinator : " . $coordinator_data->name . "</p>";
            }
            if (!empty($approver_data->name)) {
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Name of Approver : " . $approver_data->name . "</p>";
            }
            $res = $this->EmailModel->sendEmailV($coordinator_data->email, $subject, $message);
            if ($res) :
                $arg_lg = array("company_id" => $approver_data->company_id, "module_id" => $arg->module_id, "email_id" => $approver_data->email, "type" => "facility_reservations_approval", "success_flag" => 1);
                $this->EmailModel->storeEmailLog($arg_lg);
            endif;
        }
    }


    public function getWeekDaysName($weekdays)
    {
        if (!empty($weekdays)) {
            $weekDayNameArray = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
            $weekdaysarray = explode(',', $weekdays);
            // echo "<pre>";print_r($weekdaysarray);exit();
            foreach ($weekdaysarray as $value) {
                $getWeekDayNameArray[] = $weekDayNameArray[$value - 1];
            }
            return implode(',', $getWeekDayNameArray);
        }
        return '';
    }


    /*  Mail to Approver
    *      
    *   This function is used to send mail to the approver related booking created on Booking Module.
    *   
    *   Created By: Vipin
    *   Created On: 26 April 2023
    */
    public function mailToApprover($arg)
    {
        // echo "<pre>";print_r($arg);exit();
        $reservation_data = $arg->reservation_data;
        if (!empty($arg->approved_by)) {
            $approve_by = $arg->approved_by;
        } else {
            $approve_by = $reservation_data->approved_by;
        }


        $approve_status_name = $reservation_data->approve_status_name ?? "";

        $start = date('d/m/Y', strtotime($reservation_data->date_start)) . " - " . date('h:i A', strtotime($reservation_data->time_start));
        $end = date('d/m/Y', strtotime($reservation_data->date_end)) . " - " . date('h:i A', strtotime($reservation_data->time_end));
        $approver_data = $this->Sitefunction->fetchData("users", array("user_id" => $approve_by), "company_id,user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,email,is_email_notification,is_push_notification")[0] ?? "";
        // echo "<pre>";print_r($approver_data);exit();
        if (!empty($reservation_data->coordinator_id)) {

            $coordinator_data = $this->Sitefunction->fetchData("users", array("user_id" => $reservation_data->coordinator_id), "company_id,user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,email,is_email_notification,is_push_notification")[0] ?? "";
        }
        $requestor_data = $this->Sitefunction->fetchData("users", array("user_id" => $reservation_data->user_id), "company_id,user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,email,is_email_notification,is_push_notification")[0] ?? "";

        // && $approver_data->is_email_notification == 1
        if ($requestor_data->email) {

            $module_data = $this->db->get_where('modules', array('module_id' => $reservation_data->module_id))->row();
            $facility_data = $this->Sitefunction->fetchData("facilities", array("id" => $reservation_data->facility_id), "id,name,users,email_notification_users")[0] ?? "";

            //@kiran@7-6-2023 add facility users as CC
            $facility_user_emails_cc = null;
            if ($facility_data->users) :
                $fac_usrq = $this->db->query("SELECT GROUP_CONCAT(email) as email_ids FROM users WHERE user_id IN (" . $facility_data->users . ") AND deleted_at = '0000-00-00 00:00:00' AND is_email_notification = 1");
                $facility_user_emails_cc = $fac_usrq->num_rows() > 0 ? $fac_usrq->row()->email_ids : null;
            endif;
            //end

            /*Nilesh @17/11/2023*/
            $cc_user_noti_email = null;
            if ($facility_data->email_notification_users) :
                $fac_noti_usrq = $this->db->query("SELECT GROUP_CONCAT(email) as email_ids FROM users WHERE user_id IN (" . $facility_data->email_notification_users . ") AND deleted_at = '0000-00-00 00:00:00' AND is_email_notification = 1");
                $cc_user_noti_email = $fac_noti_usrq->num_rows() > 0 ? $fac_noti_usrq->row()->email_ids : null;
            endif;

            $answer_json_array = $this->db->get_where('facility_reservation_answers', array('reservation_id' => $reservation_data->id, 'deleted_at' => null))->result();

            $subject = "Facility Reservation : Booking of " . $facility_data->name . " has been requested for " . $start . " to " . $end;
            if (!empty($module_data->mail_subject)) {
                $subject = $module_data->mail_subject;
            }
            $message = "";
            $message .= "<p>Dear Team,</p>";
            $message .= "<p>Please find the below details of booking :-</p>";
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Start Date : " . $start . "</p>";
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'>End Date : " . $end . "</p>";

            foreach ($answer_json_array as $key => $value) {
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>" . $value->question_name . " : " . $value->answer . "</p>";
            }
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Name of Requester : " . $requestor_data->name . "</p>";
            if (!empty($coordinator_data->name)) {
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Name of Coordinator : " . $coordinator_data->name . "</p>";
            }
            if (!empty($approver_data->name)) {
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Name of Approver : " . $approver_data->name . "</p>";
            }
            if ($approve_status_name) {
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Approved Status : " . $approve_status_name . "</p>";
            }

            // $url = site_url('admin/facilities/web/reservations/approvals');
            // $message .="<p style='margin-bottom:2px; margin-top:2px;'><a href='".$url."' target='_blank' >Click here to approve</a></p>";

            $cc_emails_ids = null;
            if ($approver_data->email) {
                $myArray = $cc_user_noti_email != null ? explode(",", $cc_user_noti_email) : array();
                $myArray[] = $approver_data->email;
                $cc_emails_ids = implode(",", $myArray);
            } else {
                $cc_emails_ids = $cc_user_noti_email;
            }
            // $cc_user_noti_email
            $arg_array = (object) array("email" => $requestor_data->email, "subject" => $subject, "message" => $message, "cc" => $cc_emails_ids ?? null);
            $res = $this->EmailModel->sendMailNew($arg_array);
            if ($res) :
                $arg_lg = array("company_id" => $approver_data->company_id, "module_id" => $arg->module_id, "email_id" => $requestor_data->email, "type" => "facility_reservations_approval", "success_flag" => 1);
                $this->EmailModel->storeEmailLog($arg_lg);
            endif;
        }
    }

    /*@Nilesh @10/11/2023*/
    public function mailToApproverOrCoordinator($reservation_data)
    {
        $approve_by = !empty($reservation_data->approved_by) && is_string($reservation_data->approved_by) ? array_filter(explode(',', $reservation_data->approved_by)) : []; //@kiran@27032024-Question level multiple approval
        $coordinator_id = !empty($reservation_data->coordinator_id) ? (array)$reservation_data->coordinator_id : [];
        $requestor_id = $reservation_data->user_id ?? "";

        //@kiran@21032024#bookingmailissue - Mail issue on bm module
        $approvers_ids = $reservation_data->approvers_ids ?? "";
        $coordinator_ids = $reservation_data->coordinator_ids ?? "";
        if (empty($approve_by)) {
            $approve_by = !empty($approvers_ids) ? $approvers_ids : [0];
        }
        if (empty($coordinator_id)) {
            $coordinator_id = !empty($coordinator_ids) ? $coordinator_ids : [0];
        }
        //end

        $start = date('d/m/Y', strtotime($reservation_data->date_start)) . " - " . date('h:i A', strtotime($reservation_data->time_start));
        $end = date('d/m/Y', strtotime($reservation_data->date_end)) . " - " . date('h:i A', strtotime($reservation_data->time_end));
        // approver data
        //@maulik@21032024#bookingmailissue - Mail issue on bm module

        //@kiran@27032024-Question level multiple approval
        $approver_name_ar = [];
        $coordinator_name_ar = [];
        //End

        if ($reservation_data->approve_status != 1) {
            $emails_ids = array();
            foreach ($approve_by as $approver_id) {
                $approver_data = $this->Sitefunction->fetchData("users", array("user_id" => $approver_id), "company_id,user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,email,is_email_notification,is_push_notification")[0] ?? "";
                if ($approver_data->email && $approver_data->is_email_notification == 1) {
                    $emails_ids[] = $approver_data->email;
                    $approver_name_ar[] = $approver_data->name;
                }
            }

            // coordinator data
            foreach ($coordinator_id as $coordinatorId) {
                $coordinator_data = $this->Sitefunction->fetchData("users", array("user_id" => $coordinatorId), "company_id,user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,email,is_email_notification,is_push_notification")[0] ?? "";
                if ($coordinator_data->email && $coordinator_data->is_email_notification == 1) {
                    $emails_ids[] = $coordinator_data->email;
                    $coordinator_name_ar[] = $coordinator_data->name;
                }
            }
        }
        //end
        // echo '<pre>';print_r($emails_ids); echo '</pre>';exit;
        // echo '<pre>';print_r($emails_ids); echo '</pre>';exit;
        $requestor_data = $this->Sitefunction->fetchData("users", array("user_id" => $requestor_id), "company_id,user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,email,is_email_notification,is_push_notification")[0] ?? "";
        $cc_email = null;
        if ($requestor_data->email && $requestor_data->is_email_notification == 1) {
            $cc_email = $requestor_data->email;
            //@kiran@21032024#bookingmailissue - Mail issue on bm module
            if (empty($emails_ids)) {
                $emails_ids = $cc_email;
            }
            //End
        }
        if (!empty($emails_ids)) {

            $module_data = $this->db->get_where('modules', array('module_id' => $reservation_data->module_id))->row();
            $facility_data = $this->Sitefunction->fetchData("facilities", array("id" => $reservation_data->facility_id), "id,name,users")[0] ?? "";

            $answer_json_array = $this->db->get_where('facility_reservation_answers', array('reservation_id' => $reservation_data->id, 'deleted_at' => null))->result();

            $subject = "Facility Reservation : Booking of " . $facility_data->name . " has been requested for " . $start . " to " . $end;
            if (!empty($module_data->mail_subject)) {
                $subject = $module_data->mail_subject;
            }

            $message = "";
            $message .= "<p>Dear Team,</p>";
            $message .= "<p>Please find the below details of booking :-</p>";
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Start Date : " . $start . "</p>";
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'>End Date : " . $end . "</p>";

            //@kiran@27032024-add weekdays name
            if ($reservation_data->weekdays):
                $getWeekDaysName = $this->getWeekDaysName($reservation_data->weekdays);
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>WeekDays : " . $getWeekDaysName . "</p>";
            endif;
            //End

            foreach ($answer_json_array as $key => $value) {
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>" . $value->question_name . " : " . $value->answer . "</p>";
            }
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Name of Requester : " . $requestor_data->name . "</p>";
            if (!empty($coordinator_name_ar)) {
                $coordinator_name_im = implode(', ', $coordinator_name_ar); //@kiran@27032024-Question level multiple approval
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Name of Coordinator : " . $coordinator_name_im . "</p>";
            }
            if (!empty($approver_name_ar)) {
                $approver_name_im = implode(', ', $approver_name_ar); //@kiran@27032024-Question level multiple approval
                $message .= "<p style='margin-bottom:2px; margin-top:2px;'>Name of Approver : " . $approver_name_im . "</p>";
            }
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'> Click here to approve</p>";

            $url = site_url() . '/admin/facilities/web/reservations/approvals/detail/' . $reservation_data->id;
            $message .= "<p style='margin-bottom:2px; margin-top:2px;'><a href='" . $url . "' target='_blank' rel='noopener noreferrer' >" . $url . "</a></p>";

            $ids = implode(",", $emails_ids);
            $arg_array = (object) array("email" => $ids, "subject" => $subject, "message" => $message, "cc" => $cc_email);
            $res = $this->EmailModel->sendMailNew($arg_array);
            if ($res) :
                if (!empty($emails_ids[0])) {
                    $arg_lg = array("company_id" => $approver_data->company_id, "module_id" => $reservation_data->module_id, "email_id" => $emails_ids[0], "type" => "facility_reservations_approval", "success_flag" => 1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                }
                if (!empty($emails_ids[1])) {
                    $arg_lg = array("company_id" => $approver_data->company_id, "module_id" => $reservation_data->module_id, "email_id" => $emails_ids[1], "type" => "facility_reservations_approval", "success_flag" => 1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                }
            endif;
        }
    }
    public function get_question_data($reservation_id)
    {
        $res = $this->db->query("SELECT ans.id,ans.question_name,ans.answer,fs.is_calendar FROM facility_reservation_answers AS ans JOIN facility_questions AS fs ON fs.id = ans.question_id WHERE fs.is_calendar = 1 AND fs.deleted_at IS NULL AND ans.reservation_id = " . $reservation_id);
        return $res->num_rows() > 0 ? $res->result() : array();
    }
    /*@Nilesh @01/12/2023*/
    public function getReservationsTableData($arg)
    {
        $filter_date = explode('-', $arg['date']);
        $this->db->select("fr.id,fr.resource_id,fr.date_start,fr.date_end,fr.time_start,fr.time_end,fr.facility_id,fr.created_at,fr.user_id,fr.approved_by,fr.facility_type,fr.weekdays,fr.approve_status,fr.coordinator_remark,br.name as facility_name,br.approvers,br.is_continuous");
        $this->db->from("facility_reservations fr");
        $this->db->join("facilities br", "br.id = fr.facility_id");
        $this->db->where("fr.deleted_at", NULL);
        $this->db->where("br.deleted_at", NULL);
        $this->db->where("fr.module_id", $arg['module_id']);
        $this->db->where("( FIND_IN_SET('" . $arg['user_id'] . "',(CASE WHEN br.is_approver_question THEN fr.approved_by ELSE br.approvers END) ) OR  FIND_IN_SET('" . $arg['user_id'] . "',br.users ) )");
        $this->db->where("MONTH(fr.date_start)<=", $filter_date['0']);
        $this->db->where("MONTH(fr.date_end)>=", $filter_date['0']);
        $this->db->where("YEAR(fr.date_start)", $filter_date['1']);
        //end
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        }
        $result = $res->result();

        $data = array();

        foreach ($result as $row) :
            $showWeekdayNumber = $row->weekdays ? explode(',', $row->weekdays) : array();
            $period = $this->createDateRangeArray($row->date_start, $row->date_end);
            foreach ($period as $date) :
                if ($row->facility_type == '3') {
                    $weekdayNumber = date('w', strtotime($date));
                    if (!in_array($weekdayNumber, $showWeekdayNumber)) {
                        continue;
                    }
                }
                if ($row->is_continuous == 1) {

                    $bk_start = strtotime($row->date_start . ' ' . $row->time_start);
                    $bk_end = strtotime($row->date_end . ' ' . $row->time_end);

                    $time_start1 = $date . ' 08:00:00';
                    $time_end1 = $date . ' 23:59:59';
                    if ($bk_start >= strtotime($time_start1)) {
                        $time_start = $row->date_start . ' ' . $row->time_start;
                    } else {
                        $time_start = $date . ' 08:00:00';
                    }
                    if ($bk_end <= strtotime($time_end1)) {
                        $time_end = $row->date_end . ' ' . $row->time_end;
                    } else {
                        $time_end = $date . ' 23:59:59';
                    }
                } else {
                    $time_start = $date . " " . $row->time_start;
                    $time_end = $date . " " . $row->time_end;
                }
                $return_object = (object) array("id" => $row->id, "time_start" => $time_start, "time_end" => $time_end, "approve_status" => $row->approve_status);
                $return_object->facility_name = $row->facility_name;

                $audit_answers = $this->FacilityModel->reservationAnswerDataCalendar($row->id);
                $reservation_by = $this->Sitefunction->fetchData("users", array("user_id" => $row->user_id ?? 0), "GROUP_CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                $return_object->reservation_by = $reservation_by ?? "";
                if ($row->approved_by) :
                    $approved_by_name = $this->Sitefunction->fetchData("users", array("user_id" => $row->approved_by), "GROUP_CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    $return_object->approved_by = $approved_by_name ?? "";
                endif;
                //Show Coodinator Remark on schedule calendar
                $return_object->coordinator_remark = $row->coordinator_remark ?? "";
                $return_object->is_approval = 0;
                $approvers = $row->approvers ? explode(',', $row->approvers) : array();
                if (($arg['user_id'] == $row->approved_by || in_array($arg['user_id'], $approvers)) && $row->approve_status == 0) {
                    $return_object->is_approval = 1;
                }

                $return_object->audit_answers = $audit_answers;

                $data[] = $return_object;
            endforeach;
        endforeach;
        return $data;
    }
    /*end*/
    public function getSelectedUsers($userids)
    {
        $this->db->select("user_id as id,CONCAT(firstname,' ',lastname) as name");
        $this->db->from("users");
        $this->db->where_in("user_id", explode(",", $userids));
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : array();
    }
}
