<?php
$this->load->view("layout/header");
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

// @maulik @30082024 ##userpersona
$isEditIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_edit'
));

$isDeleteAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_delete'
));
$isAddButtonAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_add'
));
$isMappingAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_mapping'
));
$isBulkUploadAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_bulkupload'
));
$isNotificationAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_notification'
));
$isStatusAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_status'
));
$isAssignSiteAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_site'
));
$isAssignPlantAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_plant'
));

// @maulik @05112024 ##userpersona
$isMFAAvailable = in_array($user_role, [2, 5, 7]) || $this->UserPersona->getAccessLevelData(array(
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
$showLogHistoryIcon = $this->user_role == 2 ? true : false; #2 = Company Admin

// @end@maulik

// $isMandatoryChangePassword = $this->UserPersona->getAccessLevelData(array(
//     "group_id" => $group_id,
//     "screen_slug" => 'man_digital_twin',
//     "access_level_slug" => 'man_digital_mandatory_change_password'
// ));
?>
<style type="text/css">
    #sample_1 th:nth-child(5) {
        min-width: 250px;
    }

    #sample_1 th:nth-child(3),
    #sample_1 th:nth-child(8) {
        min-width: 150px;
    }

    #sample_1 th:nth-child(4) {
        min-width: 200px;
    }

    #sample_1 th:nth-child(6),
    #sample_1 th:nth-child(7),
    #sample_1 th:nth-child(9),
    #sample_1 th:nth-child(10) {
        min-width: 100px;
    }

    .buttons-excel {
        margin-left: 10px;
    }

    th {
        text-transform: uppercase;
    }

    .control_icons {
        cursor: pointer;
    }

    /* @maulik@27092024 */
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
    }

    /* input.select2-search__field { width: auto !important; } */
    .hidden {
        visibility: hidden;
    }

    .dataTables_scroll {
        display: inline-grid;
    }

    input.select2-search__field:placeholder-shown {
        /* background-color: red !important; */
    }

    #userAddEditView{
        max-width: 100% !important;
        margin:0 !important;
        padding-left:15px;
        margin-top:10px !important;
        margin-bottom:10px !important;
    }
    #map-usermodel{
        max-width: 100% !important;
        margin:0 !important;
        padding-left:15px;
        margin-top:10px !important;
        margin-bottom:10px !important;
    }
    #maparea{
        max-width: 100% !important;
        margin:0 !important;
        padding-left:15px;
        margin-top:10px !important;
        margin-bottom:10px !important;
    }
    #maparea .modal-body {
        max-height: calc(85vh);
        overflow: auto;
    }

    .modal-content{
        margin-top: 5% !important;
    }

