<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];

$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
$this->load->view("layout/header");
?>

<style type="text/css">
  .tabs-style-bar nav{
    background: none !important;
  }
  .tabs-style-bar nav ul li a {
    margin: 0 2px;
    padding-left: 10px;
    padding-right: 10px;
    line-height: 30px;
    border-radius: 4px;
    box-shadow: 2px 2px 4px 1px #ccc;
  }
  .tabs nav ul li{
    margin-top: 8px !important;
    flex: 0 !important;
    min-width: 14%;
  }
  .tabs nav ul{
    justify-content: inherit !important;
  }
  .tabs-style-bar nav ul li a span{
    font-weight: 400;
  }
  .tabs-style-bar nav ul li a{
    text-decoration: none;
  }

  /****  RIBBON DESIGN CSS  ****/
  .ribbon {
    width: 90px;
    height: 90px;
    overflow: hidden;
    position: absolute;
  }
  .ribbon::before,
  .ribbon::after {
    position: absolute;
    /*z-index: -1;*/
    content: '';
    display: block;
    border: 5px solid #2980b9;
  }
  .ribbon span {
    position: absolute;
    display: block;
    width: 140px;
    padding: 5px 0;
    background-color: #3498db;
    /*box-shadow: 0 5px 10px rgba(0,0,0,.1);*/
    color: #fff;
    font: 700 15px/1 sans-serif;
    text-shadow: 0 1px 1px rgba(0,0,0,.2);
    text-transform: capitalize;
    text-align: center;
  }

  /* top right*/
  .ribbon-top-right {
    top: -10px;
    /*right: -10px;*/
  }
  .ribbon-top-right::before,
  .ribbon-top-right::after {
    border-top-color: transparent;
    border-right-color: transparent;
  }
  .ribbon-top-right::before {
    top: 0;
    left: 10px;
  }
  .ribbon-top-right::after {
    bottom: 10px;
    right: -2px;
  }
  .ribbon-top-right span {
    left: -10px;
    top: 20px;
    transform: rotate(45deg);
  }
  div.wec-text{
    border: 1px solid #f7f7f7;
    border-radius: 10px;
    background-color: #f7f7f7;
    padding: 10px;
    /*max-width: 1200px !important;*/
    margin-left: auto;
    margin-right: auto;
  }

  /*** END RIBBON DESIGN CSS ***/

  .section-data{
    padding-left: 10px;padding-right: 10px;text-align: center;
  }

  .fc-time-grid-container, thead.fc-head, td.fc-axis { display: none; }
  .fc-toolbar.fc-header-toolbar{ display: none; }
  .fc-unthemed td.fc-today, .fc-unthemed td.fc-today, .fc-unthemed .fc-divider, .fc-unthemed .fc-row, .fc-unthemed td{ background-color: transparent !important; border: none; border-color: transparent !important; }

  .taskList ul{ text-align: left; padding: 0 15px; }
  .taskList ul li{ list-style: none; display: inline-block; width: 100%; }
  .taskDetail{ float: left; }
  .taskDetail p{ text-align: left; padding: 0; }
  .taskStatus{ float: right; width: 70px; text-align: center; padding: 2px 5px; border-radius: 4px; color: #fff; }
  .fc-unthemed .fc-event .fc-content{ padding: 5px 25px; line-height: 20px; }

  .content-wrap section{ max-width: 100% !important; background-color: #fff; padding: 0 !important }
  .m-portlet.m-portlet--mobile {
      box-shadow: none;
  }
  .resetFilter{ float: left; margin-bottom: 10px; }

</style>

<!-- Location -->
<style type="text/css">
    .editIcon, .deleteIcon{
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    .action_btn{
        display: initial !important;
        background: rgba(239,239,239) !important;
    }
    .action_btn:hover{
        text-decoration: none;
    }
    #sample_1 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_1 > thead{
      font-size: 13px;
    }
    .form-control {
        border-radius: 20px;
    }
    .addLocations{
        border: 1px solid;
        text-align: center;
        width: 30px;
        height: 30px;
        line-height: 30px;
        border-radius: 20px;
        background-color: darkgray;
        color: #fff;
        cursor: pointer;
        margin-top: 2px;
        margin-left: 10px;
    }
    .multiLoc.col-md-4{ margin-bottom: 10px; }
    .removeLoc{ font-size: 20px; margin-top: 5px; }
    .add_btn{
      color: #fff;
      background-color: #66D4C2;
      border-color: #66D4C2;
    }
    #portlet_ids{
      padding-left: 16px;
    }
    .locCreate{
      padding-right: 0px !important;
    }
    #sample_2 tbody td{
      text-align: left !important;
      font-size: 13px;
    }
    #sample_2 > thead{
      font-size: 13px;
    }
    .select2-container{ width: 100% !important; border-radius: 20px;}
  .select2-selection{ border-radius: 20px !important; }
  .form-control{ border-radius: 20px; }
  .m-form.m-form--fit .m-form__content, .m-form.m-form--fit .m-form__heading, .m-form.m-form--fit .m-form__group{
    padding-left: 20px; padding-right: 0px;
  }
  .addUsers{
      border: 1px solid;
      text-align: center;
      width: 30px;
      height: 30px;
      line-height: 30px;
      border-radius: 20px;
      background-color: darkgray;
      color: #fff;
      cursor: pointer;
      /*margin-top: 10px;*/
      /*margin-left: 10px;*/
  }  
  .addgateway{
      border: 1px solid;
      text-align: center;
      width: 30px;
      height: 30px;
      line-height: 30px;
      border-radius: 20px;
      background-color: darkgray;
      color: #fff;
      cursor: pointer;
      /*margin-top: 10px;*/
      /*margin-left: 10px;*/
  }
  .newCreate .col-md-2{ margin-top: 10px; }
