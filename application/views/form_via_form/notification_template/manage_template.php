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

    #sample_1 tbody td {
        width: 15%;
        /* max-width: 400px; */
        text-align: left;
    }

    #sample_1 tbody .limited_width {
        width: 1%;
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

    <div class="mb-4">
        <div style="text-align: right;">
            <a href="<?= site_url('admin/formviaform/notification/template/' . $module_id); ?>" class="btn btn-white float-left">Back</a>
            <a href="<?= site_url('admin/formviaform/notification/template/create-new-template/' . $module_id); ?>" class="btn btn-white mr-3" style="width: 200px;"><img alt="icon" class="add_btns" src="<?= base_url('assets/image_used/Group 1182.svg') ?>"> Add New Template</a>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__body">
            <div class="m-portlet__head  bg-white mt-20" style="border-radius: 5px 5px 0px 0px;">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            Manage Templates
                        </h3>
                    </div>
                </div>
            </div>
            <table aria-label="Table" id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Template ID</th>
                        <th>Template Name</th>
                        <th>Send Push Notification</th>
                        <th>Send Attachment</th>
                        <th>Created On</th>
                        <th class="no-export text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<style> .dataTables_wrapper .dataTables_filter input{ border: 1px solid #E2E6EB !important; border-radius: 4px !important; } </style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#sample_1').DataTable().destroy();

        $('#sample_1').DataTable({
            order: [],
            dom: '<"top"fB><"middle"rt><"bottom"lip>',  //'fBrtlip',
            scrollX: true,
            buttons: [{
                extend: 'excelHtml5',
                text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                filename: 'EmailTemplateList-<?= date("d-M-Y-H-i-s") ?>',
                exportOptions: {
                    columns: ':visible:not(.no-export)',
                    format: {
                        body: function(data, row, column, node) {
                            return $(node).text().trim();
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
                // You can re-init switches here if needed
            },
            lengthMenu: [10, 50, 100, 200, 500],
            bSort: false,
            processing: true,
            serverSide: true,
            ordering: false,
            serverMethod: 'post',
            ajax: {
                url: '<?= site_url() ?>/admin/formviaform/notification/template/manage-template-list',
                data: function(d) {
                    d.module_id = <?= $module_id; ?>
                }
            },
            columns: [{
                    data: 'id',
                    className: 'text-center limited_width'
                },
                {
                    data: 'template_name'
                },
                {
                    data: 'send_push',
                    className: 'text-center limited_width',
                    render: function(data, type, row) {
                        let changeStatusUrl = `<?= site_url(); ?>admin/formviaform/notification/template/change-push-notification-status/${row.id}/${row.send_push}`;
                        return `
                    <span class="m-switch m-switch--outline m-switch--primary m-switch-sm">
                        <label>
                            <input type="checkbox" onchange="changeStatusFn('${changeStatusUrl}')" name="send_push" value="1" ${row.send_push == 1 ? "checked" : ''}>
                            <span></span>
                        </label>
                    </span>`;
                    }
                },
                {
                    data: 'send_attachment',
                    className: 'text-center limited_width',
                    render: function(data, type, row) {
                        let changeStatusUrl = `<?= site_url(); ?>admin/formviaform/notification/template/change-attachment-status/${row.id}/${row.send_attachment}`;
                        return `
                    <span class="m-switch m-switch--outline m-switch--info m-switch-sm">
                        <label>
                            <input type="checkbox" onchange="changeStatusFn('${changeStatusUrl}')" name="send_attachment" value="1" ${row.send_attachment == 1 ? "checked" : ''}>
                            <span></span>
                        </label>
                    </span>`;
                    }
                },
                {
                    data: 'created_at',
                    render: function(data, type, row) {
                        return formatJsDate(row.created_at);
                    }
                },
                {
                    data: null,
                    className: 'text-center action_tab',
                    render: function(data, type, row) {
                        let deleteUrl = `<?= site_url(); ?>admin/formviaform/notification/template/delete-new-template/${row.id}`;
                        return `
                    <div class="dropdown">
                        <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                            <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="<?= site_url('admin/formviaform/notification/template/edit-new-template/'); ?>${row.id}">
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

    function go() {
        window.history.back()
    }
</script>