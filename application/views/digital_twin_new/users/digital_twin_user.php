<?php 
$this->load->view("layout/header");
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

// @maulik @30082024 ##userpersona
$isEditIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'man_digital_twin',
    "access_level_slug"=>'man_digital_twin_edit'
));

$isDeleteAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'man_digital_twin',
    "access_level_slug"=>'man_digital_twin_delete'
));
$isAddButtonAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'man_digital_twin',
    "access_level_slug"=>'man_digital_twin_add'
));
$isMappingAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'man_digital_twin',
    "access_level_slug"=>'man_digital_twin_mapping'
));
$isBulkUploadAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'man_digital_twin',
    "access_level_slug"=>'man_digital_twin_bulkupload'
));
$isNotificationAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'man_digital_twin',
    "access_level_slug"=>'man_digital_twin_notification'
));
$isStatusAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'man_digital_twin',
    "access_level_slug"=>'man_digital_twin_status'
));
$isAssignSiteAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'man_digital_twin',
    "access_level_slug"=>'man_digital_twin_site'
));
$isAssignPlantAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'man_digital_twin',
    "access_level_slug"=>'man_digital_twin_plant'
));

// @maulik @05112024 ##userpersona
$isMFAAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_mfa'
));

$is90DaysPasswordAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_90password'
));

//@mitesh@02042025#UserLog
$showLogHistoryIcon = $this->user_role == 2?true:false;#2 = Company Admin

// @end@maulik

