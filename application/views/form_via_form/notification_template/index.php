<?php
$this->load->view("layout/header");
?>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">
<style type="text/css">
    .action_btn {
        display: initial !important;
        background: rgba(239, 239, 239) !important;
        margin-right: 5px;
    }

    .dt-buttons {
        right: 0px !important;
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

    #sample_1 tbody .limited_width {
        width: 1%;
    }

    #sample_1 tbody td {
        width: 10%;
        /* max-width: 400px; */
        text-align: left;
    }

    #sample_1 tbody .action_tab {
        width: 3%;
    }

    .add_btns {
        height: 19px;
        margin-right: 5px;
        margin-bottom: 1px;
    }
    .top { display: flex; margin-top: -52px; margin-right: 10px; float: right;}
    #sample_1_filter img { left: auto !important; right: 0; margin-right: 360px !important;}
    button.dt-button.buttons-excel { border: 1px solid #E2E6EB !important; border-radius: 4px !important;}
    #sample_1_wrapper { margin-top: 0px !important; }
    .dataTables_wrapper .dataTables_scroll{ border-radius: 0px 0px 5px 5px !important; }
    .dataTables_empty { text-align: center !important; }
</style>

<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <div class="mb-4" style="text-align: right;">
        <a href="<?= site_url('admin/module/list/controls/' . $module_id); ?>" class="btn btn-white float-left">
            Back
        </a>
        <a
            href="<?= site_url('admin/formviaform/notification/template/manage-template/' . $module_id); ?>"
            class="btn  btn-white mr-3" style="width: 200px;">
            <img class="add_btns"
                src="<?= base_url('assets/image_used/document-text.png') ?>"
                alt="icon">
            Manage Template
        </a>
        <a
            href="<?= site_url('admin/formviaform/notification/template/add-new-rule/' . $module_id); ?>/create"
            class="btn btn-white">
            <img class="add_btns"
                src="<?= base_url('assets/image_used/Group 1182.svg') ?>" alt="icon">
            Add New Rule
        </a>
    </div>
    <div class="m-portlet m-portlet--mobilex">

        <div class="m-portlet m-portlet--mobile ">
            <div class="m-portlet__head  bg-white mt-20">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            Notification Engines
                        </h3>
                    </div>
                </div>
            </div>

            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="m-portlet__body" style="border-radius: 5px 5px 0px 0px;">
                <table
                    id="sample_1" aria-label="Table"
                    class="table-responsive table-bordered display nowrap"
                    style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center">Rule ID</th>
                            <th>Rule Name</th>
                            <th>Checksheet Name</th>
                            <th>Rule Template</th>
                            <th>Created On</th>
                            <th class="text-center">Status</th>
                            <th class="no-export text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<style> .dataTables_wrapper .dataTables_filter input{ border: 1px solid #E2E6EB !important; border-radius: 4px !important; } </style>
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
    integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
    integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer">
</script>
<script type="text/javascript">
    var templates = <?= json_encode($templates) ?>;
    $(document).ready(function() {
        $('#sample_1').DataTable().destroy();
        // Initialize DataTable
        $('#sample_1').DataTable({
            order: [],
            dom: '<"top"fB><"middle"rt><"bottom"lip>',   //'fBrtlip',
            scrollX: true,
            buttons: [{
                extend: 'excelHtml5',
                text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                filename: 'NotificationTemplates-<?= date("d-M-Y-H-i-s") ?>',
                exportOptions: {
                    columns: ':visible:not(.no-export)',
                    format: {
                        body: function(data, row, column, node) {
                            var cellContent = $(node).text().trim();
                            if ($('.user_status_change').is(':checked') && column === 10) {
                                return cellContent + ' Active ';
                            }
                            if ($('.user_status_change').not(':checked') && column === 10) {
                                return cellContent + ' Disabled ';
                            }
                            return cellContent;
                        }
                    }
                }
            }],
            language: {
                search: '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                searchPlaceholder: 'Search',
                lengthMenu: '_MENU_ items per page',
                info: '_START_ - _END_ of _TOTAL_ items'
            },
            pageLength: 50,
            drawCallback: function(settings) {
                // Optional: initialize switches here if needed
            },
            lengthMenu: [10, 50, 100, 200, 500],
            bSort: false,
            processing: true,
            serverSide: true,
            ordering: false,
            serverMethod: 'post',
            ajax: {
                url: '<?= site_url() ?>/admin/formviaform/notification/template/list-data',
                data: function(d) {
                    d.module_id = <?= $module_id; ?>
                }
            },
            columns: [{
                    data: 'id',
                    className: 'text-center limited_width'
                },
                {
                    data: 'rule_name'
                },
                {
                    data: 'checksheet_name'
                },
                {
                    data: 'template_name',
                    render: function(data, type, row) {
                        let templateEditURL = `<?= site_url('admin/formviaform/notification/template/edit-new-template/'); ?>${row.template_id}`;
                        return `<a href='${templateEditURL}' target='_blank'>${row.template_name}</a>`;
                    }
                },
                {
                    data: 'created_at',
                    render: function(data, type, row) {
                        return formatJsDate(row.created_at);
                    }
                },
                {
                    data: 'status',
                    className: 'text-center limited_width',
                    render: function(data, type, row) {
                        let changeStatusUrl = `<?= site_url(); ?>admin/formviaform/notification/template/change-rule-status/${row.id}/${row.status}`;
                        return `<div class="">
                            <span class="m-switch m-switch--outline m-switch--primary m-switch-sm">
                                <label>
                                    <input type="checkbox" onchange="changeStatusFn('${changeStatusUrl}')" name="rule_status" value="1" ${row.status == 1 ? "checked" : ''}>
                                    <span></span>
                                </label>
                            </span>
                        </div>`;
                    }
                },
                {
                    data: null,
                    className: 'text-center action_tab',
                    render: function(data, type, row) {
                        let deleteUrl = `<?= site_url(); ?>admin/formviaform/notification/template/delete-new-rule/${row.id}`;
                        return `
                    <div class="dropdown">
                        <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                            <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="<?= site_url('admin/formviaform/notification/template/add-new-rule'); ?>/${row.id}/update">
                                <img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit
                            </a>
                            <a class="dropdown-item" onclick="showSweetAlert('${deleteUrl}')" href="#">
                                <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete"> Delete
                            </a>
                        </div>
                    </div>`;
                    }
                }
            ],
            aoColumnDefs: [{
                bSortable: false
            }]
        });

    });

    function changeStatusFn(url) {
        $.ajax({
            type: 'GET',
            url: url,
            dataType: "json",
            success: function(data) {
                console.log(data);
                $('#sample_1').DataTable().ajax.reload(null, false);
                Swal.fire(data.message, "");
            }
        });
    }

    function findTemplateNameById(id) {
        for (var i = 0; i < templates.length; i++) {
            if (templates[i].id == id) {
                return templates[i].trigger_name;
            }
        }
        return null; // Return null if id is not found
    }

    function go() {
        window.history.back()
    }
</script>