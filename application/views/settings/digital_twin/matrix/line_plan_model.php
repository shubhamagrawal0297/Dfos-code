<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style>
	
	/* #sample_2 th:nth-child(3) { min-width: 150px; } */
    /* #sample_2 th:nth-child(3), #sample_2 th:nth-child(8) { min-width: 150px; } */
    /* #sample_2 th:nth-child(4) { min-width: 200px; } */
    /* #sample_2 th:nth-child(6), #sample_2 th:nth-child(7), #sample_2 th:nth-child(9), #sample_2 th:nth-child(9), #sample_2 th:nth-child(10) { min-width: 100px; } */
	#sample_2_wrapper { margin-top: 0;}
	#sample_2 th:nth-child(8) { min-width: 100px; }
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

	/* button.addNewRow{
		border-color: #ebedf2 !important;
    	background-color: #f4f5f8 !important;
		color: #6C7D91 !important;
	}

	button.addNewRow > img{
		width: 20px;
    	height: 20px;
	} */
	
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
                            	<a class="btn btn-success" href="<?=site_url('admin/line/model/plan/')?><?=$line_id?>">Model Planning</a>
                            	<?php if(!empty($production_type) && $production_type->production_planning_type == 'quantity') : ?>
                            		<a class="btn btn-blueButton" href="<?=site_url('admin/line/quantity-base-plan/')?><?=$line_id?>">Quantity Based Production Planning</a>
                            	<?php endif; ?>
                            	<?php if(!empty($production_type) && $production_type->production_planning_type == 'time') : ?>
                            		<a class="btn btn-blueButton" href="<?=site_url('admin/line/time-base-plan/')?><?=$line_id?>">Time Based Production Planning</a>
                            	<?php endif; ?>
                            	<?php if(!empty($production_type) && $production_type->production_planning_type == 'shift') : ?>
                            		<a class="btn btn-blueButton" href="<?=site_url('admin/line/shift-base-plan/')?><?=$line_id?>">Shift Based Production Planning</a>
                            	<?php endif; ?>
                            	<a style="float: right;" href="<?=site_url('admin/digital-twin-new/lines');?>" class="btn btn-blueButton "> Back</a>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</div> -->
	<!-- Nilesh 25/04/2023 -->
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12 hidden">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<span><?=$line_data ? $line_data->line_name : '';?> / Model Planning Add</span>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<!-- <div class="row"> -->
				<!-- <div class="col-md-12 " style="margin: 16px 20px;"> -->
					<?php $this->load->view("layout/flash_messages"); ?>
					<form class="m-login__form m-form" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/lineModelAdd');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
						<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="line_id" value="<?=$line_id;?>">
						<div class="m-portlet__body">
							<table id="sample_2" class="table table-bordered hidden model-plan-table">
								<thead>
									<tr>
										<th class="model-col-sku">Model/Product/SKU</th>
										<th>FG/SAP Code</th>
										<th>Multiplier</th>
										<th>Active Multiplier</th>
										<th class="model-col-weight"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Cavity Weight (g)', 'unitTip' => 'Weight of one cavity, in grams', 'unitRequired' => false)); ?></th>
										<th>Energy Multiplier</th>
										<th class="model-col-ict"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Ideal Cycle Time (ms)', 'unitTip' => '1 sec = 1000 ms', 'unitRequired' => false)); ?></th>
										<th>UploadImage</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>
											<input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->mould_id : '');?>" name="id[]">
											<div class="form-group">
												<input type='text' class="form-control m-input" value="<?=(!empty($edit_data) ? $edit_data->mould_name : '');?>" list="modelLIst_1" onkeyup="modelSearch(1)" onchange="handleModelSelection(1)" id="mould_name_1" name="mould_name[]"    placeholder="Model Name" required="required" />
												<datalist id="modelLIst_1">
												</datalist>
											</div>
										</td>
										<td>
											<input type='text' class="form-control m-input" id="sap_code_1" name="sap_code[]" value="<?=(!empty($edit_data) ? $edit_data->sap_code : '');?>"   placeholder="FG/SAP Code" required="required" />
										</td>
										<td>
											<input type='number' class="form-control m-input" id="no_of_cavities_1" name="no_of_cavities[]" min="1"  value="<?=(!empty($edit_data) ? $edit_data->no_of_cavities : 1);?>"   placeholder="No. Of Cavities" required="required" />
										</td>
										<td>
											<input type='number' class="form-control m-input" id="active_cavities_1" name="active_cavities[]" min="1" value="<?=(!empty($edit_data) ? $edit_data->active_cavities : 1);?>"    placeholder="No. of Active Cavities" required="required" />
										</td>
										<td>
											<input type='number' class="form-control m-input" id="cavity_weight_1" name="cavity_weight[]" value="<?=(!empty($edit_data) ? $edit_data->cavity_weight : "");?>"    placeholder="e.g. 12" required="required" />
										</td>
										<td>
											<input type='number' class="form-control m-input" id="energy_multipler_1" name="energy_multipler[]" value="<?=(!empty($edit_data) ? $edit_data->energy_multipler : "");?>"    placeholder="Energy Multiplier" required="required" />
										</td>
										<td class="model-col-ict">
											<input type='number' class="form-control m-input" id="ideal_cycle_time_1" name="ideal_cycle_time[]" min="1" value="<?=(!empty($edit_data) ? $edit_data->ideal_cycle_time : 1);?>"   placeholder="e.g. 1500" required="required" />
											<span class="model-unit-note">1 sec = 1000 ms</span>
										</td>
										<!-- <td>
											<input type='number' class="form-control m-input" name="ict_frequency[]" min="0" value="<?=(!empty($edit_data) ? $edit_data->ict_frequency : "");?>"    placeholder="No. of Active Cavities" required="required" />
										</td> -->
										<td>
											<?php if(!empty($edit_data->model_image)) : ?>
												<a href="<?=site_url();?>/uploads/model_image/<?=$edit_data->model_image;?>" target="_blank" rel="noopener noreferrer" >
													<img src="<?=site_url();?>/uploads/model_image/<?=$edit_data->model_image;?>" width="100px" >
												</a>
											<?php endif; ?>
											<!-- <input type="file" accept="image/*" class="form-control m-input"  name="model_image[]"> -->
											<label for="file-upload" class="file-upload-button" data-text="Choose File">
												<input type="file" accept="image/*" class="form-control m-input"  name="model_image[]" id="file-upload" />
											</label>
										</td>
										<td align="center">
											<!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitkpideleterow" data-id="<?=(!empty($edit_data) ? $edit_data->mould_id : '');?>" data-rel="checkboxOptionTable"></i> -->

											<a class="unitkpideleterow" data-id="<?=(!empty($edit_data) ? $edit_data->mould_id : '');?>" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"></a>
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
										<button type="button" onclick="window.location.href='<?=site_url();?>admin/line/model/plan/<?=$line_id;?>'" class="btn btn-secondary">Cancel</button>
									</div>
								</div>
							</div>
						</div>
					</form>
				<!-- </div> -->
			<!-- </div> -->
		</div>
	</div>
    <!-- end -->
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-bordered display hidden model-plan-table" style="width:100%">
				<thead>
					<tr> 
						<th class="model-col-sr">Sr.No</th>
						<th class="model-col-sku">Model/Product/SKU</th>
						<th>QR Code</th>
						<th>Line</th>
						<th>Resource</th>
						<th>FG/SAP Code</th>
						<th>Multiplier</th>
						<th>Active Multiplier</th>
						<th class="model-col-weight"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Cavity Weight (g)', 'unitTip' => 'Weight of one cavity, in grams', 'unitRequired' => false)); ?></th>
						<th>Energy Multiplier</th>
						<th class="model-col-ict"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Ideal Cycle Time (ms)', 'unitTip' => '1 sec = 1000 ms', 'unitRequired' => false)); ?></th>
						<th>ICT Frequency</th>
						<!-- <th>Action</th> -->
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($mould_list)) : $i = 0; ?>
						<?php foreach ($mould_list as $key => $row) {
							$machine_data = $this->SitefunctionIot->get_data_by_id("locations","line_id",$line_id,"GROUP_CONCAT(location_name) AS location_name",array("compatibility_status"=>"1"),"","","","row");

							$lineNames = $this->SitefunctionIot->line_name_list($row->line_id);

							// echo $this->db->last_query();

							$qr_code = "";
							if($row->model_qrcode && file_exists(QR_CODE_PATH."models/".$row->model_qrcode)){
								$qr_code = site_url().QR_CODE_PATH."models/".$row->model_qrcode;
							}
							$i++;
							?>
							<tr>
								<td><?=$i;?></td>
								<td><?=$row->mould_name;?></td>
								<td>
								<?php if($qr_code != "") : ?>
									<a href="<?=$qr_code;?>" class=" ml-2" target="_blank" rel="noopener noreferrer" style="padding: 15px 10px 12px 10px;"><img src="<?=$qr_code;?>" width="30"></a>
								<?php endif; ?>
								</td>
								<td><?=$lineNames ? $lineNames : '';?></td>
								<td><?=$machine_data ? $machine_data->location_name : '';?></td>
								<td><?=$row->sap_code ?? '';?></td>
								<td><?=$row->no_of_cavities;?></td>
								<td><?=$row->active_cavities;?></td>
								<td><?=$row->cavity_weight;?></td>
								<td><?=$row->energy_multipler;?></td>
								<td><?=$row->ideal_cycle_time;?></td>
								<td><?=$row->ict_frequency ?? 0;?></td>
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
<?php $this->load->view("layout/model_unit_tip_assets"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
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
</style>
<script type="text/javascript">
	$('.hidden').css('visibility', 'visible'); // Show the select after initializing Select2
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
                titleAttr: 'Excel'
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
		pageLength: 50,
        "drawCallback": function( settings ) {
            $(".company_status_change").bootstrapSwitch();
        },
    });
    $('#sample_2').dataTable({
		// scrollX: true,
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    var j = 1;
    $(".addNewRow").on("click", function (){
    	j++;
    	var rowHtml = '<tr><td><input type="hidden" value="" name="id[]"><div class="form-group"><input type="text" class="form-control m-input" onkeyup="modelSearch('+j+')" onchange="handleModelSelection('+j+')" id="mould_name_'+j+'" list="modelLIst_'+j+'" value="" name="mould_name[]"    placeholder="Model Name" required="required" /><datalist id="modelLIst_'+j+'"></datalist></div></td><td><input type="text" class="form-control m-input" id="sap_code_'+j+'" name="sap_code[]"  value=""   placeholder="FG/SAP Code" required="required" /></td><td><input type="number" class="form-control m-input" id="no_of_cavities_'+j+'" name="no_of_cavities[]" min="1"  value="1"   placeholder="No. Of Cavities" required="required" /></td><td><input type="number" class="form-control m-input" id="active_cavities_'+j+'" name="active_cavities[]" min="1" value="1"    placeholder="No. of Active Cavities" required="required" /></td><td><input type="number" class="form-control m-input" id="cavity_weight_'+j+'" name="cavity_weight[]" value=""    placeholder="e.g. 12" required="required" /></td><td><input type="number" class="form-control m-input" id="energy_multipler_'+j+'" name="energy_multipler[]" value=""    placeholder="Energy Multiplier" required="required" /></td><td class="model-col-ict"><input type="number" class="form-control m-input" id="ideal_cycle_time_'+j+'" name="ideal_cycle_time[]" min="1" value="1"   placeholder="e.g. 1500" required="required" /><span class="model-unit-note">1 sec = 1000 ms</span></td><td><input type="file" accept="image/*" class="form-control m-input"  name="model_image[]"></td><td align="center"><a class="unitkpideleterow" data-id="" href="javascript:void(0)"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"></a></td></tr>';
		// <td><input type="number" class="form-control m-input" name="ict_frequency[]" min="0" value=""    placeholder="No. of Active Cavities" required="required" /></td>
    	$("#sample_2").append(rowHtml);
    	// var rowHtml = '<div class="row col-md-12" id="rowId_'+j+'" ><div class="col-md-3"><div class="form-group"><input type="hidden" value="" name="id[]"><input type="text" class="form-control m-input" name="mould_name[]"    placeholder="Model Name"/></div></div><div class="col-md-2"><div class="form-group"><input type="number" class="form-control m-input" min="1" name="no_of_cavities[]"    placeholder="No. Of Cavities"/></div></div><div class="col-md-2"><div class="form-group"><input type="number" class="form-control m-input" min="1" name="active_cavities[]"    placeholder="No. of Active Cavities"/></div></div><div class="col-md-3"><div class="form-group" style="display: flex;" ><input type="number" class="form-control m-input" min="1" name="ideal_cycle_time[]"    placeholder="Ideal Cycle Time"/></div></div><div class="col-md-2"><div class="form-group" style="display: flex;"><input type="number" class="form-control m-input" name="ict_frequency[]" min="0" value="0" placeholder="No. of Active Cavities"/><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" data-id="" data-rel="checkboxOptionTable" onclick="functionDeleteRow('+j+')" ></i></div></div></div>';
    	// $(".boxList").append(rowHtml);
    });
    $(document).on('click','.unitkpideleterow',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var dtConfirmTarget = $(this);
//@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
    if (result.isConfirmed) {
                dtConfirmTarget.parent().parent().remove();
                // deletebooleanKPI(id);
            
    }
});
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
        	//@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
    if (result.isConfirmed) {
				$(divRow).remove();
	        
    }
});
        }else{
        	$(divRow).remove();
        }
    }

	function modelSearch(index = 1) {
		var sap_code = "#sap_code_"+index;
		var no_of_cavities = "#no_of_cavities_"+index;
		var active_cavities = "#active_cavities_"+index;
		var cavity_weight = "#cavity_weight_"+index;
		var energy_multipler = "#energy_multipler_"+index;
		var ideal_cycle_time = "#ideal_cycle_time_"+index;

		var query = document.getElementById('mould_name_' + index).value; // Get search input
		if(query.length > 0) {
			// Use AJAX to send the query to the server
			$.ajax({
				url: site_url+'admin/settings/digital_twin/DigitaltwinController/search_model_list', // The PHP file to handle the search
				type: 'GET',
				data: { search: query }, // Send the search query
				success: function(response) {
					var option_list = JSON.parse(response);
					if(option_list != ''){
						document.getElementById('modelLIst_' + index).innerHTML = option_list; // Update the result div
					}else{
						$(sap_code).val("");
						$(no_of_cavities).val("");
						$(active_cavities).val("");
						$(cavity_weight).val("");
						$(energy_multipler).val("");
						$(ideal_cycle_time).val("");
						document.getElementById('modelLIst_' + index).innerHTML = '';
					}
				}
			});
		} else {
			$(sap_code).val("");
			$(no_of_cavities).val("");
			$(active_cavities).val("");
			$(cavity_weight).val("");
			$(energy_multipler).val("");
			$(ideal_cycle_time).val("");
			document.getElementById('modelLIst_' + index).innerHTML = ''; // Clear results if no input
		}
	}

	function handleModelSelection(index = 1) {
		var input = document.getElementById('mould_name_'+ index);
        var selectedValue = input.value; // Get the selected or typed value

		var sap_code = "#sap_code_"+index;
		var no_of_cavities = "#no_of_cavities_"+index;
		var active_cavities = "#active_cavities_"+index;
		var cavity_weight = "#cavity_weight_"+index;
		var energy_multipler = "#energy_multipler_"+index;
		var ideal_cycle_time = "#ideal_cycle_time_"+index;

		if(selectedValue != ""){
			$.ajax({
				url: site_url+'admin/settings/digital_twin/DigitaltwinController/get_model_data', // The PHP file to handle the search
				type: 'GET',
				data: { selectedValue: selectedValue }, // Send the search query
				success: function(response) {
					var option_list = JSON.parse(response);
					if(option_list != ''){
						// console.log(option_list);
						$(sap_code).val(option_list.sap_code);
						$(no_of_cavities).val(option_list.no_of_cavities);
						$(active_cavities).val(option_list.active_cavities);
						$(cavity_weight).val(option_list.cavity_weight);
						$(energy_multipler).val(option_list.energy_multipler);
						$(ideal_cycle_time).val(option_list.ideal_cycle_time);
					}else{
						$(sap_code).val("");
						$(no_of_cavities).val("");
						$(active_cavities).val("");
						$(cavity_weight).val("");
						$(energy_multipler).val("");
						$(ideal_cycle_time).val("");
					}
				}
			});
		}else{
			$(sap_code).val("");
			$(no_of_cavities).val("");
			$(active_cavities).val("");
			$(cavity_weight).val("");
			$(energy_multipler).val("");
			$(ideal_cycle_time).val("");
		}
    }
</script>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
