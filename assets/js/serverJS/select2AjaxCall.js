$('#plantList').on('change', function() {
	var plant_id = $(this).val();
	getDepartmentListSelect2(plant_id);
}).trigger("change");

function getDepartmentListSelect2(plant_id)
{	
	if(typeof department_id_select2 !='undefined'){
		localStorage.setItem('department_id_select2',department_id_select2);
		var department_id_select2_ar = unique(department_id_select2.split(","));
		getLocationListSelect2(department_id_select2_ar);
	}else{ localStorage.setItem('department_id_select2',""); }

	if(typeof location_id_select2 !='undefined'){
		localStorage.setItem('location_id_select2',location_id_select2);
	}else{ localStorage.setItem('location_id_select2',""); }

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
	    url : site_url+"admin/LocationController/locationListAjax",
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
	    url : site_url+"admin/LocationController/locationListAjax",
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

/* ===================== Schedule ==============================*/

$('#checksheetListSchedule').on('change', function() {
	var checksheet_id = $(this).val();
	if(checksheet_id && checksheet_id !=''){
	  	getUserListChecksheetWise(checksheet_id);
	}
}).trigger("change");

$('#userListSelect2').on('select2:unselect', function(e) {
	var user_id_unselect=   e.params.data.id;//currently removed value
	if(user_id_unselect && user_id_unselect !=''){
		var user_id_old = $("#unselected_user").val();
		var user_id_unselected = user_id_old+","+user_id_unselect;
	  	$("#unselected_user").val(user_id_unselected);
	}
});

function getUserListChecksheetWise(checksheet_id)
{
	if(typeof user_id_edit_schedule !='undefined' && checksheet_id == checksheet_id_edit){
		localStorage.setItem('user_id_edit_schedule',user_id_edit_schedule);
	}else{ localStorage.setItem('user_id_edit_schedule',""); }

	var location_id = $('#locationList').find(":selected").val();
	
	$.ajax({
	    url : site_url+"admin/ScheduleController/getUserListChecksheetWise",
	    type : 'GET',
	    data : {checksheet_id:checksheet_id,location_id:location_id},
	    timeout: 10000,
	    dataType: "json",
	    success : function(data) { 
			var $select_line = $('#userListSelect2');
			var options = $select_line.data('select2').options.options;
			$select_line.empty();
			$.each(data, function(key, value) {
				if(typeof localStorage.getItem('user_id_edit_schedule') !='undefined' && localStorage.getItem('user_id_edit_schedule')){
					var user_id_select2 = localStorage.getItem('user_id_edit_schedule').split(",");
					if(user_id_select2.indexOf(value.user_id) !== -1){
						var selected = "selected";
					}else{
						var selected = "";
					}
				}
				$select_line.append("<option value=\"" + value.user_id + "\" "+selected+">" + value.firstname+' '+value.lastname + "</option>");
			});
	    },
	    error : function(request,error)
	    {
	        alert("Request: "+JSON.stringify(request));
	    }
	});
}
