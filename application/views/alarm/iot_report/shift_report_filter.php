<?php $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id); ?>
<!-- spc_report_multiple_filter -->
<div class="table-responsive">
<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
	<thead>
		<tr>
			<th>Resource Name</th>
			<th>Code  </th>
			<th style="text-align: right;" >Shift Data</th>
			<th style="text-align: right;" >Target</th>
			<th style="text-align: right;" >Shift Efficiency (%)</th>
		</tr>
	</thead>
	<tbody>
		<?php if(!empty($resourceList)) : 
			$total_shift_val = 0;
		?>
			<?php foreach ($resourceList as $rkey => $rrow) {
				if(!empty($quarter_table) && $quarter_table != 'current_q' && $quarter_year != ''){
					$tablename = "plc_floattable_".$rrow->resource_id."_".$quarter_table."_".$quarter_year;
				}else{
					if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
					    $tablename = "plc_floattable_".$rrow->resource_id;
					}else{
					    $tablename = "plc_floattable_".$rrow->resource_id."_countbool"; 
					}
                	// $tablename = "plc_floattable_".$rrow->resource_id;
                	// $tablename = "plc_floattable_".$rrow->resource_id."_countbool";
				}
                $shift_id = !empty($shift_id) ? $shift_id : '';
                $getShift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
                $fromdate = !empty($getShift) ? $fromdate.' '.$getShift->start_time : '';
                $todate = !empty($getShift) ? $todate.' '.$getShift->end_time : '';
                $resultList = $this->IOTModel->getTagResult($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate,$todate);
                // echo $this->db->last_query();
                if(!empty($resultList) && $resultList != false){
                	foreach ($resultList as $lkey => $row) { 
                		$alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$rrow->key_tag, 'actual_value'=>$row->key_tag, 'deleted_at'=>'0000-00-00 00:00:00'));
                		$alias_value = !empty($alias) && !empty($alias->alias_value) ? $alias->alias_value : "Undefined";
                		$shift_val = !empty($row->shift_data) ? (float)$row->shift_data : 0;
                		$target = !empty($alias) && !empty($alias->minutes_target) && $alias->minutes_target > 0 ? (float)$alias->minutes_target : 0;
                		if(!empty($target) && $target > 0){
                			$shift_efficiency = ((($target - $shift_val) / $target) * 100);
                		}else{
                			$shift_efficiency = '-';
                		}
                		$total_shift_val = $total_shift_val + $shift_val;
                	?>
                	<tr>
                		<td><?=$rrow->resource_name;?></td>
                		<td><?=$alias_value;?></td>
                		<td align="right"><?=$shift_val;?></td>
                		<td align="right"><?=$target;?></td>
                		<td align="right"><?=round($shift_efficiency,2);?></td>
                	</tr>		
                <?php }
                }
			} ?>
			<tr>
				<td colspan="2" align="right" ><strong>Total : </strong></td>
				<td align="right" ><strong><?=$total_shift_val;?></strong></td>
				<td colspan="2"></td>
			</tr>
		<?php endif; ?>
	</tbody>
</table>
</div>

<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
</script>