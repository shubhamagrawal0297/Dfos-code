<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	.form-check-input{
		margin-left: 0;
	}
</style>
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
                                Company Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url();?>admin/company/register" method="post" id="registerForm" enctype="multipart/form-data" novalidate>

					<input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />

					<input type="hidden" name="register_admin" value="yes">

					<?php
						if(isset($company_id) && $company_id){
					?>
					<input type="hidden" name="company_id" value="<?=$company_id;?>">
					<input type="hidden" name="company_admin_id" id="user_id_id" value="<?=isset($company_admindata) && $company_admindata !='' ? $company_admindata->user_id : "";?>">
					<?php } ?>
					
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12">
								<div class="col-md-6">
									<div class="form-group">
										<label>Industry <span style="color:red;">*</span></label>
										<select id="industry_id" name="industry_id" class="form-control" required="">
											<option value=""></option>
											<?php
												$industry_list = $this->Sitefunction->getTableData("industries");
												foreach ($industry_list as $key => $value) {
											?>
												<option value="<?=$value->industry_id;?>" <?=isset($company_id) && $edit_data->industry_id == $value->industry_id ? "selected" : "";?>><?=$value->industry_name;?></option>
											<?php
												}
											?>
											<?php
											?>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Company Name <span style="color:red;">*</span></label>
										<input class="form-control m-input" type="text" placeholder="Company name" name="company_name" value="<?=isset($company_id) ? $edit_data->company_name : "";?>" required="">
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Firstname <span style="color:red;">*</span></label>
										<input class="form-control m-input" type="text" placeholder="Firstname" name="firstname" value="<?=isset($company_id) ? $company_admindata->firstname : "";?>" required="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Lastname <span style="color:red;">*</span></label>
										<input class="form-control m-input" type="text" placeholder="Lastname" name="lastname" value="<?=isset($company_id) ? $company_admindata->lastname : "";?>" required="">
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Email <span style="color:red;">*</span></label>
										<input class="form-control m-input" type="text" placeholder="Email" name="email" value="<?=isset($company_id) ? $company_admindata->email : "";?>" autocomplete="off" required="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Password <span style="color:red;">*</span></label>
										<input class="form-control m-input" type="text" placeholder="Password" id="password" name="password" value="<?=isset($company_id) ? $company_admindata->password : "";?>" required="" autocomplete="off">
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-12">
									<div class="form-group">
										<label>Company Base URL</label>
										<input class="form-control m-input" type="text" placeholder="Company Base URL" name="company_base_url" autocomplete="off" value="<?=isset($company_id) ? $edit_data->company_base_url : "";?>">
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Employee-Id Prefix <span style="color:red;">*</span></label>
										<input class="form-control m-input" type="text" placeholder="Emp Id Prefix" name="emp_id_prefix" autocomplete="off" value="<?=isset($company_id) ? $edit_data->emp_id_prefix : "";?>" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Company Logo</label>
										<input type="file" accept="image/*" name="company_logo" class="form-control">
										<?php if(isset($edit_data) && $edit_data->company_logo): ?>
											<img src="<?=site_url();?>uploads/company_logos/<?=$edit_data->company_logo;?>" width="100" height="100">
										<?php endif;?>
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<!-- <label>Super Dashboard Status</label>
										<input class="form-control m-input" type="text" placeholder="Company Base URL" name="company_base_url" autocomplete="off" value="<?=isset($company_id) ? $edit_data->company_base_url : "";?>"> -->
										<label class="m-checkbox m-checkbox--solid m-checkbox--state-brand">
											<input type="checkbox" name="super_dashboard_status" value="1" <?=!empty($edit_data) && $edit_data->super_dashboard_status == "1" ? "checked" : ''; ?> >
											Super Dashboard Status
											<span></span>
										</label>
									</div>
								</div>
								<!--@gunjan@11062024-Add Theme color input-->
								<div class="col-md-6">
									<div class="form-group">
										<label>Theme color</label>
										<input type="color" name="theme_color" id="theme_color"  value="<?=isset($company_id) ? $edit_data->theme_color : "";?>">
									</div>
								</div>
								<!--@end-->
							</div>

							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Valid Till</label>
										<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="valid_till" value="<?=(!empty($edit_data) && $edit_data->valid_till != '0000-00-00' ? date('m/d/Y',strtotime($edit_data->valid_till)) : '');?>" placeholder="MM/DD/YYYY" />
									</div>
								</div>
								<div class="col-md-6">
									<label>Production Planning</label>
									<div class="form-group">
										<div class="form-check form-check-inline">
										  	<input class="form-check-input" type="radio" name="production_planning_type" id="inlineRadio1" value="quantity" <?=(!empty($edit_data) && $edit_data->production_planning_type == "quantity" ? "checked" : (!empty($edit_data) && $edit_data->production_planning_type == "time" ? '' : 'checked')); ?> >
										  	<label class="form-check-label" for="inlineRadio1">Quantity Based</label>
										</div>
										<div class="form-check form-check-inline">
										  	<input class="form-check-input" type="radio" name="production_planning_type" id="inlineRadio2" value="time" <?=!empty($edit_data) && $edit_data->production_planning_type == "time" ? "checked" : ''; ?> >
										  	<label class="form-check-label" for="inlineRadio2">Time Based</label>
										</div>
										<div class="form-check form-check-inline">
										  	<input class="form-check-input" type="radio" name="production_planning_type" id="inlineRadio3" value="shift" <?=!empty($edit_data) && $edit_data->production_planning_type == "shift" ? "checked" : ''; ?> >
										  	<label class="form-check-label" for="inlineRadio3">Shift Based</label>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<div class="row">
                            <div class="col-2"></div>
                            <div class="col-10">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?=site_url();?>admin/company/list" class="btn btn-secondary"> Cancel</a>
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
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr> 
						<th>
							Id
						</th>
                        <th title="Field #2">
							Creation Date
						</th>
						<th title="Field #2">
							Name
						</th>
						<th title="Field #3">
							Industry Name
						</th>
						<th>
							Admin Name
						</th>
						<th>
							Admin Email
						</th>
						<th>
							Company Base URL
						</th>
						<th>Deleted Resources</th>
						<th>Active Resources</th>
						<th>
							Company logo
						</th>
						<th title="Field #4">
							Status
						</th>
						<th>Enable Email</th>
						<th>Enable Schedule</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($company_list !=''){
							foreach ($company_list as $key => $value) {
								$company_admindata = $this->CompanyModel->getCompanyAdminDetail($value->company_id);
								$delete_resource = $this->SitefunctionIot->get_data_by_id("locations","company_id",$value->company_id,"*",array("compatibility_status"=>"1","deleted_at !="=>"0000-00-00 00:00:00 "),"","","","number");
								// echo $this->db->last_query();
								// echo "<br>";
								// $delete_resource = $this->Sitefunction->getIdWiseDeletedDataAllData("locations","company_id",$value->company_id);
								$active_resource = $this->SitefunctionIot->get_data_by_id("locations","company_id",$value->company_id,"*",array("compatibility_status"=>"1","deleted_at "=>"0000-00-00 00:00:00 "),"","","","number");
					?>
					<tr> 
						<td>
							<?=$value->company_id;?>
						</td>  
                        			<td>
                          			 <?=date("d M, Y",strtotime($value->created_at));?>
                       				</td>
						<td>
							<?=$value->company_name;?>
						</td>
						<td>
							<?=$value->industry_name;?>
						</td>
						<td>
							<?=$company_admindata !='' ? $company_admindata->firstname." ".$company_admindata->lastname : "";?>
						</td>
						<td>
							<?=$company_admindata !='' ? $company_admindata->email : "";?>
						</td>
						<td>
							<?=$value->company_base_url;?>
						</td>
						<td>
							<a href="<?=site_url();?>admin/company/resource/view?company_id=<?=$value->company_id;?>"><i class="fa fa-eye editIcon" title="Resources View"></i></a> &nbsp;&nbsp;
							<button class="btn"><span class="text-info"><?=(!empty($delete_resource) ? $delete_resource : 0); ?></span></button>
						</td>
						<td>
							<a href="<?=site_url();?>admin/company/resource/list?company_id=<?=$value->company_id;?>"><i class="fa fa-eye editIcon" title="Resources View"></i></a> &nbsp;&nbsp;
							<button class="btn"><span class="text-info"><?=(!empty($active_resource) ? $active_resource : 0); ?></span></button>
						</td>
						<td>
							<?php
								$company_logo_url = IMAGES_UPLOAD_DISPLAY_PATH."company_logos/".$value->company_logo;
								if($value->company_logo && file_exists($company_logo_url)):
							?>
								<img src="<?=site_url().$company_logo_url;?>" width="100" height="100">
							<?php endif;?>
						</td>
						<td>
							<div class="form-group m-form__group row">
								<div class="col-lg-9 col-md-9 col-sm-12">
									<input data-switch="true" type="checkbox" class="company_status_change"  name="company_status" data-on-text="Active" data-handle-width="70" data-off-text="InActive" rel="<?=$value->company_id;?>" <?=$value->company_status == 0 ? 'checked="checked"' : '';?> data-on-color="brand" >
								</div>
							</div>
						</td>
						<td>
							<div class="form-group m-form__group row">
								<div class="col-lg-9 col-md-9 col-sm-12">
									<input data-switch="true" type="checkbox" class="company_notification_change"  name="email_notification" data-on-text="Active" data-handle-width="70" data-off-text="InActive" rel="<?=$value->company_id;?>" <?=$value->email_notification == 1 ? 'checked="checked"' : '';?> data-on-color="brand" >
								</div>
							</div>
						</td>
						<td>
							<div class="form-group m-form__group row">
								<div class="col-lg-9 col-md-9 col-sm-12">
									<input data-switch="true" type="checkbox" class="is_schedule_fun"  name="is_schedule_fun" data-on-text="Active" data-handle-width="70" data-off-text="InActive" rel="<?=$value->company_id;?>" <?=$value->is_schedule_fun == 1 ? 'checked="checked"' : '';?> data-on-color="brand" >
								</div>
							</div>
						</td>
						<td>
							<a href="<?=site_url();?>admin/company/list?company_id=<?=$value->company_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
							<a href="javascript:void(0)" class="cronIcon" rel="<?=$value->company_id;?>" ><i class="flaticon-alarm-1 editIcon " title="Offline Alert"></i></a>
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
<div class="modal fade" id="ajax_data_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Cron User Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="ajax_data_div">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	$('#datepicker_todate').datepicker({ dateFormat: 'mm/dd/yyyy' });
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        "drawCallback": function( settings ) {
            $(".company_status_change").bootstrapSwitch();
            $(".company_notification_change").bootstrapSwitch();
            $(".is_schedule_fun").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $(document).on("click", ".cronIcon", function(e){
    	e.preventDefault();
    	var company_id = $(this).attr('rel');
    	if(company_id){
    		$.ajax({
                type:'get',
                url: site_url+'admin/company/CompanyController/get_cron_users',
                data: { company_id:company_id },
                success:function(response){
                    $(".ajax_data_div").html(response);
                    $('#ajax_data_modal').modal('toggle');
                }
            });
    	}
    });
    $('#sample_1').on('switchChange.bootstrapSwitch', '.company_notification_change', function(event, state) {
	  	var status = event.target.checked;
	    var company_id = $(this).attr("rel");

	    status = status == true ? 1 : 0;
	    
	    $.ajax({
			type: 'GET',
			url: site_url+"admin/company/CompanyController/changeNotificationStatus",
			data:{notification_status:status,company_id:company_id},	
			success:function(data){
				//location.reload();
			}
		});
	});
	
	$('#sample_1').on('switchChange.bootstrapSwitch', '.is_schedule_fun', function(event, state) {
	    var status = event.target.checked;
	    var company_id = $(this).attr("rel");
	    status = status == true ? 1 : 0;
	    let status_name = status == true ? 'Active' : 'In-active';
	    if (confirm(`Are you sure to ${status_name} schedule functionality?`)) {
	        $.ajax({
	            type: 'GET',
	            url: site_url + "admin/company/CompanyController/changeScheduleFunctionalityStatus",
	            data: { schedule_fun_status: status, company_id: company_id },
	            success: function(data) {
	                // Handle success or remove this block if not needed
	            }
	        });
	    } else {
	        var originalState = status == 1 ? 0 : 1;
	        $(this).bootstrapSwitch('state', originalState,true);
	    }
	});


</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<!-- @maulik@06092024 - make it searchable -->
<script type="text/javascript">
	$("#industry_id").select2({
		placeholder:"Select Industry"
    });
</script>