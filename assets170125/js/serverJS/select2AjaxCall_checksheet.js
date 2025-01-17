/* new code */
$('#siteList_checksheet').on('change', function() {
	var site_id = $(this).val();
	getPlantList_Checksheet(site_id);
}).trigger("change");

function getPlantList_Checksheet(site_id)
{
	$.ajax({
	    url : site_url+"admin/PlantController/plantListAjax",
	    type : 'GET',
	    timeout: 10000,
	    data : {site_id:site_id},
	    success : function(data) { 
	    	$('#plantList_checksheet').find('option').remove(); 
	    	$('#plantList_checksheet').append($("<option></option>").attr("value",'').text("---Select Plant---")); 
	        if(data && data !='' && data !='false'){
	        	
	        	var data = JSON.parse(data);

	        	$.each(data, function(key, value) {   
				     $('#plantList_checksheet').append($("<option></option>")
				                    .attr("value",value.plant_id)
				                    .text(value.plant_name)); 
				});

	        	if(typeof plant_id !='undefined'){
					$('#plantList_checksheet option[value="'+plant_id+'"]').attr("selected","selected");
				}
	        }
	    },
	    error : function(request,error)
	    {
	        alert("Request: "+JSON.stringify(request));
	    }
	});
}

$('#plantList_checksheet').on('change', function() {
	var plant_id = $(this).val();
	localStorage.setItem('department_id_select2',"");
	localStorage.setItem('location_id_select2',"");
	$('#locationListSelect2').empty();
	getDepartmentListSelect2(plant_id);
});

$(function(e) {
	if(typeof plant_id !='undefined' && plant_id !='')
	{
		if(typeof department_id_select2 !='undefined'){
			localStorage.setItem('department_id_select2',department_id_select2);
			var department_id_select2_ar = unique(department_id_select2.split(","));
			getLocationListSelect2(department_id_select2_ar);
		}
		if(typeof location_id_select2 !='undefined'){
			localStorage.setItem('location_id_select2',location_id_select2);
		}
		getDepartmentListSelect2(plant_id);
	}

	if(typeof site_id !='undefined' && site_id !='')
	{
		getPlantList_Checksheet(site_id);
	}
});

/*end */

function getDepartmentListSelect2(plant_id)
{	
	
	$.ajax({
	    url : site_url+"admin/DepartmentController/departmentListChecksheetAjax",
	    type : 'GET',
	    data : {plant_id:plant_id},
	    timeout: 10000,
	    dataType: "json",
	    success : function(data) { 	    	
			var $select_line = $('#departmentListSelect2');
			var options = $select_line.data('select2').options.options;
			$select_line.empty();
			$.each(data, function(key, value) {
				
				if(typeof localStorage.getItem('department_id_select2') !='undefined'){
					var department_id_select2_ar = unique(localStorage.getItem('department_id_select2').split(","));
					if(department_id_select2_ar.indexOf(value.department_id) !== -1){
						var selected = "selected";
					}else{
						var selected = "";
					}
				}

				$select_line.append("<option value=\"" + value.department_id + "\" "+selected+">" + value.department_name + "</option>");
			});
	    },
	    error : function(request,error)
	    {
	        alert("Request: "+JSON.stringify(request));
	    }
	});
}

function unique(array){
    return array.filter(function(el, index, arr) {
        return index == arr.indexOf(el);
    });
}

$('#departmentListSelect2').on('select2:select', function(e) {
	//var department_id = $(this).val();
	var department_id=   e.params.data.id;
	if(department_id && department_id !=''){
	  	getLocationListSelect2(department_id);/* ex : 2,4,5 */
	}	
});

$('#departmentListSelect2').on('select2:unselect', function(e) {
	//var department_id = $(this).val();/* ex : 2,4,5 */
	var department_id=   e.params.data.id;//currently removed value
	if(department_id && department_id !=''){
	  	removeLocationOfDepartment(department_id);
	}
});


function getLocationListSelect2(department_id)
{	
	$.ajax({
	    url : site_url+"admin/LocationController/locationListAjaxChecksheet",
	    type : 'GET',
	    data : {department_id:department_id},
	    timeout: 10000,
	    dataType: "json",
	    success : function(data) { 
			var $select_line = $('#locationListSelect2');
			var options = $select_line.data('select2').options.options;
			//$select_line.empty();
			$.each(data, function(key, value) {
				if(typeof localStorage.getItem('location_id_select2') !='undefined'){
					var location_id_select2 = localStorage.getItem('location_id_select2').split(",");
					if(location_id_select2.indexOf(value.location_id) !== -1){
						var selected = "selected";
					}else{
						var selected = "";
					}
				}
				$select_line.append("<option value=\"" + value.location_id + "\" "+selected+">" + value.location_name + "</option>");
			});
	    },
	    error : function(request,error)
	    {
	        alert("Request: "+JSON.stringify(request));
	    }
	});
}

function removeLocationOfDepartment(department_id)
{
	$.ajax({
	    url : site_url+"admin/LocationController/locationListAjaxChecksheet",
	    type : 'GET',
	    data : {department_id:department_id},
	    timeout: 10000,
	    dataType: "json",
	    success : function(data) { 
			var $select_line = $('#locationListSelect2');
			var options = $select_line.data('select2').options.options;
			$.each(data, function(key, value) {
				$("#locationListSelect2 option[value=\"" + value.location_id + "\"]").remove();
			});
	    },
	    error : function(request,error)
	    {
	        alert("Request: "+JSON.stringify(request));
	    }
	});	
}
