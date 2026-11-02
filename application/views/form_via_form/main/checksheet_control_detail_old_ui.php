<?php
$this->load->view("layout/header");
$display = '';
if ($mainform_data->is_secondary == '1') {
    $display = 'display:none;';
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
        min-height: 200px;
        overflow-y: scroll;
        height: 200px;
    }
</style>

<div class="m-content">

    <h4 style="text-align: center;color: darkblue;">Manage Controls for <?= $mainform_data->fvf_main_form_name; ?> <div>
    </h4>

    <!-- Mainquestion start -->

    <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-secondary mb-2 ml-0">BACK</a>
    <div class="row">
        <!-- vipin@27mar2023  For Masking Form Name-->
        <div class="col-md-12" style="padding-top: 22px;">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/masking/assign" enctype="multipart/form-data">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row" style="<?= $display; ?>">
                            <div class="form-group m-form__group col-md-8">
                                <div>
                                    <input type="radio" class="checkbox" onclick="changeChecksheetType(1);" <?= $mainform_data->is_checksheet_display_type == '1' ? 'checked' : ''; ?> value="1" name="is_checksheet_display_type">&nbsp;Checksheet Name &emsp;
                                    <input type="radio" class="checkbox" onclick="changeChecksheetType(2);" <?= $mainform_data->is_checksheet_display_type == '2' ? 'checked' : ''; ?> value="2" name="is_checksheet_display_type">&nbsp;Checksheet Masking &emsp;
                                    <input type="radio" class="checkbox" onclick="changeChecksheetType(3);" <?= $mainform_data->is_checksheet_display_type == '3' ? 'checked' : ''; ?> value="3" name="is_checksheet_display_type">&nbsp;Checksheet Question &emsp;
                                </div>
                            </div>
                            <div class="form-group m-form__group p-0 col-md-4">
                                <input type="hidden" name="form_logo_name" value="<?= $mainform_data->form_logo; ?>" id="form_logo_name">
                                <strong>Form-Logo</strong>
                                <input type="file" accept="image/*" name="form_logo" value="">
                                <?php if ($mainform_data->form_logo) : ?>
                                    <a href="<?= site_url() . "uploads/form_via_form/form_logo/" . $mainform_data->form_logo; ?>" target="_blank">View Logo</a>
                                    | <a href="javascript::void" onclick="$('#form_logo_name').val('');$(this).remove();">Remove-Logo</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9" id="is_checksheet_question" style="margin-top: 15px; display: none;">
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

                            <div class="form-group m-form__group col-md-9" id="checksheet_masking_name" style="display: none;">
                                <label>Form Main Masking Name</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->checksheet_masking_name; ?>" required name="checksheet_masking_name">
                            </div>
                        </div>
                        <!-- Add deep link option in form #vipin@21Apr2023 -->
                        <div class="col-12 row" style="margin-top:9px">
                            <!-- <div class="form-group m-form__group col-md-12"> -->
                            <!--add is_section_shift_audit,is_lastsubmitdate_show #vipin@27Apr2023 -->
                            <!--Include all checkbox in this function of the form #vipin@28Apr2023 -->
                            <div class="form-group m-form__group col-md-3" style="padding-top: 15px;<?= $display; ?>">

                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_section_shift_audit == '1' ? 'checked' : ''; ?> name="is_section_shift_audit">&nbsp;<span title="This flag used for section-wise auditing, where the user will be able to submit saved draft sections by clicking on the checksheet (Scan only works for Resource QRCode)">Is Section Shift Audit</span> &emsp;
                            </div>
                            <div class="form-group m-form__group col-md-3" style="<?= $display; ?>">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_lastsubmitdate_show == '1' ? 'checked' : ''; ?> name="is_lastsubmitdate_show">&nbsp;<span title="This flag used to enable/disable the display of the last submission date in the checksheet listing">Is Last Date Submit Show</span> &emsp;
                            </div>
                            <div class="form-group m-form__group col-md-3" style="<?= $display; ?>">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_sequence_wise_audit == '1' ? 'checked' : ''; ?> name="is_sequence_wise_audit">&nbsp;<span title="This parameter is used to audit subforms in a defined sequence from the preview screen of the subforms. When this flag is enabled in the subform list, all subforms except the first one will display as Yellow(Auditable). Once the first one is audited, the second one will be enabled and all others will be disabled.">Enable Sequence Wise Audit</span> &emsp;
                            </div>
                            <!-- remove style attribute to show in main form as well as secondary form @Maulik @29-05-2024 -->
                            <div class="form-group m-form__group col-md-3">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_signature == '1' ? 'checked' : ''; ?> name="is_signature">&nbsp;<span title="This option will be available at the bottom of the question audit creation screen. This option allows users to add a signature.">Enable Signature</span> &emsp;
                            </div>
                            <div class="form-group m-form__group col-md-3">
                                <input type="checkbox" onclick="is_section_wise_audit1(this);" class="checkbox" <?= $mainform_data->is_section_wise_audit == '1' ? 'checked' : ''; ?> name="is_section_wise_audit">&nbsp;<span title="This flag allows users to audit a checksheet by sections. When this flag is enabled, all sections of the checksheet will appear when the user clicks on it, and they can audit any section they choose. If all sections have not been audited, the audit will be saved as a draft. Once all sections have been audited, the audit will be marked as completed.">Enable Section Wise Audit</span> &emsp;
                            </div>

                            <div class="form-group m-form__group col-md-3 is_section_show" style="display: <?= $mainform_data->is_section_wise_audit == '1' ? 'block' : 'none'; ?>;">
                                <input type="checkbox" class="checkbox" onclick="is_sectionshow_checked(this);" <?= $mainform_data->is_section_show == '1' ? 'checked' : ''; ?> name="is_section_show">&nbsp;<span title="This flag used for a dynamic check when users click on the checksheet. When this flag is set to 1, the user will be shown a list of sections. If it is set to 0, the user will be automatically redirected to the first section of the checksheet. This check only works when the 'is_section_wise_audit' flag is enabled for the checksheet.">Is Section Show</span> &emsp;
                            </div>

                            <!-- //@mitesh@06072026#sub_section - Enable Sub Section toggle; visible when section-wise audit and section show are on -->
                            <div class="form-group m-form__group col-md-3 is_enable_sub_section" style="display: <?= ($mainform_data->is_section_wise_audit == '1' && $mainform_data->is_section_show == '1') ? 'block' : 'none'; ?>;">
                                <input type="checkbox" class="checkbox" <?= !empty($mainform_data->enable_sub_section) && $mainform_data->enable_sub_section == '1' ? 'checked' : ''; ?> name="enable_sub_section">&nbsp;<span title="This flag is used to add sub section inside main section">Enable Sub Section</span> &emsp;
                            </div>

                            <!-- //@kiran@14102025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode) -->
                            <div class="form-group m-form__group col-md-3 is_checksheet_offline" style="display: <?= $mainform_data->is_section_show == '1' ? 'block' : 'none'; ?>;">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_checksheet_offline == '1' ? 'checked' : ''; ?> name="is_checksheet_offline" value="1">&nbsp;<span title="This column indicates whether a checksheet is available for offline audit submission (1 as offline available).">Is Checksheet Offline Available</span> &emsp;
                            </div>
                            <!-- end -->

                            <div class="form-group m-form__group col-md-3" style="<?= $display; ?>">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_hira_checksheet == '1' ? 'checked' : ''; ?> name="is_hira_checksheet">&nbsp;<span title="This flag is used to mark a checksheet as a Hira checksheet because there are some calculations specific to Hira checksheets. This is why we have added a separate flag to check if a checksheet is a Hira checksheet or not.">Is Hira Checksheet</span> &emsp;
                            </div>
                            <!-- remove style attribute to show in main form as well as secondary form @Maulik @29-05-2024 -->
                            <div class="form-group m-form__group col-md-3">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_ncclose_mandatory == '1' ? 'checked' : ''; ?> name="is_ncclose_mandatory">&nbsp;<span title="This flag prevents users from auditing any subform until all non-conformities (NC) of the main form have been completed.">Enable Mandatory NC Close</span> &emsp;
                            </div>
                            <div class="form-group m-form__group col-md-3" style="<?= $display; ?>">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_esg_form == '1' ? 'checked' : ''; ?> name="is_esg_form">&nbsp;<span title="This flag used to check whether the form is ESG-based or not? This flag is mostly developed for ESG monitoring related companies like Dabur.">Is ESG Form</span> &emsp;
                            </div>
                            <div class="form-group m-form__group col-md-3" style="<?= $display; ?>">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_hide_submit_btn == '1' ? 'checked' : ''; ?> name="is_hide_submit_btn">&nbsp;<span title="This flag used to hide the submit button? When this flag is enabled, the submit button will be hidden from the question list audit create screen.">Is Hide Submit Btn</span> &emsp;
                            </div>
                            <div class="form-group m-form__group col-md-3" style="<?= $display; ?>">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_defaultans_accept == '1' ? 'checked' : ''; ?> name="is_defaultans_accept">&nbsp;<span title="This flag used to set the default answer for the question audit create screen? By enabling this flag, all the questions of the checksheet will show the default answer for all questions in the app and web as 'NA'.">Is Default Ans Accept</span> &emsp;
                            </div>
                            <div class="form-group m-form__group col-md-3">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_hide_disabled_subform == '1' ? 'checked' : ''; ?> name="is_hide_disabled_subform">&nbsp;<span title=" In the subform list API, there is a condition for disabling a form for users by checking the 'Hide Disabled (Grey) Subform' flag. This flag ensures that disabled forms are not listed in the subform list on the Activity Detail screen in the app.">Is Hide Disabled(Grey Form)</span> &emsp;
                            </div>
                            <div class="form-group m-form__group col-md-3">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_allow_multiple_audit == '1' ? 'checked' : ''; ?> name="is_allow_multiple_audit">&nbsp;<span title=" Is allow multiple audit">Is Allow Multiple Audit</span> &emsp;
                            </div>
                            <!--End add is_section_shift_audit,is_lastsubmitdate_show #vipin@27Apr2023 -->

                            <!-- </div> -->

                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->is_watermark == '1' ? 'checked' : ''; ?> name="is_watermark">&nbsp;<span title="This flag is used to show scanned unique number on captured answer images in app">Is Watermark Show</span> &emsp;
                            </div>
                            <!-- Add Validation form option in form #vipin@21Nov2023 -->
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->is_validation_form == '1' ? 'checked' : ''; ?> name="is_validation_form">&nbsp;<span title="This flag is used calculate according to formula, NC Raised if exceed from range. This is used for only number type of question">Is Validation Form</span> &emsp;
                            </div>
                            <!-- Add Validation form option in form #vipin@21Nov2023 -->
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->is_closure_form == '1' ? 'checked' : ''; ?> name="is_closure_form">&nbsp;<span title="Is closure form">Is Closure Form</span> &emsp;
                            </div>
                            <!-- Add Edit option disable in form #vipin@02Jan2024 -->
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->edit_option_disable == '1' ? 'checked' : ''; ?> name="edit_option_disable">&nbsp;<span title="Edit Option Disable">Edit Option Disable <small>(Enable the check to hide the edit icon in the activity detail)</small></span> &emsp;
                            </div>
                            
                            <!-- //@kiran@05052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API -->
                            <?php if ($mainform_data->is_secondary == 0) : ?>
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->enable_edit_auditing == '1' ? 'checked' : ''; ?> name="enable_edit_auditing">&nbsp;<span title="Enable the check to show the edit icon in the activity list">Audit Level Edit <small>(Enable the check to show the edit icon in the activity list)</small></span> &emsp;
                            </div>
                            <?php endif;?>
                            <!-- end -->

                            <!-- @kiran@26052025 - 385905 - Audit Level Edit in Secondary form (repeat section) as well same as main form - API -->
                            <?php if ($mainform_data->is_secondary == 1) : ?>
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->enable_edit_auditing == '1' ? 'checked' : ''; ?> name="enable_edit_auditing">&nbsp;<span title="Enable this checkbox to allow adding more repeat sections even after completion in the secondary form on the audit detail screen.">Allow Repeat Section To Add <small>(Enable this checkbox to allow adding more repeat sections even after completion in the secondary form on the audit detail screen.)</small></span> &emsp;
                            </div>
                            <?php endif;?>
                            <!-- end -->
                             
                            <!-- Use to check latest model match with given resource id. #vipin@24Jan2024 -->
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->is_soft_interlock == '1' ? 'checked' : ''; ?> name="is_soft_interlock">&nbsp;<span title="This flag is used to check latest model match with given resource id">Is Soft Interlock</span> &emsp;
                            </div>

                            <!-- Use to show total score label in audit form. #vipin@29Jan2024 -->
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->is_total_score == '1' ? 'checked' : ''; ?> name="is_total_score">&nbsp;<span title="This flag is used to show total score label in audit form">Show Total Score</span> &emsp;
                            </div>

                            <!-- Use to show min max and avg in audit form. #vipin@29Jan2024 -->
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->is_min_max_avg == '1' ? 'checked' : ''; ?> name="is_min_max_avg">&nbsp;<span title="This flag is used to show min max and avg in audit form">Show(Min,Max,Avg)</span> &emsp;
                            </div>

                            <!-- Used for material,machine,model validation by external api as a hide question. #vipin@12Feb2024 -->
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->is_api_validation == '1' ? 'checked' : ''; ?> name="is_api_validation">&nbsp;<span title="This flag is used for material,machine,model validation by external api as a hide question">Is Api Validation</span> &emsp;
                            </div>
                            <div class="pb-3 form-group m-form__group col-md-3">
                                <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->is_min_max_sku == '1' ? 'checked' : ''; ?> name="is_min_max_sku">&nbsp;<span title="Compare min/max values of radio, Bluetooth, number, and scoring answers with the selected SKU's min/max in infra audit. Prohibit audit submission if SKU limits exceed answer min and max value">Check SKU(Min/Max)</span> &emsp;
                            </div>

                            <!-- Used for secondary form approval #Maulik@15Mar2024 -->
                            <?php if ($mainform_data->is_secondary == 1) : ?>
                                <div class="pb-3 form-group m-form__group col-md-3">
                                    <input type="checkbox" value="1" class="checkbox" <?= $mainform_data->is_approval_required == '1' ? 'checked' : ''; ?> name="is_approval_required">&nbsp;<span title="This flag is used for secondary form approval">Is Approval Required</span> &emsp;
                                </div>
                            <?php endif; ?>

                            <!-- @kiran@10042024#shifttimecheck -->
                            <div class="form-group m-form__group col-md-3" style="padding-top: 15px;">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_section_shift_timecheck == '1' ? 'checked' : ''; ?> name="is_section_shift_timecheck">&nbsp;<span title="This flag operates when you have enabled the Section Shift Audit feature. When you set this flag to true, it verifies whether the last submitted audit's shift has been completed. If the shift is completed, you can proceed with a new audit. Otherwise, you must complete the existing audit before creating a new one.">Redirect Draft Audit IF Within Shift Timing</span> &emsp;
                            </div>

                            <!-- #M0207@maulik@02072024 - is_audit_clone_feature option added -->
                            <div class="form-group m-form__group col-md-3" style="padding-top: 15px;">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_audit_clone_feature == '1' ? 'checked' : ''; ?> name="is_audit_clone_feature">&nbsp;<span title="This flag is used to show audit clone icon in mobile based on 0 and 1.">Is Audit Clone</span> &emsp;
                            </div>

                            <!-- @maulik@20012025 ## disable sno -->
                            <div class="form-group m-form__group col-md-3" style="padding-top: 15px;">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->is_disable_sno == '1' ? 'checked' : ''; ?> name="is_disable_sno">&nbsp;<span title="This flag is used to disable serial no of questions in audit screen.">Disable S.No</span> &emsp;
                            </div>

                            <!-- //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing. -->
                            <?php if($mainform_data->is_secondary == 1):?>
                            <div class="form-group m-form__group col-md-3" style="padding-top: 15px;">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->enable_auto_apply_sku_ranges == '1' ? 'checked' : ''; ?> name="enable_auto_apply_sku_ranges">&nbsp;<span title="When TRUE, Bluetooth questions range replaced with SKU min/max ranges" value="1">Enable Auto Apply SKU ranges</span> &emsp;
                            </div>
                            <?php endif;?>
                            <!-- end -->

                            <!-- //@kiran@31122025 - FR - Option to set dynamic information on audit QR code. -->
                            <?php if($mainform_data->is_secondary == 0):?>
                            <div class="form-group m-form__group col-md-3" style="padding-top: 15px;">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->show_auditqr_dynamicdata == '1' ? 'checked' : ''; ?> name="show_auditqr_dynamicdata">&nbsp;<span title="This flag determines whether to show dynamic info like week number, month, and year on the audit QR code download.">Show Audit-QR Dynamic-data</span> &emsp;
                            </div>
                            <?php endif;?>
                            <!-- end@kiran -->

                            <!-- //@kiran@18022026#allowmainauditorsecondaryedit - Option to edit secondary form answer to the main form audit user by giving special access to the user. -->
                            <?php if($mainform_data->is_secondary == 1):?>
                            <div class="form-group m-form__group col-md-3" style="padding-top: 15px;">
                                <input type="checkbox" class="checkbox" <?= $mainform_data->allow_main_auditor_secondary_edit == '1' ? 'checked' : ''; ?> name="allow_main_auditor_secondary_edit">&nbsp;<span title="This flag determines whether to allow main form auditor to edit secondary form audit data (1: as allowed, 0: as disabled).">Allow Main Form Auditor Secondary Audit Edit</span> &emsp;
                            </div>
                            <?php endif;?>
                            <!-- end@kiran -->

                        </div>
                        <div class="col-12 row mt-3" style="<?= $display; ?>">
                            <div class="form-group m-form__group col-md-12">
                                <input type="checkbox" class="checkbox" onclick="is_enable_deep_link1(this);" <?= $mainform_data->is_enable_deep_link == '1' ? 'checked' : ''; ?> name="is_enable_deep_link">&nbsp;Enable Deep Linking &emsp;
                            </div>
                        </div>

                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-6 mt-0 package" id="android_package" style="padding-top:10px;display: <?= $mainform_data->is_enable_deep_link == '1' ? 'block' : 'none'; ?>;">
                                <label>Android Package</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->android_package; ?>" name="android_package">
                            </div>

                            <div class="form-group m-form__group col-md-6 mt-0 package" id="android_package" style="padding-top:10px;display: <?= $mainform_data->is_enable_deep_link == '1' ? 'block' : 'none'; ?>;">
                                <label>Android Screen Package</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->android_screen_package; ?>" name="android_screen_package">
                            </div>

                            <div class="form-group m-form__group col-md-12 mt-0 package" id="ios_package" style="padding-top:0px;display: <?= $mainform_data->is_enable_deep_link == '1' ? 'block' : 'none'; ?>;">
                                <label>IOS Package</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->ios_package; ?>" name="ios_package">
                            </div>

                            <div class="form-group m-form__group col-md-12 mt-0 package" id="web_package" style="padding-top:0px;display: <?= $mainform_data->is_enable_deep_link == '1' ? 'block' : 'none'; ?>;">
                                <label>Web Package</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->web_package; ?>" name="web_package">
                            </div>
                        </div>
                        <!-- End Add deep link option in form #vipin@21Apr2023 -->

                        <div class="col-12 row mt-2">
                            <div class="form-group m-form__group col-md-9">
                                <button type="Submit" class="btn btn-success mt-1"><!-- <?= $mainform_data->is_display_resource ? "disabled" : ""; ?> -->
                                    Submit
                                </button>
                            </div>

                        </div>
                </form>
            </div>
        </div>
        <!-- end vipin@27mar2023 -->

        <!-- @kiran@11072023 - process-categorization checksheet-level-->
        <?php
        if ($mainform_data->is_secondary == 0) :
        ?>
            <div class="col-md-12 p-0">
                <div class="m-portlet m-portlet--tab">
                    <div class="m-portlet__body">
                        <form method="post" action="<?= site_url(); ?>admin/formviaform/process-categorization/checksheet-level-store">
                            <div class="col-12 row">
                                <!--@kiran@27122023-Disabled process form-level <label>Process Categorization - Checksheet Level</label> -->
                                <label>Edit Disable - Checksheet Level</label>
                                <div class="col-md-12 row process-fdiv">
                                    <table class="table table-bordered" style="width:100%;">
                                        <thead>
                                            <tr>
                                                <th><strong>Form</strong></th>
                                                <!-- <th><strong>Color</strong></th> -->
                                                <th><strong>Edit Disable Condition</strong></th>
                                                <!--@gunjan@08102024 FEATURE - Activity tab to be color based on Checksheet Control Condition - Admin -->
                                                <th><strong>Activity Color Condition</strong></th>
                                                <!-- @end -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($secondary_forms as $form) : ?>
                                                <tr>
                                                    <td><?= $form->fvf_main_form_name; ?></td>
                                                    <!-- <td>
                                                        <input type="hidden" name="process_cate_color[<?= $form->fvf_main_form_id; ?>]" value="<?= $form->process_cate_color; ?>" id="colorText<?= $form->fvf_main_form_id; ?>" value="">
                                                        <input type="color" name="colorname[]" value="<?= $form->process_cate_color; ?>" id="colorInput<?= $form->fvf_main_form_id; ?>" onchange="updateColor(this.value,<?= $form->fvf_main_form_id; ?>)">
                                                        &nbsp;&nbsp;
                                                        <button type="button" class="btn btn-default" onclick="clearFormColor(<?= $form->fvf_main_form_id; ?>)">Remove</button>
                                                    </td> -->
                                                    <td>
                                                        <?php
                                                        $checkCnd = $this->Sitefunction->fetchData("form_via_form_processcate_conditions", array("left_form_id" => $form->fvf_main_form_id, "process_type" => 3), "id")[0] ?? "";
                                                        $checkCnd1 = $this->Sitefunction->fetchData("form_via_form_processcate_conditions", array("left_form_id" => $form->fvf_main_form_id, "process_type" => 5), "id")[0] ?? "";
                                                        ?>
                                                        <a href="<?= site_url(); ?>admin/formviaform/process-categorization/question-level/<?= $fvf_main_form_id; ?>?left_form_id=<?= $form->fvf_main_form_id; ?>&process_type=3" class="btn btn-primary" style="border:0;background:<?= $checkCnd ? 'green' : 'yellow'; ?>">➕</a>
                                                    </td>

                                                    <!--@gunjan@08102024 FEATURE - Activity tab to be color based on Checksheet Control Condition - Admin -->
                                                    <td>
                                                    <!-- <a href="<?= site_url(); ?>admin/formviaform/process-categorization/question-color/<?= $fvf_main_form_id; ?>?left_form_id=<?= $form->fvf_main_form_id; ?>&process_type=3" class="btn btn-primary" >󠀼󠀼󠀫󠀫󠀫󠀫+</a> -->
                                                    <a href="<?= site_url(); ?>admin/formviaform/process-categorization/question-level/<?= $fvf_main_form_id; ?>?left_form_id=<?= $form->fvf_main_form_id; ?>&process_type=5" class="btn btn-primary" style="border:0;background:<?= $checkCnd1 ? 'green' : '#384ad7'; ?>">➕</a>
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
            </div>
        <?php
        endif;
        ?>
        <!-- end @kiran@11072023 -->

        <!-- Add prefix textbox #Maulik01042024 -->
        <div class="col-md-12" style="padding-top: 22px; <?= $display; ?>">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/question/assign">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="col-md-12">
                                <label>Form Main Question</label>
                                <!-- #Maulik#18-03-2024 multiselect form main question -->
                                <select class="form-control" name="fvf_form_main_question[]" id="fvf_form_main_question" multiple="">
                                    <option value="">No Question</option>
                                    <?php
                                    foreach ($formfield_list as $key => $value) {
                                        $selected = in_array($value->fvf_main_field_id, explode(',', $mainform_data->fvf_form_main_question)) ? 'selected' : '';
                                    ?>
                                        <option value="<?= $value->fvf_main_field_id; ?>" <?= $selected; ?>><?= $value->fvf_main_field_name; ?> (<?=$value->form_name;?>)</option>
                                    <?php
                                    }
                                    ?>
                                </select>
                                <div class="col-6 row">
                                    <div class="mt-4">
                                        <div>
                                            <input type="checkbox" id="is_display_resource" data-target="<?= site_url(); ?>admin/formviaform/main/question/displayresource?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_display_resource" value="1" class="checkbox" <?= $mainform_data->is_display_resource ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Display Resource</strong>
                                        </div>
                                    </div>
                                </div>
                                <div style="padding-top: 10px;">
                                    <button type="Submit" class="btn btn-success mt-1"><?= $mainform_data->is_display_resource ? "disabled" : ""; ?>
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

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
        <div class="col-md-12" style="padding-top: 22px; <?= $display; ?>">
            <div class="m-portlet m-portlet--tab">

                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url('admin/form_via_form/FormViaFormMainQuestionController/checksheetSubmissionAdd'); ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <!-- <div class="col-md-12"> -->
                        <!-- <h3 class="m-head-title">Checksheet Winodw</h3> -->
                        <!-- </div> -->
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-12">
                                <label style="font-size:20px;"><strong>Checksheet Window</strong></label>
                            </div>
                            <div class="form-group m-form__group col-md-3" id="">
                                <label>No Of Submission</label>
                                <input type="number" class="form-control m-input" name="no_of_submission" value="<?= $mainform_data->window_submission_count ?? 0; ?>">
                            </div>

                            <div class="form-group m-form__group col-md-3" id="">
                                <label>Start Date</label>
                                <div class='input-group date' id='startdate'>
                                    <input type='text' class="form-control m-input" name="startdate" id="startdate" value="<?= !empty($mainform_data->window_startdate) && $mainform_data->window_startdate != '0000-00-00' ? date("m/d/Y", strtotime($mainform_data->window_startdate)) : ''; ?>" readonly placeholder="MM/DD/YYYY" />
                                    <span class="input-group-addon">
                                        <i class="la la-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group m-form__group col-md-3" id="">
                                <label>End Date</label>
                                <div class='input-group date' id='enddate'>
                                    <input type='text' class="form-control m-input" name="enddate" id="enddate" value="<?= !empty($mainform_data->window_enddate) && $mainform_data->window_enddate != '0000-00-00' ? date("m/d/Y", strtotime($mainform_data->window_enddate)) : ''; ?>" readonly placeholder="MM/DD/YYYY" />
                                    <span class="input-group-addon">
                                        <i class="la la-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group m-form__group col-md-3 pt-4 text-left mt-4">
                                <button type="Submit" class="btn btn-success mt-1">
                                    Submit
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
        <!-- Nilesh end -->

        <div class="col-md-12" style="<?= $display; ?>">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/imagequestion/assign">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body pb-0">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <label>Form Main Image Question</label>
                                <select class="form-control" name="fvf_form_main_image_question" id="fvf_form_main_image_question">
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
                            <div class="col-3 mt-4" style="padding-top: 4px;">
                                <button type="Submit" class="btn btn-success mt-1">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="col-12 pb-2">
                    <div class="form-group m-form__group col-md-12 row">
                        <!-- <div class="col-md-2">
                            <input type="checkbox" id="is_esg_form" data-target="<?= site_url(); ?>admin/formviaform/main/question/esg-form-flag?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_esg_form" value="1" class="checkbox" <?= $mainform_data->is_esg_form ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Is ESG Form</strong>
                        </div>
                        <div class="col-md-2">
                            <input type="checkbox" id="is_hide_submit_btn" data-target="<?= site_url(); ?>admin/formviaform/main/question/submit-btnhide-flag?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_hide_submit_btn" value="1" class="checkbox" <?= $mainform_data->is_hide_submit_btn ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Is Hide Submit Btn</strong>
                        </div>
                        <div class="col-md-2">
                            <input type="checkbox" id="is_defaultans_accept" data-target="<?= site_url(); ?>admin/formviaform/main/question/defaultans-accept-flag?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_defaultans_accept" value="1" class="checkbox" <?= $mainform_data->is_defaultans_accept ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Is Default Ans Accept</strong>
                        </div>
                        <div class="col-md-2">
                            <input type="checkbox" id="is_hide_disabled_subform" data-target="<?= site_url(); ?>admin/formviaform/main/question/subform-disabled-hide?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_hide_disabled_subform" value="1" class="checkbox" <?= $mainform_data->is_hide_disabled_subform ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Is Hide Disabled(Grey) Subform</strong>
                        </div> -->

                        <!-- @kiran@19-04-2023 External form add link -->
                        <div class="col-md-2">
                            <a href="<?= site_url(); ?>admin/formviaform/mainform/external-form/<?= $mainform_data->fvf_main_form_id; ?>"><strong>Add-External-Form</strong></a>
                        </div>
                        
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



        

        

        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="col-md-12 row">
                    <div class="col-md-4" style="border-right: 1px solid lightgrey;">
                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/mainform/ncusers/store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <div class="m-portlet__body pb-3">
                                <div class="col-12 row">
                                    <div class="col-md-12">
                                        <label>NC users</label> 
                                        <select class="form-control" name="fvf_nc_users[]" id="nc_users" multiple="">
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
                                    <div class="col-4 mt-2">
                                        <button type="Submit" class="btn btn-success mt-4">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4" style="border-right: 1px solid lightgrey;"> 
                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/mainform/ncapprovers/store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <div class="m-portlet__body pb-2">
                                <div class="col-12 row">
                                    <div class="col-md-12">
                                        <label>NC approvers</label> 
                                        <!-- @gunjan@28082024 - Added Self Nc Approve Checkox -->
                                        <span style="float: right;">Self NC Approve</span>
                                        <input type="checkbox" <?= $mainform_data->is_self_nc_approve == '1' ? 'checked' : ''; ?> name="selfNcApprove" class="checkbox" style="float: right;margin-right: 10px;">
                                        <!-- @end -->
                                        <select class="form-control" name="fvf_nc_approvers[]" id="nc_approvers" multiple="">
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
                                    <div class="col-4 mt-2">
                                        <button type="Submit" class="btn btn-success mt-4">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/mainform/ncform/store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <div class="m-portlet__body pb-2">
                                <div class="col-12 row">
                                    <div class="col-md-12">
                                        <label>NC Form</label>
                                        <select class="form-control" name="nc_form_id" id="nc_form_id">
                                            <option value="0">No form</option>
                                            <?php foreach ($forms as $form) : ?>
                                                <option value="<?= $form->fvf_main_form_id; ?>" <?= $mainform_data->nc_form_id == $form->fvf_main_form_id ? 'selected' : ''; ?>><?= $form->fvf_main_form_name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-4 mt-2">
                                        <button type="Submit" class="btn btn-success mt-4">Submit</button>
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

        <div class="col-md-12"><!-- @shraddha@04062024- remove is_secondary condition -->
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/global-tag-store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body" style="padding-left: 30px;padding-right: 30px;padding-top: 22px;padding-bottom: 36px;">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-4 mt-2">
                                <label>Checksheet Tag</label>
                                <select class="form-control" name="global_tag_id" id="global_tag_id_id">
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
                            <!-- //@kiran@15042025#universal_tag_id -->
                            <div class="form-group m-form__group col-md-4 pt-2">
                                <label>Universal Tag Id </label>
                                <input type="number" name="universal_tag_id" value="<?=$mainform_data->universal_tag_id;?>" class="form-control"/>
                            </div>
                            <!-- end -->
                            <div class="col-3 mt-4" style="padding-top: 8px;">
                                <button type="Submit" class="btn btn-success mt-1">Submit
                                </button>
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

        $("#is_signature").change(function(){
            var item=$(this);
            if(item.is(":checked")){
                window.location.href= item.data("target")+"&value=1";
            }else{
                window.location.href= item.data("target")+"&value=0";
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
    
    //@mitesh@06072026#sub_section - Old UI: show/hide Enable Sub Section when parent toggles change
    function toggleEnableSubSectionVisibilityOldUi() {
        var sectionWiseAudit = $('input[name="is_section_wise_audit"]').is(':checked');
        var sectionShow = $('input[name="is_section_show"]').is(':checked');

        if (sectionWiseAudit && sectionShow) {
            $('.is_enable_sub_section').css('display', 'block');
        } else {
            $('.is_enable_sub_section').css('display', 'none');
        }
    }

    function is_section_wise_audit1(data) {
        if (data.checked) {
            $('.is_section_show').css('display', 'block');
        } else {
            $('.is_section_show').css('display', 'none');
            //@kiran@28102025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode)
            $(".is_checksheet_offline").css("display", "none");
        }

        toggleEnableSubSectionVisibilityOldUi(); //@mitesh@06072026#sub_section
    }

    //@kiran@14102025#checksheetofflineapi
    function is_sectionshow_checked(data){
        if (data.checked) {
            $('.is_checksheet_offline').css('display', 'block');
        } else {
            $('.is_checksheet_offline').css('display', 'none');
        }

        toggleEnableSubSectionVisibilityOldUi(); //@mitesh@06072026#sub_section
    }
    //end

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