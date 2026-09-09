<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

$this->load->view("layout/header");
?>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">
<style type="text/css">
    .controls_btn a i,
    .controls_btn a img {
        /* scale: 1.3; */
        height: 30px;
        width: 30px;
        color: #74777b !important;
    }

    .controls_btn {
        background-color: white;
        border: 2px solid #f3efef;
        padding: 12px;
        text-align: center !important;
    }

    .controls_btn a h5,
    .controls_btn h5 {
        color: black !important;
        margin-top: 10px !important;
    }

    /* @maulik@27092024 */
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
    }
</style>
<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <!--@maulik@02092024 - ##userpersona-  add backurl so that if i open view controls from listing then backurl is listing page and if i open view controls page form section listing then backurl is section listing page -->
    <?php
    $screen = isset($_GET['screen']) ? $_GET['screen'] : '';
    $referenceId = isset($_GET['reference_form_id']) ? $_GET['reference_form_id'] : false;
    if ($screen == 'section_list') {
        $backURL = site_url() . "admin/formviaform/main/field/sections/" . $fvf_main_form_id;
    } else if ($screen == 'workflow_list' && !$referenceId) {
        $backURL = site_url() . "admin/formviaform/gui/flow";
    } else if ($screen == 'workflow_list' && $referenceId) {
        $backURL = site_url() . "admin/formviaform/gui/flow?reference_form_id=$referenceId";
    } else {
        $backURL = site_url() . "admin/formviaform/gui/flow";
    }
    ?>
    <!-- <a href="<?= site_url(); ?>admin/formviaform/gui/flow" class="mt-2 btn btn-primary mb-2 ml-0">BACK</a> -->
    <a href="<?= $backURL ?>" class="mt-2 btn btn-primary mb-2 ml-0">BACK</a>
    <!-- end@maulik -->

    <!-- Unique number model -->
    <div class="modal fade" id="unique_number_model<?= $fvf_main_form_id; ?>" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Unique Number</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body pb-0">
                    <form method="post"
                        action="<?= site_url('admin/form_via_form/FormViaFormGuiController/addUniqueNumber'); ?>">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <?= formviaform_view_controls_query_hidden_fields($screen, $referenceId); ?>
                        <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group m-form__group ">
                                    <label>Checksheet Unique Number</label>
                                    <div class="form-group">
                                        <input type="textbox" class="form-control" name="form_unique_number"
                                            value="<?= $form_unique_number; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--  end  -->


    <!-- Config Modal -->
    <div class="modal fade" id="config_model<?= $fvf_main_form_id; ?>" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create Open Url</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post"
                        action="<?= site_url('admin/form_via_form/FormViaFormGuiController/updateFormStyle'); ?>">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <?= formviaform_view_controls_query_hidden_fields($screen, $referenceId); ?>
                        <input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id"
                            value="<?= $fvf_main_form_id; ?>">

                        <input type="hidden" name="userid"
                            value="<?php echo $this->session->userdata("is_user_logged_in")['USER_ID']; ?>" id="userid">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group m-form__group ">
                                    <label class="form-label " style="margin-right:15px;">Open Url : </label>
                                    <div class="custom-control custom-checkbox pl-0">
                                        <input type="checkbox" name="is_open_url" class="custom-control-input "
                                            onclick='handleClick(this,<?= $fvf_main_form_id; ?>);' id="open_url"
                                            <?= ($open_url_status == '1' ? 'checked' : ''); ?>
                                            style="opacity: 1;z-index: 100;margin-top: 10px;">
                                    </div>

                                </div>
                                <?php if ($is_secondary == 0) { ?>
                                <span id="qrcode_<?= $fvf_main_form_id; ?>"> <?php
                                  if ($open_url_status == '1') { ?> (For
                                        scanning click on the generated QR code)
                                    <?php } ?></span>
                                <?php } ?>
                            </div>
                            <?php if ($is_secondary == 0) { ?>
                            <div class="col-md-6">
                                <?php $src = site_url() . QR_CODE_PATH . 'openurlform/' . $fvf_main_form_id . '/' . $openurl_qr_code; ?>
                                <div class="form-group m-form__group ">
                                    <div class="custom-control custom-checkbox pl-0">

                                        <a id="hrefdata_<?= $fvf_main_form_id; ?>" target="_blank" <?php
                                          if ($open_url_status == '1') { ?> style="display: block;" <?php } else { ?>
                                                style="display: none;" <?php } ?>>
                                            <span style="margin-left: 67px;"><img style="height: 68px;width: 68px;" <?php
                                            if ($open_url_status == '1') { ?> src="<?php echo $src; ?>"
                                                        onclick="window.open(this.src, '_blank');"
                                                        style="cursor: pointer !important;" <?php } else { ?> <?php } ?>
                                                    id="datasrc_<?= $fvf_main_form_id; ?>"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <?php if ($is_secondary == 0) { ?>
                        <!-- @maulik@01082024 - add redirection url-->
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <div>
                                    <label class="form-label " style="margin-right:15px;">Callback Url : </label>
                                    <div class="custom-control custom-checkbox pl-0">
                                        <input type="checkbox" name="is_redirection_url" class="custom-control-input "
                                            onclick='handleRedirectionClick(this,<?= $fvf_main_form_id; ?>);'
                                            id="is_redirection_url" <?= ($is_redirection_url == '1' ? 'checked' : ''); ?>
                                            style="opacity: 1;z-index: 100;margin-top: 10px;"
                                            data-rel="<?= $is_redirection_url ?>">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-12 demo-class"
                                style="<?= ($is_redirection_url == '1' ? 'display:block;' : 'display:none;'); ?>">
                                <div class="form-group m-form__group ">
                                    <!-- <label class="form-label " style="margin-right:15px;">Callback Url : </label> -->
                                    <div class="pl-0">
                                        <!-- <input type="text" name="nc_form_redirect_url" class="form-control" id="nc_form_redirect_url" style="opacity: 1;z-index: 100;margin-top: 10px;" value="<?= $nc_form_redirect_url; ?>"> -->
                                        <textarea name="nc_form_redirect_url" class="form-control"
                                            id="nc_form_redirect_url" style="opacity: 1;z-index: 100;margin-top: 0px;"
                                            rows="3"
                                            placeholder="Enter callback/redirection url "><?= $nc_form_redirect_url; ?></textarea>
                                    </div>
                                    <div>
                                        <a class="btn btn-primary btn-md mt-2 submit-btn"
                                            onclick="submitRedirectionURL(<?= $fvf_main_form_id; ?>)"
                                            style="color:#f3efef;">Submit</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end@maulik -->

                        <div class="row">
                            <div class="col-12 modal-footer">
                                <input type="hidden" id="datasrcnew_<?= $fvf_main_form_id; ?>"
                                    value="<?php echo $nc_form_open_url; ?>">
                                <p id="datacopy_<?= $fvf_main_form_id; ?>"
                                    onclick="copyText('<?= $fvf_main_form_id; ?>')"
                                    style="cursor:pointer;color:#5867dd;">
                                    <?php
                                    if ($open_url_status == '1') { ?>
                                        Click here to copy open url
                                    <?php } ?>
                                </p>
                                <!-- <a target="_blank" id="datasrcnew_<?= $section->fvf_section_id; ?>" style="cursor:pointer;">
                                                           Click to render open url
                                                         </a> -->
                            </div>
                        </div>
                        <?php } ?>
                    </form>
                </div>
                <!-- <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Save changes</button>
                                        </div> -->
            </div>
        </div>
    </div>

    <div class="modal fade" id="consumption_model" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        Email Notification Setting
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="consumption_div">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="secondary_form_model" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="exampleModalLabel">
                        Secondary Forms
                    </h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="secondary_form_model_div">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="feature_mqtt_setting_model" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        MQTT Setting
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="feature_mqtt_setting_div">

                    </div>
                </div>
                <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
            </div>
        </div>
    </div>

    <!-- Setting-model@kiran@25122023 -->
    <div class="modal fade" id="checksheet_setting_model" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        Settings
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post"
                        action="<?= site_url('admin/form_via_form/FormViaFormGuiController/checksheetSettingStore'); ?>">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <?= formviaform_view_controls_query_hidden_fields($screen, $referenceId); ?>
                        <input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id"
                            value="<?= $fvf_main_form_id; ?>">
                        <input type="hidden" name="userid"
                            value="<?php echo $this->session->userdata("is_user_logged_in")['USER_ID']; ?>" id="userid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group m-form__group">
                                    <label class="form-label" style="margin-right:15px;">Checksheet Style :</label>
                                    <div class="form-check form-check-inline" style="margin-left:15px;">
                                        <input class="form-check-input" type="radio" name="fvf_main_form_style"
                                            id="style_1" value="1" <?= (!empty($fvf_main_form_style) && $fvf_main_form_style == '1' ? 'checked' : ''); ?>>
                                        <label class="form-check-label" style="padding-left: 0;"
                                            for="style_1">Style-1</label>
                                    </div>
                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="fvf_main_form_style"
                                            id="style_2" value="2" <?= (isset($fvf_main_form_style) && $fvf_main_form_style == '2' ? 'checked' : ''); ?>>
                                        <label class="form-check-label" style="padding-left: 0;"
                                            for="style_2">Style-2</label>
                                    </div>
                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="fvf_main_form_style"
                                            id="style_3" value="3" <?= (isset($fvf_main_form_style) && $fvf_main_form_style == '3' ? 'checked' : ''); ?>>
                                        <label class="form-check-label" style="padding-left: 0;"
                                            for="style_3">Style-3</label>
                                    </div>
                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                    <?php
                                    if ($is_secondary == 0) {
                                        //@mitesh@06012026#SecondaryFormCheckSheetStyle
                                        ?>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="fvf_main_form_style"
                                                id="style_4" value="4" <?= (isset($fvf_main_form_style) && $fvf_main_form_style == '4' ? 'checked' : ''); ?>>
                                            <label class="form-check-label" style="padding-left: 0;" for="style_4">Style-4
                                                (Desktop View)</label>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- end -->

    <!-- @pravesh@24052024 - Workflow Update status -->
    <!-- <div class="modal fade" id="workflowApproval<?= $fvf_main_form_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Workflow Approval of a Form</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body pb-0"> 
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group m-form__group ">
                                    <span>How you want to proceed with this workflow?</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 modal-footer">
                                <button type="Submit" class="btn m-btn--pill m-btn--air btn-danger" data-dismiss="modal" onClick="workflowStatus('reject',<?= $fvf_main_form_id; ?>)">Reject</button>
                                <button type="Submit" class="btn m-btn--pill m-btn--air  btn-success" onClick="
                                workflowStatus('approve',<?= $fvf_main_form_id; ?>)" data-dismiss="modal">Approve</button>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div> -->
    <!--  end  -->
    <!-- @maulik@17062024 - Workflow Update status add 3 more status-->
    <!-- @maulik@21112024 - Workflow approval status add 3 new status-->
    <div class="modal fade" id="workflowApproval<?= $fvf_main_form_id; ?>" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Change workflow status</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group m-form__group ">
                                <span>How do you want to proceed with this workflow?</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group m-form__group" style="margin-left: 15px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="pending"
                                        value="0" <?= $workflow_approve_status == 0 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="pending">
                                        Pending
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="approve"
                                        value="1" <?= $workflow_approve_status == 1 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="approve">
                                        <!-- Approve -->
                                        Accepted <!-- @gunjan@2502025 - Changed status Approve to Accepted -->
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="reject"
                                        value="2" <?= $workflow_approve_status == 2 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="reject">
                                        Reject
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="draft"
                                        value="3" <?= $workflow_approve_status == 3 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="draft">
                                        Draft
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status"
                                        id="send_for_approval" value="4" <?= $workflow_approve_status == 4 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="send_for_approval">
                                        <!-- Sent for Approval -->
                                        Sent for Acceptance
                                        <!-- @gunjan@2502025 - Changed status Sent for Approval to Sent for Acceptance -->
                                    </label>
                                </div>
                                <!-- @maulik@20062024 - Workflow Update status add 3 more status -->
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status"
                                        id="pending_at_approver_1" value="5" <?= $workflow_approve_status == 5 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="pending_at_approver_1">
                                        Pending at Approver 1
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status"
                                        id="Cloned_from_library" value="12" <?= $workflow_approve_status == 12 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="Cloned_from_library">
                                        Cloned From Library
                                    </label>
                                </div>

                                <!-- end -->
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group m-form__group" style="margin-left: 15px;">
                                <!-- @maulik@20062024 - Workflow Update status add 3 more status -->
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status"
                                        id="pending_at_approver_2" value="6" <?= $workflow_approve_status == 6 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="pending_at_approver_2">
                                        Pending at Approver 2
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="master_file"
                                        value="7" <?= $workflow_approve_status == 7 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="master_file">
                                        Master File
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="hidden_opt"
                                        value="8" <?= $workflow_approve_status == 8 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="hidden_opt">
                                        Hidden
                                    </label>
                                </div>
                                <!-- @maulik@21112024 - add 3 new workflow approval status -->
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="npd_master"
                                        value="9" <?= $workflow_approve_status == 9 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="npd_master">
                                        NPD Master
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="npd_draft"
                                        value="10" <?= $workflow_approve_status == 10 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="npd_draft">
                                        NPD Draft
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="npd_qav"
                                        value="11" <?= $workflow_approve_status == 11 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="npd_qav">
                                        NPD QAV
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="workflow_status" id="hold"
                                        value="14" <?= $workflow_approve_status == 14 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="hold">
                                        Hold
                                    </label>
                                </div>

                                <!-- end -->
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 modal-footer">
                            <button type="button" class="btn m-btn--pill m-btn--air btn-primary"
                                style="border-radius:0px;"
                                onClick="submitWorkflowStatus(<?= $fvf_main_form_id; ?>)">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div style="padding-top: 10px;">
        <h3>Controls : <?= $fvf_main_form_name ?></h3>
    </div>

    <div class="container-fluid gui_controls">
        <div class="row">
            <?php
            if ($is_secondary == 0) {
                //@mitesh@06012026#SecondaryFormCheckSheetStyle
                ?>
                <?php if (!$reference_form_id)://@kiran@19062024 ?>
                    <div class="col-2 controls_btn">
                        <form action="<?= site_url('admin/formviaform/main/delete'); ?>" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete?')" style="display:inline;">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                            <input type="hidden" name="fvf_main_form_id"
                                value="<?= $this->Sitefunction->encrypt($fvf_main_form_id) ?>">
                            <button type="submit" class="btn" title="Delete"
                                style="border: none; background: none; cursor: pointer;">
                                <img src="<?= site_url(); ?>assets/image_used/delete.svg" alt="Delete Icon" />
                                <h5>Delete</h5>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>

                <!-- @kiran@23042025 <div class="col-2 controls_btn">
                <a href="<?= site_url(); ?>admin/formviaform/qrcode/list/<?= $fvf_main_form_id; ?>?form_type=main" class="btn" title="Resource Material Mapping"><img src="<?= site_url(); ?>assets/image_used/material_mapping.svg" alt="no img" />
                    <h5>Material Mapping</h5>
                </a>
            </div> -->
                <!-- <?php if ($fvf_main_qrcode): ?> -->
                    <?php if (file_exists('uploads/form_via_form/qrcodes/' . $fvf_main_qrcode)): ?>
                        <div class="col-2 controls_btn">
                            <a href="<?= site_url(); ?>uploads/form_via_form/qrcodes/<?= $fvf_main_qrcode; ?>" class="btn"
                                target="_blank" title="QR code">
                                <img src="<?= site_url(); ?>uploads/form_via_form/qrcodes/<?= $fvf_main_qrcode; ?>" width="20" />
                                <h5>QR</h5>
                            </a>
                        </div>
                    <?php endif; ?>
                    <!-- <?php endif; ?> -->
                <!-- <?php if ($user_role == 2 || $user_role == 5): ?>
                <div class="col-2 controls_btn">
                    <a href="<?= site_url(); ?>admin/formviaform/form/clone/<?= $fvf_main_form_id; ?>" class="btn" onclick="return confirm('Are you sure you want to clone this process?')" title="Clone Checksheet"><img src="<?= site_url(); ?>assets/image_used/clone_checksheet.svg" width="20" alt="no img" />
                        <h5>Clone Checksheet</h5>
                    </a>
                </div>
            <?php endif; ?> -->
                <div class="col-2 controls_btn">
                    <a href="javascript:void(0);" data-toggle="modal"
                        data-target="#unique_number_model<?= $fvf_main_form_id; ?>" class="btn"
                        title="Unique Identification Number"><img src="<?= site_url(); ?>assets/image_used/uino.svg"
                            alt="no img" />
                        <h5>UI No</h5>
                    </a>
                </div>
                <?php
            }
            ?>
            <div class="col-2 controls_btn">
                <a class="btn checksheet_setting" rel="<?= $fvf_main_form_id; ?>" title="Setting">
                    <img src="<?= site_url(); ?>assets/image_used/setting_icon.png" alt="no img" />
                    <h5>Settings</h5>
                </a>
            </div>
            <?php
            if ($is_secondary == 0) {
                //@mitesh@06012026#SecondaryFormCheckSheetStyle
                ?>
                <div class="col-2 controls_btn">
                    <a href="javascript:void(0);" data-toggle="modal" data-target="#config_model<?= $fvf_main_form_id; ?>"
                        class="btn" title="Create Open Url"><img src="<?= site_url(); ?>assets/image_used/open_url.svg"
                            alt="no img" />
                        <h5>Open URL</h5>
                    </a>
                </div>

                <!-- @kiran@23042025  <div class="col-2 controls_btn">
                <a class="btn notification_setting" rel="<?= $fvf_main_form_id; ?>" title="Email Notification Setting"><img src="<?= site_url(); ?>assets/image_used/setting_icon.png" alt="no img" />
                    <h5>Email Notification</h5>
                </a>
            </div>
            <div class="col-2 controls_btn">
                <a class="btn feature_mqtt_setting" rel="<?= $fvf_main_form_id; ?>" title="Mqtt Setting"><img src="<?= site_url(); ?>assets/image_used/mqtt_setting.svg" alt="no img" />
                    <h5>MQTT Setting</h5>
                </a>
            </div> -->
                <div class="col-2 controls_btn">
                    <input data-switch="true" class="form_only_access_qrcode make-switch" rel="<?= $fvf_main_form_id; ?>"
                        type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($is_fvfmain_only_access_qrcode) && $is_fvfmain_only_access_qrcode == 1) { ?> checked="checked"
                        <?php } ?> data-on-color="brand">
                    <h5>Access Via Qr Code</h5>
                </div>
                <div class="col-2 controls_btn">
                    <input data-switch="true" class="is_schedule_audit_form make-switch" rel="<?= $fvf_main_form_id; ?>"
                        type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($is_schedule_audit_form) && $is_schedule_audit_form == 1) { ?> checked="checked" <?php } ?>
                        data-on-color="brand">
                    <h5>Allow Only Calendar</h5>
                </div>
                <!-- @maulik@27012025 ## is_allow_share_report -->
                <div class="col-2 controls_btn">
                    <input data-switch="true" class="is_allow_share_report make-switch" rel="<?= $fvf_main_form_id; ?>"
                        type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($is_allow_share_report) && $is_allow_share_report == 1) { ?> checked="checked" <?php } ?>
                        data-on-color="brand">
                    <h5>Share Report</h5>
                </div>
                <!-- end@maulik -->
                <div class="col-2 controls_btn">
                    <input data-switch="true" class="cronjob_status make-switch" rel="<?= $fvf_main_form_id; ?>"
                        type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($cronjob_status) && $cronjob_status == 1) { ?> checked="checked" <?php } ?> data-on-color="brand">
                    <!-- <i class="fa fa-cog mt-2" data-toggle="modal" data-target="#cronsettingModel<?= $fvf_main_form_id; ?>" style="font-size: 15px;cursor: pointer;"></i> -->
                    <img src="<?= site_url(); ?>assets/image_used/mqtt_setting.svg" data-toggle="modal"
                        data-target="#cronsettingModel<?= $fvf_main_form_id; ?>"
                        style="font-size: 15px;cursor: pointer; margin-left:5px;"></img>
                    <div class="modal fade" id="cronsettingModel<?= $fvf_main_form_id; ?>" tabindex="-1" role="dialog"
                        aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">
                                        Cronjob Days
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">
                                            &times;
                                        </span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="<?= site_url(); ?>admin/formviaform/cronsetting/store" method="post">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                        <?= formviaform_view_controls_query_hidden_fields($screen, $referenceId); ?>
                                        <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group m-form__group">
                                                    <label class="form-label" style="float: left;">Cronjob Days</label>
                                                    <input class="form-control m-input" type="text"
                                                        name="cronjob_ncremainder_time"
                                                        value="<?= $cronjob_ncremainder_time ? $cronjob_ncremainder_time : ""; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <button type="Submit" class="btn btn-success" style="float: left;">
                                                    Submit
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h5>Cronjob Status</h5>
                </div>
                <!-- @shraddha@03062024 -->
                <div class="col-2 controls_btn">
                    <input data-switch="true" class="fvf_main_form_status make-switch" rel="<?= $fvf_main_form_id; ?>"
                        type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($fvf_main_form_status) && $fvf_main_form_status == 0) { ?> checked="checked" <?php } ?> data-on-color="brand">
                    <h5>Check Sheet Display Status</h5>
                </div>
                <!-- End Shraddha code -->
                <div class="col-2 controls_btn">
                    <a href="<?= site_url(); ?>admin/formviaform/areaqrcode/list/<?= $fvf_main_form_id; ?>?qr_type=area"><button
                            class="btn btn-primary btn-md" style="margin: 5px;">Area Qrcodes</button></a>
                </div>

                <div class="col-2 controls_btn">
                    <a
                        href="<?= site_url(); ?>admin/formviaform/areaqrcode/list/<?= $fvf_main_form_id; ?>?qr_type=resource"><button
                            class="btn btn-primary btn-md" style="margin: 5px;">Resource Qrcodes</button></a>
                </div>
                <?php if ($user_role == 2 or $user_role == 5 || true): ?>
                    <div class="col-2 controls_btn">
                        <a href="<?= site_url(); ?>admin/formviaform/digitalaudit/add/<?= $fvf_main_form_id; ?>"><button
                                class="btn btn-primary btn-md" style="margin: 5px;" fdprocessedid="7nku38">Digital
                                Audit</button></a>
                    </div>
                <?php endif; ?>
                <!-- //@kiran@26112024 <div class="col-2 controls_btn">
                <a href="<?= site_url(); ?>admin/formviaform/sub/form/orderchange?fvf_main_form_id=<?= $fvf_main_form_id; ?>"><button class="btn btn-primary btn-md" style="margin: 5px;">Change Sequence</button></a>
            </div> -->
                <div class="col-2 controls_btn">
                    <a href="<?= site_url(); ?>admin/formviaform/sub/form/manage-dfd/<?= $fvf_main_form_id; ?>"><button
                            class="btn btn-primary btn-md" style="margin: 5px;" title="Manage Process Flow Diagram">Manage
                            PFD</button></a>
                </div>
                <!-- @pravesh @24052024 - Workflow approval functionality to be added -->
                <div class="col-2 controls_btn">
                    <a href="javascript:void(0);" data-toggle="modal"
                        data-target="#workflowApproval<?= $fvf_main_form_id; ?>" class="btn btn-primary btn-md"
                        title="Workflow Status"> Workflow Status</a>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
    integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
    integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $(".form_only_access_qrcode").bootstrapSwitch();
        $(".is_schedule_audit_form").bootstrapSwitch();
        $(".cronjob_status").bootstrapSwitch();
        $(".fvf_main_form_status").bootstrapSwitch(); //@shraddha@06032024- check sheet status display
        $(".subform_enabledisable").bootstrapSwitch();
        $(".is_allow_share_report").bootstrapSwitch(); // @maulik@27012025 ## is_allow_share_report
    });
    //@pravesh@24052024 - Workflow Update status
    // function workflowStatus(status,fvf_main_form_id){ 
    //     $.ajax({
    //         type: 'get',
    //         url: site_url + 'admin/form_via_form/workflowStatus',
    //         data: {
    //             status: status,
    //             fvf_main_form_id: fvf_main_form_id 
    //         },
    //         success: function(response) {
    //             console.log(response);
    //         }
    //     });
    // }
    function handleClick(data, fvf_main_form_id) {
        var status = data.checked;

        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        //var fvf_main_form_id = $("#fvf_main_form_id").val();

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
                userId: userId
            },
            success: function (data) {

                detail = JSON.parse(data);
                console.log(detail);
                if (detail.status) {

                    var newopenurl = detail.in_url
                    qrcode_url = site_url + 'uploads/qr_codes/openurlform/' + fvf_main_form_id + '/' + detail.qr_code_url;
                    $('#datasrc_' + fvf_main_form_id).attr('src', qrcode_url);
                    $('#datasrcnew_' + fvf_main_form_id).attr('value', newopenurl);
                    $('#hrefdata_' + fvf_main_form_id).attr('href', qrcode_url);
                    $('#hrefdata_' + fvf_main_form_id).css("display", "block");


                    $('#qrcode_' + fvf_main_form_id).text('(For scanning click on the generated QR code)');
                    $('#qrcode_' + fvf_main_form_id).css('display', 'block');

                    $('#datacopy_' + fvf_main_form_id).text('Click here to copy open url');
                    $('#datacopy_' + fvf_main_form_id).css("display", "block");

                } else {
                    qrcode_url = '';
                    $('#datasrc_' + fvf_main_form_id).attr('src', '');
                    $('#hrefdata_' + fvf_main_form_id).attr('href', '');
                    $('#datasrcnew_' + fvf_main_form_id).attr('value', '');
                    $('#hrefdata_' + fvf_main_form_id).css("display", "none");
                    $('#datacopy_' + fvf_main_form_id).css("display", "none");
                    $('#qrcode_' + fvf_main_form_id).text('');
                    $('#qrcode_' + fvf_main_form_id).css('display', 'none');
                }
            }
        });
    }

    // @maulik@02-08-2024 - redirection url
    function handleRedirectionClick(checkbox, fvf_main_form_id) {
        var redirectStatus = checkbox.checked ? 'true' : 'false';
        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        var userId = $("#userid").val();
        var redirectionURL = $("#nc_form_redirect_url").val(); // Get the redirection URL value

        $.ajax({
            type: 'POST',
            url: '<?= site_url(); ?>admin/form_via_form/FormViaFormGuiController/updateRedirectionStatus',
            data: {
                status: redirectStatus,
                fvf_main_form_id: fvf_main_form_id,
                csrf_token: csrf_token,
                userId: userId,
                redirectionURL: redirectionURL // Include the redirection URL
            },
            success: function (response) {
                response = JSON.parse(response);
                if (response.status == 'success') {
                    // Show/Hide the div based on checkbox status
                    if (redirectStatus === 'true') {
                        $('.demo-class').show();
                    } else {
                        $('.demo-class').hide();
                    }
                } else {
                    alert(response.message);
                }
            }
        });
    }

    function submitRedirectionURL(fvf_main_form_id) {
        var redirectionURL = $("#nc_form_redirect_url").val();
        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        var redirectStatus = $('#is_redirection_url').is(':checked') ? 'true' : 'false'; // Get the checkbox status
        //var fvf_main_form_id = $("#fvf_main_form_id").val();

        var detail;
        var userId = $("#userid").val();
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/updateRedirectionStatus',
            data: {
                redirectionURL: redirectionURL,
                fvf_main_form_id: fvf_main_form_id,
                'csrf_token': csrf_token,
                status: redirectStatus, // Include the checkbox status
                userId: userId
            },
            success: function (data) {
                location.reload();
            }
        });
    }
    // end@maulik

    // Email notification 
    $(".gui_controls").on("click", ".notification_setting", function () {
        var fvf_main_form_id = $(this).attr("rel");
        if (fvf_main_form_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormGuiController/getModuleWiseUsers',
                data: {
                    fvf_main_form_id: fvf_main_form_id,
                    screen: <?= json_encode($screen); ?>,
                    reference_form_id: <?= json_encode(!empty($referenceId) ? $referenceId : ''); ?>
                },
                success: function (response) {
                    $(".consumption_div").html(response);
                    $('#consumption_model').modal('toggle');
                }
            });
        }
    });

    //checksheet_setting
    $(".gui_controls").on("click", ".checksheet_setting", function () {
        var fvf_main_form_id = $(this).attr("rel");
        if (fvf_main_form_id) {
            $('#checksheet_setting_model').modal('toggle');
        }
    });

    // Mqtt setting
    $(".gui_controls").on("click", ".feature_mqtt_setting", function () {
        var fvf_main_form_id = $(this).attr("rel");
        if (fvf_main_form_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormGuiController/getMqttSetting',
                data: {
                    fvf_main_form_id: fvf_main_form_id,
                    screen: <?= json_encode($screen); ?>,
                    reference_form_id: <?= json_encode(!empty($referenceId) ? $referenceId : ''); ?>
                },
                success: function (response) {
                    $(".feature_mqtt_setting_div").html(response);
                    $('#feature_mqtt_setting_model').modal('toggle');
                }
            });
        }
    });

    // form_only_access_qrcode handle event
    $('.gui_controls').on('switchChange.bootstrapSwitch', '.form_only_access_qrcode', function (e, state) {
        var status = e.target.checked;
        var fvf_main_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/mainFormAccessQrcode',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function (data) {
                location.reload();
            }
        });
    });

    // is_schedule_audit_form handle event
    $('.gui_controls').on('switchChange.bootstrapSwitch', '.is_schedule_audit_form', function (e, state) {
        var status = e.target.checked;
        var fvf_main_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/mainFormAccessCalendar',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function (data) {
                location.reload();
            }
        });
    });

    // cronjob_status handle event
    $('.gui_controls').on('switchChange.bootstrapSwitch', '.cronjob_status', function (e, state) {
        var status = e.target.checked;
        var fvf_main_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/cronjobStatusAction',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function (data) {
                location.reload();
            }
        });
    });

    // @shraddha@03062024 - check sheet status display(update status)
    $('.gui_controls').on('switchChange.bootstrapSwitch', '.fvf_main_form_status', function (e, state) {
        var status = e.target.checked;
        var fvf_main_form_id = $(this).attr("rel");
        status = status == true ? 'Disable' : 'Enable';
        var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/checkSheetDisplayStatus',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function (data) {
                location.reload();
            }
        });
    });// End Shraddha code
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
<!-- @Maulik@17062024 workflow approval submmit button click function -->
<script>
    function submitWorkflowStatus(formId) {
        var selectedStatus = $('input[name="workflow_status"]:checked').val();
        if (selectedStatus) {
            workflowStatus(selectedStatus, formId);
        } else {
            alert('Please select a status.');
        }
    }
    function workflowStatus(status, fvf_main_form_id) {
        $.ajax({
            type: 'get',
            url: site_url + 'admin/form_via_form/workflowStatus',
            data: {
                status: status,
                fvf_main_form_id: fvf_main_form_id
            },
            success: function (response) {
                console.log(response);
                location.reload();
            }
        });
    }
</script>

<!-- @maulik@27012025 ## is_allow_share_report -->
<script type="text/javascript">
    // is_schedule_audit_form handle event
    $('.gui_controls').on('switchChange.bootstrapSwitch', '.is_allow_share_report', function (e, state) {
        var $this = $(this);
        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to change report sharing status?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancel',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                var status = e.target.checked;
                var fvf_main_form_id = $(this).attr("rel");
                status = status == true ? 'Enable' : 'Disable';
                var csrf_token = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '<?= $this->security->get_csrf_hash(); ?>';
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/form_via_form/FormViaFormGuiController/isAllowShareReport',
                    data: {
                        status: status,
                        id: fvf_main_form_id,
                        'csrf_token': csrf_token
                    },
                    success: function (data) {
                        // location.reload();
                        Swal.fire('Updated!', 'Report Sharing Is ' + status, 'success');
                    },
                    error: function () {
                        Swal.fire('Error!', 'An unexpected error occurred.', 'error');
                        $this.bootstrapSwitch('state', !state, true);
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                $this.bootstrapSwitch('state', !state, true);
            }
        });
    });
</script>