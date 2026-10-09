<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FormViaFormScheduleController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormScheduleModel');
        $this->load->model('FormViaFormMainModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        //   error_reporting(-1);
        //  ini_set('display_errors', 1);
    }

    public function scheduleCreate($fvf_main_form_id)
    {
        // @Nilesh@12052025##- get theme type new ui or old ui
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);

        $screen_type = $this->input->get("type");

        $fvf_schedule_id = $this->input->get("id");
        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        if (!$formdata) {
            redirect("admin/dashboard/form_via_form?module_id=" . $this->module_id);
        }

        if ($fvf_schedule_id) {
            $editdata = $this->Sitefunction->getIdWiseData("form_via_form_schedules", "fvf_schedule_id", $fvf_schedule_id);
            $data['edit_data'] = $editdata;
            $data['id'] = $fvf_schedule_id;
        }

        $data['shift_data'] = $this->SitefunctionIot->get_data_by_id("tbl_shift", "module_id", $this->module_id, "*", array("deleted_at" => "0000-00-00 00:00:00"), "shift_id", "ASC");
        // echo "<pre>";print_r($data['shift_data']);exit();

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "fvf_main_form_id" => $fvf_main_form_id);
        $array_arg['assigned_users'] = $formdata ? $formdata->assigned_users : "";
        $userlist = $this->FormViaFormScheduleModel->getUserListForSCheduleFvF($array_arg);

        if (!$fvf_schedule_id):
            $sort_order = isset($_POST['sort_order']) ? $_POST['sort_order'] : 'asc';
            $listdata = $this->FormViaFormScheduleModel->getScheduleListFvF($array_arg, $sort_order);
            $fvf_main_areas = $formdata->fvf_main_areas ? explode(',', $formdata->fvf_main_areas) : array();
            $array_check = array("field" => "department_id", "value" => $fvf_main_areas);
            $data['arealist'] = $this->Sitefunction->fetchDataWhereIn("departments", $array_check);
            $data['listdata'] = $listdata;
        endif;

        $data['userlist'] = $userlist;
        $data['formdata'] = $formdata;
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['screen_type'] = $screen_type ?? "";

        if(isset($selected_theme) && $selected_theme == 2){
            $this->load->view("form_via_form/schedule/schedule_list", $data);
        }else{
            $this->load->view("form_via_form/schedule/schedule_list_old", $data);
        }

    }

    public function scheduleStore()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        $fvfOverdueReminderUsers = $this->input->post("fvf_overdue_reminder_users");

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);
        
        $fvf_schedule_type = $this->input->post("fvf_schedule_type");
        $fvf_schedule_users = $this->input->post("fvf_schedule_users");
        $fvf_overdue_reminder_users = $fvfOverdueReminderUsers ? (trim(implode(',', $fvfOverdueReminderUsers), ',')) : '';
        $fvf_schedule_startdate = $this->input->post("fvf_schedule_startdate");
        $fvf_schedule_enddate = $this->input->post("fvf_schedule_enddate");
        $fvf_schedule_frequency = $this->input->post("fvf_schedule_frequency");
        $fvf_schedule_frequency_days = $this->input->post("fvf_schedule_frequency_days");
        $fvf_schedule_frequency_daily = $this->input->post("fvf_schedule_frequency_daily");
        $is_allow_once = $this->input->post("is_allow_once");
        $is_not_planned = $this->input->post("is_not_planned");
        $is_overdue_reminder = $this->input->post("is_overdue_reminder");
        $is_allow_previous_day_schedule = $this->input->post("is_allow_previous_day_schedule");
        $area_id = $this->input->post("area_id");
        $resource_id = $this->input->post("resource_id");
        $subresource_id = $this->input->post("subresource_id");
        $id = $this->input->post("id");
        $is_ajax_edit = $this->input->post("is_ajax_edit");
        $shift_id = $this->input->post("shift_id");
        //@maulik@12072024 - schedule description
        $schedule_description = $this->input->post("schedule_description");
        // @maulik@22112024 - ##schedulejsondata
        $schedule_json_data = $this->input->post("schedule_json_data");

        //@kiran@05112025#scheduledayselection - 397874
        $active_days_selection = $this->input->post("active_days_selection");
        if (!empty($active_days_selection) && is_array($active_days_selection)) {
            $active_days_selection = implode(',', $active_days_selection);
        } else {
            $active_days_selection = '';
        }
        //end@kiran@05112025#scheduledayselection

        //@kiran@06032025 - Improvement : QA Server : After adding Schedule from bulk upload, we need a validation for schedule node whether it is present in the flowy or not
        $isScheduleIcon = $this->FormViaFormScheduleModel->isScheduleIconAvailable(['fvf_main_form_id'=>$fvf_main_form_id]);
        if(!$isScheduleIcon){
            $this->redirectWithScheduleFormError('The schedule functionality is not available for this checksheet.');
        }

        //@kiran@03122024 - validated selected module before storing data schedule create
        $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "module_id");
        if ($formData && $this->module_id != $formData->module_id) {
            $this->redirectWithScheduleFormError('Something went wrong. Please select a valid workflow to update for the current module');
        }

        // Function to check if JSON is valid
        function isValidJson($json)
        {
            json_decode($json);
            return (json_last_error() === JSON_ERROR_NONE);
        }

        // Validate JSON before proceeding
        if (!empty($schedule_json_data)) { // @maulik@02122024 - add empty condition
            if (!isValidJson($schedule_json_data)) {
                // JSON is invalid, handle error
                if ($is_ajax_edit) {
                    echo json_encode(array("message" => "Invalid JSON format! Please provide a valid JSON.", "status" => 0));
                    die();
                } else {
                    $this->redirectWithScheduleFormError('Invalid JSON format! Please provide a valid JSON.');
                }
            }
            // If JSON is valid, remove unnecessary whitespace and compact it
            $decodedData = json_decode($schedule_json_data, true); // Decode to array
            $compactJsonData = json_encode($decodedData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); // Re-encode without whitespace
            // end
        }


        $fvf_schedule_users = is_array($fvf_schedule_users) ? array_filter($fvf_schedule_users) : [];

        if ($id):

            if (!$fvf_schedule_users):
                if ($is_ajax_edit):
                    echo json_encode(array("message" => "Please complete all fields", "status" => 0));
                    die();
                else:
                    $this->session->set_flashdata('error', 'Please complete all fields.');
                    redirect($_SERVER['HTTP_REFERER']);
                endif;
            endif;

            $scheduledata = $this->Sitefunction->fetchData("form_via_form_schedules", array("fvf_schedule_id" => $id))[0] ?? "";

            $fvf_schedule_users_final = array();

            foreach ($fvf_schedule_users as $key => $value):
                $array_arg = array("fvf_main_form_id" => $scheduledata->fvf_main_form_id, "schedule_user_id" => $value, "id" => $id, "startdate" => $scheduledata->fvf_schedule_startdate, "enddate" => $scheduledata->fvf_schedule_enddate, "area_id" => $scheduledata->area_id, "resource_id" => $scheduledata->resource_id, "subresource_id" => $scheduledata->subresource_id, "shift_id" => $scheduledata->shift_id);
                $alreadycheck = $this->FormViaFormScheduleModel->checkAlreadyScheduleFvF($array_arg);
                if (!$alreadycheck):
                    $fvf_schedule_users_final[] = $value;
                endif;
            endforeach;
            if ($is_overdue_reminder == 'on') {
                $is_overdue_reminder = 1;
            } else {
                $is_overdue_reminder = 0;
                $fvf_overdue_reminder_users = null;
            }
            $update_sc = array("fvf_schedule_users" => implode(',', $fvf_schedule_users_final), "is_overdue_reminder" => $is_overdue_reminder, "fvf_overdue_reminder_users" => $fvf_overdue_reminder_users, "schedule_description" => $schedule_description ?? "", "schedule_json_data" => $compactJsonData ?? "", "is_allow_previous_day_schedule" => $is_allow_previous_day_schedule ? 1 : 0);

            // @kiran@05112025#scheduledayselection
            $update_sc['active_days'] = $active_days_selection ? $active_days_selection : NULL;
            //end @kiran@05112025#scheduledayselection

            $this->Sitefunction->updateData("form_via_form_schedules", "fvf_schedule_id", $id, $update_sc);

            //@mitesh@22012026#ScheduleJobWorker
            $this->Sitefunction->addQueueForFvfScheduleCombined($id,'application/controllers/admin/form_via_form/FormViaFormScheduleController.php > scheduleStore');
            //end@mitesh@22012026#ScheduleJobWorker

            if (!$scheduledata->is_allow_once):
                //@bhavesh@31032026#schedule chnages for daily schedule if user change active days as skipping unactive days
                $oldActiveDays = $scheduledata->active_days ? explode(',', $scheduledata->active_days) : [];
                $newActiveDays = $active_days_selection ? explode(',', $active_days_selection) : [];
                $removeActiveDays = array_diff($oldActiveDays, $newActiveDays);
                $addActiveDays = array_diff($newActiveDays, $oldActiveDays);
                if($removeActiveDays || $addActiveDays){
                    $this->db->query("DELETE FROM form_via_form_schedule_intervals WHERE fvf_schedule_id = " . $id . " AND startdate >= CURDATE()");
                    $scheduledata->fvf_schedule_users = implode(',', $fvf_schedule_users_final);
                    $scheduledata->active_days = $active_days_selection;
                    $this->FormViaFormScheduleModel->createScheduleIntervals($scheduledata);
                } else {
                    $old_users = is_string($scheduledata->fvf_schedule_users) ? array_filter(explode(',', $scheduledata->fvf_schedule_users)) : [];
                    $add_array = array_diff($fvf_schedule_users_final, $old_users);
                    $add_array = array_filter($add_array);
                    $remove_array = array_diff($old_users, $fvf_schedule_users_final);
                    $remove_array = array_filter($remove_array);
                    if ($add_array):
                        /*$scheduledata->add_array = $add_array;
                        $date_intervals = $this->FormViaFormScheduleModel->findInsertFrequencyIntervals($scheduledata);*/
                        //@kiran@15092023 - schedule new
                        $scheduledata->fvf_schedule_users = implode(',', $add_array);
                        $date_intervals = $this->FormViaFormScheduleModel->createScheduleIntervals($scheduledata);
                    endif;
                    if ($remove_array):
                        foreach ($remove_array as $key => $value):
                            $this->db->query("DELETE FROM form_via_form_schedule_intervals WHERE fvf_schedule_id = '" . $id . "' AND user_id = " . $value . " ");
                        endforeach;
                    endif;
                }
                
            endif;

            //Add schedule for users on edit is allow once enable
            if ($scheduledata->is_allow_once == 1):
                $fvf_schedule_users_final_im = implode(',', $fvf_schedule_users_final);
                if ($fvf_schedule_users_final_im):
                    $this->db->query("UPDATE form_via_form_schedule_intervals SET user_id = '" . $fvf_schedule_users_final_im . "' WHERE fvf_schedule_id = " . $id . "");
                endif;
            endif;

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfScheduleCombined($id,'application/controllers/admin/form_via_form/FormViaFormScheduleController.php > scheduleInsert');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            if ($is_ajax_edit):
                echo json_encode(array("status" => 1));
                die();
            else:
                $this->session->set_flashdata('success', 'Schedule Updated Successfully.');
                redirect("admin/formviaform/schedule/list/" . $fvf_main_form_id);
            endif;

        else:

            $is_schedule = $this->FormViaFormScheduleModel->checkScheduleEnabled($this->company_id);
            if (!$is_schedule):
                $this->redirectWithScheduleFormError('Schedule feature is not enabled for your company.');
            endif;

            if (!$fvf_schedule_users || !$fvf_schedule_startdate || !$fvf_main_form_id || !$fvf_schedule_enddate) {
                if ($is_ajax_edit) {
                    echo json_encode(array("message" => "Please complete all fields", "status" => 0));
                    die();
                } else {
                    $this->redirectWithScheduleFormError('Please complete all fields.');
                }
            }

            $fvf_schedule_startdate = $fvf_schedule_startdate ? date("Y-m-d", strtotime($fvf_schedule_startdate)) : date("Y-m-d");
            $fvf_schedule_enddate = $fvf_schedule_enddate ? date("Y-m-d", strtotime($fvf_schedule_enddate)) : $fvf_schedule_startdate;

            $fvf_schedule_users_final = array();

            foreach ($fvf_schedule_users as $key => $value) {
                $array_arg = array("fvf_main_form_id" => $fvf_main_form_id, "schedule_user_id" => $value, "id" => $id, "startdate" => $fvf_schedule_startdate, "enddate" => $fvf_schedule_enddate, "area_id" => $area_id, "resource_id" => $resource_id, "subresource_id" => $subresource_id, "shift_id" => $shift_id);
                $alreadycheck = $this->FormViaFormScheduleModel->checkAlreadyScheduleFvF($array_arg);
                if (!$alreadycheck) {
                    $fvf_schedule_users_final[] = $value;
                }
            }

            if (!$fvf_schedule_users_final) {
                if ($is_ajax_edit) {
                    echo json_encode(array("message" => "Schedule already exits for this user between date range.", "status" => 0));
                    die();
                } else {
                    $this->redirectWithScheduleFormError('Schedule already exits for this user between date range.');
                }
            }

            $fvf_schedule_users = implode(',', $fvf_schedule_users_final);

            $frequencyDaysToSave = $this->scheduleFrequencyForSave($fvf_schedule_frequency_days, true, false);
            if ($fvf_schedule_frequency === 'Custom' && $frequencyDaysToSave === false) {
                $this->rejectScheduleFrequencyInput('Frequency Days must be a positive number.', $is_ajax_edit);
            }
            if ($frequencyDaysToSave === false) {
                $frequencyDaysToSave = '';
            }

            $dailyEmptyDefault = $fvf_schedule_frequency_daily === null ? 1 : false;
            $frequencyDailyToSave = $this->scheduleFrequencyForSave($fvf_schedule_frequency_daily, true, $dailyEmptyDefault);
            if ($fvf_schedule_frequency === 'Daily' && $frequencyDailyToSave === false) {
                $this->rejectScheduleFrequencyInput('Frequency Daily must be a positive number.', $is_ajax_edit);
            }
            if ($frequencyDailyToSave === false) {
                $frequencyDailyToSave = '';
            }

            if ($area_id) {
                $area_data = $this->Sitefunction->fetchData("departments", array("department_id" => $area_id ?? 0), "plant_id")[0] ?? "";
                $plant_data = $this->Sitefunction->fetchData("plants", array("plant_id" => $area_data->plant_id ?? 0), "plant_id,site_id")[0] ?? "";
                $site_id = $plant_data->site_id;
                $plant_id = $plant_data->plant_id;
            }

            $array_insert = array(
                "fvf_schedule_scheduled_by" => $this->user_id,
                "module_id" => $this->module_id,
                "company_id" => $this->company_id,
                "fvf_main_form_id" => $fvf_main_form_id,
                "fvf_schedule_type" => $fvf_schedule_type,
                "fvf_schedule_users" => $fvf_schedule_users,
                "fvf_overdue_reminder_users" => $fvf_overdue_reminder_users,
                "fvf_schedule_frequency" => $fvf_schedule_frequency,
                "fvf_schedule_startdate" => $fvf_schedule_startdate,
                "fvf_schedule_enddate" => $fvf_schedule_enddate,
                "fvf_schedule_frequency_days" => $frequencyDaysToSave,
                "is_allow_once" => $is_allow_once ? 1 : 0,
                "is_not_planned" => $is_not_planned ? 1 : 0,
                "is_overdue_reminder" => $is_overdue_reminder ? 1 : 0,
                "is_allow_previous_day_schedule" => $is_allow_previous_day_schedule ? 1 : 0,
                "site_id" => $site_id ?? null,
                "plant_id" => $plant_id ?? null,
                "area_id" => $area_id ? $area_id : 0,
                "shift_id" => $shift_id ?? 0,
                "resource_id" => $resource_id ? $resource_id : 0,
                "subresource_id" => $subresource_id ? $subresource_id : 0,
                "fvf_schedule_frequency_daily" => $frequencyDailyToSave,
                //@maulik@12072024 - schedule description
                "schedule_description" => $schedule_description ?? "",
                "schedule_json_data" => $compactJsonData ?? "", // @maulik@22112024 - ##schedulejsondata
                "active_days" => $active_days_selection ? $active_days_selection : NULL, // @kiran@05112025#scheduledayselection
            );

            if ($id) {
                $array_insert['updated_at'] = CURRENT_DATETIME;
                $inserted_id = $this->Sitefunction->updateData("form_via_form_schedules", "fvf_schedule_id", $id, $array_insert);
                $inserted_id = $id;
            } else {
                $array_insert['created_at'] = CURRENT_DATETIME;
                $inserted_id = $this->Sitefunction->insertData("form_via_form_schedules", $array_insert);
            }

            if ($fvf_schedule_users_final):
                $scheduledata = $this->Sitefunction->fetchData("form_via_form_schedules", array("fvf_schedule_id" => $inserted_id))[0] ?? "";
                /*$scheduledata->add_array = $fvf_schedule_users_final;
                if($scheduledata->is_allow_once):
                    $scheduledata->add_array = [$scheduledata->fvf_schedule_users];
                endif;
                $this->FormViaFormScheduleModel->findInsertFrequencyIntervals($scheduledata);*/
                //@kiran@15092023 - schedule new
                $date_intervals = $this->FormViaFormScheduleModel->createScheduleIntervals($scheduledata);
            endif;

            if (!$inserted_id) {
                if ($is_ajax_edit) {
                    echo json_encode(array("message" => "Assign error.", "status" => 0));
                    die();
                } else {
                    $this->redirectWithScheduleFormError('Assign error.');
                }
            }

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfScheduleCombined($inserted_id,'application/controllers/admin/form_via_form/FormViaFormScheduleController.php > scheduleInsert');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            if ($fvf_schedule_users && $fvf_main_form_id) {
                $array_noti = array("user_id" => $this->user_id, "schedule_user" => $fvf_schedule_users, "module_id" => $this->module_id, "fvf_main_form_id" => $fvf_main_form_id, "fvf_schedule_id" => $inserted_id);
                try {
                    $this->NotificationModel->sendProcessScheduleUserNotification($array_noti);
                } catch (\Throwable $e) {
                    // Log the error if needed, but do not stop the process
                    log_message('error', 'Notification error: ' . $e->getMessage());
                }
            }

            if ($is_ajax_edit) {
                echo json_encode(array("status" => 1));
                die();
            } else {
                $this->session->set_flashdata('success', 'Successfully assigned.');
                redirect("admin/formviaform/schedule/list/" . $fvf_main_form_id);
            }

        endif;
    }

    public function scheduleDelete($id)
    {
        //  $all_audit_data = $this->db->select("group_concat(fvf_main_audit_id) as all_audit")->from('form_via_form_main_audits')->where('fvf_schedule_id',$id)->get()->row();
        // $date = CURRENT_DATETIME;
        // $array_update = array("deleted_at"=>CURRENT_DATETIME);
        // $updated = $this->Sitefunction->updateData("form_via_form_schedules","fvf_schedule_id",$id,$array_update);
        // $this->Sitefunction->deleteData("form_via_form_schedule_intervals","fvf_schedule_id",$id);
        // $this->Sitefunction->updateData("form_via_form_main_audits","fvf_schedule_id",$id,$array_update);

        // // delete data from table as required #vipin@18May2023
        // if(!empty($all_audit_data->all_audit)){
        //     $this->db->query('update form_via_form_main_audits set deleted_at = "'.$date.'" where linked_mainaudit_id IN ('.$all_audit_data->all_audit.')');
        //     $this->db->query('update form_via_form_main_audit_answers set deleted_at = "'.$date.'" where linked_mainaudit_id IN ('.$all_audit_data->all_audit.')');
        //     $this->db->query('update form_via_form_main_audit_answers set deleted_at = "'.$date.'" where fvf_main_audit_id IN ('.$all_audit_data->all_audit.')');
        // }
        // //end delete data from table as required

        // //@kiran@19092023
        // $this->Sitefunction->deleteData("form_via_form_schedule_reminders","fvf_schedule_id",$id);

        // $this->session->set_flashdata('success', 'Deleted Successfully');
        // redirect($_SERVER['HTTP_REFERER']);

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //@kiran@24092024 - Remove functionality of audit deletion on schedule delete
        $array_update = array("deleted_at" => CURRENT_DATETIME);
        $updated = $this->Sitefunction->updateData("form_via_form_schedules", "fvf_schedule_id", $id, $array_update);
        $this->Sitefunction->deleteData("form_via_form_schedule_reminders", "fvf_schedule_id", $id);

        //@mitesh@22012026#ScheduleJobWorker
        $this->Sitefunction->addQueueForDeleteSchedule($id,'fvf_schedule_id');
        //end@mitesh@22012026#ScheduleJobWorker
        
        #ActivityLog-start
        $logData = [
            "action" => "delete",
            "table_name" => "form_via_form_schedules",
            "table_id" => $id,
            "log_type" => 'schedule_delete',
            "additional_data" => "fvf_schedule_id = $id",
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        $this->session->set_flashdata('success', 'Deleted Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function resourceListArea()
    {
        $area_id = $this->input->get("area_id");
        $form_id = $this->input->get("form_id");
        if ($area_id) {
            //@gunjan@03082024 - fetch resource on behalf of line enable or non enable
            $fetchLineStatus = $this->db->query("SELECT fvf_main_resources FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $form_id . "' and is_fvf_main_line=1");
            if ($fetchLineStatus->num_rows() > 0) {
                $resourcequery = $this->db->query("SELECT location_id as resource_id,location_name as resource_name FROM locations WHERE deleted_at = '0000-00-00 00:00:00' AND department_id = '" . $area_id . "' AND FIND_IN_SET(location_id,(SELECT fvf_main_resources FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $form_id . "'))");
                $resourcelist = $resourcequery->num_rows() > 0 ? $resourcequery->result() : array();
            } else {
                /*$resourcequery = $this->db->query("SELECT location_id as resource_id,location_name as resource_name FROM locations WHERE deleted_at = '0000-00-00 00:00:00' AND department_id = '" . $area_id . "'");
                $resourcelist = $resourcequery->num_rows() > 0 ? $resourcequery->result() : array();*/
                //@kiran@06112025 - 398045 - bug- Even if just 2 machines are mapped to the checksheet in Set-up Infra controls and only machine check is enabled, all the machines are there in the dropdown when scheduling the checksheet. But only those 2 machines should come in dropdown. However, If Line check is enabled in Setup Infra Controls, then only 2 machines are there.
                $resourcequery = $this->db->query("SELECT location_id as resource_id,location_name as resource_name FROM locations WHERE deleted_at = '0000-00-00 00:00:00' AND department_id = '".$area_id."' AND FIND_IN_SET(location_id,(SELECT fvf_main_resources FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$form_id."'))");
                $resourcelist = $resourcequery->num_rows() > 0 ? $resourcequery->result() : array();
            }
            //@end
            print_r(json_encode($resourcelist));
        }
    }

    public function subresourceListResource()
    {
        $resource_id = $this->input->get("resource_id");
        $form_id = $this->input->get("form_id");
        if ($resource_id) {
            $subresourcequery = $this->db->query("SELECT subresource_id,subresource_name FROM subresources WHERE deleted_at = '0000-00-00 00:00:00' AND resource_id = '" . $resource_id . "' AND FIND_IN_SET(subresource_id,(SELECT fvf_main_subresources FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $form_id . "'))");
            $subresourcelist = $subresourcequery->num_rows() > 0 ? $subresourcequery->result() : array();
            print_r(json_encode($subresourcelist));
        }
    }

    /* All Schedules */
    public function scheduleAll()
    {
        // @Nilesh@18082025##-get theme type new ui or old ui
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id" => $this->company_id, "label_type" => "infra"));
        $data['user_role'] = $this->user_role;

        if(isset($selected_theme) && $selected_theme == 2){
            $this->load->view('form_via_form/schedule/schedule_list_all', $data);
        }else{
            $this->load->view('form_via_form/schedule/schedule_list_all_old', $data);
        }

    }

    public function scheduleAllFilter()
    {
        $postData = $this->input->post();
        $frequency = $postData['frequency'] ?? ""; // @maulik@28012025 ## frequency_filter
        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "user_id" => $this->user_id, "is_total" => 1, "frequency" => $frequency); // @maulik@28012025 ## frequency_filter
        $totalRecords = $this->FormViaFormScheduleModel->getAllSchedules($arg_total);

        $arg = array("module_id" => $this->module_id, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "user_id" => $this->user_id, "searchValue" => $searchValue, "frequency" => $frequency); // @maulik@28012025 ## frequency_filter
        $records = $this->FormViaFormScheduleModel->getAllSchedules($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->FormViaFormScheduleModel->getAllSchedules($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }

    public function scheduleEditView()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        if (!$fvf_schedule_id) {
            return;
        }

        $editdata = $this->Sitefunction->getIdWiseData("form_via_form_schedules", "fvf_schedule_id", $fvf_schedule_id);

        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $editdata->fvf_main_form_id);

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "fvf_main_form_id" => $formdata->fvf_main_form_id);
        $array_arg['assigned_users'] = $formdata ? $formdata->assigned_users : "";
        $userlist = $this->FormViaFormScheduleModel->getUserListForSCheduleFvF($array_arg);
        $fvf_main_areas = $formdata->fvf_main_areas ? explode(',', $formdata->fvf_main_areas) : array();
        $array_check = array("field" => "department_id", "value" => $fvf_main_areas);
        $arealist = $this->Sitefunction->fetchDataWhereIn("departments", $array_check);

        $data['userlist'] = $userlist;
        $data['edit_data'] = $editdata;
        $data['id'] = $fvf_schedule_id;
        $data['formdata'] = $formdata;
        $data['arealist'] = $arealist;
        $data['fvf_main_form_id'] = $formdata->fvf_main_form_id;

        $this->load->view("form_via_form/schedule/schedule_edit_view", $data);
    }
    /* end */

    public function addScheduleIntervals()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //http://localhost/dfos/admin/form_via_form/FormViaFormScheduleController/addScheduleIntervals
        $company_id = $this->input->get('company_id');
        $module_id = $this->input->get('module_id');
        if (!$company_id) {
            echo "Company not found";
            return false;
        }
        if (!$module_id) {
            echo "module_id not found";
            return false;
        }
        $schedulequery = $this->db->query("SELECT * FROM form_via_form_schedules WHERE company_id IN (" . $company_id . ") AND module_id = " . $module_id . " AND deleted_at = '0000-00-00 00:00:00' AND fvf_schedule_type = 0 AND fvf_schedule_users !='' AND fvf_schedule_id NOT IN (SELECT fvf_schedule_id FROM form_via_form_schedule_intervals) AND module_id IN (SELECT module_id FROM modules WHERE deleted_at = '0000-00-00 00:00:00' AND module_status = 0) AND fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE deleted_at = '0000-00-00 00:00:00')");
        $schedules = $schedulequery->num_rows() > 0 ? $schedulequery->result() : array();
        if (!$schedules) {
            echo "No record";
            return false;
        }
        foreach ($schedules as $scheduledata):
            $scheduledata->add_array = is_string($scheduledata->fvf_schedule_users) ? array_filter(explode(',', $scheduledata->fvf_schedule_users)) : [];
            $scheduledata->is_checkaudit = 1;
            if ($scheduledata->is_allow_once):
                $scheduledata->add_array = [$scheduledata->fvf_schedule_users];
            endif;
            $this->FormViaFormScheduleModel->findInsertFrequencyIntervals($scheduledata);
        endforeach;

        echo "Done";
    }

    //@kiran for schedule skip
    public function scheduleSkipStore()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $skip_fromdate = $this->input->post('skip_fromdate');
        $skip_todate = $this->input->post('skip_todate');
        $fvf_schedule_id = $this->input->post('fvf_schedule_id');

        if (!$fvf_schedule_id || !$skip_fromdate || !$skip_todate) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $update_data = array(
            "skip_fromdate" => $skip_fromdate,
            "skip_todate" => $skip_todate
        );
        $this->Sitefunction->updateData("form_via_form_schedules", "fvf_schedule_id", $fvf_schedule_id, $update_data);

        $this->db->query("UPDATE form_via_form_schedule_intervals SET is_skip = 1 WHERE fvf_schedule_id = " . $fvf_schedule_id . " AND ( ( startdate BETWEEN '" . $skip_fromdate . "' AND '" . $skip_todate . "') OR ( enddate BETWEEN '" . $skip_fromdate . "' AND '" . $skip_todate . "') )");

        //@mitesh@22012026#ScheduleJobWorker
        $this->Sitefunction->addQueueForFvfScheduleCombined($fvf_schedule_id,'application/controllers/admin/form_via_form/FormViaFormScheduleController.php > scheduleSkipStore');
        //end@mitesh@22012026#ScheduleJobWorker

        redirect($_SERVER['HTTP_REFERER']);
    }
    //@kiran for schedule skip

    //@mitesh@17042025#MultipleSkipSchedule
    public function scheduleSkipMultiple()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $skip_fromdate = $this->input->post('skip_fromdate');
        $skip_todate = $this->input->post('skip_todate');
        $fvf_schedule_id = $this->input->post('fvf_schedule_id');

        if (!$fvf_schedule_id || !$skip_fromdate || !$skip_todate) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $schedulesToSkip = $this->db->query("SELECT * FROM form_via_form_schedules WHERE fvf_schedule_id IN (" . $fvf_schedule_id . ") AND ( ( fvf_schedule_startdate <= '" . $skip_fromdate."') AND ( fvf_schedule_enddate >= '" . $skip_todate . "') )");
        $schedulesToSkip = $schedulesToSkip->result();
    
        $status = 'error';
        $message = "No schedule matched from selected date range";

        $scheduleUpdated = [];
        foreach($schedulesToSkip as $schedules)
        {
            $status = 'success';
            $scheduleUpdated[] = $schedules->fvf_schedule_id;
            $update_data = array(
                "skip_fromdate" => $skip_fromdate,
                "skip_todate" => $skip_todate
            );
            $this->Sitefunction->updateData("form_via_form_schedules", "fvf_schedule_id", $schedules->fvf_schedule_id, $update_data);
            $this->db->query("UPDATE form_via_form_schedule_intervals SET is_skip = 1 WHERE fvf_schedule_id = " . $schedules->fvf_schedule_id . " AND ( ( startdate BETWEEN '" . $skip_fromdate . "' AND '" . $skip_todate . "') OR ( enddate BETWEEN '" . $skip_fromdate . "' AND '" . $skip_todate . "') )");

            //@mitesh@22012026#ScheduleJobWorker
            $this->Sitefunction->addQueueForFvfScheduleCombined($schedules->fvf_schedule_id,'application/controllers/admin/form_via_form/FormViaFormScheduleController.php > scheduleSkipMultiple');
            //end@mitesh@22012026#ScheduleJobWorker
        }

        if($scheduleUpdated)
        {
            $message = "Updated schedule ID = ".implode(", ", $scheduleUpdated)."";
        }

        $this->session->set_flashdata($status, $message);
        redirect($_SERVER['HTTP_REFERER']);
    }

    /*@kiran@13092023 - Schedule Bulk-upload*/
    public function scheduleBulkUploadView()
    { //@kiran@22112023



        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->get('fvf_main_form_id');
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        if ($fvf_main_form_id):
            $data['formData'] = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_name")[0] ?? "";
        endif;
        $this->load->view('form_via_form/schedule/schedule_bulkupload', $data);
    }

    //@mitesh@29102025#ScheduleReorder
    function scheduleReOrderView()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->get('fvf_main_form_id');
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        if ($fvf_main_form_id):
            $data['formData'] = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_name")[0] ?? "";
        endif;
        $this->load->view('form_via_form/schedule/schedule_reorder', $data);
    }

    //@mitesh@29102025#ScheduleReorder
    public function scheduleReOrderSave()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        $upload = $this->input->post('upload');

        $is_schedule = $this->FormViaFormScheduleModel->checkScheduleEnabled($this->company_id);
        if (!$is_schedule):
            $this->session->set_flashdata('error', 'Schedule feature is not enabled for your company.');
            redirect($_SERVER['HTTP_REFERER']);
        endif;

        if ($upload && $_FILES['excel_file']['tmp_name']) {

            //Verify Extension
            $allowed_extensions = array('xlsx');
            $file_name = $_FILES['excel_file']['name'];
            $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
            if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                $this->session->set_flashdata('error', 'Please select valid file.');
                redirect($_SERVER['HTTP_REFERER']);
            }


            $path = $_FILES['excel_file']['tmp_name'];
            $objPHPExcel = IOFactory::load($path);
            $worksheet = $objPHPExcel->getSheet(0);
            $highestRow = $worksheet->getHighestRow();
            $reorderColumns = $this->scheduleReorderColumns($worksheet);
            $scheduleIdColumn = $reorderColumns['idColumn'];
            $orderColumn = $reorderColumns['orderColumn'];

            $chunkSize = 2;
            for ($startRow = $reorderColumns['headerRow'] + 1; $startRow <= $highestRow; $startRow += $chunkSize) {
                $endRow = min($startRow + $chunkSize - 1, $highestRow);
                for ($row = $startRow; $row <= $endRow; $row++) {
                    //@kiran@22112023
                    $schedule_id = $worksheet->getCell(Coordinate::stringFromColumnIndex($scheduleIdColumn) . $row)->getValue();
                    if (!$schedule_id)
                        continue;
                    $scheduleData = $this->Sitefunction->fetchData("form_via_form_schedules", array("fvf_schedule_id" => $schedule_id), "fvf_schedule_id")[0] ?? "";
                    if (!$scheduleData)
                        continue;

                    $schedule_order_no = $this->scheduleReorderValue(
                        $worksheet->getCell(Coordinate::stringFromColumnIndex($orderColumn) . $row)->getValue()
                    );
                    if ($schedule_order_no === false) {
                        continue;
                    }

                    $this->Sitefunction->updateData("form_via_form_schedules", "fvf_schedule_id", $schedule_id, ["schedule_order_no" => $schedule_order_no]);

                    //@mitesh@22012026#ScheduleJobWorker
                    $this->Sitefunction->addQueueForFvfScheduleCombined($schedule_id,'application/controllers/admin/form_via_form/FormViaFormScheduleController.php > scheduleReOrderSave');
                    //end@mitesh@22012026#ScheduleJobWorker
                }
            }
            $this->session->set_flashdata('success', 'Schedule re-ordering updated successfully.');
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    private function scheduleReorderColumns($worksheet)
    {
        $highestColumn = Coordinate::columnIndexFromString($worksheet->getHighestColumn());
        $scanUntil = min(10, (int) $worksheet->getHighestRow());

        for ($row = 1; $row <= $scanUntil; $row++) {
            $idColumn = null;
            $orderColumn = null;
            for ($col = 1; $col <= $highestColumn; $col++) {
                $header = trim((string) $worksheet->getCell(Coordinate::stringFromColumnIndex($col) . $row)->getValue());
                if (strcasecmp($header, 'Id') === 0) {
                    $idColumn = $col;
                }
                if (strcasecmp($header, 'Schedule Order No') === 0) {
                    $orderColumn = $col;
                }
            }
            if ($orderColumn !== null) {
                return array(
                    'headerRow' => $row,
                    'idColumn' => $idColumn !== null ? $idColumn : 1,
                    'orderColumn' => $orderColumn,
                );
            }
        }

        return array(
            'headerRow' => 1,
            'idColumn' => 1,
            'orderColumn' => 21,
        );
    }

    private function scheduleReorderValue($value)
    {
        if ($value === null) {
            return false;
        }
        if (is_string($value)) {
            $value = trim($value);
        }
        if ($value === '') {
            return false;
        }
        if (is_numeric($value) && (int) $value === 0) {
            return null;
        }
        return $value;
    }

    //@kiran@03112025 - function commented for BUG - While uploading schedule, message should be changed
    public function scheduleBulkUpload_03112025()
    {
        //error_reporting(E_ALL);
        //ini_set('display_errors', 1);
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->post('fvf_main_form_id');
        $year = $this->input->post('year');
        $excel_file = $this->input->post('excel_file');
        $upload = $this->input->post('upload');
        $download = $this->input->post('download');

        //@kiran@06032025 - Improvement : QA Server : After adding Schedule from bulk upload, we need a validation for schedule node whether it is present in the flowy or not
        if($fvf_main_form_id){
            $isScheduleIcon = $this->FormViaFormScheduleModel->isScheduleIconAvailable(['fvf_main_form_id'=>$fvf_main_form_id]);
            if(!$isScheduleIcon){
                $this->session->set_flashdata('error', 'The schedule functionality is not available for this checksheet.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        if ($download) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $args = array(
                "module_id" => $this->module_id,
                "YEAR(fvf_schedule_enddate)" => $year,
                "deleted_at" => '0000-00-00 00:00:00'
            );
            if ($fvf_main_form_id) {
                $args['fvf_main_form_id'] = $fvf_main_form_id;
            }
            $schedules = $this->Sitefunction->fetchData("form_via_form_schedules", $args);
            $table_columns = array(
                "Checksheet-Id",
                "User-ids",
                "Area-ID",
                "Resource-ID",
                "Sub-Resource-ID",
                "Frequency",
                "Start-Date (Ex. 01/31/2025)",
                "End-Date (Ex. 12/31/2025)",
                "Frequency Days(Custom)",
                "Frequency Daily (Shift)",
                "Shift-ID",
                "Allow-Once",
                "Allow-Not-Planned",
                "Checksheet-Name",
                "User names",
                'Area Name',
                'Resource Name',
                'Subresource Name',
                "Reference-ID",
                "Description"
            );

            // Add table headers
            $column = 'A';
            foreach ($table_columns as $field) {
                $sheet->setCellValue($column . '1', $field);

                //@kiran@31012025 - Make required field headers bold / Improvement - Bulk Upload Schedule Csv to be modified
                if (in_array($field, ["Checksheet-Id", "User-ids", "Area-ID","Frequency", "Start-Date (Ex. 01/31/2025)", "End-Date (Ex. 12/31/2025)"])) {
                    $sheet->getStyle($column)->getFont()->setBold(true);
                }
                //End

                $column++;
            }

            $excel_row = 2;
            foreach ($schedules as $schedule) {
                if (!$schedule->fvf_schedule_enddate || !$schedule->fvf_schedule_startdate || !$schedule->fvf_schedule_users || !$schedule->area_id) {
                    continue;
                }

                $sheet->setCellValue("A{$excel_row}", $schedule->fvf_main_form_id);
                $users_new = is_string($schedule->fvf_schedule_users) ? implode('##', array_filter(explode(',', $schedule->fvf_schedule_users))) : [];
                $sheet->setCellValue("B{$excel_row}", $users_new);
                $sheet->setCellValue("C{$excel_row}", $schedule->area_id);
                $sheet->setCellValue("D{$excel_row}", $schedule->resource_id ?: '');
                $sheet->setCellValue("E{$excel_row}", $schedule->subresource_id ?: '');
                $sheet->setCellValue("F{$excel_row}", $schedule->fvf_schedule_frequency);
                $sheet->setCellValue("G{$excel_row}", date('m/d/Y', strtotime($schedule->fvf_schedule_startdate)));
                $sheet->setCellValue("H{$excel_row}", date('m/d/Y', strtotime($schedule->fvf_schedule_enddate)));
                $sheet->setCellValue("I{$excel_row}", $schedule->fvf_schedule_frequency_days ?: '');
                $sheet->setCellValue("J{$excel_row}", $schedule->fvf_schedule_frequency_daily ?: '');
                $sheet->setCellValue("K{$excel_row}", $schedule->shift_id ?: '');
                $sheet->setCellValue("L{$excel_row}", $schedule->is_allow_once ? 'Yes' : 'No');
                $sheet->setCellValue("M{$excel_row}", $schedule->is_not_planned ? 'Yes' : 'No');

                // Info detail
                $form_name = $schedule->fvf_main_form_id
                    ? $this->Sitefunction->fetchData("form_via_form_main_forms", ["fvf_main_form_id" => $schedule->fvf_main_form_id, "deleted_at" => '0000-00-00 00:00:00'], 'fvf_main_form_name as form_name')[0]->form_name ?? ""
                    : "";

                $area_name = $schedule->area_id
                    ? $this->Sitefunction->fetchData("departments", ["department_id" => $schedule->area_id, "deleted_at" => '0000-00-00 00:00:00'], 'department_name as area_name')[0]->area_name ?? ""
                    : "";

                $resource_name = $schedule->resource_id
                    ? $this->Sitefunction->fetchData("locations", ["location_id" => $schedule->resource_id, "deleted_at" => '0000-00-00 00:00:00'], 'location_name as resource_name')[0]->resource_name ?? ""
                    : "";

                $subresource_name = $schedule->subresource_id
                    ? $this->Sitefunction->fetchData("subresources", ["subresource_id" => $schedule->subresource_id, "deleted_at" => '0000-00-00 00:00:00'], 'subresource_name')[0]->subresource_name ?? ""
                    : "";

                $usernames = $schedule->fvf_schedule_users
                    ? $this->User->getUsernamesFromIds($schedule->fvf_schedule_users)
                    : '';

                $sheet->setCellValue("N{$excel_row}", $form_name);
                $sheet->setCellValue("O{$excel_row}", $usernames);
                $sheet->setCellValue("P{$excel_row}", $area_name);
                $sheet->setCellValue("Q{$excel_row}", $resource_name);
                $sheet->setCellValue("R{$excel_row}", $subresource_name);
                $sheet->setCellValue("S{$excel_row}", $schedule->fvf_schedule_id);
                $sheet->setCellValue("T{$excel_row}", $schedule->schedule_description);

                $excel_row++;
            }

            // Output the Excel file
            $writer = new Xlsx($spreadsheet);
            ob_start();
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="Schedules.xls"');
            $writer->save('php://output');
            $xlsData = ob_get_contents();
            ob_end_clean();

            $response = array(
                'op' => 'ok',
                'name' => 'Schedules.xls',
                'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData)
            );
            die(json_encode($response));
        }


        if (!$year) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $is_schedule = $this->FormViaFormScheduleModel->checkScheduleEnabled($this->company_id);
        if (!$is_schedule):
            $this->session->set_flashdata('error', 'Schedule feature is not enabled for your company.');
            redirect($_SERVER['HTTP_REFERER']);
        endif;




        if ($upload && $_FILES['excel_file']['tmp_name']) {

            //Verify Extension
            $allowed_extensions = array('xls');
            $file_name = $_FILES['excel_file']['name'];
            $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
            if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                $this->session->set_flashdata('error', 'Please select valid file.');
                redirect($_SERVER['HTTP_REFERER']);
            }


            $path = $_FILES['excel_file']['tmp_name'];
            $objPHPExcel = IOFactory::load($path);
            $worksheet = $objPHPExcel->getSheet(0);

            $highestRow = $worksheet->getHighestRow();


            $chunkSize = 2;
            for ($startRow = 2; $startRow <= $highestRow; $startRow += $chunkSize) {

                $endRow = min($startRow + $chunkSize - 1, $highestRow);


                for ($row = $startRow; $row <= $endRow; $row++) {


                    //@kiran@22112023
                    $form_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(1) . $row)->getValue();
                    if (!$form_id)
                        continue;
                    $formData = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_id,module_id")[0] ?? "";
                    if (!$formData || $formData->module_id != $this->module_id)
                        continue;

                    $users = $worksheet->getCell(Coordinate::stringFromColumnIndex(2) . $row)->getValue();
                    $area_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(3) . $row)->getValue();
                    $resource_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(4) . $row)->getValue();
                    $subresource_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(5) . $row)->getValue();
                    $frequency = $worksheet->getCell(Coordinate::stringFromColumnIndex(6) . $row)->getValue();
                    $start_date = $worksheet->getCell(Coordinate::stringFromColumnIndex(7) . $row)->getValue();
                    $end_date = $worksheet->getCell(Coordinate::stringFromColumnIndex(8) . $row)->getValue();
                    $frequency_days = $worksheet->getCell(Coordinate::stringFromColumnIndex(9) . $row)->getValue();
                    $frequency_daily = $worksheet->getCell(Coordinate::stringFromColumnIndex(10) . $row)->getValue();
                    $shift_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(11) . $row)->getValue();
                    $is_allow_once = strtolower($worksheet->getCell(Coordinate::stringFromColumnIndex(12) . $row)->getValue());
                    $is_not_planned = strtolower($worksheet->getCell(Coordinate::stringFromColumnIndex(13) . $row)->getValue());
                    //@maulik@12072024 - schedule description
                    $schedule_description = strtolower($worksheet->getCell(Coordinate::stringFromColumnIndex(20) . $row)->getValue());

                    if (!$area_id || !$users || !$start_date || !$end_date)
                        continue;

                    //Excel converts date to number issue
                    if (is_numeric($start_date)) {
                        $start_date = ($start_date - 25569) * 86400;
                        $start_date = date("n/j/Y", $start_date);
                    }
                    if (is_numeric($end_date)) {
                        $end_date = ($end_date - 25569) * 86400;
                        $end_date = date("n/j/Y", $end_date);
                    }

                    $start_date = date('Y-m-d', strtotime($start_date));
                    $end_date = date('Y-m-d', strtotime($end_date));
                    if (date('Y', strtotime($start_date)) != $year || date('Y', strtotime($end_date)) != $year) {
                        continue;
                    }

                    $frequency_days = $frequency == 'Custom' && !$frequency_days ? 1 : $frequency_days;

                    $users_new = $users ? implode(',', explode('##', $users)) : '';

                    $check_user = $this->db->query("SELECT GROUP_CONCAT(user_id) as user_ids FROM users WHERE user_id IN (" . $users_new . ") AND deleted_at = '0000-00-00 00:00:00' AND company_id = " . $this->company_id . "")->row();
                    $users = $check_user->user_ids ?? NULL;
                    if (!$users)
                        continue;

                    $area_data = $this->Sitefunction->fetchData("departments", array("department_id" => $area_id ?? 0), "plant_id")[0] ?? "";
                    if (!$area_data)
                        continue;

                    $plant_data = $this->Sitefunction->fetchData("plants", array("plant_id" => $area_data->plant_id ?? 0), "plant_id,site_id")[0] ?? "";
                    $site_id = $plant_data->site_id;
                    $plant_id = $plant_data->plant_id;

                    $frequency_days = $frequency_days ? $frequency_days : 1;
                    $frequency_days = $this->scheduleFrequencyForSave($frequency_days, trim((string)$frequency) === 'Custom', 1);
                    if ($frequency_days === false) {
                        $this->session->set_flashdata('error', 'Frequency Days must be a positive number.');
                        redirect($_SERVER['HTTP_REFERER']);
                        exit;
                    }
                    $frequency_daily = $this->scheduleFrequencyForSave($frequency_daily, trim((string)$frequency) === 'Daily', '');
                    if ($frequency_daily === false) {
                        $this->session->set_flashdata('error', 'Frequency Daily must be a positive number.');
                        redirect($_SERVER['HTTP_REFERER']);
                        exit;
                    }

                    // @maulik@27022025 - ## start date can not be older then today's date
                    if (strtotime($start_date) < strtotime(date('Y-m-d'))) {
                        $this->session->set_flashdata('error', 'Start date cannot be older then current date.');
                        redirect($_SERVER['HTTP_REFERER']); // Redirect to the previous page
                        exit;
                    }

                    // @maulik@24022025 - ## show alert when resource is not mapped with area
                    if($resource_id){
                        $isResourceMapped = $this->Sitefunction->fetchData("locations", array("location_id" => $resource_id, "department_id" => $area_id))[0] ?? "";
                        if(empty($isResourceMapped)) {
                            $this->session->set_flashdata('error', 'The resource id '.$resource_id. 'is not mapped with area id '.$area_id);
                            redirect($_SERVER['HTTP_REFERER']);
                        }
                    }

                    // @maulik@27022025 - ## is area is mapped with current module or not
                    if($area_id){
                        $departmentsData = $this->Sitefunction->fetchData("departments", array("department_id" => $area_id), "department_id,area_modules")[0] ?? [];
                        if (!empty($departmentsData) && isset($departmentsData->area_modules)) {
                            $area_modules = explode(',', $departmentsData->area_modules); // Convert string to array
                            if (!in_array($this->module_id, $area_modules)) {
                                $this->session->set_flashdata('error', 'Area id '.$area_id. 'is not mapped with the current module.');
                                redirect($_SERVER['HTTP_REFERER']);
                            }
                        }
                    }
                    // @maulik@27022025 - ## is schedule user ids mapped with current module or not
                    $scheduleUsers = explode(',', $users);
                    $invalidUsers = []; // Array to store unmapped users

                    foreach ($scheduleUsers as $user_id) {
                        $userData = $this->Sitefunction->fetchData("users", array("user_id" => $user_id), "user_id,user_modules")[0] ?? [];

                        if (!empty($userData) && isset($userData->user_modules)) {
                            $userModules = explode(',', $userData->user_modules); // Convert user_modules string to array

                            if (!in_array($this->module_id, $userModules)) {
                                $invalidUsers[] = $user_id; // Store unmapped user IDs
                            }
                        }
                    }

                    // If any users are unmapped, set an error message and redirect
                    if (!empty($invalidUsers)) {
                        $errorMessage = 'User ID(s) ' . implode(', ', $invalidUsers) . ' are not mapped with this module.';
                        $this->session->set_flashdata('error', $errorMessage);
                        redirect($_SERVER['HTTP_REFERER']);
                        exit;
                    }

                    // @maulik@27022025 - ## check if resource id is mapped with current module or not
                    if($resource_id){
                        $isResourceMappedWithModule = $this->Sitefunction->fetchData("machine_maps", array("location_id" => $resource_id, "module_id" => $this->module_id))[0] ?? [];
                        if(!$isResourceMappedWithModule){
                            $this->session->set_flashdata('error', 'Resource id '.$resource_id.' is not mapped with current module');
                            redirect($_SERVER['HTTP_REFERER']);
                        }
                    }
                    // end@maulik

                    $insertData = array(
                        "fvf_schedule_scheduled_by" => $this->user_id,
                        "module_id" => $this->module_id,
                        "company_id" => $this->company_id,
                        "fvf_main_form_id" => $form_id,
                        "fvf_schedule_type" => 'Static',
                        "fvf_schedule_users" => $users,
                        "fvf_schedule_frequency" => $frequency,
                        "fvf_schedule_startdate" => $start_date,
                        "fvf_schedule_enddate" => $end_date,
                        "fvf_schedule_frequency_days" => $frequency_days,
                        "is_allow_once" => $is_allow_once && strtolower($is_allow_once) == 'yes' ? 1 : 0,
                        "is_not_planned" => $is_not_planned && strtolower($is_not_planned) == 'yes' ? 1 : 0,
                        "site_id" => $site_id ?? null,
                        "plant_id" => $plant_id ?? null,
                        "area_id" => $area_id ? $area_id : 0,
                        "shift_id" => $shift_id ? $shift_id : 0,
                        "resource_id" => $resource_id ? $resource_id : 0,
                        "subresource_id" => $subresource_id ? $subresource_id : 0,
                        "fvf_schedule_frequency_daily" => $frequency_daily ? $frequency_daily : '',
                        "fvf_schedule_status" => 1, //0 active 2 disabled
                        "created_at" => CURRENT_DATETIME,
                        //@maulik@12072024 - schedule description
                        "schedule_description" => $schedule_description
                    );

                   
                    $users_final = array();
                    $users_ex = explode(',', $users);
                    foreach ($users_ex as $key => $value) {
                        $array_arg = $insertData;
                        $array_arg['startdate'] = $start_date;
                        $array_arg['enddate'] = $end_date;
                        $array_arg['schedule_user_id'] = $value;
                        $alreadycheck = $this->FormViaFormScheduleModel->checkAlreadyScheduleFvF($array_arg);
                        if (!$alreadycheck) {
                            $users_final[] = $value;
                        }
                    }
                    if (!$users_final)
                        continue;

                    $insertData['fvf_schedule_users'] = implode(',', $users_final);

                    $inserted_id = $this->Sitefunction->insertData("form_via_form_schedules", $insertData);

                    //Add-intervals
                    $scheduledata = (object) $insertData;
                    $scheduledata->fvf_schedule_id = $inserted_id;
                    $is_interval_created = $this->FormViaFormScheduleModel->createScheduleIntervals($scheduledata);
                    if (!$is_interval_created):
                        $this->Sitefunction->deleteData("form_via_form_schedules", "fvf_schedule_id", $inserted_id);
                        continue;
                    else:
                        $this->Sitefunction->updateData("form_via_form_schedules", "fvf_schedule_id", $inserted_id, ["fvf_schedule_status" => 0]);
                    endif;
                    //End

                    $inserted_count[] = $inserted_id;
                }
            }
            if (!$inserted_count) {
                $this->session->set_flashdata('error', 'Insert Fail! Please check your file.');
                redirect($_SERVER['HTTP_REFERER']);
            }
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        redirect($_SERVER['HTTP_REFERER']);
    }
    
    //@kiran@03112025 - BUG - While uploading schedule, message should be changed
    public function scheduleBulkUpload()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->post('fvf_main_form_id');
        $year = $this->input->post('year');
        $excel_file = $this->input->post('excel_file');
        $upload = $this->input->post('upload');
        $download = $this->input->post('download');

        //@kiran@06032025 - Improvement : QA Server : After adding Schedule from bulk upload, we need a validation for schedule node whether it is present in the flowy or not
        if($fvf_main_form_id){
            $isScheduleIcon = $this->FormViaFormScheduleModel->isScheduleIconAvailable(['fvf_main_form_id'=>$fvf_main_form_id]);
            if(!$isScheduleIcon){
                $this->session->set_flashdata('error', 'The schedule functionality is not available for this checksheet.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        //@kiran@03112025 - BUG - While uploading schedule, message should be changed
        if ($download) 
        {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $args = array(
                "module_id" => $this->module_id,
                "YEAR(fvf_schedule_enddate)" => $year,
                "deleted_at" => '0000-00-00 00:00:00'
            );
            if ($fvf_main_form_id) {
                $args['fvf_main_form_id'] = $fvf_main_form_id;
            }
            $schedules = $this->Sitefunction->fetchData("form_via_form_schedules", $args);
            
            $table_columns = array(
                "Checksheet-Id",
                "User-ids",
                "Area-ID",
                "Resource-ID",
                "Sub-Resource-ID",
                "Frequency",
                "Start-Date (Ex. 28-11-2025)",
                "End-Date (Ex. 31-12-2025)",
                "Frequency Days(Custom)",
                "Frequency Daily (Shift)",
                "Shift-ID",
                "Allow-Once",
                "Allow-Not-Planned",
                "Checksheet-Name",
                "User names",
                'Area Name',
                'Resource Name',
                'Subresource Name',
                "Reference-ID",
                "Description",
                "Schedule Order No",
                "Active Days", // New Column @kiran@10112025#scheduledayselection
                "Overdue Reminder(1=Enabled, 0=Disabled)", // New Column @Nilesh@07042026#overdue reminder
                "Overdue Reminder Users(Required if Enabled. Separate multiple User IDs with ## (e.g., 101##102))" // New Column @Nilesh@07042026#overdue reminder users
            );

            // Add table headers
            $column = 'A';
            foreach ($table_columns as $field) {
                $sheet->setCellValue($column . '1', $field);

                //@kiran@31012025 - Make required field headers bold / Improvement - Bulk Upload Schedule Csv to be modified
                if (in_array($field, ["Checksheet-Id", "User-ids", "Area-ID","Frequency", "Start-Date (Ex. 28-11-2025)", "End-Date (Ex. 31-12-2025)"])) {
                    $sheet->getStyle($column)->getFont()->setBold(true);
                }
                //End

                $column++;
            }

            $excel_row = 2;
            foreach ($schedules as $schedule) {
                if (!$schedule->fvf_schedule_enddate || !$schedule->fvf_schedule_startdate || !$schedule->fvf_schedule_users) {
                    continue;
                }

                $sheet->setCellValue("A{$excel_row}", $schedule->fvf_main_form_id);
                $users_new = is_string($schedule->fvf_schedule_users) ? implode('##', array_filter(explode(',', $schedule->fvf_schedule_users))) : [];
                $sheet->setCellValue("B{$excel_row}", $users_new);
                $sheet->setCellValue("C{$excel_row}", $schedule->area_id);
                $sheet->setCellValue("D{$excel_row}", $schedule->resource_id ?: '');
                $sheet->setCellValue("E{$excel_row}", $schedule->subresource_id ?: '');
                $sheet->setCellValue("F{$excel_row}", $schedule->fvf_schedule_frequency);
                $sheet->setCellValue("G{$excel_row}", date('d-m-Y', strtotime($schedule->fvf_schedule_startdate)));
                $sheet->setCellValue("H{$excel_row}", date('d-m-Y', strtotime($schedule->fvf_schedule_enddate)));
                $sheet->setCellValue("I{$excel_row}", $schedule->fvf_schedule_frequency_days ?: '');
                $sheet->setCellValue("J{$excel_row}", $schedule->fvf_schedule_frequency_daily ?: '');
                $sheet->setCellValue("K{$excel_row}", $schedule->shift_id ?: '');
                $sheet->setCellValue("L{$excel_row}", $schedule->is_allow_once ? 'Yes' : 'No');
                $sheet->setCellValue("M{$excel_row}", $schedule->is_not_planned ? 'Yes' : 'No');

                // Info detail
                $form_name = $schedule->fvf_main_form_id
                    ? $this->Sitefunction->fetchData("form_via_form_main_forms", ["fvf_main_form_id" => $schedule->fvf_main_form_id, "deleted_at" => '0000-00-00 00:00:00'], 'fvf_main_form_name as form_name')[0]->form_name ?? ""
                    : "";
                
                $area_name = "";
                if($schedule->area_id){
                    $area_name = $this->Sitefunction->fetchData("departments", ["department_id" => $schedule->area_id, "deleted_at" => '0000-00-00 00:00:00'], 'department_name as area_name')[0]->area_name ?? "";
                }

                $resource_name = "";
                if($schedule->resource_id){
                    $resource_name = $this->Sitefunction->fetchData("locations", ["location_id" => $schedule->resource_id, "deleted_at" => '0000-00-00 00:00:00'], 'location_name as resource_name')[0]->resource_name ?? "";
                }

                $subresource_name = "";
                if($schedule->subresource_id){
                    $subresource_name = $this->Sitefunction->fetchData("subresources", ["subresource_id" => $schedule->subresource_id, "deleted_at" => '0000-00-00 00:00:00'], 'subresource_name')[0]->subresource_name ?? "";
                }

                $usernames = $schedule->fvf_schedule_users
                    ? $this->User->getUsernamesFromIds($schedule->fvf_schedule_users)
                    : '';

                $overdue_reminder_users = $schedule->fvf_schedule_users
                    ? $this->User->getUsernamesFromIds($schedule->fvf_overdue_reminder_users)
                    : '';

                $sheet->setCellValue("N{$excel_row}", $form_name);
                $sheet->setCellValue("O{$excel_row}", $usernames);
                $sheet->setCellValue("P{$excel_row}", $area_name);
                $sheet->setCellValue("Q{$excel_row}", $resource_name);
                $sheet->setCellValue("R{$excel_row}", $subresource_name);
                $sheet->setCellValue("S{$excel_row}", $schedule->fvf_schedule_id);
                $sheet->setCellValue("T{$excel_row}", $schedule->schedule_description);
                $sheet->setCellValue("U{$excel_row}", $schedule->schedule_order_no);


                //@kiran@10112025#scheduledayselection - 1:Monday, 2:Tuesday, ..., 7:Sunday
                $active_days_selection = $this->FormViaFormScheduleModel->getScheduleActiveDaysName($schedule->active_days);
                $sheet->setCellValue("V{$excel_row}", $active_days_selection ?? '');

                $sheet->setCellValue("W{$excel_row}", $schedule->is_overdue_reminder ? 'Yes' : 'No');
                $sheet->setCellValue("X{$excel_row}", $overdue_reminder_users);
                //end

                $excel_row++;
            }

            // Output the Excel file with xlsx extension
            $writer = new Xlsx($spreadsheet);
            ob_start();
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Schedules.xlsx"');
            $writer->save('php://output');
            $xlsData = ob_get_contents();
            ob_end_clean();

            $response = array(
                'op' => 'ok',
                'name' => 'Schedules.xlsx',
                'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($xlsData)
            );
            die(json_encode($response));
        }
        //end@kiran

        if (!$year) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $is_schedule = $this->FormViaFormScheduleModel->checkScheduleEnabled($this->company_id);
        if (!$is_schedule):
            $this->session->set_flashdata('error', 'Schedule feature is not enabled for your company.');
            redirect($_SERVER['HTTP_REFERER']);
        endif;

        //@kiran@03112025 - BUG - While uploading schedule, message should be changed
        if ($upload && $_FILES['excel_file']['tmp_name']) {

            // Start transaction
            $this->db->trans_start();

            try {
                //Verify Extension - Allow both xls and xlsx
                $allowed_extensions = array('xls', 'xlsx');
                $file_name = $_FILES['excel_file']['name'];
                $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
                if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                    throw new Exception('Please select valid file. Only .xls and .xlsx files are allowed.');
                }

                $path = $_FILES['excel_file']['tmp_name'];
                $objPHPExcel = IOFactory::load($path);
                $worksheet = $objPHPExcel->getSheet(0);
                $highestRow = $worksheet->getHighestRow();

                // Check if there are any data rows (should be at least row 2 with data)
                if ($highestRow <= 1) {
                    throw new Exception('Excel file contains only headers. Please add data rows starting from row 2.');
                }

                // Check if row 2 has any data in required columns
                $row2FormId = $worksheet->getCell(Coordinate::stringFromColumnIndex(1) . '2')->getValue();
                $row2Users = $worksheet->getCell(Coordinate::stringFromColumnIndex(2) . '2')->getValue();
                $row2AreaId = $worksheet->getCell(Coordinate::stringFromColumnIndex(3) . '2')->getValue();

                if (empty($row2FormId) && empty($row2Users) && empty($row2AreaId)) {
                    throw new Exception('No data found in row 2. Please ensure your data starts from row 2 after the headers.');
                }
                
                $chunkSize = 2;
                $inserted_count = array();
                $rowErrors = array();

                for ($startRow = 2; $startRow <= $highestRow; $startRow += $chunkSize) {
                    $endRow = min($startRow + $chunkSize - 1, $highestRow);

                    for ($row = $startRow; $row <= $endRow; $row++) {
                        
                        //@kiran@22112023
                        $form_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(1) . $row)->getValue();
                        if (!$form_id){
                            //throw new Exception('Checksheet id is required. Please check your Excel file.');//line commented by @kiran@05112025
                            // Skip empty form_id rows
                            continue; //@kiran@05112025 - To resolve checksheet id is required error when form id is empty
                        }

                        $formData = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_id,module_id,fvf_main_areas,fvf_main_resources")[0] ?? "";
                        if (!$formData || $formData->module_id != $this->module_id){
                            throw new Exception('Invalid Checksheet id. Please check your Excel file.');
                        }

                        $users = $worksheet->getCell(Coordinate::stringFromColumnIndex(2) . $row)->getValue();
                        $area_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(3) . $row)->getValue();
                        $resource_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(4) . $row)->getValue();
                        $subresource_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(5) . $row)->getValue();
                        $frequency = $worksheet->getCell(Coordinate::stringFromColumnIndex(6) . $row)->getValue();
                        $start_date = $worksheet->getCell(Coordinate::stringFromColumnIndex(7) . $row)->getValue();
                        $end_date = $worksheet->getCell(Coordinate::stringFromColumnIndex(8) . $row)->getValue();
                        $frequency_days = $worksheet->getCell(Coordinate::stringFromColumnIndex(9) . $row)->getValue();
                        $frequency_daily = $worksheet->getCell(Coordinate::stringFromColumnIndex(10) . $row)->getValue();
                        $shift_id = $worksheet->getCell(Coordinate::stringFromColumnIndex(11) . $row)->getValue();
                        $is_allow_once = strtolower($worksheet->getCell(Coordinate::stringFromColumnIndex(12) . $row)->getValue());
                        $is_not_planned = strtolower($worksheet->getCell(Coordinate::stringFromColumnIndex(13) . $row)->getValue());
                        //@maulik@12072024 - schedule description
                        $schedule_description = strtolower($worksheet->getCell(Coordinate::stringFromColumnIndex(20) . $row)->getValue());
                        $schedule_order_no = $worksheet->getCell(Coordinate::stringFromColumnIndex(21) . $row)->getValue();

                        // New Column @kiran@10112025#scheduledayselection
                        $active_days_name = $worksheet->getCell(Coordinate::stringFromColumnIndex(22) . $row)->getValue();
                        $active_days = $this->FormViaFormScheduleModel->getScheduleActiveDaysValue($active_days_name);
                        //end@kiran

                        // @Nilesh@07042026##New Column Added for schedule Excel Upload
                        $is_overdue_reminder = $worksheet->getCell(Coordinate::stringFromColumnIndex(23) . $row)->getValue();
                        $fvfOverdueReminderUsers = $worksheet->getCell(Coordinate::stringFromColumnIndex(24) . $row)->getValue();

                        $fvf_overdue_reminder_users = null;

                        // $overdue_reminder_users = $fvfOverdueReminderUsers ? implode(',', explode('##', $fvfOverdueReminderUsers)) : '';

                        if ($is_overdue_reminder == 1) {

                            // 1. Check if user cell is actually empty first
                            if (empty(trim($fvfOverdueReminderUsers))) {
                                $rowErrors[] = "Row $row: Overdue Reminder is enabled but no User IDs were provided.";
                                $this->db->trans_rollback();
                                throw new Exception("Row $row: Overdue Reminder is enabled but no User IDs were provided.");
                            }

                            // 2. Format the IDs (Excel uses ##, we want comma-separated)
                            $ids_array = explode('##', $fvfOverdueReminderUsers);
                            
                            // 3. SECURE QUERY: Use where_in to prevent SQL injection
                            $this->db->select('GROUP_CONCAT(user_id) as user_ids');
                            $this->db->from('users');
                            $this->db->where_in('user_id', $ids_array);
                            $this->db->where('deleted_at', '0000-00-00 00:00:00');
                            $this->db->where('company_id', $this->company_id);
                            $check_reminder_users = $this->db->get()->row();

                            $fvf_overdue_reminder_users = $check_reminder_users->user_ids ?? NULL;

                            // 4. Validate if the count matches or if ANY valid users were found
                            if (empty($fvf_overdue_reminder_users)) {
                                $rowErrors[] = "Row $row: Invalid user IDs provided. None of the IDs match our records.";
                                $this->db->trans_rollback();
                                throw new Exception("Row $row: Invalid user IDs provided. None of the IDs match our records.");
                            }
                        } else {
                            $is_overdue_reminder = 0;
                            $fvf_overdue_reminder_users = null;
                        }

                        // end@Nilesh

                        // Validate required fields
                        if (!$users || !$start_date || !$end_date) {
                            $rowErrors[] = "Row $row: Missing required fields (Area ID, Users, Start Date, or End Date)";
                            $this->db->trans_rollback();
                            throw new Exception("Row $row: Missing required fields. Please check your Excel file.");
                        }

                        //Excel converts date to number issue
                        if (is_numeric($start_date)) {
                            $start_date = ($start_date - 25569) * 86400;
                            $start_date = date("n/j/Y", $start_date);
                        }
                        if (is_numeric($end_date)) {
                            $end_date = ($end_date - 25569) * 86400;
                            $end_date = date("n/j/Y", $end_date);
                        }

                        $start_date = date('Y-m-d', strtotime($start_date));
                        $end_date = date('Y-m-d', strtotime($end_date));
                        if (date('Y', strtotime($start_date)) != $year || date('Y', strtotime($end_date)) != $year) {
                            $rowErrors[] = "Row $row: Start Date or End Date does not match the selected year.";
                            $this->db->trans_rollback();
                            throw new Exception("Row $row: Start Date or End Date does not match the selected year. Please check your Excel file.");
                        }

                        $frequency_days = $frequency == 'Custom' && !$frequency_days ? 1 : $frequency_days;

                        $users_new = $users ? implode(',', explode('##', $users)) : '';

                        $check_user = $this->db->query("SELECT GROUP_CONCAT(user_id) as user_ids FROM users WHERE user_id IN (" . $users_new . ") AND deleted_at = '0000-00-00 00:00:00' AND company_id = " . $this->company_id . "")->row();
                        $users = $check_user->user_ids ?? NULL;
                        if (!$users) {
                            $rowErrors[] = "Row $row: Invalid user IDs";
                            $this->db->trans_rollback();
                            throw new Exception("Row $row: Invalid user IDs. Please check your Excel file.");
                        }

                        //@kiran@24022026 - Remove required area_id in schedule and only validate below conditions if area id exists
                        if($area_id) 
                        {
                            //@kiran@06112025 - 398045 - bug- Even if just 2 machines are mapped to the checksheet in Set-up Infra controls and only machine check is enabled, all the machines are there in the dropdown when scheduling the checksheet. But only those 2 machines should come in dropdown
                            if(!$formData->fvf_main_areas){
                                throw new Exception('Areas are not mapped with checksheet id '.$form_id.'. Please map areas and try again.');
                            }
                            //end
                            
                            $area_data = $this->Sitefunction->fetchData("departments", array("department_id" => $area_id ?? 0), "department_id,plant_id,area_modules")[0] ?? "";
                            
                            if (!empty($area_data) && isset($area_data->area_modules)) {
                                $area_modules = explode(',', $area_data->area_modules);
                                if (!in_array($this->module_id, $area_modules)) {
                                    $this->db->trans_rollback();
                                    throw new Exception("Row $row: Area id $area_id is not mapped with the current module.");
                                }
                            }

                            if (!$area_data) {
                                $rowErrors[] = "Row $row: Invalid area ID";
                                $this->db->trans_rollback();
                                throw new Exception("Row $row: Invalid area ID. Please check your Excel file.");
                            }

                            //@kiran@06112025 - 398045 - bug- Even if just 2 machines are mapped to the checksheet in Set-up Infra controls and only machine check is enabled, all the machines are there in the dropdown when scheduling the checksheet. But only those 2 machines should come in dropdown
                            $form_areas_ex = explode(',', $formData->fvf_main_areas);
                            if (!in_array($area_id, $form_areas_ex)) {
                                $this->db->trans_rollback();
                                throw new Exception("Row $row: Area ID $area_id is not mapped with Checksheet id $form_id. Please map area and try again.");
                            }
                            //end@kiran

                            $plant_data = $this->Sitefunction->fetchData("plants", array("plant_id" => $area_data->plant_id ?? 0), "plant_id,site_id")[0] ?? "";
                            $site_id = $plant_data->site_id;
                            $plant_id = $plant_data->plant_id;
                        }
                        //end@kiran@24022026

                        $frequency_days = $frequency_days ? $frequency_days : 1;
                        $frequency_days = $this->scheduleFrequencyForSave($frequency_days, trim((string)$frequency) === 'Custom', 1);
                        if ($frequency_days === false) {
                            $this->db->trans_rollback();
                            throw new Exception("Row $row: Frequency Days must be a positive number.");
                        }
                        $frequency_daily = $this->scheduleFrequencyForSave($frequency_daily, trim((string)$frequency) === 'Daily', '');
                        if ($frequency_daily === false) {
                            $this->db->trans_rollback();
                            throw new Exception("Row $row: Frequency Daily must be a positive number.");
                        }

                        // @maulik@27022025 - ## start date can not be older then today's date
                        if (strtotime($start_date) < strtotime(date('Y-m-d'))) {
                            $this->db->trans_rollback();
                            throw new Exception("Row $row: Start date cannot be older than current date.");
                        }

                        // @maulik@24022025 - ## show alert when resource is not mapped with area
                        if($resource_id){
                            $isResourceMapped = $this->Sitefunction->fetchData("locations", array("location_id" => $resource_id, "department_id" => $area_id))[0] ?? "";
                            if(empty($isResourceMapped)) {
                                $this->db->trans_rollback();
                                throw new Exception("Row $row: The resource id $resource_id is not mapped with area id $area_id");
                            }
                            //@kiran@06112025 - 398045 - bug- Even if just 2 machines are mapped to the checksheet in Set-up Infra controls and only machine check is enabled, all the machines are there in the dropdown when scheduling the checksheet. But only those 2 machines should come in dropdown
                            $form_resources_ex = explode(',', $formData->fvf_main_resources);
                            if (!in_array($resource_id, $form_resources_ex)) {
                                $this->db->trans_rollback();
                                throw new Exception("Row $row: Resource ID $resource_id is not mapped with Checksheet id $form_id. Please map resource and try again.");
                            }
                            //end@kiran
                        }

                        // @maulik@27022025 - ## is schedule user ids mapped with current module or not
                        $scheduleUsers = explode(',', $users);
                        $invalidUsers = [];

                        foreach ($scheduleUsers as $user_id) {
                            $userData = $this->Sitefunction->fetchData("users", array("user_id" => $user_id), "user_id,user_modules")[0] ?? [];

                            if (!empty($userData) && isset($userData->user_modules)) {
                                $userModules = explode(',', $userData->user_modules);
                                if (!in_array($this->module_id, $userModules)) {
                                    $invalidUsers[] = $user_id;
                                }
                            }
                        }

                        if (!empty($invalidUsers)) {
                            $this->db->trans_rollback();
                            throw new Exception("Row $row: User ID(s) " . implode(', ', $invalidUsers) . " are not mapped with this module.");
                        }

                        // @maulik@27022025 - ## check if resource id is mapped with current module or not
                        if($resource_id){
                            $isResourceMappedWithModule = $this->Sitefunction->fetchData("machine_maps", array("location_id" => $resource_id, "module_id" => $this->module_id))[0] ?? [];
                            if(!$isResourceMappedWithModule){
                                $this->db->trans_rollback();
                                throw new Exception("Row $row: Resource id $resource_id is not mapped with current module");
                            }
                        }
                        // end@maulik

                        $insertData = array(
                            "fvf_schedule_scheduled_by" => $this->user_id,
                            "module_id" => $this->module_id,
                            "company_id" => $this->company_id,
                            "fvf_main_form_id" => $form_id,
                            "fvf_schedule_type" => 'Static',
                            "fvf_schedule_users" => $users,
                            "fvf_schedule_frequency" => trim($frequency),
                            "fvf_schedule_startdate" => $start_date,
                            "fvf_schedule_enddate" => $end_date,
                            "fvf_schedule_frequency_days" => $frequency_days,
                            "is_allow_once" => $is_allow_once && strtolower($is_allow_once) == 'yes' ? 1 : 0,
                            "is_not_planned" => $is_not_planned && strtolower($is_not_planned) == 'yes' ? 1 : 0,
                            "site_id" => $site_id ?? null,
                            "plant_id" => $plant_id ?? null,
                            "area_id" => $area_id ? $area_id : 0,
                            "shift_id" => $shift_id ? $shift_id : 0,
                            "resource_id" => $resource_id ? $resource_id : 0,
                            "subresource_id" => $subresource_id ? $subresource_id : 0,
                            "fvf_schedule_frequency_daily" => $frequency_daily ? $frequency_daily : '',
                            "fvf_schedule_status" => 1,
                            "created_at" => CURRENT_DATETIME,
                            "schedule_description" => $schedule_description,
                            "schedule_order_no" => $schedule_order_no,
                            "active_days" => $active_days && (trim($frequency) == 'Weekly' || trim($frequency) == 'Monthly') ? $active_days : NULL, // New Column @kiran@10112025#scheduledayselection
                            "is_overdue_reminder" => $is_overdue_reminder, //@Nilesh@07042026##NewColumn added
                            "fvf_overdue_reminder_users" => $fvf_overdue_reminder_users, //@Nilesh@07042026##NewColumn added
                        );

                        $users_final = array();
                        $users_ex = explode(',', $users);
                        foreach ($users_ex as $key => $value) {
                            $array_arg = $insertData;
                            $array_arg['startdate'] = $start_date;
                            $array_arg['enddate'] = $end_date;
                            $array_arg['schedule_user_id'] = $value;
                            $alreadycheck = $this->FormViaFormScheduleModel->checkAlreadyScheduleFvF($array_arg);
                            if (!$alreadycheck) {
                                $users_final[] = $value;
                            }
                        }
                        if (!$users_final){
                            throw new Exception("Row $row: All users already have schedules in the specified date range.");
                        }

                        $insertData['fvf_schedule_users'] = implode(',', $users_final);

                        $inserted_id = $this->Sitefunction->insertData("form_via_form_schedules", $insertData);

                        //Add-intervals
                        $scheduledata = (object) $insertData;
                        $scheduledata->fvf_schedule_id = $inserted_id;
                        $is_interval_created = $this->FormViaFormScheduleModel->createScheduleIntervals($scheduledata);
                        if (!$is_interval_created) {
                            $this->Sitefunction->deleteData("form_via_form_schedules", "fvf_schedule_id", $inserted_id);
                            $this->db->trans_rollback();
                            throw new Exception("Row $row: Failed to create schedule intervals.");
                        } else {
                            $this->Sitefunction->updateData("form_via_form_schedules", "fvf_schedule_id", $inserted_id, ["fvf_schedule_status" => 0]);
                        }

                        //@mitesh@22012026#ScheduleJobWorker
                        $this->Sitefunction->addQueueForFvfScheduleCombined($inserted_id,'application/controllers/admin/form_via_form/FormViaFormScheduleController.php > scheduleBulkUpload');
                        //end@mitesh@22012026#ScheduleJobWorker

                        $inserted_count[] = $inserted_id;
                    }
                }
                
                // Commit transaction if all operations succeeded
                $this->db->trans_commit();

                if (empty($inserted_count)) {
                    throw new Exception('No valid data found to insert. Please check your Excel file.');
                }

                $this->session->set_flashdata('success', 'Schedules inserted successfully.');

            } catch (Exception $e) {
                // Rollback transaction on error
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', $e->getMessage());
            }

            redirect($_SERVER['HTTP_REFERER']);
        }
        //end@kiran@03112025

        redirect($_SERVER['HTTP_REFERER']);
    }
    /*End-bulk-upload*/


    /*@kiran@18092023 - Schedule Reminder */
    public function scheduleReminderNew($schedule_id)
    {
        // @Nilesh@12052025##- get theme type new ui or old ui
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $scheduledata = $this->Sitefunction->fetchData(
            "form_via_form_schedules",
            array(
                "fvf_schedule_id" => $schedule_id
            ),
            "fvf_main_form_id,fvf_schedule_users"
        )[0] ?? "";

        if (!$scheduledata) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $list = $this->Sitefunction->fetchData(
            "form_via_form_schedule_reminders",
            array("fvf_schedule_id" => $schedule_id)
        );

        $data['fvf_schedule_id'] = $schedule_id;
        $data['scheduledata'] = $scheduledata;
        $data['users'] = $this->User->getUserdataFromIds($scheduledata->fvf_schedule_users);
        $data['list'] = $list;
        if(isset($selected_theme) && $selected_theme == 2){
            $this->load->view('form_via_form/schedule/schedule_reminder', $data);
        }else{
            $this->load->view('form_via_form/schedule/schedule_reminder_old', $data);
        }
    }
    public function scheduleReminderStore()
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_schedule_id = $this->input->post('fvf_schedule_id');
        $reminder_type = $this->input->post('reminder_type');
        $reminder_time = $this->input->post('reminder_time');
        $is_next_day = $this->input->post('is_next_day');
        $reminder_message = $this->input->post('reminder_message');
        $reminderMailContent = $this->input->post('reminder_mail_content');
        $user_ids = $this->input->post('user_ids');

        if (!$fvf_schedule_id || !$reminder_type || !$reminder_time) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insertData = array(
            "fvf_schedule_id" => $fvf_schedule_id,
            "reminder_type" => $reminder_type,
            "reminder_time" => $reminder_time,
            "is_next_day" => $is_next_day ? 1 : 0,
            "reminder_message" => $reminder_message,
            "reminder_mail_content" => $reminderMailContent,
            "user_ids" => is_array($user_ids) ? implode(',', array_filter($user_ids)) : null,
            "created_at" => CURRENT_DATETIME
        );

        $this->db->insert("form_via_form_schedule_reminders", $insertData);
        $this->session->set_flashdata('success', 'Schedule reminder created successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function scheduleReminderDelete($id)
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $this->Sitefunction->deleteData("form_via_form_schedule_reminders", "id", $id);
        $this->session->set_flashdata('success', 'Schedule reminder deleted successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }
    /*End*/
    //@bhavesh@11032026 ## change schedule end date
    public function changeScheduleStore()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $changeEndDate = $this->input->post('changeEndDate');
        $fvf_schedule_id = $this->input->post('fvf_schedule_id');
        $schedule_remark = $this->input->post('remark');

        if (!$fvf_schedule_id || !$changeEndDate) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $update_data = array(
            "fvf_schedule_enddate" => $changeEndDate,
            "change_sch_remark" => $schedule_remark ?? '',
            "change_sch_by" => $this->user_id,
            "change_sch_date" => CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME  
        );
        
        $this->Sitefunction->updateData("form_via_form_schedules", "fvf_schedule_id", $fvf_schedule_id, $update_data);
        
        $this->deleteScheduleIntervals(array(
                                        "fvf_schedule_id" => $fvf_schedule_id,
                                        "changeEndDate" => $changeEndDate
                                    ));
        
        $this->session->set_flashdata('success', 'Schedule deleted successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    //@bhavesh@12032026 ## delete schedule intervals
    public function deleteScheduleIntervals($args)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_schedule_id = $args['fvf_schedule_id'];
        //fetch the schedule frequency 
        $schedule = $this->Sitefunction->getIdWiseData("form_via_form_schedules", "fvf_schedule_id", $fvf_schedule_id);
        if(empty($schedule)){
            return false;
        }

        $schedule_frequency = $schedule->fvf_schedule_frequency;
        $schedule_user = explode(",", $schedule->fvf_schedule_users);
        $changeEndDate = $args['changeEndDate'];

        if (!$fvf_schedule_id) {
            return false;
        }

        //Now delete all intervals of this schedule which are greater than changeEndDate
        $this->db->where("fvf_schedule_id", $fvf_schedule_id);
        if($schedule_frequency == 'Weekly' || $schedule_frequency == 'Monthly' || $schedule_frequency == 'Custom'){
            $this->db->where("startdate > '" . $changeEndDate . "'");
        } else {
            $this->db->where("enddate > '" . $changeEndDate . "'");
        }
        $this->db->delete("form_via_form_schedule_intervals");
        //$this->db->last_query();

        //select the last entry of this schedule and then update the enddate as changeEndDate
        if(!empty($schedule_user)){
            $update_data = array();
            // fetch last entry for each user
            foreach($schedule_user as $user_id){
                $this->db->select("*");
                $this->db->from("form_via_form_schedule_intervals");
                $this->db->where("fvf_schedule_id", $fvf_schedule_id);
                $this->db->where("FIND_IN_SET($user_id, user_id)");
                $this->db->order_by("id", "DESC");
                $this->db->limit(1);
                $last_entry = $this->db->get()->row();
                // @bhavesh@12032026 ## if last entry is not found then do not update
                if ($last_entry) {
                    $update_data[] = array(
                        "id" => $last_entry->id,
                        "enddate" => $changeEndDate
                    );
                }
            }
            // @bhavesh@12032026 ## update batch data
            if(!empty($update_data)){
                $this->db->update_batch("form_via_form_schedule_intervals", $update_data, "id");
            }

            return true;
        }

        return false;
    }

    private function schedulePositiveNumber($value)
    {
        $value = trim((string)$value);
        if ($value === '' || !is_numeric($value)) {
            return null;
        }

        $number = (float)$value;
        if ($number < 1 || floor($number) != $number) {
            return null;
        }

        return (int)$number;
    }

    private function scheduleFrequencyForSave($value, $rejectInvalidText, $emptyDefault)
    {
        $trimmed = trim((string)$value);
        if ($trimmed === '') {
            return $emptyDefault;
        }

        $number = $this->schedulePositiveNumber($trimmed);
        if ($number === null) {
            return $rejectInvalidText ? false : $emptyDefault;
        }

        return $number;
    }

    private function rejectScheduleFrequencyInput($message, $isAjaxEdit)
    {
        if ($isAjaxEdit) {
            echo json_encode(array("message" => $message, "status" => 0));
            die();
        }

        $this->redirectWithScheduleFormError($message);
    }

    private function rememberScheduleCreateInput()
    {
        $fields = array(
            'area_id',
            'resource_id',
            'subresource_id',
            'fvf_schedule_users',
            'fvf_schedule_startdate',
            'fvf_schedule_enddate',
            'fvf_schedule_frequency',
            'active_days_selection',
            'fvf_schedule_frequency_days',
            'fvf_schedule_frequency_daily',
            'shift_id',
            'schedule_description',
            'schedule_json_data',
            'is_allow_once',
            'is_not_planned',
            'is_overdue_reminder',
            'is_allow_previous_day_schedule',
            'fvf_overdue_reminder_users',
        );
        $old = array();
        foreach ($fields as $field) {
            $old[$field] = $this->input->post($field);
        }
        $this->session->set_flashdata('schedule_create_old', $old);
    }

    private function redirectWithScheduleFormError($message)
    {
        $this->rememberScheduleCreateInput();
        $this->session->set_flashdata('error', $message);
        redirect($_SERVER['HTTP_REFERER']);
    }
}
