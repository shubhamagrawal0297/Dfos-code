<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	#sample_2_wrapper { margin-top: 0;}
	.timeEnd, .dateEnd, .confidence{
		background-color: #ebedf2 !important;
	}
	.datepicker-dropdown {
		z-index: 1051 !important;
	}
	.select2-dropdown {
	  z-index: 3;
	}

	.btn-success{
        background-color: #5670F1 !important;
        border-color: transparent !important;
    }
	.btn.btn-default{
        background: #F8FAFC !important;
        border-color: transparent !important;
    }
	.btn-secondary {
		margin-right: 12px !important;
		background-color: #F8FAFC !important;
		color: #6C7D91 !important;
	}
	.datepicker table tr td.disabled{
		background-color: #F8FAFC !important;
	}
</style>
<div class="m-content">
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @Nilesh -->
    <?php $this->load->view('settings/digital_twin/matrix/digital_twin_plan_submenu'); ?>
    <!-- End Sub header @Nilesh -->
	<!-- <div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                		<div class="m-portlet__head-title" style="width:100%;" >
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                            	<a class="btn btn-blueButton" href="<?=site_url('admin/line/model/plan/')?><?=$line_id?>">Model Planning</a>
                            	<?php if(!empty($production_type) && $production_type->production_planning_type == 'quantity') : ?>
                            		<a class="btn btn-success" href="<?=site_url('admin/line/quantity-base-plan/')?><?=$line_id?>">Quantity Based Production Planning</a>
                            	<?php endif; ?>
                            	
                            	<a style="float: right;" href="<?=site_url('admin/digital-twin-new/lines');?>" class="btn btn-blueButton "> Back</a>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</div> -->
	
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title" style="width:100%;">
					<h3 class="m-portlet__head-text">
						<span><?=$line_data ? $line_data->line_name : '';?> / Quantity Based Production Planning Add</span>
					</h3>
					<a href="javascript:void(0)" onclick="functionModelChange('1')" title="Click here to Calculate End Date and Time" class="btn btn-white hidden btn-calculate"><img src="<?=site_url();?>assets/image_used/calculator.svg" width="16px" style="margin-right: 8px;">Calculate</a>
					<!-- <a href="javascript:void(0)" onclick="functionModelChange('1')" class="btn btn-add hidden" title="Click here to Calculate End Date and Time" style="float: right; margin-top: 16px;" >Calculate</a> -->
					<!-- <button type="button"  class="btn btn-add   hidden addNewRow" style="float: right; margin-top: 16px;" onclick="functionModelChange('1')" ><img src="<?=site_url();?>assets/image_used/calculator.svg"  style="margin-right: 8px;">Calculate</button> -->
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<form class="m-login__form m-form" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/planProductionStoreLineWise');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<input type="hidden" name="line_id" value="<?=$line_id;?>">
				<input type="hidden" name="total_npa" id="total_npa" value="0">
				<input type="hidden" name="plan_production_type" value="quantity" >
				<div class="m-portlet__body">
					<table id="sample_2" class="table table-bordered  hidden" style="width:100%;">
						<thead>
							<tr>
								<th>Model/Product/SKU</th>
								<th>Total Planned Production</th>
								<th>Start Date</th>
								<th>Start Time</th>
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
									<select class="form-control m-input model-id" onchange="functionClear('1')" id="modelId_1"   name="mould_id[]" required >
										<option value="">Select Model</option>
										<?php if(!empty($mould_list)) : ?>
											<?php foreach ($mould_list as $key => $value) : ?>
												<option value="<?=$value->mould_id;?>" <?=(!empty($edit_data) && $edit_data->mould_id == $value->mould_id ? 'selected' : '');?>><?=$value->mould_name;?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</td>
								<td>
									<input type='number' class="form-control m-input" onmouseup="functionClear('1')" onkeyup="functionClear('1')" name="total_plan_production[]" id="totalProduction_1"  value="<?=(!empty($edit_data) ? $edit_data->total_plan_production : "");?>" required />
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
								<td style="display:inline-flex;">
									<div class="form-group">
										<!-- onchange="functionModelChange('1')"  -->
										<input class="form-control m-input startTime_1" id="start_time" type="text" value="<?=(!empty($edit_data) ? $edit_data->start_time : '');?>" name="start_time[]" onmouseup="functionClear('1')" onkeyup="functionClear('1')" name="start_time[]" required="" placeholder="00:00:00" >
									</div>
									<!-- <a href="javascript:void(0)" onclick="functionModelChange('1')" class=" ml-1 mt-1" title="Click here to Calculate End Date and Time" ><i class="fa fa-calculator" style="font-size:30px;" ></i></a> -->
									
								</td>
								<td>
									<div class='input-group date'>
										<input type='text' name="end_date[]" class="dateEnd form-control m-input endDate_1" value="<?=(!empty($edit_data) && $edit_data->end_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->end_date)) : '');?>" readonly required=""  placeholder="DD-MM-YYYY"/>
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<div class="form-group" style="display: flex;" >
										<input class="timeEnd form-control m-input endTime_1" type="text" value="<?=(!empty($edit_data) ? $edit_data->end_time : '');?>" name="end_time[]" required="" placeholder="00:00:00" readonly >
										<!-- <i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('1')" data-id="" data-rel="checkboxOptionTable"></i> -->
									</div>
								</td>
								<td>
									<input class="form-control m-input planned_weight_1" type="number" value="" name="planned_weight[]" disabled >
								</td>
								<td>
									<input class="form-control m-input planned_energy_1" type="number" value="" name="planned_energy_1[]" disabled >
								</td>
								<!-- <td>
									<a href="javascript:void(0)" onclick="functionModelChange('1')" class=" ml-1 mt-1 btn btn-dark" title="Click here to Calculate End Date and Time">Calculate</a>
								</td> -->
							</tr>
								<!-- <thead>
									<th>End Date</th>
									<th>End Time</th>
									<th>Planned Weight</th>
									<th colspan="2">Planned Energy</th>
								</thead>
								<tr>	
								<td>
									<div class='input-group date'>
										<input type='text' name="end_date[]" class="dateEnd form-control m-input endDate_1" value="<?=(!empty($edit_data) && $edit_data->end_date != '0000-00-00' ? date('d-m-Y',strtotime($edit_data->end_date)) : '');?>" readonly required=""  placeholder="DD-MM-YYYY"/>
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</td>
								<td>
									<div class="form-group" style="display: flex;" >
										<input class="timeEnd form-control m-input endTime_1" type="text" value="<?=(!empty($edit_data) ? $edit_data->end_time : '');?>" name="end_time[]" required="" placeholder="00:00:00" readonly >
									</div>
								</td>
								<td>
									<input class="form-control m-input planned_weight_1" type="number" value="" name="planned_weight[]" disabled >
								</td>
								<td colspan="2">
									<input class="form-control m-input planned_energy_1" type="number" value="" name="planned_energy_1[]" disabled >
								</td>
							</tr> -->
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
								<button type="button" onclick="window.location.href='<?=site_url();?>admin/line/quantity-base-plan/<?=$line_id;?>'" class="btn btn-secondary">Cancel</button>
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
			<table id="sample_1" class=" table-bordered display hidden" style="width:100%">
				<thead>
					<tr> 
						<th>Sr.No</th>
						<th>Line</th>
						<th title="Field #3">Resource</th>
						<th title="Field #2">Model Name</th>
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
                			$total_available_min = $minutesDiff - $total_npa;
                			$production_weight = 0;
                			$production_energy = 0;
                			if($cavity_weight > 0){
                				$production_weight = round($row->total_plan_production * $cavity_weight,7);
                			}
                			if($energy_multipler > 0){
                				$production_energy = round($row->total_plan_production * $energy_multipler,3);
                			}

							$check_plan_exteded = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_log","planning_id",$row->id);
							$plan_status = $this->SitefunctionIot->get_plan_status($row->location_id,$row->id);
							?>
							<tr>
								<td><?=$i;?></td>
								<td><?=$line_data ? $line_data->line_name : '';?></td>
								<td><?=(!empty($location) ? $location->location_name : '');?></td>
								<td><?=(!empty($moulddata) ? $moulddata->mould_name : '');?></td>
								<!-- <td><?=$row->total_plan_production;?></td>
								<td><?=$tt_prod;?></td>
								<td><?=!empty($production_weight) ? $production_weight : 0;?></td>
								<td><?=!empty($production_weight) ? round($production_weight / $minutesDiff ,7) : 0;?></td>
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
									class="btn btn-status viewDetailBtn" 
									rel_am="<?=($row->active_multipler > 0 ? $row->active_multipler : (!empty($moulddata) ? $moulddata->active_cavities : 0));?>"
									rel_tpp="<?=$row->total_plan_production;?>"
									rel_pps="<?=$tt_prod;?>"
									rel_ppw="<?=!empty($production_weight) ? $production_weight : 0;?>"
									rel_pwm="<?=!empty($production_weight) ? round($production_weight / $minutesDiff ,7) : 0;?>"
									rel_pe="<?=!empty($production_energy) ? $production_energy : 0;?>"
									rel_tam="<?=$total_available_min;?>"
									rel_pn="<?=$row->plan_npa;?>" >
									View Details</button>
								</td>
								<td>
									<?php if($row->planned_status == 'Active' && $row->production_status == 1) : ?>
										<button type="button" id="stoppedId_<?=$row->id?>" rel="<?=$row->id?>" class="btn btn-status active-color">Active</button>
									<?php else: ?>
										<button type="button" <?php if(!empty($row->remark) && $row->remark != "") : ?> id="show-remark" rel="<?=$row->remark ?? '';?>" <?php endif;?> class="btn btn-status <?= (!empty($row->remark) && $row->remark != "") ? 'stopped-color' : ($row->planned_status == 'Planned' ? 'planned-color' : 'expired-color')  ?> "><?=$row->planned_status;?></button>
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
												<a class="dropdown-item status_btn" title="Stop" rel="<?=$row->id;?>" ><img src="<?= site_url(); ?>assets/image_used/stop-circle.svg?>"> Stop </a>
											<?php endif; ?>
											<?php if($row->extend_status == 1  && !empty($plan_status) && $row->planned_status != 'Stopped') : ?>
												<a class="dropdown-item extended_plan_show" title="Plan Extended" rel="<?=$row->id;?>" rel1="<?=date('d-m-Y',strtotime($row->end_date));?>" data-id1="<?=$row->end_time;?>" ><img src="<?= site_url(); ?>assets/image_used/extend.svg?>"> Plan Extended </a>
												<a class="dropdown-item status_btn" title="Stop" rel="<?=$row->id;?>" ><img src="<?= site_url(); ?>assets/image_used/stop-circle.svg?>"> Stop </a>
											<?php endif; ?>
											<?php if($user_role == 2 || $user_role == 8 || $user_role == 5 || $user_role == 7) : ?>

												<?php if($row->production_status == 1 && empty($plan_status)) : ?>

												<?php else : ?>
													<?php if($row->extend_status == 0 && count($plan_status) > 0 && $row->planned_status == 'Planned') : ?>
														<a class="dropdown-item" href="<?=site_url('admin/settings/digital_twin/DigitaltwinController/deleteplanProduction/');?><?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
													<?php endif; ?>
												<?php endif; ?>
												<?php if($row->planned_status == 'Stopped' && $row->production_status != 1) : ?>
													<a class="dropdown-item plan_stopped" title="<?=$row->remark ?? '';?>" id="show-remark" rel_time="<?=date('d-m-Y H:i:s',strtotime($row->updated_at));?>" rel="<?=$row->remark ?? '';?>" ><img src="<?= site_url(); ?>assets/image_used/view.svg?>"> View Remark </a>
													<a class="dropdown-item" href="<?=site_url('admin/settings/digital_twin/DigitaltwinController/deleteplanProduction/');?><?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
												<?php endif; ?>
											<?php endif; ?>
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
								<div class="form-group">
									<div class='input-group date' id='plan_end_date'>
									<input type='text' name="plan_end_date" class="form-control m-input plan_end_date" value="<?=date('d-m-Y');?>" readonly  placeholder="DD-MM-YYYY"/>
										<span class="input-group-addon">
											<i class="la la-calendar"></i>
										</span>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<input class="form-control m-input plan_end_time" id="plan_end_time" type="text" value="" name="plan_end_time" required="" placeholder="00:00:00" >
								</div>
							</div>
						</div>
					</div>
					<div class="m-portlet__foot m-portlet__foot--fit">
						<div class="m-form__actions">
							<div class="row">
								<div class="col-md-12">
									<div class="form-group text-right">
										<input type="submit" class="btn btn-success" name="Update" value="Update" />
										<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
									</div>
								</div>
							</div>
						</div>
					</div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- @Nilesh@20112024 plan status model  -->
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
								<div class="col-md-12">
									<div class="form-group text-right">
										<input type="submit" class="btn btn-success" name="Update" value="Update" />
										<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
									</div>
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