// $isMandatoryChangePassword = $this->UserPersona->getAccessLevelData(array(
//     "group_id" => $group_id,
//     "screen_slug" => 'man_digital_twin',
//     "access_level_slug" => 'man_digital_mandatory_change_password'
// ));
?>
<style type="text/css">
    #sample_1 th:nth-child(2) { min-width: 250px; }
    #sample_1 th:nth-child(4) { min-width: 100px; }
    #sample_1 th:nth-child(5) { min-width: 250px; }
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
    /* @maulik@27092024 */
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
    }
    input.select2-search__field { width: auto !important; }
    .hidden {
        visibility: hidden;
    }
    .btn.btn-white {
        background-color: #fff;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 400;
        color: #6C7D91;
        padding: 12px;
    }
    .btn-white img, .buttons-excel img{ width: 16px; height: 16px;}
    .dataTables_wrapper .dataTables_filter {
        float: left !important;
    }
    #sample_1_filter img { position: absolute; left: 0; margin-top: 12px; margin-left: 7px; width: 16px; height: 16px;}
    .m-portlet { background-color: transparent; box-shadow: none;}
    .m-portlet .m-portlet__body { padding: 0;}
    .dataTables_wrapper .dataTables_scroll { background-color: #fff;}
    .dataTables_wrapper { margin-top: 24px;}
    .dataTables_wrapper .dataTables_filter { margin-bottom: 20px;}
    .dataTables_wrapper .dataTables_filter input { background-color: #fff !important; border-radius: 4px !important; padding: 12px 10px 10px 28px !important; width: calc(13vw);}
    div.dt-buttons { position: relative; float: right !important; right: calc(21vw) !important;}
    table.dataTable thead th, table.dataTable thead td { border-bottom: none !important;}
    .table-bordered th, .table-bordered td { border: 1px solid #E1E2E9 !important;}
    .table-bordered th, .table-bordered td { border-left: none !important; border-right: none !important;}
    .dataTables_wrapper .dataTables_info { clear: none !important;}
    button.dt-button.buttons-excel{ background-color: #fff !important; color: #6C7D91 !important; border-radius: 4px; padding: 10px 26px;}
    .select2-container--default .select2-selection--multiple .select2-selection__rendered { padding: 8px 10px !important;}
    table.dataTable.stripe tbody tr.odd, table.dataTable.display tbody tr.odd { background-color: #fff !important;}
    .dataTables_length { margin-top: 20px;}
    .dataTables_length label { color: #A6A8B1;}
    .dataTables_length select { width: 58px; height: 23px !important; background-color: #5E636614 !important; margin-right: 10px; border-radius: 5px !important; display: inline-block;}
    .dataTables_info { margin-top: 12px; margin-left: 15px; color: #666666 !important; font-size: 14px;}
    .dataTables_wrapper .dataTables_paginate { margin-top: 10px;}
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <?php if($isAddButtonAvailable) :?>
                <button type="button" class="btn btn-white" id="btnAddUser" style="position: absolute; right: 30px; z-index:1; padding: 12px 18px;"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Create User</button>
            <?php endif; ?>
            <?php if($isBulkUploadAvailable) :?>
                <a href="<?=site_url();?>admin/user/csv_upload" class="btn btn-white" style="position: absolute; right: calc(13vw); z-index:1"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</a>
            <?php endif; ?>
            <!-- @bhavesh@24032025 - module selection filter part -->
            <div class="col-3 pl-0 hidden" style="display: flex; position: absolute; margin-left: calc(14vw); maragin-top: -22px; z-index: 1;">
                <div class="form-group col-md-8 pl-0">
                    <!-- <label>Module</label> -->
                    <select class="name form-control" name="module[]" id="moduleSelect" style="width: 100%;" multiple="multiple">
                        <!-- <option value="">Select Module</option> -->
                        <?php foreach ($module_list as $module) : ?>
                            <option value="<?= $module->module_id; ?>"><?= $module->module_name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div> 
                <div>
                    <button type="button" class="btn btn-success" id="btnFilterModule" style="padding: 10px 30px;">Apply</button>
                </div>
            </div>
            <!-- @bhavesh@24032025 - End -->
            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Modules</th>
                        <th>User Role</th>
                        <th>User type</th>
                        <th>Designation</th> <!-- @maulik@13122024 ## add designation field -->
                        <th>Role Type</th> <!-- @maulik@13122024 ## add role type field -->
                        <th>Date of Joining (DD/MM/YYYY)</th> <!-- @maulik@13122024 ## add doj field -->
                        <th>Employee ID</th>
                        <th <?= $isStatusAvailable ? '' : 'style="background-color: lightgrey;"'?>>Status</th>
                        <th class="text-center" <?= $isNotificationAvailable ? '' : 'style="background-color: lightgrey;"'?>>Email Notification</th>
                        <th class="text-center" <?= $isNotificationAvailable ? '' : 'style="background-color: lightgrey;"'?>>Push Notification</th>
                        <th>Mandatory Change Password</th><!--@gunjan@0312024 ##enable Mandatory Change Password -->
                        <!-- // @maulik @05112024 ##userpersona -->
                        <th <?= $isMFAAvailable ? '' : 'style="background-color: lightgrey;"' ?>>MFA</th> <!--@maulik@27092024 ##MFA-->
                        <th <?= $is90DaysPasswordAvailable ? '' : 'style="background-color: lightgrey;"' ?>>90 Days Password</th> <!--@gunjan@29102024 ##enable 90 days password update-->
                        <!-- //@kiran@25032025#ssoMultiEmail -->
                        <?php if($user_role == 2):?>
                            <th>Login Via Only SSO</th>
                        <?php endif;?>
                        <!-- End -->
                    </tr>
                </head>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="map-usermodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map User
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="user-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="mapSitearea" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Site Map
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-site-area"></div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="maparea" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Area Map
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-area"></div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="userAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          User Add/Edit
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="add-userdiv"></div>
      </div>
    </div>
  </div>
</div>

<!-- end  -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
//@bhavesh@24032025 - no need of this
$(document).ready(function(){
    //ajaxTableLoad();
    $("#moduleSelect").select2({
        placeholder: "Select Module", // Placeholder text
        allowClear: true
    });

    $('.hidden').css('visibility', 'visible'); // Show the select after initializing Select2
});
//function ajaxTableLoad(is_filter=null){
    var isStatusAvailable = `<?=$isStatusAvailable ? true : false;?>`;
    var isNotificationAvailable = `<?=$isNotificationAvailable ? true : false;?>`;
    //@gunjan@03122024 - emable mandatory change password
    // let isMandatoryChangePassword = `<?=$isMandatoryChangePassword ? true : false;?>`;
    // @maulik @05112024 ##userpersona
    let isMFAAvailable = `<?=$isMFAAvailable ? true : false;?>`;
    let is90DaysPasswordAvailable = `<?=$is90DaysPasswordAvailable ? true : false;?>`;
    $('#sample_1').DataTable().destroy();
    var table = $('#sample_1').DataTable({
        order: [],
        dom: 'fBrtlip',
        scrollX: true,
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel'
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 50,
        "drawCallback": function( settings ) {
           // $(".user_status_change").bootstrapSwitch();
           /* $(".user_notification_email").bootstrapSwitch();
            $(".user_notification_push").bootstrapSwitch();*/
            $(".mandatoryChangePassword_switch").bootstrapSwitch(); // @gunjan@29102024 ##mandatory change password
            $(".mfa_switch").bootstrapSwitch(); // @maulik@27092024 ##MFA
            $(".password_switch").bootstrapSwitch(); // @gunjan@29102024 ##MFA
            $(".enable_sso_switch").bootstrapSwitch(); //@kiran@25032025#ssoMultiEmail
        },
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/users-filter',
            'data': function(data){
                //@bhavesh@24032025 - passing module id for filter.
                var module_id = $('[name="module[]"]').val();
                data.module = module_id;
            }
        },
        'deferRender': true,
        'columns': [
            { data: 'user_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    // @maulik @30082024 ##userpersona
                    let isEditIconAvailable = `<?=$isEditIconAvailable ? true : false;?>`;
                    let isDeleteAvailable = `<?=$isDeleteAvailable ? true : false;?>`;
                    let isMappingAvailable = `<?=$isMappingAvailable ? true : false;?>`;
                    let isAssignSiteAvailable = `<?=$isAssignSiteAvailable ? true : false;?>`;
                    let isAssignPlantAvailable = `<?=$isAssignPlantAvailable ? true : false;?>`;

                    //end

                    //@mitesh@02042025#UserLog
                    let showLogHistoryIcon = `<?=$showLogHistoryIcon ? true : false;?>`;
                    
                    var deletemsg = "'Are you sure want to delete?'";
                    // @maulik @30082024 ##userpersona
                    if(isEditIconAvailable){
                        html_action +=  `<i rel="${detail.user_id}" class="flaticon-edit-1 editUserBtn control_icons" title="Edit"></i>`;
                    }
                    if(isDeleteAvailable){
                        html_action +=  `<a href="${site_url}admin/user/delete/${detail.user_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                    }
                    if(isMappingAvailable){
                        html_action += `<i class="fa fa-sitemap mapUser control_icons ml-2" rel="${detail.user_id}" style="font-size: 20px;cursor: pointer;color: black;" title="Machine Map"></i>`;
                    }
                    //@mitesh@02042025#UserLog
                    if(showLogHistoryIcon){
                        html_action +=  `<a target="_blank" href="<?=site_url('admin/digital-twin-new/show-log/')?>${detail.user_id}"><i class="fa fa-history logHistoryBtn control_icons ml-2" title="Show User Log History" style="font-size: 20px;cursor: pointer;color: black;"></i></a>`;
                    }
                    // end
                    if(detail.user_qrcode && detail.user_qrcode_url){
                        html_action += `<a href="${detail.user_qrcode_url}" class=" ml-2" target="_blank" style="padding: 15px 10px 12px 0px;"><img src="${detail.user_qrcode_url}" width="39" style="margin-bottom:3%"></a>`;
                    }

                    
                    html_action += `<div class='mt-3'>`;
                    if(isAssignSiteAvailable){
                        html_action += `<button class="btn btn-secondary mapSitebtn" rel="${detail.user_id}">Assign Site</button>`;
                    }
                    if(isAssignPlantAvailable){
                        html_action += `<button class="btn btn-secondary ml-2 mapPlantbtn" rel="${detail.user_id}">Assign Plant</button>`;
                    }

                    html_action += `</div>`;
                    
                    return html_action;
                },
            },
            { data: 'name' },
            { data: 'email' },
            // @maulik@28102024 - ## seemore user module
            { 
                data: 'user_modules_name',
                render: function(data, type, row) {
                    return renderContent(data, 'user_modules_name');
                } 
            },
            // end
            { data: 'user_role_name' },
            { data: 'user_type' },
            { data: 'user_designation' },// @maulik@13122024 ## add designation field
            { data: 'role_type' }, // @maulik@13122024 ## add role type field
            {  // @maulik@13122024 ## add doj field
                // data: 'date_of_joining' 
                data: '',
                render: function (data, type, detail, meta) {
                    if(detail.date_of_joining != null){
                        return moment(detail.date_of_joining).format('DD/MM/YYYY');
                    } else {
                        return '';
                    }
                }
            },
            { data: 'employee_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var is_checkd = detail.user_status == 0 ? 'checked' : '';
                    // @maulik @30082024 ##userpersona
                    var disabledAttr = isStatusAvailable ? '' : 'disabled';
                    var greyStyle = isStatusAvailable ? '' : 'style="background-color: lightgrey;"'; 
                    // @maulik@23-09-2024 ##statustext - show status label
                    var statusLabel = detail.user_status == 0 ? 'Active' : 'Disabled';
                    // return `<input type="checkbox" value="${detail.user_status}" ${is_checkd} onclick="user_status_change(this);" id="user_status_change" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_status_change">`;
                    return `
                        <div style='display:flex;' class="status-wrapper" rel="${detail.user_id}">
                            <input type="checkbox" value="${detail.user_status}" ${is_checkd} 
                            onclick="user_status_change(this);" id="user_status_change_${detail.user_id}" 
                            style="width:18px;height:18px;" rel="${detail.user_id}" 
                            name="user_status_change" ${disabledAttr} ${greyStyle}> 
                            <label style='margin-left:5px;' id="statusLabel_${detail.user_id}">(${statusLabel})</label>
                        </div>`;
                },
            },
            {
                data:'',
                class:'text-center',
                render: function (data, type, detail, meta) {
                    var is_checkd = detail.is_email_notification == 1 ? 'checked' : '';
                    // @maulik @30082024 ##userpersona
                    var disabledAttr = isNotificationAvailable ? '' : 'disabled';
                    var greyStyle = isNotificationAvailable ? '' : 'style="background-color: lightgrey;"';  
                    return `<input type="checkbox" value="${detail.is_email_notification}" ${is_checkd} onclick="user_notification_email(this);" id="user_notification_email" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_notification_email" ${disabledAttr} ${greyStyle}>`;
                    
                    /*return `<input data-switch="true" class="user_notification_email make-switch" rel="${detail.user_id}" type="checkbox" data-on-text="Enable" data-off-text="Disable" ${is_checkd} data-on-color="brand" >`;*/
                },
            },
            {
                data:'',
                class:'text-center',
                render: function (data, type, detail, meta) {
                    var is_checkd = detail.is_push_notification == 1 ? 'checked' : '';
                    // @maulik @30082024 ##userpersona
                    var disabledAttr = isNotificationAvailable ? '' : 'disabled';
                    var greyStyle = isNotificationAvailable ? '' : 'style="background-color: lightgrey;"';  
                    return `<input type="checkbox" value="${detail.is_push_notification}" ${is_checkd} onclick="user_notification_push(this);" id="user_notification_push" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_notification_push" ${disabledAttr} ${greyStyle}>`;

                        /*return `<input data-switch="true" class="user_notification_push make-switch" rel="${detail.user_id}" type="checkbox" data-on-text="Enable" data-off-text="Disable" ${is_checkd} data-on-color="brand" >`;*/
                    },
                },

                // @gunjan @03122024 ##Mandatory Change Password
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.is_new_password == 1 ? 'checked' : '';
                        // var disabledAttr = isMandatoryChangePassword ? '' : 'disabled';
                        // var greyStyle = isMandatoryChangePassword ? '' : 'style="background-color: lightgrey;"';
                        // return `<input data-switch="true" class="mandatoryChangePassword_switch make-switch" type="checkbox" data-on-text="Enable" rel="${detail.user_id}" data-off-text="Disable" ${is_checkd} data-on-color="brand" ${disabledAttr} ${greyStyle}>`;
                        return `<input data-switch="true" class="mandatoryChangePassword_switch make-switch" type="checkbox" data-on-text="Enable" rel="${detail.user_id}" data-off-text="Disable" ${is_checkd} data-on-color="brand">`;
                    },
                },

                // @maulik @27092024 ##MFA
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.enable_mfa == 1 ? 'checked' : '';
                        // @maulik @05112024 ##userpersona
                        var disabledAttr = isMFAAvailable ? '' : 'disabled';
                        var greyStyle = isMFAAvailable ? '' : 'style="background-color: lightgrey;"';
                        // return `<input data-switch="true" class="mfa_switch make-switch" type="checkbox" data-on-text="Enable" rel="${detail.user_id}" data-off-text="Disable" ${is_checkd} data-on-color="brand">`;
                        return `<input data-switch="true" class="mfa_switch make-switch" type="checkbox" data-on-text="Enable" rel="${detail.user_id}" data-off-text="Disable" ${is_checkd} data-on-color="brand" ${disabledAttr} ${greyStyle} style="width:96.5px">`;
                    },
                },

                // @gunjan @27092024 ##90 days password policy
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.enable_password == 1 ? 'checked' : '';
                        // @maulik @05112024 ##userpersona
                        var disabledAttr = is90DaysPasswordAvailable ? '' : 'disabled';
                        var greyStyle = is90DaysPasswordAvailable ? '' : 'style="background-color: lightgrey;"';
                        return `<input data-switch="true" class="password_switch make-switch" type="checkbox" data-on-text="Enable" rel="${detail.user_id}" data-off-text="Disable" ${is_checkd} data-on-color="brand" ${disabledAttr} ${greyStyle}>`;
                    },
                },

                //@kiran@25032025#ssoMultiEmail
                {
                    data: '',
                    visible: <?= $user_role == 2 ? 'true' : 'false'; ?>,
                    render: function(data, type, detail, meta) {
                        // if(detail.user_role != "7"){//line commented @kiran@28042025-Improvement - Allow normal user SSO option : Admin
                        //     return '';
                        // }
                        let is_checked = detail.enable_sso == 1 ? 'checked' : '';
                        return `
                            <input data-switch="true" 
                                class="enable_sso_switch make-switch" 
                                type="checkbox" 
                                data-on-text="Enable" 
                                rel="${detail.user_id}" 
                                data-off-text="Disable" 
                                ${is_checked} 
                                data-on-color="brand">
                        `;
                    },
                }
                //End@kiran


            ]
        });

    //@bhavesh24032025 - module filter apply button.
    $(document).on('click', '#btnFilterModule', function(){
        table.draw();
    });

// }

 
/*$('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_email', function(e, state) {*/
// @maulik@06112024 - ## show confirmation popup while changing email notification status
function user_notification_email(thisStatus){
    //var status = document.getElementById("user_notification_email").checked; //console.log("hii");
    
    var $this = $(thisStatus);
    var status;
    if($this.is(":checked")){
        status = true;
    }else{
       status = false;
    }

    var user_id = $(thisStatus).attr("rel");  
    var type = "email";
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to change the email notification status?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: site_url+'admin/user/UserController/userNotificationStatusChange',
                data:{status:status,id:user_id,type:type,'csrf_token':csrf_token},   
                success:function(data){
                    Swal.fire(
                        'Success!',
                        'Email notification status has been updated.',
                        'success'
                    );
                },
                error: function(xhr, status, error) {
                    // Revert the checkbox to its original state if the request fails
                    $this.prop("checked", !$this.is(":checked"));
                    Swal.fire(
                        'Error!',
                        'An error occurred while updating the email notification status.',
                        'error'
                    );
                }    
            });
        } else {
            // User cancelled the change, revert the checkbox to its previous state
            $this.prop("checked", !$this.is(":checked"));
        }
    });
}
/*});*/

