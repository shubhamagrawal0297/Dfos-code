<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
	$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"checksheetaudit_report"));
	$id_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"id");
	$audit_date_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audit_date");
	$report_pdf_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"report_pdf");
	$checksheet_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"checksheet");
	$site_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"site");
	$plant_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"plant");
	$area_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"area");
	$audited_by_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audited_by");
	$auditor_signature_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"auditor_signature");
	$approval_status_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"approval_status");
	$nc_status_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"nc_status");
	$qrcode_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audit_qr_code");
?>

<table id="sample_1" class="table table-bordered display table-responsive" style="width:100%">
	<thead>
		<tr>
			<?php if($id_clm->is_display): ?>
			<th><?=$id_clm->columnName;?></th>
			<?php endif;?>

			<?php if($audit_date_clm->is_display): ?>
			<th><?=$audit_date_clm->columnName;?></th>
			<?php endif;?>
			<?php if(empty($report_type) || $report_type != 'parameter') : ?>
				<?php if($report_pdf_clm->is_display): ?>
				<th><?=$report_pdf_clm->columnName;?></th>
				<?php endif;?>
				<th>Observation</th>
			<?php endif; ?>
			<?php if($checksheet_clm->is_display): ?>
			<th><?=$checksheet_clm->columnName;?></th>
			<?php endif;?>

			<?php if($site_clm->is_display): ?>
			<th><?=$site_clm->columnName;?></th>
			<?php endif;?>

			<?php if($plant_clm->is_display): ?>
			<th><?=$plant_clm->columnName;?></th>
			<?php endif;?>

			<?php if($area_clm->is_display): ?>
			<th><?=$area_clm->columnName;?></th>
			<?php endif;?>

			<?php if($audited_by_clm->is_display): ?>
			<th><?=$audited_by_clm->columnName;?></th>
			<?php endif;?>

			<?php if($auditor_signature_clm->is_display): ?>
			<th><?=$auditor_signature_clm->columnName;?></th>
			<?php endif;?>

			<?php if($approval_status_clm->is_display): ?>
			<th><?=$approval_status_clm->columnName;?></th>
			<?php endif;?>

			<?php if($nc_status_clm->is_display): ?>
			<th><?=$nc_status_clm->columnName;?></th>
			<?php endif;?>

			<?php if($qrcode_clm->is_display): ?>
			<th><?=$qrcode_clm->columnName;?></th>
			<?php endif;?>

		</tr>
	</thead>
	<tbody>
	<?php
		foreach ($audit_list as $key => $value) {
			$approvers="";
			if($value->approver_users){
				$approvers = $this->User->getUsernamesFromIds($value->approver_users);
			}
			$value->approve_status_name = !$value->approver_users ? "N/A" : $value->approve_status_name;
			$array_arg = array("site_id"=>$value->site_id,"plant_id"=>$value->plant_id);
			$infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
	?>
		<tr>
			<?php if($id_clm->is_display): ?>
				<td>
					<?php if(empty($report_type) || $report_type != 'parameter') { ?>
						<?php if($value->fvf_main_form_id == 20) : ?>
							<a href="<?=site_url();?>admin/hero/supplier/audit/view/<?=$value->fvf_main_audit_id;?>" class="btn btn-light-primary font-weight-bold"><?=$value->fvf_main_audit_id;?></a>
						<?php else: ?>
							<a href="<?=site_url();?>admin/hero/supplier/audit/show/<?=$value->fvf_main_audit_id;?>" class="btn btn-light-primary font-weight-bold"><?=$value->fvf_main_audit_id;?></a>
						<?php endif; ?>
					<?php }else{ ?>
						<a href="<?=site_url();?>admin/hero/parameter/audit/show/<?=$value->fvf_main_audit_id;?>" class="btn btn-light-primary font-weight-bold"><?=$value->fvf_main_audit_id;?></a>
					<?php } ?>
	            </td>
        	<?php endif;?>

        	<?php if($audit_date_clm->is_display): ?>
				<td><?=date("d/m/Y h:i A",strtotime($value->created_at));?></td>
			<?php endif;?>
			<?php if(empty($report_type) || $report_type != 'parameter') : ?>
				<?php if($report_pdf_clm->is_display): ?>
					<td>
						<a href="<?=site_url();?>admin/formviaform/report/checksheetaudit/pdfreport/<?=$value->fvf_main_audit_id;?>">Export PDF</a>
					</td>
				<?php endif;?>
				<td>
					<a class="btn action_btn consumption_btn" rel="<?=$value->fvf_main_audit_id;?>" title="Observation"><i class="flaticon-file-1"></i></a> 
				</td>
			<?php endif; ?>
			<?php if($checksheet_clm->is_display): ?>
				<td><?=$value->fvf_main_form_name;?></td>
			<?php endif;?>

			<?php if($site_clm->is_display): ?>
				<td><?=$infra_data->site_name;?></td>
			<?php endif;?>

			<?php if($plant_clm->is_display): ?>
				<td><?=$infra_data->plant_name;?></td>
			<?php endif;?>

			<?php if($area_clm->is_display): ?>
				<td><?=$value->area_name;?></td>	
			<?php endif;?>	

			<?php if($audited_by_clm->is_display): ?>				
				<td><?=$value->audited_by;?></td>
			<?php endif;?>

			<?php if($auditor_signature_clm->is_display): ?>
				<td>
					<?php if($value->auditor_signature):?>
						<img src="<?=site_url();?>uploads/form_via_form/auditor_signature/<?=$value->auditor_signature;?>" width="100">
					<?php endif;?>
				</td>
			<?php endif;?>

			<?php if($approval_status_clm->is_display): ?>
				<td class="<?=$value->approve_status_name;?>"><?=$value->approve_status_name;?><?=$value->approve_status_name == "Pending" && $approvers ? " (".$approvers.")" : "";?></td>
			<?php endif;?>

			<?php if($nc_status_clm->is_display): ?>
				<td class="<?=$value->nc_status;?>"><?=$value->nc_status_name;?></td>
			<?php endif;?>

			<?php if($qrcode_clm->is_display): ?>
			<td>
				<?php
					$qrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$value->fvf_main_audit_id.".png";
					$is_qrcode = file_exists($qrpath) ? "yes" : NULL;
					if($is_qrcode):
				?>
					<a href="<?=site_url().$qrpath;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url().$qrpath;?>" width="50"></a>
				<?php endif;?>
			</td>
			<?php endif;?>

		</tr>
	<?php
		}
	?>
	</tbody>
</table>

<script type="text/javascript">
	var table = $('#sample_1').DataTable( {
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    } );
</script>