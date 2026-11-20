<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$button_url_type = $this->input->get('button_url_type') ?? 1; ////@kiran@05072024#botforbutton : Find button_url_type url all places of this file
$nameLabel = $button_url_type == 3 || $button_url_type == 2 ? 'BOT' : 'Button';
?>
<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    span.removeURL {
        margin-top: 30px;
        display: inline-block;
        cursor: pointer;
    }

    .removeURL i {
        font-size: 20px;
    }

    .checkbox {
        width: 150px
    }

    .back-btn {
        float: right;
        margin-top: 15px;
    }

    .tab-button {
        cursor: pointer;
        background-color: transparent;
        color: #0056b3 !important;
        border: 2px solid #0056b3;
        padding: 10px 20px;
        margin-right: 15px;
        font-size: 14px;
        position: relative;
        top: 20px;
        border-radius: 8px;
    }

    .button-url-field-error {
        display: block;
        width: 100%;
        margin-top: 4px;
        color: #E74C68;
        font-size: 12px;
        font-weight: 600;
    }

    .tab-button.active {
        background-color: #0056b3;
        border: 2px solid #0056b3;
        color: white !important;
    }

    .tab-button:hover {
        text-decoration: none;
    }

    #sample_1 .thead-light th {
        color: #ffffff;
        background-color: #111c31;
        border-color: #f4f5f8;
    }

    .noteSection {
        font-size: 14px;
        float: right;
        display: inline-block;
        position: absolute;
        right: 40px;
        margin-top: 22px;
    }

    .scale {
        scale: 1.2;
    }
    table.dataTable.no-footer { border-bottom: none !important;}
</style>