/*$('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_push', function(e, state) {*/
// @maulik@06112024 - ## show confirmation popup while changing push notification status
function user_notification_push(thisStatus){
    //var status = document.getElementById("user_notification_push").checked;  
    var $this = $(thisStatus);
    var status;
    if($this.is(":checked")){
        status = true;
    }else{
       status = false;
    }
    var user_id = $(thisStatus).attr("rel");
    var type = "push";
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to change the push notification status?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: site_url+'admin/user/UserController/userNotificationStatusChange',
                data:{status:status,id:user_id,type:type,'csrf_token':csrf_token},   
                success:function(data){
                    Swal.fire(
                        'Success!',
                        'Push notification status has been updated.',
                        'success'
                    );
                },
                error: function(xhr, status, error) {
                    // Revert the checkbox to its original state if the request fails
                    $this.prop("checked", !$this.is(":checked"));
                    Swal.fire(
                        'Error!',
                        'An error occurred while updating the push notification status.',
                        'error'
                    );
                }
            });
        } else {
            // User cancelled the change, revert the checkbox to its previous state
            $this.prop("checked", !$this.is(":checked"));
        }
    });
}
/*});*/

// @maulik@27092024 - ##show confirmation alert while changeing user status
function user_status_change(thisStatus) {
    var user_id = $(thisStatus).attr("rel"); 
    var $this = $(thisStatus);
    var status = $this.is(":checked") ? 'Enable' : 'Disable';
    var newStatusLabel = $this.is(":checked") ? '(Active)' : '(Disabled)';
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';

    // SweetAlert confirmation dialog
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to change the user status?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes',
    }).then((result) => {
        if (result.isConfirmed) {
            // User confirmed the change, proceed with the status update
            $.ajax({
                type: 'POST',
                url: site_url + 'admin/user/UserController/userStatusChange',
                data: {status: status, user_id: user_id, 'csrf_token': csrf_token},   
                success: function(data) {
                    // Update status label
                    $("#statusLabel_" + user_id).text(newStatusLabel);
                    Swal.fire(
                        'Updated!',
                        'User status has been updated.',
                        'success'
                    );
                },
                error: function(xhr, status, error) {
                    // Revert the checkbox to its original state if the request fails
                    $this.prop("checked", !$this.is(":checked"));
                    Swal.fire(
                        'Error!',
                        'An error occurred while updating the user status.',
                        'error'
                    );
                }
            });
        } else {
            // User cancelled the change, revert the checkbox to its previous state
            $this.prop("checked", !$this.is(":checked"));
        }
    });
}


