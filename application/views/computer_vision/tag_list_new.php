<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
	.radioDiv{ min-width: 20%; }
	.showOnCounter, .fieldType, .virtualStatus{ display: none; }
	.dropdownIcon {
	    margin-left: 9px;
	    font-size: 20px !important;
	    cursor: pointer;
	    color: black;
	}
	.addDropdown, .removeDropdown{ font-size: 24px; margin-top: 5px; cursor: pointer; }
	table.tableBooleanTag > thead {
        border: 0;
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
    table.tableBooleanTag thead th {
        /*border: 0;*/
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
	/* <!-- @maulik@24012025 - back button --> */
	.back-btn {
        float: right;
        margin-top: -48px;
    }
	div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table.dataTable.no-footer { border-bottom: none !important;}
</style>
<div class="m-content">
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>

	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text"><?=!empty($resource_data) ? $resource_data->location_name.' / ' : '';?>Tags</h3>
                </div>
            </div>
        </div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/tags/inserts_new">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<?php if(isset($tag_id)) {?>
					<input type="hidden" name="tag_id" value="<?=$tag_id;?>">
				<?php }?>
				<div class="m-portlet__body">
					<div class="userCreate">
						<div class="row section">
							<?php if(isset($tag_id)){?>
							<input type="hidden" value="<?=$location_edit[0]->location_name;?>" name="resource_name[1]">
							<input type="hidden" value="<?=$edit_data->resource_id;?>" id="location_id" name="resource_id[1]">
							
							<?php } else { ?>
							<input type="hidden" value="<?=$location_data[0]->location_name;?>" name="resource_name[1]">
							<input type="hidden" value="<?=$location_id;?>" id="location_id" name="resource_id[1]">
							<?php } ?>
							
							<div class="col-md-3 ">
								<div class="form-group">
									<label for="example-text-input" class="form-label">Parameter Name<span style="color: red;">*</span></label>
									<input class="form-control m-input" type="text" value="<?=isset($tag_id) ? $edit_data->tag_type : '';?>" id="tag_type" name="tag_type[1]" required >
								</div>
							</div>
							
							<div class="col-md-3">
								<div class="form-group">
									<label class="form-label">Parameter Type<span style="color: red;">*</span></label>
									<select class="form-control" name="parameter_name[1]" id="parameter_name" required >
										<option value="">---Parameter Type---</option>
										<option value="boolean" <?php if(isset($tag_id)){if($edit_data->parameter_name == 'boolean'){ ?> selected="selected"<?php }} ?> >Boolean</option>
										<option value="counter" <?php if(isset($tag_id)){if($edit_data->parameter_name == 'counter'){ ?> selected="selected"<?php }} ?> >Counter</option>
										<option value="analog" <?php if(isset($tag_id)){if($edit_data->parameter_name == 'analog'){ ?> selected="selected"<?php }} ?> >Analog</option>
										<option value="TBD" <?php if(isset($tag_id)){if($edit_data->parameter_name == 'TBD'){ ?> selected="selected"<?php }} ?> >TBD</option>
									</select>
								</div>
							</div>
							<div class="col-md-3 showOnCounter">
								<div class="form-group">
									<label for="example-email-input" class="form-label">Parameter Data Type<span style="color: red;">*</span></label>
									<select class="form-control parameter_datatype" name="parameter_data_type[1]" id='parameter_data_type' onchange="changeParameterDataType(this)" >
										<option value="">Select Parameter Data Type</option>
										<?php 
										$all_p_d = explode(',', $all_parameter_datatype['all_parameter_type']);
										foreach ($parameter_dataType as $key => $value) {
											$is_disable = '';
											if($value->p_datatype_id != 24){
												if(in_array($value->p_datatype_id, $all_p_d)){
													$is_disable = 'display:none';
												}
											}
											?>
											<option data-attr="<?= $value->p_flag;?>" style='<?=$is_disable;?>'  value="<?= $value->p_datatype_id;?>" <?=(isset($tag_id) ? (($edit_data->parameter_datatype == $value->p_datatype_id) ? 'selected' : '' ):(empty($tag_id) && $value->p_datatype_id == 24 ?'checked' : ''));?> ><?=$value->p_name?></option> 
											<?php 
										}?>
									</select>					
								</div>
							</div>
							<div class="col-md-3 showOnCounter analogView">
								<div class="form-group">
									<label for="example-email-input" class="form-label">Tag Classification<span style="color: red;">*</span></label>
									<select class="form-control" name="tag_classification[1]" id="tag_classification">
										<option value="">Select Tag Classification</option>
									</select>
								</div>
							</div>
						
							<div class="col-md-3">
								<div class="form-group">
									<label for="example-email-input" class="form-label">Data Type <span style="color: red;">*</span></label>
									<select class="form-control" name="data_type[1]" id="data_type">
										<option value="">---Data Type---</option>
										<option value="int" <?php if(isset($tag_id)){if($edit_data->data_type == 'int'){ ?> selected="selected"<?php }} ?> >Integer</option>
										<option value="float" <?php if(isset($tag_id)){if($edit_data->data_type == 'float'){ ?> selected="selected"<?php }} ?> >Float</option>
										<option value="varchar" class="varcharid" style="<?=(isset($tag_id) && ($edit_data->parameter_name == 'counter' OR $edit_data->parameter_name == 'analog') ? 'display: none;' : 'display: block;');?>" <?php if(isset($tag_id)){if($edit_data->data_type == 'varchar'){ ?> selected="selected"<?php }} ?> >Varchar</option>
										<option value="text" <?php if(isset($tag_id)){if($edit_data->data_type == 'text'){ ?> selected="selected"<?php }} ?> >Text</option>
										<option value="long_text" <?php if(isset($tag_id)){if($edit_data->data_type == 'long_text'){ ?> selected="selected"<?php }} ?> >Long Text</option>
										<option value="date" <?php if(isset($tag_id)){if($edit_data->data_type == 'date'){ ?> selected="selected"<?php }} ?> >Date</option>
										<option value="time" <?php if(isset($tag_id)){if($edit_data->data_type == 'time'){ ?> selected="selected"<?php }} ?> >Time</option>
										<option value="date_time" <?php if(isset($tag_id)){if($edit_data->data_type == 'date_time'){ ?> selected="selected"<?php }} ?> >Date & Time</option>
									</select>
								</div>
							</div>
							<div class="col-md-3" id="date_lengh_div" style="<?=$edit_data && $edit_data->data_type == 'varchar' || $edit_data->data_type == 'float' ||  $edit_data->data_type == 'int' ? 'display: block;' : 'display: none;' ?>" >
								<div class="form-group">
									<label for="example-text-input" class="form-label">Data Length<span style="color: red;">*</span></label>
									<?php 
									$min_val = "";
									$max_val = "";
									if($edit_data && $edit_data->data_type == 'varchar'){
										$min_val = 'min="1"';
										$max_val = 'max="255"';
									}else if($edit_data && $edit_data->data_type == 'float'){
										$min_val = 'min="2"';
										$max_val = 'max="5"';
									}else if($edit_data && $edit_data->data_type == 'int'){
										$min_val = 'min="1"';
										$max_val = 'max="11"';
									}else{
										$min_val = 'min="1"';
										$max_val = 'max="1000"';
									} 
									?>
									<input class="form-control m-input" type="number" value="<?=isset($tag_id) && $edit_data->data_length > 0 ? $edit_data->data_length : '';?>" id="d_length" name="d_length[1]" <?=$min_val;?> <?=$max_val;?> >
								</div>
							</div>
							<div class="col-md-3 fieldType">
								<div class="form-group">
									<label for="example-email-input" class="form-label">Field Type</label>
									<select class="form-control" name="field_type[1]" id="field_type">
										<option value="text" <?php if(isset($tag_id)){if($edit_data->field_type == 'text'){ ?> selected="selected"<?php }} ?> >Text</option>
										<option value="dropdown" <?php if(isset($tag_id)){if($edit_data->field_type == 'dropdown'){ ?> selected="selected"<?php }} ?> >Dropdown</option>
										<option value="integer" <?php if(isset($tag_id)){if($edit_data->field_type == 'integer'){ ?> selected="selected"<?php }} ?> >Number</option>
										<option value="decimal" <?php if(isset($tag_id)){if($edit_data->field_type == 'decimal'){ ?> selected="selected"<?php }} ?> >Decimal</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="example-text-input" class="form-label">PLC address</label>
									<input class="form-control m-input" type="text" value="<?=isset($tag_id) ? $edit_data->plc_address : '';?>" id="plc_address" name="plc_address[1]">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="example-text-input" class="form-label">Measurement  Unit 1</label>
									<input class="form-control m-input inputclass" type="text" value="<?=isset($tag_id) ? $edit_data->measurement_unit : '';?>" id="measurement_unit" name="measurement_unit[1]">
								</div>
							</div>
							<div class="col-md-3 virtualStatus">
								<div class="form-group">
									<label for="ip_addres" class="form-label">Virtual Production Status</label>
									<span class="m-switch m-switch--outline m-switch--warning" style="display: block;">
										<label>
											<input type="checkbox" id="virtual_production_status" name="virtual_production_status[1]" <?=isset($tag_id) && $edit_data->virtual_production_status == '1' ? 'checked' : ''; ?> >
											<span></span>
										</label>
									</span>
									<!-- <div class="form-check">
										<input class="form-check-input" name="virtual_production_status[1]" type="checkbox" id="virtual_production_status" <?=isset($tag_id) && $edit_data->virtual_production_status == '1' ? 'checked' : ''; ?> >
										<label class="form-check-label" for="virtual_production_status">
										Virtual Production Status</label>
									</div> -->
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="ip_addres" class="form-label">IP</label>
									<input type="text" class="form-control m-input inputclass" id="ip_addres" name="ip_address[1]" value="<?=$edit_data->ip_address ?? '';?>" pattern=".{5,30}" title="IP Address" onchange="ValidateIPaddressOnChange(this, 'ipaddress')" placeholder="xxx.xxx.xxx.xx"  />
								</div>
							</div>
							<div class="col-md-3 idealCycleStatus">
								<div class="form-group">
									<label for="ip_addres" class="form-label">Cycle Time</label>
									<span class="m-switch m-switch--outline m-switch--warning" style="display: block;">
										<label>
											<input type="checkbox" id="cycle_time_status" name="cycle_time_status[1]" <?=isset($tag_id) && $edit_data->cycle_time_status == '1' ? 'checked' : ''; ?> >
											<span></span>
										</label>
									</span>
									<!-- <input class="form-check-input" name="cycle_time_status[1]" type="checkbox" id="cycle_time_status" <?=isset($tag_id) && $edit_data->cycle_time_status == '1' ? 'checked' : ''; ?> >
									<label class="form-check-label" for="cycle_time_status">
									Cycle Time</label> -->
								</div>
							</div>
						</div>
						<!--  -->
					</div>
					<div class="newCreate"></div>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
								<?php if(!isset($tag_id)){?>
								<button type="button" class="btn btn-add addUsers"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
								<?php } ?>
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=(site_url('admin/resource_allocation/lists/'));?><?=$location_id;?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
		
	</div>
    
  
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!-- <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div> -->
            
			<table id="sample_1" class="table-bordered display nowrap table-responsive hidden" style="width:100%">
					<thead>
					<tr>
						<th>Tag Column</th>
						<th title="Field #2">Parameter Name</th>
						<th>Parameter Type</th>
						<th>Parameter Data Type</th>
						<th>Tag Classification</th>
						<th>Data Type</th>
						<th>Data Length</th>
						<th title="Field #2">Resource</th>
						<th>PLC address</th>
						<th>Measurement  Unit</th>
						<th>IP</th>
						<th title="Field #4">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						
						$location_id = $this->uri->segment(4);
						if($tags_list !=''){
							$i=1;
							foreach ($tags_list as $key => $value) {
								$code_title = "";
								if($value->virtual_production_status == "1"){
									$color_code = "#00c200";
									$code_title = "Virtual Production Status Active.";
								}else{
									$color_code = "#575962";
								}
								
							$location_data = $this->Sitefunction->getIdWiseDataAllData("locations","location_id",$value->resource_id);

							$parameter_dataType = $this->Sitefunction->getIdWiseData("iot_parameter_dataType","p_datatype_id",$value->parameter_datatype);	
					?>
					<tr>
						<td>
							<span title="<?=($value->is_disable_flow == "1" ? 'Disable For Flow':'');?>" style="color: <?=($value->is_disable_flow == "1" ? 'red;':'#575962');?>"><?="tag".$value->tag_id?></span>
						</td>
						<td><span style="color:<?=$color_code;?>;" title="<?=$code_title;?>" ><?=$value->tag_type?></span></td>
						<td>
							<?=strtoupper($value->parameter_name)?>
							<?php if($value->cycle_time_status == 1) : ?>
								(<span style="color: green;" >Cycle Time Status</span>)
							<?php endif; ?>
						</td>
						<td><?= ($value->parameter_datatype) ? $parameter_dataType->p_name : ''?></td>
						<td><?= ($value->tag_classification) ? $value->tag_classification : ''?></td>
						<td><?=$value->data_type?></td>
						<td><?=$value->data_length?></td>
						<td><?=$location_data[0]->location_name?></td>
						<td><?=(!empty($value->plc_address) ? $value->plc_address : '');?></td>
						<td><?=(!empty($value->measurement_unit) ? $value->measurement_unit : '');?></td>
						<td><?=($value->ip_address ?? '');?></td>
						<td>
							<div class="dropdown">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
									<!-- <a href="<?=site_url();?>admin/tagsEdits/<?=$value->tag_id;?>?location=<?=$value->resource_id; ?>" onclick="return confirm('Data could be lost if you change data type, Are you sure?')"><i class="flaticon-edit-1 editIcon control_icons"></i></a> -->
                                    <a title="Edit" class="dropdown-item" href="<?=site_url();?>admin/tagsEdits/<?=$value->tag_id;?>?location=<?=$value->resource_id; ?>" data-confirm-badge="Edit" data-confirm-message="Data could be lost if you change data type, Are you sure?" data-confirm-button="Yes"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
									<!-- <a href="<?=site_url();?>admin/tagsDelete/<?=$value->tag_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a> -->
                                    <a title="Delete" class="dropdown-item" href="<?=site_url();?>admin/tagsDelete/<?=$value->tag_id;?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>

									<?php if($value->parameter_name == 'analog'):?>
									<a title="Add Limit" class="dropdown-item addLimitNew" href="javascript:void(0)" rel-name="<?=$value->parameter_name; ?>" rel-resource="<?=$value->resource_id; ?>" rel-tag="<?=$value->tag_id?>"><img src="<?= site_url(); ?>assets/image_used/card-add.svg?>"> Add Limit </a>
									<!-- <a href="javascript:void(0)" title="Add Limit"><i class="fa fa-thermometer-4 control_icons addLimit" data-toggle="modal" data-target="#addLimit-<?=$value->tag_id?>"></i></a> -->
									<a title="Control Limit History" class="dropdown-item" href="<?=site_url('admin/resource/allocation/view');?>/<?=$value->tag_id;?>?location=<?=$value->resource_id; ?>"><img src="<?= site_url(); ?>assets/image_used/control-limit.svg?>"> Control History </a>
									<!-- <a href="<?=site_url('admin/resource/allocation/view');?>/<?=$value->tag_id;?>?location=<?=$value->resource_id; ?>" title="Control Limit History" ><i class="fa fa-history editIcon control_icons" aria-hidden="true"></i></a> -->
									<?php endif;?>

									<?php if($value->parameter_name == 'boolean'):?>
									<a title="Add Limit" class="dropdown-item addLimitBoolean" href="javascript:void(0)" rel-name="<?=$value->parameter_name; ?>" rel-resource="<?=$value->resource_id; ?>" rel-tag="<?=$value->tag_id?>"><img src="<?= site_url(); ?>assets/image_used/card-add.svg?>"> Add Limit </a>
									<!-- <a href="javascript:void(0)" title="Add Limit"><i class="fa fa-thermometer-4 control_icons addLimit" data-toggle="modal" data-target="#addLimitBoolean-<?=$value->tag_id?>"></i></a> -->
									<a title="Possible values" class="dropdown-item possibleValueBoolean" href="javascript:void(0)" rel-name="<?=$value->parameter_name; ?>" rel-resource="<?=$value->resource_id; ?>" rel-tag="<?=$value->tag_id?>"><img src="<?= site_url(); ?>assets/image_used/possible-value.svg?>"> Possible values </a>
									<!-- <a href="javascript:void(0)" title="Possible values"><i class="fa fa-file-text control_icons addLimit" data-toggle="modal" data-target="#addLimit-<?=$value->tag_id?>"></i></a> -->
									<?php endif;?>

									<?php if($value->field_type == 'dropdown'):?>
									<a title="Add Dropdown Values" class="dropdown-item dropdownType" href="javascript:void(0)" rel-name="<?=$value->parameter_name; ?>" rel-resource="<?=$value->resource_id; ?>" rel-tag="<?=$value->tag_id?>"><img src="<?= site_url(); ?>assets/image_used/view.svg?>"> Add Dropdown Values </a>
									<!-- <a href="javascript:void(0)" title="Add Dropdown Values"><i class="fa fa-angle-double-down dropdownIcon control_icons" rel="dropdown-type-<?=$value->tag_id?>" data-toggle="modal" data-target="#dropdown-type-<?=$value->tag_id?>" ></i></a> -->
									<?php endif;?>
									<?php if($value->parameter_name == 'counter'):?>
									<a title="Activate For Report" class="dropdown-item" href="javascript:void(0)">
										<label class="m-checkbox m-checkbox--brand">
											<input type="checkbox" name="counterProductionTag" class="counterProductionTag" value="1" data-rel="<?=$value->tag_id;?>"  data-resource="<?=$value->resource_id?>" <?=($value->is_productive == 1) ? 'checked' : ''?> > Activate Report
											<span></span>
										</label>
										<!-- <input type="checkbox" name="counterProductionTag" value="1" class="form-group ml-3 counterProductionTag" data-rel="<?=$value->tag_id;?>" title="Activate For Report" data-resource="<?=$value->resource_id?>" <?=($value->is_productive == 1) ? 'checked' : ''?> /> -->
									</a>
									<?php endif;?>
									<a title="Disable For Flow" class="dropdown-item" href="javascript:void(0)">
										<label class="m-checkbox m-checkbox--brand">
											<input type="checkbox" name="disable_flow" class="disable_flow" value="1" data-rel="<?=$value->tag_id;?>" data-resource="<?=$value->resource_id?>" <?=($value->is_disable_flow == "1") ? 'checked' : ''?> > Disable Flow
											<span></span>
										</label>
										<!-- <input type="checkbox" name="disable_flow" value="1" class="form-group ml-3 disable_flow" data-rel="<?=$value->tag_id;?>" title="Disable For Flow" data-resource="<?=$value->resource_id?>" <?=($value->is_disable_flow == "1") ? 'checked' : ''?> /> -->
									</a>									
                                </div>
                            </div>

							<?php /*
							<a href="<?=site_url();?>admin/tagsEdits/<?=$value->tag_id;?>?location=<?=$value->resource_id; ?>" onclick="return confirm('Data could be lost if you change data type, Are you sure?')"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
							<a href="<?=site_url();?>admin/tagsDelete/<?=$value->tag_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
							<?php if($value->parameter_name == 'analog'):?>
							<a href="javascript:void(0)" title="Add Limit"><i class="fa fa-thermometer-4 control_icons addLimit" data-toggle="modal" data-target="#addLimit-<?=$value->tag_id?>"></i></a>
							<!-- Add Limit Model -->
							<div class="modal fade" id="addLimit-<?=$value->tag_id?>" tabindex="-1" role="dialog" aria-hidden="true" data-rel="<?=$value->tag_id?>">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">
											<?=!empty($resource_data) ? $resource_data->location_name.' / ' : '';?><?=$value->tag_type?>
											</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">
												&times;
												</span>
											</button>
											<a href="<?=site_url('admin/resource/allocation/view');?>/<?=$value->tag_id;?>?location=<?=$value->resource_id; ?>" title="Control Limit History" class="btn btn-default" style="float: right;margin-right: 0px;margin-top: -18px;margin-left: 6px;" ><i class="fa fa-history editIcon" aria-hidden="true"></i></a>
										</div>
										<form name="limitForm" method="post" action="<?=site_url();?>admin/computervision/ComputerVisionController/tagControlLimitStore">

											<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

											<?php 
											$tag_limitControl = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$value->tag_id);
											// print_r($tag_limitControl);
											?>
											<input type="hidden" name="tag_id" value="<?=$value->tag_id;?>">
											<input type="hidden" name="resource_id" value="<?=$value->resource_id; ?>">
											<input type="hidden" name="tag_type" value="<?=$value->parameter_name; ?>">
											<div class="modal-body">
												<div class="addLimitDiv">
													<h5>Dynamic Limits</h5>
													<div class="row col-md-12">
														<div class="form-group col-md-6">
															<label for="min" class="form-label">
																Tag
															</label>
															<select class="form-control inputclass" name="tags" id="tags">
																<option value="">---Select Tags---</option><?php 
														if($resourceSensorTags){
															foreach ($resourceSensorTags as $tkey => $tvalue) {?>
																<option value="<?="tag".$tvalue->tag_id?>" <?php if(isset($tag_limitControl)){if($tag_limitControl->tags == 'tag'.$tvalue->tag_id){ ?> selected="selected"<?php }} ?> ><?="tag".$tvalue->tag_id?></option>
																<?php
															}
														}?>
															
																
															</select>
														</div>
														<div class="form-group col-md-6">
															<label for="lower_limit" class="form-label">
																Lower limit (in percentage)
															</label>
															<input type="number" name="lower_limit" class="form-control" placeholder="Lower Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->lower_limit : '';?>" <?= ($tag_limitControl) ? ($tag_limitControl->tags ? 'required=""' : '') : '';?> />
														</div>
														<div class="form-group col-md-6">
															<label for="upper_limit" class="form-label">
																Upper limit (in percentage)
															</label>
															<input type="number" name="upper_limit" class="form-control" placeholder="Upper Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->upper_limit : '';?>" <?= ($tag_limitControl) ? ($tag_limitControl->tags ? 'required=""' : '') : '';?> />
														</div>
													</div>
													<hr/>

													<div class="row col-md-12">
														<div class="form-group col-md-6">
															<label for="min" class="form-label">
																Min
															</label>
															<input type="text" name="limit[]" class="form-control" placeholder="Enter Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->limit1 : '';?>" <?= (isset($tag_limitControl)) ? ($tag_limitControl->tags ? '' : '') : '';?> />
														</div>
														<div class="form-group col-md-6">
															<label for="max" class="form-label">
																Max
															</label>
															<input type="text" name="limit[]" class="form-control" placeholder="Enter Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->limit2 : '';?>" <?= (isset($tag_limitControl)) ? ($tag_limitControl->tags ? '' : '') : '';?> />
														</div>
														<div class="form-group col-md-6">
															<label for="control-limit-1" class="form-label">
																Control Limit 1
															</label>
															<input type="text" name="limit[]" class="form-control" placeholder="Control Limit 1" value="<?= ($tag_limitControl) ? $tag_limitControl->limit3 : '';?>" />
														</div>
														<div class="form-group col-md-6">
															<label for="control-limit-2" class="form-label">
																Control Limit 2
															</label>
															<input type="text" name="limit[]" class="form-control" placeholder="Control Limit 2" value="<?= ($tag_limitControl) ? $tag_limitControl->limit4 : '';?>" />
														</div>
														<div class="form-group col-md-6">
															<label for="control-limit-3" class="form-label">
																Control Limit 3
															</label>
															<input type="text" name="limit[]" class="form-control" placeholder="Control Limit 3" value="<?= ($tag_limitControl) ? $tag_limitControl->limit5 : '';?>" />
														</div>
													</div>
													<hr/>
													
													<h5>TimeLine Limits</h5>
													<div class="row col-md-12">
														
														<div class="form-group col-md-6">
															<div class="checkboxDiv" style="margin-top: 30px;">
																<input type="checkbox" name="islinespeed" class="" value="1" <?= ($tag_limitControl) ? ($tag_limitControl->islinespeed == '1' ? 'checked' : '') : '';?> style="margin-right: 5px;" /> 
																<label for="upper_limit" class="form-label">isTimeLine Tag</label>
															</div>
														</div>
														<div class="form-group col-md-6">
															<label for="lower_limit" class="form-label">
																TimeLine limit
															</label>
															<input type="number" min="0" name="linespeed_limit" class="form-control" placeholder="TimeLine Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->linespeed_limit : '';?>" <?= ($tag_limitControl) ? ($tag_limitControl->islinespeed == '1' ? 'required=""' : '') : '';?> />
														</div>
														<div class="form-group col-md-6">
															<div class="checkboxDiv" style="margin-top: 30px;">
																<input type="checkbox" name="is_deviation" class="" value="1" <?= ($tag_limitControl) ? ($tag_limitControl->is_deviation == '1' ? 'checked' : '') : '';?> style="margin-right: 5px;" /> 
																<label for="is_deviation" class="form-label">is Standard Deviation</label>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="modal-footer">
												<button type="button" rel="<?=$value->tag_id?>" data-id="<?=$tag_limitControl->id;?>" style="margin-left:0;margin-right:auto;" class="btn btn-accent clear_limit">Clear</button>
												<button type="Submit" class="btn btn-success">Submit</button>
												<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
											</div>
										</form>
									</div>
								</div>
							</div>
							<a href="<?=site_url('admin/resource/allocation/view');?>/<?=$value->tag_id;?>?location=<?=$value->resource_id; ?>" title="Control Limit History" ><i class="fa fa-history editIcon control_icons" aria-hidden="true"></i></a>
							<!-- Add Limit Modal End  -->
							<?php endif;?>
							<?php if($value->parameter_name == 'boolean'):?>
								<!-- <i class="fas fa-file-signature"></i> <i class="fa-solid fa-file-signature"></i>-->
							
							<a href="javascript:void(0)" title="Add Limit"><i class="fa fa-thermometer-4 control_icons addLimit" data-toggle="modal" data-target="#addLimitBoolean-<?=$value->tag_id?>"></i></a>
							<div class="modal fade" id="addLimitBoolean-<?=$value->tag_id?>" tabindex="-1" role="dialog" aria-hidden="true" data-rel="<?=$value->tag_id?>">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">
											<?=!empty($resource_data) ? $resource_data->location_name.' / ' : '';?><?=$value->tag_type?>
											</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">
												&times;
												</span>
											</button>
											<!-- <a href="<?=site_url('admin/resource/allocation/view');?>/<?=$value->tag_id;?>?location=<?=$value->resource_id; ?>" title="Control Limit History" class="btn btn-default" style="float: right;margin-right: 0px;margin-top: -18px;margin-left: 6px;" ><i class="fa fa-history editIcon" aria-hidden="true"></i></a> -->
										</div>
										<form name="limitForm" method="post" action="<?=site_url();?>admin/computervision/ComputerVisionController/tagControlLimitStoreNew">

											<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

											<?php 
											$tag_limitControl = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$value->tag_id);?>
											<input type="hidden" name="tag_id" value="<?=$value->tag_id;?>">
											<input type="hidden" name="resource_id" value="<?=$value->resource_id; ?>">
											<input type="hidden" name="tag_type" value="<?=$value->parameter_name; ?>">
											<div class="modal-body">
												<div class="addLimitDiv">
													<h5>TimeLine Limits</h5>
													<div class="row col-md-12">
														<div class="form-group col-md-6">
															<div class="checkboxDiv" style="margin-top: 30px;">
																<input type="checkbox" name="islinespeed" class="" value="1" <?= ($tag_limitControl) ? ($tag_limitControl->islinespeed == '1' ? 'checked' : '') : '';?> style="margin-right: 5px;" /> 
																<label for="upper_limit" class="form-label">isTimeLine Tag</label>
															</div>
														</div>
														<div class="form-group col-md-6">
															<label for="lower_limit" class="form-label">
																TimeLine limit
															</label>
															<input type="number" min="0" name="linespeed_limit" class="form-control" placeholder="TimeLine Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->linespeed_limit : '';?>" <?= ($tag_limitControl) ? ($tag_limitControl->islinespeed == '1' ? 'required=""' : '') : '';?> />
														</div>
													</div>
												</div>
											</div>
											<div class="modal-footer">
												<button type="Submit" class="btn btn-success">Submit</button>
												<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
											</div>
										</form>
									</div>
								</div>
							</div>
							<a href="javascript:void(0)" title="Possible values"><i class="fa fa-file-text control_icons addLimit" data-toggle="modal" data-target="#addLimit-<?=$value->tag_id?>"></i></a>
							<!-- Add Limit Model -->
							<div class="modal fade" id="addLimit-<?=$value->tag_id?>" tabindex="-1" role="dialog" aria-hidden="true" data-rel="<?=$value->tag_id?>">
								<div class="modal-dialog modal-lg">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">
											<?=$value->tag_type?> / Possible values
											</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">
												&times;
												</span>
											</button>
										</div>
										<form name="limitForm" method="post" action="<?=site_url();?>admin/computervision/ComputerVisionController/tagBooleanControlLimitAdd">

											<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

											<?php 
											$alias_list = $this->Sitefunction->getIdWiseDataAllData("tbl_boolean_tag_alias","tag_id",$value->tag_id); //echo "<pre>";print_r($alias_list); ?>
											<input type="hidden" name="tag_id" value="<?=$value->tag_id;?>">
											<input type="hidden" name="resource_id" value="<?=$value->resource_id; ?>">
											<div class="modal-body">
												<table class="table-bordered display nowrap tableBooleanTag" id="table_<?=$value->tag_id;?>" style="width:100%">
													<thead>
														<tr>
															<th>Actual Value</th>
															<th>Alias</th>
															<th>Description</th>
															<th>Target/Min</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<?php if(!empty($alias_list)) {
															foreach ($alias_list as $a_key => $a_row) { ?>
														<tr>
															<td>
																<input type="hidden" name="id[<?=$a_key;?>]" value="<?=$a_row->id;?>">
																<input type="text" class="form-control m-input" name="actual_val[<?=$a_key;?>]" value="<?=($a_row->actual_value != '' ? $a_row->actual_value : 0);?>" >
															</td>
															<td>
																<input type="text" class="form-control m-input" name="alias[<?=$a_key;?>]" value="<?=(!empty($a_row->alias_value) ? $a_row->alias_value : '');?>" >
															</td>
															<td>
																<input type="text" class="form-control m-input" name="discription[<?=$a_key;?>]" value="<?=(!empty($a_row->description) ? $a_row->description : '');?>" >
															</td>
															<td>
																<input type="text" class="form-control m-input" name="target_min[<?=$a_key;?>]" value="<?=(!empty($a_row->minutes_target) ? $a_row->minutes_target : '');?>" >
															</td>
															<td>
																<i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeLabel" onclick="functionRemoveLabel(this)" data-id="<?=$a_row->id;?>" data-rel="<?=$value->tag_id;?>"></i>
															</td>
														</tr>
																
															<?php }
														}else{ ?>
														<tr>
															<td>
																<input type="text" class="form-control m-input" name="actual_val[]" >
															</td>
															<td>
																<input type="text" class="form-control m-input" name="alias[]" >
															</td>
															<td>
																<input type="text" class="form-control m-input" name="discription[]" >
															</td>
															<td>
																<input type="text" class="form-control m-input" name="target_min[]" value="" >
															</td>
															<td>
																
															</td>
														</tr>
														<?php }?>
													</tbody>
												</table>
												<div class="text-right"><strong style="text-decoration: underline;cursor: pointer;" class="addNewKpiRow" data-id="<?=$value->tag_id;?>" data-rel="checkboxOptionTable" >Add New Value</strong></div>
											</div>
											<div class="modal-footer">
												<button type="Submit" class="btn btn-success">Submit</button>
												<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
											</div>
										</form>
									</div>
								</div>
							</div>
							<!-- Add Limit Modal End  -->
							<?php endif;?>
							<?php if($value->field_type == 'dropdown'):?>
							<a href="javascript:void(0)" title="Add Dropdown Values"><i class="fa fa-angle-double-down dropdownIcon control_icons" rel="dropdown-type-<?=$value->tag_id?>" data-toggle="modal" data-target="#dropdown-type-<?=$value->tag_id?>" ></i></a>
							<!-- Model -->
							<div class="modal fade" id="dropdown-type-<?=$value->tag_id?>" tabindex="-1" role="dialog" aria-hidden="true" data-rel="<?=$value->tag_id?>">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">
											Add DropDown
											</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">
												&times;
												</span>
											</button>
										</div>
										<form name="limitForm" method="post" action="<?=site_url();?>admin/computervision/ComputerVisionController/tagClassificationManualFieldDropdown">

											<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

											<input type="hidden" name="tag_id" value="<?=$value->tag_id;?>">
											<div class="modal-body">
												<div class="drop-downdiv">
												<?php 
												$dropdown_data = $this->Sitefunction->fetchData("tag_dropdown",array("tag_id"=>$value->tag_id));
												if(count($dropdown_data) > 0) {
													foreach ($dropdown_data as $dkey => $dvalue) { ?>
													<div class="row col-md-12 <?= ($dkey == 0) ? '' : 'additionalDrop'?>">
														<div class="form-group col-md-10">
															<input type="text" name="dropOld[<?=$dvalue->id?>]" class="form-control" required="" value="<?= $dvalue->dropdown?>" />
														</div>
														<div class="form-group col-md-2">
															<i class="fa <?= ($dkey == 0) ? 'fa-plus-circle addDropdown' : 'fa-minus-circle removeDropdown';?>" data-tag="<?=$dvalue->id?>"></i>
														</div>
													</div> <?php 
													} ?>
													<?php
												} else { ?>
													<div class="row col-md-12">
														<div class="form-group col-md-10">
															<input type="text" name="drop[]" class="form-control" required="" />
														</div>
														<div class="form-group col-md-2">
															<i class="fa fa-plus-circle addDropdown"></i>
														</div>
													</div>
													<?php
												}
												?>
													
												</div>
											</div>
											<div class="modal-footer">
												<button type="Submit" class="btn btn-success">Submit</button>
												<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
											</div>
										</form>
									</div>
								</div>
							</div>
							<?php endif;?>
							<!-- end  -->

							<?php if($value->parameter_name == 'counter'):?>
								<input type="checkbox" name="counterProductionTag" value="1" class="form-group ml-3 counterProductionTag" data-rel="<?=$value->tag_id;?>" title="Activate For Report" data-resource="<?=$value->resource_id?>" <?=($value->is_productive == 1) ? 'checked' : ''?> />
							<?php endif;?>
							<?php if($value->parameter_name == 'analog'):?>
								<!-- 10/08/2022 -->
							<!-- 	<input type="checkbox" name="analogProductionTag" value="1" class="form-group ml-3 analogProductionTag" title="Make analog tags as productive" data-rel="<?=$value->tag_id;?>" data-resource="<?=$value->resource_id?>" <?=($value->is_productive == 1) ? 'checked' : ''?> /> -->
							<?php endif;?>

							<input type="checkbox" name="disable_flow" value="1" class="form-group ml-3 disable_flow" data-rel="<?=$value->tag_id;?>" title="Disable For Flow" data-resource="<?=$value->resource_id?>" <?=($value->is_disable_flow == "1") ? 'checked' : ''?> />
							*/?>
						</td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
		</div>
	</div>		
</div>	

<!-- Add Limit Modal -->
<div class="modal fade" id="addLimitModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document" style="max-width:1000px;">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
				<?=!empty($resource_data) ? $resource_data->location_name.' / ' : '';?><?=$value->tag_type?>
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
					&times;
					</span>
				</button>
				<!-- <a href="<?=site_url('admin/resource/allocation/view');?>/<?=$value->tag_id;?>?location=<?=$value->resource_id; ?>" title="Control Limit History" class="btn btn-default" style="float: right;margin-right: 0px;margin-top: -18px;margin-left: 6px;" ><i class="fa fa-history editIcon" aria-hidden="true"></i></a> -->
			</div>
			<div class="modal-body">
                <div class="addLimit-div addLimitDiv">
                </div>
            </div>
		</div>
	</div>
</div>
<!-- Add New Tag Modal End -->
<!-- Add Boolean Limit Modal -->
<div class="modal fade" id="addBooleanLimitModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
				<?=!empty($resource_data) ? $resource_data->location_name.' / ' : '';?><?=$value->tag_type?>
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
					&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
                <div class="addBooleanLimit-div addLimitDiv">
                </div>
            </div>
		</div>
	</div>
</div>
<!-- Add Boolean Limit Modal End -->
<!-- Add Possible Values Model for Boolean -->
<div class="modal fade" id="possibleValueBooleanModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
				<?=$value->tag_type?> / Possible values
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
					&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
                <div class="possibleValueBoolean-div">
                </div>
            </div>
		</div>
	</div>
</div>
<!-- Add Dropdown Values Model for Dropdown Field End -->
<div class="modal fade" id="dropdownTypeModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
				Add DropDown
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
					&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
                <div class="dropdownType-div">
                </div>
            </div>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
</style>
<script type="text/javascript">
	<?php if(isset($tag_id)) {?>
	$(document).ready(function(){
		$(".virtualStatus").hide();
		$(".idealCycleStatus").hide();
		var parameter_name = $('[name="parameter_name[1]"]').val();
		
		if(parameter_name == 'counter') {

			// alert(parameter_name);

			$('.showOnCounter').show();
			// $('#tag_classification').prop('required',false);
			// $('#tag_classification').removeAttr('required');
			$('#tag_classification').prop('required', true);
			$('#parameter_data_type').prop('required', true);


			var selectedVal = '<?= $edit_data->tag_classification?>';

			// alert(selectedVal);

			var flag = $('[name="parameter_data_type[1]"]').find('option:selected').attr('data-attr');

			// var flag = $("#parameter_data_type").find("option:selected").attr('data-attr');


			// console.log("selected parameter data type : " + flag);

			var array = flag.split(",");
			var select = '';
			$.each(array,function(i){
			   select += '<option value="'+array[i]+'">'+array[i]+'</option>';
			});
			$('[name="tag_classification[1]"]').empty().append(select);

			$('#tag_classification [value="'+selectedVal+'"]').prop("selected", true);
		}

		if(parameter_name == 'analog') {
			$('.analogView').show();
			// $("#tag_classification").addAttribute("required");
			$('#tag_classification').prop('required', true);
			var selectedVal = '<?= $edit_data->tag_classification?>';

			var flag = 'Sensor,Manual';
			var array = flag.split(",");
			var select = '';
			$.each(array,function(i){
			   // select += '<option value="'+array[i]+'">'+array[i]+'</option>';
			});
			select += '<option value="Sensor">Sensor</option>';
			$('[name="tag_classification[1]"]').empty().append(select);
			$(".idealCycleStatus").show();

			$('#tag_classification [value="'+selectedVal+'"]').prop("selected", true);
		}
		if(parameter_name == 'boolean') {
			var selectedVal = '<?= $edit_data->data_type?>';
			$(".virtualStatus").show();
			var select = '';
			select += '<option value="int">Integer</option>';
			select += '<option value="tinyint">Tiny Integer</option>';
			$('[name="data_type[1]"]').empty().append(select);
			$('#data_type [value="'+selectedVal+'"]').prop("selected", true);

		}
		if(parameter_name == 'TBD') {
			var selectedVal = '<?= $edit_data->data_type?>';
			// $(".virtualStatus").show();
			var select = '<option value="">---Data Type---</option>';
			select += '<option value="int">Integer</option>';
			// select += '<option value="tinyint">Tiny Integer</option>';
			select += '<option value="float">Float</option>';
			select += '<option value="varchar" class="varcharid">Varchar</option>';
			select += '<option value="text">Text</option>';
			select += '<option value="long_text">Long Text</option>';
			select += '<option value="date">Date</option>';
			select += '<option value="time">Time</option>';
			select += '<option value="date_time">Date & Time</option>';
			$('[name="data_type[1]"]').empty().append(select);
			$('#data_type [value="'+selectedVal+'"]').prop("selected", true);

		}
		var datatypecheck = $('[name="data_type[1]"]').val();
		if(datatypecheck == 'int' || datatypecheck == 'float' || datatypecheck == 'varchar'){
			$("#date_lengh_div").show();
			$('#data_type').prop('required', true);
		}else{
			$("#date_lengh_div").hide();
			$('#data_type').prop('required', false);
		}

		var tagClassVal = '<?= $edit_data->tag_classification?>';
		if(tagClassVal == 'Manual') {
			var fieldType = '<?= $edit_data->field_type?>';
			$('.fieldType').show();
			//$('#field_type [value="'+fieldType+'"]').prop("selected", true);

			var dataType = '<?= $edit_data->data_type?>';
			var fieldDropdown = '';
			if(dataType == 'int'){
				fieldDropdown = '<option value="integer">Number</option>';
			}
			if(dataType == 'float'){
				fieldDropdown = '<option value="decimal">Decimal</option>';	
			}
			if(dataType == 'varchar'){
				fieldDropdown = '<option value="text" >Text</option><option value="dropdown">Dropdown</option>';
			}
			$("#field_type").empty().append(fieldDropdown);
			$('#field_type [value="'+fieldType+'"]').prop("selected", true);
		}
	});
	<?php }?>

    $('#sample_1').dataTable({
		"bSort":false,
        "ordering": false,
        dom: 'fBrtlip',
        order: [],
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                }
            },
        ],
		"language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
		// your DataTable options
		initComplete: function() {
			// Initialize dropdowns after table is loaded
			$("div.dt-buttons").append(
				'<a href="<?=site_url('admin/machine/parameter/order/');?><?=$location_id; ?>" style="width: 170px;" class="btn btn-white" >' +
				'<img src="' + site_url + 'assets/image_used/edit.svg" width="16px" style="margin-right:8px;">Order Preview</a>'
			);
		},
        "drawCallback": function( settings ) {
	        $(".checksheet_status_change").bootstrapSwitch();
			// Reinitialize dropdowns after each table redraw
        	//initDropdowns();
			//DropdownManager.init();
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
    });
	
	$(document).on('click', '.addUsers', function(){
		var newNumb = $('.multiUser').length;
		if(newNumb == 0){
			newNumb = 2;
		} else {
			var lastNumb = $('.multiUser:last').find('.parameter_datatype').attr('data-cnt');
			newNumb = parseInt(lastNumb) + 1;
		}

		$('.newCreate').append('<div class="multiUser row col-md-12" style="padding-bottom: 40px;"><button class="removeUser btn btn-danger" style="z-index:10;margin-left: auto;">X</button>'+$('.userCreate').html()+'</div>');
		$('.newCreate').find('input[name="user_type"]').remove();
		$('.newCreate').find('input[name="user_role"]').remove();
		var length = $('.multiUser').length;
		$('#user_modules').select2({
			placeholder:"Select Modules"
	    });

		$('.newCreate').find('.multiUser:last').find('.parameter_datatype').attr('data-cnt', newNumb);
		
		$(".parameter_datatype").not(this).each(function() {
			var parmaterDataType = $(this).val();
			if(parmaterDataType != 24){
				$('.newCreate').find('.multiUser:last').find('.parameter_datatype').find("option[value='" + parmaterDataType + "']").prop("disabled", true);

			}
			// otherDropdowns.find("option[value='" + parmaterDataType + "']").prop("disabled", true);
		});
		$('.newCreate').find('.multiUser:last').find('.parameter_datatype').attr('name', 'parameter_data_type['+newNumb+']');
		$('.newCreate').find('.multiUser:last').find('.parameter_datatype').val('24');


		$('.newCreate').find('.multiUser:last').find('[name^="resource_name"]').attr('name', 'resource_name['+newNumb+']');
		$('.newCreate').find('.multiUser:last').find('[name^="tag_type"]').attr('name', 'tag_type['+newNumb+']');
		$('.newCreate').find('.multiUser:last').find('[name^="parameter_name"]').attr('name', 'parameter_name['+newNumb+']');
		$('.newCreate').find('.multiUser:last').find('[name^="d_length"]').attr('name', 'd_length['+newNumb+']','type','number');
		$('.newCreate').find('.multiUser:last').find('[name^="data_type"]').attr('name', 'data_type['+newNumb+']');
		$('.newCreate').find('.multiUser:last').find('[name^="plc_address"]').attr('name', 'plc_address['+newNumb+']');
		$('.newCreate').find('.multiUser:last').find('[name^="tag_classification"]').attr('name', 'tag_classification['+newNumb+']');
		$('.newCreate').find('.multiUser:last').find('[name^="ip_address"]').attr('name', 'ip_address['+newNumb+']');
		$('.newCreate').find('.multiUser:last').find('[name^="field_type"]').attr('name', 'field_type['+newNumb+']');

	    $('.newCreate').find('.multiUser:last').find('.showOnCounter').hide();
	    $('.newCreate').find('.multiUser:last').find('.fieldType').hide();
	    $('.newCreate').find('.multiUser:last').find('[name="tag_classification[]"]').empty();
	});

	// Add click event handler to remove button
	$(document).on('click', '.removeUser', function () {
		$(this).closest('.multiUser').remove();
	});

	$(document).on('change', '[name^="parameter_name"]', function(){
		var parmaterType = $(this).val();
		// $(".virtualStatus").hide();
		// $('#data_type').val('');
		$(this).parents('.section').find('#data_type').val('');
		$(this).parents('.section').find(".virtualStatus").hide();
		$(this).parents('.section').find(".idealCycleStatus").hide();
		
		$(this).parents('.section').find('[name^="tag_classification"]').empty().append('<option value="">Select Tag Classification</option>');
		if(parmaterType == 'counter' || parmaterType == 'analog'){
			$(this).parents('.section').find('[name^="tag_classification"]').attr('required',true);
			let select = '<option value="Sensor">Sensor</option>';
			$(this).parents('.section').find('[name^="tag_classification"]').empty().append(select);
		}else{
			$(this).parents('.section').find('[name^="tag_classification"]').attr('required',false);
		}
		// alert(parmaterType);
		// $("option.varcharid").show();
		$(this).parents('.section').find("option.varcharid").show();
		$(this).parents('.section').find('.showOnCounter').hide();
		$(this).parents('.section').find('.fieldType').hide();
		if(parmaterType == 'counter') {
			$(this).parents('.section').find('.showOnCounter').show();
			$(this).parents('.section').find("option.varcharid").hide();
			$(this).parents('.section').find('[name^="parameter_data_type"]').attr('required',true);
			// $("option.varcharid").hide();
			
			// $("option.varcharid").prop('disabled', true);
		}
		else
		{
			$(this).parents('.section').find('[name^="parameter_data_type"]').attr('required',false);
			
		}

		if(parmaterType == 'analog') {
			$(this).parents('.section').find("option.varcharid").hide();
			// $("option.varcharid").hide();
			var flag = 'Sensor,Manual';
			var array = flag.split(",");
			var select = '';
			$.each(array,function(i){
			   // select += '<option value="'+array[i]+'">'+array[i]+'</option>';
			});
			select += '<option value="Sensor">Sensor</option>';
			$(this).parents('.section').find('.analogView').show();
			$(this).parents('.section').find('[name^="tag_classification"]').empty().append(select);
			$(this).parents('.section').find(".idealCycleStatus").show();
		}

		if(parmaterType == 'boolean') {
			$(this).parents('.section').find(".virtualStatus").show();

			var select = '<option value="">---Data Type---</option>';
			select += '<option value="int">Integer</option>';
			select += '<option value="tinyint">Tiny Integer</option>';
			// $('[name="data_type[1]"]').empty().append(select);
			$(this).parents('.section').find('[name^="data_type"]').empty().append(select);
			// $('#data_type [value="'+selectedVal+'"]').prop("selected", true);

			// $(".virtualStatus").show();
		}

		if(parmaterType == 'TBD') {
			var select = '<option value="">---Data Type---</option>';
			select += '<option value="int">Integer</option>';
			// select += '<option value="tinyint">Tiny Integer</option>';
			select += '<option value="float">Float</option>';
			select += '<option value="varchar" class="varcharid">Varchar</option>';
			select += '<option value="text">Text</option>';
			select += '<option value="long_text">Long Text</option>';
			select += '<option value="date">Date</option>';
			select += '<option value="time">Time</option>';
			select += '<option value="date_time">Date & Time</option>';

			$(this).parents('.section').find('[name^="data_type"]').empty().append(select);

			// $('[name="data_type[1]"]').empty().append(select);
			// $('#data_type [value="'+selectedVal+'"]').prop("selected", true);

		}

	});

	$(document).on('click','#virtual_production_status',function(){
		if(this.checked) {
			var location_id = $("#location_id").val();
			var tag_id = "<?=(isset($tag_id) ? $tag_id : 0);?>";
			$.ajax({
	            type: 'GET',
	            url: site_url+"admin/computervision/ComputerVisionController/checkAlreadyBooleanExists",
	            data: {location_id:location_id,tag_id:tag_id},
	            success: function (data) {
	            	if(data == 'exist') {
	            		alert('Multiple Boolean tags of Virtual Production Status are not allowed!');
	            		$('#virtual_production_status').prop("checked", false);
	            		return false;
	            	}
	            }
	        });
		}
	});

	$(document).on('click','#cycle_time_status',function(){
		if(this.checked) {
			var location_id = $("#location_id").val();
			var tag_id = "<?=(isset($tag_id) ? $tag_id : 0);?>";
			$.ajax({
	            type: 'GET',
	            url: site_url+"admin/computervision/ComputerVisionController/checkAlreadyCycleTimeExists",
	            data: {location_id:location_id,tag_id:tag_id},
	            success: function (data) {
					var response_text = JSON.parse(data);
	            	if(response_text == 'exist') {
						console.log(data);
	            		alert('Multiple Analog tags of Cycle Time Status are not allowed!');
	            		$('#cycle_time_status').prop("checked", false);
	            		return false;
	            	}
	            }
	        });
		}
	});
	
	$(document).on('change', '[name^="data_type"]', function(){
		var parmaterDataType = $(this).val();
		if(parmaterDataType == 'int' || parmaterDataType == 'float' || parmaterDataType == 'varchar'){
			// $("#date_lengh_div").show();
			// $('#data_type').prop('required', true);
			$(this).parents('.section').find('[id^="date_lengh_div"]').show();
			$(this).parents('.section').find('[name^="d_length"]').attr('required',true);
		}else{
			$(this).parents('.section').find('[id^="date_lengh_div"]').hide();
			$(this).parents('.section').find('[name^="d_length"]').attr('required',false);
		}
		// alert(parmaterDataType);
		if(parmaterDataType == 'int'){
			$(this).parents('.section').find('[name^="d_length"]').attr('min','1');
			$(this).parents('.section').find('[name^="d_length"]').attr('max','11');
		}
		if(parmaterDataType == 'float'){
			$(this).parents('.section').find('[name^="d_length"]').attr('min','2');
			$(this).parents('.section').find('[name^="d_length"]').attr('max','5');
		}
		if(parmaterDataType == 'varchar'){
			$(this).parents('.section').find('[name^="d_length"]').attr('min','10');
			$(this).parents('.section').find('[name^="d_length"]').attr('max','255');
		}

	});
	// $(".parameter_datatype").change(function() {
	function changeParameterDataType(abc){

		// if()
		var parmaterDataType = $(abc).val();
		// if(parmaterDataType == 24){
		// 	return true;
		// }
		var otherDropdowns = $(".parameter_datatype").not(abc);
		
		otherDropdowns.each(function() {
			// Get the selected value of each dropdown
			var selectedValue = $(this).val();
			if(selectedValue == parmaterDataType){
				$(this).val('24');
			}
		});
        
        // Enable all options in the other dropdowns
        otherDropdowns.find("option").prop("disabled", false);
        
        // Disable the selected option in the other dropdowns
        otherDropdowns.find("option[value='" + parmaterDataType + "']").prop("disabled", true);
        otherDropdowns.find("option[value='24']").prop("disabled", false);





		var parameter_name = $("#parameter_name").find(":selected").val();
		if(parameter_name == 'counter' && parmaterDataType == 1){
			var location_id = $("#location_id").val();
			var tag_id = "<?=(isset($tag_id) ? $tag_id : 0);?>";
			$.ajax({
	            type: 'GET',
	            url: site_url+"admin/computervision/ComputerVisionController/checkAlreadyCounterExists",
	            data: {location_id:location_id,tag_id:tag_id},
	            success: function (data) {
	            	if(data == 'exist') {
	            		alert('Multiple Production type tags are not allowed!');
	            		$('[type="radio"]').prop('checked', false);
	            		return false;
	            	}
	            }
	        });
		}

		var flag = $('option:selected', abc).attr('data-attr');
		var array = flag.split(",");
		var select = '';
		$.each(array,function(i){
		   // select += '<option value="'+array[i]+'">'+array[i]+'</option>';
		});
		select += '<option value="Sensor">Sensor</option>';
		$(abc).parents('.section').find('[name^="tag_classification"]').empty().append(select);
	}
	// });



	/*$(document).on('change', '[id="data_type"]', function(){
		var parmaterDataType = $(this).val();
		if(parmaterDataType == 'int'){
			$('#d_length').attr('min','1');
			$('#d_length').attr('max','11');
		}
		if(parmaterDataType == 'float'){
			$('#d_length').attr('min','2');
			$('#d_length').attr('max','5');
		}
		if(parmaterDataType == 'varchar'){
			$('#d_length').attr('min','10');
			$('#d_length').attr('max','255');
		}
	});*/








	$(document).on('change', '[name^="tag_classification"]', function(){
		$(this).parents('.section').find('.fieldType').hide();
		var classify = $(this).val();
		if(classify == 'Manual'){
			$(this).parents('.section').find('.fieldType').show();
		}
	});

	$(document).on('click', '.addDropdown', function(){
		var tagID = $(this).parents('.modal').attr('data-rel');
		var lastDiv = '<div class="row col-md-12 additionalDrop">\
							<div class="form-group col-md-10">\
								<input type="text" name="drop[]" class="form-control" />\
							</div>\
							<div class="form-group col-md-2">\
								<i class="fa fa-minus-circle removeDropdown"></i>\
							</div>\
                        </div>';
		$('.drop-downdiv').append(lastDiv);
	});

	$(document).on('change', '[name^="data_type"]', function(){
		var dataType = $(this).val();
		var fieldDropdown = '';
		if(dataType == 'int'){
			fieldDropdown = '<option value="integer">Number</option>';
		}
		if(dataType == 'float'){
			fieldDropdown = '<option value="decimal">Decimal</option>';	
		}
		if(dataType == 'varchar'){
			fieldDropdown = '<option value="text">Text</option><option value="dropdown">Dropdown</option>';	
		}
		$(this).parents('.section').find('[name^="field_type"]').empty().append(fieldDropdown);
	});

	$(document).on('click', '.removeDropdown', function(){
		var id = $(this).attr("data-tag");
        if(typeof id !='undefined'){
        	var dtConfirmTarget = $(this);
//@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
    if (result.isConfirmed) {
        		dtConfirmTarget.parents('.additionalDrop').remove();
        		deleteDropdownFromDatabase(id);
        	
    }
});
        } else {
        	$(this).parents('.additionalDrop').remove();	
        }
		
	});

	$(document).on('click', '.counterProductionTag', function(){
		var tag_id = $(this).attr('data-rel');
		var isCheck = 0;
		var resource_id = $(this).attr('data-resource');
		if($(this).prop("checked") == true) {
			var isCheck = 1;
		}
		$.ajax({
            type: 'GET',
            url: site_url+"admin/computervision/ComputerVisionController/makeCounterTagProductive",
            data: {tag_id:tag_id,is_productive:isCheck,resource_id:resource_id},
            success: function (data) {
            	if(data == 'exist') {
            		alert('Multiple Productive tags are not allowed!');
            		$('input[data-rel="'+tag_id+'"]').prop('checked', false);
            	}
            }
        });
	});
	$(document).on('click', '.disable_flow', function(){
		var tag_id = $(this).attr('data-rel');
		var isCheck = 0;
		var resource_id = $(this).attr('data-resource');
		if($(this).prop("checked") == true) {
			var isCheck = 1;
		}
		$.ajax({
            type: 'GET',
            url: site_url+"admin/computervision/ComputerVisionController/updateTagFlowStatus",
            data: {tag_id:tag_id,flow_status:isCheck,resource_id:resource_id},
            success: function (data) {
            	if(data == 'success') {
            		alert('Tag Flow Status Updated.');
            		// $('input[data-rel="'+tag_id+'"]').prop('checked', false);
            	}
            }
        });
	});
	$(document).on('click', '.analogProductionTag', function(){
		var tag_id = $(this).attr('data-rel');
		var isCheck = 0;
		var resource_id = $(this).attr('data-resource');
		if($(this).prop("checked") == true) {
			var isCheck = 1;
		}
		$.ajax({
            type: 'GET',
            url: site_url+"admin/computervision/ComputerVisionController/makeAnalogTagProductive",
            data: {tag_id:tag_id,is_productive:isCheck,resource_id:resource_id},
            success: function (data) {
            	if(data == 'exist') {
            		alert('Boolean Dashboard Table Not exist!');
            		$('input[data-rel="'+tag_id+'"]').prop('checked', false);
            	}
            }
        });
	});

	function ValidateIPaddressOnChange(input, type) 
	{
	    var ipformat = /^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
	    var strtype = "";
	    switch(type){
	        case "ipaddress": strtype = "IP Address"; break;
	        case "gateway": strtype = "gateway"; break;
	        case "dns": strtype = "DNS"; break;
	        case "subnet":  strtype = "subnet mask"; break;
	    }
	    if(!input.value.match(ipformat)) {
	        input.focus();
	        alert("You have entered an invalid " + strtype + " format!");
	        input.value = "";
	    }
	}
	function deleteDropdownFromDatabase(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/computervision/ComputerVisionController/dropdownDelete/"+id,
            success: function (data) {

            }
        });
    }

    $(document).on('change', '[name="tags"]', function() {
    	var dynamicLimit = $(this).val();
    	if(dynamicLimit) {
    		$(this).parents('.addLimitDiv').find('[name="limit[]"]').removeAttr('required');
    		$(this).parents('.addLimitDiv').find('[name="limit[]"]').removeAttr('required');

    		$(this).parents('.addLimitDiv').find('[name="lower_limit"]').attr("required","");
    		$(this).parents('.addLimitDiv').find('[name="upper_limit"]').attr("required","");
    	} else {
    		$(this).parents('.addLimitDiv').find('#limit1').attr("required","");
    		$(this).parents('.addLimitDiv').find('#limit2').attr("required","");

    		$(this).parents('.addLimitDiv').find('[name="lower_limit"]').removeAttr("required");
    		$(this).parents('.addLimitDiv').find('[name="upper_limit"]').removeAttr("required");
    	}
    });

    $(document).on('change', '[name="islinespeed"]', function(){
    	if($(this).prop('checked')) {
    		//alert('true');
    		var tag_type = $(this).parents('.modal').find('[name="tag_type"]').val();
    		var tag_id = $(this).parents('.modal').find('[name="tag_id"]').val();
    		var resource_id = $(this).parents('.modal').find('[name="resource_id"]').val();
    		$.ajax({
	            type: 'GET',
	            url: site_url+"admin/computervision/ComputerVisionController/chkLinespeedTagAssigned",
	            data: {resource_id:resource_id, tag_id:tag_id,tag_type:tag_type}, 
	            success: function (data) {
	            	var response_status = JSON.parse(data);
	            	if(response_status == true) {
	            		alert('Aready this resource has a LineSpeed Tag, so you cannot assign another Tag!');
	            		$('#addLimit-'+tag_id).find('[name="islinespeed"]').prop('checked', false);
	            		$('#addLimit-'+tag_id).find('[name="linespeed_limit"]').val('');
	            		$('#addLimit-'+tag_id).find('[name="linespeed_limit"]').prop('required', false);
	            	} else {
	            		$('#addLimit-'+tag_id).find('[name="linespeed_limit"]').prop('required', true);
	            	}
	            }
	        });
    	} else {
    		$(this).parents('.modal').find('[name="linespeed_limit"]').val('');
    		$(this).parents('.modal').find('[name="linespeed_limit"]').prop('required', false);
    	}
    });
