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
				<a href="<?=site_url();?>admin/formviaform/report/audit/delete/<?=$value->fvf_main_audit_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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