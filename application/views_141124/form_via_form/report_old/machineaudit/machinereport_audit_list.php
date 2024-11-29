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
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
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
							Audited By
						</th>
						<th>
							Machine
						</th>
					</tr>
				</thead>
				<tbody>
				<?php
					foreach ($audit_list as $key => $value) {
						$machinedata = $this->FormViaFormReportModel->getMachineReportMachineData($value->fvf_main_audit_id);
				?>
					<tr>
						<td>
							<a href="<?=site_url();?>admin/formviaform/report/machineaudit/view/<?=$value->fvf_main_audit_id;?>" class="btn btn-light-primary font-weight-bold"><?=$value->fvf_main_audit_id;?></a>
                        </td>
						<td><?=date("d/m/Y",strtotime($value->created_at));?></td>
						<td><?=$value->fvf_main_form_name;?></td>						
						<td><?=$value->audited_by;?></td>
						<td><?=$machinedata->answer;?></td>
					</tr>
				<?php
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
</script>