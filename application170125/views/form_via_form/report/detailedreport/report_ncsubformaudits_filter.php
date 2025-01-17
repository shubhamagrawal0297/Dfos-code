<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
	
	// $report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"form_report"));

	// $sr_no = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sr_no");
	// $area_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"area_column");
	// $breadkdown_raised = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breadkdown_raised");
	// $breadkdown_closed = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breadkdown_closed");
	// $breakdown_completionRemark = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breakdown_completionRemark");
	// $breakdown_completionImage = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breakdown_completionImage");
	// $start_dateColumn = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"start_date");
	// $end_dateColumn = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"end_date");
	// $mttr_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"mttr_column");
	// $prod_loss_bd = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"prod_loss_bd");
	// $qrcode_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audit_qr_code");

	// $qty = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"qty");
	// $qty_approved_by = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"qty_approved_by");
?>
<style type="text/css">.editAnswer{text-decoration: underline;cursor: pointer;}</style>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>NC ID</th>
			<?php foreach ($formquestions as $key => $value) : ?>
				<th><?=$value->fvf_sub_field_name;?></th>
				
				<?php if($value->fvf_sub_field_type == 'Material' && $value->is_value && $qty->is_display): ?><th>Qty</th><?php endif;?>
				<?php if($value->is_value_approval && $qty_approved_by->is_display):?><th>Approved By</th><?php endif;?>

			<?php endforeach;?>
			
			
			<th>Closed By</th>
			<th>Closed At</th>

		</tr>
	</thead>
	<tbody>
		<?php 
			foreach ($formaudits as $key => $value) : 

				$auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
				$area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$value->area_id),"department_name");
		?>
			<tr>
				
				<td 1><?=$value->nc_id?></td>
				<?php

				

				foreach ($formquestions as $keyQ => $value_q) : 
					
					$array_answer = array("fvf_sub_audit_id"=>$value->fvf_sub_audit_id,"question_id"=>$value_q->fvf_sub_field_id);
					
					$multiAnswers = $this->FormViaFormReportModel->detailedReportSubFormAuditAnswers1($array_answer)[0];

				?>
					<td><?=$multiAnswers->answer?></td>
				<?php endforeach;?>
				<td><?=$auditor_data ? $auditor_data->firstname." ".$auditor_data->lastname : "";?></td>
				<td><?=$value->created_at?></td>
				

				

			</tr>
		<?php endforeach;?>
	</tbody>
</table>

<!-- Edit model -->
<div class="modal fade" id="auditEdit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Audit Answer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="auditEditData"></div>
            </div>
        </div>
    </div>
</div>
<!-- End edit model -->

<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        //"paging": false,
    });
</script>