<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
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
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Main audit approvals
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>
							ID
						</th>
						<th>
							Audit Date
						</th>
						<th>
							Main Form Name
						</th>
						<th>
							Submitted By
						</th>
						<th>
							Approve Status
						</th>
						<th>
							Approved by
						</th>
					</tr>
				</thead>
				<tbody>
				<?php
					foreach ($audit_list as $key => $value) {

						if($value->module_type == "form_via_form"):
				?>
					<tr>
						<td>
							<a href="<?=site_url();?>admin/web/formviaform/main/auditedform/approval/view/<?=$value->fvf_main_audit_id;?>" class="btn btn-light-primary font-weight-bold"><?=$value->fvf_main_audit_id;?></a>
                        </td>

						<td><?=date("d/m/Y h:i A",strtotime($value->created_at));?></td>
						<td><?=$value->checksheet_name;?></td>						
						<td><?=$value->audited_by_name;?></td>
						<td class="<?=$value->approve_status_name;?>"><?=$value->approve_status_name;?></td>
						<td><?=$value->approved_by_name;?></td>
					</tr>
				<?php
						endif;
					}
				?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
	        order: [],
	        buttons: [
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
	        ],
        });
    });
</script>