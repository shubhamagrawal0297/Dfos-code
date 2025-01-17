<div class="m-portlet__body">
	<table id="sample_2" class="table-bordered display nowrap" style="width:100%">
		<thead>
			<tr>
				<th>ID</th>
				<th>Question</th>
				<th>Answer</th>
				<th>Created At</th>
			</tr>
		</thead>
		<tbody>
			<?php if(!empty($question_data)) :  ?>
				<?php foreach ($question_data as $key => $value) : ?>
					<tr>
						<td><?=($key + 1);?></td>
						<td><?=($value->question_name ?? "");?></td>
						<td><?=($value->answer ?? "");?></td>
						<td><?=($value->created_at ?? "");?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>
<script type="text/javascript">
	$('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>