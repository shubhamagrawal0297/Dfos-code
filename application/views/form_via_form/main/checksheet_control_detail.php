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
        width: 50% !important;
        height: 6%;
        color: #5570F1;
        text-transform: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 400;
    }

    /* conditional overrides */
    .newbtn.btn-green {
        background-color: #5670F1 !important;
        color: white !important;
    }

    .newbtn.btn-yellow {
        background-color: #F2F3F8 !important;
        color: #000 !important;
    }
</style>

<div class="m-content">



    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption pt-3" style="display: flex; align-items: center; justify-content: space-between; width: 100%;">

                <!-- Back button on the left -->
                <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-white" style="background-color: #F2F3F8;">Back</a>

                <!-- Centered title -->
                <h3 class="m-portlet__head-text" style="margin: 0 auto; text-align: center;">
                    Manage Controls for <?= $mainform_data->fvf_main_form_name; ?>
                </h3>

                <!-- Empty div to balance flex space -->
                <div style="width: 80px;"></div>
            </div>
        </div>
    </div>




    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/masking/assign" enctype="multipart/form-data">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption pt-4" style="display: flex; align-items: center; justify-content: space-between; width: 100%;">

                    <!-- Back button on the left -->
                    <div class="m-radio-inline">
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
                    <div style="width: 80px;"></div>
                </div>
            </div>
            <div class="m-portlet__body p-4">

                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">

                <div class="col-12 row " style="<?= $display; ?>">

                    <div class="form-group m-form__group pt-4 col-md-12">
                        <input type="hidden" name="form_logo_name" value="<?= $mainform_data->form_logo; ?>" id="form_logo_name">
                        <strong>Form-Logo</strong>
                        <input type="file" class="form-control m-input" accept="image/*" name="form_logo" value="">
                        <?php if ($mainform_data->form_logo) : ?>
                            <a href="<?= site_url() . "uploads/form_via_form/form_logo/" . $mainform_data->form_logo; ?>" target="_blank">View Logo</a>
                            | <a href="javascript::void" onclick="$('#form_logo_name').val('');$(this).remove();">Remove-Logo</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-12 row">
                    <div class="form-group m-form__group col-md-12" id="is_checksheet_question" style="margin-top: 15px; display: none;">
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

                    <div class="form-group m-form__group col-md-12" id="checksheet_masking_name" style="display: none;">
                        <label>Form Main Masking Name</label>
                        <input class="form-control m-input" type="text" value="<?= $mainform_data->checksheet_masking_name; ?>" required name="checksheet_masking_name">
                    </div>
                </div>
                <!-- Add deep link option in form #vipin@21Apr2023 -->
                <div class="row p-4">
                    <!-- Row 1 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_section_shift_audit" <?= $mainform_data->is_section_shift_audit == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp;&nbsp;Is Section Shift Audit
                            </label>

                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_lastsubmitdate_show" <?= $mainform_data->is_lastsubmitdate_show == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp;&nbsp;Is Last Date Submit Show
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_sequence_wise_audit" <?= $mainform_data->is_sequence_wise_audit == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Enable Sequence Wise Audit
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_signature" <?= $mainform_data->is_signature == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Enable Signature
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <!-- Row 2 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" id="is_section_wise_audit" name="is_section_wise_audit" <?= $mainform_data->is_section_wise_audit == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Enable Section Wise Audit
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>


                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4 is_section_show"
                        style="display: <?= $mainform_data->is_section_wise_audit == '1' ? 'block' : 'none'; ?>;">
                        <span class="m-switch m-switch--outline m-switch--warning" title="This flag is used for a dynamic check when users click on the checksheet. 
                                When enabled, the user will be shown a list of sections. 
                                If disabled, the user will be redirected automatically to the first section of the checksheet. 
                                This option only works when 'Enable Section Wise Audit' is active.">
                            <label>
                                <input type="checkbox" name="is_section_show"
                                    <?= $mainform_data->is_section_show == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Section Show
                            </label>
                        </span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_hira_checksheet" <?= $mainform_data->is_hira_checksheet == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Hira Checksheet
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_ncclose_mandatory" <?= $mainform_data->is_ncclose_mandatory == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Enable Mandatory NC Close
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_esg_form" <?= $mainform_data->is_esg_form == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is ESG Form
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <!-- Row 3 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4 ">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_hide_submit_btn" <?= $mainform_data->is_hide_submit_btn == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Hide Submit Btn
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_defaultans_accept" <?= $mainform_data->is_defaultans_accept == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Default Ans Accept
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_hide_disabled_subform" <?= $mainform_data->is_hide_disabled_subform == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Hide Disabled(Grey Form)
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_allow_multiple_audit" <?= $mainform_data->is_allow_multiple_audit == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Allow Multiple Audit
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <!-- Row 4 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_watermark" <?= $mainform_data->is_watermark == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Watermark Show
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_validation_form" <?= $mainform_data->is_validation_form == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Validation Form
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_closure_form" <?= $mainform_data->is_closure_form == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Closure Form
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="edit_option_disable" <?= $mainform_data->edit_option_disable == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Edit Option Disable
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <!-- Row 5 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_api_validation" <?= $mainform_data->is_api_validation == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is API Validation
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_min_max_sku" <?= $mainform_data->is_min_max_sku == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Check SKU(Min/Max)
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" onclick="is_enable_deep_link1(this);" name="is_enable_deep_link" <?= $mainform_data->is_enable_deep_link == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Enable Deep Linking
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_audit_clone_feature" <?= $mainform_data->is_audit_clone_feature == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Audit Clone
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <!-- Row 6 -->
                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_soft_interlock" <?= $mainform_data->is_soft_interlock == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Is Soft Interlock
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_total_score" <?= $mainform_data->is_total_score == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Show Total Score
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_min_max_avg" <?= $mainform_data->is_min_max_avg == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Show(Min,Max,Avg)
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_section_shift_timecheck" <?= $mainform_data->is_section_shift_timecheck == '1' ? 'checked' : ''; ?>>
                                <span></span>&nbsp; &nbsp;Redirect Draft Audit IF Within Shift Timing
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>

                    <div class="form-group m-form__group col-md-3 switch-wrapper pt-4">
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <label>
                                <input type="checkbox" name="is_disable_sno" <?= $mainform_data->is_disable_sno == '1' ? 'checked' : ''; ?>>
                                <span></span> &nbsp; &nbsp;Disable S.No
                            </label>
                        </span>
                        <span class="switch-label"></span>
                    </div>
                </div>
            </div>
            <!-- End Add deep link option in form #vipin@21Apr2023 -->
            <div class="m-portlet__foot m-portlet__foot--fit">
                <div class="m-form__actions">
                    <div class="row">
                        <div class="col-12 p-5">
                            <button type="Submit" class="btn btn-success mt-1"><!-- <?= $mainform_data->is_display_resource ? "disabled" : ""; ?> -->
                                Submit
                            </button>
                            <button type="button" class="btn btn-secondary mt-1" onclick="window.location.reload();">Cancel</button>

                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>


    <!-- Mainquestion start -->

    <div>
        <!-- vipin@27mar2023  For Masking Form Name-->
        <div class="col-md-12" style="padding-top: 22px;">
            <div class="m-portlet m-portlet--tab">

            </div>
        </div>
        <!-- end vipin@27mar2023 -->

        <!-- @kiran@11072023 - process-categorization checksheet-level-->
        <?php
        if ($mainform_data->is_secondary == 0) :
        ?>
            <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
                <div class="m-portlet__head">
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

                        <div class="p-2 process-fdiv">
                            <table class="table table-bordered" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th style="text-align:center;"><strong>Form</strong></th>
                                        <!-- <th><strong>Color</strong></th> -->
                                        <th style="text-align:center;"><strong>Edit Disable Condition</strong></th>
                                        <!--@gunjan@08102024 FEATURE - Activity tab to be color based on Checksheet Control Condition - Admin -->
                                        <th style="text-align:center;"><strong>Activity Color Condition</strong></th>
                                        <!-- @end -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($secondary_forms as $form) : ?>
                                        <tr style="height: 100px !important;">
                                            <td style="text-align:center;"><?= $form->fvf_main_form_name; ?></td>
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
                                                    <button type="button" class="btn hidden mt-3 newbtn <?= $checkCnd ? 'btn-green' : 'btn-yellow'; ?>">
                                                        <?php if ($checkCnd) { ?>
                                                            <img src="<?= site_url(); ?>assets/image_used/plus_white.svg" style="width: 20px; height: 20px;" alt="Add Disable Condition">
                                                        <?php  } else { ?>
                                                            <img src="<?= site_url(); ?>assets/image_used/plus_blue.svg" style="width: 20px; height: 20px;" alt="Add Disable Condition">
                                                        <?php } ?>
                                                        Add Disable Condition
                                                    </button>
                                                </a>
                                            </td>

                                            <!--@gunjan@08102024 FEATURE - Activity tab to be color based on Checksheet Control Condition - Admin -->
                                            <td style="text-align:center;">
                                                <!-- <a href="<?= site_url(); ?>admin/formviaform/process-categorization/question-color/<?= $fvf_main_form_id; ?>?left_form_id=<?= $form->fvf_main_form_id; ?>&process_type=3" class="btn btn-primary" >󠀼󠀼󠀫󠀫󠀫󠀫+</a> -->
                                                <a href="<?= site_url(); ?>admin/formviaform/process-categorization/question-level/<?= $fvf_main_form_id; ?>?left_form_id=<?= $form->fvf_main_form_id; ?>&process_type=5">
                                                    <button type="button" class="btn hidden mt-3 newbtn <?= $checkCnd1 ? 'btn-green' : 'btn-yellow'; ?>">
                                                        <?php if ($checkCnd1) { ?>
                                                            <img src="<?= site_url(); ?>assets/image_used/plus_white.svg" style="width: 20px; height: 20px;" alt="Add Disable Condition">
                                                        <?php  } else { ?>
                                                            <img src="<?= site_url(); ?>assets/image_used/plus_blue.svg" style="width: 20px; height: 20px;" alt="Add Disable Condition">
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

        <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12" style="padding-top: 22px; <?= $display; ?>">
            <div class="m-portlet__head">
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
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="col-md-12">
                                <!-- #Maulik#18-03-2024 multiselect form main question -->
                                <select class="form-control" name="fvf_form_main_question[]" id="fvf_form_main_question" multiple="">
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

        <!-- Nilesh 18/04/2023 -->
        <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12" style="padding-top: 22px; <?= $display; ?>">
            <div class="m-portlet__head">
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
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <!-- <div class="col-md-12"> -->
                        <!-- <h3 class="m-head-title">Checksheet Winodw</h3> -->
                        <!-- </div> -->
                        <div class="col-12 row">

                            <div class="form-group m-form__group col-md-4 pt-3" id="">
                                <label>No Of Submission</label>
                                <input type="number" class="form-control m-input" name="no_of_submission" value="<?= $mainform_data->window_submission_count ?? 0; ?>">
                            </div>

                            <div class="form-group m-form__group col-md-4" id="">
                                <label>Start Date</label>
                                <div class='input-group date' id='startdate'>
                                    <input type='text' class="form-control m-input" name="startdate" id="startdate" value="<?= !empty($mainform_data->window_startdate) && $mainform_data->window_startdate != '0000-00-00' ? date("m/d/Y", strtotime($mainform_data->window_startdate)) : ''; ?>" readonly placeholder="MM/DD/YYYY" />
                                    <span class="input-group-addon">
                                        <i class="la la-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group m-form__group col-md-4" id="">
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

        <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12" style="padding-top: 22px; <?= $display; ?>">
            <div class="m-portlet__head">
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
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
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
                            <div class="col-12 mt-4 ml-3" style="padding-top: 4px;">

                                <a href="<?= site_url(); ?>admin/formviaform/mainform/external-form/<?= $mainform_data->fvf_main_form_id; ?>">
                                    <button type="button" class="btn btn-white mt-1" style="background-color: #F2F3F8; width:15%;">

                                        <img src="<?= site_url(); ?>assets/image_used/plus_black.svg" style="width: 25px; height: 15px;" alt="Add Disable Condition">
                                        Add-External-Form
                                    </button>
                                </a>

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
                <div class="col-12 pb-2">
                    <div class="form-group m-form__group col-md-12 row">


                    </div>
                </div>
            </div>

        </div>

        <!-- <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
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







        <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            NC
                        </h3>

                    </div>
                </div>
            </div>
            <div class="m-portlet__body row">
                <div class="col-md-4" style="border-right: 1px solid lightgrey;">
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/mainform/ncusers/store">
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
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

                            </div>
                            <div class="col-12 row pt-4">
                                <div class="col-md-12">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="Submit" class="btn btn-success mt-4">Submit</button>
                                        <button type="button" class="btn btn-secondary mt-4" onclick="window.location.reload();">Cancel</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-4" style="border-right: 1px solid lightgrey;">
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/mainform/ncapprovers/store">
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                        <div class="m-portlet__body pb-2">
                            <div class="col-12 row">
                                <div class="col-md-12">
                                    <label>NC approvers</label>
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


                            </div>
                            <div class="col-12 row pt-2">
                                <div class="col-md-12">

                                    <div class="m-checkbox-inline mt-1">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox"
                                                name="selfNcApprove"
                                                value="1"
                                                <?= $mainform_data->is_self_nc_approve == '1' ? 'checked' : ''; ?>>
                                            Self NC Approve
                                            <span></span>
                                        </label>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="Submit" class="btn btn-success mt-4">Submit</button>
                                        <button type="button" class="btn btn-secondary mt-4" onclick="window.location.reload();">Cancel</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-4">
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/mainform/ncform/store">
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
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

                            </div>
                            <div class="col-12 row pt-4">
                                <div class="col-md-12">

                                    &nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">

                                        <button type="Submit" class="btn btn-success mt-4">Submit</button>
                                        <button type="button" class="btn btn-secondary mt-4" onclick="window.location.reload();">Cancel</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        <!-- Add Moniter user upto level 3 #vipin@04Apr2023 -->

        <!-- End Add Moniter user upto level 3 -->

        <!--  create section -->
        <!-- <div class="row"> -->

        <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">

            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            Checksheet
                        </h3>

                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/global-tag-store">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body" style="padding-left: 30px;padding-right: 30px;padding-top: 22px;padding-bottom: 36px;">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-6 mt-2">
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
                            <div class="form-group m-form__group col-md-6 pt-2">
                                <label>Universal Tag Id </label>
                                <input type="number" name="universal_tag_id" value="<?= $mainform_data->universal_tag_id; ?>" class="form-control" />
                            </div>
                            <!-- end -->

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

    $(document).on("change", "#is_section_wise_audit", function() {

        if ($(this).is(":checked")) {
            $(".is_section_show").css("display", "block");
        } else {
            $(".is_section_show").css("display", "none");
        }
    });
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