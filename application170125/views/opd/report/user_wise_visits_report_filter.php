<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
	<thead>
		<tr>
			<th>S.No</th>
			<th>Name</th>
			<th>Employee Id</th>
			<th>Visits count</th>
			<th>Department</th>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($patient_visit)){
			$i_count = 0;
			foreach ($patient_visit as $p_key => $p_row) { $i_count++; ?>
			<tr>
				<td><?=$i_count;?></td>
				<td><?=$p_row->employee_name;?></td>
				<td><?=$p_row->employee_id_no;?></td>
				<td><?=$p_row->total_visit;?></td>
				<td><?=$p_row->department_name;?></td>
			</tr>
			<?php }
		} ?>
	</tbody>
</table>
<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
</script>