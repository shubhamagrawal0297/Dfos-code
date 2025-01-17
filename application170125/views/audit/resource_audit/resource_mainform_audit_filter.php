<table id="sample_1" class="table table-bordered display nowrap" style="width:100%">
	<thead>
		<tr> 
			<th id="smllcol">Id</th>
            <th>Machine</th>
            <th>Start Time</th>
	        <th>End Time</th>
            <!-- <th>Tag</th> -->
            <th id="smllcol">Production</th>
			<!-- <th>Job Number</th> -->
			<!-- <th>Material Code</th> -->
			<th>Batch ID</th>
			<!-- <th>Die Set Point (mm)</th> -->
			<!-- <th>Max Dia Limit (mm)</th> -->
			<!-- <th>Min Dia Limit (mm)</th> -->
			<!-- <th>Operator Name / ID</th> -->
			<!-- <th>Remark</th> -->
			<!-- <th title="Field #4">Created At</th> -->
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if(!empty($datalist) && count($datalist) > 0){
				foreach ($datalist as $key => $row) {
					$locationn = $this->Sitefunction->getIdWiseData("locations","location_id",$row->resource_id);
					$tagdata = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$row->tag_id);
					$tagname = !empty($tagdata) ? $row->tag_id.' - '.$tagdata->tag_type : '';

		?>
		<tr> 
			<td id="smllcol">
				<?=$key + 1;?>
				<input type="hidden" name="id" value="<?=$row->id ?? 0;?>">
				<input type="hidden" name="tag_id" value="<?=$row->tag_id ?? 0;?>">
				<input type="hidden" name="resource_id" value="<?=$row->resource_id ?? 0;?>">
			</td>
			<td><?=!empty($locationn) ? $locationn->location_name : '';?></td>
			<td><?=$row->start_time;?></td>
			<td><?=$row->end_time;?></td>
			<!-- <td><?=$tagname ?? $row->tag_id;?></td> -->
			<td id="smllcol" align="right"><?=$row->tag_value ?? 0;?></td>
			<!-- <td>
				<input type="number" class="form-control m-input" value="<?=$row->job_number ?? 0;?>" name="job_number" readonly >
			</td>
			<td>
				<input type="text" class="form-control m-input" value="<?=$row->material_code ?? '';?>" name="material_code" readonly >
			</td> -->
			<td>
				<input type="text" style="display:none;" class="form-control m-input batchId" value="<?=$row->batch_id ?? '';?>" name="batch_id" readonly >
				<p><?=$row->batch_id ?? '';?></p>
			</td>
			<!-- <td>
				<input type="number" class="form-control m-input" value="<?=$row->die_set_point ?? 0;?>" name="die_set_point" readonly >
			</td>
			<td>
				<input type="number" class="form-control m-input" value="<?=$row->max_dia_limit ?? 0;?>" name="max_dia_limit" readonly >
			</td>
			<td>
				<input type="number" class="form-control m-input" value="<?=$row->min_dia_limit ?? 0;?>" name="min_dia_limit" readonly >	
			</td>
			<td>
				<input type="text" class="form-control m-input" value="<?=$row->operator_name ?? '';?>" name="operator_name" readonly >
			</td>
			<td>
				<input type="text" class="form-control m-input" value="<?=$row->remark ?? '';?>" name="remark" readonly >
			</td>
			<td><?=$row->start_time;?></td> -->
			<td>
				<a class="btn action_btn editbtn" title="edit" href="javascript:void(0)"><i class="flaticon-edit editIcon" ></i></a>
				<a class="btn action_btn delbtn" title="Update" href="javascript:void(0)"><i class="flaticon-paper-plane editIcon" ></i></a>
			</td>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        "bInfo" : false,
	    "paging": false,
	    "ordering": false,
    });

    jQuery('.delbtn').on('click', function() {
    	$form = $("<form></form>");
	    var $row = jQuery(this).closest('tr').clone();
	    var $columns = $row.find('td > input');
	    $form.append($columns);
	    var $currrow = jQuery(this).closest('tr');
	    var $currcolumns = $currrow.find('td > input.batchId');
	    // console.log($currrow);
	    var batchid = $currcolumns.val();
	    if(!batchid){
	    	return false;
	    }
	    var $textshow = $currrow.find('td > p');
	    $textshow.text(batchid);
	   	$.ajax({
	   		url:site_url+"/admin/audit/resource_audit/ResourceAuditWebController/updateRecord",
	   		type:"get",
	   		data: $form.serialize(),
	   		success:function(response){
	   			var data_response = JSON.parse(response);
	   			if(data_response != '[]' && data_response.status == 'success'){
	   				alert(data_response.message);
	   				$currcolumns.attr('readonly', 'readonly');
	   				$currcolumns.hide();
	   				$textshow.show();
	   			}else if(data_response != '[]' && data_response.status == 'error'){
	   				alert(data_response.message);
	   			}else{

	   			}
	   		}
	   	});
	});
	// jQuery('.editbtn').on('click', function() {
	jQuery('.editbtn').on('click', function (){
		var $row = jQuery(this).closest('tr');
	    var $columns = $row.find('td > input.batchId');
	    var $textshow = $row.find('td > p');
	    $textshow.hide();
	    $columns.show();
	    $columns.removeAttr('readonly');

	    // $("input").attr("disabled", true);
	});
	
</script>