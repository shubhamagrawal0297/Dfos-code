<?php
//@kiran@12122025#fvfQuestionCreateTableDesignV3
// Common modal layout for all answer type settings
// Variables to pass:
// - $field_id: The field ID
// - $modal_title: Modal title
// - $modal_content: The specific flag settings content for this answer type
// - $qvalue: The question data object (must be checked before use)
?>
<style>
    .select2-dropdown {z-index: 1050 !important;}
    .informationModalDiv {
        max-width: 100% !important;
        margin: 0 !important;
        padding-left: 0 !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }
    .informationModalDiv.show {
        padding-top: 72px !important;
        padding-bottom: 16px !important;
        display: flex !important;
        align-items: flex-start !important;
        justify-content: center !important;
        overflow: hidden !important;
    }
    .informationModalDiv .modal-dialog {
        max-width: 90% !important;
        margin: 0 auto !important;
        width: calc(100% - 32px) !important;
        transform: none !important;
        top: 0 !important;
    }
    .informationModalDiv .modal-content {
        margin: 0 !important;
        max-width: 100% !important;
        max-height: calc(100vh - 72px);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .informationModalDiv .modal-header,
    .informationModalDiv .modal-footer {
        flex: 0 0 auto;
    }
    .informationModalDiv .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        max-height: none;
    }
    @media (max-width: 575.98px) {
        .informationModalDiv.show {
            padding-top: 12px !important;
            padding-bottom: 8px !important;
        }
        .informationModalDiv .modal-dialog {
            max-width: calc(100% - 16px) !important;
            margin: 0 auto !important;
            width: calc(100% - 16px) !important;
        }
        .informationModalDiv .modal-content {
            max-height: calc(100vh - 20px);
        }
    }
    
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
    .nav.nav-pills,
    .nav.nav-tabs {
        margin-bottom: 21px;
        border: 1px solid #E1E2E9;
        padding: 16px 20px;
        border-radius: 0.25rem;
    }

    .innerElements{ box-shadow: none;} 
    .tab-content { display: block !important; }
    .nav-pills .nav-link { background-color: #F8FAFC;}
    .nav { flex-wrap: nowrap; }
    .border { padding: 10px;}
    .round-switch { margin-bottom: 0px;}
    .m-switch input:empty ~ span { margin-top: 5px;}
    .nav.nav-pills .nav-item { margin-left: 15px; height: 42px; line-height: 28px; }

    /* Form specific styles */
    .settings-form-container {
        max-height: 50vh;
        overflow-y: auto;
        padding-right: 5px;
    }
    .settings-form-container::-webkit-scrollbar {
        width: 5px;
    }
    .settings-form-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .settings-form-container::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
</style>

<div class="modal fade informationModalDiv" id="informationModal_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1" role="dialog" aria-labelledby="informationModalLabel_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="informationModalLabel_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>">
                    <i class="la la-cog"></i> <?= htmlspecialchars($modal_title ?? 'Question', ENT_QUOTES, 'UTF-8'); ?> (Flag Settings)
                    <span class="badge badge-info ml-2"><?= htmlspecialchars($answer_type ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <!-- Modal Body with Form -->
            <div class="modal-body p-0">
                <form id="settingsForm_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" class="settings-form" action="<?= site_url('admin/form_via_form/v3/FormQuestionCreateController/saveQuestionInformation'); ?>" method="POST" enctype="multipart/form-data">
                    <!-- Hidden field for question/field ID -->
                    <input type="hidden" name="field_id" value="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>">
                    <!-- CSRF token if needed -->
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <div class="modalBodyContent">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="m-portlet__body" style="padding: 0 !important">
                                    <nav>
                                        <div class="nav nav-pills btn-twin-header mb-0" id="nav-tab" role="tablist">
                                            <?php if (isset($qvalue) && is_object($qvalue)): ?>
                                                <a class="nav-item nav-link active btn btn-twins" id="nav-settings-tab" data-toggle="tab" href="#nav-settings<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-settings" tag aria-selected="false">Check Control</a>
                                                <a class="nav-item nav-link btn btn-twins" id="nav-flags-tab" data-toggle="tab" href="#nav-flags<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-flags" aria-selected="false">Flags</a>
                                                <a class="nav-item nav-link btn btn-twins" id="nav-formula-tab" data-toggle="tab" href="#nav-formula<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-formula" aria-selected="false">Formula</a>
                                                <a class="nav-item nav-link btn btn-twins" id="nav-tag-tab" data-toggle="tab" href="#nav-tag<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-tag" tag aria-selected="false">Tags & Approvers</a>
                                                <a class="nav-item nav-link btn btn-twins" id="nav-question-info-tab" data-toggle="tab" href="#nav-question-info<?= $qvalue->question_id ?>" role="tab" aria-controls="nav-question-info" aria-selected="true">Question Info</a>
                                            <?php endif; ?>
                                        </div>
                                    </nav>
                                    <div class="settings-form-container">
                                        <div class="tab-content" id="nav-tabContent">
                                            <?php if (isset($qvalue) && is_object($qvalue)): ?>
                                            <div class="tab-pane fade show active" id="nav-settings<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-settings-tab">
                                                <div class="row pl-4 pr-4">
                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_displayIn_lesserEqual" value="1" <?= (isset($qvalue->displayInlesserEqual) && $qvalue->displayInlesserEqual == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Enable <=&nbsp;&nbsp;&nbsp;
                                                    </div>

                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_displayIn_greaterEqual" value="1" <?= (isset($qvalue->displayIngreaterEqual) && $qvalue->displayIngreaterEqual == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Enable >=&nbsp;&nbsp;&nbsp;
                                                    </div>

                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_displayIn_QR" value="1" <?= (isset($qvalue->is_displayIn_QR) && $qvalue->is_displayIn_QR == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Display In-QR&nbsp;&nbsp;&nbsp;
                                                    </div>

                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_critical_point_mapping" value="1" <?= (isset($qvalue->is_critical_point_mapping) && $qvalue->is_critical_point_mapping == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                                                    </div>
                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_countermeasure_required" value="1" <?= (isset($qvalue->is_countermeasure_required) && $qvalue->is_countermeasure_required == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Countermeasure Show&nbsp;&nbsp;&nbsp;
                                                    </div>
                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_targetdate_required" value="1" <?= (isset($qvalue->is_targetdate_required) && $qvalue->is_targetdate_required == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Targetdate Show&nbsp;&nbsp;&nbsp;
                                                    </div>
                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="show_external_view_flag" value="1" <?= (isset($qvalue->show_external_view_flag) && $qvalue->show_external_view_flag == 1) ? "checked" : ''; ?> class="show_external_view_flag">
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Show external view &nbsp;&nbsp;&nbsp;
                                                    </div>

                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_camera_only" value="1" <?= (isset($qvalue->is_camera_only) && $qvalue->is_camera_only == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Allow Camera Only &nbsp;&nbsp;&nbsp;
                                                    </div>
                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_autofill_answer" value="1" <?= (isset($qvalue->is_autofill_answer) && $qvalue->is_autofill_answer == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Autofill Answer&nbsp;&nbsp;&nbsp;
                                                    </div>
                                                    <?php if (isset($mainform_data->is_hira_checksheet) && $mainform_data->is_hira_checksheet) : ?>
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_concern_question" value="1" <?= (isset($qvalue->is_concern_question) && $qvalue->is_concern_question == 1) ? "checked" : ''; ?> id="is_concern_question">
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Is Concern Question &nbsp;&nbsp;&nbsp;
                                                        </div>

                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_rpn_question" value="1" <?= (isset($qvalue->is_rpn_question) && $qvalue->is_rpn_question == 1) ? "checked" : ''; ?> id="is_rpn_question">
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Is RPN Question &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                    <?php endif; ?>

                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" id="is_info_display_view_<?= $qvalue->question_id ?>" name="is_info_display_view" value="1" <?= (isset($qvalue->is_info_display_view) && $qvalue->is_info_display_view == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Display Info In Question&nbsp;&nbsp;&nbsp;
                                                    </div>

                                                    <span class="col-md-3 border" id="is_submit_onselect_<?= $qvalue->question_id ?>" style="<?= (isset($qvalue->answer_type) && $qvalue->answer_type != 'Radio') ? 'display: none' : ''; ?>;">
                                                        <div>
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_submit_onselect" value="1" <?= (isset($qvalue->is_submit_onselect) && $qvalue->is_submit_onselect == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Is Submit Onselect
                                                        </div>
                                                    </span>

                                                    <div class="col-md-3 border">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="image_attachment" value="1" <?= (isset($qvalue->image_attachment) && $qvalue->image_attachment == 1) ? "checked" : ''; ?> id="image_attachment">
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Enable Image Attachment
                                                    </div>

                                                    <span class="mandatory_image col-md-3 border" <?= (isset($qvalue->image_attachment) && $qvalue->image_attachment == 1) ? 'style="display: block;"' : 'style="display: none;"' ?>>
                                                        <div>
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="image_attachment_mandatory" value="1" <?= (isset($qvalue->image_attachment_mandatory) && $qvalue->image_attachment_mandatory == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Image Attachment Mandatory
                                                        </div>
                                                    </span>
                                                    <div class="col-md-3 border"><!-- @shraddha#06062024- do change in class -->
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_hide_question" value="1" <?= (isset($qvalue->is_hide_question) && $qvalue->is_hide_question == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Is hide question <small>(Dynamic calculation)</small>
                                                    </div>
                                                    <!-- @shraddha#06062024- add new block -->
                                                    <?php if (isset($mainform_data->is_informationform) && $mainform_data->is_informationform == 1) { ?>
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_information_node_qn" value="1" <?= (isset($qvalue->is_information_node_qn) && $qvalue->is_information_node_qn == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Append Workflow Name
                                                        </div>
                                                    <?php } ?>
                                                    <!-- @end-shraddha code -->
                                                            
                                                    <!-- @kiran@16042025- Date Auto select based on flag-->
                                                    <div class="col-md-3 border" id="is_defaultdate_selected_<?= $qvalue->question_id ?>" style="<?= in_array($qvalue->answer_type ?? '', ['Date', 'DateTime']) ? '' : 'display: none'; ?>">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="is_defaultdate_selected" value="1" <?= (isset($qvalue->is_defaultdate_selected) && $qvalue->is_defaultdate_selected == 1) ? "checked" : ''; ?>>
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
                                                                <input type="checkbox" name="is_repeat_question" value="1" <?= (isset($qvalue->is_repeat_question) && $qvalue->is_repeat_question == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Is Repeat Question
                                                    </div>
                                                    <!-- end -->

                                                    <!-- @mitesh@15042026#QuestionLevelEdit -->
                                                    <!-- 1=Enable, 2=Disable, 0=Default Disable for exising records -->
                                                    <div class="col-md-3 border" id="question_level_edit<?= $qvalue->question_id ?>">
                                                        <span class="m-switch m-switch--outline m-switch--warning">
                                                            <label class="round-switch">
                                                                <input type="checkbox" name="question_level_edit" value="1" <?= (isset($qvalue->question_level_edit) && $qvalue->question_level_edit == 1) ? "checked" : ''; ?>>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                        &nbsp; Enable Question Level Edit
                                                    </div>
                                                    <!-- end@mitesh@15042026#QuestionLevelEdit -->

                                                    <!-- Show this while external view is enable -->
                                                    <div class="row externalViewOptions pl-3 pr-3" style="<?= (isset($qvalue->show_external_view_flag) && $qvalue->show_external_view_flag == 1) ? '' : 'display: none;' ?> ">
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_question_remark" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->is_answer_remark) && $qvalue->is_answer_remark == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Remark&nbsp;&nbsp;&nbsp;
                                                        </div>
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_answer_remark_required" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->is_answer_remark_required) && $qvalue->is_answer_remark_required == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Remark Mandatory&nbsp;&nbsp;&nbsp;
                                                        </div>
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_question_nc" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->is_nc_flag) && $qvalue->is_nc_flag == 1) ? "checked" : ''; ?> class="is_question_nc">
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; NC &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                        <!-- @bhavesh@17032026 - Department Wise NC -->
                                                        <span class="department_wise_nc col-md-3 border" <?= (isset($qvalue) && $qvalue->is_nc_flag == 1) ? 'style="display: block;"' : 'style="display: none;"' ?>>
                                                            <div class="">
                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                    <label class="round-switch">
                                                                        <input type="checkbox" name="is_department_wise_nc" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_department_wise_nc == 1) ? "checked" : ''; ?>>
                                                                        <span></span>
                                                                    </label>
                                                                </span>
                                                                &nbsp; Department Wise NC &nbsp;&nbsp;&nbsp;
                                                            </div>
                                                        </span>
                                                        <!-- @bhavesh@18032026 - Multi User For NC -->
                                                        <span class="department_wise_nc col-md-3 border" <?= (isset($qvalue) && $qvalue->is_nc_flag == 1) ? 'style="display: block;"' : 'style="display: none;"' ?>>
                                                            <div class="">
                                                                <span class="m-switch m-switch--outline m-switch--warning">
                                                                    <label class="round-switch">
                                                                        <input type="checkbox" name="is_multi_nc_user_selection" value="1" <?= ($qvalue->show_external_view_flag == 1 && $qvalue->is_multi_nc_user_selection == 1) ? "checked" : ''; ?>>
                                                                        <span></span>
                                                                    </label>
                                                                </span>
                                                                &nbsp; Multiple NC User Selection &nbsp;&nbsp;&nbsp;
                                                            </div>
                                                        </span>
                                                        <!-- @bhavesh@17032026 - End Department Wise NC -->
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_na" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->is_na) && $qvalue->is_na == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; NA &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                        <!-- //@mitesh@24022026#NotAuditedButton -->
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_not_audited" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->is_not_audited) && $qvalue->is_not_audited == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Not Audited &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_question_improvement" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->is_improvement) && $qvalue->is_improvement == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Improvement &nbsp;&nbsp;&nbsp;
                                                        </div>

                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_question_rnc" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->is_rnc) && $qvalue->is_rnc == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; RNC&nbsp;&nbsp;&nbsp;
                                                        </div>
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_task_completion_image_required" value="1" <?= (isset($qvalue->is_task_completion_image_required) && $qvalue->is_task_completion_image_required == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                                                        </div>

                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_dynamic_completion_date" value="1" <?= (isset($qvalue->is_dynamic_completion_date) && $qvalue->is_dynamic_completion_date == 1) ? "checked" : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;
                                                        </div>
                                                        <!-- number value edit mode @Maulik@11062024 -->
                                                        <div class="col-md-3 border"><!--  @shraddha- commented by shraddha -->
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" class="isNumberVal" name="is_number_value" id="numberValue_<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->is_number_value) && $qvalue->is_number_value != 0) ? "checked" : ''; ?> />
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Number Value&nbsp;&nbsp;&nbsp;
                                                            <div class="alphaNumericVal mt-3" id="alphaNumeric_<?= $qvalue->question_id ?>" style="<?php if(!$qvalue->is_number_value) { echo 'display:none;'; } ?>">
                                                                <div class="m-radio-inline">
                                                                    <label class="m-radio mt-3">
                                                                        <input type="radio" id="value<?= $qvalue->question_id ?>" name="is_number_val" value="1" <?= (isset($qvalue->is_number_value) && $qvalue->is_number_value == 1) ? "checked" : 'checked'; ?> style="scale:1.3" /> Value
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="is_number_val" id="alpha_numeric<?= $qvalue->question_id ?>" value="2" <?= (isset($qvalue->is_number_value) && $qvalue->is_number_value == 2) ? "checked" : ''; ?> style="scale:1.3" /> Alpha Numeric
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- enable attachment edit mode @Maulik@11062024 -->
                                                        <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" class="enableAttachment" name="enable_attachment" id="enableAttachment_<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->enable_attachment) && $qvalue->enable_attachment != 0) ? "checked" : ''; ?> />
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Enable Attachment&nbsp;&nbsp;&nbsp;
                                                            <div class="emageAttachmentVal mt-3" id="enable_attachment<?= $qvalue->question_id ?>" style="<?php if (isset($qvalue->enable_attachment) && !$qvalue->enable_attachment) { echo 'display:none;'; } ?>">
                                                                <div class="m-radio-inline">
                                                                    <label class="m-radio mt-3">
                                                                        <input type="radio" id="mendatory<?= $qvalue->question_id ?>" name="enable_attachment_val" value="1" <?= (isset($qvalue->enable_attachment) && $qvalue->enable_attachment == 1) ? "checked" : 'checked'; ?> style="scale:1.3" /> Mandatory
                                                                        <span></span>
                                                                    </label>
                                                                    <label class="m-radio">
                                                                        <input type="radio" name="enable_attachment_val" id="non_mendatory<?= $qvalue->question_id ?>" value="2" <?= (isset($qvalue->enable_attachment) && $qvalue->enable_attachment == 2) ? "checked" : ''; ?> style="scale:1.3" /> Non Mandatory
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                           <div class="col-md-3 border">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" class="enablevoiceRecord" name="is_voice_record" id="enablevoiceRecord_<?= $qvalue->question_id ?>" value="1" <?= ($qvalue->show_external_view_flag == 1 && isset($qvalue->is_voice_record) && $qvalue->is_voice_record != 0) ? "checked" : ''; ?> />
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            &nbsp; Enable Voice Record&nbsp;&nbsp;&nbsp;
                                                        </div>
                                                    </div>
                                                    <!-- end -->
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="nav-flags<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-flags-tab">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="example-email-input" class="form-label">
                                                                Maximum Question Number
                                                            </label>
                                                            <input placeholder="Enter Maximum Question Number" class="form-control m-input" type="number" value="<?= isset($qvalue->fvf_max_question_number) ? $qvalue->fvf_max_question_number : ''; ?>" name="fvf_max_question_number">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label mr-3">
                                                            Local Image Directory
                                                            </label>  
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch">
                                                                    <input type="checkbox" name="is_local_directory" value="1" <?= isset($qvalue->is_local_directory) && $qvalue->is_local_directory ? 'checked' : ''; ?>>
                                                                    <span></span>
                                                                </label>
                                                            </span>
                                                            <input placeholder="Enter image directory" class="form-control m-input" type="text" value="<?= isset($qvalue->local_directory_path) ? $qvalue->local_directory_path : ''; ?>" name="local_directory_path">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>ESG Report Flags</label>
                                                            <select class="m-select2 form-control flagDrp" name="esg_report_flag" style="width: 100%;" placeholder="Select Flag">
                                                                <option value="">Select Flag</option>
                                                                <?php if (isset($Esgflags)): ?>
                                                                    <?php foreach ($Esgflags as $flg => $flg_vl) : ?>
                                                                        <option value="<?= htmlspecialchars($flg, ENT_QUOTES, 'UTF-8'); ?>" <?= isset($qvalue->esg_report_flag) && $qvalue->esg_report_flag == $flg ? 'selected' : ''; ?>><?= htmlspecialchars($flg_vl, ENT_QUOTES, 'UTF-8'); ?></option>
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> NC Label </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_field_nc_name) ? $qvalue->fvf_main_field_nc_name : 'NC'; ?>" name="question_nc" placeholder="Enter NC Label">
                                                        </div>
                                                    </div>
                                                    <!-- //@mitesh@19022026#NaLabelDynamic -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> NA Label </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_field_na_name) ? $qvalue->fvf_main_field_na_name : 'NA'; ?>" name="question_na" placeholder="Enter NA Label">
                                                        </div>
                                                    </div>
                                                    <!-- //@mitesh@24022026#NotAuditedButton -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Not Audited Label </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_field_not_audited_name) ? $qvalue->fvf_main_field_not_audited_name : 'Not Audited'; ?>" name="question_not_audited" placeholder="Enter Not Audited Label">
                                                        </div>
                                                    </div>
                                                    <!-- //@Nilesh@19032026#RNC audit Button -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> RNC Label </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue) ? $qvalue->fvf_main_field_rnc_name : 'RNC'; ?>" name="question_rnc" placeholder="Enter RNC Label">
                                                        </div>
                                                    </div>
                                                    <!-- end@Nilesh -->
                                                    <!-- @shraddha@15062024 - add new field Number Value --->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Number Value </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->number_value_label) ? $qvalue->number_value_label : ''; ?>" name="number_value_label" placeholder="Enter Number Value">
                                                        </div>
                                                    </div>
                                                    <!-- end shraddha code --->
                                                    <!-- @kiran@03072025#feature_answer_remark_label -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Answer Remark Label </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->answer_remark_label) ? $qvalue->answer_remark_label : ''; ?>" name="answer_remark_label" placeholder="Enter Answer Remark">
                                                        </div>
                                                    </div>
                                                    <!-- @kiran@03072025#feature_answer_remark_label -->
                                                                
                                                    <!-- //@kiran@01092025#isrepeatquestion -->                
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Repeat Question Label </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->repeat_question_label) ? $qvalue->repeat_question_label : ''; ?>" name="repeat_question_label">
                                                        </div>
                                                    </div>
                                                    <!-- end -->
                                                    <!-- @Nilesh@31072026#DynamicRenamingAttachmentLabel -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Attachment Label </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->attachment_label) ? $qvalue->attachment_label : ''; ?>" name="attachment_label" placeholder="Enter Attachment Label">
                                                        </div>
                                                    </div>
                                                    <!-- end@Nilesh -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="example-email-input" class="form-label">
                                                                Question Image
                                                            </label>
                                                            <?php 
                                                            $is_display = 'display:none;';
                                                            if (!empty($qvalue->fvf_main_field_image)) {
                                                                $is_display = 'display:block;';
                                                            }
                                                            ?>
                                                            <span style="float: right;<?= $is_display ?>" id="removeImageIcon<?= $qvalue->question_id ?>"><a href="javascript:void(0);" onclick="removeImage('<?= htmlspecialchars($qvalue->fvf_main_field_image ?? '', ENT_QUOTES, 'UTF-8'); ?>','<?= $qvalue->question_id ?>')">Remove Image</a></span>
                                                            <input type="hidden" name="question_image_remove" id="question_image_remove" value="">
                                                            <input class="form-control m-input" type="file" value="" accept="image/png, image/jpeg, image/jpg" name="question_image" onchange="readImageUpload1(this,<?= $qvalue->question_id ?>);" id="questionInfoImage<?= $qvalue->question_id ?>">
                                                            <img id="imagepreview<?= $qvalue->question_id ?>" src="" alt="" />

                                                            <?php if (!empty($qvalue->fvf_main_field_image)) {
                                                                $question_image = site_url() . FVF_QUESTION_IMAGE_PATH . $qvalue->fvf_main_field_image;
                                                                if ($question_image) {
                                                            ?>
                                                                    <input type="hidden" name="existing_question_image" value="<?= htmlspecialchars($qvalue->fvf_main_field_image, ENT_QUOTES, 'UTF-8'); ?>">
                                                                <?php
                                                                }
                                                                ?>
                                                                <img id="questionInfoImageSave<?= $qvalue->question_id ?>" style="border: 1px solid black;" src="<?= htmlspecialchars($question_image, ENT_QUOTES, 'UTF-8'); ?>" width="100" height="100">
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <!-- // add question video #vipin@20may2023  -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="example-email-input" class="form-label">
                                                                Question Video
                                                            </label>
                                                            <?php
                                                            $is_display_v = 'display:none;';
                                                            if (!empty($qvalue->fvf_main_field_video)) {
                                                                $is_display_v = 'display:block;';
                                                            }
                                                            ?>
                                                            <span style="float: right;<?= $is_display_v ?>" id="removeVideoIcon<?= $qvalue->question_id ?>"><a href="javascript:void(0);" onclick="removeVideo('<?= htmlspecialchars($qvalue->fvf_main_field_video ?? '', ENT_QUOTES, 'UTF-8'); ?>','<?= $qvalue->question_id ?>')">Remove Video</a></span>
                                                            <input type="hidden" name="question_video_remove" id="question_video_remove" value="">
                                                            <input class="form-control m-input" accept="video/mp4,video/x-m4v,video/*" type="file" value="" name="question_video" onchange="readVideoUpload(event,<?= $qvalue->question_id ?>);" id="questionInfoVideo<?= $qvalue->question_id ?>">
                                                            <?php 
                                                            $cond = 'style="display:none;"';
                                                            if (!empty($qvalue->fvf_main_field_video)) {
                                                                $question_video = site_url() . 'uploads/form_via_form/question_video/' . $qvalue->fvf_main_field_video;
                                                                $cond = 'src="' . htmlspecialchars($question_video, ENT_QUOTES, 'UTF-8') . '"';
                                                            ?>
                                                                <input type="hidden" name="existing_question_video" value="<?= htmlspecialchars($qvalue->fvf_main_field_video, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <?php
                                                            }
                                                            ?>
                                                            <video <?= $cond; ?> id="videopreview<?= $qvalue->question_id ?>" controls height="200" width="100%"></video>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="example-email-input" class="form-label">
                                                                Question PDF
                                                            </label>
                                                            <?php 
                                                            $is_display_p = 'display:none;';
                                                            if (!empty($qvalue->fvf_main_field_pdf)) {
                                                                $is_display_p = 'display:block;';
                                                            }
                                                            ?>
                                                            <span style="float: right;<?= $is_display_p ?>" id="removePDFIcon<?= $qvalue->question_id ?>"><a href="javascript:void(0);" onclick="removePDF('<?= htmlspecialchars($qvalue->fvf_main_field_pdf ?? '', ENT_QUOTES, 'UTF-8'); ?>','<?= $qvalue->question_id ?>')">Remove PDF</a></span>
                                                            <input type="hidden" name="question_pdf_remove" id="question_pdf_remove" value="">
                                                            <input class="form-control m-input" accept="application/pdf" type="file" value="" name="question_pdf" onchange="readPDFUpload(event,<?= $qvalue->question_id ?>);" id="questionInfoPDF<?= $qvalue->question_id ?>">

                                                            <?php
                                                            $cond_p = 'style="display:none;"';
                                                            if (!empty($qvalue->fvf_main_field_pdf)) {
                                                                $question_pdf = site_url() . IMAGES_UPLOAD_DISPLAY_PATH.'form_via_form/question_pdf/' . $qvalue->fvf_main_field_pdf;
                                                                $cond_p = 'src="' . htmlspecialchars($question_pdf, ENT_QUOTES, 'UTF-8') . '"';
                                                            ?>
                                                                <input type="hidden" name="existing_question_pdf" value="<?= htmlspecialchars($qvalue->fvf_main_field_pdf, ENT_QUOTES, 'UTF-8'); ?>">
                                                                <a href="<?=$question_pdf;?>" target="_blank" rel="noopener noreferrer">View</a>
                                                            <?php
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <!-- @mitesh@06022026 -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="example-email-input" class="form-label">
                                                                Question Excel
                                                            </label>
                                                            <?php 
                                                            $is_display_p = 'display:none;';
                                                            if (!empty($qvalue->fvf_main_field_excel)) {
                                                                $is_display_p = 'display:block;';
                                                            }
                                                            ?>
                                                            <span style="float: right;<?= $is_display_p ?>" id="removeExcelIcon<?= $qvalue->question_id ?>"><a href="javascript:void(0);" onclick="removeExcel('<?= htmlspecialchars($qvalue->fvf_main_field_excel ?? '', ENT_QUOTES, 'UTF-8'); ?>','<?= $qvalue->question_id ?>')">Remove Excel</a></span>
                                                            <input type="hidden" name="question_excel_remove" id="question_excel_remove" value="">
                                                            <input class="form-control m-input" accept=".xlsx,.xls" type="file" value="" name="question_excel" id="questionInfoExcel<?= $qvalue->question_id ?>">

                                                            <?php
                                                            $cond_p = 'style="display:none;"';
                                                            if (!empty($qvalue->fvf_main_field_excel)) {
                                                                $question_excel = site_url() . IMAGES_UPLOAD_DISPLAY_PATH.'form_via_form/question_excel/' . $qvalue->fvf_main_field_excel;
                                                                $cond_p = 'src="' . htmlspecialchars($question_excel, ENT_QUOTES, 'UTF-8') . '"';
                                                            ?>
                                                                <input type="hidden" name="existing_question_excel" value="<?= htmlspecialchars($qvalue->fvf_main_field_excel, ENT_QUOTES, 'UTF-8'); ?>">
                                                                <a href="<?=$question_excel;?>" target="_blank" rel="noopener noreferrer">View</a>
                                                            <?php
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <!-- end@mitesh@06022026 -->
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="nav-formula<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-formula-tab">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="form-label">
                                                                Answer Formula : <span>(Example : ({questionid} + {question_id}) * 100 )</span>
                                                            </label>
                                                            <input placeholder="Enter Answer" class="form-control m-input" type="text" value="<?= isset($qvalue->esg_answer_formula) ? htmlspecialchars($qvalue->esg_answer_formula, ENT_QUOTES, 'UTF-8') : ''; ?>" name="esg_answer_formula">
                                                        </div>
                                                        <div class="form-group">
                                                            <span class="m-switch m-switch--outline m-switch--warning">
                                                                <label class="round-switch mr-2">
                                                                    <input type="checkbox" class="checkbox_sizecls" name="is_energy_difference_report" value="1" <?= (isset($qvalue->is_energy_difference_report) && $qvalue->is_energy_difference_report == 1) ? "checked" : ''; ?>>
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
                                                            <input placeholder="Enter Energy Consumption" class="form-control m-input" type="text" value="<?= isset($qvalue->is_energy_consumption_formula) ? htmlspecialchars($qvalue->is_energy_consumption_formula, ENT_QUOTES, 'UTF-8') : ''; ?>" name="is_energy_consumption_formula">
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

                                            <div class="tab-pane fade" id="nav-tag<?= $qvalue->question_id ?>" role="tabpanel" aria-labelledby="nav-tag-tab">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="form-label"> Tag Name </label>
                                                            <select class="form-control my_global_tag_id m-select2" id="global_tag_id" name="global_tag_id" style="width: 100%;">
                                                                <option value="">---Select Tag---</option>
                                                                <option value="0">No Tag</option> <!-- @maulik@18102024 - ## add option to unselect tag  -->
                                                                <?php
                                                                //Tag Edited
                                                                if (isset($qvalue->global_tag_id) && $qvalue->global_tag_id) {
                                                                    if (isset($tag_data) && $tag_data) {
                                                                        echo '<option value="' . htmlspecialchars($tag_data->global_tag_id, ENT_QUOTES, 'UTF-8') . '" selected>' . htmlspecialchars($tag_data->global_tag_name, ENT_QUOTES, 'UTF-8') . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                                <?php if (isset($question_tags)): ?>
                                                                    <?php foreach ($question_tags as $key => $tvalue) : ?>
                                                                        <option value="<?= htmlspecialchars($tvalue->global_tag_id, ENT_QUOTES, 'UTF-8'); ?>" <?= isset($qvalue->global_tag_id) && $qvalue->global_tag_id == $tvalue->global_tag_id ? 'selected' : ''; ?>><?= htmlspecialchars($tvalue->global_tag_name, ENT_QUOTES, 'UTF-8'); ?></option>
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <!-- @kiran@10012025#questionncapprovers -->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="form-label"> NC approvers </label>
                                                            <select class="form-control question_nc_approvers_cls m-select2" id="question_nc_approvers" name="question_nc_approvers[]" style="width: 100%;" multiple>
                                                                <option value="">---Select Approvers---</option>
                                                                <?php if (isset($ncapprovers)): ?>
                                                                    <?php foreach ($ncapprovers as $key => $value) {
                                                                        $ncapproversEx = isset($qvalue->question_nc_approvers) && $qvalue->question_nc_approvers ? explode(',', $qvalue->question_nc_approvers) : [];
                                                                    ?>
                                                                        <option value="<?= htmlspecialchars($value->user_id, ENT_QUOTES, 'UTF-8'); ?>" <?= in_array($value->user_id, $ncapproversEx) ? 'selected' : ''; ?>><?= htmlspecialchars($value->name, ENT_QUOTES, 'UTF-8'); ?></option>
                                                                    <?php } ?>
                                                                <?php endif; ?>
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
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->question_prefix) ? htmlspecialchars($qvalue->question_prefix, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_prefix" placeholder="Enter Prefix ##">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end -->
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <?php 
                                                        $data = [];
                                                        if (isset($qvalue->is_question_json) && !empty($qvalue->is_question_json)) {
                                                            $data = json_decode($qvalue->is_question_json, true);
                                                        }
                                                        ?>
                                                        <div class="form-group">
                                                            <label for="example-email-input" class="form-label">
                                                                Question Information 1
                                                            </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_field_info) ? htmlspecialchars($qvalue->fvf_main_field_info, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_info" placeholder="Enter Question">
                                                        </div>
                                                        <!--@gunjan@12072024-Add checkbox for Question Information2-->
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" id="informationCheckbox1_<?= $qvalue->question_id ?>" name="informationCheckbox1" <?= isset($data['info1']['flag']) && $data['info1']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="informationTextColor1" value="<?= isset($data['info1']['color']) ? htmlspecialchars($data['info1']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Question Information 2 </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_field_info2) ? htmlspecialchars($qvalue->fvf_main_field_info2, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_info_2" placeholder="Enter Question">
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" id="informationCheckbox2_<?= $qvalue->question_id ?>" name="informationCheckbox2" <?= isset($data['info2']['flag']) && $data['info2']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="informationTextColor2" value="<?= isset($data['info2']['color']) ? htmlspecialchars($data['info2']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Question Information 3 </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_field_info3) ? htmlspecialchars($qvalue->fvf_main_field_info3, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_info_3" placeholder="Enter Question">
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" id="informationCheckbox3_<?= $qvalue->question_id ?>" name="informationCheckbox3" <?= isset($data['info3']['flag']) && $data['info3']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="informationTextColor3" value="<?= isset($data['info3']['color']) ? htmlspecialchars($data['info3']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Question Information 4 </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_field_info4) ? htmlspecialchars($qvalue->fvf_main_field_info4, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_info_4" placeholder="Enter Question">
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" id="informationCheckbox4_<?= $qvalue->question_id ?>" name="informationCheckbox4" <?= isset($data['info4']['flag']) && $data['info4']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="informationTextColor4" value="<?= isset($data['info4']['color']) ? htmlspecialchars($data['info4']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Question Information 5 </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_field_info5) ? htmlspecialchars($qvalue->fvf_main_field_info5, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_info_5" placeholder="Enter Question">
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" id="informationCheckbox5_<?= $qvalue->question_id ?>" name="informationCheckbox5" <?= isset($data['info5']['flag']) && $data['info5']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="informationTextColor5" value="<?= isset($data['info5']['color']) ? htmlspecialchars($data['info5']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr/>
                                                <div class="row mt-5">
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Question Specification 1 </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_question_specification_first) ? htmlspecialchars($qvalue->fvf_main_question_specification_first, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_specification1" placeholder="Enter Question">
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" name="specificationCheckbox1" <?= isset($data['speci1']['flag']) && $data['speci1']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="specificationTextColor1" value="<?= isset($data['speci1']['color']) ? htmlspecialchars($data['speci1']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Question Specification 2 </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_question_specification_second) ? htmlspecialchars($qvalue->fvf_main_question_specification_second, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_specification2" placeholder="Enter Question">
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" name="specificationCheckbox2" <?= isset($data['speci2']['flag']) && $data['speci2']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="specificationTextColor2" value="<?= isset($data['speci2']['color']) ? htmlspecialchars($data['speci2']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Question Specification 3 </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_question_specification_third) ? htmlspecialchars($qvalue->fvf_main_question_specification_third, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_specification3" placeholder="Enter Question">
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" name="specificationCheckbox3" <?= isset($data['speci3']['flag']) && $data['speci3']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="specificationTextColor3" value="<?= isset($data['speci3']['color']) ? htmlspecialchars($data['speci3']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Question Specification 4 </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_question_specification_fourth) ? htmlspecialchars($qvalue->fvf_main_question_specification_fourth, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_specification4" placeholder="Enter Question">
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" name="specificationCheckbox4" <?= isset($data['speci4']['flag']) && $data['speci4']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="specificationTextColor4" value="<?= isset($data['speci4']['color']) ? htmlspecialchars($data['speci4']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label"> Question Specification 5 </label>
                                                            <input class="form-control m-input" type="text" value="<?= isset($qvalue->fvf_main_question_specification_fifth) ? htmlspecialchars($qvalue->fvf_main_question_specification_fifth, ENT_QUOTES, 'UTF-8') : ''; ?>" name="question_specification5" placeholder="Enter Question">
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="m-checkbox-inline">
                                                                <label class="m-checkbox m-checkbox--brand">
                                                                    <input type="checkbox" name="specificationCheckbox5" <?= isset($data['speci5']['flag']) && $data['speci5']['flag'] == '1' ? 'checked' : ''; ?>>Show info in I button
                                                                    <span></span>
                                                                </label>
                                                                <input class="ml-3" type="color" id="textColor" name="specificationTextColor5" value="<?= isset($data['speci5']['color']) ? htmlspecialchars($data['speci5']['color'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="la la-times"></i> Close
                </button>
                <?php if($allowQuestionCreation){ ?>
                <button type="button" class="btn btn-primary save-infosettings-btn" data-form-id="settingsForm_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>" data-field-id="<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>">
                    <i class="la la-save"></i> Save Settings
                </button>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for AJAX form submission -->
<script>
$(document).ready(function() {
    // Handle save button click
    $('.save-infosettings-btn').on('click', function() {
        var formId = $(this).data('form-id');
        var fieldId = $(this).data('field-id');
        var $form = $('#' + formId);
        
        // Show loading state
        var $saveBtn = $(this);
        var originalText = $saveBtn.html();
        $saveBtn.html('<i class="la la-spinner la-spin"></i> Saving...').prop('disabled', true);
        
        // Create FormData object for file uploads
        var formData = new FormData($form[0]);
        
        // AJAX submission
        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                // Restore button state
                $saveBtn.html(originalText).prop('disabled', false);
                
                if (response.success) {
                    showSfStatusPopup({
                        tone: 'success',
                        badge: 'Settings',
                        title: 'Success!',
                        text: response.message || 'Settings saved successfully.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // Close modal after success
                    setTimeout(function() {
                        $('#informationModal_' + fieldId).modal('hide');
                    }, 1000);
                    
                } else {
                    // Show error message
                    showSfStatusPopup({
                        tone: 'warning',
                        badge: 'Settings',
                        title: 'Error!',
                        text: response.message || 'Failed to save settings.',
                        confirmText: 'OK',
                        confirmColor: '#ef4444'
                    });
                }
            },
            error: function(xhr, status, error) {
                // Restore button state
                $saveBtn.html(originalText).prop('disabled', false);
                
                // Show error message
                showSfStatusPopup({
                    tone: 'warning',
                    badge: 'Settings',
                    title: 'Error!',
                    text: 'An error occurred while saving settings. Please try again.',
                    confirmText: 'OK',
                    confirmColor: '#ef4444'
                });
                
                console.error('AJAX Error:', error);
            }
        });
    });
    
    // Initialize select2 on modal show (if needed)
    $('#informationModal_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>').on('shown.bs.modal', function() {
        // Initialize any select2 elements
        $('.m-select2').select2({
            width: '100%',
            placeholder: 'Select option',
            dropdownParent: $('#informationModal_<?= htmlspecialchars($field_id, ENT_QUOTES, 'UTF-8'); ?>'), // @kiran@22122025 - added To resolve search on select2 dropdown
            dropdownPosition: 'below' // @kiran@22122025 - added To resolve search on select2 dropdown
        });
    });
});
$(document).on('click', '.show_external_view_flag', function() {
    if ($(this).prop('checked')) {
        $('.externalViewOptions').show();
        $('.externalViewOptions').find('input').prop('disabled', false);
    } else {
        $('.externalViewOptions').hide();
        $('.externalViewOptions').find('input').prop('checked', false);
        $('.externalViewOptions').find('input').prop('disabled', true);
        $('.department_wise_nc').hide();
    }
});
$(document).on('click', '.enableAttachment', function() {
    if ($(this).prop('checked')) {
        $('.emageAttachmentVal').show();
        $('.emageAttachmentVal').find('input').prop('disabled', false);
        $('.emageAttachmentVal input[type=radio]:first').prop("checked", true);
    } else {
        $('.emageAttachmentVal').hide();
        $('.emageAttachmentVal').find('input').prop('checked', false);
        $('.emageAttachmentVal').find('input').prop('disabled', true);
    }
});

$(document).on('click', '#image_attachment', function() {
    if ($(this).prop('checked')) {
        $('.mandatory_image').show();
        $('.mandatory_image').find('input').prop('disabled', false);
    } else {
        $('.mandatory_image').hide();
        $('.mandatory_image').find('input').prop('checked', false);
        $('.mandatory_image').find('input').prop('disabled', true);
    }
});

$(document).on('click', '.is_question_nc', function() {
    if ($(this).prop('checked')) {
        $('.department_wise_nc').show();
        $('.department_wise_nc').find('input').prop('disabled', false);
    } else {
        $('.department_wise_nc').hide();
        $('.department_wise_nc').find('input').prop('checked', false);
        $('.department_wise_nc').find('input').prop('disabled', true);
    }
});

$(document).on('click', '.isNumberVal', function() {
    if ($(this).prop('checked')) {
        $('.alphaNumericVal').show();
        $('.alphaNumericVal').find('input').prop('disabled', false);
        $('.alphaNumericVal input[type=radio]:first').prop("checked", true);
    } else {
        $('.alphaNumericVal').hide();
        $('.alphaNumericVal').find('input').prop('checked', false);
        $('.alphaNumericVal').find('input').prop('disabled', true);
    }
});

//@kiran@05012026
function removePDF(filename,question_id){
    $('#question_pdf_remove').val(filename);
    //hide remove button
    $('#removePDFIcon'+question_id).hide();
}   
function removeExcel(filename,question_id){
    $('#question_excel_remove').val(filename);
    //hide remove button
    $('#removeExcelIcon'+question_id).hide();
}   
function removeVideo(filename,question_id){
    $('#question_video_remove').val(filename);
    //hide remove button
    $('#removeVideoIcon'+question_id).hide();
}
function removeImage(filename,question_id){
    $('#question_image_remove').val(filename);
    //hide remove button
    $('#removeImageIcon'+question_id).hide();
}
//end@kiran@05012026

$(document)
    .off('shown.bs.modal.informationModalFix', '.informationModalDiv')
    .on('shown.bs.modal.informationModalFix', '.informationModalDiv', function() {
        $(this).scrollTop(0);
        $(this).find('.modal-body').scrollTop(0);
    });

</script>