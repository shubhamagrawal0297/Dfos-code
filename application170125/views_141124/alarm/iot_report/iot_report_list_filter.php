<div class="table-responsive">
<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
	<thead>
		<tr>
			<?php if(!empty($table_header)) : ?>
				<?php foreach ($table_header as $key => $h_row) : ?>
					<?php if(!empty($h_row) && $h_row != '') : ?>
						<th>
							<?php
							if($h_row == 'shift_date'){
								echo 'Date';
							} else if($h_row == 'shift_hour'){
								echo 'hour';
							} else {
								echo (ucwords($h_row));	
							}?>
						</th>
					<?php endif;?>
				<?php endforeach; ?>
				<?php
				if($report_type == 'counter') {
					echo '<th>Remark</th>';
				}
				?>
			<?php endif; ?>
		</tr>
	</thead>
	<tbody>
	<?php if(!empty($datalist)) : ?>
		<?php foreach ($datalist as $key => $row) : ?>
			<tr data-rel="<?=$row['id']?>">
			<?php foreach ($header as $key => $h_row) : ?>
				<?php if(isset($h_row) &&  $h_row != 'id' && $h_row != 'created_at' && $h_row != 'shift' && array_key_exists($h_row,$row)) : ?>
					<td>
						<?php 
						if($h_row == 'limit_count'){
							echo round(($row[$h_row] * 100) / $row['total_count'], 2). '%';
						}
						else if($h_row == "shift_hour" ){
							$fromTime = date("H:i", strtotime($row[$h_row].":00"));
							$toTime = date("H:i", strtotime(1 + $row[$h_row].":00"));
							echo $fromTime.' - '.$toTime;
						}else if($h_row == "shift_date" ){
							echo date('d-m-Y',strtotime($row[$h_row]));	
						} 
						else {
							echo $row[$h_row];	
						}
						?>

					</td>
				<?php endif;?>
			<?php endforeach; ?>
			<?php
			if($report_type == 'counter') {
				echo '<td ><span class="actualVal">'.$row["remark"].'</span><span class="editableCol" data-id="'.$row["id"].'"><textarea rows="3" name="remark"></textarea></span><i class="fa fa-edit colEdit"></i></td>';
			}
			?>
			</tr>
		<?php endforeach; ?>
	<?php endif; ?>
	</tbody>
</table>
</div>

<script type="text/javascript">
	var message_txt = "";
	<?php if(!empty($report_type) && $report_type == 'analog'){ ?>
		message_txt = "No Analogue Tags Found!";
	<?php } else{ ?>
		message_txt = "No Counter tags Found!";
	<?php } ?>
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": message_txt
	    }
    });
</script>