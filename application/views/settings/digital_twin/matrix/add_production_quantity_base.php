<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	.timeEnd, .dateEnd, .confidence{
		background-color: #F8FAFC !important;
	}
	.datepicker-dropdown {
		z-index: 1051 !important;
	}
	.select2-dropdown {
	  z-index: 3;
	}
	#dialog {
		display: none;
	}
	/* #sample_1 tbody td{
		min-width:140px;
	} */

	.datepicker table tr td.disabled{
		background-color: #F8FAFC !important;
	}

	#sample_1 th:nth-child(1) { min-width: 40px; }
	#sample_1 th:nth-child(2), #sample_1 th:nth-child(3),  #sample_1 th:nth-child(9), #sample_1 th:nth-child(16) { min-width: 140px; }
	#sample_1 th:nth-child(5),  #sample_1 th:nth-child(7), #sample_1 th:nth-child(12), #sample_1 th:nth-child(13),#sample_1 th:nth-child(14), #sample_1 th:nth-child(15) { min-width: 75px; }
	#sample_1 > thead, #sample_2 > thead, #sample_6 > thead, #sample_7 > thead{ background-color: #fff; }
	#sample_2_wrapper { margin-top: 0;}
	div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table#sample_1.dataTable.no-footer, table#sample_6.dataTable.no-footer ,table#sample_7.dataTable.no-footer { border-bottom: none !important;}
	#sample_2 td {
		vertical-align: top !important;
		position: relative;
		padding: 10px !important;
	}
	#sample_2 th {
		vertical-align: middle !important;
		white-space: nowrap;
	}
	#sample_2 .form-group {
		margin-bottom: 0 !important;
	}
	.qty-field-error {
		color: #f4516c;
		font-size: 11px;
		font-weight: 500;
		display: block;
		width: 100%;
		margin-top: 4px;
		line-height: 1.3;
		text-align: left;
		word-break: break-word;
	}
	#sample_2 .form-control.is-invalid,
	#sample_2 input.is-invalid,
	#sample_2 select.is-invalid {
		border-color: #f4516c !important;
	}
	#sample_2 .select2-container.is-invalid .select2-selection {
		border-color: #f4516c !important;
	}
	#sample_2 .input-group.is-invalid input {
		border-color: #f4516c !important;
	}
	#sample_2 .input-group.is-invalid .input-group-addon {
		border-color: #f4516c !important;
	}
	/* Column widths for sample_2 to ensure Start Date and End Date show full date without cutoff */
	#sample_2 {
		min-width: 1200px !important;
		width: 100% !important;
	}
	#sample_2_wrapper {
		margin-top: 0;
		width: 100%;
		overflow-x: auto;
	}
	#sample_2 th:nth-child(1), #sample_2 td:nth-child(1) { min-width: 150px; }
	#sample_2 th:nth-child(2), #sample_2 td:nth-child(2) { min-width: 130px; }
	#sample_2 th:nth-child(3), #sample_2 td:nth-child(3) { min-width: 180px !important; width: 180px !important; }
	#sample_2 th:nth-child(4), #sample_2 td:nth-child(4) { min-width: 125px; }
	#sample_2 th:nth-child(5), #sample_2 td:nth-child(5) { min-width: 110px; }
	#sample_2 th:nth-child(6), #sample_2 td:nth-child(6) { min-width: 180px !important; width: 180px !important; }
	#sample_2 th:nth-child(7), #sample_2 td:nth-child(7) { min-width: 125px; }
	#sample_2 th:nth-child(8), #sample_2 td:nth-child(8) { min-width: 110px; }
	#sample_2 th:nth-child(9), #sample_2 td:nth-child(9) { min-width: 110px; }
	#sample_2 .input-group.date {
		min-width: 155px !important;
		width: 100% !important;
		display: flex !important;
		flex-wrap: nowrap !important;
	}
	#sample_2 .input-group.date input.form-control {
		min-width: 115px !important;
		padding-left: 10px !important;
		padding-right: 6px !important;
		font-size: 13px !important;
		letter-spacing: 0.2px;
	}
	#sample_2 .input-group.date .input-group-addon {
		padding: 6px 10px !important;
		display: flex !important;
		align-items: center !important;
		justify-content: center !important;
	}