</style>
<!-- End -->

<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />

<div class="m-content" style="padding: 15px 15px;">
  <div class="row col-md-12">
    <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
      <div class="tabs tabs-style-bar">
        <!-- <div class="text-left wec-text">
          <strong>Welcome <?=ucfirst($user_name);?></strong>
        </div> -->
        <nav>
          
            <style type="text/css">
              .tabs nav ul{
                width:100%;
                margin: 0;
              }
              .tabs nav ul li{
                flex: 0 !important;
                min-width: 14%;
              }
            </style>
          
          <ul>
            <li><a href="#section-bar-1" class="icon icon-box">
                <!-- <span>User Creation</span> -->
                <span>PLC</span>
              </a>
            </li>
            <li><a href="#section-bar-2" class="icon icon-display">
                <span>Gateway</span>
                <!-- <span>Resource Creation</span> -->
              </a>
            </li>
            
          </ul>
        </nav>
        <div class="content-wrap">
            <section id="section-bar-1">
              <div class="row">
                <div class="col-md-12">
                <?php if($user_role !=5){ ?>
                <?php } ?>
                <div class="m-portlet m-portlet--mobile">
				<div class="m-portlet__head">
                      <div class="m-portlet__head-caption">
                          <div class="m-portlet__head-title">
                              <span class="m-portlet__head-icon m--hide">
                                  <i class="la la-gear"></i>
                              </span>
                              <h3 class="m-portlet__head-text" >
                                  PLC Add
                              </h3>
                             
                          </div>
                      </div>
                  </div>
                  <?php $this->load->view("layout/flash_messages"); ?>
                  <!--begin::Form-->
                  
				<!---- New PLC Form Code ------>

				<form class="m-login__form m-form" action="<?=site_url();?>admin/computervision/inserts" method="post" id="registerForm" novalidate>

          <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<?php if(isset($device_id)) { ?>
                        <input type="hidden" name="device_id" value="<?=$device_id;?>">
                    <?php } ?>
                    <?php if(isset($device_id)) { ?>
                        <input type="hidden" name="up_id" value="<?=$edit_data->device_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
                      <div class="userCreate"> 
						<div class="row col-md-12">
						
							<div class="col-md-3"> 
							   <div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										PLC Name
									</label>
									<span id="alert">*</span>
									<input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->plc_name : '';?>" id="example-email-input" name="device_name[]" required="">
								</div>
							</div>

							<div class="col-md-3">
									<div class="form-group m-form__group">
										<label for="example-email-input" class="form-label">
											PLC Brand
										</label>
										<span id="alert">*</span>
										<select class="form-control" onchange = "getPCLModelListNormal(this.value,'devicepcl_Brand1')" name="device_brand_id[]" id="device_brand_id" required>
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
						<?php //print_r($edit_data); ?>
							<div class="col-md-3">
									<div class="form-group m-form__group">
										<label for="example-text-input" class="form-label">
											PLC Model
										</label>
										<span id="alert">*</span>
										<select class="form-control" id="devicepcl_Brand1" name="device_brand[]" required>
											
										</select>
										<?php if(isset($device_id)) { ?>
										<input type="hidden" id = "hfPlcModelID" value="<?php echo $edit_data->plc_model_id ?>">
										<?php } ?>
									</div>
							</div>
							
						
							<div class="col-md-3">
									<div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										Time Interval (Mili Sec.)
									</label>
									<span id="alert">*</span>
									<input class="form-control" type="number" value="<?=isset($device_id) ? $edit_data->time_interval : '';?>" id="data_interval" name="data_interval[]" required="">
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
									<input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->manual_id : '';?>" id="manual_id" name="manual_id[]" required>
								</div>
							</div>
					   
							<?php 
							if(isset($edit_data->connections)){
								$abc = "";
								$bb = "";
								$chk=$edit_data->connections;
								if($chk == 'rtu'){
									$abc = 'selected="selected"';
								}else if($chk == 'tcp'){
									$bb = 'selected="selected"';
								}
							}
							?>
					   
							<div class="col-md-3">
								<div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										Conections <?php echo $edit_data->connections; ?>
									</label>
									<span id="alert">*</span>
									<select class="form-control" onchange="connection_change(this.value,1)" name="connection[]" id="connection" required>
											
										<option value="">---Select Connection---</option>
										<option value="rtu" <?php echo $abc ;?> >Modbus RTU </option>
										<option value="tcp" <?php echo $bb ;?> >Modbus TCP</option>
									</select>
								</div>
							</div>
							
							<div class="col-md-1"> 
                         
                                <div class="col-md-1"> 
									<div class="fa fa-plus addUsers" style="margin-top: 30px;"></div>
								
								</div>
                           
							</div>
						
						
						
                    </div>
                    <div class="row col-md-12" style='display:none;margin-top: 20px;' id='rtu1'>
                        
							<div class="col-md-3"> 
							   <div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										COM Port
									</label>
									<span id="alert">*</span>
									<input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->com_port : '';?>" id="com_port" name="com_port[]" required>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										Baud Rate
									</label>
									<span id="alert">*</span>
									<input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->baud_rate : '';?>" id="baud_rate" name="baud_rate[]">
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										Parity
									</label>
									<span id="alert">*</span>
									<input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->parity : '';?>" id="parity" name="parity[]">
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										Data Bit
									</label>
									<span id="alert">*</span>
									<input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->data_bit : '';?>" id="data_bit" name="data_bit[]">
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										Stop Bit
									</label>
									<span id="alert">*</span>
									<input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->stop_bit : '';?>" id="stop_bit" name="stop_bit[]">
								</div>
							</div>
                    </div>
                    <div class="row col-md-12" style='display:none; margin-top: 20px;' id='tcp1'>
							<div class="col-md-3"> 
							   <div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										Contoller IP Address
									</label>
									<span id="alert">*</span>
									<input class="form-control" type="text" value="<?=isset($device_id) ? $edit_data->ip_address : '';?>" id="ip_address" name="ip_address[]" required="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group m-form__group">
									<label for="example-email-input" class="form-label">
										Port
									</label>
									<span id="alert">*</span>
									<input class="form-control" type="number" value="<?=isset($device_id) ? $edit_data->port : '';?>" id="port" name="port[]" required="">
								</div>
							</div>
                    </div>
					
					
						
                    </div>
					
					
					
					</div>
					
					
					<div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
						<div class="newCreate">
						</div>	
					</div>
					
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                
                                <div class="col-12 text-left">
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
				
				
				<!---- End New PLC Form Code ------>
				  
				  
				  
                  <div style="background-color: #F2F3F8;"><br></div>
                  <div class="m-portlet__body" id="portlet_ids">
                   
                    <div id="divFilter">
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

        </div>
            <div class="form-group text-left">
                        <span class="btn btn-blueButton resetFilter">Reset</span>&nbsp;
                        <a href="javascript:void(0)" class="btn btn-success btn_filter">Load More</a>
                    </div>        
                  </div>
				  
				  
				  
                </div>
              </div>
              </div>
            </section>

            <section id="section-bar-2">
                <div class="row">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                            <div class="m-portlet__head">
							  <div class="m-portlet__head-caption">
								  <div class="m-portlet__head-title">
									  <span class="m-portlet__head-icon m--hide">
										  <i class="la la-gear"></i>
									  </span>
									  <h3 class="m-portlet__head-text" >
										  Gateway Add
									  </h3>
									   
								  </div>
							  </div>
						  </div>
                            <?php $this->load->view("layout/flash_messages"); ?>
                            
							
								<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/gateway/gatewayinserts">

                  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

								<?php if(isset($gateway_id)) { ?>
									<input type="hidden" name="gateway_id" value="<?=$gateway_id;?>">
								<?php } ?>
								<div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
									<div class="gatewayCreateNN">
									<div class="row col-md-12">
										
										<div class="col-md-3">
											   <div class="form-group m-form__group">
													<label for="example-text-input" class="form-label">
														Gateway Name
													</label>
													<span id="alert">*</span>
												<input class="form-control" type="text" value="<?=isset($gateway_id) ? $edit_data->gateway_name : '';?>" id="gateway_name" name="gateway_name[]" required>   
												</div>
										</div>
										
										<div class="col-md-3">
											<div class="form-group m-form__group">
												<label for="example-text-input" class="form-label">
													Gateway Unique ID
												</label>
												<span id="alert">*</span>
												<input class="form-control" type="text" value="<?=isset($gateway_id) ? $edit_data->gateway_unique_id : '';?>" id="gateway_unique_id" name="gateway_unique_id[]" required>
											   
											</div>
										</div>
										
										<div class="col-md-3">
											<div class="form-group m-form__group">
												<label for="example-text-input" class="form-label">
													Gateway IP
												</label>
												<span id="alert">*</span>
												<input class="form-control" type="text" value="<?=isset($gateway_id) ? $edit_data->gateway_ip : '';?>" id="gateway_ip" name="gateway_ip[]" required>
												
											</div>
										</div>
										
										<div class="col-md-2">
											<div class="form-group m-form__group">
												<label for="example-text-input" class="form-label">
													Gateway Port
												</label>
												<span id="alert">*</span>
												<input class="form-control" type="number" value="<?=isset($gateway_id) ? $edit_data->gateway_port : '';?>" id="gateway_port" name="gateway_port[]" required>
												
											</div>
										</div>
										
										<div class="col-md-1">
											<div class="form-group m-form__group">
												<div class="fa fa-plus addgateway" style="margin-top: 30px;"></div>
												
											</div>
										</div>

									
									</div>
									
								</div>
								
								</div>
								<div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
									<div class="gatewayCreateN"></div>	
								</div>
							
								<div class="m-portlet__foot m-portlet__foot--fit">
							   
									<div class="m-form__actions">
										<div class="row">
											<div class="col-12 text-left">
												<button type="Submit" class="btn btn-success" onclick="myConfirm()">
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
							
							
                            <div style="background-color: #F2F3F8;"><br></div>
                        </div>
                    </div>
                </div>
                
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__body table-responsive">
                        <div id="location_list_div">
                            <table id="sample_2" class=" table-bordered display nowrap" style="width:100%;">
								<thead>
									<tr>
										<th title="Field #4">
											Action
										</th>
										<th title="Field #2">
											Gateway Name
										</th>
										
										<th title="Field #2">
											Gateway Unique ID
										</th>

										<th title="Field #2">
											Gateway IP
										</th>
										
										<th title="Field #2">
											Gateway Port
										</th>
									</tr>
								</thead>
								<tbody>
									<?php
										if($gateway_list !=''){
											$i=1;
											foreach ($gateway_list as $key => $value) {
											   
									?>
									<tr>
										
										<td>
											<a href="<?=site_url();?>admin/gatewayEdit/edit/<?=$value->gateway_id;?>"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
											<a href="<?=site_url();?>admin/gateway/list/<?=$value->gateway_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
										</td>
										<td><?=$value->gateway_name;?></td>
										<td><?=$value->gateway_unique_id;?></td>
										<td><?=$value->gateway_ip;?></td>
										<td><?=$value->gateway_port;?></td>
										
									</tr>
									<?php
											}
										}
									?>
								</tbody>
                            </table>
                        </div>
						<div class="form-group text-left">
                            <span class="btn btn-blueButton resetFilter">Reset</span>&nbsp;
                            <a href="javascript:void(0)" class="btn btn-success btn_location_filter">Load More</a>
                        </div>
                    </div>
					
                </div>

                <!-- End Location -->
            </section>
          
        </div><!-- /content -->
      </div><!-- /tabs -->
      <!-- <div style="width:200px;margin: auto;"><hr><br><br></div> -->
      

    </div>
  </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script>
  (function() {

    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });

  })();
