<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    span.removeURL { margin-top: 30px; display: inline-block; cursor: pointer; }
    .removeURL i{ font-size: 20px; }
    div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table.dataTable.no-footer { border-bottom: none !important;}
    .select2-container--default .select2-selection--single .select2-selection__rendered{ padding: 10px 9px;}
    .external-report-field-error {
        display: block;
        width: 100%;
        margin-top: 4px;
        color: #E74C68;
        font-size: 12px;
        font-weight: 600;
    }
    #assignXreportUsersModal .sf-user-note {
        margin-bottom: 16px;
    }
    #assignXreportUsersModal .assign-xreport-status {
        display: none;
        margin-top: 12px;
        font-size: 13px;
        font-weight: 600;
    }
    #assignXreportUsersModal .assign-xreport-status.is-error {
        display: block;
        color: #b91c1c;
    }
    #assignXreportUsersModal .assign-xreport-status.is-ok {
        display: block;
        color: #047857;
    }
    #assignXreportUsersModal .assign-xreport-status.is-info {
        display: block;
        color: #64748b;
        font-weight: 500;
    }
</style>
<div class="m-content">
    <?php $this->load->view('company/externla_reports/report_header'); ?>
    <!-- <div class="row">
        <div class="col-md-12"> -->
            <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text"> Link External Reports </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/company/ExternalReportController/externalReportStore');?>" id="module_url_forms" enctype="multipart/form-data">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <div class="m-portlet__body">
                            <input type="hidden" name="report_id" value="<?= $report_id; ?>">
                            <div class="row">
                                <!-- #maulik#27-03-2024 hide module selecting dropdown in edit mode when module_id is 0 -->
                                <?php if (($edit_data->report_id && $edit_data->module_id != 0) || (!$report_id)) : ?>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="url" class="form-label">
                                                Select Module (Map only for Reports)
                                            </label>
                                            <select class="form-control module_names" style="width: 100%" name="module_id">
                                                <option value="">No Module</option>
                                                <?php
                                                foreach ($modules_data as $key => $value) {
                                                ?>
                                                
                                                    <option <?= ($report_id) ? ($module_id == $value->module_id ? "selected" : "") : ""; ?> value="<?= $value->module_id; ?>"><?= $value->module_name; ?></option>
                                                    <!-- <option value="<?= $value->module_id; ?>"><?= $value->module_name; ?></option> -->
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <!-- End -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="title" class="form-label"> Report Title </label>
                                        <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->report_title : ''; ?>" name="report_title" required="" placeholder="Enter Report Title">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="url" class="form-label"> Report URL </label>
                                        <input class="form-control m-input" type="text" value="<?= $edit_data ? $edit_data->report_url : ''; ?>" name="report_url" placeholder="Enter Report Url" required="">
                                    </div>
                                </div>
                            </div>
                            <!-- #Maulik#26-March-2024 display linked external report in new tab-->
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group" style="padding-top: 15px;">
                                        
                                        <!-- <input type="checkbox" class="checkbox" name="is_display_in_new_tab" <?= $edit_data->is_display_in_new_tab == 1 ? 'checked' : ''; ?> value="1">&nbsp;<span title="This flag used to open report in new tab">Display In New Tab</span> &emsp; -->
                                        
                                        <!-- @kiran@24092024#boldreportindfos - Display bold report in dfos -->
                                        <input type="radio" class="radio checkbox" name="is_display_in_new_tab" <?= ($edit_data->is_display_in_new_tab == 1 || $edit_data->is_display_in_new_tab == 0) ? 'checked' : ''; ?> value="1" >&nbsp;<span title="This flag is used to open report with login.">Open with login</span> &emsp;
                                        
                                        <input type="radio" class="radio checkbox" name="is_display_in_new_tab" <?= $edit_data->is_display_in_new_tab == 2 ? 'checked' : ''; ?> value="2" <?=!$edit_data ? 'checked' : '';?>>&nbsp;<span title="This flag is used to open the bold report in DFOS. It will open the bold report in the DFOS URL, and for that, the user does not have to log in to the bold report.">Open without login</span> &emsp;
                                        <!-- End -->
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="Submit" class="btn btn-success"> Submit </button>
                                        <button type="button" onclick="window.location.href='<?=site_url('admin/external/report/add?module_id=' . $module_id);?>'" class="btn btn-secondary">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </form>
                </div>
            </div>
        <!-- </div>
    </div> -->
    <div class="m-portlet m-portlet--mobile report_data" id="table_data">
        <div class="m-portlet__body">
            <div class="table-responsive">
                <div class="col-md-4 pl-0 hidden filter-div" style="display: flex; position: absolute; margin-left: calc(16vw); margin-top: 20px; z-index: 1;">
                    <div class="form-group col-md-8 pl-0 mb-0 moduleSelect">
                        <!-- <label for="url" class="form-label"> Select Module (Map only for Reports) </label> -->
                        <select class="form-control module_list" style="width: 100%" name="module_name">
                            <option value="">No Module</option>
                            <?php foreach ($modules_data as $key => $value) { ?>
                                <option <?= $module_id == $value->module_id ? "selected" : ""; ?> value="<?= $value->module_id; ?>"><?= $value->module_name; ?></option>
                            <?php } ?>
                        </select>
                    </div> 
                </div>
                <!-- end -->
                <!--begin: Datatable -->
                <table id="sample_1" class="table table-bordered display nowrap hidden resourceTbl" style="width:100%">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th title="Field #2">Report Name</th>
                            <th title="Field #2">Report URL</th>
                            <th title="Field #2">Linked Module</th>
                            <th title="Field #4">Display In</th> <!--@kiran@24092024#boldreportindfos-->
                            <th title="Field #2">CreatedAt</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($report_data)) {
                            $i = 0;
                            foreach ($report_data as $key => $row) {
                                $i++;
                        ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $row->report_title ?? ''; ?></td>
                                    <td style="word-wrap: break-word;"><?= $row->report_url; ?></td>
                                    <td><?php
                                        $linkedModuleName = '';
                                        if ($row->module_id != 0) {
                                            $this->db->where("module_id", $row->module_id);
                                            $res = $this->db->get('modules');
                                            $result = $res->result();
                                            $linkedModuleName = $result[0]->module_name;
                                            echo $linkedModuleName;
                                        }else{
                                            echo "NA";
                                        }?></td>
                                    <!-- @kiran@24092024#boldreportindfos -->
                                    <td>
                                        <?=$row->is_display_in_new_tab == 2 ? 'Open without login' : 'Open with login';?>
                                    </td>
                                    <!-- End -->
                                    <td><?=date("d-m-Y H:i:s",strtotime($row->created_at));?></td>
                                    <td>
                                        <div class="dropdown">
                                            <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                                <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="<?=site_url();?>admin/external/report/add?report_id=<?=$row->report_id;?>" title="Edit" class="dropdown-item"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                                <?php if ((int) $user_role === 2 && (int) $row->module_id !== 0) : ?>
                                                    <a href="#" title="Assign Users" class="dropdown-item assign-xreport-users" data-report-id="<?= (int) $row->report_id; ?>" data-report-title="<?= htmlspecialchars((string) $row->report_title, ENT_QUOTES, 'UTF-8'); ?>" data-module-name="<?= htmlspecialchars((string) $linkedModuleName, ENT_QUOTES, 'UTF-8'); ?>"><i class="fa fa-user" aria-hidden="true"></i> Assign Users </a>
                                                <?php endif; ?>
                                                <a href="<?=site_url('admin/company/ExternalReportController/externalReportDelete');?>?id=<?=$row->report_id;?>&type=delete" title="Delete" class="dropdown-item delete-group" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                            </div>
                                        </div>
                                        <!-- <a href="<?=site_url();?>admin/external/report/add?report_id=<?=$row->report_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
                                        <a href="<?=site_url('admin/company/ExternalReportController/externalReportDelete');?>?id=<?=$row->report_id;?>&type=delete" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a> -->
                                    </td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <!--end: Datatable -->
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<div class="modal fade sf-user-modal" id="assignXreportUsersModal" role="dialog" aria-labelledby="assignXreportUsersTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content sf-user-modal__content">
            <div class="modal-header sf-user-modal__header">
                <div class="sf-user-modal__header-inner">
                    <div class="sf-user-modal__icon">
                        <img src="<?= site_url(); ?>assets/image_used/Manage.svg" width="22" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-user-modal__title" id="assignXreportUsersTitle">Assign Users</h3>
                        <p class="sf-user-modal__subtitle" id="assignXreportUsersReport"></p>
                    </div>
                </div>
                <button type="button" class="close sf-user-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sf-user-modal__body">
                <form class="sf-user-assign-form" id="assignXreportUsersForm" onsubmit="return false;">
                    <div class="m-portlet__body">
                        <div class="sf-user-note" id="assignXreportUsersModule"></div>
                        <div class="sf-user-select-card">
                            <div class="sf-user-select-card__head">
                                <label class="clone-text mb-0" for="assignXreportUsersSelect">Select User</label>
                                <div class="fm_select_all_user">
                                    <div class="m-checkbox-list">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" id="assignXreportUsersAll">
                                            <span></span>
                                            Select All
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <select class="form-control m-select2" id="assignXreportUsersSelect" multiple style="width: 100%;"></select>
                            <div class="assign-xreport-status" id="assignXreportUsersMessage" role="alert"></div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="sf-user-modal__footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-success sf-user-submit-btn" id="assignXreportUsersSave">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
        margin-top:4px !important;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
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
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
	button.dt-button.buttons-excel{
		margin-left:0 !important;
	}

    .filter-div{
        display: contents !important;
    }
}
</style>
<!-- @end -->
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        "bSort":false,
        "ordering": false,
        dom: 'fBrtlip',
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                }
            },
        ],
		"language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        // "drawCallback": function( settings ) {
        // $(".company_status_change").bootstrapSwitch();
        // },
        aoColumnDefs: [
            {
            bSortable: false,
            aTargets: [ -1 ]
        }
        ]
    });