/*$('#sample_1').on('click', '#user_status_change', function(e, state) {*/
function user_status_change_27092024(thisStatus){
    //var status = document.getElementById("user_status_change").checked;
    var user_id = $(thisStatus).attr("rel"); 

    var $this = $(thisStatus);
    var status;
    if ($this.is(":checked")) {
        status = 'Enable';
        // @maulik@23092024 ##statustext - change status label
        $("#statusLabel_" + user_id).text('(Active)');
    } else {
        status = 'Disable';
        // @maulik@23092024 ##statustext - change status label
        $("#statusLabel_" + user_id).text('(Disabled)');
    } 
    //status = status == true ? 'Enable' : 'Disable';
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    $.ajax({
        type: 'POST',
        url: site_url+'admin/user/UserController/userStatusChange',
        data:{status:status,user_id:user_id,'csrf_token':csrf_token},   
        success:function(data){
            
        }
    });
}
/*});*/

$("#sample_1").on("click", ".mapUser", function(){
    var user_id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/digital_twin_new/DigitalTwinNewUserController/userMapView',
        data:{user_id:user_id},
        success:function(data){
            $(".user-mapassigndiv").html(data);
            $('#map-usermodel').modal('toggle');
        }
    });
});

$("#sample_1").on("click", ".mapSitebtn", function(e){
    e.preventDefault();
    var user_id = $(this).attr("rel");
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital_twin_new/DigitalTwinNewUserController/userSiteMapView',
      data:{user_id},
      success:function(data){
        $(".map-site-area").html(data);
        $('#mapSitearea').modal('toggle');
      }
    });
});