</script>

<style type="text/css">
  #sample_1 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
  #sample_2 tbody td {
      max-width: 400px;
      white-space: nowrap;
      text-align: left;
  }
</style>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script type="text/javascript">
  $('#sample_1').on('switchChange.bootstrapSwitch', '.user_status_change', function(e, state) {
        
        var status = e.target.checked;
        var user_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/user/UserController/userStatusChange',
            data:{status:status,user_id:user_id,'csrf_token':csrf_token},   
            success:function(data){
              location.reload();
            }
        });
    });
</script>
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
      $('.dt-buttons').hide();
      $('#sample_1_filter').hide();
      $('#sample_1_info').hide();
      // $('#sample_1_paginate').hide();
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
<script type="text/javascript">
  $("#sample_1").on("click", ".mapUser", function(){
    var user_id = $(this).attr("rel");
    $.ajax({
            type: 'GET',
            url: site_url+'admin/user/UserController/userMapView',
            data:{user_id:user_id},   
            success:function(data){
              $(".user-mapassigndiv").html(data);
                $('#map-usermodel').modal('toggle');
            }
        });
  });
</script>

<!-- Location -->

<script type="text/javascript">
    $('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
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
            },
            {
                bSortable: false,
                aTargets: [ -3 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_2').DataTable().destroy();
            $('.dt-buttons').hide();
            $('#sample_2_filter').hide();
            $('#sample_2_info').hide();
            $("#sample_2").DataTable({
            dom: 'Bfrtip',
            order: [],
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
                },
                {
                    bSortable: false,
                    aTargets: [ -3 ]
                }
            ]
        });
    });

    $(document).on('click', '.addLocations', function(){
        $('.newCreateResource').append('<div class="locDiv row col-md-12"><div class="multiLoc col-md-4 ">'+$('.locCreate').html()+'</div></div>');

        //var length = $('.multiUser').length;

        $('.multiLoc').find(':input').addClass('col-md-11');

        $('.locDiv').last().append('<div class=""><span class="removeLoc fa fa-trash-o"></span></div>');
        
    });

    $(document).on('click', '.removeLoc', function(){
        $(this).parent().parent().remove();
    })
