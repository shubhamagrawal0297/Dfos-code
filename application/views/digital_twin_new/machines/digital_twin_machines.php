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
        overflow: visible;
    }

    .dataTables_scrollHead {
        /* position: sticky; */
        position: static !important;
        top: 0;
        z-index: 9999;
        /* background-color: white;  */
    }

    .dataTables_scrollBody {
        overflow: visible;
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
        right: 0 !important;
        position: static !important;
        float: none !important;
    }
    /* // @shiv-shankar - UI change aligning search, the module filter, and the action buttons on one toolbar */
    #sample_1_wrapper .machine-toolbar {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: flex-start;
        gap: 12px;
        width: 100%;
        min-width: 0;
        margin: 0 0 12px;
    }
    #sample_1_wrapper .machine-toolbar .dataTables_filter,
    #sample_1_wrapper .machine-toolbar div.dt-buttons,
    #sample_1_wrapper .machine-toolbar .md-filter {
        float: none !important;
        position: static !important;
        right: auto !important;
        margin: 0 !important;
        text-align: left;
        box-sizing: border-box;
    }
    #sample_1_wrapper .machine-toolbar .md-filter {
        display: flex !important;
        flex: 0 0 auto;
        width: auto;
        min-width: 0;
        max-width: none !important;
        margin-left: 0 !important;
        gap: 12px;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .moduleSelect {
        flex: 0 0 220px;
        width: 220px !important;
        min-width: 220px;
        max-width: 220px;
    }
    #sample_1_wrapper .machine-toolbar .dataTables_filter {
        flex: 0 0 220px;
        width: 220px;
        min-width: 220px;
        max-width: 220px;
        position: relative;
        overflow: hidden;
    }
    #sample_1_wrapper .machine-toolbar .dataTables_filter label {
        display: block;
        width: 100%;
        margin: 0;
        position: relative;
    }
    #sample_1_wrapper .machine-toolbar div.dt-buttons {
        display: flex;
        flex: 0 0 auto;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        max-width: 100%;
        margin-left: auto !important;
    }
    #sample_1_wrapper .machine-toolbar div.dt-buttons .btn,
    #sample_1_wrapper .machine-toolbar div.dt-buttons .dt-button,
    #sample_1_wrapper .machine-toolbar #btnFilterModule {
        flex: 0 0 auto !important;
        height: 38px !important;
        min-height: 38px;
        width: auto !important;
        min-width: max-content;
        margin: 0 !important;
        padding: 0 14px !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        box-sizing: border-box;
        line-height: 1;
    }
    .md-filter {
        position: static !important;
        display: flex !important;
        align-items: center !important;
        width: auto !important;
        max-width: 420px !important;
        min-width: 200px;
        flex: 1 1 240px;
        margin: 0 !important;
        padding: 0 !important;
        z-index: 2;
        box-sizing: border-box;
        gap: 8px;
    }
    /* Stay out of the first row until the toolbar move. Inline display:flex would otherwise paint it on the left during reload. */
    .m-portlet__body > .md-filter {
        display: none !important;
    }
    .md-filter .moduleSelect {
        flex: 1 1 auto;
        width: auto !important;
        max-width: none;
        min-width: 0;
        padding: 0 !important;
    }
    .md-filter .col-md-4 {
        width: auto !important;
        max-width: none;
        flex: 0 0 auto;
        padding: 0 !important;
    }
    .md-filter .select2-container {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0;
    }
    /* Selected modules wrap inside the box. The caret stays on the first row so it does not sit on the next tag. */
    #sample_1_wrapper .machine-toolbar .md-filter .select2-container--default .select2-selection--multiple {
        position: relative;
        min-height: 38px !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible;
        border: 1px solid #E1E2E9 !important;
        border-radius: 4px;
        background-color: #fff;
        display: flex;
        align-items: center;
        line-height: normal !important;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-selection--multiple:before {
        top: 16px;
        right: 10px;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        align-items: center;
        flex-wrap: wrap;
        width: 100%;
        margin: 0;
        padding: 4px 44px 4px 8px !important;
        line-height: normal !important;
        overflow: visible;
        white-space: normal;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-container--default .select2-selection--multiple .select2-selection__choice {
        float: none !important;
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        height: 26px;
        margin: 2px 4px 2px 0 !important;
        padding: 0 6px !important;
        line-height: 24px !important;
        font-size: 13px !important;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-container--default .select2-selection--multiple .select2-selection__clear {
        position: absolute !important;
        right: 22px;
        top: 8px;
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 20px !important;
        font-size: 16px !important;
        font-weight: 400;
        z-index: 2;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        position: static !important;
        top: auto !important;
        float: none;
        margin: 0 4px 0 0 !important;
        line-height: 1 !important;
        font-family: inherit;
        font-size: 14px !important;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-container .select2-search--inline {
        float: none !important;
        flex: 1 1 90px;
        width: auto;
        min-width: 90px;
        margin: 0;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-container .select2-search--inline .select2-search__field {
        margin: 0 !important;
        width: 90px;
        min-width: 90px;
        height: 26px !important;
        line-height: 26px !important;
        font-size: 13px !important;
        font-weight: 400;
        padding: 0 !important;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-search--inline:only-child {
        flex: 1 1 auto;
        min-width: 0;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-search--inline:only-child .select2-search__field {
        width: 100% !important;
        min-width: 0;
    }
    #sample_1_wrapper .machine-toolbar .md-filter .select2-container .select2-search--inline .select2-search__field::placeholder {
        color: #6C7D91;
        opacity: 1;
    }
    .machine-module-dropdown {
        border: 1px solid #E1E2E9;
        border-radius: 4px;
    }
    .machine-module-dropdown .select2-results__option {
        padding: 8px 12px;
        font-size: 13px;
        line-height: 1.35;
        white-space: normal;
        word-break: break-word;
    }
    #sample_1_wrapper,
    #sample_1_wrapper table.dataTable {
        width: 100% !important;
        overflow-x: visible !important;
    }
    /* Keep the row action menu above the table and the fixed header. */
    #sample_1 td .dropdown {
        position: relative;
    }
    body > .dropdown-menu.machine-row-menu {
        position: fixed !important;
        right: auto !important;
        bottom: auto !important;
        float: none !important;
        transform: none !important;
        width: max-content;
        max-width: calc(100vw - 16px);
        overscroll-behavior: contain;
        z-index: 1070;
    }
    #sample_1_wrapper .machine-toolbar .dataTables_filter input {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        height: 38px !important;
        margin: 0 !important;
        box-sizing: border-box;
    }
    @media (max-width: 1080px) {
        #sample_1_wrapper .machine-toolbar {
            flex-wrap: wrap;
        }
        #sample_1_wrapper .machine-toolbar div.dt-buttons {
            flex: 1 1 100%;
            justify-content: flex-start;
            margin-left: 0 !important;
        }
    }
    @media (max-width: 767px) {
        #sample_1_wrapper .machine-toolbar {
            flex-wrap: wrap;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        #sample_1_wrapper .machine-toolbar .dataTables_filter,
        #sample_1_wrapper .machine-toolbar .md-filter,
        #sample_1_wrapper .machine-toolbar div.dt-buttons {
            flex: 1 1 100%;
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
        }
        #sample_1_wrapper .machine-toolbar .md-filter {
            flex-direction: column;
            align-items: stretch;
        }
        #sample_1_wrapper .machine-toolbar .dataTables_filter,
        #sample_1_wrapper .machine-toolbar .md-filter .moduleSelect {
            flex: 1 1 auto;
            width: 100% !important;
            min-width: 0;
            max-width: 100%;
        }
        #sample_1_wrapper .machine-toolbar .md-filter .col-md-4,
        #sample_1_wrapper .machine-toolbar #btnFilterModule,
        #sample_1_wrapper .machine-toolbar div.dt-buttons .btn,
        #sample_1_wrapper .machine-toolbar div.dt-buttons .dt-button {
            width: 100% !important;
        }
        #sample_1_wrapper .machine-toolbar div.dt-buttons {
            flex-direction: column;
            align-items: stretch;
        }
    }
    /* // @shiv-shankar - UI change letting the machine table scroll sideways to the other columns */
    @media (max-width: 991px) {
        #sample_1_wrapper .machine-table-scroll {
            display: block;
            width: 100%;
            max-width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }
        #sample_1_wrapper .machine-table-scroll table.dataTable {
            width: max-content !important;
            min-width: 980px;
        }
        #sample_1_wrapper .machine-table-scroll table.dataTable th,
        #sample_1_wrapper .machine-table-scroll table.dataTable td {
            white-space: nowrap;
        }
    }
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="col-md-3 pl-0 hidden md-filter mb-2" style="display: flex; position: absolute; margin-left: calc(15.5vw); margin-top: -22px; z-index: 1;">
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
            <table id="sample_1" class="table-bordered display hidden" style="width:100%">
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
        #sample_1_wrapper{
            margin-top: 0px;
        }
        #sample_1_filter img, #sample_2_filter img{
            margin-top: 13px !important;
        }
    }