</style>
<div class="m-content">
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
	<!-- Sub menu @bhavesh30052025 -->
	<?php $this->load->view('digital_twin_new/machines/digital_twin_machine_submenu'); ?>
	<!-- End Sub menu -->

	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text"><?=$locations ? $locations->location_name : '';?> / Quantity Based Production Planning Add</h3>
					<a href="javascript:void(0)" onclick="functionModelChange('1')" title="Click here to Calculate End Date and Time" class="btn btn-white btn-calculate"><img src="<?=site_url();?>assets/image_used/calculator.svg" width="16px" style="margin-right: 8px;">Calculate</a>
				</div>
			</div>
		</div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			<form class="m-login__form m-form" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/planProductionStore');?>" method="post" id="quantityProductionForm" enctype="multipart/form-data" novalidate>
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<input type="hidden" name="location_id" value="<?=$location_id;?>">
				<input type="hidden" name="total_npa" id="total_npa" value="0">
				<input type="hidden" name="plan_production_type" value="quantity" >
				<div class="m-portlet__body table-responsive" style="overflow-x: auto;">
					<table id="sample_2" class="table table-bordered resourceTbl" style="width:100%;">
						<thead>
							<tr>
								<th>Model/Product/SKU</th>
								<th>Total Planned Production</th>
								<th>Start Date</th>
								<th>Start Time</th>
								<th>Active Multiplier</th>
								<th>End Date</th>
								<th>End Time</th>
								<th>Planned Weight</th>
								<th>Planned Energy</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>
									<input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->id : '');?>" name="id[]">
									<select class="form-control model-id m-input" onchange="functionClear('1')" id="modelId_1"   name="mould_id[]" >
										<option value="">Select Model</option>
										<?php if(!empty($mould_list)) : ?>
											<?php foreach ($mould_list as $key => $value) : ?>
												<option value="<?=$value->mould_id;?>" <?=(!empty($edit_data) && $edit_data->mould_id == $value->mould_id ? 'selected' : '');?> rel="<?=round($value->active_cavities);?>" data-id="<?=round($value->no_of_cavities);?>" ><?=htmlspecialchars($value->mould_name);?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</td>
								<td>
									<input type='number' class="form-control m-input" onmouseup="functionClear('1')" onkeyup="functionClear('1')" name="total_plan_production[]" id="totalProduction_1" min="1"  value="<?=(!empty($edit_data) ? $edit_data->total_plan_production : '');?>" placeholder="Enter Planned Production" />
								</td>
								<td>
									<div class='input-group date' id='datefilter'>
										<!-- onchange="functionModelChange('1')"  -->
										<input type='text' name="start_date[]" onmouseup="functionClear('1')" onkeyup="functionClear('1')" class="form-control m-input startDate_1" value="<?=(!empty($edit_data) && $edit_data->start_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->start_date)) : date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY"/>
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<div class="form-group mb-0">
										<!-- onchange="functionModelChange('1')"  -->
										<input class="form-control m-input startTime_1" id="start_time" type="text" value="<?=(!empty($edit_data) ? $edit_data->start_time : '');?>" name="start_time[]" onmouseup="functionClear('1')" onkeyup="functionClear('1')" placeholder="00:00:00" >
									</div>
									<!-- <a href="javascript:void(0)" onclick="functionModelChange('1')" class=" ml-1 mt-1" title="Click here to Calculate End Date and Time" ><i class="fa fa-calculator" style="font-size:30px;" ></i></a> -->
									
								</td>
								<td>		
									<input type='number' class="form-control m-input" onmouseup="functionClear('1')" onkeyup="functionClear('1')" name="active_multipler[]" id="active_multipler_1" min="1"  value="<?=(!empty($edit_data) && !empty($edit_data->active_multipler) ? $edit_data->active_multipler : (!empty($edit_data) ? 1 : '1'));?>" placeholder="1" />
									<!-- <button type="Submit" class="btn btn-success">
								Submit
							</button> -->
								</td>
								<td>
									<div class='input-group date'>
										<input type='text' name="end_date[]" class="dateEnd form-control m-input endDate_1" value="<?=(!empty($edit_data) && $edit_data->end_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->end_date)) : '');?>" readonly  placeholder="DD-MM-YYYY"/>
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<div class="form-group mb-0">
										<input class="timeEnd form-control m-input endTime_1" type="text" value="<?=(!empty($edit_data) ? $edit_data->end_time : '');?>" name="end_time[]" placeholder="00:00:00" readonly >
										<!-- <i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('1')" data-id="" data-rel="checkboxOptionTable"></i> -->
									</div>
								</td>
								<td>
									<input class="form-control m-input planned_weight_1" type="number" value="" name="planned_weight[]" disabled placeholder="0" >
								</td>
								<td>
									<input class="form-control m-input planned_energy_1" type="number" value="" name="planned_energy_1[]" disabled placeholder="0" >
								</td>
								<!-- <td>
									<a href="javascript:void(0)" onclick="functionModelChange('1')" class=" ml-1 mt-1 btn btn-dark" title="Click here to Calculate End Date and Time">Calculate</a>
								</td> -->
							</tr>
						</tbody>
					</table>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/production/quantity/add/');?><?=$location_id;?>?type=<?=$type;?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body table-responsive">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-bordered display hidden" style="width:100%">
				<thead>
					<tr> 
						<th>Sr.No</th>
						<th title="Field #3">Resource</th>
						<th title="Field #2">Model Name</th>
						<th>Active Multiplier</th>
						<!-- <th>Planned Production</th>
						<th>Planned Production / Sec</th>
						<th>Production Weight (In Gram)</th>
						<th>Production Weight (gm/min)</th>
						<th>Production Energy</th>
						<th>Total Available Min</th>
						<th>NPA</th> -->
						<th>Start Date</th>
						<th>Start Time</th>
						<th>End Date</th>
						<th>End Time</th>
						<th>Created At</th>
						<th>View Detail</th>
						<th>Status</th>
						<!-- <th>Stoptime</th> -->
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($plan_list)) : $i = 0; ?>
						<?php foreach ($plan_list as $key => $row) {
							$location = $this->Sitefunction->getIdWiseData("locations","location_id",$row->location_id);
							$moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$row->mould_id);
							$cavity_weight = $moulddata->cavity_weight ?? 0;
							$energy_multipler = $moulddata->energy_multipler ?? 0;
							$i++;
							$start_time = !empty($row->start_time) ? $row->start_time :'00:00:00';
							$end_time = !empty($row->end_time) ? $row->end_time :'00:00:00';
							$total_p_prod = !empty($row->total_plan_production) ? $row->total_plan_production : 0;

							$to_time = strtotime($row->end_date.' '.$end_time);
                			$from_time = strtotime($row->start_date.' '.$start_time);
                			$minutesDiff = round(abs($to_time - $from_time) / 60);
                			$tt_prod = 0;
                			if(!empty($minutesDiff)){
                				$tt_prod = round(($total_p_prod / $minutesDiff) / 60,2);
                			}
                			$total_available_min = $minutesDiff - $row->plan_npa;
                			$production_weight = 0;
                			$production_energy = 0;
                			if($cavity_weight > 0){
                				$production_weight = round($row->total_plan_production * $cavity_weight,7);
                			}
                			if($energy_multipler > 0){
                				$production_energy = round($row->total_plan_production * $energy_multipler,3);
                			}
                			$production_weight_per_min = 0;
                			if (!empty($production_weight) && $minutesDiff > 0) {
                				$production_weight_per_min = round($production_weight / $minutesDiff, 7);
                			}
                			$check_plan_exteded = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_log","planning_id",$row->id);
							// echo $this->db->last_query().'<br>';
							// echo "<pre>"; print_r($check_plan_exteded);
							$plan_status = $this->SitefunctionIot->get_plan_status($row->location_id,$row->id);
							?>
							<tr>
								<td><?=$i;?></td>
								<td><?=(!empty($location) ? $location->location_name : '');?></td>
								<td><?=(!empty($moulddata) ? $moulddata->mould_name : '');?></td>
								<td><?=($row->active_multipler > 0 ? $row->active_multipler : (!empty($moulddata) ? $moulddata->active_cavities : 0));?></td>
								<!-- <td><?=$row->total_plan_production;?></td>
								<td><?=$tt_prod;?></td>
								<td><?=!empty($production_weight) ? $production_weight : 0;?></td>
								<td><?=$production_weight_per_min;?></td>
								<td><?=!empty($production_energy) ? $production_energy : 0;?></td>
								<td><?=$total_available_min;?></td>
								<td><?=$row->plan_npa;?></td> -->
								<td><?=date('d-m-Y',strtotime($row->start_date));?></td>
								<td><?=$row->start_time;?></td>
								<td><?=date('d-m-Y',strtotime($row->end_date));?></td>
								<td><?=$row->end_time;?></td>
								<td><?=date('d-m-Y H:i:s',strtotime($row->created_at));?></td>
								<td>
									<button type="button" 
									class="btn btn-status viewDetailBtn" rel= "<?=$row->id?>" 
									rel_am="<?=($row->active_multipler > 0 ? $row->active_multipler : (!empty($moulddata) ? $moulddata->active_cavities : 0));?>"
									rel_tpp="<?=$row->total_plan_production;?>"
									rel_pps="<?=$tt_prod;?>"
									rel_ppw="<?=!empty($production_weight) ? $production_weight : 0;?>"
									rel_pwm="<?=$production_weight_per_min;?>"
									rel_pe="<?=!empty($production_energy) ? $production_energy : 0;?>"
									rel_tam="<?=$total_available_min;?>"
									rel_pn="<?=$row->plan_npa;?>" >
									View Details</button>
								</td>
								<!-- <td style="background-color: <?=($row->planned_status == 'Active' ? 'green' : ($row->planned_status == 'Planned' ? '#b6b606' : ($row->planned_status == 'Stopped' ? 'red' : '#808080')))?>; color:#FFF;text-align:center;" > -->
								<td>
									<?php if($row->planned_status == 'Active' && $row->production_status == 1) : ?>
										<button type="button" id="stoppedId_<?=$row->id?>" rel="<?=$row->id?>" class="btn btn-status active-color">Active</button>
										<!-- <label class="m-checkbox" style="color: #FFFFFF !important;" id="stoppedId_<?=$row->id?>" title="Stop" ><input type="checkbox" class="status_btn" <?=$row->production_status == 1 ? 'checked' : '';?> rel="<?=$row->id?>" >Active<span></span></label> -->
									<?php else: ?>
										<button type="button" <?php if(!empty($row->remark) && $row->remark != "") : ?> id="show-remark" rel="<?=$row->remark ?? '';?>" <?php endif;?> class="btn btn-status <?= (!empty($row->remark) && $row->remark != "") ? 'stopped-color' : ($row->planned_status == 'Planned' ? 'planned-color' : 'expired-color')  ?> "><?=$row->planned_status;?></button>
										<!-- <span >
											<?php if(!empty($row->remark) && $row->remark != "") : ?>
												<i class="fa fa-info-circle plan_stopped" rel="<?=$row->remark ?? '';?>" title="<?=$row->remark ?? '';?>" id="show-remark" style="cursor: pointer; font-size: 24px;"></i>  
												&nbsp;
											<?php endif;?>
											<span style="margin-top: 2px;">
												<strong>
													<?=$row->planned_status;?>
												</strong>
											</span>
										</span> -->
									<?php endif; ?>
								</td>
								<!-- <td>
									<?php if($row->production_status != 1) : ?>
										<?=date('d-m-Y H:i:s',strtotime($row->updated_at));?>
									<?php endif; ?>
								</td> -->
								<td >
									<div class="dropdown">
                                        <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
											<?php if(empty($check_plan_exteded) && $row->plan_active_status == 2 && !empty($plan_status)) : ?>
												<a class="dropdown-item extend_plan_btn" title="Extend Plan" rel="<?=$row->id;?>" rel1="<?=date('d-m-Y',strtotime($row->end_date));?>" data-id1="<?=$row->end_time;?>" ><img src="<?= site_url(); ?>assets/image_used/extend.svg?>"> Extend </a>
												<!-- <a class="btn action_btn extend_plan_btn ml-2" title="Extend Plan" rel="<?=$row->id;?>" rel1="<?=date('d-m-Y',strtotime($row->end_date));?>" data-id1="<?=$row->end_time;?>" ><i class="flaticon-edit-1 editIcon" title="Edit"></i> Extend Plan</a> -->
												
												<a class="dropdown-item status_btn" title="Stop" rel="<?=$row->id;?>" ><img src="<?= site_url(); ?>assets/image_used/stop-circle.svg?>"> Stop </a>
											<?php endif; ?>
											<?php if($row->extend_status == 1  && !empty($plan_status) && $row->planned_status != 'Stopped') : ?>
												<a class="dropdown-item extended_plan_show" title="Plan Extended" rel="<?=$row->id;?>" rel1="<?=date('d-m-Y',strtotime($row->end_date));?>" data-id1="<?=$row->end_time;?>" ><img src="<?= site_url(); ?>assets/image_used/extend.svg?>"> Plan Extended </a>
												<!-- <button class="btn btn-success extended_plan_show ml-2" title="Plan Extended" rel="<?=$row->id;?>" rel1="<?=date('d-m-Y',strtotime($row->end_date));?>" data-id1="<?=$row->end_time;?>" >Plan Extended</button> -->
												<a class="dropdown-item status_btn" title="Stop" rel="<?=$row->id;?>" ><img src="<?= site_url(); ?>assets/image_used/stop-circle.svg?>"> Stop </a>
											<?php endif; ?>
											<?php if($user_role == 2 || $user_role == 8 || $user_role == 5 || $user_role == 7) : ?>
												<?php if($row->extend_status == 0 && count($plan_status) > 0 && $row->planned_status == 'Planned') : ?>
													<a class="dropdown-item" href="<?=site_url('admin/settings/digital_twin/DigitaltwinController/deleteplanProduction/');?><?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
													<!-- <a class="btn action_btn" href="<?=site_url('admin/settings/digital_twin/DigitaltwinController/deleteplanProduction/');?><?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a> -->
												<?php endif; ?>
											<?php endif; ?>
											<!-- @Nilesh@03042025##-plan status stopped delete button shows  -->
											<?php if($row->planned_status == 'Stopped' && $row->production_status != 1) : ?>
												<a class="dropdown-item plan_stopped" title="View Remark" id="show-remark" rel_time="<?=date('d-m-Y H:i:s',strtotime($row->updated_at));?>" rel="<?=$row->remark ?? '';?>" ><img src="<?= site_url(); ?>assets/image_used/view.svg?>"> View Remark </a>

												<a class="dropdown-item" href="<?=site_url('admin/things-connect/machine/plan/delete/');?><?=$row->id;?>?location_id=<?=$row->location_id;?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
												<!-- <a href="<?=site_url('admin/things-connect/machine/plan/delete/');?><?=$row->id;?>?location_id=<?=$row->location_id;?>" title="Delete Plan" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a> -->
											<?php endif; ?>
											<!-- end -->
                                        </div>
                                    </div>
								</td>
							</tr>
						<?php } ?>
					<?php endif; ?>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>
