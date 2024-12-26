
$(document).ready(function(){
	$('#siteList').on('change', function(e) {
		e.preventDefault();
		var site_id = $(this).val();
		getPlantList(site_id);
		//getPlantListNormal(site_id);
	});
	$('#siteList1').on('change', function(e) {
		e.preventDefault();
		var site_id = $(this).val();
		getPlantList1(site_id);
		//getPlantListNormal(site_id);
	});
});

$(document).ready(function(){
	$('#siteList_normal').on('change', function(e) {
		e.preventDefault();
		var site_id = $(this).val();
		getPlantListNormal(site_id);
	})
});

function getPlantList(site_id)
{
	$.ajax({
	    url : site_url+"admin/PlantController/plantListAjax",
	    type : 'GET',
	    data : {site_id:site_id},
	    timeout: 20000,
	    cache: false,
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
	        //alert("Request: "+JSON.stringify(request));
	        $("#loading_ajax").hide();
	        return;
	    }
	});

	return false;
}

function getPlantList1(site_id)
{
	$.ajax({
	    url : site_url+"admin/PlantController/plantListAjax",
	    type : 'GET',
	    data : {site_id:site_id},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
	    	$('#plantList1').find('option').remove(); 
	    	$('#plantList1').append($("<option></option>").attr("value",'').text("---Select Plant---")); 
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#plantList1').append($("<option></option>")
				                    .attr("value",value.plant_id)
				                    .text(value.plant_name)); 
				});

				/* edit code */
	        	if(typeof plant_id !='undefined'){
					$('#plantList1 option[value="'+plant_id+'"]').attr("selected","selected");

					if(typeof plant_id !='undefined'){
						$("#plantList1").val(plant_id).trigger('change');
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

$(document).ready(function(){
	$('#plantList').on('change', function(e) {
		e.preventDefault();
		var plant_id = $(this).val();
		getDepartmentList(plant_id);
	});
	$('#plantList1').on('change', function(e) {
		e.preventDefault();
		var plant_id = $(this).val();
		getDepartmentList1(plant_id);
	});
});

function getPlantListNormal(site_id)
{
	$.ajax({
	    url : site_url+"admin/PlantController/plantListAjax",
	    type : 'GET',
	    timeout: 20000,
	    cache: false,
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
	        //alert("Request: "+JSON.stringify(request));
	        $("#loading_ajax").hide();
	        return;
	    }
	});

	return false;
}

$(document).ready(function(){
	$('#plantListNormal').on('change', function(e) {
		e.preventDefault();
		var plant_id = $(this).val();
		if(plant_id && plant_id !=''){
		  	getDepartmentList(plant_id);
		}
	})
});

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

function getDepartmentList1(plant_id)
{
	$.ajax({
	    url : site_url+"admin/DepartmentController/departmentListAjax",
	    type : 'GET',
	    data : {plant_id:plant_id},
	    cache: false,
	    async: false,
	    timeout: 20000,
	    success : function(data) { 
	    	$('#departmentList1').find('option').remove();
	    	$('#departmentList1').append($("<option></option>").attr("value",'').text("---Select Department---"));              
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#departmentList1').append($("<option></option>")
				                    .attr("value",value.department_id)
				                    .text(value.department_name)); 
				});

				/* edit code */
	        	if(typeof department_id !='undefined'){
					$('#departmentList1 option[value="'+department_id+'"]').attr("selected","selected");
					
					if(typeof department_id !='undefined'){
						$("#departmentList1").val(department_id).trigger('change');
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


function getLocationList(plant_id)
{
	$.ajax({
	    url : site_url+"admin/LocationController/locationListAjax",
	    type : 'GET',
	    data : {plant_id:plant_id},
	    cache: false,
	    timeout: 20000,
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
	        //alert("Request: "+JSON.stringify(request));
	        $("#loading_ajax").hide();
	        return;
	    }
	});

	return false;
}

$(document).ready(function(){
	$('#locationList').on('change', function() {

		var location_id = $(this).val();

		if(location_id && location_id !=''){

		  	/*$.ajax({
			    url : site_url+"admin/SubLocationController/sublocationListAjax",
			    type : 'GET',
			    data : {location_id:location_id},
			    cache: false,
			    timeout: 20000,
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

			        	if(typeof sublocation_id !='undefined'){
							$('#sublocationList option[value="'+sublocation_id+'"]').attr("selected","selected");
						}
			        }else{
			        	$('#SubLocationDiv').css("display","none");
			        }
			    },
			    error : function(request,error)
			    {
			        //alert("Request: "+JSON.stringify(request));
			        $("#loading_ajax").hide();
		        	return;
			    }
			});*/

			return false;
		}
	})
});

/*$("select#siteList").val($('#siteList').find(":selected").val()).trigger('change');
*/
if(typeof site_id !='undefined'){
	$("#siteList").val(site_id).trigger('change');
}

// code moved to company_list.php file by @maulik@17122024
// $('#sample_1').on('switchChange.bootstrapSwitch', '.company_status_change', function(event, state) {
//   	var status = event.target.checked;
//     var company_id = $(this).attr("rel");

//     status = status == true ? 0 : 1;
    
//     $.ajax({
// 		type: 'GET',
// 		url: site_url+"admin/company/changeStatus/",
// 		data:{company_status:status,company_id:company_id},	
// 		success:function(data){
// 			//location.reload();
// 		}
// 	});
// });

$('#sample_1').on('switchChange.bootstrapSwitch', '.company_subscribe_status_change', function(event, state) {
  	var status = event.target.checked;
    var company_id = $(this).attr("rel");

    status = status == true ? 1 : 0;
    
    $.ajax({
		type: 'GET',
		url: site_url+"admin/email/subscribe/changeStatus",
		timeout: 20000,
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


/********************************** Ankit Code ********************************************/

$(document).ready(function(){
	$('#device_brand_id').on('change', function(e) {
		e.preventDefault();
		var device_brand_id = $(this).val();
		//(device_brand_id); //sonu code
		//getPlantListNormal(site_id);
		if(device_brand_id!=''){
			getPCLModelListNormal(device_brand_id); //sonu code	
		}
	})
});

$(document).ready(function(){
	$('#device_brand_id').change();
	$('#resource_name').on('change', function(e) {
		e.preventDefault();
		var resource_name = $(this).val();
		getTagGroupName(resource_name);
	})
});

$(document).ready(function(){
	$('#plc_name_id').on('change', function(e) {
		e.preventDefault();
		var location_resource_id = $(this).val();
		//alert(location_resource_id);
		getPlcListResource(location_resource_id);
	})
});

function getPCLModelList(pc_model_id)
{   
	//alert(pc_model_id);
	$.ajax({
	    url : site_url+"admin/PlantController/pclModelListAjax",
	    type : 'GET',
	    data : {pc_model_id:pc_model_id},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
		
		//console.log(data);
	    	$('#devicepcl_Brand').find('option').remove(); 
	    	//$('#devicepcl_Brand').append($("<option></option>").attr("value",'').text("---Select Device Model---")); 
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
				//console.log(data);
				//alert(data);
	        	$.each(data, function(key, value) {   
				     $('#devicepcl_Brand').append($("<option></option>")
				                    .attr("value",value.plc_model_id)
				                    .text(value.model_no)); 
				});

				/* edit code */
	        	if(typeof plc_model_id !='undefined'){
					$('#devicepcl_Brand option[value="'+plc_model_id+'"]').attr("selected","selected");

					if(typeof plc_model_id !='undefined'){
						$("#devicepcl_Brand").val(plc_model_id).trigger('change');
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

/*function getPCLModelListNormal(device_brand_id)
{   //alert(pc_model_id);
	$.ajax({
	    url : site_url+"admin/PlantController/pclModelListAjaxAll",
	    type : 'GET',
	    data : {device_brand_id:device_brand_id},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
		
		//console.log(data);
	    	$('#devicepcl_Brand').find('option').remove(); 
	    	//$('#devicepcl_Brand').append($("<option></option>").attr("value",'').text("---Select Device Model---")); 
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
				//console.log(data);
				//alert(data);
	        	$.each(data, function(key, value) {   
				     $('#devicepcl_Brand').append($("<option></option>")
				                    .attr("value",value.plc_model_id)
				                    .text(value.model_no)); 
				});

				/* edit code *
	        	if(typeof plc_model_id !='undefined'){
					$('#devicepcl_Brand option[value="'+plc_model_id+'"]').attr("selected","selected");

					if(typeof plc_model_id !='undefined'){
						$("#devicepcl_Brand").val(plc_model_id).trigger('change');
					}
				}
				/* end *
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
}*/

function getPCLModelListNormal(device_brand_id, id_show)
{   

	$.ajax({
	    url : site_url+"admin/PlantController/pclModelListAjaxAll",
	    type : 'GET',
	    data : {device_brand_id:device_brand_id},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
 
			$('#'+id_show).empty();
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#'+id_show).append($("<option></option>")
				                    .attr("value",value.plc_model_id)
				                    .text(value.model_no)); 
				});

				/* edit code */
	        	if(typeof plc_model_id !='undefined'){
					$('#devicepcl_Brand option[value="'+plc_model_id+'"]').attr("selected","selected");

					if(typeof plc_model_id !='undefined'){
						$("#devicepcl_Brand").val(plc_model_id).trigger('change');
					}
				}
				else{
					var plcid=$('#hfPlcModelID').val();
					$("#devicepcl_Brand1").val(plcid).trigger('change');;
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

function getPlcListResource(location_resource_id)
{   
	//alert(location_resource_id);
	$.ajax({
	    url : site_url+"admin/ComputerVisionController/getResourceListAjax",
	    type : 'GET',
	    data : {location_resource_id:location_resource_id},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
		
		//console.log(data);
	    	$('#resource_name').find('option').remove(); 
	    	$('#tag_group_name').find('option').remove(); 
			$('#resource_name').append($("<option></option>").attr("value",'').text("---Select Resource---"));
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#resource_name').append($("<option></option>")
				                    .attr("value",value.device_id)
				                    .text(value.location_name)); 
				});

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
	        //alert("Request: "+JSON.stringify(request));
	        $("#loading_ajax").hide();
	        return;
	    }
	});

	return false;
}


function getResourceNameList(device_allocation_id)
{   //alert(device_brand_id);
	$.ajax({
	    url : site_url+"admin/ComputerVisionController/getResourceListNameAjax",
	    type : 'GET',
	    data : {device_allocation_id:device_allocation_id},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
		
		//console.log(data);
	    	$('#resource_name').find('option').remove(); 
	    	//$('#resource_name').append($("<option></option>").attr("value",'').text("---Select Device Model---")); 
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
				//console.log(data);
				//alert(data);
	        	$.each(data, function(key, value) {   
				     $('#resource_name').append($("<option></option>")
				                    .attr("value",value.device_id)
				                    .text(value.location_name)); 
				});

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
	        //alert("Request: "+JSON.stringify(request));
	        $("#loading_ajax").hide();
	        return;
	    }
	});

	return false;
}

function getTagGroupName(resource_name)
{   
	//alert(location_resource_id);
	$.ajax({
	    url : site_url+"admin/ComputerVisionController/getTagGroupNameAjax",
	    type : 'GET',
	    data : {resource_name:resource_name},
	    timeout: 20000,
	    cache: false,
	    success : function(data) { 
		
		console.log(data);
	    	$('#tag_group_name').find('option').remove(); 
			$('#tag_group_name').append($("<option></option>").attr("value",'').text("---Select Resource---"));
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				     $('#tag_group_name').append($("<option></option>")
				                    .attr("value",value.tag_group_id)
				                    .text(value.tag_group_name)); 
				});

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
	        //alert("Request: "+JSON.stringify(request));
	        $("#loading_ajax").hide();
	        return;
	    }
	});

	return false;
}

/********************************** End Ankit Code ********************************************/