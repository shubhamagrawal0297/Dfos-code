<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">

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
                                Parameter
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/tags/insert">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <?php if(isset($tag_id)) { ?>
                        <input type="hidden" name="tag_id" value="<?=$tag_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
                        <div class="row col-md-12">
							
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										PLC Device
									</label>
									<span id="alert">*</span>
									<select class="form-control inputclass" name="plc_name_id" id="plc_name_id" required >
										<option value="">---Select Device---</option>
									   <?php  foreach ($plc_list_name as $key => $value) {
										   //print_r($value); exit;
										   if(isset($edit_data)){
											   $plc_dive_name = $this->Sitefunction->getIdWiseData("device_allocation","device_id",$edit_data->device_id);
										   }
										?>
											
											<option value="<?=$value->device_id;?>" <?=isset($edit_data) && $value->device_id == $plc_dive_name->plc_id ? 'selected' : '';?>><?=$value->plc_name;?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div>
							
							<div class="col-md-4">
								   <div class="form-group m-form__group row">
										<label for="example-text-input" class="form-label">
											Resource
										</label>
										<span id="alert">*</span>
										<select class="form-control inputclass" name="resource_name" id="resource_name" required>
									</select>
									</div>
							</div>
							
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Parameter Group Name
                                    </label>
									<span id="alert">*</span>
                                    <select class="form-control inputclass" name="tag_group_id" id="tag_group_name">
									</select required>
                                </div>
                            </div>
						
                        </div>
                    <div class="row col-md-12" style="margin-top: 20px;">
					
							<div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Parameter Type
                                    </label>
									<span id="alert">*</span>
                                    <input class="form-control m-input inputclass" type="text" value="<?=isset($tag_group_id) ? $edit_data->tag_group_name : '';?>" id="tag_type" name="tag_type" required>
                                        
                                    </select>
                                </div>
                            </div>
							
						<div class="col-md-4">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Function Call
                                </label>
								<span id="alert">*</span>
                                <select class="form-control m-input inputclass" name="function_call" id="function_call" required>
                                    <option value="">Select Function Call</option>
                                    <option value="1">Holding Register</option>
                                    <option value="2">Input Register</option>
                                    <option value="3">Coil Status</option>
                                    <option value="4">Input Status</option>
                                </select>
                            </div>
                        </div>
					
						<div class="col-md-4">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Register Address
                                </label>
								<span id="alert">*</span>
                                <input class="form-control m-input inputclass" type="text" id="register_address" name="register_address" required>
                            </div>
                        </div>
					
                    
                    </div>
					
					
					<div class="row col-md-12" style="margin-top: 20px;">
					
						<div class="col-md-3">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Data Type(type)
                                </label>
                                <select class="form-control inputclass" name="data_type" id="data_type">
                                    <option value="float32">float32</option>
                                    <option value="float64">float64</option>
                                    <option value="int16">int16</option>
                                    <option value="int32">int32</option>
                                    <option value="uint32">uint32</option>
                                    <option value="uint32">uint32</option>
                                    <option value="bits">bits</option>
                                </select>
                            </div>
                        </div>
							
						<div class="col-md-3">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Data Type(Endian)
                                </label>
                                <select class="form-control inputclass" name="data_type_endian" id="data_type_endian">
                                    <option value="Endian1">Endian1</option>
                                    <option value="Endian2">Endian2</option>
                                </select>
                            </div>
                        </div>
					
						<div class="col-md-3">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label" style="font-size: 12px;">
                                    Data Type(Byteswap)
                                </label>
                                <select class="form-control inputclass" name="data_type_byteswap" id="data_type_byteswap">
                                    <option>Select Type(Byteswap)</option>
                                    <option value="Byteswap1">Byteswap1</option>
                                    <option value="Byteswap2">Byteswap2</option>
                                </select>
                            </div>
                        </div>
						
						
						<div class="col-md-3">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Data Size
                                </label>
                                <input class="form-control m-input inputclass" type="text" value="" id="data_size" name="data_size">
                            </div>
                        </div>
                    
                    </div>
					
					<div class="row col-md-12" style="margin-top: 20px;">
                        <div class="col-md-5">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Multiplication Factor
                                </label>
                                <input class="form-control m-input inputclass" type="text" value="<?=isset($device_id) ? $edit_data->multiplication_factor : '';?>" id="multiplication_factor" name="multiplication_factor">
                            </div>
                        </div>
						
                        <div class="col-md-2">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label" style="margin-top: 15%;">
                                    <b>Scaling :</b>
                                </label>
                            </div>
                        </div>
                         <div class="col-md-1"> 
                            <input class="form-control m-input inputclass" type="text" id="scaling_1" name="scaling_1" style="margin-top: 15%;">
                        </div>
                         <div class="col-md-1"> 
                            <input class="form-control m-input inputclass" type="text" id="scaling_2" name="scaling_2" style="margin-top: 15%;">
                        </div>
                         <div class="col-md-1"> 
                            <input class="form-control m-input inputclass" type="text" id="scaling_3" name="scaling_3" style="margin-top: 15%;">
                        </div>
                         <div class="col-md-1"> 
                            <input class="form-control m-input inputclass" type="text" id="scaling_4" name="scaling_4" style="margin-top: 15%;">
                        </div>
                    </div>	
				    </div>
                    <!--<div class="m-portlet__foot m-portlet__foot--fit">-->
                    <div>
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-9"></div>
                                <div class="col-3">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button>
                                </div>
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
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
				 <thead>
                    <tr>
                        
						
                        <th title="Field #4">
                            Action
                        </th>
						<th title="Field #2">
                            Parameter Name
                        </th>
						<th title="Field #2">
                            PLC Device
                        </th>
						<th title="Field #2">
                            Resource
                        </th>
						<th title="Field #2">
                            Parameter Group Name
						</th>
						<th title="Field #2">
                            Function Call
                        </th>
						<th title="Field #2">
                            Register Address
                        </th>
						<th title="Field #2">
                            Data Type(type)
                        </th>
						
						<th title="Field #2">
                            Data Type(Endian)
                        </th>
						<th title="Field #2">
                            Data Type(Byteswap)
                        </th>
						<th title="Field #2">
                            Data Size
                        </th>
						<th title="Field #2">
                            Multiplication Factor
                        </th>
						<th title="Field #2">
                            Scaling 1
                        </th>
						<th title="Field #2">
                            Scaling 2
                        </th>
						<th title="Field #2">
                            Scaling 3
                        </th>
						<th title="Field #2">
                            Scaling 4
                        </th>
                    </tr>
                </thead>
				                </thead>
               <tbody>
                    <?php
                        if($tags_list !=''){
							$i=1;
                            foreach ($tags_list as $key => $value) {
                              // print_r($value);
                    ?>
                    <tr>
                         
                        <td>
                            <a href="<?=site_url();?>admin/tagsEdit/<?=$value->tag_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/tagsDelete/<?=$value->tag_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
						<td><?=$value->tag_type?></td>
						<td><?=$value->plc_name?></td>
						<td><?=$value->location_name?></td>
						<td><?=$value->tag_group_name?></td>
						<td><?php
						
						if($value->function_call=='1'){
							echo "Holding Register";
						}if($value->function_call=='2'){
							echo "Input Register";
						}if($value->function_call=='3'){
							echo "Coil Status";
						}if($value->function_call=='4'){
							echo "Input Status";
						}
						
						
						?></td>
						<td><?=$value->register_address?></td>
						<td><?=$value->data_type?></td>
						<td><?=$value->data_type_endian?></td>
						<td><?=$value->data_type_byteswap?></td>
						<td><?=$value->data_size?></td>
						<td><?=$value->multiplication_factor?></td>
						<td><?=$value->scaling_1?></td>
						<td><?=$value->scaling_2?></td>
						<td><?=$value->scaling_3?></td>
						<td><?=$value->scaling_4?></td>
						
						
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

<!-- datatable export -->
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<!--  end  -->

<script type="text/javascript">
	$('#industry_id').select2({
		placeholder:"Select Industry"
    });  
    $('#html_table').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "paging": false,
        "scrollX": true,
    });

    $(document).on('click', '.resetFilter', function(){
    	$('#html_table').DataTable().destroy();

    	$("#html_table").DataTable({
	      	order: [],
	        dom: 'lBfrtip',
	        "paging": false,
	        "scrollX": true,
	    });
    });
</script>
<script type="text/javascript">
$(function () {
	$('input[name="fixed_frequency"]').change(function(){
		$("#frequencyshow").hide();
		if($(this).is(":checked")){
			if($(this).val() == '2'){
				$("#frequencyshow").show();
			}
		}
		
	});
 });
</script>
<?php if(isset($tag_id) && $tag_id !='') { ?>
<script type="text/javascript">
	var tag_id = "<?=$tag_id;?>";
	$.ajax({
	    url : site_url+"admin/computervision/ComputerVisionController/getTagEditAllData",
	    type : 'GET',
	    data : {tag_id:tag_id},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
		
		//console.log(data);
		 var data = JSON.parse(data);
				
	        	$.each(data, function(key, value) { 
				var plc_id=value.plc_id;
					$('#plc_name_id').val(plc_id);
					$('#tag_type').val(value.tag_type);
					$('#function_call').val(value.function_call);
					$('#register_address').val(value.register_address);
					$('#data_type').val(value.data_type);
					$('#data_type_endian').val(value.data_type_endian);
					$('#data_type_byteswap').val(value.data_type_byteswap);
					$('#data_size').val(value.data_size);
					$('#multiplication_factor').val(value.multiplication_factor);
					$('#scaling_1').val(value.scaling_1);
					$('#scaling_2').val(value.scaling_2);
					$('#scaling_3').val(value.scaling_3);
					$('#scaling_4').val(value.scaling_4);
					getEditResourse(plc_id,value.device_id,value.tag_group_id);
				});
	    },
	    error : function(request,error)
	    {
	        $("#loading_ajax").hide();
	        return;
	    }
	});
	
	
	function getEditResourse(plc_id, deviceid, tagid){

		$.ajax({
	    url : site_url+"admin/computervision/ComputerVisionController/getResourceListAjax",
	    type : 'GET',
	    data : {location_resource_id:plc_id},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
		
		//console.log(data);
	    	$('#resource_name').find('option').remove(); 
	    	
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
				//alert("plc_id"+plc_id+" "+"deviceid"+deviceid);
	        	$.each(data, function(key, value) {   
				     $('#resource_name').append($("<option></option>")
				                    .attr("value",value.device_id)
				                    .text(value.location_name)); 
				});
				$('#resource_name').val(deviceid);
				getEditTagName(deviceid, tagid);
				/* edit code */
	        	if(typeof device_id !='undefined'){
					$('#resource_name option[value="'+device_id+'"]').attr("selected","selected");

					if(typeof device_id !='undefined'){
						$("#resource_name").val(device_id).trigger('change');
					}
				}
				/* end */
	        }
	    },
	    error : function(request,error)
	    {
	        $("#loading_ajax").hide();
	        return;
	    }
	});
	}
	
	function getEditTagName(deviceid,tagid){
		
		$.ajax({
	    url : site_url+"admin/computervision/ComputerVisionController/getTagGroupNameAjax",
	    type : 'GET',
	    data : {resource_name:deviceid},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
		
		//console.log(data);
	    	$('#tag_group_name').find('option').remove(); 
			$('#tag_group_name').append($("<option></option>").attr("value",'').text("---Select Resource---"));
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#tag_group_name').append($("<option></option>")
				                    .attr("value",value.tag_group_id)
				                    .text(value.tag_group_name)); 
				});
				//alert(tagid);
			$('#tag_group_name').val(tagid);
				/* edit code */
	        	if(typeof tag_group_id !='undefined'){
					$('#tag_group_name option[value="'+tag_group_id+'"]').attr("selected","selected");

					if(typeof tag_group_id !='undefined'){
						$("#tag_group_name").val(tag_group_id).trigger('change');
					}
				}
				/* end */
	        }
	    },
	    error : function(request,error)
	    {
	        $("#loading_ajax").hide();
	        return;
	    }
	});
	}
	
	
</script>	
<?php } ?>

<script type="text/javascript">
    $('#locationList').select2({
        placeholder:"Select Resource"
    }); 


     function getLocation(department_id){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/locationListFromDepartment",
            type : 'GET',
            data : {department_id:department_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $('#locationList').find('option').remove();
                $('#locationList').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);

                    $.each(data, function(key, value) { 
                        $('#locationList').append($("<option></option>")
                                        .attr("value",value.location_id)
                                        .text(value.location_name)); 
                    });

                    if(typeof location_id !='undefined'){
                    $('#locationList option[value="'+location_id+'"]').attr("selected","selected");
                    getMachine(location_id)
                   }              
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
    $("#departmentList").on("change",function(){
        var department_id = $(this).val();
        getLocation(department_id);
    });

    if(typeof department_id_edit !='undefined'){
        getLocation(department_id_edit);
    }
</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
