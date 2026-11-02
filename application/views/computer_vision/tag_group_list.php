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
                                Parameter Groups Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/tag_group/insert">

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($tag_group_id)) { ?>
                        <input type="hidden" name="tag_group_id" value="<?=$tag_group_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
                        <div class="row col-md-12">
							
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										PLC Device
									</label>
									<span id="alert">*</span>
									<select class="form-control inputclass" name="plc_name_id" id="plc_name_id" required>
										<option value="">---Select Device---</option>
									   <?php  foreach ($plc_list_name as $key => $value) {
										   
										   if(isset($edit_data)){
											   $plc_dive_name = $this->Sitefunction->getIdWiseData("ank_device_allocation","device_id",$edit_data->device_id);
											   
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
                                    <input class="form-control m-input inputclass" type="text" value="<?=isset($tag_group_id) ? $edit_data->tag_group_name : '';?>" id="tag_group_name" name="tag_group_name" required>
                                        
                                    </select>
                                </div>
                            </div>
						
                        </div>
                    <div class="row col-md-12" style="margin-top: 20px;">
					
					
					
					<div class="col-md-5">
						<div class="form-group m-form__group row">
							<label for="example-text-input" class="form-label">
								Collection Method
								
								<span id="alert">*</span>
								
							</label>
						<div style="margin-top: 35px;margin-left: -100px;">
							<input type="radio" id="report_by_exception" name="fixed_frequency" required value="1" <?php 
							if(isset($edit_data)){
								if($edit_data->collection_method=="1")
								{
									echo "checked";
								} 
							}else{
								echo "checked";
							}
							?>>&nbsp;
							<label for="Report By Exception">Report By Exception</label>&nbsp;
							
							
							<input  type="radio" id="fixed_frequency" name="fixed_frequency" required value="2" <?php 
							if(isset($edit_data)){
								if($edit_data->collection_method=="2")
								{
									echo "checked";
									
								} 
							}
							?>>&nbsp;
							<label for="Fixed Frequency">Fixed Frequency</label>
						</div>	
								
							
						</div>
                    </div>
				
				<?php if(isset($edit_data)){
								if($edit_data->collection_method=="2")
								{			
				?>
				
					<div class="col-md-2" style="margin-left: -100px;" id="frequencyshow">
						
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Frequency (Sec.)
                                </label>
                                <input class="form-control m-input inputclass" type="number" value="<?=isset($edit_data->frequency_sec) ? $edit_data->frequency_sec : '';?>" id="example-frequency-input" name="frequency_sec">
                            </div>
                    </div>
					
				<?php } } ?>	
				
				<div class="col-md-2" style="margin-left: -100px; display:none;" id="frequencyshow">	
					<div class="form-group m-form__group row">
						<label for="example-email-input" class="form-label">
							Frequency (Sec.)
						</label>
						<input class="form-control m-input inputclass" type="number" value="<?=isset($edit_data->frequency_sec) ? $edit_data->frequency_sec : '';?>" id="example-frequency-input" name="frequency_sec">
					</div>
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
                            PLC Name
                        </th>

						<th title="Field #2">
                            Resource Name
                        </th>
						
						<th title="Field #2">
                            Collection Method
                        </th>
						
						<th title="Field #2">
                            Frequency (Sec)
                        </th>
					</tr>
				</thead>
				                </thead>
               <tbody>
                    <?php
                        if($tag_group_list !=''){
							$i=1;
                            foreach ($tag_group_list as $key => $value) {
							   
                    ?>
                    <tr>
                       
                        <td>
                            <a href="<?=site_url();?>admin/taggroupEdit/edit/<?=$value->tag_group_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/tagDelete/list/<?=$value->tag_group_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
						<td><?=$value->tag_group_name;?></td>
						<td><?=$value->plc_name;?></td>
						<td><?=$value->location_name;?></td>
						<td><?php
							if($value->collection_method==1){
								echo $a = "Report By Exception";
							}else{
								echo $a = "Fixed Frequency";
							}
						
						?></td>
						<td><?=$value->frequency_sec;?></td>
						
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
<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var device_allocation_id = "<?=$edit_data->device_id;?>";
	//alert(device_allocation_id);
	getResourceNameList(device_allocation_id);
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
