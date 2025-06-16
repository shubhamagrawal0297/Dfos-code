<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	.timePlan{
		background-color: #F8FAFC !important;
		/*display: none;*/
	}
	div.colwith{
		max-width: 12% !important;
		padding-right: 4px;
    	padding-left: 4px;
	}
	.datepicker table tr td.disabled{
		background-color: #F8FAFC !important;
	}
	.datepicker{
		z-index: 100000 !important;
	}
	#sample_1 th:nth-child(3), #sample_1 th:nth-child(4), #sample_1 th:nth-child(10), #sample_1 th:nth-child(17) { min-width: 140px; }
	#sample_1 th:nth-child(2), #sample_1 th:nth-child(6), #sample_1 th:nth-child(8), #sample_1 th:nth-child(16), #sample_1 th:nth-child(13),#sample_1 th:nth-child(14), #sample_1 th:nth-child(15) { min-width: 75px; }
	div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table#sample_1.dataTable.no-footer { border-bottom: none !important;}
	#sample_2_wrapper { margin-top: 0;}
	#sample_1 > thead, #sample_2 > thead{ background-color: #fff;}
	#sample_2 th:nth-child(3), #sample_2 th:nth-child(2) { min-width: 150px; }
	#sample_2 th:nth-child(8) { min-width: 100px; }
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
					<h3 class="m-portlet__head-text"><?=$locations ? $locations->location_name : '';?> / Shift Based Production Planning Add</h3>
					<!-- <i class="fa fa-calculator" id="getPlan" onclick="functionModelChange('1')" style="font-size: 30px;color: #555696;margin-top: 3px;cursor: pointer;" title="Get Plan Production" ></i> -->
					<a href="javascript:void(0)" id="getPlan" onclick="functionModelChange('1')" title="Get Plan Production" class="btn btn-white hidden" style="position: absolute; right: 38px; margin-top:-7px; background-color: #F8FAFC"><img src="<?=site_url();?>assets/image_used/calculator.svg" width="16px" style="margin-right: 8px;">Calculate</a>
				</div>
			</div>
		</div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			<form class="m-login__form m-form" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/planProductionStore');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
				<input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
				<input type="hidden" name="location_id" value="<?=$location_id;?>">
				<input type="hidden" name="plan_production_type" value="shift">
				<!-- <input type="hidden" name="total_npa" id="npaCount_1" value="0"> -->
				<div class="m-portlet__body">
					<table id="sample_2" class="table table-bordered resourceTbl" style="width:100%;">
						<thead>
							<tr>
								<th>Plan Date</th>
								<th>Model</th>
								<th>Shift</th>
								<th>Start Date</th>
								<th>Start Time</th>
								<th>End Date</th>
								<th>End Time</th>
								<th>Total Planned Production</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<tr id="rowId_1">
								<td>
									<div class="input-group date">
										<input class="form-control m-input plandate plantdate_1" id="plandate" type="text" value="<?=(!empty($edit_data) && $edit_data->plan_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->plan_date)) : date('d-m-Y'));?>" name="plandate[]" placeholder="DD-MM-YYYY" readonly >
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<select class="form-control model-id m-input" id="modelId_1" onchange="functionModelChange('1')" name="mould_id[]">
										<option value="">Select Model</option>
										<?php if(!empty($mould_list)) : ?>
											<?php foreach ($mould_list as $key => $value) : ?>
												<option value="<?=$value->mould_id;?>" <?=(!empty($edit_data) && $edit_data->mould_id == $value->mould_id ? 'selected' : '');?>><?=$value->mould_name;?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</td>
								<td>
									<select class="form-control m-input shiftSelect" onchange="functionShiftUpdate('1')" id="shiftid_1" name="shift_id[]" required >
										<option value="">All Shift</option>
										<?php if(!empty($shift_list)) : ?>
											<?php foreach ($shift_list as $skey => $svalue) : ?>
												<option value="<?=$svalue->shift_id;?>" <?=(!empty($edit_data) && $edit_data->shift_id == $svalue->shift_id ? 'selected' : '');?>><?=$svalue->shift_name;?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</td>
								<td>
									<div class='input-group date' id='datefilter'>
										<input type='text' name="start_date[]" class="form-control m-input startDate_1" value="<?=(!empty($edit_data) && $edit_data->start_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->start_date)) : date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY" data-date-format="DD-MM-YYYY"/>
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<div class="">
										<input class="form-control m-input startTime_1" onchange="functionCheckStartDate('1')" id="start_time" type="text" value="<?=(!empty($edit_data) ? $edit_data->start_time : '');?>" name="start_time[]" required="" placeholder="00:00:00" >
									</div>
								</td>
								<td>
									<div class='input-group date datefilter1' id="datefilter1">
										<input type='text' name="end_date[]" class="dateEnd form-control m-input endDate_1" value="<?=(!empty($edit_data) && $edit_data->end_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->end_date)) : date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY" data-date-format="dd-mm-yyyy"/>
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<div class="">
										<input class="form-control m-input endTime_1" onchange="functionCheckEndTime('1')" id="end_time" type="text" value="<?=(!empty($edit_data) ? $edit_data->end_time : '');?>" name="end_time[]" placeholder="00:00:00" required="" >
									</div>
								</td>
								<td>
									<input type="hidden" name="total_npa[]" value="0" id="npaCount_1">
									<input type='number' class="form-control m-input timePlan" name="total_plan_production[]" id="totalProduction_1" value="<?=(!empty($edit_data) ? $edit_data->total_plan_production : '');?>" readonly required />
								</td>
								<td align="center">
									<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="unitkpideleterow" onclick="functionDeleteRow('1')" data-id="" data-rel="checkboxOptionTable">
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
								<button type="button" class="btn btn-add addNewRow" id="btnAddUser" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/production/shift/wise/add/');?><?=$location_id;?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<table id="sample_1" class="table-bordered display table-responsive" style="width:100%">
				<thead>
					<tr> 
						<th>Sr.No</th>
						<th>Plan Date</th>
						<th title="Field #3">Resource</th>
						<th title="Field #2">Model Name</th>
						<th>QR Code</th>
						<!-- <th>Shift</th>
						<th>Planned production</th>
						<th>Planned Production / Sec</th>
						<th>Production Weight (In Gram)</th>
						<th>Production Weight (gm/min)</th>
						<th>NPA</th>
						<th>Total Available Min</th> -->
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
					<?php if(!empty($plan_list)) { 
						$i = 0; ?>
						<?php foreach ($plan_list as $key => $row) {
							$shift_id = $row->shift_id ?? 0;
							$shift_data = "";
							if($shift_id > 0){
								$shift_data = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$row->shift_id);
							}
							$moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$row->mould_id);
							$qr_code = "";
							if($moulddata->model_qrcode && file_exists(QR_CODE_PATH."models/".$moulddata->model_qrcode)){
								$qr_code = site_url().QR_CODE_PATH."models/".$moulddata->model_qrcode;
							}
							$cavity_weight = $moulddata->cavity_weight ?? 0;
							$ideal_cycle_time = !empty($moulddata) ? round($moulddata->ideal_cycle_time / 60000,2) : 1;
							$active_cavities = !empty($moulddata) ? $moulddata->active_cavities : 1;
							$total_minutes_active = 1;
							// $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($row->mould_id,$row->start_time,$row->start_date,$row->end_time,$row->end_date,$this->company_id);

							$start_time = !empty($row->start_time) ? $row->start_time :'00:00:00';
							$end_time = !empty($row->end_time) ? $row->end_time :'00:00:00';
							$total_p_prod = $row->total_plan_production ?? 0;

							$to_time = strtotime($row->end_date.' '.$end_time);
                			$from_time = strtotime($row->start_date.' '.$start_time);
                			$minutesDiff = round(abs($to_time - $from_time) / 60);
                			$tt_prod = 0;
                			
                			$tt_prod = round(($row->total_plan_production / $total_minutes_active) / 60,2);
                			$total_available_min = $minutesDiff - $row->plan_npa;

                			$total_acutalProd = round(($total_minutes_active / $ideal_cycle_time) * $active_cavities); 
                			$production_weight = 0;
                			if($cavity_weight > 0){
                				$production_weight = round($row->total_plan_production * $cavity_weight,7);
                			}
                			$check_plan_exteded = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_log","planning_id",$row->id);
							$plan_status = $this->SitefunctionIot->get_plan_status($location_id,$row->id);
							$i++;
							?>
							<tr>
								<td><?=$i;?></td>
								<td><?=$row->plan_date;?></td>
								<td><?=(!empty($locations) ? $locations->location_name : '');?></td>
								<td><?=(!empty($moulddata) ? $moulddata->mould_name : '');?></td>
								<td>
								<?php if($qr_code != "") : ?>
									<a href="<?=$qr_code;?>" class=" ml-2" target="_blank" style="padding: 15px 10px 12px 10px;"><img src="<?=$qr_code;?>" width="30"></a>
								<?php endif; ?>
								</td>
								<!-- <td><?=(!empty($shift_data) ? $shift_data->shift_name : '');?></td>
								<td><?=$row->total_plan_production;?></td>
								<td><?=$tt_prod;?></td>
								<td><?=!empty($production_weight) ? $production_weight : 0;?></td>
								<td><?=!empty($production_weight) ? round($production_weight / $minutesDiff,7) : 0;?></td>
								<td><?=$row->plan_npa;?></td>
								<td><?=$total_available_min;?></td> -->
								<td><?=date('d-m-Y',strtotime($row->start_date));?></td>
								<td><?=$row->start_time;?></td>
								<td><?=date('d-m-Y',strtotime($row->end_date));?></td>
								<td><?=$row->end_time;?></td>
								<td><?=date('d-m-Y H:i:s',strtotime($row->created_at));?></td>
								<td>
									<button type="button" 
									class="btn btn-status viewDetailBtn" 
									rel_sn="<?=(!empty($shift_data) ? $shift_data->shift_name : '');?>"
									rel_tpp="<?=$row->total_plan_production;?>"
									rel_pps="<?=$tt_prod;?>"
									rel_ppw="<?=!empty($production_weight) ? $production_weight : 0;?>"
									rel_pwm="<?=!empty($production_weight) ? round($production_weight / $minutesDiff ,7) : 0;?>"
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
										<button type="button" <?php if(!empty($row->remark) && $row->remark != "") : ?> title="<?=$row->remark ?? '';?>" id="show-remark" rel="<?=$row->remark ?? '';?>" <?php endif;?> class="btn btn-status <?= (!empty($row->remark) && $row->remark != "") ? 'stopped-color' : ($row->planned_status == 'Planned' ? 'planned-color' : 'expired-color')  ?> "><?=$row->planned_status;?></button>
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
												<!-- <a class="btn action_btn extend_plan_btn ml-2" title="Extend Plan" rel="<?=$row->id;?>" rel1="<?=date('d-m-Y',strtotime($row->end_date));?>" data-id1="<?=$row->end_time;?>" ><img src="<?= site_url(); ?>assets/image_used/edit.svg" class="editIcon" title="Edit" /> Extend Plan</a> -->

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
													<!-- <a class="btn action_btn" href="<?=site_url('admin/settings/digital_twin/DigitaltwinController/deleteplanProduction/');?><?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteIcon" title="Delete"></a> -->
												<?php endif; ?>
											<?php endif; ?>
											<!-- @Nilesh@03042025##-plan status stopped delete button shows  -->
											<?php if($row->planned_status == 'Stopped' && $row->production_status != 1) : ?>
												<a class="dropdown-item plan_stopped" title="<?=$row->remark ?? '';?>" id="show-remark" rel_time="<?=date('d-m-Y H:i:s',strtotime($row->updated_at));?>" rel="<?=$row->remark ?? '';?>" ><img src="<?= site_url(); ?>assets/image_used/view.svg?>"> View Remark </a>

												<a class="dropdown-item" href="<?=site_url('admin/things-connect/machine/plan/delete/');?><?=$row->id;?>?location_id=<?=$location_id;?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
												<!-- <a href="<?=site_url('admin/things-connect/machine/plan/delete/');?><?=$row->id;?>?location_id=<?=$location_id;?>" title="Delete Plan" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteIcon control_icons" /></a> -->
											<?php endif; ?>
											<!-- end -->
                                        </div>
                                    </div>
								</td>
							</tr>
						<?php } ?>
					<?php } ?>
				</tbody>
			</table>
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
                	<input type="hidden" name="planning_id" id="planning_id" value="">
					<div class="m-portlet__body">
						<div class="row">
							<div class="col-md-12">
								<label for="remark">Plan end date</label>
								<div class="form-group input-group date" id="plan_start_date">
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
							</div>
						</div>
					</div>
				</div>
            </div>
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
								<th>Shift</th>
								<th>Planned production</th>
								<th>Planned Production / Sec</th>
								<th>Production Weight (In Gram)</th>
								<th>Production Weight (gm/min)</th>
								<th>NPA</th>
								<th>Total Available Min</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td class="shift_name"></td>
								<td class="total_plan_production"></td>
								<td class="total_plan_production_sec"></td>
								<td class="production_weight"></td>
								<td class="production_weight_min"></td>
								<td class="plan_npa"></td>
								<td class="total_available_min"></td>
							</tr>
						</tbody>
					</table>
				</div>
            </div>
        </div>
    </div>