<style>
    .dv-note-card {
        background-color: #f5f7ff;
        border: 1px solid #dce3ff;
        border-left: 4px solid #4f6ef7;
        border-radius: 8px;
        padding: 16px 20px;
        color: #374151;
        font-size: 0.875rem;
        line-height: 1.5;
        margin-bottom: 16px;
    }

    .dv-note-header {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 12px;
    }

    .dv-note-header svg {
        color: #4f6ef7;
        flex-shrink: 0;
    }

    .dv-note-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin: 0 0 8px 0;
    }

    .dv-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .dv-chip {
        background-color: #ffffff;
        color: #4f6ef7;
        border: 1px solid #cfd8ff;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 1.08rem;
        font-weight: 600;
    }

    .dv-important-box {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 12px 16px;
        font-size: 1rem;
        color: #4b5563;
    }

    .dv-important-title {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .dv-important-title svg {
        color: #4f6ef7;
        flex-shrink: 0;
    }

    .dv-important-list {
        margin: 0;
        padding-left: 22px;
    }

    .dv-important-list li {
        margin-bottom: 4px;
    }

    .dv-important-list li:last-child {
        margin-bottom: 0;
    }

    .dv-inline-code {
        background-color: #eef2ff;
        color: #4338ca;
        padding: 1px 6px;
        border-radius: 4px;
        font-size: 0.99rem;
        font-weight: 600;
    }

    .radio-btn-group {
        display: inline-flex;
        flex-wrap: wrap;
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 6px;
        padding: 4px;
        gap: 4px;
    }

    .radio-btn-item {
        position: relative;
        margin: 0 !important;
        cursor: pointer;
        flex: 1 1 auto;
    }

    .radio-btn-item input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .radio-btn-item span {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 7px 16px;
        border-radius: 5px;
        font-size: 13.5px;
        font-weight: 500;
        color: #6C7D91;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .radio-btn-item:hover span {
        color: #334155;
        background-color: #EEF2FF;
    }

    .radio-btn-item input[type="radio"]:checked + span {
        background-color: #5670F1;
        color: #ffffff;
        box-shadow: 0 1px 3px rgba(86, 112, 241, 0.3);
    }

    /* Stack cleanly on very small screens */
    @media (max-width: 480px) {
        .radio-btn-group {
            display: flex;
            flex-direction: column;
            width: 100%;
        }
    }
</style>
<div class="m-content">
    <?php $this->load->view('company/externla_reports/report_header'); ?>
    <!-- <div class="row">
        <div class="col-md-12"> -->
            <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
                <?php /*
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <!-- <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                <?= !empty($module_data) ? $module_data->module_name . ' /' : ''; ?> Module URL
                            </h3> -->
                            <div>
                                <a href="<?= site_url(); ?>admin/module/url?module_id=<?= $module_id ?>"
                                    class="tab-button" id="dashboard-report">Dashboard Report</a>
                                <a href="<?= site_url(); ?>admin/module/formviaform/ttm-dynamic-button?module_id=<?= $module_id ?>"
                                    class="tab-button <?= ($screen_type == 'dynamic-button') ? 'active' : '' ?>"
                                    id="ttm-dynamic-button">Task To Me Dynamic Button</a>
                                <!-- @kiran@25062025#qrlabelredirection - 386950 - Client requires a QR code printed on each route card to show the current state. - (Audit QR)-->
                                <a href="<?= site_url(); ?>admin/module/formviaform/qrlabel-redirection?module_id=<?= $module_id ?>" class="tab-button" id="ttm-dynamic-button">QR Label Redirection</a>
                                <!-- end -->
                            </div>
                        </div>
                    </div>
                    <span>
                        <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>"
                            class="btn btn-dark back-btn">Back</a>
                    </span>
                </div>
                */?>
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text"> <?= ($button_url_type == 2) ? ' BOT' : ($button_url_type == 1 ? 'Button URL' : '');?> </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <!-- //@kiran@29122025 - Improvement - Button URL : question_answer_id to be passed as a new parameter using question mark -->
                    <?php if ($button_url_type == 1): ?>
                        <!-- <div class="col-md-12">
                            <div class="alert alert-info" role="alert">
                                <h6 class="alert-heading mb-2">
                                    <i class="bi bi-info-circle me-2"></i>Dynamic Variables Note
                                </h6>
                                <p class="mb-2"><strong>Available dynamic variables:</strong></p>
                                <div class="mb-2">
                                    <code class="bg-light px-2 py-1 rounded me-2">{audit_id}</code>
                                    <code class="bg-light px-2 py-1 rounded me-2">{module_id}</code>
                                    <code class="bg-light px-2 py-1 rounded me-2">{nc_id}</code>
                                    <code class="bg-light px-2 py-1 rounded me-2">{form_id}</code>
                                    <code class="bg-light px-2 py-1 rounded me-2">{section_id}</code>
                                    <code class="bg-light px-2 py-1 rounded">{question_answer_id}</code>
                                </div>
                                <hr class="my-2">
                                <div class="small">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    <strong>Important:</strong> <code>{question_answer_id}</code> only works when:
                                    <ul class="mb-0 mt-1 ps-3">
                                        <li><code>{audit_id}</code> is present in the URL</li>
                                        <li>A static <code>question_id</code> parameter is passed in the URL</li>
                                        <li>Button location is set to "Secondary form"</li>
                                        <li>When above conditions are met, <code>{question_answer_id}</code> will be replaced with the actual answer corresponding to the specified question in the given audit.</li>
                                    </ul>
                                </div>
                            </div>
                        </div> -->
                        <!-- @shiv-shankar@19112026#dynamic-variables-note-new-ui with clear visibility -->
                        <div class="col-md-12">
                            <div class="dv-note-card" role="alert">
                                <div class="dv-note-header">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                                    </svg>
                                    <span>Dynamic Variables Note</span>
                                </div>

                                <div class="dv-note-section">
                                    <p class="dv-note-label">Available dynamic variables</p>
                                    <div class="dv-chips">
                                        <code class="dv-chip">{audit_id}</code>
                                        <code class="dv-chip">{module_id}</code>
                                        <code class="dv-chip">{nc_id}</code>
                                        <code class="dv-chip">{form_id}</code>
                                        <code class="dv-chip">{section_id}</code>
                                        <code class="dv-chip">{question_answer_id}</code>
                                    </div>
                                </div>

                                <div class="dv-important-box">
                                    <div class="dv-important-title">
                                        <svg width="15" height="15" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                        </svg>
                                        <span><strong>Important:</strong> <code class="dv-inline-code">{question_answer_id}</code> only works when:</span>
                                    </div>
                                    <ul class="dv-important-list">
                                        <li><code class="dv-inline-code">{audit_id}</code> is present in the URL</li>
                                        <li>A static <code class="dv-inline-code">question_id</code> parameter is passed in the URL</li>
                                        <li>Button location is set to <strong>"Secondary form"</strong></li>
                                        <li>When the above conditions are met, <code class="dv-inline-code">{question_answer_id}</code> will be replaced with the actual answer corresponding to the specified question in the given audit.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- end@kiran -->
                    <div class="row col-md-12">
                        <div class="col-md-3 mt-20 ml-1">
                            <label class="form-label">Module</label>
                            <select class="form-control m-select2" id="module_list" name="module_id" style="width: 100%;">
                                <?php foreach ($module_list as $key => $value) { ?>
                                    <option value="<?=$value->module_id;?>" <?=$module_id == $value->module_id ? "selected" : "";?>><?=$value->module_name;?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <form class="m-form m-form--fit m-form--label-align-right" method="post"
                        action="<?= site_url(); ?>admin/module/ttm/dynamic-button/store" id="module_url_forms"
                        enctype="multipart/form-data">

                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                        <div class="m-portlet__body">
                            <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                            <input type="hidden" name="modules_url_id" value="<?= $modules_url_id; ?>">

                            <?php if ($button_url_type == 1): ?>
                                <!-- <div class="row col-md-12 noteSection">
                                    <P><strong>Note:- </strong>Dynamic Variable Names : {audit_id} , {module_id} , {nc_id} ,
                                        {form_id} , {section_id}</P>
                                </div> -->
                            <?php endif; ?>

                            <div class="row urlSection">
                                <?php /*
                                <div class="form-group col-12">
                                    <div class="col-md-12">
                                        <label class="radio-inline"> <input class="scale button_url_type_cls" type="radio"
                                                name="button_url_type" value="1" <?= (!empty($edit_data) && $edit_data->button_url_type == 1 || $button_url_type == 1) ? 'checked' : '' ?>>
                                            Button URL</label>
                                        <label class="radio-inline ml-3"> <input class="scale button_url_type_cls"
                                                type="radio" name="button_url_type" value="2" <?= (!empty($edit_data) && $edit_data->button_url_type == 2 || $button_url_type == 2) ? 'checked' : '' ?>>
                                            BOT</label>
                                        <!-- commented by maulik@12092024 -->
                                        <!-- <label class="radio-inline ml-3"> <input class="scale button_url_type_cls" type="radio" name="button_url_type" value="3" <?= (!empty($edit_data) && $edit_data->button_url_type == 3 || $button_url_type == 3) ? 'checked' : '' ?>> BOT API</label> -->
                                    </div>
                                </div> */ ?>

                                <input type="hidden" name="button_url_type" value="<?= $button_url_type; ?>">

                                <?php if ($button_url_type != 3): ?>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="title" class="form-label">Select Checksheet</label>
                                            <select class="form-control m-input" id="checksheet_id" name="checksheet_id"
                                                required>
                                                <option></option>
                                                <?php foreach ($checksheet_names as $checksheet): ?>
                                                    <?php
                                                    // Check if the current option's value matches the value to be selected
                                                    $selected = ($checksheet->fvf_main_form_id == $edit_data->checksheet_id) ? 'selected' : '';
                                                    ?>
                                                    <option value="<?= $checksheet->fvf_main_form_id ?>" <?= $selected ?>>
                                                        <?= htmlspecialchars($checksheet->fvf_main_form_name) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="url" class="form-label">
                                            <?= $nameLabel; ?> Title
                                        </label>
                                        <input class="form-control m-input" id="button_title"
                                            value="<?= !empty($edit_data) ? $edit_data->title : '' ?>" type="text"
                                            name="button_title" placeholder="Enter Button Title" required="">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="url" class="form-label">
                                            <?= $nameLabel; ?> URL
                                        </label>
                                        <!-- <input class="form-control m-input" id="report_url" type="url" value="<?= !empty($edit_data) ? $edit_data->url : '' ?>" name="report_url" placeholder="Enter Report Url" required=""> -->
                                        <textarea rows="1" class="form-control m-input" id="report_url" type="url" value=""
                                            name="report_url" placeholder="Enter Button Url"
                                            required=""><?= !empty($edit_data) ? $edit_data->url : '' ?></textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group ">
                                        <label for="title" class="form-label">
                                            <?= $nameLabel; ?> Location
                                        </label>
                                        <select class="form-control m-input" value="" id="tasktome_location"
                                            name="tasktome_location[]" required="" <?= $button_url_type == 3 ? '' : 'multiple'; ?>>
                                            <option></option>
                                            <?php foreach ($btnAddLocationArray as $keyL => $btnLocation): ?>

                                                <?php
                                                $tasktome = [];
                                                if (!empty($edit_data)) {
                                                    $tasktome = $edit_data->is_button_location_ar;
                                                }
                                                ?>
                                                <option <?=is_array($tasktome) && in_array($keyL, $tasktome) ? 'selected' : '' ?> value="<?= $keyL; ?>">
                                                    <?= $btnLocation; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- //@kiran@05072024#botforbutton - Bot Configuration -->
                                <?php if ($button_url_type == 2 || $button_url_type == 3): ?>
                                    <!-- <div class="row"> -->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>BOT Conf</label>
                                                <input type="text" name="bot_conf" id="botconf"
                                                    value='<?= $edit_data && $edit_data->botData ? $edit_data->botData->bot_conf : ''; ?>'
                                                    placeholder="Bot Conf" class="form-control" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>BOT Note</label>
                                                <input type="text" name="bot_note" id="botnote"
                                                    value="<?= $edit_data && $edit_data->botData ? $edit_data->botData->bot_note : ''; ?>"
                                                    placeholder="Bot Note" class="form-control" />
                                            </div>
                                        </div>
                                        <!-- @maulik@31012025 ## bot_credentials ## remove bot username and password field -->
                                        <!-- <div class="col-md-3 form-group m-form__group">
                                            <label>BOT API Username</label>
                                            <input type="text" name="bot_user" id="botuser"
                                                value="<?= $edit_data && $edit_data->botData ? $edit_data->botData->bot_user : ''; ?>"
                                                placeholder="Bot User" class="form-control" />
                                        </div>
                                        <div class="col-md-3 form-group m-form__group">
                                            <label>BOT API Password</label>
                                            <input type="text" name="bot_pass" id="botpass"
                                                value="<?= $edit_data && $edit_data->botData ? $edit_data->botData->bot_pass : ''; ?>"
                                                placeholder="Bot Pass" class="form-control" />
                                        </div> -->
                                    <!-- </div> -->
                                <?php endif; ?>
                                <!-- End -->

                                <!-- <div class="form-group col-md-2" style="display:inline-flex;margin-left:20px;">
                                        <div class="checkbox mt-4">
                                            <label><input type="checkbox" name="disp_new_tab" value="1" <?= ($edit_data->disp_new_tab == 1) ? 'checked' : '' ?>> Display in New Tab</label>
                                        </div>
                                    </div> -->
                                <!-- #M0307@maulik@03072024 - Add radio button instead of checkbox -->
                                <?php if ($button_url_type == 1): ?>
                                <!-- <div class="col-md-8 mt-3">
                                    <div class="form-group">
                                        <label></label>
                                        <div class="m-radio-inline">
                                            <label class="m-radio">
                                            <input type="radio" name="disp_new_tab" value="0" <?= (!empty($edit_data) && $edit_data->disp_new_tab == 0) ? 'checked' : '' ?> >
                                            Display in Same Tab
                                            <span></span>
                                            </label>
                                            <label class="m-radio">
                                            <input type="radio" name="disp_new_tab" value="1" <?= (!empty($edit_data) && $edit_data->disp_new_tab == 1) ? 'checked' : '' ?>>
                                            Display in New Tab
                                            <span></span>
                                            </label>
                                            <label class="m-radio">
                                            <input type="radio" name="disp_new_tab" value="2" <?= (!empty($edit_data) && $edit_data->disp_new_tab == 2) ? 'checked' : '' ?>>
                                            API
                                            <span></span>
                                            </label>
                                        </div>
                                    </div> -->

                                    <!-- @shiv-shankar@19112026#dynamic-variables-note-new-ui with clear visibility -->
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label class="d-none d-md-block">&nbsp;</label>
                                            <div class="radio-btn-group" role="radiogroup">
                                                <label class="radio-btn-item">
                                                    <input type="radio" name="disp_new_tab" value="0" <?= (!empty($edit_data) && $edit_data->disp_new_tab == 0) ? 'checked' : '' ?>>
                                                    <span>Display in Same Tab</span>
                                                </label>
                                                <label class="radio-btn-item">
                                                    <input type="radio" name="disp_new_tab" value="1" <?= (!empty($edit_data) && $edit_data->disp_new_tab == 1) ? 'checked' : '' ?>>
                                                    <span>Display in New Tab</span>
                                                </label>
                                                <label class="radio-btn-item">
                                                    <input type="radio" name="disp_new_tab" value="2" <?= (!empty($edit_data) && $edit_data->disp_new_tab == 2) ? 'checked' : '' ?>>
                                                    <span>API</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- <div class="col-12">
                                        <?php if ($button_url_type == 1): ?>

                                            <label class="radio-inline"> <input class="scale" type="radio" name="disp_new_tab"
                                                    value="0" <?= (!empty($edit_data) && $edit_data->disp_new_tab == 0) ? 'checked' : '' ?>> Display in
                                                Same Tab </label>
                                            <label class="radio-inline ml-2"> <input class="scale" type="radio"
                                                    name="disp_new_tab" value="1" <?= (!empty($edit_data) && $edit_data->disp_new_tab == 1) ? 'checked' : '' ?>> Display in New Tab </label>
                                            <label class="radio-inline ml-2"> <input class="scale" type="radio"
                                                    name="disp_new_tab" value="2" <?= (!empty($edit_data) && $edit_data->disp_new_tab == 2) ? 'checked' : '' ?>> API </label>
                                        <?php endif; ?>
                                    </div> -->
                                </div>
                                <?php endif; ?>
                                <!-- end#M0307@maulik -->
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions pt-3 pb-3">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="Submit" class="btn btn-success"> Submit </button>
                                        <button type="button" onclick="window.location.href='<?= site_url(); ?>admin/module/formviaform/ttm-dynamic-button?module_id=<?= $module_id ?>&button_url_type=<?=$button_url_type?>'" class="btn btn-secondary">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__body">
                    <div class="table-responsive" style="overflow: hidden;">
                        <table class="table display nowrap" id="sample_1" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Type</th> <!--//@kiran@11072024#botforbuttonNew-->
                                    <th>Checksheet Name</th>
                                    <th>Button Title</th>
                                    <th>Report URL</th>
                                    <th>Task to me location</th>
                                    <th>Display in new tab</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($ttm_data as $data) :
                                        $mainForm = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$data->checksheet_id);
                                        $locationMapping = $ListLocationArray;

                                        $locations = $data->is_button_location && is_string($data->is_button_location) ? explode(',', $data->is_button_location) : [];
                                        
                                        $locationNames = array_map(function($loc) use ($locationMapping) {
                                            return $locationMapping[$loc] ?? $locationMapping[$loc];
                                        }, $locations);
                                        $data->is_button_location_names = implode(', ', $locationNames);
                                    ?>
                                    <tr>
                                        <td><?= $data->button_url_type == 2 ? 'BOT' : ($data->button_url_type == 3 ? 'BOT API' : 'Report Button'); ?>
                                        <td>
                                            <?= $mainForm->fvf_main_form_name ?? '' ?>
                                        </td>
                                        <td><?= $data->title ?? '' ?></td>
                                        <td style="word-wrap: break-word;"><?= $data->url ?? '' ?></td>
                                        <td><?= $data->is_button_location_names ?? '' ?></td>
                                        <td><?= $data->disp_new_tab == 1 ? 'Yes' : '' ?></td>
                                        <td>
                                            <div class="dropdown">
                                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a href="<?= site_url(); ?>admin/module/formviaform/ttm-dynamic-button?module_id=<?= $module_id ?>&modules_url_id=<?= $data->modules_url_id ?>&button_url_type=<?= $data->button_url_type; ?>" title="Edit" class="dropdown-item"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                                    <a href="<?= site_url(); ?>admin/module/formviaform/ttm-dynamic-button/delete/<?= $data->modules_url_id ?>" title="Delete" class="dropdown-item delete-group" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                                </div>
                                            </div>
                                            
                                            <!-- <div style="display: flex;">
                                                <div class="form-group col-md-1">
                                                    <a
                                                        href="<?= site_url(); ?>admin/module/formviaform/ttm-dynamic-button?module_id=<?= $module_id ?>&modules_url_id=<?= $data->modules_url_id ?>&button_url_type=<?= $data->button_url_type; ?>"><i
                                                            style="font-size:20px;" class="fa fa-pencil"></i></a>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <a href="<?= site_url(); ?>admin/module/formviaform/ttm-dynamic-button/delete/<?= $data->modules_url_id ?>"
                                                        onclick="return confirmDelete(this);"><i style="font-size:20px;"
                                                            class="fa fa-trash"></i></a>
                                                </div>
                                            </div> -->
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <!-- </div>
    </div> -->
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $('#checksheet_id').select2({
        placeholder: 'Select Checksheet', // Optional placeholder text
        width: '100%' // Set the width of the dropdown
    });

    $('#tasktome_location').select2({
        placeholder: 'Select Location',
        width: '100%'
    });

    $('#module_list').select2({
        placeholder:"Select Module"
    });

    function buttonUrlErrorAnchor($field) {
        var $select2 = $field.next('.select2');
        return $select2.length ? $select2 : $field;
    }

    function clearButtonUrlError($field) {
        buttonUrlErrorAnchor($field).next('.button-url-field-error').remove();
    }

    function showButtonUrlError($field, message) {
        clearButtonUrlError($field);
        buttonUrlErrorAnchor($field).after('<div class="button-url-field-error"></div>').next('.button-url-field-error').text(message);
    }

    function buttonUrlValueIsBlank($field) {
        var value = $field.val();
        if ($.isArray(value)) {
            return value.filter(function (part) {
                return $.trim(part) !== '';
            }).length === 0;
        }
        return $.trim(value || '') === '';
    }

    $('#module_url_forms').on('submit', function (e) {
        var buttonUrlType = $('#module_url_forms input[name="button_url_type"]').val();
        if (buttonUrlType !== '1' && buttonUrlType !== '2') {
            return;
        }
        var nameLabel = buttonUrlType === '2' ? 'BOT' : 'Button';
        var checks = [
            { field: $('#checksheet_id'), message: 'Please select a checksheet.' },
            { field: $('#button_title'), message: 'Please enter ' + nameLabel + ' Title.' },
            { field: $('#report_url'), message: 'Please enter ' + nameLabel + ' URL.' },
            { field: $('#tasktome_location'), message: 'Please select ' + nameLabel + ' Location.' }
        ];
        var missing = false;
        checks.forEach(function (item) {
            if (buttonUrlValueIsBlank(item.field)) {
                showButtonUrlError(item.field, item.message);
                missing = true;
                return;
            }
            clearButtonUrlError(item.field);
        });
        if (missing) {
            e.preventDefault();
        }
    });

    $('#module_url_forms').on('input change', '#checksheet_id, #button_title, #report_url, #tasktome_location', function () {
        if (!buttonUrlValueIsBlank($(this))) {
            clearButtonUrlError($(this));
        }
    });

    // Change event handler
    $(document).on('change', '#module_list', function() {
        var moduleId = $(this).val();
        window.location.href = site_url+"admin/module/formviaform/ttm-dynamic-button?module_id="+moduleId+"&button_url_type=<?=$button_url_type?>";
    });

    $('#sample_1').dataTable({
        order: [],
        ordering: false,
        pageLength: 10,
        "bSort":false,
        dom: 'frtlip',
        scrollX: true,
		"language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
    });
</script>
<script>
    function confirmDelete(link) {
        if (confirm("Are you sure you want to delete?")) {
            return true; // Proceed with the deletion
        } else {
            return false; // Cancel the deletion
        }
    }
</script>

<!-- //@kiran@05072024#botforbutton -->
<script type="text/javascript">
    $(".button_url_type_cls").click(function(e) {
        let isEdit = `<?= $modules_url_id ?? ''; ?>`;
        if (isEdit) {
            alert("You can't change Button type while edit data");
            return false;
        }
        let typeValue = $(this).val();
        const currentUrl = new URL(window.location.href);
        const params = new URLSearchParams(currentUrl.search);
        params.delete('button_url_type');
        params.set('button_url_type', typeValue);
        let finalUrl = `${currentUrl.origin}${currentUrl.pathname}?${params}`;
        //window.history.pushState({}, '', finalUrl);
        $("#loading_ajax").show();
        window.location.href = finalUrl;
    });
</script>
<!-- End -->