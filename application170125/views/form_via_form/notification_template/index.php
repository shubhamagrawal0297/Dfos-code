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
        width:1%;
    }
    #sample_1 tbody td{
        width:10%;
        /* max-width: 400px; */
        text-align: left;
    }
    #sample_1 tbody .action_tab {
        width:3%;
    }
    .add_btns{
        height: 19px;
        margin-right: 5px;
        margin-bottom: 1px;
    }
</style>

<div class="m-content">
    <div class="mb-4" style="text-align: right;">
        <a href="<?= site_url('admin/module/list/controls/'.$module_id); ?>" class="btn btn-secondary float-left">
         Back
        </a>
        <a
            href="<?= site_url('admin/formviaform/notification/template/manage-template/'.$module_id); ?>"
            class="btn btn-primary mr-3">
            <img class="add_btns"
                src="<?= base_url('assets/image_used/manage_rule.svg')?>"
                alt="icon">
            Manage Template
        </a>
        <a
            href="<?= site_url('admin/formviaform/notification/template/add-new-rule/'.$module_id); ?>/create"
            class="btn btn-primary">
            <img class="add_btns"
                src="<?= base_url('assets/image_used/manage_template.svg')?>" alt="icon">
            Add New Rule
        </a>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <table
                    id="sample_1" aria-label="Table"
                    class="table-responsive table-bordered display nowrap"
                    style="width:100%"
                >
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
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
    integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
    integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer">
</script>
<script type="text/javascript">
    var templates = <?=json_encode($templates)?>;
    $(document).ready(function() {
        $('#sample_1').DataTable().destroy();
        // Initialize DataTable
        $('#sample_1').DataTable({
            order: [[0,'asc']],
            dom: 'Bfrtip',
            buttons: [{
                extend: 'excel',
                text: 'Export to Excel',
                filename: 'NotificationTemplates-<?=date("d-M-Y-H-i-s")?>',
                exportOptions: {
                    columns: ':visible:not(.no-export)'
                },
            }],
            pageLength: 10,
            'processing': true,
            'serverSide': true,
            'serverMethod': 'post',
            'ajax': {
                'url': '<?= site_url() ?>/admin/formviaform/notification/template/list-data',
                'data': function (d) {
                    d.module_id = <?=$module_id;?>
                }
            },
            columns: [
                {
                    data: 'id',
                    className: 'text-center limited_width',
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
                        let templateEditURL = `<?= site_url('admin/formviaform/notification/template/edit-new-template/');?>${row.template_id}`;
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
                    render: function(data, type, row){
                        let changeStatusUrl = `<?= site_url(); ?>admin/formviaform/notification/template/change-rule-status/${row.id}/${row.status}`;
                        return `<div class="">
                                    <span class="m-switch m-switch--outline m-switch--primary m-switch-sm">
                                        <label>
                                            <input type="checkbox"
                                                onchange="changeStatusFn('${changeStatusUrl}')"
                                                name="rule_status" value="1"
                                                ${row.status == 1 ? "checked":''}
                                            >
                                            <span></span>
                                        </label>
                                    </span>
                                </div>`;
                    }
                },
                // controls
                {
                    data: null,
                    className: 'text-center action_tab',
                    render: function(data, type, row) {
                        let deleteUrl = `<?= site_url(); ?>admin/formviaform/notification/template/delete-new-rule/${row.id}`;

                        let html = `<div class="text-center">
                                            <a class="btn btn-primary btn-sm ml-1"
                                                href="<?= site_url('admin/formviaform/notification/template/add-new-rule'); ?>/${row.id}/update"
                                                title="Edit">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a onclick="showSweetAlert(\'${deleteUrl}\')"
                                                class="btn btn-danger btn-sm ml-2"
                                                title="Delete">
                                                <i class="fa fa-trash text-white"></i>
                                            </a>
                                    </div>`;
                                    
                        return html;
                    },
                }
            ],
            aoColumnDefs: [{
                bSortable: false,
                // aTargets: [-1]
            }]
        });
    });

    function changeStatusFn(url)
    {
        $.ajax({
            type: 'GET',
            url: url,
            dataType:"json",
            success: function (data)
            {
                console.log(data);
                $('#sample_1').DataTable().ajax.reload(null, false);
                Swal.fire(data.message,"");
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