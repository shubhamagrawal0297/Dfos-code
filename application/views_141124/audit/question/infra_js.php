<script type="text/javascript">
    var checksheet_sites = "<?=$checksheet_sites;?>";
    var checksheet_plants = "<?=$checksheet_plants;?>";
    var checksheet_areas = "<?=$checksheet_areas;?>";
    var checksheet_lines = "<?=$checksheet_lines;?>";
    var checksheet_resources = "<?=$checksheet_resources;?>";
    var checksheet_subresources = "<?=$checksheet_subresources;?>";
    var is_sub_resource = "<?=$is_sub_resource;?>";
    var is_select_call = "<?=$is_select_call;?>";
</script>
<script type="text/javascript">
    
    if(!is_select_call){

        $('#site_ids').on('select2:select', function(e) {
            var site_ids = $(this).val();
            if(site_ids){
                getInfraPlants(site_ids,"#plant_ids");
            }
        });
        $('#plant_ids').on('select2:select', function(e) {
            var plant_ids = $(this).val();
            if(plant_ids){
                getInfraAreas(area_ids,"#area_ids");
            }
        });

         $('#area_ids').on('select2:select', function(e) {
            var area_ids = $(this).val();
            if(area_ids){
                getInfraLines(area_ids,"#area_ids");
            }
        });
        $('#line_ids').on('select2:select', function(e) {
            var line_ids = $(this).val();
            if(line_ids){
                getInfraLineResources(line_ids,"#resource_ids");
            }
        });
        if(is_sub_resource){
            $('#resource_ids').on('select2:select', function(e) {
                var resource_ids = $(this).val();
                if(resource_ids){
                    getInfraSubResources(resource_ids,"#subresource_ids");
                }
            });
        }
    }

    $('#site_ids').on('select2:unselect', function(e) {
        var site_ids = $(this).val();
        if(site_ids){
            getInfraPlants(site_ids,"#plant_ids");
        }
    });
    $('#plant_ids').on('select2:unselect', function(e) {
        var plant_ids = $(this).val();
        if(plant_ids){
            getInfraAreas(plant_ids,"#area_ids");
        }
    });
    $('#area_ids').on('select2:unselect', function(e) {
        var area_ids = $(this).val();
        if(area_ids){
            getInfraResources(area_ids,"#resource_ids");
        }
    });
    $('#line_ids').on('select2:unselect', function(e) {
        var line_ids = $(this).val();
        if(line_ids){
            getInfraLineResources(line_ids,"#resource_ids");
        }
    });
    if(is_sub_resource){
        $('#resource_ids').on('select2:unselect', function(e) {
            var resource_ids = $(this).val();
            if(resource_ids){
                getInfraSubResources(resource_ids,"#subresource_ids");
            }
        });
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
                $select_line.append("<option value=''>All</option>");
                $.each(data, function(key, value) {
                    if(checksheet_plants && checksheet_plants.split(',').indexOf(value.plant_id) !== -1){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    $select_line.append("<option value=\"" + value.plant_id + "\" "+selected+">" + value.plant_name + "</option>");
                });

                if(editid){
                    getInfraAreas(checksheet_plants.split(','),"#area_ids","edit");
                }
            },
            error : function(request,error){
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

    function getInfraAreas(ids,htmlid,editid=null){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/PlantController/departmentListAjaxMultiple",
            type : 'GET',
            data : {plant_ids:ids},
            timeout: 20000,
            dataType: "json",
            success : function(data) {          
                var $select_line = $(htmlid);
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                $select_line.append("<option value=''>All</option>");
                $.each(data, function(key, value) {
                    if(checksheet_areas && checksheet_areas.split(',').indexOf(value.department_id) !== -1){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    $select_line.append("<option value=\"" + value.department_id + "\" "+selected+">" + value.department_name + "</option>");
                });

                if(editid){
                    if(checksheet_lines){
                        getInfraLines(checksheet_areas.split(','),"#line_ids","editid");
                    }
                    else
                    {
                        getInfraResources(checksheet_areas.split(','),"#resource_ids","editid");
                    }
                }
            },
            error : function(request,error){
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

    function getInfraLines(ids,htmlid,editid=null){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/PlantController/lineListAjaxMultiple",
            type : 'GET',
            data : {area_ids:ids},
            timeout: 20000,
            dataType: "json",
            success : function(data) {          
                var $select_line = $(htmlid);
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                $select_line.append("<option value=''>All</option>");
                $.each(data, function(key, value) {
                    if(checksheet_lines && checksheet_lines.split(',').indexOf(value.line_id) !== -1){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    $select_line.append("<option value=\"" + value.line_id + "\" "+selected+">" + value.line_name + "</option>");
                });

                if(editid){
                    getInfraLineResources(checksheet_lines.split(','),"#resource_ids","editid");
                }
            },
            error : function(request,error){
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

    function getInfraResources(ids,htmlid,editid=null){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/resoucesAreaWise",
            type : 'POST',
            data : {area_ids:ids,is_report:1},//add is_report by vipin on 06 mar 2023, as we need only mapped machines with area
            timeout: 20000, 
            dataType: "json",
            success : function(data) {          
                var $select_line = $(htmlid);
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                $select_line.append("<option value=''>All</option>");
                $.each(data, function(key, value) {
                    if(checksheet_resources && checksheet_resources.split(',').indexOf(value.location_id) !== -1){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    $select_line.append("<option value=\"" + value.location_id + "\" "+selected+">" + value.location_name + "</option>");
                });

                if(editid && is_sub_resource){
                    getInfraSubResources(checksheet_resources.split(','),"#subresource_ids");
                }
            },
            error : function(request,error){
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

    function getInfraLineResources(ids,htmlid,editid=null){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/resoucesLineWise",
            type : 'POST',
            data : {line_ids:ids,is_report:1},//add is_report by vipin on 06 mar 2023, as we need only mapped machines with area
            timeout: 20000, 
            dataType: "json",
            success : function(data) {          
                var $select_line = $(htmlid);
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                $select_line.append("<option value=''>All</option>");
                $.each(data, function(key, value) {
                    if(checksheet_resources && checksheet_resources.split(',').indexOf(value.location_id) !== -1){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    $select_line.append("<option value=\"" + value.location_id + "\" "+selected+">" + value.location_name + "</option>");
                });

                if(editid && is_sub_resource){
                    getInfraSubResources(checksheet_resources.split(','),"#subresource_ids");
                }
            },
            error : function(request,error){
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

    function getInfraSubResources(ids,htmlid){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/subResoucesResourceWise",
            type : 'POST',
            data : {resource_ids:ids},
            timeout: 20000,
            dataType: "json",
            success : function(data) {          
                var $select_line = $(htmlid);
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                $select_line.append("<option value=''>All</option>");
                $.each(data, function(key, value) {
                    if(checksheet_subresources && checksheet_subresources.split(',').indexOf(value.subresource_id) !== -1){
                        var selected = "selected";
                    }else{
                        var selected = "";
                    }
                    $select_line.append("<option value=\"" + value.subresource_id + "\" "+selected+">" + value.subresource_name + "</option>");
                });
            },
            error : function(request,error){
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

    if(checksheet_sites){
        getInfraPlants(checksheet_sites.split(','),"#plant_ids","edit");
    }

</script>