<div class="modal fade" id="planned-extend-model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Planning Extend
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/extend_plan');?>">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                	<input type="hidden" name="planning_id" id="planning_id" value="">
					<div class="m-portlet__body">
						<div class="row">
							<div class="col-md-12">
								<label for="remark">Plan end date</label>
								<div class="form-group input-group date" id="plan_end_date">
									<input type='text' name="plan_end_date" class="form-control m-input plan_end_date" value="<?=date('d-m-Y');?>" readonly  placeholder="DD-MM-YYYY"/>
									<span class="input-group-addon">
										<i class="la la-calendar"></i>
									</span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="remark">Plan end time</label>
									<input class="form-control m-input plan_end_time" id="plan_end_time" type="text" value="" name="plan_end_time" required="" placeholder="00:00:00" >
								</div>
							</div>
						</div>
					</div>
                	<div class="m-portlet__foot m-portlet__foot--fit">
						<div class="m-form__actions">
							<div class="row">
								<div class="col-12">
									<button type="Submit" class="btn btn-success">
										Submit
									</button>
								</div>
							</div>
						</div>
					</div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- @Nilesh@19092024 plan status model  -->
<div class="modal fade" id="planned-status-model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
					Are you sure want to <span id="stText"></span> ?
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
				<form method="get" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/updatePlanStatus');?>">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<input type="hidden" id="plan_id_input" name="planned_id" value="" >
					<input type="hidden" id="status_input" name="status" value="" >
					<div class="m-portlet__body">
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="remark">Add a remark:</label>
									<input class="form-control m-input" type="text" name="remark" id="remark" required />
								</div>
							</div>
						</div>
					</div>
					<div class="m-portlet__foot m-portlet__foot--fit">
						<div class="m-form__actions">
							<div class="row">
								<div class="col-12">
									<button type="Submit" class="btn btn-success">
										Submit
									</button>
								</div>
							</div>
						</div>
					</div>
				</form>				
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- @Nilesh@23092024 plan stopped remark model  -->
<div class="modal fade" id="planned-stopped-remakr-model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
					Plan Stopped Remark
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
				<div class="m-portlet__body">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Add a remark</label>		
								<input id="remark-lb" class="form-control m-input" type="text" value="" disabled placeholder="Remark" >
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="remark">Stopped date and time</label>
								<input class="form-control m-input stopedTime" type="text" value="" disabled placeholder="00:00:00" >
							</div>
						</div>
					</div>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
					<div class="m-form__actions">
						<div class="row">
							<div class="col-12">
								<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
								<!-- <button type="Submit" class="btn btn-success">Submit</button> -->
							</div>
						</div>
					</div>
				</div>
            </div>
			<!-- <div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">
					Close
				</button>
			</div> -->
        </div>
    </div>
