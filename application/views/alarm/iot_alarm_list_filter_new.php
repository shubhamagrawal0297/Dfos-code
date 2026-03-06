<?php $dylabels = $this->Sitefunction->getDynamicLables(); ?>
           <table id="sample_1" class="table-bordered display hidden" style="width:100%">
                <thead>
					<tr>
						<th width="25%">Controls</th>
						<th>Alarm Name</th>
						<th>Today's Alarm Count</th>
						<th>Trigger Count</th>
						<th>Parameter</th>
						<th>Parameter Type</th>
						<?php if(empty($resourceData)) : ?>
						<th width="20%"><?=$dylabels->resource_label;?></th>
						<?php endif; ?>
						<th width="20%">Users</th>
						<th>Approver</th>
					</tr>
				</thead>
                <tbody>
					<?php
					if($alarm_list){
						foreach ($alarm_list as $key => $value) {	
							$todayCountData = $this->db->query("SELECT count(alarm_id) as todayCount FROM `ank_trigger_push_notification` where alarm_id = $value->alarm_id and date_format(created_at, '%Y-%m-%d') = '".date('Y-m-d')."' ")->row();
							$countData = $this->db->query("SELECT count(alarm_id) as alarmCount FROM `ank_trigger_push_notification` where alarm_id = $value->alarm_id")->row();
						
						?>
					<tr style="background-color: <?=$value->alarm_closure == true ? 'red;' : '';?>;color: <?=$value->alarm_closure == true ? '#FFFFFF;' : '#575962;';?>">
						<td><a class="btn action_btn" href="<?php echo site_url("admin/alarmMail/details/".$value->alarm_id.""); ?>"><i class="fa fa-eye" style="color:#000" title="View"></i></a></td>
						<td><?=$value->alarm_name;?></td>
						<td><?=$todayCountData->todayCount;?></td>
						<td><?=$countData->alarmCount;?></td>
						<td><?=$value->tag_type;?></td>
						<td><?=strtoupper($value->parameter_name);?></td>
						<?php if(empty($resourceData)) : ?>
						<td><?=$value->location_name;?></td>
						<?php endif; ?>
						<td><?=$value->user_name;?></td>
						<td><?=$value->approve_user;?></td>
						
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
<?php $this->load->view("layout/DatatableJsCss");?>
<?php $this->load->view("layout/newDesignJsCss");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script type="text/javascript">
  $('#sample_1').dataTable({
        dom: 'fBrtlip',
        order: [],
        scrollX: true,
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel'
            },
        ],
        "language": {
            "search": "",  // removes the "Search:" label
            "searchPlaceholder": "Search", // keeps only placeholder
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
  });
  $(document).on('click', '.resetFilter', function(){
	 
      $('#sample_1').DataTable().destroy();
      $("#sample_1").DataTable({
          dom: 'Bfrtip',
      order: [],
      "drawCallback": function( settings ) {
            $(".user_status_change").bootstrapSwitch();
        },
      buttons: [
              {extend: 'excel', text: 'Export to Excel'}  //'excel'
          ],
          aoColumnDefs: [
        {
          bSortable: false,
          aTargets: [ -1 ]
        },
        {
          bSortable: false,
          aTargets: [ -2 ]
        }
      ]
      });
    });
	
	
</script>