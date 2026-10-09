<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>
<style type="text/css">
    .hide {
        display: none;
    }

    .sort-option {
        display: flex;
        position: relative;
        left: 12rem;
        /* top: 4rem; */
        top: 66px;
        z-index: 95;
    }

    /* @maulik@16072024 - schedule description overlap issue */
    .overlap {
        word-wrap: break-word;
        word-break: normal;
    }

    .schedule-description-cell {
        max-width: 280px;
        vertical-align: top;
    }

    .schedule-description-text {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        overflow: hidden;
        word-break: break-word;
    }

    .schedule-description-text.is-expanded {
        display: block;
        -webkit-line-clamp: unset;
        overflow: visible;
    }

    .schedule-description-toggle {
        display: inline-block;
        margin-top: 4px;
        padding: 0;
        border: 0;
        background: none;
        color: #5867dd;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .schedule-description-toggle[hidden] {
        display: none;
    }

    div.dt-buttons{
        right: 0 !important;
    }

    #sample_1 th, #sample_1 td{
        min-width: 100px;
        max-width: auto;
    }

    /* end@maulik */
</style>
 <?php
    if ($user_role == 5) {
        $href = site_url() . 'admin/formviaform/gui/flow';
    } else if ($_GET['id']) { // @maulik@22112024 ##if schedule edit page is visible then on click of back button schedule list page should redirected
        $href = site_url() . 'admin/formviaform/schedule/list/' . $fvf_main_form_id;
    } else {
        if(isset($screen_type) && $screen_type == 'schedule'){
            $href = site_url('admin/formviaform/gui/flow');
        }else{
            $href = site_url() . 'admin/formviaform/gui/flow/create/new?fvf_main_form_id=' . $fvf_main_form_id . '&screen=schedule_list';
        }
    }
    $schedule_create_old = $this->session->flashdata('schedule_create_old');
    if (!is_array($schedule_create_old)) {
        $schedule_create_old = array();
    }
    $scheduleOldText = function ($key) use ($schedule_create_old) {
        $value = $schedule_create_old[$key] ?? '';
        if (is_array($value)) {
            return '';
        }
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };
    $scheduleOldSelected = function ($key, $optionValue) use ($schedule_create_old) {
        if (!array_key_exists($key, $schedule_create_old) || $schedule_create_old[$key] === null || $schedule_create_old[$key] === '') {
            return '';
        }
        $current = $schedule_create_old[$key];
        if (is_array($current)) {
            return in_array((string) $optionValue, array_map('strval', $current), true) ? 'selected' : '';
        }
        return (string) $current === (string) $optionValue ? 'selected' : '';
    };
    $scheduleOldChecked = function ($key) use ($schedule_create_old) {
        $current = $schedule_create_old[$key] ?? null;
        return ($current === '1' || $current === 1 || $current === 'on') ? 'checked' : '';
    };
    $oldScheduleFrequency = (string) ($schedule_create_old['fvf_schedule_frequency'] ?? '');
    $hasRestoredFrequency = $oldScheduleFrequency !== '';
    $showActiveDays = in_array($oldScheduleFrequency, array('Daily', 'Weekly', 'Monthly'), true);
    $showFrequencyDays = !$hasRestoredFrequency || $oldScheduleFrequency === 'Custom';
    $showFrequencyDaily = !$hasRestoredFrequency || $oldScheduleFrequency === 'Daily';
