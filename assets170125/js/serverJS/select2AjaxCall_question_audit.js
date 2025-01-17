	$('#siteList_checksheet').select2({
		placeholder:"Select Site"
    });
    $('#plantList_checksheet').select2({
		placeholder:"Select Plant"
    });

$('#siteList_checksheet').on('change', function() {
	var site_id = $(this).val();
	getPlantList_Checksheet(site_id);
}).trigger("change");

$('#plantList_checksheet').on('change', function() {
	var plant_id = $(this).val();
	getDepartmentList(plant_id);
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

function getDepartmentList(plant_id)
{
	$.ajax({
	    url : site_url+"admin/DepartmentController/departmentListAjax",
	    type : 'GET',
	    data : {plant_id:plant_id},
	    cache: false,
	    async: false,
	    timeout: 20000,
	    success : function(data) { 
	    	$('#departmentList').find('option').remove();
	    	$('#departmentList').append($("<option></option>").attr("value",'').text("---Select Department---"));              
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#departmentList').append($("<option></option>")
				                    .attr("value",value.department_id)
				                    .text(value.department_name)); 
				});

				/* edit code */
	        	if(typeof department_id !='undefined'){
					$('#departmentList option[value="'+department_id+'"]').attr("selected","selected");
					
					if(typeof department_id !='undefined'){
						$("#departmentList").val(department_id).trigger('change');
					}
				}
				/* end */
	        }
	    },
	    error : function(request,error)
	    {
	        //alert("Request: "+JSON.stringify(request));
	        $("#loading_ajax").hide();
	        return;
	    }
	});

	return false;
}








$('#departmentList').on('change', function() {
        var department_id = $(this).val();
        if(department_id && department_id !=''){
            getLocationListFromDepartment(department_id);
        }
    }).trigger('change');

    function getLocationListFromDepartment(department_id)
    {
        $.ajax({
            url : site_url+"admin/LocationController/locationListFromDepartment",
            type : 'GET',
            data : {department_id:department_id},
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
                    /* edit code */
                    if(typeof location_id !='undefined'){
                        $('#locationList option[value="'+location_id+'"]').attr("selected","selected");
                        getUserListQuestionWiseFromLocation(location_id);
                        getSubResourceListResourceWise(location_id);
                    }
                    /* end */
                }
            },
            error : function(request,error)
            {
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

    $('#locationList').on('change', function() {
        var location_id = $(this).val();
        if(location_id && location_id !=''){
            getUserListQuestionWiseFromLocation(location_id);
            getSubResourceListResourceWise(location_id);
        }
    }).trigger("change");

    function getSubResourceListResourceWise(location_id){

        $.ajax({
            url : site_url+"admin/QuestionwiseAuditController/getSubResourceListResourceWise",
            type : 'GET',
            data : {location_id:location_id},
            timeout: 10000,
            dataType: "json",
            success : function(data) { 
                var $select_line = $('#subResourceList');
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                $.each(data.subresource_list, function(key, value) {

                    /* edit code */
                    var selected = "";
                    if(typeof subresource_id !='undefined' && subresource_id){
                        var subresource_id_ex = subresource_id.split(",");
                        if(subresource_id_ex.indexOf(value.subresource_id) !== -1){
                            var selected = "selected";
                        }
                    }
                    /* end */

                    $select_line.append("<option value=\"" + value.subresource_id + "\" "+selected+">" + value.subresource_name + "</option>");
                });
            },
            error : function(request,error)
            {
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

    function getUserListQuestionWiseFromLocation(location_id)
    {
        if(typeof user_id_edit_schedule !='undefined'){
            localStorage.setItem('user_id_edit_schedule',user_id_edit_schedule);
        }else{ localStorage.setItem('user_id_edit_schedule',""); }        
        
        $.ajax({
            url : site_url+"admin/QuestionwiseAuditController/getUserListFromLocation",
            type : 'GET',
            data : {location_id:location_id},
            timeout: 10000,
            dataType: "json",
            success : function(data) { 
                var $select_line = $('#userListSelect2');
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                $('#userListSelect2').append($("<option></option>").attr("value",'').text("---Select User---"));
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
