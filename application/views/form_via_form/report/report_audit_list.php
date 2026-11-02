<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

$min_date = !empty($_GET['min_date']) ? $_GET['min_date'] : date('m/d/Y', strtotime('-1 month'));
$max_date = !empty($_GET['max_date']) ? $_GET['max_date'] : date('m/d/Y');
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id" => $module_id, "report_type" => "audit_report"));
$id_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "id");
$audit_date_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "audit_date_list");
$proxy_date_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "proxy_date_list");
$main_form_name_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "main_form_name");
$remark_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "remark");
$qr_code_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "qr_code");
$audited_by_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "audited_by");
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];// @maulik @20112024 ##userpersona
// @maulik @20112024 ##userpersona

$isAuditDeleteAvailable = $user_role == 2 ? true : false; //@kiran@23052025 bug- Delete option not showing Audit Report - Enable the delete option for Company Admins. For IT Admins, enable it only when a group is assigned and the delete option is permitted.

if(!empty($group_id) )
{
    $isAuditDeleteAvailable = $this->UserPersona->getAccessLevelData(array(
        "group_id" => $group_id, 
        "screen_slug"=>'audit_report',
        "access_level_slug"=>'audit_report_audit_delete'
    ));
}


?>
<?php $this->load->view("layout/header"); ?>

<style type="text/css">
    .dataTables_length {
        margin-right: 15px;
    }
</style>
<style type="text/css">
    .datepicker {
        z-index: 9999 !important;
    }

    .AuditView {
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
    }

    .AuditView>p {
        font-size: 13px;
    }

    .form-control1 {
        /*    display: block;*/
        /*    width: 100%;*/
        padding: 0.65rem 1.25rem;
        font-size: 1rem;
        line-height: 1.25;
        color: #495057;
        background-color: #fff;
        background-image: none;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        transition: border-color ease-in-out 0.15s, box-shadow ease-in-out 0.15s;
    }
   

    /* @maulik@20092024 ##swal */
    .swal2-icon.swal2-warning {
        font-size: 15px !important;/* Adjust the icon size as needed */
    }

    /* #@mitesh@15102025#BotRetrigger */
     /* Increase question column width */
    #sample_1 thead th:nth-child(9),
    #sample_1 tbody td:nth-child(9) {
        text-align: center;
        width: 400px !important;
        color:black
    }
    #sample_1 th:nth-child(5) {
        min-width: 250px;
    }
    #sample_1 th:nth-child(1),
    #sample_1 th:nth-child(2),
    #sample_1 th:nth-child(6),
    #sample_1 th:nth-child(9) {
        min-width: 30px !important;
        text-align: center !important;
    }

    #sample_1 th:nth-child(3){
        min-width: 150px;
    }

    #sample_1 th:nth-child(4) {
        min-width: 200px;
    }

    /* #sample_1 th:nth-child(6), */
    #sample_1 th:nth-child(7),
    /* #sample_1 th:nth-child(9), */
    #sample_1 th:nth-child(10) {
        min-width: 100px;
    }
    .btn-status{
        width: 100px !important;
    }
</style>
<!-- <script type="text/javascript" src="https://dev.dfos.co/app/assets/externaljscss/datatable/jquery.dataTables.min.js"></script> -->
<!-- <script type="text/javascript" src="https://dev.dfos.co/app/assets/externaljscss/moment.min.js"></script> -->
<!-- <script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.13.4/filtering/row-based/range_dates.js"></script> -->

<!-- End making Pagination and Proxy date Edit/Show :changes by vipin@14Apr2023 -->
<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="form-group">
                From date:
                <input type="text" id="min" name="min" value="<?php echo $min_date; ?>" class="min_max_date form-control1">

                To date:
                <input type="text" id="max" name="max" value="<?php echo $max_date; ?>" class="min_max_date form-control1">
                <input type="button" class="btn btn-primary" name="Filter" value="filter" id="filterButton">
            </div>
            <!-- @shraddha@27052024- multi delete -->
            <?php if($isAuditDeleteAvailable){?>
            <!-- <div>
                <button class="btn btn-primary" id="DelAuditBtn" onclick="deleteMultipleRecords()" name="Delete Audits" style="margin-bottom: 5px;">Delete Audits</button>
            </div> -->
            <?php } ?> <!-- End -->
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <!-- //@shraddha@27052024- multi delete -->
                        <th><input type="checkbox" id="select_all" value="" style="    width: 17px;height: 17px;vertical-align: top;" /></th>
                        <th style="text-align: center;" ><?= $id_clm->columnName; ?></th>
                        <th><?= $audit_date_clm->columnName; ?></th>
                        <th><?= $proxy_date_clm->columnName; ?></th>
                        <th><?= $main_form_name_clm->columnName; ?></th>
                        <th><?= $remark_clm->columnName; ?></th>
                        <th><?= $qr_code_clm->columnName; ?></th>
                        <th><?= $audited_by_clm->columnName; ?></th>
                        <th>Status</th>
                        <th style="text-align: center;">Action</th><!-- @maulik @20112024 ##userpersona -->
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="consumption_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Remark
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="consumption_div">

                </div>
            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
        </div>
    </div>