?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <a href="<?= $href ?>" class="btn btn-white hidden ">Back</a>
            <a href="<?= site_url(); ?>admin/formviaform/schedules/bulk-upload?fvf_main_form_id=<?= $fvf_main_form_id; ?>" class="btn btn-white hidden" style="float: right;"><img src="<?= site_url(); ?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</a>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text" style="word-break: break-word;" >
						<strong>Main form schedules </strong>: <?= $formdata->fvf_main_form_name; ?>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
             <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/schedule/store">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                <?php if (!$edit_data): ?>
                    <div class="m-portlet__body pb-0 pt-10">
                        <div class="row col-md-12">
                            <input type="hidden" name="fvf_schedule_type" value="Static">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label" for="area_id"><strong>Area</strong></label>
                                    <select class="form-control m-select2" name="area_id" id="area_id" style="width: 100%;" >
                                        <option value=""></option>
                                        <?php foreach ($arealist as $key => $value): ?>
                                            <option value="<?= $value->department_id; ?>" <?= $scheduleOldSelected('area_id', $value->department_id); ?>><?= $value->department_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Resource</strong></label>
                                    <select class="form-control m-select2" name="resource_id" id="resource_id" style="width: 100%;" >
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Sub Resource</strong></label>
                                    <select class="form-control m-select2" name="subresource_id" id="subresource_id" style="width: 100%;" >
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4  mt-2">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Users<span id="alert">*</span></strong></label>
                                    <select class="form-control m-select2" id="schedule_users" name="fvf_schedule_users[]" multiple="" required style="width: 100%;" >
                                        <option value="0" <?= $scheduleOldSelected('fvf_schedule_users', '0'); ?>>All</option><!-- @maulik@20-11-2024 ## add value="all" -->
                                        <?php
                                        foreach ($userlist as $key => $value) {
                                        ?>
                                            <option value="<?= $value->user_id; ?>" <?= $scheduleOldSelected('fvf_schedule_users', $value->user_id); ?>><?= $value->name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group m-form__group row ">
                                    <label class="form-label"><strong>Start Date<span id="alert">*</span></strong></label>
                                    <input class="form-control m-input" type="text" value="<?= $scheduleOldText('fvf_schedule_startdate'); ?>" id="schedule_start_date_id" name="fvf_schedule_startdate" required="" autocomplete="off" placeholder="Enter Start Date" style="width: 100%;"  > <!-- @maulik23102024 - ## prevent autocomplete-->
                                </div>
                            </div>
                            <div class="col-md-4 mt-2" id="scheduleEndDate">
                                <div class="form-group m-form__group row ">
                                    <label class="form-label"><strong>End Date<span id="alert">*</span></strong></label>
                                    <input class="form-control m-input" type="text" value="<?= $scheduleOldText('fvf_schedule_enddate'); ?>" id="schedule_end_date_id" name="fvf_schedule_enddate" required autocomplete="off" placeholder="Enter End Date" style="width: 100%;"  > <!-- @maulik23102024 - ## prevent autocomplete-->
                                </div>
                            </div>
                            <div class="col-md-4 mt-2" id="scheduleFrequencyDiv">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Frequency<span id="alert">*</span></strong></label>
                                    <select class="form-control m-select2" name="fvf_schedule_frequency" id="scheduleFrequency" required style="width: 100%;">
                                        <option value="">Select Frequency</option>
                                        <?php
                                        $data_frequency = array("Daily", "Weekly", "Monthly", "Custom");
                                        foreach ($data_frequency as $key => $value) {
                                        ?>
                                            <option value="<?= $value; ?>" <?= $scheduleOldSelected('fvf_schedule_frequency', $value); ?>><?= $value; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- @kiran@05112025#scheduledayselection - 397874 - A feature for weekly & monthly schedules by which admin will be able to select any particular date withing these intervals. Now this audit will be visible to user on schedule screen on that day only which is selected -->
                            <div class="col-md-4 mt-2" id="scheduleActiveDayDiv" style="<?= $showActiveDays ? '' : 'display:none;'; ?>">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Active Days<small>(Leave blank for all day)</small></strong></label>
                                    <div class="d-flex flex-wrap" style="width:100% !important;">
                                        <select class="form-control m-select2" name="active_days_selection[]" id="active_days_selection" multiple="" style="width:100% !important;">
                                        <?php
                                        $dayFull = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                                        $dayValue = 1; // 1:Monday, 2:Tuesday, ..., 7:Sunday
                                        foreach ($dayFull as $fullDay) {
                                        ?>
                                            <option value="<?= $dayValue; ?>" <?= $scheduleOldSelected('active_days_selection', $dayValue); ?>><?= $fullDay; ?></option>
                                        <?php
                                            $dayValue++; 
                                        } 
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- end@kiran@05112025#scheduledayselection -->
                            <div class="col-md-4 mt-2" id="scheduleFrequencyDays" style="<?= $showFrequencyDays ? '' : 'display:none;'; ?>">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Frequency Days</strong></label>
                                    <input class="form-control m-input" type="number" min="1" step="1" inputmode="numeric" value="<?= $scheduleOldText('fvf_schedule_frequency_days'); ?>" placeholder="Enter Frequency Days" name="fvf_schedule_frequency_days" id="fvf_schedule_frequency_days_id" style="width: 100%;" >
                                </div>
                            </div>
                            <div class="col-md-4 mt-2" id="scheduleFrequencyDaily" style="<?= $showFrequencyDaily ? '' : 'display:none;'; ?>">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Frequency Daily (Shift)</strong></label>
                                    <input class="form-control m-input" type="number" min="1" step="1" inputmode="numeric" value="<?= $scheduleOldText('fvf_schedule_frequency_daily'); ?>" placeholder="Enter Frequency Daily" name="fvf_schedule_frequency_daily" id="fvf_schedule_frequency_daily_id" style="width: 100%;"  >
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Shift</strong></label>
                                    <select class="form-control m-select2" name="shift_id" id="shift_id" style="width: 100%;" >
                                        <option value=""></option>
                                        <?php foreach ($shift_data as $key => $srow): ?>
                                            <option value="<?= $srow->shift_id; ?>" <?= $scheduleOldSelected('shift_id', $srow->shift_id); ?>><?= $srow->shift_name; ?>(<?= $srow->start_time; ?> - <?= $srow->end_time; ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <!-- #SCHEDULEDESCRIPTION @maulik@12072024 - Add schedule description field -->
                            <div class="col-md-4 mt-2">
                                <div class="form-group m-form__group row">
                                    <label class="form-label" for="schedule_description"><strong>Description</strong></label>
                                    <textarea class="form-control m-input" rows="2" placeholder="Schedule Description" name="schedule_description" id="schedule_description" style="width: 100%;" ><?= $scheduleOldText('schedule_description'); ?></textarea>
                                </div>
                            </div>
                            <!-- End@maulik -->
                            <!-- @maulik@22112024 - ##schedulejsondata -->
                            <div class="col-md-4 mt-2" id="schedule_json_data_div">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Schedule JSON Data</strong></label>
                                    <textarea class="form-control m-input" type="text" rows="2" placeholder='Eg:- {"Part Name":"Scruw","Model Name":"Plusar-150","Qty":500}' name="schedule_json_data" id="schedule_json_data" style="width: 100%;" ><?= $scheduleOldText('schedule_json_data'); ?></textarea>
                                    <p id="jsonStatus" style="color:red;"></p> <!-- To show status messages -->
                                </div>
                            </div>
                            <!-- end -->
                            <div class="col-md-12 mt-3" style="display: flex;">
                                <div class="form-group ml-3">
                                    <div class="m-checkbox-inline mt-1">
                                        <label for="is_allow_once" class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="is_allow_once" id="is_allow_once" value="1" <?= $scheduleOldChecked('is_allow_once'); ?>> <strong>Allow Once</strong>
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group ml-3">
                                    <div class="m-checkbox-inline mt-1">
                                        <label for="is_not_planned" class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="is_not_planned" id="is_not_planned" value="1" <?= $scheduleOldChecked('is_not_planned'); ?>> <strong>Allow Mark as not Planned</strong>
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group ml-3">
                                    <div class="m-checkbox-inline mt-1">
                                        <label for="is_overdue_reminder" class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="is_overdue_reminder" id="is_overdue_reminder" value="1" <?= $scheduleOldChecked('is_overdue_reminder'); ?>> <strong>overdue reminder</strong>
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group ml-3">
                                    <div class="m-checkbox-inline mt-1">
                                        <label for="is_allow_previous_day_schedule" class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="is_allow_previous_day_schedule" id="is_allow_previous_day_schedule" value="1" <?= $scheduleOldChecked('is_allow_previous_day_schedule'); ?>> <strong>Allow Previous Day Schedule</strong>
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- overdue reminder check users #vipin@06Apr2023-->
                            <div class="col-md-12  mt-2" id="overdue_reminder_users_show">
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Overdue Reminder Users<span id="alert">*</span></strong></label>
                                    <select class="form-control m-select2" id="overdue_reminder_users" name="fvf_overdue_reminder_users[]" multiple="" required style="width: 100%;" >
                                        <option value="" <?= $scheduleOldSelected('fvf_overdue_reminder_users', ''); ?>>All</option>
                                        <?php
                                        foreach ($userlist as $key => $value) {
                                        ?>
                                            <option value="<?= $value->user_id; ?>" <?= $scheduleOldSelected('fvf_overdue_reminder_users', $value->user_id); ?>><?= $value->name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- end overdue reminder check users list #vipin@06Apr2023-->
                        </div>
                    </div>
                <?php else: ?>
                    <input type="hidden" value="<?= $edit_data->fvf_schedule_id; ?>" name="id">
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row pb-0">
                                    <label style="width:100%;text-align: left;" class="form-label"><strong>Id : </strong><?= $edit_data->fvf_schedule_id; ?></label>
                                    <label style="width:100%;text-align: left;" class="form-label"><strong>Frequency : </strong><?= $edit_data->fvf_schedule_frequency; ?></label>
                                    <?php if ($edit_data->fvf_schedule_frequency == 'Custom'): ?>
                                        <label style="width:100%;text-align: left;" class="form-label"><strong>Frequency Days: </strong><?= htmlspecialchars((string)$edit_data->fvf_schedule_frequency_days, ENT_QUOTES, 'UTF-8'); ?></label>
                                    <?php endif; ?>
                                    <label style="width:100%;text-align: left;" class="form-label"><strong>Start-date : </strong><?= $edit_data->fvf_schedule_startdate; ?></label>
                                    <label style="width:100%;text-align: left;" class="form-label"><strong>End-date : </strong><?= $edit_data->fvf_schedule_enddate; ?></label>
                                    <label style="width:100%;text-align: left;" class="form-label"><strong>Frequency Daily (Shift): </strong><?= htmlspecialchars((string)$edit_data->fvf_schedule_frequency_daily, ENT_QUOTES, 'UTF-8'); ?></label>
                                </div>

                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Users<span id="alert">*</span></strong></label>
                                    <select class="form-control m-select2" id="schedule_users" name="fvf_schedule_users[]" multiple="" required style="width: 100%;" >
                                        <option value="0">All</option> <!-- @maulik@13-11-2024 ## add value="all" -->
                                        <?php
                                        foreach ($userlist as $key => $value) {
                                            if ($edit_data && $edit_data->fvf_schedule_users && in_array($value->user_id, explode(',', $edit_data->fvf_schedule_users))) {
                                                $selected = "selected";
                                            } else {
                                                $selected = "";
                                            }
                                        ?>
                                            <option value="<?= $value->user_id; ?>" <?= $selected; ?>><?= $value->name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group m-form__group row">
                                    <label class="form-label"><strong>Description</strong></label>
                                    <textarea class="form-control m-input" rows="3" placeholder="Schedule Description" name="schedule_description" id="schedule_description" style="width: 100%;"><?= htmlspecialchars((string) ($edit_data->schedule_description ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>
                                <!-- @maulik@22112024 - ##schedulejsondata -->
                                <div class="form-group" id="schedule_json_data_div">
                                    <div class="form-group m-form__group row">
                                        <label class="form-label"><strong>Schedule JSON Data</strong></label>
                                        <!-- <input class="form-control m-input" type="text" value="<?= htmlspecialchars($edit_data->schedule_json_data ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="" name="schedule_json_data" id="schedule_json_data"> -->
                                        <textarea class="form-control m-input" type="text" rows="5" placeholder='Eg:- {"Part Name":"Scruw","Model Name":"Plusar-150","Qty":500}' name="schedule_json_data" id="schedule_json_data" style="width: 100%;" ><?= htmlspecialchars($edit_data->schedule_json_data ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                        <p id="jsonStatus" style="color:red;"></p> <!-- To show status messages -->
                                    </div>
                                </div>
                                <!-- end -->
                                <!-- overdue reminder check & users #vipin@06Apr2023-->
                                <div class="form-group m-form__group row">
                                    <div class="m-checkbox-inline mt-1">
                                        <label for="is_overdue_reminder" class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="is_overdue_reminder" id="is_overdue_reminder" <?= (($edit_data->is_overdue_reminder == 1) ? 'checked' : '') ?> value="1"> <strong>overdue reminder</strong>
                                            <span></span>
                                        </label>
                                    </div>
                                    <div class="m-checkbox-inline mt-1 ml-3">
                                        <label for="is_allow_previous_day_schedule" class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="is_allow_previous_day_schedule" id="is_allow_previous_day_schedule" <?= (!empty($edit_data->is_allow_previous_day_schedule) ? 'checked' : '') ?> value="1"> <strong>Allow Previous Day Schedule</strong>
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="form-group m-form__group row" id="overdue_reminder_users_show">
                                    <label class="form-label"><strong>Overdue Reminder Users</strong></label>
                                    <select class="form-control m-select2" id="overdue_reminder_users" name="fvf_overdue_reminder_users[]" multiple="" required style="width: 100%;" >
                                        <option value="">All</option>
                                        <?php
                                        foreach ($userlist as $key => $value) {
                                            if ($edit_data && $edit_data->fvf_overdue_reminder_users && in_array($value->user_id, explode(',', $edit_data->fvf_overdue_reminder_users))) {
                                                $selected = "selected";
                                            } else {
                                                $selected = "";
                                            }
                                        ?>
                                            <option value="<?= $value->user_id; ?>" <?= $selected; ?>><?= $value->name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <!-- end overdue reminder check users-->

                                <!-- @kiran@05112025#scheduledayselection - 397874 - A feature for weekly & monthly schedules by which admin will be able to select any particular date withing these intervals. Now this audit will be visible to user on schedule screen on that day only which is selected -->
                                <?php if($edit_data->fvf_schedule_frequency == 'Weekly' || $edit_data->fvf_schedule_frequency == 'Monthly' || $edit_data->fvf_schedule_frequency == 'Daily'):?>
                                    <div class="col-md-12 row" id="scheduleActiveDayDiv">
                                        <div class="form-group m-form__group row">
                                            <label class="form-label">Active Days<small>(Leave blank for all day)</small></label>
                                            <div class="d-flex flex-wrap" style="width:100% !important;">
                                                <select class="form-control m-select2" name="active_days_selection[]" id="active_days_selection" multiple="" style="width:100% !important;">
                                                <?php
                                                $dayFull = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                                                $dayValue = 1; // 1:Monday, 2:Tuesday, ..., 7:Sunday
                                                $active_days_selected = [];
                                                if($edit_data && $edit_data->active_days){
                                                    $active_days_selected = explode(',', $edit_data->active_days);
                                                }
                                                foreach ($dayFull as $fullDay) {
                                                ?>
                                                    <option value="<?= $dayValue; ?>" <?=in_array($dayValue,$active_days_selected) ? 'selected' : '';?>><?= $fullDay; ?></option>
                                                <?php
                                                    $dayValue++; 
                                                } 
                                                ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif;?>
                                <!-- end@kiran@05112025#scheduledayselection -->
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success hidden" id="submit-btn">
                                    Submit
                                </button>
                                <a href="<?= site_url(); ?>admin/formviaform/schedule/list/<?= $fvf_main_form_id; ?>" class="btn btn-secondary hidden"> Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php if (!$edit_data): ?>
        <div class="m-portlet m-portlet--mobile">
		    <div class="m-portlet__body table-responsive">
                <div class="form-group col-sm-2 sort-option" style="display: none;margin-left:60px;">
                    <!-- <label for="sort_order">Sorting &nbsp;&nbsp;&nbsp;&nbsp;</label> -->
                    <select class="form-control" id="sort_order" style="position: relative;top: -7px;min-width:67%;left:10px;">
                        <option value="asc" selected>ASC</option>
                        <option value="desc">DESC</option>
                    </select>
                </div>
                <table id="sample_1" class="table-bordered display hidden" style="width:100%">
                    <thead>
                        <tr>
                            <th>Schedule-ID</th>
                            <th>Users</th>
                            <th>Form Name</th>
                            <th>Area</th>
                            <th>Resource</th>
                            <th>Sub Resource</th>
                            <th>Frequency</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Start date</th>
                            <th>End date</th>
                            <th>Shift</th>
                            <th>Allow Once</th>
                            <th>Not Planned</th>
                            <th>Overdue Reminder</th>
                            <th>Overdue Reminder Users</th>
                            <th>Active Days</th>
                            <th>Notify</th>
                            <th style="text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($listdata as $key => $value) {
                            $shift_name = $this->SitefunctionIot->get_data_by_id("tbl_shift", "shift_id", $value->shift_id, "shift_name")[0]->shift_name ?? '';
                            $fvf_schedule_users = "";
                            if ($value->fvf_schedule_users) {
                                $fvf_schedule_users = $this->User->getUsernamesFromIds($value->fvf_schedule_users);
                            }
                            $area_name = "";
                            if ($value->area_id) {
                                $area_data = $this->Sitefunction->fetchData("departments", array("department_id" => $value->area_id), "department_name");
                                $area_name = $area_data ? $area_data[0]->department_name : "";
                            }
                            $resource_name = "";
                            if ($value->area_id) {
                                $resource_data = $this->Sitefunction->fetchData("locations", array("location_id" => $value->resource_id), "location_name");
                                $resource_name = $resource_data ? $resource_data[0]->location_name : "";
                            }
                            $subresource_name = "";
                            if ($value->subresource_id) {
                                $subresource_data = $this->Sitefunction->fetchData("subresources", array("subresource_id" => $value->subresource_id), "subresource_name");
                                $subresource_name = $subresource_data ? $subresource_data[0]->subresource_name : "";
                            }
                            //vipin@06Apr2023
                            $fvf_overdue_reminder_users = "";
                            if ($value->fvf_overdue_reminder_users) {
                                $fvf_overdue_reminder_users = $this->User->getUsernamesFromIds($value->fvf_overdue_reminder_users);
                            }
                            //@kiran@05112025#scheduledayselection
                            $active_days_name = $this->FormViaFormScheduleModel->getScheduleActiveDaysName($value->active_days);
                            //end
                        ?>
                            <tr>
                                <td><?= $value->fvf_schedule_id; ?></td>
                                <td><?= $fvf_schedule_users; ?></td>
                                <td><?= $formdata->fvf_main_form_name; ?></td>
                                <td><?= $area_name; ?></td>
                                <td><?= $resource_name; ?></td>
                                <td><?= $subresource_name; ?></td>
                                <td><?= $value->fvf_schedule_frequency; ?></td>
                                <td><?= $value->fvf_schedule_type == 1 ? 'Dynamic' : 'Static'; ?></td>
                                <td class="overlap schedule-description-cell">
                                    <?php $scheduleDescription = (string) ($value->schedule_description ?? ''); ?>
                                    <div class="schedule-description-text"><?= nl2br(htmlspecialchars($scheduleDescription, ENT_QUOTES, 'UTF-8')); ?></div>
                                    <?php if (trim($scheduleDescription) !== ''): ?>
                                        <button type="button" class="schedule-description-toggle" hidden>Read more</button>
                                    <?php endif; ?>
                                </td>
                                <td><?= $value->fvf_schedule_startdate != "0000-00-00" ? date("m/d/Y", strtotime($value->fvf_schedule_startdate)) : ""; ?></td>
                                <td><?= $value->fvf_schedule_enddate != "0000-00-00" ? date("m/d/Y", strtotime($value->fvf_schedule_enddate)) : ""; ?></td>
                                <td><?= $shift_name ?></td>
                                <td><?= $value->is_allow_once ? "Yes" : "No"; ?></td>
                                <td><?= $value->is_not_planned ? "Yes" : "No"; ?></td>
                                <td><?= $value->is_overdue_reminder ? "Yes" : "No"; ?></td>
                                <!--vipin@06Apr2023 -->
                                <!--@maulik@12092024 - show overdue reminder users if overdue reminder checkbox is checked -->
                                <td><?= $fvf_overdue_reminder_users ?></td>
                                <!-- end@maulik -->
                                <!-- @kiran@05112025#scheduledayselection -->
                                <td><?=$active_days_name;?></td>
                                <!-- end -->
                                <td>
                                    <!-- <a href="<?= site_url(); ?>admin/formviaform/schedule/reminder/<?= $value->fvf_schedule_id; ?>" class="btn btn-secondary">Add Notify</a> -->

                                    <a href="<?= site_url(); ?>admin/formviaform/schedule/reminder/<?= $value->fvf_schedule_id; ?>" style="background-color: #f3f6f9;text-transform: none;" class="btn btn-white hidden" id="btnAddUser" ><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Add Notify</button>

                                </td>
                                <td align="center">
                                    <!-- <a href="<?= site_url(); ?>admin/formviaform/schedule/list/<?= $fvf_main_form_id; ?>?id=<?= $value->fvf_schedule_id; ?>"><i class="flaticon-edit-1 editIcon"></i></a> -->
                                    <!-- <a href="<?= site_url(); ?>admin/formviaform/schedule/delete/<?= $value->fvf_schedule_id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a> -->

                                    <!-- @kiran Skip schedule -->
                                    <!-- <button class="btn btn-secondary" data-toggle="modal" data-target="#schedule-skip<?= $value->fvf_schedule_id; ?>">Skip schedule</button> -->
                                    <div class="modal fade" id="schedule-skip<?= $value->fvf_schedule_id; ?>" tabindex="-1"
                                        role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        Schedule Skip
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">
                                                            &times;
                                                        </span>
                                                    </button>
                                                </div>
                                                <div class="modal-body pt-0">
                                                    
                                                    <form method="post" action="<?= site_url(); ?>admin/schedule/skip-schedule/store">
                                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                                        <input type="hidden" name="fvf_schedule_id" value="<?= $value->fvf_schedule_id; ?>">
                                                        <div class="m-portlet__body">
                                                            <div class="row mt-2">
                                                                <div class="col-md-6">
                                                                    <div class="form-group m-form__group">
                                                                        <label>From-Date</label>
                                                                        <input type="date" class="form-control" name="skip_fromdate" value="<?= $value->skip_fromdate ? date('d-m-Y',strtotime($value->skip_fromdate)) : ''; ?>" min="<?=$value->fvf_schedule_startdate;?>"  max="<?=$value->fvf_schedule_enddate;?>"  required>
                                                                        <!-- @kiran@12052025-Bug - QA Server - For skip schedule feature, maximum date range for both schedule and skip schedule should be same (Added min,max) -->
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group m-form__group">
                                                                        <label>To-Date</label>
                                                                        <input type="date" class="form-control" name="skip_todate" value="<?= $value->skip_todate ? date('d-m-Y',strtotime($value->skip_todate)) : ''; ?>" 
                                                                        min="<?=$value->fvf_schedule_startdate;?>"  max="<?=$value->fvf_schedule_enddate;?>"
                                                                        required>
                                                                        <!-- @kiran@12052025-Bug - QA Server - For skip schedule feature, maximum date range for both schedule and skip schedule should be same (Added min,max) -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="m-portlet__foot m-portlet__foot--fit">
                                                            <div class="m-form__actions">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <button type="submit" class="btn btn-success">Submit</button>
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end -->

                                    <!-- @bhavesh11032026 - Change schedule -->
                                    <div class="modal fade" id="scheduleChange<?= $value->fvf_schedule_id; ?>" tabindex="-1"
                                        role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        Schedule Change
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">
                                                            &times;
                                                        </span>
                                                    </button>
                                                </div>
                                                <div class="modal-body pt-0">
                                                    
                                                    <form class="m-form m-form--fit" method="post" action="<?= site_url(); ?>admin/form_via_form/FormViaFormScheduleController/changeScheduleStore">
                                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                                        <input type="hidden" name="fvf_schedule_id" value="<?= $value->fvf_schedule_id; ?>">
                                                        <div class="m-portlet__body">
                                                            <?php
                                                            $today = date('Y-m-d');
                                                            $tomorrow = date('Y-m-d', strtotime('+1 day'));
                                                            $minDate = date('Y-m-d', strtotime($value->fvf_schedule_startdate));
                                                            $maxDate = date('Y-m-d', strtotime($value->fvf_schedule_enddate));

                                                            // Determine the actual min date for selection
                                                            // If minDate is smaller than tomorrow, use tomorrow as min
                                                            // Otherwise use minDate, even if minDate is smaller than tomorrow
                                                            // Also use minDate if user role is 2
                                                            $actualMinDate = $this->user_role == 2 ? $minDate : (($minDate < $tomorrow) ? $tomorrow : $minDate);

                                                            // Also set a default value (optional - you can leave it empty)
                                                            $defaultValue = ''; // Start with empty
                                                            // If you want to preselect a date, uncomment below:
                                                            // $defaultValue = ($actualMinDate <= $maxDate) ? $actualMinDate : '';
                                                            ?>
                                                            <div class="row mt-2">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label class="form-label" style="float: left;">End Date</label>
                                                                        <input type="date" class="form-control" name="changeEndDate" 
                                                                        value="<?= $defaultValue; ?>" 
                                                                        min="<?= $actualMinDate; ?>" 
                                                                        max="<?= $maxDate; ?>" 
                                                                        onchange="validateDate(this)"
                                                                        onkeyup="this.value=''" 
                                                                        onkeydown="return false;" 
                                                                        required>
                                                                        <!-- @kiran@12052025-Bug - QA Server - For skip schedule feature, maximum date range for both schedule and skip schedule should be same (Added min,max) -->
                                                                    </div>
                                                                </div>
                                                            </div>  
                                                            <div class="row mt-2">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label class="form-label" style="float: left;">Change Schedule Remark</label>
                                                                        <textarea class="form-control" name="remark" rows="3" required></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="m-portlet__foot m-portlet__foot--fit">
                                                            <div class="m-form__actions">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <button type="submit" class="btn btn-success">Submit</button>
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End @bhavesh11032026 -->

                                    <div class="dropdown">
										<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                			<img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                            			</a>
						  				<div class="dropdown-menu dropdown-menu-right">
											<a class="dropdown-item mapUser" href="javascript:void(0)" data-toggle="modal" data-target="#schedule-skip<?= $value->fvf_schedule_id; ?>" ><img src="<?=site_url();?>assets/image_used/Manage.svg?&gt;" alt="Skip schedule"> Skip schedule </a>

											<a class="dropdown-item editSapBtn" href="<?= site_url(); ?>admin/formviaform/schedule/list/<?= $fvf_main_form_id; ?>?id=<?= $value->fvf_schedule_id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" style="width: 17px; height: 17px;"> Edit </a>

											<a class="dropdown-item" href="<?= site_url(); ?>admin/formviaform/schedule/delete/<?= $value->fvf_schedule_id; ?>" onclick="return confirm('Are you sure want to delete?'')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>

                                            <a class="dropdown-item changeSchedule" href="javascript:void(0)" data-toggle="modal" data-target="#scheduleChange<?= $value->fvf_schedule_id; ?>" ><img src="<?=site_url();?>assets/image_used/edit.svg?&gt;" alt="Change schedule"> Change schedule </a>
						  				</div>
									</div>

                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
                <!--end: Datatable -->
            </div>
        </div>
    <?php endif; ?>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
    $(document).ready(function() {
        $('.sort-option').show();
        var schedule_sort_order_cookie = getCookie('schedule_sort_order_cookie');
        if (schedule_sort_order_cookie) {
            $('#sort_order').val(schedule_sort_order_cookie);
        }
        let dataTable = $('#sample_1').DataTable();
        dataTable.order([0, schedule_sort_order_cookie]).draw();
    });
</script>
<script type="text/javascript">
    function scheduleDescriptionOverflows(text) {
        var wasExpanded = text.classList.contains('is-expanded');
        text.classList.remove('is-expanded');
        var clampedHeight = text.clientHeight;
        text.classList.add('is-expanded');
        var fullHeight = text.scrollHeight;
        if (!wasExpanded) {
            text.classList.remove('is-expanded');
        }
        return fullHeight > clampedHeight + 1;
    }

    function refreshScheduleDescriptionToggles() {
        $('.schedule-description-text').each(function () {
            var button = this.nextElementSibling;
            if (!button || !button.classList.contains('schedule-description-toggle')) {
                return;
            }
            button.hidden = !scheduleDescriptionOverflows(this);
        });
    }

    $(document).on('click', '.schedule-description-toggle', function () {
        var text = this.previousElementSibling;
        if (!text) {
            return;
        }
        var expanded = text.classList.toggle('is-expanded');
        this.textContent = expanded ? 'Read less' : 'Read more';
    });

    $('#sample_1').dataTable({
        // ordering: false, // Disable sorting for all columns
        order: [],
        dom: 'fBrtlip',
        scrollX: true,
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                    format: {
                        body: function(data, row, column, node) {
                            var descriptionText = $(node).find('.schedule-description-text').text();
                            if (descriptionText) {
                                return descriptionText;
                            }
                            if (column === 3 || column === 4) {
                                // For columns 3 and 4, format the data as text
                                return '="' + data + '"';  // Excel formula to force text
                            }
                            return data;
                        }
                    }
                }
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 50,
        drawCallback: function () {
            refreshScheduleDescriptionToggles();
        },
        // aoColumnDefs: [{
        //     bSortable: false,
        //     aTargets: [-1]
        // }]
    });

    $('#sort_order').change(function() {
        let fvf_main_form_id = <?= $fvf_main_form_id ?>;
        let sortOrder = $(this).val(); // Get selected sort order
        setCookie('schedule_sort_order_cookie', sortOrder, 365);
        let dataTable = $('#sample_1').DataTable();
        $.ajax({
            url: '<?= site_url() ?>/admin/formviaform/schedule/list/' + fvf_main_form_id,
            method: 'POST',
            data: {
                sort_order: sortOrder,
            },
            success: function(response) {
                dataTable.order([0, sortOrder]).draw();
            },
            error: function(xhr, status, error) {
                console.log(error)
            }
        });
    });
</script>

<script type="text/javascript">
    $('#scheduleTypeId').select2({
        placeholder: "Select Type"
    });
    $("#schedule_users").select2({
        placeholder: "Select Users",
    });
    //vipin@06Apr2023
    $("#overdue_reminder_users").select2({
        placeholder: "Select Users",
    });
    $("#scheduleFrequency").select2({
        placeholder: "Select Frequency",
    });
    $("#area_id").select2({
        placeholder: "Select Area",
    });
    $("#shift_id").select2({
        placeholder: "Select Shift",
    });
    $("#resource_id").select2({
        placeholder: "Select Resource",
    });
    $("#subresource_id").select2({
        placeholder: "Select Resource",
    });
    //@kiran@05112025#scheduledayselection
    $("#active_days_selection").select2({
        placeholder: "Select Active Days",
    });
    //end@kiran@05112025#scheduledayselection
    var currentYear = new Date().getFullYear();
    var maxDate = new Date(currentYear, 11, 31);
    $("#schedule_start_date_id").datepicker({
        todayHighlight: true,
        startDate: "now()",
        endDate: maxDate,
        orientation: "bottom auto",
    }).on('changeDate', function(ev) {
        var startDate = new Date();
        var year = startDate.getFullYear();
        var month = startDate.getMonth();
        var day = startDate.getDate();
        $('#schedule_end_date_id').datepicker('setDate', maxDate);
    });
    $("#schedule_end_date_id").datepicker({
        todayHighlight: true,
        startDate: "now()",
        endDate: maxDate,
        orientation: "bottom auto"
    });
</script>

<script type="text/javascript">
    //vipin@06Apr2023
    <?php
    $keepOverdueUsersOpen = ($edit_data && $edit_data->is_overdue_reminder == '1')
        || !empty($schedule_create_old['is_overdue_reminder']);
    if (!$keepOverdueUsersOpen) { ?>
        $('#overdue_reminder_users').prop('required', false);
        $('#overdue_reminder_users_show').hide();
    <?php } ?>
    function applyScheduleFrequencyVisibility(frequency) {
        $('#scheduleFrequencyDays').hide();
        $('#scheduleFrequencyDaily').hide();
        $('#scheduleActiveDayDiv').hide();
        if (frequency === 'Custom') {
            $('#scheduleFrequencyDays').show();
        }
        if (frequency === 'Daily') {
            $('#scheduleFrequencyDaily').show();
        }
        if (frequency === 'Weekly' || frequency === 'Monthly' || frequency === 'Daily') {
            $('#scheduleActiveDayDiv').show();
        }
    }

    $('#scheduleFrequency').on('change', function() {
        var frequency = $(this).val();
        $('#fvf_schedule_frequency_days_id').val('');
        keepPositiveScheduleNumber(document.getElementById('fvf_schedule_frequency_days_id'));
        keepPositiveScheduleNumber(document.getElementById('fvf_schedule_frequency_daily_id'));
        //@kiran@05112025#scheduledayselection
        $('#active_days_selection').val(null).trigger('change');
        applyScheduleFrequencyVisibility(frequency);
        //end@kiran@05112025#scheduledayselection
    });
    applyScheduleFrequencyVisibility($('#scheduleFrequency').val());
    //vipin@06Apr2023
    function keepPositiveScheduleNumber(input) {
        if (!input) {
            return;
        }
        var digits = input.value.replace(/\D/g, '').replace(/^0+/, '');
        input.value = digits;
    }
    $('#fvf_schedule_frequency_days_id, #fvf_schedule_frequency_daily_id').on('input', function() {
        keepPositiveScheduleNumber(this);
    });
    $('#is_overdue_reminder').on('change', function() {
        var checked = $(this).is(':checked');
        var $reminderUsers = $('#overdue_reminder_users');
        if (checked == false) {
            $('#overdue_reminder_users_show').hide();
            $reminderUsers.prop('required', false);
        }
        if (checked == true) {
            $('#overdue_reminder_users_show').show();
            $reminderUsers.prop('required', true);
        }
    });
</script>
<script type="text/javascript">
    var area_id_edit = '<?= $edit_data ? $edit_data->area_id : $scheduleOldText('area_id'); ?>';
    var resource_id_edit = '<?= $edit_data ? $edit_data->resource_id : $scheduleOldText('resource_id'); ?>';
    var subresource_id_edit = '<?= $edit_data ? $edit_data->subresource_id : $scheduleOldText('subresource_id'); ?>';
    var restoreScheduleResources = <?= (!$edit_data && !empty($schedule_create_old['area_id'])) ? 'true' : 'false'; ?>;

    if (restoreScheduleResources && area_id_edit) {
        resourcelistInfra(area_id_edit);
    }
    $("#area_id").on("change", function(e) {
        var area_id = $(this).val();
        if (area_id) {
            $("#resource_id").empty();
            resourcelistInfra(area_id);
        }
    });

    if (resource_id_edit) {
        //subResourcelistInfra(resource_id_edit);
    }

    function resourcelistInfra(area_id) {
        var form_id = '<?= $fvf_main_form_id; ?>';
        $.ajax({
            type: 'GET',
            url: site_url + "admin/form_via_form/FormViaFormScheduleController/resourceListArea",
            data: {
                area_id: area_id,
                form_id: form_id
            },
            dataType: "json",
            success: function(data) {
                var resource_dp = $("#resource_id");
                resource_dp.empty();
                resource_dp.append("<option value=''></option>");
                $.each(data, function(key, value) {

                    if (resource_id_edit && resource_id_edit == value.resource_id) {
                        var selected = "selected";
                    } else {
                        var selected = "";
                    }

                    resource_dp.append("<option value=\"" + value.resource_id + "\" " + selected + ">" + value.resource_name + "</option>");
                });
                if (restoreScheduleResources && resource_id_edit) {
                    resource_dp.val(String(resource_id_edit)).trigger('change');
                    restoreScheduleResources = false;
                }
            }
        });
    }
    $("#resource_id").on("change", function(e) {
        var resource_id = $(this).val();
        if (resource_id) {
            $("#subresource_id").empty();
            subResourcelistInfra(resource_id);
        }
    });

    function subResourcelistInfra(resource_id) {
        var form_id = '<?= $fvf_main_form_id; ?>';
        $.ajax({
            type: 'GET',
            url: site_url + "admin/form_via_form/FormViaFormScheduleController/subresourceListResource",
            data: {
                resource_id: resource_id,
                form_id: form_id
            },
            dataType: "json",
            success: function(data) {
                var subresource_dp = $("#subresource_id");
                subresource_dp.empty();
                subresource_dp.append("<option value=''></option>");
                $.each(data, function(key, value) {
                    if (subresource_id_edit && subresource_id_edit == value.subresource_id) {
                        var selected = "selected";
                    } else {
                        var selected = "";
                    }
                    subresource_dp.append("<option value=\"" + value.subresource_id + "\" " + selected + ">" + value.subresource_name + "</option>");
                });
                if (subresource_id_edit) {
                    subresource_dp.val(String(subresource_id_edit)).trigger('change.select2');
                }
            }
        });
    }
</script>

<script type="text/javascript">
    $('#schedule_users').on("select2:select", function(e) {
        var data = e.params.data.text;
        if (data == 'All') {
            $("#schedule_users > option").prop("selected", "selected");
            $("#schedule_users").trigger("change");
            //$("#schedule_users option[value='']").remove();
        }
    });
    //vipin@06Apr2023
    $('#overdue_reminder_users').on("select2:select", function(e) {
        var data = e.params.data.text;
        if (data == 'All') {
            $("#overdue_reminder_users > option").prop("selected", "selected");
            $("#overdue_reminder_users").trigger("change");
        }
    });
</script>

<Script type="text/javascript">
    // Function to set a cookie
    function setCookie(cookieName, cookieValue, expirationDays) {
        var d = new Date();
        d.setTime(d.getTime() + (expirationDays * 24 * 60 * 60 * 1000));
        var expires = "expires=" + d.toUTCString();
        document.cookie = cookieName + "=" + cookieValue + ";" + expires + ";path=/";
    }
    // Function to get a cookie
    function getCookie(cookieName) {
        var name = cookieName + "=";
        var decodedCookie = decodeURIComponent(document.cookie);
        var cookieArray = decodedCookie.split(';');
        for (var i = 0; i < cookieArray.length; i++) {
            var cookie = cookieArray[i];
            while (cookie.charAt(0) == ' ') {
                cookie = cookie.substring(1);
            }
            if (cookie.indexOf(name) == 0) {
                return cookie.substring(name.length, cookie.length);
            }
        }
        return "";
    }
</Script>

<!-- allow nested array also like this {"employee22":{"name":"sonoo","salary":56000,"married":true}} -->
<!-- <script type="text/javascript">
    // Track the last valid JSON
    let lastValidJson = "";
    const textarea = document.getElementById('schedule_json_data');
    const status = document.getElementById('jsonStatus');

    /**
     * Function to validate if the provided string is a valid JSON
     * @param {string} jsonString - The string to check for valid JSON
     * @returns {boolean} - True if valid JSON, else false
     */
    function isValidJson(jsonString) {
        try {
            JSON.parse(jsonString);
            return true;
        } catch (e) {
            return false;
        }
    }

    /**
     * Function to update the textarea border color and status message
     * @param {string} message - The message to display in the status
     * @param {string} color - The border and status text color
     */
    function updateStatus(message, color) {
        // Update the status message
        status.textContent = message;
        // status.style.color = color;
        status.style.cssText = `color: ${color} !important`; 
        
        // Update the textarea border color
        // textarea.style.borderColor = color;
        textarea.style.cssText = `border-color: ${color} !important`;
    }

    /**
     * Function to handle the keyup event for validating and updating the status
     */
    function handleJsonValidation() {
        const jsonData = textarea.value.trim();

        // If input is empty, reset everything
        if (jsonData === "") {
            lastValidJson = "";
            updateStatus("", "");  // Reset status and border color
            return;
        }

        // Check if the JSON is valid or incomplete
        if (isValidJson(jsonData)) {
            // Valid JSON
            lastValidJson = jsonData;
            updateStatus("Valid JSON Format", "green");
            $('button[type="submit"]').prop("disabled",false)
        } 
        // else if (jsonData.startsWith('{') || jsonData.startsWith('[')) {
        //     // Incomplete JSON (e.g., user is typing)
        //     updateStatus("Invalid JSON Format", "red");
        //     $('button[type="submit"]').prop("disabled",true)
        // } 
        else {
            // Invalid JSON format
            updateStatus("Invalid JSON Format", "red"); 
            // textarea.value = lastValidJson;
            $('button[type="submit"]').prop("disabled",true)
        }
    }

    // Attach the keyup event listener to the textarea
    textarea.addEventListener('keyup', handleJsonValidation);
</script> -->


<!-- only allow this format {"name":"sonoo","salary":56000,"married":true} -->
<script type="text/javascript">
    // Track the last valid JSON
    let lastValidJson = "";
    const textarea = document.getElementById('schedule_json_data');
    const status = document.getElementById('jsonStatus');

    function isValidJson(jsonString) {
        try {
            const parsed = JSON.parse(jsonString);
            // Check if the parsed JSON is an object with only top-level key-value pairs (no nested objects)
            return typeof parsed === 'object' && !Object.values(parsed).some(value => typeof value === 'object');
        } catch (e) {
            return false;
        }
    }

    function updateStatus(message, color) {
        // Update the status message
        status.textContent = message;
        status.style.cssText = `color: ${color} !important`;

        // Update the textarea border color
        textarea.style.cssText = `border-color: ${color} !important`;
    }

    /**
     * Function to handle the keyup event for validating and updating the status
     */
    function handleJsonValidation() {
        const jsonData = textarea.value.trim();

        // If input is empty, reset everything
        if (jsonData === "") {
            lastValidJson = "";
            updateStatus("", ""); // Reset status and border color
            $('button[type="submit"]').prop("disabled", false);
            return;
        }

        // Check if the JSON is valid or incomplete
        if (isValidJson(jsonData)) {
            // Valid JSON (top-level key-value pairs only)
            lastValidJson = jsonData;
            updateStatus("Valid JSON Format", "green");
            $('button[type="submit"]').prop("disabled", false);
        } else {
            // Invalid JSON format (either empty or invalid structure)
            updateStatus("Invalid JSON Format", "red");
            // textarea.value = lastValidJson;
            $('button[type="submit"]').prop("disabled", true);
        }
    }

    // Attach the keyup event listener to the textarea
    textarea.addEventListener('keyup', handleJsonValidation);

    //@bhavesh11032026 - Function to validate the date range
    function validateDate(input) {
        let min = new Date(input.min);
        let max = new Date(input.max);
        let selectedDate = new Date(input.value);
        
        // Reset to empty if invalid
        if (selectedDate < min || selectedDate > max) {
            input.value = '';
            alert('Please select a date within the allowed range');
        }
    }
    //@bhavesh11032026 - End
</script>