</script>
<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
  var site_id = "<?=$edit_data->site_id;?>";
  var plant_id = "<?=$edit_data->plant_id;?>";
</script> 
<?php } ?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

  $('#userroleList').select2({
    placeholder:"Select User Role"
    });   
    $('#userTypeList').select2({
    placeholder:"Select User Type"
    });
    $('#user_modules').select2({
    placeholder:"Select Modules"
    });

</script>

<script type="text/javascript">
$('#userroleList').on('change',function (){
  var user_role = $(this).val();
  if(user_role ==4){
    $("#plantListDiv").css("display","none");
  }else{
    $("#plantListDiv").css("display","block");
  }

  if(user_role ==3 || user_role ==5 || user_role == 6){
    $("#DepartmentLocationDiv").css("display","inline-flex");
  }else{
    $("#DepartmentLocationDiv").css("display","none");
  }

  if(user_role == 3){
    var optionExists = ($('#userTypeList option[value="Operator"]').length > 0);
    if(!optionExists){
      var o = new Option("Operator", "Operator");
      $(o).html("Operator");
      $("#userTypeList").append(o);
    }
  }else{
    $("#userTypeList option[value='Operator']").remove();
  }

}).trigger('change');

</script>

<?php if($user_role == 4) { ?>
<script type="text/javascript">
  var site_id = "<?=$SITE_ID;?>";
  getPlantList_user(site_id);
</script>
<?php } ?>

