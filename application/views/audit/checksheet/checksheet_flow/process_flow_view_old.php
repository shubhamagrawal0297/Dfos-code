<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$process_flow_type = $this->input->get('type');
$this->load->view("layout/header");
//@Nilesh@24122025#RemarkDynamicLabel
$remarkDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
    array(
        'labelKey' => 'label_clone_remark',
        'module_id' => $this->module_id
    )
);
?>
<style type="text/css">
    .editIcon, .deleteIcon, .qrcodeBtn{
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    .action_btn{
        display: initial !important;
        background: rgba(239,239,239) !important;
    }
    .action_btn:hover{
        text-decoration: none;
    }
    #sample_1 tbody td {
        max-width: 400px;
        /*white-space: nowrap;*/
    }
    .tabs{
        font-size: 13px !important;
    }
</style>
<style type="text/css">
    .tabs-style-bar nav{
        background: none !important;
    }
    .tabs-style-bar nav ul li a {
        margin: 0 2px;
        padding-left: 10px;
        padding-right: 10px;
        line-height: 30px;
        border-radius: 4px;
        box-shadow: 2px 2px 4px 1px #ccc;
    }
    .tabs nav ul li{
        margin-top: 8px !important;
        flex: 0 !important;
        min-width: 14%;
    }
    .tabs nav ul{
        justify-content: inherit !important;
    }
    .tabs-style-bar nav ul li a span{
        font-weight: 400;
    }
    .tabs-style-bar nav ul li a{
        text-decoration: none;
    }
    .tabs nav ul{
        max-width:100% !important;
        margin: 0;
    }
    .tabs nav ul li{
        flex: 0 !important;
        min-width: 14%;
    }

    .tabs nav {
        text-align: center;
    }
    #sample_1 tbody td, #sample_2 tbody td {
        max-width: 400px;
        min-width: 130px;
        /*white-space: nowrap;*/
        text-align: left;
    }

    #sample_2 tbody td#maxCol{
        max-width: 400px;
        min-width: 350px;
    }
    .full-content {
        display: none;
    }
    
    .content-wrap section{ max-width: 100% !important; background-color: #fff; padding: 0 !important }
    .resetFilter{ float: left; margin-bottom: 10px; }
</style>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<div class="m-content" style="padding: 15px 15px;">
    <div class="row col-md-12">
        <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
            <div class="tabs tabs-style-bar">
                <nav>
                    <ul>
                        <li id="iot"><a href="#section-bar-1" class="icon icon-display">
                            <span>IoT</span>
                            </a>
                        </li>
                        <!-- <li id="checksheet"><a href="#section-bar-2" class="icon icon-box">
                            <span>Other Things</span>
                            </a>
                        </li> -->
                        <!-- <li id="checksheet"><a href="#section-bar-1" class="icon icon-box">
                            <span>Checksheet</span>
                            </a>
                        </li> -->
                        
                    </ul>
                </nav>
                <div class="mb-4" style="text-align: right;"> 
                    <a href="<?=site_url();?>admin/process/flow/create/new" id="processFlow" class="btn btn-primary">Create Workflow</a>
                    
                    <?php if($company_id == 29){?>
                    <a href="<?=site_url();?>admin/checksheet/list" class="btn btn-primary">View Old Checksheets</a>
                    <?php }?>
                </div>
                <div class="content-wrap">
                    <!-- <section id="section-bar-1">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="m-portlet m-portlet--mobile">
                                    <div class="m-portlet__body table-responsive">
                                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>ID No.</th>
                                                    <th>Controls</th>
                                                    <th>Checksheet Name</th>
                                                    <th>Checksheet Type</th>
                                                    <th>Resource</th>
                                                    <th>Users</th>
                                                    <th>Approver</th>
                                                    <th>Monitors</th>
                                                    <th>Control Number</th>
                                                    <th>Is section audit</th>
                                                    <th>Is signature</th>
                                                    <th>Created</th>
                                                    <th>Status</th>
                                                    <?php if($user_role > 4) { ?> 
                                                        <th>Preview</th>
                                                    <?php } ?>
                                                    <th>Only Access Via QR Code</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if($checksheet_list){
                                                        foreach ($checksheet_list as $key => $value) {
                                                            $user_name = "";
                                                            if($value->selected_user_id){
                                                                $user_object = $this->ChecksheetModel->getSelectedChecksheetUser($value->selected_user_id); 
                                                                $user_name = $user_object->name;
                                                            }
                                                            $checksheet_approvers = "";
                                                            if($value->checksheet_approvers){
                                                                $user_object = $this->ChecksheetModel->getSelectedChecksheetUser($value->checksheet_approvers);
                                                                $checksheet_approvers = $user_object->name;
                                                            }
                                                            $checksheet_monitor_users = "";
                                                            if($value->checksheet_monitor_users){
                                                                $user_object = $this->ChecksheetModel->getSelectedChecksheetUser($value->checksheet_monitor_users);
                                                                $checksheet_monitor_users = $user_object->name;
                                                            }
                                                            $resource_data = $this->ChecksheetModel->getChecksheetResources($value->checksheet_id);
                                                            $checksheet_resources = $resource_data ? $resource_data->name : "";
                                                ?>
                                                <tr>
                                                    <td><?=$value->checksheet_id;?></td>
                                                    <td width="50%">
                                                        <?php 
                                                        $new_url = "new";
                                                        if($flowview){
                                                            $new_url="new";
                                                        }
                                                        ?>
                                                        <a class="btn action_btn" href="<?=site_url();?>admin/process/flow/create/<?=$new_url;?>?checksheet_id=<?=$value->checksheet_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>

                                                        <a class="btn action_btn" href="<?=site_url();?>admin/checksheet/delete/<?=$value->checksheet_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
                                                        <?php if($value->checksheet_qr_code):?>
                                                            
                                                            <a href="<?=site_url();?>uploads/qr_codes/checksheets/<?=$value->checksheet_id;?>/<?=$value->checksheet_qr_code;?>" class="btn action_btn" target="_blank" rel="noopener noreferrer"><img src="<?=site_url();?>uploads/qr_codes/checksheets/<?=$value->checksheet_id;?>/<?=$value->checksheet_qr_code;?>" width="20"></a>
                                                            
                                                        <?php endif;?>
                                                        <a class="btn action_btn" href="<?=site_url();?>admin/process/flow/create/<?=$new_url;?>?checksheet_id=<?=$value->checksheet_id;?>"><i class="fa fa-eye" title="View"></i></a>
                                                    </td>
                                                    
                                                    <td><a href="<?=site_url();?>admin/question/list/new/<?=$value->checksheet_id;?>" style="color: #1B7EBC;"><?=$value->checksheet_name;?></a></td>
                                                    
                                                    <td>
                                                        <?php if($value->checksheet_type==1){
                                                            echo "Regular";
                                                        }else if($value->checksheet_type==2){
                                                            echo "Store";
                                                        } ?>
                                                    </td>
                                                    
                                                    <td><?=$checksheet_resources;?></td>
                                                    <td><?=$user_name;?></td>
                                                    <td><?=$checksheet_approvers;?></td>

                                                    <td><?=$checksheet_monitor_users;?></td>
                                                   
                                                    <td><?=$value->control_number;?></td>
                                                    <td><?=$value->is_section_wise_audit == 1 ? "Yes" : "No";?></td>
                                                    <td><?=$value->is_signature == 1 ? "Yes" : "No";?></td>
                                                    
                                                    <td><?=date("Y-m-d",strtotime($value->created_at));?></td>
                                                    <td>
                                                        <input data-switch="true" class="checksheet_status_change make-switch" rel="<?=$value->checksheet_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->checksheet_status) && $value->checksheet_status == 0){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
                                                    </td>
                                                    <?php if($user_role > 4) { ?> 
                                                        <td>
                                                            <a href="<?=site_url();?>admin/checksheet/mobilepreview/<?=$value->checksheet_id;?>" class="btn btn-primary">Mobile Preview</a>
                                                        </td>
                                                    <?php } ?>
                                                    <td>
                                                        <input data-switch="true" class="checksheet_only_access_qrcode make-switch" rel="<?=$value->checksheet_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->is_checksheet_only_access_qrcode) && $value->is_checksheet_only_access_qrcode == 1){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
                                                    </td>
                                                </tr>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section> -->
                    <section id="section-bar-1">
                        <div class="row">
                            <div class="col-md-12">
                                <!-- <div class="mb-2" style="text-align: right;"> 
                                    <a href="<?=site_url();?>admin/alarm/flow/create" class="btn btn-primary">Create alarm flow</a>
                                </div> -->
                                <div class="m-portlet m-portlet--mobile">
                                    <div class="m-portlet__body table-responsive">
                                        <table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th id="maxCol" >Controls</th>
                                                    <th id="maxCol" >Alarm Name</th>
                                                    <th>Status</th>
                                                    <th>Parameter</th>
                                                    <th>Parameter Type</th>
                                                    <th>Resource</th>
                                                    <th>Users</th>
                                                    <th>Approver</th>
                                                    <th><?=$remarkDynamicName->label_name?$remarkDynamicName->label_name:'Clone Remark';?></th>
                                                    <?php if($user_role == 2) : ?>
                                                        <th>Send To Master</th>
                                                    <?php endif; ?>
                                                    <th>Created</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if($alarm_list){
                                                        foreach ($alarm_list as $key => $value) {
                                                            $alarm_approvers = "";
                                                            if($value->approver_users){
                                                                $user_object = $this->ChecksheetModel->getSelectedChecksheetUser($value->approver_users);
                                                                $alarm_approvers = $user_object->name;
                                                            }
                                                ?>
                                                <tr>
                                                    <td id="maxCol">

                                                        <?php 
                                                        $new_url = "new";
                                                        if($flowview){
                                                            $new_url="new";
                                                        }
                                                        ?>

                                                        <a class="btn action_btn" href="<?=site_url();?>admin/process/flow/create/<?=$new_url;?>?alarm_id=<?=$value->alarm_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
                                                        <a class="btn action_btn" href="<?=site_url();?>admin/alarm/delete/<?=$value->alarm_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
                                                        <?php
                                                            if($value->parameter_type == 'boolean'){ ?>
                                                                <a class="btn action_btn" href="<?=site_url();?>admin/booleanList/<?=$value->parameter_id;?>?alarm_id=<?=$value->alarm_id;?>" title="Trigger"><i class="fa fa-exchange deleteIcon" style="color:#000"></i></a>
                                                            <?php }else if($value->parameter_type == 'counter') { ?>
                                                                <a class="btn action_btn" href="<?=site_url();?>admin/counterList/<?=$value->parameter_id;?>?alarm_id=<?=$value->alarm_id;?>" title="Trigger"><i class="fa fa-calculator deleteIcon" style="color:#000"></i></a>
                                                        <?php }else if($value->parameter_type == 'analog'){ ?>
                                                                <a class="btn action_btn" href="<?=site_url();?>admin/temperatureList/<?=$value->parameter_id;?>?alarm_id=<?=$value->alarm_id;?>" title="Trigger"><i class="fa fa-clock-o deleteIcon" style="color:#000"></i></a>
                                                        <?php } ?>

                                                        <a href="javascript:void(0)" class="btn action_btn" onclick="openChecksheetModal(<?=$value->alarm_id;?>,'<?=$value->alarm_name;?>')" title="Clone Checksheet"><img src="<?= site_url(); ?>/assets/image_used/document-copy-gray.svg"  width="16px" ></a>

                                                        <!-- <a class="btn action_btn" href="<?=site_url();?>admin/process/flow/create/<?=$new_url;?>?alarm_id=<?=$value->alarm_id;?>"><i class="fa fa-eye" title="View"></i></a> -->

                                                        <a class="btn action_btn config-btn " rel="<?=$value->alarm_id;?>" data-id="<?=$value->alarm_process_status;?>" href="javascript:void(0)" title="Status Config" ><i class="fa fa-cog batch_setting deleteIcon control_icons ml-2"></i></a>

                                                        <a class="btn btn-primary addClosureForm" rel="<?=$value->alarm_id;?>" data-rel="<?=$value->alarm_name;?>" style="color:white;">Closure form</a>

                                                    </td>
                                                    <td id="maxCol" >
                                                        <?php if (strlen($value->alarm_name) > 100){ ?>
                                                            <span class="full-content" id="fullCont<?=$key;?>" ><?=$value->alarm_name ?> <a href="javascript:void(0)" class="read-less" rel="<?=$key;?>" >Read Less</a></span>

                                                            <span class="content" id="fixCont<?=$key;?>"  ><?= substr($value->alarm_name, 0, 100) ?> 
                                                            <a href="javascript:void(0)" class="read-more" rel="<?=$key;?>" >Read More</a></span>

                                                        <?php }else { ?>
                                                            <span><?=$value->alarm_name ?></span>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if($value->alarm_process_status == 0) : ?>
                                                            <a href="javascript:void(0)" class="btn m-btn--pill m-btn--air  btn-warning">Draft</a>
                                                        <?php endif;?>
                                                        <?php if($value->alarm_process_status == 1) : ?>
                                                            <a href="javascript:void(0)" class="btn m-btn--pill m-btn--air btn-success">Accepted</a>
                                                        <?php endif;?>
                                                        <?php if($value->alarm_process_status == 2) : ?>
                                                            <a href="javascript:void(0)" class="btn m-btn--pill m-btn--air btn-danger">Rejected</a>
                                                        <?php endif;?>
                                                        <?php if($value->alarm_process_status == 3) : ?>
                                                            <a href="javascript:void(0)" class="btn m-btn--pill m-btn--air">Cloned from Library</a>
                                                        <?php endif;?>
                                                    </td>
                                                    <td><?=$value->parameter_name;?></td>
                                                    <td><?=strtoupper($value->parameter_type);?></td>
                                                    <td><?=$value->resource_name;?></td>
                                                    <td><?=$value->user_name;?></td>
                                                    <td><?=$alarm_approvers;?></td>
                                                    <td><?=$value->clone_remark;?></td>
                                                    <?php if($user_role == 2) : ?>
                                                        <?php if($value->is_sendtomaster == 0){?>
                                                        <td>
                                                            <a href="" style="color white;" class="btn btn-primary font-weight-bold send-to-master" data-alaram-id="<?=$value->alarm_id;?>" data-user-id="<?=$login_id;?>" data-base-url="<?=base_url();?>" >Send To Library</a>
                                                        </td>
                                                        <?php }else{ ?>
                                                            <td>
                                                            <a href="" style="color white;" class="btn btn-danger font-weight-bold send-to-master" data-alaram-id="<?=$value->alarm_id;?>" data-user-id="<?=$login_id;?>" data-base-url="<?=base_url();?>" >Re-Send To Library</a>
                                                        </td>

                                                        <?php } ?>
                                                    <?php endif; ?>

                                                    <td><?=date('d-m-Y H:i:s',strtotime($value->created_at));?></td>
                                                </tr>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section id="section-bar-2">
                        <div class="row">
                            <div class="col-md-12">
                                <!-- <div class="mb-2" style="text-align: right;"> 
                                    <a href="<?=site_url();?>admin/alarm/flow/create" class="btn btn-primary">Create alarm flow</a>
                                </div> -->
                                <div class="m-portlet m-portlet--mobile">
                                    <div class="m-portlet__body table-responsive">
                                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Controls</th>
                                                    <th>Alarm Name</th>
                                                    <th>Resource</th>
                                                    <th>Users</th>
                                                    <th>Approver</th>
                                                    <th>Created</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if($alarm_list_new){
                                                        foreach ($alarm_list_new as $key => $value) {
                                                            // echo "<pre>";print_r($value);
                                                            $alarm_approvers = "";
                                                            if($value->approver_users){
                                                                $user_object = $this->ChecksheetModel->getSelectedChecksheetUser($value->approver_users);
                                                                $alarm_approvers = $user_object->name;
                                                            }
                                                ?>
                                                <tr>
                                                    <td >

                                                        <?php 
                                                        $new_url = "new";
                                                        if($flowview){
                                                            $new_url="new";
                                                        }
                                                        ?>

                                                        <a class="btn action_btn" href="<?=site_url();?>admin/process/flow/create/<?=$new_url;?>?alarm_id=<?=$value->alarm_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
                                                        <a class="btn action_btn" href="<?=site_url();?>admin/alarm/delete/<?=$value->alarm_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
                                                        <?php
                                                            if($value->parameter_type == 'boolean'){ ?>
                                                                <a class="btn action_btn" href="<?=site_url();?>admin/booleanList/<?=$value->parameter_id;?>?alarm_id=<?=$value->alarm_id;?>" title="Trigger"><i class="fa fa-exchange deleteIcon" style="color:#000"></i></a>
                                                            <?php }else if($value->parameter_type == 'counter') { ?>
                                                                <a class="btn action_btn" href="<?=site_url();?>admin/counterList/<?=$value->parameter_id;?>?alarm_id=<?=$value->alarm_id;?>" title="Trigger"><i class="fa fa-calculator deleteIcon" style="color:#000"></i></a>
                                                        <?php }else if($value->parameter_type == 'analog'){ ?>
                                                                <a class="btn action_btn" href="<?=site_url();?>admin/temperatureList/<?=$value->parameter_id;?>?alarm_id=<?=$value->alarm_id;?>" title="Trigger"><i class="fa fa-clock-o deleteIcon" style="color:#000"></i></a>
                                                        <?php } ?>
                                                        <a class="btn action_btn" href="<?=site_url();?>admin/process/flow/create/<?=$new_url;?>?alarm_id=<?=$value->alarm_id;?>"><i class="fa fa-eye" title="View"></i></a>
                                                    </td>
                                                    <td><?=$value->alarm_name;?></td>
                                                    <td><?=$value->resource_name;?></td>
                                                    <td><?=$value->user_name;?></td>
                                                    <td><?=$alarm_approvers;?></td>
                                                    <td><?=date('d-m-Y H:i:s',strtotime($value->created_at));?></td>
                                                </tr>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    
                </div>
            </div>
        </div>
    </div>

</div>

<!-- @Nilesh@23042025 workflow status change model -->
<div class="modal fade" id="workflowApproval" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                <input class="form-check-input" type="radio" name="workflow_status" id="pending" value="0"  >
                                <label class="form-check-label" for="pending">
                                    Draft
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="workflow_status" id="approve" value="1" >
                                <label class="form-check-label" for="approve">
                                    Accepted
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="workflow_status" id="reject" value="2" >
                                <label class="form-check-label" for="reject">
                                    Rejected
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="workflow_status" id="Cloned_from_library" value="3" >
                                <label class="form-check-label" for="Cloned_from_library">
                                    Cloned from Library
                                </label>
                            </div>
                            <!-- end -->
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 modal-footer">
                        <button type="button" class="btn m-btn--pill m-btn--air btn-primary" style="border-radius:0px;" onClick="submitWorkflowStatus(<?=$value->alarm_id; ?>)">Submit</button>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- Map Form model -->
<div class="modal fade" id="mapForm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Map Form : <span class="alarmTitle"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mapFormData"></div>
            </div>
        </div>
    </div>
</div>
<!-- End Map Form -->
<!-- @Nilesh@23122025 - Clone checksheet modal -->
<div class="modal fade" role="dialog" aria-labelledby="clone_chesheet_modal" aria-hidden="true" id="clone_chesheet_modal"  >
    <div class="modal-dialog" style="max-width: 800px;">
        <form action="<?= site_url('admin/audit/ChecksheetController/cloneChecksheet'); ?>" method="post" id="versionCopy">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            <div class="modal-content">
                <div class="modal-header" style="padding-left: 26px;padding-bottom: 5px;padding-top: 13px;">
                    <h3 class="modal-title" style="word-break: break-word;">
                        <span class="clonning_checksheet_name"></span>
                    </h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -9px;font-weight: bold;margin-right: -21px;">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="m-portlet__body" style="color: #212529 !important;" >
                        <input type="hidden" name="checksheet_id">
                        <p class="clone-text text-left pl-0" style="font-size:14px;" >Cloning of the complete workflow</p>
                        <div class="form-group mt-4 selectOptionFD">
                            <label for="select_option" class="select_option">Select Option<span style="color:red;">*</span></label>
                            <select class="form-control" name="select_option" id="select_option" style="width:100%">
                                <option value="0">Select Option</option>
                                <option value="with_resource">With Resource</option>
                                <option value="without_resource">Without Resource</option>
                            </select>
                            <div class="select_error"></div>
                        </div>
                        <div class="remarkFD">
                            <label class="form-group remark" for="remark"><?=$remarkDynamicName->label_name?$remarkDynamicName->label_name:'Clone Remark';?> <span style="color:red;">*</span></label>
                            <textarea class="form-control" rows="2" name="remark" id="remark"></textarea>
                            <div class="remark_error"></div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit mt-4">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">
                                        Clone
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!--/ Clone checksheet modal -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    <?php if(!empty($process_flow_type) && $process_flow_type == 'iot'){ ?>
        var process_flow_type = 'iot';
    <?php }else{ ?>
        var process_flow_type = 'checksheet';
    <?php }?>
</script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbppFWTabs.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script>
  (function() {

    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });

  })();
</script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        "drawCallback": function( settings ) {
            $(".checksheet_status_change").bootstrapSwitch();
            $(".checksheet_only_access_qrcode").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
    $('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        "drawCallback": function( settings ) {
            $(".checksheet_status_change").bootstrapSwitch();
            $(".checksheet_only_access_qrcode").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
</script>
<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.checksheet_status_change', function(e, state) {
        var status = e.target.checked;
        var checksheet_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/audit/ChecksheetController/checksheetStatus',
            data:{status:status,id:checksheet_id,csrf_token:csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    });
</script>
<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.checksheet_only_access_qrcode', function(e, state) {
        var status = e.target.checked;
        var checksheet_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/audit/ChecksheetController/checksheetAccessQrcode',
            data:{status:status,id:checksheet_id,csrf_token:csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    });
</script>
<script type="text/javascript">
    
    $(document).ready(function(){
        <?php if(!empty($process_flow_type) && $process_flow_type == 'checksheet'){ ?>
            var process_flow_type = 'checksheet';
        <?php }else{ ?>
            var process_flow_type = 'iot';
        <?php }?>

        // alert(process_flow_type);
    
        $('.checksheetView').show();
        $('.alarmView').hide();
        var processflow_url = site_url+"admin/process/flow/create/new?type=iot";
        if(process_flow_type == 'checksheet'){
            var processflow_url = site_url+"admin/process/flow/create?type=checksheet";    

            //$('.checksheetView').hide();
            //$('.alarmView').show();
        }
        // alert(processflow_url);
        $("a#processFlow").attr("href", processflow_url);
    });
    $(document).on("click","#checksheet",function(){
        var appURL = '<?= $new_url;?>';
        var processflow_url = site_url+"admin/process/flow/create/new?type=checksheet";
        $("a#processFlow").attr("href", processflow_url);

        //$('.checksheetView').show();
        //$('.alarmView').hide();
    });
    $(document).on("click","#iot",function(){
        var appURL = '<?= $new_url;?>';
        var processflow_url = site_url+"admin/process/flow/create/new?type=iot";
        $("a#processFlow").attr("href", processflow_url);

        //$('.checksheetView').hide();
        //$('.alarmView').show();
    });
</script>

<script type="text/javascript">
    $(document).on('click', '.addClosureForm', function(e){
        e.preventDefault();
        $(".alarmTitle").html($(this).attr("data-rel"));
        var alarm_id = $(this).attr("rel");
        if(alarm_id){
            $.ajax({
                url : site_url+"admin/audit/ChecksheetController/mapClosureForm",
                type : 'get',
                data : {alarm_id:alarm_id},
                success : function(data) {  
                    $(".mapFormData").html(data);
                    $("#mapForm").modal('toggle');
                }
            });
        }
    });

    $("#sample_2").on("click",".read-more", function(){
        var count = $(this).attr('rel');
        var fullcontent = "#fullCont"+count;
        var fixcontent = "#fixCont"+count;
        $(fixcontent).hide();
        $(fullcontent).show();
    })

    $("#sample_2").on("click",".read-less", function(){
        var count = $(this).attr('rel');
        var fullcontent = "#fullCont"+count;
        var fixcontent = "#fixCont"+count;
        $(fullcontent).hide();
        $(fixcontent).show();
    })

    // $('.read-more').on('click', function() {
    //     var $this = $(this);
    //     var $post = $this.closest('.post');
    //     var $content = $post.find('.content');
    //     var $fullContent = $post.find('.full-content');
        
    //     // Toggle the visibility of content
    //     if ($this.text() == 'Read More') {
    //         $content.hide();
    //         $fullContent.show();
    //         $this.text('Read Less');
    //     } else {
    //         $content.show();
    //         $fullContent.hide();
    //         $this.text('Read More');
    //     }
    // });

</script>

<script>
     $("#sample_2").on('click', '.send-to-master', function(e) {
        e.preventDefault();

        // Get data attributes from the button
        var $button = $(this);
        var alaramId = $button.data('alaram-id');

        // API endpoint and parameters
        var apiUrl = site_url + 'admin/audit/ChecksheetController/sendToMaster';
        var postData = {
            alaram_id: alaramId,
        };

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure want to send this workflow to master?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancel',
            confirmButtonText: 'Yes',
        }).then((result) => {
            if (result.isConfirmed) {
                // Make the API call
                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    data: postData,
                    dataType: 'json', // Ensure the response is parsed as JSON
                    success: function(response) {
                        if (response.success) {
                            // Swal.fire("Success!", response.message, "success");
                            Swal.fire({
                                title: "Success!",
                                text: response.message,
                                icon: "success"
                            }).then(() => {
                                location.reload();
                                // $('#sample_1').DataTable().draw();
                            });
                            $button.closest('td').html('');
                        } else {
                            Swal.fire("Error!", response.message, "error");
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire("Error!", error, "error");
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                Swal.fire("Error!", "No changes were made.", "error");
            }
        });

    });
</script>
<!-- @nilesh@23042025 workflow approval submmit button click function -->
<script>

    $("#sample_2").on('click', '.config-btn', function () {
        var alarmId = $(this).attr('rel');              // Get the alarm_id from rel
        var status = $(this).data('id');                // Get the current alarm_process_status

        // Uncheck all radio buttons first
        $('input[name="workflow_status"]').prop('checked', false);

        // Check the radio button that matches the current status
        $('input[name="workflow_status"][value="' + status + '"]').prop('checked', true);

        // Update the onClick for the submit button (optional if dynamic is needed)
        $('.modal-footer button').attr('onClick', 'submitWorkflowStatus(' + alarmId + ')');

        // Show the modal
        $('#workflowApproval').modal('show');
    });

    function submitWorkflowStatus(alarm_id) {
        var selectedStatus = $('input[name="workflow_status"]:checked').val();
        if (selectedStatus) {
            workflowStatus(selectedStatus, alarm_id);
        } else {
            alert('Please select a status.');
        }
    }
    function workflowStatus(status,alarm_id){ 
        // alert("alaram_id : "+ fvf_main_form_id + " Status : " + status);
        $.ajax({
            type: 'get',
            url: site_url + 'admin/audit/ChecksheetController/updateAlarmStatus',
            data: {
                status: status,
                alarm_id: alarm_id 
            },
            success: function(response) {
                console.log(response);
                location.reload();
            }
        });
    }
</script>

<!-- @Nilesh@24/12/2025 - Improvement - We can give clone feature for iOT workflows -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#versionCopy').on('submit', function() {
            // 1. Select the submit button
            var btn = $(this).find('button[type="submit"]');
            
            // 2. Disable it so it can't be clicked again
            btn.attr('disabled', true);
            
            // 3. Optional: Add a spinner or change text so the user knows it's working
            btn.html('<i class="fa fa-spinner fa-spin"></i> Cloning...');
            
            // Return true to allow the form to actually submit to the server
            return true; 
        });
    });
    /**
     * Opens the checksheet cloning modal with appropriate options 
     */
    function openChecksheetModal(checksheet_id, checkSheetName) {
        const modal = $("#clone_chesheet_modal");
        const selectOptionDropdown = $('#select_option');

        // Initialize modal with default state
        resetModalState();
        
        // Set common values
        modal.find(".clonning_checksheet_name").text(`Clone - ${checkSheetName}`);
        modal.find("input[name=checksheet_id]").val(checksheet_id);
        
        // Show the modal
        modal.modal("show");

         // Helper functions
        function resetModalState() {
            // Reset UI elements to default state
            // modal.find(".create_new_version").show();
            selectOptionDropdown.find('option').show();
        }
    }
</script>
<!-- @end -->
