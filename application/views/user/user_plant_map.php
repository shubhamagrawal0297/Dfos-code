<style type="text/css">
	div.area > .select2-container{
		border-radius: 0;
	}
	div.area > .select2-container > .selection > .select2-selection{
		border-radius: 0 !important;
	}
	#plantTableNew > thead{
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
        border: 0;
    }
</style>
<form action="<?=site_url('admin/user/UserController/mapPlantStore_new');?>" method="post">
	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	<input type="hidden" name="user_id" value="<?=$user_id;?>">
	<div class="row">
		<div class="col-md-6">
			<div class="form-group">
				<label class="form-label">Site</label>
				<select class="form-control" style="border-radius:0;" onchange="functionGetPlantList(this)" id="site_ids" name="site_id" disabled >
					<option value="">---Select Site---</option>
					<?php foreach ($site_list as $key => $value) { ?>
					<option value="<?=$value->site_id;?>"  <?=$user_data->site_id == $value->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
					<?php
						}
					?>
				</select>
			</div>
		</div>
		<!-- <div class="col-md-6">
			<div class="form-group">
				<label class="form-label">Plant</label>
				<select class="form-control" id="plant_ids" name="plant_id[]" multiple >
					<option value="">---Select Plant---</option>
				</select>
			</div>
		</div> -->
		<!-- <div class="col-md-12">
			<div class="form-group">
				<label class="form-label">Area</label>
				<select class="form-control" id="area_ids" name="area_ids[]" multiple>
					<option value="">---Select Area---</option>
				</select>
			</div>
		</div> -->
		<!-- <div class="col-md-6">
			<div class="form-group">
				<label class="form-label">Resource</label>
				<select class="form-control" id="resource_ids" name="resource_id">
					<option value="">---Select Resource---</option>
				</select>
			</div>
		</div> -->
	</div>
	<div class="row">
		<div class="col-md-12 table-responsive">
            <table class="table table-bordered display nowrap" style="width:100%" id="plantTableNew">
                <thead>
                    <tr>
                        <th>Plant</th>
                        <th>Area</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($user_plants)) { ?>
                    <?php foreach ($user_plants as $key => $row) { ?>
                    	<?php $area_list = $this->User->departmentList_plant_wise($row->plant_id);  ?>
                   	<tr>
                        <td>
                            <div class="form-group">
                            	<input type="hidden" name="id[]" value="<?=$row->id;?>">
                                <select class="form-control" style="border-radius:0;" onchange="functionGetAreaList(this,'<?=$key;?>')" id="plan_id" name="plan_id[]" >
									<option value="">---Select Plant---</option>
									<?php if(!empty($plant_list)) : ?>
										<?php foreach ($plant_list as $pkey => $prow) : ?>
											<option value="<?=$prow->plant_id;?>" <?=$row->plant_id == $prow->plant_id ? 'selected' : '';?> ><?=$prow->plant_name;?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
                            </div>
                        </td>
                        <td>
                            <div class="form-group area" style="display: inline-flex; width: 100%;" >
                                <select class="form-control area_id" style="border-radius:0;" id="area_id_<?=$key;?>" name="area_ids[]" multiple>
									<option value="">---Select Area---</option>
									<?php if(!empty($area_list)) : ?>
										<?php foreach ($area_list as $akey => $arow) : ?>
											<option value="<?=$arow->department_id;?>" <?=is_array($selected_area) && in_array($arow->department_id,$selected_area) ? 'selected' : '';?> ><?=$arow->department_name;?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
								<label style="width: 19%;padding-left: 10px;"><input type="checkbox" onchange="functionSelectAllEvent(this,'<?=$key;?>')" id="checkAll" name="checkAll"> Select All</label>
                            </div>
                        </td>
                        <td>
                            <i style="float: left;cursor: pointer;"  class="fa fa-close ml-3 remove_kpi" data-id="<?=$row->id;?>" data-id2="<?=$row->plant_id;?>" data-rel="checkboxOptionTable"></i>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php }else { ?>
                    <tr>
                        <td>
                            <div class="form-group">
                                <select class="form-control" style="border-radius:0;" onchange="functionGetAreaList(this,'0')" id="plan_id" name="plan_id[]" >
									<option value="">---Select Plant---</option>
									<?php if(!empty($plant_list)) : ?>
										<?php foreach ($plant_list as $pkey => $prow) : ?>
											<option value="<?=$prow->plant_id;?>" ><?=$prow->plant_name;?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
                            </div>
                        </td>
                        <td>
                            <div class="form-group area" style="display: inline-flex; width: 100%;" >
                                <select class="form-control area_id" style="border-radius:0;" id="area_id_0" name="area_ids[]" multiple>
									<option value="">---Select Area---</option>
								</select>
								<label style="width: 19%;padding-left: 10px;"><input type="checkbox" onchange="functionSelectAllEvent(this,'0')" id="checkAll" name="checkAll"> Select All</label>
                            </div>
                        </td>
                        <td>
                            <i style="float: left;cursor: pointer;"  class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="col-md-12  group-btn" style="text-align: right;margin-top: 15px;">
            <strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong>
            <button type="Submit" class="btn btn-success">Submit</button>
        </div>
	</div>
	<!-- <div class="row">
		<div class="col-10">
			<button type="Submit" class="btn btn-success">
				Submit
			</button>
		</div>
	</div> -->
</form>

<script type="text/javascript">
	var checksheet_sites = "<?=$user_data->site_id;?>";
	var checksheet_plants = "<?=$user_data->assigned_plants;?>";
	var checksheet_areas = "<?=$user_data->assigned_areas;?>";

</script>

<script type="text/javascript">
	$("#site_ids").change(function(e){
		var site_id = $(this).val();
		// getInfraPlants([site_id],"#plant_ids");
	});
	
	$("#plant_ids").change(function(e){
		var plant_id = $(this).val();
		// getInfraAreas(plant_id,"#area_ids");
	});
	
	$("#area_ids").change(function(e){
		//var area_id = $(this).val();
		//getInfraResources(area_id,"#resource_ids");
	});

	$(".area_id").select2({placeholder:"Select Area"});

	function functionSelectAllEvent(field,indextext){
		var areaids = "#area_id_"+indextext;
		if (field.checked) {
			$(areaids+" > option").prop("selected", "selected");
            $(areaids).trigger("change");
		}else{
			$(areaids).val('').change();
		}
	}

/*	$("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#resource_id > option").prop("selected", "selected");
            $("#resource_id").trigger("change");
	    }else{
	    	$("#resource_id").val('').change();
	    }
	});*/

</script>
<script type="text/javascript">
	<?php if(!empty($user_plants)) { ?>
        var q_countar = "<?=count($user_plants);?>";
    <?php }else{ ?>
        var q_countar = 0;
    <?php } ?>

    $(".addNewRow").click(function(){
        q_countar++;
        var row_html = '<tr><td><div class="form-group"><select class="form-control" style="border-radius:0;" onchange="functionGetAreaList(this,'+q_countar+')" id="plan_id" name="plan_id[]" ><option value="">---Select Plant---</option><?php if(!empty($plant_list)) : ?><?php foreach ($plant_list as $pkey => $prow) : ?><option value="<?=$prow->plant_id;?>" ><?=$prow->plant_name;?></option><?php endforeach; ?><?php endif; ?></select></div></td><td><div class="form-group area" style="display: inline-flex; width: 100%;"  ><select class="form-control area_id" style="border-radius:0;" id="area_id_'+q_countar+'" name="area_ids[]" multiple><option value="">---Select Area---</option></select><label style="width: 19%;padding-left: 10px;"><input type="checkbox" onchange="functionSelectAllEvent(this,'+q_countar+')" id="checkAll" name="checkAll"> Select All</label></div></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        $("#plantTableNew").append(row_html);
        // $('#plan_id').select2({placeholder:"Select Plant"});  
        $('#area_id_'+q_countar).select2({placeholder:"Select Area"});  
    });
   
    $("#plantTableNew").on('click','.remove_kpi',function(){
        var id = $(this).attr("data-id");
        var plant_id = $(this).attr("data-id2");
        if(typeof id !='undefined' && id != '' && typeof plant_id !='undefined' && plant_id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_kpi(id,plant_id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_kpi(id,plant_id){
    	var user_id = "<?=$user_id;?>";
        $.ajax({
            type: 'get',
            url: site_url+"admin/user/UserController/delete_user_plant",
            data: {id:id,plant_id:plant_id,user_id:user_id},
            success: function (data) {

            }
        });
    }
</script>

<script type="text/javascript">
	function functionGetAreaList(field,indexid){
		var plant_id = $(field).val();
		var areaids = "#area_id_"+indexid;

		// alert(plant_id);
		getInfraAreas(plant_id,areaids);
	}
	function getInfraPlants(ids,htmlid,editid=null){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/PlantController/plantListAjaxMultiple",
            type : 'GET',
            data : {site_ids:ids},
            timeout: 10000,
            dataType: "json",
            success : function(data) {          
                
                var $select_line = $(htmlid);
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                
                $select_line.append("<option value=''></option>");

                $.each(data, function(key, value) {
                	if(checksheet_plants && checksheet_plants.split(',').indexOf(value.plant_id) !== -1){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    // if(checksheet_plants && checksheet_plants == value.plant_id){
                    //     var selected = "selected";
                    // }else{
                    //     var selected = "";
                    // }
                    $select_line.append("<option value=\"" + value.plant_id + "\" "+selected+">" + value.plant_name + "</option>");
                });
                
                if(editid){
                    getInfraAreas(checksheet_plants,"#area_ids","edit");
                }
            },
            error : function(request,error){
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

    function getInfraAreas(ids,htmlid,editid=null){
    	
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/DepartmentController/departmentListAjaxNew",
            type : 'GET',
            data : {plant_id:ids},
            timeout: 20000,
            dataType: "json",
            success : function(data) {          
                var $select_line = $(htmlid);
                var options = $select_line.data('select2').options.options;
                $select_line.empty();

                $select_line.append("<option value=''></option>");
				                
                $.each(data, function(key, value) {
                    // if(checksheet_areas && checksheet_areas.split(',').indexOf(value.department_id) !== -1){
                    //     var selected = "selected";
                    // }else{
                    //     var selected = "";
                    // }
                    // "+selected+"
                    $select_line.append("<option value=\"" + value.department_id + "\" >" + value.department_name + "</option>");
                });

                // if(editid){
                    //getInfraResources(checksheet_areas,"#resource_ids");
                // }
            },
            error : function(request,error){
                alert("Request: "+JSON.stringify(request));
            }
        });
    }
    
    function getInfraResources(ids,htmlid){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/areaResources",
            type : 'GET',
            data : {department_id:ids},
            timeout: 20000,
            dataType: "json",
            success : function(data) {    
                var $select_line = $(htmlid);
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                $.each(data, function(key, value) {
                    if(checksheet_resources == value.location_id){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    $select_line.append("<option value=\"" + value.location_id + "\" "+selected+">" + value.location_name + "</option>");
                });
            },
            error : function(request,error){
                //alert("Request: "+JSON.stringify(request));
            }
        });
    }
</script>

<script type="text/javascript">
	// $('#site_ids').select2({
	// 	placeholder:"Select Site"
 //    });  
    $('#plant_ids').select2({
		placeholder:"Select Plant"
    });
    $('#area_ids').select2({
		placeholder:"Select Area"
    });
    $('#resource_ids').select2({
		placeholder:"Select Resource"
    });
</script>

<script type="text/javascript">
	if(checksheet_sites){
		// console.log(checksheet_sites);
		// getInfraPlants(checksheet_sites,"#plant_ids","edit");
	}
</script>