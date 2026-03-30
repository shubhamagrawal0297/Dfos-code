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
				Action
			</th>
		</tr>
	</thead>
	<tbody>
	<?php
		foreach ($audit_list as $key => $value) {
	?>
		<tr>
			<td><?=$value->fvf_main_audit_id;?></a></td>
			<td><?=date("d/m/Y",strtotime($value->created_at));?></td>
			<td><?=$value->fvf_main_form_name;?></td>						
			<td><?=$value->audited_by;?></td>
			<td>
				<form action="<?= site_url('admin/formviaform/report/audit/delete'); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete?');">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
				<input type="hidden" name="fvf_main_audit_id" value="<?=$value->fvf_main_audit_id?>">
					<button type="submit" style="background: none; border: none; cursor: pointer;">
						<i class="fa fa-trash-o deleteIcon"></i>
					</button>
				</form>
			</td>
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