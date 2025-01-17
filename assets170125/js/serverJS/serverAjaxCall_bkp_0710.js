
$('#siteList').on('change', function() {

	var site_id = $(this).val();

	getPlantList(site_id);
	getPlantListNormal(site_id);
});

function getPlantList(site_id)
{
	$.ajax({
	    url : site_url+"admin/PlantController/plantListAjax",
	    type : 'GET',
	    data : {site_id:site_id},
	    success : function(data) { 
	    	$('#plantList').find('option').remove(); 
	    	$('#plantList').append($("<option></option>").attr("value",'').text("---Select Plant---")); 
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#plantList').append($("<option></option>")
				                    .attr("value",value.plant_id)
				                    .text(value.plant_name)); 
				});

				/* edit code */
	        	if(typeof plant_id !='undefined'){
					$('#plantList option[value="'+plant_id+'"]').attr("selected","selected");

					if(typeof plant_id !='undefined'){
						$("#plantList").val(plant_id).trigger('change');
					}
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

$('#plantList').on('change', function() {
	var plant_id = $(this).val();
	getDepartmentList(plant_id);
});

function getPlantListNormal(site_id)
{
	$.ajax({
	    url : site_url+"admin/PlantController/plantListAjax",
	    type : 'GET',
	    data : {site_id:site_id},
	    success : function(data) { 
	    	$('#plantListNormal').find('option').remove(); 
	    	$('#plantListNormal').append($("<option></option>").attr("value",'').text("---Select Plant---")); 
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#plantListNormal').append($("<option></option>")
				                    .attr("value",value.plant_id)
				                    .text(value.plant_name)); 
				});

				/* edit code */
	        	if(typeof plant_id !='undefined'){
					$('#plantListNormal option[value="'+plant_id+'"]').attr("selected","selected");

					if(typeof plant_id !='undefined'){
						$("#plantListNormal").val(plant_id).trigger('change');
					}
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

$('#plantListNormal').on('change', function() {
	var plant_id = $(this).val();
	if(plant_id && plant_id !=''){
	  	getDepartmentList(plant_id);
	}
});

function getDepartmentList(plant_id)
{
	$.ajax({
	    url : site_url+"admin/DepartmentController/departmentListAjax",
	    type : 'GET',
	    data : {plant_id:plant_id},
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
	        alert("Request: "+JSON.stringify(request));
	    }
	});
}


function getLocationList(plant_id)
{
	$.ajax({
	    url : site_url+"admin/LocationController/locationListAjax",
	    type : 'GET',
	    data : {plant_id:plant_id},
	    success : function(data) { 
	    	$('#locationList').find('option').remove();
	    	$('#locationList').append($("<option></option>").attr("value",'').text("---Select Location---"));              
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

					if(typeof location_id !='undefined'){
						$("#locationList").val(location_id).trigger('change');
					}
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

	  	$.ajax({
		    url : site_url+"admin/SubLocationController/sublocationListAjax",
		    type : 'GET',
		    data : {location_id:location_id},
		    success : function(data) { 

		    	$('#SubLocationDiv').css("display","block");

		    	$('#sublocationList').find('option').remove();

		    	$('#sublocationList').append($("<option></option>").attr("value",'').text("---Select SubLocation---"));              

		        if(data && data !='' && data !='false'){
		        	var data = JSON.parse(data);
		        	$.each(data, function(key, value) {   
					     $('#sublocationList').append($("<option></option>")
					                    .attr("value",value.sublocation_id)
					                    .text(value.sublocation_name)); 
					});

					/* edit code */
		        	if(typeof sublocation_id !='undefined'){
						$('#sublocationList option[value="'+sublocation_id+'"]').attr("selected","selected");
					}
					/* end */
		        }else{
		        	$('#SubLocationDiv').css("display","none");
		        }
		    },
		    error : function(request,error)
		    {
		        alert("Request: "+JSON.stringify(request));
		    }
		});
	}
});

/*$("select#siteList").val($('#siteList').find(":selected").val()).trigger('change');
*/
if(typeof site_id !='undefined'){
	$("#siteList").val(site_id).trigger('change');
}

$('#html_table').on('switchChange.bootstrapSwitch', '.company_status_change', function(event, state) {
  	var status = event.target.checked;
    var company_id = $(this).attr("rel");

    status = status == true ? 0 : 1;
    
    $.ajax({
		type: 'GET',
		url: site_url+"admin/company/changeStatus/",
		data:{company_status:status,company_id:company_id},	
		success:function(data){
			//location.reload();
		}
	});
});

$('#html_table').on('switchChange.bootstrapSwitch', '.company_subscribe_status_change', function(event, state) {
  	var status = event.target.checked;
    var company_id = $(this).attr("rel");

    status = status == true ? 1 : 0;
    
    $.ajax({
		type: 'GET',
		url: site_url+"admin/email/subscribe/changeStatus",
		data:{email_subscribe:status,company_id:company_id},	
		success:function(data){
			//location.reload();
		}
	});
});

$(document).ajaxStop(function () {
    $("#loading_ajax").hide();
});

$(document).ajaxStart(function () {
    $("#loading_ajax").show();
});