</div>
<!-- #@mitesh@15102025#BotRetrigger -->
<div class="modal fade" id="retrigger_bot_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Bot Re-Trigger
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="auditDateeditModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Audit Date Change : <span id="audit_id_span"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= site_url(); ?>admin/formviaform/report/edit-audit-date" method="post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_audit_id" id="edit_audit_audit_id" value="${detail.fvf_main_audit_id}">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-12">
                                <p><strong>Audit Date : </strong> <span id="audit_date_span"></span></p>
                                <div class="form-group m-form__group">
                                    <label class="form-label">Audit Date</label>
                                    <input type="text" name="audit_date" id="audit_date_val" class="form-control audit_date_cls" value="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <p><strong>Proxy Date : </strong> <span id="proxy_date_span"></span></p>
                                <div class="form-group m-form__group">
                                    <label class="form-label">Proxy Date</label>
                                    <input type="text" name="proxy_date" id="proxy_date_val" class="form-control audit_date_cls" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </div>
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
<style>
    .dataTables_filter input {
        background: url("<?=site_url();?>assets/image_used/Search.svg") no-repeat 10px center;
        padding-left: 35px; /* space for icon */
        width: 250px;
    }
    div.dt-buttons{
        right: 0 !important;
    }
    .custom-excel-btn{
		background: rgb(30, 62, 158) !important;
    	color: white !important;
	}
</style>
<script type="text/javascript">
var uploadPath = "<?=MAIN_UPLOAD_PATH;?>";
    $("#sample_1").on("click", ".consumption_btn", function() {
        var fvf_main_audit_id = $(this).attr("rel");
        if (fvf_main_audit_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormReportController/remarkView',
                data: {
                    fvf_main_audit_id: fvf_main_audit_id
                },
                success: function(response) {
                    $(".consumption_div").html(response);
                    $('#consumption_model').modal('toggle');
                }
            });
        }
    });
    $(".min_max_date").datepicker();
</script>

