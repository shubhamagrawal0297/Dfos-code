<?php $total_count_array = array(); ?>
<div class="table-responsive">
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<?php if(!empty($headerList)) : ?>
				<?php 
				if(!empty($headerList)){
					foreach ($headerKey as $hhkey => $hrow) { ?>
						<th><?=$headerList[$hrow];?></th>
					<?php }
				}
				?>
			<?php endif; ?>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($data_array) && count($data_array) > 0 ) : ?>
			<?php foreach ($data_array as $key => $row) { ?>

				<tr>
					<?php foreach ($headerKey as $hhkey => $hrow) { ?>
						<td><?=$row[$hrow] ?? '';?></td>
					<?php } ?>
				</tr>
			<?php } ?>
		<?php endif; ?>
	</tbody>
</table>
</div>
<?php //echo "<pre>";print_r($total_count_array); ?>
<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": "No Analogue Tags Found!"
	    }
    });
</script>