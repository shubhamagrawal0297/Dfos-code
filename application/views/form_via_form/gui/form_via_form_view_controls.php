<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

$this->load->view("layout/header");
?>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<style type="text/css">
    /* @maulik@27092024 */
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
    }

    .ml-23 {
        margin-left: 23px;
    }
</style>
<?php
    /* @maulik@02092024 - ##userpersona-  add backurl so that if i open view controls from listing then backurl is listing page and if i open view controls page form section listing then backurl is section listing page */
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
<div class="m-content sf-flow-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12 sf-list-page-header-card sf-vc-page-header-card">
        <div class="m-portlet__head sf-list-page-head">
            <div class="m-portlet__head-caption sf-list-page-head__inner">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text sf-page-head sf-vc-page-head">
                        <span class="sf-page-head__icon">
                            <img src="<?= site_url(); ?>assets/image_used/checksheet-control.svg" alt="">
                        </span>
                        <span class="sf-vc-page-head__text-wrap">
                            <span class="sf-vc-page-head__label">Manage Control</span>
                            <span class="sf-vc-page-head__form-name" title="<?= htmlspecialchars($fvf_main_form_name, ENT_QUOTES, 'UTF-8'); ?>">(<?= htmlspecialchars($fvf_main_form_name, ENT_QUOTES, 'UTF-8'); ?>)</span>
                        </span>
                    </h3>
                </div>
                <a href="<?= htmlspecialchars((string) $backURL, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-white sf-page-back-btn">
                    <i class="la la-angle-left sf-page-back-btn__icon" aria-hidden="true"></i>
                    <span>Back</span>
                </a>
            </div>
        </div>
    </div>
    <?php $this->load->view("layout/flash_messages"); ?>
    <!-- end@maulik -->



    <!-- Unique number model -->
    <div class="modal fade sf-formname-modal" id="unique_number_model<?= $fvf_main_form_id; ?>" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content sf-formname-modal__content">
                <div class="modal-header sf-formname-modal__header">
                    <div class="sf-formname-modal__header-inner">
                        <div class="sf-formname-modal__icon">
                            <img src="<?= site_url(); ?>assets/image_used/notification-status.svg" width="20" alt="">
                        </div>
                        <div>
                            <h3 class="modal-title sf-formname-modal__title" id="exampleModalLabel">Unique Number</h3>
                            <p class="sf-formname-modal__subtitle">Checksheet unique identification number</p>
                        </div>
                    </div>
                    <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body sf-formname-modal__body pb-0">
                    <form method="post"
                        action="<?= site_url('admin/form_via_form/FormViaFormGuiController/addUniqueNumber'); ?>">
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <?php if ($screen !== null && $screen !== false && $screen !== '') { ?>
<input type="hidden" name="screen" value="<?= htmlspecialchars((string) $screen, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
<?php if ($referenceId !== null && $referenceId !== false && $referenceId !== '') { ?>
<input type="hidden" name="reference_form_id" value="<?= htmlspecialchars((string) $referenceId, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
                        <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                        <div class="sf-formname-modal__field">
                            <label for="form_unique_number_<?= $fvf_main_form_id; ?>">Checksheet Unique Number</label>
                            <input type="textbox" class="form-control m-input" id="form_unique_number_<?= $fvf_main_form_id; ?>" name="form_unique_number"
                                value="<?= $form_unique_number; ?>">
                        </div>
                        <div class="sf-formname-modal__footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="Submit" class="btn btn-success">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--  end  -->


    <!-- Config Modal -->
    <div class="modal fade sf-formname-modal sf-open-url-modal" id="config_model<?= $fvf_main_form_id; ?>" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content sf-formname-modal__content">
                <div class="modal-header sf-formname-modal__header">
                    <div class="sf-formname-modal__header-inner">
                        <div class="sf-formname-modal__icon">
                            <img src="<?= site_url(); ?>assets/image_used/link.svg" width="20" alt="">
                        </div>
                        <div>
                            <h3 class="modal-title sf-formname-modal__title" id="exampleModalLabel">Create Open Url</h3>
                            <p class="sf-formname-modal__subtitle">Configure open URL and callback settings</p>
                        </div>
                    </div>
                    <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body sf-formname-modal__body">
                    <form method="post"
                        action="<?= site_url('admin/form_via_form/FormViaFormGuiController/updateFormStyle'); ?>">
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <?php if ($screen !== null && $screen !== false && $screen !== '') { ?>
<input type="hidden" name="screen" value="<?= htmlspecialchars((string) $screen, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
<?php if ($referenceId !== null && $referenceId !== false && $referenceId !== '') { ?>
<input type="hidden" name="reference_form_id" value="<?= htmlspecialchars((string) $referenceId, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
                        <input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id"
                            value="<?= $fvf_main_form_id; ?>">

                        <input type="hidden" name="userid"
                            value="<?php echo $this->session->userdata("is_user_logged_in")['USER_ID']; ?>" id="userid">
                        <div class="m-portlet__body">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group m-form__group">
                                        <label class="form-label" style="margin-right:15px;"></label>
                                        <div class="m-checkbox-inline mt-1">
                                            <label class="m-checkbox m-checkbox--brand">
                                                <input type="checkbox" name="is_open_url" id="open_url"
                                                    onclick='handleClick(this,<?= $fvf_main_form_id; ?>);'
                                                    <?= ($open_url_status == '1' ? 'checked' : ''); ?>>
                                                Open Url
                                                <span></span>
                                            </label>
                                        </div>
                                    </div>

                                </div>

                                <?php if ($is_secondary == 0) { ?>
                                <div class="col-md-5">
                                    <div class="form-group m-form__group">
                                        <label class="form-label" style="margin-right:15px;"></label>
                                        <div class="m-checkbox-inline mt-1">
                                            <label class="m-checkbox m-checkbox--brand">
                                                <input type="checkbox" name="is_redirection_url" id="is_redirection_url"
                                                    data-rel="<?= $is_redirection_url ?>"
                                                    onclick='handleRedirectionClick(this,<?= $fvf_main_form_id; ?>);'
                                                    <?= ($is_redirection_url == '1' ? 'checked' : ''); ?>>
                                                Callback Url
                                                <span></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <span id="qrcode_<?= $fvf_main_form_id; ?>">
                                        <?php if ($open_url_status == '1') { ?>
                                            (For scanning click on the generated QR code)
                                        <?php } ?>
                                    </span>
                                </div>

                                <div class="col-md-4">
                                    <?php $src = site_url() . QR_CODE_PATH . 'openurlform/' . $fvf_main_form_id . '/' . $openurl_qr_code; ?>
                                    <div class="form-group m-form__group ">
                                        <div class="custom-control custom-checkbox pl-0">

                                            <a id="hrefdata_<?= $fvf_main_form_id; ?>" target="_blank" rel="noopener noreferrer" <?php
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


                            </div>
                            <div class="row">
                                <div class="col-md-12 demo-class"
                                    style="<?= ($is_redirection_url == '1' ? 'display:block;' : 'display:none;'); ?>">
                                    <div class="form-group m-form__group ">
                                        <!-- <label class="form-label " style="margin-right:15px;">Callback Url : </label> -->
                                        <div class="pl-0">
                                            <!-- <input type="text" name="nc_form_redirect_url" class="form-control" id="nc_form_redirect_url" style="opacity: 1;z-index: 100;margin-top: 10px;" value="<?= $nc_form_redirect_url; ?>"> -->
                                            <textarea name="nc_form_redirect_url" class="form-control"
                                                id="nc_form_redirect_url"
                                                style="opacity: 1;z-index: 100;margin-top: 0px;" rows="3"
                                                placeholder="Enter callback/redirection url "><?= $nc_form_redirect_url; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end@maulik -->

                            <div class="row">
                                <div class="col-12 sf-open-url-modal__actions">
                                    <div class="demo-class sf-open-url-modal__actions-left"
                                        style="<?= ($is_redirection_url == '1' ? '' : 'display:none;'); ?>">
                                        <button type="button" class="btn btn-secondary sf-open-url-action-btn"
                                            onclick="submitRedirectionURL(<?= $fvf_main_form_id; ?>)">Submit</button>
                                    </div>
                                    <input type="hidden" id="datasrcnew_<?= $fvf_main_form_id; ?>"
                                        value="<?php echo $nc_form_open_url; ?>">
                                    <button type="button" class="btn btn-success sf-open-url-action-btn sf-open-url-copy-btn"
                                        id="datacopy_<?= $fvf_main_form_id; ?>"
                                        onclick="copyText('<?= $fvf_main_form_id; ?>')"
                                        <?= ($open_url_status == '1' ? '' : 'style="display:none;"'); ?>>
                                        Click here to copy open url
                                    </button>
                                    <!-- <a target="_blank" rel="noopener noreferrer" id="datasrcnew_<?= $section->fvf_section_id; ?>" style="cursor:pointer;">
                                                           Click to render open url
                                                         </a> -->
                                </div>
                            </div>
                            <?php } ?>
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

    <div class="modal fade sf-formname-modal" id="consumption_model" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content sf-formname-modal__content">
                <div class="modal-header sf-formname-modal__header">
                    <div class="sf-formname-modal__header-inner">
                        <div class="sf-formname-modal__icon">
                            <img src="<?= site_url(); ?>assets/image_used/notification-status.svg" width="20" alt="">
                        </div>
                        <div>
                            <h3 class="modal-title sf-formname-modal__title" id="exampleModalLabel">Email Notification Setting</h3>
                            <p class="sf-formname-modal__subtitle">Configure email notification preferences</p>
                        </div>
                    </div>
                    <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body sf-formname-modal__body">
                    <div class="consumption_div">

                    </div>
                    <div class="sf-formname-modal__footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade sf-formname-modal" id="secondary_form_model" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content sf-formname-modal__content">
                <div class="modal-header sf-formname-modal__header">
                    <div class="sf-formname-modal__header-inner">
                        <div class="sf-formname-modal__icon">
                            <img src="<?= site_url(); ?>assets/image_used/document-text.svg" width="20" alt="">
                        </div>
                        <div>
                            <h3 class="modal-title sf-formname-modal__title" id="exampleModalLabel">Secondary Forms</h3>
                            <p class="sf-formname-modal__subtitle">View linked secondary forms</p>
                        </div>
                    </div>
                    <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body sf-formname-modal__body">
                    <div class="secondary_form_model_div">

                    </div>
                    <div class="sf-formname-modal__footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade sf-formname-modal" id="feature_mqtt_setting_model" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content sf-formname-modal__content">
                <div class="modal-header sf-formname-modal__header">
                    <div class="sf-formname-modal__header-inner">
                        <div class="sf-formname-modal__icon">
                            <img src="<?= site_url(); ?>assets/image_used/folder-2.svg" width="20" alt="">
                        </div>
                        <div>
                            <h3 class="modal-title sf-formname-modal__title" id="exampleModalLabel">MQTT Setting</h3>
                            <p class="sf-formname-modal__subtitle">Configure MQTT integration settings</p>
                        </div>
                    </div>
                    <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body sf-formname-modal__body">
                    <div class="feature_mqtt_setting_div">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Setting-model@kiran@25122023 -->
    <div class="modal fade sf-clone-modal sf-settings-modal" id="checksheet_setting_model" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content sf-clone-modal__content">
                <div class="modal-header sf-clone-modal__header">
                    <div class="sf-clone-modal__header-inner">
                        <div class="sf-clone-modal__icon">
                            <img src="<?= site_url(); ?>assets/image_used/category.svg" width="20" alt="">
                        </div>
                        <div class="sf-clone-modal__header-text">
                            <h3 class="modal-title sf-clone-modal__title" id="exampleModalLabel">Settings</h3>
                            <p class="sf-clone-modal__subtitle">Checksheet style and audit screen options</p>
                        </div>
                    </div>
                    <button type="button" class="close sf-clone-modal__close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body sf-clone-modal__body">
                    <div class="sf-clone-modal__card">
                    <form method="post"
                        action="<?= site_url('admin/save-checksheet-setting'); ?>">
                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <?php if ($screen !== null && $screen !== false && $screen !== '') { ?>
<input type="hidden" name="screen" value="<?= htmlspecialchars((string) $screen, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
<?php if ($referenceId !== null && $referenceId !== false && $referenceId !== '') { ?>
<input type="hidden" name="reference_form_id" value="<?= htmlspecialchars((string) $referenceId, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
                        <input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id"
                            value="<?= $fvf_main_form_id; ?>">
                        <input type="hidden" name="userid"
                            value="<?php echo $this->session->userdata("is_user_logged_in")['USER_ID']; ?>" id="userid">
                        <div class="m-portlet__body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group">
                                        <label class="font-weight-bold mb-3 d-block" style="font-size:16px;">
                                            Checksheet Style
                                        </label>
                                        <div class="sf-checksheet-style-row checksheet-style-wrapper p-3 box-radius">
                                            <label class="m-radio checksheet-style-card">
                                                <input type="radio" name="fvf_main_form_style" value="1"
                                                    <?= (!empty($fvf_main_form_style) && $fvf_main_form_style == '1' ? 'checked' : ''); ?>>
                                                <div class="style-box">
                                                    <span class="style-title">Style-1</span>
                                                    <!-- <small>Standard Layout</small> -->
                                                </div>
                                                <span></span>
                                            </label>

                                            <label class="m-radio checksheet-style-card ml-23">
                                                <input type="radio" name="fvf_main_form_style" value="2"
                                                    <?= (isset($fvf_main_form_style) && $fvf_main_form_style == '2' ? 'checked' : ''); ?>>
                                                
                                                <div class="style-box">
                                                    <span class="style-title">Style-2</span>
                                                    <!-- <small>Compact View</small> -->
                                                </div>

                                                <span></span>
                                            </label>

                                            <label class="m-radio checksheet-style-card ml-23">
                                                <input type="radio" name="fvf_main_form_style" value="3"
                                                    <?= (isset($fvf_main_form_style) && $fvf_main_form_style == '3' ? 'checked' : ''); ?>>
                                                
                                                <div class="style-box">
                                                    <span class="style-title">Style-3</span>
                                                    <!-- <small>Advanced Layout</small> -->
                                                </div>

                                                <span></span>
                                            </label>

                                            <?php if ($is_secondary == 0) { ?>
                                                <label class="m-radio checksheet-style-card ml-23">
                                                    <input type="radio" name="fvf_main_form_style" value="4"
                                                        <?= (isset($fvf_main_form_style) && $fvf_main_form_style == '4' ? 'checked' : ''); ?>>
                                                    
                                                    <div class="style-box">
                                                        <span class="style-title">Style-4</span>
                                                        <small>(Desktop View)</small>
                                                    </div>

                                                    <span></span>
                                                </label>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- @mitesh@08052026#AuditScreenSettings -->
                                <div class="col-md-12">
                                    <div class="form-group m-form__group">
                                        <label class="font-weight-bold mb-3 d-block" style="font-size:16px;">
                                            <!-- Audit Submission Screen -->
                                        </label>
                                        <div class="d-flex align-items-center justify-content-between checksheet-style-wrapper p-3 box-radius">
                                            <label class="mb-0 font-weight-bold" style="font-size:15px;">
                                                Show Preview Button
                                            </label>
                                            <label class="custom-switch mb-0">
                                                <input type="checkbox" name="show_preview_button" value="1"
                                                    <?= ($show_preview_button == 1 ? 'checked' : ''); ?>>
                                                <span class="switch-slider"></span>
                                            </label>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between checksheet-style-wrapper p-3 box-radius mt-2">
                                            <label class="mb-0 font-weight-bold" style="font-size:15px;">
                                                Show Save As Draft Button
                                            </label>
                                            <label class="custom-switch mb-0">
                                                <input type="checkbox" name="show_save_as_draft_button" value="1"
                                                    <?= ($show_save_as_draft_button == 1 ? 'checked' : ''); ?>>
                                                <span class="switch-slider"></span>
                                            </label>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between checksheet-style-wrapper p-3 box-radius mt-2">
                                            <label class="mb-0 font-weight-bold" style="font-size:15px;">
                                                Show Clear Button
                                            </label>
                                            <label class="custom-switch mb-0">
                                                <input type="checkbox" name="show_clear_button" value="1"
                                                    <?= ($show_clear_button == 1 ? 'checked' : ''); ?>>
                                                <span class="switch-slider"></span>
                                            </label>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between checksheet-style-wrapper p-3 box-radius mt-2">
                                            <label class="mb-0 font-weight-bold" style="font-size:15px;">
                                                Show Cancel Button
                                            </label>
                                            <label class="custom-switch mb-0">
                                                <input type="checkbox" name="show_cancel_button" value="1"
                                                    <?= ($show_cancel_button == 1 ? 'checked' : ''); ?>>
                                                <span class="switch-slider"></span>
                                            </label>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between checksheet-style-wrapper p-3 box-radius mt-2 input-border">
                                            <label class="mb-0 font-weight-bold" style="font-size:15px;min-width:180px;">
                                                Submit Button Label
                                            </label>
                                            <input type="text"
                                                class="form-control"
                                                name="submit_button_label"
                                                placeholder="Submit"
                                                value="<?= !empty($submit_button_label) ? $submit_button_label : 'Submit'; ?>"
                                                style="max-width:300px;height:42px;border-radius:8px;">
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between checksheet-style-wrapper p-3 box-radius mt-2 input-border">
                                            <label class="mb-0 font-weight-bold" style="font-size:15px;min-width:180px;">
                                                Save as Draft Button Label
                                            </label>
                                            <input type="text"
                                                class="form-control"
                                                name="save_as_draft_button_label"
                                                placeholder="Save as draft"
                                                value="<?= !empty($save_as_draft_button_label) ? $save_as_draft_button_label : 'Save as draft'; ?>"
                                                style="max-width:300px;height:42px;border-radius:8px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sf-clone-modal__footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="Submit" class="btn btn-success">Submit</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end -->

    <!-- @maulik@17062024 - Workflow Update status add 3 more status-->
    <!-- @maulik@21112024 - Workflow approval status add 3 new status-->
    <div class="modal fade sf-clone-modal sf-workflow-status-modal" id="workflowApproval<?= $fvf_main_form_id; ?>" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content sf-clone-modal__content">
                <div class="modal-header sf-clone-modal__header">
                    <div class="sf-clone-modal__header-inner">
                        <div class="sf-clone-modal__icon">
                            <img src="<?= site_url(); ?>assets/image_used/programming-arrow.svg" width="20" alt="">
                        </div>
                        <div class="sf-clone-modal__header-text">
                            <h3 class="modal-title sf-clone-modal__title" id="exampleModalLabel">Change workflow status</h3>
                            <p class="sf-clone-modal__subtitle">How do you want to proceed with this workflow?</p>
                        </div>
                    </div>
                    <button type="button" class="close sf-clone-modal__close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body sf-clone-modal__body pb-0">
                    <div class="sf-clone-modal__card">
                    <div class="m-portlet__body p-0 sf-workflow-status-options">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <div class="m-radio-list">
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="0"
                                                <?= $workflow_approve_status == 0 ? 'checked' : '' ?>>
                                            Pending
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="1"
                                                <?= $workflow_approve_status == 1 ? 'checked' : '' ?>>
                                            Accepted
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="2"
                                                <?= $workflow_approve_status == 2 ? 'checked' : '' ?>>
                                            Reject
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="3"
                                                <?= $workflow_approve_status == 3 ? 'checked' : '' ?>>
                                            Draft
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="4"
                                                <?= $workflow_approve_status == 4 ? 'checked' : '' ?>>
                                            Sent for Acceptance
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="5"
                                                <?= $workflow_approve_status == 5 ? 'checked' : '' ?>>
                                            <?=($_SERVER['HTTP_HOST'] == HERO_URL) ? 'Pending at HMCL Approver' : 'Pending at Approver 1'?>
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="12"
                                                <?= $workflow_approve_status == 12 ? 'checked' : '' ?>>
                                            Cloned From Library
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <div class="m-radio-list">
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="6"
                                                <?= $workflow_approve_status == 6 ? 'checked' : '' ?>>
                                            Pending at Approver 2
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="7"
                                                <?= $workflow_approve_status == 7 ? 'checked' : '' ?>>
                                            Master File
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="8"
                                                <?= $workflow_approve_status == 8 ? 'checked' : '' ?>>
                                            Hidden
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="9"
                                                <?= $workflow_approve_status == 9 ? 'checked' : '' ?>>
                                            NPD Master
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="10"
                                                <?= $workflow_approve_status == 10 ? 'checked' : '' ?>>
                                            NPD Draft
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="11"
                                                <?= $workflow_approve_status == 11 ? 'checked' : '' ?>>
                                            NPD QAV
                                            <span></span>
                                        </label>
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="14"
                                                <?= $workflow_approve_status == 14 ? 'checked' : '' ?>>
                                            Hold
                                            <span></span>
                                        </label>
                                        <!-- @Nilesh@01102026#UATStatus enabled for web and API -->
                                        <label class="m-radio d-block mb-1">
                                            <input type="radio" name="workflow_status" value="15"
                                                <?= $workflow_approve_status == 15 ? 'checked' : '' ?>>
                                            UAT
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                    <div class="sf-clone-modal__footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success"
                            onClick="submitWorkflowStatus(<?= $fvf_main_form_id; ?>)">
                            Submit
                        </button>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white rounded-12 sf-vc-controls-card">
        <div class="m-portlet__body">

            <div class="container-fluid gui_controls">
                <div class="sf-vc-controls-grid">
                    <!-- @kiran@23042025 <div class="col-2 controls_btn">
                <a href="<?= site_url(); ?>admin/formviaform/qrcode/list/<?= $fvf_main_form_id; ?>?form_type=main" class="btn" title="Resource Material Mapping"><img src="<?= site_url(); ?>assets/image_used/material_mapping.svg" alt="no img" />
                    <h5>Material Mapping</h5>
                </a>
            </div> -->
                    <!-- <?php if ($fvf_main_qrcode): ?> -->
                        <?php if (file_exists('uploads/form_via_form/qrcodes/' . $fvf_main_qrcode)): ?>
                            <div class="sf-vc-control-tile controls_btn">
                                <a href="<?= site_url(); ?>uploads/form_via_form/qrcodes/<?= $fvf_main_qrcode; ?>" class="btn"
                                    target="_blank" rel="noopener noreferrer" title="QR code">
                                    <img src="<?= site_url(); ?>uploads/form_via_form/qrcodes/<?= $fvf_main_qrcode; ?>"
                                        width="20" />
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

                    <?php
                    if ($is_secondary == 0) {
                        //@mitesh@06012026#SecondaryFormCheckSheetStyle
                        ?>
                        <div class="sf-vc-control-tile controls_btn">
                            <a href="javascript:void(0);" data-toggle="modal"
                                data-target="#unique_number_model<?= $fvf_main_form_id; ?>" class="btn"
                                title="Unique Identification Number"><img
                                    src="<?= site_url(); ?>assets/image_used/notification-status.svg"
                                    style="height:40px;width: 40px;" alt="no img" />
                                <h5>UI No</h5>
                            </a>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="sf-vc-control-tile controls_btn">
                        <a class="btn checksheet_setting" rel="<?= $fvf_main_form_id; ?>" title="Setting">
                            <img src="<?= site_url(); ?>assets/image_used/category.svg" style="height:40px;width: 40px;"
                                alt="no img" />
                            <h5>Settings</h5>
                        </a>
                    </div>
                    
                    <div class="sf-vc-control-tile controls_btn">
                        <a href="javascript:void(0);" data-toggle="modal"
                            data-target="#config_model<?= $fvf_main_form_id; ?>" class="btn"
                            title="Create Open Url"><img src="<?= site_url(); ?>assets/image_used/link.svg"
                                style="height:40px;width: 40px;" alt="no img" />
                            <h5>Open URL</h5>
                        </a>
                    </div>

                    <?php
                    if ($is_secondary == 0) {
                        //@mitesh@06012026#SecondaryFormCheckSheetStyle
                        ?>
                        <div class="sf-vc-control-tile controls_btn">
                            <a href="<?= site_url(); ?>admin/formviaform/areaqrcode/list/<?= $fvf_main_form_id; ?>?qr_type=area"
                                class="btn">
                                <img src="<?= site_url(); ?>assets/image_used/finger-scan.svg"
                                    style="height:40px;width: 40px;" alt="no img" />
                                <h5>Area Qrcodes</h5>
                            </a>
                        </div>
                        <div class="sf-vc-control-tile controls_btn">
                            <a href="<?= site_url(); ?>admin/formviaform/areaqrcode/list/<?= $fvf_main_form_id; ?>?qr_type=resource"
                                class="btn">
                                <img src="<?= site_url(); ?>assets/image_used/scanning.svg" style="height:40px;width: 40px;"
                                    alt="no img" />
                                <h5>Resource Qrcodes</h5>
                            </a>
                        </div>
                        <div class="sf-vc-control-tile controls_btn">
                            <a href="javascript:void(0);" data-toggle="modal"
                                data-target="#workflowApproval<?= $fvf_main_form_id; ?>" title="Workflow Status"
                                class="btn">
                                <img src="<?= site_url(); ?>assets/image_used/programming-arrow.svg"
                                    style="height:40px;width: 40px;" alt="no img" />
                                <h5>Workflow Status</h5>
                            </a>
                        </div>
                        <?php if (false) { ?>
                            <div class="sf-vc-control-tile controls_btn">
                                <input data-switch="true" class="cronjob_status make-switch" rel="<?= $fvf_main_form_id; ?>"
                                    type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($cronjob_status) && $cronjob_status == 1) { ?> checked="checked" <?php } ?>
                                    data-on-color="brand">
                                <!-- <i class="fa fa-cog mt-2" data-toggle="modal" data-target="#cronsettingModel<?= $fvf_main_form_id; ?>" style="font-size: 15px;cursor: pointer;"></i> -->
                                <img src="<?= site_url(); ?>assets/image_used/folder-2.svg" class="mt-2" data-toggle="modal"
                                    data-target="#cronsettingModel<?= $fvf_main_form_id; ?>"
                                    style="font-size: 15px;cursor: pointer; margin-left:5px; height:40px;width:40px;"></img>
                                <div class="modal fade" id="cronsettingModel<?= $fvf_main_form_id; ?>" tabindex="-1"
                                    role="dialog" aria-hidden="true">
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
                                                <form action="<?= site_url(); ?>admin/formviaform/cronsetting/store"
                                                    method="post">

                                                    <input type="hidden" name="csrf_token"
                                                        value="<?= $this->security->get_csrf_hash(); ?>" />
                                                    <?php if ($screen !== null && $screen !== false && $screen !== '') { ?>
<input type="hidden" name="screen" value="<?= htmlspecialchars((string) $screen, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
<?php if ($referenceId !== null && $referenceId !== false && $referenceId !== '') { ?>
<input type="hidden" name="reference_form_id" value="<?= htmlspecialchars((string) $referenceId, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
                                                    <input type="hidden" name="fvf_main_form_id"
                                                        value="<?= $fvf_main_form_id; ?>">
                                                    <div class="m-portlet__body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group m-form__group">
                                                                    <!-- <label class="form-label" style="float: left;">Cronjob Days</label> -->
                                                                    <input class="form-control m-input" type="text"
                                                                        name="cronjob_ncremainder_time"
                                                                        value="<?= $cronjob_ncremainder_time ? $cronjob_ncremainder_time : ""; ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="m-portlet__foot m-portlet__foot--fit">
                                                        <div class="m-form__actions">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <button type="Submit" class="btn btn-success">
                                                                        Submit
                                                                    </button>
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal">Cancel</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <!-- <div class="modal-footer">
                                       
                                    </div> -->
                                        </div>
                                    </div>
                                </div>
                                <h5>Cronjob Status</h5>
                            </div>
                        <?php } ?>

                        <div class="sf-vc-control-tile controls_btn">
                            <a href="<?= site_url(); ?>admin/formviaform/sub/form/manage-dfd/<?= $fvf_main_form_id; ?>">
                                <img src="<?= site_url(); ?>assets/image_used/scan-barcode.svg"
                                    style="height:40px;width: 40px;" alt="no img" />
                                <h5> Manage PFD</h5>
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
                        <div class="sf-vc-control-tile sf-vc-control-tile--switch controls_btn">

                            <span class="m-switch m-switch--outline m-switch--warning">
                                <label>
                                    <input type="checkbox" class="form_only_access_qrcode resource_status"
                                        name="form_only_access_qrcode" rel="<?= $fvf_main_form_id; ?>"
                                        <?= (isset($is_fvfmain_only_access_qrcode) && $is_fvfmain_only_access_qrcode == 1) ? 'checked' : ''; ?>>
                                    <span></span>
                                </label>
                            </span>
                            <label class="form-label d-block">Access Via QR Code</label>

                        </div>


                        <div class="sf-vc-control-tile sf-vc-control-tile--switch controls_btn">
                            <span class="m-switch m-switch--outline m-switch--warning">
                                <label>
                                    <input type="checkbox" class="is_schedule_audit_form resource_status"
                                        name="is_schedule_audit_form" rel="<?= $fvf_main_form_id; ?>"
                                        <?= (isset($is_schedule_audit_form) && $is_schedule_audit_form == 1) ? 'checked' : ''; ?>>
                                    <span></span>
                                </label>
                            </span>
                            <label class="form-label d-block">Allow Only Calendar</label>


                        </div>
                        <!-- @maulik@27012025 ## is_allow_share_report -->
                        <div class="sf-vc-control-tile sf-vc-control-tile--switch controls_btn">

                            <span class="m-switch m-switch--outline m-switch--warning">
                                <label>
                                    <input type="checkbox" class="is_allow_share_report resource_status"
                                        name="is_allow_share_report" rel="<?= $fvf_main_form_id; ?>"
                                        <?= (isset($is_allow_share_report) && $is_allow_share_report == 1) ? 'checked' : ''; ?>>
                                    <span></span>
                                </label>
                            </span>
                            <label class="form-label d-block">Share Report</label>

                        </div>
                        <!-- end@maulik -->

                        <!-- @shraddha@03062024 -->
                        <div class="sf-vc-control-tile sf-vc-control-tile--switch controls_btn">
                            <span class="m-switch m-switch--outline m-switch--warning">
                                <label>
                                    <input type="checkbox" class="fvf_main_form_status resource_status"
                                        name="fvf_main_form_status" rel="<?= $fvf_main_form_id; ?>"
                                        <?= (isset($fvf_main_form_status) && $fvf_main_form_status == 0) ? 'checked' : ''; ?>>
                                    <span></span>
                                </label>
                            </span>
                            <label class="form-label d-block">Check Sheet Display Status</label>

                        </div>
                        <!-- End Shraddha code -->


                        <?php if ($user_role == 2 or $user_role == 5): ?>
                            <div class="sf-vc-control-tile controls_btn">
                                <a class="btn checksheet_setting"
                                    href="<?= site_url(); ?>admin/formviaform/digitalaudit/add/<?= $fvf_main_form_id; ?>"
                                    title="Setting">
                                    <img src="<?= site_url(); ?>assets/image_used/folder-2.svg" style="height:40px;width: 40px;"
                                        alt="no img" />
                                    <h5>Digital Audit</h5>
                                </a>
                            </div>
                        <?php endif; ?>
                        <!-- //@kiran@26112024 <div class="col-2 controls_btn">
                <a href="<?= site_url(); ?>admin/formviaform/sub/form/orderchange?fvf_main_form_id=<?= $fvf_main_form_id; ?>"><button class="btn btn-primary btn-md" style="margin: 5px;">Change Sequence</button></a>
            </div> -->

                        <!-- @pravesh @24052024 - Workflow approval functionality to be added -->

                        <?php if (!$reference_form_id): //@kiran@19062024
                                    ?>
                            <div class="sf-vc-control-tile controls_btn">
                                <form class="sf-vc-delete-form" action="<?= site_url('admin/formviaform/main/delete'); ?>" method="POST"
                                    style="display:inline;">
                                    <input type="hidden" name="csrf_token"
                                                        value="<?= $this->security->get_csrf_hash(); ?>" />
                                    <input type="hidden" name="fvf_main_form_id"
                                        value="<?= $this->Sitefunction->encrypt($fvf_main_form_id) ?>">
                                    <button type="submit" class="btn sf-vc-delete-btn" title="Delete"
                                        style="border: none; background: none; cursor: pointer;">
                                        <img src="<?= site_url(); ?>assets/image_used/Delete.svg"
                                            style="height:40px;width:40px;" alt="Delete Icon" />
                                        <h5>Delete</h5>
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>

                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>


<?php $this->load->view('layout/cdn/toastr'); ?>
<script type="text/javascript">
    $(document).ready(function () {
        //    $(".form_only_access_qrcode").bootstrapSwitch();
        //    $(".is_schedule_audit_form").bootstrapSwitch();
        //   $(".cronjob_status").bootstrapSwitch();
        //        $(".fvf_main_form_status").bootstrapSwitch(); //@shraddha@06032024- check sheet status display
        //      $(".subform_enabledisable").bootstrapSwitch();
        //    $(".is_allow_share_report").bootstrapSwitch(); // @maulik@27012025 ## is_allow_share_report

        $(document).on('submit', '.sf-vc-delete-form', function(e) {
            e.preventDefault();
            var form = this;
            var popupHtml = ''
                + '<div class="sf-status-popup">'
                + '  <div class="sf-status-popup__icon is-disable">&#9888;</div>'
                + '  <span class="sf-status-popup__badge is-disable">Delete</span>'
                + '  <h3 class="sf-status-popup__title">Are you sure?</h3>'
                + '  <p class="sf-status-popup__text">Are you sure you want to delete?</p>'
                + '</div>';

            Swal.fire({
                html: popupHtml,
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                allowOutsideClick: false,
                focusConfirm: false,
                customClass: {
                    popup: 'sf-status-swal sf-status-swal-confirm'
                }
            }).then(function(result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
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
        var userId = $("#userid").val();
        var redirectionURL = $("#nc_form_redirect_url").val(); // Get the redirection URL value

        $.ajax({
            type: 'POST',
            url: '<?= site_url(); ?>admin/form_via_form/FormViaFormGuiController/updateRedirectionStatus',
            data: {
                status: redirectStatus,
                fvf_main_form_id: fvf_main_form_id,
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
                    screen: <?= json_encode(htmlspecialchars((string) $screen, ENT_QUOTES, 'UTF-8')); ?>,
                    reference_form_id: <?= json_encode(htmlspecialchars((string) (!empty($referenceId) ? $referenceId : ''), ENT_QUOTES, 'UTF-8')); ?>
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
                    screen: <?= json_encode(htmlspecialchars((string) $screen, ENT_QUOTES, 'UTF-8')); ?>,
                    reference_form_id: <?= json_encode(htmlspecialchars((string) (!empty($referenceId) ? $referenceId : ''), ENT_QUOTES, 'UTF-8')); ?>
                },
                success: function (response) {
                    $(".feature_mqtt_setting_div").html(response);
                    $('#feature_mqtt_setting_model').modal('toggle');
                }
            });
        }
    });

    function showControlStatusConfirmSwal(config) {
        var statusAction = config.isEnable ? 'Enable' : 'Disable';
        var confirmColor = config.isEnable ? '#10b981' : '#f59e0b';
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon ' + (config.isEnable ? 'is-enable' : 'is-disable') + '">'
            + (config.isEnable ? '&#10003;' : '&#9888;')
            + '  </div>'
            + '  <span class="sf-status-popup__badge ' + (config.isEnable ? 'is-enable' : 'is-disable') + '">' + config.badgeLabel + '</span>'
            + '  <h3 class="sf-status-popup__title">Are you sure?</h3>'
            + '  <p class="sf-status-popup__text">' + config.message + '</p>'
            + '</div>';

        return Swal.fire({
            html: popupHtml,
            showCancelButton: true,
            confirmButtonText: 'Yes, ' + statusAction,
            cancelButtonText: 'Cancel',
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            }
        });
    }

    function executeControlStatusUpdate(config) {
        $.ajax({
            type: 'POST',
            url: config.url,
            data: config.data,
            beforeSend: function () {
                $("#loading_ajax").show();
            },
            success: function () {
                location.reload();
            },
            error: function () {
                config.$checkbox.prop('checked', config.previousChecked);
                $("#loading_ajax").hide();
            }
        });
    }

    // form_only_access_qrcode handle event
    $('.gui_controls').on('change', '.form_only_access_qrcode', function () {
        var $this = $(this);
        var state = this.checked;
        var previousChecked = !state;
        var statusAction = state ? 'Enable' : 'Disable';
        var isEnable = statusAction === 'Enable';

        showControlStatusConfirmSwal({
            badgeLabel: 'Access Via QR Code',
            message: 'Do you really want to change QR code access status?',
            isEnable: isEnable
        }).then(function (result) {
            if (result.isConfirmed) {
                var fvf_main_form_id = $this.attr("rel");

                executeControlStatusUpdate({
                    url: site_url + 'admin/form_via_form/FormViaFormGuiController/mainFormAccessQrcode',
                    data: {
                        status: statusAction,
                        id: fvf_main_form_id
                    },
                    $checkbox: $this,
                    previousChecked: previousChecked
                });
            } else {
                $this.prop('checked', previousChecked);
            }
        });
    });


    // is_schedule_audit_form handle event
    $('.gui_controls').on('change', '.is_schedule_audit_form', function (e) {
        var $this = $(this);
        var state = this.checked;
        var previousChecked = !state;
        var statusAction = state ? 'Enable' : 'Disable';
        var isEnable = statusAction === 'Enable';

        showControlStatusConfirmSwal({
            badgeLabel: 'Allow Only Calendar',
            message: 'Do you really want to change calendar access status?',
            isEnable: isEnable
        }).then(function (result) {
            if (result.isConfirmed) {
                var fvf_main_form_id = $this.attr("rel");

                executeControlStatusUpdate({
                    url: site_url + 'admin/form_via_form/FormViaFormGuiController/mainFormAccessCalendar',
                    data: {
                        status: statusAction,
                        id: fvf_main_form_id
                    },
                    $checkbox: $this,
                    previousChecked: previousChecked
                });
            } else {
                $this.prop('checked', previousChecked);
            }
        });
    });
    // cronjob_status handle event
    $('.gui_controls').on('switchChange.bootstrapSwitch', '.cronjob_status', function (e, state) {
        var status = e.target.checked;
        var fvf_main_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/cronjobStatusAction',
            data: {
                status: status,
                id: fvf_main_form_id
            },
            success: function (data) {
                location.reload();
            }
        });
    });

    // @shraddha@03062024 - check sheet status display(update status)
    $(document).on('change', '.fvf_main_form_status', function () {
        var $this = $(this);
        var state = this.checked;
        var previousChecked = !state;
        var statusAction = state ? 'Disable' : 'Enable';
        var isEnable = statusAction === 'Enable';

        showControlStatusConfirmSwal({
            badgeLabel: 'Check Sheet Display Status',
            message: 'Do you really want to change check sheet display status?',
            isEnable: isEnable
        }).then(function (result) {
            if (result.isConfirmed) {
                var fvf_main_form_id = $this.attr("rel");

                executeControlStatusUpdate({
                    url: site_url + 'admin/form_via_form/FormViaFormGuiController/checkSheetDisplayStatus',
                    data: {
                        status: statusAction,
                        id: fvf_main_form_id
                    },
                    $checkbox: $this,
                    previousChecked: previousChecked
                });
            } else {
                $this.prop('checked', previousChecked);
            }
        });
    });
    // End Shraddha code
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
            beforeSend: function () {
              $("#loading_ajax").show();
            },
            data: {
                status: status,
                fvf_main_form_id: fvf_main_form_id
            },
            success: function (response) {
                console.log(response);
                location.reload();
            },
            complete: function () {
                $("#loading_ajax").hide();
            }
        });
    }
</script>

<!-- @maulik@27012025 ## is_allow_share_report -->
<script type="text/javascript">
    $(document).on('change', '.is_allow_share_report', function () {
        var $this = $(this);
        var state = this.checked;
        var previousChecked = !state;
        var statusAction = state ? 'Enable' : 'Disable';
        var isEnable = statusAction === 'Enable';

        showControlStatusConfirmSwal({
            badgeLabel: 'Share Report',
            message: 'Do you really want to change report sharing status?',
            isEnable: isEnable
        }).then(function(result) {
            if (result.isConfirmed) {
                var status = statusAction;
                var fvf_main_form_id = $this.attr("rel");

                executeControlStatusUpdate({
                    url: site_url + 'admin/form_via_form/FormViaFormGuiController/isAllowShareReport',
                    data: {
                        status: status,
                        id: fvf_main_form_id
                    },
                    $checkbox: $this,
                    previousChecked: previousChecked
                });
            } else {
                $this.prop('checked', previousChecked);
            }
        });
    });
</script>