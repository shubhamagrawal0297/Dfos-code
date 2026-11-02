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
                		<div class="m-portlet__head-title" style="width:100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">Rejection Add</span>
                            	<!-- <a style="float: right;" href="<?=site_url('admin/resource/iot/matrix/setting/');?><?=$location_id?>" class="btn btn-blueButton "> Back</a> -->
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/addRejectionData');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12">
								<div class="col-md-2"><label>Resource</label></div>
								<div class="col-md-2"><label>Model Name</label></div>
								<div class="col-md-2"><label>Date</label></div>
								<div class="col-md-1"><label>Start Time</label></div>
								<div class="col-md-1"><label>End Time</label></div>
								<div class="col-md-2">Rejection Count</div>
								<div class="col-md-2">Rejection reason</div>
							</div>
							<div class="boxList" style="width:100%;" >
								<div class="row col-md-12" id="rowId_1">
									<div class="col-md-2">
										<div class="form-group">
											<input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->id : '');?>" name="id[]">
											<select class="form-control m-input" name="location_id[]" onchange="resourceChange(this,'1')" >
												<option value="">Select Resource</option>
												<?php if(!empty($locations)) : ?>
													<?php foreach ($locations as $lkey => $lvalue) : ?>
														<option value="<?=$lvalue->location_id;?>" <?=(!empty($edit_data) && $edit_data->resource_id == $lvalue->location_id ? 'selected' : '');?>><?=$lvalue->location_name;?></option>
													<?php endforeach; ?>
												<?php endif; ?>
											</select>
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											<select class="form-control m-input" name="model_id[]" id="modelID_1" >
												<option value="">Select Model</option>
												<?php if(!empty($mould_list)) : ?>
													<?php foreach ($mould_list as $key => $value) : ?>
														<option value="<?=$value->mould_id;?>" <?=(!empty($edit_data) && $edit_data->model_id == $value->mould_id ? 'selected' : '');?>><?=$value->mould_name;?></option>
													<?php endforeach; ?>
												<?php endif; ?>
											</select>
										</div>
									</div>
									<div class="col-md-2">
										<div class='input-group date' id='datefilter'>
			                                <input type='text' name="formdate[]" class="form-control m-input" value="<?=(!empty($edit_data) ? date('m/d/Y',strtotime($edit_data->rejection_date)) : date('m/d/Y'));?>" readonly  placeholder="MM/DD/YYYY"/>
			                                <span class="input-group-addon">
			                                    <i class="la la-calendar"></i>
			                                </span>
			                            </div>
									</div>
									<div class="col-md-1  pr-0">
										<div class="form-group">
											<input class="form-control m-input" id="start_time" type="text" value="<?=(!empty($edit_data) ? $edit_data->rejection_starttime : '');?>" name="start_time[]" required="" placeholder="00:00:00" readonly >
										</div>
									</div>
									<div class="col-md-1  pr-0">
										<div class="form-group"  >
											<input class="form-control m-input" id="end_time" type="text" value="<?=(!empty($edit_data) ? $edit_data->rejection_endtime : '');?>" name="end_time[]" required="" placeholder="00:00:00" readonly >
											
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											<input type="number" class="form-control m-input" name="rejection_count[]" value="<?=(!empty($edit_data) ? $edit_data->rejection_count : 0);?>">	
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group" style="display: flex;">
											<input type="text" class="form-control m-input" name="rejection_reason[]" value="<?=(!empty($edit_data) ? $edit_data->rejection_reason : '');?>">	
											<i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('1')" data-id="" data-rel="checkboxOptionTable"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            <div class="col-8 text-left">
                            	<strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong>
                            </div>
                            <div class="col-4 text-right">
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
						<th>Sr.No</th>
						<th>Resource</th>
						<th>Model Name</th>
						<th>Rejection Date</th>
						<th>Start Time</th>
						<th>End Time</th>
						<th>Rejection Count</th>
						<th>Rejection Reason</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($rejection_list)) : $i = 0; ?>
						<?php foreach ($rejection_list as $key => $row) {
							$location = $this->Sitefunction->getIdWiseData("locations","location_id",$row->resource_id);
							$moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$row->model_id);
							$i++;
							?>
							<tr>
								<td><?=$i;?></td>
								<td><?=(!empty($location) ? $location->location_name : '');?></td>
								<td><?=(!empty($moulddata) ? $moulddata->mould_name : '');?></td>
								<td><?=$row->rejection_date;?></td>
								<td><?=$row->rejection_starttime;?></td>
								<td><?=$row->rejection_endtime;?></td>
								<td><?=$row->rejection_count;?></td>
								<td><?=$row->rejection_reason;?></td>
								<td>
									<a href="<?=site_url('admin/rejection/add/');?>?rejection_id=<?=$row->id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
									<a class="btn action_btn" href="<?=site_url('admin/settings/digital_twin/DigitaltwinController/deleteplanRejection/');?><?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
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
    $('#start_time').timepicker();
    $('#end_time').timepicker();
    $('#datefilter').datepicker({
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
    var j = 1;
    $(".addNewRow").on("click", function (){
    	j++;
    	var rowHtml = '<div class="row col-md-12" id="rowId_'+j+'" ><div class="col-md-2"><div class="form-group" ><input type="hidden" value="" name="id[]"><select class="form-control m-input" name="location_id[]" onchange="resourceChange(this,'+j+')" ><option value="">Select Resource</option><?php if(!empty($locations)) : ?><?php foreach ($locations as $lkey => $lvalue) : ?><option value="<?=$lvalue->location_id;?>" ><?=$lvalue->location_name;?></option><?php endforeach; ?><?php endif; ?></select></div></div><div class="col-md-2"><div class="form-group"><select class="form-control m-input" name="model_id[]" id="modelID_'+j+'" ><option value="">Select Model</option></select></div></div><div class="col-md-2"><div class="input-group date datefilter" id="datefilter"><input type="text" name="formdate[]" class="form-control m-input" value="<?=date('m/d/Y');?>" readonly placeholder="MM/DD/YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-1  pr-0"><div class="form-group"><input class="form-control m-input start_time" id="start_time" type="text" value="" name="start_time[]" required="" placeholder="00:00:00" readonly ></div></div><div class="col-md-1  pr-0"><div class="form-group"><input class="form-control m-input end_time" id="end_time" type="text" value="" name="end_time[]" required="" placeholder="00:00:00" readonly ></div></div><div class="col-md-2"><div class="form-group"><input type="number" class="form-control m-input" name="rejection_count[]" value="0"></div></div><div class="col-md-2"><div class="form-group" style="display: flex;"><input type="text" class="form-control m-input" name="rejection_reason[]" value=""><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('+j+')" data-id="" data-rel="checkboxOptionTable"></i></div></div></div>';
    	$(".boxList").append(rowHtml);
    	$('.start_time').timepicker();
    	$('.end_time').timepicker();
    	$('.datefilter').datepicker({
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
    function resourceChange(dataObj,indexId = "1"){
    	var modelID = "#modelID_"+indexId;
        $(modelID).find('option').remove();
        $(modelID).append($("<option></option>").attr("value",'').text("Select Model"));
    	var resource_id = $(dataObj).val();
        $.ajax({
            url : site_url+"admin/settings/digital_twin/DigitaltwinController/getModelList",
            type : 'GET',
            data : {resource_id:resource_id},
            cache: false,
            timeout: 20000,
            success : function(data) {      
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $(modelID).append($("<option></option>").attr("value",value.mould_id).text(value.mould_name)); 
                    });
                }
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
</script>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
