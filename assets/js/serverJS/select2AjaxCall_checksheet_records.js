function getPlantList_RecordChecksheet(site_id)
{
	$.ajax({
	    url : site_url+"admin/PlantController/plantListAjax",
	    type : 'GET',
	    timeout: 10000,
	    data : {site_id:site_id},
	    success : function(data) { 
	    	$('#plantList_recordchecksheet').find('option').remove(); 
	    	$('#plantList_recordchecksheet').append($("<option></option>").attr("value",'').text("---Select Plant---")); 
	        if(data && data !='' && data !='false'){
	        	
	        	var data = JSON.parse(data);

	        	$.each(data, function(key, value) {   
				     $('#plantList_recordchecksheet').append($("<option></option>")
				                    .attr("value",value.plant_id)
				                    .text(value.plant_name)); 
				});

	        	if(typeof plant_id !='undefined'){
					$('#plantList_recordchecksheet option[value="'+plant_id+'"]').attr("selected","selected");
				}
	        }
	    },
	    error : function(request,error)
	    {
	        alert("Request: "+JSON.stringify(request));
	    }
	});
}

function getDepartmentList_RecordChecksheet(plant_id)
{
	$.ajax({
	    url : site_url+"admin/DepartmentController/departmentListAjax",
	    type : 'GET',
	    data : {plant_id:plant_id},
	    cache: false,
	    //async: false,
	    timeout: 20000,
	    success : function(data) { 
	    	$('#departmentListRecords').find('option').remove();
	    	$('#departmentListRecords').append($("<option></option>").attr("value",'').text("---Select Area---"));              
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#departmentListRecords').append($("<option></option>")
				                    .attr("value",value.department_id)
				                    .text(value.department_name)); 
				});

				/* edit code */
	        	if(typeof department_id !='undefined'){
					$('#departmentListRecords option[value="'+department_id+'"]').attr("selected","selected");
				}
				/* end */
	        }
	    },
	    error : function(request,error)
	    {
	        return;
	    }
	});

	return false;
}

function getLocationList_RecordChecksheet(department_id)
{
	$.ajax({
	    url : site_url+"admin/LocationController/locationListAjaxChecksheet",
	    type : 'GET',
	    data : {department_id:department_id},
	    timeout: 10000,
	    dataType: "json",
	    success : function(data) { 
			$('#locationListRecords').find('option').remove(); 
            $('#locationListRecords').append($("<option></option>").attr("value",'').text("---Select resource---")); 
            if(data && data !='' && data !='false'){
                //var data = JSON.parse(data);
                $.each(data, function(key, value) {   
                    /* edit code */
                    var selected = "";
                    if(typeof location_id !='undefined' && location_id){
                        var location_id_ex = location_id.split(",");
                        if(location_id_ex.indexOf(value.location_id) !== -1){
                            var selected = "selected";
                        }
                    }
                    /* end */
                    $('#locationListRecords').append($("<option "+selected+"></option>").attr("value",value.location_id).text(value.location_name)); 
                });
            }
        },
	    error : function(request,error)
	    {
	        alert("Request: "+JSON.stringify(request));
	    }
	});
}