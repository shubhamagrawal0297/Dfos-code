<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">

<div class="m-content">

	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                PLC Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url();?>admin/computervision/insert" method="post" id="registerForm" novalidate>

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<?php if(isset($device_id)) { ?>
                        <input type="hidden" name="device_id" value="<?=$device_id;?>">
                    <?php } ?>
                    <?php if(isset($device_id)) { ?>
                        <input type="hidden" name="up_id" value="<?=$edit_data->device_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
                        <div class="row col-md-12">
						
						
						
					
						
						
						<div class="col-md-3"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    PLC Name
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->plc_name : '';?>" id="example-email-input" name="device_name" required="">
                            </div>
                        </div>

						<div class="col-md-3">
                                <div class="form-group m-form__group">
                                    <label for="example-email-input" class="form-label">
                                        PLC Brand
                                    </label>
									<span id="alert">*</span>
                                    <select class="form-control" name="device_brand_id" id="device_brand_id" required>
                                        <option value="">---Select PLC----</option>
                                        <?php

                                        foreach ($device_brand_list as $keyy => $valuee) {
											$plc_model_name = $this->Sitefunction->getIdWiseData("plc_models","plc_model_id",$edit_data->plc_model_id);
								
											$plc_device_namee = $this->Sitefunction->getIdWiseData("plc_brand","plc_brand_id",$plc_model_name->plc_brand_id);
                                        ?>
                                            <option value="<?=$valuee->plc_brand_id;?>" <?=isset($device_id) && $valuee->plc_brand_id == $plc_device_namee->plc_brand_id ? 'selected' : '';?>><?=$valuee->brand_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                        </div>
						
						<div class="col-md-3">
                                <div class="form-group m-form__group">
                                    <label for="example-text-input" class="form-label">
                                        PLC Model
                                    </label>
									<span id="alert">*</span>
                                    <select class="form-control" id="devicepcl_Brand" name="device_brand" required>
                                        
                                    </select>
                                </div>
                        </div>
						
						
						<div class="col-md-3">
                                <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Time Interval (Mili Sec.)
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="number" value="<?=isset($device_id) ? $edit_data->time_interval : '';?>" id="data_interval" name="data_interval" required="">
                                </div>
                        </div>

                    </div>
                    <div class="row col-md-12" style="margin-top: 20px;">
                     
						<div class="col-md-3">
                            <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    PLC Unique ID
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->manual_id : '';?>" id="manual_id" name="manual_id" required>
                            </div>
                        </div>
					   
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Conections
                                </label>
								<span id="alert">*</span>
                                <select class="form-control" name="connection" id="connection" required>
										
                                    <option value="">---Select Connection---</option>
                                    <option value="rtu" <?php if (isset($edit_data->connections)=='rtu') echo 'selected="selected"';?>>Modbus RTU </option>
                                    <option value="tcp" <?php if (isset($edit_data->connections)=='tcp') echo 'selected="selected"';?>>Modbus TCP</option>
                                </select>
                            </div>
                        </div>
						
						
						
                    </div>
                    <div class="row col-md-12" style='display:none;margin-top: 20px;' id='rtu'>
                        
                        <div class="col-md-3"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    COM Port
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->com_port : '';?>" id="com_port" name="com_port" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Baud Rate
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->baud_rate : '';?>" id="baud_rate" name="baud_rate">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Parity
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->parity : '';?>" id="parity" name="parity">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Data Bit
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->data_bit : '';?>" id="data_bit" name="data_bit">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Stop Bit
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->stop_bit : '';?>" id="stop_bit" name="stop_bit">
                            </div>
                        </div>
                    </div>
                    <div class="row col-md-12" style='display:none; margin-top: 20px;' id='tcp'>
                        <div class="col-md-3"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Contoller IP Address
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->ip_address : '';?>" id="ip_address" name="ip_address" required="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Port
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="number" value="<?=isset($device_id) ? $edit_data->port : '';?>" id="port" name="port" required="">
                            </div>
                        </div>
                    </div>
                    </div>
                    <!--<div class="m-portlet__foot m-portlet__foot--fit">-->
                    <div>
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-9"></div>
                                <div class="col-3">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
				</form>
            </div>
        </div>
    </div>

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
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
                            <a href="<?=site_url();?>admin/computervision/list?id=<?=$value->device_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/plcDelete/delete/<?=$value->device_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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
			<!--end: Datatable -->
		</div>
	</div>
</div>
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<!-- datatable export -->
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<!--  end  -->

<script type="text/javascript">
	$('#industry_id').select2({
		placeholder:"Select Industry"
    });  
    $('#html_table').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "paging": false,
        "scrollX": true,
    });

    $(document).on('click', '.resetFilter', function(){
    	$('#html_table').DataTable().destroy();

    	$("#html_table").DataTable({
	      	order: [],
	        dom: 'lBfrtip',
	        "paging": false,
	        "scrollX": true,
	    });
    });
</script>
<script type="text/javascript">

  $(function () {
    $('#connection').on('change', function () {
        if ($(this).val() === "rtu") {
            $("#rtu").show();
			$('#ip_address').prop('required',false);
			$('#port').prop('required',false);
			$("#com_port").prop('required',true);
			$("#baud_rate").prop('required',true);
			$("#parity").prop('required',true);
			$("#data_bit").prop('required',true);
			$("#stop_bit").prop('required',true);
            $("#tcp").hide()
			
			
        } else if($(this).val() === "tcp") {
			
            $("#tcp").show();
			$('#ip_address').prop('required',true);
			$('#port').prop('required',true);
			$("#com_port").prop('required',false);
			$("#baud_rate").prop('required',false);
			$("#parity").prop('required',false);
			$("#data_bit").prop('required',false);
			$("#stop_bit").prop('required',false);
            $("#rtu").hide()

			
        }
        else
        {

        }
    }).change();
});
</script>
<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$edit_data->site_id;?>";
	getPlantList(site_id);
</script>	
<?php } ?>

<?php if(isset($pc_model_id) && $pc_model_id !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$pc_model_id;?>";
	getPCLModelList(site_id);
</script>	
<?php } ?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