<script type="text/javascript">
  
  $('#locationListSelect2').on('select2:select', function(e) {
    var location_id= $(this).val();
    getApproverListLocationWise(location_id);
  });
  $('#locationListSelect2').on('select2:unselect', function(e) {
    var location_id= $(this).val();
    getApproverListLocationWise(location_id);
  });
  $('#departmentListSelect2').on('select2:unselect', function(e) {
    var location_id= $("#locationListSelect2").val();
    getApproverListLocationWise(location_id);
  });
  
  function getApproverListLocationWise(location_id)
  { 
    var department_id = $("#departmentListSelect2").val();
    
    $.ajax({
        url : site_url+"admin/audit/ChecksheetController/ApproverListLocationWise",
        type : 'GET',
        data : {location_id:location_id,department_id:department_id},
        timeout: 10000,
        dataType: "json",
        success : function(data) { 
        var $select_line = $('#subResourceList');
        var options = $select_line.data('select2').options.options;
        $select_line.empty();
        $.each(data.subresource_list, function(key, value) {
          $select_line.append("<option value=\"" + value.subresource_id + "\">" + value.subresource_name + "</option>");
        });
        },
        error : function(request,error)
        {
            alert("Request: "+JSON.stringify(request));
        }
    });
  }

  function showPassword() {
    /*var x = document.getElementById("showPassword");
    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }*/
  }

  $(document).on('click', '.fa-eye', function(){
    var y = $(this).parent().find(':input');
    if(y.attr('type') === "password"){
      y.attr('type','text');
    } else {
      y.attr('type','password');;
    }
    //alert(y); 
  });
