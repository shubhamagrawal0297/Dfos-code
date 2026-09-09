<?php
$this->load->view("layout/header");
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

$isBulkUploadAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id"=>$group_id,
    "screen_slug"=>'machine_digital_twin',
    "access_level_slug"=>'machine_digital_twin_bulkupload'
));

?>
<style type="text/css">
    /* #sample_1 th:nth-child(2) {
        min-width: 250px;
    }

    #sample_1 th:nth-child(4) {
        min-width: 100px;
    } */

    .buttons-excel {
        margin-left: 10px;
    }

    th {
        /* text-transform: uppercase; */
    }

    .control_icons {
        cursor: pointer;
    }

    .resourceOperatorBtn {
        font-size: 20px;
    }

    table#sample_1>thead th#actionCol {
        max-width: 50px;
        min-width: 50px;
    }

    /* table#sample_1>thead th#mxwidcol {
        max-width: 450px;
        min-width: 450px;
    } */

    /* table#sample_1 > tbody td{ */
    /* max-width: 350px; */
    /* min-width: 50px; */
    /* } */

    /* CSS to make the header sticky and scrollable */
    .dataTables_wrapper {
        position: relative;
    }

    .dataTables_scroll {
        position: relative;
        overflow: auto;
    }

    .dataTables_scrollHead {
        /* position: sticky; */
        position: static !important;
        top: 0;
        z-index: 9999;
        /* background-color: white;  */
    }

    .dataTables_scrollBody {
        overflow: auto;
        /* height: 450px; */
        /* Adjust as needed */
    }

    .dataTable>thead {
        /* background: rgb(17, 28, 49) !important;
        color: white; */
    }
    .custom-file{
        max-width: 26px;
        margin-left: 7px;
        height: 26px;
    }
    .custom-file-control:lang(en):empty::after{
        content: none !important;
    }
    .custom-file-control:lang(en)::before{
        content: " " !important;
    }
    #file2{
        width: 25px !important;
        height: 25px;
        font-size: 9px;
    }
    .custom-file-control::before{
        /* color: #fff !important;
        background-color: #00a963 !important;
        border-color: #00a963 !important;
        border-radius: 4px !important;
        cursor: pointer !important; */
    }
    .custom-file-control {
        height:0; padding: 0; line-height: 0; border: none; border-radius: 0; background-color: #fff;
    }
    .custom-file-control::before { padding: 0; border: none;}
    .importIcon { position: absolute; left: -1px; top: -2px;}

    .rowCheckbox {
		transform: scale(1.5); /* Increase size */
		margin: 5px; /* Add some spacing */
	}
    div.dt-buttons{
        right: 310px !important;
    }
    .dataTables_wrapper .dataTables_filter input{
        width: calc(12vw) !important;
    }
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="col-md-3 pl-0 hidden md-filter mb-2" style="display: flex; position: absolute; margin-left: calc(15.5vw); maragin-top: -22px; z-index: 1;">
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
            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
                <thead>
                    <tr>
                        <th><label><input type="checkbox" class="checkAll rowCheckbox" rel="" /><span class="ml-1">ID</span></th>
                        <th id="actionCol">Action</th>
                        <th>QR </th>
                        <th>Name</th>
                        <th id="mxwidcol" data-sortable="true">Modules</th>
                        <!-- <th>Resource IP </th> -->
                        <th>Status</th>
                        <th>Show QR</th>
                        <th>Batch</th>
                        <th>IOT</th>
                        <th id="mxwidcol">IOT Compatibility</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="map-machinemodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map <?= $dylabels->resource_label; ?>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="machine-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="machineMetadata" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width:1000px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <?= $dylabels->resource_label; ?> Meta-Data
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="machine-metadata"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="machineBatchSetting" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width:1000px;">
        <div class="modal-content">
            <div class="machine-batch-data"></div>
        </div>
    </div>
</div>
<div class="modal fade" id="machineSettingRole" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width:1000px;">
        <div class="modal-content">
            <div class="machine-settings-data"></div>
        </div>
    </div>
