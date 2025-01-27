<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
	<thead>
		<tr>
			<th>Action</th>
			<th>Employee ID</th>
			<th>Patient Name</th>
			<th>Visit Date Time</th>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($patient_list) && $patient_list != false) : ?>
			<?php foreach ($patient_list as $key => $row) : ?>
				<tr>
					<td>
						<a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/opd/OPDDashboardController/empVisitDelete/<?=$row->employee_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
						<a class="btn action_btn" title="View" href="<?=site_url();?>/admin/opd/employee/visit/<?=$row->employee_id;?>"><i class="fa fa-eye deleteIcon"></i></a>
					</td>
					<td><?=$row->employee_id_no;?></td>
					<td><?=$row->firstname;?> <?=$row->lastname;?></td>
					<td><?=$row->created_at;?></td>
				</tr>
			<?php endforeach; ?>
		<?php endif; ?>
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