</style>
<!-- #end -->
<script type="text/javascript">
    var user_role = '<?= $user_role; ?>';

    function placeMachineToolbar() {
        var $wrapper = $('#sample_1_wrapper');
        if (!$wrapper.length || $wrapper.children('.machine-toolbar').length) {
            return;
        }
        var $filter = $wrapper.children('.dataTables_filter');
        var $buttons = $wrapper.children('div.dt-buttons');
        if (!$filter.length && !$buttons.length) {
            return;
        }
        var $toolbar = $('<div class="machine-toolbar"></div>');
        $toolbar.append($filter);
        $toolbar.append($('.md-filter'));
        $toolbar.append($buttons);
        $wrapper.prepend($toolbar);
        if (!$('#sample_1').parent().hasClass('machine-table-scroll')) {
            $('#sample_1').wrap('<div class="machine-table-scroll"></div>');
        }
    }
    $("#moduleSelect").select2({
        placeholder: "Search module",
        allowClear: true,
        width: "100%"
    });
    $('#moduleSelect').on('select2:open', function() {
        $('.select2-container--open .select2-dropdown').addClass('machine-module-dropdown');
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
            scrollX: false,
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;" alt=""> EXCEL',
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
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;" alt="">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 50,
            initComplete: function() {
            //  Append the QR button once the table initializes
                $("div.dt-buttons").append(
                    '<a href="javascript:void(0)" class="btn btn-white mb-2 mr-2" rel="0" data-id="50" id="qrcode-btn">' +
                    '<img src="' + site_url + 'assets/image_used/Group 1181.svg" width="16px" style="margin-right:8px;" alt=""> QR Code PDF</a>'
                );

                <?php if (!in_array($user_role, array(8))): ?>

                    $("div.dt-buttons").append(`<button type="button" class="btn btn-white mb-2 mr-2" id="btnAddMachine"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;" alt="">Add
                        <?= $dylabels->resource_label; ?></button>`);

                    $("div.dt-buttons").append(
                        '<a href="<?=site_url();?>admin/location/csv/add" class="btn btn-white mb-2 mr-2" ><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;" alt="">Bulk Upload</a>'
                    );
                    <?php if ($company_id == 78) { ?>
                        $("div.dt-buttons").append(
                            '<a href="<?= site_url(); ?>admin/formviaform/report/machinehistory/list" class="btn btn-white mb-2 mr-2"><?= $dylabels->resource_label; ?> History Card</a>'
                        );
                    <?php } ?>
                <?php endif; ?>
                placeMachineToolbar();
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
                        html_action += `<a class="dropdown-item editMachineBtn" rel="${detail.machine_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>`;
                        html_action += `<a class="dropdown-item mapMachine" rel="${detail.machine_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Machine Map"> Machine Map </a>`;
                        html_action += `<a class="dropdown-item resourceOperatorBtn" rel="${detail.machine_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Tag.svg?>" alt="Operator"> Operator </a>`;
                        html_action += `<a class="dropdown-item" href="${site_url}admin/location/additionalinfo/add?location_id=${detail.machine_id}"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Edit"> Add/Edit info </a>`;
                        html_action += `<a class="dropdown-item machineMetadata" rel="${detail.machine_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/3dcube.svg?>" alt="Meta Data"> Meta Data </a>`;
                        
                        if (detail.compatibility_status != 0 || detail.batch_compatible != 0) {
                            html_action += `<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Parameter" data-confirm-message="Are you sure want to create parameter to resource ?" data-confirm-button="Yes" href="${site_url}admin/resource_allocation/lists/${detail.machine_id}" title="Parameter"><img src="<?= site_url(); ?>assets/image_used/arrow-square-up.svg?>" alt="">Parameter</a>`;
                            html_action += `<a class="dropdown-item export_variable" rel="${detail.machine_id}" title="Export Variable" href="#"><img src="<?= site_url(); ?>assets/image_used/export.svg?>" alt="">Export Variable</a>`;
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
                            html_action += `<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="${site_url}admin/location/delete/${detail.machine_id}"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>`;
                        }

                        return '\
                            <div class="dropdown">\
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">\
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px" alt="More actions">\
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
                            html_action += `<a href="${detail.resource_qrcode_url}" class=" ml-2" target="_blank" rel="noopener noreferrer" title="Qrcode" style="padding: 15px 10px 12px 10px;"><img src="${detail.resource_qrcode_url}" width="30" alt="QR code"></a>`;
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
                            html_action += `<a href="${detail.resource_qrcode_url}" class=" ml-2" target="_blank" rel="noopener noreferrer" title="Qrcode" style="padding: 15px 10px 12px 10px;"><img src="${detail.resource_qrcode_url}" width="30" alt="QR code"></a>`;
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

                            matrix_btn = `<a href="${site_url}admin/mould/add/${detail.machine_id}" class="ml-2 mr-2" title="Add Matrix" style="display:inline-block"><img src="<?= site_url(); ?>assets/image_used/matrix.svg?>" alt="Add matrix"/></a>`;
                            table_activation_btn = `<a href="javascript:void(0)" title="Table Action" style="display:inline-block" class="ml-2 mr-2 tbl_btn" rel="${detail.machine_id}" data-rel="${detail.machine_name}" ><img src="<?= site_url(); ?>assets/image_used/layer.svg?>" alt="Table action"/></a>`;
                            
                            <?php if($isBulkUploadAvailable) :?>
                                //export_btn = `<button class="btn btn-danger btn-export ml-2 mb-2" title="Export File?" rel="${detail.machine_id}" data-rel="row" >Export File</button>`;
                                //custom_file = `<label class="custom-file"><input type="file" id="file2" class="custom-file-input" accept="application/vnd.ms-excel"  rel="${detail.machine_id}" ><span class="custom-file-control form-control"></span></label>`;

                                export_btn = `<a class="btn-export ml-2 mr-2" title="Export File?" rel="${detail.machine_id}" data-rel="row" style="display:inline-block" ><img src="<?= site_url(); ?>assets/image_used/exporticon.svg?>" alt="Export file"/></a>`;
                                custom_file = `<label class="custom-file"><input type="file" id="file2" class="custom-file-input1" accept="application/vnd.ms-excel"  rel="${detail.machine_id}" style="display:inline-block" ><img title="Import File" src="<?= site_url(); ?>assets/image_used/importicon.svg?>" alt="Import file" class="importIcon"/></label>`;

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

        placeMachineToolbar();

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
                var uploadMessage = (res && res.message) ? res.message : '';
                showDtConfirmSwal('Upload', uploadMessage, 'Yes').then(function() {
                    location.reload();
                });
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
        var confirmMessage = ischecked
            ? 'Are you sure you want to Enable On Change data?'
            : 'Are you sure you want to delete On Change data?';
        var confirmButton = ischecked ? 'Yes' : 'Yes, Delete';
        var checkbox = this;
        showDtConfirmSwal(ischecked ? 'Enable' : 'Delete', confirmMessage, confirmButton).then(function(result) {
            if (result.isConfirmed) {
                onChangeDataUpdate(location_id, ischecked ? '1' : '0');
                return;
            }
            checkbox.checked = !ischecked;
        });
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

    // The module filter sits in the toolbar and grows with the selected tags. Extra top margin would push the machine list down.
    $('#moduleSelect').on('select2:select select2:unselect', function() {
        $(".dataTables_scroll").css("margin-top", "0");
    });

    var machineMenuGuardUntil = 0;

    function machineMenuOwner(menu) {
        var parent = $(menu).data('parent');
        if (!parent) {
            return null;
        }
        if (parent.jquery) {
            return parent[0] || null;
        }
        if (parent.nodeType === 1) {
            return parent;
        }
        return null;
    }

    function isMachineActionMenu(menu) {
        return !!(menu.querySelector && menu.querySelector('.editMachineBtn'));
    }

    function rowMachineId(dropdownEl) {
        var row = dropdownEl.closest('tr');
        var box = row ? row.querySelector('.rowCheckbox') : null;
        return box ? box.getAttribute('rel') || '' : '';
    }

    function menuMachineId(menu) {
        var link = menu.querySelector('.editMachineBtn');
        return link ? link.getAttribute('rel') || '' : '';
    }

    function removeMachineMenuNode(menu) {
        if (menu && menu.parentNode) {
            menu.parentNode.removeChild(menu);
        }
    }

    // A redraw can leave the previous row menu on the body. Drop it so the first machine does not keep those actions.
    function removeStaleMachineMenus(keepMenu) {
        var nodes = document.body.children;
        var index;
        var menu;
        var owner;
        var nested;
        for (index = nodes.length - 1; index >= 0; index--) {
            menu = nodes[index];
            if (!menu.classList || !menu.classList.contains('dropdown-menu') || menu === keepMenu || !isMachineActionMenu(menu)) {
                continue;
            }
            owner = machineMenuOwner(menu);
            if (!owner || !document.documentElement.contains(owner)) {
                removeMachineMenuNode(menu);
                continue;
            }
            nested = owner.querySelector('.dropdown-menu');
            if (nested && nested !== menu) {
                removeMachineMenuNode(menu);
            }
        }
    }

    function removeOtherMenusForMachine(dropdownEl, machineId, keepMenu) {
        var nodes = document.body.children;
        var index;
        var menu;
        var owner;
        for (index = nodes.length - 1; index >= 0; index--) {
            menu = nodes[index];
            if (!menu.classList || !menu.classList.contains('dropdown-menu') || menu === keepMenu || !isMachineActionMenu(menu)) {
                continue;
            }
            owner = machineMenuOwner(menu);
            if (owner === dropdownEl || (machineId !== '' && menuMachineId(menu) === machineId)) {
                removeMachineMenuNode(menu);
            }
        }
    }

    function findMachineActionMenu(dropdownEl) {
        var nested = dropdownEl.querySelector('.dropdown-menu');
        var machineId = rowMachineId(dropdownEl);
        var nodes;
        var index;
        var menu;
        var owner;
        var found = null;

        if (nested) {
            removeOtherMenusForMachine(dropdownEl, machineId, nested);
            return nested;
        }
        nodes = document.body.children;
        for (index = nodes.length - 1; index >= 0; index--) {
            menu = nodes[index];
            if (!menu.classList || !menu.classList.contains('dropdown-menu') || !isMachineActionMenu(menu)) {
                continue;
            }
            owner = machineMenuOwner(menu);
            if (owner === dropdownEl || (machineId !== '' && menuMachineId(menu) === machineId)) {
                found = menu;
                break;
            }
        }
        if (found) {
            removeOtherMenusForMachine(dropdownEl, machineId, found);
        }
        return found;
    }

    function hideMachineActionMenu(menu) {
        menu.classList.remove('show');
        menu.style.setProperty('display', 'none', 'important');
    }

    function machineMenuIsBeside(toggle, menu) {
        var rect = toggle.getBoundingClientRect();
        var menuRect = menu.getBoundingClientRect();
        if (window.getComputedStyle(menu).display === 'none' || menuRect.height < 1) {
            return false;
        }
        return Math.abs(menuRect.right - rect.right) < 30
            && (Math.abs(menuRect.top - (rect.bottom + 4)) < 28 || Math.abs(menuRect.bottom - (rect.top - 4)) < 28);
    }

    function bindMachineMenuScroll(menu) {
        if (menu.getAttribute('data-machine-scroll-bound') === '1') {
            return;
        }
        menu.setAttribute('data-machine-scroll-bound', '1');
        menu.addEventListener('wheel', function (event) {
            var maxScroll = menu.scrollHeight - menu.clientHeight;
            var next;
            if (maxScroll <= 0) {
                event.preventDefault();
                return;
            }
            next = menu.scrollTop + event.deltaY;
            if (next < 0) {
                next = 0;
            } else if (next > maxScroll) {
                next = maxScroll;
            }
            menu.scrollTop = next;
            event.preventDefault();
        }, { passive: false });
    }

    function placeMachineActionMenu(toggle, menu) {
        var rect = toggle.getBoundingClientRect();
        var margin = 8;
        var headerClearance = 88;
        var menuWidth;
        var menuHeight;
        var left;
        var top;
        var spaceBelow;
        var spaceAbove;
        var available;

        menu.style.setProperty('position', 'fixed', 'important');
        menu.style.setProperty('right', 'auto', 'important');
        menu.style.setProperty('bottom', 'auto', 'important');
        menu.style.setProperty('float', 'none', 'important');
        menu.style.setProperty('transform', 'none', 'important');
        menu.style.setProperty('width', 'max-content', 'important');
        menu.style.setProperty('display', 'block', 'important');
        menu.style.margin = '0';
        menu.style.zIndex = '1070';
        menu.style.maxHeight = 'none';
        menu.style.overflowY = 'visible';

        menuWidth = menu.offsetWidth;
        menuHeight = menu.offsetHeight;
        left = rect.right - menuWidth;
        if (left < margin) {
            left = margin;
        }
        if (left + menuWidth > document.documentElement.clientWidth - margin) {
            left = Math.max(margin, document.documentElement.clientWidth - menuWidth - margin);
        }

        spaceBelow = window.innerHeight - rect.bottom - margin;
        spaceAbove = rect.top - headerClearance;
        top = rect.bottom + 4;
        if (menuHeight > spaceBelow && spaceAbove > spaceBelow) {
            top = rect.top - menuHeight - 4;
        }
        if (top < headerClearance) {
            top = headerClearance;
        }
        available = window.innerHeight - top - margin;
        if (available < menuHeight) {
            menu.style.maxHeight = available + 'px';
            menu.style.overflowY = 'auto';
        }
        menu.style.left = left + 'px';
        menu.style.top = top + 'px';
        menu.style.overscrollBehavior = 'contain';
        bindMachineMenuScroll(menu);
        machineMenuGuardUntil = Date.now() + 200;
    }

    $('#sample_1').on('draw.dt', function () {
        removeStaleMachineMenus(null);
    });

    window.addEventListener('scroll', function () {
        var menus;
        var index;
        if (Date.now() < machineMenuGuardUntil || document.querySelector('.dropdown-menu.machine-row-menu:hover')) {
            return;
        }
        menus = document.querySelectorAll('.dropdown-menu.machine-row-menu');
        for (index = 0; index < menus.length; index++) {
            hideMachineActionMenu(menus[index]);
        }
    }, true);

    // The shared dropdown placer pins a tall first-row menu to the top of the page, which hides that machine's actions.
    document.addEventListener('click', function (e) {
        var toggle;
        var dropdownEl;
        var menu;
        var others;
        var index;

        if (!e.target || typeof e.target.closest !== 'function') {
            return;
        }
        toggle = e.target.closest('#sample_1 [data-toggle="dropdown"]');
        if (!toggle) {
            return;
        }
        dropdownEl = toggle.closest('.dropdown');
        if (!dropdownEl) {
            return;
        }
        e.preventDefault();
        e.stopPropagation();

        menu = findMachineActionMenu(dropdownEl);
        if (!menu) {
            return;
        }
        if (menu.parentNode !== document.body) {
            $(menu).detach().appendTo(document.body).data('parent', $(dropdownEl));
        }
        menu.classList.add('machine-row-menu');
        others = document.body.querySelectorAll('.dropdown-menu');
        for (index = 0; index < others.length; index++) {
            if (others[index] === menu) {
                continue;
            }
            if (others[index].classList.contains('machine-row-menu')) {
                hideMachineActionMenu(others[index]);
                continue;
            }
            others[index].classList.remove('show');
            others[index].style.display = 'none';
        }
        if (machineMenuIsBeside(toggle, menu)) {
            hideMachineActionMenu(menu);
            return;
        }
        placeMachineActionMenu(toggle, menu);
    }, true);
</script>

<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
