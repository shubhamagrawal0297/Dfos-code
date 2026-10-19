<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

$this->load->view("layout/header");
?>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">
<style type="text/css">
    .action_btn {
        display: initial !important;
        background: rgba(239, 239, 239) !important;
        margin-right: 5px;
    }

    .action_btn>i {
        color: #74777b !important;
    }

    table.dataTable tbody th,
    table.dataTable tbody td {
        padding: 12px 10px !important;
    }

    .editIcon,
    .deleteIcon,
    .qrcodeBtn {
        font-size: 16px !important;
        margin-left: 0px !important;
    }

    #sample_1 tbody td,
    #sample_2 tbody td {
        max-width: 400px;
        text-align: left;
    }

    .subformsDiv {
        border: 2px solid lightgray;
        padding: 9px;
        margin: 8px 0;
    }

    #sample_1 tbody td {
        max-width: 580px !important;
        white-space: normal;
    }
</style>
<div class="m-content">
    <div class="mb-4" style="text-align: right;">

        <?php if ($fvfflowview) { ?>
            <!-- <a href="<?= site_url('admin/formviaform/gui/flow'); ?>" class="btn btn-success">OLD FLOW DATA</a> -->
            <!-- <a href="<?= site_url('admin/formviaform/gui/flow/create/new'); ?>" class="btn btn-primary">Create New flow</a> -->
        <?php } else { ?>
            <!-- <a href="<?= site_url('admin/formviaform/gui/flow?fvfflowview=1'); ?>" class="btn btn-success">NEW FLOW DATA</a> -->
            <!-- <a href="<?= site_url('admin/formviaform/gui/flow/create'); ?>" class="btn btn-primary">Create Form flow</a> -->
        <?php } ?>

        <a href="<?= site_url('admin/formviaform/gui/flow'); ?>" class="btn btn-secondary mr-3">Switch To New</a>
        <a href="javascript:void(0);" onclick="go()" class="btn btn-warning mr-3">Back</a>
        <a href="<?= site_url('admin/formviaform/schedules-all'); ?>" class="btn btn-secondary mr-3">All-Schedules</a>
        <a href="<?= site_url('admin/formviaform/gui/flow/create/new'); ?>" class="btn btn-primary">Create New flow</a>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID No.</th>
                        <th>Controls</th>
                        <th>Form Name</th>
                        <th>Sub Forms</th>
                        <th>Secondary-Forms</th>
                        <th>Form type</th>
                        <th>Is Scheduled</th>
                        <!-- <th>Workflow thumb</th> -->
                        <th>Assigned Users</th>
                        <th>Approvers</th>
                        <!-- <th>Resources</th> -->
                        <!-- <th>Action</th> -->
                        <th>Area Qrcodes</th>
                        <th>Resource Qrcodes</th>
                        <th>Only Access Via QR Code</th>
                        <th>Only Allow Calendar</th>
                        <?php if ($user_role == 2 || $user_role == 5) : ?>
                            <th>Digital Audit</th>
                        <?php endif; ?>
                        <th>Cronjob Status</th>
                        <th>Form Sequence</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($form_list as $key => $value) {
                        $assigned_users = "";
                        if ($value->assigned_users && !empty($value->assigned_users)) {
                            $assigned_users = $this->User->getUsernamesFromIds($value->assigned_users);
                        }

                        $approver_users = "";
                        if ($value->approver_users) {
                            $approver_users = $this->User->getUsernamesFromIds($value->approver_users);
                        }

                        $fvfmain_resources = "";
                        if ($value->fvfmain_resources) {
                            $resource_data = $this->LocationModel->getResourcesName($value->fvfmain_resources);
                            $fvfmain_resources = $resource_data ? $resource_data->name : "";
                        }

                        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "fvf_main_form_id" => $value->fvf_main_form_id);
                        $schedule = $this->FormViaFormScheduleModel->getScheduleListFvF($array_arg);

                        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms", array("fvf_main_form_id" => $value->fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_sub_form_id,fvf_sub_form_name,fvf_sub_form_status");

                        $secondaryforms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("linked_main_form" => $value->fvf_main_form_id, "is_secondary" => 1, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_id,fvf_main_form_name");
                    ?>
                        <tr>
                            <td>
                                <?= $value->fvf_main_form_id; ?>
                            </td>
                            <td style="display: inline-flex;">

                                <a class="btn action_btn" title="View" href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $value->fvf_main_form_id; ?>" style="background:black !important;color:white;">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </a>

                                <!-- deleteIcon mr-3 -->
                                <a class="btn action_btn" href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?= $value->fvf_main_form_id; ?>" title="Edit"><i class="flaticon-edit-1 editIcon"></i></a>
                                <!-- editIcon -->
                                <?php /*if($fvfflowview){?>
                                <a href="<?=site_url();?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?=$value->fvf_main_form_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <?php }else{ ?>
                                <a href="<?=site_url();?>admin/formviaform/gui/flow/create?module_flow_id=<?=$value->module_flow_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <?php }*/ ?>
                                <a class="btn action_btn" href="<?= site_url(); ?>admin/formviaform/main/delete/<?= $value->fvf_main_form_id; ?>" onclick="return confirm('Are you sure want to delete?')" title="Delete"><i class="fa fa-trash-o deleteIcon"></i></a>
                                <!-- deleteIcon -->

                                <a href="<?= site_url(); ?>admin/formviaform/qrcode/list/<?= $value->fvf_main_form_id; ?>?form_type=main" class="btn action_btn" title="Resource Material Mapping"><i class="fa fa-sitemap"></i></a>

                                <?php if ($value->fvf_main_qrcode) : ?>
                                    <a href="<?= site_url(); ?>uploads/form_via_form/qrcodes/<?= $value->fvf_main_qrcode; ?>" class="btn action_btn" target="_blank" rel="noopener" title="QR code"><img src="<?= site_url(); ?>uploads/form_via_form/qrcodes/<?= $value->fvf_main_qrcode; ?>" width="20"></a>
                                <?php endif; ?>

                                <?php if ($user_role == 2) : ?>
                                    <a href="<?= site_url(); ?>admin/formviaform/form/clone/<?= $value->fvf_main_form_id; ?>" class="btn action_btn" onclick="return confirm('Are you sure you want to clone this process?')" title="Clone Checksheet"><i class="fa fa-clone fa-sitemap"></i></a>
                                <?php endif; ?>

                                <!-- <a href="javascript:void(0);" data-toggle="modal" data-target="#config_model<?= $value->fvf_main_form_id; ?>" class="btn action_btn" title="Form Styling Setting" ><i class="fa fa-cog" aria-hidden="true"></i></a>
 -->
                                <a href="javascript:void(0);" data-toggle="modal" data-target="#unique_number_model<?= $value->fvf_main_form_id; ?>" class="btn action_btn" title="Unique Identification Number"><i class="fa fa-id-card-o" aria-hidden="true"></i></a>

                                <!-- <a class="btn action_btn" title="View" href="<?= site_url(); ?>admin/formviaform/main/field/create/new/sectionwise/<?= $value->fvf_main_form_id; ?>"><i class="fa fa-eye" aria-hidden="true"></i></a> -->

                                <!-- code added -->
                                <!--  <a href="javascript:void(0);" data-toggle="modal" data-target="#config_model<?= $value->fvf_main_form_id; ?>" class="ml-2" style="font-size: 19px;color: black;cursor: pointer;" title="Create Open Url" ><i class="fa fa-cog mt-2" style="font-size: 1.6rem;" aria-hidden="true"></i></a>
 -->
                                <a href="javascript:void(0);" data-toggle="modal" data-target="#config_model<?= $value->fvf_main_form_id; ?>" class="btn action_btn" title="Create Open Url"><i class="fa fa-cog" aria-hidden="true"></i></a>

                                <!-- code added -->








                                <!-- Modal -->
                                <div class="modal fade" id="config_model<?= $value->fvf_main_form_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                    <input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id" value="<?= $value->fvf_main_form_id; ?>">

                                                    <input type="hidden" name="userid" value="<?php echo $this->session->userdata("is_user_logged_in")['USER_ID']; ?>" id="userid">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group m-form__group ">
                                                                <label class="form-label " style="margin-right:15px;">Open Url : </label>
                                                                <div class="custom-control custom-checkbox pl-0">
                                                                    <input type="checkbox" name="is_open_url" class="custom-control-input " onclick='handleClick(this,<?= $value->fvf_main_form_id; ?>);' id="open_url" <?= ($value->open_url_status == '1' ? 'checked' : ''); ?> style="opacity: 1;z-index: 100;margin-top: 10px;">
                                                                </div>

                                                            </div>
                                                            <span id="qrcode_<?= $value->fvf_main_form_id; ?>"> <?php
                                                                                                                if ($value->open_url_status == '1') { ?> (For scanning click on the generated QR code)
                                                                <?php } ?></span>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <?php $src = site_url() . '/uploads/qr_codes/openurlform/' . $value->fvf_main_form_id . '/' . $value->openurl_qr_code; ?>
                                                            <div class="form-group m-form__group ">
                                                                <div class="custom-control custom-checkbox pl-0">

                                                                    <a id="hrefdata_<?= $value->fvf_main_form_id; ?>" target="_blank" rel="noopener" <?php
                                                                                                                                    if ($value->open_url_status == '1') { ?> style="display: block;" <?php } else { ?> style="display: none;" <?php } ?>>
                                                                        <span style="margin-left: 67px;"><img style="height: 68px;width: 68px;" <?php
                                                                                                                                                if ($value->open_url_status == '1') { ?> src="<?php echo $src; ?>" onclick="window.open(this.src, '_blank');" style="cursor: pointer !important;" <?php } else { ?> <?php } ?> id="datasrc_<?= $value->fvf_main_form_id; ?>"></span>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 modal-footer">
                                                            <input type="hidden" id="datasrcnew_<?= $value->fvf_main_form_id; ?>" value="<?php echo $value->nc_form_open_url; ?>">
                                                            <p id="datacopy_<?= $value->fvf_main_form_id; ?>" onclick="copyText('<?= $value->fvf_main_form_id; ?>')" style="cursor:pointer;color:#5867dd;">
                                                                <?php
                                                                if ($value->open_url_status == '1') { ?>
                                                                    Click here to copy open url
                                                                <?php } ?>
                                                            </p>
                                                            <!-- <a target="_blank" rel="noopener" id="datasrcnew_<?= $section->fvf_section_id; ?>" style="cursor:pointer;">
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
                                <a class="btn action_btn notification_setting" rel="<?= $value->fvf_main_form_id; ?>" title="Email Notification Setting"><i class="flaticon-cogwheel-2"></i></a>

                                <!----- new mqtt setting added ------>
                                <a class="btn action_btn feature_mqtt_setting" rel="<?= $value->fvf_main_form_id; ?>" title="Mqtt Setting"><i class="flaticon-cogwheel-2"></i></a>
                                <!----- new mqtt setting added ------>

                                <!-- Modal -->
                                <div class="modal fade" id="config_model<?= $value->fvf_main_form_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Form Styling Setting</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="post" action="<?= site_url('admin/form_via_form/FormViaFormGuiController/updateFormStyle'); ?>">
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                    <input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id" value="<?= $value->fvf_main_form_id; ?>">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group m-form__group ">
                                                                <label class="form-label " style="margin-right:15px;">Section wise audit : </label>
                                                                <div class="custom-control custom-checkbox pl-0">
                                                                    <input type="checkbox" name="is_section_wise_audit" class="custom-control-input " id="section_wise_audit" <?= ($value->is_section_wise_audit == '1' ? 'checked' : ''); ?> style="opacity: 1;z-index: 100; margin-top: 8px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="userid" value="<?php echo $this->session->userdata("is_user_logged_in")['USER_ID']; ?>" id="userid">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group m-form__group">
                                                                <label class="form-label" style="margin-right:15px;">Columns Styling : </label>
                                                                <div class="form-check form-check-inline" style="margin-left:15px;">
                                                                    <input class="form-check-input" type="radio" name="dashboard_style" id="style_1" value="1" <?= $value->fvf_main_form_style == '1' ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_1">Large</label>
                                                                </div>
                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="radio" name="dashboard_style" id="style_2" <?= $value->fvf_main_form_style == '2' ? 'checked' : ''; ?> value="2">
                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_2">Medium</label>
                                                                </div>
                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="radio" name="dashboard_style" id="style_3" <?= $value->fvf_main_form_style == '3' ? 'checked' : ''; ?> value="3">
                                                                    <label class="form-check-label" style="padding-left: 0;" for="style_3">Small</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- <div class="row"> 
                                                <div class="col-md-6">
                                                    <div class="form-group m-form__group ">
                                                        <label class="form-label " style="margin-right:15px;">Open Url : </label>
                                                        <div class="custom-control custom-checkbox pl-0">
                                                            <input type="checkbox" name="is_open_url" class="custom-control-input " onclick='handleClick(this);' id="open_url" <?= ($value->open_url_status == '1' ? 'checked' : ''); ?> style="opacity: 1;z-index: 100;margin-top: 10px;" >
                                                        </div>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6">
                                                    <?php $src = site_url() . '/uploads/qr_codes/openurlform/' . $value->fvf_main_form_id . '/' . $value->openurl_qr_code; ?>
                                                    <div class="form-group m-form__group ">
                                                        <div class="custom-control custom-checkbox pl-0">
                                                           
                                                           <a id="hrefdata" target="_blank" rel="noopener" 
                                                           <?php
                                                            if ($value->open_url_status == '1') { ?> style="display: block;"
                                                           <?php } else { ?> style="display: none;"<?php } ?>>
                                                           <span style="margin-left: 67px;"><img style="height: 68px;width: 68px;" <?php
                                                                                                                                    if ($value->open_url_status == '1') { ?> src="<?php echo $src; ?>"
                                                           <?php } else { ?> <?php } ?> id="datasrc"></span>
                                                           </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->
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
                                            <!-- <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Save changes</button>
                                        </div> -->
                                        </div>
                                    </div>
                                </div>
                                <!-- end  -->

                                <!-- Unique number model -->
                                <div class="modal fade" id="unique_number_model<?= $value->fvf_main_form_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Unique Number</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body pb-0">
                                                <form method="post" action="<?= site_url('admin/form_via_form/FormViaFormGuiController/addUniqueNumber'); ?>">
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                                    <input type="hidden" name="fvf_main_form_id" value="<?= $value->fvf_main_form_id; ?>">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group m-form__group ">
                                                                <label>Checksheet Unique Number</label>
                                                                <div class="form-group">
                                                                    <input type="textbox" class="form-control" name="form_unique_number" value="<?= $value->form_unique_number; ?>" required>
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

                            </td>
                            <td><a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $value->fvf_main_form_id; ?>" style="color: #1B7EBC;"><?= $value->fvf_main_form_name; ?></a>
                            </td>
                            <td>
                                <?php foreach ($subforms as $subF => $value_sub) : ?>
                                    <div class="subformsDiv">
                                        <a href="<?= site_url(); ?>admin/formviaform/sub/field/create/new/<?= $value_sub->fvf_sub_form_id; ?>" class="btn btn-primary mb-2"><?= $value_sub->fvf_sub_form_name; ?></a>
                                        <input data-switch="true" class="subform_enabledisable make-switch" rel="<?= $value_sub->fvf_sub_form_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if ($value_sub->fvf_sub_form_status == 0) { ?> checked="checked" <?php } ?> data-on-color="brand">
                                    </div>
                                <?php endforeach; ?>
                            </td>
                            <td>
                                <?php foreach ($secondaryforms as $sf => $value_sform) : ?>
                                    <div class="subformsDiv">
                                        <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $value_sform->fvf_main_form_id; ?>" class="btn btn-primary mb-2"><?= $value_sform->fvf_main_form_name; ?></a>
                                    </div>
                                <?php endforeach; ?>
                            </td>
                            <td><?= $value->fvf_main_type == 1 ? "Store" : "Regular"; ?></td>
                            <td><?= !empty($schedule) ? 'Yes' : ''; ?></td>
                            <!-- <td>
                          <?php if ($value->workflow_thumb) : ?>
                            <a href="<?= site_url(); ?>uploads/checksheet/<?= $value->workflow_thumb; ?>" target="_blank" rel="noopener"><img src="<?= site_url(); ?>uploads/checksheet/<?= $value->workflow_thumb; ?>" style="width: 80px;height: 80px;border: 1px solid black;"></a>
                            <?php endif; ?>
                        </td> -->
                            <td><?= $assigned_users; ?></td>
                            <td><?= $approver_users; ?></td>
                            <!--  <td><?= $fvfmain_resources; ?></td> -->

                            <td>
                                <a href="<?= site_url(); ?>admin/formviaform/areaqrcode/list/<?= $value->fvf_main_form_id; ?>?qr_type=area" class="btn btn-primary">View</a>
                            </td>
                            <td>
                                <a href="<?= site_url(); ?>admin/formviaform/areaqrcode/list/<?= $value->fvf_main_form_id; ?>?qr_type=resource" class="btn btn-primary">View</a>
                            </td>

                            <td>
                                <input data-switch="true" class="form_only_access_qrcode make-switch" rel="<?= $value->fvf_main_form_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($value->is_fvfmain_only_access_qrcode) && $value->is_fvfmain_only_access_qrcode == 1) { ?> checked="checked" <?php } ?> data-on-color="brand">
                            </td>
                            <td>
                                <input data-switch="true" class="is_schedule_audit_form make-switch" rel="<?= $value->fvf_main_form_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($value->is_schedule_audit_form) && $value->is_schedule_audit_form == 1) { ?> checked="checked" <?php } ?> data-on-color="brand">
                            </td>
                            <?php if ($user_role == 2 || $user_role == 5) : ?>
                                <td>
                                    <a href="<?= site_url(); ?>admin/formviaform/digitalaudit/add/<?= $value->fvf_main_form_id; ?>" class="btn btn-primary">Add File</a>
                                </td>
                            <?php endif; ?>
                            <td>
                                <input data-switch="true" class="cronjob_status make-switch" rel="<?= $value->fvf_main_form_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($value->cronjob_status) && $value->cronjob_status == 1) { ?> checked="checked" <?php } ?> data-on-color="brand">
                                <i class="fa fa-cog mt-2" data-toggle="modal" data-target="#cronsettingModel<?= $value->fvf_main_form_id; ?>" style="font-size: 15px;cursor: pointer;"></i>
                                <div class="modal fade" id="cronsettingModel<?= $value->fvf_main_form_id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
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

                                                    <input type="hidden" name="fvf_main_form_id" value="<?= $value->fvf_main_form_id; ?>">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group m-form__group">
                                                                <label class="form-label">Cronjob Days</label>
                                                                <input class="form-control m-input" type="text" name="cronjob_ncremainder_time" value="<?= $value->cronjob_ncremainder_time ? $value->cronjob_ncremainder_time : ""; ?>">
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
                            </td>
                            <td>
                                <a href="<?= site_url(); ?>admin/formviaform/sub/form/orderchange?fvf_main_form_id=<?= $value->fvf_main_form_id ?>"><button class="btn btn-primary">Change Sequence</button></a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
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

<div class="modal fade" id="feature_mqtt_setting_model" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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








<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [{
                extend: 'excel',
                text: 'Export to Excel'
            } //'excel'
        ],
        "drawCallback": function(settings) {
            $(".form_only_access_qrcode").bootstrapSwitch();
            $(".is_schedule_audit_form").bootstrapSwitch();
            $(".cronjob_status").bootstrapSwitch();
            $(".subform_enabledisable").bootstrapSwitch();
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>

<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.form_only_access_qrcode', function(e, state) {
        var status = e.target.checked;
        var fvf_main_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/mainFormAccessQrcode',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    });
    $('#sample_1').on('switchChange.bootstrapSwitch', '.is_schedule_audit_form', function(e, state) {
        var status = e.target.checked;
        var fvf_main_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/mainFormAccessCalendar',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    });
    $('#sample_1').on('switchChange.bootstrapSwitch', '.cronjob_status', function(e, state) {
        var status = e.target.checked;
        var fvf_main_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/cronjobStatusAction',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    });

    $('#sample_1').on('switchChange.bootstrapSwitch', '.subform_enabledisable', function(e, state) {
        var status = e.target.checked;
        var fvf_sub_form_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/subformStatusAction',
            data: {
                status: status,
                id: fvf_sub_form_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    });

    $("#sample_1").on("click", ".notification_setting", function() {
        var fvf_main_form_id = $(this).attr("rel");
        if (fvf_main_form_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormGuiController/getModuleWiseUsers',
                data: {
                    fvf_main_form_id: fvf_main_form_id
                },
                success: function(response) {
                    $(".consumption_div").html(response);
                    $('#consumption_model').modal('toggle');
                }
            });
        }
    });


    $("#sample_1").on("click", ".feature_mqtt_setting", function() {
        var fvf_main_form_id = $(this).attr("rel");
        if (fvf_main_form_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormGuiController/getMqttSetting',
                data: {
                    fvf_main_form_id: fvf_main_form_id
                },
                success: function(response) {
                    $(".feature_mqtt_setting_div").html(response);
                    $('#feature_mqtt_setting_model').modal('toggle');
                }
            });
        }
    });








    function go() {
        window.history.back()
    }
</script>

<script type="text/javascript">
    function handleClick(data, fvf_main_form_id) {
        var status = data.checked;

        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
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
            success: function(data) {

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