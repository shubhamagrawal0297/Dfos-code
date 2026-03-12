<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"production_planning"));

$sr_no = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sr_no");
$sku = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sku");
$sku_code = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sku_code");
$total_quantity = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"total_quantity");
$produced_quantity = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"produced_quantity");
$remainig_quantity = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"remainig_quantity");
$start_date = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"start_date");
$end_date = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"end_date");
$created_at = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"created_at");
$action = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"action");
$this->load->view("layout/header");
?>
<style type="text/css">
	.timeEnd, .dateEnd{
		background-color: #fff !important;
	}
</style>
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
                            <h3 class="m-portlet__head-text">
                            	<span>Quantity Based Sku Production Planning Add</span>
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url('admin/material/MaterialSKUController/planProductionStore');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<input type="hidden" name="location_id" value="<?=$location_id;?>">
					<input type="hidden" name="plan_production_type" value="quantity" >
					<div class="m-portlet__body">

						<div class="row">
							<div class="row col-md-12">
								<div class="col-md-2"><label>Select SKU</label></div>
								<div class="col-md-2"><label>Total Quantity</label></div>
								<div class="col-md-2"><label>Start Date</label></div>
								<!-- <div class="col-md-2"><label>Start Time</label></div> -->
								<div class="col-md-2"><label>End Date</label></div>
								<!-- <div class="col-md-2"><label>End Time</label></div> -->
							</div>
							<div class="boxList" style="width:100%;" >
								<div class="row col-md-12" id="rowId_1">
									<div class="col-md-2">
										<div class="form-group">
											<!-- onchange="functionModelChange('1')"  -->
											<input type="hidden" value="<?=(!empty($edit_data) ? $edit_data[0]->id : '');?>" name="id[]">
											<select class="form-control m-input m-select2"  id="modelId_1"   name="sku_id[]" >
												<option value="">Select SKU</option>
												<?php if(!empty($mould_list)) : ?>
													<?php foreach ($mould_list as $key => $value) : ?>
														<option value="<?=$value->materialtype_id;?>" <?=(!empty($edit_data[0]) && $edit_data[0]->sku_id == $value->materialtype_id ? 'selected' : '');?>><?=$value->material_type.'-'.$value->material_sku_code;?></option>
													<?php endforeach; ?>
												<?php endif; ?>
											</select>
										</div>
									</div>

									<div class="col-md-2">
										<!-- onkeydown="functionModelChange('1')"  -->
										<input type='number' class="form-control m-input" name="total_plan_production[]" id="totalProduction_1"  value="<?=(!empty($edit_data) ? $edit_data[0]->total_production_quantity : 0);?>"  />
									</div>
									<div class="col-md-2">
										<div class='input-group date' id='datefilter'>
											<!-- onchange="functionModelChange('1')"  -->
			                                <input type='text' name="start_date[]"  class="form-control m-input startDate_1" value="<?=(!empty($edit_data) && $edit_data[0]->start_date != '0000-00-00' ? date('m/d/Y',strtotime($edit_data[0]->start_date)) : date('m/d/Y'));?>"   placeholder="MM/DD/YYYY"/>
			                                <span class="input-group-addon">
			                                    <i class="la la-calendar"></i>
			                                </span>
			                            </div>
									</div>
									<div class="col-md-2">
										<div class='input-group date' id='datefilter1'>
			                                <input type='text' name="end_date[]" class="dateEnd form-control m-input endDate_1" value="<?=(!empty($edit_data) && $edit_data[0]->end_date != '0000-00-00' ? date('m/d/Y',strtotime($edit_data[0]->end_date)) : date('m/d/Y'));?>"   placeholder="MM/DD/YYYY"/>
			                                <span class="input-group-addon">
			                                    <i class="la la-calendar"></i>
			                                </span>
			                            </div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            <div class="col-8 text-left">
							<?php if(empty($edit_data)){ ?>
                            	<strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong>
                        	<?php } ?>
                            </div>
                            <div class="col-4 text-right">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?=site_url();?>admin/material/sku/material/production/list" class="btn btn-secondary"> Cancel</a>
                            </div>
                        </div>
					</div>
				</form>
            </div>

            <div class="form-group">
                <style type="text/css">
                    ul#menu li {
                        display:inline;
                    }
                </style>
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
                                            Data Bulk Upload
                                        </h3> 
                                    </div>
                                </div>
                                <br>
                                <p id="textId" style="font-size: 16px;text-align:right; display:none;color:darkblue;">
                                Data Inserted Successfully 
                                </p>
                            </div>
                            <?php
                            // print_r($this->session->flashdata());
                             if($this->session->flashdata('success_csv')){ ?>
                                <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                                    <?php echo $this->session->flashdata('success_csv'); ?>
                                </div> 
                            <?php } if($this->session->flashdata('error_csv')){ ?>
                                <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                                    <?php echo $this->session->flashdata('error_csv'); ?>
                                </div> 
                            <?php } ?>
                            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/material/sku/material/production/upload" id="InsertReport" enctype="multipart/form-data">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <div class="m-portlet__body">
                                    <div class="col-12 row">
                                        <div class="col-md-5"> 
                                            <div class="form-group m-form__group row">
                                                <input class="form-control m-input" type="file" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" id="data_file" name="data_file" required="">
                                            </div>
                                        </div>
                                        <div class="col-3">
                         
                                            <button type="submit" class="btn btn-primary record">Upload</button>&nbsp; 
                                        </div>
                                        <div class="col-3">
                                            <a class="btn btn-warring btn-log-view" onclick="get_log()" title="Log Report" ><i class="fa fa-folder-open-o"></i> Log Report</a>
                                        </div>
                                    </div>
                                    <br>
                                    <a style="margin-left:32px;" href="<?php echo base_url(); ?>sample_csv/production_planning.xlsx" download="">Download sample file</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body table-responsive">
			<!--begin: Datatable -->
			<table id="sample_1" class=" table-bordered display nowrap" style="width:100%">
				<thead>
					<tr> 

						<?php if($sr_no->is_display): ?>
                            <th><?=$sr_no->columnName;?></th>
                        <?php endif;?>

                        <?php if($sku->is_display): ?>
                            <th><?=$sku->columnName;?></th>
                        <?php endif;?>

                        <?php if($sku_code->is_display): ?>
                            <th><?=$sku_code->columnName;?></th>
                        <?php endif;?>

                        <?php if($total_quantity->is_display): ?>
                            <th><?=$total_quantity->columnName;?></th>
                        <?php endif;?>

                        <?php if($produced_quantity->is_display): ?>
                            <th><?=$produced_quantity->columnName;?></th>
                        <?php endif;?>

                        <?php if($remainig_quantity->is_display): ?>
                            <th><?=$remainig_quantity->columnName;?></th>
                        <?php endif;?>

                        <?php if($start_date->is_display): ?>
                            <th><?=$start_date->columnName;?></th>
                        <?php endif;?>

                        <?php if($end_date->is_display): ?>
                            <th><?=$end_date->columnName;?></th>
                        <?php endif;?>

                        <?php if($intransit->is_display): ?>
                            <th><?=$intransit->columnName;?></th>
                        <?php endif;?>

                        <?php if($created_at->is_display): ?>
                            <th><?=$created_at->columnName;?></th>
                        <?php endif;?>

                        <?php if($action->is_display): ?>
                            <th><?=$action->columnName;?></th>
                        <?php endif;?>
					</tr>
				</thead>
				<tbody>
					
						<?php foreach ($plan_list as $key => $row) { ?>
                   
							<tr>
								<?php if($sr_no->is_display): ?>
		                            <td><?php echo $key+1; ?></td>
		                        <?php endif;?>

		                        <?php if($sku->is_display): ?>
		                            <td><?php 
									$this->db->select('*');
							        $this->db->from('material_types');
							        $this->db->where('materialtype_id ', $row->sku_id);
							        $query = $this->db->get();
	                                $rows = $query->row_array(); 
	                                echo $rows['material_type'];
                                    ?>
								</td>
		                        <?php endif;?>

		                        <?php if($sku_code->is_display): ?>
		                            <td><?=$rows['material_sku_code'];?></td>
		                        <?php endif;?>

		                        <?php if($total_quantity->is_display): ?>
		                            <td><?=$row->total_production_quantity; ?></td>
		                        <?php endif;?>

		                        <?php if($produced_quantity->is_display): ?>
		                            <td><?=$row->produced_qty; ?></td>
		                        <?php endif;?>

		                        <?php if($remainig_quantity->is_display): ?>
		                            <td><?=$row->remaining; ?></td>
		                        <?php endif;?>

		                        <?php if($start_date->is_display): ?>
		                            <td><?=$row->start_date; ?></td>
		                        <?php endif;?>

		                        <?php if($end_date->is_display): ?>
		                            <td><?=$row->end_date; ?></td>
		                        <?php endif;?>

		                        <?php if($intransit->is_display): ?>
		                             <td><?=$value->total_internal_intransit; ?></td>
		                        <?php endif;?>

		                        <?php if($created_at->is_display): ?>
		                            <td><?php echo $row->created_at; ?></td>
		                        <?php endif;?>

		                        <?php if($action->is_display): ?>
		                            <td>
								<?php if(!$row->is_booked){ ?>
									<a href="<?=site_url('admin/material/sku/material/production/list');?>?plan_id=<?=$row->id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
								
									<a class="btn action_btn" href="<?=site_url('admin/material/MaterialSKUController/deleteplanProduction/');?><?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
									<?php } else { ?>
									 <strong>Booked</strong>
									<?php } ?>
								</td>
		                        <?php endif;?>
								<!-- <td><?php echo $row->start_time; ?></td> -->
								<!-- <td><?php echo $row->end_time; ?></td> -->
							</tr>
						<?php } ?>
					
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>

