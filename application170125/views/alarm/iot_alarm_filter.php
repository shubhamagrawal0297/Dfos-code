<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
    <thead>
		<tr>
			<th>Action</th>
			<th>Alarm Name</th>
			<th>Parameter Name</th>
			<th>Parameter Value</th>
			<th>Parameter Type</th>
			<th>Notification Message</th>
			<th>Date Time</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if($alarm_list){
				foreach ($alarm_list as $key => $value) {
				//print_r($value); exit;	
				
		?>
		<tr>
			<td><a class="btn action_btn notificationInfo" data-info_id=<?=$value->id?> href="#"><i class="fa fa-eye" style="color:#000" title="View"></i></a></td>
			<td><?=$value->alarm_name;?></td>
			<td><?=$value->tag_type;?></td>
			<td><?=$value->tag_value;?></td>
			<td><?=strtoupper($value->parameter_name);?></td>
			<td><?=$value->description;?></td>
			<td><?=$value->created_at;?></td>
			
		</tr>
		<?php
				}
			}
		?>
	</tbody>
			</table>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script type="text/javascript">
  $('#sample_1').dataTable({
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