</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!-- @bhavesh@24032025 - module selection filter part -->
            <div class="col-md-3 pl-0 hidden md-filter" style="display: flex; position: absolute; margin-left: calc(16vw); maragin-top: -22px; z-index: 1;">
                <div class="form-group col-md-8 pl-0 mb-0 moduleSelect">
                    <!-- <label>Module</label> -->
                    <select class="name form-control" name="module[]" id="moduleSelect" style="width: 100%;" multiple="multiple">
                        <!-- <option value="">Select Module</option> -->
                        <?php foreach ($module_list as $module) : ?>
                            <option value="<?= $module->module_id; ?>"><?= $module->module_name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn btn-success" id="btnFilterModule" style="padding: 9px 30px;">Apply</button>
                </div>
            </div>
            <!-- @bhavesh@24032025 - End -->
            <table id="sample_1" class="table-bordered display hidden" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Modules</th>
                        <th>User Role</th>
                        <th>User type</th>
                        <th>Department</th>
                        <th>Designation</th> <!-- @maulik@13122024 ## add designation field -->
                        <th>Role Type</th> <!-- @maulik@13122024 ## add role type field -->
                        <th>DOJ</th> <!-- @maulik@13122024 ## add doj field -->
                        <th>Employee ID</th>
                        <th <?= $isStatusAvailable ? '' : 'style="background-color: lightgrey;"' ?>>Status</th>
                        <th <?= $isNotificationAvailable ? '' : 'style="background-color: lightgrey;"' ?>>Email Notification</th>
                        <th <?= $isNotificationAvailable ? '' : 'style="background-color: lightgrey;"' ?>>Push Notification</th>
                        <th>Password Reset</th><!--@gunjan@0312024 ##enable Mandatory Change Password -->
                        <!-- // @maulik @05112024 ##userpersona -->
                        <th <?= $isMFAAvailable ? '' : 'style="background-color: lightgrey;"' ?>>MFA</th> <!--@maulik@27092024 ##MFA-->
                        <th <?= $is90DaysPasswordAvailable ? '' : 'style="background-color: lightgrey;"' ?>>90 Days Password</th> <!--@gunjan@29102024 ##enable 90 days password update-->
                        <!-- //@kiran@25032025#ssoMultiEmail -->
                        <?php //if($user_role == 2):
                        ?>
                        <th>SSO Login</th>
                        <?php //endif;
                        ?>
                        <!-- End -->
                        <?php if (in_array($user_role, [2, 7])) { ?>
                            <th>Invite</th>
                        <?php } ?>
                    </tr>
                    </head>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="map-usermodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 90% !important; 0 auto !important;margin-top:7% !important;margin-bottom:0 !important;">
        <div class="modal-content" style="margin:0 !important; max-width: 100% !important;">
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
    <div class="modal-dialog modal-lg" role="document" style="max-width: 90% !important; 0 auto !important;margin-top:7% !important;margin-bottom:0 !important;">
        <div class="modal-content" style="margin:0 !important; max-width: 100% !important;">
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
    <div class="modal-dialog modal-lg" role="document" style="max-width: 90% !important; 0 auto !important;margin-top:7% !important;margin-bottom:0 !important;">
        <div class="modal-content" style="margin:0 !important; max-width: 100% !important;">
            <div class="modal-header">
                <h5 class="modal-title">
                    User Details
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
<div class="modal fade" id="qrCodeModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" style="width: 400px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Scan QR
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="userQrCodeDiv">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- end  -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<!-- @Nilesh@21012026# mobile responsive css  -->
<style>
    div.dt-buttons{
        right: 0 !important;
    }
    @media (max-width: 767px) {
        /* Make the DataTable Search bar full width on mobile */
        .dataTables_filter {
            text-align: left !important;
            width: 100%;
        }
        .dataTables_filter label {
            width: 100%;
            display: flex !important;
            align-items: center;
        }
        .dataTables_filter input {
            width: 100% !important;
            margin-left: 10px !important;
        }

        /* Stack the Excel button and Search bar */
        .dt-buttons {
            width: 100%;
            justify-content: center;
            display: block;
            float: left !important;
        }
        
        /* Ensure the table doesn't break the container */
        .dataTables_wrapper {
            overflow-x: auto;
        }

        .md-filter{
            position: relative !important;
            margin-left:0px !important;
            margin-top:8px !important;
        }

        #sample_1_wrapper{
            margin-top: 0px;
        }
        button.dt-button.buttons-excel{
            margin-left: 0;
            margin-bottom: 0.5rem !important;
        }
        div.dt-buttons{
            float: left !important;
            text-align: left !important;
        }
        .dropdown-menu.dropdown-menu-right{
            left: 100px !important;
        }
        #sample_1_filter img, #sample_2_filter img{
            margin-top:0px !important;
        }
    }
</style>
<!-- #end -->

