<table id="sample_2" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>No.</th>
			<th>Shift</th>
			<th>Shift Date</th>
			<th>Shift Hour</th>
			<!-- <th>Target</th> -->
			<?php
			if(isset($plc_dashboard_analog) && $plc_dashboard_analog !=''){
				foreach ($plc_dashboard_analog as $hkey => $hvalue) {
					if($hvalue->tag_classification != 'Manual') {
						echo '<th>'.$hvalue->tag_type.' (min) </th>';
						echo '<th>'.$hvalue->tag_type.' (max) </th>';	
					}
					echo '<th>'.$hvalue->tag_type.' (avg) </th>';
				}
			}					
			?>
		</tr>
	</thead>
	<tbody>
<?php
if(isset($plc_dashboard) && $plc_dashboard !=''){
	foreach ($plc_dashboard as $key => $value) {
	?>
		<tr>
			<td><?= $key+1;?></td>
			<td><?=$value->shift;?></td>
			<td><?=date('d-m-Y',strtotime($value->shift_date));?></td>
			<td><?=$value->shift_hour?></td>
			<!-- <td class="Target"><span class="actualVal"><?=$value->Target;?></span><span class="editableCol" data-col="Target" data-rel="<?=$value->id?>"><input type="number" name="target_data" min="1" step="any" value="" /></span><i class="fa fa-edit targetEDit"></i></td> -->
			<?php
			if(isset($plc_dashboard_analog) && $plc_dashboard_analog !=''){
				foreach ($plc_dashboard_analog as $hkey => $hvalue) {
					$field = '<input type="text" name="manual_data" value="" />';

					if($hvalue->field_type == 'integer') {
						$field = '<input type="number" name="manual_data" min="1" oninput="this.value=(parseInt(this.value)||1)" value="" />';
					}

					if($hvalue->field_type == 'decimal') {
						$field = '<input type="number" name="manual_data" min="1" step="any" value="" />';
					}

					if($hvalue->field_type == 'dropdown') {
						$tag_dropdown = $this->Sitefunction->fetchData("tag_dropdown",array("tag_id"=>$hvalue->tag_id));
						$option = '<option> ---- </option>';
						if(count($tag_dropdown) > 0) {
							foreach ($tag_dropdown as $dkey => $dvalue) {
								$option .= '<option value="'.$dvalue->dropdown.'">'.$dvalue->dropdown.'</option>';
							}
						}
						
						$field = '<select name="manual_data"> '.$option.' </select>';
					}


					if($hvalue->tag_classification != 'Manual') {
						$filename_min = 'tag'.$hvalue->tag_id.'_min';
						echo '<td>'.$value->$filename_min.'</td>';	

						$filename_max = 'tag'.$hvalue->tag_id.'_max';
						echo '<td>'.$value->$filename_max.'</td>';
					}
					$filename_avg = 'tag'.$hvalue->tag_id.'_avg';

					$column = $filename_avg;
					$edit = ($hvalue->tag_classification == "Manual") ? '<span class="editableCol" data-col="'.$column.'" data-rel="'.$value->id.'">'.$field.'</span><i class="fa fa-edit colEdit"></i>' : '';

					echo '<td class="'.$column.'" style="'.($edit ? "width:100px" : "").'"><span class="actualVal">'.$value->$filename_avg.'</span>'. $edit. '</td>';
				}
			}				
			?>
		</tr>
		<?php
	}
} ?>
	</tbody>
</table>

<script type="text/javascript">
	$('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>