</script>
<script type="text/javascript">
    $(document).on('click', '.btn_filter',function(){
        $.ajax({
            url : site_url+"admin/computervision/ComputerVisionControllerNew/dashboardIotFilter",
            type : 'GET',
            success : function(data) { 
				
				//console.log(data);
				
                $('#divFilter').html(data);
                $('.btn_filter').hide();
            }
        });
    });
</script>
<script type="text/javascript">
    $(document).on('click', '.btn_location_filter',function(){
        $.ajax({
            url : site_url+"admin/computervision/ComputerVisionControllerNew/dashboardIotFilterGateway",
            type : 'GET',
            success : function(data) { 
                $('#location_list_div').html(data);
                $('.btn_location_filter').hide();
            }
        });
    });
</script>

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
	
	var x = 1;
	$(document).on('click', '.addUsers', function(e){
		var content = $('.userCreate').html();
		//console.log(content)
		//alert("hello");
				e.preventDefault();
				if(x < 10){ 
					x++; 
					//content.replace('/devicepcl_Brand1/gi', 'devicepcl_Brand22'+x);
				
				$('.newCreate').append('<div class="multiUser row col-md-12" style="padding-bottom: 40px;"> <div class="row col-md-12"> <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> PLC Name </label> <span id="alert">*</span> <input class="form-control" type="text" value="" id="example-email-input" name="device_name[]" required="" aria-required="true"> </div> </div>  <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> PLC Brand </label> <span id="alert">*</span> <select class="form-control" onchange="getPCLModelListNormal(this.value,\'devicepcl_Brand'+x+'\')" name="device_brand_id[]" id="device_brand_id" required="" aria-required="true"> <option value="">---Select PLC----</option>  <?php foreach ($device_brand_list as $valuees) { $bname = trim($valuees->brand_name); ?> <option value="<?php echo $valuees->plc_brand_id; ?>"> <?php echo $bname;  ?>  </option> <?php } ?> </select> </div> </div>  <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-text-input" class="form-label"> PLC Model </label> <span id="alert">*</span> <select class="form-control" id="devicepcl_Brand'+x+'" name="device_brand[]" required="" aria-required="true">  </select> </div> </div>   <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> Time Interval (Mili Sec.) </label> <span id="alert">*</span> <input class="form-control" type="number" value="" id="data_interval" name="data_interval[]" required="" aria-required="true"> </div> </div>  </div> <div class="row col-md-12" style="margin-top: 20px;">  <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> PLC Unique ID </label> <span id="alert">*</span> <input class="form-control" type="text" value="" id="manual_id" name="manual_id[]" required="" aria-required="true"> </div> </div>  <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> Conections </label> <span id="alert">*</span> <select class="form-control" onchange="connection_change(this.value, '+x+')" name="connection[]" id="connection" required="" aria-required="true">  <option value="">---Select Connection---</option> <option value="rtu">Modbus RTU </option> <option value="tcp">Modbus TCP</option> </select> </div> </div>    </div> <div class="row col-md-12" style="display:none;margin-top: 20px;" id="rtu'+x+'">  <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> COM Port </label> <span id="alert">*</span> <input class="form-control" type="text" value="" id="com_port" name="com_port[]" required="" aria-required="true"> </div> </div> <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> Baud Rate </label> <span id="alert">*</span> <input class="form-control" type="text" value="" id="baud_rate" name="baud_rate[]"> </div> </div> <div class="col-md-2"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> Parity </label> <span id="alert">*</span> <input class="form-control" type="text" value="" id="parity" name="parity[]"> </div> </div> <div class="col-md-2"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> Data Bit </label> <span id="alert">*</span> <input class="form-control" type="text" value="" id="data_bit" name="data_bit[]"> </div> </div> <div class="col-md-2"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> Stop Bit </label> <span id="alert">*</span> <input class="form-control" type="text" value="" id="stop_bit" name="stop_bit[]"> </div> </div> </div> <div class="row col-md-12" style="display:none; margin-top: 20px;" id="tcp'+x+'"> <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> Contoller IP Address </label> <span id="alert">*</span> <input class="form-control" type="text" value="" id="ip_address" name="ip_address[]" required="" aria-required="true"> </div> </div> <div class="col-md-3"> <div class="form-group m-form__group"> <label for="example-email-input" class="form-label"> Port </label> <span id="alert">*</span> <input class="form-control" type="number" value="" id="port" name="port[]" required="" aria-required="true"> </div> </div> </div></div>');
				}

	})
	

	function connection_change(val, id){
		$("#rtu"+id).hide();
		$("#tcp"+id).hide();
		$("#"+val+id).show();
	}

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

$(document).on('click', '.addgateway', function(){
		
		//alert("hello");
		$('.gatewayCreateN').append('<div class="multiUser row col-md-12" style="padding-bottom: 40px;">'+$('.gatewayCreateNN').html()+'</div>');
		var length = $('.multiUser').length;
		$('#user_modules').select2({
			placeholder:"Select Modules"
	    });
});

$(document).on('click', '.resetFilter', function(){
	
      $('#sample_1').DataTable().destroy();
      $('.dt-buttons').hide();
      $('#sample_1_filter').hide();
      $('#sample_1_info').hide();
      // $('#sample_1_paginate').hide();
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
<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$edit_data->site_id;?>";
	getPlantList(site_id);
</script>	
<?php } ?>

<?php if(isset($pc_model_id) && $pc_model_id !='') { ?>
<script type="text/javascript">
	var pc_model_id = "<?=$pc_model_id;?>";
	getPCLModelList(pc_model_id);
</script>	
<?php } ?>

<!-- End -->