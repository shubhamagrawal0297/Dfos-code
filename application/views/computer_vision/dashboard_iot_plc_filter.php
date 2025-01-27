                        <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                         <thead>
					<tr>
						<tr>
						
						<th title="Field #4">
                            Action
                        </th>
                        <th title="Field #2">
                            PLC Name
                        </th>
                        <th title="Field #2">
                            PLC Brand
                        </th>
                        <th title="Field #2">
                            PLC Model
                        </th>
                        <th title="Field #2">
                           Sec
                        </th>
                        
                        <th title="Field #2">
                            PLC Unique ID
                        </th>
                        
                        <th title="Field #2">
                            Conections
                        </th>
                        <th title="Field #2">
                            COM Port 
                        </th>
                        <th title="Field #2">
                            Baud Rate
                        </th>
                        <th title="Field #2">
                            Parity
                        </th>
                        <th title="Field #2">
                            Data Bit
                        </th>
						<th title="Field #2">
                            Stop Bit
                        </th>
						<th title="Field #2">
                            IP Address
                        </th>
                        <th>
							Port
                        </th>
					</tr>
				</thead>
				                </thead>
                <tbody>
                    <?php
                        if($machine_list !=''){
                            foreach ($machine_list as $key => $value) {
								
                                $plc_model_name = $this->Sitefunction->getIdWiseData("plc_models","plc_model_id",$value->plc_model_id);
								
                                $plc_device_name = $this->Sitefunction->getIdWiseData("plc_brand","plc_brand_id",$plc_model_name->plc_brand_id);
								
								if($value->device_plc > 0){
                                $device_name = $this->Sitefunction->getIdWiseData("devices","device_id",$value->device_plc);
								//$device_name1 = $device_name->device_name;
								}else{
									//$device_name1 = "N/A";
								}
								
                    ?>
                    <tr>
						
						<td>
                            <a href="<?=site_url();?>admin/ComputerVisionControllerNew/dashboardIotControl?id=<?=$value->device_id;?>"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
                            <a href="<?=site_url();?>admin/plcDelete/delete/<?=$value->device_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
                        </td>
                        <td>
                            <?=$value->plc_name;?>
                        </td>
                        <td>
                            <?=$plc_device_name->brand_name;?>
                        </td>
                        <td>
                            <?=$plc_model_name->model_no;?>
                        </td>
                        <td>
							<?=$value->time_interval; ?>
                        </td>
                        <!--<td>
                            <?//=$value->machine_name;?>
                        </td>-->
                        <td>
                            <?=$value->manual_id;?>
                        </td>
                        <!--<td>
                            <?//=$device_name1;?>
                        </td>-->
                        <td>
                            <?=strtoupper($value->connections);?>
                        </td>
                        <td>
                            <?=$value->com_port;?>
                        </td>
                        <td>
                            <?=$value->baud_rate;?>
                        </td>
                        <td>
                            <?=$value->parity;?>
                        </td>
                        <td>
                            <?=$value->data_bit;?>
                        </td>
                        <td>
                            <?=$value->stop_bit;?>
                        </td>
						<td>
                            <?=$value->ip_address;?>
                        </td>
						<td>
                            <?=$value->port;?>
                        </td>
						
                        
                        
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