</script>
<script type="text/javascript">
    $('.module_list').select2();
    $('.module_names').select2(); // @maulik@18122024 ## initialize new dropdown

    // $(".module_list").on("change", function (e) {
    //     let module_id = $(this).find(":selected").val();
    //     let id = $('.report_data').attr('id');

    //     $.ajax({
    //         type: 'GET',
    //         url: site_url + "admin/company/ExternalReportController/addExternalReports",
    //         data: { module_id: module_id }, // Send module_id as part of the request
    //         success: function (data) {
    //             // Assuming `data` contains the HTML or JSON response
    //             $('#table_data').html(data); // Update table content dynamically
    //             $('html, body').animate({
    //                 scrollTop: $('#table_data').offset().top
    //             }, 500); // Scroll to the table after updating
    //         },
    //         error: function (xhr) {
    //             console.error("Error fetching data:", xhr.responseText);
    //         }
    //     });
    // });
    function externalReportValueIsBlank($field) {
        return $.trim($field.val() || '') === '';
    }

    function clearExternalReportError($field) {
        $field.next('.external-report-field-error').remove();
    }

    function showExternalReportError($field, message) {
        clearExternalReportError($field);
        $field.after('<div class="external-report-field-error"></div>');
        $field.next('.external-report-field-error').text(message);
    }

    $('#module_url_forms').on('submit', function (e) {
        var checks = [
            { field: $('#module_url_forms input[name="report_title"]'), message: 'Please enter Report Title.' },
            { field: $('#module_url_forms input[name="report_url"]'), message: 'Please enter Report URL.' }
        ];
        var missing = false;
        checks.forEach(function (item) {
            if (externalReportValueIsBlank(item.field)) {
                showExternalReportError(item.field, item.message);
                missing = true;
                return;
            }
            clearExternalReportError(item.field);
        });
        if (missing) {
            e.preventDefault();
        }
    });

    $('#module_url_forms').on('input', 'input[name="report_title"], input[name="report_url"]', function () {
        if (!externalReportValueIsBlank($(this))) {
            clearExternalReportError($(this));
        }
    });

    $(".module_list").on("change",function(e){
        let module_id = $(this).find(":selected").val();
        let id = $('.report_data').attr('id');
        // console.log(id)
        // $.ajax({
        //     type: 'get',
        //     url: site_url+"admin/company/ExternalReportController/addExternalReports",
        //     data: {module_id:module_id},
        //     success: function (data) {
        //         window.location.reload();
        //         // $('#sample_1').DataTable().draw();
        //     }
        // });
        window.location.href = site_url+"admin/external/report/add?module_id="+module_id+"#"+id;
    });
    
