<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<?php $this->load->view("layout/header");?>

<div class="m-content">

	<!-- filter area : Kiran (03012020) -->
		<!-- <div class="row">
      		<div class="col-md-12 row">
      			<div class="col-md-4">
		      		<div class="form-group">
						<?=$dylabels->area_label;?>
						<select class="form-control m-select2" id="departmentList">
							<option>--Select <?=$dylabels->area_label;?>---</option>
							<?php
								$i = 1;
								foreach ($department_list as $key => $value) {
							?>
								<option value="<?=$value->department_id;?>" <?= ($i == 1) ? 'selected' : ''?>><?=$value->department_name;?></option>
							<?php
								$i++;
								}
							?>
						</select>
					</div>
				</div>
				<div class="col-md-4">
		      		<div class="form-group">
						<?=$dylabels->resource_label;?>
						<select class="form-control m-select2" id="locationIdDashboard">
							<option>--Select <?=$dylabels->resource_label;?>---</option>
							<?php
								$i = 1;
								foreach ($location_list as $key => $value) {
							?>
								<option value="<?=$value->location_id;?>" <?= ($i == 1) ? 'selected' : ''?>><?=$value->location_name;?></option>
							<?php
								$i++;
								}
							?>
						</select>
					</div>
				</div>
			</div>
		</div> -->
		<div class="m-portlet m-portlet--mobile">
			<div class="m-portlet__body">
				<div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
				<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>
							<th>
								Checksheet Name
							</th>
							<th>
								Checksheet Prefix
							</th>
						</tr>
					</thead>
					<tbody>
					<?php
						foreach ($checksheet_list as $key => $value) {
					?>
						<tr>
							<td>
							<?php if($value->is_section_wise_audit == 1) { ?>
								<a href="<?=site_url();?>admin/audit/section/list?checksheet_id=<?=$value->checksheet_id;?>&location_id=<?=$location_id;?>&department_id=<?=$department_id;?>&is_signature=<?=$value->is_signature;?>"><?=$value->checksheet_name;?></a>
							<?php }else{ ?>
								<a href="<?=site_url();?>admin/audit/question/list?checksheet_id=<?=$value->checksheet_id;?>&location_id=<?=$location_id;?>&department_id=<?=$department_id;?>&is_signature=<?=$value->is_signature;?>"><?=$value->checksheet_name;?></a>
							<?php } ?>
							</td>
							<td><?=$module_prefix.'/'.$value->checksheet_id.'/'.$department_name.'/'.$location_name?></td>
						</tr>
					<?php
						}
					?>
					</tbody>
				</table>
			</div>
		</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
	
	var area_label="<?=$dylabels->resource_label;?>";
	var resource_label = "<?=$dylabels->resource_label;?>";

	var myTable;
    $(document).ready(function() {
      myTable = $("#sample_1").DataTable({
      	order: [],
      });
    });

    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	order: [],
	      });
    });

	$('#departmentList').select2({
		placeholder:"Select "+area_label
    });
    $('#locationIdDashboard').select2({
		placeholder:"Select "+resource_label
    }); 

    $("#departmentList").on("change",function(e){
		e.preventDefault();
		var department_id = $(this).val();
		getLocationListDashboard(department_id);
	});
	
	function getLocationListDashboard(department_id)
	{
		$.ajax({
		    url : site_url+"admin/settings/infra/infraSettings/LocationController/auditUserLocationListFromDepartment",
		    type : 'GET',
		    data : {department_id:department_id},
		    cache: false,
		    timeout: 20000,
		    success : function(data) { 
		    	$('#locationIdDashboard').find('option').remove();
		    	$('#locationIdDashboard').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
		        if(data && data !='' && data !='false'){
		        	var data = JSON.parse(data);
		        	$.each(data, function(key, value) {   
					     $('#locationIdDashboard').append($("<option></option>")
					                    .attr("value",value.location_id)
					                    .text(value.location_name)); 
					});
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

	$("#locationIdDashboard").on("change",function(e){
		e.preventDefault();
		var location_id = $(this).val();
		var department_id = $('#departmentList').val();
		getCheckSheetListDashboard(location_id, department_id);
	});
	
	function getCheckSheetListDashboard(location_id, department_id)
	{
		$.ajax({
		    url : site_url+"admin/audit/webaudit/AuditDashModuleController/CheckSheetListFromLocation",
		    type : 'GET',
		    data : {location_id:location_id, department_id:department_id},
		    cache: false,
		    timeout: 20000,
		    success : function(data) {      				
				myTable.clear();
                var jsonObject = JSON.parse(data);
                var checksheets = jsonObject.checksheet_list;
                if(jsonObject.module_prefix){
		    		var module_prefix = jsonObject.module_prefix;	
		    	}else{
		    		var module_prefix = '';
		    	}
                var result = checksheets.map(function(item){
                    var prefix = module_prefix+'/'+item.checksheet_id+'/'+jsonObject.department_name;
                    if(item.is_section_wise_audit == 1){
                    	var url = "<?=site_url();?>admin/audit/section/list?checksheet_id="+item.checksheet_id+"&location_id="+jsonObject.location_id+"&department_id="+jsonObject.department_id+"&is_signature"+item.is_signature;
                    }else{
                    	var url = "<?=site_url();?>admin/audit/question/list?checksheet_id="+item.checksheet_id+"&location_id="+jsonObject.location_id+"&department_id="+jsonObject.department_id+"&is_signature="+item.is_signature;
                    }
                    var checksheet_name = "<a href="+url+">"+item.checksheet_name+"</a>";
                    
                    var result = [];
                    result.push(checksheet_name); 
                    result.push(prefix);
                    result.push(jsonObject.department_name); 
                    result.push(jsonObject.location_name); 
                    return result;

                });
                myTable.rows.add(result); // add to DataTable instance
                myTable.draw(); // always redraw
		    },
		    error : function(request,error)
		    {
		        $("#loading_ajax").hide();
		        return;
		    }
		});

		return false;
	}
</script>