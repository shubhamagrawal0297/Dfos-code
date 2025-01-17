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

    #sample_1 tbody td{
        width:15%;
        /* max-width: 400px; */
        text-align: left;
    }
    #sample_1 tbody .limited_width {
        width:1%;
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

    <div class="mb-4">
        <div style="text-align: right;">
            <a href="<?= site_url('admin/formviaform/notification/template/'.$module_id); ?>" class="btn btn-secondary float-left">Back</a>
            <a href="<?= site_url('admin/formviaform/notification/template/create-new-template/'.$module_id); ?>" class="btn btn-primary mr-3"><img alt="icon" class="add_btns" src="<?= base_url('assets/image_used/manage_template.svg')?>"> Add New Template</a>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        
        <div class="m-portlet__body">
            <h4 class="bold mb-5"><b>Manage Templates</b></h4>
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
<?php $this->load->view("layout/DatatableJsCss"); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#sample_1').DataTable().destroy();
        // Initialize DataTable
        $('#sample_1').DataTable({
            order: [],
            dom: 'Bfrtip',
            buttons: [{
                extend: 'excel',
                text: 'Export to Excel',
                filename: 'EmailTemplateList-<?=date("d-M-Y-H-i-s")?>',
                exportOptions: {
                    columns: ':visible:not(.no-export)'
                },
            }],
            pageLength: 10,
            'processing': true,
            'serverSide': true,
            'serverMethod': 'post',
            'ajax': {
                'url': '<?= site_url() ?>/admin/formviaform/notification/template/manage-template-list',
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
                    data: 'template_name'
                },
                {
                    data: 'send_push',
                    className: 'text-center limited_width',
                    render: function(data, type, row){
                        let changeStatusUrl = `<?= site_url(); ?>admin/formviaform/notification/template/change-push-notification-status/${row.id}/${row.send_push}`;
                        return `<div class="">
                                    <span class="m-switch m-switch--outline m-switch--primary m-switch-sm">
                                        <label>
                                            <input type="checkbox"
                                                onchange="changeStatusFn('${changeStatusUrl}')"
                                                name="send_push" value="1"
                                                ${row.send_push == 1 ? "checked":''}
                                            >
                                            <span></span>
                                        </label>
                                    </span>
                                </div>`;
                    }
                },
                {
                    data: 'send_attachment',
                    className: 'text-center limited_width',
                    render: function(data, type, row){

                        let changeStatusUrl = `<?= site_url(); ?>admin/formviaform/notification/template/change-attachment-status/${row.id}/${row.send_attachment}`;
                        return `<div class="">
                                    <span class="m-switch m-switch--outline m-switch--info m-switch-sm">
                                        <label>
                                            <input type="checkbox"
                                                onchange="changeStatusFn('${changeStatusUrl}')"
                                                name="send_attachment" value="1"
                                                ${row.send_attachment == 1 ? "checked":''}
                                            >
                                            <span></span>
                                        </label>
                                    </span>
                                </div>`;
                    }
                },
                {
                    data: 'created_at',
                    render: function(data, type, row) {
                        return formatJsDate(row.created_at);
                    }
                },
                // controls
                {
                    data: null,
                    className: 'text-center action_tab', 
                    render: function(data, type, row) {
                        let html = '';
                        html += '<div class="text-center">';
                        let deleteUrl = '<?= site_url(); ?>admin/formviaform/notification/template/delete-new-template/'+row.id;
                        html += '<a class="btn btn-transparent btn-sm ml-2" href="<?= site_url(); ?>admin/formviaform/notification/template/edit-new-template/'+row.id+'" title="Edit"><i class="fa fa-pencil"></i></a>';
                        html += '<a onclick="showSweetAlert(\''+deleteUrl+'\')" class="btn btn-danger btn-sm text-white ml-2" title="Delete"><i class="fa fa-trash"></i></a>';
                        html += '</div>';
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

    function go() {
        window.history.back()
    }
</script>