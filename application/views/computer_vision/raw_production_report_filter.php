<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
		<?php
		$tablehr = array();
		//echo '<pre>'; print_r($raw_header);die();
		foreach ($raw_header as $hkey => $hvalue) {
			if($hkey > 1) {
				if(is_array($selTag) && in_array($hvalue->Field, $selTag)) {
					$tag_id = substr($hvalue->Field, 3);
					$ank_tags = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tag_id);
					$tagName = ($ank_tags) ? $ank_tags->tag_type : $hvalue->Field;	

					echo '<th>'. $tagName.'</th>';
					$tablehr[] =array("data"=>$hvalue->Field);
				}
			} else {
				$tagName = $hvalue->Field;	
				echo '<th>'. $tagName.'</th>';
				$tablehr[] =array("data"=>$hvalue->Field);
			}
		}
		$encodehr = json_encode($tablehr);
		?>
		</tr>
	</thead>
	<tbody>
		<?php 
		$i_count = 0;
		$total_row = count($raw_data);
		$start_count = 0;
		foreach ($raw_data as $key => $value) {
			$i_count++;
			$start_count++;
			if($total_row > $start_count){
			?>
			<tr>
			<?php 
			
			foreach ($raw_header as $hkey => $hvalue) {
				$column = $hvalue->Field;
				if($hkey > 1) {
					if(is_array($selTag) && in_array($hvalue->Field, $selTag)) {
						if($column != 'id' && $column != 'created_at'){
							$next_val = !empty($raw_data[$i_count]->$column) ? (double) $raw_data[$i_count]->$column : 0; 
							$curr_val = !empty($value->$column) ? (double) $value->$column : 0;
							if($next_val >= $curr_val ){
								$tag_value = 0;	
							}else{
								$tag_value = round($curr_val - $next_val,2);
							}
						?>
							<td><?=$tag_value;?></td>
						<?php }else{ ?>
							<td><?= $value->$column;?></td>
						<?php } ?>
						<?php
					}
				} else {
					echo '<td>'.$value->$column.'</td>';
				}
			}?>
			</tr>
			<?php
		} else{
			// $start_count++;
		}
	} ?>
	</tbody>
</table>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": "No Data Found"
	    }
    });
</script>