</div>
<!-- end -->

<!-- @Nilesh@10062025## plan extednded model show -->
 <div class="modal fade" id="planned-extended-show-model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Planning Duration Already Extended
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/extend_plan');?>">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                	<!-- <input type="hidden" name="planning_id" id="planning_id" value=""> -->
					<div class="m-portlet__body">
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="remark">Plan End Date</label>
									<input type='text' name="extended_date" class="form-control m-input extended_date" value="" disabled />
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="remark">Plan End Time</label>
									<input class="form-control m-input extended_time" id="extended_time" type="text" value="" name="extended_time" required="" disabled placeholder="00:00:00" >
								</div>
							</div>
						</div>
					</div>
                	<div class="m-portlet__foot m-portlet__foot--fit">
						<div class="m-form__actions">
							<div class="row">
								<div class="col-12">
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
									<!-- <button type="Submit" class="btn btn-success">Submit</button> -->
								</div>
							</div>
						</div>
					</div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<!-- @bhavesh@10062025 view detail -->
<div class="modal fade" id="viewDetailModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    View Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
				<div class="m-portlet__body">
					<table id="sample_6" class="table table-bordered resourceTbl table-responsive" style="width:100%">
						<thead>
							<tr>
								<th>Active Multiplier</th>
								<th>Planned Production</th>
								<th>Planned Production / Sec</th>
								<th>Production Weight (In Gram)</th>
								<th>Production Weight (gm/min)</th>
								<th>Production Energy</th>
								<th>Total Available Min</th>
								<th>NPA</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td class="active_multipler"></td>
								<td class="total_plan_production"></td>
								<td class="planned_production_sec"></td>
								<td class="production_weight"></td>
								<td class="production_weight_min"></td>
								<td class="production_energy"></td>
								<td class="total_available_min"></td>
								<td class="plan_npa"></td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="extend_data_div"></div>
            </div>
        </div>
    </div>
