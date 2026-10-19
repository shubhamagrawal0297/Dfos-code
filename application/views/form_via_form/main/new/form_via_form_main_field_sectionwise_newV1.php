<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
// @maulik @30082024 ##userpersona
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];
$isQuestionCreationAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'workflow_control',
    "access_level_slug" => 'workflow_control_qscreate'
));
//end @maulik
$this->load->view("layout/header");
?>

<style>
    /* Optional: Add some styling to improve appearance */
    /*body {
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }*/

    .round-switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 20px;
        margin-bottom: 14px;
    }

    .round-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .round-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        border-radius: 15px;
        /* Make it round */
        transition: .4s;
    }

    .round-slider:before {
        position: absolute;
        content: "";
        height: 15px;
        width: 15px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        border-radius: 50%;
        /* Make it round */
        transition: .4s;
    }

    input:checked+.round-slider {
        background-color: #17d346;
    }

    input:checked+.round-slider:before {
        transform: translateX(20px);
    }

    .fm_select_all_user {
        margin-left: 20px;
    }

    /* start@mitesh@01052025#input_date_number_text */
    .control-btn{
        width: 35px; 
        height: 35px; 
        border-radius: 50%; 
        background-color: #E9ECF8 !important;
    }

    .control-input{
        max-width: 80px; 
        margin-right: 8px; 
        margin-left: 8px;
    }
    /* end@mitesh@01052025#input_date_number_text */

</style>

<style type="text/css">
    .info_msg_radio {
        font-size: 12px;
        font-weight: normal;
        color: red;
    }

    .question_name {
        border: none;
        padding: 0px;
        margin: 0px;
        overflow: auto;
        width: 300px !important;
        resize: none;
    }

    input.form-control {
        /* width: 60%; */
    }

    .form-check-label {
        padding-left: 0.25rem;
    }

    .form-group.m-form__group.row {
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 40px;
    }

    .radio>input {
        position: absolute;
        z-index: -1;
        opacity: 0;
    }

    .dropdown-img {
        width: 24px;
        height: 24px;
        /*background-color: #ccc;*/
        /*        padding: 3px;*/
        border-radius: 0px;
        margin-right: 5px;
        cursor: pointer;
    }

    .innerElements {
        border-radius: 0.3rem;
        /*        margin-left: 5%;*/
        background-color: #fff;
        padding: 13px 0px;
        margin-bottom: 20px;
        box-shadow: 0px 1px 18px -2px #ccc;
    }

    .btn.btn-secondary {
        margin-left: 2%;
        /*border-radius: 20px;
        border-color: #2484C5 !important;
        border-width: 3px;*/
    }

    .addSection {
        margin-left: 0 !important;
    }

    .removeSection {
        float: right;
        margin-top: -25px;
    }

    /* The Modal (background) */
    .modal,
    .quesInfoModal,
    .modalPreview {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 100;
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
        /* width: 80%; */
        /* Could be more or less, depending on screen size */
        margin-left: 0% !important;
    }
    .modal-open .modal { background-color: rgba(0, 0, 0, 0.4) !important; }

    /* The Close Button */
    /*.close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }*/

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
        border: 1px solid #E1E2E9;
        padding: 16px 20px;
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

    .selected-text {
        background: gray;
    }

    .select-text-type {
        padding: 5px 8px 1px 12px;
    }

    .inline-checkbox {
        display: inline-block;
        margin-right: 2rem;
        position: relative;
        margin-bottom: 15px;
        top: 7px;
    }

    .checkbox-round {
        width: 1.6em;
        height: 1.6em;
        background-color: white;
        border-radius: 50%;
        vertical-align: middle;
        border: 1px solid #ddd;
        appearance: none;
        -webkit-appearance: none;
        outline: none;
        cursor: pointer;
        margin-right: 1rem;
    }

    .checkbox-round:checked {
        background-color: #2585ff;
        border-color: #2585ff;
    }

    .checkbox-round:checked::before {
        content: '\2713';
        /* Unicode checkmark */
        color: white;
        position: absolute;
        top: 33px;
        left: 13px;
        transform: translate(-55%, -47%);
        font-size: 1.3rem;
    }

    span.btn.questionInfo, span.btn.btn-primary.cloneQuestion {
        background-color: #E9ECF8;
        border: none;
        color: #5570F1;
        width: 124px;
    }
    span.btn.removeQuestion {
        background-color: #FDE4E4;
        border: none;
        color: #E00000;
        width: 124px;
    }
    a.btn.add_dropdown_question, a.btn.addExternalValue {
        background-color: #E9ECF8;
        color: #5570F1;
        border: none;
    }
    a.btn.addExternalValue {
        background-color: #E9ECF8;
        color: #5570F1;
        border: none;
    }
    .innerElements{ box-shadow: none;} 
    .tab-content { display: block !important; }
    .nav-pills .nav-link { background-color: #F8FAFC;}
    .nav { flex-wrap: nowrap; }
    .border { padding: 15px 10px;}
    .round-switch { margin-bottom: 0px;}
    .m-switch input:empty ~ span { margin-top: 5px;}
    .nav.nav-pills .nav-item { margin-left: 15px; height: 42px; line-height: 28px; }
    img.removeCloneRow {     cursor: pointer; background-color: #F8FAFC; padding: 10px; border-radius: 5px; }
    #checkboxOptionTable th:nth-child(3), #checkboxOptionTable td:nth-child(3) { text-align: center; }
    #dropdownOptionTable th:nth-child(3), #dropdownOptionTable td:nth-child(3), #dropdownOptionTable th:nth-child(4), #dropdownOptionTable td:nth-child(4), #dropdownOptionTable th:nth-child(5), #dropdownOptionTable td:nth-child(5), #dropdownOptionTable th:nth-child(6), #dropdownOptionTable td:nth-child(6), #dropdownOptionTable th:nth-child(7), #dropdownOptionTable td:nth-child(7) { text-align: center; }
    #radioOptionTable th:nth-child(4), #radioOptionTable td:nth-child(4), #radioOptionTable th:nth-child(5), #radioOptionTable td:nth-child(5), #radioOptionTable th:nth-child(6), #radioOptionTable td:nth-child(6), #radioOptionTable th:nth-child(7), #radioOptionTable td:nth-child(7), #radioOptionTable th:nth-child(8), #radioOptionTable td:nth-child(8) { text-align: center; } 
    .btn-minus-new, .btn-plus-new { background-color: #F8FAFC !important; width: 40px; height: 40px; border-radius: 50%; padding: 5px; line-height: 30px; }
    .modalBodyContent .select2-search__field { width: auto !important;}
</style>

<!-- //@kiran@23062024#workflowApproveCheck - Disable question edit for Approved or Pending Approval 1,2 status -->
<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
// if ($user_role != 2) :
// if(!in_array($user_role, [2, 7])) :
if (!$isQuestionCreationAvailable):
?>
    <style type="text/css">
        .creationSection>.innerElements {
            pointer-events: none !important;
            background: lightgrey;
        }

        .m-form__actions,
        .addQuestion,
        .change-previewbtn,
        .setting-button {
            background: lightgrey !important;
            pointer-events: none !important;
        }
    </style>
<?php endif; ?>
<!-- end@maulik@25062024 -->

<div class="m-portlet m-portlet--mobile bg-white rounded-12 mb-0 position-fixed" style="z-index: 1; border: 1px solid #F1F3F9;">
    <div class="m-portlet__head rounded-5 bg-white p-4">
        <div class="m-portlet__head-caption">
            <div class="m-portlet__head-title" style="width: 100%;">
                <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-white back-btn float-left mr-3" style="width: 75px;"> Back </a>
                
                <a class="btn btn-secondary float-right ml-3 addQuestion" data-attr="edit"><img src="<?= site_url(); ?>assets/image_used/Addicongray.svg"> Add Questions</a>
                <a href="<?= site_url(); ?>admin/formviaform/main/field/questions/<?= $fvf_section_id ?>/<?= $fvf_main_form_id; ?>?redirect=<?= urlencode(current_url()); ?>" class="btn btn-secondary ml-3 change-previewbtn float-right"> <img src="<?= site_url(); ?>assets/image_used/arrow-3.svg"> Change Preview</a>
                <a href="<?= site_url(); ?>admin/formviaform/main/field/customized-ui/<?= $fvf_section_id ?>/<?= $fvf_main_form_id; ?>?redirect=<?= urlencode(current_url()); ?>" class="btn btn-secondary ml-3 change-previewbtn float-right"> <img src="<?= site_url(); ?>assets/image_used/arrow-3.svg"> Customized View</a>

                <h5 style="text-align: center;color: #45464E;margin-bottom: 0px; word-break: break-all; width: 65%; margin-left: 80px;"><?= $mainform_data->fvf_main_form_name; ?> > <?= $section_data->section_name ?></h5>
            </div>
        </div>
    </div>
</div>

<div class="m-content" style="margin-top: 60px;">
    <!-- Question start -->
    <div class="row mt-0">
        <div class="col-md-12">
            <div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" id="questionForm" action="<?= site_url(); ?>admin/formviaform/main/field/store/sectionwise/new" enctype="multipart/form-data" novalidate>
                    <div class="modal fade" id="textboxSettingModel" tabindex="-1" role="dialog" aria-hidden="true" style="z-index:101;top:50px;">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content" style="width: 80%;">
                                <div class="modal-header" style="padding:10px;">
                                    <h5 class="modal-title">
                                        Type Settings
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
                                        <span aria-hidden="true">
                                            &times;
                                        </span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="textbox_model_view">
                                    </div>
                                    <div class="modal-footer" style="padding:10px;">
                                        <div class="row col-md-12" style="margin-right: 27px;">
                                            <div class="col-md-7">
                                                Case <span style="color:#ffb327; font-size: 11px;">##By Default Selection</span>
                                            </div>
                                            <div class="col-md-5">
                                                <fieldset style="display: flex;border: 1px solid gainsboro; width: 140px;">
                                                    <div id="as-typed" data-value="1" class="select-text-type as-type text-transform btn btn-sm" title="As Typed">-</div>
                                                    <div id="uppercase" data-value="2" class="select-text-type uppercase text-transform btn btn-sm" title="Upper Case">AG</div>
                                                    <div id="lowercase" data-value="3" class="select-text-type lowercase text-transform btn btn-sm" title="Lower Case">ag</div>
                                                    <div id="titlecase" data-value="4" class="select-text-type titlecase text-transform btn btn-sm" title="Title Case">Ag</div>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="multiImageModel" tabindex="-1" role="dialog" aria-hidden="true" style="z-index:101;top:50px;">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content pl-0 pr-0 pt-0" style="width: 100%;">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        Number of files required
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">
                                            &times;
                                        </span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="multi_image_model_view">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade " id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding-top: 43px;">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header" style="color: #002046;background-color: #c0cef4;border-radius: 0.3rem;border: 1px solid #ccc;padding: 6px;">
                                    <h5 class="modal-title" id="exampleModalLabel">Section Setting</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="padding: 25px;">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row modalBodyContent">
                                        <div class="col-md-12 mb-3">
                                            <span>Section Name</span>&nbsp;
                                            <input class="form-control m-input sectionName" type="text" value="<?= $section_data->section_name ?>" id="example-email-input" name="section_name" required="" placeholder="Section Name">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <span>Repeat Label</span>&nbsp;
                                            <input class="form-control m-input" style="width:100%" type="text" value="<?= $section_data->is_repeat_label ?>" name="is_repeat_label" required="" placeholder="Repeat Question Label">
                                        </div>
                                        <div class="col-md-4 mb-3" style="display: inline-flex;">
                                            <input type="checkbox" name="is_hide_section" class="form-control IsHideClass" <?= ($section_data->is_hide_section) ? "checked" : ''; ?> style="width: 20px;height: 20px;">&nbsp;&nbsp; <span>Is Hide</span>
                                        </div>
                                        <div class="col-md-4" style="display: inline-flex;">
                                            <input type="checkbox" name="is_repeat_section" class="form-control IsRepeatClass" <?= ($section_data->is_repeat_section) ? "checked" : ''; ?> style="width: 20px;height: 20px;">&nbsp;&nbsp;<span>Is Repeat</span>
                                        </div>


                                    </div>
                                    <!-- section user #vipin@27Apr2023 -->
                                    <div class="row" style="padding-top: 10px">
                                        <div class="col-md-12">
                                            <span>Section Users</span>&nbsp;
                                            <select class="form-control m-select2" style="width: 100%" id="section_users" name="section_users[]" multiple="" style="width: 100%;">
                                                <!-- <option value="">---Select User---</option> -->
                                                <option value="select_all">Select all</option> <!-- @gunjan@06082024 - Add Select all option for users -->
                                                <?php foreach ($assigned_user as $key => $resvalue) {
                                                    if (in_array($resvalue->user_id, explode(',', $section_data->fvf_section_users))) {
                                                        $selected = "selected";
                                                    } else {
                                                        $selected = "";
                                                    }
                                                ?>

                                                    <option value="<?= $resvalue->user_id; ?>" <?= $selected; ?>><?= $resvalue->name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- End section user #vipin@27Apr2023 -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <input type="hidden" name="section_id" value="<?= $section_data->fvf_section_id; ?>">
                    
                    <!-- New Design -->
                    <div class="m-portlet__body contentSection p-0">
                        <div class="creationSection">
                        <?php
                        $noQuestion = 0;
                        $isQuestionListEmpty = false;
                        if (empty($question_data)) {
                            $isQuestionListEmpty = true;
                            $question_data[0] = new stdClass();

                            $question_data[0]->fvf_main_field_id = 1;
                            $question_data[0]->question_id = 1;
                            $question_data[0]->section_id = $section_data->fvf_section_id;
                            $noQuestion = 1;
                        }
                        foreach ($question_data as $qkey => $qvalue) {
                            $aPIDataTabStyle = in_array($qvalue->answer_type, ['DrillDown']) ? 'block' : 'none';
                            $answer_options = $this->FormViaFormMainModel->getMainFieldOptionsNew($qvalue->fvf_main_field_id);

                            /* Linked Checksheets */
                            $forms = array();
                            $questions = array();
                            $qr_questions = array();
                            if ($qvalue->linked_checksheet_id) {
                                $forms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $qvalue->linked_checksheet_id), "fvf_main_form_id,fvf_main_form_name");
                            }
                            if ($qvalue->linked_question_id) {
                                $linked_questions = explode(',', $qvalue->linked_question_id);
                                $questions = $this->Sitefunction->fetchDataWhereIn("form_via_form_main_fields", array("field" => "fvf_main_field_id", "value" => $linked_questions), "fvf_main_field_id,fvf_main_field_name");
                            }
                            //vipin@10Apr2023
                            if ($qvalue->qr_linked_question_id) {
                                $qr_linked_questions = $qvalue->qr_linked_question_id;
                                $qr_questions = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $qr_linked_questions), "fvf_main_field_id,fvf_main_field_name");
                            }
                            //end
                            /* end */

                            /* SpecialBarCode Checksheets */
                            $special_barcode_forms = array();
                            $special_barcode_questions = array();
                            $special_barcode_parameters = array();
                            if ($qvalue->special_barcode_checksheet_id) {
                                $special_barcode_forms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $qvalue->special_barcode_checksheet_id), "fvf_main_form_id,fvf_main_form_name");
                            }
                            if ($qvalue->special_barcode_question_id) {
                                $special_barcode_questions = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $qvalue->special_barcode_question_id), "fvf_main_field_id,fvf_main_field_name");
                            }
                            if ($qvalue->special_barcode_parameters) {
                                $special_barcode_parameters_ex = explode(',', $qvalue->special_barcode_parameters);
                                $special_barcode_parameters = $this->Sitefunction->fetchDataWhereIn("form_via_form_main_fields", array("field" => "fvf_main_field_id", "value" => $special_barcode_parameters_ex), "fvf_main_field_id,fvf_main_field_name");
                            }
                            /* end */
                            ?>
                            <!--@gunjan@06082024-Add input type to get question id-->
                            <input type="hidden" name="questionID" id="questionID" value="<?= $qvalue->question_id ?>">
                            <!--@end-->

                            <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12 innerElements p-0" id="innerElements_<?= $qvalue->question_id ?>">
                                <div class="m-portlet__head">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title" style="width: 100%;">
                                            <h3 class="m-portlet__head-text" style="width: 50%;">
                                                ID: <span id='displayID<?= $qvalue->fvf_main_field_id; ?>'><?= $qvalue->fvf_main_field_id; ?></span>
                                            </h3>
                                            <a class="btn btn-secondary float-right mt-3" id='popData<?= $qvalue->question_id ?>' onclick="showDataPopUp(<?= $qvalue->question_id ?>)">
                                                <i class="fa fa-ellipsis-v" style="color: #ccc; font-size: 22px;"></i>
                                            </a>
                                            <span style="padding: 10px;" class="btn btn-danger removeQuestion float-right ml-3 mt-3" data-rel="<?= $qvalue->question_id ?>"><img src="<?= site_url(); ?>assets/image_used/trash.svg" class="mr-2"> Delete</span>
                                            <?php if (!$noQuestion) { ?>
                                                <span style="padding: 10px;" class="btn btn-primary cloneQuestion float-right ml-3 mt-3" data-rel="<?= $qvalue->question_id ?>"><img src="<?= site_url(); ?>assets/image_used/document-copy.svg" class="mr-2"> Clone</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="m-portlet__body">
                                    <div class="m-portlet__body">
                                        <div class="hiddenTypes1">
                                            <div class="modal">
                                                <!-- Modal content -->
                                                <div class="modal-dialog" role="document" style="max-width: 1000px;">
                                                    <div class="modal-content pl-0 pr-0 pt-0">
                                                        <input type="hidden" name="element_id" class="element_id" value="innerElements_<?= $qvalue->question_id ?>" />
                                                        <div class="modalBodyContent">
                                                            <?php if ($qvalue->answer_type == 'Radio') : ?>
                                                                <div id="RadioOption_<?= $qvalue->fvf_main_field_id ?>" class="Radio">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Radio Option</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div id="RadioCheckboxes" class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <div class="m-checkbox-inline">
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" value="1" name="radio_viewtype[<?= $qvalue->question_id ?>]" <?= ($qvalue->radio_viewtype == 1) ? "checked" : ''; ?> /> View as button
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                    <table class="table table-bordered resourceTbl mb-0" id="radioOptionTable" style="width: 100% !important;">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th>Radio Name</th>
                                                                                                <th>Radio Value</th>
                                                                                                <th>Image</th>
                                                                                                <th>Is NotOk</th>
                                                                                                <th>Is Remark Req</th>
                                                                                                <th>Enable Color Code</th>
                                                                                                <th>Select Color</th>
                                                                                                <th>Action</th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                            <?php
                                                                                            if (count($answer_options) > 0 && $qvalue->answer_type == 'Radio') {
                                                                                                foreach ($answer_options as $okey => $ovalue) {
                                                                                            ?>
                                                                                                    <tr>
                                                                                                        <td>
                                                                                                            <div class="form-group">
                                                                                                                <input type="text" name="answer_option[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->fvf_main_field_option_name; ?>" class="form-control m-input" placeholder="Enter Radio Name">
                                                                                                            </div>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <div class="form-group">
                                                                                                                <input type="text" name="ans_option_value[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->fvf_main_field_option_value; ?>" class="form-control m-input" placeholder="Enter Radio Value">
                                                                                                            </div>
                                                                                                        </td>
                                                                                                        <td style="width: 250px">
                                                                                                            <input class="form-control m-input" type="file" accept="image/*" name="ans_option_image[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" id="ans_option_image[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" onchange="loadFile('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>')" value="" />
                                                                                                            <?php
                                                                                                            if (isset($ovalue) && $ovalue->fvf_main_field_option_image) {
                                                                                                                $fvf_main_field_option_image_name = $ovalue->fvf_main_field_option_image;
                                                                                                                $fvf_main_field_option_image = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/option_image/' . $ovalue->fvf_main_field_option_image;
                                                                                                            ?>
                                                                                                                <i style="float: right;cursor: pointer; padding-top:10px; display:block;" class="fa fa-close ml-3" name="removeimg('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>')" id="removeimg[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" onclick="removeimg('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>','<?= $fvf_main_field_option_image_name ?>')" data-rel="radioOptionTable"></i>
                                                                                                                <img style="padding-top:8px;" id="imagepreview[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" name="imagepreview[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" src="<?= $fvf_main_field_option_image; ?>" value="" class="imagepreview" alt="" width="150" height="150">
                                                                                                                <!-- <img style="border: 1px solid black;" src="<?= $fvf_main_field_option_image; ?>" width="150" height="150"> -->
                                                                                                            <?php } else { ?>

                                                                                                                <i style="float: right;cursor: pointer; padding-top:10px; display:none;" class="fa fa-close ml-3" name="removeimg('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>')" id="removeimg[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" onclick="removeimg('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>','<?= $fvf_main_field_option_image_name ?>')" data-rel="radioOptionTable"></i>
                                                                                                                <img style="padding-top:8px;" id="imagepreview[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" name="imagepreview[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="" class="imagepreview" alt="" />

                                                                                                            <?php } ?>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <div class="form-group">
                                                                                                                <div class="m-checkbox-inline">
                                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                                        <input type="checkbox" value="1" name="is_notok_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="IsNotOkFlag" <?= ($ovalue->is_notok_flag) ? "checked" : ''; ?> />
                                                                                                                        <span></span>
                                                                                                                    </label>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <div class="form-group">
                                                                                                                <div class="m-checkbox-inline">
                                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                                        <input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="dataFlag" <?= ($ovalue->is_option_remark_required) ? "checked" : ''; ?> />
                                                                                                                        <span></span>
                                                                                                                    </label>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <div class="form-group">
                                                                                                                <div class="m-checkbox-inline">
                                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                                        <input type="checkbox" value="1" name="enable_color_code_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="enableColorCodeFlag" <?= ($ovalue->enable_color_code_flag) ? "checked" : ''; ?> />
                                                                                                                        <span></span>
                                                                                                                    </label>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <div class="form-group mb-0 mt-3">
                                                                                                                <input type="color" id="favcolor" name="is_color_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->is_color_flag ?>">
                                                                                                            </div>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="radioOptionTable" data-id="<?= $ovalue->fvf_main_field_option_id; ?>" />
                                                                                                        </td>
                                                                                                    </tr>
                                                                                            <?php
                                                                                                }
                                                                                            } else { // @maulik@23092024 - ## defaultRow add if no options selected and submit                                                                    
                                                                                                ?>
                                                                                                <tr>
                                                                                                    <td>
                                                                                                        <div class="form-group">
                                                                                                            <input type="text" name="answer_option[<?= $qvalue->fvf_main_field_id ?>][]" value="" class="form-control m-input" placeholder="Enter Radio Name">
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div class="form-group">
                                                                                                            <input type="text" name="ans_option_value[<?= $qvalue->fvf_main_field_id ?>][]" value="" class="form-control m-input" placeholder="Enter Radio Value">
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td style="width: 250px">
                                                                                                        <input class="form-control m-input" type="file" accept="image/*" name="ans_option_image[<?= $qvalue->fvf_main_field_id ?>]" id="ans_option_image[<?= $qvalue->fvf_main_field_id ?>][]" onchange="loadFile('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>')">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div class="form-group">
                                                                                                            <div class="m-checkbox-inline">
                                                                                                                <label class="m-checkbox m-checkbox--brand">
                                                                                                                    <input type="checkbox" value="1" name="is_notok_flag[<?= $qvalue->fvf_main_field_id ?>][]" class="IsNotOkFlag" />
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div class="form-group">
                                                                                                            <div class="m-checkbox-inline">
                                                                                                                <label class="m-checkbox m-checkbox--brand">
                                                                                                                    <input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][]" class="dataFlag" />
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div class="form-group">
                                                                                                            <div class="m-checkbox-inline">
                                                                                                                <label class="m-checkbox m-checkbox--brand">
                                                                                                                    <input type="checkbox" value="1" name="enable_color_code_flag[<?= $qvalue->fvf_main_field_id ?>][]" class="enableColorCodeFlag" />
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div class="form-group mb-0 mt-3">
                                                                                                            <input type="color" id="favcolor" name="is_color_flag[<?= $qvalue->fvf_main_field_id ?>][]" value="#FFFFF">
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="radioOptionTable" data-id="<?= $ovalue->fvf_main_field_option_id; ?>" />
                                                                                                    </td>
                                                                                                </tr>
                                                                                            <?php } ?> <!-- @maulik@23092024 - ## defaultRow add if no options selected and submit -->
                                                                                        </tbody>
                                                                                    </table>
                                                                                    <div class="row mt-3">
                                                                                        <div class="col-12">
                                                                                            <button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="radioOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'Dropdown') : ?>
                                                                <div id="DropdownOption_<?= $qvalue->question_id ?>" class="Dropdown">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Dropdown</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div id="DropdownDiv" class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <table class="table table-bordered resourceTbl mb-0" id="dropdownOptionTable" style="width: 100% !important;">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th>Dropdown Name</th>
                                                                                                <th>Dropdown value</th>
                                                                                                <th>Is Remark Req</th>
                                                                                                <th>Is NotOk</th>
                                                                                                <th>Enable Color Code</th>
                                                                                                <th>Select Color</th>
                                                                                                <th>Action</th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                            <?php
                                                                                            if (count($answer_options) > 0 && $qvalue->answer_type == 'Dropdown') {
                                                                                                foreach ($answer_options as $okey => $ovalue) {
                                                                                            ?>
                                                                                                <tr>
                                                                                                    <td>
                                                                                                        <input placeholder="Enter dropdown name" type="text" name="answer_option[<?= $qvalue->question_id; ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->ans_option_name; ?>" class="form-control m-input" style="width: 96%;float: left;">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input placeholder="Enter dropdown value" type="text" name="ans_option_value[<?= $qvalue->question_id; ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->fvf_main_field_option_value; ?>" class="form-control m-input" style="width: 96%;float: left;">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div class="form-group">
                                                                                                            <div class="m-checkbox-inline">
                                                                                                                <label class="m-checkbox m-checkbox--brand">
                                                                                                                    <input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" <?= ($ovalue->is_option_remark_required) ? "checked" : ''; ?> class="form-control" />
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <!-- @Maulik @16Apr2024 Add Is NotOk, Enable color code and color selector -->
                                                                                                        <div class="form-group">
                                                                                                            <div class="m-checkbox-inline">
                                                                                                                <label class="m-checkbox m-checkbox--brand">
                                                                                                                    <input type="checkbox" value="1" name="is_notok_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" <?= ($ovalue->is_notok_flag) ? "checked" : ''; ?> class="IsNotOkFlag" />
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div class="form-group">
                                                                                                            <div class="m-checkbox-inline">
                                                                                                                <label class="m-checkbox m-checkbox--brand">
                                                                                                                    <input type="checkbox" value="1" name="enable_color_code_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" <?= ($ovalue->enable_color_code_flag) ? "checked" : ''; ?> class="enableColorCodeFlag" />
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input type="color" id="favcolor" name="is_color_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->is_color_flag ?>"><br><br>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="dropdownOptionTable" data-id="<?= $ovalue->ans_option_id; ?>" />
                                                                                                    </td>
                                                                                                </tr>
                                                                                            <?php
                                                                                                }
                                                                                            } else { // @maulik@24092024 - ## defaultRow add if no options selected and submit                                                                    
                                                                                                ?>
                                                                                                <tr>
                                                                                                    <td>
                                                                                                        <input placeholder="Enter dropdown name" type="text" name="answer_option[<?= $qvalue->question_id; ?>][]" value="" class="form-control m-input" style="width: 96%;float: left;">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input placeholder="Enter dropdown value" type="text" name="ans_option_value[<?= $qvalue->question_id; ?>][]" value="" class="form-control m-input" style="width: 96%;float: left;">
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div class="form-group">
                                                                                                            <div class="m-checkbox-inline">
                                                                                                                <label class="m-checkbox m-checkbox--brand">
                                                                                                                    <input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][]" class="form-control" />
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <!-- @Maulik @16Apr2024 Add Is NotOk, Enable color code and color selector -->
                                                                                                        <div class="form-group">
                                                                                                            <div class="m-checkbox-inline">
                                                                                                                <label class="m-checkbox m-checkbox--brand">
                                                                                                                    <input type="checkbox" value="1" name="is_notok_flag[<?= $qvalue->fvf_main_field_id ?>][]" class="IsNotOkFlag" />
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div class="form-group">
                                                                                                            <div class="m-checkbox-inline">
                                                                                                                <label class="m-checkbox m-checkbox--brand">
                                                                                                                    <input type="checkbox" value="1" name="enable_color_code_flag[<?= $qvalue->fvf_main_field_id ?>][]" class="enableColorCodeFlag" />
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <input type="color" id="favcolor" name="is_color_flag[<?= $qvalue->fvf_main_field_id ?>][]" value="#FFFFF"><br><br>
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="dropdownOptionTable" data-id="" />
                                                                                                    </td>
                                                                                                </tr>
                                                                                            <?php } ?><!-- @maulik@23092024 - ## defaultRow add if no options selected and submit -->
                                                                                        </tbody>
                                                                                    </table>
                                                                                    <div class="row mt-3">
                                                                                        <div class="col-12">
                                                                                            <button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="dropdownOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'Checkbox') : ?>
                                                                <div id="CheckboxOption_<?= $qvalue->question_id ?>" class="Checkbox">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Checkbox</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div id="CheckboxDiv" class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <table class="table table-bordered resourceTbl mb-0" id="checkboxOptionTable" style="width: 100% !important;">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th>Checkbox value</th>
                                                                                                <th></th>
                                                                                                <th>Action</th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                            <?php
                                                                                            if (count($answer_options) > 0 && $qvalue->answer_type == 'Checkbox') {
                                                                                                foreach ($answer_options as $okey => $ovalue) {
                                                                                            ?>
                                                                                            <tr>
                                                                                                <td>
                                                                                                    <input placeholder="Enter answer" type="text" name="answer_option[<?= $qvalue->question_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->ans_option_name; ?>" class="form-control m-input" style="width: 96%;float: left;">
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div class="form-group">
                                                                                                        <div class="m-checkbox-inline">
                                                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                                                <input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" <?= ($ovalue->is_option_remark_required) ? "checked" : ''; ?> class="dataFlag" />Is Remark Req
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </td>
                                                                                                <td>
                                                                                                    <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="checkboxOptionTable" data-id="<?= $ovalue->ans_option_id; ?>" />
                                                                                                </td>
                                                                                            </tr>
                                                                                            <?php
                                                                                                }
                                                                                            } else { // @maulik@23092024 - ## defaultRow add if no options selected and submit
                                                                                                ?>
                                                                                            <tr>
                                                                                                <td>
                                                                                                    <input placeholder="Enter answer" type="text" name="answer_option[<?= $qvalue->question_id ?>][]" value="" class="form-control m-input" style="width: 96%;float: left;">
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div class="form-group">
                                                                                                        <div class="m-checkbox-inline">
                                                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                                                <input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][]" class="dataFlag" />Is Remark Req
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </td>
                                                                                                <td>
                                                                                                    <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="checkboxOptionTable" data-id="<?= $ovalue->ans_option_id; ?>" />
                                                                                                </td>
                                                                                            </tr>
                                                                                            <?php } ?><!-- @maulik@23092024 - ## defaultRow add if no options selected and submit -->
                                                                                        </tbody>
                                                                                    </table>
                                                                                    <div class="row mt-3">
                                                                                        <div class="col-12">
                                                                                            <button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="checkboxOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'Date') : ?>
                                                                <div id="DateOption_<?= $qvalue->question_id ?>" class="Date">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Date Option</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="from-group">
                                                                                                <span><strong>Note: </strong>Add value 1 to consider current day</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!-- @mitesh@01052025#input_date_number_text -->
                                                                                    <div class="row mt-4 mb-3">
                                                                                        <div class="col-md-6">
                                                                                            <div class="from-group d-flex">
                                                                                                <label class="form-label mt-3 mr-3">Past Days</label>
                                                                                                <button type="button" data-question="<?= $qvalue->question_id ?>" class="mt-1 btn btn-secondary btn-pastDays-minus d-flex justify-content-center align-items-center control-btn" style="width: 40px; height: 40px;">
                                                                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                                                                </button>
                                                                                                <input class="hidden_past_days form-control m-input text-center pastDays_<?= $qvalue->question_id ?> daysCount number-only-input control-input past-day-input" type="text" placeholder="Enter Past Days" name="past_days[<?= $qvalue->fvf_main_field_id ?>]" id="pastDaysCount_<?= $qvalue->question_id ?>" data-question="<?= $qvalue->question_id ?>"  value="<?= $qvalue->past_days ?>" />
                                                                                                <button type="button" data-question="<?= $qvalue->question_id ?>" class="mt-1 ml-0 btn btn-secondary btn-pastDays-plus control-btn d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                                                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                                                                </button>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="from-group d-flex">
                                                                                                <label class="form-label mt-3 mr-3">Future Days</label>
                                                                                                <button type="button" data-question="<?= $qvalue->question_id ?>" class="mt-1 btn btn-secondary btn-futureDays-minus me-2 d-flex justify-content-center align-items-center control-btn" style="width: 40px; height: 40px;">
                                                                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                                                                </button>
                                                                                                <input type="text" class="hidden_future_days form-control m-input text-center futureDays_<?= $qvalue->question_id ?> daysCount number-only-input control-input" id="hidden_future_days_value" name="future_days[<?= $qvalue->fvf_main_field_id ?>]"  value="<?= $qvalue->future_days ?>" />
                                                                                                <butotn type="button" data-question="<?= $qvalue->question_id ?>" class="mt-1 ml-0 btn btn-secondary btn-futureDays-plus d-flex justify-content-center align-items-center control-btn" style="width: 40px; height: 40px;">
                                                                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                                                                </button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!-- End -->
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'Scoring') : ?>
                                                                <!-- #M0207@maulik@02072024 - score answer change textbox field type text to number -->
                                                                <div id="ScoringOption_<?= $qvalue->question_id ?>" class="Scoring">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Scoring Option</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div id="ScoringDiv" class="row">
                                                                                        <div class="col-md-4">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Min Score<span id="alert">*</span></label>
                                                                                                <input class="form-control m-input" type="number" placeholder="Enter Min Score" name="scoring_min_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->scoring_min_range; ?>">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-4">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Max Score<span id="alert">*</span></label>
                                                                                                <input class="form-control m-input" type="number" placeholder="Enter Max Score" name="scoring_max_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->scoring_max_range; ?>">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-4">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Step Range<span id="alert">*</span></label>
                                                                                                <input class="form-control m-input" type="number" placeholder="Enter Step Range" name="scoring_step_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->scoring_step_range; ?>">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'Number') : ?>
                                                                <div id="NumberOption_<?= $qvalue->question_id ?>" class="Number">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Number Option</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div id="NumberDiv" class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-3">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Min Number</label>
                                                                                                <input class="form-control m-input number_min_range" type="number" placeholder="Enter Min Number" name="number_min_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->number_min_range; ?>" step="0.0001">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-3">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Max Number</label>
                                                                                                <input class="form-control m-input number_max_range" type="number" placeholder="Enter Max Number" name="number_max_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->number_max_range; ?>" step="0.0001">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group mt-5">
                                                                                                <div class="m-checkbox-inline">
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" value="1" name="is_remark_outrange[<?= $qvalue->question_id ?>]" <?= ($qvalue->is_remark_outrange == 1) ? "checked" : ''; ?> /> Is Remark Mandatory of Outrange
                                                                                                        <span></span>
                                                                                                    </label>

                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" value="1" name="is_outrange_nc_enabled[<?= $qvalue->question_id ?>]" <?= ($qvalue->is_outrange_nc_enabled == 1) ? "checked" : ''; ?> /> Is Outrange NC enabled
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
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <!-- @kiran@11042025 - 381899 - In pcro min and max weight of the selected SKU should be always visible while filling the audit. (Bluetooth answer type) - Admin & Api -->
                                                            <?php if ($qvalue->answer_type == 'Bluetooth') : ?>
                                                                <div id="BluetoothOption_<?= $qvalue->question_id ?>" class="Bluetooth">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Bluetooth Option</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Bluetooth Min Value</label>
                                                                                                <input class="form-control m-input bluetooth_min_range" type="number" placeholder="Enter Min Value" name="bluetooth_min_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->number_min_range; ?>" step="0.0001">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Bluetooth Max Value</label>
                                                                                                <input class="form-control m-input bluetooth_max_range" type="number" placeholder="Enter Max Value" name="bluetooth_max_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->number_max_range; ?>" step="0.0001">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                            <!-- End@kiran@11042025 -->

                                                            <!--@udit 17022024  attachment add

                                                            @Maulik 30-04-2024 Add multiple image upload limit -->
                                                            <?php if ($qvalue->answer_type == 'MultipleImage' || $qvalue->answer_type == 'Attachment') : ?>
                                                                <div id="MultipleImageOption_<?= $qvalue->question_id ?>" class="MultipleImage Attachment">
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row" id="MultiImageDiv">
                                                                                    <?php if ($qvalue->answer_type == 'MultipleImage') {  ?>
                                                                                        
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group mb-1">
                                                                                                <label class="form-label">Number of files required</label>
                                                                                            </div>
                                                                                            <div class="form-group d-flex">
                                                                                                <input type="hidden" class="modal_type" name="model_type[<?= $qvalue->fvf_main_field_id ?>]" value="MultipleImage">
                                                                                                <input class="form-control m-input multi_imageupload_limit_hidden" name="multi_imageupload_limit_hidden[<?= $qvalue->fvf_main_field_id ?>]" type="hidden" value="<?= $qvalue->multi_imageupload_limit; ?>" readonly>
                                                                                                <input class="form-control m-input multi_imageupload_limit col-md-3" name="multi_imageupload_limit[<?= $qvalue->fvf_main_field_id ?>]" type="text" value="<?= $qvalue->multi_imageupload_limit; ?>" placeholder="Enter number of files" readonly>

                                                                                                <a class="btn btn-secondary btn-minus-<?= $qvalue->question_id ?>" data-question="<?= $qvalue->fvf_main_field_id ?>">
                                                                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                                                                </a>
                                                                                                <a class="btn btn-secondary btn-plus-<?= $qvalue->question_id ?>" data-question="<?= $qvalue->fvf_main_field_id ?>">
                                                                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                                                                </a>
                                                                                            </div>
                                                                                            
                                                                                        </div>
                                                                                        <div class="col-md-12 mt-3">
                                                                                            <div class="form-group">
                                                                                                <div class="m-checkbox-inline">
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="hidden" class="is_multiimage_mandatory_required_hidden-<?= $qvalue->fvf_main_field_id ?>" name="is_multiimage_mandatory_required_hidden[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->is_multiimage_mandatory_required ? "1" : '0'; ?>">
                                                                                                        <input type="checkbox" name="is_multiimage_mandatory_required[<?= $qvalue->fvf_main_field_id ?>]" data-key="<?= $qvalue->fvf_main_field_id ?>" value="<?= $qvalue->is_multiimage_mandatory_required; ?>" class="form-control dataFlag checkbox-round is_multiimage_mandatory_required" <?= ($qvalue->is_multiimage_mandatory_required) ? "checked" : ''; ?> /> Is Mandatory Required
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    <?php } else { ?>

                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group mb-1">
                                                                                                <label class="form-label">Number of files required</label>
                                                                                            </div>
                                                                                            <div class="form-group d-flex">
                                                                                                <input type="hidden" class="modal_type" name="model_type[<?= $qvalue->fvf_main_field_id ?>]" value="Attachment">
                                                                                                <input class="form-control m-input multi_imageupload_limit_hidden" name="multi_imageupload_limit_hidden[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->attachment_upload_limit; ?>" type="hidden" readonly>
                                                                                                <input class="form-control m-input col-md-3" name="multi_imageupload_limit[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->attachment_upload_limit; ?>" type="text" placeholder="Enter number of files" readonly>

                                                                                                <a class="btn btn-secondary btn-minus-<?= $qvalue->question_id ?>" data-question="<?= $qvalue->fvf_main_field_id ?>">
                                                                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                                                                </a>
                                                                                                <a class="btn btn-secondary btn-plus-<?= $qvalue->question_id ?>" data-question="<?= $qvalue->fvf_main_field_id ?>">
                                                                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                                                                </a>
                                                                                            </div>
                                                                                            
                                                                                        </div>
                                                                                        <div class="col-md-12 mt-3">
                                                                                            <div class="form-group">
                                                                                                <div class="m-checkbox-inline">
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="hidden" class="is_multiimage_mandatory_required_hidden-<?= $qvalue->fvf_main_field_id ?>" name="is_multiimage_mandatory_required_hidden[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->is_attachment_mandatory_required ? "1" : '0'; ?>">
                                                                                                        <input type="checkbox" name="is_multiimage_mandatory_required[<?= $qvalue->fvf_main_field_id ?>]" data-key="<?= $qvalue->fvf_main_field_id ?>" value="<?= $qvalue->is_multiimage_mandatory_required; ?>" class="form-control dataFlag checkbox-round is_multiimage_mandatory_required" <?= ($qvalue->is_attachment_mandatory_required) ? "checked" : ''; ?> /> Is Mandatory Required
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    <?php } ?>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                            <!-- End -->

                                                            <?php if ($qvalue->answer_type == 'Resource') : ?>
                                                                <div id="resourceOption_<?= $qvalue->question_id ?>" class="Resource">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Resource</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Resources</label>
                                                                                                <select placeholder="Select Resource" class="form-control m-select2" id="question_resources" name="question_resources[<?= $qvalue->question_id ?>][]" multiple="" style="width: 100%;">
                                                                                                    <?php foreach ($resource_list as $key => $resvalue) {
                                                                                                        if (in_array($resvalue->location_id, explode(',', $qvalue->question_resources))) {
                                                                                                            $selected = "selected";
                                                                                                        } else {
                                                                                                            $selected = "";
                                                                                                        } ?>

                                                                                                        <option value="<?= $resvalue->location_id; ?>" <?= $selected; ?>><?= $resvalue->location_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>

                                                                                                <div class="m-checkbox-inline ml-0 mt-3">
                                                                                                    <label class="m-checkbox m-checkbox--brand fm_select_all_user">
                                                                                                        <input type="checkbox" data-id="<?php echo $qvalue->question_id; ?>" class="checked_resource" />Select All Resources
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
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'Material') : ?>
                                                                <div id="materialOption_<?= $qvalue->question_id ?>" class="Material">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Material</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-5">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Material </label>
                                                                                                <select placeholder="Select Material" class="form-control m-select2" id="question_material" name="question_material[<?= $qvalue->question_id ?>][]" multiple="" style="width: 100%;">
                                                                                                    <!-- <option value="">---Select Material---</option> -->
                                                                                                    <?php foreach ($material_list as $mkey => $mvalue) {
                                                                                                        if (in_array($mvalue->materialsubsku_id, explode(',', $qvalue->question_material))) {
                                                                                                            $selected = "selected";
                                                                                                        } else {
                                                                                                            $selected = "";
                                                                                                        }
                                                                                                    ?>
                                                                                                        <option value="<?= $mvalue->materialsubsku_id; ?>" <?= $selected; ?>><?= $mvalue->material_sub_sku; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>

                                                                                                <div class="m-checkbox-inline ml-0 mt-3">
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" class="checked_material" data-id="<?= $qvalue->question_id ?>" /> Select All Material
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-7">
                                                                                            <div class="form-group mt-5">
                                                                                                <div class="m-checkbox-inline">
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" name="is_value[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_value == 1) ? "checked" : ''; ?> /> Is value
                                                                                                        <span></span>
                                                                                                    </label>

                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" name="is_fetchqty_btn[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_fetchqty_btn == 1) ? "checked" : ''; ?> /> Is Fetch Qty Btn
                                                                                                        <span></span>
                                                                                                    </label>

                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" name="is_value_approval[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_value_approval == 1) ? "checked" : ''; ?> /> Is value approval
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="m-radio-inline mt-4">
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="is_value_operation[<?= $qvalue->question_id ?>]" value="2" <?= ($qvalue->is_value_operation == 2) ? "checked" : ''; ?> /> Plus
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="is_value_operation[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_value_operation == 1) ? "checked" : ''; ?> /> Minus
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
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'sku') : ?>
                                                                <div id="skuOption_<?= $qvalue->question_id ?>" class="sku">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">SKU</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">SKU </label>
                                                                                                <select placeholder="Select SKU" class="form-control m-select2" id="question_sku" name="question_sku[<?= $qvalue->question_id ?>][]" multiple="" style="width: 100%;">
                                                                                                    <!-- <option value="">---Select SKU---</option> -->
                                                                                                    <?php foreach ($sku_list as $mkey => $mvalue) {
                                                                                                        if (in_array($mvalue->materialtype_id, explode(',', $qvalue->question_sku))) {
                                                                                                            $selected = "selected";
                                                                                                        } else {
                                                                                                            $selected = "";
                                                                                                        }
                                                                                                    ?>
                                                                                                        <option value="<?= $mvalue->materialtype_id; ?>" <?= $selected; ?>><?= $mvalue->material_type; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>

                                                                                                <div class="m-checkbox-inline ml-0 mt-3">
                                                                                                    <label class="m-checkbox m-checkbox--brand fm_select_all_user">
                                                                                                        <input type="checkbox" class="checked_sku" data-id="<?php echo $qvalue->question_id; ?>" /> Select All SKU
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
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if ($qvalue->answer_type == 'QrBarCode') : ?>
                                                                <div id="qrCodeOption_<?= $qvalue->question_id ?>" class="QrBarCode qrCodeOptionClass">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">QR Barcode</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <div class="m-checkbox-inline">
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" name="is_qrcode_answer[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_qrcode_answer == 1) ? "checked" : ''; ?> /> Is Qrcode Answer
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" name="is_qrcode_showalert[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_qrcode_showalert == 1) ? "checked" : ''; ?> /> Is Qrcode Alert
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!-- #vipin@10Apr2023 -->
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Checksheet</label>
                                                                                                <select placeholder="Select Module" class="form-control m-select2 qr_linked_checksheets" id="qr_linked_checksheet_id" name="qr_linked_checksheet_id[<?= $qvalue->question_id ?>]" style="width: 100%;" onchange="return linkedChecksheetChanged(this)">
                                                                                                    <option value="">---Select Module---</option>
                                                                                                    <?php foreach ($qr_checklist as $ukey => $mvalue) {
                                                                                                        if ($qvalue->qr_linked_checksheet_id == $mvalue->fvf_main_form_id) {
                                                                                                            $selected = "selected";
                                                                                                        } else {
                                                                                                            $selected = "";
                                                                                                        }
                                                                                                    ?>
                                                                                                        <option value="<?= $mvalue->fvf_main_form_id; ?>" <?= $selected; ?>><?= $mvalue->fvf_main_form_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Questions</label>
                                                                                                <select class="form-control m-select2 qr_linked_questions" name="qr_linked_question_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                                                    <option value="">---Select Question---</option>
                                                                                                    <?php foreach ($qr_questions as $ukey => $mvalue) { ?>
                                                                                                        <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!-- End -->
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- End -->
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php // #vipin@24Jan2024
                                                            if ($qvalue->answer_type == 'QrCode') :
                                                                $is_view_info_button = $this->db->get_where('form_via_form_main_field_configurations', array('question_id' => $qvalue->question_id, 'configuration_type' => 'is_view_info_button'))->row_array()['parameter_value'];
                                                            ?>
                                                                <div id="qrCode_<?= $qvalue->question_id ?>" class="QrCode qrCodeClass">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">QR Type</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                    <div class="m-radio-inline mt-4">
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="qrcode_type[<?= $qvalue->question_id ?>]" value="" <?= ($qvalue->qrcode_type == '') ? "checked" : ''; ?> /> None
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="qrcode_type[<?= $qvalue->question_id ?>]" value="resource" <?= ($qvalue->qrcode_type == 'resource') ? "checked" : ''; ?> /> Resource/Machine
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="qrcode_type[<?= $qvalue->question_id ?>]" value="model" <?= ($qvalue->qrcode_type == 'model') ? "checked" : ''; ?> /> Model
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="qrcode_type[<?= $qvalue->question_id ?>]" value="material" <?= ($qvalue->qrcode_type == 'material') ? "checked" : ''; ?> /> Material
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <div class="m-checkbox-inline">
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" name="is_view_info_button[<?= $qvalue->question_id ?>]" value="1" <?= ($is_view_info_button == 1) ? "checked" : ''; ?> /> Enable View-info button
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
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- End -->
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'User') : ?>
                                                                <div id="userOption_<?= $qvalue->question_id ?>" class="User">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">User</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">User</label>
                                                                                                <select placeholder="Select User" class="form-control m-select2" id="question_user" name="question_user[<?= $qvalue->question_id ?>][]" multiple="" style="width: 100%;">
                                                                                                    <?php foreach ($company_user_list as $ukey => $uvalue) {
                                                                                                        if (in_array($uvalue->user_id, explode(',', $qvalue->question_user))) {
                                                                                                            $uselected = "selected";
                                                                                                        } else {
                                                                                                            $uselected = "";
                                                                                                        }
                                                                                                    ?>
                                                                                                        <option value="<?= $uvalue->user_id; ?>" <?= $uselected; ?>><?= $uvalue->name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>

                                                                                                <div class="m-checkbox-inline">
                                                                                                    <label class="m-checkbox m-checkbox--brand ml-0 mt-3 fm_select_all_user">
                                                                                                        <input type="checkbox" class="checked_user" data-id="<?php echo $qvalue->question_id; ?>" /> Select All User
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
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'Api') : ?>
                                                                <div id="apiOption_<?= $qvalue->question_id ?>" class="Api">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Api Option</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Api URL<span id="alert">*</span></label>
                                                                                                <input class="form-control m-input" type="text" placeholder="Enter API URL" name="api_url[<?= $qvalue->question_id ?>]" value="<?php echo htmlspecialchars($qvalue->api_url, ENT_QUOTES, 'UTF-8'); ?>" required="">
                                                                                                <button type="button" class="btn btn-success mt-2 mb-3" onclick="return fetchApiData(this)">Fetch Data</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <div class="m-radio-inline mt-2">
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="1" <?= $qvalue->api_view_type == 1 ? 'checked' : ''; ?> /> Dropdown
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="2" <?= $qvalue->api_view_type == 2 ? 'checked' : ''; ?> /> Qrcode
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="3" <?= $qvalue->api_view_type == 3 ? 'checked' : ''; ?> /> Barcode
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="4" <?= $qvalue->api_view_type == 4 ? 'checked' : ''; ?> /> Textbox
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Parameter<span id="alert">*</span></label>
                                                                                                <select class="form-control m-select2" name="api_param_name[<?= $qvalue->question_id ?>]" id="api_param_name" style="width: 100%;">
                                                                                                    <option value="<?= $qvalue->api_param_name; ?>" selected><?= $qvalue->api_param_name; ?></option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Parameters</label>
                                                                                                <select class="form-control m-select2" name="api_parameters[<?= $qvalue->question_id ?>][]" id="api_parameters" style="width: 100%;" multiple="">
                                                                                                    <?php
                                                                                                    if ($qvalue->api_parameters) :
                                                                                                        $ex_api_parameters = explode(',', $qvalue->api_parameters);
                                                                                                        foreach ($ex_api_parameters as $keyapi => $section_data_apiparam) :
                                                                                                    ?>
                                                                                                            <option value="<?= $section_data_apiparam; ?>" selected><?= $section_data_apiparam; ?></option>
                                                                                                    <?php endforeach;
                                                                                                    endif; ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <!-- //@mitesh@23072025#DrillDownExcludeRepeatSelection -->
                                                                                        <div class="col-md-6 d-flex">
                                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                <label title="In case of repeat section, exclude all those values which selected in another section(s)">
                                                                                                    <input type="checkbox" name="drilldown_exclude_same_option_api[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->drilldown_exclude_same_option == 1) ? "checked" : ''; ?>>
                                                                                                    <span></span>
                                                                                                </label>
                                                                                            </span>
                                                                                            <span class="switch-label ml-3 mt-1">Exclude Same Option Selection (In Repeat Section)</span>
                                                                                        </div>
                                                                                        <!-- //@mitesh@03022026#ApiMultipleSelect -->
                                                                                        <div class="col-md-6 d-flex">
                                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                <label title="Allow multiple selection in Dropdown">
                                                                                                    <input type="checkbox" name="allow_multiple_select[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->allow_multiple_select == 1) ? "checked" : ''; ?>>
                                                                                                    <span></span>
                                                                                                </label>
                                                                                            </span>
                                                                                            <span class="switch-label ml-3 mt-1">Allow Multiple Selection (By allowing this flag, Drilldown will not work)</span>
                                                                                        </div>
                                                                                        <!-- //end@mitesh@03022026#ApiMultipleSelect -->

                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <!-- //@kiran@02012026#scantoapi - FR - New answer type to be introduced similar to API answer type in which QR details can be fetched and be displayed -->
                                                            <?php if ($qvalue->answer_type == 'scan_to_api') : ?>
                                                                <div id="scanToApiOption_<?= $qvalue->question_id ?>" class="scan_to_api">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Scan To Api Option</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label fw-bold mb-2">Scan View Type</label>
                                                                                                <div class="m-radio-inline mt-2">
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="4" <?= $qvalue->api_view_type == 4 ? 'checked' : ''; ?> /> Textbox
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="2" <?= $qvalue->api_view_type == 2 ? 'checked' : ''; ?> /> Qrcode
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                    <label class="m-radio">
                                                                                                        <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="3" <?= $qvalue->api_view_type == 3 ? 'checked' : ''; ?> /> Barcode
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Scan To Api URL<span id="alert">*</span></label>
                                                                                                <input class="form-control m-input" type="text" placeholder="Enter API URL" name="api_url[<?= $qvalue->question_id ?>]" value="<?php echo htmlspecialchars($qvalue->api_url, ENT_QUOTES, 'UTF-8'); ?>" required="">
                                                                                                <small>Enter a valid GET API endpoint that returns JSON. Scanned values will be sent as a GET parameter named '<b>answer</b>'.</small>
                                                                                            </div>
                                                                                        </div>
                                                                                        <!-- //@mitesh@23072025#DrillDownExcludeRepeatSelection -->
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                            <!-- end@kiran -->

                                                            <?php if ($qvalue->answer_type == 'Linked') : ?>
                                                                <div id="linkedOption_<?= $qvalue->question_id ?>" class="Linked linkedOptionClass">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Linked Option</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Modules</label>
                                                                                                <select placeholder="Select Module" class="form-control m-select2 linked_modules linked_answer_type" name="linked_module_id[<?= $qvalue->question_id ?>]" style="width: 100%;" onchange="return linkedModulesChanged(this)">
                                                                                                    <option value="">---Select Module---</option>
                                                                                                    <?php foreach ($fvf_modules as $ukey => $mvalue) {
                                                                                                        if ($qvalue->linked_module_id == $mvalue->module_id) {
                                                                                                            $selected = "selected";
                                                                                                        } else {
                                                                                                            $selected = "";
                                                                                                        }
                                                                                                    ?>
                                                                                                        <option value="<?= $mvalue->module_id; ?>" <?= $selected; ?>><?= $mvalue->module_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Checksheets</label>
                                                                                                <select placeholder="Select Checksheet" class="form-control m-select2 linked_checksheets" name="linked_checksheet_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                                                    <option value="">---Select Checksheet---</option>
                                                                                                    <?php foreach ($forms as $ukey => $mvalue) { ?>
                                                                                                        <option value="<?= $mvalue->fvf_main_form_id; ?>" selected><?= $mvalue->fvf_main_form_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Questions</label>
                                                                                                <select placeholder="Select Question" class="form-control m-select2 linked_questions" name="linked_question_id[<?= $qvalue->question_id ?>][]" style="width: 100%;" multiple>
                                                                                                    <option value="">---Select Question---</option>
                                                                                                    <?php foreach ($questions as $ukey => $mvalue) { ?>
                                                                                                        <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Range</label>
                                                                                                <select placeholder="Select Range" class="form-control m-select2 linked_ranges" name="linked_range_type[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                                                    <option value="all" <?= $qvalue->linked_range_type == 'all' ? 'selected' : ''; ?>>All</option>
                                                                                                    <option value="today" <?= $qvalue->linked_range_type == 'today' ? 'selected' : ''; ?>>Today's</option>
                                                                                                    <option value="week" <?= $qvalue->linked_range_type == 'week' ? 'selected' : ''; ?>>Week</option>
                                                                                                    <option value="month" <?= $qvalue->linked_range_type == 'month' ? 'selected' : ''; ?>>Month</option>
                                                                                                    <option value="latest" <?= $qvalue->linked_range_type == 'latest' ? 'selected' : ''; ?>>Latest</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!-- //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing. -->
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <div class="m-checkbox-inline">
                                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                                        <input type="checkbox" name="is_sku_reference_field[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_sku_reference_field == 1) ? "checked" : ''; ?> /> Is SKU reference Question
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!-- end -->
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <?php if ($qvalue->answer_type == 'SpecialBarcode') : ?>
                                                                <div id="specialBarcodeOption_<?= $qvalue->question_id ?>" class="SpecialBarcode specialBarcodeOptionClass">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Special Barcode Option</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Modules</label>
                                                                                                <select placeholder="Select Module" class="form-control m-select2 special_barcode_modules" name="special_barcode_module_id[<?= $qvalue->question_id ?>]" style="width: 100%;" onchange="return specialBarcodeModulesChanged(this)">
                                                                                                    <option value="">---Select Module---</option>
                                                                                                    <?php foreach ($fvf_modules as $ukey => $mvalue) {
                                                                                                        if ($qvalue->special_barcode_module_id == $mvalue->module_id) {
                                                                                                            $selected = "selected";
                                                                                                        } else {
                                                                                                            $selected = "";
                                                                                                        }
                                                                                                    ?>
                                                                                                        <option value="<?= $mvalue->module_id; ?>" <?= $selected; ?>><?= $mvalue->module_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Checksheets</label>
                                                                                                <select placeholder="Select Checksheet" class="form-control m-select2 special_barcode_checksheets" name="special_barcode_checksheet_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                                                    <option value="">---Select Checksheet---</option>
                                                                                                    <?php foreach ($special_barcode_forms as $ukey => $mvalue) { ?>
                                                                                                        <option value="<?= $mvalue->fvf_main_form_id; ?>" selected><?= $mvalue->fvf_main_form_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Questions</label>
                                                                                                <select placeholder="Select Question" class="form-control m-select2 special_barcode_questions" name="special_barcode_question_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                                                    <option value="">---Select Question---</option>
                                                                                                    <?php foreach ($special_barcode_questions as $ukey => $mvalue) { ?>
                                                                                                        <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="form-label">Parameters</label>
                                                                                                <select Select Parameter class="form-control m-select2 special_barcode_parameters" name="special_barcode_parameters[<?= $qvalue->question_id ?>][]" multiple style="width: 100%;">
                                                                                                    <option value="">---Select Parameters---</option>
                                                                                                    <?php foreach ($special_barcode_parameters as $ukey => $mvalue) { ?>
                                                                                                        <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                                                                                                    <?php } ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                                                    <div class="m-form__actions">
                                                                                        <div class="row">
                                                                                            <div class="col-12">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>

                                                            <!-- @Maulik 23-04-2024 textbox answer type capital letters -->
                                                            <?php if ($qvalue->answer_type == 'Textbox') : ?>
                                                                <div id="TextboxOption_<?= $qvalue->question_id ?>" class="Textbox" style="width:100%;">
                                                                    <div id="TextboxDiv" class="row col-md-12">
                                                                        <input id="hidden_type_setting_value" type="hidden" class="hidden_settings_value" name="type_settings_value[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->type_settings ?>" />
                                                                        <textarea id="textbox_setting_<?= $qvalue->question_id ?>" data-question="<?= $qvalue->question_id ?>" placeholder="Preview" class="type-setting" disabled></textarea>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                            <!-- end -->

                                                            <!-- @bhavesh@05022025#Time option -->
                                                            <?php if ($qvalue->answer_type == 'Time') : ?>
                                                            <div id="TimeOption_<?= $qvalue->question_id ?>" class="Time timeOptionClass">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Time Option</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="m-portlet__body">
                                                                                <div class="row">
                                                                                    <div class="col-md-6 d-flex">
                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                            <label title="future time selection will be allowed in answer selection. If you want to restrict auditor to select only past time then enable this flag">
                                                                                                <input type="checkbox" name="futureTime_selected[<?= $qvalue->fvf_main_field_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_future_time == 1) ? "checked" : ''; ?>>
                                                                                                <span></span>
                                                                                            </label>
                                                                                        </span>
                                                                                        <span class="switch-label ml-3 mt-1">Future time selection</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>
                                                            <!-- @bhavesh@05022025 - EndTime option -->

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row questionInformationPopup">
                                            <!-- Modal for question information -->
                                            <div class="quesInfoModal modal">
                                                <div class="modal-dialog" role="document" style="max-width: 1100px;">
                                                    <div class="modal-content p-0">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                Information
                                                            </h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">
                                                                    &times;
                                                                </span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="m-portlet__body" style="padding: 0px !important;">
                                                                <!-- <div>
                                                                    <span class="close" style="float: left; text-shadow: none; color: #fff;"><a class="btn btn-success">Save</a> </span>
                                                                    <span class="close pl-2" style="float: left;"><a class="btn btn-secondary">Back</a> </span>
                                                                </div>
                                                                <hr /> -->
                                                                <div class="modalBodyContent">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="m-portlet__body" style="padding: 0 !important">
                                                                                <nav style="padding: 20px 20px 0; border-bottom: 1px solid #E1E2E9;">
                                                                                    <div class="nav nav-pills btn-twin-header" id="nav-tab" role="tablist">
                                                                                        <a class="nav-item nav-link active btn btn-twins" id="nav-settings-tab" data-toggle="tab" href="#nav-settings<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-settings" tag aria-selected="false">Check Control</a>
                                                                                        <a class="nav-item nav-link btn btn-twins" id="nav-flags-tab" data-toggle="tab" href="#nav-flags<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-flags" aria-selected="false">Flags</a>
                                                                                        <a class="nav-item nav-link btn btn-twins" id="nav-formula-tab" data-toggle="tab" href="#nav-formula<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-formula" aria-selected="false">Formula</a>
                                                                                        <a class="nav-item nav-link btn btn-twins" id="nav-tag-tab" data-toggle="tab" href="#nav-tag<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-tag" tag aria-selected="false">Tags & Approvers</a>
                                                                                        <a class="nav-item nav-link btn btn-twins" id="nav-question-info-tab" data-toggle="tab" href="#nav-question-info<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-question-info" aria-selected="true">Question Info</a>
                                                                                        <a class="nav-item nav-link btn btn-twins" id="nav-drilldown-tab" data-toggle="tab" href="#nav-drilldown<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-drilldown" aria-selected="true" style="display:<?= $aPIDataTabStyle; ?>">API Data</a>
                                                                                    </div>
                                                                                </nav>
                                                                                <div class="tab-content" id="nav-tabContent">
                                                                                    <div class="tab-pane fade show active" id="nav-settings<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-settings-tab">
                                                                                        <div class="row pl-4 pr-4">
                                                                                            <label><strong>Select Nc Types : </strong></label>
                                                                                        </div>

                                                                                        <div class="row pl-4 pr-4">
                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_displayIn_lesserEqual[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->displayInlesserEqual == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Enable <=&nbsp;&nbsp;&nbsp;
                                                                                            </div>

                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_displayIn_greaterEqual[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->displayIngreaterEqual == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Enable >=&nbsp;&nbsp;&nbsp;
                                                                                            </div>

                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_displayIn_QR[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_displayIn_QR == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Display In-QR&nbsp;&nbsp;&nbsp;
                                                                                            </div>

                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_critical_point_mapping[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_critical_point_mapping == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                                                                                            </div>
                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_countermeasure_required[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_countermeasure_required == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Countermeasure Show&nbsp;&nbsp;&nbsp;
                                                                                            </div>
                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_targetdate_required[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_targetdate_required == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Targetdate Show&nbsp;&nbsp;&nbsp;
                                                                                            </div>
                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="show_external_view_flag[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->show_external_view_flag == 1) ? "checked" : ''; ?> class="show_external_view_flag">
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Show external view &nbsp;&nbsp;&nbsp;
                                                                                            </div>

                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_camera_only[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_camera_only == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Allow Camera Only &nbsp;&nbsp;&nbsp;
                                                                                            </div>
                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_autofill_answer[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_autofill_answer == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Autofill Answer&nbsp;&nbsp;&nbsp;
                                                                                            </div>
                                                                                            <?php if ($mainform_data->is_hira_checksheet) : ?>
                                                                                                <div class="col-md-3 border">
                                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                        <label class="round-switch">
                                                                                                            <input type="checkbox" name="is_concern_question[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_concern_question == 1) ? "checked" : ''; ?> id="is_concern_question">
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                    </span>
                                                                                                    &nbsp; Is Concern Question &nbsp;&nbsp;&nbsp;
                                                                                                </div>

                                                                                                <div class="col-md-3 border">
                                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_rpn_question[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_rpn_question == 1) ? "checked" : ''; ?> id="is_rpn_question">
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                    &nbsp; Is RPN Question &nbsp;&nbsp;&nbsp;
                                                                                                </div>
                                                                                            <?php endif; ?>

                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" id="is_info_display_view_<?= $qvalue->question_id ?>" name="is_info_display_view[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_info_display_view == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Display Info In Question&nbsp;&nbsp;&nbsp;
                                                                                            </div>

                                                                                            <span class="col-md-3 border" id="is_submit_onselect_<?= $qvalue->question_id ?>" style="<?= ($qvalue->answer_type != 'Radio') ? 'display: none' : ''; ?>;">
                                                                                                <div>
                                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                        <label class="round-switch">
                                                                                                            <input type="checkbox" name="is_submit_onselect[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_submit_onselect == 1) ? "checked" : ''; ?>>
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                    </span>
                                                                                                    &nbsp; Is Submit Onselect
                                                                                                </div>
                                                                                            </span>

                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="image_attachment[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->image_attachment == 1) ? "checked" : ''; ?> id="image_attachment">
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Enable Image Attachment
                                                                                            </div>

                                                                                            <span class="mandatory_image col-md-3 border" <?= (isset($qvalue) && $qvalue->image_attachment == 1) ? 'style="display: block;"' : 'style="display: none;"' ?>>
                                                                                                <div>
                                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                        <label class="round-switch">
                                                                                                            <input type="checkbox" name="image_attachment_mandatory[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->image_attachment_mandatory == 1) ? "checked" : ''; ?>>
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                    </span>
                                                                                                    &nbsp; Image Attachment Mandatory
                                                                                                </div>
                                                                                            </span>
                                                                                            <div class="col-md-3 border"><!-- @shraddha#06062024- do change in class -->
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_hide_question[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_hide_question == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Is hide question (Dynamic calculation)
                                                                                            </div>
                                                                                            <!-- @shraddha#06062024- add new block -->
                                                                                            <?php if ($mainform_data->is_informationform == 1) { ?>
                                                                                                <div class="col-md-3 border">
                                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                        <label class="round-switch">
                                                                                                            <input type="checkbox" name="is_information_node_qn[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_information_node_qn == 1) ? "checked" : ''; ?>>
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                    </span>
                                                                                                    &nbsp; Append Workflow Name
                                                                                                </div>
                                                                                            <?php } ?>
                                                                                            <!-- @end-shraddha code -->
                                                                                                    
                                                                                            <!-- @kiran@16042025- Date Auto select based on flag-->
                                                                                            <div class="col-md-3 border" id="is_defaultdate_selected_<?= $qvalue->question_id ?>" style="<?= ($qvalue->answer_type != 'Date') ? 'display: none' : ''; ?>;">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_defaultdate_selected[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_defaultdate_selected == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Default Date Auto-Selected
                                                                                            </div>
                                                                                            <!-- end@kiran -->

                                                                                            <!-- //@kiran@01092025#isrepeatquestion -->
                                                                                            <div class="col-md-3 border" id="is_repeat_question<?= $qvalue->question_id ?>">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" name="is_repeat_question[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_repeat_question == 1) ? "checked" : ''; ?>>
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                &nbsp; Is Repeat Question
                                                                                            </div>
                                                                                            <!-- end -->

                                                                                            <?php
                                                                                            if(false)
                                                                                            {
                                                                                            ?>
                                                                                            <!-- customized_question_view edit mode @mitesh@24112025#QuestionScreenCustomizedUI -->
                                                                                            <div class="col-md-3 border">
                                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                    <label class="round-switch">
                                                                                                        <input type="checkbox" class="customized_question_view" name="customized_question_view[<?= $qvalue->question_id ?>]" id="customized_question_view_<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->customized_question_view != 0) ? "checked" : ''; ?> />
                                                                                                        <span></span>
                                                                                                    </label>
                                                                                                </span>
                                                                                                Customized Question View
                                                                                                <div class="customized_question_options mt-3" id="customized_question_options_<?= $qvalue->question_id ?>" style="<?php if ($qvalue->customized_question_view == 0) { echo 'display:none;'; } ?>">
                                                                                                    <div class="m-radio-inline">
                                                                                                        <label class="m-radio mt-3">
                                                                                                            <input type="radio" name="customized_question_ui_value<?= $qvalue->question_id ?>" value="col-md-12" <?= ($qvalue->customized_question_ui_value == "col-md-12") ? "checked" : 'checked'; ?> style="scale:1.3" /> 1 Question in Row
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                        <label class="m-radio">
                                                                                                            <input type="radio" name="customized_question_ui_value<?= $qvalue->question_id ?>" value="col-md-6" <?= ($qvalue->customized_question_ui_value == "col-md-6") ? "checked" : ''; ?> style="scale:1.3" />  2 Question in Row
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                        <label class="m-radio">
                                                                                                            <input type="radio" name="customized_question_ui_value<?= $qvalue->question_id ?>" value="col-md-4" <?= ($qvalue->customized_question_ui_value == "col-md-4") ? "checked" : ''; ?> style="scale:1.3" />  3 Question in Row
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                        <label class="m-radio">
                                                                                                            <input type="radio" name="customized_question_ui_value<?= $qvalue->question_id ?>" value="col-md-3" <?= ($qvalue->customized_question_ui_value == "col-md-3") ? "checked" : ''; ?> style="scale:1.3" />  4 Question in Row
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                        <label class="m-radio">
                                                                                                            <input type="radio" name="customized_question_ui_value<?= $qvalue->question_id ?>" value="col-md-2" <?= ($qvalue->customized_question_ui_value == "col-md-2") ? "checked" : ''; ?> style="scale:1.3" />  6 Question in Row
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- end@mitesh@24112025#QuestionScreenCustomizedUI -->
                                                                                            <?php
                                                                                            }
                                                                                            ?>

                                                                                            <!-- </div> -->
                                                                                            <!-- Show this while external view is enable -->
                                                                                            <div class="row externalViewOptions pl-3 pr-3" style="<?= ($qvalue->show_external_view_flag == 1) ? '' : 'display: none;' ?> ">
                                                                                                <!-- <div class="row form-group m-form__group row pl-0" style="border: 1px solid #ccc; border-radius: 0.30rem;"> -->
                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" name="is_question_remark[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_answer_remark == 1) ? "checked" : ''; ?>>
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; Remark &nbsp;&nbsp;&nbsp;
                                                                                                    </div>
                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" name="is_answer_remark_required[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_answer_remark_required == 1) ? "checked" : ''; ?>>
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; Remark Mandatory&nbsp;&nbsp;&nbsp;
                                                                                                    </div>
                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" name="is_question_nc[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_nc_flag == 1) ? "checked" : ''; ?> class="is_nc_flag">
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; NC &nbsp;&nbsp;&nbsp;
                                                                                                    </div>
                                                                                                    <span class="department_wise_nc col-md-3 border" <?= (isset($qvalue) && $qvalue->is_nc_flag == 1) ? 'style="display: block;"' : 'style="display: none;"' ?>>
                                                                                                        <div class="">
                                                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                                <label class="round-switch">
                                                                                                                    <input type="checkbox" name="is_department_wise_nc[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_department_wise_nc == 1) ? "checked" : ''; ?>>
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </span>
                                                                                                            &nbsp; Department Filter &nbsp;&nbsp;&nbsp;
                                                                                                        </div>
                                                                                                    </span>
                                                                                                    <span class="department_wise_nc col-md-3 border" <?= (isset($qvalue) && $qvalue->is_nc_flag == 1) ? 'style="display: block;"' : 'style="display: none;"' ?>>    
                                                                                                        <div class="">
                                                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                                <label class="round-switch">
                                                                                                                    <input type="checkbox" name="is_multi_nc_user_selection[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_multi_nc_user_selection == 1) ? "checked" : ''; ?>>
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </span>
                                                                                                            &nbsp; Multiple NC User Selection &nbsp;&nbsp;&nbsp;
                                                                                                        </div>
                                                                                                    </span>
                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" name="is_na[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_na == 1) ? "checked" : ''; ?>>
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; NA &nbsp;&nbsp;&nbsp;
                                                                                                    </div>
                                                                                                    <!-- //@mitesh@24022026#NotAuditedButton -->
                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" name="is_not_audited[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_not_audited == 1) ? "checked" : ''; ?>>
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        <span class="ml-2">Not Audited</span>
                                                                                                    </div>
                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" name="is_question_improvement[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_improvement == 1) ? "checked" : ''; ?>>
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; Improvement &nbsp;&nbsp;&nbsp;
                                                                                                    </div>

                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" name="is_question_rnc[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_rnc == 1) ? "checked" : ''; ?>>
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; RNC&nbsp;&nbsp;&nbsp;
                                                                                                    </div>
                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" name="is_task_completion_image_required[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_task_completion_image_required == 1) ? "checked" : ''; ?>>
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                                                                                                    </div>

                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" name="is_dynamic_completion_date[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_dynamic_completion_date == 1) ? "checked" : ''; ?>>
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;
                                                                                                    </div>
                                                                                                    <!-- number value edit mode @Maulik@11062024 -->
                                                                                                    <div class="col-md-3 border"><!--  @shraddha- commented by shraddha -->
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" class="isNumberVal" name="is_number_value[<?= $qvalue->question_id ?>]" id="numberValue_<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_number_value != 0) ? "checked" : ''; ?> />
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; Number Value&nbsp;&nbsp;&nbsp;
                                                                                                        <div class="alphaNumericVal mt-3" id="alphaNumeric_<?= $qvalue->question_id ?>" style="<?php if ($qvalue->is_number_value == 0) { echo 'display:none;'; } ?>">
                                                                                                            <div class="m-radio-inline">
                                                                                                                <label class="m-radio mt-3">
                                                                                                                    <input type="radio" id="value<?= $qvalue->question_id ?>" name="is_number_val<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->is_number_value == 1) ? "checked" : 'checked'; ?> style="scale:1.3" /> Value
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                                <label class="m-radio">
                                                                                                                    <input type="radio" name="is_number_val<?= $qvalue->question_id ?>" id="alpha_numeric<?= $qvalue->question_id ?>" value="2" <?= ($qvalue->is_number_value == 2) ? "checked" : ''; ?> style="scale:1.3" /> Alpha Numeric
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                            <!-- <input type="radio" name="is_number_val<?= $qvalue->question_id ?>" id="value<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->is_number_value == 1) ? "checked" : 'checked'; ?> style="scale:1.3" />&nbsp; Value&nbsp;&nbsp;&nbsp;default checked -->
                                                                                                            <!-- <input type="radio" name="is_number_val<?= $qvalue->question_id ?>" id="alpha_numeric<?= $qvalue->question_id ?>" value="2" <?= ($qvalue->is_number_value == 2) ? "checked" : ''; ?> style="scale:1.3">&nbsp; Alpha Numeric&nbsp;&nbsp;&nbsp; -->
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <!-- enable attachment edit mode @Maulik@11062024 -->
                                                                                                    <div class="col-md-3 border">
                                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                            <label class="round-switch">
                                                                                                                <input type="checkbox" class="enableAttachment" name="enable_attachment[<?= $qvalue->question_id ?>]" id="enableAttachment_<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->enable_attachment != 0) ? "checked" : ''; ?> />
                                                                                                                <span></span>
                                                                                                            </label>
                                                                                                        </span>
                                                                                                        &nbsp; Enable Attachment&nbsp;&nbsp;&nbsp;
                                                                                                        <div class="emageAttachmentVal mt-3" id="enable_attachment<?= $qvalue->question_id ?>" style="<?php if ($qvalue->enable_attachment == 0) { echo 'display:none;'; } ?>">
                                                                                                            <div class="m-radio-inline">
                                                                                                                <label class="m-radio mt-3">
                                                                                                                    <input type="radio" id="mendatory<?= $qvalue->question_id ?>" name="enable_attachment_val<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->enable_attachment == 1) ? "checked" : 'checked'; ?> style="scale:1.3" /> Mandatory
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                                <label class="m-radio">
                                                                                                                    <input type="radio" name="enable_attachment_val<?= $qvalue->question_id ?>" id="non_mendatory<?= $qvalue->question_id ?>" value="2" <?= ($qvalue->enable_attachment == 2) ? "checked" : ''; ?> style="scale:1.3" /> Non Mandatory
                                                                                                                    <span></span>
                                                                                                                </label>
                                                                                                            </div>
                                                                                                            <!-- <input type="radio" name="enable_attachment_val<?= $qvalue->question_id ?>" id="mendatory<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->enable_attachment == 1) ? "checked" : 'checked'; ?> style="scale:1.3" />&nbsp; Mandatory&nbsp;&nbsp;&nbsp; default checked -->
                                                                                                            <!-- <input type="radio" name="enable_attachment_val<?= $qvalue->question_id ?>" id="non_mendatory<?= $qvalue->question_id ?>" value="2" <?= ($qvalue->enable_attachment == 2) ? "checked" : ''; ?> style="scale:1.3">&nbsp; Non Mandatory&nbsp;&nbsp;&nbsp; --> 
                                                                                                        </div>
                                                                                                    </div>
                                                                                                <!-- </div> -->
                                                                                            </div>
                                                                                            <!-- end -->
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="tab-pane fade" id="nav-flags<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-flags-tab">
                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="example-email-input" class="form-label">
                                                                                                        Maximum Question Number
                                                                                                    </label>
                                                                                                    <input placeholder="Enter Maximum Question Number" class="form-control m-input" type="number" value="<?= isset($qvalue) ? $qvalue->fvf_max_question_number : ''; ?>" name="fvf_max_question_number[<?= $qvalue->question_id ?>]">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label mr-3">
                                                                                                    Local Image Directory
                                                                                                    </label>                                                                                                                                                                                                
                                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                        <label class="round-switch">
                                                                                                            <input type="checkbox" name="is_local_directory[<?= $qvalue->question_id ?>]" value="1" <?= $qvalue->is_local_directory ? 'checked' : ''; ?>>
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                    </span>
                                                                                                    <input placeholder="Enter image directory" class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->local_directory_path : ''; ?>" name="local_directory_path[<?= $qvalue->question_id ?>]">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <!-- <div class="form-group m-form__group row">
                                                                                            <label for="example-email-input" class="form-label">
                                                                                                Local Image Directory
                                                                                                <label class="round-switch mb-0">
                                                                                                    <input type="checkbox" name="is_local_directory[<?= $qvalue->question_id ?>]" value="1" <?= $qvalue->is_local_directory ? 'checked' : ''; ?>>
                                                                                                    <span class="round-slider"></span>
                                                                                                </label>
                                                                                            </label>
                                                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->local_directory_path : ''; ?>" name="local_directory_path[<?= $qvalue->question_id ?>]">
                                                                                        </div> -->

                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label>ESG Report Flags</label>
                                                                                                    <select class="form-control flagDrp" name="esg_report_flag[<?= $qvalue->question_id ?>]" style="width: 100%;" placeholder="Select Flag">
                                                                                                        <option value="">Select Flag</option>
                                                                                                        <?php foreach ($flags as $flg => $flg_vl) : ?>
                                                                                                            <option value="<?= $flg; ?>" <?= $qvalue->esg_report_flag == $flg ? 'selected' : ''; ?>><?= $flg_vl; ?></option>
                                                                                                        <?php endforeach; ?>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> NC Label </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_nc_name : 'NC'; ?>" name="question_nc[<?= $qvalue->question_id ?>]" placeholder="Enter NC Label">
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- //@mitesh@19022026#NaLabelDynamic -->
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> NA Label </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_na_name : 'NA'; ?>" name="question_na[<?= $qvalue->question_id ?>]" placeholder="Enter NA Label">
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- //@mitesh@24022026#NotAuditedButton -->
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Not Audited Label </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_not_audited_name : 'Not Audited'; ?>" name="question_not_audited[<?= $qvalue->question_id ?>]" placeholder="Enter Not Audited Label">
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- //@Nilesh@19032026#RNC audit Button -->
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> RNC Label </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_rnc_name : 'RNC'; ?>" name="question_rnc[<?= $qvalue->question_id ?>]" placeholder="Enter RNC Label">
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- @shraddha@15062024 - add new field Number Value --->
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Number Value </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->number_value_label : ''; ?>" name="number_value_label[<?= $qvalue->question_id ?>]" placeholder="Enter Number Value">
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- end shraddha code --->
                                                                                            <!-- @kiran@03072025#feature_answer_remark_label -->
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Answer Remark Label </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->answer_remark_label : ''; ?>" name="answer_remark_label[<?= $qvalue->question_id ?>]" placeholder="Enter Answer Remark">
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- @kiran@03072025#feature_answer_remark_label -->
                                                                                                        
                                                                                            <!-- //@kiran@01092025#isrepeatquestion -->                
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Repeat Question Label </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->repeat_question_label : ''; ?>" name="repeat_question_label[<?= $qvalue->question_id ?>]">
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- end -->

                                                                                        </div>

                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="example-email-input" class="form-label">
                                                                                                        Question Image
                                                                                                    </label>
                                                                                                    <?php if (empty($qvalue->fvf_main_field_image)) {
                                                                                                        $is_display = 'display:none;';
                                                                                                    } else {
                                                                                                        $is_display = 'display:block;';
                                                                                                    } ?>
                                                                                                    <span style="float: right;<?= $is_display ?>" id="removeImageIcon<?= $qvalue->question_id ?>"><a href="#" onclick="removeImage('<?= $qvalue->fvf_main_field_image ?>','<?= $qvalue->question_id ?>')">Remove Image</a></span>
                                                                                                    <input class="form-control m-input" type="file" value="" accept="image/png, image/jpeg, image/jpg" name="question_image[<?= $qvalue->question_id ?>]" onchange="readImageUpload1(this,<?= $qvalue->question_id ?>);" id="questionInfoImage<?= $qvalue->question_id ?>">
                                                                                                    <img id="imagepreview<?= $qvalue->question_id ?>" src="" alt="" />

                                                                                                    <?php if (isset($qvalue) && $qvalue->fvf_main_field_image != "") {
                                                                                                        $question_image = site_url() . FVF_QUESTION_IMAGE_PATH . $qvalue->fvf_main_field_image;
                                                                                                        if ($question_image) {
                                                                                                    ?>
                                                                                                            <input type="hidden" name="existing_question_image[<?= $qvalue->question_id ?>]" value="<?= $qvalue->fvf_main_field_image; ?>">
                                                                                                        <?php
                                                                                                        }
                                                                                                        ?>
                                                                                                        <img id="questionInfoImageSave<?= $qvalue->question_id ?>" style="border: 1px solid black;" src="<?= $question_image; ?>" width="100" height="100">
                                                                                                    <?php } ?>
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- // add question video #vipin@20may2023  -->
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="example-email-input" class="form-label">
                                                                                                        Question Video
                                                                                                    </label>
                                                                                                    <?php
                                                                                                    $is_display_v = '';
                                                                                                    if (empty($qvalue->fvf_main_field_video)) {
                                                                                                        $is_display_v = 'display:none;';
                                                                                                    } ?>
                                                                                                    <span style="float: right;<?= $is_display_v ?>" id="removeVideoIcon<?= $qvalue->question_id ?>"><a href="#" onclick="removeVideo('<?= $qvalue->fvf_main_field_video ?>','<?= $qvalue->question_id ?>')">Remove Video</a></span>
                                                                                                    <input class="form-control m-input" accept="video/mp4,video/x-m4v,video/*" type="file" value="" name="question_video[<?= $qvalue->question_id ?>]" onchange="readVideoUpload(event,<?= $qvalue->question_id ?>);" id="questionInfoVideo<?= $qvalue->question_id ?>">
                                                                                                    <!-- <img id="videopreview" src="" alt=""  /> -->
                                                                                                    <?php $cond = 'style="display:none;"';
                                                                                                    if (isset($qvalue) && $qvalue->fvf_main_field_video != "") {
                                                                                                        $question_video = site_url() . 'uploads/form_via_form/question_video/' . $qvalue->fvf_main_field_video;
                                                                                                        $cond = 'src="' . $question_video . '"';
                                                                                                    ?>
                                                                                                        <input type="hidden" name="existing_question_video[<?= $qvalue->question_id ?>]" value="<?= $qvalue->fvf_main_field_video; ?>">
                                                                                                    <?php
                                                                                                    } ?>
                                                                                                    <video <?= $cond; ?> id="videopreview<?= $qvalue->question_id ?>" controls height="200" width="100%"></video>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <!-- // add question pdf #vipin@22june2023  -->
                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="example-email-input" class="form-label">
                                                                                                        Question PDF
                                                                                                    </label>
                                                                                                    <?php $is_display_p = '';
                                                                                                    if (empty($qvalue->fvf_main_field_pdf)) {
                                                                                                        $is_display_p = 'display:none;';
                                                                                                    } ?>
                                                                                                    <span style="float: right;<?= $is_display_p ?>" id="removePDFIcon<?= $qvalue->question_id ?>"><a href="#" onclick="removePDF('<?= $qvalue->fvf_main_field_pdf ?>','<?= $qvalue->question_id ?>')">Remove PDF</a></span>
                                                                                                    <input class="form-control m-input" accept="application/pdf" type="file" value="" name="question_pdf[<?= $qvalue->question_id ?>]" onchange="readPDFUpload(event,<?= $qvalue->question_id ?>);" id="questionInfoPDF<?= $qvalue->question_id ?>">

                                                                                                    <?php $cond_p = 'style="display:none;"';
                                                                                                    if (isset($qvalue) && $qvalue->fvf_main_field_pdf != "") {
                                                                                                        $question_pdf = site_url() . 'uploads/form_via_form/question_pdf/' . $qvalue->fvf_main_field_pdf;
                                                                                                        $cond_p = 'src="' . $question_pdf . '"';
                                                                                                    ?>
                                                                                                        <input type="hidden" name="existing_question_pdf[<?= $qvalue->question_id ?>]" value="<?= $qvalue->fvf_main_field_pdf; ?>">
                                                                                                    <?php
                                                                                                    } ?>
                                                                                                    <embed <?= $cond_p; ?> type="application/pdf" height="400px" width="100%" id="pdfpreview<?= $qvalue->question_id ?>">
                                                                                                </div>
                                                                                            </div>

                                                                                            <!-- @mitesh@27012026#question_excel -->
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label for="example-email-input" class="form-label">
                                                                                                        Question Excel
                                                                                                    </label>
                                                                                                    <?php $is_display_p = '';
                                                                                                    if (empty($qvalue->fvf_main_field_excel)) {
                                                                                                        $is_display_p = 'display:none;';
                                                                                                    } 

                                                                                                    $question_excel = "";
                                                                                                    if (isset($qvalue) && $qvalue->fvf_main_field_excel != "") {
                                                                                                        $question_excel = site_url() . 'uploads/form_via_form/question_excel/' . $qvalue->fvf_main_field_excel;
                                                                                                    }
                                                                                                    ?>

                                                                                                    <span style="float: none;<?= $is_display_p ?>" id="viewExcelIcon<?= $qvalue->question_id ?>"><a href="<?=$question_excel?>" target="_blank" rel="noopener"> (View Excel)</a></span>
                                                                                                    <span style="float: right;<?= $is_display_p ?>" id="removeExcelIcon<?= $qvalue->question_id ?>"><a href="#" onclick="removeExcel('<?= $qvalue->fvf_main_field_excel ?>','<?= $qvalue->question_id ?>')">Remove Excel</a></span>
                                                                                                    <input class="form-control m-input" accept=".xlsx,.xls" type="file" value="" name="question_excel[<?= $qvalue->question_id ?>]" id="questionInfoExcel<?= $qvalue->question_id ?>">

                                                                                                    <input type="hidden" name="existing_question_excel[<?= $qvalue->question_id ?>]" value="<?= $qvalue->fvf_main_field_excel; ?>">
                                                                                                    
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- end@mitesh@27012026#question_excel -->
                                                                                            
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="tab-pane fade" id="nav-formula<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-formula-tab">
                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label">
                                                                                                        Answer Formula : <span>(Example : ({questionid} + {question_id}) * 100 )</span>
                                                                                                    </label>
                                                                                                    <input placeholder="Enter Answer" class="form-control m-input" type="text" value="<?= $qvalue->esg_answer_formula; ?>" name="esg_answer_formula[<?= $qvalue->question_id ?>]">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                        <label class="round-switch mr-2">
                                                                                                            <input type="checkbox" class="checkbox_sizecls" name="is_energy_difference_report[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_energy_difference_report == 1) ? "checked" : ''; ?>>
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                    </span>
                                                                                                    Is Energy Difference
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label">
                                                                                                        Energy Consumption Formula
                                                                                                    </label>
                                                                                                    <input placeholder="Enter Energy Consumption" class="form-control m-input" type="text" value="<?= $qvalue->is_energy_consumption_formula; ?>" name="is_energy_consumption_formula[<?= $qvalue->question_id ?>]">
                                                                                                </div>
                                                                                                <div style="width:100%;">
                                                                                                    <span>Notes) : Possible Formula : A as Today reading B as Yesterday reading</span>
                                                                                                    <ul>
                                                                                                        <li>(A - B) * 20000</li>
                                                                                                        <li>(A) * 20000</li>
                                                                                                        <li>(B) * 20000</li>
                                                                                                        <li>Leave blank for today reading</li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        

                                                                                        <!-- Energy report -->
                                                                                        <!-- <hr>
                                                                                        <div class="form-group m-form__group row">
                                                                                            <label>Energy Consumption Formula</label>
                                                                                            <div style="width:100%;">
                                                                                                <span>Notes) : Possible Formula : A as Today reading B as Yesterday reading</span>
                                                                                                <ul>
                                                                                                    <li>(A - B) * 20000</li>
                                                                                                    <li>(A) * 20000</li>
                                                                                                    <li>(B) * 20000</li>
                                                                                                    <li>Leave blank for today reading</li>
                                                                                                </ul>
                                                                                            </div>
                                                                                            <input class="form-control m-input" type="text" value="<?= $qvalue->is_energy_consumption_formula; ?>" name="is_energy_consumption_formula[<?= $qvalue->question_id ?>]">
                                                                                        </div>
                                                                                        <div class="form-group m-form__group row">
                                                                                            <label class="round-switch">
                                                                                                <input type="checkbox" class="checkbox_sizecls" name="is_energy_difference_report[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_energy_difference_report == 1) ? "checked" : ''; ?>>
                                                                                                <span class="round-slider"></span>
                                                                                            </label>
                                                                                            &nbsp; Is Energy Difference&nbsp;&nbsp;&nbsp;
                                                                                        </div> -->
                                                                                        <!-- end -->
                                                                                    </div>

                                                                                    <div class="tab-pane fade" id="nav-tag<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-tag-tab">
                                                                                        <div class="row">
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Tag Name </label>
                                                                                                    <select class="form-control my_global_tag_id" id="global_tag_id" name="global_tag_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                                                        <option value="">---Select Tag---</option>
                                                                                                        <option value="0">No Tag</option> <!-- @maulik@18102024 - ## add option to unselect tag  -->
                                                                                                        <?php
                                                                                                        //Tag Edited
                                                                                                        if ($qvalue->global_tag_id) {
                                                                                                            $tag_data = $this->Sitefunction->getIdWiseData("global_tags", "global_tag_id", $qvalue->global_tag_id);
                                                                                                            if ($tag_data) {
                                                                                                                echo '<option value="' . $tag_data->global_tag_id . '" selected>' . $tag_data->global_tag_name . '</option>';
                                                                                                            }
                                                                                                        }
                                                                                                        ?>
                                                                                                        <?php
                                                                                                        foreach ($globaltag_list as $key => $tvalue) {
                                                                                                        ?>
                                                                                                            <option value="<?= $tvalue->global_tag_id; ?>" <?= isset($qvalue) && $qvalue->global_tag_id == $tvalue->global_tag_id ? 'selected' : ''; ?>><?= $tvalue->global_tag_name; ?></option>
                                                                                                        <?php
                                                                                                        }
                                                                                                        ?>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- @kiran@10012025#questionncapprovers -->
                                                                                            <div class="col-md-6">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> NC approvers </label>
                                                                                                    <select class="form-control question_nc_approvers_cls" id="question_nc_approvers" name="question_nc_approvers[<?= $qvalue->question_id ?>][]" style="width: 100%;" multiple>
                                                                                                        <option value="">---Select Approvers---</option>
                                                                                                        <?php
                                                                                                        foreach ($ncapprovers as $key => $value) {
                                                                                                            $ncapproversEx = $qvalue->question_nc_approvers ? explode(',', $qvalue->question_nc_approvers) : [];
                                                                                                        ?>
                                                                                                            <option value="<?= $value->user_id; ?>" <?= in_array($value->user_id, $ncapproversEx) ? 'selected' : ''; ?>><?= $value->name; ?></option>
                                                                                                        <?php } ?>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- end@kiran -->
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="tab-pane fade" id="nav-question-info<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-question-info-tab">
                                                                                        <!-- @maulik@12-11-2024 ##-question-prefix -->
                                                                                        <div class="row">
                                                                                            <div class="col-md-12 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label" for="question-prefix">Question Prefix</label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->question_prefix : ''; ?>" name="question_prefix[<?= $qvalue->question_id ?>]" placeholder="Enter Prefix ##">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <!-- end -->
                                                                                        <div class="row">
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <?php $jsonString = $qvalue->is_question_json; // is_question_json in json string
                                                                                                $data = json_decode($jsonString, true); // Decode JSON string 
                                                                                                //echo "<pre>";print_r($data); 
                                                                                                //print_r($data['info1']['flag']); 
                                                                                                ?>
                                                                                                <div class="form-group">
                                                                                                    <label for="example-email-input" class="form-label">
                                                                                                        Question Information 1
                                                                                                    </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info : ''; ?>" name="question_info[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <!--@gunjan@12072024-Add checkbox for Question Information2-->
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" id="informationCheckbox1_<?= $qvalue->question_id ?>" name="informationCheckbox1[<?= $qvalue->question_id ?>]" <?= isset($data['info1']['flag']) && $data['info1']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="informationTextColor1[<?= $qvalue->question_id ?>]" value="<?= isset($data['info1']['color']) ? $data['info1']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                                
                                                                                                <!--@gunjan@12072024-Add checkbox for Question Information2-->
                                                                                                <!-- <input type="checkbox" id="informationCheckbox1_<?= $qvalue->question_id ?>" name="informationCheckbox1[<?= $qvalue->question_id ?>]" <?= isset($data['info1']['flag']) && $data['info1']['flag'] == '1' ? 'checked' : ''; ?>> -->
                                                                                                <!--@end-->
                                                                                                <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                <!-- <label class="form-label">Select color</label> -->
                                                                                                <!-- <input class="" type="color" id="textColor" name="informationTextColor1[<?= $qvalue->question_id ?>]" value="<?= isset($data['info1']['color']) ? $data['info1']['color'] : ''; ?>"> -->
                                                                                                <!--@end-->
                                                                                            </div>
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Question Information 2 </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info2 : ''; ?>" name="question_info_2[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" id="informationCheckbox2_<?= $qvalue->question_id ?>" name="informationCheckbox2[<?= $qvalue->question_id ?>]" <?= isset($data['info2']['flag']) && $data['info2']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="informationTextColor2[<?= $qvalue->question_id ?>]" value="<?= isset($data['info2']['color']) ? $data['info2']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Question Information 3 </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info3 : ''; ?>" name="question_info_3[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" id="informationCheckbox3_<?= $qvalue->question_id ?>" name="informationCheckbox3[<?= $qvalue->question_id ?>]" <?= isset($data['info3']['flag']) && $data['info3']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="informationTextColor3[<?= $qvalue->question_id ?>]" value="<?= isset($data['info3']['color']) ? $data['info3']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Question Information 4 </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info4 : ''; ?>" name="question_info_4[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" id="informationCheckbox4_<?= $qvalue->question_id ?>" name="informationCheckbox4[<?= $qvalue->question_id ?>]" <?= isset($data['info4']['flag']) && $data['info4']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="informationTextColor4[<?= $qvalue->question_id ?>]" value="<?= isset($data['info4']['color']) ? $data['info4']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Question Information 5 </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info5 : ''; ?>" name="question_info_5[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" id="informationCheckbox5_<?= $qvalue->question_id ?>" name="informationCheckbox5[<?= $qvalue->question_id ?>]" <?= isset($data['info5']['flag']) && $data['info5']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="informationTextColor5[<?= $qvalue->question_id ?>]" value="<?= isset($data['info5']['color']) ? $data['info5']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <hr/>
                                                                                        <div class="row mt-5">
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Question Specification 1 </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_first : ''; ?>" name="question_specification1[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" name="specificationCheckbox1[<?= $qvalue->question_id ?>]" <?= isset($data['speci1']['flag']) && $data['speci1']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="specificationTextColor1[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci1']['color']) ? $data['speci1']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Question Specification 2 </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_second : ''; ?>" name="question_specification2[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" name="specificationCheckbox2[<?= $qvalue->question_id ?>]" <?= isset($data['speci2']['flag']) && $data['speci2']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="specificationTextColor2[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci2']['color']) ? $data['speci2']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Question Specification 3 </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_third : ''; ?>" name="question_specification3[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" name="specificationCheckbox3[<?= $qvalue->question_id ?>]" <?= isset($data['speci3']['flag']) && $data['speci3']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="specificationTextColor3[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci3']['color']) ? $data['speci3']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Question Specification 4 </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_fourth : ''; ?>" name="question_specification4[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" name="specificationCheckbox4[<?= $qvalue->question_id ?>]" <?= isset($data['speci4']['flag']) && $data['speci4']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="specificationTextColor4[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci4']['color']) ? $data['speci4']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Question Specification 5 </label>
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_fifth : ''; ?>" name="question_specification5[<?= $qvalue->question_id ?>]" placeholder="Enter Question">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <div class="m-checkbox-inline">
                                                                                                        <label class="m-checkbox m-checkbox--brand">
                                                                                                            <input type="checkbox" name="specificationCheckbox5[<?= $qvalue->question_id ?>]" <?= isset($data['speci5']['flag']) && $data['speci5']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                                                            <span></span>
                                                                                                        </label>

                                                                                                        <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                                        <!-- <label class="form-label">Select color</label> -->
                                                                                                        <input class="ml-3" type="color" id="textColor" name="specificationTextColor5[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci5']['color']) ? $data['speci5']['color'] : ''; ?>">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="tab-pane fade" id="nav-drilldown<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-drilldown-tab">
                                                                                        <div class="row">
                                                                                            <!-- @kiran@17102024#answerreferenceaudit -->
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <!-- <label class="round-switch" title="If the value of this field is 1, it means the data for this question's options is a checklist and uses the drill-down answer type. The user can perform an audit from the audit detail screen by clicking the answer to this question, and the answer will be the checklist ID.">
                                                                                                        <input type="checkbox" name="is_answer_reference_audit[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_answer_reference_audit == 1) ? "checked" : ''; ?>>
                                                                                                        <span class="round-slider"></span>
                                                                                                    </label> -->
                                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                        <label class="round-switch" title="If the value of this field is 1, it means the data for this question's options is a checklist and uses the drill-down answer type. The user can perform an audit from the audit detail screen by clicking the answer to this question, and the answer will be the checklist ID.">
                                                                                                            <input type="checkbox" name="is_answer_reference_audit[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_answer_reference_audit == 1) ? "checked" : ''; ?>>
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                    </span>
                                                                                                    &nbsp; Enable Answer Reference Audit (Data as Checksheet List)&nbsp;&nbsp;&nbsp;
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <!-- <label class="round-switch" title="In case of repeat section, exclude all those values which selected in another section(s)">
                                                                                                        <input type="checkbox" name="drilldown_exclude_same_option[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->drilldown_exclude_same_option == 1) ? "checked" : ''; ?>>
                                                                                                        <span class="round-slider"></span>
                                                                                                    </label> -->
                                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                                        <label class="round-switch" title="In case of repeat section, exclude all those values which selected in another section(s)">
                                                                                                            <input type="checkbox" name="drilldown_exclude_same_option_drilldown[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->drilldown_exclude_same_option == 1) ? "checked" : ''; ?>>
                                                                                                            <span></span>
                                                                                                        </label>
                                                                                                    </span>
                                                                                                    &nbsp; Exclude Same Option Selection&nbsp;&nbsp;&nbsp;
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- End@kiran -->
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label class="form-label"> Add API URL </label>
                                                                                                    <!-- @maulik@20032025 ## use htmlspecialchars function in api url -->
                                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? htmlspecialchars($qvalue->drilldown_api, ENT_QUOTES, 'UTF-8') : ''; ?>" name="drilldown_api[<?= $qvalue->question_id ?>]" placeholder="Enter API URL">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-6 mb-3">
                                                                                                <div class="form-group">
                                                                                                    <label for="example-email-input" class="form-label">
                                                                                                        Select Relational Question
                                                                                                    </label>
                                                                                                    <select class="form-control " id="drilldown_relational_qn_id" name="drilldown_relational_qn_id[<?= $qvalue->question_id ?>]" style="width: 100%;" placeholder="Select Question">
                                                                                                        <option value="">---Select Question---</option>
                                                                                                        <?php
                                                                                                        if (!$isQuestionListEmpty) {
                                                                                                            foreach ($relational_data as $key => $qData) {
                                                                                                        ?>
                                                                                                                <option value="<?= $qData->fvf_main_field_id; ?>" <?= isset($qvalue) && $qvalue->drilldown_relational_qn_id == $qData->fvf_main_field_id ? 'selected' : ''; ?>>#<?= $qData->fvf_main_field_id; ?> - <?= $qData->fvf_main_field_name; ?></option>
                                                                                                        <?php
                                                                                                            }
                                                                                                        }
                                                                                                        ?>
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet__body">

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
                                                                            <button type="button" class="btn btn-success close" data-dismiss="modal" style="color: #fff; text-shadow: unset; opacity: 1;"> Save </button>
                                                                            <button type="button" class="btn btn-secondary close" data-dismiss="modal">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Modal for question information -->


                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="form-label">Enter Question</label>
                                                    <textarea class="form-control m-input questionName " name="question_name_edit[<?= $qvalue->question_id ?>]" required="" rows='4' placeholder="Question Name"><?= $qvalue->question_name ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="row">
                                                    <div class="col-md-5 pl-0 pr-0">
                                                        <div class="form-group">
                                                            <label class="form-label">Universal Tag Id</label>
                                                            <input class="form-control m-input universal_tag_id" type="number" name="universal_tag_id[<?= $qvalue->question_id ?>]" value="<?=$qvalue->universal_tag_id;?>" placeholder="Universal Tag Id" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="form-group">
                                                            <label class="form-label">Answer Type</label>
                                                            <select class="form-control m-input answerTypeSelect" style="width:100%" onchange="showDataPopUp(<?= $qvalue->question_id ?>,1)" id="answer_type_<?= $qvalue->question_id; ?>" name="answer_type_edit[<?= $qvalue->question_id ?>]" data-prevval="<?= $qvalue->answer_type ?>">
                                                                <option value="Textbox" data-rel='assets/image_used/text.svg' <?= ($qvalue->answer_type == 'Textbox') ? 'selected' : ''; ?>>Textbox</option>
                                                                <option value="DateTime" data-rel='assets/image_used/video-time.svg' <?= ($qvalue->answer_type == 'DateTime') ? 'selected' : ''; ?>> DateTime</option>
                                                                <option value="Date" data-rel='assets/image_used/calendar-2.svg' <?= ($qvalue->answer_type == 'Date') ? 'selected' : ''; ?>>Date</option>
                                                                <option value="Time" data-rel='assets/image_used/clock.svg' <?= ($qvalue->answer_type == 'Time') ? 'selected' : ''; ?>> Time</option>
                                                                <option value="no_answer_type" data-rel='assets/image_used/minus-square.svg' <?= ($qvalue->answer_type == 'no_answer_type') ? 'selected' : ''; ?>>No Answer Type</option>
                                                                <option value="Checkbox" data-rel='assets/image_used/tick-circle.svg' <?= ($qvalue->answer_type == 'Checkbox') ? 'selected' : ''; ?>>Checkbox</option>
                                                                <option value="Dropdown" data-rel='assets/image_used/arrow-square-down.svg' <?= ($qvalue->answer_type == 'Dropdown') ? 'selected' : ''; ?>>Dropdown</option>
                                                                <option value="Number" data-rel='assets/image_used/24-support.svg' <?= ($qvalue->answer_type == 'Number') ? 'selected' : ''; ?>>Number</option>
                                                                <option value="Scoring" data-rel='assets/image_used/align-horizontally.svg' <?= ($qvalue->answer_type == 'Scoring') ? 'selected' : ''; ?>>Scoring</option>
                                                                <option value="Radio" data-rel='assets/image_used/level.svg' <?= ($qvalue->answer_type == 'Radio') ? 'selected' : ''; ?>>Radio</option>
                                                                <option value="Resource" data-rel='assets/image_used/box.svg' <?= ($qvalue->answer_type == 'Resource') ? 'selected' : ''; ?>>Resource</option>
                                                                <option value="Material" data-rel='assets/image_used/truck.svg' <?= ($qvalue->answer_type == 'Material') ? 'selected' : ''; ?>>Material</option>
                                                                <option value="sku" data-rel='assets/image_used/maximize.svg' <?= ($qvalue->answer_type == 'sku') ? 'selected' : ''; ?>>SKU</option>
                                                                <option value="User" data-rel='assets/image_used/user.svg' <?= ($qvalue->answer_type == 'User') ? 'selected' : ''; ?>>User</option>
                                                                <option value="Api" data-rel='assets/image_used/driver.svg' <?= ($qvalue->answer_type == 'Api') ? 'selected' : ''; ?>>Api</option>
                                                                <option value="QrBarCode" data-rel='assets/image_used/scanner.svg' <?= ($qvalue->answer_type == 'QrBarCode') ? 'selected' : ''; ?>>QrBarCode</option>
                                                                <option value="QrCode" data-rel='assets/image_used/scan-barcode.svg' <?= ($qvalue->answer_type == 'QrCode') ? 'selected' : ''; ?>>QrCode</option>
                                                                <option value="Attachment" data-rel='assets/image_used/paperclip-2.svg' <?= ($qvalue->answer_type == 'Attachment') ? 'selected' : ''; ?>>Attachment</option>
                                                                <option value="Location" data-rel='assets/image_used/location.svg' <?= ($qvalue->answer_type == 'Location') ? 'selected' : ''; ?>>Location</option>
                                                                <option value="ocr_scan" data-rel='assets/image_used/finger-scan.svg' <?= ($qvalue->answer_type == 'ocr_scan') ? 'selected' : ''; ?>>OCR Scan</option>
                                                                <option value="Linked" data-rel='assets/image_used/link.svg' <?= ($qvalue->answer_type == 'Linked') ? 'selected' : ''; ?>>Linked</option>
                                                                <option value="SpecialBarcode" data-rel='assets/image_used/spacebar-code.svg' <?= ($qvalue->answer_type == 'SpecialBarcode') ? 'selected' : ''; ?>>SpecialBarcode</option>
                                                                <option value="rfid" data-rel='assets/image_used/iframe.svg' <?= ($qvalue->answer_type == 'rfid') ? 'selected' : ''; ?>>rfid</option>
                                                                <option value="MultipleImage" data-rel='assets/image_used/multi-image.svg' <?= ($qvalue->answer_type == 'MultipleImage') ? 'selected' : ''; ?>>MultipleImage</option>
                                                                <option value="Bluetooth" data-rel='assets/image_used/bluetooth-circle.svg' <?= ($qvalue->answer_type == 'Bluetooth') ? 'selected' : ''; ?>>Bluetooth</option>
                                                                <option value="Email" data-rel='assets/image_used/sms-notification.svg' <?= ($qvalue->answer_type == 'Email') ? 'selected' : ''; ?>>Email</option>
                                                                <option value="ExternalApi" data-rel='assets/image_used/keyboard.svg' <?= ($qvalue->answer_type == 'ExternalApi') ? 'selected' : ''; ?>>External API</option>
                                                                <option value="Shift" data-rel='assets/image_used/people.svg' <?= ($qvalue->answer_type == 'Shift') ? 'selected' : ''; ?>>Shift</option>
                                                                <option value="DrillDown" data-rel='assets/image_used/external-drive.svg' <?= ($qvalue->answer_type == 'DrillDown') ? 'selected' : ''; ?>>DrillDown</option>
                                                                <option value="scan_to_api" data-rel='assets/image_used/scan-barcode.svg' <?= ($qvalue->answer_type == 'scan_to_api') ? 'selected' : ''; ?>>Scan To Api</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                    <span style="padding: 8px;" class="btn btn-primary questionInfo float-right ml-3" data-rel="<?= $qvalue->question_id ?>"> <img src="<?= site_url(); ?>assets/image_used/info-circle.svg" class="mr-2"> Information</span>
                                                    <?php if ($qvalue->answer_type == "Dropdown") { ?>
                                                        <span>
                                                            <input type="hidden" name="dropdown_que_id[<?= $qvalue->question_id ?>]" value="<?= $qvalue->fvf_main_field_id; ?>">
                                                            <a href="<?= site_url(); ?>admin/formviaform/option/question/add/<?= $qvalue->fvf_main_field_id; ?>" class="btn btn-primary add_dropdown_question float-right ml-3" style="padding: 10px;"> <img src="<?= site_url(); ?>assets/image_used/add icon blue.svg" class="mr-2"> Add Dropdown Question</a>
                                                        </span>
                                                    <?php } ?>
                                                    <!-- // for external api #vipin@04jan2023 -->
                                                    <?php  if ($qvalue->answer_type == "ExternalApi") { ?>
                                                        <span>
                                                            <a href="<?= site_url(); ?>admin/formviaform/question/external/add/<?= $fvf_main_form_id ?>/<?= $section_data->fvf_section_id; ?>/<?= $qvalue->fvf_main_field_id; ?>" class="btn btn-primary addExternalValue float-right ml-3" style="padding: 10px;"><img src="<?= site_url(); ?>assets/image_used/add icon blue.svg" class="mr-2"> Add External Api Values</a>
                                                        </span>
                                                    <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php 
                        } ?>
                        </div>
                    </div>
                    <!-- New Design End -->

                    <div class="m-portlet__body contentSection p-0">
                        <div class="creationSection">
                            <!-- <center><label><h2> <?= $section_data->section_name ?> </h2></label></center>
                            <hr> -->
                            <?php
                            /*$noQuestion = 0;
                            $isQuestionListEmpty = false;
                            if (empty($question_data)) {
                                $isQuestionListEmpty = true;
                                $question_data[0] = new stdClass();

                                $question_data[0]->fvf_main_field_id = 1;
                                $question_data[0]->question_id = 1;
                                $question_data[0]->section_id = $section_data->fvf_section_id;
                                $noQuestion = 1;
                            }
                            foreach ($question_data as $qkey => $qvalue) {
                                $aPIDataTabStyle = in_array($qvalue->answer_type, ['DrillDown']) ? 'block' : 'none';
                                $answer_options = $this->FormViaFormMainModel->getMainFieldOptionsNew($qvalue->fvf_main_field_id);

                                // Linked Checksheets
                                $forms = array();
                                $questions = array();
                                $qr_questions = array();
                                if ($qvalue->linked_checksheet_id) {
                                    $forms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $qvalue->linked_checksheet_id), "fvf_main_form_id,fvf_main_form_name");
                                }
                                if ($qvalue->linked_question_id) {
                                    $linked_questions = explode(',', $qvalue->linked_question_id);
                                    $questions = $this->Sitefunction->fetchDataWhereIn("form_via_form_main_fields", array("field" => "fvf_main_field_id", "value" => $linked_questions), "fvf_main_field_id,fvf_main_field_name");
                                }
                                //vipin@10Apr2023
                                if ($qvalue->qr_linked_question_id) {
                                    $qr_linked_questions = $qvalue->qr_linked_question_id;
                                    $qr_questions = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $qr_linked_questions), "fvf_main_field_id,fvf_main_field_name");
                                }
                                //end
                                //  end 

                                // SpecialBarCode Checksheets 
                                $special_barcode_forms = array();
                                $special_barcode_questions = array();
                                $special_barcode_parameters = array();
                                if ($qvalue->special_barcode_checksheet_id) {
                                    $special_barcode_forms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $qvalue->special_barcode_checksheet_id), "fvf_main_form_id,fvf_main_form_name");
                                }
                                if ($qvalue->special_barcode_question_id) {
                                    $special_barcode_questions = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $qvalue->special_barcode_question_id), "fvf_main_field_id,fvf_main_field_name");
                                }
                                if ($qvalue->special_barcode_parameters) {
                                    $special_barcode_parameters_ex = explode(',', $qvalue->special_barcode_parameters);
                                    $special_barcode_parameters = $this->Sitefunction->fetchDataWhereIn("form_via_form_main_fields", array("field" => "fvf_main_field_id", "value" => $special_barcode_parameters_ex), "fvf_main_field_id,fvf_main_field_name");
                                }
                                //  end 
                                ?>
                                <!--@gunjan@06082024-Add input type to get question id-->
                                <input type="hidden" name="questionID" id="questionID" value="<?= $qvalue->question_id ?>">
                                <!--@end-->


                                



                                <div class="innerElements" id="innerElements_<?= $qvalue->question_id ?>">
                                    <div class="hiddenTypes1">
                                        <div class="modal">
                                            <!-- Modal content -->
                                            <div class="modal-content">
                                                <span class="close" data-dismiss="modal">&times;</span>
                                                <hr />

                                                <input type="hidden" name="element_id" class="element_id" value="innerElements_<?= $qvalue->question_id ?>">
                                                <div class="modalBodyContent">

                                                    <?php if ($qvalue->answer_type == 'Radio') : ?>
                                                        <div id="RadioOption_<?= $qvalue->fvf_main_field_id ?>" class="Radio">
                                                            <div id="RadioCheckboxes" class="col-md-12">
                                                                <input type="checkbox" class="checkbox mb-3" name="radio_viewtype[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->radio_viewtype == 1) ? "checked" : ''; ?>>&nbsp; View as button&nbsp;&nbsp;&nbsp;
                                                                <table class="table table-bordered" id="radioOptionTable">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Radio Name</th>
                                                                            <th>Radio Value</th>
                                                                            <th>Image</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        if (count($answer_options) > 0 && $qvalue->answer_type == 'Radio') {
                                                                            foreach ($answer_options as $okey => $ovalue) {
                                                                        ?>
                                                                                <tr>
                                                                                    <td>
                                                                                        <input type="text" name="answer_option[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->fvf_main_field_option_name; ?>" class="form-control">
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" name="ans_option_value[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->fvf_main_field_option_value; ?>" class="form-control ml-2">
                                                                                    </td>
                                                                                    <td style="width: 250px">
                                                                                        <input class="form-control m-input" type="file" type="file" accept="image/*" name="ans_option_image[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" id="ans_option_image[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" onchange="loadFile('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>')" value=''>
                                                                                        <!-- <img id="imagepreview" src="" alt="" /> -->
                                                                                        <?php
                                                                                        if (isset($ovalue) && $ovalue->fvf_main_field_option_image) {
                                                                                            $fvf_main_field_option_image_name = $ovalue->fvf_main_field_option_image;
                                                                                            $fvf_main_field_option_image = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/option_image/' . $ovalue->fvf_main_field_option_image;
                                                                                        ?>
                                                                                            <i style="float: right;cursor: pointer; padding-top:10px; display:block;" class="fa fa-close ml-3" name="removeimg('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>')" id="removeimg[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" onclick="removeimg('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>','<?= $fvf_main_field_option_image_name ?>')" data-rel="radioOptionTable"></i>
                                                                                            <img style="padding-top:8px;" id="imagepreview[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" name="imagepreview[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" src="<?= $fvf_main_field_option_image; ?>" value="" class="imagepreview" alt="" width="150" height="150">
                                                                                            <!-- <img style="border: 1px solid black;" src="<?= $fvf_main_field_option_image; ?>" width="150" height="150"> -->
                                                                                        <?php } else { ?>

                                                                                            <i style="float: right;cursor: pointer; padding-top:10px; display:none;" class="fa fa-close ml-3" name="removeimg('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>')" id="removeimg[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" onclick="removeimg('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>','<?= $fvf_main_field_option_image_name ?>')" data-rel="radioOptionTable"></i>
                                                                                            <img style="padding-top:8px;" id="imagepreview[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" name="imagepreview[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="" class="imagepreview" alt="" />

                                                                                        <?php } ?>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Is NotOk</span>&nbsp;<input type="checkbox" value="1" name="is_notok_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="form-control IsNotOkFlag" <?= ($ovalue->is_notok_flag) ? "checked" : ''; ?> style="width: 20px;height: 20px;">
                                                                                        </div>


                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="form-control" <?= ($ovalue->is_option_remark_required) ? "checked" : ''; ?> style="width: 20px;height: 20px;" class="form-control dataFlag">
                                                                                        </div>
                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Enable Color Code</span>&nbsp;<input type="checkbox" value="1" name="enable_color_code_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="form-control enableColorCodeFlag" <?= ($ovalue->enable_color_code_flag) ? "checked" : ''; ?> style="width: 20px;height: 20px;">
                                                                                        </div>

                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Select Color </span>&nbsp; <br>
                                                                                            <input type="color" id="favcolor" name="is_color_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->is_color_flag ?>"><br><br>
                                                                                        </div>
                                                                                        <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="radioOptionTable" data-id="<?= $ovalue->fvf_main_field_option_id; ?>"></i>
                                                                                    </td>
                                                                                </tr>
                                                                            <?php
                                                                            }
                                                                        } else { // @maulik@23092024 - ## defaultRow add if no options selected and submit                                                                    
                                                                            ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <input type="text" name="answer_option[<?= $qvalue->fvf_main_field_id ?>][]" value="" class="form-control">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" name="ans_option_value[<?= $qvalue->fvf_main_field_id ?>][]" value="" class="form-control ml-2">
                                                                                </td>
                                                                                <td style="width: 250px">
                                                                                    <input class="form-control m-input" type="file" type="file" accept="image/*" name="ans_option_image[<?= $qvalue->fvf_main_field_id ?>][]" id="ans_option_image[<?= $qvalue->fvf_main_field_id ?>][]" onchange="loadFile('<?= $qvalue->fvf_main_field_id ?>', '<?= $ovalue->ans_option_id ?>')" value=''>
                                                                                </td>
                                                                                <td>
                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Is NotOk</span>&nbsp;<input type="checkbox" value="1" name="is_notok_flag[<?= $qvalue->fvf_main_field_id ?>][]" class="form-control IsNotOkFlag" style="width: 20px;height: 20px;">
                                                                                    </div>


                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][]" class="form-control" style="width: 20px;height: 20px;" class="form-control dataFlag">
                                                                                    </div>
                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Enable Color Code</span>&nbsp;<input type="checkbox" value="1" name="enable_color_code_flag[<?= $qvalue->fvf_main_field_id ?>][]" class="form-control enableColorCodeFlag" style="width: 20px;height: 20px;">
                                                                                    </div>

                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Select Color </span>&nbsp; <br>
                                                                                        <input type="color" id="favcolor" name="is_color_flag[<?= $qvalue->fvf_main_field_id ?>][]" value="#FFFFF"><br><br>
                                                                                    </div>
                                                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="radioOptionTable" data-id="<?= $ovalue->fvf_main_field_option_id; ?>"></i>
                                                                                </td>
                                                                            </tr>
                                                                        <?php } ?> <!-- @maulik@23092024 - ## defaultRow add if no options selected and submit -->
                                                                    </tbody>
                                                                </table>
                                                                <div class="col-md-12 ml-3 mt-3">
                                                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="radioOptionTable">Add New Value</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'Dropdown') : ?>
                                                        <div id="DropdownOption_<?= $qvalue->question_id ?>" class="Dropdown">
                                                            <div id="DropdownDiv" class="col-md-12 ml-2">
                                                                <table class="table table-bordered" id="dropdownOptionTable">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Dropdown Name</th>
                                                                            <th>Dropdown value</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        if (count($answer_options) > 0 && $qvalue->answer_type == 'Dropdown') {
                                                                            foreach ($answer_options as $okey => $ovalue) {
                                                                        ?>
                                                                                <tr>
                                                                                    <td>
                                                                                        <input type="text" name="answer_option[<?= $qvalue->question_id; ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->ans_option_name; ?>" class="form-control" style="width: 96%;float: left;">
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" name="ans_option_value[<?= $qvalue->question_id; ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->fvf_main_field_option_value; ?>" class="form-control" style="width: 96%;float: left;">
                                                                                    </td>
                                                                                    <td>
                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="form-control " <?= ($ovalue->is_option_remark_required) ? "checked" : ''; ?> style="width: 20px;height: 20px;">
                                                                                        </div>

                                                                                        <!-- @Maulik @16Apr2024 Add Is NotOk, Enable color code and color selector -->
                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Is NotOk</span>&nbsp;<input type="checkbox" value="1" name="is_notok_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="form-control IsNotOkFlag" <?= ($ovalue->is_notok_flag) ? "checked" : ''; ?> style="width: 20px;height: 20px;">
                                                                                        </div>

                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Enable Color Code</span>&nbsp;<input type="checkbox" value="1" name="enable_color_code_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="form-control enableColorCodeFlag" <?= ($ovalue->enable_color_code_flag) ? "checked" : ''; ?> style="width: 20px;height: 20px;">
                                                                                        </div>

                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Select Color </span>&nbsp; <br>
                                                                                            <input type="color" id="favcolor" name="is_color_flag[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->is_color_flag ?>"><br><br>
                                                                                        </div>
                                                                                        <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="dropdownOptionTable" data-id="<?= $ovalue->ans_option_id; ?>"></i>

                                                                                    </td>
                                                                                </tr>
                                                                            <?php
                                                                            }
                                                                        } else { // @maulik@24092024 - ## defaultRow add if no options selected and submit                                                                    
                                                                            ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <input type="text" name="answer_option[<?= $qvalue->question_id; ?>][]" value="" class="form-control" style="width: 96%;float: left;">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text" name="ans_option_value[<?= $qvalue->question_id; ?>][]" value="" class="form-control" style="width: 96%;float: left;">
                                                                                </td>
                                                                                <td>
                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][]" class="form-control " style="width: 20px;height: 20px;">
                                                                                    </div>
                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Is NotOk</span>&nbsp;<input type="checkbox" value="1" name="is_notok_flag[<?= $qvalue->fvf_main_field_id ?>][]" class="form-control IsNotOkFlag" style="width: 20px;height: 20px;">
                                                                                    </div>

                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Enable Color Code</span>&nbsp;<input type="checkbox" value="1" name="enable_color_code_flag[<?= $qvalue->fvf_main_field_id ?>][]" class="form-control enableColorCodeFlag" style="width: 20px;height: 20px;">
                                                                                    </div>

                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Select Color </span>&nbsp; <br>
                                                                                        <input type="color" id="favcolor" name="is_color_flag[<?= $qvalue->fvf_main_field_id ?>][]" value="#FFFFF"><br><br>
                                                                                    </div>
                                                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="dropdownOptionTable" data-id=""></i>

                                                                                </td>
                                                                            </tr>
                                                                        <?php } ?><!-- @maulik@23092024 - ## defaultRow add if no options selected and submit -->

                                                                    </tbody>
                                                                </table>
                                                                <div class="col-md-12 ml-3 mt-3">
                                                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="dropdownOptionTable">Add New Value</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'Checkbox') : ?>
                                                        <div id="CheckboxOption_<?= $qvalue->question_id ?>" class="Checkbox">
                                                            <div id="CheckboxDiv" class="col-md-12 ml-2">
                                                                <table class="table table-bordered" id="checkboxOptionTable">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Checkbox value</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        if (count($answer_options) > 0 && $qvalue->answer_type == 'Checkbox') {
                                                                            foreach ($answer_options as $okey => $ovalue) {
                                                                        ?>
                                                                                <tr>
                                                                                    <td>
                                                                                        <input type="text" name="answer_option[<?= $qvalue->question_id ?>][<?= $ovalue->ans_option_id ?>]" value="<?= $ovalue->ans_option_name; ?>" class="form-control" style="width: 96%;float: left;">
                                                                                    </td>
                                                                                    <td>
                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][<?= $ovalue->ans_option_id ?>]" class="form-control " <?= ($ovalue->is_option_remark_required) ? "checked" : ''; ?> style="width: 20px;height: 20px;">
                                                                                        </div>
                                                                                        <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" data-id="<?= $ovalue->ans_option_id; ?>"></i>
                                                                                    </td>
                                                                                </tr>
                                                                            <?php
                                                                            }
                                                                        } else { // @maulik@23092024 - ## defaultRow add if no options selected and submit
                                                                            ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <input type="text" name="answer_option[<?= $qvalue->question_id ?>][]" value="" class="form-control" style="width: 96%;float: left;">
                                                                                </td>
                                                                                <td>
                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?= $qvalue->fvf_main_field_id ?>][]" class="form-control" style="width: 20px;height: 20px;">
                                                                                    </div>
                                                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" data-id="<?= $ovalue->ans_option_id; ?>"></i>
                                                                                </td>
                                                                            </tr>
                                                                        <?php } ?><!-- @maulik@23092024 - ## defaultRow add if no options selected and submit -->
                                                                    </tbody>
                                                                </table>
                                                                <div class="col-md-12 ml-3 mt-3">
                                                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="checkboxOptionTable">Add New Value</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'Date') : ?>

                                                        <div id="DateOption_<?= $qvalue->question_id ?>" class="Date">
                                                            <div class="col-md-12 mb-3">
                                                                <div class="col-md-12">
                                                                    <span><strong>Note: </strong>Add value 1 to consider current day</span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 mt-2" style="display: flex; align-items: center;">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Past Days</label>
                                                                </div>
                                                                <div class="col-md-7 d-flex align-items-center">
                                                                    <button 
                                                                        type="button" 
                                                                        class="btn btn-secondary btn-pastDays-minus d-flex justify-content-center align-items-center control-btn"
                                                                        data-question="<?= $qvalue->question_id ?>">
                                                                        <i class="fa fa-minus" aria-hidden="true"></i>
                                                                    </button>

                                                                    <input type="text" 
                                                                        name="past_days[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->past_days ?>"
                                                                        id="pastDaysCount_<?= $qvalue->question_id ?>" 
                                                                        data-question="<?= $qvalue->question_id ?>"
                                                                        class="hidden_past_days form-control text-center pastDays_<?= $qvalue->question_id ?> daysCount number-only-input control-input past-day-input" 
                                                                        value="<?= $qvalue->past_days ?>" 
                                                                    >
                                                                    
                                                                    <button 
                                                                        type="button" 
                                                                        class="btn btn-secondary btn-pastDays-plus control-btn d-flex justify-content-center align-items-center" 
                                                                        data-question="<?= $qvalue->question_id ?>"
                                                                    >
                                                                        <i class="fa fa-plus" aria-hidden="true"></i>
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12 mt-3" style="display: flex; align-items: center;">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Future Days</label>
                                                                </div>
                                                                <div class="col-md-7 d-flex align-items-center">
                                                                    <button type="button" class="btn btn-secondary btn-futureDays-minus me-2 d-flex justify-content-center align-items-center control-btn" data-question="<?= $qvalue->question_id ?>">
                                                                        <i class="fa fa-minus" aria-hidden="true"></i>
                                                                    </button>

                                                                    <input type="text"
                                                                        id="hidden_future_days_value"
                                                                        name="future_days[<?= $qvalue->fvf_main_field_id ?>]" 
                                                                        value="<?= $qvalue->future_days ?>"
                                                                        class="hidden_future_days form-control text-center futureDays_<?= $qvalue->question_id ?> daysCount number-only-input control-input"
                                                                        >

                                                                    <butotn type="button" class="btn btn-secondary btn-futureDays-plus d-flex justify-content-center align-items-center control-btn" data-question="<?= $qvalue->question_id ?>">
                                                                        <i class="fa fa-plus" aria-hidden="true"></i>
                                                                    </button>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'Scoring') : ?>
                                                        <!-- #M0207@maulik@02072024 - score answer change textbox field type text to number -->
                                                        <div id="ScoringOption_<?= $qvalue->question_id ?>" class="Scoring">
                                                            <div id="ScoringDiv" class="row col-md-12 ml-2">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Min Score<span id="alert">*</span></label>
                                                                    <input class="form-control m-input" type="number" placeholder="Enter Min Score" name="scoring_min_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->scoring_min_range; ?>" required="">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Max Score<span id="alert">*</span></label>
                                                                    <input class="form-control m-input" type="number" placeholder="Enter Max Score" name="scoring_max_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->scoring_max_range; ?>" required="">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Step Range<span id="alert">*</span></label>
                                                                    <input class="form-control m-input" type="number" placeholder="Enter Step Range" name="scoring_step_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->scoring_step_range; ?>" required="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'Number') : ?>
                                                        <div id="NumberOption_<?= $qvalue->question_id ?>" class="Number">
                                                            <div id="NumberDiv" class="row col-md-12 ml-2">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Min Number</label>
                                                                    <input class="form-control m-input" type="number" placeholder="Enter Min Number" name="number_min_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->number_min_range; ?>" step="0.0001">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Max Number</label>
                                                                    <input class="form-control m-input" type="number" placeholder="Enter Max Number" name="number_max_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->number_max_range; ?>" step="0.0001">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group m-form__group row ml-3">
                                                                        <span>
                                                                            <input type="checkbox" name="is_remark_outrange[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_remark_outrange == 1) ? "checked" : ''; ?>> Is Remark Mandatory of Outrange
                                                                        </span>
                                                                        <!-- @kiran@23042025 - Feature - 382621 - Need a check to hide and show the NC task responsibility option in the number answer type - API -->
                                                                        <span>
                                                                            <input type="checkbox" name="is_outrange_nc_enabled[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_outrange_nc_enabled == 1) ? "checked" : ''; ?>> Is Outrange NC enabled
                                                                        </span>
                                                                        <!-- end -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <!-- @kiran@11042025 - 381899 - In pcro min and max weight of the selected SKU should be always visible while filling the audit. (Bluetooth answer type) - Admin & Api -->
                                                    <?php if ($qvalue->answer_type == 'Bluetooth') : ?>
                                                        <div id="BluetoothOption_<?= $qvalue->question_id ?>" class="Bluetooth">
                                                            <div id="BluetoothDiv" class="row col-md-12 ml-2">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Bluetooth Min Value</label>
                                                                    <input class="form-control m-input" type="number" placeholder="Enter Min Value" name="bluetooth_min_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->number_min_range; ?>" step="0.0001">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Bluetooth Max Value</label>
                                                                    <input class="form-control m-input" type="number" placeholder="Enter Max Value" name="bluetooth_max_range[<?= $qvalue->question_id ?>]" value="<?= $qvalue->number_max_range; ?>" step="0.0001">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                    <!-- End@kiran@11042025 -->

                                                    <!--@udit 17022024  attachment add

                                                    @Maulik 30-04-2024 Add multiple image upload limit -->
                                                    <?php if ($qvalue->answer_type == 'MultipleImage' || $qvalue->answer_type == 'Attachment') : ?>
                                                        <div id="MultipleImageOption_<?= $qvalue->question_id ?>" class="MultipleImage Attachment">


                                                            <?php if ($qvalue->answer_type == 'MultipleImage') {  ?>
                                                                <input type="hidden" class="modal_type" name="model_type[<?= $qvalue->fvf_main_field_id ?>]" value="MultipleImage">

                                                                <div id="MultipleImageDiv" class="row col-md-12">


                                                                    <input type="text" name="multi_imageupload_limit[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->multi_imageupload_limit; ?>" class="form-control" readonly>
                                                                    <input type="hidden" name="multi_imageupload_limit_hidden[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->multi_imageupload_limit; ?>" class="form-control multi_imageupload_limit_hidden" readonly>
                                                                    <a class="btn btn-secondary btn-minus-<?= $qvalue->question_id ?>" style="border-radius: 50%;" data-question="<?= $qvalue->fvf_main_field_id ?>"><i class="fa fa-minus" aria-hidden="true"></i></a>
                                                                    <a class="btn btn-secondary btn-plus-<?= $qvalue->question_id ?>" style="border-radius: 50%;" data-question="<?= $qvalue->fvf_main_field_id ?>"><i class="fa fa-plus" aria-hidden="true"></i></a>

                                                                </div>
                                                                <div style="margin-top: 10px;float: left;" class="inline-checkbox">

                                                                    <input type="hidden" class="is_multiimage_mandatory_required_hidden-<?= $qvalue->fvf_main_field_id ?>" name="is_multiimage_mandatory_required_hidden[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->is_multiimage_mandatory_required ? "1" : '0'; ?>">
                                                                    <span>Is Mandatory Required</span>&nbsp;<input type="checkbox" data-key="<?= $qvalue->fvf_main_field_id ?>" value="<?= $qvalue->is_multiimage_mandatory_required; ?>" name="is_multiimage_mandatory_required[<?= $qvalue->fvf_main_field_id ?>]" class="form-control dataFlag checkbox-round is_multiimage_mandatory_required" <?= ($qvalue->is_multiimage_mandatory_required) ? "checked" : ''; ?> style="width: 25px;height: 25px;">
                                                                </div>
                                                            <?php } else { ?>


                                                                <div id="MultipleImageDiv" class="row col-md-12">
                                                                    <!-- <input class="form-control m-input" type="text" placeholder="Multiple Image Upload Limit" name="multi_imageupload_limit[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->attachment_upload_limit; ?>"> -->
                                                                    <input type="hidden" class="modal_type" name="model_type[<?= $qvalue->fvf_main_field_id ?>]" value="Attachment">


                                                                    <input type="text" name="multi_imageupload_limit[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->attachment_upload_limit; ?>" class="form-control" readonly>
                                                                    <input type="hidden" name="multi_imageupload_limit_hidden[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->attachment_upload_limit; ?>" class="form-control multi_imageupload_limit_hidden" readonly>
                                                                    <a class="btn btn-secondary btn-minus-<?= $qvalue->question_id ?>" style="border-radius: 50%;" data-question="<?= $qvalue->fvf_main_field_id ?>"><i class="fa fa-minus" aria-hidden="true"></i></a>
                                                                    <a class="btn btn-secondary btn-plus-<?= $qvalue->question_id ?>" style="border-radius: 50%;" data-question="<?= $qvalue->fvf_main_field_id ?>"><i class="fa fa-plus" aria-hidden="true"></i></a>

                                                                </div>
                                                                <div style="margin-top: 10px;float: left;" class="inline-checkbox">

                                                                    <input type="hidden" class="is_multiimage_mandatory_required_hidden-<?= $qvalue->fvf_main_field_id ?>" name="is_multiimage_mandatory_required_hidden[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->is_attachment_mandatory_required ? "1" : '0'; ?>">
                                                                    <span>Is Mandatory Required</span>&nbsp;<input type="checkbox" data-key="<?= $qvalue->fvf_main_field_id ?>" value="<?= $qvalue->is_multiimage_mandatory_required; ?>" name="is_multiimage_mandatory_required[<?= $qvalue->fvf_main_field_id ?>]" class="form-control dataFlag checkbox-round is_multiimage_mandatory_required" <?= ($qvalue->is_attachment_mandatory_required) ? "checked" : ''; ?> style="width: 25px;height: 25px;">
                                                                </div>

                                                            <?php } ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <!-- End -->

                                                    <?php if ($qvalue->answer_type == 'Resource') : ?>
                                                        <div id="resourceOption_<?= $qvalue->question_id ?>" class="Resource">
                                                            <div class="form-group m-form__group row ml-3">
                                                                <label class="form-label">Resources</label>
                                                                <!-- @gunjan@07082024 - Add Select all option for Resources -->
                                                                <div class="fm_select_all_user"><input type="checkbox" class="checked_resource" data-id="<?php echo $qvalue->question_id; ?>">&nbsp;
                                                                    <span style="position: absolute;">Select All Resources</span>
                                                                </div>
                                                                <!-- @end -->

                                                                <select class="form-control m-select2" id="question_resources" name="question_resources[<?= $qvalue->question_id ?>][]" multiple="" style="width: 100%;">
                                                                    <!-- <option value="">---Select Resource---</option> -->

                                                                    <?php foreach ($resource_list as $key => $resvalue) {
                                                                        if (in_array($resvalue->location_id, explode(',', $qvalue->question_resources))) {
                                                                            $selected = "selected";
                                                                        } else {
                                                                            $selected = "";
                                                                        }
                                                                    ?>

                                                                        <option value="<?= $resvalue->location_id; ?>" <?= $selected; ?>><?= $resvalue->location_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'Material') : ?>
                                                        <div id="materialOption_<?= $qvalue->question_id ?>" class="Material">
                                                            <div class="form-group m-form__group row ml-3">
                                                                <input type="checkbox" name="is_value[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_value == 1) ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; Is value&nbsp;&nbsp;&nbsp;
                                                                <input type="checkbox" name="is_fetchqty_btn[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_fetchqty_btn == 1) ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; Is Fetch Qty Btn&nbsp;&nbsp;&nbsp;
                                                                <input type="checkbox" name="is_value_approval[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_value_approval == 1) ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; Is value approval&nbsp;&nbsp;&nbsp;
                                                                <div class="ml-2">
                                                                    <input type="radio" name="is_value_operation[<?= $qvalue->question_id ?>]" value="2" <?= ($qvalue->is_value_operation == 2) ? "checked" : ''; ?> style="width:18px;height: 18px;vertical-align: top;"> Plus
                                                                </div>
                                                                <div class="ml-2">
                                                                    <input type="radio" name="is_value_operation[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_value_operation == 1) ? "checked" : ''; ?> style="width:18px;height: 18px;vertical-align: top;"> Minus
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-form__group row ml-3">
                                                                <label class="form-label">Material</label>
                                                                <!-- @gunjan@07082024 - Add Select all option for Material -->
                                                                <div class="fm_select_all_user"><input type="checkbox" class="checked_material" data-id="<?= $qvalue->question_id ?>">&nbsp;
                                                                    <span style="position: absolute;">Select All Material</span>
                                                                </div>
                                                                <!-- @end -->
                                                                <select class="form-control m-select2" id="question_material" name="question_material[<?= $qvalue->question_id ?>][]" multiple="" style="width: 100%;">
                                                                    <!-- <option value="">---Select Material---</option> -->
                                                                    <?php foreach ($material_list as $mkey => $mvalue) {
                                                                        if (in_array($mvalue->materialsubsku_id, explode(',', $qvalue->question_material))) {
                                                                            $selected = "selected";
                                                                        } else {
                                                                            $selected = "";
                                                                        }
                                                                    ?>
                                                                        <option value="<?= $mvalue->materialsubsku_id; ?>" <?= $selected; ?>><?= $mvalue->material_sub_sku; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'sku') : ?>
                                                        <div id="skuOption_<?= $qvalue->question_id ?>" class="sku">
                                                            <div class="form-group m-form__group row ml-3">
                                                                <label class="form-label">SKU</label>
                                                                <!-- @gunjan@07082024 - Add Select all option for SKU -->
                                                                <div class="fm_select_all_user"><input type="checkbox" class="checked_sku" data-id="<?php echo $qvalue->question_id; ?>">&nbsp;
                                                                    <span style="position: absolute;">Select All SKU</span>
                                                                </div>
                                                                <!-- @end -->
                                                                <select class="form-control m-select2" id="question_sku" name="question_sku[<?= $qvalue->question_id ?>][]" multiple="" style="width: 100%;">
                                                                    <!-- <option value="">---Select SKU---</option> -->
                                                                    <?php foreach ($sku_list as $mkey => $mvalue) {
                                                                        if (in_array($mvalue->materialtype_id, explode(',', $qvalue->question_sku))) {
                                                                            $selected = "selected";
                                                                        } else {
                                                                            $selected = "";
                                                                        }
                                                                    ?>
                                                                        <option value="<?= $mvalue->materialtype_id; ?>" <?= $selected; ?>><?= $mvalue->material_type; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if ($qvalue->answer_type == 'QrBarCode') : ?>
                                                        <div id="qrCodeOption_<?= $qvalue->question_id ?>" class="QrBarCode qrCodeOptionClass">
                                                            <div class="form-group m-form__group row ml-3">
                                                                <input type="checkbox" name="is_qrcode_answer[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_qrcode_answer == 1) ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; Is Qrcode Answer&nbsp;&nbsp;&nbsp;
                                                            </div>
                                                            <!-- #vipin@10Apr2023 -->
                                                            <div class="form-group m-form__group row ml-3">
                                                                <input type="checkbox" name="is_qrcode_showalert[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_qrcode_showalert == 1) ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; Is Qrcode Alert&nbsp;&nbsp;&nbsp;
                                                            </div>

                                                            <div class="form-group m-form__group row ml-3">
                                                                <label class="form-label">Checksheet</label>
                                                                <select class="form-control m-select2 qr_linked_checksheets" id="qr_linked_checksheet_id" name="qr_linked_checksheet_id[<?= $qvalue->question_id ?>]" style="width: 100%;" onchange="return linkedChecksheetChanged(this)">
                                                                    <option value="">---Select Module---</option>
                                                                    <?php foreach ($qr_checklist as $ukey => $mvalue) {
                                                                        if ($qvalue->qr_linked_checksheet_id == $mvalue->fvf_main_form_id) {
                                                                            $selected = "selected";
                                                                        } else {
                                                                            $selected = "";
                                                                        }
                                                                    ?>
                                                                        <option value="<?= $mvalue->fvf_main_form_id; ?>" <?= $selected; ?>><?= $mvalue->fvf_main_form_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="form-group m-form__group row ml-3">
                                                                <label class="form-label">Questions</label>
                                                                <select class="form-control m-select2 qr_linked_questions" name="qr_linked_question_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                    <option value="">---Select Question---</option>
                                                                    <?php foreach ($qr_questions as $ukey => $mvalue) { ?>
                                                                        <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <!-- End -->
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php // #vipin@24Jan2024
                                                    if ($qvalue->answer_type == 'QrCode') :
                                                        $is_view_info_button = $this->db->get_where('form_via_form_main_field_configurations', array('question_id' => $qvalue->question_id, 'configuration_type' => 'is_view_info_button'))->row_array()['parameter_value'];
                                                    ?>
                                                        <div id="qrCode_<?= $qvalue->question_id ?>" class="QrCode qrCodeClass">

                                                            <div class="form-group m-form__group row ml-3">
                                                                QR Types:&emsp;&emsp;&emsp;

                                                                <input type="radio" name="qrcode_type[<?= $qvalue->question_id ?>]" value="" <?= ($qvalue->qrcode_type == '') ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; None&nbsp;&nbsp;&nbsp;

                                                                <input type="radio" name="qrcode_type[<?= $qvalue->question_id ?>]" value="resource" <?= ($qvalue->qrcode_type == 'resource') ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; Resource/Machine&nbsp;&nbsp;&nbsp;

                                                                <input type="radio" name="qrcode_type[<?= $qvalue->question_id ?>]" value="model" <?= ($qvalue->qrcode_type == 'model') ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; Model&nbsp;&nbsp;&nbsp;

                                                                <input type="radio" name="qrcode_type[<?= $qvalue->question_id ?>]" value="material" <?= ($qvalue->qrcode_type == 'material') ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; Material&nbsp;&nbsp;&nbsp;
                                                            </div>

                                                            <div class="form-group m-form__group row ml-3">
                                                                <input type="checkbox" name="is_view_info_button[<?= $qvalue->question_id ?>]" value="1" <?= ($is_view_info_button == 1) ? "checked" : ''; ?> style="height:20px;width: 20px;">&nbsp; Enable View-info button&nbsp;&nbsp;&nbsp;
                                                            </div>
                                                            <!-- End -->
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'User') : ?>
                                                        <div id="userOption_<?= $qvalue->question_id ?>" class="User">
                                                            <div class="form-group m-form__group row ml-3">
                                                                <label class="form-label">User</label>
                                                                <!-- @gunjan@06082024 - Add Select all option for Resources -->
                                                                <div class="fm_select_all_user"><input type="checkbox" class="checked_user" data-id="<?php echo $qvalue->question_id; ?>">&nbsp;
                                                                    <span style="position: absolute;">Select All Users</span>
                                                                </div>
                                                                <!-- @end -->
                                                                <select class="form-control m-select2" id="question_user" name="question_user[<?= $qvalue->question_id ?>][]" multiple="" style="width: 100%;">
                                                                    <!-- <option value="">---Select User---</option> -->
                                                                    <!-- <option value="select_all">Select all</option> -->
                                                                    <?php foreach ($company_user_list as $ukey => $uvalue) {
                                                                        if (in_array($uvalue->user_id, explode(',', $qvalue->question_user))) {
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
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'Api') : ?>
                                                        <div id="apiOption_<?= $qvalue->question_id ?>" class="Api">
                                                            <div class="row col-md-12">
                                                                <div class="col-md-12">
                                                                    <label class="form-label">Api URL<span id="alert">*</span></label>
                                                                    <!-- @maulik@20032025 ## use htmlspecialchars function in api url -->
                                                                    <input class="form-control m-input" type="text" placeholder="" name="api_url[<?= $qvalue->question_id ?>]" value="<?php echo htmlspecialchars($qvalue->api_url, ENT_QUOTES, 'UTF-8'); ?>" required="">
                                                                    <button type="button" class="btn btn-success mt-2 mb-3" onclick="return fetchApiData(this)">Fetch Data</button>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="1" <?= $qvalue->api_view_type == 1 ? 'checked' : ''; ?> style="width: 16px;height: 16px;">&nbsp;Dropdown&nbsp;&nbsp;
                                                                    <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="2" <?= $qvalue->api_view_type == 2 ? 'checked' : ''; ?> style="width: 16px;height: 16px;">&nbsp;Qrcode&nbsp;&nbsp;
                                                                    <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="3" <?= $qvalue->api_view_type == 3 ? 'checked' : ''; ?> style="width: 16px;height: 16px;">&nbsp;Barcode&nbsp;&nbsp;
                                                                    <input type="radio" name="api_view_type[<?= $qvalue->question_id ?>]" value="4" <?= $qvalue->api_view_type == 4 ? 'checked' : ''; ?> style="width: 16px;height: 16px;">&nbsp;Textbox&nbsp;&nbsp;
                                                                </div>
                                                                <div class="col-md-12 mt-2">
                                                                    <label class="form-label">Parameter<span id="alert">*</span></label>
                                                                    <select class="form-control m-select2" name="api_param_name[<?= $qvalue->question_id ?>]" id="api_param_name" style="width: 100%;">
                                                                        <option value="<?= $qvalue->api_param_name; ?>" selected><?= $qvalue->api_param_name; ?></option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-12 mt-2">
                                                                    <label class="form-label">Parameters</label>
                                                                    <select class="form-control m-select2" name="api_parameters[<?= $qvalue->question_id ?>][]" id="api_parameters" style="width: 100%;" multiple="">
                                                                        <?php
                                                                        if ($qvalue->api_parameters) :
                                                                            $ex_api_parameters = explode(',', $qvalue->api_parameters);
                                                                            foreach ($ex_api_parameters as $keyapi => $section_data_apiparam) :
                                                                        ?>
                                                                                <option value="<?= $section_data_apiparam; ?>" selected><?= $section_data_apiparam; ?></option>
                                                                        <?php endforeach;
                                                                        endif; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'Linked') : ?>
                                                        <div id="linkedOption_<?= $qvalue->question_id ?>" class="Linked linkedOptionClass">
                                                            <div class="row col-md-12">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Modules</label>
                                                                    <select
                                                                        class="form-control m-select2 linked_modules linked_answer_type"
                                                                        name="linked_module_id[<?= $qvalue->question_id ?>]"
                                                                        style="width: 100%;"
                                                                        onchange="return linkedModulesChanged(this)"
                                                                        id="linked-module-<?= $qvalue->question_id ?>">
                                                                        <option value="">---Select Module---</option>
                                                                        <?php foreach ($fvf_modules as $ukey => $mvalue) {
                                                                            if ($qvalue->linked_module_id == $mvalue->module_id) {
                                                                                $selected = "selected";
                                                                            } else {
                                                                                $selected = "";
                                                                            }
                                                                        ?>
                                                                            <option value="<?= $mvalue->module_id; ?>" <?= $selected; ?>><?= $mvalue->module_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <!-- @19022025 uditprajapati  -->
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Checksheets</label>
                                                                    <select
                                                                        class="form-control m-select2 linked_checksheets"
                                                                        name="linked_checksheet_id[<?= $qvalue->question_id ?>]"
                                                                        style="width: 100%;">
                                                                        <option value="">---Select Checksheet---</option>
                                                                        <?php foreach ($forms as $ukey => $mvalue) { ?>
                                                                            <option value="<?= $mvalue->fvf_main_form_id; ?>" selected><?= $mvalue->fvf_main_form_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Questions</label>
                                                                    <select class="form-control m-select2 linked_questions" name="linked_question_id[<?= $qvalue->question_id ?>][]" multiple style="width: 100%;">
                                                                        <option value="">---Select Question---</option>
                                                                        <?php foreach ($questions as $ukey => $mvalue) { ?>
                                                                            <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4 mt-2">
                                                                    <label class="form-label">Range</label>
                                                                    <select class="form-control m-select2 linked_ranges" name="linked_range_type[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                        <option value="all" <?= $qvalue->linked_range_type == 'all' ? 'selected' : ''; ?>>All</option>
                                                                        <option value="today" <?= $qvalue->linked_range_type == 'today' ? 'selected' : ''; ?>>Today's</option>
                                                                        <option value="week" <?= $qvalue->linked_range_type == 'week' ? 'selected' : ''; ?>>Week</option>
                                                                        <option value="month" <?= $qvalue->linked_range_type == 'month' ? 'selected' : ''; ?>>Month</option>
                                                                        <option value="latest" <?= $qvalue->linked_range_type == 'latest' ? 'selected' : ''; ?>>Latest</option>
                                                                    </select>
                                                                </div>
                                                                
                                                                <!-- //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing. -->
                                                                <div class="col-md-4 mt-5">
                                                                    <span>
                                                                        <input type="checkbox" name="is_sku_reference_field[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_sku_reference_field == 1) ? "checked" : ''; ?>> Is SKU reference Question
                                                                    </span>
                                                                </div>
                                                                <!-- end -->

                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($qvalue->answer_type == 'SpecialBarcode') : ?>
                                                        <div id="specialBarcodeOption_<?= $qvalue->question_id ?>" class="SpecialBarcode specialBarcodeOptionClass">
                                                            <div class="row col-md-12">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Modules</label>
                                                                    <select class="form-control m-select2 special_barcode_modules" name="special_barcode_module_id[<?= $qvalue->question_id ?>]" style="width: 100%;" onchange="return specialBarcodeModulesChanged(this)">
                                                                        <option value="">---Select Module---</option>
                                                                        <?php foreach ($fvf_modules as $ukey => $mvalue) {
                                                                            if ($qvalue->special_barcode_module_id == $mvalue->module_id) {
                                                                                $selected = "selected";
                                                                            } else {
                                                                                $selected = "";
                                                                            }
                                                                        ?>
                                                                            <option value="<?= $mvalue->module_id; ?>" <?= $selected; ?>><?= $mvalue->module_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Checksheets</label>
                                                                    <select class="form-control m-select2 special_barcode_checksheets" name="special_barcode_checksheet_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                        <option value="">---Select Checksheet---</option>
                                                                        <?php foreach ($special_barcode_forms as $ukey => $mvalue) { ?>
                                                                            <option value="<?= $mvalue->fvf_main_form_id; ?>" selected><?= $mvalue->fvf_main_form_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Questions</label>
                                                                    <select class="form-control m-select2 special_barcode_questions" name="special_barcode_question_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                        <option value="">---Select Question---</option>
                                                                        <?php foreach ($special_barcode_questions as $ukey => $mvalue) { ?>
                                                                            <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4 mt-2">
                                                                    <label class="form-label">Parameters</label>
                                                                    <select class="form-control m-select2 special_barcode_parameters" name="special_barcode_parameters[<?= $qvalue->question_id ?>][]" style="width: 100%;" multiple>
                                                                        <option value="">---Select Parameters---</option>
                                                                        <?php foreach ($special_barcode_parameters as $ukey => $mvalue) { ?>
                                                                            <option value="<?= $mvalue->fvf_main_field_id; ?>" selected><?= $mvalue->fvf_main_field_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <!-- @Maulik 23-04-2024 textbox answer type capital letters -->
                                                    <?php if ($qvalue->answer_type == 'Textbox') : ?>
                                                        <div id="TextboxOption_<?= $qvalue->question_id ?>" class="Textbox" style="width:100%;">
                                                            <input id="hidden_type_setting_value" class="hidden_settings_value" type="hidden" name="type_settings_value[<?= $qvalue->fvf_main_field_id ?>]" value="<?= $qvalue->type_settings ?>">
                                                            <div class="row col-md-12">
                                                                <textarea id="textbox_setting_<?= $qvalue->question_id ?>" data-question="<?= $qvalue->question_id ?>" placeholder="Preview" class="type-setting" disabled></textarea>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                    <!-- end -->

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="questionInformationPopup">
                                        <div class="quesInfoModal">
                                            <div class="modal-content">
                                                <div>
                                                    <span class="close" style="float: left; text-shadow: none; color: #fff;"><a class="btn btn-success">Save</a> </span>
                                                    <span class="close pl-2" style="float: left;"><a class="btn btn-secondary">Back</a> </span>
                                                </div>
                                                <hr />
                                                <div class="modalBodyContent">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="m-portlet__body">
                                                                <nav>
                                                                    <div class="nav nav-pills" id="nav-tab" role="tablist">
                                                                        <a class="nav-item nav-link active" id="nav-settings-tab" data-toggle="tab" href="#nav-settings<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-settings" tag aria-selected="false">Check Control</a>
                                                                        <a class="nav-item nav-link" id="nav-flags-tab" data-toggle="tab" href="#nav-flags<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-flags" aria-selected="false">Flags</a>
                                                                        <a class="nav-item nav-link" id="nav-formula-tab" data-toggle="tab" href="#nav-formula<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-formula" aria-selected="false">Formula</a>
                                                                        <a class="nav-item nav-link" id="nav-tag-tab" data-toggle="tab" href="#nav-tag<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-tag" tag aria-selected="false">Tags & Approvers</a>
                                                                        <a class="nav-item nav-link" id="nav-question-info-tab" data-toggle="tab" href="#nav-question-info<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-question-info" aria-selected="true">Question Info</a>
                                                                        <a class="nav-item nav-link" id="nav-drilldown-tab" data-toggle="tab" href="#nav-drilldown<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-drilldown" aria-selected="true" style="display:<?= $aPIDataTabStyle; ?>">API Data</a>
                                                                    </div>
                                                                </nav>
                                                                <div class="tab-content" id="nav-tabContent">
                                                                    <div class="tab-pane fade show active" id="nav-settings<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-settings-tab">
                                                                        <div class="form-group m-form__group row pl-3">
                                                                            <label>Select Nc Types : </label>
                                                                        </div>

                                                                        <div class="form-group m-form__group row pl-0">
                                                                            <div class="col-md-3">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_displayIn_lesserEqual[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->displayInlesserEqual == 1) ? "checked" : ''; ?>>
                                                                                    <span class="round-slider"></span>
                                                                                </label>
                                                                                &nbsp; Enable <=&nbsp;&nbsp;&nbsp; </div>

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_displayIn_greaterEqual[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->displayIngreaterEqual == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Enable >=&nbsp;&nbsp;&nbsp;
                                                                                    </div>

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_displayIn_QR[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_displayIn_QR == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Display In-QR&nbsp;&nbsp;&nbsp;
                                                                                    </div>



                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_critical_point_mapping[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_critical_point_mapping == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                                                                                    </div>


                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_countermeasure_required[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_countermeasure_required == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Countermeasure Show&nbsp;&nbsp;&nbsp;
                                                                                    </div>



                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_targetdate_required[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_targetdate_required == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Targetdate Show&nbsp;&nbsp;&nbsp;
                                                                                    </div>


                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="show_external_view_flag[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->show_external_view_flag == 1) ? "checked" : ''; ?> class="show_external_view_flag">
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Show external view &nbsp;&nbsp;&nbsp;
                                                                                    </div>

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_camera_only[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_camera_only == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Allow Camera Only &nbsp;&nbsp;&nbsp;
                                                                                    </div>


                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_autofill_answer[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_autofill_answer == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Autofill Answer&nbsp;&nbsp;&nbsp;
                                                                                    </div>



                                                                                    <?php if ($mainform_data->is_hira_checksheet) : ?>
                                                                                        <div class="col-md-3">
                                                                                            <label class="round-switch">
                                                                                                <input type="checkbox" name="is_concern_question[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_concern_question == 1) ? "checked" : ''; ?> id="is_concern_question">
                                                                                                <span class="round-slider"></span>
                                                                                            </label>
                                                                                            &nbsp; Is Concern Question &nbsp;&nbsp;&nbsp;
                                                                                        </div>

                                                                                        <div class="col-md-3">
                                                                                            <label class="round-switch">
                                                                                                <input type="checkbox" name="is_rpn_question[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_rpn_question == 1) ? "checked" : ''; ?> id="is_rpn_question">
                                                                                                <span class="round-slider"></span>
                                                                                            </label>
                                                                                            &nbsp; Is RPN Question &nbsp;&nbsp;&nbsp;
                                                                                        </div>
                                                                                    <?php endif; ?>

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <!-- on change removed @mitesh@20052025 -->
                                                                                            <!-- <input type="checkbox" id="is_info_display_view_<?= $qvalue->question_id ?>" onchange="displayCheckbox('<?= $qvalue->question_id ?>')" name="is_info_display_view[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_info_display_view == 1) ? "checked" : ''; ?>> -->
                                                                                            <input type="checkbox" id="is_info_display_view_<?= $qvalue->question_id ?>" name="is_info_display_view[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_info_display_view == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Display Info In Question&nbsp;&nbsp;&nbsp;
                                                                                    </div>

                                                                                    <span class="col-md-3" id="is_submit_onselect_<?= $qvalue->question_id ?>" style="<?= ($qvalue->answer_type != 'Radio') ? 'display: none' : ''; ?>;">
                                                                                        <div>
                                                                                            <label class="round-switch">
                                                                                                <input type="checkbox" name="is_submit_onselect[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_submit_onselect == 1) ? "checked" : ''; ?>>
                                                                                                <span class="round-slider"></span>
                                                                                            </label>
                                                                                            &nbsp; Is Submit Onselect
                                                                                        </div>
                                                                                    </span>

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="image_attachment[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->image_attachment == 1) ? "checked" : ''; ?> id="image_attachment">
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Enable Image Attachment
                                                                                    </div>

                                                                                    <span class="mandatory_image col-md-3" <?= (isset($qvalue) && $qvalue->image_attachment == 1) ? 'style="display: block;"' : 'style="display: none;"' ?>>
                                                                                        <div>
                                                                                            <label class="round-switch">
                                                                                                <input type="checkbox" name="image_attachment_mandatory[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->image_attachment_mandatory == 1) ? "checked" : ''; ?>>
                                                                                                <span class="round-slider"></span>
                                                                                            </label>
                                                                                            &nbsp; Image Attachment Mandatory
                                                                                        </div>
                                                                                    </span>
                                                                                    <div class="col-md-3"><!-- @shraddha#06062024- do change in class -->
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_hide_question[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_hide_question == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Is hide question (Dynamic calculation)
                                                                                    </div>
                                                                                    <!-- @shraddha#06062024- add new block -->
                                                                                    <?php if ($mainform_data->is_informationform == 1) { ?>
                                                                                        <div class="col-md-3">
                                                                                            <label class="round-switch">
                                                                                                <input type="checkbox" name="is_information_node_qn[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_information_node_qn == 1) ? "checked" : ''; ?>>
                                                                                                <span class="round-slider"></span>
                                                                                            </label>
                                                                                            &nbsp; Append Workflow Name
                                                                                        </div>
                                                                                    <?php } ?>
                                                                                    <!-- @end-shraddha code -->
                                                                                    
                                                                                    <!-- @kiran@16042025- Date Auto select based on flag-->
                                                                                    <div class="col-md-3" id="is_defaultdate_selected_<?= $qvalue->question_id ?>" style="<?= ($qvalue->answer_type != 'Date') ? 'display: none' : ''; ?>;">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_defaultdate_selected[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_defaultdate_selected == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Default Date Auto-Selected
                                                                                    </div>
                                                                                    <!-- end@kiran -->

                                                                            </div>
                                                                            <!-- Show this while external view is enable -->
                                                                            <div class="form-group m-form__group row externalViewOptions" style="<?= ($qvalue->show_external_view_flag == 1) ? '' : 'display: none;' ?> padding-left: 24px;">
                                                                                <div class="row form-group m-form__group row pl-0" style="border: 1px solid #ccc; border-radius: 0.30rem;">

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_question_remark[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_answer_remark == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Remark&nbsp;&nbsp;&nbsp;
                                                                                    </div>

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_answer_remark_required[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_answer_remark_required == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Remark Mandatory&nbsp;&nbsp;&nbsp;
                                                                                    </div>

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_question_nc[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_nc_flag == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; NC &nbsp;&nbsp;&nbsp;
                                                                                    </div>


                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_na[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_na == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; NA &nbsp;&nbsp;&nbsp;
                                                                                    </div>

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_question_improvement[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_improvement == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Improvement &nbsp;&nbsp;&nbsp;
                                                                                    </div>

                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_question_rnc[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_rnc == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; RNC&nbsp;&nbsp;&nbsp;
                                                                                    </div>
                                                                                    <div class="col-md-3">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_task_completion_image_required[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_task_completion_image_required == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                                                                                    </div>

                                                                                    <div class="col-md-6">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_dynamic_completion_date[<?= $qvalue->question_id ?>]" value="1" <?= ($qvalue->is_dynamic_completion_date == 1) ? "checked" : ''; ?>><span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;
                                                                                    </div>
                                                                                    <!-- number value edit mode @Maulik@11062024 -->
                                                                                    <div class="col-md-6 row" style="padding-left: 30px;"><!--  @shraddha- commented by shraddha -->
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" class="isNumberVal" name="is_number_value[<?= $qvalue->question_id ?>]" id="numberValue_<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_number_value != 0) ? "checked" : ''; ?> />
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Number Value&nbsp;&nbsp;&nbsp;
                                                                                        <div class="alphaNumericVal" id="alphaNumeric_<?= $qvalue->question_id ?>" style="<?php if ($qvalue->is_number_value == 0) {
                                                                                                                                                                                echo 'display:none;';
                                                                                                                                                                            } ?>">
                                                                                            <input type="radio" name="is_number_val<?= $qvalue->question_id ?>" id="value<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->is_number_value == 1) ? "checked" : 'checked'; ?> style="scale:1.3" />&nbsp; Value&nbsp;&nbsp;&nbsp;<!-- default checked -->
                                                                                            <input type="radio" name="is_number_val<?= $qvalue->question_id ?>" id="alpha_numeric<?= $qvalue->question_id ?>" value="2" <?= ($qvalue->is_number_value == 2) ? "checked" : ''; ?> style="scale:1.3">&nbsp; Alpha Numeric&nbsp;&nbsp;&nbsp;
                                                                                        </div>
                                                                                    </div>

                                                                                    <!-- enable attachment edit mode @Maulik@11062024 -->
                                                                                    <div class="col-md-6 row" style="padding-left: 30px;">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" class="enableAttachment" name="enable_attachment[<?= $qvalue->question_id ?>]" id="enableAttachment_<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->enable_attachment != 0) ? "checked" : ''; ?> />
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Enable Attachment&nbsp;&nbsp;&nbsp;
                                                                                        <div class="emageAttachmentVal" id="enable_attachment<?= $qvalue->question_id ?>" style="<?php if ($qvalue->enable_attachment == 0) {
                                                                                                                                                                                        echo 'display:none;';
                                                                                                                                                                                    } ?>">
                                                                                            <input type="radio" name="enable_attachment_val<?= $qvalue->question_id ?>" id="mendatory<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->enable_attachment == 1) ? "checked" : 'checked'; ?> style="scale:1.3" />&nbsp; Mandatory&nbsp;&nbsp;&nbsp;<!-- default checked -->
                                                                                            <input type="radio" name="enable_attachment_val<?= $qvalue->question_id ?>" id="non_mendatory<?= $qvalue->question_id ?>" value="2" <?= ($qvalue->enable_attachment == 2) ? "checked" : ''; ?> style="scale:1.3">&nbsp; Non Mandatory&nbsp;&nbsp;&nbsp;
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <!-- end -->
                                                                        </div>
                                                                        <div class="tab-pane fade" id="nav-flags<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-flags-tab">
                                                                            <div class="form-group m-form__group row">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Maximum Question Number
                                                                                </label>
                                                                                <input class="form-control m-input" type="number" value="<?= isset($qvalue) ? $qvalue->fvf_max_question_number : ''; ?>" name="fvf_max_question_number[<?= $qvalue->question_id ?>]">
                                                                            </div>
                                                                            <div class="form-group m-form__group row">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Local Image Directory
                                                                                    <label class="round-switch mb-0">
                                                                                        <input type="checkbox" name="is_local_directory[<?= $qvalue->question_id ?>]" value="1" <?= $qvalue->is_local_directory ? 'checked' : ''; ?>>
                                                                                        <span class="round-slider"></span>
                                                                                    </label>
                                                                                </label>
                                                                                <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->local_directory_path : ''; ?>" name="local_directory_path[<?= $qvalue->question_id ?>]">
                                                                            </div>

                                                                            <div class="form-group m-form__group row">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Question Image
                                                                                </label>
                                                                                <?php if (empty($qvalue->fvf_main_field_image)) {
                                                                                    $is_display = 'display:none;';
                                                                                } else {
                                                                                    $is_display = 'display:block;';
                                                                                } ?>
                                                                                <span style="margin-left: 80%;<?= $is_display ?>" id="removeImageIcon<?= $qvalue->question_id ?>"><a href="#" onclick="removeImage('<?= $qvalue->fvf_main_field_image ?>','<?= $qvalue->question_id ?>')">Remove Image</a></span>
                                                                                <input class="form-control m-input" type="file" value="" accept="image/png, image/jpeg, image/jpg" name="question_image[<?= $qvalue->question_id ?>]" onchange="readImageUpload1(this,<?= $qvalue->question_id ?>);" id="questionInfoImage<?= $qvalue->question_id ?>">
                                                                                <img id="imagepreview<?= $qvalue->question_id ?>" src="" alt="" />

                                                                                <?php if (isset($qvalue) && $qvalue->fvf_main_field_image != "") {
                                                                                    $question_image = site_url() . FVF_QUESTION_IMAGE_PATH . $qvalue->fvf_main_field_image;
                                                                                    if ($question_image) {
                                                                                ?>
                                                                                        <input type="hidden" name="existing_question_image[<?= $qvalue->question_id ?>]" value="<?= $qvalue->fvf_main_field_image; ?>">
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                    <img id="questionInfoImageSave<?= $qvalue->question_id ?>" style="border: 1px solid black;" src="<?= $question_image; ?>" width="100" height="100">
                                                                                <?php } ?>
                                                                            </div>

                                                                            <?php // add question video #vipin@20may2023 
                                                                            ?>
                                                                            <div class="form-group m-form__group row">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Question Video
                                                                                </label>
                                                                                <?php
                                                                                $is_display_v = '';
                                                                                if (empty($qvalue->fvf_main_field_video)) {
                                                                                    $is_display_v = 'display:none;';
                                                                                } ?>
                                                                                <span style="margin-left: 79%;<?= $is_display_v ?>" id="removeVideoIcon<?= $qvalue->question_id ?>"><a href="#" onclick="removeVideo('<?= $qvalue->fvf_main_field_video ?>','<?= $qvalue->question_id ?>')">Remove Video</a></span>
                                                                                <input class="form-control m-input" accept="video/mp4,video/x-m4v,video/*" type="file" value="" name="question_video[<?= $qvalue->question_id ?>]" onchange="readVideoUpload(event,<?= $qvalue->question_id ?>);" id="questionInfoVideo<?= $qvalue->question_id ?>">
                                                                                <!-- <img id="videopreview" src="" alt=""  /> -->
                                                                                <?php $cond = 'style="display:none;"';
                                                                                if (isset($qvalue) && $qvalue->fvf_main_field_video != "") {
                                                                                    $question_video = site_url() . 'uploads/form_via_form/question_video/' . $qvalue->fvf_main_field_video;
                                                                                    $cond = 'src="' . $question_video . '"';
                                                                                ?>
                                                                                    <input type="hidden" name="existing_question_video[<?= $qvalue->question_id ?>]" value="<?= $qvalue->fvf_main_field_video; ?>">
                                                                                <?php
                                                                                } ?>
                                                                                <video <?= $cond; ?> id="videopreview<?= $qvalue->question_id ?>" controls height="300" width="400"></video>
                                                                            </div>

                                                                            <?php // add question pdf #vipin@22june2023 
                                                                            ?>
                                                                            <div class="form-group m-form__group row">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Question PDF
                                                                                </label>
                                                                                <?php $is_display_p = '';
                                                                                if (empty($qvalue->fvf_main_field_pdf)) {
                                                                                    $is_display_p = 'display:none;';
                                                                                } ?>
                                                                                <span style="margin-left: 79%;<?= $is_display_p ?>" id="removePDFIcon<?= $qvalue->question_id ?>"><a href="#" onclick="removePDF('<?= $qvalue->fvf_main_field_pdf ?>','<?= $qvalue->question_id ?>')">Remove PDF</a></span>
                                                                                <input class="form-control m-input" accept="application/pdf" type="file" value="" name="question_pdf[<?= $qvalue->question_id ?>]" onchange="readPDFUpload(event,<?= $qvalue->question_id ?>);" id="questionInfoPDF<?= $qvalue->question_id ?>">

                                                                                <?php $cond_p = 'style="display:none;"';
                                                                                if (isset($qvalue) && $qvalue->fvf_main_field_pdf != "") {
                                                                                    $question_pdf = site_url() . 'uploads/form_via_form/question_pdf/' . $qvalue->fvf_main_field_pdf;
                                                                                    $cond_p = 'src="' . $question_pdf . '"';
                                                                                ?>
                                                                                    <input type="hidden" name="existing_question_pdf[<?= $qvalue->question_id ?>]" value="<?= $qvalue->fvf_main_field_pdf; ?>">
                                                                                <?php
                                                                                } ?>
                                                                                <embed <?= $cond_p; ?> type="application/pdf" height="700px" width="500" id="pdfpreview<?= $qvalue->question_id ?>">
                                                                            </div>

                                                                            <div class="form-group m-form__group row">
                                                                                <label>ESG Report Flags</label>
                                                                                <select class="form-control flagDrp" name="esg_report_flag[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                                    <option value="">Select Flag</option>
                                                                                    <?php foreach ($flags as $flg => $flg_vl) : ?>
                                                                                        <option value="<?= $flg; ?>" <?= $qvalue->esg_report_flag == $flg ? 'selected' : ''; ?>><?= $flg_vl; ?></option>
                                                                                    <?php endforeach; ?>
                                                                                </select>
                                                                            </div>

                                                                            <div class="form-group m-form__group row">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    NC Label
                                                                                </label>
                                                                                <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_nc_name : 'NC'; ?>" name="question_nc[<?= $qvalue->question_id ?>]">
                                                                            </div>
                                                                            <!-- @shraddha@15062024 - add new field Number Value --->
                                                                            <div class="form-group m-form__group row">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Number Value
                                                                                </label>
                                                                                <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->number_value_label : ''; ?>" name="number_value_label[<?= $qvalue->question_id ?>]">
                                                                            </div>
                                                                            <!-- end shraddha code --->

                                                                            <!-- @kiran@03072025#feature_answer_remark_label -->
                                                                            <div class="form-group m-form__group row">
                                                                                <label class="form-label">
                                                                                    Answer Remark Label
                                                                                </label>
                                                                                <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->answer_remark_label : ''; ?>" name="answer_remark_label[<?= $qvalue->question_id ?>]">
                                                                            </div>
                                                                            <!-- @kiran@03072025#feature_answer_remark_label -->

                                                                        </div>

                                                                        <div class="tab-pane fade" id="nav-formula<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-formula-tab">
                                                                            <div class="form-group m-form__group row">
                                                                                <label>Answer Formula : <span>(Example : <strong>({questionid} + {question_id}) * 100</strong> )</span></label>
                                                                                <input class="form-control m-input" type="text" value="<?= $qvalue->esg_answer_formula; ?>" name="esg_answer_formula[<?= $qvalue->question_id ?>]">
                                                                            </div>

                                                                            <!-- Energy report -->
                                                                            <hr>
                                                                            <div class="form-group m-form__group row">
                                                                                <label>Energy Consumption Formula</label>
                                                                                <div style="width:100%;">
                                                                                    <span>Notes) : Possible Formula : A as Today reading B as Yesterday reading</span>
                                                                                    <ul>
                                                                                        <li>(A - B) * 20000</li>
                                                                                        <li>(A) * 20000</li>
                                                                                        <li>(B) * 20000</li>
                                                                                        <li>Leave blank for today reading</li>
                                                                                    </ul>
                                                                                </div>
                                                                                <input class="form-control m-input" type="text" value="<?= $qvalue->is_energy_consumption_formula; ?>" name="is_energy_consumption_formula[<?= $qvalue->question_id ?>]">
                                                                            </div>
                                                                            <div class="form-group m-form__group row">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" class="checkbox_sizecls" name="is_energy_difference_report[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_energy_difference_report == 1) ? "checked" : ''; ?>>
                                                                                    <span class="round-slider"></span>
                                                                                </label>
                                                                                &nbsp; Is Energy Difference&nbsp;&nbsp;&nbsp;
                                                                            </div>
                                                                            <!-- end -->
                                                                        </div>

                                                                        <div class="tab-pane fade" id="nav-tag<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-tag-tab">
                                                                            <div class="form-group m-form__group row">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Tag Name
                                                                                </label>

                                                                                <select class="form-control my_global_tag_id" id="global_tag_id" name="global_tag_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                                    <option value="">---Select Tag---</option>
                                                                                    <option value="0">No Tag</option> <!-- @maulik@18102024 - ## add option to unselect tag  -->
                                                                                    <?php
                                                                                    //Tag Edited
                                                                                    if ($qvalue->global_tag_id) {
                                                                                        $tag_data = $this->Sitefunction->getIdWiseData("global_tags", "global_tag_id", $qvalue->global_tag_id);
                                                                                        if ($tag_data) {
                                                                                            echo '<option value="' . $tag_data->global_tag_id . '" selected>' . $tag_data->global_tag_name . '</option>';
                                                                                        }
                                                                                    }
                                                                                    ?>
                                                                                    <?php
                                                                                    foreach ($globaltag_list as $key => $tvalue) {
                                                                                    ?>
                                                                                        <option value="<?= $tvalue->global_tag_id; ?>" <?= isset($qvalue) && $qvalue->global_tag_id == $tvalue->global_tag_id ? 'selected' : ''; ?>><?= $tvalue->global_tag_name; ?></option>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </div>
                                                                            <!-- @kiran@10012025#questionncapprovers -->
                                                                            <div class="form-group m-form__group row">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    NC approvers
                                                                                </label>
                                                                                <select class="form-control question_nc_approvers_cls" id="question_nc_approvers" name="question_nc_approvers[<?= $qvalue->question_id ?>][]" style="width: 100%;" multiple>
                                                                                    <option value="">---Select Approvers---</option>
                                                                                    <?php
                                                                                    foreach ($ncapprovers as $key => $value) {
                                                                                        $ncapproversEx = $qvalue->question_nc_approvers ? explode(',', $qvalue->question_nc_approvers) : [];
                                                                                    ?>
                                                                                        <option value="<?= $value->user_id; ?>" <?= in_array($value->user_id, $ncapproversEx) ? 'selected' : ''; ?>><?= $value->name; ?></option>
                                                                                    <?php } ?>
                                                                                </select>
                                                                            </div>
                                                                            <!-- end@kiran -->

                                                                        </div>
                                                                        <div class="tab-pane fade" id="nav-question-info<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-question-info-tab">
                                                                            <!-- @maulik@12-11-2024 ##-question-prefix -->
                                                                            <div class="row col-md-12" style="margin: 2px;padding: 13px;margin-bottom: 17px;border: 1px solid #ccc;">
                                                                                <div class="col-md-12 mb-3">
                                                                                    <label class="form-label" for="question-prefix">Question Prefix</label>
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->question_prefix : ''; ?>" name="question_prefix[<?= $qvalue->question_id ?>]" placeholder="Enter Prefix ##">
                                                                                </div>
                                                                            </div>
                                                                            <!-- end -->
                                                                            <div class="row col-md-12" style="margin: 2px;padding: 13px;margin-bottom: 17px;border: 1px solid #ccc;">
                                                                                <div class="col-md-6 mb-3">
                                                                                    <?php $jsonString = $qvalue->is_question_json; // is_question_json in json string
                                                                                    $data = json_decode($jsonString, true); // Decode JSON string 
                                                                                    //echo "<pre>";print_r($data); 
                                                                                    //print_r($data['info1']['flag']); 
                                                                                    ?>

                                                                                    <label for="example-email-input" class="form-label" style="float:left;">
                                                                                        Question Information
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Information2-->
                                                                                    <input type="checkbox" style="float:left;margin-left:20px;" id="informationCheckbox1_<?= $qvalue->question_id ?>" name="informationCheckbox1[<?= $qvalue->question_id ?>]" <?= isset($data['info1']['flag']) && $data['info1']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->
                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <!-- <label class="form-label">Select color</label> -->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="informationTextColor1[<?= $qvalue->question_id ?>]" value="<?= isset($data['info1']['color']) ? $data['info1']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info : ''; ?>" name="question_info[<?= $qvalue->question_id ?>]">

                                                                                </div>
                                                                                <div class="col-md-6 mb-3">
                                                                                    <label for="example-email-input" class="form-label" style="float:left;">
                                                                                        Question Information 2
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Information2-->
                                                                                    <input type="checkbox" style="float:left;margin-left:20px;" id="informationCheckbox2_<?= $qvalue->question_id ?>" name="informationCheckbox2[<?= $qvalue->question_id ?>]" <?= isset($data['info2']['flag']) && $data['info2']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->

                                                                                    <!--@gunjan@12072024-Add color option for Question Information2-->
                                                                                    <!-- <label class="form-label">Select color</label> -->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="informationTextColor2[<?= $qvalue->question_id ?>]" value="<?= isset($data['info2']['color']) ? $data['info2']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info2 : ''; ?>" name="question_info_2[<?= $qvalue->question_id ?>]">
                                                                                </div>
                                                                                <div class="col-md-6 mb-3">
                                                                                    <label for="example-email-input" class="form-label" style="float:left;">
                                                                                        Question Information 3
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Information3-->
                                                                                    <input type="checkbox" style="margin-left:20px;float:left;" id="informationCheckbox3_<?= $qvalue->question_id ?>" name="informationCheckbox3[<?= $qvalue->question_id ?>]" <?= isset($data['info3']['flag']) && $data['info3']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->

                                                                                    <!--@gunjan@12072024-Add color option for Question Information3-->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="informationTextColor3[<?= $qvalue->question_id ?>]" value="<?= isset($data['info3']['color']) ? $data['info3']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info3 : ''; ?>" name="question_info_3[<?= $qvalue->question_id ?>]">
                                                                                </div>
                                                                                <div class="col-md-6 mb-3">
                                                                                    <label for="example-email-input" class="form-label" style="float:left;">
                                                                                        Question Information 4
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Information4-->
                                                                                    <input type="checkbox" style="float:left;margin-left:20px;" id="informationCheckbox4_<?= $qvalue->question_id ?>" name="informationCheckbox4[<?= $qvalue->question_id ?>]" <?= isset($data['info4']['flag']) && $data['info4']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->

                                                                                    <!--@gunjan@12072024-Add color option for Question Information4-->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="informationTextColor4[<?= $qvalue->question_id ?>]" value="<?= isset($data['info4']['color']) ? $data['info4']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info4 : ''; ?>" name="question_info_4[<?= $qvalue->question_id ?>]">
                                                                                </div>
                                                                                <div class="col-md-6 mb-3">
                                                                                    <label for="example-email-input" class="form-label" style="float:left;">
                                                                                        Question Information 5
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Information5-->
                                                                                    <input type="checkbox" style="float:left;margin-left:20px;" id="informationCheckbox5_<?= $qvalue->question_id ?>" name="informationCheckbox5[<?= $qvalue->question_id ?>]" <?= isset($data['info5']['flag']) && $data['info5']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->

                                                                                    <!--@gunjan@12072024-Add color option for Question Information5-->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="informationTextColor5[<?= $qvalue->question_id ?>]" value="<?= isset($data['info5']['color']) ? $data['info5']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_info5 : ''; ?>" name="question_info_5[<?= $qvalue->question_id ?>]">
                                                                                </div>
                                                                            </div>
                                                                            <div class="row col-md-12" style="margin: 2px;padding: 13px;margin-bottom: 17px;border: 1px solid #ccc;">
                                                                                <div class="col-md-6">
                                                                                    <label for="example-email-input" class="form-label">
                                                                                        Question Specification 1
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Specification1-->
                                                                                    <input type="checkbox" name="specificationCheckbox1[<?= $qvalue->question_id ?>]" <?= isset($data['speci1']['flag']) && $data['speci1']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->

                                                                                    <!--@gunjan@12072024-Add color option for Question Specification1-->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="specificationTextColor1[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci1']['color']) ? $data['speci1']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_first : ''; ?>" name="question_specification1[<?= $qvalue->question_id ?>]">
                                                                                </div>

                                                                                <div class="col-md-6">
                                                                                    <label for="example-email-input" class="form-label">
                                                                                        Question Specification 2
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Specification2-->
                                                                                    <input type="checkbox" name="specificationCheckbox2[<?= $qvalue->question_id ?>]" <?= isset($data['speci2']['flag']) && $data['speci2']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->

                                                                                    <!--@gunjan@12072024-Add color option for Question Specification2-->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="specificationTextColor2[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci2']['color']) ? $data['speci2']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_second : ''; ?>" name="question_specification2[<?= $qvalue->question_id ?>]">
                                                                                </div>

                                                                                <div class="col-md-6">
                                                                                    <label for="example-email-input" class="form-label">
                                                                                        Question Specification 3
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Specification3-->
                                                                                    <input type="checkbox" name="specificationCheckbox3[<?= $qvalue->question_id ?>]" <?= isset($data['speci3']['flag']) && $data['speci3']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->

                                                                                    <!--@gunjan@12072024-Add color option for Question Specification3-->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="specificationTextColor3[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci3']['color']) ? $data['speci3']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_third : ''; ?>" name="question_specification3[<?= $qvalue->question_id ?>]">
                                                                                </div>

                                                                                <div class="col-md-6">
                                                                                    <label for="example-email-input" class="form-label">
                                                                                        Question Specification 4
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Specification4-->
                                                                                    <input type="checkbox" name="specificationCheckbox4[<?= $qvalue->question_id ?>]" <?= isset($data['speci4']['flag']) && $data['speci4']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->

                                                                                    <!--@gunjan@12072024-Add color option for Question Specification4-->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="specificationTextColor4[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci4']['color']) ? $data['speci4']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_fourth : ''; ?>" name="question_specification4[<?= $qvalue->question_id ?>]">
                                                                                </div>

                                                                                <div class="col-md-6">
                                                                                    <label for="example-email-input" class="form-label">
                                                                                        Question Specification 5
                                                                                    </label>
                                                                                    <!--@gunjan@12072024-Add checkbox for Question Specification5-->
                                                                                    <input type="checkbox" name="specificationCheckbox5[<?= $qvalue->question_id ?>]" <?= isset($data['speci5']['flag']) && $data['speci5']['flag'] == '1' ? 'checked' : ''; ?>>
                                                                                    <!--@end-->

                                                                                    <!--@gunjan@12072024-Add color option for Question Specification5-->
                                                                                    <input style="margin-left:10px;" class="" type="color" id="textColor" name="specificationTextColor5[<?= $qvalue->question_id ?>]" value="<?= isset($data['speci5']['color']) ? $data['speci5']['color'] : ''; ?>">
                                                                                    <!--@end-->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_question_specification_fifth : ''; ?>" name="question_specification5[<?= $qvalue->question_id ?>]">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="tab-pane fade" id="nav-drilldown<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-drilldown-tab">
                                                                            <div class="row col-md-12" style="margin: 2px;padding: 13px;margin-bottom: 17px;border: 1px solid #ccc;">
                                                                                <!-- @kiran@17102024#answerreferenceaudit -->
                                                                                <div class="row col-md-12">
                                                                                    <div class="col-md-6">
                                                                                        <label class="round-switch" title="If the value of this field is 1, it means the data for this question's options is a checklist and uses the drill-down answer type. The user can perform an audit from the audit detail screen by clicking the answer to this question, and the answer will be the checklist ID.">
                                                                                            <input type="checkbox" name="is_answer_reference_audit[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_answer_reference_audit == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Enable Answer Reference Audit (Data as Checksheet List)&nbsp;&nbsp;&nbsp;
                                                                                    </div>
                                                                                    <div class="col-md-6">
                                                                                        <label class="round-switch" title="In case of repeat section, exclude all those values which selected in another section(s)">
                                                                                            <input type="checkbox" name="drilldown_exclude_same_option[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->drilldown_exclude_same_option == 1) ? "checked" : ''; ?>>
                                                                                            <span class="round-slider"></span>
                                                                                        </label>
                                                                                        &nbsp; Exclude Same Option Selection&nbsp;&nbsp;&nbsp;
                                                                                    </div>
                                                                                </div>
                                                                                <!-- End@kiran -->
                                                                                <div class="col-md-6 mb-3">
                                                                                    <label for="example-email-input" class="form-label">
                                                                                        Add API URL
                                                                                    </label>
                                                                                    <!-- @maulik@20032025 ## use htmlspecialchars function in api url -->
                                                                                    <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? htmlspecialchars($qvalue->drilldown_api, ENT_QUOTES, 'UTF-8') : ''; ?>" name="drilldown_api[<?= $qvalue->question_id ?>]">
                                                                                </div>
                                                                                <div class="col-md-6 mb-3">
                                                                                    <label for="example-email-input" class="form-label">
                                                                                        Select Relational Question
                                                                                    </label>
                                                                                    <select class="form-control " id="drilldown_relational_qn_id" name="drilldown_relational_qn_id[<?= $qvalue->question_id ?>]" style="width: 100%;">
                                                                                        <option value="">---Select Question---</option>
                                                                                        <?php
                                                                                        if (!$isQuestionListEmpty) {
                                                                                            foreach ($relational_data as $key => $qData) {
                                                                                        ?>
                                                                                                <option value="<?= $qData->fvf_main_field_id; ?>" <?= isset($qvalue) && $qvalue->drilldown_relational_qn_id == $qData->fvf_main_field_id ? 'selected' : ''; ?>>#<?= $qData->fvf_main_field_id; ?> - <?= $qData->fvf_main_field_name; ?></option>
                                                                                        <?php
                                                                                            }
                                                                                        }
                                                                                        ?>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-portlet__body">

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group m-form__group row pl-3 pr-3">
                                            <div class="col-md-8">
                                                <textarea class="form-control m-input questionName " name="question_name_edit[<?= $qvalue->question_id ?>]" required="" rows='4' placeholder="Question Name"><?= $qvalue->question_name ?></textarea>
                                            </div>
                                            <!-- <input class="form-control m-input questionName col-md-8" type="text" value="<?= $qvalue->question_name ?>" id="example-email-input" name="question_name_edit[<?= $qvalue->question_id ?>]" required="" placeholder="Question Name"> -->
                                            <div class="col-md-4">
                                                <div class="col-md-12 mb-3 pl-0 pr-0" style="display:inline-flex;">
                                                    <div class="col-md-8 btn-group pr-0">
                                                        <select class="form-control m-input answerTypeSelect1" style="width:100%" onchange="showDataPopUp(<?= $qvalue->question_id ?>)" id="answer_type_<?= $qvalue->question_id; ?>" name="answer_type_edit[<?= $qvalue->question_id ?>]" data-prevval="<?= $qvalue->answer_type ?>">
                                                            <option value="DateTime" data-rel='assets/image_used/datetime_blue.png' <?= ($qvalue->answer_type == 'DateTime') ? 'selected' : ''; ?>> DateTime</option>
                                                            <option value="Date" data-rel='assets/image_used/date_blue.svg' <?= ($qvalue->answer_type == 'Date') ? 'selected' : ''; ?>>Date</option>

                                                            <option value="Time" data-rel='assets/image_used/datetime_blue.png' <?= ($qvalue->answer_type == 'Time') ? 'selected' : ''; ?>> Time</option>
                                                            <option value="no_answer_type" data-rel='assets/image_used/NoAnswer_Blue.png' <?= ($qvalue->answer_type == 'no_answer_type') ? 'selected' : ''; ?>>No Answer Type</option>
                                                            <option value="Checkbox" data-rel='assets/image_used/check-box_blue.svg' <?= ($qvalue->answer_type == 'Checkbox') ? 'selected' : ''; ?>>Checkbox</option>
                                                            <option value="Dropdown" data-rel='assets/image_used/drodown_blue.svg' <?= ($qvalue->answer_type == 'Dropdown') ? 'selected' : ''; ?>>Dropdown</option>
                                                            <option value="Number" data-rel='assets/image_used/number_blue.svg' <?= ($qvalue->answer_type == 'Number') ? 'selected' : ''; ?>>Number</option>
                                                            <option value="Textbox" data-rel='assets/image_used/texr_blue.svg' <?= ($qvalue->answer_type == 'Textbox') ? 'selected' : ''; ?>>Textbox</option>
                                                            <option value="Scoring" data-rel='assets/image_used/slider_blue.svg' <?= ($qvalue->answer_type == 'Scoring') ? 'selected' : ''; ?>>Scoring</option>
                                                            <option value="Radio" data-rel='assets/image_used/radiobutton_blue.svg' <?= ($qvalue->answer_type == 'Radio') ? 'selected' : ''; ?>>Radio</option>
                                                            <option value="Resource" data-rel='assets/image_used/resources_blue.svg' <?= ($qvalue->answer_type == 'Resource') ? 'selected' : ''; ?>>Resource</option>
                                                            <option value="Material" data-rel='assets/image_used/Material_Blue.png' <?= ($qvalue->answer_type == 'Material') ? 'selected' : ''; ?>>Material</option>
                                                            <option value="sku" data-rel='assets/image_used/Material_Blue.png' <?= ($qvalue->answer_type == 'sku') ? 'selected' : ''; ?>>SKU</option>
                                                            <option value="User" data-rel='assets/image_used/Users_Blue.png' <?= ($qvalue->answer_type == 'User') ? 'selected' : ''; ?>>User</option>
                                                            <option value="Api" data-rel='assets/image_used/api_blue.png' <?= ($qvalue->answer_type == 'Api') ? 'selected' : ''; ?>>Api</option>
                                                            <option value="QrBarCode" data-rel='assets/image_used/qrbarcode_blue.png' <?= ($qvalue->answer_type == 'QrBarCode') ? 'selected' : ''; ?>>QrBarCode</option>
                                                            <option value="QrCode" data-rel='assets/image_used/qrbarcode_blue.png' <?= ($qvalue->answer_type == 'QrCode') ? 'selected' : ''; ?>>QrCode</option>
                                                            <option value="Attachment" data-rel='assets/image_used/attachment_blue.png' <?= ($qvalue->answer_type == 'Attachment') ? 'selected' : ''; ?>>Attachment</option>
                                                            <option value="Location" data-rel='assets/image_used/location_blue.png' <?= ($qvalue->answer_type == 'Location') ? 'selected' : ''; ?>>Location</option>
                                                            <option value="ocr_scan" data-rel='assets/image_used/ocr_blue.png' <?= ($qvalue->answer_type == 'ocr_scan') ? 'selected' : ''; ?>>OCR Scan</option>
                                                            <option value="Linked" data-rel='assets/image_used/linked_blue.png' <?= ($qvalue->answer_type == 'Linked') ? 'selected' : ''; ?>>Linked</option>
                                                            <option value="SpecialBarcode" data-rel='assets/image_used/special_barcode_blue.png' <?= ($qvalue->answer_type == 'SpecialBarcode') ? 'selected' : ''; ?>>SpecialBarcode</option>
                                                            <option value="rfid" data-rel='assets/image_used/rfid_blue.png' <?= ($qvalue->answer_type == 'rfid') ? 'selected' : ''; ?>>rfid</option>
                                                            <option value="MultipleImage" data-rel='assets/image_used/multiple_image_blue.png' <?= ($qvalue->answer_type == 'MultipleImage') ? 'selected' : ''; ?>>MultipleImage</option>
                                                            <option value="Bluetooth" data-rel='assets/image_used/bluetooth_blue.png' <?= ($qvalue->answer_type == 'Bluetooth') ? 'selected' : ''; ?>>Bluetooth</option>
                                                            <option value="Email" data-rel='assets/image_used/email_blue.png' <?= ($qvalue->answer_type == 'Email') ? 'selected' : ''; ?>>Email</option>
                                                            <option value="ExternalApi" data-rel='assets/image_used/api_blue.png' <?= ($qvalue->answer_type == 'ExternalApi') ? 'selected' : ''; ?>>External API</option>
                                                            <option value="Shift" data-rel='assets/image_used/shift_blue.png' <?= ($qvalue->answer_type == 'Shift') ? 'selected' : ''; ?>>Shift</option>
                                                            <option value="DrillDown" data-rel='assets/image_used/drill_down.png' <?= ($qvalue->answer_type == 'DrillDown') ? 'selected' : ''; ?>>DrillDown</option>
                                                        </select>
                                                        <a class="btn btn-secondary" id='popData<?= $qvalue->question_id ?>' onclick="showDataPopUp(<?= $qvalue->question_id ?>)"><i class="fa fa-ellipsis-v" style="color: #ccc; font-size: 22px;"></i></a>
                                                    </div>
                                                    <div class="col-md-4" style="display: grid; align-items: center;">
                                                        <span><strong>ID:</strong>&nbsp;<span id='displayID<?= $qvalue->fvf_main_field_id; ?>'><?= $qvalue->fvf_main_field_id; ?></span></span>
                                                    </div>
                                                </div>
                                                <!-- //@kiran@15042025#universal_tag_id -->
                                                <div class="col-md-12 mb-3">
                                                    <label>Universal Tag Id</label> 
                                                    <input type="number" name="universal_tag_id[<?= $qvalue->question_id ?>]" value="<?=$qvalue->universal_tag_id;?>" placeholder="Universal Tag Id" class="form-control"/>
                                                </div>
                                                <!-- end -->
                                                <div class="col-md-12 mb-3">
                                                    <span style="padding: 8px;" class="btn btn-primary questionInfo" data-rel="<?= $qvalue->question_id ?>">Information</span>
                                                    <?php if (!$noQuestion) { ?>
                                                        <span style="padding: 8px;" class="btn btn-primary cloneQuestion" data-rel="<?= $qvalue->question_id ?>"><i class="fa fa-clone"></i> Clone</span>
                                                    <?php } ?>
                                                    <span style="padding: 8px;" class="btn btn-danger removeQuestion" data-rel="<?= $qvalue->question_id ?>"><i class="fa fa-trash"></i> Delete</span>
                                                </div>
                                                <?php if ($qvalue->answer_type == "Dropdown") { ?>
                                                    <div class="col-md-12">
                                                        <input type="hidden" name="dropdown_que_id[<?= $qvalue->question_id ?>]" value="<?= $qvalue->fvf_main_field_id; ?>">
                                                        <a href="<?= site_url(); ?>admin/formviaform/option/question/add/<?= $qvalue->fvf_main_field_id; ?>" class="btn btn-primary add_dropdown_question">Add Dropdown Question</a>
                                                    </div>
                                                <?php } ?>
                                                <?php
                                                // for external api #vipin@04jan2023
                                                if ($qvalue->answer_type == "ExternalApi") { ?>
                                                    <div class="col-md-12">
                                                        <a href="<?= site_url(); ?>admin/formviaform/question/external/add/<?= $fvf_main_form_id ?>/<?= $section_data->fvf_section_id; ?>/<?= $qvalue->fvf_main_field_id; ?>" class="btn btn-primary">Add External Api Values</a>
                                                    </div>
                                                <?php } ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                            } */ ?>

                            <div id="QuestionOptions" style="display: none;">

                                <div id="RadioOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Radio Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="RadioCheckboxes" class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <div class="m-checkbox-inline">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" value="1" name="radio_viewtype[]" /> View as button
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <table class="table table-bordered resourceTbl mb-0" id="radioOptionTable" style="width: 100% !important;">
                                                        <thead>
                                                            <tr>
                                                                <th>Radio Name</th>
                                                                <th>Radio Value</th>
                                                                <th>Image</th>
                                                                <th>Is NotOk</th>
                                                                <th>Is Remark Req</th>
                                                                <th>Enable Color Code</th>
                                                                <th>Select Color</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" name="answer_option[]" value="" class="form-control m-input" placeholder="Enter Radio Name">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" name="ans_option_value[]" value="" class="form-control m-input" placeholder="Enter Radio Value">
                                                                    </div>
                                                                </td>
                                                                <td style="width: 250px">
                                                                    <input class="form-control m-input" type="file" accept="image/*" name="ans_option_image[]">
                                                                    <i style="float: right;cursor: pointer; padding-top:10px; display:none;" class="fa fa-close ml-3" name="removeimg[]" data-rel="radioOptionTable"></i>
                                                                    <img style="padding-top:8px;" name="imagepreview[]" value="" class="imagepreview" alt="" />
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <div class="m-checkbox-inline">
                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                <input type="checkbox" value="1" name="is_notok_flag[]" class="IsNotOkFlag" />
                                                                                <span></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <div class="m-checkbox-inline">
                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                <input type="checkbox" value="1" name="is_option_remark_required[]" class="dataFlag" />
                                                                                <span></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <div class="m-checkbox-inline">
                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                <input type="checkbox" value="1" name="enable_color_code_flag[]" class="enableColorCodeFlag" />
                                                                                <span></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group mb-0 mt-3">
                                                                        <input type="color" id="favcolor" name="is_color_flag[]" value="#FFFFF">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="radioOptionTable" data-id="" />
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <div class="row mt-3">
                                                        <div class="col-12">
                                                            <button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="radioOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <input type="checkbox" name="is_radio_nc[]" class="is_radio_nc" value="0"> Radio NC -->
                                </div>

                                <div id="DropdownOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Dropdown</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="DropdownDiv" class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <table class="table table-bordered resourceTbl mb-0" id="dropdownOptionTable" style="width: 100% !important;">
                                                        <thead>
                                                            <tr>
                                                                <th>Dropdown Name</th>
                                                                <th>Dropdown value</th>
                                                                <th>Is Remark Req</th>
                                                                <th>Is NotOk</th>
                                                                <th>Enable Color Code</th>
                                                                <th>Select Color</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <input placeholder="Enter dropdown name" type="text" name="answer_option[]" value="" class="form-control m-input" style="width: 96%;float: left;">
                                                                </td>
                                                                <td>
                                                                    <input placeholder="Enter dropdown value" type="text" name="ans_option_value[]" value="" class="form-control m-input" style="width: 96%;float: left;">
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <div class="m-checkbox-inline">
                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                <input type="checkbox" value="1" name="is_option_remark_required[]" class="dataFlag" />
                                                                                <span></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <!-- @Maulik @16Apr2024 Add Is NotOk, Enable color code and color selector -->
                                                                    <div class="form-group">
                                                                        <div class="m-checkbox-inline">
                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                <input type="checkbox" value="1" name="is_notok_flag[]" class="IsNotOkFlag" />
                                                                                <span></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <div class="m-checkbox-inline">
                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                <input type="checkbox" value="1" name="enable_color_code_flag[]" class="enableColorCodeFlag" />
                                                                                <span></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <input type="color" id="favcolor" name="is_color_flag[]" value="#FFFFF"><br><br>
                                                                </td>
                                                                <td>
                                                                    <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="radioOptionTable" data-id="" />
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <div class="row mt-3">
                                                        <div class="col-12">
                                                            <button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="dropdownOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="CheckboxOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Checkbox</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="CheckboxDiv" class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <table class="table table-bordered resourceTbl mb-0" id="checkboxOptionTable" style="width: 100% !important;">
                                                        <thead>
                                                            <tr>
                                                                <th>Checkbox value</th>
                                                                <th></th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <input placeholder="Enter answer" type="text" name="answer_option[]" value="" class="form-control m-input" style="width: 96%;float: left;">
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <div class="m-checkbox-inline">
                                                                            <label class="m-checkbox m-checkbox--brand">
                                                                                <input type="checkbox" value="1" name="is_option_remark_required[]" class="dataFlag" />Is Remark Req
                                                                                <span></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" data-rel="checkboxOptionTable" data-id="" />
                                                                    <!-- <div style="margin-left: 10px;float: left;">
                                                                        <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[]" class="form-control dataFlag" style="width: 20px;height: 20px;">
                                                                    </div>
                                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable"></i> -->
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <div class="row mt-3">
                                                        <div class="col-12">
                                                            <button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="checkboxOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-md-12 ml-3 mt-3">
                                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="checkboxOptionTable">Add New Value</strong>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="ScoringOption">
                                    <!-- #M0207@maulik@02072024 - score answer change textbox field type text to number -->
                                    <div class="modal-header">
                                        <h5 class="modal-title">Scoring Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div id="ScoringDiv" class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label">Min Score<span id="alert">*</span></label>
                                                                <input class="form-control m-input" type="number" placeholder="Enter Min Score" name="scoring_min_range[]" value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label">Max Score<span id="alert">*</span></label>
                                                                <input class="form-control m-input" type="number" placeholder="Enter Max Score" name="scoring_max_range[]" value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label">Step Range<span id="alert">*</span></label>
                                                                <input class="form-control m-input" type="number" placeholder="Enter Step Range" name="scoring_step_range[]" value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="NumberOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Number Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="NumberDiv" class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label class="form-label">Min Number</label>
                                                                <input class="form-control m-input number_min_range" type="number" placeholder="Enter Min Number" name="number_min_range[]" value="" step="0.0001">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label class="form-label">Max Number</label>
                                                                <input class="form-control m-input number_max_range" type="number" placeholder="Enter Max Number" name="number_max_range[]" value="" step="0.0001">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group mt-5">
                                                                <div class="m-checkbox-inline">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" value="1" name="is_remark_outrange[]" class="dataFlag" /> Is Remark Mandatory of Outrange
                                                                        <span></span>
                                                                    </label>

                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" value="1" name="is_outrange_nc_enabled[]" class="dataFlag" /> Is Outrange NC enabled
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
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- @kiran@11042025 - 381899 - In pcro min and max weight of the selected SKU should be always visible while filling the audit. (Bluetooth answer type) - Admin & Api -->
                                <div id="BluetoothOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Bluetooth Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Bluetooth Min Value</label>
                                                                <input class="form-control m-input bluetooth_min_range" type="number" placeholder="Enter Min Value" name="bluetooth_min_range[]" value="" step="0.0001">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Bluetooth Max Value</label>
                                                                <input class="form-control m-input bluetooth_max_range" type="number" placeholder="Enter Max Value" name="bluetooth_max_range[]" value="" step="0.0001">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end -->

                                <!-- @Maulik 30-04-2024 Add multiple image upload limit -->
                                <div id="MultipleImageOption">
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row" id="MultiImageDiv">
                                                        <div class="col-md-12">
                                                            <div class="form-group mb-1">
                                                                <label class="form-label">Number of files required</label>
                                                            </div>
                                                            <div class="form-group d-flex">
                                                                <input type="hidden" class="modal_type" name="model_type[]" value="Attachment">
                                                                <input class="form-control m-input multi_imageupload_limit_hidden" name="multi_imageupload_limit_hidden[]" type="hidden" value="1" readonly>
                                                                <input class="form-control m-input multi_imageupload_limit col-md-3" name="multi_imageupload_limit[]" type="text" value="1" placeholder="Enter number of files" readonly>

                                                                <a class="btn btn-secondary btn-minus-new">
                                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                                </a>
                                                                <a class="btn btn-secondary btn-plus-new">
                                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                                </a>
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="col-md-12 mt-3">
                                                            <div class="form-group">
                                                                <div class="m-checkbox-inline">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="hidden" class="is_multiimage_mandatory_required_hidden" name="is_multiimage_mandatory_required_hidden[]" value="0">
                                                                        <input type="checkbox" name="is_multiimage_mandatory_required[]" value="1" data-key="" class="form-control dataFlag checkbox-round is_multiimage_mandatory_required" /> Is Mandatory Required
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
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div id="MultiImageDiv" class="row col-md-12">
                                        <input type="hidden" class="modal_type" name="model_type[]" value="Attachment">
                                        <input class="form-control m-input multi_imageupload_limit_hidden" name="multi_imageupload_limit_hidden[]" type="hidden" value="1" readonly>
                                        <input class="form-control m-input multi_imageupload_limit" name="multi_imageupload_limit[]" type="text" value="1" readonly>
                                        <a class="btn btn-secondary btn-minus-new" style="border-radius: 50%;"><i class="fa fa-minus" aria-hidden="true"></i></a>
                                        <a class="btn btn-secondary btn-plus-new" style="border-radius: 50%;"><i class="fa fa-plus" aria-hidden="true"></i></a>
                                    </div>
                                    <div style="margin-top: 10px;float: left;" class="inline-checkbox">
                                        <input type="hidden" class="is_multiimage_mandatory_required_hidden" name="is_multiimage_mandatory_required_hidden[]" value="0">
                                        <span>Is Mandatory Required</span>&nbsp;<input type="checkbox" data-key="" value="1" name="is_multiimage_mandatory_required[]" class="form-control dataFlag checkbox-round is_multiimage_mandatory_required" style="width: 25px;height: 25px;">
                                    </div> -->

                                </div>
                                <!-- End -->
                                <div id="resourceOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Resource</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="form-label">Resources</label>
                                                                <select placeholder="Select Resource" class="form-control m-select2" id="question_resources" name="question_resources[]" multiple="" style="width: 100%;">
                                                                    <!-- <option value="">---Select Resource---</option>
                                                                    <option value="select_all">Select all</option> -->

                                                                    <?php foreach ($resource_list as $key => $value) {
                                                                        if (isset($edit_data) && $edit_data->question_resources && in_array($value->location_id, explode(',', $edit_data->question_resources))) {
                                                                            $selected = "selected";
                                                                        } else {
                                                                            $selected = "";
                                                                        }
                                                                    ?>
                                                                        <option value="<?= $value->location_id; ?>" <?= $selected; ?>><?= $value->location_name; ?></option>
                                                                    <?php } ?>
                                                                </select>

                                                                <div class="m-checkbox-inline ml-0 mt-3">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" data-id="1" class="checked_resource" />Select All Resources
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
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="materialOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Material</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <div class="form-group">
                                                                <label class="form-label">Material </label>
                                                                <select placeholder="Select Material" class="form-control m-select2" id="question_material" name="question_material[]" multiple="" style="width: 100%;">
                                                                    <!-- <option value="">---Select Material---</option> -->
                                                                    <?php foreach ($material_list as $mkey => $mvalue) {
                                                                        if (isset($edit_data) && $edit_data->question_material && in_array($mvalue->materialsubsku_id, explode(',', $edit_data->question_material))) {
                                                                            $selected = "selected";
                                                                        } else {
                                                                            $selected = "";
                                                                        }
                                                                    ?>
                                                                        <option value="<?= $mvalue->materialsubsku_id; ?>" <?= $selected; ?>><?= $mvalue->material_sub_sku; ?></option>
                                                                    <?php } ?>
                                                                </select>

                                                                <div class="m-checkbox-inline ml-0 mt-3">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" class="checked_material" data-id="1" /> Select All Material
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-7">
                                                            <div class="form-group mt-5">
                                                                <div class="m-checkbox-inline">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" name="is_value[]" value="1" /> Is value
                                                                        <span></span>
                                                                    </label>

                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" name="is_fetchqty_btn[]" value="1" checked /> Is Fetch Qty Btn
                                                                        <span></span>
                                                                    </label>

                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" name="is_value_approval[]" value="1" /> Is value approval
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                                <div class="m-radio-inline mt-4">
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="is_value_operation[]" value="2" /> Plus
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="is_value_operation[]" value="1" checked /> Minus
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
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="skuOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">SKU</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="form-label">SKU </label>
                                                                <select placeholder="Select SKU" class="form-control m-select2" id="question_sku" name="question_sku[]" multiple="" style="width: 100%;">
                                                                    <!-- <option value="">---Select SKU---</option> -->
                                                                    <?php foreach ($sku_list as $mkey => $mvalue) {
                                                                        if (isset($edit_data) && $edit_data->question_sku && in_array($mvalue->materialtype_id, explode(',', $edit_data->question_material))) {
                                                                            $selected = "selected";
                                                                        } else {
                                                                            $selected = "";
                                                                        }
                                                                    ?>
                                                                        <option value="<?= $mvalue->materialtype_id; ?>" <?= $selected; ?>><?= $mvalue->material_type; ?></option>
                                                                    <?php } ?>
                                                                </select>

                                                                <div class="m-checkbox-inline ml-0 mt-3">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" class="checked_sku" data-id="1" /> Select All SKU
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
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="qrCodeOption" class="qrCodeOptionClass">
                                    <div class="modal-header">
                                        <h5 class="modal-title">QR Barcode</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <div class="m-checkbox-inline">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" name="is_qrcode_answer[]" value="1" /> Is Qrcode Answer
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" name="is_qrcode_showalert[]" value="1" /> Is Qrcode Alert
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- #vipin@10Apr2023 -->
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Checksheet</label>
                                                                <select placeholder="Select Module" class="form-control m-select2 qr_linked_checksheets" id="qr_linked_checksheet_id" name="qr_linked_checksheet_id[]" style="width: 100%;" onchange="return linkedChecksheetChanged(this)">
                                                                    <option value="">---Select Module---</option>
                                                                    <?php foreach ($qr_checklist as $ukey => $mvalue) {
                                                                        if ($qvalue->linked_module_id == $mvalue->fvf_main_form_id) {
                                                                            $selected = "selected";
                                                                        } else {
                                                                            $selected = "";
                                                                        }
                                                                    ?>
                                                                        <option value="<?= $mvalue->fvf_main_form_id; ?>" <?= $selected; ?>><?= $mvalue->fvf_main_form_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Questions</label>
                                                                <select class="form-control m-select2 qr_linked_questions" name="qr_linked_question_id[]" style="width: 100%;"> </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- End -->
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="qrCode" class="qrCodeClass">
                                    <div class="modal-header">
                                        <h5 class="modal-title">QR Type</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <!-- <label class="form-label"> QR Types </label> -->
                                                                <div class="m-radio-inline mt-4">
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="qrcode_type[]" value="" checked /> None
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="qrcode_type[]" value="resource"  /> Resource/Machine
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="qrcode_type[]" value="model" checked /> Model
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="qrcode_type[]" value="material"  /> Material
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <div class="m-checkbox-inline">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" name="is_view_info_button[]" value="1" /> Enable View-info button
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
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="userOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">User</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="form-label">User</label>
                                                                <select placeholder="Select User" class="form-control m-select2" id="question_user" name="question_user[]" multiple="" style="width: 100%;">
                                                                    <!-- <option value="">---Select User---</option>
                                                                    <option value="select_all">Select all</option>  -->
                                                                    <?php foreach ($company_user_list as $ukey => $uvalue) {
                                                                        if (isset($edit_data) && $edit_data->question_user && in_array($uvalue->user_id, explode(',', $edit_data->question_user))) {
                                                                            $selected = "selected";
                                                                        } else {
                                                                            $selected = "";
                                                                        }
                                                                    ?>
                                                                        <option value="<?= $uvalue->user_id; ?>" <?= $selected; ?>><?= $uvalue->name; ?></option>
                                                                    <?php } ?>
                                                                </select>

                                                                <div class="m-checkbox-inline">
                                                                    <label class="m-checkbox m-checkbox--brand ml-0 mt-3">
                                                                        <input type="checkbox" class="checked_user" data-id="1" /> Select All User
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
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="apiOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Api Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="form-label">Api URL<span id="alert">*</span></label>
                                                                <input class="form-control m-input" type="text" placeholder="Enter API URL" name="api_url[]" value="" required="">
                                                                <button type="button" class="btn btn-success mt-2 mb-3" onclick="return fetchApiData(this)">Fetch Data</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <div class="m-radio-inline mt-2">
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="api_view_type[]" value="1" checked /> Dropdown
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="api_view_type[]" value="2"  /> Qrcode
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="api_view_type[]" value="3" /> Barcode
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="api_view_type[]" value="4"  /> Textbox
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Parameter<span id="alert">*</span></label>
                                                                <select class="form-control m-select2" name="api_param_name[]" id="api_param_name" style="width: 100%;"> </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Parameters</label>
                                                                <select class="form-control m-select2" name="api_parameters[]" id="api_parameters" style="width: 100%;" multiple=""> </select>
                                                            </div>
                                                        </div>
                                                        <!-- //@mitesh@23072025#DrillDownExcludeRepeatSelection -->
                                                        <div class="col-md-6 d-flex">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label title="In case of repeat section, exclude all those values which selected in another section(s)">
                                                                    <input type="checkbox" name="drilldown_exclude_same_option_api[]" value="1">
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            <span class="switch-label ml-3 mt-1">Exclude Same Option Selection (In Repeat Section)</span>
                                                        </div>
                                                        <!-- //@mitesh@03022026#ApiMultipleSelect -->
                                                        <div class="col-md-6 d-flex">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label title="Allow multiple selection in Dropdown">
                                                                    <input type="checkbox" name="allow_multiple_select[]" value="1">
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            <span class="switch-label ml-3 mt-1">Allow Multiple Selection (By allowing this flag, Drilldown will not work)</span>
                                                        </div>
                                                        <!-- //end@mitesh@03022026#ApiMultipleSelect -->
                                                    </div>
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- //@kiran@02012026#scantoapi -->
                                <div id="scanToApiOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Scan To Api Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="form-label fw-bold mb-2">Scan View Type</label>
                                                                <div class="m-radio-inline mt-2">
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="api_view_type[]" value="4" /> Textbox
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="api_view_type[]" value="2" /> Qrcode
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="api_view_type[]" value="3" /> Barcode
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="form-label">Scan To Api URL<span id="alert">*</span></label>
                                                                <input class="form-control m-input" type="text" placeholder="Enter API URL" name="api_url[]" value="" required="">
                                                                <small>Enter a valid GET API endpoint that returns JSON. Scanned values will be sent as a GET parameter named '<b>answer</b>'.</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end@kiran -->

                                <div id="linkedOption" class="linkedOptionClass">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Linked Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Modules</label>
                                                                <select placeholder="Select Module" class="form-control m-select2 linked_modules" name="linked_module_id[]" style="width: 100%;" onchange="return linkedModulesChanged(this)">
                                                                    <option value="">---Select Module---</option>
                                                                    <?php foreach ($fvf_modules as $ukey => $mvalue) { ?>
                                                                        <option value="<?= $mvalue->module_id; ?>"><?= $mvalue->module_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Checksheets</label>
                                                                <select placeholder="Select Checksheet" class="form-control m-select2 linked_checksheets" name="linked_checksheet_id[]" style="width: 100%;">
                                                                    <option value="">--Select Checksheet</option>
                                                                    <?php foreach ($fvf_forms as $ukey => $mvalue) { ?>
                                                                        <option value="<?= $mvalue->module_id; ?>" selected><?= $mvalue->module_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Questions</label>
                                                                <select placeholder="Select Question" class="form-control m-select2 linked_questions" name="linked_question_id[]" style="width: 100%;" multiple> </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Range</label>
                                                                <select placeholder="Select Range" class="form-control m-select2 linked_ranges" name="linked_range_type[]" style="width: 100%;">
                                                                    <option value="all">All</option>
                                                                    <option value="today">Today's</option>
                                                                    <option value="week">Week</option>
                                                                    <option value="month">Month</option>
                                                                    <option value="latest">Latest</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing. -->
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <div class="m-checkbox-inline">
                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                        <input type="checkbox" name="is_sku_reference_field[]" value="1" /> Is SKU reference Question
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end -->
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="specialBarcodeOption" class="specialBarcodeOptionClass">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Special Barcode Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Modules</label>
                                                                <select placeholder="Select Module" class="form-control m-select2 special_barcode_modules" name="special_barcode_module_id[]" style="width: 100%;" onchange="return specialBarcodeModulesChanged(this)">
                                                                    <option value="">---Select Module---</option>
                                                                    <?php foreach ($fvf_modules as $ukey => $mvalue) { ?>
                                                                        <option value="<?= $mvalue->module_id; ?>"><?= $mvalue->module_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Checksheets</label>
                                                                <select placeholder="Select Checksheet" class="form-control m-select2 special_barcode_checksheets" name="special_barcode_checksheet_id[]" style="width: 100%;">
                                                                    <option value="">--Select Checksheet</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Questions</label>
                                                                <select placeholder="Select Question" class="form-control m-select2 special_barcode_questions" name="special_barcode_question_id[]" style="width: 100%;"> </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Parameters</label>
                                                                <select Select Parameter class="form-control m-select2 special_barcode_parameters" name="special_barcode_parameters[]" multiple style="width: 100%;"> </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="DateOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Date Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="from-group">
                                                                <span><strong>Note: </strong>Add value 1 to consider current day</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- @mitesh@01052025#input_date_number_text -->
                                                    <div class="row mt-4 mb-3">
                                                        <div class="col-md-6">
                                                            <div class="from-group d-flex">
                                                                <label class="form-label mt-3 mr-3">Past Days</label>
                                                                <button type="button" class="mt-1 btn btn-secondary btn-pastDays-minus-new d-flex justify-content-center align-items-center control-btn" style="width: 40px; height: 40px;">
                                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                                </button>
                                                                <input class="form-control m-input text-center daysCount number-only-input control-input pastDays-new" type="text" placeholder="Enter Past Days" name="past_days[]" id="pastDaysCountNew"  value="0" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                                <button type="button" class="mt-1 ml-0 btn btn-secondary btn-pastDays-plus-new control-btn d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="from-group d-flex">
                                                                <label class="form-label mt-3 mr-3">Future Days</label>
                                                                <button type="button" class="mt-1 btn btn-secondary btn-futureDays-minus-new me-2 d-flex justify-content-center align-items-center control-btn" style="width: 40px; height: 40px;">
                                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                                </button>
                                                                <input type="text" id="futureDaysCountNew" name="future_days[]"  value="0" class="futureDays-new form-control m-input text-center daysCount number-only-input control-input" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                                                <butotn type="button" class="mt-1 ml-0 btn btn-secondary btn-futureDays-plus-new d-flex justify-content-center align-items-center control-btn" style="width: 40px; height: 40px;">
                                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- End -->
                                                </div>
                                                <div class="m-portlet__foot m-portlet__foot--fit">
                                                    <div class="m-form__actions">
                                                        <div class="row">
                                                            <div class="col-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-12 mb-3">
                                        <div class="col-md-12">
                                            <span><strong>Note: </strong>Add value 1 to consider current day</span>
                                        </div>
                                    </div> -->
                                    <!-- @mitesh@01052025#input_date_number_text -->
                                    <!-- <div id="DateDiv" class="row col-md-12 mt-3">                                            
                                        <div class="col-md-12 mt-2" style="display: flex; align-items: center;">
                                            <div class="col-md-4">
                                                <label class="form-label">Past Days</label>
                                            </div>
                                            <div class="col-md-7 d-flex align-items-center">
                                                <button 
                                                    type="button" 
                                                    class="btn btn-secondary btn-pastDays-minus-new d-flex justify-content-center align-items-center control-btn">
                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                </button>

                                                <input type="text" 
                                                    name="past_days[]"
                                                    id="pastDaysCountNew" 
                                                    class="form-control text-center daysCount number-only-input control-input pastDays-new"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                    value="0"
                                                >
                                                
                                                <button 
                                                    type="button" 
                                                    class="btn btn-secondary btn-pastDays-plus-new control-btn d-flex justify-content-center align-items-center"
                                                >
                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12 mt-3" style="display: flex; align-items: center;">
                                            <div class="col-md-4">
                                                <label class="form-label">Future Days</label>
                                            </div>
                                            <div class="col-md-7 d-flex align-items-center">
                                                <button type="button" class="btn btn-secondary btn-futureDays-minus-new me-2 d-flex justify-content-center align-items-center control-btn">
                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                </button>

                                                <input type="text"
                                                    id="futureDaysCountNew"
                                                    name="future_days[]" 
                                                    value="0"
                                                    class="futureDays-new form-control text-center daysCount number-only-input control-input"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                    >

                                                <butotn type="button" class="btn btn-secondary btn-futureDays-plus-new d-flex justify-content-center align-items-center control-btn">
                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>

                                <!-- @Maulik 23-04-2024 textbox answer type capital letters -->
                                <div id="TextboxOption">
                                    <div id="TextboxDiv" class="row col-md-12">
                                        <input id="type_settings_value" type="hidden" name="type_settings_value[]" value="1">
                                        <textarea id="text_setting" name="text_setting[]" placeholder="Preview" class="type-setting" disabled></textarea>
                                    </div>
                                </div>
                                <!-- end -->

                                <!-- @bhavesh@05022025#Time option -->
                                <div id="TimeOption">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Time Option</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet__body">
                                                    <div class="row">
                                                        <div class="col-md-6 d-flex">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label title="future time selection will be allowed in answer selection. If you want to restrict auditor to select only past time then enable this flag">
                                                                    <input type="checkbox" name="futureTime_selected[]" value="1" checked>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            <span class="switch-label ml-3 mt-1">Future time selection</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- @bhavesh@05022025 - EndTime option -->
                            </div>

                        </div>

                        <div class="m-portlet__foot m-portlet__foot--fit" style=" border: none !important; padding: 20px !important; border-radius: 5px;">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="Submit" id="submitBtn" class="btn btn-success">
                                            Submit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end question -->

</div>

<!-- SEction Cloning -->
<div id="cloneSection" style="display: none;">
    <div class="creationSection" id="">
        <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12 innerElements p-0" id="innerElements_1_1">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title" style="width: 100%;">
                        <a class="btn btn-secondary float-right mt-3" id='popData' onclick="showDataPopUp(1)">
                            <i class="fa fa-ellipsis-v" style="color: #ccc; font-size: 22px;"></i>
                        </a>
                        <span style="padding: 10px;" class="btn btn-danger removeQuestion float-right ml-3 mt-3" data-rel="1"><img src="<?= site_url(); ?>assets/image_used/trash.svg" class="mr-2"> Delete</span>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <div class="m-portlet__body">
                    <div class="hiddenTypes1">
                        <div class="modal">
                            <div class="modal-dialog" role="document" style="max-width: 1000px;">
                                <!-- Modal content -->
                                <div class="modal-content pl-0 pr-0 pt-0">
                                    <!-- <span class="close">&times;</span>
                                    <hr /> -->
                                    <input type="hidden" name="element_id" class="element_id" value="">
                                    <div class="modalBodyContent">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row questionInformationPopup">
                        <div class="quesInfoModal modal">
                            <div class="modal-dialog" role="document" style="max-width: 1100px;">
                                <div class="modal-content p-0">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"> Information </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true"> &times; </span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="m-portlet__body" style="padding: 0px !important;">
                                            <div class="modalBodyContent">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="m-portlet__body" style="padding: 0 !important">
                                                            <nav style="padding: 20px 20px 0; border-bottom: 1px solid #E1E2E9;">
                                                                <div class="nav nav-pills btn-twin-header" id="nav-tab" role="tablist">
                                                                    <a class="nav-item nav-link active btn btn-twins" id="nav-settings-tab" data-toggle="tab" href="#nav-settings" role="tab" aria-controls="nav-settings" tag aria-selected="false">Check Control</a>
                                                                    <a class="nav-item nav-link btn btn-twins" id="nav-flags-tab" data-toggle="tab" href="#nav-flags" role="tab" aria-controls="nav-flags" aria-selected="false">Flags</a>
                                                                    <a class="nav-item nav-link btn btn-twins" id="nav-formula-tab" data-toggle="tab" href="#nav-formula" role="tab" aria-controls="nav-formula" aria-selected="false">Formula</a>
                                                                    <a class="nav-item nav-link btn btn-twins" id="nav-tag-tab" data-toggle="tab" href="#nav-tag" role="tab" aria-controls="nav-tag" tag aria-selected="false">Tags & Approvers</a>
                                                                    <a class="nav-item nav-link btn btn-twins" id="nav-question-info-tab" data-toggle="tab" href="#nav-question-info" role="tab" aria-controls="nav-question-info" aria-selected="true">Question Info</a>
                                                                    <a class="nav-item nav-link btn btn-twins" id="nav-drilldown-tab" data-toggle="tab" href="#nav-drilldown" role="tab" aria-controls="nav-drilldown" aria-selected="true">API Data</a>
                                                                </div>
                                                            </nav>
                                                            <div class="tab-content" id="nav-tabContent">
                                                                <div class="tab-pane fade show active" id="nav-settings" role="tabpanel" aria-labelledby="nav-settings-tab">
                                                                    <div class="row pl-4 pr-4">
                                                                        <label><strong>Select Nc Types : </strong></label>
                                                                    </div>

                                                                    <div class="row pl-4 pr-4">
                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_displayIn_lesserEqual" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Enable <=&nbsp;&nbsp;&nbsp;
                                                                        </div>

                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_displayIn_greaterEqual" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Enable >=&nbsp;&nbsp;&nbsp;
                                                                        </div>

                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_displayIn_QR" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Display In-QR&nbsp;&nbsp;&nbsp;
                                                                        </div>

                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_critical_point_mapping" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                                                                        </div>
                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_countermeasure_required" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Countermeasure Show&nbsp;&nbsp;&nbsp;
                                                                        </div>
                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_targetdate_required" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Targetdate Show&nbsp;&nbsp;&nbsp;
                                                                        </div>
                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="show_external_view_flag" value="1" class="show_external_view_flag">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Show external view &nbsp;&nbsp;&nbsp;
                                                                        </div>

                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_camera_only" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Allow Camera Only &nbsp;&nbsp;&nbsp;
                                                                        </div>
                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_autofill_answer" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Autofill Answer&nbsp;&nbsp;&nbsp;
                                                                        </div>
                                                                        <?php if ($mainform_data->is_hira_checksheet) : ?>
                                                                            <div class="col-md-3 border">
                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                    <label class="round-switch">
                                                                                        <input type="checkbox" name="is_concern_question" value="1" id="is_concern_question">
                                                                                        <span></span>
                                                                                    </label>
                                                                                </span>
                                                                                &nbsp; Is Concern Question &nbsp;&nbsp;&nbsp;
                                                                            </div>

                                                                            <div class="col-md-3 border">
                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_rpn_question" value="1" id="is_rpn_question">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                                &nbsp; Is RPN Question &nbsp;&nbsp;&nbsp;
                                                                            </div>
                                                                        <?php endif; ?>

                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" id="is_info_display_view" name="is_info_display_view" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Display Info In Question&nbsp;&nbsp;&nbsp;
                                                                        </div>

                                                                        <span class="col-md-3 border" id="is_submit_onselect">
                                                                            <div>
                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                    <label class="round-switch">
                                                                                        <input type="checkbox" name="is_submit_onselect" value="1">
                                                                                        <span></span>
                                                                                    </label>
                                                                                </span>
                                                                                &nbsp; Is Submit Onselect
                                                                            </div>
                                                                        </span>

                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="image_attachment" value="1" id="image_attachment">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Enable Image Attachment
                                                                        </div>

                                                                        <span class="mandatory_image col-md-3 border" <?= (isset($qvalue) && $qvalue->image_attachment == 1) ? 'style="display: block;"' : 'style="display: none;"' ?>>
                                                                            <div>
                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                    <label class="round-switch">
                                                                                        <input type="checkbox" name="image_attachment_mandatory" value="1">
                                                                                        <span></span>
                                                                                    </label>
                                                                                </span>
                                                                                &nbsp; Image Attachment Mandatory
                                                                            </div>
                                                                        </span>
                                                                        <div class="col-md-3 border"><!-- @shraddha#06062024- do change in class -->
                                                                            <!-- <label class="round-switch">
                                                                                <input type="checkbox" name="is_hide_question[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_hide_question == 1) ? "checked" : ''; ?>>
                                                                                <span class="round-slider"></span>
                                                                            </label> -->
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_hide_question[<?= $qvalue->question_id ?>]" value="1" <?= (isset($qvalue) && $qvalue->is_hide_question == 1) ? "checked" : ''; ?>>
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Is hide question (Dynamic calculation)
                                                                        </div>
                                                                        <!-- @Maulik@11062024 Add 'Append Workflow Name' check when create question -->
                                                                        <?php if ($mainform_data->is_informationform == 1) { ?>
                                                                            <div class="col-md-3 border">
                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                    <label class="round-switch">
                                                                                        <input type="checkbox" name="is_information_node_qn" value="1">
                                                                                        <span></span>
                                                                                    </label>
                                                                                </span>
                                                                                &nbsp; Append Workflow Name
                                                                            </div>
                                                                        <?php } ?>
                                                                        <!-- @end-Maulik code -->
                                                                        
                                                                        <!-- //@kiran@01092025#isrepeatquestion -->
                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_repeat_question" value="1" id="is_repeat_question">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Is Repeat Question
                                                                        </div>
                                                                        <!-- end -->
                                                                                
                                                                        <!-- @kiran@16042025- Date Auto select based on flag-->
                                                                        <div class="col-md-3 border" id="is_defaultdate_selected">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" name="is_defaultdate_selected" value="1">
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            &nbsp; Default Date Auto-Selected
                                                                        </div>
                                                                        <!-- end@kiran -->

                                                                        <?php
                                                                        if(false)
                                                                        {
                                                                        ?>
                                                                        <!-- customized_question_view create mode @mitesh@24112025#QuestionScreenCustomizedUI -->
                                                                        <div class="col-md-3 border">
                                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                                <label class="round-switch">
                                                                                    <input type="checkbox" class="customized_question_view" name="customized_question_view" id="customized_question_view" value="1" />
                                                                                    <span></span>
                                                                                </label>
                                                                            </span>
                                                                            Customized Question View
                                                                            <div class="customized_question_options mt-3" id="customized_question_options" style="display: none;">
                                                                                <div class="m-radio-inline">
                                                                                    <label class="m-radio mt-3">
                                                                                        <input type="radio" name="customized_question_ui_value" value="col-md-12" style="scale:1.3" /> 1 Question in Row
                                                                                        <span></span>
                                                                                    </label>
                                                                                    <label class="m-radio">
                                                                                        <input type="radio" name="customized_question_ui_value" value="col-md-6" style="scale:1.3" />  2 Question in Row
                                                                                        <span></span>
                                                                                    </label>
                                                                                    <label class="m-radio">
                                                                                        <input type="radio" name="customized_question_ui_value" value="col-md-4" style="scale:1.3" />  3 Question in Row
                                                                                        <span></span>
                                                                                    </label>
                                                                                    <label class="m-radio">
                                                                                        <input type="radio" name="customized_question_ui_value" value="col-md-3" style="scale:1.3" />  4 Question in Row
                                                                                        <span></span>
                                                                                    </label>
                                                                                    <label class="m-radio">
                                                                                        <input type="radio" name="customized_question_ui_value" value="col-md-2" style="scale:1.3" />  6 Question in Row
                                                                                        <span></span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <!-- end@mitesh@24112025#QuestionScreenCustomizedUI -->
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                        <!-- </div> -->
                                                                        <!-- Show this while external view is enable -->
                                                                        <!-- <div class="form-group m-form__group row externalViewOptions" style="<?= ($qvalue->show_external_view_flag == 1) ? '' : 'display: none;' ?> padding-left: 24px;"> -->
                                                                        <div class="row externalViewOptions pl-3 pr-3" style="<?= ($qvalue->show_external_view_flag == 1) ? 'display: none' : 'display: none;' ?> ">
                                                                            <!-- <div class="row form-group m-form__group row pl-0" style="border: 1px solid #ccc; border-radius: 0.30rem;"> -->

                                                                                <div class="col-md-3 border">
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_question_remark" value="1">
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; Remark&nbsp;&nbsp;&nbsp;
                                                                                </div>

                                                                                <div class="col-md-3 border">
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_answer_remark_required" value="1">
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; Remark Mandatory&nbsp;&nbsp;&nbsp;
                                                                                </div>

                                                                                <div class="col-md-3 border">
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_question_nc" value="1" class="is_nc_flag">
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; NC &nbsp;&nbsp;&nbsp;
                                                                                </div>
                                                                                <span class="department_wise_nc col-md-3 border" style="display: none">
                                                                                    <div class="">
                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                            <label class="round-switch">
                                                                                                <input type="checkbox" name="is_department_wise_nc" value="1">
                                                                                                <span></span>
                                                                                            </label>
                                                                                        </span>
                                                                                        &nbsp; Department Wise NC &nbsp;&nbsp;&nbsp;
                                                                                    </div>
                                                                                </span>
                                                                                <span class="department_wise_nc col-md-3 border" style="display: none">
                                                                                    <div class="">
                                                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                                                            <label class="round-switch">
                                                                                                <input type="checkbox" name="is_multi_nc_user_selection" value="1">
                                                                                                <span></span>
                                                                                            </label>
                                                                                        </span>
                                                                                        &nbsp; Multiple NC User Selection &nbsp;&nbsp;&nbsp;
                                                                                    </div>
                                                                                </span>

                                                                                <div class="col-md-3 border">
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_na" value="1">
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; NA &nbsp;&nbsp;&nbsp;
                                                                                </div>

                                                                                <div class="col-md-3 border">
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_question_improvement" value="1">
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; Improvement &nbsp;&nbsp;&nbsp;
                                                                                </div>

                                                                                <div class="col-md-3 border">
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_question_rnc" value="1">
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; RNC&nbsp;&nbsp;&nbsp;
                                                                                </div>
                                                                                <div class="col-md-3 border">
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_task_completion_image_required" value="1">
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                                                                                </div>

                                                                                <div class="col-md-3 border">
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" name="is_dynamic_completion_date" value="1">
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;
                                                                                </div>
                                                                                <!-- @Maulik@11062024  new create question-->
                                                                                <div class="col-md-3 border"><!--  @shraddha- commented by shraddha -->
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" class="isNumberVal" name="is_number_value" id="numberValue" value="1" />
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; Number Value&nbsp;&nbsp;&nbsp;
                                                                                    <div class="alphaNumericVal mt-3" id="alphaNumeric" style="display:none;">
                                                                                        <div class="m-radio-inline">
                                                                                            <label class="m-radio mt-3">
                                                                                                <input type="radio" id="value" name="is_number_val" value="1" style="scale:1.3" /> Value
                                                                                                <span></span>
                                                                                            </label>
                                                                                            <label class="m-radio">
                                                                                                <input type="radio" name="is_number_val" id="alpha_numeric" value="2" style="scale:1.3" /> Alpha Numeric
                                                                                                <span></span>
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <!-- @maulik@21062024 enable attachment new create -->
                                                                                <div class="col-md-3 border">
                                                                                    <span class="m-switch m-switch--outline m-switch--warning">
                                                                                        <label class="round-switch">
                                                                                            <input type="checkbox" class="enableAttachment" name="enable_attachment" id="enableAttachment" value="1" />
                                                                                            <span></span>
                                                                                        </label>
                                                                                    </span>
                                                                                    &nbsp; Enable Attachment&nbsp;&nbsp;&nbsp;
                                                                                    <div class="emageAttachmentVal mt-3" id="enable_attachment<?= $qvalue->question_id ?>" style="display:none;">
                                                                                        <div class="m-radio-inline">
                                                                                            <label class="m-radio mt-3">
                                                                                                <input type="radio" id="mendatory" name="enable_attachment_val" value="1" style="scale:1.3" /> Mandatory
                                                                                                <span></span>
                                                                                            </label>
                                                                                            <label class="m-radio">
                                                                                                <input type="radio" name="enable_attachment_val" id="non_mendatory" value="2" style="scale:1.3" /> Non Mandatory
                                                                                                <span></span>
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            <!-- </div> -->
                                                                        </div>
                                                                        <!-- end -->
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane fade" id="nav-flags" role="tabpanel" aria-labelledby="nav-flags-tab">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Maximum Question Number
                                                                                </label>
                                                                                <input placeholder="Enter Maximum Question Number" class="form-control m-input" type="number" value="" name="fvf_max_question_number">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label mr-3">
                                                                                Local Image Directory
                                                                                </label>                                                                                                                                                                                                
                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                    <label class="round-switch">
                                                                                        <input type="checkbox" name="is_local_directory" value="1">
                                                                                        <span></span>
                                                                                    </label>
                                                                                </span>
                                                                                <input placeholder="Enter image directory" class="form-control m-input" type="text" value="" name="local_directory_path">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Question Image
                                                                                </label>
                                                                                <span style="margin-left: 80%; display: none;" id="removeImageIcon"><a href="#" id="imageRemove">Remove Image</a></span>
                                                                                <input class="form-control m-input" type="file" value="" accept="image/png, image/jpeg, image/jpg" name="question_image" onchange="readImageUpload1(this);">
                                                                                <img id="imagepreview" src="" alt="" />
                                                                            </div>
                                                                        </div>
                                                                        <!-- // add question video #vipin@20may2023  -->
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Question Video
                                                                                </label>
                                                                                <span style="margin-left: 79%; display: none;" id="removeVideoIcon"><a href="#" id="videoRemove">Remove Video</a></span>
                                                                                <input class="form-control m-input" accept="video/mp4,video/x-m4v,video/*" type="file" value="" name="question_video" onchange="readVideoUpload(this);">
                                                                                <video style="display: none;" id="videopreview" controls height="300" width="400"></video>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- // add question pdf #vipin@22june2023  -->
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Question PDF
                                                                                </label>
                                                                                <span style="margin-left: 79%; display: none;" id="removePDFIcon"><a href="#" id="pdfRemove">Remove PDF</a></span>
                                                                                <input class="form-control m-input" accept="application/pdf" type="file" value="" name="question_pdf" onchange="readPDFUpload(this);">
                                                                                <embed style="display: none;" type="application/pdf" height="700px" width="500" id="pdfpreview">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label>ESG Report Flags</label>
                                                                                <select class="form-control flagDrp" name="esg_report_flag" style="width: 100%;" placeholder="Select Flag">
                                                                                    <option value="">Select Flag</option>
                                                                                    <?php foreach ($flags as $flg => $flg_vl) : ?>
                                                                                        <option value="<?= $flg; ?>"><?= $flg_vl; ?></option>
                                                                                    <?php endforeach; ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> NC Label </label>
                                                                                <input class="form-control m-input" type="text" value="NC" name="question_nc" placeholder="Enter NC Label">
                                                                            </div>
                                                                        </div>
                                                                        <!-- //@mitesh@19022026#NaLabelDynamic -->
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> NA Label </label>
                                                                                <input class="form-control m-input" type="text" value="NA" name="question_na" placeholder="Enter NA Label">
                                                                            </div>
                                                                        </div>
                                                                        <!-- //@mitesh@24022026#NotAuditedButton -->
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Not Audited Label </label>
                                                                                <input class="form-control m-input" type="text" value="Not Audited" name="question_not_audited" placeholder="Enter Not Audited Label">
                                                                            </div>
                                                                        </div>
                                                                        <!-- //@Nilesh@19032026#RNC audit Button -->
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> RNC Label </label>
                                                                                <input class="form-control m-input" type="text" value="RNC" name="question_rnc" placeholder="Enter RNC Label">
                                                                            </div>
                                                                        </div>
                                                                        <!-- @shraddha@15062024 - add new field Number Value --->
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Number Value </label>
                                                                                <input class="form-control m-input" type="text" value="" name="number_value_label" placeholder="Enter Number Value">
                                                                            </div>
                                                                        </div>
                                                                        <!-- end shraddha code --->
                                                                        <!-- @kiran@03072025#feature_answer_remark_label -->
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Answer Remark Label </label>
                                                                                <input class="form-control m-input" type="text" value="" name="answer_remark_label" placeholder="Enter Answer Remark">
                                                                            </div>
                                                                        </div>
                                                                        <!-- @kiran@03072025#feature_answer_remark_label -->

                                                                        <!-- //@kiran@01092025#isrepeatquestion -->
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Repeat Question Label </label>
                                                                                <input class="form-control m-input" type="text" value="" name="repeat_question_label" placeholder="Enter Repeat Question label">
                                                                            </div>
                                                                        </div>
                                                                        <!-- //@kiran@01092025#isrepeatquestion -->
                                                                    </div>
                                                                </div>

                                                                <div class="tab-pane fade" id="nav-formula" role="tabpanel" aria-labelledby="nav-formula-tab">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">
                                                                                    Answer Formula : <span>(Example : ({questionid} + {question_id}) * 100 )</span>
                                                                                </label>
                                                                                <input placeholder="Enter Answer" class="form-control m-input" type="text" value="" name="esg_answer_formula">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                    <label class="round-switch mr-2">
                                                                                        <input type="checkbox" class="checkbox_sizecls" name="is_energy_difference_report" value="1">
                                                                                        <span></span>
                                                                                    </label>
                                                                                </span>
                                                                                Is Energy Difference
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label">
                                                                                    Energy Consumption Formula
                                                                                </label>
                                                                                <input placeholder="Enter Energy Consumption" class="form-control m-input" type="text" value="" name="is_energy_consumption_formula">
                                                                            </div>
                                                                            <div style="width:100%;">
                                                                                <span>Notes) : Possible Formula : A as Today reading B as Yesterday reading</span>
                                                                                <ul>
                                                                                    <li>(A - B) * 20000</li>
                                                                                    <li>(A) * 20000</li>
                                                                                    <li>(B) * 20000</li>
                                                                                    <li>Leave blank for today reading</li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="tab-pane fade" id="nav-tag" role="tabpanel" aria-labelledby="nav-tag-tab">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Tag Name </label>
                                                                                <select class="form-control" id="global_tag_id" name="global_tag_id" style="width: 100%;">
                                                                                    <option value="">---Select Tag---</option>
                                                                                    <?php
                                                                                    foreach ($globaltag_list as $key => $value) {
                                                                                    ?>
                                                                                        <option value="<?= $value->global_tag_id; ?>"><?= $value->global_tag_name; ?></option>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <!-- @kiran@10012025#questionncapprovers -->
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> NC approvers </label>
                                                                                <select class="form-control" id="question_nc_approvers" name="question_nc_approvers" style="width: 100%;" multiple>
                                                                                    <option value="">---Select Approvers---</option>
                                                                                    <?php foreach ($ncapprovers as $key => $value) { ?>
                                                                                        <option value="<?= $value->user_id; ?>"><?= $value->name; ?></option>
                                                                                    <?php } ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <!-- end@kiran -->
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane fade" id="nav-question-info" role="tabpanel" aria-labelledby="nav-question-info-tab">
                                                                    <!-- @maulik@12-11-2024 ##-question-prefix -->
                                                                    <div class="row">
                                                                        <div class="col-md-12 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label" for="question-prefix">Question Prefix</label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_prefix" placeholder="Enter Prefix ##">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- end -->
                                                                    <div class="row">
                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Question Information 1
                                                                                </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_info" placeholder="Enter Question">
                                                                            </div>
                                                                            <!--@gunjan@12072024-Add checkbox for Question Information2-->
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" name="informationCheckbox1">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="informationTextColor1" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Question Information 2 </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_info_2" placeholder="Enter Question">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" id="informationCheckbox2" name="informationCheckbox2">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="informationTextColor2" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Question Information 3 </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_info_3" placeholder="Enter Question">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" id="informationCheckbox3" name="informationCheckbox3">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="informationTextColor3" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Question Information 4 </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_info_4" placeholder="Enter Question">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" id="informationCheckbox4" name="informationCheckbox4">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="informationTextColor4" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Question Information 5 </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_info_5" placeholder="Enter Question">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" id="informationCheckbox5" name="informationCheckbox5">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="informationTextColor5" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <hr/>
                                                                    <div class="row mt-5">
                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Question Specification 1 </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_specification1" placeholder="Enter Question">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" name="specificationCheckbox1">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="specificationTextColor1" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Question Specification 2 </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_specification2" placeholder="Enter Question">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" name="specificationCheckbox2">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="specificationTextColor2" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Question Specification 3 </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_specification3" placeholder="Enter Question">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" name="specificationCheckbox3">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="specificationTextColor3" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Question Specification 4 </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_specification4" placeholder="Enter Question">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" name="specificationCheckbox4">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="specificationTextColor4" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Question Specification 5 </label>
                                                                                <input class="form-control m-input" type="text" value="" name="question_specification5" placeholder="Enter Question">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <div class="m-checkbox-inline">
                                                                                    <label class="m-checkbox m-checkbox--brand">
                                                                                        <input type="checkbox" name="specificationCheckbox5">Show info in I button
                                                                                        <span></span>
                                                                                    </label>

                                                                                    <!--@gunjan@12072024-Add color option for Question Information1-->
                                                                                    <input class="ml-3" type="color" id="textColor" name="specificationTextColor5" value="">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- @mitesh-13062024 -->
                                                                <div class="tab-pane fade" id="nav-drilldown" role="tabpanel" aria-labelledby="nav-drilldown-tab">
                                                                    <div class="row">
                                                                        <!-- @kiran@17102024#answerreferenceaudit -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                    <label class="round-switch" title="If the value of this field is 1, it means the data for this question's options is a checklist and uses the drill-down answer type. The user can perform an audit from the audit detail screen by clicking the answer to this question, and the answer will be the checklist ID.">
                                                                                        <input type="checkbox" name="is_answer_reference_audit" value="1">
                                                                                        <span></span>
                                                                                    </label>
                                                                                </span>
                                                                                &nbsp; Enable Answer Reference Audit (Data as Checksheet List)&nbsp;&nbsp;&nbsp;
                                                                            </div>
                                                                        </div>
                                                                        <!-- <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                                    <label class="round-switch" title="In case of repeat section, exclude all those values which selected in another section(s)">
                                                                                        <input type="checkbox" name="drilldown_exclude_same_option" value="1">
                                                                                        <span></span>
                                                                                    </label>
                                                                                </span>
                                                                                &nbsp; Exclude Same Option Selection&nbsp;&nbsp;&nbsp;
                                                                            </div>
                                                                        </div> -->
                                                                        <!-- End@kiran -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label class="form-label"> Add API URL </label>
                                                                                <!-- @maulik@20032025 ## use htmlspecialchars function in api url -->
                                                                                <input class="form-control m-input" type="text" value="" name="drilldown_api" placeholder="Enter API URL">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <div class="form-group">
                                                                                <label for="example-email-input" class="form-label">
                                                                                    Select Relational Question
                                                                                </label>
                                                                                <select class="form-control " id="drilldown_relational_qn_id" name="drilldown_relational_qn_id" style="width: 100%;" placeholder="Select Question">
                                                                                    <option value="">---Select Question---</option>
                                                                                    <?php
                                                                                    if (!$isQuestionListEmpty) {
                                                                                        foreach ($relational_data as $key => $qData) {
                                                                                    ?>
                                                                                            <option value="<?= $qData->fvf_main_field_id; ?>" <?= isset($qvalue) && $qvalue->drilldown_relational_qn_id == $qData->fvf_main_field_id ? 'selected' : ''; ?>>#<?= $qData->fvf_main_field_id; ?> - <?= $qData->fvf_main_field_name; ?></option>
                                                                                    <?php
                                                                                        }
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- @mitesh-13062024 -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="m-portlet__body">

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
                                                        <button type="button" class="btn btn-success close" data-dismiss="modal" style="color: #fff; text-shadow: unset; opacity: 1;"> Save </button>
                                                        <button type="button" class="btn btn-secondary close" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">Enter Question</label>
                                <textarea class="form-control m-input questionName" name="question_name_edit[1]" required="" rows='4' placeholder="Question Name"></textarea>
                            </div>
                        </div>
                        <!-- //@kiran@15042025#universal_tag_id -->
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-md-5 pl-0 pr-0">
                                    <div class="form-group">
                                        <label class="form-label">Universal Tag Id</label>
                                        <input class="form-control m-input universal_tag_id" type="number" name="universal_tag_id[1]" value="" placeholder="Universal Tag Id" />
                                    </div>
                                </div>
                                <!-- end -->
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label class="form-label">Answer Type</label>
                                        <select class="form-control m-input" style="width:100%" onchange="showDataPopUp(1)" id="answer_type" name="answer_type_edit[1]">
                                            <option value="Textbox" data-rel='assets/image_used/text.svg' selected>Textbox</option>
                                            <option value="DateTime" data-rel='assets/image_used/video-time.svg'> DateTime</option>
                                            <option value="Date" data-rel='assets/image_used/calendar-2.svg'>Date</option>
                                            <option value="Time" data-rel='assets/image_used/clock.svg'> Time</option>
                                            <option value="no_answer_type" data-rel='assets/image_used/minus-square.svg'>No Answer Type</option>
                                            <option value="Checkbox" data-rel='assets/image_used/tick-circle.svg'>Checkbox</option>
                                            <option value="Dropdown" data-rel='assets/image_used/arrow-square-down.svg'>Dropdown</option>
                                            <option value="Number" data-rel='assets/image_used/24-support.svg'>Number</option>
                                            <option value="Scoring" data-rel='assets/image_used/align-horizontally.svg'>Scoring</option>
                                            <option value="Radio" data-rel='assets/image_used/level.svg'>Radio</option>
                                            <option value="Resource" data-rel='assets/image_used/box.svg'>Resource</option>
                                            <option value="Material" data-rel='assets/image_used/truck.svg'>Material</option>
                                            <option value="sku" data-rel='assets/image_used/maximize.svg'>SKU</option>
                                            <option value="User" data-rel='assets/image_used/user.svg'>User</option>
                                            <option value="Api" data-rel='assets/image_used/driver.svg'>Api</option>
                                            <option value="QrBarCode" data-rel='assets/image_used/scanner.svg'>QrBarCode</option>
                                            <option value="QrCode" data-rel='assets/image_used/scan-barcode.svg'>QrCode</option>
                                            <option value="Attachment" data-rel='assets/image_used/paperclip-2.svg'>Attachment</option>
                                            <option value="Location" data-rel='assets/image_used/location.svg'>Location</option>
                                            <option value="ocr_scan" data-rel='assets/image_used/finger-scan.svg'>OCR Scan</option>
                                            <option value="Linked" data-rel='assets/image_used/link.svg'>Linked</option>
                                            <option value="SpecialBarcode" data-rel='assets/image_used/spacebar-code.svg'>SpecialBarcode</option>
                                            <option value="rfid" data-rel='assets/image_used/iframe.svg'>rfid</option>
                                            <option value="MultipleImage" data-rel='assets/image_used/multi-image.svg'>MultipleImage</option>
                                            <option value="Bluetooth" data-rel='assets/image_used/bluetooth-circle.svg'>Bluetooth</option>
                                            <option value="Email" data-rel='assets/image_used/sms-notification.svg'>Email</option>
                                            <option value="ExternalApi" data-rel='assets/image_used/keyboard.svg'>External API</option>
                                            <option value="Shift" data-rel='assets/image_used/people.svg'>Shift</option>
                                            <option value="DrillDown" data-rel='assets/image_used/external-drive.svg'>DrillDown</option>
                                            <option value="scan_to_api" data-rel='assets/image_used/scan-barcode.svg'>Scan To Api</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <span style="padding: 8px;" class="btn btn-primary questionInfo float-right ml-3" data-rel="1"> <img src="<?= site_url(); ?>assets/image_used/info-circle.svg" class="mr-2"> Information</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="previewModal" class="modalPreview">
        <!-- Modal content -->
        <div class="modal-content-preview">
            <span class="close">&times;</span>
            <hr />
            <div class="modalPreviewBodyContent">
            </div>
            <div class="modalAction">
                <div class="m-form__actions">
                    <div class="row">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section Cloning with clone button -->
<div id="cloneSectionWithCloneButton" style="display: none;">
    <div class="creationCLoneSection" id="">
        <div class="innerElements" id="innerElements_1_1">
            <div class="hiddenTypes1">

                <div class="modal">

                    <!-- Modal content -->
                    <div class="modal-content">
                        <span class="close">&times;</span>
                        <hr />

                        <input type="hidden" name="element_id" class="element_id" value="">
                        <div class="modalBodyContent">

                        </div>

                    </div>
                </div>

            </div>
            <div class="questionInformationPopup">
                <div class="quesInfoModal">
                    <div class="modal-content">
                        <div>
                            <span class="close" style="float: left; text-shadow: none; color: #fff;"><a class="btn btn-success">Save</a> </span>
                            <span class="close pl-2" style="float: left;"><a class="btn btn-secondary">Back</a> </span>
                        </div>
                        <hr />
                        <div class="modalBodyContent">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet__body">
                                        <nav>
                                            <div class="nav nav-pills" id="nav-tab" role="tablist">
                                                <a class="nav-item nav-link active" id="nav-settings-tab" data-toggle="tab" href="#nav-settings" role="tab" aria-controls="nav-settings" tag aria-selected="false">Check Control</a>
                                                <a class="nav-item nav-link" id="nav-flags-tab" data-toggle="tab" href="#nav-flags" role="tab" aria-controls="nav-flags" aria-selected="false">Flags</a>
                                                <a class="nav-item nav-link" id="nav-formula-tab" data-toggle="tab" href="#nav-formula" role="tab" aria-controls="nav-formula" aria-selected="false">Formula</a>
                                                <a class="nav-item nav-link" id="nav-tag-tab" data-toggle="tab" href="#nav-tag" role="tab" aria-controls="nav-tag" tag aria-selected="false">Tags & Approvers</a>
                                                <a class="nav-item nav-link " id="nav-question-info-tab" data-toggle="tab" href="#nav-question-info" role="tab" aria-controls="nav-question-info" aria-selected="true">Question Info</a>
                                                <a class="nav-item nav-link " id="nav-drilldown-tab" data-toggle="tab" href="#nav-drilldown" role="tab" aria-controls="nav-drilldown" aria-selected="true">API Data</a>
                                            </div>
                                        </nav>
                                        <div class="tab-content" id="nav-tabContent">
                                            <div class="tab-pane fade show active" id="nav-settings" role="tabpanel" aria-labelledby="nav-settings-tab">

                                                <div class="form-group m-form__group row pl-3">
                                                    <label>Select Nc Types : </label>
                                                </div>

                                                <div class="form-group m-form__group row pl-0">
                                                    <div class="col-md-3">
                                                        <label class="round-switch">
                                                            <input type="checkbox" name="is_displayIn_lesserEqual" value="1">
                                                            <span class="round-slider"></span>
                                                        </label>
                                                        &nbsp; Enable <= </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_displayIn_greaterEqual" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Enable >=
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_displayIn_QR" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Display In-QR
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_critical_point_mapping" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Critical Point Mapping
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_info_display_view" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Display Info in Question
                                                            </div>



                                                            <div class="col-md-3" id="is_submit_onselect">
                                                                <label class="round-switch">
                                                                    <span><input type="checkbox" name="is_submit_onselect" value="1">
                                                                        <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Is Submit Onselect</span>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_countermeasure_required" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Countermeasure Show
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_targetdate_required" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Targetdate Show
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="show_external_view_flag" value="1" class="show_external_view_flag">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Show external view
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="image_attachment" value="1" id="image_attachment">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Enable Image Attachment
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_camera_only" value="1" id="is_camera_only">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Allow Camera Only
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_autofill_answer" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Autofill Answer
                                                            </div>

                                                            <!-- @kiran@16042025- Date Auto select based on flag-->
                                                            <div class="col-md-3" id="is_defaultdate_selected">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_defaultdate_selected" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp;Default Date Auto-Selected
                                                            </div>
                                                            <!-- end@kiran -->

                                                            <span class="mandatory_image col-md-4" style="display: none;">

                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="image_attachment_mandatory" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Image Attachment Mandatory
                                                            </span>

                                                            <?php if ($mainform_data->is_hira_checksheet) : ?>
                                                                <div class="col-md-3">
                                                                    <label class="round-switch">
                                                                        <input type="checkbox" name="is_concern_question" value="1" id="is_concern_question">
                                                                        <span class="round-slider"></span>
                                                                    </label>
                                                                    &nbsp; Is Concern Question
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label class="round-switch">
                                                                        <input type="checkbox" name="is_rpn_question" value="1" id="is_rpn_question">
                                                                        <span class="round-slider"></span>
                                                                    </label>
                                                                    &nbsp; Is RPN Question
                                                                </div>

                                                                <!-- //@kiran@01092025#isrepeatquestion -->
                                                                <div class="col-md-3">
                                                                    <label class="round-switch">
                                                                        <input type="checkbox" name="is_repeat_question" value="1">
                                                                        <span class="round-slider"></span>
                                                                    </label>
                                                                    &nbsp; Is Repeat Question
                                                                </div>
                                                                <!-- end -->

                                                            <?php endif; ?>

                                                    </div>
                                                    <div class="form-group m-form__group row externalViewOptions" style="display: none;padding-left: 24px;">
                                                        <div class="row form-group m-form__group row pl-0" style="border: 1px solid #ccc; border-radius: 0.30rem;">

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_question_remark" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Remark
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_answer_remark_required" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Remark Mandatory
                                                            </div>



                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_question_nc" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; NC
                                                            </div>



                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_na" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; NA
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_question_improvement" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Improvement
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_question_rnc" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; RNC
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_task_completion_image_required" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Task Completion Image Mandatory
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_dynamic_completion_date" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Enable Dynamic Completion Date
                                                            </div>

                                                            <!-- @Maulik@11062024 -->
                                                            <div class="col-md-12 row" style="padding-left: 30px;"><!--  @shraddha- commented by shraddha -->
                                                                <label class="round-switch">
                                                                    <input type="checkbox" class="isNumberVal" name="is_number_value[<?= $qvalue->question_id ?>]" id="numberValue_<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_number_value != 0) ? "checked" : ''; ?> />
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Number Value&nbsp;&nbsp;&nbsp;
                                                                <div class="alphaNumericVal" id="alphaNumeric_<?= $qvalue->question_id ?>" style="<?php if ($qvalue->is_number_value == 0) {
                                                                                                                                                        echo 'display:none;';
                                                                                                                                                    } ?>">
                                                                    <input type="radio" name="is_number_val<?= $qvalue->question_id ?>" id="value<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->is_number_value == 1) ? "checked" : ''; ?> style="scale:1.3" />&nbsp; Value&nbsp;&nbsp;&nbsp;<!-- default checked -->
                                                                    <input type="radio" name="is_number_val<?= $qvalue->question_id ?>" id="alpha_numeric<?= $qvalue->question_id ?>" value="2" <?= ($qvalue->is_number_value == 2) ? "checked" : ''; ?> style="scale:1.3">&nbsp; Alpha Numeric&nbsp;&nbsp;&nbsp;
                                                                </div>
                                                            </div>
                                                            <!-- end -->
                                                        </div>
                                                    </div>
                                                    <!-- end -->

                                                </div>

                                                <div class="tab-pane fade" id="nav-question-info" role="tabpanel" aria-labelledby="nav-question-info-tab">
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Information
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="" name="question_info">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Information 2
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="" name="question_info_2">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Information 3
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="" name="question_info_3">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Information 4
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="" name="question_info_4">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Information 5
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="" name="question_info_5">
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="nav-flags" role="tabpanel" aria-labelledby="nav-flags-tab">
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Maximum Question Number
                                                        </label>
                                                        <input class="form-control m-input" type="number" value="" name="fvf_max_question_number">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Local Image Directory
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_local_directory" value="1">
                                                                <span class="round-slider"></span>
                                                            </label>
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="" name="local_directory_path">
                                                    </div>

                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Image
                                                        </label><span style="margin-left: 79%; display: none;" id="removeImageIcon"><a href="#" id="imageRemove">Remove Image</a></span>
                                                        <input class="form-control m-input" type="file" value="" accept="image/png, image/jpeg, image/jpg" name="question_image" onchange="readImageUpload1(this);">
                                                        <img id="imagepreview" src="" alt="" />
                                                    </div>

                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Video
                                                        </label><span style="margin-left: 79%; display: none;" id="removeVideoIcon"><a href="#" id="videoRemove">Remove Video</a></span>

                                                        <input class="form-control m-input" accept="video/mp4,video/x-m4v,video/*" type="file" value="" name="question_video" onchange="readVideoUpload(this);">
                                                        <video style="display: none;" id="videopreview" controls height="300" width="400"></video>
                                                    </div>

                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question PDF
                                                        </label><span style="margin-left: 79%; display: none;" id="removePDFIcon"><a href="#" id="pdfRemove">Remove PDF</a></span>

                                                        <input class="form-control m-input" accept="application/pdf" type="file" value="" name="question_pdf" onchange="readPDFUpload(this);">
                                                        <embed style="display: none;" type="application/pdf" height="700px" width="500" id="pdfpreview">
                                                    </div>

                                                    <div class="form-group m-form__group row">
                                                        <label>ESG Report Flags</label>
                                                        <select class="form-control flagDrp" name="esg_report_flag" style="width: 100%;">
                                                            <option value="">Select Flag</option>
                                                            <?php foreach ($flags as $flg => $flg_vl) : ?>
                                                                <option value="<?= $flg; ?>"><?= $flg_vl; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            NC Label
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="NC" name="question_nc">
                                                    </div>
                                                    <!-- @shraddha@17062024 - add new field Number Value --->
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Number Value</label>
                                                        <input class="form-control m-input" type="text" value="" name="number_value_label">
                                                    </div>
                                                    <!-- end shraddha code --->

                                                </div>

                                                <div class="tab-pane fade" id="nav-formula" role="tabpanel" aria-labelledby="nav-formula-tab">
                                                    <div class="form-group m-form__group row">
                                                        <label>Answer Formula : <span>(Example : <strong>({questionid} + {question_id}) * 100</strong> )</span></label>
                                                        <input class="form-control m-input" type="text" value="" name="esg_answer_formula">
                                                    </div>

                                                    <!-- Energy report -->
                                                    <hr>
                                                    <div class="form-group m-form__group row">
                                                        <label>Energy Consumption Formula</label>
                                                        <div style="width:100%;">
                                                            <span>Notes) : Possible Formula : A as Today reading B as Yesterday reading</span>
                                                            <ul>
                                                                <li>(A - B) * 20000</li>
                                                                <li>(A) * 20000</li>
                                                                <li>(B) * 20000</li>
                                                                <li>Leave blank for today reading</li>
                                                            </ul>
                                                        </div>
                                                        <input class="form-control m-input" type="text" value="" name="is_energy_consumption_formula">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <input type="checkbox" class="checkbox_sizecls" name="is_energy_difference_report" value="1">&nbsp; Is Energy Difference&nbsp;&nbsp;&nbsp;
                                                    </div>
                                                    <!-- end -->
                                                </div>

                                                <div class="tab-pane fade" id="nav-tag" role="tabpanel" aria-labelledby="nav-tag-tab">
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Tag Name
                                                        </label>
                                                        <select class="form-control" id="global_tag_id" name="global_tag_id" style="width: 100%;">
                                                            <option value="">---Select Tag---</option>
                                                            <?php
                                                            foreach ($globaltag_list as $key => $value) {
                                                            ?>
                                                                <option value="<?= $value->global_tag_id; ?>"><?= $value->global_tag_name; ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <!-- @kiran@10012025#questionncapprovers -->
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            NC approvers
                                                        </label>
                                                        <select class="form-control" id="question_nc_approvers" name="question_nc_approvers" style="width: 100%;" multiple>
                                                            <option value="">---Select Approvers---</option>
                                                            <?php foreach ($ncapprovers as $key => $value) { ?>
                                                                <option value="<?= $value->user_id; ?>"><?= $value->name; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <!-- end@kiran -->
                                                </div>

                                                <!-- @mitesh-13062024 -->
                                                <div class="tab-pane fade" id="nav-drilldown" role="tabpanel" aria-labelledby="nav-drilldown-tab">
                                                    <div class="row col-md-12" style="margin: 2px;padding: 13px;margin-bottom: 17px;border: 1px solid #ccc;">
                                                        <!-- @kiran@17102024#answerreferenceaudit -->
                                                        <div class="row col-md-12">
                                                            <div class="col-md-6">
                                                                <label class="round-switch" title="If the value of this field is 1, it means the data for this question's options is a checklist and uses the drill-down answer type. The user can perform an audit from the audit detail screen by clicking the answer to this question, and the answer will be the checklist ID.">
                                                                    <input type="checkbox" name="is_answer_reference_audit" value="1">
                                                                    <span class="round-slider"></span>
                                                                </label>
                                                                &nbsp; Enable Answer Reference Audit (Data as Checksheet List)&nbsp;&nbsp;&nbsp;
                                                            </div>
                                                        </div>
                                                        <!-- End@kiran -->
                                                        <div class="col-md-6 mb-3">
                                                            <label for="example-email-input" class="form-label">
                                                                Add API URL
                                                            </label>
                                                            <input class="form-control m-input" type="text" value="" name="drilldown_api">
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label for="example-email-input" class="form-label">
                                                                Select Relational Question
                                                            </label>
                                                            <select class="form-control " id="drilldown_relational_qn_id" name="drilldown_relational_qn_id" style="width: 100%;">
                                                                <option value="">---Select Question---</option>
                                                                <?php
                                                                if (!$isQuestionListEmpty) {
                                                                    foreach ($relational_data as $key => $qData) {
                                                                ?>
                                                                        <option value="<?= $qData->fvf_main_field_id; ?>" <?= isset($qvalue) && $qvalue->drilldown_relational_qn_id == $qData->fvf_main_field_id ? 'selected' : ''; ?>>#<?= $qData->fvf_main_field_id; ?> - <?= $qData->fvf_main_field_name; ?></option>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- @mitesh-13062024 -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group m-form__group row pl-3 pr-3">
                    <div class="col-md-8">
                        <textarea class="form-control m-input questionName" name="question_name_edit[1]" required="" rows='4' placeholder="Question Name"></textarea>
                        <!-- <input class="form-control m-input questionName" type="text" value="" id="example-email-input" name="question_name_edit[1]" required="" placeholder="Question Name"> -->
                    </div>
                    <div class="col-md-4">
                        <div class="col-md-12 mb-3 pl-0 pr-0" style="display:inline-flex;">
                            <div class="col-md-8 btn-group pr-0">
                                <select class="form-control m-input " onchange="showDataPopUp(1)" id="answer_type" name="answer_type_edit[1]">
                                    <option data-rel='assets/image_used/texr_blue.svg' value="Textbox">Textbox</option>
                                    <option data-rel='assets/image_used/datetime_blue.png' selected value="DateTime">DateTime</option>
                                    <option data-rel='assets/image_used/date_blue.svg' value="Date">Date</option>
                                    <option data-rel='assets/image_used/datetime_blue.png' value="Time">Time</option>
                                    <option data-rel='assets/image_used/NoAnswer_Blue.png' value="no_answer_type">No Answer Type</option>
                                    <option data-rel='assets/image_used/check-box_blue.svg' value="Checkbox">Checkbox</option>
                                    <option data-rel='assets/image_used/drodown_blue.svg' value="Dropdown">Dropdown</option>
                                    <option data-rel='assets/image_used/number_blue.svg' value="Number">Number</option>
                                    <option data-rel='assets/image_used/slider_blue.svg' value="Scoring">Scoring</option>
                                    <option data-rel='assets/image_used/radiobutton_blue.svg' value="Radio">Radio</option>
                                    <option data-rel='assets/image_used/resources_blue.svg' value="Resource">Resource</option>
                                    <option data-rel='assets/image_used/Material_Blue.png' value="Material">Material</option>
                                    <option data-rel='assets/image_used/Material_Blue.png' value="sku">SKU</option>
                                    <option data-rel='assets/image_used/Users_Blue.png' value="User">User</option>
                                    <option data-rel='assets/image_used/api_blue.png' value="Api">Api</option>
                                    <option data-rel='assets/image_used/qrbarcode_blue.png' value="QrBarCode">QrBarCode</option>
                                    <option data-rel='assets/image_used/qrbarcode_blue.png' value="QrCode">QrCode</option>
                                    <option data-rel='assets/image_used/attachment_blue.png' value="Attachment">Attachment</option>
                                    <option data-rel='assets/image_used/location_blue.png' value="Location">Location</option>
                                    <option data-rel='assets/image_used/ocr_blue.png' value="ocr_scan">OCR Scan</option>
                                    <option data-rel='assets/image_used/linked_blue.png' value="Linked">Linked</option>
                                    <option data-rel='assets/image_used/special_barcode_blue.png' value="SpecialBarcode">SpecialBarcode</option>
                                    <option data-rel='assets/image_used/rfid_blue.png' value="rfid">rfid</option>
                                    <option data-rel='assets/image_used/multiple_image_blue.png' value="MultipleImage">MultipleImage</option>
                                    <option data-rel='assets/image_used/bluetooth_blue.png' value="Bluetooth">Bluetooth</option>
                                    <option data-rel='assets/image_used/email_blue.png' value="Email">Email</option>
                                    <option data-rel='assets/image_used/api_blue.png' value="ExternalApi">External API</option>
                                    <option data-rel='assets/image_used/shift_blue.png' value="Shift">Shift</option>
                                    <option data-rel='assets/image_used/drill_down.png' value="DrillDown">DrillDown</option>
                                    <option data-rel="assets/image_used/scan-barcode.svg" value="scan_to_api">Scan To Api</option>
                                </select>
                                <a class="btn btn-secondary popData" onclick="showDataPopUp(1)"><i class="fa fa-ellipsis-v" style="color: #ccc; font-size: 22px;"></i></a>
                            </div>
                            <div class="col-md-4">
                            </div>
                        </div>
                        <!-- //@kiran@15042025#universal_tag_id -->
                        <div class="col-md-12 mb-3">
                            <label>Universal Tag Id</label> 
                            <input type="number" name="universal_tag_id[1]" value="" placeholder="Universal Tag Id" class="form-control universal_tag_id"/>
                        </div>
                        <!-- end -->
                        <div class="col-md-12">
                            <span class="btn btn-primary questionInfo" data-rel="1">Information</span>
                            <!-- <span class="btn btn-primary cloneQuestion" data-rel="1"><i class="fa fa-clone"></i> Clone</span> -->
                            <span class="btn btn-danger removeQuestion" data-rel="1">Delete</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div id="previewModal" class="modalPreview">
        <!-- Modal content -->
        <div class="modal-content-preview">
            <span class="close">&times;</span>
            <hr />
            <div class="modalPreviewBodyContent">
            </div>
            <div class="modalAction">
                <div class="m-form__actions">
                    <div class="row">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="daysModel" tabindex="-1" role="dialog" aria-hidden="true" style="z-index:101;top:50px;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 100%;">
            <div class="modal-header" style="padding:10px;">
                <h5 class="modal-title">
                    Select Days
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="days_model_view">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <div class="modal fade" id="textboxSettingModel" tabindex="-1" role="dialog" aria-hidden="true" style="z-index:101;top:50px;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 80%;">
            <div class="modal-header" style="padding:10px;">
                <h5 class="modal-title">
                    Type Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="textbox_model_view">
                </div>
            </div>
            <div class="modal-footer" style="padding:10px;">
                <div class="row col-md-12" style="margin-right: 27px;">
                    <div class="col-md-7">
                        Case <span style="color:#ffb327; font-size: 11px;">##By Default Selection</span>
                    </div>
                    <div class="col-md-5">
                        <fieldset style="display: flex;border: 1px solid gainsboro; width: 140px;">
                            <div id="as-typed" data-value="1" class="select-text-type as-type text-transform btn btn-sm" title="As Typed">-</div>
                            <div id="uppercase" data-value="2" class="select-text-type uppercase text-transform btn btn-sm" title="Upper Case">AG</div>
                            <div id="lowercase" data-value="3" class="select-text-type lowercase text-transform btn btn-sm" title="Lower Case">ag</div>
                            <div id="titlecase" data-value="4" class="select-text-type titlecase text-transform btn btn-sm" title="Title Case">Ag</div>
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- <div class="modal fade" id="multiImageModel" tabindex="-1" role="dialog" aria-hidden="true" style="z-index:101;top:50px;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 100%;">
            <div class="modal-header" style="padding:10px;">
                <h5 class="modal-title">
                    Images Require To Attach
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="multi_image_model_view">
                </div>
            </div>
        </div>
    </div>
</div> -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/jquery/jquery.serializejson.min.js"> </script>

<script>
    //@mitesh@11022025 - To prevent multiple click of submit button at same time 
    $(document).ready(function() {
        $("#submitBtn").click(function(e) {
            e.preventDefault(); // Prevent the default form submission

            var btn = $(this);
            btn.prop("disabled", true); // Disable the button
            setTimeout(function() {
                btn.prop("disabled", false); // Enable the button after 2 seconds
                $("#questionForm").submit(); // Submit the form after 2 seconds
            }, 2000);
        });

        //@mitesh@21022025#LinkedAnswerTypeAutoSelect
        // $(".linked_answer_type").each(function() {
        //     linkedModulesChanged(this, "onload");
        // });
    });
</script>

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<!-- New Design Script -->
<script type="text/javascript">
    //@gunjan@22072024 - to display question info checkboxes on click on is_info_display_view
    function displayCheckbox(id) {
        var checkbox = $('#is_info_display_view_' + id).is(':checked');
        for (var i = 1; i <= 5; i++) {
            if (checkbox) {
                $('#informationCheckbox' + i + '_' + id).show();
            } else {
                $('#informationCheckbox' + i + '_' + id).hide();
            }
        }
    }
</script>

<script type="text/javascript">
    // @shraddha#
    $(document).on('click', '.isNumberVal', function() {
        if ($(this).prop('checked')) {
            $(this).closest('.externalViewOptions').find('.alphaNumericVal').show(); //@Maulik@11062024 - show value and alphanumeric radkio buttons
            $(this).closest('.externalViewOptions').find('.alphaNumericVal input[type=radio]:first').prop("checked", true); //@Maulik@11062024 - mark checked default
        } else {
            $(this).closest('.externalViewOptions').find('.alphaNumericVal').hide();
        }
    }); //End

    // @maulik@21062024 - enable attachment
    $(document).on('click', '.enableAttachment', function() {
        if ($(this).prop('checked')) {
            $(this).closest('.externalViewOptions').find('.emageAttachmentVal').show(); //@Maulik@11062024 - show value and alphanumeric radkio buttons
            $(this).closest('.externalViewOptions').find('.emageAttachmentVal input[type=radio]:first').prop("checked", true); //@Maulik@11062024 - mark checked default
        } else {
            $(this).closest('.externalViewOptions').find('.emageAttachmentVal').hide();
        }
    }); //End

    <?php
    if(false)
    {
    ?>
    // @mitesh@24112025#QuestionScreenCustomizedUI
    $(document).on('click', '.customized_question_view', function () {

        let box = $(this).closest('.col-md-3').find('.customized_question_options');

        if ($(this).prop('checked')) {
            box.show();
            box.find('input[type=radio]').first().prop("checked", true);
        } else {
            box.hide();
        }
    });
    //End@mitesh@24112025#QuestionScreenCustomizedUI
    <?php
    }
    ?>

    function getChcksheet(module_id, question_id) {
        
        let modalType = $("#linked-module-"+question_id).length;//if id with linked-module-{question_id} found then its edit modal else add modal @mitesh@24022024#

        if(module_id && module_id > 0 && modalType)
        {
            module_id = $("#linked-module-"+question_id).val();//Get the module id from selecte module in popup @mitesh@24022024#

            $.ajax({
                type: 'get',
                url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/getModuleChecksheets",
                data: {
                    module_id: module_id
                },
                success: function(data) {
                    let selectElement = $(`select[name="linked_checksheet_id[${question_id}]"]`);

                    // Store old selected value before clearing
                    var oldval = selectElement.val();

                    // Clear and add default option
                    selectElement.empty().append('<option value="">Select an option</option>');

                    // Parse and append new options
                    var checksheets = $.parseJSON(data);
                    $.each(checksheets, function(key, value) {
                        if(value.fvf_main_form_name)
                        {
                            selectElement.append($('<option>').val(value.fvf_main_form_id).text(value.fvf_main_form_name));
                        }
                    });

                    // Determine the selected value (use old value if exists, otherwise default to first option)
                    if (oldval && selectElement.find(`option[value="${oldval}"]`).length > 0) {
                        selectElement.val(oldval);
                    } else {
                        oldval = selectElement.find("option:first").val(); // Set default if oldval is invalid
                        selectElement.val(oldval);
                    }

                    // Refresh Select2
                    selectElement.trigger('change.select2');

                    // **Only proceed if there's a valid `checksheet_id`**
                    if (oldval) {
                        getChecksheetQuestions(oldval, question_id);
                    }
                }
            });
        }
    }

    function getChecksheetQuestions(checksheet_id, question_id) {
        let htmlid = `linked_question_id[${question_id}][]`;
        let selectElement = $(`[name='${htmlid}']`);

        let oldSelectedValues = selectElement.val() || []; // Store old selected values

        $.ajax({
            type: 'get',
            url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/getChecksheetQuestions",
            data: {
                checksheet_id: checksheet_id
            },
            success: function(data) {
                let linkedQuestionsSelect = selectElement.parents('.linkedOptionClass').find(".linked_questions");

                linkedQuestionsSelect.empty(); // Clear previous options

                let questions = $.parseJSON(data);
                $.each(questions, function(key, value) {
                    linkedQuestionsSelect.append($('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name));
                });

                // Restore old selected values if they exist
                let validSelectedValues = oldSelectedValues.filter(val => linkedQuestionsSelect.find(`option[value="${val}"]`).length > 0);
                if (validSelectedValues.length > 0) {
                    linkedQuestionsSelect.val(validSelectedValues);
                }

                // Refresh Select2
                linkedQuestionsSelect.trigger('change.select2');
            }
        });
    }

    //vipin
    function showDataPopUp(question_id,isanswertypedrp=null) {

        var sec_ques = '_' + question_id;
        var inputType = $('#answer_type' + sec_ques).val();

        if (inputType === 'Linked') {
            var module_id = "<?= $qvalue->linked_module_id; ?>";
            getChcksheet(module_id, question_id)
        }
        // End@mitesh-14062024-To hide show API Data tab in information modal based on Answertype

        //$('#'+eleID).find('.modalBodyContent > div > div').addClass(inputType);
        var eleID = 'innerElements_' + question_id; //$('#'+eleID).attr('id'); 
        var id_split = eleID.split('_');
        var is_submit_select = 'is_submit_onselect_' + id_split[1];
        $('#' + eleID).find('.questionInformationPopup .quesInfoModal').find('#' + is_submit_select).hide();
        let prevValue = $('[name="answer_type_edit[' + question_id + ']"]').attr('data-prevval');
        let edit_data = true;
        if (prevValue == 'Attachment' && inputType == 'MultipleImage') {
            edit_data = false;
        } else if (prevValue == 'MultipleImage' && inputType == 'Attachment') {
            edit_data = false;
        } else {
            edit_data = true;
        }

        // @mitesh-14062024-To hide show API Data tab in information modal based on Answertype
        if (inputType == 'DrillDown') {
            $(".nav-link[href='#nav-drilldown" + question_id + "']").show();
            $('#' + eleID).find('.modalBodyContent').find('.drilldown_url_dd').select2({
                placeholder: 'Select API'
            });
        } else {
            $(".nav-link[href='#nav-drilldown" + question_id + "']").hide();
        }

        if ($('#' + eleID).find('.hiddenTypes1 .modalBodyContent > div').hasClass(inputType) && edit_data == true) {
            //alert('has');
            if (inputType != 'Date') {
                $('#' + eleID).find('.hiddenTypes1 .modal').show();
            } else {
                //$('#' + eleID).find('.hiddenTypes1').hide();//@kiran@15042025-line commented - Date answer type popup issue
                //$('.days_model_view').html($('#DateOption_' + question_id).html());//@kiran@15042025-line commented
                //$('#daysModel').modal('toggle');//@kiran@15042025-line commented
            }

            // // @maulik 23-04-2024
            if (inputType != 'Textbox') {
                $('#' + eleID).find('.hiddenTypes1 .modal').show();
            } else {
                //console.log('else')
                $('#' + eleID).find('.hiddenTypes1').hide();
                $('.textbox_model_view').html($('#TextboxOption_' + question_id).clone());
                $('#textboxSettingModel').modal('toggle');
                var question_id = $('#' + eleID).find('.hiddenTypes1 .modalBodyContent > div > div > textarea').attr('data-question');
                if (question_id != null && question_id != undefined) {
                    updateTypeSetting(question_id);
                }
            }

            // @maulik 23-04-2024 show new popup when input type is multiple image
            if (inputType != 'MultipleImage') {
                $('#' + eleID).find('.hiddenTypes1 .modal').show();
            } else {
                if (prevValue != 'Attachment') {
                    $('#' + eleID).find('.hiddenTypes1').hide();
                    $('.multi_image_model_view').html($('#MultipleImageOption_' + question_id).clone());
                    $('#multiImageModel').modal('toggle');
                    if (question_id != null && question_id != undefined) {
                        updateMultiUploadLimit(question_id);
                    }
                } else {}
            }
            if (inputType != 'Attachment') {
                $('#' + eleID).find('.hiddenTypes1 .modal').show();
            } else {

                if (prevValue != 'MultipleImage') {
                    $('#' + eleID).find('.hiddenTypes1').hide();
                    $('.multi_image_model_view').html($('#MultipleImageOption_' + question_id).clone());
                    $('#multiImageModel').modal('toggle');
                    if (question_id != null && question_id != undefined) {
                        updateMultiUploadLimit(question_id);
                    }
                } else {}
            }
            // end

            if (inputType == 'Resource') {
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('#question_resources').select2({
                    placeholder: 'Select Resource'
                });
            }

            if (inputType == 'Material') {
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('#question_material').select2({
                    placeholder: 'Select Material'
                });
            }

            if (inputType == 'sku') {
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('#question_sku').select2({
                    placeholder: 'Select SKU'
                });
            }
            if (inputType == 'QrBarCode') {
                // $('#'+eleID).find('.hiddenTypes1 .modalBodyContent').find('#question_material').select2({placeholder:'Select Material'});
                //#vipin@10Apr2023  
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.qr_linked_checksheets').select2({
                    placeholder: 'Select Checksheet'
                });
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.qr_linked_questions').select2({
                    placeholder: 'Select Question'
                });
                //end
            }

            if (inputType == 'User') {
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('#question_user').select2({
                    placeholder: 'Select User'
                });
            }

            if (inputType == 'Api') {
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('#api_param_name').select2({
                    placeholder: 'Select Parameter'
                });
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('#api_url_dd').select2({
                    placeholder: 'Select API'
                });
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('#api_parameters').select2({
                    placeholder: 'Select Parameters'
                });
            }

            if (inputType == 'Linked') {
                //Linked-change
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.linked_modules').select2({
                    placeholder: 'Select Module'
                });
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.linked_checksheets').select2({
                    placeholder: 'Select Checksheet'
                });
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.linked_questions').select2({
                    placeholder: 'Select Question'
                });
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.linked_ranges').select2({
                    placeholder: 'Select Range'
                });
            }

            if (inputType == 'SpecialBarcode') {
                //special_barcode-change
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_modules').select2({
                    placeholder: 'Select Module'
                });
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_checksheets').select2({
                    placeholder: 'Select Checksheet'
                });
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_questions').select2({
                    placeholder: 'Select Question'
                });
                $('#' + eleID).find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_parameters').select2({
                    placeholder: 'Select Parameter'
                });
            }
        } else {
            var html = '';
            var img_url = '<?= site_url(); ?>assets/image_used/';
            $('#' + eleID).find('.element_id').val(eleID);

            if (inputType == 'Radio') {
                $('#' + eleID).find('.questionInformationPopup .quesInfoModal').find('#' + is_submit_select).show();
                html = $('#QuestionOptions #RadioOption').clone();

                html.find('[name="is_description"]').attr('name', 'is_description[' + id_split[1] + ']');
                html.find('[name="is_scoring_value"]').attr('name', 'is_scoring_value[' + id_split[1] + ']');
                html.find('[name="is_nc_form[]"]').attr('name', 'is_nc_form[' + id_split[1] + ']');

                html.find('[name="answer_option[]"]').attr('name', 'answer_option[' + id_split[1] + '][1]');
                /* html.find('[name="is_notok_flag[]"]').attr('name', 'is_notok_flag['+id_split[1]+'][1]');
                    html.find('[name="is_option_remark_required[]"]').attr('name', 'is_option_remark_required['+id_split[1]+'][1]');*/
                html.find('[name="ans_option_value[]"]').attr('name', 'ans_option_value[' + id_split[1] + '][1]');

                //code_commneted
                //html.find('[name="ans_option_image[]"]').attr('name', 'ans_option_image['+id_split[1]+'][1]'); 

                /*code_added*/
                html.find('[name="ans_option_image[]"]').attr({
                    name: 'ans_option_image[' + id_split[1] + '][1]',
                    id: 'ans_option_image[' + id_split[1] + '][1]',
                    onchange: 'loadFile(' + id_split[1] + ',' + '1' + ')',
                    value: ''
                });
                html.find('[name="imagepreview[]"]').attr({
                    name: 'imagepreview[' + id_split[1] + '][1]',
                    id: 'imagepreview[' + id_split[1] + '][1]',
                    src: '',
                    style: 'display:none;'
                });

                html.find('[name="removeimg[]"]').attr({
                    name: 'removeimg[' + id_split[1] + '][1]',
                    id: 'removeimg[' + id_split[1] + '][1]',
                    onclick: 'removeimg(' + id_split[1] + ',' + '1' + ')',
                    style: 'display:none;'
                });

                /*code_added*/

                html.find('.enableColorCodeFlag').attr('name', 'enable_color_code_flag[' + id_split[1] + '][1]');
                html.find('.dataFlag').attr('name', 'is_option_remark_required[' + id_split[1] + '][1]');
                html.find('.IsNotOkFlag').attr('name', 'is_notok_flag[' + id_split[1] + '][1]');
                html.find('[name="is_color_flag[]"]').attr('name', 'is_color_flag[' + id_split[1] + '][1]');

                html.find('[name="radio_viewtype[]"]').attr('name', 'radio_viewtype[' + id_split[1] + ']');
            }

            // @Maulik @17-4-2024 add dropdown value field while adding options in dropdown
            if (inputType == 'Dropdown') {
                html = $('#QuestionOptions #DropdownOption').clone();
                html.find('[name="answer_option[]"]').attr('name', 'answer_option[' + id_split[1] + '][1]');
                html.find('[name="ans_option_value[]"]').attr('name', 'ans_option_value[' + id_split[1] + '][1]');
                html.find('[name="is_option_remark_required[]"]').attr('name', 'is_option_remark_required[' + id_split[1] + '][1]');
                html.find('[name="is_notok_flag[]"]').attr('name', 'is_notok_flag[' + id_split[1] + '][1]');
                html.find('[name="enable_color_code_flag[]"]').attr('name', 'enable_color_code_flag[' + id_split[1] + '][1]');
                html.find('[name="is_color_flag[]"]').attr('name', 'is_color_flag[' + id_split[1] + '][1]');
            }

            if (inputType == 'Number') {
                // var html = '';
                html = $('#QuestionOptions #NumberOption').clone();
                html.find('[name="number_min_range[]"]').attr('name', 'number_min_range[' + id_split[1] + ']');
                html.find('[name="number_max_range[]"]').attr('name', 'number_max_range[' + id_split[1] + ']');
                html.find('[name="is_remark_outrange[]"]').attr('name', 'is_remark_outrange[' + id_split[1] + ']');
                html.find('[name="is_outrange_nc_enabled[]"]').attr('name', 'is_outrange_nc_enabled[' + id_split[1] + ']'); //@kiran@23042025 - Feature - 382621
            }

            //@kiran@11042025 - 381899 - In pcro min and max weight of the selected SKU should be always visible while filling the audit. (Bluetooth answer type) - Admin & Api
            if (inputType == 'Bluetooth') {
                html = $('#QuestionOptions #BluetoothOption').clone();
                html.find('[name="bluetooth_min_range[]"]').attr('name', 'bluetooth_min_range[' + id_split[1] + ']');
                html.find('[name="bluetooth_max_range[]"]').attr('name', 'bluetooth_max_range[' + id_split[1] + ']');
            }
            //end

            // @maulik 30-04-2024 

            if (inputType == 'MultipleImage' || inputType == 'Attachment') {
                // var html = '';

                $('#' + eleID).find('.hiddenTypes1').remove();
                var html = $('#QuestionOptions #MultipleImageOption').clone();
                html.find('[name="multi_imageupload_limit[]"]').attr('name', 'multi_imageupload_limit[' + id_split[1] + ']');
                html.find('[name="multi_imageupload_limit_hidden[]"]').attr('name', 'multi_imageupload_limit_hidden[' + id_split[1] + ']');
                html.find('[name="model_type[]"]').attr('name', 'model_type[' + id_split[1] + ']').val(inputType);

                html.find('.btn-plus-new').attr('question', id_split[1]);

                html.find('.btn-minus-new').attr('question', id_split[1]);


                $('.multi_image_model_view').html(html);
                $('#multiImageModel').modal('toggle');
                $('.multi_image_model_view').find('input[name="multi_imageupload_limit[' + id_split[1] + ']"]').siblings('a.btn-plus-new').attr('id', 'btn-plus-new_' + id_split[1]);
                $('.multi_image_model_view').find('input[name="multi_imageupload_limit[' + id_split[1] + ']"]').siblings('a.btn-minus-new').attr('id', 'btn-minus-new_' + id_split[1]);

                html.find('[name="is_multiimage_mandatory_required[]"]').attr('name', 'is_multiimage_mandatory_required[' + id_split[1] + ']').attr('data-key', id_split[1]);
                html.find('[name="is_multiimage_mandatory_required_hidden[]"]').attr('name', 'is_multiimage_mandatory_required_hidden[' + id_split[1] + ']').addClass('is_multiimage_mandatory_required_hidden-' + id_split[1]);

                multiImageLimitSet(id_split[1]);
            }
            // end

            if (inputType == 'Textbox') {

                // alert(id_split[1])
                // var html = '';   
                // html = $('#QuestionOptions #TextboxOption').clone();
                // html.find('[name="type_settings_value[]"]').attr('name', 'type_settings_value[' + id_split[1] + ']');
                // html.find('[name="text_setting[]"]').attr('name', 'text_setting[' + id_split[1] + ']');
                $('#textbox_model_view').html('');
                $('.textbox_model_view').html($('#QuestionOptions #TextboxOption').clone());
                
                //@kiran@09122025 - Hide textbox setting modal on the basis while select answer type
                if (isanswertypedrp == null) {
                    $('#textboxSettingModel').modal('toggle');
                }
                //end@kiran

                $('.textbox_model_view').find('[name="type_settings_value[]"]').attr('name', 'type_settings_value[' + id_split[1] + ']');
                $('.textbox_model_view').attr('data-rel', id_split[1]);
                $('.textbox_model_view').find('[name="text_setting[]"]').attr('name', 'text_setting[' + id_split[1] + ']');
                $('.textbox_model_view').find('[name="text_setting[' + id_split[1] + ']"]').attr('id', 'text_setting_' + id_split[1]);
                $('.textbox_model_view').find('#TextboxOption').attr('id', 'TextboxOption_' + id_split[1]);
                // debugger;
                $('#text_setting_' + id_split[1]).parent().parent().parent().parent().find('.selected-text').removeClass('selected-text');
                // updating id attr of divs
                $('#textboxSettingModel').find('.modal-footer fieldset div.as-type').attr('id', 'as-typed_' + id_split[1]);
                $('#textboxSettingModel').find('.modal-footer fieldset div.uppercase').attr('id', 'uppercase_' + id_split[1]);
                $('#textboxSettingModel').find('.modal-footer fieldset div.lowercase').attr('id', 'lowercase_' + id_split[1]);
                $('#textboxSettingModel').find('.modal-footer fieldset div.titlecase').attr('id', 'titlecase_' + id_split[1]);
                typeSettingsNew(id_split[1]);
            }

            if (inputType == 'Scoring') {
                html = $('#QuestionOptions #ScoringOption').clone();
                html.find('[name="scoring_min_range[]"]').attr('name', 'scoring_min_range[' + id_split[1] + ']');
                html.find('[name="scoring_max_range[]"]').attr('name', 'scoring_max_range[' + id_split[1] + ']');
                html.find('[name="scoring_step_range[]"]').attr('name', 'scoring_step_range[' + id_split[1] + ']');
            }

            /*if(inputType == 'Image'){
                var html = $('#QuestionOptions #ImageOption').clone();
                //html.find('[name="answer_type_images[]"]').attr('name', 'answer_type_images['+id_split[1]+'][]');
            }*/

            if (inputType == 'Date') {
                var html = '';   
                html = $('#QuestionOptions #DateOption').clone();//@kiran@15042025-line un-commented
                html.find('[name="past_days[]"]').attr('name', 'past_days[' + id_split[1] + ']');//@kiran@15042025-line added
                html.find('[name="future_days[]"]').attr('name', 'future_days[' + id_split[1] + ']');//@kiran@15042025-line added
                //$('.days_model_view').html($('#QuestionOptions #DateOption').html());//@kiran@15042025-line un-commented
                //$('#daysModel').modal('toggle');//@kiran@15042025-line un-commented
            }

            // if(inputType == 'DateTime'){
            //     var html = '';    
            // }

            // if(inputType == 'no_answer_type'){
            //     var html = '';    
            // }

            if (inputType == 'Checkbox') {
                html = $('#QuestionOptions #CheckboxOption').clone();
                html.find('[name="answer_option[]"]').attr('name', 'answer_option[' + id_split[1] + '][1]');
                html.find('[name="is_option_remark_required[]"]').attr('name', 'is_option_remark_required[' + id_split[1] + '][1]');
            }

            if (inputType == 'Resource') {
                html = $('#QuestionOptions #resourceOption').clone();
                html.find('[name="question_resources[]"]').attr('name', 'question_resources[' + id_split[1] + '][]');
            }

            if (inputType == 'Material') {
                html = $('#QuestionOptions #materialOption').clone();
                html.find('[name="question_material[]"]').attr('name', 'question_material[' + id_split[1] + '][]');
                html.find('[name="is_value[]"]').attr('name', 'is_value[' + id_split[1] + ']');
                html.find('[name="is_fetchqty_btn[]"]').attr('name', 'is_fetchqty_btn[' + id_split[1] + ']');
                html.find('[name="is_value_approval[]"]').attr('name', 'is_value_approval[' + id_split[1] + ']');
                html.find('[name="is_value_operation[]"]').attr('name', 'is_value_operation[' + id_split[1] + ']');
            }

            if (inputType == 'sku') {
                html = $('#QuestionOptions #skuOption').clone();
                html.find('[name="question_sku[]"]').attr('name', 'question_sku[' + id_split[1] + '][]');
                // html.find('[name="is_value[]"]').attr('name', 'is_value[' + id_split[1] + ']');
                // html.find('[name="is_fetchqty_btn[]"]').attr('name', 'is_fetchqty_btn[' + id_split[1] + ']');
                // html.find('[name="is_value_approval[]"]').attr('name', 'is_value_approval[' + id_split[1] + ']');
                // html.find('[name="is_value_operation[]"]').attr('name', 'is_value_operation[' + id_split[1] + ']');
            }

            if (inputType == 'User') {
                html = $('#QuestionOptions #userOption').clone();
                html.find('[name="question_user[]"]').attr('name', 'question_user[' + id_split[1] + '][]');
                html.find('[name="qr_linked_checksheet_id[]"]').attr('name', 'qr_linked_checksheet_id[' + id_split[1] + ']');

            }

            if (inputType == 'Api') {
                var html = $('#QuestionOptions #apiOption').clone();
                html.find('[name="api_url[]"]').attr('name', 'api_url[' + id_split[1] + ']');
                html.find('[name="api_param_name[]"]').attr('name', 'api_param_name[' + id_split[1] + ']');
                html.find('[name="api_parameters[]"]').attr('name', 'api_parameters[' + id_split[1] + '][]');
                html.find('[name="api_view_type[]"]').attr('name', 'api_view_type[' + id_split[1] + ']');
            }

            //@kiran@02012026#scantoapi
            if (inputType == 'scan_to_api') {
                var html = $('#QuestionOptions #scanToApiOption').clone();
                html.find('[name="api_url[]"]').attr('name', 'api_url[' + id_split[1] + ']');
                html.find('[name="api_view_type[]"]').attr('name', 'api_view_type[' + id_split[1] + ']');
            }
            //end@kiran

            if (inputType == 'QrBarCode') {
                // var html = '';    
                html = $('#QuestionOptions #qrCodeOption').clone();
                html.find('[name="is_qrcode_answer[]"]').attr('name', 'is_qrcode_answer[' + id_split[1] + '][]');
                // #vipin@10Apr2023
                html.find('[name="is_qrcode_showalert[]"]').attr('name', 'is_qrcode_showalert[' + id_split[1] + '][]');
                html.find('[name="qr_linked_checksheet_id[]"]').attr('name', 'qr_linked_checksheet_id[' + id_split[1] + ']');
                html.find('[name="qr_linked_question_id[]"]').attr('name', 'qr_linked_question_id[' + id_split[1] + ']');
                //end
            }
            if (inputType == 'QrCode') {
                html = $('#QuestionOptions #qrCode').clone();
                html.find('[name="is_view_info_button[]"]').attr('name', 'is_view_info_button[' + id_split[1] + ']');
                html.find('[name="qrcode_type[]"]').attr('name', 'qrcode_type[' + id_split[1] + ']');
            }

            // if(inputType == 'Attachment'){
            //     var html = '';
            // }

            // if(inputType == 'Location'){
            //     var html = '';    
            // }

            // if(inputType == 'ocr_scan'){
            //     var html = '';    
            // }

            if (inputType == 'Linked') {
                html = $('#QuestionOptions #linkedOption').clone();
                html.find('[name="linked_module_id[]"]').attr('name', 'linked_module_id[' + id_split[1] + ']');
                html.find('[name="linked_checksheet_id[]"]').attr('name', 'linked_checksheet_id[' + id_split[1] + ']');
                html.find('[name="linked_question_id[]"]').attr('name', 'linked_question_id[' + id_split[1] + '][]');
                html.find('[name="linked_range_type[]"]').attr('name', 'linked_range_type[' + id_split[1] + ']');
                //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing.
                html.find('[name="is_sku_reference_field[]"]').attr('name', 'is_sku_reference_field[' + id_split[1] + ']');
            }

            if (inputType == 'SpecialBarcode') {
                html = $('#QuestionOptions #specialBarcodeOption').clone();
                html.find('[name="special_barcode_module_id[]"]').attr('name', 'special_barcode_module_id[' + id_split[1] + ']');
                html.find('[name="special_barcode_checksheet_id[]"]').attr('name', 'special_barcode_checksheet_id[' + id_split[1] + ']');
                html.find('[name="special_barcode_question_id[]"]').attr('name', 'special_barcode_question_id[' + id_split[1] + ']');
                html.find('[name="special_barcode_parameters[]"]').attr('name', 'special_barcode_parameters[' + id_split[1] + '][]');
            }

            // @bhavesh@05022025 - Time answer type setting popup
            if (inputType == 'Time') {
                var html = '';   
                html = $('#QuestionOptions #TimeOption').clone();//@kiran@15042025-line un-commented
                html.find('[name="futureTime_selected[]"]').attr('name', 'futureTime_selected[' + id_split[1] + ']');
                
            }

            if (html != '') {
                $('#' + eleID + ' .hiddenTypes1 .modalBodyContent').html(html);
                //$('#' + eleID + ' .hiddenTypes1 .modal').show(); //@kiran@22122025 - Line commented : Hide Setting popup for number answer type on selection
                //@kiran@22122025 - Line added : Hide Setting popup for number answer type on selection
                if(isanswertypedrp && inputType == 'Number'){
                    $('#' + eleID + ' .hiddenTypes1 .modal').hide();
                }else{
                    $('#' + eleID + ' .hiddenTypes1 .modal').show();
                }
                //end@kiran@22122025
                if (inputType == 'Resource') {
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('#question_resources').select2({
                        placeholder: 'Select Resource'
                    });
                }
                if (inputType == 'Material') {
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('#question_material').select2({
                        placeholder: 'Select Material'
                    });
                }

                if (inputType == 'sku') {
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('#question_sku').select2({
                        placeholder: 'Select SKU'
                    });
                }

                if (inputType == 'User') {
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('#question_user').select2({
                        placeholder: 'Select User'
                    });
                }
                if (inputType == 'Api') {
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('#api_param_name').select2({
                        placeholder: 'Select Parameter'
                    });
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('#api_url_dd').select2({
                        placeholder: 'Select API'
                    });
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('#api_parameters').select2({
                        placeholder: 'Select Parameters'
                    });
                }

                if (inputType == 'Linked') {
                    //Linked-change
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.linked_modules').select2({
                        placeholder: 'Select Module'
                    });
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.linked_checksheets').select2({
                        placeholder: 'Select Checksheet'
                    });
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.linked_questions').select2({
                        placeholder: 'Select Question'
                    });
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.linked_ranges').select2({
                        placeholder: 'Select Range'
                    });
                }
                if (inputType == 'QrBarCode') {
                    //QRBarCode-change #vipin@10Apr2023 
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.qr_linked_checksheets').select2({
                        placeholder: 'Select Checksheet'
                    });
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.qr_linked_questions').select2({
                        placeholder: 'Select Question'
                    });
                    //end
                }
                if (inputType == 'SpecialBarcode') {
                    //Linked-change
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.special_barcode_modules').select2({
                        placeholder: 'Select Module'
                    });
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.special_barcode_checksheets').select2({
                        placeholder: 'Select Checksheet'
                    });
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.special_barcode_questions').select2({
                        placeholder: 'Select Question'
                    });
                    $('#innerElements_' + id_split[1]).find('.modalBodyContent').find('.special_barcode_parameters').select2({
                        placeholder: 'Select Parameter'
                    });
                }
            }
        }

    }


    //end

    function updateTypeSetting(question_id) {
        // alert(question_id)
        $('#textboxSettingModel').find('.modal-body').find('.modal-footer fieldset div.as-type').attr('id', 'as-typed_' + question_id);
        $('#textboxSettingModel').find('.modal-body').find('.modal-footer fieldset div.uppercase').attr('id', 'uppercase_' + question_id);
        $('#textboxSettingModel').find('.modal-body').find('.modal-footer fieldset div.lowercase').attr('id', 'lowercase_' + question_id);
        $('#textboxSettingModel').find('.modal-body').find('.modal-footer fieldset div.titlecase').attr('id', 'titlecase_' + question_id);
        // Function to convert text to title case
        function toTitleCase(str) {
            return str.replace(/\w\S*/g, function(txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
            });
        }

        let selectedTextOption = ($("#TextboxOption_" + question_id + " input.hidden_settings_value").val());
        // let selectedTextOption = ($("#TextboxOption_112373 input.hidden_settings_value").val());
        var text = "The quick brown fox jumps over 17 lazy dogs.";
        // debugger;
        if (selectedTextOption) {
            $('fieldset div').removeClass('selected-text'); //Remove selected-text from all div
            $('fieldset div[data-value="' + selectedTextOption + '"]').addClass("selected-text"); //Add selected div class to pre-selected value during edit time
            if (selectedTextOption == 1) {
                $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(text);
            } else if (selectedTextOption == 2) {
                $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(text.toUpperCase());
            } else if (selectedTextOption == 3) {
                $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(text.toLocaleLowerCase());
            } else if (selectedTextOption == 4) {
                $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(toTitleCase(text));
            }
        }

        $('fieldset div.as-type').off("mouseenter mouseleave").hover(function() {
            $('fieldset div').removeClass('selected-text');
            $(this).addClass('selected-text');
            $(this).click(function() {
                $('input[name="type_settings_value[' + question_id + ']"]').val(1);
            });
            $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(text);
        }, function() {
            $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(text);
        });

        $('fieldset div.uppercase').off("mouseenter mouseleave").hover(function() {
            $('fieldset div').removeClass('selected-text');
            $(this).addClass('selected-text');
            $(this).click(function() {
                $('input[name="type_settings_value[' + question_id + ']"]').val(2);
            });
            $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(text.toUpperCase());
        }, function() {
            $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(text.toUpperCase());
        });

        $('fieldset div.lowercase').off("mouseenter mouseleave").hover(function() {
            $('fieldset div').removeClass('selected-text');
            $(this).addClass('selected-text');
            $(this).click(function() {
                $('input[name="type_settings_value[' + question_id + ']"]').val(3);
            });
            $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(text.toLocaleLowerCase());
        }, function() {
            $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(text.toLocaleLowerCase());
        });

        $('fieldset div.titlecase').off("mouseenter mouseleave").hover(function() {
            $('fieldset div').removeClass('selected-text');
            $(this).addClass('selected-text');
            $(this).click(function() {
                $('input[name="type_settings_value[' + question_id + ']"]').val(4);
            });
            $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(toTitleCase(text));
        }, function() {
            $('#TextboxOption_' + question_id + ' #textbox_setting_' + question_id).text(toTitleCase(text));
        });

    }

    function updateMultiUploadLimit(question_id) {
        $(document).off('click', '.btn-plus-' + question_id).on('click', '.btn-plus-' + question_id, function() {
            var number = parseInt($('input[name="multi_imageupload_limit_hidden[' + question_id + ']"]').eq(0).val());
            var inc_number = number + 1;
            $('input[name="multi_imageupload_limit_hidden[' + question_id + ']"]').val(inc_number);
            $('input[name="multi_imageupload_limit[' + question_id + ']"]').val(inc_number);
        });
        $(document).off('click', '.btn-minus-' + question_id).on('click', '.btn-minus-' + question_id, function() {
            var number = parseInt($('input[name="multi_imageupload_limit_hidden[' + question_id + ']"]').eq(0).val());
            var dec_number = number - 1;
            if (number <= 1) {
                alert('Select value greater then or equal to 1');
                return false;
            }
            $('input[name="multi_imageupload_limit_hidden[' + question_id + ']"]').val(dec_number);
            $('input[name="multi_imageupload_limit[' + question_id + ']"]').val(dec_number);
        });
    }

    $(document).on('click', '.questionInfo', function() {
        $(this).closest('.innerElements').find('.questionInformationPopup').find('.flagDrp').select2({
            placeholder: 'Select Flag'
        });
        // #M0207@maulik@02072024 - question tag select 2 searchable
        $(this).closest('.innerElements').find('.questionInformationPopup').find('.my_global_tag_id').select2({
            placeholder: 'Select Tag'
        });
        // end#M0207@maulik

        //@kiran@10012025#questionncapprovers - NC approvers select 2 searchable
        $(this).closest('.innerElements').find('.questionInformationPopup').find('.question_nc_approvers_cls').select2({
            placeholder: 'Select NC Approvers'
        });
        //end@kiran

        $(this).closest('.innerElements').find('.questionInformationPopup .quesInfoModal').show();
    })

    $(document).on('click', '.close', function() {
        //alert('pop up');
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        $('#' + eleID + ' .modal').hide();
        $('.questionInformationPopup .quesInfoModal').hide();
        $('.modalPreview').hide();
    });

    $(document).on('change', '.is_multiimage_mandatory_required', function() {
        let key = $(this).data('key'); // Get the dynamic key
        let hiddenInput = $('.is_multiimage_mandatory_required_hidden-' + key); // Target the correct hidden input
        // alert('is_multiimage_mandatory_required_hidden-'+ key);
        if ($(this).is(':checked')) {
            hiddenInput.val(1); // Set hidden input value to 1
            $(this).prop('checked', true).attr('checked', 'checked'); // Keep it checked
        } else {
            hiddenInput.val(0); // Set hidden input value to 0
            $(this).prop('checked', false).removeAttr('checked'); // Remove checked
        }
    });


    $(document).on('click', '.addQuestion', function() {
        var answerTypes = $('#cloneSection .creationSection').find('.innerElements:first').clone();
        var lastDiv = $('.contentSection .creationSection').find('.innerElements:last');
        var element_no = lastDiv.attr('id');
        var element_split = element_no.split('_');
        var eleNo = element_split[1];
        var newEle = parseInt(eleNo) + 1;
        answerTypes.find('input[type=radio]').prop('checked', false);
        answerTypes.find('input[type=text]').val('');
        answerTypes.find('.questionName').attr('name', 'question_name_edit[' + newEle + ']');
        answerTypes.find('.universal_tag_id').attr('name', 'universal_tag_id[' + newEle + ']');
        //@kiran@15042025#universal_tag_id
        answerTypes.find('#answer_type').attr({
            name: 'answer_type_edit[' + newEle + ']',
            onchange: 'showDataPopUp(' + newEle + ',1)',
            id: 'answer_type_' + newEle
        });
        //answerTypes.find('.popData').attr('onclick', 'showDataPopUp(' + newEle + ')');//@kiran@22122025 - Line commmented : Hide Setting popup for number answer type on selection
        //@kiran@22122025 - Line added : Hide Setting popup for number answer type on selection
        answerTypes.find('#popData').attr('id','popData'+newEle);
        answerTypes.find('#popData'+newEle).attr('onclick', 'showDataPopUp(' + newEle + ')');
        //end@kiran
        answerTypes.find('[value="Textbox"]').prop('checked', true);


        lastDiv.after(answerTypes);

        $('.contentSection .creationSection').find('.innerElements:last').attr('id', 'innerElements_' + newEle);


        answerTypes.find('.questionInformationPopup').find('input[name="question_info"]').attr('name', 'question_info[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_info_2"]').attr('name', 'question_info_2[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_info_3"]').attr('name', 'question_info_3[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_info_4"]').attr('name', 'question_info_4[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_info_5"]').attr('name', 'question_info_5[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_prefix"]').attr('name', 'question_prefix[' + newEle + ']'); //@maulik@12-11-2024 ##-question-prefix


        //Add information Checkbox with question id
        answerTypes.find('.questionInformationPopup').find('input[name="informationCheckbox1"]').attr('name', 'informationCheckbox1[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="informationCheckbox2"]').attr('name', 'informationCheckbox2[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="informationCheckbox3"]').attr('name', 'informationCheckbox3[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="informationCheckbox4"]').attr('name', 'informationCheckbox4[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="informationCheckbox5"]').attr('name', 'informationCheckbox5[' + newEle + ']');

        //Add information textcolor with question id
        answerTypes.find('.questionInformationPopup').find('input[name="informationTextColor1"]').attr('name', 'informationTextColor1[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="informationTextColor2"]').attr('name', 'informationTextColor2[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="informationTextColor3"]').attr('name', 'informationTextColor3[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="informationTextColor4"]').attr('name', 'informationTextColor4[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="informationTextColor5"]').attr('name', 'informationTextColor5[' + newEle + ']');

        //Add spcification name with question id
        answerTypes.find('.questionInformationPopup').find('input[name="question_specification1"]').attr('name', 'question_specification1[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_specification2"]').attr('name', 'question_specification2[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_specification3"]').attr('name', 'question_specification3[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_specification4"]').attr('name', 'question_specification4[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_specification5"]').attr('name', 'question_specification5[' + newEle + ']');

        //Add spcification Checkbox with question id
        answerTypes.find('.questionInformationPopup').find('input[name="specificationCheckbox1"]').attr('name', 'specificationCheckbox1[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="specificationCheckbox2"]').attr('name', 'specificationCheckbox2[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="specificationCheckbox3"]').attr('name', 'specificationCheckbox3[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="specificationCheckbox4"]').attr('name', 'specificationCheckbox4[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="specificationCheckbox5"]').attr('name', 'specificationCheckbox5[' + newEle + ']');

        //Add spcification textcolor with question id
        answerTypes.find('.questionInformationPopup').find('input[name="specificationTextColor1"]').attr('name', 'specificationTextColor1[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="specificationTextColor2"]').attr('name', 'specificationTextColor2[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="specificationTextColor3"]').attr('name', 'specificationTextColor3[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="specificationTextColor4"]').attr('name', 'specificationTextColor4[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="specificationTextColor5"]').attr('name', 'specificationTextColor5[' + newEle + ']');

        answerTypes.find('.questionInformationPopup').find('input[name="fvf_max_question_number"]').attr('name', 'fvf_max_question_number[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="local_directory_path"]').attr('name', 'local_directory_path[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_local_directory"]').attr('name', 'is_local_directory[' + newEle + ']');

        //@mitesh@13062024-dynamic name for drilldown fields
        answerTypes.find('.questionInformationPopup').find('[name="drilldown_api"]').attr('name', 'drilldown_api[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('select[name="drilldown_relational_qn_id"]').attr('name', 'drilldown_relational_qn_id[' + newEle + ']');
        //@mitesh@13062024-for drilldown fields
        //@kiran@17102024#answerreferenceaudit
        answerTypes.find('.questionInformationPopup').find('select[name="is_answer_reference_audit"]').attr('name', 'is_answer_reference_audit[' + newEle + ']');
        //End

        answerTypes.find('.questionInformationPopup').find('select[name="global_tag_id"]').attr('name', 'global_tag_id[' + newEle + ']');

        //@kiran@10012025#questionncapprovers
        answerTypes.find('.questionInformationPopup').find('select[name="question_nc_approvers"]').attr('name', 'question_nc_approvers[' + newEle + '][]');
        //end@kiran

        answerTypes.find('.questionInformationPopup').find('input[name="question_nc"]').attr('name', 'question_nc[' + newEle + ']');

        // @Nilesh@19032026##NRC Question added
        answerTypes.find('.questionInformationPopup').find('input[name="question_rnc"]').attr('name', 'question_rnc[' + newEle + ']');
        // end@Nilesh

        answerTypes.find('.questionInformationPopup').find('input[name="number_value_label"]').attr('name', 'number_value_label[' + newEle + ']'); //@shraddha
        answerTypes.find('.questionInformationPopup').find('input[name="answer_remark_label"]').attr('name', 'answer_remark_label[' + newEle + ']'); //@kiran@03072025#feature_answer_remark_label
        answerTypes.find('.questionInformationPopup').find('input[name="repeat_question_label"]').attr('name', 'repeat_question_label[' + newEle + ']'); //@kiran@01092025#isrepeatquestio
        answerTypes.find('.questionInformationPopup').find('input[name="question_image"]').attr({
            name: 'question_image[' + newEle + ']',
            onchange: 'readImageUpload1(this,' + newEle + ')',
            id: 'questionInfoImage' + newEle
        });
        answerTypes.find('.questionInformationPopup').find('input[name="question_video"]').attr({
            name: 'question_video[' + newEle + ']',
            onchange: 'readVideoUpload(event,' + newEle + ')',
            id: 'questionInfoVideo' + newEle
        });
        answerTypes.find('.questionInformationPopup').find('input[name="question_pdf"]').attr({
            name: 'question_pdf[' + newEle + ']',
            onchange: 'readPDFUpload(event,' + newEle + ')',
            id: 'questionInfoPDF' + newEle
        });
        answerTypes.find('.questionInformationPopup').find('input[name="is_critical_point_mapping"]').attr('name', 'is_critical_point_mapping[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_info_display_view"]').attr('name', 'is_info_display_view[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_submit_onselect"]').attr('name', 'is_submit_onselect[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('#is_submit_onselect').attr('id', 'is_submit_onselect_' + newEle);
        answerTypes.find('.questionInformationPopup').find('input[name="is_countermeasure_required"]').attr('name', 'is_countermeasure_required[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_targetdate_required"]').attr('name', 'is_targetdate_required[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_hide_question"]').attr('name', 'is_hide_question[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="show_external_view_flag"]').attr('name', 'show_external_view_flag[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="image_attachment"]').attr('name', 'image_attachment[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_camera_only"]').attr('name', 'is_camera_only[' + newEle + ']');

        answerTypes.find('.questionInformationPopup').find('input[name="is_concern_question"]').attr('name', 'is_concern_question[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_rpn_question"]').attr('name', 'is_rpn_question[' + newEle + ']');

        answerTypes.find('.questionInformationPopup').find('input[name="is_question_remark"]').attr('name', 'is_question_remark[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_answer_remark_required"]').attr('name', 'is_answer_remark_required[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="alphaNumeric"]').attr('name', 'alphaNumeric[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_number_value"]').attr('name', 'is_number_value[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_number_val"]').attr('name', 'is_number_val' + newEle);
        // @maulik@21062024 - dynamic name attribute of enable attachment
        answerTypes.find('.questionInformationPopup').find('input[name="enable_attachment"]').attr('name', 'enable_attachment[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="enable_attachment_val"]').attr('name', 'enable_attachment_val' + newEle);
        // answerTypes.find('.questionInformationPopup').find('input[name="is_number_val"]').attr('name', 'is_number_val' + newEle ).first().prop('checked', true);

        // @mitesh@24112025#QuestionScreenCustomizedUI
        answerTypes.find('.questionInformationPopup').find('input[name="customized_question_view"]').attr('name', 'customized_question_view[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="customized_question_ui_value"]').attr('name', 'customized_question_ui_value' + newEle);

        answerTypes.find('.questionInformationPopup').find('input[name="is_question_nc"]').attr('name', 'is_question_nc[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_na"]').attr('name', 'is_na[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_not_audited"]').attr('name', 'is_not_audited[' + newEle + ']'); //@mitesh@24022026#NotAuditedButton
        answerTypes.find('.questionInformationPopup').find('input[name="is_question_improvement"]').attr('name', 'is_question_improvement[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_question_rnc"]').attr('name', 'is_question_rnc[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_task_completion_image_required"]').attr('name', 'is_task_completion_image_required[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_dynamic_completion_date"]').attr('name', 'is_dynamic_completion_date[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_autofill_answer"]').attr('name', 'is_autofill_answer[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_displayIn_lesserEqual"]').attr('name', 'is_displayIn_lesserEqual[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_displayIn_greaterEqual"]').attr('name', 'is_displayIn_greaterEqual[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_displayIn_QR"]').attr('name', 'is_displayIn_QR[' + newEle + ']');

        answerTypes.find('.questionInformationPopup').find('input[name="question_nc[' + newEle + ']"]').val('NC');
        answerTypes.find('.questionInformationPopup').find('input[name="number_value_label[' + newEle + ']"]').val(''); //@shraddha

        answerTypes.find('.questionInformationPopup').find('input[name="answer_remark_label[' + newEle + ']"]').val('');//@kiran@03072025#feature_answer_remark_label

        answerTypes.find('.questionInformationPopup').find('input[name="repeat_question_label[' + newEle + ']"]').val('');//@kiran@01092025#isrepeatquestion

        answerTypes.find('.questionInformationPopup').find('select[name="esg_report_flag"]').attr('name', 'esg_report_flag[' + newEle + ']');

        answerTypes.find('.questionInformationPopup').find('input[name="esg_answer_formula"]').attr('name', 'esg_answer_formula[' + newEle + ']');

        answerTypes.find('.questionInformationPopup').find('input[name="is_energy_consumption_formula"]').attr('name', 'is_energy_consumption_formula[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_energy_difference_report"]').attr('name', 'is_energy_difference_report[' + newEle + ']');


        answerTypes.find('.questionInformationPopup').find('#imagepreview').attr('id', 'imagepreview' + newEle);
        answerTypes.find('.questionInformationPopup').find('#videopreview').attr('id', 'videopreview' + newEle);
        answerTypes.find('.questionInformationPopup').find('#pdfpreview').attr('id', 'pdfpreview' + newEle);
        answerTypes.find('.questionInformationPopup').find('#removeImageIcon').attr('id', 'removeImageIcon' + newEle);
        // @Maulik@11062024 - add dynamic name for is_information_node_qn
        answerTypes.find('.questionInformationPopup').find('input[name="is_information_node_qn"]').attr('name', 'is_information_node_qn[' + newEle + ']');
        answerTypes.find('.questionInformationPopup').find('#imageRemove').attr({
            id: 'imageRemove' + newEle,
            onclick: 'removeImage(null,' + newEle + ')'
        });
        answerTypes.find('.questionInformationPopup').find('#removeVideoIcon').attr('id', 'removeVideoIcon' + newEle);
        answerTypes.find('.questionInformationPopup').find('#videoRemove').attr({
            id: 'videoRemove' + newEle,
            onclick: 'removeVideo(null,' + newEle + ')'
        });
        answerTypes.find('.questionInformationPopup').find('#removePDFIcon').attr('id', 'removePDFIcon' + newEle);
        answerTypes.find('.questionInformationPopup').find('#pdfRemove').attr({
            id: 'pdfRemove' + newEle,
            onclick: 'removePDF(null,' + newEle + ')'
        });
        // for information pop up tabs
        answerTypes.find('.questionInformationPopup').find('#nav-question-info-tab').attr('href', '#nav-question-info' + newEle);

        //@mitesh-14062024-To show API Data tab on click of Add Question button
        answerTypes.find('.questionInformationPopup').find('#nav-drilldown-tab').attr('href', '#nav-drilldown' + newEle).hide();
        //End@mitesh-14062024-To show API Data tab on click of Add Question button

        answerTypes.find('.questionInformationPopup').find('#nav-flags-tab').attr('href', '#nav-flags' + newEle);
        answerTypes.find('.questionInformationPopup').find('#nav-formula-tab').attr('href', '#nav-formula' + newEle);
        answerTypes.find('.questionInformationPopup').find('#nav-tag-tab').attr('href', '#nav-tag' + newEle);
        answerTypes.find('.questionInformationPopup').find('#nav-settings-tab').attr('href', '#nav-settings' + newEle);

        answerTypes.find('.questionInformationPopup').find('#nav-question-info').attr('id', 'nav-question-info' + newEle);
        answerTypes.find('.questionInformationPopup').find('#nav-drilldown').attr('id', 'nav-drilldown' + newEle);
        answerTypes.find('.questionInformationPopup').find('#nav-flags').attr('id', 'nav-flags' + newEle);
        answerTypes.find('.questionInformationPopup').find('#nav-formula').attr('id', 'nav-formula' + newEle);
        answerTypes.find('.questionInformationPopup').find('#nav-tag').attr('id', 'nav-tag' + newEle);
        answerTypes.find('.questionInformationPopup').find('#nav-settings').attr('id', 'nav-settings' + newEle);

        //end
        $('#answer_type_' + newEle).select2({
            templateResult: formatResult,
            templateSelection: formatSelection
        });
        // #M0207@maulik@02072024 - reinitialize question tag selection dropdown after clone
        answerTypes.find('.questionInformationPopup').find('#global_tag_id').select2({
            placeholder: "Select Tag"
        });
        // end#M0207@maulik

        //@kiran@10012025#questionncapprovers - reinitialize NC approvers selection dropdown after clone
        answerTypes.find('.questionInformationPopup').find('#question_nc_approvers').select2({
            placeholder: "Select NC Approvers"
        });
        //end@kiran

        //@kiran@16042025- Date Auto select based on flag
        answerTypes.find('.questionInformationPopup').find('input[name="is_defaultdate_selected"]').attr('name', 'is_defaultdate_selected[' + newEle + ']');
        //end

        //@kiran@01092025#isrepeatquestion
        answerTypes.find('.questionInformationPopup').find('input[name="is_repeat_question"]').attr('name', 'is_repeat_question[' + newEle + ']');
        //end

    });

    // #Maulik@28Feb2024
    //     var cloneCounter = 0;
    //     $(document).on('click', '.cloneQuestion', function() {

    //         var sectionId = $(this).data('rel');
    //     var sectionToClone = $('#cloneSectionWithCloneButton .creationCLoneSection').find('.innerElements:first');
    //         var clonedSection = sectionToClone.clone();
    // #Maulik@28Feb2024
    // var cloneCounter = 0;
    // $(document).on('click', '.cloneQuestion', function() {

    //     var sectionId = $(this).data('rel');
    //     var sectionToClone = $('#cloneSectionWithCloneButton .creationCLoneSection').find('.innerElements:first');
    //     var clonedSection = sectionToClone.clone();


    //         var cloningDiv = $('.contentSection .creationSection').find('#innerElements_' + sectionId);
    //     var element_no = cloningDiv.attr('id');
    //         var element_split = element_no.split('_');
    //         var eleNo = element_split[1];
    //         var divContent = $('#innerElements_' + sectionId + ' textarea.questionName').val();
    //     var cloningDiv = $('.contentSection .creationSection').find('#innerElements_' + sectionId);
    //     var element_no = cloningDiv.attr('id');
    //     var element_split = element_no.split('_');
    //     var eleNo = element_split[1];
    //     var divContent = $('#innerElements_' + sectionId + ' textarea.questionName').val();

    //     // var lastDiv = $('.contentSection .creationSection').find('.innerElements:last');
    //         // var lastId = lastDiv.attr('id').split('_')[1];
    //         // var newId = parseInt(lastId) + 1;
    //         var newId = cloneCounter;
    //         clonedSection.find('input[type=radio]').prop('checked', false);
    //         clonedSection.find('input[type=text]').val('');
    //         clonedSection.find('.questionName').attr('name', 'question_name_edit[' + newId + ']');
    //         clonedSection.find('#answer_type').attr({
    //     name: 'answer_type_edit[' + newId + ']',
    //     onchange: 'showDataPopUp(' + newId + ')',
    //     id: 'answer_type_' + newId
    //         });
    // clonedSection.find('.popData').attr('onclick', 'showDataPopUp(' + newId + ')');
    //     clonedSection.find('[value="DateTime"]').prop('checked', true);
    //     // var lastDiv = $('.contentSection .creationSection').find('.innerElements:last');
    //     // var lastId = lastDiv.attr('id').split('_')[1];
    //     // var newId = parseInt(lastId) + 1;
    //     var newId = cloneCounter;
    //     clonedSection.find('input[type=radio]').prop('checked', false);
    //     clonedSection.find('input[type=text]').val('');
    //     clonedSection.find('.questionName').attr('name', 'question_name_edit[' + newId + ']');
    //     clonedSection.find('#answer_type').attr({
    //         name: 'answer_type_edit[' + newId + ']',
    //         onchange: 'showDataPopUp(' + newId + ')',
    //         id: 'answer_type_' + newId
    //     });
    //     clonedSection.find('.popData').attr('onclick', 'showDataPopUp(' + newId + ')');
    //     clonedSection.find('[value="DateTime"]').prop('checked', true);

    //     // cloning selected value of answer type dropdown
    //     var selectedValue = $('#answer_type_' + sectionId).val(); // Get selected value from original Select2 dropdown
    //     clonedSection.find('#answer_type_' + newId).val(selectedValue).trigger('change'); // Set selected value in cloned Select2 dropdown

    //     cloningDiv.after(clonedSection); // placed cloned div below clone button is pressed

    //     clonedSection.attr('id', 'innerElements_' + newId);
    //     clonedSection.find('textarea.questionName').val(divContent);

    //     clonedSection.find('.questionInformationPopup').find('input[name="question_info"]').attr('name', 'question_info[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_info_2"]').attr('name', 'question_info_2[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_info_3"]').attr('name', 'question_info_3[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_info_4"]').attr('name', 'question_info_4[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_info_5"]').attr('name', 'question_info_5[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="fvf_max_question_number"]').attr('name', 'fvf_max_question_number[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="local_directory_path"]').attr('name', 'local_directory_path[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_local_directory"]').attr('name', 'is_local_directory[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_mask"]').attr('name', 'question_mask[' + newId + ']');

    //     clonedSection.find('.questionInformationPopup').find('input[name="question_specification1"]').attr('name', 'question_specification1[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_specification2"]').attr('name', 'question_specification2[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_specification3"]').attr('name', 'question_specification3[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_specification4"]').attr('name', 'question_specification4[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_specification5"]').attr('name', 'question_specification5[' + newId + ']');

    //     clonedSection.find('.questionInformationPopup').find('select[name="global_tag_id"]').attr('name', 'global_tag_id[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_nc"]').attr('name', 'question_nc[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_image"]').attr({
    //         name: 'question_image[' + newId + ']',
    //         onchange: 'readImageUpload1(this,' + newId + ')',
    //         id: 'questionInfoImage' + newId
    //     });
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_video"]').attr({
    //         name: 'question_video[' + newId + ']',
    //         onchange: 'readVideoUpload(event,' + newId + ')',
    //         id: 'questionInfoVideo' + newId
    //     });
    //     clonedSection.find('.questionInformationPopup').find('input[name="question_pdf"]').attr({
    //         name: 'question_pdf[' + newId + ']',
    //         onchange: 'readPDFUpload(event,' + newId + ')',
    //         id: 'questionInfoPDF' + newId
    //     });

    //     clonedSection.find('#NumberDiv').find('.number_min_range').attr({
    //         name: 'number_min_range[' + newId + ']'
    //     });
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_critical_point_mapping"]').attr('name', 'is_critical_point_mapping[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_info_display_view"]').attr('name', 'is_info_display_view[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_option_shuffle"]').attr('name', 'is_option_shuffle[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_submit_onselect"]').attr('name', 'is_submit_onselect[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('#is_submit_onselect').attr('id', 'is_submit_onselect_' + newId);
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_countermeasure_required"]').attr('name', 'is_countermeasure_required[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_targetdate_required"]').attr('name', 'is_targetdate_required[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_hide_question"]').attr('name', 'is_hide_question[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="show_external_view_flag"]').attr('name', 'show_external_view_flag[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="image_attachment"]').attr('name', 'image_attachment[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_camera_only"]').attr('name', 'is_camera_only[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="image_attachment_mandatory"]').attr('name', 'image_attachment_mandatory[' + newId + ']');

    //     clonedSection.find('.questionInformationPopup').find('input[name="is_concern_question"]').attr('name', 'is_concern_question[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_rpn_question"]').attr('name', 'is_rpn_question[' + newId + ']');

    //     clonedSection.find('.questionInformationPopup').find('input[name="is_question_remark"]').attr('name', 'is_question_remark[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_answer_remark_required"]').attr('name', 'is_answer_remark_required[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_number_value"]').attr('name', 'is_number_value[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_question_nc"]').attr('name', 'is_question_nc[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_nc_hold"]').attr('name', 'is_nc_hold[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_na"]').attr('name', 'is_na[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_question_improvement"]').attr('name', 'is_question_improvement[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_question_rnc"]').attr('name', 'is_question_rnc[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_task_completion_image_required"]').attr('name', 'is_task_completion_image_required[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_dynamic_completion_date"]').attr('name', 'is_dynamic_completion_date[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_autofill_answer"]').attr('name', 'is_autofill_answer[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_displayIn_lesserEqual"]').attr('name', 'is_displayIn_lesserEqual[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_displayIn_greaterEqual"]').attr('name', 'is_displayIn_greaterEqual[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_displayIn_QR"]').attr('name', 'is_displayIn_QR[' + newId + ']');

    //     clonedSection.find('.questionInformationPopup').find('input[name="question_nc[' + newId + ']"]').val('NC');

    //     clonedSection.find('.questionInformationPopup').find('select[name="esg_report_flag"]').attr('name', 'esg_report_flag[' + newId + ']');

    //     clonedSection.find('.questionInformationPopup').find('input[name="esg_answer_formula"]').attr('name', 'esg_answer_formula[' + newId + ']');

    //     clonedSection.find('.questionInformationPopup').find('input[name="is_energy_consumption_formula"]').attr('name', 'is_energy_consumption_formula[' + newId + ']');
    //     clonedSection.find('.questionInformationPopup').find('input[name="is_energy_difference_report"]').attr('name', 'is_energy_difference_report[' + newId + ']');

    //     clonedSection.find('.questionInformationPopup').find('#imagepreview').attr('id', 'imagepreview' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#videopreview').attr('id', 'videopreview' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#pdfpreview').attr('id', 'pdfpreview' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#removeImageIcon').attr('id', 'removeImageIcon' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#imageRemove').attr({
    //         id: 'imageRemove' + newId,
    //         onclick: 'removeImage(null,' + newId + ')'
    //     });
    //     clonedSection.find('.questionInformationPopup').find('#removeVideoIcon').attr('id', 'removeVideoIcon' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#videoRemove').attr({
    //         id: 'videoRemove' + newId,
    //         onclick: 'removeVideo(null,' + newId + ')'
    //     });
    //     clonedSection.find('.questionInformationPopup').find('#removePDFIcon').attr('id', 'removePDFIcon' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#pdfRemove').attr({
    //         id: 'pdfRemove' + newId,
    //         onclick: 'removePDF(null,' + newId + ')'
    //     });
    //     // for information pop up tabs
    //     clonedSection.find('.questionInformationPopup').find('#nav-question-info-tab').attr('href', '#nav-question-info' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-flags-tab').attr('href', '#nav-flags' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-formula-tab').attr('href', '#nav-formula' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-tag-tab').attr('href', '#nav-tag' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-settings-tab').attr('href', '#nav-settings' + newId);

    //     clonedSection.find('.questionInformationPopup').find('#nav-question-info').attr('id', 'nav-question-info' + newId);
    //         clonedSection.find('.questionInformationPopup').find('#nav-flags').attr('id', 'nav-flags' + newId);
    //         clonedSection.find('.questionInformationPopup').find('#nav-formula').attr('id', 'nav-formula' + newId);
    //         clonedSection.find('.questionInformationPopup').find('#nav-tag').attr('id', 'nav-tag' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-settings').attr('id', 'nav-settings' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-question-info').attr('id', 'nav-question-info' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-flags').attr('id', 'nav-flags' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-formula').attr('id', 'nav-formula' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-tag').attr('id', 'nav-tag' + newId);
    //     clonedSection.find('.questionInformationPopup').find('#nav-settings').attr('id', 'nav-settings' + newId);


    //         if (selectedValue == 'Number') {
    //             var numberMinParameters = $('input[name="number_min_range[' + sectionId + ']"]').val();
    //             var numberMaxParameters = $('input[name="number_max_range[' + sectionId + ']"]').val();
    //             $('#NumberDiv .number_min_range').val(numberMinParameters);
    //             $('#NumberDiv .number_max_range').val(numberMaxParameters);
    //         }
    //         //end
    //         // $('#answer_type_' + newId).select2({
    //         //     templateResult: formatResult,
    //         //     templateSelection: formatSelection
    //         // });
    //         // Reinitialize Select2 for the cloned dropdown
    //     clonedSection.find('#answer_type_' + newId).select2({
    //     templateResult: formatResult,
    //     templateSelection: formatSelection
    //     });
    //         // Re-enable the button after a short delay
    //         cloneCounter++;

    //     });
    // End
    //     if (selectedValue == 'Number') {
    //         var numberMinParameters = $('input[name="number_min_range[' + sectionId + ']"]').val();
    //         var numberMaxParameters = $('input[name="number_max_range[' + sectionId + ']"]').val();
    //         $('#NumberDiv .number_min_range').val(numberMinParameters);
    //         $('#NumberDiv .number_max_range').val(numberMaxParameters);
    //     }
    //     //end
    //     // $('#answer_type_' + newId).select2({
    //     //     templateResult: formatResult,
    //     //     templateSelection: formatSelection
    //     // });
    //     // Reinitialize Select2 for the cloned dropdown
    //     clonedSection.find('#answer_type_' + newId).select2({
    //         templateResult: formatResult,
    //         templateSelection: formatSelection
    //     });
    //     // Re-enable the button after a short delay
    //     cloneCounter++;

    // });
    // End
    cloneCounter = 0;
    $(document).on('click', '.cloneQuestion', function() {
        $('.answerTypeSelect').select2('destroy');
        $('.answerTypeSelect option').removeAttr('data-select2-id');
        $('.answerTypeSelect').removeAttr('data-select2-id');
        var questionId = $(this).attr('data-rel');

        var questionToClone = $('#innerElements_' + questionId);
        var clonedQuestion = questionToClone.clone(true);
        //console.log(clonedQuestion);
        var cloningDiv = $('.contentSection .creationSection').find('#innerElements_' + questionId);
        var newID = cloneCounter + 'C' + questionId;
        eleID = 'innerElements_' + newID;
        //change id and classes
        clonedQuestion.attr('id', eleID);
        $('#' + eleID).find('.element_id').val(eleID);
        cloneCounter++;
        clonedQuestion.find('[id]').each(function() {
            var elementID = $(this).attr('id');
            var idValue = elementID.replace(questionId, newID);
            $(this).attr("id", idValue);
        });
        clonedQuestion.removeAttr('data-id');

        clonedQuestion.find('[name]').each(function() {
            var elementID = $(this).attr('name');
            var idValue = elementID.replace(questionId, newID);
            $(this).attr("name", idValue);
        });

        clonedQuestion.find('[href]').each(function() {
            var elementID = $(this).attr('href');
            var idValue = elementID.replace(questionId, newID);
            $(this).attr("href", idValue);
        });

        //@mitesh@06112025#WhileCloneQuestion-ForAttachmentModal-PlusMinusButton
        clonedQuestion.find('[data-question="' + questionId + '"]').each(function() {
            $(this).attr("data-question", newID);
        });
        clonedQuestion.find('[data-key="' + questionId + '"]').each(function() {
            $(this).attr("data-key", newID);
        });
        clonedQuestion.find('.btn-minus-'+questionId).each(function() {
            $(this).removeClass('btn-minus-'+questionId);
            $(this).addClass('btn-minus-'+newID);
        });
        clonedQuestion.find('.btn-plus-'+questionId).each(function() {
            $(this).removeClass('btn-plus-'+questionId);
            $(this).addClass('btn-plus-'+newID);
        });
        clonedQuestion.find('.is_multiimage_mandatory_required_hidden-'+questionId).each(function() {
            $(this).removeClass('is_multiimage_mandatory_required_hidden-'+questionId);
            $(this).addClass('is_multiimage_mandatory_required_hidden-'+newID);
        });
        //end@mitesh@06112025#WhileCloneQuestion-ForAttachmentModal-PlusMinusButton

        clonedQuestion.find('.cloneQuestion').hide();
        clonedQuestion.find('.add_dropdown_question').hide();

        //@mitesh@18102024 - if clone button is clicked then add is_clonned hidden field with value=1 
        if ($("#questionForm input[name='is_clonned']").length === 0) {
            $("#questionForm").append('<input type="hidden" name="is_clonned" value="1">');
        }

        //@mitesh@18102024 - if clone button is clicked and clonning question type id Dropdown then add is_dropdown_clonned hidden field with value=1 
        if (clonedQuestion.find('.answerTypeSelect').val() == 'Dropdown') {
            if ($("#questionForm input[name='is_dropdown_clonned']").length === 0) {
                $("#questionForm").append('<input type="hidden" name="is_dropdown_clonned" value="1">');
            }
        }

        // clonedQuestion.find('.answerTypeSelect option').removeAttr('data-select2-id');)
        // clonedQuestion.find('.answerTypeSelect').select2('destroy');

        clonedQuestion.find('.removeQuestion').attr('data-rel', newID)
        // clonedQuestion.find('.cloneQuestion').attr('data-rel', newID)
        cloningDiv.after(clonedQuestion);
        // debugger;
        $('.answerTypeSelect').select2({
            templateResult: formatResult,
            templateSelection: formatSelection
        });

        $('#popData' + newID).attr('onclick', 'showDataPopUp("' + newID + '")');
        //$('#popData'+newID).attr('onclick', 'javascript:void(0)');//Open this comment if you do not want to open popup on click of 3 vertical dots
        $('#answer_type_' + newID).attr('onchange', 'showDataPopUp("' + newID + '")');


        // var existingImage = $('#removeImageIcon'+ newID +' a').attr('onclick').match(/'([^']+)'/)[1];
        var existingImage = '';
        var isExistingImage = $('#removeImageIcon' + newID + ' a').attr('onclick');
        if (isExistingImage) {
            var checkExistingImage = isExistingImage.match(/'([^']+)'/)[1];
            if (checkExistingImage && checkExistingImage.length > 1) {
                var existingImage = checkExistingImage[1];
                var imagePath = $('#questionInfoImageSave' + newID).attr('src');
                $('#questionInfoImage' + newID).val(imagePath);

            }
        }
        var imageOnclickValue = "removeImage('" + existingImage + "','" + newID + "')";
        $('#removeImageIcon' + newID + ' a').attr('onclick', imageOnclickValue);



        var imageOnchangeValue = 'readImageUpload1(this,' + newID + ')';
        $('#questionInfoImage' + newID).attr('onclick', imageOnchangeValue);

        // var existingVideo = $('#removeVideoIcon'+ newID +' a').attr('onclick').match(/'([^']+)'/)[1];
        var existingVideo = '';
        var isExistingVideo = $('#removeVideoIcon' + newID + ' a').attr('onclick');
        if (isExistingVideo) {
            var checkExistingVideo = isExistingVideo.match(/'([^']+)'/)[1];
            if (checkExistingVideo && checkExistingVideo.length > 1) {
                var existingVideo = checkExistingVideo[1];
            }
        }
        $('#displayID' + newID).text(newID);

        var videoOnclickValue = "removeVideo('" + existingVideo + "','" + newID + "')";
        $('#removeVideoIcon' + newID + ' a').attr('onclick', videoOnclickValue);

        var videoOnchangeValue = 'readVideoUpload(event,' + newID + ')';
        $('#questionInfoVideo' + newID).attr('onclick', videoOnchangeValue);

        // var existingPdf = $('#removePdfIcon'+ newID +' a').attr('onclick').match(/'([^']+)'/)[1];
        var existingPdf = '';
        var isExistingPdf = $('#removePdfIcon' + newID + ' a').attr('onclick');
        if (isExistingPdf) {
            var checkExistingPdf = isExistingPdf.match(/'([^']+)'/)[1];
            if (checkExistingPdf && checkExistingPdf.length > 1) {
                var existingPdf = checkExistingPdf[1];
            }
        }

        var pdfOnclickValue = "removePDF('" + existingPdf + "','" + newID + "')";
        $('#removePdfIcon' + newID + ' a').attr('onclick', pdfOnclickValue);

        var pdfOnchangeValue = 'readPDFUpload(event,' + newID + ')';
        $('#questionInfoPdf' + newID).attr('onclick', pdfOnchangeValue);

        clonedQuestion.find('.element_id').val(eleID);
    });

    $(document).on('click', '.removeQuestion', function() {
        var id = $(this).attr("data-rel");

        if ($(this).parents('.creationSection').find('.innerElements').length > 1) {
            if (typeof id != 'undefined') {
                var confirm_action = confirm("Are you sure to delete!");
                if (confirm_action == true) {
                    $(this).parents('.innerElements').remove();

                    removeQuestionFromDatabase(id);
                } else {
                    return false;
                }
            } else {
                $(this).parents('.innerElements').remove();
            }
        }
    });

    function removeQuestionFromDatabase(id) {
        $.ajax({
            type: 'GET',
            url: site_url + "admin/form_via_form/FormViaFormMainController/formViaFormMainFieldDelete/" + id,
            data: {
                question_id: id
            },
            success: function(data) {

            }
        });
    }
</script>
<!-- End -->

<script type="text/javascript">
    $(document).on('click', '#image_attachment', function() {
        if ($(this).prop('checked')) {
            $(this).parents('.modalBodyContent').find('.mandatory_image').css('display', 'block');
        } else {
            $(this).parents('.modalBodyContent').find('.mandatory_image').css('display', 'none');
            $(this).parents('.modalBodyContent').find('.mandatory_image').find('input').prop('checked', false);
        }
    });
    $(document).on('click', '.show_external_view_flag', function() {
        if ($(this).prop('checked')) {
            $(this).parents('.modalBodyContent').find('.externalViewOptions').show();
            // $(this).parents('.modalBodyContent').find('.externalViewOptions').css('display','block');
        } else {
            $(this).parents('.modalBodyContent').find('.externalViewOptions').hide();
            $(this).parents('.modalBodyContent').find('.externalViewOptions').find('input').prop('checked', false);
            $(this).parents('.modalBodyContent').find('.department_wise_nc').hide();
        }
    });
    $(document).on('click', '.is_nc_flag', function() {
        if ($(this).prop('checked')) {
            $(this).parents('.modalBodyContent').find('.department_wise_nc').show();
            // $(this).parents('.modalBodyContent').find('.externalViewOptions').css('display','block');
        } else {
            $(this).parents('.modalBodyContent').find('.department_wise_nc').hide();
            $(this).parents('.modalBodyContent').find('.department_wise_nc').find('input').prop('checked', false);
        }
    });
</script>

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#sectionList').select2({
        placeholder: "Select Section"
    });
    $('#answerTypeList').select2({
        placeholder: "Select Answer Type"
    });
    $('#map_assets_id').select2({
        placeholder: "Select Map Asset"
    });
    $('.answerTypeSelect').select2({
        templateResult: formatResult,
        templateSelection: formatSelection
    });
    var url = '<?= site_url(); ?>';

    function formatResult(option) {
        var val = $(option.element).data('rel');
        if (!option.id) {
            return option.text;
        }

        return $('<span><img class="dropdown-img" src=' + url + val + '></i> ' + option.text + '</span>');
    }

    // Custom template for rendering the selected option
    function formatSelection(option) {
        var url = '<?= site_url(); ?>';
        var val = $(option.element).data('rel');
        return $('<span><img class="dropdown-img" src=' + url + val + '></i> ' + option.text + '</span>');
    }


    $('#global_tag_id').select2({
        placeholder: "Select Tag"
    });

    //@kiran@10012025#questionncapprovers
    $('#question_nc_approvers').select2({
        placeholder: "Select NC Approvers"
    });
    //end@kiran

    $('#drilldown_relational_qn_id').select2({
        placeholder: "Select Question",
        allowClear: true
    });
    $('#question_resources').select2({
        placeholder: "Select Resource"
    });
    $('#question_material').select2({
        placeholder: "Select Material"
    });

    $('#question_sku').select2({
        placeholder: "Select SKU"
    });
    $('#question_user').select2({
        placeholder: "Select User"
    });
    $(".flagDrp").select2({
        placeholder: "Select Flag"
    });

    $('#api_parameters').select2({
        placeholder: "Select Parameters"
    });
    $('#api_param_name').select2({
        placeholder: "Select Parameter"
    });
    $('#api_url_dd').select2({
        placeholder: "Select API"
    });
    $('.drilldown_url_dd').select2({
        placeholder: "Select API"
    });
    
    $('#section_users').select2({
        placeholder: "Select Users",
        //dropdownParent: $('#exampleModal'),
        // display: 'block',

    }).next().show();;
</script>

<script type="text/javascript">
    $(document).on('click', '.cloneTableRow', function() {
        var id = $(this).attr('data-rel');
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val(); //alert(eleID);
        var id_split = eleID.split('_');
        var ttr = $("#" + eleID + " #" + id).find("tbody tr").length;
        var newtr = parseInt(ttr) + 1;
        var $tableBody = $("#" + eleID + " #" + id).find("tbody"),
            $trLast = $tableBody.find("tr:last"),
            $trNew = $(this).parents('.modalBodyContent').find('tbody').find('tr:first').clone();
        $trNew.find(':text').val('');
        $trNew.find(':file').val('');

        $trNew.find('input[type="color"]').val('#FFFFFF'); //@kiran@12092023
        $trNew.find('input[type="checkbox"]').prop('checked', false); //@kiran@12092023
        $trNew.find('[name^=answer_option]').attr('name', 'answer_option[' + id_split[1] + '][' + newtr + ']');
        $trNew.find('[name^=ans_option_value]').attr('name', 'ans_option_value[' + id_split[1] + '][' + newtr + ']');
        /*code_added*/
        $trNew.find('[name^=ans_option_image]').attr({
            name: 'ans_option_image[' + id_split[1] + '][' + newtr + ']',
            id: 'ans_option_image[' + id_split[1] + '][' + newtr + ']',
            onchange: 'loadFile(' + id_split[1] + ',' + id_split[2] + ',' + newtr + ')',
            value: ''
        });

        $trNew.find('[name^=imagepreview]').attr({
            name: 'imagepreview[' + id_split[1] + '][' + newtr + ']',
            id: 'imagepreview[' + id_split[1] + '][' + newtr + ']',
            src: '',
            style: 'display:none;'
        });

        $trNew.find('[name^=removeimg]').attr({
            name: 'removeimg[' + id_split[1] + '][' + newtr + ']',
            id: 'removeimg[' + id_split[1] + '][' + newtr + ']',
            onclick: 'removeimg(' + id_split[1] + ',' + id_split[2] + ',' + newtr + ')',
            style: 'display:none;'
        });
        /*code_added*/

        $trNew.find('.enableColorCodeFlag').attr('name', 'enable_color_code_flag[' + id_split[1] + '][' + newtr + ']');
        $trNew.find('[name^=is_option_remark_required]').attr('name', 'is_option_remark_required[' + id_split[1] + '][' + newtr + ']');
        $trNew.find('.IsNotOkFlag').attr('name', 'is_notok_flag[' + id_split[1] + '][' + newtr + ']');
        $trNew.find('[name^=is_color_flag]').attr('name', 'is_color_flag[' + id_split[1] + '][' + newtr + ']');
        $trNew.find('[name^=is_color_flag]').val("#FFFFF"); // @maulik@23092024- Set the cloned row's color to the default color
        $trLast.after($trNew);
    });
    $(document).on('click', '.removeCloneRow', function() {
        var rowCount = $(this).parents('tbody').find('tr:visible').length;
        if (rowCount <= 1) return;
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parents("tr").remove();
                removeCloneRowFromDatabase(id);
            } else {
                return false;
            }
        } else {
            $(this).parents("tr").remove();
        }
        /*$(this).parents("tr").fadeOut('slow', function () {
            //$(el).parents("tr").empty();
            $(this).parents("tr").remove();
        });*/
    });

    function removeCloneRowFromDatabase(id) {
        $.ajax({
            type: 'get',
            url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/removeDropdownOption",
            data: {
                ans_option_id: id
            },
            success: function(data) {

            }
        });
    }
</script>

<script type="text/javascript">
    var imagesPreview = function(input, placeToInsertImagePreview) {
        if (input.files) {
            var filesAmount = input.files.length;
            for (i = 0; i < filesAmount; i++) {
                var reader = new FileReader();
                reader.onload = function(event) {
                    $($.parseHTML('<img width="70" class="answer_type_image_class">')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
                }
                reader.readAsDataURL(input.files[i]);
            }
        }
    };
    $('#gallery-photo-add').on('change', function() {
        $(".imageselectedgallery").empty();
        imagesPreview(this, 'div.imageselectedgallery');
    });
</script>

<!-- Option script -->
<script type="text/javascript">
    $(document).on('change', '.modal #is_number_range', function() {
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        if ($(this).is(":checked")) {
            $("#" + eleID + " #NumberRange").show();
        } else {
            $("#" + eleID + " #NumberRange").hide();
        }
    }).trigger("change");
    $(document).on('change', '.modal #IsRadioScoring', function() {
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        if ($(this).is(":checked")) {
            $("#" + eleID + " #RadioScoringDiv").show();
        } else {
            $("#" + eleID + " #RadioScoringDiv").hide();
        }
    }).trigger("change");

    $(document).on('change', '.modal #answerTypeList', function(e) {

        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();

        var answer_type = $(this).val();

        if (answer_type == 'Scoring') {
            $("#" + eleID + " #ScoringOption").css("display", "flex");
        } else {
            $("#" + eleID + " #ScoringOption").css("display", "none");
        }
        if (answer_type == 'Radio') {
            $("#" + eleID + " #RadioOption").show();
        } else {
            $("#" + eleID + " #RadioOption").hide();
        }
        if (answer_type == 'Dropdown') {
            $("#" + eleID + " #DropdownOption").show();
        } else {
            $("#" + eleID + " #DropdownOption").hide();
        }
        if (answer_type == 'Checkbox') {
            $("#" + eleID + " #CheckboxOption").show();
        } else {
            $("#" + eleID + " #CheckboxOption").hide();
        }

        if (answer_type == 'Resource') {
            $("#" + eleID + " #resourceOption").show();
        } else {
            $("#" + eleID + " #resourceOption").hide();
        }

        if (answer_type == 'Material') {
            $("#" + eleID + " #materialOption").show();
        } else {
            $("#" + eleID + " #materialOption").hide();
        }
        if (answer_type == 'sku') {
            $("#" + eleID + " #skuOption").show();
        } else {
            $("#" + eleID + " #skuOption").hide();
        }

        if (answer_type == 'QrBarCode') {
            $("#" + eleID + " #qrCodeOption").show();
        } else {
            $("#" + eleID + " #qrCodeOption").hide();
        }
        if (answer_type == 'QrCode') {
            $("#" + eleID + " #qrCode").show();
        } else {
            $("#" + eleID + " #qrCode").hide();
        }
        if (answer_type == 'User') {
            $("#" + eleID + " #userOption").show();
        } else {
            $("#" + eleID + " #userOption").hide();
        }

        if (answer_type == 'Api') {
            $("#" + eleID + " #apiOption").css("display", "flex");
        } else {
            $("#" + eleID + " #apiOption").css("display", "none");
        }

        //@kiran@02012026#scantoapi
        if (answer_type == 'scan_to_api') {
            $("#" + eleID + " #scanToApiOption").css("display", "flex");
        } else {
            $("#" + eleID + " #scanToApiOption").css("display", "none");
        }
        //end@kiran

        if (answer_type == 'Linked') {
            $("#" + eleID + " #linkedOption").css("display", "flex");
        } else {
            $("#" + eleID + " #linkedOption").css("display", "none");
        }

        if (answer_type == 'SpecialBarcode') {
            $("#" + eleID + " #specialBarcodeOption").css("display", "flex");
        } else {
            $("#" + eleID + " #specialBarcodeOption").css("display", "none");
        }

        if (answer_type == 'Number') {
            $("#" + eleID + " #NumberOption").css("display", "flex");
        } else {
            $("#" + eleID + " #NumberOption").css("display", "none");
        }

        if (answer_type == 'Date') {
            $("#" + eleID + " #DateOption").css("display", "flex");
        } else {
            $("#" + eleID + " #DateOption").css("display", "none");
        }

    });
</script>
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap-slider.js"></script>
<script type="text/javascript">
    $(".ex5").slider({
        tooltip: ''
    });
</script>

<!-- end -->

<script type="text/javascript">
    function fetchApiData(thiselement) {
        var apiurl = $(thiselement).parent().find("input").val();
        if(!apiurl)
        {
            apiurl = $(thiselement).parent().find("select").val();
        }
        if (apiurl) {
            var eleID = $(thiselement).closest('.modal').find('[name="element_id"]').val(); //alert(eleID);
            var id_split = eleID.split('_');

            $.ajax({
                type: 'get',
                url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/answerTypeApiData",
                data: {
                    apiurl: apiurl
                },
                success: function(response) {
                    //closest('#apiOption_'+id_split[1])
                    var selectbox_param = $(thiselement).closest('.m-portlet__body').find("#api_parameters");
                    var selectbox_params = $(thiselement).closest('.m-portlet__body').find("#api_param_name");

                    //@kiran@24092025 -  Clear existing options before appending new ones
                    selectbox_param.empty();
                    selectbox_params.empty();

                    if(response && response.trim() !== "")
                    {
                        var data = JSON.parse(response);
                        for (var i = 0; i < data.length; i++) {
                            selectbox_param.append('<option value="' + data[i] + '">' + data[i] + '</option>');
                            selectbox_params.append('<option value="' + data[i] + '">' + data[i] + '</option>');
                        }
                    }
                    // else
                    // {
                    //     selectbox_param.html('<option></option>');
                    //     selectbox_params.html('<option></option>');
                    // }
                    
                    selectbox_param.select2({
                        placeholder: 'Select Parameters'
                    });
                    selectbox_params.select2({
                        placeholder: 'Select Parameter'
                    });
                }
            });
        }
    }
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
    });
</script>

<script type="text/javascript">
    function linkedModulesChanged(thisa, calledOn = null) { //@mitesh@21022025#LinkedAnswerTypeAutoSelect
        var module_id = $(thisa).val();
        $.ajax({
            type: 'get',
            url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/getModuleChecksheets",
            data: {
                module_id: module_id
            },
            success: function(data) {
                var checksheet_id = null;
                if (calledOn == "onload") { //@mitesh@21022025#LinkedAnswerTypeAutoSelect
                    checksheet_id = $(thisa).parents('.linkedOptionClass').find(".linked_checksheets option:selected").val();
                }

                $(thisa).parents('.linkedOptionClass').find(".linked_checksheets").empty();
                var checksheets = $.parseJSON(data);
                $.each(checksheets, function(key, value) {
                    if(value.fvf_main_form_name)
                    {
                        $(thisa).parents('.linkedOptionClass').find('.linked_checksheets').append($('<option>').val(value.fvf_main_form_id).text(value.fvf_main_form_name));
                    }
                });

                if (calledOn == null) { //@mitesh@21022025#LinkedAnswerTypeAutoSelect
                    checksheet_id = $(thisa).parents('.linkedOptionClass').find(".linked_checksheets option:selected").val();
                }

                if (checksheet_id) {
                    $(thisa).parents('.linkedOptionClass').find(".linked_checksheets").val(checksheet_id).trigger('change');
                }
            }
        });
    }

    function specialBarcodeModulesChanged(thisa) {
        var module_id = $(thisa).val();
        $.ajax({
            type: 'get',
            url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/getModuleChecksheets",
            data: {
                module_id: module_id
            },
            success: function(data) {

                $(thisa).parents('.specialBarcodeOptionClass').find(".special_barcode_checksheets").empty();
                var checksheets = $.parseJSON(data);
                $.each(checksheets, function(key, value) {
                    $(thisa).parents('.specialBarcodeOptionClass').find('.special_barcode_checksheets').append($('<option>').val(value.fvf_main_form_id).text(value.fvf_main_form_name));
                });

                var checksheet_id = $(thisa).parents('.specialBarcodeOptionClass').find(".special_barcode_checksheets option:selected").val();
                if (checksheet_id) {
                    $(thisa).parents('.specialBarcodeOptionClass').find(".special_barcode_checksheets").val(checksheet_id).trigger('change');
                }
            }
        });
    }

    $(document).on('change', '.linked_checksheets', function(e) {
        var checksheet_id = $(this).val();
        var htmlid = e.target.name;
        $.ajax({
            type: 'get',
            url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/getChecksheetQuestions",
            data: {
                checksheet_id: checksheet_id
            },
            success: function(data) {
                let currentSelectedValues = $("[name='" + htmlid + "']").parents('.linkedOptionClass').find(".linked_questions").val(); //@mitesh@21022025#LinkedAnswerTypeAutoSelect
                $("[name='" + htmlid + "']").parents('.linkedOptionClass').find(".linked_questions").empty();
                var questions = $.parseJSON(data);
                $.each(questions, function(key, value) {
                    let selected = "";
                    if (currentSelectedValues && currentSelectedValues.includes(value.fvf_main_field_id.toString())) { //@mitesh@21022025#LinkedAnswerTypeAutoSelect
                        selected = "selected"; // Set this option as selected if it exists in the array
                    } else {
                        selected = "";
                    }
                    $("[name='" + htmlid + "']").parents('.linkedOptionClass').find('.linked_questions').append($('<option ' + selected + '>').val(value.fvf_main_field_id).text(value.fvf_main_field_name));
                });
            }
        });
    });

    $(document).on('change', '.special_barcode_checksheets', function(e) {
        var checksheet_id = $(this).val();
        var htmlid = e.target.name;
        $.ajax({
            type: 'get',
            url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/getChecksheetQuestions",
            data: {
                checksheet_id: checksheet_id
            },
            success: function(data) {
                $("[name='" + htmlid + "']").parents('.specialBarcodeOptionClass').find(".special_barcode_questions").empty();
                var questions = $.parseJSON(data);
                $.each(questions, function(key, value) {
                    $("[name='" + htmlid + "']").parents('.specialBarcodeOptionClass').find('.special_barcode_questions').append($('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name));
                });

                $("[name='" + htmlid + "']").parents('.specialBarcodeOptionClass').find(".special_barcode_parameters").empty();
                $.each(questions, function(key, value) {
                    $("[name='" + htmlid + "']").parents('.specialBarcodeOptionClass').find('.special_barcode_parameters').append($('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name));
                });
            }
        });
    });
</script>

<script type="text/javascript">
    var loadFile = function(i, j) {

        var ID = 'imagepreview[' + i + '][' + j + ']';
        var deleteID = 'removeimg[' + i + '][' + j + ']';
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById(ID);
            output.src = reader.result;
        };
        if (event.target.files[0]) {
            document.getElementById(ID).style.width = '150px';
            document.getElementById(ID).style.height = '150px';
            document.getElementById(ID).style.display = 'block';
            document.getElementById(deleteID).style.display = 'block';
            document.getElementById(deleteID).style.float = 'right';
            reader.readAsDataURL(event.target.files[0]);
        }

    };

    // #vipin@10Apr2023# 
    function linkedChecksheetChanged(thisa) {
        var checksheet_id = $(thisa).val();
        $.ajax({
            type: 'get',
            url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/getChecksheetQuestions",
            data: {
                checksheet_id: checksheet_id
            },
            success: function(data) {

                $(thisa).parents('.qrCodeOptionClass').find(".qr_linked_questions").empty();
                var checksheets = $.parseJSON(data);
                $.each(checksheets, function(key, value) {
                    $(thisa).parents('.qrCodeOptionClass').find('.qr_linked_questions').append($('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name));
                });

                // var checksheet_id = $(thisa).parents('.qrCodeOptionClass').find(".linked_questions option:selected").val();
                // if(checksheet_id){
                //     $(thisa).parents('.linkedOptionClass').find(".linked_checksheets").val(checksheet_id).trigger('change');
                // }
            }
        });
    }
    //end

    var removeimg = function(i, j, delete_image = null) {

        //@kiran solved image remove issue
        if (delete_image != null) {
            let isdelete_c = confirm('Are you sure to remove image?');
            if (!isdelete_c) {
                return false;
            }
            $.ajax({
                type: 'post',
                url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/removeRadioOptionImage",
                data: {
                    fvf_main_field_option_id: j,
                    fvf_main_field_option_image: delete_image
                },
                success: function(data) {}
            });
        }

        var newId = 'ans_option_image[' + i + '][' + j + ']';
        var ID = 'imagepreview[' + i + '][' + j + ']';
        var deleteID = 'removeimg[' + i + '][' + j + ']';
        document.getElementById(ID).src = '';
        document.getElementById(newId).value = null;
        document.getElementById(ID).value = '';
        document.getElementById(ID).style.width = '';
        document.getElementById(ID).style.height = '';
        document.getElementById(ID).style.display = 'none';
        document.getElementById(deleteID).style.display = 'none';
    }
</script>
<script type="text/javascript">
    <?php // add question video #vipin@20may2023 
    ?>

    function readVideoUpload(event, question_id) {
        var file = event.target.files[0];
        if (file.size > 52428800) {
            alert('Video file must be less than 50MB');
            event.value = null;
            return false;
        }
        var v_qu = '#videopreview' + question_id;
        var video = document.getElementById('videopreview' + question_id);
        $(v_qu).css("display", "block");

        removeVideoIcon = '#removeVideoIcon' + question_id;
        $(removeVideoIcon).css("display", "block");

        var reader = new FileReader();
        reader.onload = function(event) {
            video.src = event.target.result;
        };

        reader.readAsDataURL(file);
    }
    //vipin@02june2023/maulik@19062024#
    function removeVideo(fileName, question_id) {
        let isdelete_c = confirm('Are you sure to remove video?');
        if (!isdelete_c) {
            return false;
        }
        // var v_qu = '#videopreview' + question_id;
        $('#questionInfoVideo' + question_id).val('');
        if (fileName != null && fileName != '') {

            $.ajax({
                type: 'post',
                url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/removeQuestionInfoVideo",
                data: {
                    question_id: question_id,
                    fileName: fileName
                },
                success: function(data) {
                    $("#videopreview" + question_id).css("display", "none");
                    // removeVideoIcon = '#removeVideoIcon' + question_id;
                    $('input[name="existing_question_video[' + question_id + ']"]').val('');
                    $("#removeVideoIcon" + question_id).css("display", "none");
                }
            });
        }
        $("#videopreview" + question_id).css("display", "none");
        // removeVideoIcon = '#removeVideoIcon' + question_id;
        $('input[name="existing_question_video[' + question_id + ']"]').val('');
        $("#removeVideoIcon" + question_id).css("display", "none");

    }

    function removeVideo19062024(fileName, question_id) {
        let isdelete_c = confirm('Are you sure to remove video?');
        if (!isdelete_c) {
            return false;
        }
        var v_qu = '#videopreview' + question_id;
        $('#questionInfoVideo' + question_id).val('');
        if (fileName != null && fileName != '') {

            $.ajax({
                type: 'post',
                url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/removeQuestionInfoVideo",
                data: {
                    question_id: question_id,
                    fileName: fileName
                },
                success: function(data) {
                    $(v_qu).css("display", "none");
                    removeVideoIcon = '#removeVideoIcon' + question_id;
                    $(removeVideoIcon).css("display", "none");
                }
            });
        }
        $(v_qu).css("display", "none");
        removeVideoIcon = '#removeVideoIcon' + question_id;
        $(removeVideoIcon).css("display", "none");

    }

    <?php // add question pdf #vipin@22june2023 
    ?>

    function readPDFUpload(event, question_id) {
        var file = event.target.files[0];
        // if(file.size > 10485760){
        //     alert('Video file must be less than 10MB');
        //     event.value = null;
        //     return false;
        // }
        var v_qu = '#pdfpreview' + question_id;
        var pdf = document.getElementById('pdfpreview' + question_id);
        $(v_qu).css("display", "block");

        removePDFIcon = '#removePDFIcon' + question_id;
        $(removePDFIcon).css("display", "block");

        var reader = new FileReader();
        reader.onload = function(event) {
            pdf.src = event.target.result;
        };

        reader.readAsDataURL(file);
    }
    //vipin@02june2023/@maulik@19062024#
    function removePDF(fileName, question_id) {
        let isdelete_c = confirm('Are you sure to remove pdf?');
        if (!isdelete_c) {
            return false;
        }
        // var v_qu = '#pdfpreview' + question_id;
        $('#questionInfoPDF' + question_id).val('');
        if (fileName != null && fileName != '') {

            $.ajax({
                type: 'post',
                url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/removeQuestionInfoPDF",
                data: {
                    question_id: question_id,
                    fileName: fileName
                },
                success: function(data) {
                    $("#pdfpreview" + question_id).css("display", "none");
                    // removePDFIcon = '#removePDFIcon' + question_id;
                    $('input[name="existing_question_pdf[' + question_id + ']"]').val('');
                    $("#removePDFIcon" + question_id).css("display", "none");
                }
            });
        }
        $("#pdfpreview" + question_id).css("display", "none");
        // removePDFIcon = '#removePDFIcon' + question_id;
        $('input[name="existing_question_pdf[' + question_id + ']"]').val('');
        $("#removePDFIcon" + question_id).css("display", "none");

    }

    //@mitesh@28012026#question_excel
    function removeExcel(fileName, question_id) {
        let isdelete_c = confirm('Are you sure to remove this excel?');
        if (!isdelete_c) {
            return false;
        }
        $('#questionInfoExcel' + question_id).val('');
        if (fileName != null && fileName != '') {

            $.ajax({
                type: 'post',
                url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/removeQuestionInfoExcel",
                data: {
                    question_id: question_id,
                    fileName: fileName
                },
                success: function(data) {
                    $('input[name="existing_question_excel[' + question_id + ']"]').val('');
                    $("#removeExcelIcon" + question_id).css("display", "none");
                    $("#viewExcelIcon" + question_id).css("display", "none");
                }
            });
        }
        // $('input[name="existing_question_excel[' + question_id + ']"]').val('');
        // $("#removeExcelIcon" + question_id).css("display", "none");
        // $("#viewExcelIcon" + question_id).css("display", "none");
    }

    function removePDF19062024(fileName, question_id) {
        let isdelete_c = confirm('Are you sure to remove pdf?');
        if (!isdelete_c) {
            return false;
        }
        var v_qu = '#pdfpreview' + question_id;
        $('#questionInfoPDF' + question_id).val('');
        if (fileName != null && fileName != '') {

            $.ajax({
                type: 'post',
                url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/removeQuestionInfoPDF",
                data: {
                    question_id: question_id,
                    fileName: fileName
                },
                success: function(data) {
                    $(v_qu).css("display", "none");
                    removePDFIcon = '#removePDFIcon' + question_id;
                    $(removePDFIcon).css("display", "none");
                }
            });
        }
        $(v_qu).css("display", "none");
        removePDFIcon = '#removePDFIcon' + question_id;
        $(removePDFIcon).css("display", "none");

    }

    //vipin@02june2023/@maulik@19062024#
    function removeImage(fileName, question_id) {
        let isdelete_c = confirm('Are you sure to remove image?');
        if (!isdelete_c) {
            return false;
        }
        // var v_qu = '#questionInfoImageSave' + question_id;
        // var v_qu1 = '#questionInfoImage' + question_id;
        // $(v_qu1).val('');
        // $(v_qu1).parent().find('#imagepreview' + question_id).attr("src", "").removeAttr("style");
        // removeImageIcon = '#removeImageIcon' + question_id;

        if (fileName != null && fileName != '') {


            $.ajax({
                type: 'post',
                url: site_url + "admin/form_via_form/FormViaFormMainQuestionController/removeQuestionInfoImage",
                data: {
                    question_id: question_id,
                    fileName: fileName
                },
                success: function(data) {
                    $("#questionInfoImageSave" + question_id).css("display", "none");
                    $("#removeImageIcon" + question_id).css("display", "none");
                    $("#questionInfoImageSave" + question_id).val('');
                    $("#questionInfoImageSave" + question_id).parent().find('#imagepreview' + question_id).attr("src", "").removeAttr("style");

                    // $('name=["existing_question_image'+question_id+'"]').val('');
                    $('input[name="existing_question_image[' + question_id + ']"]').val('');
                    // $("#removeImageIcon" + question_id).css("display", "none");

                }
            });
        }

    }

    function readImageUpload1(input, question_id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagepreview' + question_id)
                    .attr('src', e.target.result)
                    .width(100)
                    .height(100);
            };
            reader.readAsDataURL(input.files[0]);
            // removeImageIcon = '#removeImageIcon' + question_id;
            $("#removeImageIcon" + question_id).css("display", "block");
        }
    }
    $(document).on('input', 'input[type="number"]', function() {
        var value = $(this).val();
        var parts = value.split('.');
        if (parts.length > 1 && parts[1].length > 4) {
            parts[1] = parts[1].slice(0, 4);
            $(this).val(parts.join('.'));
        }
    });

    // past days plus button click /* @mitesh@01052025#input_date_number_text */
    $(document).on('click', '.btn-pastDays-plus', function() {
        //console.log('test');
        var questionId = $(this).attr('data-question');
        var pastDaysCount = parseInt($('#pastDaysCount_' + questionId).val()); //@mitesh@01052025#input_date_number_text
        if (isNaN(pastDaysCount)) {
            pastDaysCount = 0;
        }
        $('#pastDaysCount_' + questionId).val(pastDaysCount + 1);
        $('input[name="past_days[' + questionId + ']"]').val(pastDaysCount + 1); //@mitesh@01052025#input_date_number_text
    });

    /* @mitesh@01052025#input_date_number_text */
    function updatePastDays(questionId, delta) {
        var input = $('.pastDays_' + questionId).eq(0);
        var currentVal = parseInt(input.val());
        if (isNaN(currentVal)) {
            currentVal = 0;
            $('input[name="past_days[' + questionId + ']"]').val(currentVal);
        }
        var newVal = currentVal + delta;

        if (newVal < 0) {
            Swal.fire({
                title: "Negative number",
                text: "Must be greater than or equal to 0",
                icon: "error"
            });
            return;
        }

        input.val(newVal);
        $('input[name="past_days[' + questionId + ']"]').val(newVal); // optional if needed elsewhere
    }

    // past days minus button click 
    $(document).on('click', '.btn-pastDays-minus', function () {
        var questionId = $(this).attr('data-question');
        updatePastDays(questionId, -1); // decrease by 1 //@mitesh@01052025#input_date_number_text
    });

    // future days plus button click
    $(document).on('click', '.btn-futureDays-plus', function() {
        var questionId = $(this).attr('data-question');
        var futureDaysCount = parseInt($('.futureDays_' + questionId).eq(0).val()); //@mitesh@01052025#input_date_number_text
        if (isNaN(futureDaysCount)) { //@mitesh@01052025#input_date_number_text
            futureDaysCount = 0;
        }
        $('.futureDays_' + questionId).val(futureDaysCount + 1);
        $('input[name="future_days[' + questionId + ']"]').val(futureDaysCount + 1); //@mitesh@01052025#input_date_number_text
    });

    // future days minus button click
    $(document).on('click', '.btn-futureDays-minus', function() {
        var questionId = $(this).attr('data-question');
        var futureDaysCount = parseInt($('.futureDays_' + questionId).eq(0).val()); //@mitesh@01052025#input_date_number_text
        if (isNaN(futureDaysCount)) { //@mitesh@01052025#input_date_number_text
            futureDaysCount = 0;
            $('.futureDays_' + questionId).val(futureDaysCount);
        }
        if (futureDaysCount <= 0) {
            Swal.fire({
                title: "Negative number",
                text: "Must be greater then or equal to 0",
                icon: "error"
            });
            return false;
        }
        $('.futureDays_' + questionId).val(futureDaysCount - 1); //@mitesh@01052025#input_date_number_text
        $('input[name="future_days[' + questionId + ']"]').val(futureDaysCount - 1);
    });

    // New

    // past days plus button click
    $(document).on('click', '.btn-pastDays-plus-new', function() {
        var pastDaysCount = parseInt($('#pastDaysCountNew').val()); // Get the current count
        if(isNaN(pastDaysCount))
        {
            pastDaysCount = 0;
        }
        $('.pastDays-new').val(pastDaysCount + 1);
    });

    // past days minus button click
    $(document).on('click', '.btn-pastDays-minus-new', function() {
        var pastDaysCount = parseInt($('#pastDaysCountNew').val()); // Get the current count
        if(isNaN(pastDaysCount))
        {
            pastDaysCount = 0;
            $('.pastDays-new').val(pastDaysCount);
        }
        if ((pastDaysCount - 1) < 0) {
            Swal.fire({
                title: "Negative number",
                text: "Must be greater then or equal to 0",
                icon: "error"
            });
            return false;
        }
        $('.pastDays-new').val(pastDaysCount - 1);
    });

    // future days plus button click
    $(document).on('click', '.btn-futureDays-plus-new', function() {
        var futureDaysCount = parseInt($('#futureDaysCountNew').val()); // Get the current count
        if(isNaN(futureDaysCount))
        {
            futureDaysCount = 0;
        }
        $('.futureDays-new').val(futureDaysCount + 1);
    });

    // future days minus button click
    $(document).on('click', '.btn-futureDays-minus-new', function() {
        var futureDaysCount = parseInt($('#futureDaysCountNew').val()); // Get the current count
        if(isNaN(futureDaysCount))
        {
            futureDaysCount = 0;
            $('.futureDays-new').val(futureDaysCount);
        }
        if ((futureDaysCount - 1) < 0) {
            Swal.fire({
                title: "Negative number",
                text: "Must be greater then or equal to 0",
                icon: "error"
            });
            return false;
        }
        $('.futureDays-new').val(futureDaysCount - 1);
    });


    // new multiple image 
    // $(document).ready(function(){
    function multiImageLimitSet(questionId) {
        $(document).off('click', '#btn-plus-new_' + questionId).on('click', '#btn-plus-new_' + questionId, function() {
            var number = parseInt($('input[name="multi_imageupload_limit[' + questionId + ']"]').eq(0).val());
            var inc_number = number + 1;
            $('input[name="multi_imageupload_limit[' + questionId + ']"]').val(inc_number);
            $('#questionForm').append('<input class="form-control m-input" name="multi_imageupload_limit[' + questionId + ']" type="hidden" value="' + inc_number + '" readonly="">');
        });

        $(document).off('click', '#btn-minus-new_' + questionId).on('click', '#btn-minus-new_' + questionId, function() {
            var number = parseInt($('input[name="multi_imageupload_limit[' + questionId + ']"]').eq(0).val());
            var dec_number = number - 1;
            if (dec_number < 1) {
                alert('Select value greater than or equal to 1');
                return false;
            }
            $('input[name="multi_imageupload_limit[' + questionId + ']"]').val(dec_number);
            $('#questionForm').append('<input class="form-control m-input" name="multi_imageupload_limit[' + questionId + ']" type="hidden" value="' + dec_number + '" readonly="">');
        });
    }
</script>


<!-- @Maulik 23-04-2024 textbox answer type capital letters -->
<script type="text/javascript">
    // $(document).ready(function() {
    var text = 'The quick brown fox jumps over 17 lazy dogs.';

    function highlightDiv($div, typeValue, textSetting, myQuestionId = '') {
        $('fieldset div').removeClass('selected-text');
        $div.addClass('selected-text');
        if (myQuestionId) {
            $('#text_setting_' + myQuestionId).text(textSetting);
        }
    }

    function typeSettingsNew(myQuestID) {
        $('fieldset div.as-type').off("mouseenter mouseleave").hover(function() {
            var myQuestionId = $('.textbox_model_view').attr('data-rel');
            highlightDiv($(this), 1, text, myQuestionId);
        });

        $('fieldset div.uppercase').off("mouseenter mouseleave").hover(function() {
            var myQuestionId = $('.textbox_model_view').attr('data-rel');
            highlightDiv($(this), 2, text.toUpperCase(), myQuestionId);
        });

        $('fieldset div.lowercase').off("mouseenter mouseleave").hover(function() {
            var myQuestionId = $('.textbox_model_view').attr('data-rel');
            highlightDiv($(this), 3, text.toLowerCase(), myQuestionId);
        });

        $('fieldset div.titlecase').off("mouseenter mouseleave").hover(function() {
            var myQuestionId = $('.textbox_model_view').attr('data-rel');
            highlightDiv($(this), 4, toTitleCase(text), myQuestionId);
        });

        $('fieldset div').click(function() {
            var questionId = $('.textbox_model_view').attr('data-rel');
            var selectedVal = $(this).data('value');
            highlightDiv($(this), selectedVal, $(this).data(text), questionId);

            $('#TextboxDiv #type_settings_value').val(selectedVal);
            $('#questionForm').append('<input type="hidden" name="type_settings_value[' + questionId + ']" value="' + selectedVal + '">');
        });

        // @Maulik @24-05-2024 Select the first option by default
        var firstOption = $('fieldset div').first();
        var myQuestionId = $('.textbox_model_view').attr('data-rel');
        var defaultText = firstOption.hasClass('as-type') ? text :
            firstOption.hasClass('uppercase') ? text.toUpperCase() :
            firstOption.hasClass('lowercase') ? text.toLowerCase() :
            toTitleCase(text);

        highlightDiv(firstOption, 1, defaultText, myQuestionId);

        function toTitleCase(str) {
            return str.replace(/\w\S*/g, function(txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
            });
        }
    }
    // });

    // @gunjan@07082024 - Select all functionality for User, Material, SKU and Resource
    // $(document)
    //     //select all for Resources
    //     .on('click', '.checked_resource', function () {
    //         var nodeId = $(this).data('id'); // Get the ID of the checkbox
    //         var dropdown = $(this).closest('.form-group').find('select'); // Find the select element within the same form-group

    //         if ($(this).prop('checked')) {
    //             // Select all options in the dropdown
    //             dropdown.find('option').prop('selected', true);
    //         } else {
    //             // Deselect all options in the dropdown
    //             dropdown.find('option').prop('selected', false);
    //         }

    //         // Trigger change event to update the UI
    //         dropdown.trigger('change');
    //     })
    //     // select all for Users
    //     // @maulik@03122024 - ## select all checkbox for user answer type not working 
    //     .on('click', '.checked_user', function () {
    //         var nodeId = $(this).data('id'); // Get the ID of the checkbox
    //         var dropdown = $(this).closest('.form-group').find('select'); // Find the select element within the same form-group

    //         if ($(this).prop('checked')) {
    //             // Select all options in the dropdown
    //             dropdown.find('option').prop('selected', true);
    //         } else {
    //             // Deselect all options in the dropdown
    //             dropdown.find('option').prop('selected', false);
    //         }

    //         // Trigger change event to update the UI
    //         dropdown.trigger('change');
    //     })
    //     // end

    //     //select all for Material
    //     .on('click', '.checked_material', function() {
    //         var nodeId = $(this).data('id'); // Get the ID of the checkbox
    //         var dropdown = $(this).closest('.form-group').find('select'); // Find the select element within the same form-group

    //         if ($(this).prop('checked')) {
    //             // Select all options in the dropdown
    //             dropdown.find('option').prop('selected', true);
    //         } else {
    //             // Deselect all options in the dropdown
    //             dropdown.find('option').prop('selected', false);
    //         }

    //         // Trigger change event to update the UI
    //         dropdown.trigger('change');
    //     })

    //     // select all for SKU
    //     .on('click', '.checked_sku', function() {
    //         var nodeId = $(this).data('id'); // Get the ID of the checkbox
    //         var dropdown = $(this).closest('.form-group').find('select'); // Find the select element within the same form-group

    //         if ($(this).prop('checked')) {
    //             // Select all options in the dropdown
    //             dropdown.find('option').prop('selected', true);
    //         } else {
    //             // Deselect all options in the dropdown
    //             dropdown.find('option').prop('selected', false);
    //         }

    //         // Trigger change event to update the UI
    //         dropdown.trigger('change');
    //     });
    //     //@end

    $(document)
        .on('click', '.checked_resource, .checked_user, .checked_material, .checked_sku', function() {
            var dropdown = $(this).closest('.form-group').find('select'); // Find the select element within the same form-group

            // Select or deselect all options in the dropdown
            dropdown.find('option').prop('selected', $(this).prop('checked'));

            // Trigger change event to update the UI
            dropdown.trigger('change');
        });

    $(document).on('change', '[name^="futureTime_selected"]', function() {
        var ques = $(this).closest('.timeOptionClass').attr('id').split('_')[1]; // Clear the input field when dropdown value changes
        console.log(ques);
        var selectedValue = $(this).prop('checked') ? 1 : 0; // Get the selected value (1 for Yes, 0 for No)
        console.log(selectedValue);
        $('[name="futureTime_selected[' + ques + ']"]').val(selectedValue);

        // Create or update hidden field
        var hiddenField = $('[name="futureTime_selected_submitted[' + ques + ']"]');
        if (hiddenField.length === 0) {
            hiddenField = $('<input>')
                .attr('type', 'hidden')
                .attr('name', 'futureTime_selected_submitted[' + ques + ']')
                .val(selectedValue);
            $(this).closest('#questionForm').append(hiddenField);
        } else {
            hiddenField.val(selectedValue);
        }
    });
</script>