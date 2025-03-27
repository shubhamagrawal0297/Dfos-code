<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	.form-check-input{
		margin-left: 0;
	}
	.plusIcon{
        float: right;
        margin-top: 23px;
        margin-right: 5px;
        cursor:pointer;
    }
	/* @maulik@27092024 ## confirmation popup */
	.swal2-icon.swal2-warning {
       	font-size: 14px !important;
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
                                Company List
                            </h3>
                        </div>
                    </div>
					<div class="plusIcon">
                        <!-- <button type="button"  id="btnAddUserGroup" style="float:right;margin-bottom: 4px;margin-left: 10px;" title="Add New Group"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;&nbsp;Add Group</button> -->
                        <!-- <a href="" id="btnAddUserGroup" class="ml-2 hide-controls" title="Add Groups"> <i class="fa fa-plus  editIcon mt-2" style="color: #0f4b7e"></i> </a> -->
                        <a href="<?= site_url() ;?>admin/company/add-company" class="btn btn-primary">Add Company</a>
                    </div>
                </div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="m-portlet__body">
					<!-- @kiran@26032025 -->
					<div class="form-group row col-md-3">
						<label>Status</label>
						<select class="form-control companyStatusFilter">
							<option value="0" <?=$filterStatus == 0 ? 'selected' : '';?>>Active</option>
							<option value="1" <?=$filterStatus == 1 ? 'selected' : '';?>>In-Active</option>
						</select>
					</div>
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
											<input data-switch="true" type="checkbox" class="company_status_change"  name="company_status" data-on-text="Enable" data-handle-width="70" data-off-text="Disable" rel="<?=$value->company_id;?>" <?=$value->company_status == 0 ? 'checked="checked"' : '';?> data-on-color="brand" >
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
									<a href="<?=site_url();?>admin/company/add-company?company_id=<?=$value->company_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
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
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<!-- @maulik@06092024 - make it searchable -->
<script type="text/javascript">
	$("#industry_id").select2({
		placeholder:"Select Industry"
    });

	// @maulik@17122024 - ## SwalConfirmationPopup
	$('#sample_1').on('switchChange.bootstrapSwitch', '.company_status_change', function(event, state) {
		var $this = $(event.target); // The specific checkbox
		var status = event.target.checked;
		var company_id = $this.attr("rel");
		status = status == true ? 0 : 1;

		Swal.fire({
			title: 'Are you sure?',
			html: "<b>Do you really want to change the company status?</b> <br><br>(Please note that, if a company is disabled, all associated users will be logged out from the application)",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			cancelButtonText: 'Cancel',
			confirmButtonText: 'Yes',
		}).then((result) => {
			if (result.isConfirmed) {
				// User confirmed the change, proceed with the status update
				$.ajax({
					type: 'GET',
					url: site_url + "admin/company/changeStatus/",
					data: { company_status: status, company_id: company_id },
					success: function(data) {
						Swal.fire(
							'Updated!',
							'Company status has been updated.',
							'success'
						);
					},
					error: function(xhr, status, error) {
						// Revert the checkbox to its original state if the request fails
						$this.bootstrapSwitch('state', !$this.bootstrapSwitch('state'), true);
						Swal.fire(
							'Error!',
							'An error occurred while updating the company status.',
							'error'
						);
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.bootstrapSwitch('state', !state, true);
			}
		});
	});


    $('#sample_1').on('switchChange.bootstrapSwitch', '.company_notification_change', function(event, state) {
		var $this = $(event.target);
		var status = event.target.checked;
	    var company_id = $(this).attr("rel");

	    status = status == true ? 1 : 0;
	    Swal.fire({
			title: 'Are you sure?',
			text: "Do you really want to change email notification status?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			cancelButtonText: 'Cancel',
			confirmButtonText: 'Yes',
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					type: 'GET',
					url: site_url+"admin/company/CompanyController/changeNotificationStatus",
					data:{notification_status:status,company_id:company_id},	
					success:function(data){
						Swal.fire(
							'Updated!',
							'Company notification status updated successfully',
							'success'
						);
					},
					error: function(xhr, status, error) {
						// Revert the checkbox to its original state if the request fails
						$this.bootstrapSwitch('state', !$this.bootstrapSwitch('state'), true);
						Swal.fire(
							'Error!',
							'An error occurred while updating the company status.',
							'error'
						);
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.bootstrapSwitch('state', !state, true);
			}
		});
	});

	$('#sample_1').on('switchChange.bootstrapSwitch', '.is_schedule_fun', function(event, state) {
	    var $this = $(event.target);
		var status = event.target.checked;
	    var company_id = $(this).attr("rel");
	    status = status == true ? 1 : 0;
	    let status_name = status == true ? 'Active' : 'In-active';

		Swal.fire({
			title: 'Are you sure?',
			text: "Do you really want to change schedule status?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			cancelButtonText: 'Cancel',
			confirmButtonText: 'Yes',
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					type: 'GET',
					url: site_url + "admin/company/CompanyController/changeScheduleFunctionalityStatus",
					data: { schedule_fun_status: status, company_id: company_id },
					success: function(data) {
						Swal.fire(
							'Updated!',
							'Company schedule status updated successfully',
							'success'
						);
					},
					error: function(xhr, status, error) {
						// Revert the checkbox to its original state if the request fails
						$this.bootstrapSwitch('state', !$this.bootstrapSwitch('state'), true);
						Swal.fire(
							'Error!',
							'An error occurred while updating the company status.',
							'error'
						);
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.bootstrapSwitch('state', !state, true);
			}
		});
	});
	// end
</script>
<!-- @kiran@26032025 -->
<script>
	$(document).ready(function() {
		$(".companyStatusFilter").change(function() {
			let selectedValue = $(this).val();
			let currentUrl = new URL(window.location.href);
			if (selectedValue) {
				currentUrl.searchParams.set("filterStatus", selectedValue); // Add/update filter-status parameter
			} else {
				currentUrl.searchParams.delete("filterStatus"); // Remove parameter if empty
			}
			window.location.href = currentUrl.toString(); // Redirect with updated URL
		});
	});
</script>