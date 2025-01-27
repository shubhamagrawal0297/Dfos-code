<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style>
	/* @maulik@27092024 */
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
                		<div class="m-portlet__head-title" style="width:100%;" >
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                            	
                            	<?php if(!empty($production_type) && $production_type->production_planning_type == 'quantity') : ?>
                            		<a class="btn btn-blueButton" href="<?=site_url('admin/production/quantity/add/')?><?=$location_id?>?type=<?=$type;?>">Quantity Based Production Planning</a>
                            	<?php endif; ?>
                            	<?php if(!empty($production_type) && $production_type->production_planning_type == 'time') : ?>
                            		<a class="btn btn-blueButton" href="<?=site_url('admin/production/add/')?><?=$location_id?>?type=<?=$type;?>">Time Based Production Planning</a>
                            	<?php endif; ?>
                            	<?php if(!empty($production_type) && $production_type->production_planning_type == 'shift') : ?>
                            		<a class="btn btn-blueButton" href="<?=site_url('admin/production/shift/wise/add/')?><?=$location_id?>?type=<?=$type;?>">Shift Based Production Planning</a>
                            	<?php endif; ?>
                            	<a style="float: right;" href="<?=($back_url);?>" class="btn btn-blueButton "> Back</a>
                            	<!-- <a style="float: right;" href="<?=site_url('admin/plan/production/mis/report');?>?matrix=y&resource_id=<?=$location_id;?>" class="mr-2 btn btn-blueButton "> Hourly Production Planning</a> -->
								<a class="btn btn-success" href="<?=site_url('admin/mould/add/')?><?=$location_id?>?type=<?=$type;?>"><?=(isset($user_role) && $user_role == 8 ? '' : 'Add')?> Models</a> <!-- Model Planning -->
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</div>
	<!-- Nilesh 25/04/2023 -->
	<?php if($user_role != 8) : ?>
		<div class="row">
			<div class="col-md-12">
				<div class="m-portlet m-portlet--tab">
					<div class="m-portlet__head">
						<div class="m-portlet__head-caption">
							<div class="m-portlet__head-title" style="width:100%;">
								<span class="m-portlet__head-icon m--hide">
									<i class="la la-gear"></i>
								</span>
								<h3 class="m-portlet__head-text">
									<span><?=$locations ? $locations->location_name : '';?> / Add Models</span>
									<a href="<?=site_url('admin/model/bulk/upload');?>?location_id=<?=$location_id;?>" class="btn btn-blueButton float-right mt-2" >Bulk Upload</a>
								</h3>
							</div>
						</div>
					</div>
					<?php $this->load->view("layout/flash_messages"); ?>
					<form class="m-login__form m-form" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/mouldStore');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
						<input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
						<input type="hidden" name="location_id" value="<?=$location_id;?>">
						<div class="m-portlet__body">
							<table id="sample_2" class="table table-bordered">
								<thead>
									<tr>
										<th>Model/Product/SKU</th>
										<th>FG/SAP Code</th>
										<th>Multiplier</th>
										<th>Active Multiplier</th>
										<th>Cavity Weight (In Gram)</th>
										<th>Energy Multiplier</th>
										<th>Ideal Cycle Time(in ml Sec.)1Sec=1000mlSec</th>
										<!-- <th>ICT Frequency</th> -->
										<th>UploadImage</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>
											<input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->mould_id : '');?>" name="id[]">
											<div class="form-group">
												<input type='text' class="form-control m-input" value="<?=(!empty($edit_data) ? $edit_data->mould_name : '');?>" name="mould_name[]"    placeholder="Model Name" required="required" />
											</div>
										</td>
										<td>
											<input type='text' class="form-control m-input" name="sap_code[]" value="<?=(!empty($edit_data) ? $edit_data->sap_code : '');?>"   placeholder="FG/SAP Code" required="required" />
										</td>
										<td>
											<input type='number' class="form-control m-input" name="no_of_cavities[]" min="1"  value="<?=(!empty($edit_data) ? $edit_data->no_of_cavities : 1);?>"   placeholder="No. Of Cavities" required="required" />
										</td>
										<td>
											<input type='number' class="form-control m-input" name="active_cavities[]"  step="0.1"  min="0" value="<?=(!empty($edit_data) ? $edit_data->active_cavities : "");?>"    placeholder="No. of Active Cavities" required="required" />
										</td>
										<td>
											<input type='number' class="form-control m-input" name="cavity_weight[]" value="<?=(!empty($edit_data) ? $edit_data->cavity_weight : "");?>" min="0"    placeholder="Cavity Weight (In Gram)" required="required" />
										</td>
										<td>
											<input type='number' class="form-control m-input" name="energy_multipler[]" value="<?=(!empty($edit_data) ? $edit_data->energy_multipler : "");?>" min="0"    placeholder="Energy Multiplier" required="required" />
										</td>
										<td>
											<input type='number' class="form-control m-input" name="ideal_cycle_time[]" min="1" value="<?=(!empty($edit_data) ? $edit_data->ideal_cycle_time : 1);?>" min="0"  placeholder="Ideal Cycle Time" required="required" />
										</td>
										<!-- <td>
											<input type='number' class="form-control m-input" name="ict_frequency[]" min="0" value="<?=(!empty($edit_data) ? $edit_data->ict_frequency : "");?>"    placeholder="No. of Active Cavities" required="required" />
										</td> -->
										<td>
											<?php if(!empty($edit_data->model_image)) : ?>
												<a href="<?=site_url();?>/uploads/model_image/<?=$edit_data->model_image;?>" target="_blank" >
													<img src="<?=site_url();?>/uploads/model_image/<?=$edit_data->model_image;?>" width="100px" >
												</a>
											<?php endif; ?>
											<input type="file" accept="image/*" class="form-control m-input"  name="model_image[]">
										</td>
										<td>
											<i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitkpideleterow" data-id="<?=(!empty($edit_data) ? $edit_data->mould_id : '');?>" data-rel="checkboxOptionTable"></i>
										</td>
									</tr>
								</tbody>
							</table>
							<div class="row">
								<div class="col-8 text-left">
									<strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong>
								</div>
								<div class="col-4 text-right">
									<button type="Submit" class="btn btn-success">
										Submit
									</button>
									<a href="<?=(site_url('admin/mould/add/'));?><?=$location_id;?>?type=<?=$type?>" class="btn btn-secondary"> Cancel</a>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	<?php endif;?>
    <!-- end -->
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<table id="sample_1" class=" table-bordered display  table-responsive" style="width:100%">
				<thead>
					<tr> 
						<th>Sr.No</th>
						<th>Resource</th>
						<th>Model/Product/SKU</th>
						<th>QR Code</th>
						<th>FG/SAP Code</th>
						<th>Multiplier</th>
						<th>Active Multiplier</th>
						<th>Cavity Weight (In Gram)</th>
						<th>Energy Multiplier</th>
						<th>Ideal Cycle Time (in ml Sec.)1Sec = 1000mlSec</th>
						<th>ICT Frequency</th>
						<?php if($user_role != 8) : ?>
							<th>Status</th>
						<?php endif;?>
						<!-- <th>Action</th> -->
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($mould_list)) : $i = 0; ?>
						<?php foreach ($mould_list as $key => $row) {
							$location = $this->Sitefunction->getIdWiseData("locations","location_id",$row->location_id);
							$i++;
							$qr_code = "";
							if($row->model_qrcode && file_exists(QR_CODE_PATH."models/".$row->model_qrcode)){
								$qr_code = site_url().QR_CODE_PATH."models/".$row->model_qrcode;
							}
							?>
							<tr>
								<td><?=$i;?></td>
								<td><?=$locations ? $locations->location_name : '';?></td>
								<td><?=$row->mould_name;?></td>
								<td>
								<?php if($qr_code != "") : ?>
									<a href="<?=$qr_code;?>" class=" ml-2" target="_blank" style="padding: 15px 10px 12px 10px;"><img src="<?=$qr_code;?>" width="30"></a>
								<?php endif; ?>
								</td>
								<td><?=$row->sap_code ?? '';?></td>
								<td><?=$row->no_of_cavities;?></td>
								<td><?=$row->active_cavities;?></td>
								<td><?=$row->cavity_weight;?></td>
								<td><?=$row->energy_multipler;?></td>
								<td><?=$row->ideal_cycle_time;?></td>
								<td><?=$row->ict_frequency ?? 0;?></td>
								<?php if($user_role != 8) : ?>
									<td>
										<input type="checkbox" value="<?=$row->model_status;?>" <?=($row->model_status == 1 ? "checked" : "");?> onclick="model_status(this);" id="model_status" style="width:18px;height:18px;" rel="<?=$row->mould_id?>" name="model_status">
									</td>
								<?php endif;?>
									<!-- <td>
										<a href="<?=site_url('admin/mould/add/');?><?=$location_id?>?mould_id=<?=$row->mould_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
										<a class="btn action_btn" href="<?=site_url('admin/settings/digital_twin/DigitaltwinController/deletemould/');?><?=$row->mould_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
									</td> -->
							</tr>
						<?php } ?>
					<?php endif; ?>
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
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    var j = 1;
    $(".addNewRow").on("click", function (){
    	j++;
		// <td><input type="number" class="form-control m-input" name="ict_frequency[]" min="0" value="" placeholder="No. of Active Cavities" required="required" /></td>
    	var rowHtml = '<tr><td><input type="hidden" value="" name="id[]"><div class="form-group"><input type="text" class="form-control m-input" value="" name="mould_name[]"    placeholder="Model Name" required="required" /></div></td><td><input type="text" class="form-control m-input" name="sap_code[]"  value=""   placeholder="FG/SAP Code" required="required" /></td><td><input type="number" class="form-control m-input" name="no_of_cavities[]" min="1"  value="1"   placeholder="No. Of Cavities" required="required" /></td><td><input type="number" class="form-control m-input" name="active_cavities[]" step="0.1" min="0" value="" placeholder="No. of Active Cavities" required="required" /></td><td><input type="number" class="form-control m-input" name="cavity_weight[]" value="" min="0"   placeholder="Cavity Weight (In Gram)" required="required" /></td><td><input type="number" class="form-control m-input" name="energy_multipler[]" value="" min="0" placeholder="Energy Multiplier" required="required" /></td><td><input type="number" class="form-control m-input" name="ideal_cycle_time[]" min="1" value="1" placeholder="Ideal Cycle Time" required="required" /></td><td><input type="file" accept="image/*" class="form-control m-input"  name="model_image[]"></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitkpideleterow" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
    	$("#sample_2").append(rowHtml);

		
    	// var rowHtml = '<div class="row col-md-12" id="rowId_'+j+'" ><div class="col-md-3"><div class="form-group"><input type="hidden" value="" name="id[]"><input type="text" class="form-control m-input" name="mould_name[]"    placeholder="Model Name"/></div></div><div class="col-md-2"><div class="form-group"><input type="number" class="form-control m-input" min="1" name="no_of_cavities[]"    placeholder="No. Of Cavities"/></div></div><div class="col-md-2"><div class="form-group"><input type="number" class="form-control m-input" min="1" name="active_cavities[]"    placeholder="No. of Active Cavities"/></div></div><div class="col-md-3"><div class="form-group" style="display: flex;" ><input type="number" class="form-control m-input" min="1" name="ideal_cycle_time[]"    placeholder="Ideal Cycle Time"/></div></div><div class="col-md-2"><div class="form-group" style="display: flex;"><input type="number" class="form-control m-input" name="ict_frequency[]" min="0" value="0" placeholder="No. of Active Cavities"/><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" data-id="" data-rel="checkboxOptionTable" onclick="functionDeleteRow('+j+')" ></i></div></div></div>';
    	// $(".boxList").append(rowHtml);
    });
    $("#sample_2").on('click','.unitkpideleterow',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                // deletebooleanKPI(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_mould(id){
    	$.ajax({
            type: 'get',
            url: site_url+"admin/settings/digital_twin/DigitaltwinController/deletemould/"+id,
            data: {id:id},
            success: function (data) {
            }
        });
    }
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

	// @Nilesh@16082024##- model status chagnes 
	function model_status(thisStatus) {
		var model_id = $(thisStatus).attr("rel");
		var $this = $(thisStatus);
		status = thisStatus.checked == true ? 'Enable' : 'Disable';
		var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

		// SweetAlert confirmation dialog
		Swal.fire({
			title: 'Are you sure?',
			text: "Do you really want to change the model status?",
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
					type: 'POST',
					url: site_url + 'admin/reason_master/ReasonMasterController/modelStatusChange',
					data: {
						status: status,
						id: model_id,
						'csrf_token': csrf_token
					},
					success: function(data) {
						Swal.fire(
							'Updated!',
							'Model status has been updated successfully.',
							'success'
						);
					},
					error: function(xhr, status, error) {
						$this.prop("checked", !$this.is(":checked"));
						Swal.fire(
							'Error!',
							'An error occurred while updating model statuts.',
							'error'
						);
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.prop("checked", !$this.is(":checked"));
			}
		});
    }
	// end
</script>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