<div class="modal fade" id="machineMetadata" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <?=$dylabels->resource_label;?> Excel Import Log-Data
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="machine-metadata"></div>
      </div>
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
    $('#start_time').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    $('#datefilter').datepicker({
        'dateFormat': 'dd-mm-yy',
        todayBtn: "linked",
        // clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });

     $('#datefilter1').datepicker({
        'dateFormat': 'dd-mm-yy',
        todayBtn: "linked",
        // clearBtn: true,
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
    	// onchange="functionModelChange('+j+')"
    	// onkeydown="functionModelChange('+j+')"
    	// onchange="functionModelChange('+j+')" 
    	// onchange="functionModelChange('+j+')"
    	// var rowHtml = '<div class="row col-md-12" id="rowId_'+j+'" ><div class="col-md-2"><div class="form-group"><input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->id : '');?>" name="id[]"><select class="form-control m-input" id="modelId_'+j+'"   name="sku_id[]"  ><option value="">Select SKU</option><?php if(!empty($mould_list)) : ?><?php foreach ($mould_list as $key => $value) : ?><option value="<?=$value->materialtype_id;?>" ><?=$value->material_type;?></option><?php endforeach; ?><?php endif; ?></select></div></div><div class="col-md-2"><input type="number" class="form-control m-input" name="total_plan_production[]"  id="totalProduction_'+j+'"   value="0"  /></div><div class="col-md-2"><div class="input-group date datefilter" id="datefilter"><input type="text" name="start_date[]" class="form-control m-input startDate_'+j+'" value="<?=date('m/d/Y');?>"   placeholder="MM/DD/YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2" style="display:flex;"><div class="form-group"><input class="form-control m-input start_time startTime_'+j+'" id="start_time" type="text"  value="" name="start_time[]" required="" placeholder="00:00:00" ></div></div><div class="col-md-2"><div class="input-group date"><input type="text" name="end_date[]" class="dateEnd form-control m-input endDate_'+j+'" value="<?=date('m/d/Y');?>"   placeholder="MM/DD/YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2"><div class="form-group" style="display: flex;" ><input class="timeEnd form-control m-input endTime_'+j+'" type="text" value="" name="end_time[]" required="" placeholder="00:00:00"  ><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('+j+')" data-id="" data-rel="checkboxOptionTable"></i></div></div></div>';
    	var rowHtml = '<div class="row col-md-12" id="rowId_'+j+'" ><div class="col-md-2"><div class="form-group"><input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->id : '');?>" name="id[]"><select class="form-control m-input" id="modelId_'+j+'"   name="sku_id[]"  ><option value="">Select SKU</option><?php if(!empty($mould_list)) : ?><?php foreach ($mould_list as $key => $value) : ?><option value="<?=$value->materialtype_id;?>" ><?=$value->material_type.'-'.$value->material_sku_code;?></option><?php endforeach; ?><?php endif; ?></select></div></div><div class="col-md-2"><input type="number" class="form-control m-input" name="total_plan_production[]"  id="totalProduction_'+j+'"   value="0"  /></div><div class="col-md-2"><div class="input-group date datefilter" id="datefilter"><input type="text" name="start_date[]" class="form-control m-input startDate_'+j+'" value="<?=date('m/d/Y');?>"   placeholder="MM/DD/YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div><div class="col-md-2"><div class="input-group date datefilter" id="datefilter1"><input type="text" name="end_date[]" class="dateEnd form-control m-input endDate_'+j+'" value="<?=date('m/d/Y');?>"   placeholder="MM/DD/YYYY"/><span class="input-group-addon"><i class="la la-calendar"></i></span></div></div></div>';
    	$(".boxList").append(rowHtml);
    	$('.start_time').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    	$('.datefilter').datepicker({
	        'dateFormat': 'dd-mm-yy',
	        todayBtn: "linked",
	        // clearBtn: true,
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

    	var start_time = $(startTime).val();
    	var start_date = $(startDate).val();
    	var resource_id = "<?=$location_id;?>";

    	if(called_count == 0){
    		if(!model_id){
	    		alert("Please Select SKU!");
	    		return false;
	    	}
	    	if(planProductionVal == 0){
	    		alert("Please Add Total Planned Production Value!");
	    		return false;
	    	}
    		// called_count++;
    		$.ajax({
    			url : site_url+"admin/settings/digital_twin/DigitaltwinController/checkTimeValidation_quantity",
	            type : 'GET',
	            data : {resource_id:resource_id,start_time:start_time,start_date:start_date},
	            cache: false,
	            timeout: 20000,
	            success : function(response_data) {    
                	var response_data = JSON.parse(response_data); 
                	if(response_data != 'false'){
                		alert(response_data);
                		// return false;
                	}
                	else{
                		$.ajax({
				            url : site_url+"admin/settings/digital_twin/DigitaltwinController/calculateendDate",
				            type : 'GET',
				            data : {model_id:model_id,start_time:start_time,start_date:start_date,planProductionVal:planProductionVal},
				            cache: false,
				            timeout: 20000,
				            success : function(response) {   
				            	called_count = 0;   
				                if(response && response !='' && response !='false'){
				                	var timestamp = response;
				                	
				                	// $(endTime).val(new Date(timestamp).toLocaleTimeString());
				                	var time  = new Date(timestamp).toLocaleTimeString().replace(/([\d]+:[\d]{2})(:[\d]{2})(.*)/, "$1$3");
				                	$(endDate).val(new Date(timestamp).toLocaleDateString("en-US"));
				                	$(endTime).val(time);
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
     function get_log(){
        var machine_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/material/MaterialSKUController/material_log_list',
            // data:{machine_id:machine_id},
            success:function(data){
                $(".machine-metadata").html(data);
                $('#machineMetadata').modal('toggle');
            }
        });
    };    

    $("#sample_1").on("click", ".status_btn", function(e, state){
    	var status = e.target.checked;
    	var planned_id = $(this).attr('rel');
    	status = status == true ? 'Active' : 'InActive';
    	// alert(status);
    	if(confirm("Are you sure want to "+status+"?")){
            $.ajax({
                type: 'get',
                url: site_url+'admin/settings/digital_twin/DigitaltwinController/changePlanStatus',
                data:{status:status,planned_id:planned_id},   
                success:function(res){
                	var response = JSON.parse(res);
                	if(response == "success"){
                		$("#stoppedId_"+planned_id).html('<label class="" style="color:red;">Stopped</label>');
                		// alert(response);
                	}
                }
            });
        }else{
            if(status == true){
                $(this).prop( "checked", false ).change();
            }else{
                $(this).prop( "checked", true ).change();
            }
        }

    });
    $('#modelId_1').select2({
        placeholder:"Select SKU"
    });
</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
