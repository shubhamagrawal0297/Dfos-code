<?php $this->load->view("layout/header");?>

<style type="text/css">
	.Approved{
		background: green;
		color: white;
	}
	.Rejected{
		background: red;
		color:white;
	}
	.Pending{
		background: orange;
		color:black;
	}
    .active_btn{
        border:2px solid black;
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Audit approvals
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
            <div class="filter mb-2">
                <a href="<?=site_url();?>admin/web/formviaform/approval/audit-list" class="btn btn-alert Pending <?=!$activebtn ? 'active_btn' : ''?>">Pending</a>
                <a href="<?=site_url();?>admin/web/formviaform/approval/audit-list?activebtn=2" class="btn btn-success <?=$activebtn == 2 ? 'active_btn' : ''?>">Approved</a>
                <a href="<?=site_url();?>admin/web/formviaform/approval/audit-list?activebtn=3" class="btn btn-danger <?=$activebtn == 3 ? 'active_btn' : ''?>">Rejected</a>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Audit Date</th>
                        <th>Form Name</th>
                        <th>Audited By</th>
                        <th>Approve Status</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <div class="row mt-2">
                <div class="col-md-12" style="text-align: right;">
                    <button class="btn btn-primary" id="prevBtn">Previous</button>
                    <button class="btn btn-primary" id="nextBtn">Next</button>
                </div>
            </div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $(document).ready(function() {
        var start = 0; // Initial start value
        var activebtn = `<?=$activebtn;?>`;
        var dataTable = $('#sample_1').DataTable({
            order: [],
            dom: 'lBfrtip',
            buttons: ['excel'],
            pageLength: 10,
            paginate:false,
            lengthChange: false,
            searching: false,
            processing: true,
            serverSide: true,
            ordering: false,
            info: false,
            serverMethod: 'post',
            ajax: {
                url: site_url + 'admin/form_via_form/webaudit/v3web/FormWebApprovalController/approvalListAjax',
                data: function(d) {
                    d.start_new = start;
                    d.activebtn = activebtn;
                }
            },
            deferRender: true,
            columns: [
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        html_action += `<a href="${site_url}admin/web/formviaform/approval/audit-detail/${detail.fvf_main_audit_id}?adata=${detail.adata}" class="btn btn-light-primary font-weight-bold" style="color:#283da7">${detail.fvf_main_audit_id}</a>`;
                        return html_action;
                    },
                },
                { data: "audit_date", name: "audit_date" },
                { data: "fvf_main_form_name", name: "fvf_main_form_name" },
                { data: "audited_by", name: "audited_by" },
                { data: "approve_status_name", name: "approve_status_name" }
            ],
            "createdRow": function(row, data, dataIndex) {
                var approveStatus = data.approve_status;
                var backgroundColor = '';
                var fnColor = "";
                if(approveStatus == 0){
                    backgroundColor = 'orange';
                    fnColor = "black";
                }else if(approveStatus == 1){
                    backgroundColor = "#00a963";
                    fnColor = "white";
                }else{
                    backgroundColor = "#f4516c";
                    fnColor = "black";
                }
                // Apply the background color to the row
                $(row).css('background-color', backgroundColor);
                $(row).css('color', fnColor);
            }
        });

        // Custom next and previous buttons
        $('#nextBtn').on('click', function() {
            start = parseInt(start) + 10;
            dataTable.ajax.reload();
        });
        $('#prevBtn').on('click', function() {
            if (start > 10) {
                start -= 10;
            }else{
                start = 0;
            }
            dataTable.ajax.reload();
        });
    });

</script>