<script type="text/javascript">
    //@kiran@26082026#authFlagsEmail - MFA, reset password, and SSO apply to email-based login only
    function hasValidUserEmail(email) {
        email = String(email || '').trim();
        return email !== '' && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function showAuthFlagEnableError(title, message, $toggle, previousState) {
        $toggle.prop('checked', !previousState);
        Swal.fire(title, message, 'error');
    }

    function handleAuthFlagAjaxResponse(data, $toggle, previousState, successMessage, errorTitle, refreshTable) {
        if (data && data.status === 'success') {
            if (refreshTable && $.fn.DataTable.isDataTable('#sample_1')) {
                $('#sample_1').DataTable().draw(false);
            }
            Swal.fire('Updated!', data.message || successMessage, 'success');
            return;
        }

        var errorMessage = (data && data.message) ? data.message : 'Unable to update status.';
        showAuthFlagEnableError(errorTitle, errorMessage, $toggle, previousState);
    }

    //@bhavesh@24032025 - no need of this
    $(document).ready(function() {
        //ajaxTableLoad();
        $("#moduleSelect").select2({
            placeholder: "Select Module", // Placeholder text
            allowClear: true
        });

        $('.hidden').css('visibility', 'visible'); // Show the select after initializing Select2
    });
    //function ajaxTableLoad(is_filter=null){
    
    //@gunjan@03122024 - emable mandatory change password
    // let isMandatoryChangePassword = `<?= $isMandatoryChangePassword ? true : false; ?>`;
    // @maulik @05112024 ##userpersona
   
    $(document).ready(function() {
        var csrf_name = '<?= $this->security->get_csrf_token_name(); ?>';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        let isMFAAvailable = `<?= $isMFAAvailable ? true : false; ?>`;
        let is90DaysPasswordAvailable = `<?= $is90DaysPasswordAvailable ? true : false; ?>`;
        var isStatusAvailable = `<?= $isStatusAvailable ? true : false; ?>`;
        var isNotificationAvailable = `<?= $isNotificationAvailable ? true : false; ?>`;

        $('#sample_1').DataTable().destroy();
        var table = $('#sample_1').DataTable({
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        //columns: ':lt(12)', // Export first 11 columns (ID, Name, Email, Modules, User Role, User Type, Designation, Role Type, DOJ, Employee ID, Status)
                        //columns: ':gt(11)', // Export all columns except the first 11 (ID, Name, Email, Modules, User Role, User Type, Designation, Role Type, DOJ, Employee ID, Status)
                        columns: [0, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11], // Export all columns
                        //columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                        //columns: [0, 1, 3] // Only export columns at index 0, 1, and 3
                        format: {
                            body: function(data, row, column, node) {
                                var table = $.fn.dataTable.Api('#sample_1');
                                var rowData = table.row($(node).closest('tr')).data();

                                // Get the actual DOM node instead of HTML string
                                var cellContent = $(node).text().trim();

                                // Check switch state
                                if (column === 10) {
                                    if (rowData && rowData.user_status == 0) {
                                        return cellContent + ' Active '; // Append 'Active' if switch is checked    
                                    }
                                    return cellContent + ' Disabled '; // Append 'Active' if switch is checked
                                }
                                return cellContent;
                            }
                        }
                    },
                },
            ],
            "language": {
                "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 50,
            initComplete: function() {
                <?php if ($isAddButtonAvailable) : ?>
                    $("div.dt-buttons").append(
                    '<button type="button" class="btn btn-white mb-2 mr-2" id="btnAddUser"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Create User</button>'
                );
                <?php endif; ?>

                <?php if ($isBulkUploadAvailable) : ?>
                    $("div.dt-buttons").append(
                        '<a href="<?= site_url(); ?>admin/user/csv_upload" class="btn btn-white mb-2" ><img src="<?= site_url(); ?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</a>'
                    );
                <?php endif; ?>
            },
            "drawCallback": function(settings) {
                // $(".user_status_change").bootstrapSwitch();
                /* $(".user_notification_email").bootstrapSwitch();
                $(".user_notification_push").bootstrapSwitch();*/

                //$(".mandatoryChangePassword_switch").bootstrapSwitch(); // @gunjan@29102024 ##mandatory change password
                //$(".mfa_switch").bootstrapSwitch(); // @maulik@27092024 ##MFA
                //$(".password_switch").bootstrapSwitch(); // @gunjan@29102024 ##MFA
                //$(".enable_sso_switch").bootstrapSwitch(); //@kiran@25032025#ssoMultiEmail
            },
            "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/digital-twin-new/users-filter',
                'data': function(data) {
                    //@bhavesh@24032025 - passing module id for filter.
                    var module_id = $('[name="module[]"]').val();
                    data.module = module_id;
                    data[csrf_name] = csrf_token;
                }
            },
            'deferRender': true,
            'columns': [{
                    data: 'user_id'
                },
                {
                    data: '',
                    class: 'text-center',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        let isEditIconAvailable = `<?= $isEditIconAvailable ? true : false; ?>`;
                        let isDeleteAvailable = `<?= $isDeleteAvailable ? true : false; ?>`;
                        let isMappingAvailable = `<?= $isMappingAvailable ? true : false; ?>`;
                        let isAssignSiteAvailable = `<?= $isAssignSiteAvailable ? true : false; ?>`;
                        let isAssignPlantAvailable = `<?= $isAssignPlantAvailable ? true : false; ?>`;
                        let showLogHistoryIcon = `<?= $showLogHistoryIcon ? true : false; ?>`;
                        var deletemsg = "'Are you sure want to delete?'";

                        if (isEditIconAvailable) {
                            //html_action +=  `<i rel="${detail.user_id}" class="flaticon-edit-1 editUserBtn control_icons" title="Edit"></i>`;
                            html_action += `<a class="dropdown-item editUserBtn" rel="${detail.user_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>`;
                        }
                        if (isMappingAvailable) {
                            //html_action += `<i class="fa fa-sitemap mapUser control_icons ml-2" rel="${detail.user_id}" style="font-size: 20px;cursor: pointer;color: black;" title="Machine Map"></i>`;
                            html_action += `<a class="dropdown-item mapUser" rel="${detail.user_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Map"> Map </a>`;
                        }
                        if (showLogHistoryIcon) {
                            //html_action +=  `<a target="_blank" href="<?= site_url('admin/digital-twin-new/show-log/') ?>${detail.user_id}"><i class="fa fa-history logHistoryBtn control_icons ml-2" title="Show User Log History" style="font-size: 20px;cursor: pointer;color: black;"></i></a>`;
                            html_action += `<a class="dropdown-item" target="_blank" href="<?= site_url('admin/digital-twin-new/show-log/') ?>${detail.user_id}"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Log" rel="${detail.user_id}" class="logHistoryBtn"> Log </a>`;
                        }
                        if (detail.user_qrcode && detail.user_qrcode_url) {
                            //html_action += `<a href="${detail.user_qrcode_url}" class=" ml-2" target="_blank" style="padding: 15px 10px 12px 0px;"><img src="${detail.user_qrcode_url}" width="39" style="margin-bottom:3%"></a>`;
                            //target="_blank" href="${detail.user_qrcode_url}"
                            html_action += `<a class="dropdown-item qrCode" rel="${detail.user_qrcode_url}" href="#"><img src="<?= site_url(); ?>assets/image_used/Qr.svg?>" alt="QR"> QR Details </a>`;
                        }
                        if (isAssignSiteAvailable) {
                            //html_action += `<button class="btn btn-secondary mapSitebtn" rel="${detail.user_id}">Assign Site</button>`;
                            html_action += `<a class="dropdown-item mapSitebtn" rel="${detail.user_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Tag.svg?>" alt="Assign Site"> Assign Site </a>`;
                        }
                        if (isAssignPlantAvailable) {
                            //html_action += `<button class="btn btn-secondary ml-2 mapPlantbtn" rel="${detail.user_id}">Assign Plant</button>`;
                            html_action += `<a class="dropdown-item mapPlantbtn" rel="${detail.user_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Add Plant"> Add Plant </a>`;
                        }
                        if (isDeleteAvailable) {
                            //html_action +=  `<a href="${site_url}admin/user/delete/${detail.user_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                            html_action += `<a class="dropdown-item" href="${site_url}admin/user/delete/${detail.user_id}" onclick="return confirm(${deletemsg})"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>`;
                        }

                        return '\
                            <div class="dropdown">\
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">\
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">\
                                </a>\
                                <div class="dropdown-menu dropdown-menu-right">\
                                    ' + html_action + '\
                                </div>\
                            </div>\
                        ';
                    },
                },
                //End Action Column
                {
                    data: 'name'
                },
                {
                    data: 'email'
                },
                // @maulik@28102024 - ## seemore user module
                {
                    data: 'user_modules_name',
                    render: function(data, type, row) {
                        return renderContent(data, 'user_modules_name');
                    }
                },
                // end
                {
                    data: 'user_role_name'
                },
                {
                    data: 'user_type'
                },
                {
                    data: 'department'
                },
                {
                    data: 'user_designation'
                }, // @maulik@13122024 ## add designation field
                {
                    data: 'role_type'
                }, // @maulik@13122024 ## add role type field
                { // @maulik@13122024 ## add doj field
                    // data: 'date_of_joining' 
                    data: '',
                    render: function(data, type, detail, meta) {
                        if (detail.date_of_joining != null) {
                            return moment(detail.date_of_joining).format('DD/MM/YYYY');
                        } else {
                            return '';
                        }
                    }
                },
                {
                    data: 'employee_id'
                },
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.user_status == 0 ? 'checked' : '';
                        // @maulik @30082024 ##userpersona
                        var disabledAttr = isStatusAvailable ? '' : 'disabled';
                        var greyStyle = isStatusAvailable ? '' : 'style="background-color: lightgrey;"';
                        // @maulik@23-09-2024 ##statustext - show status label
                        var statusLabel = detail.user_status == 0 ? 'Active' : 'Disabled';
                        // return `<input type="checkbox" value="${detail.user_status}" ${is_checkd} onclick="user_status_change(this);" id="user_status_change" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_status_change">`;
                        /*return `
                            <div style='display:flex;' class="status-wrapper" rel="${detail.user_id}">
                                <input type="checkbox" value="${detail.user_status}" ${is_checkd} 
                                onclick="user_status_change(this);" id="user_status_change_${detail.user_id}" 
                                style="width:18px;height:18px;" rel="${detail.user_id}" 
                                name="user_status_change" ${disabledAttr} ${greyStyle}> 
                                <label style='margin-left:5px;' id="statusLabel_${detail.user_id}">(${statusLabel})</label>
                            </div>`;*/

                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input type="checkbox" class="user_status_change" name="user_status_change" rel="${detail.user_id}" ${is_checkd} ${disabledAttr}>
                                            <span></span>
                                        </label>
                                    </span>`;
                    },
                },
                {
                    data: '',
                    //class:'text-center',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.is_email_notification == 1 ? 'checked' : '';
                        // @maulik @30082024 ##userpersona
                        var disabledAttr = isNotificationAvailable ? '' : 'disabled';
                        var greyStyle = isNotificationAvailable ? '' : 'style="background-color: lightgrey;"';
                        //return `<input type="checkbox" value="${detail.is_email_notification}" ${is_checkd} onclick="user_notification_email(this);" id="user_notification_email" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_notification_email" ${disabledAttr} ${greyStyle}>`;
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input type="checkbox" class="user_notification_email" name="user_notification_email" rel="${detail.user_id}" ${is_checkd} ${disabledAttr}>
                                            <span></span>
                                        </label>
                                    </span>`;

                        /*return `<input data-switch="true" class="user_notification_email make-switch" rel="${detail.user_id}" type="checkbox" data-on-text="Enable" data-off-text="Disable" ${is_checkd} data-on-color="brand" >`;*/
                    },
                },
                {
                    data: '',
                    //class:'text-center',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.is_push_notification == 1 ? 'checked' : '';
                        // @maulik @30082024 ##userpersona
                        var disabledAttr = isNotificationAvailable ? '' : 'disabled';
                        var greyStyle = isNotificationAvailable ? '' : 'style="background-color: lightgrey;"';
                        //return `<input type="checkbox" value="${detail.is_push_notification}" ${is_checkd} onclick="user_notification_push(this);" id="user_notification_push" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_notification_push" ${disabledAttr} ${greyStyle}>`;
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input type="checkbox" class="user_notification_push" name="user_notification_push" rel="${detail.user_id}" ${is_checkd} ${disabledAttr}>
                                            <span></span>
                                        </label>
                                    </span>`;

                        /*return `<input data-switch="true" class="user_notification_push make-switch" rel="${detail.user_id}" type="checkbox" data-on-text="Enable" data-off-text="Disable" ${is_checkd} data-on-color="brand" >`;*/
                    },
                },

                // @gunjan @03122024 ##Mandatory Change Password
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.is_new_password == 1 ? 'checked' : '';
                        var hasEmail = hasValidUserEmail(detail.email);
                        var disabledAttr = hasEmail ? '' : 'disabled';
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="mandatoryChangePassword_switch" name="" rel="${detail.user_id}" data-email="${detail.email || ''}" ${is_checkd} ${disabledAttr}>
                                        <span></span>
                                    </label>
                                </span>`;
                    },
                },

                // @maulik @27092024 ##MFA
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.enable_mfa == 1 ? 'checked' : '';
                        // @maulik @05112024 ##userpersona
                        var hasEmail = hasValidUserEmail(detail.email);
                        var disabledAttr = (isMFAAvailable && hasEmail) ? '' : 'disabled';
                        var greyStyle = isMFAAvailable ? '' : 'style="background-color: lightgrey;"';
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="mfa_switch" name="" rel="${detail.user_id}" data-mobile="${detail.mobile_number || ''}" data-email="${detail.email || ''}" ${is_checkd} ${disabledAttr}>
                                        <span></span>
                                    </label>
                                </span>`;
                    },
                },

                // @gunjan @27092024 ##90 days password policy
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.enable_password == 1 ? 'checked' : '';
                        // @maulik @05112024 ##userpersona
                        var hasEmail = hasValidUserEmail(detail.email);
                        var disabledAttr = (is90DaysPasswordAvailable && hasEmail) ? '' : 'disabled';
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="password_switch" name="" rel="${detail.user_id}" data-email="${detail.email || ''}" ${is_checkd} ${disabledAttr}>
                                        <span></span>
                                    </label>
                                </span>`;
                    },
                },

                //@kiran@25032025#ssoMultiEmail
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        let is_checked = detail.enable_sso == 1 ? 'checked' : '';
                        var hasEmail = hasValidUserEmail(detail.email);
                        var disabledAttr = hasEmail ? '' : 'disabled';
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="enable_sso_switch" name="" rel="${detail.user_id}" data-email="${detail.email || ''}" ${is_checked} ${disabledAttr}>
                                        <span></span>
                                    </label>
                                </span>`;

                    },
                },
                //End@kiran
                {
                    data: '',
                    visible: <?= in_array($user_role, [2, 7]) ? 'true' : 'false'; ?>,
                    class: 'text-center',
                    render: function(data, type, detail, meta) {
                        return `<button class="btn btn-sm btn-success sendMailBtn" rel="${detail.user_id}" data-email="${detail.email}">Send Mail</button>`;
                    }
                }
            ]
        });

        // Remove sensitive columns based on role (MFA: company admin, normal admin, IT admin)
        <?php if (!in_array($user_role, [2, 5, 7])): ?>
            //unset($columns[3], $columns[4]);
            table.column(16).visible(false);
        <?php endif; ?>

        //@bhavesh24032025 - module filter apply button.
        $(document).on('click', '#btnFilterModule', function() {
            table.draw();
        });

    });
    

    $(document).on('click', '.sendMailBtn', function() {
        const userId = $(this).attr('rel');
        const userEmail = $(this).data('email');

        // Optional: Show modal, open form, or send AJAX
        if (confirm(`Do you want to send mail to ${userEmail}?`)) {
            $.ajax({
                url: site_url + 'admin/digital-twin-new/send-mail', // Update to your actual endpoint
                type: 'POST',
                data: {
                    user_id: userId
                },
                success: function(response) {
                    alert('Mail sent successfully!');
                },
                error: function() {
                    alert('Error sending mail.');
                }
            });
        }
    });

    // }


    /*$('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_email', function(e, state) {*/
    // @maulik@06112024 - ## show confirmation popup while changing email notification status
    $(document).on('change', '.user_notification_email', function(e) {
        //var status = document.getElementById("user_notification_email").checked; //console.log("hii");
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var user_id = $this.attr("rel");
        var status_state = e.target.checked;
        var status = status_state == true ? true : false;
        var type = "email";
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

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
                    url: site_url + 'admin/user/UserController/userNotificationStatusChange',
                    data: {
                        status: status,
                        id: user_id,
                        type: type,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        Swal.fire(
                            'Success!',
                            'Email notification status has been updated.',
                            'success'
                        );
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !status_state);
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the email notification status.',
                            'error'
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                $this.prop("checked", !status_state);
            }
        });
    })
    /*});*/

    /*$('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_push', function(e, state) {*/
    // @maulik@06112024 - ## show confirmation popup while changing push notification status
    $(document).on('change', '.user_notification_push', function(e) {
        //var status = document.getElementById("user_notification_push").checked; 
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var user_id = $this.attr("rel");
        var status_state = e.target.checked;
        var status = status_state == true ? true : false;
        var type = "push";
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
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
                    url: site_url + 'admin/user/UserController/userNotificationStatusChange',
                    data: {
                        status: status,
                        id: user_id,
                        type: type,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        Swal.fire(
                            'Success!',
                            'Push notification status has been updated.',
                            'success'
                        );
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !status_state);
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the push notification status.',
                            'error'
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                $this.prop("checked", !status_state);
            }
        });
    })
    /*});*/

    // @maulik@27092024 - ##show confirmation alert while changeing user status
    $(document).on('change', '.user_status_change', function(e) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var user_id = $this.attr("rel");
        var status_state = e.target.checked;
        var status = status_state == true ? 'Enable' : 'Disable';
        var newStatusLabel = status == true ? '(Active)' : '(Disabled)';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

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
                    data: {
                        status: status,
                        user_id: user_id,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        // Update status label
                        //$("#statusLabel_" + user_id).text(newStatusLabel);
                        Swal.fire(
                            'Updated!',
                            'User status has been updated.',
                            'success'
                        );
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !status_state);
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the user status.',
                            'error'
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                $this.prop("checked", !status_state);
            }
        });
    })


    /*$('#sample_1').on('click', '#user_status_change', function(e, state) {*/
    function user_status_change_27092024(thisStatus) {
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
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/user/UserController/userStatusChange',
            data: {
                status: status,
                user_id: user_id,
                'csrf_token': csrf_token
            },
            success: function(data) {

            }
        });
    }
    /*});*/

    $(document).on("click", ".mapUser", function() {
        var user_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewUserController/userMapView',
            data: {
                user_id: user_id
            },
            success: function(data) {
                $(".user-mapassigndiv").html(data);
                $('#map-usermodel').modal('toggle');
            }
        });
    });

    $(document).on("click", ".mapSitebtn", function(e) {
        e.preventDefault();
        var user_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewUserController/userSiteMapView',
            data: {
                user_id
            },
            success: function(data) {
                $(".map-site-area").html(data);
                $('#mapSitearea').modal('toggle');
            }
        });
    });

    $(document).on("click", ".mapPlantbtn", function(e) {
        e.preventDefault();
        var user_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewUserController/userPlantMapView',
            data: {
                user_id
            },
            success: function(data) {
                $(".map-area").html(data);
                $('#maparea').modal('toggle');
            }
        });
    });

    $(document).on("click", "#btnAddUser", function(e) {
        e.preventDefault();
        addEditUser();
    });

    // $("#btnAddUser").on("click", function(e) {
    //     alert("create user click....");
    //     e.preventDefault();
    //     addEditUser();
    // });
    $(document).on("click", ".editUserBtn", function(e) {
        e.preventDefault();
        var user_id = $(this).attr("rel");
        addEditUser(user_id);
    });

    function addEditUser(user_id = null) {
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital-twin-new/users-add',
            data: {
                user_id
            },
            success: function(data) {
                $(".add-userdiv").html(data);
                $('#userAddEditView').modal('toggle');
            }
        });
    }

    // @maulik@27092024 - ##MFA  switchChange.bootstrapSwitch
    $(document).on('change', '.mfa_switch', function(e, state) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var mfa_status_state = e.target.checked; // Use the `state` parameter to determine the status
        var mfa_status = mfa_status_state == true ? 1 : 0;
        var user_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var mobileNumber = String($this.data('mobile') || '').replace(/\D/g, '');
        var emailId = String($this.data('email') || '').trim();

        if (mfa_status === 1 && !hasValidUserEmail(emailId)) {
            showAuthFlagEnableError(
                'Cannot enable MFA',
                'Email ID is not added for this user. Please add a valid email address before enabling MFA.',
                $this,
                mfa_status_state
            );
            return;
        }

        if (mfa_status === 1 && !mobileNumber) {
            showAuthFlagEnableError(
                'Cannot enable MFA',
                'Mobile number is not added for this user. Please add a mobile number before enabling MFA.',
                $this,
                mfa_status_state
            );
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to change MFA status for all accounts with this email ID?",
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
                    dataType: 'json',
                    data: {
                        mfa_status: mfa_status,
                        user_id: user_id,
                        email: emailId,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        handleAuthFlagAjaxResponse(
                            data,
                            $this,
                            mfa_status_state,
                            'MFA status has been updated.',
                            'Cannot enable MFA',
                            true
                        );
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON || {};
                        showAuthFlagEnableError(
                            'Error!',
                            response.message || 'An unexpected error occurred.',
                            $this,
                            mfa_status_state
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                //$this.bootstrapSwitch('state', !state, true);
                $this.prop('checked', !mfa_status_state);
            }
        });
    });

    // @gunjan@29102024 - ##90 days password    switchChange.bootstrapSwitch
    $(document).on('change', '.password_switch', function(e, state) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var password_status_state = e.target.checked; // Use the `state` parameter to determine the status
        var password_status = password_status_state == true ? 1 : 0;
        var user_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var emailId = String($this.data('email') || '').trim();

        if (password_status === 1 && !hasValidUserEmail(emailId)) {
            showAuthFlagEnableError(
                'Cannot enable 90 days password',
                'Email ID is not added for this user. Please add a valid email address before enabling 90 days password.',
                $this,
                password_status_state
            );
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to change 90 days password status for all accounts with this email ID?",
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
                    dataType: 'json',
                    data: {
                        password_status: password_status,
                        user_id: user_id,
                        email: emailId,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        handleAuthFlagAjaxResponse(
                            data,
                            $this,
                            password_status_state,
                            '90 Days Password status has been updated.',
                            'Cannot enable 90 days password',
                            true
                        );
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON || {};
                        showAuthFlagEnableError(
                            'Error!',
                            response.message || 'An unexpected error occurred.',
                            $this,
                            password_status_state
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                //$this.bootstrapSwitch('state', !state, true);
                $this.prop('checked', !password_status_state);
            }
        });
    });
    //@end

    // @gunjan@03122024 - ##mandatory change  password  switchChange.bootstrapSwitch
    $(document).on('change', '.mandatoryChangePassword_switch', function(e, state) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var password_status_state = e.target.checked; // Use the `state` parameter to determine the status
        var password_status = password_status_state == true ? 1 : 0;
        var user_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var emailId = String($this.data('email') || '').trim();

        if (password_status === 1 && !hasValidUserEmail(emailId)) {
            showAuthFlagEnableError(
                'Cannot enable reset password',
                'Email ID is not added for this user. Please add a valid email address before enabling reset password.',
                $this,
                password_status_state
            );
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to change reset password status for all accounts with this email ID?",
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
                    dataType: 'json',
                    data: {
                        password_status: password_status,
                        user_id: user_id,
                        email: emailId,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        handleAuthFlagAjaxResponse(
                            data,
                            $this,
                            password_status_state,
                            'Mandatory change password status has been updated.',
                            'Cannot enable reset password',
                            true
                        );
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON || {};
                        showAuthFlagEnableError(
                            'Error!',
                            response.message || 'An unexpected error occurred.',
                            $this,
                            password_status_state
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                //$this.bootstrapSwitch('state', !state, true);
                $this.prop('checked', !password_status_state);
            }
        });
    });
    //@end

    //@kiran@25032025#ssoMultiEmail  switchChange.bootstrapSwitch
    $(document).on('change', '.enable_sso_switch', function(e, state) {
        var $this = $(this);
        var enable_sso_state = e.target.checked;
        enable_sso = enable_sso_state == true ? 1 : 0;
        var user_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var emailId = String($this.data('email') || '').trim();

        if (enable_sso === 1 && !hasValidUserEmail(emailId)) {
            showAuthFlagEnableError(
                'Cannot enable SSO',
                'Email ID is not added for this user. Please add a valid email address before enabling SSO.',
                $this,
                enable_sso_state
            );
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure you want to change SSO login status for all accounts with this email ID? If enabled, the user will not be able to log in using an ID and password.",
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
                    dataType: 'json',
                    data: {
                        enable_sso: enable_sso,
                        user_id: user_id,
                        email: emailId,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        handleAuthFlagAjaxResponse(
                            data,
                            $this,
                            enable_sso_state,
                            'SSO login status has been changed.',
                            'Cannot enable SSO',
                            true
                        );
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON || {};
                        showAuthFlagEnableError(
                            'Error!',
                            response.message || 'An unexpected error occurred.',
                            $this,
                            enable_sso_state
                        );
                    }
                });
            } else {
                //$this.bootstrapSwitch('state', !state, true);
                $this.prop('checked', !enable_sso_state);
            }
        });
    });
    //end

    //@bhavesh-22052205 - Qrcode display in modal
    $(document).on("click", ".qrCode", function() {
        var userQr = $(this).attr("rel");
        $(".userQrCodeDiv").html('<img src="' + userQr + '" alt="QR code" style="width:100%" />');
        $('#qrCodeModel').modal('toggle');
    });

    // Use Select2's event to ensure the container exists
    $('#moduleSelect').on('select2:select', function() {
        var height = $(".select2-container").height();
        height = height ? height - 38.5 : 0; // Fallback to 0 if height is not defined
        //console.log("Height when selected:", height);
        // Move dataTable container to avoid overlapping with Select2
        $(".dataTables_scroll").css("margin-top", height + "px");

    });
    $('#moduleSelect').on('select2:unselect', function() {
        var height = $(".select2-container").height();
        height = height ? height - 38.5 : 0; // Fallback to 0 if height is not defined
        //console.log("Height when remove:", height);
        // Move dataTable container to avoid overlapping with Select2
        $(".dataTables_scroll").css("margin-top", height + "px");
        // Reset padding-left for search field
        $(".select2-search__field").css("padding-left", 10 + "px");
    });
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