</div>
<!-- -->

<?php $this->load->view("layout/footer");?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	
	$(".model-id").select2({placeholder:'Select Model'});
	$(".shiftSelect").select2({placeholder:'Select Model'});
	// window.onbeforeunload = function(e) {
	//   	return 'Dialog text here.';
	// };
    $('#sample_1').dataTable({
		"bSort":false,
        "ordering": false,
        order: [],
        dom: 'fBrtlip',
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
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#start_time').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    $('#end_time').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});

    $('#plandate').datepicker({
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
    $('#datefilter1').datepicker({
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
	$("#plan_end_time").timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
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
    	//var rowHtml = '<div class="row col-md-12" id="rowId_'+j+'" ><div class="col-md-2 colwith"><div class="input-group date datefilter1" id="plandate"><input type="text" name="plandate[]" class="form-control m-input plantdate_'+j+'" value="" readonly  placeholder="MM/DD/YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2 colwith"><div class="form-group"><input type="hidden" value="" name="id[]"><select class="form-control m-input model-id" id="modelId_'+j+'" name="mould_id[]" required ><option value="">Select Model</option><?php if(!empty($mould_list)) : ?><?php foreach ($mould_list as $key => $value) : ?><option value="<?=$value->mould_id;?>" ><?=$value->mould_name;?></option><?php endforeach; ?><?php endif; ?></select></div></div><div class="col-md-2 colwith"><div class="form-group"><select class="form-control m-input" id="shiftid_'+j+'" name="shift_id[]" onchange="functionShiftUpdate('+j+')" required><option value="">All Shift</option><?php if(!empty($shift_list)) : ?><?php foreach ($shift_list as $skey => $svalue) : ?><option value="<?=$svalue->shift_id;?>"><?=$svalue->shift_name;?></option><?php endforeach; ?><?php endif; ?></select></div></div><div class="col-md-2 colwith"><div class="input-group date datefilter" id="datefilter"><input type="text" name="start_date[]" class="form-control m-input startDate_'+j+'" value="" readonly  placeholder="DD-MM-YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2 colwith"><div class="form-group"><input class="form-control m-input start_time startTime_'+j+'" onchange="functionCheckStartDate('+j+')" id="start_time" type="text" value="" name="start_time[]" required="" placeholder="00:00:00" ></div></div><div class="col-md-2 colwith"><div class="input-group date datefilter1" id="datefilter1"><input type="text" name="end_date[]" class="form-control m-input endDate_'+j+'" value="" readonly  placeholder="DD-MM-YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2 colwith"><div class="form-group"  ><input class="form-control m-input end_time endTime_'+j+'" onchange="functionCheckEndTime('+j+')" id="end_time" type="text" value="" name="end_time[]" required="" placeholder="00:00:00" ></div></div><div class="col-md-2 colwith"><div class="form-group" style="display: flex;" ><input type="hidden" name="total_npa[]" value="0" id="npaCount_'+j+'"><i class="fa fa-calculator" id="getPlan" onclick="functionModelChange('+j+')" style="font-size: 30px;color: #555696;margin-top: 3px;cursor: pointer;" title="Get Plan Production" ></i><input type="number" class="form-control m-input timePlan" id="totalProduction_'+j+'" name="total_plan_production[]"  value="0"   placeholder="" required /><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('+j+')" data-id="" data-rel="checkboxOptionTable"></i></div></div></div>';
		var rowHtml = `<tr id="rowId_`+j+`">
								<td>
									<div class="input-group date datefilter1" id="plandate">
										<input class="form-control m-input plantdate_`+j+`" type="text" value="<?=(!empty($edit_data) && $edit_data->plan_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->plan_date)) : date('d-m-Y'));?>" name="plandate[]" placeholder="DD-MM-YYYY" readonly >
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<select class="form-control model-id m-input" id="modelId_`+j+`" onchange="functionModelChange(`+j+`)" name="mould_id[]">
										<option value="">Select Model</option>
										<?php if(!empty($mould_list)) : ?>
											<?php foreach ($mould_list as $key => $value) : ?>
												<option value="<?=$value->mould_id;?>" <?=(!empty($edit_data) && $edit_data->mould_id == $value->mould_id ? 'selected' : '');?>><?=$value->mould_name;?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</td>
								<td>
									<select class="form-control m-input shiftSelect" onchange="functionShiftUpdate(`+j+`)" id="shiftid_`+j+`" name="shift_id[]" required >
										<option value="">All Shift</option>
										<?php if(!empty($shift_list)) : ?>
											<?php foreach ($shift_list as $skey => $svalue) : ?>
												<option value="<?=$svalue->shift_id;?>" <?=(!empty($edit_data) && $edit_data->shift_id == $svalue->shift_id ? 'selected' : '');?>><?=$svalue->shift_name;?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</td>
								<td>
									<div class='input-group date datefilter' id='datefilter'>
										<input type='text' name="start_date[]" class="form-control m-input startDate_`+j+`" value="<?=(!empty($edit_data) && $edit_data->start_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->start_date)) : date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY" data-date-format="DD-MM-YYYY"/>
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<div class="">
										<input class="form-control m-input start_time startTime_`+j+`" onchange="functionCheckStartDate(`+j+`)" id="start_time" type="text" value="<?=(!empty($edit_data) ? $edit_data->start_time : '');?>" name="start_time[]" required="" placeholder="00:00:00" >
									</div>
								</td>
								<td>
									<div class='input-group date datefilter1' id='datefilter1'>
										<input type='text' name="end_date[]" class="dateEnd form-control m-input endDate_`+j+`" value="<?=(!empty($edit_data) && $edit_data->end_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->end_date)) : date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY" data-date-format="dd-mm-yyyy"/>
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<div class="">
										<input class="form-control m-input end_time endTime_`+j+`" onchange="functionCheckEndTime(`+j+`)" id="end_time" type="text" value="<?=(!empty($edit_data) ? $edit_data->end_time : '');?>" name="end_time[]" placeholder="00:00:00" required="" >
									</div>
								</td>
								<td>
									<input type="hidden" name="total_npa[]" value="0" id="npaCount_`+j+`">
									<input type='number' class="form-control m-input timePlan" name="total_plan_production[]" id="totalProduction_`+j+`" value="<?=(!empty($edit_data) ? $edit_data->total_plan_production : '');?>" readonly required />
								</td>
								<td align="center">
									<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="unitkpideleterow" onclick="functionDeleteRow(`+j+`)" data-id="" data-rel="checkboxOptionTable">
								</td>
							</tr>`;
    	$("#sample_2 > tbody").append(rowHtml);
    	$(".model-id").select2({placeholder:'Select Model'});
		$(".shiftSelect").select2({placeholder:'Select Shift'});
    	$('.start_time').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    	$('.end_time').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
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
    	$('.datefilter1').datepicker({
			startDate: new Date(),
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
    function functionShiftUpdate(indexID = '1'){
    	var startTime = ".startTime_"+indexID;
    	var startDateid = ".startDate_"+indexID;
    	var endTime = ".endTime_"+indexID;
    	var endDateid = ".endDate_"+indexID;
    	var shiftid = "#shiftid_"+indexID;
    	var plantDateid = ".plantdate_"+indexID;

    	var start_date = $(startDateid).val();
    	var shift_id = $(shiftid).find("option:selected").val();
    	var planValue = "#totalProduction_"+indexID;
    	$(planValue).val("");
    	var plant_date = $(plantDateid).val();
    	$(endDateid).datepicker("destroy");
		$(startDateid).datepicker("destroy");
		// alert(plant_date);
    	if(shift_id){
    		$.ajax({
    			url : site_url+"admin/settings/digital_twin/DigitaltwinController/get_date",
	            type : 'GET',
	            data : {shift_id:shift_id,start_date:start_date,plant_date:plant_date},
	            cache: false,
	            timeout: 20000,
	            success : function(objext) {
	            	var resultdata = JSON.parse(objext);  
	            	// console.log(resultdata);
	            	var start_time = resultdata.start_time;
	            	var end_time = resultdata.end_time;
	            	var shiftstartdate = resultdata.shiftstartdate;
	            	var shiftenddate = resultdata.shiftenddate;
	            	$(startTime).val(start_time);
	            	$(endTime).val(end_time);
	            	var mydate1 = new Date(shiftstartdate);
	            	var mydate2 = new Date(shiftenddate);

	            	$(startDateid).datepicker({
	            		format: 'dd-mm-yyyy',
					    changeMonth: true,
						changeYear: true,
	            		"setDate": moment(mydate1).format('DD-MM-YYYY'),
	            		todayHighlight: true,
	            		startDate: shiftstartdate,
	            		endDate: shiftenddate,
				        todayBtn: "linked",
				        clearBtn: true,
				        todayHighlight: true,
				        orientation: "bottom left",
				        templates: {
				            leftArrow: '<i class="la la-angle-left"></i>',
				            rightArrow: '<i class="la la-angle-right"></i>'
				        }
				    });
					$(endDateid).datepicker({
						format: 'dd-mm-yyyy',
					    changeMonth: true,
						changeYear: true,
						"setDate": moment(mydate2).format('DD-MM-YYYY'),
						todayHighlight: true,
	            		startDate: shiftstartdate,
	            		endDate: shiftenddate,
				        todayBtn: "linked",
				        clearBtn: true,
				        todayHighlight: true,
				        orientation: "bottom left",
				        templates: {
				            leftArrow: '<i class="la la-angle-left"></i>',
				            rightArrow: '<i class="la la-angle-right"></i>'
				        }
				    });

					console.log(moment(shiftstartdate).format('DD-MM-YYYY'));

				    $(startDateid).val(moment(shiftstartdate).format('DD-MM-YYYY'));
				    $(endDateid).val(moment(shiftenddate).format('DD-MM-YYYY'));
	            }
	        });
    	}else{
    		$(startDateid).val('');
	        $(endDateid).val('');
    		$(startTime).val('0:00:00');
	        $(endTime).val('0:00:00');
	        $(startDateid).datepicker({
	        	"setDate": new Date(),
		        'dateFormat': 'dd-mm-yy',
		        todayBtn: "linked",
		        clearBtn: true,
		        todayHighlight: true,
		        orientation: "bottom left",
		        templates: {
		            leftArrow: '<i class="la la-angle-left"></i>',
		            rightArrow: '<i class="la la-angle-right"></i>'
		        }
		    });
	    	$(endDateid).datepicker({
	    		"setDate": new Date(),
		        'dateFormat': 'dd-mm-yy',
		        todayBtn: "linked",
		        clearBtn: true,
		        todayHighlight: true,
		        orientation: "bottom left",
		        templates: {
		            leftArrow: '<i class="la la-angle-left"></i>',
		            rightArrow: '<i class="la la-angle-right"></i>'
		        }
		    });
    	}
    }
    function functionCheckStartDate(indexID = '1'){
    	var startDateid = ".startDate_"+indexID;
    	var startTimeid = ".startTime_"+indexID;
    	var shiftid = "#shiftid_"+indexID;

    	var start_date = $(startDateid).val();
    	var start_time = $(startTimeid).val();
    	var shift_id = $(shiftid).find("option:selected").val();
    	if(shift_id){
    		/*$.ajax({
    			url : site_url+"admin/settings/digital_twin/DigitaltwinController/checkStartTime",
	            type : 'GET',
	            data : {shift_id:shift_id,start_date:start_date,start_time:start_time},
	            cache: false,
	            timeout: 20000,
	            success : function(resultmessage) {
	            	if(resultmessage){
	            		alert(resultmessage);
	            		$(startTimeid).val('0:00:00');
	            	}
	            	// var resultmessage = JSON.parse(objext);  
	            }
	        });*/
    	}
    }
    function functionCheckEndTime(indexID = '1'){
    	var startDateid = ".startDate_"+indexID;
    	var startTimeid = ".startTime_"+indexID;
    	var endTimeid = ".endTime_"+indexID;
    	var endDateid = ".endDate_"+indexID;
    	var shiftid = "#shiftid_"+indexID;

    	var start_date = $(startDateid).val();
    	var start_time = $(startTimeid).val();
    	var end_date = $(endDateid).val();
    	var end_time = $(endTimeid).val();
    	var shift_id = $(shiftid).find("option:selected").val();

    	if(shift_id){
    		/*$.ajax({
    			url : site_url+"admin/settings/digital_twin/DigitaltwinController/checkEndTime",
	            type : 'GET',
	            data : {shift_id:shift_id,start_date:start_date,start_time:start_time,end_date:end_date,end_time:end_time},
	            cache: false,
	            timeout: 20000,
	            success : function(resultmessage) {
	            	if(resultmessage){
	            		alert(resultmessage);
	            		$(endTimeid).val('0:00:00');
	            	}
	            	// var resultmessage = JSON.parse(objext);  
	            }
	        });*/
    	}
    }
    var called_count = 0;
    function functionModelChange(indexID = '1'){
    	// alert("Alert checked.....");
    	var startTime = ".startTime_"+indexID;
    	var startDate = ".startDate_"+indexID;
    	var plantdate = ".plantdate_"+indexID;
    	var endTime = ".endTime_"+indexID;
    	var endDate = ".endDate_"+indexID;
    	var modelSelected = "#modelId_"+indexID;
    	var productionPlan = "#totalProduction_"+indexID;
		var npaCount = "#npaCount_"+indexID;
    	var shiftid = "#shiftid_"+indexID;
    	var model_id = $(modelSelected).find("option:selected").val();
    	var start_time = $(startTime).val();
    	var end_time = $(endTime).val();
    	var start_date = $(startDate).val();
    	var end_date = $(endDate).val();
    	var resource_id = "<?=$location_id;?>";
    	var plantdate = $(plantdate).val();
    	var shift_id = $(shiftid).find("option:selected").val();
    	var errorId = "#totalProduction_"+indexID+"-error";

    	if(!model_id){
    		alert("Please Select Model!");
    		return false;
    	}
    	if(start_time != '' && end_time != '' && start_date != '' && end_date != ''){
    		$.ajax({
    			url : site_url+"admin/settings/digital_twin/DigitaltwinController/checkTimeValidationShiftBase",
	            type : 'GET',
	            data : {resource_id:resource_id,shift_id:shift_id,start_time:start_time,start_date:start_date,end_time:end_time,end_date:end_date,plantdate:plantdate,planning_type:"timebase"},
	            cache: false,
	            timeout: 20000,
	            success : function(response_data) {    
	            	var response_data = JSON.parse(response_data);
                	if(response_data != 'false'){
                		alert(response_data);
                		$(startTime).val('0:00:00');
                		$(endDate).val('0:00:00');
                		$(startDate).val('');
	        			$(endDate).val('');
						$(startDate).datepicker("destroy");
                		$(endDate).datepicker("destroy");
                		$(startDate).datepicker({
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
				    	$(endDate).datepicker({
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
  					}else{
  						if(called_count == 0){
				    		called_count++;
					    	$.ajax({
					            url : site_url+"admin/settings/digital_twin/DigitaltwinController/getPlanProductionShiftWise",
					            type : 'GET',
					            data : {model_id:model_id,start_time:start_time,start_date:start_date,end_time:end_time,end_date:end_date},
					            cache: false,
					            timeout: 20000,
					            success : function(response) { 
					            	var plan_count = JSON.parse(response);  
					            	called_count = 0;   
					                if(plan_count.plan_production && plan_count.plan_production !='' && plan_count !='false'){
					                	// console.log(productionPlan);
					                	// console.log("plan production value = ".plan_count);
					                	$(productionPlan).val(plan_count.plan_production);
										$(npaCount).val(plan_count.npa_count);
					                	$(productionPlan).removeClass("error");
					                	$(errorId).hide();
					                }else{
					                	$(productionPlan).val("");
										$(npaCount).val("");
					                }
					            },
					            error : function(request,error)
					            {
					                $("#loading_ajax").hide();
					                return;
					            }
					        });
					    }
  					}
                }
    		});
    	}
    }
    $("#sample_1").on("click", ".status_btn", function(e, state){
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
	$("#sample_1").on("click", ".plan_stopped", function(){
		var remark = $(this).attr('rel');
		var stopTime = $(this).attr('rel_time');
		$("#remark-lb").val(remark);
		$(".stopedTime").val(stopTime);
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

	//@bhavesh@10062025 - view detail button click
	$(".viewDetailBtn").on("click", function(){
    	var shift_name = $(this).attr('rel_sn');
		var total_plan_production = $(this).attr('rel_tpp');
		var total_plan_production_sec = $(this).attr('rel_pps');
		var production_weight = $(this).attr('rel_ppw');
		var production_weight_min = $(this).attr('rel_pwm');
		var total_available_min = $(this).attr('rel_tam');
		var plan_npa = $(this).attr('rel_pn');

    	$(".shift_name").text(shift_name);
		$(".total_plan_production").text(total_plan_production);
		$(".total_plan_production_sec").text(total_plan_production_sec);
		$(".production_weight").text(production_weight);
		$(".production_weight_min").text(production_weight_min);
		$(".total_available_min").text(total_available_min);
		$(".plan_npa").text(plan_npa);
    	$('#viewDetailModel').modal('toggle');
    });
</script>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