<!-- @Nilesh@20112024 plan stopped remark model  -->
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
							<div class="col-md-12">
								<div class="form-group text-right">
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
								</div>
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

<!-- @Nilesh@10062025 view detail -->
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
            </div>
        </div>
    </div>
</div>
<!-- -->
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js" integrity="sha512-CryKbMe7sjSCDPl18jtJI5DR5jtkUWxPXWaLCst6QjH8wxDexfRJic2WRmRXmstr2Y8SxDDWuBO6CQC6IE4KTA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<style>
	#sample_2 > thead{
		background-color: #FFF!important;
	}
	#sample_2 th{
		border-left: 1px solid #f4f5f8 !important;
    	border-right: 1px solid #f4f5f8 !important;
	}
	#sample_2 td{
		border: 1px solid #f4f5f8 !important;
	}
	.m-portlet{
		/* background-color: #ffffff !important; */
	}
	div.dt-buttons{
        right: 0 !important;
    }
	table.dataTable.no-footer{
		border-bottom: none;
	}
	#sample_1 th:nth-child(4), #sample_1 th:nth-child(3), #sample_1 th:nth-child(16) { min-width: 140px; }
	#sample_1 th:nth-child(12), #sample_1 th:nth-child(13),#sample_1 th:nth-child(14), #sample_1 th:nth-child(15) { min-width: 75px; }