<script type="text/javascript">
    
    $(document).ready(function() {
        // @shraddha27052024- multiple delete
        $('#select_all').on('click',function(){
            if(this.checked){
                $('.checkbox').each(function(){
                    this.checked = true;
                });
            }else{
                $('.checkbox').each(function(){
                    this.checked = false;
                });
            }
            $("#DelAuditBtn").html("Delete Audits ("+$('.checkbox:checked').length+")");
        });
        $(document).on('click', '.checkbox', function() {
            if($('.checkbox:checked').length == $('.checkbox').length){
                $('#select_all').prop('checked',true);
            }else{
                $('#select_all').prop('checked',false);
            }
            $("#DelAuditBtn").html("Delete Audits ("+$('.checkbox:checked').length+")");
        });//end

        ajaxTableLoad();
    });

    // @maulik22072024- delete multiple audits
    // @maulik20092024-##swal replace swal with Swal.fire
    function deleteMultipleRecords() {
        if ($('.checkbox:checked').length > 0) {
            var checkbox_value = [];
            $('.checkbox:checked').each(function() {
                checkbox_value.push($(this).val());
            });
            var csrf_token = '<?=$this->security->get_csrf_hash();?>';
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: site_url + 'admin/formviaform/report/audit/multipledelete',
                        method: "POST",
                        data: { fvf_main_audit_ids: checkbox_value,csrf_token:csrf_token },
                        success: function(res) {
                            $("#DelAuditBtn").html("Delete Audits (0)");
                            ajaxTableLoad();
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Selected audit(s) has been deleted.', //@mitesh@30102024 - Message change
                                icon: 'success'
                            });
                        },
                        error: function(xhr, status, error) { //@mitesh@30102024 - error function added
                        if (xhr.status === 403) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Access denied. You do not have permission to perform this action.',
                                icon: 'warning'
                            });
                        } else {
                            console.log('Error:', error); // log other errors if needed
                        }
                    }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire({
                        title: 'Cancelled',
                        text: 'Selected audit(s) are safe', //@mitesh@30102024 - Message change
                        icon: 'error'
                    });
                }
            });

        } else {
            Swal.fire({
                title: 'No records selected',
                text: 'Please select at least one record to delete.',
                icon: "warning",
            });
            return false;
        }
    }
    // end@maulik

    function ajaxTableLoad(is_filter = null) {
        var showAdminColumns = <?php echo ($user_role == 2) ? 'true' : 'false'; ?>;
        // @maulik@20112024 ##userpersona
        var isAuditDeleteAvailable = `<?=$isAuditDeleteAvailable ? true : false;?>`;
        $('#sample_1').DataTable().destroy();
        var table = $('#sample_1').dataTable({
            order: [],
            dom: 'fBrtlip',
            // dom: '<"d-flex justify-content-between align-items-center mb-2"Bf>rtlip',
            scrollX: true,
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        // This tells DataTables to export all columns EXCEPT the last one (Action column)
                        columns: [1, 2, 3, 4, 5, 6, 7, 8] // Adjust the column indexes as needed (0-based index)
                    }
                },
            ],
            "language": {
                "search": "",  // removes the "Search:" label
                "searchPlaceholder": "Search", // keeps only placeholder
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            "drawCallback": function(settings) {
                $(".audit_date_cls").datepicker();
            },
            "lengthMenu": [10, 50, 100, 200, 500, 1000, 2000],
            initComplete: function() {
                <?php if ($isAuditDeleteAvailable) : ?>
                    $("div.dt-buttons").append(
                    '<button class="btn btn-primary" id="DelAuditBtn" onclick="deleteMultipleRecords()" name="Delete Audits" style="margin-bottom: 5px;">Delete Audits</button>'
                );
                <?php endif; ?>
            },
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/form_via_form/FormViaFormReportController/reportAuditListFilter',
                'data': function(data) {
                    data.mindate = $('#min').val(),
                        data.maxdate = $('#max').val()
                },

            },
            // 'deferRender': true,
            'columns': [
                //@shraddha27052024
                {
                    data: "",
                    visible: isAuditDeleteAvailable,// @maulik @20112024 ##userpersona
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        html_action += `<input type="checkbox" name="checked_id[]" class="checkbox" value="${detail.fvf_main_audit_id}"/>`;
                        return html_action;
                    },
                },//end
                {
                    data: "",
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        html_action += `<a href="${site_url}admin/formviaform/report/view/${detail.fvf_main_audit_id}?is_screen=audit" class="btn btn-light-primary font-weight-bold">${detail.fvf_main_audit_id}</a>`;
                        return html_action;
                    },
                },
                {
                    data: "",
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        html_action += moment(detail.created_at).format('DD/MM/YYYY h:mm A');
                        return html_action;
                    },
                },
                {
                    data: "",
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        html_action += moment(detail.proxy_date).format('DD/MM/YYYY h:mm A');
                        return html_action;
                    },
                },
                {
                    data: 'fvf_main_form_name'
                },
                {
                    data: "",
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        html_action += `<a class="btn action_btn consumption_btn" rel="${detail.fvf_main_audit_id}" title="Remark"><i class="flaticon-file-1"></i></a>`;
                        return html_action;
                    },
                },
                {
                    data: "",
                    className: 'text-center',
                    render: function(data, type, detail, meta) {
                        let html_action = '';
                        if (detail.auditQRcode != '') {
                            let auditqrpath = site_url + uploadPath + "uploads/form_via_form/audit_qrcodes/qrcodeaudit_" + detail.fvf_main_audit_id + ".png";
                            html_action += `<a href="${site_url}admin/checksheet/audit/qrcode/scanner/${detail.fvf_main_audit_id}" target="_blank" >
                                        <img src="${auditqrpath}" style="width: 40px;">
                                    </a>`;
                        }
                        return html_action;
                    },
                },
                {
                    className: 'text-center',
                    data: 'audited_by'
                },
                {
                    data: "",
                    className: 'text-center',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if(detail.is_draft_save == 1){
                            html_action += `<a href="javascript:void(0)" class="btn btn-status expired-color" title="Draft">Draft</a>`;
                        }else{
                            html_action += `<a href="javascript:void(0)" class="btn btn-status active-color" title="Completed">Completed</a>`;
                        }
                        return html_action;
                    },
                },
                {
                    data: "",
                    className: 'text-center',
                    visible: isAuditDeleteAvailable,// @maulik @20112024 ##userpersona
                    render: function(data, type, detail, meta) {
                        let html_action = '';
                        let created_at = moment(detail.created_at).format('DD/MM/YYYY');
                        let created_at1 = moment(detail.created_at).format('MM/DD/YYYY');
                        let proxy_date = moment(detail.proxy_date).format('DD/MM/YYYY');
                        let proxy_date1 = moment(detail.proxy_date).format('MM/DD/YYYY');
                        
                        // @maulik @20112024 ##userpersona
                        // if (isAuditDeleteAvailable) {
                        //     html_action += `<form id="deleteForm${detail.fvf_main_audit_id}" action="${site_url}admin/formviaform/report/audit/delete" method="POST" style="display: inline;">
                        //         <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                        //         <input type="hidden" name="fvf_main_audit_id" value="${detail.fvf_main_audit_id}">
                        //         <a href="javascript:void(0);" onclick="confirmDelete(${detail.fvf_main_audit_id})">
                        //             <i class="fa fa-trash-o deleteIcon"></i>
                        //         </a>
                        //     </form>`;
                        // }

                        // if (user_role == 2 || !isAuditDeleteAvailable) {
                            // html_action += `
                            //     <a data-toggle="modal" data-target="#auditDateedit${detail.fvf_main_audit_id}" style="cursor: pointer;">
                            //         <i class="fa fa-edit deleteIcon"></i>
                            //     </a>
                            //     <div class="modal fade" id="auditDateedit${detail.fvf_main_audit_id}" tabindex="-1" role="dialog" aria-hidden="true">
                            //         <div class="modal-dialog" role="document">
                            //             <div class="modal-content">
                            //                 <div class="modal-header">
                            //                     <h5 class="modal-title">Audit Date Change : ${detail.fvf_main_audit_id}</h5>
                            //                     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            //                         <span aria-hidden="true">&times;</span>
                            //                     </button>
                            //                 </div>
                            //                 <div class="modal-body">
                            //                     <form action="${site_url}admin/formviaform/report/edit-audit-date" method="post">
                            //                         <input type="hidden" name="fvf_main_audit_id" value="${detail.fvf_main_audit_id}">
                            //                         <div class="row">
                            //                             <div class="col-md-12">
                            //                                 <p><strong>Audit Date : </strong> ${created_at}</p>
                            //                                 <div class="form-group m-form__group">
                            //                                     <label class="form-label">Audit Date</label>
                            //                                     <input type="text" name="audit_date" class="form-control audit_date_cls" value="${created_at1}">
                            //                                 </div>
                            //                             </div>
                            //                         </div>
                            //                         <div class="row">
                            //                             <div class="col-md-12">
                            //                                 <p><strong>Proxy Date : </strong> ${proxy_date}</p>
                            //                                 <div class="form-group m-form__group">
                            //                                     <label class="form-label">Proxy Date</label>
                            //                                     <input type="text" name="proxy_date" class="form-control audit_date_cls" value="${proxy_date1}">
                            //                                 </div>
                            //                             </div>
                            //                         </div>
                            //                         <div class="row">
                            //                             <div class="col-12">
                            //                                 <button type="submit" class="btn btn-success">Update</button>
                            //                             </div>
                            //                         </div>
                            //                     </form>
                            //                 </div>
                            //             </div>
                            //         </div>
                            //     </div>`;
                        // }

                        // #@mitesh@15102025#BotRetrigger
                        // html_action+=`<a title="Bot Retrigger" target="_blank" style="cursor: pointer;" href="${site_url}admin/formviaform/report/get-bot/${detail.fvf_main_audit_id}/${detail.fvf_main_form_id}"> <img src="<?=site_url('assets/image_used/robot.png')?>" width="22" style="margin-left:6px;margin-bottom:11px">`;
                        // end
                        // return html_action;

                        if (isAuditDeleteAvailable) {

                            html_action += `<form id="deleteForm${detail.fvf_main_audit_id}" action="${site_url}admin/formviaform/report/audit/delete" method="POST" class="dropdown-item" >
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                <input type="hidden" name="fvf_main_audit_id" value="${detail.fvf_main_audit_id}">
                                <a href="javascript:void(0);" style="color: #575962;text-decoration: none;" onclick="confirmDelete(${detail.fvf_main_audit_id})">
                                    <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete
                                </a>
                            </form>`;
                        }

                        if (user_role == 2 || !isAuditDeleteAvailable) {
                            html_action += `<a class="dropdown-item editUserBtn" rel="${detail.fvf_main_audit_id}" data-id="${created_at}" data-id1="${created_at1}" data-id2="${proxy_date}" data-id3="${proxy_date1}"  href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>`;
                        }

                        html_action += `<a class="dropdown-item" target="_blank" href="${site_url}admin/formviaform/report/get-bot/${detail.fvf_main_audit_id}/${detail.fvf_main_form_id}"><img src="<?= site_url(); ?>assets/image_used/robot.png?>" alt="Log" rel="${detail.user_id}" class="logHistoryBtn"> Bot Retrigger </a>`;
                        <?php
                        //@mitesh@13052026#ChangeUserButtonForWorkspaceOnly
                        if(canShowWorkspaceReassignUsersAction($this->module_id)) {
                        ?>
                        html_action += `<a class="dropdown-item" target="_blank" href="${site_url}admin/formviaform/get-forms/${detail.fvf_main_audit_id}"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Reassign Users" rel="${detail.user_id}" class="logHistoryBtn"> Reassign Users </a>`;
                        <?php
                        }
                        ?>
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
            ],
        });
        var user_role = '<?= $user_role ?>';
        var id_clm = '<?= $id_clm->is_display; ?>';
        var audit_date_clm = '<?= $audit_date_clm->is_display; ?>';
        var proxy_date_clm = '<?= $proxy_date_clm->is_display; ?>';
        var main_form_name_clm = '<?= $main_form_name_clm->is_display; ?>';
        var remark_clm = '<?= $remark_clm->is_display; ?>';
        var qr_code_clm = '<?= $qr_code_clm->is_display; ?>';
        var audited_by_clm = '<?= $audited_by_clm->is_display; ?>';
        
        if (!isAuditDeleteAvailable) {//@kiran@23052025
            table.api().columns([0]).visible(false);
        }
        if (id_clm == 0) {
            table.api().columns([1]).visible(false);
        }
        if (audit_date_clm == 0) {
            table.api().columns([2]).visible(false);
        }
        if (proxy_date_clm == 0) {
            table.api().columns([3]).visible(false);
        }
        if (main_form_name_clm == 0) {
            table.api().columns([4]).visible(false);
        }
        if (remark_clm == 0) {
            table.api().columns([5]).visible(false);
        }
        if (qr_code_clm == 0) {
            table.api().columns([6]).visible(false);
        }
        if (audited_by_clm == 0) {
            table.api().columns([7]).visible(false);
        }
    }

    $('#filterButton').on('click', function() {
        base_url = '<?= site_url(); ?>';
        var min_date = $('#min').val();
        var max_date = $('#max').val();
        window.history.pushState('DFOS | Dashboard', 'Title', base_url + 'admin/formviaform/report/list?min_date=' + min_date + '&max_date=' + max_date);
        $('#sample_1').DataTable().draw();
        // ajaxTableLoad();
    });

    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete?')) {
            document.getElementById(`deleteForm${id}`).submit();
        }
    }

    // #@mitesh@15102025#BotRetrigger
    function retrigger(auditId,formId)
    {
        $.ajax({
            type: 'get',
            url: site_url + 'admin/form_via_form/FormViaFormReportController/getBot',
            data:{
                audit_id:auditId,
                form_id:formId,
            },
            success: function(response) {
                response = JSON.parse(response);
                if(response && response.status)
                {
                    $("#retrigger_bot_modal .modal-body").html(response.view);
                    $("#retrigger_bot_modal").modal("show");
                }
                else
                {
                    swal.fire("No bot found to retrigger")
                }
            }
        });
    }

    // @Nilesh@10032026Edit audit date model show/hide
    $(document).on("click", ".editUserBtn", function(e) {
        e.preventDefault();
        var fvf_main_audit_id = $(this).attr("rel");
        let createdAt = $(this).data('id');
        let proxyDate = $(this).data('id2');

        let createdAt_val = $(this).data('id1');
        let proxyDate_val = $(this).data('id2');

        $("#edit_audit_audit_id").val(fvf_main_audit_id);
        $("#audit_id_span").text(fvf_main_audit_id);
        $("#audit_date_span").text(createdAt);
        $("#audit_date_val").val(createdAt_val);
        $("#proxy_date_span").text(proxyDate);
        $("#proxy_date_val").val(proxyDate_val);
        $('#auditDateeditModel').modal('toggle');
    });

</script>
<!-- End making Pagination and Proxy date Edit/Show :changes by vipin@14Apr2023 -->