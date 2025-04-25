<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$current_url = current_url(); // @maulik@23092024- ##backURL
// @maulik @30082024 ##userpersona
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];
$isSectionCreationAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_qscreate'
));
$isChangePreviewAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_change_preview'
));
// $isSetupInfraAvailable = $this->UserPersona->getAccessLevelData(array(
//     "group_id" => $group_id, 
//     "screen_slug" => 'workflow_control', 
//     "access_level_slug" => 'workflow_control_setup_infra'
// ));
$isSetupInfraNewAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_setup_infra_new'
));
$isExcelExportAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_excel_export'
));
$isPDFExportAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_pdf_export'
));
$isChecksheetGalaryAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_checksheet_galary'
));
$isChecksheetControlAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_checksheet_control'
));
$isUploadExcelAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_upload_excel'
));
$isSectionCloneAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_section_clone'
));
$isSectionSettingsAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_section_setting'
));
$isSectionDeleteAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_section_delete'
));

// @maulik @02092024 ##userpersona
$isViewControlsAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug"=>'workflow_list',
    "access_level_slug"=>'workflow_list_view_controls'
));
$isEditIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug"=>'workflow_list',
    "access_level_slug"=>'workflow_list_edit'
));

// end@maulik
$this->load->view("layout/header");
$is_show = 1;
if ($mainform_data->is_secondary == 1) {
    $is_show = 0;
}
// @maulik@18102024 - add condition for information form
$is_information_show = 1;
if ($mainform_data->is_informationform == 1) {
    $is_information_show = 0;
}
?>
<style type="text/css">
    .section_btns {
        text-align: left;
        font-size: 16px;
        /*        width: 90%;*/
        width: 87%;
    }

    .section-name-button {
        margin-top: 2.2rem;
    }

    select.m-select2 {
        opacity: 1;
    }

    .btn {
        margin-bottom: 10px;
    }

    /* The Modal (background) */
    .modal,
    .quesInfoModal,
    .modalPreview {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    /* Modal Content/Box */
    .modal-content,
    .modal-content-preview {
        background-color: #fefefe;
        margin: 7% auto;
        /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        /* Could be more or less, depending on screen size */
        margin-left: 15%;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    .hiddenTypes {
        display: none;
    }

    .m-portlet__foot.m-portlet__foot--fit {
        background-color: #fff;
    }

    span.select2.select2-container.select2-container--default:not(:first-of-type) {
        display: none;
    }

    .modalBodyContent input.form-control {
        width: 100%;
    }

    .checkbox_sizecls {
        width: 17px;
        height: 17px;
    }

    [type=checkbox] {
        width: 17px;
        height: 17px;
    }

    .modal-backdrop {
        z-index: -1;
    }

    .nav.nav-pills,
    .nav.nav-tabs {
        margin-bottom: 21px;
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 0.25rem;
    }

    .daysCount {
        margin-left: 15px;
        margin-right: 15px;
        font-size: 18px;
    }

    .type-setting {
        width: 100%;
        border: 0px;
        font-size: 20px;
        background-color: transparent;
        resize: none;
    }

    .text-transform {
        padding-left: 9px;
        padding-right: 9px;
        cursor: pointer;
    }

    /* #CloneSection - @maulik@15072024 - section clone */
    #loading_ajax {
        display: block;
    }

    /* end */

    /* .selected-text {
        background: gray;
    }

    .select-text-type {
        padding: 5px 8px 1px 12px;
    } */

    /* @mitesh@23042025#SaveSectionImageNew - section_image added in select */
    .fa-image{
        color:gray;
    }
</style>


<!-- // @maulik @30082024 ##userpersona -->
<?php if (!$isSectionCreationAvailable) : ?>
    <style type="text/css">
        .section-add-div {
            pointer-events: none !important;
            background: lightgrey;
        }

        /* //@Maulik@25062024 - disable section list page buttons, delete button and old ui button for Approved or Pending Approval 1,2 status */
        .disable-section-buttons {
            background-color: gray;
            border: 1px solid gray;
            pointer-events: none !important;
        }

        /* end@maulik@25062024 */
    </style>
<?php endif; ?>
<!-- end@maulik@30082024 -->

<div class="m-content">
    <div>
        
        <div class="col-md-12 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <!-- BACK Button (left) -->
            <a href="<?= site_url(); ?>admin/formviaform/gui/flow" class="btn btn-secondary mb-2 mb-md-0">BACK</a>

            <!-- Section Name (center) -->
            <h4 class="mx-auto mb-2 mb-md-0" style="color: darkblue;"><?= $mainform_data->fvf_main_form_name; ?></h4>

            <!-- Flowy and View Controls Buttons (right) -->
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
                <?php if ($isEditIconAvailable) : ?>
                    <?php if ($is_show == 0 || $is_information_show == 0) : ?>
                    <a href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?= $mainform_data->linked_main_form; ?>&screen=section_list" class="btn btn-primary mb-2 mb-md-0">Flowy</a>
                    <?php else : ?>
                    <a href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?= $fvf_main_form_id; ?>&screen=section_list" class="btn btn-primary mb-2 mb-md-0">Flowy</a>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($isViewControlsAvailable) : ?>
                    <a href="<?= site_url(); ?>admin/formviaform/gui/flow-new/view-controls/<?= $fvf_main_form_id ?>?screen=section_list" class="btn btn-primary ml-2 mb-md-0">View Controls</a>
                <?php endif; ?>
            </div>
        </div>

        <div>

            <!-- Mainquestion start -->
            <div class="row">
                <div class="col-md-5">
                    <!-- <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/question/assign">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <label>Form Main Question</label>
                                <select class="form-control" name="fvf_form_main_question" id="fvf_form_main_question">
                                    <option value="">No Question</option>
                                    <?php
                                    foreach ($formfield_list as $key => $value) {
                                    ?>
                                        <option value="<?= $value->fvf_main_field_id; ?>" <?= $value->fvf_main_field_id == $mainform_data->fvf_form_main_question ? "selected" : ""; ?>><?= $value->fvf_main_field_name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-3 mt-4">
                                <button type="Submit" class="btn btn-success mt-1">
                                    Submit
                                </button>
                            </div>
                        </div>
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <div>
                                    <input type="checkbox" id="is_display_resource" data-target="<?= site_url(); ?>admin/formviaform/main/question/displayresource?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_display_resource" value="1" class="checkbox" <?= $mainform_data->is_display_resource ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Display Resource</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div> -->
                </div>
                <div class="col-md-7">
                    <!-- <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/imagequestion/assign">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body pb-0">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <label>Form Main Image Question</label>
                                <select class="form-control" name="fvf_form_main_image_question" id="fvf_form_main_image_question">
                                    <option value=""></option>
                                    <?php
                                    foreach ($formfield_list as $key => $value) {
                                    ?>
                                        <option value="<?= $value->fvf_main_field_id; ?>" <?= $value->fvf_main_field_id == $mainform_data->fvf_form_main_image_question ? "selected" : ""; ?>><?= $value->fvf_main_field_name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-3 mt-4">
                                <button type="Submit" class="btn btn-success mt-1">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="col-12 pb-2">
                    <div class="form-group m-form__group col-md-12 row">
                        <div class="col-md-4">
                            <input type="checkbox" id="is_esg_form" data-target="<?= site_url(); ?>admin/formviaform/main/question/esg-form-flag?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_esg_form" value="1" class="checkbox" <?= $mainform_data->is_esg_form ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Is ESG Form</strong>
                        </div>
                        <div class="col-md-4">
                            <input type="checkbox" id="is_hide_submit_btn" data-target="<?= site_url(); ?>admin/formviaform/main/question/submit-btnhide-flag?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_hide_submit_btn" value="1" class="checkbox" <?= $mainform_data->is_hide_submit_btn ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Is Hide Submit Btn</strong>
                        </div>
                        <div class="col-md-4">
                            <input type="checkbox" id="is_defaultans_accept" data-target="<?= site_url(); ?>admin/formviaform/main/question/defaultans-accept-flag?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_defaultans_accept" value="1" class="checkbox" <?= $mainform_data->is_defaultans_accept ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Is Default Ans Accept</strong>
                        </div>
                        <div class="col-md-4 mt-3">
                            <input type="checkbox" id="is_hide_disabled_subform" data-target="<?= site_url(); ?>admin/formviaform/main/question/subform-disabled-hide?fvf_main_form_id=<?= $fvf_main_form_id; ?>" name="is_hide_disabled_subform" value="1" class="checkbox" <?= $mainform_data->is_hide_disabled_subform ? "checked" : ""; ?>>&nbsp;&nbsp;<strong>Is Hide Disabled(Grey) Subform</strong>
                        </div>
                    </div>
                </div>
            </div> -->
                </div>


                <!-- <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/global-mpcpe-flag-store">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body" style="padding:0">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9 mt-2">
                                <label>Is MP/CP </label>
                                <select class="form-control" name="is_mpcp_tag_id" id="is_mpcp_tag_id">
                                    <option value="0">Select MP/CP  </option>
                                    <option value="1" <?= $mainform_data->is_mpcp_tag_id == '1' ? "selected" : ""; ?>>CP</option>
                                    <option value="2" <?= $mainform_data->is_mpcp_tag_id == '2' ? "selected" : ""; ?>>MP</option>
                                </select>
                            </div>
                            <div class="col-3 mt-4" style="margin-top:2.3rem !important;">
                                <button type="Submit" class="btn btn-success mt-1">Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div> -->




                <!-- <div class="col-md-12">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="m-portlet m-portlet--tab">
                <form class="" method="post" action="<?= site_url(); ?>admin/formviaform/main/sections-question-information-store">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Question Specification 1</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->fvf_main_question_specification_first ? $mainform_data->fvf_main_question_specification_first : ""; ?>"  name="question_specification1">
                            </div>
                            <div class="col-md-6" style="padding-bottom: 18px;">
                                <label class="form-label">Question Specification 2</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->fvf_main_question_specification_second ? $mainform_data->fvf_main_question_specification_second : ""; ?>"  name="question_specification2">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Question Specification 3</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->fvf_main_question_specification_third ? $mainform_data->fvf_main_question_specification_third : ""; ?>"  name="question_specification3">
                            </div>
                            <div class="col-md-6" style="padding-bottom: 18px;">
                                <label class="form-label">Question Specification 4</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->fvf_main_question_specification_fourth ? $mainform_data->fvf_main_question_specification_fourth : ""; ?>"  name="question_specification4">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Question Specification 5</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->fvf_main_question_specification_fifth ? $mainform_data->fvf_main_question_specification_fifth : ""; ?>"  name="question_specification5">
                            </div>
                            <div class="col-2 mt-4">
                                <button type="Submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div> -->







                <!-- <div class="col-md-12">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="m-portlet m-portlet--tab">
                <form class="" method="post" action="<?= site_url(); ?>admin/formviaform/main/sections-nc-label-store">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Nc Label Type 1</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->fvf_main_nc_label_first ? $mainform_data->fvf_main_nc_label_first : ""; ?>"  name="fvf_main_nc_label_first">
                            </div>
                            <div class="col-md-6" style="padding-bottom: 18px;">
                                <label class="form-label">Nc Label Type 2</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->fvf_main_nc_label_second ? $mainform_data->fvf_main_nc_label_second : ""; ?>"  name="fvf_main_nc_label_second">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nc Label Type 3</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->fvf_main_nc_label_third ? $mainform_data->fvf_main_nc_label_third : ""; ?>"  name="fvf_main_nc_label_third">
                            </div>
                            <div class="col-md-6" style="padding-bottom: 18px;">
                                <label class="form-label">Nc Label Type 4</label>
                                <input class="form-control m-input" type="text" value="<?= $mainform_data->fvf_main_nc_label_fourth ? $mainform_data->fvf_main_nc_label_fourth : ""; ?>"  name="fvf_main_nc_label_fourth">
                            </div>

                            <div class="col-2 mt-4">
                                <button type="Submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div> -->
                <!-- <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="col-md-12 row">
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
                                    <div class="col-4 mt-2">
                                        <button type="Submit" class="btn btn-success mt-4">Submit</button>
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
                                    <div class="col-4 mt-2">
                                        <button type="Submit" class="btn btn-success mt-4">Submit</button>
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
                                    <div class="col-4 mt-2">
                                        <button type="Submit" class="btn btn-success mt-4">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> -->
            </div>
            <!-- end -->
            <!--  create section -->
            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="row" style="padding-top: 19px;">
                <!-- @Maulik@09042024-old code is committed -->
                <!-- <div class="col-md-6">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/field/store/new/sectionwise/excelupload" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body row" style="padding: 34px 10px 19px;">
                        <div class="form-group m-form__group col-md-6">
                            <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                        </div>
                        <div class="form-group m-form__group col-md-6 pt-0 pl-0 pr-0">
                            <button type="Submit" class="btn btn-success">
                                Upload
                            </button>
                            <a href="<?= site_url(); ?>sample_csv/form_via_form_question_upload.xlsx" class="btn btn-secondary" download>
                                Sample File
                            </a>

                            <a href="<?= site_url(); ?>admin/formviaform/main/field/excel-upload/<?= $fvf_main_form_id; ?>" class="btn btn-primary float-right mr-5">
                                Upload Excel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div> -->

                <!--  <div class="col-md-6">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/global-tag-store">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body" style="padding:0">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9 mt-2">
                                <label>Checksheet Tag</label>
                                <select class="form-control" name="global_tag_id" id="global_tag_id_id">
                                    <option value="">No Tag</option>
                                    <?php
                                    foreach ($global_tags as $key => $value) {
                                    ?>
                                        <option value="<?= $value->global_tag_id; ?>" <?= $value->global_tag_id == $mainform_data->global_tag_id ? "selected" : ""; ?>><?= $value->global_tag_name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-3 mt-4">
                                <button type="Submit" class="btn btn-success mt-1">Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div> -->

                <div class="col-md-12">
                    <!-- <?php $this->load->view("layout/flash_messages"); ?> -->
                    <div class="m-portlet m-portlet--tab section-add-div">
                        <form class="" method="post" action="<?= site_url(); ?>admin/formviaform/main/sections-store">
                            <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                            <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                            <div class="m-portlet__body">
                                <div class="row">
                                    <div class="col-md-10">
                                        <label class="form-label">Section Name<span id="alert">*</span></label>
                                        <input class="form-control m-input" type="text" value="" name="fvf_section_name" required="">
                                    </div>
                                    <div class="col-2 section-name-button">
                                        <button type="Submit" class="btn btn-success">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            <!--  end -->

            <!-- Sections -->
            <div class="row">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab">
                        <div class="m-portlet__body">
                            <div class="col-12 row mb-2">
                                <div>

                                    <!-- // @maulik @30082024 ##userpersona -->
                                    <!-- @kiran@240902024 - $is_show removed -->
                                    <?php if ($isChangePreviewAvailable) : ?>
                                        <!-- <a href="<?= site_url(); ?>admin/formviaform/main/field/orderchange/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons">Change Preview</a> -->
                                        <!-- @maulik@05092024 - ##Changepreviewnew design -  new design for change preview -->
                                        <a href="<?= site_url(); ?>admin/formviaform/main/field/orderchange/new/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons">Change Preview</a>
                                    <?php endif; ?>


                                    <?php if ($is_show && $isSetupInfraNewAvailable) { ?>
                                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/setup-infra/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons">Setup Infra</a>
                                    <?php } ?>

                                    <?php if ($is_show && $isSetupInfraNewAvailable) { ?>
                                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/setup-infra-new/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons">Setup Infra New</a>
                                    <?php } ?>

                                    <?php if ($isExcelExportAvailable) { ?>
                                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/export-excel/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons">Excel Export</a>
                                    <?php } ?>

                                    <?php if ($isPDFExportAvailable) { ?>
                                        <!-- @kiran pdf question sections -->
                                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/fields/pdf/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons">PDF Export</a>
                                    <?php } ?>

                                    <?php if ($is_show && $isChecksheetGalaryAvailable) { ?>
                                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/checksheet-gallery/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons">Checksheet Gallery</a>
                                    <?php } ?>

                                    <?php if ($isChecksheetControlAvailable) { ?>
                                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/checksheet-control/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons">Checksheet Control</a>
                                    <?php } ?>

                                    <?php if ($isUploadExcelAvailable) { ?>
                                        <!-- @pravesh @12062024 @upload excel -->
                                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/excel-upload/<?= $fvf_main_form_id; ?>?redirect=<?= urlencode($current_url); ?>" class="btn btn-primary disable-section-buttons">Upload Excel</a>
                                    <?php } ?>
                                    <!-- end@maulik -->
                                </div>
                            </div>

                            <label><strong class="mb-3">Sections</strong></label>
                            <?php foreach ($sections as $section) : ?>
                                <div class="col-12 row">
                                    <a href="<?= site_url(); ?>admin/formviaform/main/field/sections-questions/<?= $fvf_main_form_id; ?>/<?= $section->fvf_section_id; ?>" class="btn btn-block btn-secondary mb-2 section_btns" style="word-break: break-word; white-space: normal;"><?= $section->fvf_section_name; ?></a>

                                    <!-- &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/sections-questions/new/<?= $fvf_main_form_id; ?>/<?= $section->fvf_section_id; ?>" class="btn mb-2 btn-info hide-controls">Old UI</a> -->
                                    <!-- // @maulik @30082024 ##userpersona -->
                                    <?php if ($isSectionSettingsAvailable) : ?>
                                        <a class="ml-2  showSettingPopup" data-section-id="<?= $section->fvf_section_id; ?>" data-toggle="modal" data-target="#exampleModal<?= $section->fvf_section_id; ?>"> <i class="fa fa-cog  editIcon mt-2" style="color: #0f4b7e"></i> </a>
                                    <?php endif; ?>

                                    <?php if ($isSectionDeleteAvailable) : ?>
                                        <a href="<?= site_url(); ?>admin/formviaform/main/field/section-delete/<?= $section->fvf_section_id; ?>" onclick="return confirm('Are you sure want to delete?')" class="ml-2 "><i class="fa fa-trash-o editIcon mt-2"></i></a>&nbsp;&nbsp;
                                    <?php endif; ?>
                                    <!-- #SectionClone - @maulik@15072024 -->
                                    <!-- <a href="<?= site_url(); ?>admin/formviaform/main/section/clone-section/<?= $section->fvf_section_id; ?>/<?= $mainform_data->fvf_main_form_id; ?>" class="ml-2 " id="cloneButton"><i class="fa fa-regular fa-clone" style="scale: 1.2;margin-top:11px;"></i></a> -->

                                    <?php if ($isSectionCloneAvailable) : ?>
                                        <a href="<?= site_url(); ?>admin/formviaform/main/section/clone-section/<?= $section->fvf_section_id; ?>/<?= $mainform_data->fvf_main_form_id; ?>" class="ml-2  cloneButton">
                                            <i class="fa fa-regular fa-clone" style="scale: 1.2;margin-top:11px;"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php
                                    // start@mitesh@23042025#SaveSectionImageNew
                                    $showSectionImageUploadOption = true;
                                    if ($showSectionImageUploadOption) :
                                    $existingImage = $section->section_image ? site_url(IMAGES_UPLOAD_DISPLAY_PATH .'form_via_form/section_images/'. $this->module_id."/".$fvf_main_form_id."/".$section->fvf_section_id.'/'.$section->section_image) : false;                                        
                                    ?>
                                            <?php
                                            if($existingImage)
                                            {
                                                ?>
                                                <div style="position: relative; display: inline-block;margin-left:5px">
                                                    <!-- Delete Icon -->
                                                    <a href="javascript:void(0);" class="delete-section-image" title="Remove section image" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>"
                                                        style="position: absolute; top: -6px; right: -8px; background: #fff; border-radius: 50%; padding: 0px 4px; color: red; font-weight: bold; text-decoration: none; border: 1px solid #ccc;">
                                                        &times;
                                                    </a>

                                                    <!-- Image -->
                                                    <img title="Click here to preview" onclick="showDetails('<?= $existingImage; ?>')"  class="m-2 ml-3" style="cursor:pointer" width="20px" src="<?= $existingImage ?>" alt="">
                                                </div>
                                                <?php
                                            }
                                            else
                                            {
                                                ?>
                                                    <button type="button" class="uploadImageButton ml-2" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>" style="background: none; border: none;">
                                                    <i class="fa fa-image ml-2" style="scale: 1.3;margin-bottom:11px;cursor:pointer"></i>
                                                <?php
                                            }                                            
                                            ?> 
                                        </button>
                                        <input type="file" class="imageUploadInput" id="imageUploadInput_<?= $section->fvf_section_id ?>" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>" style="display:none;" accept="image/*">
                                    <?php endif; //end@mitesh@23042025#SaveSectionImageNew?>

                                    <!-- end@maulik -->
                                    <!-- <a href="javascript:void(0);" data-toggle="modal" data-target="#config_model<?= $mainform_data->fvf_main_form_id; ?>_<?= $section->fvf_section_id; ?>" class="ml-2" style="font-size: 19px;color: black;cursor: pointer;" title="Create Open Url" ><i class="fa fa-cog mt-2" style="font-size: 1.6rem;" aria-hidden="true"></i></a> -->
                                </div>

                                <!-- Modal -->
                                <div class="modal fade" id="config_model<?= $mainform_data->fvf_main_form_id; ?>_<?= $section->fvf_section_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Create Open Url</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <form method="post" action="<?= site_url('admin/form_via_form/FormViaFormGuiController/updateFormStyle'); ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                                    <input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id" value="<?= $mainform_data->fvf_main_form_id; ?>">
                                                    <input type="hidden" name="fvf_section_id_<?= $section->fvf_section_id; ?>" id="fvf_section_id_<?= $section->fvf_section_id; ?>" value="<?= $section->fvf_section_id; ?>">

                                                    <input type="hidden" name="userid" value="<?php echo $this->session->userdata("is_user_logged_in")['USER_ID']; ?>" id="userid">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group m-form__group ">
                                                                <label class="form-label " style="margin-right:15px;">Open Url : </label>
                                                                <div class="custom-control custom-checkbox pl-0">
                                                                    <input type="checkbox" name="is_open_url" class="custom-control-input " onclick='handleClick(this,<?= $section->fvf_section_id; ?>);' id="open_url" <?= ($section->open_url_status == '1' ? 'checked' : ''); ?> style="opacity: 1;z-index: 100;margin-top: 10px;">
                                                                </div>

                                                            </div>
                                                            <span id="qrcode_<?= $mainform_data->fvf_main_form_id; ?>_<?= $section->fvf_section_id; ?>"> <?php
                                                                                                                                                            if ($section->open_url_status == '1') { ?> (For scanning click on the generated QR code)
                                                                <?php } ?></span>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <?php $src = site_url() . '/uploads/qr_codes/openurlform/' . $section->fvf_main_form_id . '/' . $section->openurl_qr_code; ?>
                                                            <div class="form-group m-form__group ">
                                                                <div class="custom-control custom-checkbox pl-0">

                                                                    <a id="hrefdata_<?= $section->fvf_section_id; ?>" target="_blank" <?php
                                                                                                                                        if ($section->open_url_status == '1') { ?> style="display: block;" <?php } else { ?> style="display: none;" <?php } ?>>
                                                                        <span style="margin-left: 67px;"><img style="height: 68px;width: 68px;" <?php
                                                                                                                                                if ($section->open_url_status == '1') { ?> src="<?php echo $src; ?>" onclick="window.open(this.src, '_blank');" style="cursor: pointer !important;" <?php } else { ?> <?php } ?> id="datasrc_<?= $section->fvf_section_id; ?>"></span>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 modal-footer">
                                                            <input type="hidden" id="datasrcnew_<?= $section->fvf_section_id; ?>" value="<?php echo $section->nc_form_open_url; ?>">
                                                            <p id="datacopy_<?= $section->fvf_section_id; ?>" onclick="copyText('<?= $section->fvf_section_id; ?>')" style="cursor:pointer;color:#5867dd;">
                                                                <?php
                                                                if ($section->open_url_status == '1') { ?>
                                                                    Click here to copy open url
                                                                <?php } ?>
                                                            </p>
                                                            <!-- <a target="_blank" id="datasrcnew_<?= $section->fvf_section_id; ?>" style="cursor:pointer;">
                                                           Click to render open url
                                                         </a> -->
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <!-- <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Save changes</button>
                                        </div> -->
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </div>
                </div>
            </div>
            <!-- end -->

        </div>
        <!-- @maulik@11072024 - section setting popup -->
        <div class="modal fade " id="sectionSettingsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding-top: 43px;z-index:200;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="color: #002046;background-color: #c0cef4;border-radius: 0.3rem;border: 1px solid #ccc;padding: 6px;">
                        <h5 class="modal-title" id="exampleModalLabel">Section Setting</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="padding: 25px;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="section_setting_div"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end -->
        <!-- Clone Confirmation Modal -->
        <div class="modal fade" id="cloneConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="cloneModalLabel" aria-hidden="true" style="padding-top: 43px;z-index:200;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cloneModalLabel">Confirm Cloning</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="section_clone_div">
                            <h5>Are you sure you want to clone this section?</h5>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                        <button type="button" class="btn btn-primary" id="confirmClone">Yes, Clone It</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <?php 
    $this->load->view("layout/footer"); 
    $this->load->view("layout/image_preview"); //@mitesh@23042025#SaveSectionImageNew
    ?>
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
            $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_mask"]').attr('name', 'question_mask[' + newNumb + '][1]');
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
        $('#fvf_form_main_question').select2();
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
    </script>

    <script type="text/javascript">
        $(function() {
            $("#is_display_resource").change(function() {
                var item = $(this);
                if (item.is(":checked")) {
                    window.location.href = item.data("target") + "&value=1";
                } else {
                    window.location.href = item.data("target") + "&value=0";
                }
            });
            $("#is_esg_form").change(function() {
                var item = $(this);
                if (item.is(":checked")) {
                    window.location.href = item.data("target") + "&value=1";
                } else {
                    window.location.href = item.data("target") + "&value=0";
                }
            });
            $("#is_hide_submit_btn").change(function() {
                var item = $(this);
                if (item.is(":checked")) {
                    window.location.href = item.data("target") + "&value=1";
                } else {
                    window.location.href = item.data("target") + "&value=0";
                }
            });
            $("#is_defaultans_accept").change(function() {
                var item = $(this);
                if (item.is(":checked")) {
                    window.location.href = item.data("target") + "&value=1";
                } else {
                    window.location.href = item.data("target") + "&value=0";
                }
            });
            $("#is_hide_disabled_subform").change(function() {
                var item = $(this);
                if (item.is(":checked")) {
                    window.location.href = item.data("target") + "&value=1";
                } else {
                    window.location.href = item.data("target") + "&value=0";
                }
            });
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
    </script>
    <script type="text/javascript">
        function copyText(id) {

            var id = "#datasrcnew_" + id;

            var geturl = $(id).val();
            console.log(geturl);
            navigator.clipboard.writeText(geturl);
            toastr.success("Copied");
        }
    </script>

    <!-- @maulik@11072024 - section users dropdown select 2 issue -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('.showSettingPopup').click(function() {
                var section_id = $(this).data('section-id');
                var fvf_main_form_id = <?= $fvf_main_form_id; ?>;
                if (fvf_main_form_id) {
                    $.ajax({
                        type: 'get',
                        url: site_url + 'admin/form_via_form/FormViaFormMainQuestionController/viewSectionSettings',
                        data: {
                            fvf_main_form_id: fvf_main_form_id,
                            section_id: section_id
                        },
                        success: function(response) {
                            $(".section_setting_div").html(response);
                            $("#sectionSettingsModal").modal('toggle');
                        }
                    });
                }
            });
        });
    </script>
    <!-- end -->
    <!-- #CloneSection - @maulik@15072024 - section clone -->
    <script type="text/javascript">
        // $(document).ready(function() {
        //     $('#cloneButton').on('click', function(e) {
        //         e.preventDefault(); // Prevent the default action

        //         $('#loading_ajax').show();
        //         // $("#loading_ajax").css("display", "block");
        //         // $("#loading_ajax").html("<span style='position: fixed;margin-top: 26%;margin-left: 36%;width: 100%;height: 100%;top: 0;bottom: 0;color: white;'>Please wait for a few minutes. We are cloning your checksheet. <br/>Please do not perform any other activity until the cloning process is complete.</span>");
        //         window.location.href = $(this).attr('href');
        //     });
        // });

        $(document).ready(function() {
            var cloneUrl = '';

            // $('.cloneButton').on('click', function(e) {
            $(document).on('click', '.cloneButton', function(e) {
                e.preventDefault();
                cloneUrl = $(this).attr('href');
                $('#cloneConfirmationModal').modal('show'); // Show the confirmation modal
            });

            $('#confirmClone').on('click', function() {
                $('#cloneConfirmationModal').modal('hide'); // Hide the modal
                $('#loading_ajax').show(); // Show the loading indicator
                window.location.href = cloneUrl; // Proceed with the cloning
            });

            // Trigger file input click when button is clicked -- @mitesh@23042025#SaveSectionImageNew
            $('.uploadImageButton').on('click', function () {
                var sectionId = $(this).data('section-id');
                $('#imageUploadInput_' + sectionId).click();
            });

            // Handle file input change and do AJAX upload -- @mitesh@23042025#SaveSectionImageNew
            $('.imageUploadInput').on('change', function () {
                var sectionId = $(this).data('section-id');
                var formId = $(this).data('form-id');
                var file = this.files[0];

                if (file) {
                    var formData = new FormData();
                    formData.append('section_image', file);
                    formData.append('section_id', sectionId);
                    formData.append('form_id', formId);

                    $.ajax({
                        url: "<?= site_url(); ?>admin/formviaform/main/section/upload-section-image",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            try {
                                var data = JSON.parse(response);
                                if (data.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success',
                                        text: data.message,
                                        allowOutsideClick: false,
                                        allowEscapeKey: false
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.reload();
                                        }
                                    });

                                    // Optionally update UI or image preview here
                                } else {
                                    swal.fire(data.message)
                                }
                            } catch (e) {
                                swal.fire('Invalid response from server.');
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(error);
                            swal.fire('An error occurred while uploading the image.');
                        }
                    });
                }
            });

            // @mitesh@23042025#SaveSectionImageNew
            $('.delete-section-image').on('click', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to remove this section image!",
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#aaa',
                    confirmButtonText: 'Yes, remove it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        
                        var sectionId = $(this).data('section-id');
                        var formId = $(this).data('form-id');

                        var formData = new FormData();
                        formData.append('section_id', sectionId);
                        formData.append('form_id', formId);

                        $.ajax({
                            url: "<?= site_url(); ?>admin/formviaform/main/section/delete-section-image",
                            type: "POST",
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function (response) {
                                try {
                                    var data = JSON.parse(response);
                                    if (data.success) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: data.message,
                                            allowOutsideClick: false,
                                            allowEscapeKey: false
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.reload();
                                            }
                                        });

                                    } else {
                                        swal.fire(data.message)
                                    }
                                } catch (e) {
                                    swal.fire('Invalid response from server.');
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error(error);
                                swal.fire('An error occurred while uploading the image.');
                            }
                        });
                    }
                });
            });
        });


        $(window).on('load', function() {
            $('#loading_ajax').hide();
        });
    </script>
    <!-- end -->