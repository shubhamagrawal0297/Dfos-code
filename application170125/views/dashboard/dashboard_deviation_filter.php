<div class="form-group">
    <span class="btn btn-blueButton resetFilter">Reset</span>
</div>
<table class="table table-striped table-bordered table-hover" id="sample_1" width="100%">
	<thead>
		<tr>
            <th>
              Audit date
            </th>
            <th>Auditor Name</th>
			<th>
				Section Name
			</th>
			<th>
				Question
			</th>
			<th>
				Answer
			</th>
			<th>
				Answer Remark
			</th>
			<th>
				Answer Image
			</th>
			<th>
				Value
			</th>
			<th>
				Description
			</th>
			<th>
				Task Responsibility
			</th>
			<th>
				Target Date
			</th>
			<th>
				Counter Measure
			</th>
			<th>
				Task Remark
			</th>
			<th>
				Task Completion Date
			</th>
			<th>
				Approve Status
			</th>
			<th>
				Approve Date
			</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if($audit_notok_list !=''){

				foreach ($audit_notok_list as $key => $value) {
		?>
		<tr>
            <td>
              <?=date("d/m/Y",strtotime($value->created_at));?>
            </td>
            <td>
				<?=$value->firstname." ".$value->lastname;?>
			</td>
			<td>
				<?=$value->section_name;?>
			</td>
			<td>
				<?=$value->question_name;?>
			</td>
			<td>
				<?=$value->answer;?>
			</td>
			<td>
				<?=$value->answer_remark;?>
			</td>
			<td>
				<?php if($value->answer_image !=''){ ?>
				<img src="<?=site_url();?>uploads/answer_image/<?=$value->answer_image;?>" width="100">
				<?php } ?>
			</td>
			<td>
				<?=$value->is_value_comment;?>
			</td>
			<td>
				<?=$value->answer_description;?>
			</td>
			<th>
				<?=$value->task_responsibility_id;?>
			</th>
			<th>
				<?=$value->task_target_date !='0000-00-00' ? $value->task_target_date : "";?>
			</th>
			<th>
				<?=$value->task_counter_measure;?>
			</th>
			<th>
				<?=$value->task_remark;?>
			</th>
			<th>
				<?=$value->task_completion_date !='0000-00-00' ? $value->task_completion_date : "";?>
			</th>
			<th>
				<?=$value->approve_status;?>
			</th>
			<th>
				<?=$value->approve_date;?>
			</th>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>
<script type="text/javascript">
    $('#sample_1').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
	        {
	            extend: 'excel',
	            text: 'Export to excel',
	            key: {
	                key: 'p',
	                altkey: true
	            }
	        }
	    ]
    } );

    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	order: [],
	        dom: 'lBfrtip',
	        "scrollX": true,
	        buttons: [
		        {
		            extend: 'excel',
		            text: 'Export to excel',
		            key: {
		                key: 'p',
		                altkey: true
		            }
		        }
		    ]
	    });
    });
</script>