</div>
<div class="modal fade" id="dashboardSettingModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <strong class="machine_name_dash"></strong> / Shift Dashboard Setting
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="machine-dashboard-setting-data"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="machineAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <?= $dylabels->resource_label; ?> Add/Edit
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="add-machinediv"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="table_activation_setting_model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <strong class="machine_name_table"></strong> / Table Activation Setting
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="machine-table-activation-setting-data"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="map-operatormachinemodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map <?= $dylabels->resource_label; ?> Operator
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="machine-operatorDiv">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="map-tagmodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map Tag
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="machine-tagDiv">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="qrCodeModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" style="width: 400px;" role="document">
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<!-- <script src="https://devn.dfos.co/app/assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script> -->
<!-- @Nilesh@22012026# mobile responsive css  -->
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
        .md-filter{
            position: relative !important;
            margin-left:0px !important;
            margin-top:8px !important;
        }
        .dataTables_wrapper .dataTables_filter input{
            width: 100% !important;
        }
        #sample_1_filter img, #sample_2_filter img{
            margin-top:0px !important;
        }
    }
</style>
<!-- #end -->
<script type="text/javascript">
    var user_role = '<?= $user_role; ?>';
    $("#moduleSelect").select2({
        placeholder: "Select Module", // Placeholder text
        allowClear: true
    });
    $(document).ready(function() {
        var csrf_name = '<?= $this->security->get_csrf_token_name(); ?>';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $('.hidden').css('visibility', 'visible');
        var offset_start = 0;
        var page_limit = 50;
        $('#sample_1').DataTable().destroy();
        var table = $('#sample_1').DataTable({
            //scrollY: '500px', /* Adjust as needed */
            //scrollX: true,
            //scrollCollapse: true,
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        //columns: ':lt(6)', // Export only the first 6 columns (ID, QR, Name, Modules, Status, Show QR)
                        //columns: ':gt(11)', // Export all columns except the first 11 (ID, Name, Email, Modules, User Role, User Type, Designation, Role Type, DOJ, Employee ID, Status)
                        columns: [0, 2, 3, 4, 5, 6], // Export all columns
                        //columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                        //columns: [0, 1, 3] // Only export columns at index 0, 1, and 3
                        format: {
                            body: function(data, row, column, node) {
                                var table = $.fn.dataTable.Api('#sample_1');
                                var rowData = table.row($(node).closest('tr')).data();
                                
                                // Get the actual DOM node instead of HTML string
                                var cellContent = $(node).text().trim();    
                                // Check switch state
                                if(column === 4) {
                                    if (rowData && rowData.location_status == 1) {
                                        return cellContent + ' Active '; // Append 'Active' if switch is checked    
                                    }    
                                    return cellContent + ' Disabled '; // Append 'Active' if switch is checked
                                }

                                if(column === 5) {
                                    if (rowData && rowData.is_showdetail_qrcode == 1) {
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
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 50,
            initComplete: function() {
            //  Append the QR button once the table initializes
                $("div.dt-buttons").append(
                    '<a href="javascript:void(0)" class="btn btn-white mb-2 mr-2" rel="0" data-id="50" id="qrcode-btn">' +
                    '<img src="' + site_url + 'assets/image_used/Group 1181.svg" width="16px" style="margin-right:8px;"> QR Code PDF</a>'
                );

                <?php if (!in_array($user_role, array(8))): ?>

                    $("div.dt-buttons").append(`<button type="button" class="btn btn-white mb-2 mr-2" id="btnAddMachine"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Add
                        <?= $dylabels->resource_label; ?></button>`);

                    $("div.dt-buttons").append(
                        '<a href="<?=site_url();?>admin/location/csv/add" class="btn btn-white mb-2 mr-2" ><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</a>'
                    );
                    <?php if ($company_id == 78) { ?>
                        $("div.dt-buttons").append(
                            '<a href="<?= site_url(); ?>admin/formviaform/report/machinehistory/list" class="btn btn-white mb-2 mr-2"><?= $dylabels->resource_label; ?> History Card</a>'
                        );
                    <?php } ?>
                <?php endif; ?>
            },
            "drawCallback": function( settings ) {
                page_limit = settings.oAjaxData.length;
                offset_start = settings.oAjaxData.start;
                if ($('#qrcode-btn').length) {
                    $('#qrcode-btn').attr('rel', offset_start).attr('data-id', page_limit);
                } else {
                    console.warn('QR Code button not found in DOM');
                }
            },
            "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/digital-twin-new/machines-filter',
                'data': function(data) {
                    //@Nilesh@12/11/2025 - passing module id for filter.
                    var module_id = $('[name="module[]"]').val();
                    data.module = module_id;
                    data[csrf_name] = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : csrf_token;
                }
            },
            'deferRender': true,
            'columns': [
                // {
                //     data: 'machine_id'
                // },
                // @Nilesh@14102025#- add checkbox to action column
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if (detail.machine_id) {
                                html_action += `<div class="d-flex"><input type="checkbox" class="rowCheckbox" rel="${detail.machine_id}" />`;
                        }
                        html_action += `<span class="ml-1">` + detail.machine_id + `</span>`;

                        html_action += `</div> `;

                        return html_action;
                    },
                },
                // end
                {
                    data: '',
                    visible: user_role == 8 ? false : true,
                    class:'text-center',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        let isEditIconAvailable = `<?=$isEditIconAvailable ? true : false;?>`;
                        let isDeleteAvailable = `<?=$isDeleteAvailable ? true : false;?>`;
                        let isMappingAvailable = `<?=$isMappingAvailable ? true : false;?>`;
                        let isAssignSiteAvailable = `<?=$isAssignSiteAvailable ? true : false;?>`;
                        let isAssignPlantAvailable = `<?=$isAssignPlantAvailable ? true : false;?>`;
                        let showLogHistoryIcon = `<?=$showLogHistoryIcon ? true : false;?>`;
                        var deletemsg = "'Are you sure want to delete?'";
                        var prm_msg = "'Are you sure want to create parameter to resource ?'";
                        
                        html_action += `<a class="dropdown-item editMachineBtn" rel="${detail.machine_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>`;
                        html_action += `<a class="dropdown-item mapMachine" rel="${detail.machine_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Machine Map"> Machine Map </a>`;
                        html_action += `<a class="dropdown-item resourceOperatorBtn" rel="${detail.machine_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Tag.svg?>" alt="Operator"> Operator </a>`;
                        html_action += `<a class="dropdown-item" href="${site_url}admin/location/additionalinfo/add?location_id=${detail.machine_id}"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Edit"> Add/Edit info </a>`;
                        html_action += `<a class="dropdown-item machineMetadata" rel="${detail.machine_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/3dcube.svg?>" alt="Meta Data"> Meta Data </a>`;
                        
                        if (detail.compatibility_status != 0 || detail.batch_compatible != 0) {
                            html_action += `<a class="dropdown-item" href="${site_url}admin/resource_allocation/lists/${detail.machine_id}" onclick="return confirm(${prm_msg})" title="Parameter"><img src="<?= site_url(); ?>assets/image_used/arrow-square-up.svg?>">Parameter</a>`;
                            html_action += `<a class="dropdown-item export_variable" rel="${detail.machine_id}" title="Export Variable" href="#"><img src="<?= site_url(); ?>assets/image_used/export.svg?>">Export Variable</a>`;
                        }
                        if (detail.compatibility_status == 1) {
                            html_action += `<a class="dropdown-item resource_setting" rel="${detail.machine_id}" title="Resource Setting"><img src="<?= site_url(); ?>assets/image_used/Table Action.svg?>" alt="Resource Setting">Resource Setting</a>`;
                        }
                        if (detail.resource_qrcode_url && detail.resource_qrcode_url) {
                            html_action += `<a class="dropdown-item qrCode" rel="${detail.resource_qrcode_url}" href="#"><img src="<?= site_url(); ?>assets/image_used/Qr.svg?>" alt="QR"> QR Details </a>`;
                        }
                        if (detail.batch_compatible == 1) {
                            html_action += `<a class="dropdown-item batch_setting" rel="${detail.machine_id}" title="Batch Compatible Machine Setting"><img src="<?= site_url(); ?>assets/image_used/code.svg?>" alt="QR">Batch Compatible</i>`;
                        }
                        if (user_role != 5) {
                            html_action += `<a class="dropdown-item" href="${site_url}admin/location/delete/${detail.machine_id}" onclick="return confirm(${deletemsg})"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>`;
                        }

                        return '\
                            <div class="dropdown">\
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">\
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">\
                                </a>\
                                <div class="dropdown-menu dropdown-menu-right">\
                                    '+html_action+'\
                                </div>\
                            </div>\
                        ';
                    },
                },
                /*{
                    data: '',
                    visible: user_role == 8 ? false : true,
                    render: function (data, type, detail, meta) {

                        var html_action = '';
                        html_action += `<i rel="${detail.machine_id}" title="Edit" class="flaticon-edit-1 editMachineBtn control_icons"></i>`;

                        if (user_role != 5) {
                            var deletemsg = "'Are you sure want to delete?'";
                            html_action += `<a href="${site_url}admin/location/delete/${detail.machine_id}" title="Delete" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>`;
                        }

                        html_action += `<i class="fa fa-sitemap mapMachine control_icons ml-2" title="Machine Map" rel="${detail.machine_id}" style="font-size: 20px;cursor: pointer;color: black;"></i>`;
                        html_action += `<i class="fa fa-users resourceOperatorBtn control_icons ml-2" rel="${detail.machine_id}" title="Operator" ></i>`;
                        // html_action += `<i class="fa fa-hashtag tagBtn control_icons ml-2" rel="${detail.machine_id}" title="Tag" ></i>`;

                        // html_action += `<i class="fa fa-clock-o dashboardSetting control_icons ml-2" rel="${detail.machine_id}" title="Shift Dashboard Setting" data-rel="${detail.machine_name}" style="font-size: 20px;cursor: pointer;color: black;"></i>`;

                        html_action += `<i rel="${detail.machine_id}" title="Meta-Data" class="fa fa-eye machineMetadata deleteIcon control_icons ml-2"></i>`;

                        // html_action += `<div class='mt-3'>`;

                        if (detail.batch_compatible == 0) {
                            var is_checkd = detail.on_change_status == 1 ? 'checked' : '';
                            // html_action += `<div style="display:inline;margin-right:30px;"><input type='checkbox' title="On Change" class="form-check-input onChangeClick ml-3 mt-3 mr-0" data-id="${detail.machine_id}" value="1" id="flexCheckDefault_${detail.machine_id}" style="width:18px;height:18px;" ${is_checkd} /></div>`;
                        }
                        if (detail.compatibility_status != 0 || detail.batch_compatible != 0) {
                            var prm_msg = "'Are you sure want to create parameter to resource ?'";
                            html_action += `<a href="${site_url}admin/resource_allocation/lists/${detail.machine_id}" onclick="return confirm(${prm_msg})" title="Parameter"><i class="fa fa fa-tag deleteIcon control_icons"></i></a>`;
                            html_action += `<i rel="${detail.machine_id}" title="Export Variable" class="fa fa-expand export_variable deleteIcon control_icons ml-2"></i>`;
                        }
                        if (detail.resource_qrcode_url && detail.resource_qrcode_url) {
                            html_action += `<a href="${detail.resource_qrcode_url}" class=" ml-2" target="_blank" title="Qrcode" style="padding: 15px 10px 12px 10px;"><img src="${detail.resource_qrcode_url}" width="30"></a>`;
                        }
                        if (detail.compatibility_status == 1) {
                            html_action += `<i rel="${detail.machine_id}" title="Resource Setting" class="fa fa-cog  resource_setting deleteIcon control_icons ml-2"></i>`;
                        }

                        if (detail.batch_compatible == 1) {
                            html_action += `<i rel="${detail.machine_id}" title="Batch Compatible Machine Setting" class="fa fa-cog batch_setting deleteIcon control_icons ml-2"></i>`;
                        }

                        html_action += `<a href="${site_url}admin/location/additionalinfo/add?location_id=${detail.machine_id}" title="Add/Edit Info" class="btn btn-secondary">Add/Edit Info</a>`;

                        // html_action += `</div>`;
                        if (user_role != 8) {
                            return html_action;
                        } else {
                            return "";
                        }
                    },
                },*/
                {
                    data: '',
                    visible: user_role == 8 ? true : false,
                    render: function (data, type, detail, meta) {
                        var html_action = '';
                        if (detail.resource_qrcode_url && detail.resource_qrcode_url) {
                            html_action += `<a href="${detail.resource_qrcode_url}" class=" ml-2" target="_blank" title="Qrcode" style="padding: 15px 10px 12px 10px;"><img src="${detail.resource_qrcode_url}" width="30"></a>`;
                        }
                        return html_action;
                    }
                },
                {
                    data: 'location_name'
                },
                { //@Maulik @15042024 assigned modules
                    data: 'assigned_module_names',
                    render: function (data, type, row) {
                        return renderContent(data, 'assigned_module_names');
                    }
                },


                // {
                //     data: '',
                //     render: function(data, type, detail, meta) {

                //         if (detail.machine_address != null) {
                //             return `<span style="text-align:center;">${detail.machine_address}</span>`;
                //         } else {
                //             return `<span style="text-align:center;"></span>`;
                //         }
                //     },
                // },

                {
                    data: '',
                    render: function (data, type, detail, meta) {
                        var is_checkd = detail.location_status == 1 ? 'checked' : '';

                        //return `<input type="checkbox" value="${detail.location_status}" ${is_checkd} onclick="resource_status(this);" id="resource_status" style="width:18px;height:18px;" rel="${detail.machine_id}" name="resource_status">`;
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="resource_status" name="resource_status" rel="${detail.machine_id}" ${is_checkd}>
                                        <span></span>
                                    </label>
                                </span>`;
                    },
                },
                {
                    //#vipin@23mar2023
                    data: '',
                    render: function (data, type, detail, meta) {
                        var is_checkd = detail.is_showdetail_qrcode == 1 ? 'checked' : '';

                        //return `<input type="checkbox" value="${detail.is_showdetail_qrcode}" ${is_checkd} onclick="is_showdetail_qrcode(this);" id="is_showdetail_qrcode" style="width:18px;height:18px;" rel="${detail.machine_id}" name="is_showdetail_qrcode">`;
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="is_showdetail_qrcode" name="is_showdetail_qrcode" rel="${detail.machine_id}" ${is_checkd}>
                                        <span></span>
                                    </label>
                                </span>`;
                    },
                },
                {
                    data: '',
                    render: function (data, type, detail, meta) {
                        if (detail.compatibility_status == 0) {
                            var is_checkd = detail.batch_compatible == 1 ? 'checked' : '';

                            //return `<input type="checkbox" value="${detail.batch_compatible}" ${is_checkd} onclick="batch_status(this);" id="batch_status" style="width:18px;height:18px;" rel="${detail.machine_id}" name="batch_status">`;
                            return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="batch_status" name="batch_status" rel="${detail.machine_id}" ${is_checkd}>
                                        <span></span>
                                    </label>
                                </span>`;
                        } else {
                            return ``;
                        }
                    },
                },
                {
                    data: '',
                    render: function (data, type, detail, meta) {
                        var is_checkd = detail.compatibility_status == 1 ? 'checked' : '';
                        if (detail.batch_compatible == 0) {
                            return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="location_compatibility" name="location_compatibility" rel="${detail.machine_id}" ${is_checkd}>
                                        <span></span>
                                    </label>
                                </span>`;
                        } else {
                            return ``;
                        }
                    },
                },
                {
                    data: '',
                    render: function (data, type, detail, meta) {
                        var is_checkd = detail.compatibility_status == 1 ? 'checked' : '';

                        var matrix_btn = "";
                        var table_activation_btn = "";
                        var export_btn = "";
                        var custom_file = "";
                        //@Nilesh@22072024 enable planning add metrix button if status = 1  && detail.planning_status == 1 
                        if (detail.compatibility_status == 1 && detail.planning_status == 1 && detail.planning_required_status == 1) {

                            matrix_btn = `<a href="${site_url}admin/mould/add/${detail.machine_id}" class="ml-2 mr-2" title="Add Matrix" style="display:inline-block"><img src="<?= site_url(); ?>assets/image_used/matrix.svg?>"/></a>`;
                            table_activation_btn = `<a href="javascript:void(0)" title="Table Action" style="display:inline-block" class="ml-2 mr-2 tbl_btn" rel="${detail.machine_id}" data-rel="${detail.machine_name}" ><img src="<?= site_url(); ?>assets/image_used/layer.svg?>"/></a>`;
                            
                            <?php if($isBulkUploadAvailable) :?>
                                //export_btn = `<button class="btn btn-danger btn-export ml-2 mb-2" title="Export File?" rel="${detail.machine_id}" data-rel="row" >Export File</button>`;
                                //custom_file = `<label class="custom-file"><input type="file" id="file2" class="custom-file-input" accept="application/vnd.ms-excel"  rel="${detail.machine_id}" ><span class="custom-file-control form-control"></span></label>`;

                                export_btn = `<a class="btn-export ml-2 mr-2" title="Export File?" rel="${detail.machine_id}" data-rel="row" style="display:inline-block" ><img src="<?= site_url(); ?>assets/image_used/exporticon.svg?>"/></a>`;
                                custom_file = `<label class="custom-file"><input type="file" id="file2" class="custom-file-input1" accept="application/vnd.ms-excel"  rel="${detail.machine_id}" style="display:inline-block" ><img title="Import File" src="<?= site_url(); ?>assets/image_used/importicon.svg?>" class="importIcon"/></label>`;

                            <?php endif; ?>
                        }

                        /*if (detail.batch_compatible == 1) {
                            return `${matrix_btn}${table_activation_btn}${export_btn}${custom_file}`;
                        } 
                        else {
                            return `<input type="checkbox" value="${detail.compatibility_status}" ${is_checkd} onclick="location_compatibility(this);" id="location_compatibility" style="width:18px;height:18px;" rel="${detail.machine_id}" name="location_compatibility"> ${matrix_btn}${table_activation_btn}${export_btn}${custom_file}`;
                        }*/

                        return `${matrix_btn}${table_activation_btn}${export_btn}${custom_file}`;
                    },
                },
            ]
        });

        //@Nilesh@12112025 - module filter apply button.
        $(document).on('click', '#btnFilterModule', function() {
            table.draw();
        });
    });

    //@Nilesh@040425 ##-export row datatable excel 
    $(document).on("click", ".btn-export", function(){
        var location_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/exportRowTable',
            data:{location_id:location_id},   
            success:function(data){
                var respons = JSON.parse(data);
                var filename = respons.name;
                var fileurl = respons.file;
                // console.log(respons.file);
                // window.open(respons.file,'_blank',filename);

                var downloadLink = document.createElement("a");
                downloadLink.href = fileurl;
                downloadLink.download = filename;

                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }
        });
    });

    // @Nilesh@040425## iinsert excel file data to raw table
    $(document).on("change", ".custom-file-input1", function(){
        var location_id = $(this).attr("rel");
        // alert(location_id);
        if(!location_id){
            return false;
        }
        var files = $(this)[0].files;
        if(files.length <= 0){
            return false;
        }
        var data = {resource_id:location_id};
        var formData = new FormData();
        formData.append("data", JSON.stringify(data));
        formData.append('machine_data_file',files[0]);
        $.ajax({
            type: "POST",
            url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/insertIotSampleData',
            data: formData,
            // dataType: 'json',
            contentType: false,
            processData: false,
            success: function (response) {
                var res = JSON.parse(response);
                if(confirm(res.message)){
					// location.reload();
				}
				location.reload();
                // console.log(response);                      
            }
        });
    });

    // end
    $(document).on('change', '.resource_status', function(e) {
        e.preventDefault();
        var $this = $(this);
        var status_state = e.target.checked;
        var status = status_state == true ? 'Enable' : 'Disable';
        var location_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/settings/infra/infraSettings/LocationController/locationStatusChange',
            data: {
                status: status,
                id: location_id,
                'csrf_token': csrf_token
            },
            success: function (data) { }
        });
    });

    // #vipin#28mar2023
    $(document).on('change', '.is_showdetail_qrcode', function(e) {
        e.preventDefault();
        var $this = $(this);
        var status_state = e.target.checked;
        var status = status_state == true ? 'Enable' : 'Disable';
        var location_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/settings/infra/infraSettings/LocationController/QRDetailStatusChange',
            data: {
                status: status,
                id: location_id,
                'csrf_token': csrf_token
            },
            success: function (data) { }
        });
    });

    $(document).on("click", ".export_variable", function () {
        var location_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/exportVariable',
            data: {
                location_id: location_id
            },
            success: function (data) {
                var respons = JSON.parse(data);
                if (respons.op == 'error') {
                    $("#loading_ajax").hide();
                }
                else {

                    var filename = respons.name;
                    var fileurl = respons.file;

                    var downloadLink = document.createElement("a");
                    downloadLink.href = fileurl;
                    downloadLink.download = filename;

                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    document.body.removeChild(downloadLink);
                }
            }
        });
    });
    /*$('#sample_1').on('switchChange.bootstrapSwitch', '.location_compatibility', function(e, state) {*/
    //function location_compatibility(thisStatus) 
    $(document).on('change', '.location_compatibility', function(e) {
        e.preventDefault();
        var $this = $(this);
        var status_state = e.target.checked;
        var status = status_state == true ? 'Enable' : 'Disable';
        var location_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/settings/infra/infraSettings/LocationController/locationCompatibilityChange',
            data: {
                status: status,
                location_id: location_id,
                'csrf_token': csrf_token
            },
            success: function (data) {
                $('#sample_1').DataTable().ajax.reload(null, false);
            }
        });
    });

    //function batch_status(thisStatus) 
    $(document).on('change', '.batch_status', function(e) {
        e.preventDefault();
        var $this = $(this);
        var status_state = e.target.checked;
        var status = status_state == true ? 'Enable' : 'Disable';
        //added by vipin@03May2023
        // var status = document.getElementById("batch_status").checked;  
        var location_id = $this.attr("rel");
        //end
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/locatioBatchnCompatibilityChange',
            data: {
                status: status,
                location_id: location_id,
                'csrf_token': csrf_token
            },
            success: function (data) {
                $('#sample_1').DataTable().ajax.reload(null, false);
            }
        });
    });

    $(document).on("click", ".onChangeClick", function () {
        var onchange_statu = "";
        var location_id = $(this).data('id');
        if (this.checked) {
            var onchange_statu = "1";
        } else {
            var onchange_statu = "0";
        }
        var ischecked = $(this).is(':checked');
        if (ischecked) {
            if (confirm("Are you sure you want to Enable On Change data?")) {
                onChangeDataUpdate(location_id, "1");
            } else {
                return false;
            }
        } else {
            if (confirm("Are you sure you want to delete On Change data?")) {
                onChangeDataUpdate(location_id, "0");
            } else {
                return false;
            }
        }
    });

    function onChangeDataUpdate(location_id, onchange_statu) {
        $.ajax({
            url: site_url + "admin/settings/digital_twin/DigitaltwinController/updateLocationOnChangeStatus",
            type: 'GET',
            data: {
                location_id: location_id,
                onchange_statu: onchange_statu
            },
            cache: false,
            timeout: 20000,
            success: function (response) { },
            error: function (request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
    }

    $(document).on("click", ".mapMachine", function () {
        var machine_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/machineMapView',
            data: {
                machine_id: machine_id
            },
            success: function (data) {
                $(".machine-mapassigndiv").html(data);
                $('#map-machinemodel').modal('toggle');
            }
        });
    });
    $(document).on("click", ".resourceOperatorBtn", function () {
        var machine_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/machineOperatorMapView',
            data: {
                machine_id: machine_id
            },
            success: function (data) {
                $(".machine-operatorDiv").html(data);
                $('#map-operatormachinemodel').modal('toggle');
            }
        });
    });

    $(document).on("click", ".tagBtn", function () {
        var machine_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/tagView',
            data: {
                machine_id: machine_id
            },
            success: function (data) {
                $(".machine-tagDiv").html(data);
                $('#map-tagmodel').modal('toggle');
            }
        });
    });
    $(document).on("click", ".machineMetadata", function () {
        var machine_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/machineMetadataView',
            data: {
                machine_id: machine_id
            },
            success: function (data) {
                $(".machine-metadata").html(data);
                $('#machineMetadata').modal('toggle');
            }
        });
    });
    $(document).on("click", ".batch_setting", function () {
        var machine_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/batchSetting',
            data: {
                machine_id: machine_id
            },
            success: function (data) {
                $(".machine-batch-data").html(data);
                $('#machineBatchSetting').modal('toggle');
            }
        });
    });
    $(document).on("click", ".resource_setting", function () {
        var machine_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/resourceSetting',
            data: {
                machine_id: machine_id
            },
            success: function (data) {
                $(".machine-settings-data").html(data);
                $('#machineSettingRole').modal('toggle');
            }
        });
    });
    $(document).on("click", ".dashboardSetting", function () {
        var machine_id = $(this).attr("rel");
        var machine_name = $(this).attr("data-rel");
        $(".machine_name_dash").html(machine_name);
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/dashboardSettingView',
            data: {
                machine_id: machine_id
            },
            success: function (data) {
                $(".machine-dashboard-setting-data").html(data);
                $('#dashboardSettingModel').modal('toggle');
            }
        });
    });

    $(document).on("click", ".tbl_btn", function () {
        var machine_id = $(this).attr("rel");
        var machine_name_tbl = $(this).attr("data-rel");
        $(".machine_name_table").html(machine_name_tbl);
        if (!machine_id) {
            return false;
        }
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/tableActivationSetting',
            data: {
                machine_id: machine_id
            },
            success: function (data) {
                $(".machine-table-activation-setting-data").html(data);
                $("#table_activation_setting_model").modal('toggle');
            }
        });
    });

    // $("#btnAddMachine").on("click", function (e) {
    $(document).on("click", "#btnAddMachine", function (e) {
        e.preventDefault();
        addEditMachine();
    });
    $(document).on("click", ".editMachineBtn", function (e) {
        e.preventDefault();
        var machine_id = $(this).attr("rel");
        addEditMachine(machine_id);
    });

    function addEditMachine(machine_id = null) {
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital-twin-new/machines-add',
            data: {
                machine_id
            },
            success: function (data) {
                $(".add-machinediv").html(data);
                $('#machineAddEditView').modal('toggle');
            }
        });
    }

    //@Maulik @15042024 add links to hide and show module names
    function renderContent(data, columnId) {
        var maxLength = 50;
        var content = data;

        if (data != null && data.length > maxLength) {
            content = '<span class="truncated">' + data.substr(0, maxLength) + '</span>' +
                '<span class="complete" style="display:none;">' + data + '</span>' +
                '<div style="margin-left:3px;"><a href="#" class="show-more">View More...</a></div>';
        }

        // Add a data attribute to the link to identify the column
        content = '<div data-column="' + columnId + '">' + (content != null ? content : "") + '</div>';
        return content;
    }

    $(document).on('click', '.show-more, .show-less', function (e) {
        e.preventDefault();
        var $container = $(this).closest('[data-column]');
        var $truncated = $container.find('.truncated');
        var $complete = $container.find('.complete');
        var $link = $container.find('.show-more, .show-less');

        if ($link.hasClass('show-more')) {
            $truncated.hide();
            $complete.show();
            $link.text('View Less...').removeClass('show-more').addClass('show-less');
        } else {
            $truncated.show();
            $complete.hide();
            $link.text('View More...').removeClass('show-less').addClass('show-more');
        }
    });
    //@bhavesh-22052205 - Qrcode display in modal
    $(document).on("click", ".qrCode", function(){
        var userQr = $(this).attr("rel");
        $(".userQrCodeDiv").html('<img src="'+userQr+'" alt="QR code" style="width:100%" />');
        $('#qrCodeModel').modal('toggle');
    });

    // @nilesh@14102025#check all action in action column checkbox checked
    $(document).ready(function () {
		// When checkAll checkbox is clicked
		$('.checkAll').on('change', function () {
			// Check or uncheck all checkboxes based on the state of checkAll
			$('.rowCheckbox').prop('checked', $(this).prop('checked'));
		});

		// Optional: If any individual checkbox is unchecked, uncheck the checkAll checkbox
		$(document).on('change', '.rowCheckbox', function () {
			if (!$('.rowCheckbox:checked').length) {
				$('.checkAll').prop('checked', false);
			} else if ($('.rowCheckbox:checked').length === $('.rowCheckbox').length) {
				$('.checkAll').prop('checked', true);
			}
		});
	});
    // end

    // @Nilesh@28102025#- download qrcode in pdf formate
    //  Works even for dynamically created buttons
	$(document).on("click", "#qrcode-btn", function() {
        
		let offset_start = $(this).attr('rel');
		let page_limit   = $(this).attr('data-id');

		// Example: open the PDF in a new tab
		var pdf_url = site_url + "admin/model/qr/pdf?offset=" + offset_start + "&limit=" + page_limit;

		// Select all checked checkboxes
		const checkedCheckboxes = Array.from(document.querySelectorAll('.rowCheckbox:checked'));

		// Map the checked checkboxes into an array of objects
		const selectedData = checkedCheckboxes.map(cb => ({
			machine_ids: cb.getAttribute('rel') // `rel` attribute
		}));

		// Output the resulting array
		var machine_ids = String(Array.from(document.querySelectorAll('.rowCheckbox:checked')).map(cb => cb.getAttribute('rel')));

		if (machine_ids.length > 0) {
			var pdf_url = site_url + "admin/digital-twin-new/machines/qr-code-pdf?machine_ids= " + machine_ids;
		}else{
			// Example: open the PDF in a new tab
			var pdf_url = site_url + "admin/digital-twin-new/machines/qr-code-pdf?offset=" + offset_start + "&limit=" + page_limit;
		}
		
		window.open(pdf_url);
	});
    // end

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