</div>
<!-- -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js" integrity="sha512-CryKbMe7sjSCDPl18jtJI5DR5jtkUWxPXWaLCst6QjH8wxDexfRJic2WRmRXmstr2Y8SxDDWuBO6CQC6IE4KTA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript">
	$(".model-id").select2({placeholder:'Select Model'});
	// console.log(moment().add(5, 'minutes').format('hh:mm:ss'));
    $('#sample_1').dataTable({
		"bSort":false,
        "ordering": false,
        order: [],
        dom: 'fBrtlip',
		scrollX: true,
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
        "drawCallback": function( settings ) {
            $(".company_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#sample_2').dataTable({
        "paging":    false,
        "ordering":  false,
        "info":      false,
        "searching": false,
        "autoWidth": false
    });
    $('#start_time').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false,defaultTime: moment().add(5, 'minutes').format('HH:mm:ss')});
    $('#plan_end_time').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    $('#datefilter').datepicker({
        format: 'dd-mm-yyyy',
	    changeMonth: true,
		changeYear: true,
        todayBtn: "linked",
        clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
		startDate: new Date(), // Disable past dates
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });
    $('#plan_end_date').datepicker({
        format: 'dd-mm-yyyy',
	    changeMonth: true,
		changeYear: true,
        todayBtn: "linked",
        clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
		startDate: new Date(), // Disable past dates
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });
    var j = 1;
    $(".addNewRow").on("click", function (){
    	j++;
    	// onchange="functionModelChange('+j+')"
    	var rowHtml = '<div class="row col-md-12" id="rowId_'+j+'" ><div class="col-md-2"><div class="form-group"><input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->id : '');?>" name="id[]"><select class="form-control m-input model-id" id="modelId_'+j+'"   name="mould_id[]" onchange="functionClear('+j+')" ><option value="">Select Model</option><?php if(!empty($mould_list)) : ?><?php foreach ($mould_list as $key => $value) : ?><?php  ?><option value="<?=$value->mould_id;?>" ><?=($value->mould_id);?></option><?php endforeach; ?><?php endif; ?></select></div></div><div class="col-md-2"><input type="number" class="form-control m-input" min="0" name="total_plan_production[]"  id="totalProduction_'+j+'" onmouseup="functionClear('+j+')" onkeyup="functionClear('+j+')"  value="0"  /></div><div class="col-md-2"><div class="input-group date datefilter" id="datefilter"><input type="text" name="start_date[]" onmouseup="functionClear('+j+')" onkeyup="functionClear('+j+')" class="form-control m-input startDate_'+j+'" value="<?=date('d-m-Y');?>" readonly  placeholder="DD-MM-YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2" style="display:flex;"><div class="form-group"><input class="form-control m-input start_time startTime_'+j+'" id="start_time" type="text" onmouseup="functionClear('+j+')" onkeyup="functionClear('+j+')" value="" name="start_time[]" required="" placeholder="00:00:00" ></div><a href="javascript:void(0)" onclick="functionModelChange('+j+')" class="mt-1 ml-1" title="Click here to Calculate End Date and Time" ><i class="fa fa-calculator" style="font-size:30px;"></i></a></div><div class="col-md-2"><div class="input-group date"><input type="text" name="end_date[]" class="dateEnd form-control m-input endDate_'+j+'" value="<?=date('d-m-Y');?>" readonly  placeholder="DD-MM-YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2"><div class="form-group" style="display: flex;" ><input class="timeEnd form-control m-input endTime_'+j+'" type="text" value="" name="end_time[]" required="" placeholder="00:00:00" readonly ><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('+j+')" data-id="" data-rel="checkboxOptionTable"></i></div></div></div>';
    	$(".boxList").append(rowHtml);
    	$(".model-id").select2({placeholder:'Select Model'});
    	$('.start_time').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false,defaultTime: '11',});
    	$('.datefilter').datepicker({
	        format: 'dd-mm-yyyy',
	    	changeMonth: true,
			changeYear: true,
	        todayBtn: "linked",
	        clearBtn: true,
	        todayHighlight: true,
	        orientation: "bottom left",
			startDate: new Date(), // Disable past dates
	        templates: {
	            leftArrow: '<i class="la la-angle-left"></i>',
	            rightArrow: '<i class="la la-angle-right"></i>'
	        }
	    });
    });
    function functionDeleteRow(deleteId = "1"){
    	var id = $(this).attr("data-id");
    	var divRow = "#rowId_"+deleteId;
        if(typeof id !='undefined' && id != ''){
        	var confirm_action = confirm("Are you sure to delete!");
	        if (confirm_action == true) {
				$(divRow).remove();
				return true;
	        }else{
	        	return false;
	        }
        }else{
        	$(divRow).remove();
        }
    }
    function getQtyFieldAnchor($field) {
        if ($field.hasClass('model-id')) {
            var $s2 = $field.next('.select2');
            if ($s2.length) return $s2;
        }
        var $grp = $field.closest('.input-group');
        if ($grp.length) return $grp;
        return $field;
    }

    function clearQtyFieldError($field) {
        if (!$field || !$field.length) return;
        var $anchor = getQtyFieldAnchor($field);
        $field.removeClass('is-invalid');
        $anchor.removeClass('is-invalid');
        if ($field.hasClass('model-id')) {
            $field.next('.select2').removeClass('is-invalid');
        }
        $anchor.closest('td').find('.qty-field-error').remove();
    }

    function showQtyFieldError($field, message) {
        if (!$field || !$field.length) return;
        clearQtyFieldError($field);
        var $anchor = getQtyFieldAnchor($field);
        $field.addClass('is-invalid');
        $anchor.addClass('is-invalid');
        if ($field.hasClass('model-id')) {
            $field.next('.select2').addClass('is-invalid');
        }
        $anchor.after('<span class="qty-field-error">' + message + '</span>');
    }

    function validateModelField($model, showError) {
        var val = $.trim($model.val());
        if (!val) {
            if (showError) showQtyFieldError($model, "Please select a model.");
            return false;
        }
        clearQtyFieldError($model);
        return true;
    }

    function validateProductionField($prod, showError) {
        var val = $.trim($prod.val());
        if (!val) {
            if (showError) showQtyFieldError($prod, "Please enter total planned production.");
            return false;
        }
        var num = Number(val);
        if (isNaN(num) || num <= 0) {
            if (showError) showQtyFieldError($prod, "Total planned production must be greater than 0.");
            return false;
        }
        clearQtyFieldError($prod);
        return true;
    }

    function validateStartDateField($startDate, showError) {
        var val = $.trim($startDate.val());
        if (!val) {
            if (showError) showQtyFieldError($startDate, "Please select start date.");
            return false;
        }
        var mDate = moment(val, ['DD-MM-YYYY', 'DD/MM/YYYY']);
        if (!mDate.isValid()) {
            if (showError) showQtyFieldError($startDate, "Please enter a valid date (DD-MM-YYYY).");
            return false;
        }
        var today = moment().startOf('day');
        if (mDate.isBefore(today)) {
            if (showError) showQtyFieldError($startDate, "Start date cannot be in the past.");
            return false;
        }
        clearQtyFieldError($startDate);
        return true;
    }

    function normalizeQtyClockTime(value) {
        var trimmed = $.trim(value);
        var parts = trimmed.split(':');
        if (parts.length < 2 || parts.length > 3) {
            return trimmed;
        }
        var hour = parseInt(parts[0], 10);
        var minute = parseInt(parts[1], 10);
        var second = parts.length === 3 ? parseInt(parts[2], 10) : 0;
        if (isNaN(hour) || hour < 0 || hour > 23 || isNaN(minute) || minute < 0 || minute > 59) {
            return trimmed;
        }
        if (parts.length === 3 && (isNaN(second) || second < 0 || second > 59)) {
            return trimmed;
        }
        var hh = (hour < 10 ? '0' : '') + hour;
        var mm = (minute < 10 ? '0' : '') + minute;
        var ss = (second < 10 ? '0' : '') + second;
        return hh + ':' + mm + ':' + ss;
    }

    function validateStartTimeField($startTime, $startDate, showError) {
        var rawTime = $.trim($startTime.val());
        var timeVal = normalizeQtyClockTime(rawTime);
        if (timeVal !== rawTime) {
            $startTime.val(timeVal);
        }
        if (!timeVal) {
            if (showError) showQtyFieldError($startTime, "Please enter start time.");
            return false;
        }
        var timeRegex = /^([01]\d|2[0-3]):([0-5]\d)(:([0-5]\d))?$/;
        if (!timeRegex.test(timeVal)) {
            if (showError) showQtyFieldError($startTime, "Please enter a valid time (HH:mm:ss).");
            return false;
        }
        var dateVal = $.trim($startDate.val());
        if (dateVal) {
            var startDateTime = moment(dateVal + ' ' + timeVal, ['DD-MM-YYYY HH:mm:ss', 'DD-MM-YYYY HH:mm', 'DD/MM/YYYY HH:mm:ss']);
            if (startDateTime.isValid() && startDateTime.isBefore(moment())) {
                if (showError) showQtyFieldError($startTime, "Start time cannot be less than current time.");
                return false;
            }
        }
        clearQtyFieldError($startTime);
        return true;
    }

    function validateMultiplierField($multiplier, $model, showError) {
        var val = $.trim($multiplier.val());
        if (!val) {
            if (showError) showQtyFieldError($multiplier, "Please enter active multiplier.");
            return false;
        }
        var num = Number(val);
        if (isNaN(num) || num <= 0) {
            if (showError) showQtyFieldError($multiplier, "Active multiplier must be greater than 0.");
            return false;
        }
        var maxCavities = parseInt($model.find("option:selected").attr('data-id'), 10) || 0;
        if (maxCavities > 0 && num > maxCavities) {
            if (showError) showQtyFieldError($multiplier, "Active multiplier cannot be greater than multiplier (" + maxCavities + ").");
            return false;
        }
        clearQtyFieldError($multiplier);
        return true;
    }

    function validateEndDateField($endDate, $startDate, showError) {
        var endVal = $.trim($endDate.val());
        if (!endVal) {
            if (showError) showQtyFieldError($endDate, "Please click Calculate to determine end date.");
            return false;
        }
        var startVal = $.trim($startDate.val());
        if (startVal) {
            var mEnd = moment(endVal, ['DD-MM-YYYY', 'DD/MM/YYYY']);
            var mStart = moment(startVal, ['DD-MM-YYYY', 'DD/MM/YYYY']);
            if (mEnd.isValid() && mStart.isValid() && mEnd.isBefore(mStart, 'day')) {
                if (showError) showQtyFieldError($endDate, "End date cannot be earlier than start date.");
                return false;
            }
        }
        clearQtyFieldError($endDate);
        return true;
    }

    function validateEndTimeField($endTime, $endDate, $startTime, $startDate, showError) {
        var endVal = $.trim($endTime.val());
        if (!endVal) {
            if (showError) showQtyFieldError($endTime, "Please click Calculate to determine end time.");
            return false;
        }
        var endDateVal = $.trim($endDate.val());
        var startDateVal = $.trim($startDate.val());
        var startTimeVal = $.trim($startTime.val());

        if (endDateVal && startDateVal && startTimeVal) {
            var startDateTime = moment(startDateVal + ' ' + startTimeVal, ['DD-MM-YYYY HH:mm:ss', 'DD-MM-YYYY HH:mm', 'DD/MM/YYYY HH:mm:ss']);
            var endDateTime = moment(endDateVal + ' ' + endVal, ['DD-MM-YYYY HH:mm:ss', 'DD-MM-YYYY HH:mm', 'DD/MM/YYYY HH:mm:ss']);
            if (startDateTime.isValid() && endDateTime.isValid() && !endDateTime.isAfter(startDateTime)) {
                if (showError) showQtyFieldError($endTime, "End date and time must be greater than start date and time.");
                return false;
            }
        }
        clearQtyFieldError($endTime);
        return true;
    }

    function validateRow($tr, showError) {
        var $model = $tr.find('.model-id');
        var $prod = $tr.find('input[name="total_plan_production[]"]');
        var $startDate = $tr.find('input[name="start_date[]"]');
        var $startTime = $tr.find('input[name="start_time[]"]');
        var $multiplier = $tr.find('input[name="active_multipler[]"]');
        var $endDate = $tr.find('input[name="end_date[]"]');
        var $endTime = $tr.find('input[name="end_time[]"]');

        var isValid = true;
        var $firstInvalid = null;

        if (!validateModelField($model, showError)) {
            isValid = false;
            if (!$firstInvalid) $firstInvalid = $model;
        }
        if (!validateProductionField($prod, showError)) {
            isValid = false;
            if (!$firstInvalid) $firstInvalid = $prod;
        }
        if (!validateStartDateField($startDate, showError)) {
            isValid = false;
            if (!$firstInvalid) $firstInvalid = $startDate;
        }
        if (!validateStartTimeField($startTime, $startDate, showError)) {
            isValid = false;
            if (!$firstInvalid) $firstInvalid = $startTime;
        }
        if (!validateMultiplierField($multiplier, $model, showError)) {
            isValid = false;
            if (!$firstInvalid) $firstInvalid = $multiplier;
        }
        if (!validateEndDateField($endDate, $startDate, showError)) {
            isValid = false;
            if (!$firstInvalid) $firstInvalid = $endDate;
        }
        if (!validateEndTimeField($endTime, $endDate, $startTime, $startDate, showError)) {
            isValid = false;
            if (!$firstInvalid) $firstInvalid = $endTime;
        }

        return { isValid: isValid, firstInvalid: $firstInvalid };
    }

    var called_count = 0;
    function functionModelChange(indexID = '1'){
    	var startTime = ".startTime_"+indexID;
    	var startDate = ".startDate_"+indexID;
    	
    	var endTime = ".endTime_"+indexID;
    	var endDate = ".endDate_"+indexID;

    	var modelSelected = "#modelId_"+indexID;
    	var productionPlan = "#totalProduction_"+indexID;
    	var active_multipler_id = "#active_multipler_"+indexID;

    	var $model = $(modelSelected);
    	var $prod = $(productionPlan);
    	var $startDate = $(startDate);
    	var $startTime = $(startTime);
    	var $multiplier = $(active_multipler_id);

    	// Validate prerequisite fields before calculating
    	var canCalculate = true;
    	var $firstInvalid = null;

    	if (!validateModelField($model, true)) {
    		canCalculate = false;
    		if (!$firstInvalid) $firstInvalid = $model;
    	}
    	if (!validateProductionField($prod, true)) {
    		canCalculate = false;
    		if (!$firstInvalid) $firstInvalid = $prod;
    	}
    	if (!validateStartDateField($startDate, true)) {
    		canCalculate = false;
    		if (!$firstInvalid) $firstInvalid = $startDate;
    	}
    	if (!validateStartTimeField($startTime, $startDate, true)) {
    		canCalculate = false;
    		if (!$firstInvalid) $firstInvalid = $startTime;
    	}
    	if (!validateMultiplierField($multiplier, $model, true)) {
    		canCalculate = false;
    		if (!$firstInvalid) $firstInvalid = $multiplier;
    	}

    	if (!canCalculate) {
    		if ($firstInvalid) {
    			if ($firstInvalid.hasClass('model-id')) {
    				$firstInvalid.select2('open');
    			} else {
    				$firstInvalid.focus();
    			}
    		}
    		return false;
    	}

    	var planProductionVal = $prod.val();
    	var model_id = $model.find("option:selected").val();
    	var active_multipler_val = $multiplier.val();

    	var planned_weight = ".planned_weight_"+indexID;
    	var planned_energy = ".planned_energy_"+indexID;

    	var start_time = $startTime.val();
    	var start_date = moment($startDate.val(), ['DD-MM-YYYY', 'DD/MM/YYYY']).format('MM/DD/YYYY');
    	var resource_id = "<?=$location_id;?>";

    	if(called_count == 0){
    		called_count = 1;
    		$.ajax({
    			url : site_url+"admin/settings/digital_twin/DigitaltwinController/check_time",
	            type : 'GET',
	            data : {resource_id:resource_id,start_time:start_time,start_date:start_date,model_id:model_id,planProductionVal:planProductionVal},
	            cache: false,
	            timeout: 20000,
	            success : function(response_data) {    
                	var response_data = JSON.parse(response_data); 
                	if(response_data.status == 'error'){
                		called_count = 0;
                		showQtyFieldError($startTime, response_data.error_message);
                		alert(response_data.error_message);
                	}
                	else
                	{
                		$(planned_weight).val(response_data.production_weight);
                		$(planned_energy).val(response_data.production_energy);
                		$.ajax({
				            url : site_url+"admin/settings/digital_twin/DigitaltwinController/calculateendDate",
				            type : 'GET',
				            data : {resource_id:resource_id,model_id:model_id,start_time:start_time,start_date:start_date,planProductionVal:planProductionVal,active_multipler_val:active_multipler_val},
				            cache: false,
				            timeout: 20000,
				            success : function(response) { 
				            	var dataGet = JSON.parse(response);  
								called_count = 0;
								if(dataGet.status == 'error'){
									showQtyFieldError($startTime, dataGet.error_message);
									alert(dataGet.error_message);
								}else{
									if(dataGet.newtime != ''){
										$(startTime).val(dataGet.newtime);
										clearQtyFieldError($(startTime));
									}
									$("#total_npa").val(dataGet.total_allnpa);
									if(response && response !='' && response !='false'){
										var timestamp = dataGet.end_date;
										$(endDate).val(moment(timestamp).format('DD-MM-YYYY'));
										$(endTime).val(moment(timestamp).format('HH:mm:ss'));
										clearQtyFieldError($(endDate));
										clearQtyFieldError($(endTime));
									}
								}
				            },
				            error : function(request,error)
				            {
				            	called_count = 0;
				                $("#loading_ajax").hide();
				                return;
				            }
				        });
                	}
                },
                error : function(request, error) {
                	called_count = 0;
                }
            });
	    }
    }

    function functionClear(indexID){
    	var endTime = ".endTime_"+indexID;
    	var endDate = ".endDate_"+indexID;
    	$(endTime).val('');
    	$(endDate).val('');
    	$(".planned_weight_"+indexID).val('');
    	$(".planned_energy_"+indexID).val('');
    }

    $(document).on("click", ".status_btn", function(e, state){
    	var status = e.target.checked;
    	var planned_id = $(this).attr('rel');
    	status = status == true ? 'Active' : 'InActive';
		$("#stText").text(status);
		$("#plan_id_input").val(planned_id);
		$("#status_input").val(status);
		$('#planned-status-model').modal('toggle');
		return false;
    	// alert(status);
    	// if(confirm("Are you sure want to "+status+"?")){
        //     $.ajax({
        //         type: 'get',
        //         url: site_url+'admin/settings/digital_twin/DigitaltwinController/changePlanStatus',
        //         data:{status:status,planned_id:planned_id},   
        //         success:function(res){
        //         	var response = JSON.parse(res);
        //         	if(response == "success"){
        //         		$("#stoppedId_"+planned_id).html('<label class="" style="color:red;">Stopped</label>');
        //         		// alert(response);
        //         	}
        //         }
        //     });
        // }else{
        //     if(status == true){
        //         $(this).prop( "checked", false ).change();
        //     }else{
        //         $(this).prop( "checked", true ).change();
        //     }
        // }

    });

	$(document).on("click", ".plan_stopped", function(){
		var remark = $(this).attr('rel');
		var stopTime = $(this).attr('rel_time');
		$("#remark-lb").val(remark);
		$(".stopedTime").val(stopTime);
		// $(".stopedTime").val(moment(stopTime).format('DD-MM-YYYY HH:mm:ss'));
		// $(".stopedTime").val(moment(stopTime).format('HH:mm:ss'));
		$('#planned-stopped-remakr-model').modal('toggle');
		// alert(remark);
	});

    $(".extend_plan_btn").on("click", function(){
    	var planned_id = $(this).attr('rel');
		var end_time = $(this).data('id1');
		var end_date = $(this).attr('rel1');
		// alert(end_date);
    	$("#planning_id").val(planned_id);
		$(".plan_end_date").val(end_date);
		$(".plan_end_time").val(end_time);
    	$('#planned-extend-model').modal('toggle');
    });

	$(".extended_plan_show").on("click", function(){
        var planned_id = $(this).attr('rel');
        var end_time = $(this).data('id1');
        var end_date = $(this).attr('rel1');
        // alert(end_date);
        //$("#planning_id").val(planned_id);
        $(".extended_date").val(end_date);
        $(".extended_time").val(end_time);
        $('#planned-extended-show-model').modal('toggle');
    });

	$(document).on("change", ".model-id", function(){
		var $tr = $(this).closest('tr');
		var active_multipler = $(this).find("option:selected").attr('rel');
		var multipler_current = $(this).find("option:selected").attr('data-id');
		
		if(active_multipler){
			$tr.find('input[name="active_multipler[]"]').val(active_multipler);
			clearQtyFieldError($tr.find('input[name="active_multipler[]"]'));
		}
		if($(this).val()){
			clearQtyFieldError($(this));
		}
	});

	// Active multiplier validation & real-time events
	$(document).ready(function() {
		$(document).on('input change', '#active_multipler_1, input[name="active_multipler[]"]', function() {
			var $tr = $(this).closest('tr');
			var $model = $tr.find('.model-id');
			var multipler_current = parseInt($model.find("option:selected").attr('data-id'), 10) || 0;
			var active_multipler = parseInt($(this).val(), 10) || 0;

			if(multipler_current > 0 && active_multipler > multipler_current){
				showQtyFieldError($(this), "Active multiplier cannot be greater than multiplier (" + multipler_current + ").");
			} else if($(this).val() !== '' && active_multipler <= 0){
				showQtyFieldError($(this), "Active multiplier must be greater than 0.");
			} else if(active_multipler > 0){
				clearQtyFieldError($(this));
			}
		});

		$(document).on('input keyup change', 'input[name="total_plan_production[]"]', function() {
			var val = $.trim($(this).val());
			if(val && !isNaN(val) && Number(val) > 0){
				clearQtyFieldError($(this));
			}
		});

		$('#datefilter').on('changeDate change', function() {
			var $tr = $(this).closest('tr');
			var $sDate = $(this).find('input[name="start_date[]"]');
			var val = $.trim($sDate.val());
			if(val){
				var mDate = moment(val, ['DD-MM-YYYY', 'DD/MM/YYYY']);
				if(mDate.isValid() && !mDate.isBefore(moment().startOf('day'))){
					clearQtyFieldError($sDate);
				}
			}
			var $sTime = $tr.find('input[name="start_time[]"]');
			if($.trim($sTime.val())){
				validateStartTimeField($sTime, $sDate, false);
			}
		});

		$(document).on('input change changeTime.timepicker', '#start_time, input[name="start_time[]"]', function() {
			var $tr = $(this).closest('tr');
			var $sDate = $tr.find('input[name="start_date[]"]');
			validateStartTimeField($(this), $sDate, false);
		});

		// Quantity Based Production Planning Form Submission Validation
		$('#quantityProductionForm').on('submit', function (e) {
			var allValid = true;
			var $globalFirstInvalid = null;

			$('#sample_2 tbody tr').each(function () {
				var res = validateRow($(this), true);
				if (!res.isValid) {
					allValid = false;
					if (!$globalFirstInvalid) {
						$globalFirstInvalid = res.firstInvalid;
					}
				}
			});

			if (!allValid) {
				e.preventDefault();
				e.stopPropagation();
				if ($globalFirstInvalid) {
					if ($globalFirstInvalid.hasClass('model-id')) {
						$globalFirstInvalid.select2('open');
					} else {
						$globalFirstInvalid.focus();
					}
				}
				return false;
			}
		});
	});
	// end

	// @Nilesh@06082025## view detail button click model not showing bugs resolved in amber
	$("#sample_1").on("click", ".viewDetailBtn", function(){

		var plan_id = $(this).attr('rel');
		// alert(plan_id);

		var active_multipler = $(this).attr('rel_am');
		var total_plan_production = $(this).attr('rel_tpp');
		var planned_production_sec = $(this).attr('rel_pps');
		var production_weight = $(this).attr('rel_ppw');
		var production_weight_min = $(this).attr('rel_pwm');
		var production_energy = $(this).attr('rel_pe');
		var total_available_min = $(this).attr('rel_tam');
		var plan_npa = $(this).attr('rel_pn');

		$(".active_multipler").text(active_multipler);
		$(".total_plan_production").text(total_plan_production);
		$(".planned_production_sec").text(planned_production_sec);
		$(".production_weight").text(production_weight);
		$(".production_weight_min").text(production_weight_min);
		$(".production_energy").text(production_energy);
		$(".total_available_min").text(total_available_min);
		$(".plan_npa").text(plan_npa);
    	$('#viewDetailModel').modal('toggle');

		if(plan_id){
			$.ajax({
				type: 'get',
				url: site_url+'admin/settings/digital_twin/DigitaltwinController/get_plan_extended_data',
				data:{plan_id:plan_id},   
				success:function(res){
					$(".extend_data_div").html(res);
					// var response = JSON.parse(res);
					// console.log(response);
				}
			});
		}

		
	});
	// end

</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