</style>
<script type="text/javascript">
	$('.hidden').css('visibility', 'visible'); // Show the select after initializing Select2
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
        }
    });
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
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
    	var rowHtml = '<div class="row col-md-12" id="rowId_'+j+'" ><div class="col-md-2"><div class="form-group"><input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->id : '');?>" name="id[]"><select class="form-control m-input model-id" id="modelId_'+j+'"   name="mould_id[]" onchange="functionClear('+j+')" ><option value="">Select Model</option><?php if(!empty($mould_list)) : ?><?php foreach ($mould_list as $key => $value) : ?><option value="<?=$value->mould_id;?>" ><?=htmlspecialchars($value->mould_name, ENT_QUOTES);?></option><?php endforeach; ?><?php endif; ?></select></div></div><div class="col-md-2"><input type="number" class="form-control m-input" name="total_plan_production[]"  id="totalProduction_'+j+'" onmouseup="functionClear('+j+')" onkeyup="functionClear('+j+')"  value="0"  /></div><div class="col-md-2"><div class="input-group date datefilter" id="datefilter"><input type="text" name="start_date[]" onmouseup="functionClear('+j+')" onkeyup="functionClear('+j+')" class="form-control m-input startDate_'+j+'" value="<?=date('d-m-Y');?>" readonly  placeholder="DD-MM-YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2" style="display:flex;"><div class="form-group"><input class="form-control m-input start_time startTime_'+j+'" id="start_time" type="text" onmouseup="functionClear('+j+')" onkeyup="functionClear('+j+')" value="" name="start_time[]" required="" placeholder="00:00:00" ></div><a href="javascript:void(0)" onclick="functionModelChange('+j+')" class="mt-1 ml-1" title="Click here to Calculate End Date and Time" ><i class="fa fa-calculator" style="font-size:30px;"></i></a></div><div class="col-md-2"><div class="input-group date"><input type="text" name="end_date[]" class="dateEnd form-control m-input endDate_'+j+'" value="<?=date('d-m-Y');?>" readonly  placeholder="DD-MM-YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2"><div class="form-group" style="display: flex;" ><input class="timeEnd form-control m-input endTime_'+j+'" type="text" value="" name="end_time[]" required="" placeholder="00:00:00" readonly ><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('+j+')" data-id="" data-rel="checkboxOptionTable"></i></div></div></div>';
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
    var called_count = 0;
    function functionModelChange(indexID = '1'){
    	var startTime = ".startTime_"+indexID;
    	var startDate = ".startDate_"+indexID;
    	
    	var endTime = ".endTime_"+indexID;
    	var endDate = ".endDate_"+indexID;

    	var modelSelected = "#modelId_"+indexID;
    	var productionPlan = "#totalProduction_"+indexID;

    	var planProductionVal = $(productionPlan).val();
    	var model_id = $(modelSelected).find("option:selected").val();

    	var planned_weight = ".planned_weight_"+indexID;
    	var planned_energy = ".planned_energy_"+indexID;
    	// var confidence = ".confidence_"+indexID;

    	var start_time = $(startTime).val();
    	var start_date = moment($(startDate).val(), 'DD/MM/YYYY').format('MM/DD/YYYY')
    	var line_id = "<?=$line_id;?>";

    	if(called_count == 0){
    		if(!model_id){
	    		alert("Please Select Model!");
	    		return false;
	    	}
	    	if(planProductionVal == 0){
	    		alert("Please Add Total Planned Production Value!");
	    		return false;
	    	}
    		// called_count++;
    		$.ajax({
    			url : site_url+"admin/settings/digital_twin/DigitaltwinController/check_time_line_wise",
	            type : 'GET',
	            data : {line_id:line_id,start_time:start_time,start_date:start_date,model_id:model_id,planProductionVal:planProductionVal},
	            cache: false,
	            timeout: 20000,
	            success : function(response_data) {    
                	var response_data = JSON.parse(response_data); 
                	if(response_data.status == 'error'){
                		alert(response_data.error_message);
                	}
                	else
                	{
                		$(planned_weight).val(response_data.production_weight);
                		$(planned_energy).val(response_data.production_energy);
                		$.ajax({
				            url : site_url+"admin/settings/digital_twin/DigitaltwinController/calculateendDate",
				            type : 'GET',
				            data : {line_id:line_id,model_id:model_id,start_time:start_time,start_date:start_date,planProductionVal:planProductionVal},
				            cache: false,
				            timeout: 20000,
				            success : function(response) {  
				            	var dataGet = JSON.parse(response);  
								if(dataGet.status == 'error'){
									alert(dataGet.error_message);
								}else{
									$("#total_npa").val(dataGet.total_allnpa); 
									called_count = 0;   
									if(response && response !='' && response !='false'){
										var timestamp = dataGet.end_date;
										$(endDate).val(moment(timestamp).format('DD-MM-YYYY'));
										$(endTime).val(moment(timestamp).format('HH:mm:ss'));
									}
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
            });
	    }
    }
    function functionClear(indexID){
    	var endTime = ".endTime_"+indexID;
    	var endDate = ".endDate_"+indexID;
    	$(endTime).val('');
    	$(endDate).val('');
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
    });

	$(document).on("click", ".plan_stopped", function(){
		var remark = $(this).attr('rel');
		var stopTime = $(this).attr('rel_time');
		$("#remark-lb").val(remark);
		$(".stopedTime").val(stopTime);
		$('#planned-stopped-remakr-model').modal('toggle');
		// alert(remark);
	});

    // $("#sample_1").on("click", ".status_btn", function(e, state){
    // 	var status = e.target.checked;
    // 	var planned_id = $(this).attr('rel');
    // 	status = status == true ? 'Active' : 'InActive';
    // 	if(confirm("Are you sure want to "+status+"?")){
    //         $.ajax({
    //             type: 'get',
    //             url: site_url+'admin/settings/digital_twin/DigitaltwinController/changePlanStatus',
    //             data:{status:status,planned_id:planned_id},   
    //             success:function(res){
    //             	var response = JSON.parse(res);
    //             	if(response == "success"){
    //             		$("#stoppedId_"+planned_id).html('<label class="" style="color:red;">Stopped</label>');
    //             		// alert(response);
    //             	}
    //             }
    //         });
    //     }else{
    //         if(status == true){
    //             $(this).prop( "checked", false ).change();
    //         }else{
    //             $(this).prop( "checked", true ).change();
    //         }
    //     }

    // });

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

	//@Nilesh@10062025 - view detail button click
	$(".viewDetailBtn").on("click", function(){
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
    });

</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