</script>

<script>
$(document).ready(function () {
    var assignReportId = 0;
    var assignCsrfName = <?= json_encode($this->security->get_csrf_token_name()); ?>;
    var assignCsrfHash = <?= json_encode($this->security->get_csrf_hash()); ?>;

    function assignMessage(text, state) {
        var $box = $('#assignXreportUsersMessage');
        $box.removeClass('is-error is-ok is-info');
        if (!text) {
            $box.hide().text('');
            return;
        }
        $box.addClass(state === 'error' ? 'is-error' : (state === 'ok' ? 'is-ok' : 'is-info')).text(text).show();
    }

    function assignUserSelect() {
        return $('#assignXreportUsersSelect');
    }

    function resetAssignSelect() {
        var $select = assignUserSelect();
        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }
        $select.empty();
    }

    function initAssignSelect() {
        assignUserSelect().select2({
            width: '100%',
            placeholder: 'Search and select users',
            closeOnSelect: false,
            dropdownParent: $('#assignXreportUsersModal .sf-user-select-card')
        });
    }

    function renderAssignUsers(users) {
        var $select = assignUserSelect();
        var selected = [];
        resetAssignSelect();
        users.forEach(function (user) {
            var $option = $('<option></option>').val(user.user_id).text(user.name);
            if (user.checked) {
                $option.prop('selected', true);
                selected.push(String(user.user_id));
            }
            $select.append($option);
        });
        initAssignSelect();
        $select.val(selected).trigger('change');
        $('#assignXreportUsersAll').prop('checked', users.length > 0 && selected.length === users.length);
    }

    function selectedAssignUserIds() {
        return (assignUserSelect().val() || []).join(',');
    }

    function showAssignReport(reportTitle, moduleName) {
        $('#assignXreportUsersReport').text(reportTitle ? 'Select users for ' + reportTitle : 'Select users to assign to this report');
        $('#assignXreportUsersModule').text(moduleName ? 'Users shown here belong to the linked module ' + moduleName + '.' : '');
    }

    function loadAssignUsers(reportId, reportTitle, moduleName) {
        assignReportId = reportId;
        showAssignReport(reportTitle, moduleName);
        resetAssignSelect();
        initAssignSelect();
        $('#assignXreportUsersAll').prop('checked', false);
        $('#assignXreportUsersSave').prop('disabled', true);
        assignMessage('Loading users from xreport...', 'info');
        $('#assignXreportUsersModal').modal('show');
        $.ajax({
            type: 'GET',
            url: site_url + 'admin/company/ExternalReportController/externalReportAssignData',
            dataType: 'json',
            data: { report_id: reportId },
            success: function (data) {
                if (!data || data.status !== 'success') {
                    resetAssignSelect();
                    assignMessage((data && data.message) ? data.message : 'Users could not be loaded from xreport.', 'error');
                    return;
                }
                showAssignReport(data.report_title || reportTitle, data.module_name || moduleName);
                renderAssignUsers(data.users || []);
                if (!data.users || !data.users.length) {
                    assignMessage('No active users are assigned to this module.', 'info');
                    return;
                }
                if (data.message) {
                    assignMessage(data.message, 'info');
                    $('#assignXreportUsersSave').prop('disabled', true);
                    return;
                }
                assignMessage('', 'info');
                $('#assignXreportUsersSave').prop('disabled', false);
            },
            error: function (xhr) {
                resetAssignSelect();
                var message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Users could not be loaded from xreport.';
                assignMessage(message, 'error');
            }
        });
    }

    $(document).on('click', '.assign-xreport-users', function (e) {
        e.preventDefault();
        loadAssignUsers($(this).data('report-id'), $(this).data('report-title'), $(this).data('module-name'));
    });

    $('#assignXreportUsersAll').on('change', function () {
        var $select = assignUserSelect();
        if ($(this).prop('checked')) {
            var all = [];
            $select.find('option').each(function () {
                all.push($(this).val());
            });
            $select.val(all).trigger('change');
            return;
        }
        $select.val(null).trigger('change');
    });

    assignUserSelect().on('change', function () {
        var total = $(this).find('option').length;
        var chosen = ($(this).val() || []).length;
        $('#assignXreportUsersAll').prop('checked', total > 0 && chosen === total);
    });

    $('#assignXreportUsersSave').on('click', function () {
        var $button = $(this);
        var payload = { report_id: assignReportId, user_ids: selectedAssignUserIds() };
        payload[assignCsrfName] = assignCsrfHash;
        $button.prop('disabled', true);
        assignMessage('', false);
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/company/ExternalReportController/externalReportAssignSave',
            dataType: 'json',
            data: payload,
            success: function (data) {
                var warnings = data && data.warnings && data.warnings.length ? ' ' + data.warnings.join(' ') : '';
                var ok = data && data.status === 'success';
                assignMessage(((data && data.message) ? data.message : 'Users could not be updated.') + warnings, ok ? 'ok' : 'error');
                $button.prop('disabled', false);
            },
            error: function (xhr) {
                var data = xhr.responseJSON || {};
                var warnings = data.warnings && data.warnings.length ? ' ' + data.warnings.join(' ') : '';
                assignMessage((data.message ? data.message : 'Users could not be updated.') + warnings, 'error');
                $button.prop('disabled', false);
            }
        });
    });

    // Check if the URL contains the #table_data hash
    if (window.location.hash === "#table_data") {
        // Smooth scroll to the #table_data div
        const target = $('#table_data');
        if (target.length) { // Ensure the element exists
            $('html, body').animate({
                scrollTop: 400
            }, 500); // Adjust 500ms for the scrolling duration
        }
    }
});
</script>