<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
	.select2-container{
		width: 100% !important;
	}
</style>
<div class="m-content">
	<?php if($user_role !=5){ ?>
	<div class="row">
		<div class="col-md-12" style="text-align: right;">
			<a href="<?=site_url();?>admin/user/add" class="btn btn-primary" style="margin-bottom: 10px;">User Add</a>
			<a href="<?=site_url();?>admin/user/csv_upload" class="btn btn-primary" style="margin-bottom: 10px;">User Bulk Upload</a>
		</div>
	</div>
	<?php } ?>
	<?php $this->load->view("layout/flash_messages"); ?>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<span class="m-portlet__head-icon m--hide">
						<i class="la la-gear"></i>
					</span>
					<h3 class="m-portlet__head-text">
						Users
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<?php if($user_role !=5){ ?>
						<th style="width: 25%;">Action</th>
						<th>Status</th>
						<?php } ?>
						<th>Name</th>
						<th>Email</th>
						<th>Gender</th>
						<th>Modules</th>
						<th>Profile</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($user_list !=''){
							foreach ($user_list as $key => $value) {

								$role_data = $this->CommonConnectionModel->getIdWiseData("user_role","role_id",$value->user_role);

								$department_name = "";
								$location_name = "";
								if($value->user_role !=4){
									$department_name = $this->User->getUserSelectedDepartmentName($value->user_id);
									$location_name = $this->User->getUserSelectedLocationName($value->user_id);
								}

								$modulesname = "";
								if($value->user_modules){
									$modulesname = $this->User->getUserGroupsAndModules($value->user_modules);
								}

								$site_data = $this->Sitefunction->getIdWiseData("sites","site_id",$value->site_id);
								$site_name = $site_data ? $site_data->site_name : "";
								$plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$value->plant_id);
								$plant_name = $plant_data ? $plant_data->plant_name : "";
					?>
					<tr>
						<?php if($user_role !=5){ ?>
						<td style="width: 25%;">
							<a href="<?=site_url();?>admin/user/add?user_id=<?=$value->user_id;?>"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
							<a href="<?=site_url();?>admin/user/delete/<?=$value->user_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>

							<i class="fa fa-sitemap mapUser control_icons ml-2" rel="<?=$value->user_id;?>" style="font-size: 20px;cursor: pointer;color: black;"></i>
							
							<?php if($value->user_qrcode !='') { ?>
                            &nbsp;&nbsp;<a href="<?=site_url().QR_CODE_PATH."users/".$value->user_qrcode;?>" class="control_icons" target="_blank" rel="noopener noreferrer" style="padding: 15px 10px 12px 10px;"><img src="<?=site_url().QR_CODE_PATH."users/".$value->user_qrcode;?>" width="30"></a>
                            <?php }else{ ?>
                            	&nbsp;
                            <?php } ?>

						</td>
						<td>
							<input data-switch="true" class="user_status_change make-switch" rel="<?=$value->user_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->user_status) && $value->user_status == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
						</td>
						<?php } ?>

						<td><?=$value->firstname." ".$value->lastname;?></td>
						<td><?=$value->email;?></td>
						<td><?=$value->gender;?></td>
						<td>
							<?=$modulesname ? substr($modulesname->module_name,0,30) : "";?>
							
							
						</td>
						<td>
							<button type="button" class="btn btn-blueButton" data-toggle="modal" data-target="#viewmoremodel<?=$value->user_id;?>"  >View Profile</button>
							<!-- <a data-toggle="modal" data-target="#viewmoremodel<?=$value->user_id;?>" style="text-decoration: underline;cursor: pointer;color:blue;">View Profile</a> -->
							<div class="modal fade" id="viewmoremodel<?=$value->user_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">
												User Profile
											</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">
													&times;
												</span>
											</button>
										</div>
										<div class="modal-body">
											<style type="text/css">
												.table th{
													font-weight: bold;
												}
											</style>
											<table class="table table-bordered">
												<tr>
													<th>Name</th>
													<td><?=$value->firstname." ".$value->lastname;?></td>
												</tr>
												<tr>
                                                    <th>Employee Id</th>
                                                    <td><?=$value->employee_id;?></td>
                                                </tr>
												<tr>
													<th>Site</th>
													<td><?=$site_name;?></td>
												</tr>
												<tr>
													<th>Plant</th>
													<td><?=$plant_name;?></td>
												</tr>
												<tr>
													<th>Area</th>
													<td><?=$department_name;?></td>
												</tr>
												<tr>
													<th>User type</th>
													<td><?=$value->user_type;?></td>
												</tr>
												<tr>
													<th>User role</th>
													<td><?=$role_data->role_name;?></td>
												</tr>
												<tr>
													<th>Modules</th>
													<td>
														<?php
															$user_modules = $modulesname->module_name && is_string($modulesname->module_name) ? array_filter(explode(',', $modulesname->module_name)) : [];
															foreach ($user_modules as $keyM => $value_md) :
														?>
															<div class="mb-3" style="display: flex;"><strong>(<?=$keyM+1;?>)&nbsp;<?=$value_md;?></strong>&nbsp;&nbsp;</div>
														<?php endforeach; ?>
													</td>
												</tr>
											</table>
											
											
										</div>
									</div>
								</div>
							</div>
						</td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
			<!--end: Datatable -->

			<!-- Model -->
				<div class="modal fade" id="map-usermodel" tabindex="-1" role="dialog" aria-hidden="true">
					<div class="modal-dialog">
				        <div class="modal-content">
				        	<div class="modal-header">
								<h5 class="modal-title">
									Map User
								</h5>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">
										&times;
									</span>
								</button>
							</div>
							<div class="modal-body">
								<div class="user-mapassigndiv">
									
								</div>
							</div>
				        </div>
				    </div>
				</div>
			<!-- end  -->
		</div>
	</div>
</div>


<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$edit_data->site_id;?>";
	var plant_id = "<?=$edit_data->plant_id;?>";
	var department_id_select2 = "<?=$edit_data->department_id;?>";
	var location_id_select2 = "<?=$edit_data->location_id;?>";
	var module_group_id = "<?=$edit_data->module_group_id;?>";
</script>	
<?php } ?>	

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	    text-align: left;
	}
</style>
<script type="text/javascript">
	$('#sample_1').dataTable({
		dom: 'Bfrtip',
		order: [],
		"drawCallback": function( settings ) {
	        $(".user_status_change").bootstrapSwitch();
	    },
		buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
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
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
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
	$("#sample_1").on("click", ".mapUser", function(){
		var user_id = $(this).attr("rel");
		$.ajax({
            type: 'get',
            url: site_url+'admin/user/UserController/userMapView',
            data:{user_id:user_id},   
            success:function(data){
            	$(".user-mapassigndiv").html(data);
                $('#map-usermodel').modal('toggle');
            }
        });
	});
</script>