</script>
<script type="text/javascript">
	
    function functionRemoveLabel(fields){
    	var data_id = $(fields).data("rel");
    	var id = $(fields).attr("data-id");
    	// alert(data_id);
    	var table_id = "#table_"+data_id;
    	if(typeof id !='undefined' && id != ''){
            //@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
    if (result.isConfirmed) {
                $(fields).parent().parent().remove();
                delete_alias(id);
            
    }
});
        }else{
            $(fields).parent().parent().remove();
        }
    }
    function delete_alias(id){
    	$.ajax({
            type: 'GET',
            url: site_url+"admin/computervision/ComputerVisionController/deleteAlias",
            data: {id:id},
            success: function (data) {

            }
        });
    }

    $(".clear_limit").on("click",function(){
    	var tag_id = $(this).attr('rel');
    	var id = $(this).data('id');
    	if(id){
    		$.ajax({
	            type: 'GET',
	            url: site_url+"admin/computervision/ComputerVisionController/delete_tag_limit_data",
	            data: {id:id},
	            success: function (data) {
	            	location.reload();
	            }
	        });
    	}else{
			$('[name="limitForm"]')[0].reset();
			$('[name="limitForm"]').find('[name="islinespeed"]').prop('checked', false);
			$('[name="limitForm"]').find('[name="linespeed_limit"]').val('');
    		//$('#addLimit-'+tag_id).modal('toggle');
    	}
    });


	//@bhavesh12062025 - code changes for modal 
	$(document).on("click", ".addLimitNew", function (e) {
		e.preventDefault();
		console.log("Add Limit New Clicked");	
        var resource_id = $(this).attr("rel-resource");
		var rel_name = $(this).attr("rel-name");
		var tag_id = $(this).attr("rel-tag");

        $.ajax({
            type: 'get',
            url: site_url + 'admin/computervision/ComputerVisionController/addLimitView',
            data: {
                tag_id: tag_id,
				resource_id: resource_id,
				parameter_name: rel_name
            },
            success: function (data) {
                $(".addLimit-div").html(data);
                $('#addLimitModel').modal('toggle');
            }
        });
    });
	
	$(document).on("click", ".addLimitBoolean", function () {
        var resource_id = $(this).attr("rel-resource");
		var rel_name = $(this).attr("rel-name");
		var tag_id = $(this).attr("rel-tag");

        $.ajax({
            type: 'get',
            url: site_url + 'admin/computervision/ComputerVisionController/addBooleanLimitView',
            data: {
                tag_id: tag_id,
				resource_id: resource_id,
				parameter_name: rel_name
            },
            success: function (data) {
                $(".addBooleanLimit-div").html(data);
                $('#addBooleanLimitModel').modal('toggle');
            }
        });
    });

	$(document).on("click", ".possibleValueBoolean", function () {
        var resource_id = $(this).attr("rel-resource");
		var rel_name = $(this).attr("rel-name");
		var tag_id = $(this).attr("rel-tag");

        $.ajax({
            type: 'get',
            url: site_url + 'admin/computervision/ComputerVisionController/possibleValueBooleanView',
            data: {
                tag_id: tag_id,
				resource_id: resource_id,
				parameter_name: rel_name
            },
            success: function (data) {
                $(".possibleValueBoolean-div").html(data);
                $('#possibleValueBooleanModel').modal('toggle');
            }
        });
    });

	$(document).on("click", ".dropdownType", function () {
        var resource_id = $(this).attr("rel-resource");
		var rel_name = $(this).attr("rel-name");
		var tag_id = $(this).attr("rel-tag");

        $.ajax({
            type: 'get',
            url: site_url + 'admin/computervision/ComputerVisionController/dropdownTypeView',
            data: {
                tag_id: tag_id,
				resource_id: resource_id,
				parameter_name: rel_name
            },
            success: function (data) {
                $(".dropdownType-div").html(data);
                $('#dropdownTypeModel').modal('toggle');
            }
        });
    });

	// Custom dropdown initialization function
	/*function initDropdowns() {
		// Remove all previous event handlers to avoid duplicates
		$(document).off('.dropdownManager');
		$('.dropdown').off('.dropdownManager');
		$('.dropdown-menu').off('.dropdownManager');
		$('.modal').off('.dropdownManager');

		$('.dropdown').each(function() {
			var $dropdown = $(this);
			var $toggle = $dropdown.find('[data-toggle="dropdown"]');
			var $menu = $dropdown.find('.dropdown-menu');
			
			// Move menu to body for better positioning
			if (!$menu.parent().is('body')) {
				$menu.detach().appendTo('body').data('parent', $dropdown);
			}
			
			// Click handler for toggle button
			// $toggle.off('click.dropdownFix').on('click.dropdownFix', function(e) {
			// 	e.preventDefault();
			// 	e.stopPropagation();
				
			// 	// Hide all other dropdowns
			// 	$('.dropdown-menu').not($menu).hide();
				
			// 	// Position the menu
			// 	//var offset = $toggle.offset();

			// 	var toggleOffset = $toggle.offset();
			// 	var toggleHeight = $toggle.outerHeight();
			// 	var menuHeight = $menu.outerHeight();
			// 	var windowHeight = $(window).height();
			// 	var scrollTop = $(window).scrollTop();
				
			// 	// Calculate space below and above the toggle
			// 	var spaceBelow = windowHeight - (toggleOffset.top - scrollTop) - toggleHeight;
			// 	var spaceAbove = toggleOffset.top - scrollTop;

			// 	var top = (spaceBelow > menuHeight || spaceBelow > spaceAbove) 
            //     ? toggleOffset.top + toggleHeight 
            //     : toggleOffset.top - menuHeight;

			// 	// if (spaceBelow > menuHeight || spaceBelow > spaceAbove) {
			// 	// 	// Enough space below - position downward
			// 	// 	var top = toggleOffset.top + toggleHeight;
			// 	// } else {
			// 	// 	// Not enough space below - position upward
			// 	// 	var top = toggleOffset.top - menuHeight;
			// 	// }

			// 	$menu.css({
			// 		'position': 'absolute',
			// 		'top': top,
			// 		'left': toggleOffset.left - 120,
			// 		'display': 'block',
			// 		'z-index': 1050
			// 	});
				
			// 	// $menu.css({
			// 	// 	'position': 'absolute',
			// 	// 	'top': offset.top + $toggle.outerHeight(),
			// 	// 	'left': offset.left + $toggle.outerWidth() - $menu.outerWidth(),
			// 	// 	'display': 'block',
			// 	// 	'z-index': 1050
			// 	// });
			// });

			// Toggle button click handler
			$toggle.on('click.dropdownManager', function(e) {
				e.preventDefault();
				e.stopPropagation();
				
				// Hide all other dropdowns
				$('.dropdown-menu').not($menu).hide();
				
				// Calculate positioning
				var toggleRect = $toggle[0].getBoundingClientRect();
				var menuHeight = $menu.outerHeight();
				var spaceBelow = window.innerHeight - toggleRect.bottom;
				var spaceAbove = toggleRect.top;

				// Determine best position (below or above toggle)
				var topPosition = (spaceBelow > menuHeight || spaceBelow > spaceAbove) 
					? toggleRect.bottom + window.scrollY 
					: toggleRect.top + window.scrollY - menuHeight;

				// Apply positioning
				$menu.css({
					'position': 'absolute',
					'top': topPosition + 'px',
					'left': (toggleRect.left + window.scrollX - 120) + 'px',
					'display': 'block',
					'z-index': 1050
				});
			});

		});

		$(document).on('click.dropdownManager', function(e) {
			if (!$(e.target).closest('.dropdown, .dropdown-menu').length) {
				$('.dropdown-menu').hide();
			}
		});

		// NEW: Proper delegated event for menu items
		$(document).on('click.dropdownManager', '.dropdown-menu a', function(e) {
			console.log("Dropdown menu item clicked");
			console.log("Dropdown menu item clicked - reinitialized");
			e.preventDefault();
			e.stopPropagation();
			
			// Your menu item click logic here
			var $item = $(this);
			var $menu = $item.closest('.dropdown-menu');

			// Example action - hide the menu after click
        	$menu.hide();

			console.log("Clicked item:", $item.text());
		});

		// Initialize modals
		$('.modal').each(function() {
			var $modal = $(this);
			
			// Remove aria-hidden and use inert polyfill if needed
			$modal.removeAttr('aria-hidden');
			
			// Initialize modal show/hide
			$modal.on('show.bs.modal', function() {
				$(this).css('display', 'block');
				document.documentElement.style.overflow = 'hidden'; // Prevent body scroll
			}).on('hidden.bs.modal', function() {
				$(this).css('display', 'none');
				document.documentElement.style.overflow = '';
			});
		});
		
		// Close dropdown when clicking outside
		// $(document).off('click.dropdownFix').on('click.dropdownFix', function(e) {
		// 	if (!$(e.target).closest('.dropdown, .dropdown-menu').length) {
		// 		$('.dropdown-menu').hide();
		// 	}
		// });
		
		// Prevent closing when clicking inside dropdown
		// $('.dropdown-menu').off('click.inner').on('click.inner', function(e) {
		// 	e.stopPropagation();
		// });
	}

	// Initialize dropdowns when DOM is ready
	$(document).ready(function() {
		initDropdowns();
	});

	// Reinitialize if content changes (for DataTables, AJAX, etc.)
	$(document).ajaxComplete(function() {
		initDropdowns();
	});
	*/

	// Initial initialization
    //initDropdowns();
	// Reinitialize when content changes (for DataTables)
	//$('#sample_1').on('draw.dt', initDropdowns);

	// $(document).on('click', '.dropdown-menu a', function(e){
	// 	console.log("Dropdown menu item clicked");
  	// 	e.preventDefault();
	//   	var $this = $(this);
	// 	var $dropdown = $this.closest('.dropdown');
	// 	var $menu = $dropdown.find('.dropdown-menu');
	// 	var $toggle = $dropdown.find('[data-toggle="dropdown"]');
	// 	// Hide all other dropdowns
	// 	$('.dropdown-menu').not($menu).hide();
	// 	// Toggle the clicked dropdown menu

	// });
	
	/*
	function positionDropdown($toggle, $menu) {
		console.log("Positioning dropdown");
		// Check if toggle element exists
		if (!$toggle || !$toggle.length || !$toggle[0]) {
			console.error("Toggle element not found");
			return;
		}

		if (!$toggle.length) return;

        // Get positions relative to document
        var toggleRect = $toggle[0].getBoundingClientRect();

		// Find scroll body with fallback
		const $scrollBody = $toggle.closest('.dataTables_scrollBody');
		const wrapperElement = $scrollBody.length ? $scrollBody[0] : document.body;
		
		// Safe wrapper position
		var wrapperRect = wrapperElement.getBoundingClientRect();

        //var wrapperRect = $toggle.closest('.dataTables_scrollBody')[0].getBoundingClientRect();
        
        // Calculate space below
        var spaceBelow = window.innerHeight - toggleRect.bottom;
        var dropdownHeight = $menu.outerHeight();
        console.log("Space below: " + spaceBelow + ", Dropdown height: " + dropdownHeight);
		//console.log("Space below: " + spaceBelow + ", Dropdown height: " + dropdownHeight);
		console.log("Toggle Rect: ", toggleRect);
  		console.log("Wrapper Rect: ", wrapperRect);

		// Remove any existing important declarations
    	//$menu.removeAttr('style');

        // Position dropdown
        $menu.css({
            'position': 'fixed',
            'top': (spaceBelow > dropdownHeight ? toggleRect.bottom : toggleRect.top - dropdownHeight) + 'px',
            'left': toggleRect.left + 'px',
            'width': toggleRect.width + 'px',
            'z-index': 1060
        });
    }
	$('.dropdown').on('click', function() {console.log("Dropdown clicked");
		// var $dropdown = $(this);
		// var $toggle = $dropdown.find('.dropdown-toggle');
		// var $menu = $dropdown.find('.dropdown-menu');

		// Find the related dropdown menu
		var $toggle = $(this);
		var $dropdown = $toggle.closest('.dropdown');
		var $menu = $dropdown.find('.dropdown-menu');

		// If the menu is already positioned, just toggle it
		if ($menu.is(':visible')) {
			$menu.hide();
		} else {
			// Position the dropdown menu
			positionDropdown($toggle, $menu);
			$menu.show();
		}
	});
	*/
	
	/*$(document).ready(function() {
		// Initialize Bootstrap dropdowns
		var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
		dropdownElementList.map(function(dropdownToggleEl) {
			return new bootstrap.Dropdown(dropdownToggleEl, {
				boundary: 'window', // Prevent clipping
				popperConfig: {
					modifiers: [
						{
							name: 'preventOverflow',
							options: {
								boundary: document.body // Use body as boundary
							}
						}
					]
				}
			});
		});
	});*/


	
	/* Dropdown Manager
	 * This script manages dropdowns, ensuring they work correctly with modals and DataTables.
	 * It handles positioning, toggling, and interaction with modal dialogs.
	 * It also ensures dropdowns are reinitialized after AJAX calls or DataTable redraws.
	 */
	/*
	// Global dropdown management object
	// Enhanced Dropdown Manager with modal interaction handling
	var DropdownManager = {
		init: function() {
			this.cleanup();
			this.setupDropdowns();
			this.bindGlobalEvents();
			this.setupModalHandlers();
			console.log('DropdownManager initialized');
		},
		
		cleanup: function() {
			$(document).off('.dropdownManager');
			$('.dropdown').off('.dropdownManager');
			$('.dropdown-menu').off('.dropdownManager');
			$('.modal').off('.dropdownManager');
		},
		
		setupDropdowns: function() {
			$('.dropdown').each(function() {
				var $dropdown = $(this);
				var $toggle = $dropdown.find('[data-toggle="dropdown"]');
				var $menu = $dropdown.find('.dropdown-menu');
				
				// Ensure menu is in body for proper positioning
				if (!$menu.parent().is('body')) {
					$menu.detach().appendTo('body').data('parent', $dropdown);
				}
				
				// Robust toggle handler
				$toggle.off('click.dropdown').on('click.dropdown', function(e) {
					e.preventDefault();
					e.stopPropagation();
					console.log('Dropdown toggle clicked - current state:', $menu.is(':visible'));
					
					// Close other dropdowns
					$('.dropdown-menu').not($menu).hide();
					
					// Toggle current dropdown
					$menu.toggle();
					
					// Re-position if showing
					if ($menu.is(':visible')) {
						DropdownManager.positionMenu($toggle, $menu);
					}
				});
			});
		},
		
		positionMenu: function($toggle, $menu) {
			var toggleRect = $toggle[0].getBoundingClientRect();
			var menuHeight = $menu.outerHeight();
			var spaceBelow = window.innerHeight - toggleRect.bottom;
			
			var topPosition = (spaceBelow > menuHeight) 
				? toggleRect.bottom + window.scrollY 
				: toggleRect.top + window.scrollY - menuHeight;
			
			$menu.css({
				'position': 'absolute',
				'top': topPosition + 'px',
				'left': (toggleRect.left + window.scrollX - 120) + 'px',
				'z-index': 1050
			});
		},
		
		setupModalHandlers: function() {
			// Modal show/hide handlers
			$('.modal').off('show.bs.modal hide.bs.modal').on({
				'show.bs.modal': function() {
					console.log('Modal shown - hiding dropdowns');
					$('.dropdown-menu').hide();
					
					// Store which dropdown toggle had focus
					$(this).data('last-dropdown-toggle', $('.dropdown-toggle:focus'));
				},
				'hidden.bs.modal': function() {
					console.log('Modal hidden - restoring dropdown state');
					var $lastToggle = $(this).data('last-dropdown-toggle');
					if ($lastToggle && $lastToggle.length) {
						setTimeout(function() {
							$lastToggle.trigger('focus');
						}, 50);
					}
					
					// Reinitialize dropdowns after modal closes
					DropdownManager.setupDropdowns();
				}
			});
		},
		
		bindGlobalEvents: function() {
			// Document click handler
			$(document).off('click.dropdown').on('click.dropdown', function(e) {
				if (!$(e.target).closest('.dropdown, .dropdown-menu').length) {
					$('.dropdown-menu').hide();
				}
			});
			
			// Dropdown menu item clicks
			$(document).off('click.dropdownItem').on('click.dropdownItem', '.dropdown-menu a', function(e) {
				e.preventDefault();
				e.stopPropagation();
				console.log('Dropdown item clicked - hiding menu');
				
				$(this).closest('.dropdown-menu').hide();
			});
			
			// DataTables integration
			$('#sample_1').off('draw.dt.dropdown').on('draw.dt.dropdown', function() {
				console.log('DataTables redraw - reinitializing dropdowns');
				DropdownManager.setupDropdowns();
			});
		}
	};


	// Initialize when DOM is ready
	$(document).ready(function() {
		DropdownManager.init();
		//initDropdowns();

		// Initialize after AJAX complete
		$(document).ajaxComplete(function() {
			//DropdownManager.setupDropdowns();
			setTimeout(DropdownManager.init, 100);
		});
	});

	// Special handling for modal-triggering dropdown items
	$(document).on('click', '.dropdown-menu a[data-toggle="modal"]', function(e) {
		e.preventDefault();
		var $menu = $(this).closest('.dropdown-menu');
		$menu.hide();
		
		// Show the modal after a small delay
		var target = $(this).attr('data-target');
		setTimeout(function() {
			$(target).modal('show');
		}, 50);
	});
   	*/
	//End Dropdown Manager
	


	




	// Modal handling (separate from dropdowns)
	/*$(document).on('show.bs.modal', '.modal', function() {
		$(this).css('display', 'block');
	}).on('hidden.bs.modal', '.modal', function() {
		$(this).css('display', 'none');
	});

	// Fix for DataTables pagination
	$(document).on('click', '.dataTables_paginate a', function(e) {
		e.preventDefault();
		$.fn.dataTable.ext.internal._fnAjaxUpdate.call(
			$('#sample_1').DataTable(),
			$(this).attr('href')
		);
		DropdownManager.setupDropdowns();
	});

	// Reinitialize when DataTables redraws
	$('#sample_1').on('draw.dt', function() {
		DropdownManager.init();
		//initDropdowns();
	});

	// Reinitialize after AJAX operations
	$(document).ajaxComplete(function() {
		DropdownManager.init();
		//initDropdowns();
	});*/

	// Modal close handlers
	// $(document).on('click', '.modal .close, .modal [data-dismiss="modal"]', function(e) {
	// 	e.preventDefault();
	// 	var $modal = $(this).closest('.modal');
	// 	$modal.css('display', 'none');
		
	// 	// Return focus to the toggle that opened the modal
	// 	$('[data-target="#' + $modal.attr('id') + '"]').focus();
	// });



</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
