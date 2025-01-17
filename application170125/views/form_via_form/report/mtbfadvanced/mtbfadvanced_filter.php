<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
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
			<th style="border-bottom: 0 !important;">Machine</th>
			<th>AVG</th>
			<?php foreach ($formaudits as $keyA => $value_audit) : ?>
				<th>MTBF-<?=$keyA+1;?></th>
			<?php endforeach;?>
		</tr>

	</thead>
	<tbody>
		
		<tr>
			<th style="border-top: 0 !important;"></th>
			<th></th>
			<?php foreach ($formaudits as $keyA => $value_audit) : ?>
				<th><?=date("d.m.Y",strtotime($value_audit->created_at));?></th>
			<?php endforeach;?>
		</tr>

		<?php
			foreach ($machines as $key => $value_machine) { 

				$array_arg = array("fvf_main_form_id"=>$form_id,"fromdate"=>$fromdate,"todate"=>$todate,"resource_id"=>$value_machine->machine_id);
        		$formaudits_mtbf = $this->FormViaFormReportModel->mtbfAdvancedAuditsMtbf($array_arg);
		?>
			<tr>
				<th><?=$value_machine->machine_name;?></th>
        		<th><?=isset($formaudits_mtbf['avg']) ? $formaudits_mtbf['avg']->avg_value : "";?></th>
        		
        		<?php
        			foreach ($formaudits as $keyA => $value_audit) :
        				$audit_data = $formaudits_mtbf[$value_audit->fvf_main_audit_id];
				?>
					<td><?=$audit_data ? $audit_data->mtbf : "";?></td>
				<?php endforeach;?>
			</tr>
		<?php
			}
		?>
	</tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        "ordering": false,
        order: [],
        "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
</script>