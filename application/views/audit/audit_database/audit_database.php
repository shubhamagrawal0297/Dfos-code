<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
	/*.select2-container--default .select2-selection--multiple, .select2-container--default .select2-selection--single{
		margin-right: 15px;
	}*/
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">

			<div class="row col-md-12">
				<div class="col-md-4">
					<div class="form-group">
						<label>Checksheets</label>&nbsp;<span style="color: red;">*</span>
						<select class="form-control" id="checksheetListAudit">
							<option value="">---Checksheet---</option>
							<?php 
								foreach ($checksheet_list as $key => $value) {
							?>
								<option value="<?=$value->checksheet_id;?>"><?=$value->checksheet_name;?></option>
							<?php
								}
							?>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label>Questions</label>
						<select class="form-control" id="questionListAudit" multiple="">
							<option value="">---Questions---</option>
						</select>
					</div>
				</div>
				<div class="col-md-4">
                  <label>Fromdate</label>
                  <input class="form-control form-control-inline date-picker" type="text" id="filter_fromdate" name="fromdate" placeholder="Date" required="required" value="<?=$fromdate;?>" />
               </div>
               <div class="col-md-4">
                  <label>Todate</label>
                  <input class="form-control form-control-inline date-picker" type="text" id="filter_todate" name="todate" placeholder="Date" required="required" value="<?=$todate;?>" />
               </div>
				<div class="col-md-3">
					<div class="form-group">
						<button type="button" class="btn btn-primary" id="ApplyBtn" style="margin-top: 1.9rem;">Apply</button>
						<button type="button" class="btn btn-danger" id="Resetbtn" style="margin-top: 1.9rem;">Reset</button>
					</div>
				</div>
			</div>
			<div id="filter_div" class="col-md-12" style="margin-top: 20px;">
				<table class="m-datatable" id="html_table" width="100%">
					<thead>
						<tr>
							<th>Data</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>No Record Found</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>	
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
	var area_label = "<?=$dylabels->area_label;?>";
	var resource_label = "<?=$dylabels->resource_label;?>";

    $('#departmetnListAudit').select2({
        placeholder:"Select "+area_label
    });
    $('#locationListAudit').select2({
        placeholder:"Select "+resource_label
    });
    $('#checksheetListAudit').select2({
        placeholder:"Select Checksheet"
    });  
    $('#questionListAudit').select2({
        placeholder:"Select Question"
    });
</script>

<script type="text/javascript">
   $('#filter_fromdate').datepicker();
   $('#filter_todate').datepicker();
</script>

<script type="text/javascript">

$("#departmetnListAudit").on("change",function(e){
	e.preventDefault();
	var department_id = $(this).val();
	getAuditLocationList(department_id);
});
	
function getAuditLocationList(department_id)
{
	$.ajax({
	    url : site_url+"admin/audit/AuditDatabaseController/locationListDepartmentWise",
	    type : 'GET',
	    data : {department_id:department_id},
	    cache: false,
	    timeout: 20000,
	    success : function(data) { 
	    	$('#locationListAudit').find('option').remove();
	    	$('#locationListAudit').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				    $('#locationListAudit').append($("<option></option>")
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

$("#locationListAudit").on("change",function(e){
	e.preventDefault();
	var location_id = $(this).val();
	getAuditChecksheetList(location_id);
});

function getAuditChecksheetList(location_id)
{
	var department_id = $('#departmetnListAudit').find(":selected").val();

	$.ajax({
	    url : site_url+"admin/audit/AuditDatabaseController/checksheetListDepartLocatWise",
	    type : 'GET',
	    data : {department_id:department_id,location_id:location_id},
	    cache: false,
	    timeout: 20000,
	    success : function(data) { 
	    	$('#checksheetListAudit').find('option').remove();
	    	$('#checksheetListAudit').append($("<option></option>").attr("value",'').text("---Select Checksheet---"));              
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				    $('#checksheetListAudit').append($("<option></option>")
				                    .attr("value",value.checksheet_id)
				                    .text(value.checksheet_name)); 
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

$("#ApplyBtn").on("click",function(e){
	e.preventDefault();
	AuditFilter();
});
$("#Resetbtn").on("click",function(e){
	e.preventDefault();
	location.reload();
});

$("#checksheetListAudit").on("change",function(e){
	e.preventDefault();
	var checksheet_id = $(this).val();
	getChecksheetQuestionList(checksheet_id);
});

function getChecksheetQuestionList(checksheet_id){
	$.ajax({
	    url : site_url+"admin/audit/AuditDatabaseController/checksheetQuestionList",
	    type : 'GET',
	    data : {checksheet_id:checksheet_id},
	    cache: false,
	    timeout: 20000,
	    success : function(data) { 
	    	$('#questionListAudit').find('option').remove();
	    	$('#questionListAudit').append($("<option></option>").attr("value",'').text("---Select Question---"));              
	        if(data && data !='' && data !='false'){
	        	var data = JSON.parse(data);
	        	$.each(data, function(key, value) {   
				    $('#questionListAudit').append($("<option></option>")
				                    .attr("value",value.question_id)
				                    .text(value.question_name)); 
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

/*AuditFilter("reset");*/

function AuditFilter()
{
	var checksheet_id = $('#checksheetListAudit').find(":selected").val();
	var fromdate = $('#filter_fromdate').val();
	var todate = $('#filter_todate').val();
	var question_ids = [];
	$("#questionListAudit :selected").each(function(){
        question_ids.push($(this).val()); 
    });

    if(!checksheet_id){
    	return ;
    }
    
	var filter_data = {checksheet_id:checksheet_id,fromdate:fromdate,todate:todate,question_ids:question_ids};
    $.ajax({
        type: 'GET',
        url: site_url+"admin/audit/AuditDatabaseController/auditFilter",
        data : {filter_data},
        success: function (data)
        {
            $("#filter_div").html(data);
        }
    });
}

</script>

<script type="text/javascript">
	$(".auditDatabase").addClass("m-menu__item--active");
</script>