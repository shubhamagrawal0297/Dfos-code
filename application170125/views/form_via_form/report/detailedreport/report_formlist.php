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
						<th>ID</th>
						<th>Main Form Name</th>
						<!-- <th>Secondary Form Name</th> -->
						<!-- <th>DateTime</th> -->
					</tr>
				</thead>
				<tbody>
				<?php
					foreach ($formlist as $key => $value) {
						// $secondary_form = $this->FormViaFormReportModel->get_secondary_form_data($value->fvf_main_audit_id);
				?>
					<tr>
						<td>
						<?php if($type == 'checksheetaudit'):?>
							<a href="<?=site_url();?>admin/formviaform/report/checksheetaudit-new/list/<?=$value->fvf_main_form_id;?>"><?=$value->fvf_main_form_id;?></a>
						<?php else:?>
							<a href="<?=site_url();?>admin/formviaform/report/detailed/form/audits/<?=$value->fvf_main_form_id;?>"><?=$value->fvf_main_form_id;?></a>
						<?php endif;?>
						</td>
						<td><?=$value->fvf_main_form_name;?></td>
						<!-- <td><?=$secondary_form;?></td> -->
						<!-- <td><?=$value->created_at;?></td> -->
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