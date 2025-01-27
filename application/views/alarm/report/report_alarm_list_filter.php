<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>
								<!-- <th></th> -->
								<th bgcolor="#a9d08e" style="color: black;" colspan="<?php echo count($result['questions']['main']) +2; ?>">Main Form Questions</th>
								<th bgcolor="ffff00" style="color: black;" colspan="<?php echo count($result['questions']['nc']) +1; ?>">NC Form Questions</th>
							</tr>
						<tr>
							<th>Action</th>
							<!-- <th width="20%">Alarm Name</th>
							<th>Parameter Name</th>
							<th>Parameter Value</th>
							<th>Parameter Type</th>
							
							<th>User Name</th>
							<th>Email</th>
							<th>Date Time</th>
							<th>Notification Title</th>
							<th>Notification</th> -->
							<?php foreach ($result['questions']['main'] as $value) { ?>
								<th><?=$value['fvf_main_field_name'];?></th>
							<?php }  ?>
								<th>Approver</th>

							<?php foreach ($result['questions']['nc'] as $value) { ?>
								<th><?=$value['fvf_main_field_name'];?></th>
							<?php }  ?>
							<th>Approver</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if($result){
								foreach ($result['data'] as $key => $value) {
									$chkClosure = $this->Sitefunction->getIdWiseData('alarm_closure', 'alarm_trigger_id', $value->id);
								//print_r($value); exit;	
								
						?>
						<tr >
							<td>
								<?php if($chkClosure) {

									$audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("alarm_notification_id"=>$value->id,"alarm_type"=>"alarm_audit"),"fvf_main_audit_id")[0] ?? "";
									$value->fvf_main_audit_id = $audit_data->fvf_main_audit_id ?? "";
								?>
									
									<a href="<?=site_url();?>admin/alarmMail/report/upload/details/<?=$value->row_id;?>" class="btn action_btn">
										<i class="fa fa-eye" style="color: 'limegreen'" title="View"></i>
									</a>
									
								<?php }?>
							</td>
							<!-- <td><?=$value->alarm_name;?></td>
							<td><?=$value->tag_type;?></td>
							<td><?=$value->tag_value;?></td>
							<td><?=strtoupper($value->parameter_name);?></td>
							
							<td><?=$value->user_name;?></td>
							<td><?=$value->email;?></td>
							<td><?=$value->created_at;?></td>
							<td><?=$value->title;?></td>
							<td><?=$value->description;?></td> -->
							<?php foreach ($result['questions']['main'] as $value1) { 
								$question_id = $value1['fvf_main_field_id'];
								?>
								<td><?php print_r($value->answer[$question_id]);?></td>
							<?php }  ?>
							<!-- <td><?php print_r($value); ?></td> -->
							<td><?php echo ($value->approve_status == '1') ? $this->User->getUsernamesFromIds($value->approver_id) : ''; ?></td>
							<?php foreach ($result['questions']['nc'] as $value1) { 
								$question_id = $value1['fvf_main_field_id'];
								?>
								<td><?php print_r($value->answer[$question_id]);?></td>
							<?php }  ?>

							<td><?php echo ($value->nc_approve_status == '1') ? $this->User->getUsernamesFromIds($value->nc_approver_id) : ''; ?></td>
						</tr>
						<?php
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