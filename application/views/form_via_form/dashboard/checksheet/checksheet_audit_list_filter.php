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
				Report PDF
			</th>
			<th>
				Checksheet
			</th>
			<th>
				Area
			</th>
			<th>
				Audited By
			</th>
			<th>
				Auditor Signature
			</th>
			<th>
				Approval Status
			</th>
			<th>
				NC status
			</th>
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
	?>
		<tr>
			<td>
				<a href="<?=site_url();?>admin/formviaform/report/view/<?=$value->fvf_main_audit_id;?>" class="btn btn-light-primary font-weight-bold"><?=$value->fvf_main_audit_id;?></a>
            </td>
			<td><?=date("d/m/Y h:i A",strtotime($value->created_at));?></td>
			<td>
				<a href="<?=site_url();?>admin/formviaform/report/checksheetaudit/pdfreport/<?=$value->fvf_main_audit_id;?>">Export PDF</a>
			</td>
			<td><?=$value->fvf_main_form_name;?></td>						
			<td><?=$value->area_name;?></td>						
			<td><?=$value->audited_by;?></td>
			<td>
				<?php if($value->auditor_signature):?>
					<img src="<?=site_url();?>uploads/form_via_form/auditor_signature/<?=$value->auditor_signature;?>" width="100">
				<?php endif;?>
			</td>
			<td class="<?=$value->approve_status_name;?>"><?=$value->approve_status_name;?><?=$value->approve_status_name == "Pending" && $approvers ? " (".$approvers.")" : "";?></td>
			<td class="<?=$value->nc_status;?>"><?=$value->nc_status_name;?></td>
		</tr>
	<?php
		}
	?>
	</tbody>
</table>

<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>