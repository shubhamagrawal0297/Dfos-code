<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
	$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"closuretimetask_report"));
	$ticket_no_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"ticket_no");
	$task_closure_time_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"task_closure_time");
?>
<style type="text/css">
	.borderremove {
		border-left: 0 !important;
		border-right: 0  !important;
	}
</style>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%;">
	<thead>
		<tr>
			<?php if($ticket_no_clm->is_display): ?>
				<th><?=$ticket_no_clm->columnName;?></th>
			<?php endif;?>
			<?php if(!$subforms):?>
				<?php if($task_closure_time_clm->is_display): ?>
					<th><?=$task_closure_time_clm->columnName;?></th>
				<?php endif;?>
			<?php endif; ?>
			<?php foreach ($subforms as $keyF => $value_form) : ?>
				<?php if($task_closure_time_clm->is_display): ?>
					<th><?=$task_closure_time_clm->columnName;?></th>
				<?php endif;?>
				<th><?=$value_form->fvf_sub_form_name;?></th>
				<th>MTTA-<?=$keyF+1;?></th>
			<?php endforeach;?>
		</tr>
	</thead>
	<tbody>
		<?php
			$mtta_minit = array();
			foreach ($formaudits as $key => $value) { 
				$lastclosedNc = $this->FormViaFormReportModel->getLastClosedNCDetail($value->fvf_main_audit_id);
		?>
			<tr>
				<?php if($ticket_no_clm->is_display): ?>
				<td><a href="<?=site_url();?>admin/formviaform/report/detailed/form/audits/<?=$value->fvf_main_form_id;?>?fvf_main_audit_id=<?=$value->fvf_main_audit_id;?>"><?=$value->fvf_main_audit_id;?></a></td>
				<?php endif;?>
				<?php if(!$subforms):?>
					<?php if($task_closure_time_clm->is_display): ?>
						<td><?=$lastclosedNc->task_completion_at;?></td>
					<?php endif;?>
				<?php endif; ?>
				<?php foreach ($subforms as $keyF => $value_form) : 
					
					$array_arg = array("fvf_sub_form_id"=>$value_form->fvf_sub_form_id,"fvf_main_audit_id"=>$value->fvf_main_audit_id,"deleted_at"=>"0000-00-00 00:00:00");
	        		$subform_audit = $this->Sitefunction->fetchData("form_via_form_sub_audits",$array_arg);

	        		$mtta = "";
	        		if($subform_audit){
	        			$seconds  = strtotime($subform_audit[0]->created_at) - strtotime($lastclosedNc->task_completion_at);
						$mtta = $this->Sitefunction->findDateDiffInMinutes($seconds);
						$mtta_minit[$value_form->fvf_sub_form_id][] = explode(' ', $mtta)[0];
	        		}

				?>
					<?php if($task_closure_time_clm->is_display): ?>
						<td><?=$lastclosedNc->task_completion_at;?></td>
					<?php endif;?>
					<td><?=$subform_audit ? $subform_audit[0]->created_at : "";?></td>
					<td><?=$mtta;?></td>
				<?php endforeach;?>
			</tr>
		<?php
			}
		?>

		<?php if($mtta_minit): ?>
		<tr>
			<?php if($ticket_no_clm->is_display): ?>
			<th class="borderremove"></th>
			<?php endif;?>
			<?php if(!$subforms):?>
				<?php if($task_closure_time_clm->is_display): ?>
					<th class="borderremove"></th>
				<?php endif;?>
			<?php endif; ?>
			<?php 
				foreach ($subforms as $keyF => $value_form) : 
					$mtta_minitform = $mtta_minit ? $mtta_minit[$value_form->fvf_sub_form_id] : array();
					$avg = $mtta_minitform ? array_sum($mtta_minitform) / count($mtta_minitform) : "";
			?>
				<?php if($task_closure_time_clm->is_display): ?>
				<th class="borderremove"></th>
				<?php endif;?>
				<th class="borderremove"></th>
				<th class="borderremove" style="border-right: 1px solid lightgrey !important;">AVG : <?=$avg ? round($avg)." minutes" : "";?></th>
			<?php endforeach;?>
		</tr>
		<?php endif;?>
		
	</tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>