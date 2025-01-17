<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>Action</th>
			<th width="20%">Alarm Name</th>
			<th>Parameter Name</th>
			<th>Parameter Value</th>
			<th>Parameter Type</th>
			
			<th>User Name</th>
			<!--<th>Email</th>-->
			<th>Date Time</th>
			<!--<th>Notification Title</th>-->
			<th>Notification</th>
			
		</tr>
	</thead>
	<tbody>
		<?php
			if($result){
				if($result->status == 'success'){
					$company_id = $this->session->userdata('company_data')['company_id'];
					foreach ($result->Root as $key => $value) {
					$allData = $this->AlarmModel->triggerListMailData($value->module_id,$company_id,$value->alarm_id);
					$user_name = $this->User->getUsernamesFromIds($value->user_id);	
		?>
		<tr>
			<td><a class="btn action_btn" href="#"><i class="fa fa-eye" style="color:#000" title="View"></i></a></td>
			<td><?=$allData->alarm_name;?></td>
			<td><?=$allData->tag_type;?></td>
			<td><?=$value->tag_value;?></td>
			<td><?=strtoupper($allData->parameter_name);?></td>
			
			<td><?=$user_name;?></td>
			<!--<td><?=$value->email;?></td>-->
			<td><?=$value->created_at;?></td>
			<!--<td><?=$value->title;?></td>-->
			<td><?=$value->description;?></td>
			
			
		</tr>
		<?php
					}
				}
			}
		?>
	</tbody>
</table>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "drawCallback": function( settings ) {
	        $(".checksheet_status_change").bootstrapSwitch();
	    },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
</script>