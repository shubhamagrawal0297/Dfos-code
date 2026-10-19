<?php
$this->load->view("layout/header");
$display = '';
if ($mainform_data->is_secondary == '1') {
    $display = 'display:none !important;';
}
?>
<style type="text/css">
    .section_btns {
        text-align: left;
        font-size: 16px;
        width: 90%;
    }

    label {
        color: #020202;
    }

    .process-fdiv {
        overflow-x: hidden;
        min-height: 260px;
        overflow-y: scroll;
        height: 200px;
    }

    .switch-wrapper {
        border: 1px solid #ccc;
        padding: 5px 12px;
        margin-bottom: 15px;
        /* optional */
    }

    .newbtn {
        margin-left: 0px;
        z-index: 1;
        padding: 9px 10px;
        background-color: #E9ECF8;
        /* default */
        /* width: 50% !important;
        height: 6%; */
        color: #5570F1;
        text-transform: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 400;
    }

    /* conditional overrides */
    .newbtn.btn-yellow {
        background-color: #5670F1 !important;
        color: #FFF !important;
    }
    .newbtn.btn-success {
        background-color: #00BF16 !important;
        color: #fff !important;
    }
    .file-upload-button:after { background-color: #fff !important; margin-left: 25px; padding: 8px 12px !important; font-weight: 500; color: #5670F1 !important;}
    .info { float: right;}
    span.switch-label { width: 225px; margin-left: 15px; margin-right: 10px; }
    span.select2-selection.select2-selection--single { height: 40px;}
    button.info { border: none; background: transparent; }
    button.info img { width: 24px; }
    .m-popover.popover .popover-body { color: #000000 !important; }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile mb-4 bg-white rounded-5">
        <div class="m-portlet__head p-4">
            <div class="m-portlet__head-caption" style="display: flex; align-items: center; width: 100%;">

                <!-- Back button on the left -->
                <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-default mr-5" style="color: #6C7D91">Back</a>

                <!-- Centered title -->
                <h5 class="m-portlet__head-text" style="margin: 0 auto; text-align: center; font-weight: 600; word-break: break-all;">
                    Manage Controls for <?= $mainform_data->fvf_main_form_name; ?>
                </h5>

                <!-- Empty div to balance flex space -->
                <div style="width: 80px;"></div>
            </div>
        </div>
    </div>
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="m-portlet m-portlet--mobile bg-white mb-4 rounded-5">
        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/masking/assign" enctype="multipart/form-data">
            <div class="m-portlet__head pl-4 pr-4" style="<?= $display; ?>">
                <div class="m-portlet__head-caption" style="display: flex; align-items: center; justify-content: space-between; width: 100%; margin-top: 13px;">
                    <!-- Back button on the left -->
                    <div class="m-radio-inline mt-1 " style="<?= $display; ?>">
                        <label class="m-radio">
                            <input type="radio" name="is_checksheet_display_type" value="1"
                                onclick="changeChecksheetType(1);"
                                <?= $mainform_data->is_checksheet_display_type == '1' ? 'checked' : ''; ?>>
                            Checksheet Name
                            <span></span>
                        </label>

                        <label class="m-radio">
                            <input type="radio" name="is_checksheet_display_type" value="2"
                                onclick="changeChecksheetType(2);"
                                <?= $mainform_data->is_checksheet_display_type == '2' ? 'checked' : ''; ?>>
                            Checksheet Masking
                            <span></span>
                        </label>

                        <label class="m-radio">
                            <input type="radio" name="is_checksheet_display_type" value="3"
                                onclick="changeChecksheetType(3);"
                                <?= $mainform_data->is_checksheet_display_type == '3' ? 'checked' : ''; ?>>
                            Checksheet Question
                            <span></span>
                        </label>
                    </div>

                    <!-- Empty div to balance flex space -->
                    <div class="file-name-display" id="fileNameDisplay" style="position: absolute; right: 230px; margin-top: -6px"></div>
                    <div style="width: 185px;">
                        <div class="" style="<?= $display; ?>">
                            <input type="hidden" name="form_logo_name" value="<?= $mainform_data->form_logo; ?>" id="form_logo_name">
                            <label for="file-upload" class="file-upload-button" data-text="Upload from logo" style="border: 1px solid #5670F1; border-radius: 5px; margin-left: 10px;">
                                <img src="<?= site_url(); ?>assets/image_used/upload-blue.svg" style="position: absolute; margin-top: 10px; margin-left: 10px;" />
                                <input type="file" accept="image/*" class="form-control m-input"  name="form_logo" id="form_logo" />
                            </label>
                            
                            <!-- <input type="hidden" name="form_logo_name" value="<?= $mainform_data->form_logo; ?>" id="form_logo_name">
                            <strong>Form-Logo</strong>
                            <input type="file" accept="image/*" name="form_logo" value=""> -->
                            <?php if ($mainform_data->form_logo) : ?>
                                <a href="<?= site_url() . "uploads/form_via_form/form_logo/" . $mainform_data->form_logo; ?>" target="_blank">View Logo</a>
                                | <a href="javascript::void" onclick="$('#form_logo_name').val('');$(this).remove();">Remove-Logo</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body p-4">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                <!-- <div class="col-12 row " style="<?= $display; ?>">
                    <div class="form-group m-form__group pt-4 col-md-12">
                        <input type="hidden" name="form_logo_name" value="<?= $mainform_data->form_logo; ?>" id="form_logo_name">
                        <strong>Form-Logo</strong>
                        <input type="file" class="form-control m-input" accept="image/*" name="form_logo" value="">
                        <?php if ($mainform_data->form_logo) : ?>
                            <a href="<?= site_url() . "uploads/form_via_form/form_logo/" . $mainform_data->form_logo; ?>" target="_blank">View Logo</a>
                            | <a href="javascript::void" onclick="$('#form_logo_name').val('');$(this).remove();">Remove-Logo</a>
                        <?php endif; ?>
                    </div>
                </div> -->
                <div class="row">
                    <div class="col-6">
                        <div class="form-group mb-4" id="is_checksheet_question" style="display: none;">
                            <label>Form Main Masking Question</label>
                            <select class="form-control" name="is_checksheet_question" required>
                                <option value="">No Question</option>
                                <?php
                                foreach ($formfield_list as $key => $value) {
                                ?>
                                    <option value="<?= $value->fvf_main_field_id; ?>" <?= $value->fvf_main_field_id == $mainform_data->is_checksheet_question ? "selected" : ""; ?>><?= $value->fvf_main_field_name; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group mb-4" id="checksheet_masking_name" style="display: none;">
                            <label>Form Main Masking Name</label>
                            <input class="form-control m-input" type="text" value="<?= $mainform_data->checksheet_masking_name; ?>" required name="checksheet_masking_name">
                        </div>
                    </div>
                </div>
                <!-- Add deep link option in form #vipin@21Apr2023 -->
                <div class="row pl-4 pr-4">
                    <!-- Row 1 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex" style="<?= $display; ?>" >
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_section_shift_audit" <?= $mainform_data->is_section_shift_audit == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Section Shift Audit</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag used for section-wise auditing, where the user will be able to submit saved draft sections by clicking on the checksheet (Scan only works for Resource QRCode)">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex" style="<?= $display; ?>" >
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_lastsubmitdate_show" <?= $mainform_data->is_lastsubmitdate_show == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Last Date Submit Show</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag used to enable/disable the display of the last submission date in the checksheet listing">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex" style="<?= $display; ?>" >
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_sequence_wise_audit" <?= $mainform_data->is_sequence_wise_audit == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Enable Sequence Wise Audit</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This parameter is used to audit subforms in a defined sequence from the preview screen of the subforms. When this flag is enabled in the subform list, all subforms except the first one will display as Yellow(Auditable). Once the first one is audited, the second one will be enabled and all others will be disabled.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_signature" <?= $mainform_data->is_signature == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Enable Signature</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This option will be available at the bottom of the question audit creation screen. This option allows users to add a signature.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- Row 2 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" id="is_section_wise_audit" name="is_section_wise_audit" <?= $mainform_data->is_section_wise_audit == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Enable Section Wise Audit</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag allows users to audit a checksheet by sections. When this flag is enabled, all sections of the checksheet will appear when the user clicks on it, and they can audit any section they choose. If all sections have not been audited, the audit will be saved as a draft. Once all sections have been audited, the audit will be marked as completed.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>


                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 <?= $mainform_data->is_section_wise_audit == '1' ? 'd-flex' : ''; ?> is_section_show"
                        style="display: <?= $mainform_data->is_section_wise_audit == '1' ? 'block' : 'none'; ?>;">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_section_show" id="is_section_show"
                                    <?= $mainform_data->is_section_show == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Section Show</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag used for a dynamic check when users click on the checksheet. When this flag is set to 1, the user will be shown a list of sections. If it is set to 0, the user will be automatically redirected to the first section of the checksheet. This check only works when the 'is_section_wise_audit' flag is enabled for the checksheet.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- //@mitesh@06072026#sub_section - Shown when Enable Section Wise Audit + Is Section Show are on; gates sub-section feature per form -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 <?= ($mainform_data->is_section_wise_audit == '1' && $mainform_data->is_section_show == '1') ? 'd-flex' : ''; ?> is_enable_sub_section"
                        style="display: <?= ($mainform_data->is_section_wise_audit == '1' && $mainform_data->is_section_show == '1') ? 'block' : 'none'; ?>;">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="enable_sub_section" id="enable_sub_section"
                                    <?= !empty($mainform_data->enable_sub_section) && $mainform_data->enable_sub_section == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Enable Sub Section</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to add sub section inside main section">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- end@mitesh@06072026#sub_section -->

                    <!-- //@kiran@14102025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode) -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 <?= $mainform_data->is_section_show == '1' ? 'd-flex' : 'none'; ?> is_checksheet_offline"
                        style="display: <?= $mainform_data->is_section_wise_audit == '1' ? 'block' : 'none'; ?>;">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_checksheet_offline"
                                    <?= $mainform_data->is_checksheet_offline == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Checksheet Offline Available</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This column indicates whether a checksheet is available for offline audit submission (1 as offline available).">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- end@kiran -->

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex" style="<?= $display; ?>" >
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_hira_checksheet" <?= $mainform_data->is_hira_checksheet == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Hira Checksheet</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to mark a checksheet as a Hira checksheet because there are some calculations specific to Hira checksheets. This is why we have added a separate flag to check if a checksheet is a Hira checksheet or not.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_ncclose_mandatory" <?= $mainform_data->is_ncclose_mandatory == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Enable Mandatory NC Close</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag prevents users from auditing any subform until all non-conformities (NC) of the main form have been completed.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex" style="<?= $display; ?>">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_esg_form" <?= $mainform_data->is_esg_form == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is ESG Form</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag used to check whether the form is ESG-based or not? This flag is mostly developed for ESG monitoring related companies like Dabur.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- Row 3 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex" style="<?= $display; ?>">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_hide_submit_btn" <?= $mainform_data->is_hide_submit_btn == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Hide Submit Btn</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag used to hide the submit button? When this flag is enabled, the submit button will be hidden from the question list audit create screen.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex" style="<?= $display; ?>">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_defaultans_accept" <?= $mainform_data->is_defaultans_accept == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Default Ans Accept</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag used to set the default answer for the question audit create screen? By enabling this flag, all the questions of the checksheet will show the default answer for all questions in the app and web as 'NA'.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_hide_disabled_subform" <?= $mainform_data->is_hide_disabled_subform == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Hide Disabled(Grey Form)</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="In the subform list API, there is a condition for disabling a form for users by checking the 'Hide Disabled (Grey) Subform' flag. This flag ensures that disabled forms are not listed in the subform list on the Activity Detail screen in the app.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_allow_multiple_audit" <?= $mainform_data->is_allow_multiple_audit == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Allow Multiple Audit</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="Is allow multiple audit">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- Row 4 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_watermark" <?= $mainform_data->is_watermark == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Show Unique number as Watermark on camera</span>
                        <!-- @Nilesh@01062026##Is Watermark Show replacement with Show Unique number as Watermark on camera  -->
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to Show Unique number as Watermark on camera captured answer images in app">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- @Nilesh@01062026##add watermark datetime & location when captured answer images are taken -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_watermark_datetime" <?= $mainform_data->is_watermark_datetime == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Show Date/Time as Watermark on Camera</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to Show Date/Time as Watermark on Camera captured answer images in app">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_watermark_location" <?= $mainform_data->is_watermark_location == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Show Location as Watermark on Camera</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to Show Location as Watermark on Camera captured answer images in app">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- end@Nilesh -->

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_validation_form" <?= $mainform_data->is_validation_form == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Validation Form</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used calculate according to formula, NC Raised if exceed from range. This is used for only number type of question">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_closure_form" <?= $mainform_data->is_closure_form == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Closure Form</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="Is closure form">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="edit_option_disable" <?= $mainform_data->edit_option_disable == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Edit Option Disable </span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="Enable the check to hide the edit icon in the activity detail">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- //@kiran@05052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API -->
                    <?php if ($mainform_data->is_secondary == 0) : ?>
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" value="1" name="enable_edit_auditing" <?= $mainform_data->enable_edit_auditing == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Audit Level Edit </span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="Enable the check to show the edit icon in the activity list">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <?php endif;?>
                    <!-- end -->

                    <!-- @kiran@26052025 - 385905 - Audit Level Edit in Secondary form (repeat section) as well same as main form - API -->
                    <?php if ($mainform_data->is_secondary == 1) : ?>
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" value="1" name="enable_edit_auditing" <?= $mainform_data->enable_edit_auditing == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Allow Repeat Section To Add  </span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="Enable this checkbox to allow adding more repeat sections even after completion in the secondary form on the audit detail screen.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- <div class="pb-3 form-group m-form__group col-md-3">
                        <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->enable_edit_auditing == '1' ? 'checked' : ''; ?> name="enable_edit_auditing">&nbsp;<span title="Enable this checkbox to allow adding more repeat sections even after completion in the secondary form on the audit detail screen.">Allow Repeat Section To Add <small>(Enable this checkbox to allow adding more repeat sections even after completion in the secondary form on the audit detail screen.)</small></span> &emsp;
                    </div> -->
                    <?php endif;?>
                    <!-- end -->

                    <!-- Row 5 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_api_validation" <?= $mainform_data->is_api_validation == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is API Validation</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used for material,machine,model validation by external api as a hide question">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_min_max_sku" <?= $mainform_data->is_min_max_sku == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Check SKU(Min/Max)</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="Compare min/max values of radio, Bluetooth, number, and scoring answers with the selected SKU's min/max in infra audit. Prohibit audit submission if SKU limits exceed answer min and max value">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- Used for secondary form approval #Maulik@15Mar2024 -->
                    <?php if ($mainform_data->is_secondary == 1) : ?>
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" value="1" name="is_approval_required" <?= $mainform_data->is_approval_required == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Approval Required</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="When this flag is enabled, the secondary form will not be available for submission until the main form audit is approved. If the main form audit is rejected, the secondary form will also not be available for audit.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <?php endif; ?>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_audit_clone_feature" <?= $mainform_data->is_audit_clone_feature == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Audit Clone</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to show audit clone icon in mobile based on 0 and 1.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- Row 6 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_soft_interlock" <?= $mainform_data->is_soft_interlock == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Is Soft Interlock</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to check latest model match with given resource id">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_total_score" <?= $mainform_data->is_total_score == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Show Total Score</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to show total score label in audit form">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- //@kiran@03062026#sectionwisescoredetail -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_sectionwise_score_detail" <?= !empty($mainform_data->is_sectionwise_score_detail) && $mainform_data->is_sectionwise_score_detail == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Show Section Wise Score (Detail)</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="When enabled, each section header on the audit detail screen shows the obtained score for Scoring-type questions in that section.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- end@kiran -->

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_min_max_avg" <?= $mainform_data->is_min_max_avg == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Show(Min,Max,Avg)</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to show min max and avg in audit form">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_section_shift_timecheck" <?= $mainform_data->is_section_shift_timecheck == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Redirect Draft Audit IF Within Shift Timing</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag operates when you have enabled the Section Shift Audit feature. When you set this flag to true, it verifies whether the last submitted audit's shift has been completed. If the shift is completed, you can proceed with a new audit. Otherwise, you must complete the existing audit before creating a new one.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning ">
                            <label>
                                <input type="checkbox" name="is_disable_sno" <?= $mainform_data->is_disable_sno == '1' ? 'checked' : ''; ?>>
                                <span></span> 
                            </label>
                        </span>
                        <span class="switch-label">Disable S.No</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to disable serial no of questions in audit screen.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing. -->
                    <?php if($mainform_data->is_secondary == 1):?>
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning ">
                            <label>
                                <input type="checkbox" value="1" name="enable_auto_apply_sku_ranges" <?= $mainform_data->enable_auto_apply_sku_ranges == '1' ? 'checked' : ''; ?>>
                                <span></span> 
                            </label>
                        </span>
                        <span class="switch-label">Enable Auto Apply SKU ranges</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="When TRUE, Bluetooth questions range replaced with SKU min/max ranges">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <?php endif;?>
                    <!-- end -->

                    <!-- //@kiran@05052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API -->
                    <?php if($mainform_data->is_secondary == 0):?>
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning ">
                            <label>
                                <input type="checkbox" name="show_auditqr_dynamicdata" <?= $mainform_data->show_auditqr_dynamicdata == '1' ? 'checked' : ''; ?>>
                                <span></span> 
                            </label>
                        </span>
                        <span class="switch-label">Show Audit-QR Dynamic-data</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag determines whether to show dynamic info like week number, month, and year on the audit QR code download.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <?php endif;?>
                    <!-- end@kiran -->

                    <!-- //@kiran@20012026#conditionalsectionopen - Feature: Implement Conditional Section Open for Submission Logic Based on Selected Question Answers -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning ">
                            <label>
                                <input type="checkbox" name="enable_conditional_sections" <?= $mainform_data->enable_conditional_sections == '1' ? 'checked' : ''; ?>>
                                <span></span> 
                            </label>
                        </span>
                        <span class="switch-label">Enable Conditional Sections<small>(Skipping sections)</small></span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag determines whether to enable conditional sections for a form (1: as enabled, 0: as disabled).">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- end@kiran -->

                    <!-- //@mitesh@21092026#ShowUiNumberInActivity -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning ">
                            <label>
                                <input type="checkbox" name="show_ui_number_in_activity" <?= isset($mainform_data->show_ui_number_in_activity) && $mainform_data->show_ui_number_in_activity == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Show UI Number in Activity</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="When enabled, the checksheet Unique Number (UI No from Manage Control) is shown next to the form name on Activity list and Activity detail screens as Form name (UI Number).">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- end@mitesh@21092026#ShowUiNumberInActivity -->

                    <!-- //@kiran@18022026#allowmainauditorsecondaryedit - Option to edit secondary form answer to the main form audit user by giving special access to the user -->
                    <?php if($mainform_data->is_secondary == 1):?>
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning ">
                            <label>
                                <input type="checkbox" name="allow_main_auditor_secondary_edit" <?= $mainform_data->allow_main_auditor_secondary_edit == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Allow Main form Auditor Secondary Audit Edit</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag determines whether to allow main form auditor to edit secondary form audit data.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <?php endif;?>
                    <!-- end@kiran -->

                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex" style="<?= $display; ?>">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" onclick="is_enable_deep_link1(this);" name="is_enable_deep_link" <?= $mainform_data->is_enable_deep_link == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Enable Deep Linking</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="Deep Linking">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>

                    <!-- //@mitesh@05052026#PreviewMandatoryFlag -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex">
                        <span class="m-switch m-switch--outline m-switch--warning ">
                            <label>
                                <input type="checkbox" name="is_preview_mandatory" <?= $mainform_data->is_preview_mandatory == '1' ? 'checked' : ''; ?>>
                                <span></span> 
                            </label>
                        </span>
                        <span class="switch-label">Enforce Preview Before Final Audit Submit</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="Enforce preview if user is submitting the final section">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- //end@mitesh@05052026#PreviewMandatoryFlag -->
                    <!--@Nilesh@29052026##show RNC & NA button base on Question count flag  -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper p-2 d-flex"  >
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_audit_question_flag_count" <?= $mainform_data->is_audit_question_flag_count == '1' ? 'checked' : ''; ?>>
                                <span></span>
                            </label>
                        </span>
                        <span class="switch-label">Show RNC-NA count section wise (detail)</span>
                        <button type="button" class="info" data-trigger="focus" data-toggle="m-popover" data-content="This flag is used to Show RNC-NA count section wise (detail) in activity & audit screen.">
                            <img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" />
                        </button>
                    </div>
                    <!-- @end -->
                </div>

                <div class="row ml-2 mr-2 mt-5 pt-3">
                    <div class="col-md-6">
                        <div class="form-group package" id="android_package" style="display: <?= $mainform_data->is_enable_deep_link == '1' ? 'block' : 'none'; ?>;">
                            <label class="label-for">Android Package</label>
                            <input placeholder="Enter Android Package" class="form-control m-input" type="text" value="<?= $mainform_data->android_package; ?>" name="android_package">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group package" id="android_package" style="display: <?= $mainform_data->is_enable_deep_link == '1' ? 'block' : 'none'; ?>;">
                            <label class="label-for">Android Screen Package</label>
                            <input placeholder="Enter Android Screen Package" class="form-control m-input" type="text" value="<?= $mainform_data->android_screen_package; ?>" name="android_screen_package">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group package" id="ios_package" style="display: <?= $mainform_data->is_enable_deep_link == '1' ? 'block' : 'none'; ?>;">
                            <label class="label-for">IOS Package</label>
                            <input placeholder="Enter IOS Package" class="form-control m-input" type="text" value="<?= $mainform_data->ios_package; ?>" name="ios_package">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group package" id="web_package" style="display: <?= $mainform_data->is_enable_deep_link == '1' ? 'block' : 'none'; ?>;">
                            <label class="label-for">Web Package</label>
                            <input placeholder="Enter Web Package" class="form-control m-input" type="text" value="<?= $mainform_data->web_package; ?>" name="web_package">
                        </div>
                    </div>
                </div>
                <!-- End Add deep link option in form #vipin@21Apr2023 -->

            </div>
            <!-- End Add deep link option in form #vipin@21Apr2023 -->
            <div class="m-portlet__foot m-portlet__foot--fit p-4">
                <div class="m-form__actions text-left">
                    <div class="row">
                        <div class="col-12">
                            <button type="Submit" class="btn btn-success"> Submit </button>
                            <button type="button" class="btn btn-secondary" onclick="window.location.reload();">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>


    <!-- Mainquestion start -->

    <div>
        <!-- vipin@27mar2023  For Masking Form Name-->
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">

            </div>
        </div>
        <!-- end vipin@27mar2023 -->

        <!-- @kiran@11072023 - process-categorization checksheet-level-->
        <?php
        if ($mainform_data->is_secondary == 0) :
        ?>
            <div class="m-portlet m-portlet--mobile bg-white mb-4 rounded-5">
                <div class="m-portlet__head p-4">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                Edit Disable - Checksheet Level
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <form method="post" action="<?= site_url(); ?>admin/formviaform/process-categorization/checksheet-level-store">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <div class="m-portlet__body p-4">
                            <div class="p-2 process-fdiv">
                                <table class="table table-bordered resourceTbl" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center; max-width: 400px;"><strong>Form</strong></th>
                                            <!-- <th><strong>Color</strong></th> -->
                                            <th style="text-align:center;"><strong>Edit Disable Condition</strong></th>
                                            <!--@gunjan@08102024 FEATURE - Activity tab to be color based on Checksheet Control Condition - Admin -->
                                            <th style="text-align:center;"><strong>Activity Color Condition</strong></th>
                                            <!-- @end -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($secondary_forms as $form) : ?>
                                            <tr>
                                                <td style="text-align:center; max-width: 400px;"><?= $form->fvf_main_form_name; ?></td>
                                                <!-- <td>
                                                            <input type="hidden" name="process_cate_color[<?= $form->fvf_main_form_id; ?>]" value="<?= $form->process_cate_color; ?>" id="colorText<?= $form->fvf_main_form_id; ?>" value="">
                                                            <input type="color" name="colorname[]" value="<?= $form->process_cate_color; ?>" id="colorInput<?= $form->fvf_main_form_id; ?>" onchange="updateColor(this.value,<?= $form->fvf_main_form_id; ?>)">
                                                            &nbsp;&nbsp;
                                                            <button type="button" class="btn btn-default" onclick="clearFormColor(<?= $form->fvf_main_form_id; ?>)">Remove</button>
                                                        </td> -->
                                                <td style="text-align:center;">
                                                    <?php
                                                    $checkCnd = $this->Sitefunction->fetchData("form_via_form_processcate_conditions", array("left_form_id" => $form->fvf_main_form_id, "process_type" => 3), "id")[0] ?? "";
                                                    $checkCnd1 = $this->Sitefunction->fetchData("form_via_form_processcate_conditions", array("left_form_id" => $form->fvf_main_form_id, "process_type" => 5), "id")[0] ?? "";
                                                    ?>
                                                    <a href="<?= site_url(); ?>admin/formviaform/process-categorization/question-level/<?= $fvf_main_form_id; ?>?left_form_id=<?= $form->fvf_main_form_id; ?>&process_type=3">
                                                        <button type="button" class="btn hidden newbtn <?= $checkCnd ? 'btn-success' : 'btn-yellow'; ?>">
                                                            <?php if ($checkCnd) { ?>
                                                                <img src="<?= site_url(); ?>assets/image_used/plus_white.svg" style="width: 13px; height: 13px; margin-right: 8px" alt="Add Disable Condition">
                                                            <?php  } else { ?>
                                                                <img src="<?= site_url(); ?>assets/image_used/plus_white.svg" style="width: 13px; height: 13px; margin-right: 8px" alt="Add Disable Condition">
                                                            <?php } ?>
                                                            Add Disable Condition
                                                        </button>
                                                    </a>
                                                </td>

                                                <!--@gunjan@08102024 FEATURE - Activity tab to be color based on Checksheet Control Condition - Admin -->
                                                <td style="text-align:center;">
                                                    <!-- <a href="<?= site_url(); ?>admin/formviaform/process-categorization/question-color/<?= $fvf_main_form_id; ?>?left_form_id=<?= $form->fvf_main_form_id; ?>&process_type=3" class="btn btn-primary" >󠀼󠀼󠀫󠀫󠀫󠀫+</a> -->
                                                    <a href="<?= site_url(); ?>admin/formviaform/process-categorization/question-level/<?= $fvf_main_form_id; ?>?left_form_id=<?= $form->fvf_main_form_id; ?>&process_type=5">
                                                        <button type="button" class="btn hidden newbtn <?= $checkCnd1 ? 'btn-success' : 'btn-default'; ?>">
                                                            <?php if ($checkCnd1) { ?>
                                                                <img src="<?= site_url(); ?>assets/image_used/plus_white.svg" style="width: 13px; height: 13px; margin-right: 8px" alt="Add Disable Condition">
                                                            <?php  } else { ?>
                                                                <img src="<?= site_url(); ?>assets/image_used/plus_blue.svg" style="width: 13px; height: 13px; margin-right: 8px" alt="Add Disable Condition">
                                                            <?php } ?>

                                                            Add Color Condition
                                                        </button>
                                                    </a>
                                                </td>
                                                <!-- @end -->
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- <div class="mt-3">
                                <button class="btn btn-primary" type="submit">Submit</button>
                            </div> -->
                    </form>
                </div>
            </div>
        <?php
        endif;
        ?>
        <!-- end @kiran@11072023 -->

        <!-- Add prefix textbox #Maulik01042024 -->

        <div class="m-portlet m-portlet--mobile bg-white mb-4 rounded-12" style=" <?= $display; ?>">
            <div class="m-portlet__head p-4">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            Form Main Question
                        </h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/question/assign">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <!-- #Maulik#18-03-2024 multiselect form main question -->
                                    <label class="label-for">Form Main Question</label>
                                    <select placeholder="Enter Question" class="form-control m-input" name="fvf_form_main_question[]" id="fvf_form_main_question" multiple="">
                                        <option value="">No Question</option>
                                        <?php
                                        foreach ($formfield_list as $key => $value) {
                                            $selected = in_array($value->fvf_main_field_id, explode(',', $mainform_data->fvf_form_main_question)) ? 'selected' : '';
                                        ?>
                                            <option value="<?= $value->fvf_main_field_id; ?>" <?= $selected; ?>><?= $value->fvf_main_field_name; ?> (<?= $value->form_name; ?>)</option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    <div class="col-6 row">
                                        <div class="mt-4">
                                            <div class="m-checkbox-inline mt-1">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox"
                                                        id="is_display_resource"
                                                        data-target="<?= site_url(); ?>admin/formviaform/main/question/displayresource?fvf_main_form_id=<?= $fvf_main_form_id; ?>"
                                                        name="is_display_resource"
                                                        value="1"
                                                        <?= $mainform_data->is_display_resource ? "checked" : ""; ?>>
                                                    Display Resource
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success mt-1"><?= $mainform_data->is_display_resource ? "disabled" : ""; ?>
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary mt-1" onclick="window.location.reload();">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- @mitesh@24092025#HiddenQuestionAnswerInAuditDetailCard -->
        <div class="m-portlet m-portlet--mobile bg-white mb-4 rounded-12" style=" <?= $display; ?>">
            <div class="m-portlet__head p-4">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            Form Hidden Question
                        </h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/hidden-question/assign">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-9">
                                <div class="form-group">
                                    <!-- #Maulik#18-03-2024 multiselect form main question -->
                                    <label class="label-for">Select Question (For Filter Purpose Only) </label>
                                    <select placeholder="Select Question" class="form-control m-input" name="select_main_question[]" id="select_main_question" multiple="">
                                        <option value="">No Question</option>
                                        <?php
                                        foreach ($formfield_list as $key => $value) {
                                            $selected = in_array($value->fvf_main_field_id, $form_hidden_questions_parent_questions) ? 'selected' : '';
                                        ?>
                                            <option value="<?= $value->fvf_main_field_id; ?>" <?= $selected; ?>><?= $value->fvf_main_field_name; ?> (<?= $value->form_name; ?>)</option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label style="visibility: hidden;">Get Hidden Question</label>
                                <button type="button" class="btn btn-primary w-100 get_hidden_question">Get Hidden Question</button>
                            </div>
                        </div>
                        <div class="row hidden_question_row" style="display: none;">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-for">Select Hidden Question</label>
                                    <select placeholder="Select Question" class="form-control m-input" name="form_hidden_questions[]" id="hidden_question" multiple="" style="width:100%">
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" id="hidden_question_submit_btn" disabled class="btn btn-success mt-1">
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary mt-1" onclick="window.location.reload();">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- @mitesh@24092025#HiddenQuestionAnswerInAuditDetailCard -->

        <!-- Nilesh 18/04/2023 -->
        <div class="m-portlet m-portlet--mobile bg-white mb-4 rounded-12" style="<?= $display; ?>">
            <div class="m-portlet__head pl-4 pr-4">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            <strong>Checksheet Window</strong>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url('admin/form_via_form/FormViaFormMainQuestionController/checksheetSubmissionAdd'); ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <!-- <div class="col-md-12"> -->
                        <!-- <h3 class="m-head-title">Checksheet Winodw</h3> -->
                        <!-- </div> -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>No Of Submission</label>
                                    <input type="number" class="form-control m-input" name="no_of_submission" value="<?= $mainform_data->window_submission_count ?? 0; ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" id="">
                                    <label>Start Date</label>
                                    <div class='input-group date' id='startdate'>
                                        <input type='text' class="form-control m-input" name="startdate" id="startdate" value="<?= !empty($mainform_data->window_startdate) && $mainform_data->window_startdate != '0000-00-00' ? date("m/d/Y", strtotime($mainform_data->window_startdate)) : ''; ?>" readonly placeholder="MM/DD/YYYY" />
                                        <span class="input-group-addon">
                                            <i class="la la-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" id="">
                                    <label>End Date</label>
                                    <div class='input-group date' id='enddate'>
                                        <input type='text' class="form-control m-input" name="enddate" id="enddate" value="<?= !empty($mainform_data->window_enddate) && $mainform_data->window_enddate != '0000-00-00' ? date("m/d/Y", strtotime($mainform_data->window_enddate)) : ''; ?>" readonly placeholder="MM/DD/YYYY" />
                                        <span class="input-group-addon">
                                            <i class="la la-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success mt-1">
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary mt-1" onclick="window.location.reload();">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Nilesh end -->

        <div class="m-portlet m-portlet--mobile bg-white mb-4 rounded-12" style="<?= $display; ?>">
            <div class="m-portlet__head pl-4 pr-4">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            <strong>Checksheet Window</strong>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/imagequestion/assign">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body pb-0">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-form">Form Main Image Question</label>
                                    <select placeholder="Select Question" class="form-control m-input" name="fvf_form_main_image_question" id="fvf_form_main_image_question">
                                        <option value=""></option>
                                        <option value="0">No Question</option> <!-- @maulik@18102024 ## add option to deselect questions -->
                                        <?php
                                        foreach ($formfield_list as $key => $value) {
                                        ?>
                                            <option value="<?= $value->fvf_main_field_id; ?>" <?= $value->fvf_main_field_id == $mainform_data->fvf_form_main_image_question ? "selected" : ""; ?>><?= $value->fvf_main_field_name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="<?= site_url(); ?>admin/formviaform/mainform/external-form/<?= $mainform_data->fvf_main_form_id; ?>">
                                        <button type="button" class="btn btn-white mt-1" style="background-color: #F2F3F8; width:200px;">
                                            <img src="<?= site_url(); ?>assets/image_used/plus_black.svg" style="width: 13px; height: 13px; margin-right: 8px" alt="Add Disable Condition">
                                            Add-External-Form
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success mt-1">
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary mt-1" onclick="window.location.reload();">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="col-12">
                    <div class="form-group m-form__group col-md-12 row">
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <label> Main Form Audit Display Settings</label>    
                        </div>
                        </div>
                        <div class="col-12 pb-2">
                            <div class="form-group m-form__group col-md-12 row">
                                <div class="col-md-2">
                                    <input type="checkbox" id="is_sequence_wise_audit" data-target="<?= site_url(); ?>admin/formviaform/main/question/section-wise-flag?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_sequence_wise_audit" value="1" class="checkbox" <?= $mainform_data->is_sequence_wise_audit ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Enable Sequence Wise Audit</strong>
                                </div>
                                <div class="col-md-2">
                                    <input type="checkbox" id="is_signature" data-target="<?= site_url(); ?>admin/formviaform/main/question/enable-signature-flag?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_signature" value="1" class="checkbox" <?= $mainform_data->is_signature ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Enable Signature</strong>
                                </div>
                                
                                <div class="col-md-2">
                                    <input type="checkbox" id="is_section_wise_audit" data-target="<?= site_url(); ?>admin/formviaform/main/question/section-wise-audit?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_section_wise_audit" value="1" class="checkbox" <?= $mainform_data->is_section_wise_audit ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Enable Section Wise Audit</strong>
                                </div>
                                <div class="col-md-2">
                                    <input type="checkbox" id="is_hira_checksheet" data-target="<?= site_url(); ?>admin/formviaform/main/question/hira-checksheet?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_hira_checksheet" value="1" class="checkbox" <?= $mainform_data->is_hira_checksheet ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Is Hira Checksheet</strong>
                                </div>
                                <div class="col-md-2">
                                    <input type="checkbox" id="is_ncclose_mandatory" data-target="<?= site_url(); ?>admin/formviaform/main/question/ncclose-mandatory?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_ncclose_mandatory" value="1" class="checkbox" <?= $mainform_data->is_ncclose_mandatory ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Enable Mandatory NC Close</strong>
                                </div>
                             </div>
                       </div> 
                    </div>
            </div>
        </div> -->

        <div class="m-portlet m-portlet--mobile bg-white mb-4 rounded-12">
            <div class="m-portlet__head pl-4 pr-4">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            NC
                        </h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <div class="row">
                    <div class="col-md-4 pr-0" style="border-right: 1px solid lightgrey;">
                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/mainform/ncusers/store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <div class="m-portlet__body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>NC users</label>
                                            <select placeholder="Select User" class="form-control m-input" name="fvf_nc_users[]" id="nc_users" multiple="" style="width: 100%;">
                                                <option value=""></option>
                                                <?php foreach ($company_user_list as $ukey => $uvalue) {
                                                    if (in_array($uvalue->user_id, explode(',', $mainform_data->fvf_nc_users))) {
                                                        $uselected = "selected";
                                                    } else {
                                                        $uselected = "";
                                                    }
                                                ?>
                                                    <option value="<?= $uvalue->user_id; ?>" <?= $uselected; ?>><?= $uvalue->name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="padding-top: 30px;">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="Submit" class="btn btn-success">Submit</button>
                                            <button type="button" class="btn btn-secondary" onclick="window.location.reload();">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4 pl-0 pr-0" style="border-right: 1px solid lightgrey;">
                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/mainform/ncapprovers/store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <div class="m-portlet__body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="label-for">NC approvers</label>
                                            <select placeholder="Select User" class="form-control m-input" name="fvf_nc_approvers[]" id="nc_approvers" multiple="" style="widdth: 100%">
                                                <option value=""></option>
                                                <?php foreach ($company_user_list as $ukey => $uvalue) {
                                                    if ($uvalue->user_type != 'Approver') :
                                                        continue;
                                                    endif;
                                                    if (in_array($uvalue->user_id, explode(',', $mainform_data->fvf_nc_approvers))) {
                                                        $uselected = "selected";
                                                    } else {
                                                        $uselected = "";
                                                    }
                                                ?>
                                                    <option value="<?= $uvalue->user_id; ?>" <?= $uselected; ?>><?= $uvalue->name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row pt-2">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="m-checkbox-inline mt-1">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox" name="selfNcApprove" <?= $mainform_data->is_self_nc_approve == '1' ? 'checked' : ''; ?> />
                                                    Self NC Approve
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="Submit" class="btn btn-success">Submit</button>
                                            <button type="button" class="btn btn-secondary" onclick="window.location.reload();">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4 pl-0">
                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/mainform/ncform/store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <div class="m-portlet__body pb-2">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="label-form">NC Form</label>
                                            <select placehder="No form" class="form-control m-input" name="nc_form_id" id="nc_form_id">
                                                <option value="0">No form</option>
                                                <?php foreach ($forms as $form) : ?>
                                                    <option value="<?= $form->fvf_main_form_id; ?>" <?= $mainform_data->nc_form_id == $form->fvf_main_form_id ? 'selected' : ''; ?>><?= $form->fvf_main_form_name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="padding-top: 30px;">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="Submit" class="btn btn-success">Submit</button>
                                            <button type="button" class="btn btn-secondary" onclick="window.location.reload();">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        <!-- Add Moniter user upto level 3 #vipin@04Apr2023 -->

        <!-- End Add Moniter user upto level 3 -->

        <!--  create section -->
        <!-- <div class="row"> -->

        <div class="m-portlet m-portlet--mobile bg-white mb-4 rounded-12">
            <div class="m-portlet__head pl-4 pr-4">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text"> Checksheet </h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/global-tag-store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body" style="padding-left: 30px;padding-right: 30px;padding-top: 22px;padding-bottom: 36px;">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Checksheet Tag</label>
                                    <select placeholder="Select Tag" class="form-control m-input" name="global_tag_id" id="global_tag_id_id">
                                        <option value="">No Tag</option>
                                        <option value="0">No Tag</option> <!-- @maulik@18102024 - add option to deselect global tag id-->
                                        <?php
                                        foreach ($global_tags as $key => $value) {
                                        ?>
                                            <option value="<?= $value->global_tag_id; ?>" <?= $value->global_tag_id == $mainform_data->global_tag_id ? "selected" : ""; ?>><?= $value->global_tag_name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- //@kiran@15042025#universal_tag_id -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Universal Tag Id </label>
                                    <input type="number" name="universal_tag_id" value="<?= $mainform_data->universal_tag_id; ?>" class="form-control m-input" />
                                </div>
                            </div>
                            <!-- end -->
                            <!-- @bhavesh@06022026 - SAP ID -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">SAP Id </label>
                                    <input type="number" name="sap_id" value="<?= $mainform_data->sap_id; ?>" class="form-control m-input" />
                                </div>
                            </div>
                            <!-- @bhavesh@06022026 - SAP ID End -->
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success mt-1">Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary mt-1" onclick="window.location.reload();">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- </div> -->
        <!--  end -->
    </div>
    <!-- end -->








</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<!-- New Design Script -->
<script type="text/javascript">
    $(document).on('click', '.addSection', function() {
        var img_url = '<?= site_url(); ?>assets/image_used/';

        var data = $('#cloneSection .creationSection').clone();
        var section_no = $('.contentSection .creationSection:last').attr('id');
        var section_split = section_no.split('_');
        var numberAdd = section_split[1];
        var newNumb = parseInt(numberAdd) + 1;
        data.find('.innerElements').slice(1).remove();
        //data.find('input[type=radio]').attr('name', 'answer_type_'+newNumb+'_1');
        data.find('.sectionName').attr('name', 'section_id[' + newNumb + ']');
        data.find('.IsRepeatClass').attr('name', 'is_repeat_section[' + newNumb + ']');
        data.find('.IsHideClass').attr('name', 'is_hide_section[' + newNumb + ']');
        data.find('input[type=radio]').attr('name', 'answer_type[' + newNumb + '][1]');
        data.find('input[type=radio]').prop('checked', false);
        data.find('input[type=text]').val('');
        data.find('.questionName').attr('name', 'question_name[' + newNumb + '][1]');

        data.find('.displayInQR').attr('name', 'is_displayIn_QR[' + newNumb + '][1]');

        /*data.find('input[value=Radio]').parent().find('img').attr('src', img_url+'radio_blue.png');
        data.find('input[value=Dropdown]').parent().find('img').attr('src', img_url+'dropdown_blue.png');
        data.find('input[value=Number]').parent().find('img').attr('src', img_url+'Number_blue.png');
        data.find('input[value=Textbox]').parent().find('img').attr('src', img_url+'pen_blue.png');
        data.find('input[value=Scoring]').parent().find('img').attr('src', img_url+'Slider_Blue.png');
        data.find('input[value=Image]').parent().find('img').attr('src', img_url+'image_blue.png');
        data.find('input[value=Date]').parent().find('img').attr('src', img_url+'calendar_blue.png');
        data.find('input[value=Checkbox]').parent().find('img').attr('src', img_url+'checkbox_blue.png');*/

        $('.contentSection .creationSection:last').after(data);

        $('.contentSection .creationSection:last').attr('id', 'section_' + newNumb);
        $('.contentSection .creationSection:last').find('.innerElements').attr('id', 'innerElements_' + newNumb + '_1');
        $('.contentSection .creationSection:last').find('input[type=radio]').attr('name', 'answer_type[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('[value="DateTime"]').prop('checked', true);

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_info"]').attr('name', 'question_info[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_info_2"]').attr('name', 'question_info_2[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="fvf_max_question_number"]').attr('name', 'fvf_max_question_number[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('select[name="global_tag_id"]').attr('name', 'global_tag_id[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_nc"]').attr('name', 'question_nc[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_image"]').attr('name', 'question_image[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_critical_point_mapping"]').attr('name', 'is_critical_point_mapping[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_hide_question"]').attr('name', 'is_hide_question[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="show_external_view_flag"]').attr('name', 'show_external_view_flag[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="image_attachment"]').attr('name', 'image_attachment[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="image_attachment_mandatory"]').attr('name', 'image_attachment_mandatory[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_concern_question"]').attr('name', 'is_concern_question[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_rpn_question"]').attr('name', 'is_rpn_question[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_remark"]').attr('name', 'is_question_remark[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_number_value"]').attr('name', 'is_number_value[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_nc"]').attr('name', 'is_question_nc[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_improvement"]').attr('name', 'is_question_improvement[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_rnc"]').attr('name', 'is_question_rnc[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_task_completion_image_required"]').attr('name', 'is_task_completion_image_required[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_dynamic_completion_date"]').attr('name', 'is_dynamic_completion_date[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_nc[' + newNumb + '][1]"]').val('NC');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('select[name="esg_report_flag"]').attr('name', 'esg_report_flag[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="esg_answer_formula"]').attr('name', 'esg_answer_formula[' + newNumb + '][1]');
    });
</script>
<!-- End -->

<script type="text/javascript">
    $('#startdate').datepicker({
        'dateFormat': 'mm/dd/yy',
        todayBtn: "linked",
        clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });
    $('#enddate').datepicker({
        'dateFormat': 'mm/dd/yy',
        todayBtn: "linked",
        clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });
    //#Maulik#18-03-2024
    $('#fvf_form_main_question').select2({
        placeholder: "Select Questions"
    });
    $('#select_main_question').select2({
        placeholder: "Select Questions"
    });
    $('#fvf_form_main_image_question').select2({
        placeholder: "Select Question"
    });
    $("#nc_users").select2({
        placeholder: "Select User"
    });
    $("#nc_approvers").select2({
        placeholder: "Select User"
    });
    $("#global_tag_id_id").select2({
        placeholder: "Select Tag"
    });
    $("#nc_form_id").select2({
        placeholder: "Select NC form"
    });


    $("#fvf_imglabel_qid").select2();
</script>

<script type="text/javascript">
    $(function() {
        // $("#is_display_resource").change(function(){
        //     var item=$(this);
        //     if(item.is(":checked")){
        //         window.location.href= item.data("target")+"&value=1";
        //     }else{
        //         window.location.href= item.data("target")+"&value=0";
        //     }
        // });
        // $("#is_esg_form").change(function(){
        //     var item=$(this);
        //     if(item.is(":checked")){
        //         window.location.href= item.data("target")+"&value=1";
        //     }else{
        //         window.location.href= item.data("target")+"&value=0";
        //     }
        // });
        // $("#is_hide_submit_btn").change(function(){
        //     var item=$(this);
        //     if(item.is(":checked")){
        //         window.location.href= item.data("target")+"&value=1";
        //     }else{
        //         window.location.href= item.data("target")+"&value=0";
        //     }
        // });
        // $("#is_defaultans_accept").change(function(){
        //     var item=$(this);
        //     if(item.is(":checked")){
        //         window.location.href= item.data("target")+"&value=1";
        //     }else{
        //         window.location.href= item.data("target")+"&value=0";
        //     }
        // });
        // $("#is_hide_disabled_subform").change(function(){
        //     var item=$(this);
        //     if(item.is(":checked")){
        //         window.location.href= item.data("target")+"&value=1";
        //     }else{
        //         window.location.href= item.data("target")+"&value=0";
        //     }
        // });
        // $("#is_sequence_wise_audit").change(function(){
        //     var item=$(this);
        //     if(item.is(":checked")){
        //         window.location.href= item.data("target")+"&value=1";
        //     }else{
        //         window.location.href= item.data("target")+"&value=0";
        //     }
        // });

        $("#is_signature").change(function() {
            var item = $(this);
            if (item.is(":checked")) {
                window.location.href = item.data("target") + "&value=1";
            } else {
                window.location.href = item.data("target") + "&value=0";
            }
        });


        // $("#is_section_wise_audit").change(function(){
        //     var item=$(this);
        //     if(item.is(":checked")){
        //         window.location.href= item.data("target")+"&value=1";
        //     }else{
        //         window.location.href= item.data("target")+"&value=0";
        //     }
        // });

        // $("#is_hira_checksheet").change(function(){
        //     var item=$(this);
        //     if(item.is(":checked")){
        //         window.location.href= item.data("target")+"&value=1";
        //     }else{
        //         window.location.href= item.data("target")+"&value=0";
        //     }
        // });

        //  $("#is_ncclose_mandatory").change(function(){
        //     var item=$(this);
        //     if(item.is(":checked")){
        //         window.location.href= item.data("target")+"&value=1";
        //     }else{
        //         window.location.href= item.data("target")+"&value=0";
        //     }
        // });

    });
</script>

<script type="text/javascript">
    function handleClick(data, fvf_section_id) {
        var status = data.checked;

        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var fvf_main_form_id = $("#fvf_main_form_id").val();

        var detail;
        var userId = $("#userid").val();

        var qrcode_url = '';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/updateformStatusAction',
            data: {
                status: status,
                fvf_main_form_id: fvf_main_form_id,
                'csrf_token': csrf_token,
                userId: userId,
                fvf_section_id: fvf_section_id
            },
            success: function(data) {

                detail = JSON.parse(data);
                console.log(detail);
                if (detail.status) {

                    var newopenurl = detail.in_url
                    qrcode_url = site_url + 'uploads/qr_codes/openurlform/' + fvf_main_form_id + '/' + detail.qr_code_url;
                    $('#datasrc_' + fvf_section_id).attr('src', qrcode_url);
                    $('#datasrcnew_' + fvf_section_id).attr('value', newopenurl);
                    $('#hrefdata_' + fvf_section_id).attr('href', qrcode_url);
                    $('#hrefdata_' + fvf_section_id).css("display", "block");


                    $('#qrcode_' + fvf_main_form_id + '_' + fvf_section_id).text('(For scanning click on the generated QR code)');
                    $('#qrcode_' + fvf_main_form_id + '_' + fvf_section_id).css('display', 'block');

                    $('#datacopy_' + fvf_section_id).text('Click here to copy open url');
                    $('#datacopy_' + fvf_section_id).css("display", "block");

                } else {
                    qrcode_url = '';
                    $('#datasrc_' + fvf_section_id).attr('src', '');
                    $('#hrefdata_' + fvf_section_id).attr('href', '');
                    $('#datasrcnew_' + fvf_section_id).attr('value', '');
                    $('#hrefdata_' + fvf_section_id).css("display", "none");
                    $('#datacopy_' + fvf_section_id).css("display", "none");
                    $('#qrcode_' + fvf_main_form_id + '_' + fvf_section_id).text('');
                    $('#qrcode_' + fvf_main_form_id + '_' + fvf_section_id).css('display', 'none');
                }
            }
        });
    }


    //vipin@27mar2023
    changeChecksheetType(<?= $mainform_data->is_checksheet_display_type; ?>);
    // to show hide input fields according to radio button
    function changeChecksheetType(data) {
        if (data == 1 || data == 0) {
            document.getElementById('is_checksheet_question').style.display = 'none';
            $("#is_checksheet_question :input").removeAttr("required");
            document.getElementById('checksheet_masking_name').style.display = 'none';
            $("#checksheet_masking_name :input").removeAttr("required");

        }
        if (data == 2) {
            document.getElementById('is_checksheet_question').style.display = 'none';
            $("#is_checksheet_question :input").removeAttr("required");
            document.getElementById('checksheet_masking_name').style.display = 'block';
            $("#checksheet_masking_name :input").attr("required", true);
        }

        if (data == 3) {
            document.getElementById('is_checksheet_question').style.display = 'block';
            $("#is_checksheet_question :input").attr("required", true);
            document.getElementById('checksheet_masking_name').style.display = 'none';
            $("#checksheet_masking_name :input").removeAttr("required");
        }

    }
    //end vipin@27mar2023
</script>
<script type="text/javascript">
    function copyText(id) {

        var id = "#datasrcnew_" + id;

        var geturl = $(id).val();
        console.log(geturl);
        navigator.clipboard.writeText(geturl);
        toastr.success("Copied");
    }

    function is_enable_deep_link1(data) {
        if (data.checked) {
            $('.package').css('display', 'block');
        } else {
            $('.package').css('display', 'none');
        }
    }

    //@mitesh@06072026#sub_section - Show/hide Enable Sub Section toggle when both section-wise audit and section show are on
    function toggleEnableSubSectionVisibility() {
        if ($("#is_section_wise_audit").is(":checked") && $("#is_section_show").is(":checked")) {
            $(".is_enable_sub_section").css("display", "block");
            $(".is_enable_sub_section").addClass("d-flex");
        } else {
            $(".is_enable_sub_section").css("display", "none");
            $(".is_enable_sub_section").removeClass("d-flex");
        }
    }

    $(document).on("change", "#is_section_wise_audit", function() {

        if ($(this).is(":checked")) {
            $(".is_section_show").css("display", "block");
            $(".is_section_show").addClass("d-flex");
        } else {
            $(".is_section_show").css("display", "none");
            $(".is_section_show").removeClass("d-flex");

            //@kiran@28102025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode)
            $(".is_checksheet_offline").css("display", "none");
            $(".is_checksheet_offline").removeClass("d-flex");
        }

        toggleEnableSubSectionVisibility(); //@mitesh@06072026#sub_section
    });

    //@kiran@14102025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode)
    $(document).on("change", "#is_section_show", function() {
        if ($(this).is(":checked")) {
            $(".is_checksheet_offline").css("display", "block");
            $(".is_checksheet_offline").addClass("d-flex");
        } else {
            $(".is_checksheet_offline").css("display", "none");
            $(".is_checksheet_offline").removeClass("d-flex");
        }

        toggleEnableSubSectionVisibility(); //@mitesh@06072026#sub_section
    });
    //end@kiran

</script>

<script type="text/javascript">
    function updateColor(color, id) {
        var colorText = document.getElementById('colorText' + id);
        colorText.value = color;
    }

    function clearFormColor(id) {
        var colorInput = document.getElementById('colorInput' + id);
        var colorText = document.getElementById('colorText' + id);
        colorInput.value = '#000000'; // Set the default color
        colorText.value = '';
    }
</script>

<script>
    $(document).ready(function() {
        $('input[name="answer_prefix"]').on('input', function() {
            var value = $(this).val();
            var regex = /^[^(){}\[\]]+$/; // Regex to allow only specific characters

            if (!regex.test(value)) {
                $(this).val(value.replace(/[(){}\[\]]/g, '')); // Remove alphanumeric characters
            }
        });
    });

    //@bhavesh@04092025 - To show selected file name
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('form_logo');
        const fileNameDisplay = document.getElementById('fileNameDisplay');
        
        // Handle file selection
        fileInput.addEventListener('change', function(e) {
            console.log(this.files);
            if (this.files && this.files.length > 0) {
                const file = this.files[0];
                fileNameDisplay.textContent = file.name;
                //formLogoName.value = file.name;
            } else {
                fileNameDisplay.textContent = '';
                //formLogoName.value = '';
            }
        });
    });
</script>

<script>
    //@mitesh@25092025#HiddenQuestionAnswerInAuditDetailCard
    $('#hidden_question').select2({
        placeholder: "Select Hidden Question"
    });
    $(function(){
        $("#hidden_question").change(function(){
            if(($(this).val()).length > 0)
            {
                $("#hidden_question_submit_btn").removeAttr("disabled");
            }
            else
            {
                $("#hidden_question_submit_btn").attr("disabled", "disabled");
            }
        });

        let selectedValues = $("#select_main_question").val();
        if(selectedValues && selectedValues.length > 0)
        {
            let selectedHiddenValues = "<?=$mainform_data->form_hidden_questions?>";
            getHiddenQuestionAjax(selectedValues, selectedHiddenValues);
        }

        $(".get_hidden_question").click(function() {
            var main_questions = $("#select_main_question").val();
            if(main_questions)
            {
                getHiddenQuestionAjax(main_questions);
            }
        });
    });

    function getHiddenQuestionAjax(main_questions, selectedHiddenValues = '')
    {
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/formviaform/main/checksheet-control/get-hidden-questions',
            data: {
                main_questions: main_questions,
                selected_hidden_values: selectedHiddenValues
            },
            success: function(data) {
                var detail = JSON.parse(data);
                if (detail.status) {
                    if(!detail.view && selectedHiddenValues == '')
                    {
                        toastr.warning("No hidden question found for selected main question");
                        return;
                    }
                    $("#hidden_question").html(detail.view);
                    $('#hidden_question').select2("destroy").select2({
                        placeholder: "Select Hidden Question"
                    });
                    $(".hidden_question_row").show();
                    $("#hidden_question_submit_btn").removeAttr("disabled");

                } else {
                    $("#hidden_question").html("");
                    $(".hidden_question_row").hide();
                }
            }
        });
    }
</script>