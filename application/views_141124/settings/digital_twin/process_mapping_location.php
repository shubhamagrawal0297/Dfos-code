<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>


<div class="m-content">

	<div class="m-portlet m-portlet--mobile">
	            <div class="m-portlet m-portlet--tab">
	                <div class="m-portlet__head">
	                    <div class="m-portlet__head-caption">
	                        <div class="m-portlet__head-title">
	                            <span class="m-portlet__head-icon m--hide">
	                                <i class="la la-gear"></i>
	                            </span>
	                            <h3 class="m-portlet__head-text">
	                                Locations
	                            </h3>
	                        </div>
	                    </div>
	                </div> 
                   
                    <div class="m-portlet__body" style="padding-top: 10px;">
			         <!--begin: Search Form -->
					   <div class="row align-items-center">
						    <div class="col-xl-8 order-2 order-xl-1">
							    <div class="form-group m-form__group row align-items-center">
								    <div class="col-md-4">
									   <div class="m-input-icon m-input-icon--left">
										   <input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
										        <span class="m-input-icon__icon m-input-icon__icon--left">
											        <span>
												       <i class="la la-search"></i>
											        </span>
										        </span>
									    </div>
								    </div>
							    </div>
						    </div>
					   </div>
						<!--end: Search Form -->
						<!--begin: Datatable -->

						<table class="m-datatable" id="html_table" width="100%">
							<thead>
								<tr>
									<th title="Field #2">
										Name
									</th>
									<?php if(isset($location_list_menu) && $location_list_menu !='')
			                        {
			                            echo "<th>Plant</th>";
			                            echo "<th>Department</th>";
			                        }
			                        ?>
								</tr>
							</thead>
							<tbody>
								<?php
									if(isset($location_list) && $location_list !=''){
										foreach ($location_list as $key => $value) {

								?>
								<tr>
									
									<td>
										<a href="<?php echo site_url()."admin/iot/digital_twin_machine?id=".$value->location_id; ?>"><?=$value->location_name;?></a>
									</td>

									<td><? echo $value->plant_name; ?></td>
									<td><? echo $value->department_name; ?></td>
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


<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>