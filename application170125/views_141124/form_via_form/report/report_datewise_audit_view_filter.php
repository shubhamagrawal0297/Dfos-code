<?php 
	$ok_count = $not_ok_count = $no_count = $all_count = 0;
	$row_arr = array();

?>

<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>
							<th>
								Section
							</th>
							<th>
								Question
							</th>
							<?php foreach($date_list as $key => $date) {
								$row_arr[$key] = (object) array("date"=>$date,"ok_count"=>0,"not_ok"=>0);
							 ?>
							   <th><?=date("d/m/Y",strtotime($date));?></th>
							<?php 	} ?>

							
						</tr>
					</thead>
					<tbody>
						<tr>

						<td><strong>Area</strong></td>
						<td></td>
						<?php foreach($date_list as $date) { 
							if(is_array($result[$date])){ 
								$date_data = $result[$date]; 
								$array_arg = array("area_id"=>$date_data['area_id']);
								$infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
								?>
								
								<td><?=$infra_data->area_name;?></td>
								<?php } else{  ?>
						   <td></td>
						<?php }} ?>
					</tr>
					<tr>
						<td><strong>Resource</strong></td>
						<td></td>
						<?php foreach($date_list as $date) { 
							if(is_array($result[$date])){ 
								$date_data = $result[$date]; 
								$array_arg = array("resource_id"=>$date_data['resource_id']);
								$infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
								?>
								
								<td><?=$infra_data->resource_name;?></td>
								<?php } else{  ?>
						   <td></td>
						<?php }} ?>
					</tr>
					<?php
						foreach ($all_question as $qkey => $value) {
					?>
						<tr>
							<td>
								<?=$value->fvf_section_name;?>
	                        </td>

							<td><?=$value->fvf_main_field_name;?></td>
							<?php foreach($date_list as $kkay => $date) { 
								if(is_array($result[$date])){ 
									$date_data = $result[$date]['answers'];
									$key = array_search($value->fvf_main_field_id, array_column($date_data, 'fvf_main_field_id'));
									$fvf_main_field_id = $date_data[$key]['fvf_main_field_id'] ?? "";
									$answer_data = "";
									if(isset($key) && $key >= 0 && $fvf_main_field_id == $value->fvf_main_field_id){
										$answer_data = $date_data[$key]['answer'] ?? "";
									}
									$bkc = "";
									$fc = "";
									if($answer_data == 'ok'){
										$bkc = "background-color: #008000;";
										$fc = "color: #FFFFFF;";
										$row_arr[$kkay]->ok_count = $row_arr[$kkay]->ok_count + 1;  
										$all_count = $all_count + 1;
									}
									if($answer_data == 'Not Ok'){
										$bkc = "background-color: #ff0000;";
										$fc = "color: #FFFFFF;";
										$row_arr[$kkay]->not_ok = $row_arr[$kkay]->not_ok + 1;  
										$all_count = $all_count + 1;
									}
									$ok_count = $ok_count + ($answer_data == 'ok' ? 1 : 0);
									$not_ok_count = $not_ok_count + ($answer_data == 'Not Ok' ? 1 : 0);
									$no_count = $no_count + (is_numeric($answer_data) ? 1 : 0);
									// $all_count =  $all_count + ($answer_data != '' ? 1 : 0);
										?>
									<td style="<?=$bkc;?> <?=$fc;?>"><?=$answer_data;?></td>
									<?php } else{  ?>
							   <td></td>
							<?php }} ?>
						</tr>
					<?php } ?>
					<tr>
						<td><strong>Audited By</strong></td>
						<td></td>
						<?php foreach($date_list as $date) { 
							if(is_array($result[$date])){ 
								$date_data = $result[$date]; ?>
								
								<td><?=$date_data['audited_by'];?></td>
								<?php } else{  ?>
						   <td></td>
						<?php }} ?>
					</tr>
					<tr>
						<td><strong>Total OK Count</strong></td>
						<td></td>
						<?php foreach ($row_arr as $key => $value) { ?>
							<td><strong><?=$value->ok_count;?></strong></td>
						<?php } ?>
					</tr>
					<tr>
						<td><strong>Total Not Ok Count</strong></td>
						<td></td>
						<?php foreach ($row_arr as $key => $value) { ?>
							<td><strong><?=$value->not_ok;?></strong></td>
						<?php } ?>
					</tr>
					<tr>
						<td><strong>Total </strong></td>
						<td><strong><?=$all_count;?></strong></td>
						<!-- <td><strong><?=count($all_question);?></strong></td> -->
						<?php foreach ($row_arr as $key => $value) { ?>
							<td>-</td>
						<?php } ?>
					</tr>
					<!-- <tr>
						<td><strong>All Count</strong></td>
						<td><strong><?=$all_count;?></strong></td>
						<td><strong>Ok Count</strong></td>
						<td><strong><?=$ok_count;?></strong></td>
						<td><strong>Not Ok Count</strong></td>
						<td><strong><?=$not_ok_count;?></strong></td>
						<td><strong>No Count</strong></td>
						<td><strong><?=$no_count;?></strong></td>
						<?php for ($i=0; $i < (count($date_list) - 6); $i++) { ?>
							<td></td>
						<?php } ?>
					</tr> -->
					
					</tbody>
				</table>
				<script type="text/javascript">
				    $('#sample_1').dataTable({
				    	paging: false,
				    	dom: 'Bfrtip',
				        order: [],
				        "drawCallback": function( settings ) {
				            $(".audit_date_cls").datepicker();
				        },
				        buttons: [
				            {extend: 'excel', text: 'Export to Excel'}	//'excel'
				        ],
				    });
				</script>