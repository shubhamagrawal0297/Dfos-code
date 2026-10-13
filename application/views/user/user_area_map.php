<form action="<?=site_url();?>admin/user/maparea/store" method="post">
	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	<input type="hidden" name="user_id" value="<?=$user_id;?>">
	<div class="row">
		<div class="col-md-6">
			<div class="form-group">
				<label class="form-label">Site</label>
				<select class="form-control" id="site_ids" name="site_id">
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
				<select class="form-control" id="plant_ids" name="plant_id">
					<option value="">---Select Plant---</option>
				</select>
			</div>
		</div>
		<div class="col-md-12">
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
		<div class="col-10">
			<button type="Submit" class="btn btn-success">
				Submit
			</button>
		</div>
	</div>

</form>

<script type="text/javascript">
	var checksheet_sites = "<?=$user_data->site_id;?>";
	var checksheet_plants = "<?=$user_data->plant_id;?>";
	var checksheet_areas = "<?=$user_data->assigned_areas;?>";
	//var checksheet_resources = "<?=$user_data->resource_id;?>";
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

</script>

<script type="text/javascript">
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
                    if(checksheet_plants && checksheet_plants == value.plant_id){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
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
            url : site_url+"admin/settings/infra/infraSettings/DepartmentController/departmentListAjax",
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
                    if(checksheet_areas && checksheet_areas.split(',').indexOf(value.department_id) !== -1){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    $select_line.append("<option value=\"" + value.department_id + "\" "+selected+">" + value.department_name + "</option>");
                });

                if(editid){
                    //getInfraResources(checksheet_areas,"#resource_ids");
                }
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
	$('#site_ids').select2({
		placeholder:"Select Site"
    });  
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
		// getInfraPlants(checksheet_sites,"#plant_ids","edit");
	}
</script>