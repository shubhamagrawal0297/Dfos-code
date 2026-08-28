<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                		<div class="m-portlet__head-title" style="width:100%;" >
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                            	<a class="btn btn-blueButton" href="<?=site_url('admin/mould/add/')?><?=$location_id?>">Mould Planning</a>
                            	<a class="btn btn-blueButton" href="<?=site_url('admin/production/add/')?><?=$location_id?>">Production Planning</a>
                            	<a style="float: right;" href="<?=site_url();?>admin/digital/twin?machine=2" class="btn btn-blueButton "> Back</a>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</div>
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
	                                <?=$locations ? $locations->location_name : '';?> / Matrix Add
	                            </h3>
	                        </div>
                    		<!-- <a href="<?=site_url();?>admin/resource/iot/matrix/setting/<?=$location_id?>" class="btn btn-blueButton mt-2">Add</a> -->
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/addResourceMatrix');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<?php
						if(isset($location_id) && $location_id){
					?>
					<input type="hidden" name="location_id" value="<?=$location_id;?>">
					<input type="hidden" name="matrix_id" id="matrix_id" value="<?=!empty($edit_data) ? $edit_data->matrix_id : "";?>">
					<?php } ?>
					
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12">
								<div class="col-md-6">
									<div class="form-group">
										<label>Date</label>
										<div class='input-group date' id='datefilter'>
											<input type='text' class="form-control m-input" name="matrix_date" id="matrix_date" value="<?=!empty($edit_data) ? date('m/d/Y',strtotime($edit_data->matrix_date)) : date('m/d/Y');?>" readonly  placeholder="MM/DD/YYYY"/>
											<span class="input-group-addon">
												<i class="la la-calendar"></i>
											</span>
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Shift</label>
										<select name="shift_id" class="form-control" required="">
											<option value="">Select Shift</option>
											<?php
												foreach ($shiftList as $key => $value) {
											?>
												<option value="<?=$value->shift_id;?>" <?=!empty($edit_data) && $edit_data->shift_id == $value->shift_id ? "selected" : "";?>><?=$value->shift_name;?>(<?=$value->start_time?> - <?=$value->end_time?>)</option>
											<?php
												}
											?>
											<?php
											?>
										</select>
									</div>
								</div>
								
							</div>
							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Planned Production Quantity for Selected Shift</label>
										<input class="form-control m-input" type="number" min="0" placeholder="Planned" name="planned_number" value="<?=!empty($edit_data) ? $edit_data->planned_number : "0";?>" required="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Rejected Quantity of Selected Shift</label>
										<input class="form-control m-input" type="number" min="0" placeholder="Rejected" name="rejcted_number" value="<?=!empty($edit_data) ? $edit_data->rejcted_number : "0";?>" <?=(!empty($edit_data) ? '' : 'disabled');?> <?=(!empty($edit_data) ? 'required' : '');?> >
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            <div class="col-10"></div>
                            <div class="col-2">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?=site_url();?>admin/digital/twin?machine=2" class="btn btn-secondary"> Cancel</a>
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
			<table id="sample_1" class=" table-bordered display nowrap" style="width:100%">
				<thead>
					<tr> 
						<th>
							Id
						</th>
						<th title="Field #3">
							Resource
						</th>
						<th>
							Shift
						</th>
						<th title="Field #2">
							Date
						</th>
						<th>
							Planned
						</th>
						<th>
							Rejcted
						</th>
						<th>
							Action
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($matrix_list !=''){
							foreach ($matrix_list as $key => $value) {
								$resource = $this->Sitefunction->getIdWiseData("locations","location_id",$value->location_id);
								$shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$value->shift_id);
					?>
					<tr> 
						<td><?=$value->matrix_id;?></td>  
						<td><?=$resource->location_name;?></td>
						<td><?=$shift->shift_name;?></td>
            			<td><?=date("d M, Y",strtotime($value->matrix_date));?></td>
						<td><?=$value->planned_number;?></td>  
						<td><?=$value->rejcted_number;?></td>  
						<td>
							<a href="<?=site_url();?>admin/resource/iot/matrix/setting/<?=$location_id?>?matrix_id=<?=$value->matrix_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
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
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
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
	$("#datefilter").datepicker({ 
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

</script>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