$("#sample_1").on("click", ".mapPlantbtn", function(e){
    e.preventDefault();
    var user_id = $(this).attr("rel");
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital_twin_new/DigitalTwinNewUserController/userPlantMapView',
      data:{user_id},
      success:function(data){
        $(".map-area").html(data);
        $('#maparea').modal('toggle');
      }
    });
});

$("#btnAddUser").on("click",function(e){
    e.preventDefault();
    addEditUser();
});
$("#sample_1").on("click", ".editUserBtn", function(e){
    e.preventDefault();
    var user_id = $(this).attr("rel");
    addEditUser(user_id);
});
function addEditUser(user_id=null){
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital-twin-new/users-add',
      data:{user_id},
      success:function(data){
        $(".add-userdiv").html(data);
        $('#userAddEditView').modal('toggle');
      }
    });
}

// @maulik@27092024 - ##MFA
$(document).on('switchChange.bootstrapSwitch', '.mfa_switch', function(e, state) {
    var $this = $(this);
    var mfa_status = e.target.checked; // Use the `state` parameter to determine the status
    mfa_status = mfa_status == true ? 1 : 0;
    var user_id = $this.attr("rel");
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';

    Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to change the user MFA status?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed) {
            // User confirmed the change, make the AJAX call
            $.ajax({
                type: 'POST',
                url: site_url + 'admin/user/UserController/updateUserMFAStatus',
                data: {
                    mfa_status: mfa_status,
                    user_id: user_id,
                    'csrf_token': csrf_token
                },
                success: function(data) {
                    Swal.fire('Updated!', 'MFA status has been updated.', 'success');
                },
                error: function() {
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

// @gunjan@29102024 - ##90 days password
$(document).on('switchChange.bootstrapSwitch', '.password_switch', function(e, state) {
    var $this = $(this);
    var password_status = e.target.checked; // Use the `state` parameter to determine the status
    password_status = password_status == true ? 1 : 0;
    var user_id = $this.attr("rel");
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';

    Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to change the user 90 days password status?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed) {
            // User confirmed the change, make the AJAX call
            $.ajax({
                type: 'POST',
                url: site_url + 'admin/user/UserController/updateUserPasswordStatus',
                data: {
                    password_status: password_status,
                    user_id: user_id,
                    'csrf_token': csrf_token
                },
                success: function(data) {
                    Swal.fire('Updated!', '90 Days Password status has been updated.', 'success');
                },
                error: function() {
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
//@end

// @gunjan@03122024 - ##mandatory change  password
$(document).on('switchChange.bootstrapSwitch', '.mandatoryChangePassword_switch', function(e, state) {
    var $this = $(this);
    var password_status = e.target.checked; // Use the `state` parameter to determine the status
    password_status = password_status == true ? 1 : 0;
    var user_id = $this.attr("rel");
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';

    Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to change the mandatory password status?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed) {
            // User confirmed the change, make the AJAX call
            $.ajax({
                type: 'POST',
                url: site_url + 'admin/user/UserController/updateUserMandatoryChangePasswordStatus',
                data: {
                    password_status: password_status,
                    user_id: user_id,
                    'csrf_token': csrf_token
                },
                success: function(data) {
                    Swal.fire('Updated!', 'Mandatory change password status has been updated.', 'success');
                },
                error: function() {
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
//@end

//@kiran@25032025#ssoMultiEmail
$(document).on('switchChange.bootstrapSwitch', '.enable_sso_switch', function(e, state) {
    var $this = $(this);
    var enable_sso = e.target.checked;
    enable_sso = enable_sso == true ? 1 : 0;
    var user_id = $this.attr("rel");
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    Swal.fire({
        title: 'Are you sure?',
        text: "Are you sure you want to change the SSO login status? If enabled, the user will not be able to log in using an ID and password.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancel',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed) {
            // User confirmed the change, make the AJAX call
            $.ajax({
                type: 'POST',
                url: site_url + 'admin/user/UserController/updateSSOloginFlag',
                data: {
                    enable_sso: enable_sso,
                    user_id: user_id,
                    'csrf_token': csrf_token
                },
                success: function(data) {
                    Swal.fire('Updated!', 'SSO login status has been changed.', 'success');
                },
                error: function() {
                    Swal.fire('Error!', 'An unexpected error occurred.', 'error');
                    $this.bootstrapSwitch('state', !state, true);
                }
            });
        } else {
            $this.bootstrapSwitch('state', !state, true);
        }
    });
});
//end

</script>

 <!-- @maulik@28102024 - ## seemore user module -->
<script type="text/javascript">
    function renderContent(data, columnId) {
        var maxLength = 100;
        var content = data;

        if (data != null && data.length > maxLength) {
            content = '<span class="truncated">' + data.substr(0, maxLength) + '</span>' +
                '<span class="complete" style="display:none;">' + data + '</span>' +
                '<div style="margin-left:3px;"><a href="#" class="show-more">See More...</a></div>';
        }

        // Add a data attribute to the link to identify the column
        content = '<div data-column="' + columnId + '">' + (content != null ? content : "") + '</div>';
        return content;
    }

    $(document).on('click', '.show-more, .show-less', function(e) {
        e.preventDefault();
        var $container = $(this).closest('[data-column]');
        var $truncated = $container.find('.truncated');
        var $complete = $container.find('.complete');
        var $link = $container.find('.show-more, .show-less');

        if ($link.hasClass('show-more')) {
            $truncated.hide();
            $complete.show();
            $link.text('See Less...').removeClass('show-more').addClass('show-less');
        } else {
            $truncated.show();
            $complete.hide();
            $link.text('See More...').removeClass('show-less').addClass('show-more');
        }
    });
</script>
<!-- end -->