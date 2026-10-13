<?php $this->load->view("layout/header");?>
<style type="text/css">
	.dataTables_length{
		margin-right: 15px;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Schedule Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="row mb-3">
				<div class="col-md-2">
					<label><?=$infra_label->plant;?></label>
					<select class="form-control" id="plantId" style="width: 100%;">
						<option value=""></option>
						<?php foreach ($plants as $key => $value):?>
							<option value="<?=$value->plant_id;?>" <?=$value->plant_id == $plant_id ? "selected" : "";?>><?=$value->plant_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
				<div class="col-md-2">
					<label><?=$infra_label->area;?></label>
					<select class="form-control" id="areaId" style="width: 100%;">
						<option value=""></option>
					</select>
				</div>
				<div class="col-md-2">
					<label><?=$infra_label->resource;?></label>
					<select class="form-control" id="resourceId" style="width: 100%;">
						<option value=""></option>
					</select>
				</div>
				<div class="col-md-2">
					<label><?=$infra_label->subresource;?></label>
					<select class="form-control" id="subresourceId" style="width: 100%;">
						<option value=""></option>
					</select>
				</div>
				<div class="col-md-2">
					<label>Frequency</label>
					<select class="form-control" id="frequency_type" style="width: 100%;">
						<option value="">All</option>
						<option value="Custom">Custom</option>
						<option value="Weekly">Weekly</option>
						<option value="Monthly">Monthly</option>
						<option value="Daily">Daily</option>
					</select>
				</div>
				<div class="col-md-2">
					<label>Audit Type</label>
					<select class="form-control" id="audit_type" style="width: 100%;">
						<option value="">All</option>
						<option value="done">Audit Done</option>
						<option value="not_done">Audit Not Done</option>
					</select>
				</div>
				<div class="col-md-2">
					<label>Fromdate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate ? date("m/d/Y",strtotime($fromdate)) : "";?>" placeholder="From Date" />
				</div>
				<div class="col-md-2">
					<label>Todate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate ? date("m/d/Y",strtotime($todate)) : "";?>" placeholder="To Date" />
				</div>
				<div class="col-md-2">
					<button class="btn btn-primary applydatefilter mt-4">Apply</button>
				</div>
			</div>
			<table class="table table-responsive table-bordered display nowrap" id="sample_1">
              	<thead>
                  <tr>
                      <th>FORM NAME</th>
                      <th><?=strtoupper($infra_label->plant);?></th>
                      <th><?=strtoupper($infra_label->area);?> ID</th>
                      <th><?=strtoupper($infra_label->area);?></th>
                      <th><?=strtoupper($infra_label->resource);?> ID</th>
                      <th><?=strtoupper($infra_label->resource);?></th>
                      <th><?=strtoupper($infra_label->subresource);?> ID</th>
                      <th><?=strtoupper($infra_label->subresource);?></th>
                      <th>FREQUENCY</th>
                      <!-- <th>PLAN FROM</th>
                      <th>PLAN TO</th> -->
                      <th>USERS</th>
                      <th>DONE-DATE</th>
                      <th>DONE-BY</th>
                      <th>APPROVERS</th>
                      <th>APPROVAL STATUS</th>
                      <th>DETAILS</th>
                  </tr>
              	</thead>
          	</table>

          	<!-- send mail excel -->
          	<hr>
          	<form method="post" action="<?=site_url();?>admin/formviaform/pm-schedule-report/send-excel-mail">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
          		<div class="row mb-3">
          			<div class="col-md-2">
						<label><?=$infra_label->plant;?></label>
						<select class="form-control" id="plantId_mail" name="plant_id" style="width: 100%;">
							<option value=""></option>
							<?php foreach ($plants as $key => $value):?>
								<option value="<?=$value->plant_id;?>" <?=$value->plant_id == $plant_id ? "selected" : "";?>><?=$value->plant_name;?></option>
							<?php endforeach;?>
						</select>
					</div>
					<div class="col-md-2">
						<label>PM STATUS</label>
						<select class="form-control" id="pm_status_id" name="pm_done_status" style="width: 100%;">
							<option value=""></option>
							<option value="1">Done</option>
							<option value="2">Not-Done</option>
						</select>
					</div>
          			<div class="col-md-2">
						<label>Fromdate</label>
						<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate_mail" name="fromdate" value="<?=$fromdate ? date("m/d/Y",strtotime($fromdate)) : "";?>" placeholder="From Date" />
					</div>
					<div class="col-md-2">
						<label>Todate</label>
						<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate_mail" name="todate" value="<?=$todate ? date("m/d/Y",strtotime($todate)) : "";?>" placeholder="To Date" />
					</div>
					<div class="col-md-4">
						<label>Users</label>
						<select class="form-control" name="email_ids[]" id="user_ids" style="width: 100%;" multiple required>
							<option value=""></option>
							<?php foreach ($plant_users as $key => $user):?>
								<option value="<?=$user->email;?>"><?=$user->name;?></option>
							<?php endforeach;?>
						</select>
					</div>
					<div class="col-md-2">
						<button type="submit" class="btn btn-primary mt-4">Mail Report</button>
					</div>
				</div>
			</form>
			<!-- end -->

		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
	$("#formId").select2({
		placeholder:"Select Form"
	});
	$("#user_ids").select2({
		placeholder:"Select User"
	});
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
    $('#datepicker_fromdate_mail').datepicker();
    $('#datepicker_todate_mail').datepicker();
</script>
<script type="text/javascript">
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var plant_id = $("#plantId option:selected").val();
		var area_id = $("#areaId option:selected").val();
		var resource_id = $("#resourceId option:selected").val();
		var subresource_id = $("#subresourceId option:selected").val();
		ajaxTableLoad(1);
	});
</script>

<script type="text/javascript">
	$("#plantId").select2({
		placeholder:"Select Line"
	});
	$("#areaId").select2({
		placeholder:"Select Machine"
	});
	$("#resourceId").select2({
		placeholder:"Select Parts"
	});
	$("#subresourceId").select2({
		placeholder:"Select Sub Resource"
	});
	$("#frequency_type").select2({
		// placeholder:"Select Sub Resource"
	});
	$("#audit_type").select2({
		// placeholder:"Select Sub Resource"
	});
	$("#plantId").on("change",function(e){
		var plant_id = $(this).val();
		$("#areaId").empty();
		arealistInfra(plant_id);
	});
	function arealistInfra(plant_id){
		$.ajax({
            type: 'GET',
            url: site_url+"admin/settings/infra/infraSettings/PlantController/departmentListAjaxMultiple",
            data : {plant_ids:[plant_id]},
            dataType: "json",
            success: function (data){
                var area_dp = $("#areaId");
                area_dp.empty();

                area_dp.append("<option value='0'>All</option>");

                $.each(data, function(key, value) {
                    area_dp.append("<option value=\"" + value.department_id + "\">" + value.department_name + "</option>");
                });
            }
        });
	}
	$("#areaId").on("change",function(e){
		var area_id = $(this).val();
		$("#resourceId").empty();
		resourcelistInfra(area_id);
	});
	function resourcelistInfra(area_id){
		$.ajax({
            type: 'POST',
            url: site_url+"admin/settings/infra/infraSettings/LocationController/resoucesAreaWise",
            data : {area_ids:[area_id],is_report:1},
            dataType: "json",
            success: function (data){
                var resource_dp = $("#resourceId");
                resource_dp.empty();
                var resourcecount = data.length;
                resource_dp.append("<option value='0'>All</option>");
                $.each(data, function(key, value) {
                    resource_dp.append("<option value=\"" + value.location_id + "\">" + value.location_name + "</option>");
                });
            }
        });
	}

	$("#resourceId").on("change",function(e){
        var resource_id = $(this).val();
        if(resource_id){
            $("#subresourceId").empty();
            subResourcelistInfra(resource_id);
        }
    });
    function subResourcelistInfra(resource_id){
        $.ajax({
            type: 'POST',
            url: site_url+"admin/settings/infra/infraSettings/LocationController/subResoucesResourceWise",
            data : {resource_ids:[resource_id]},
            dataType: "json",
            success: function (data){
                var subresource_dp = $("#subresourceId");
                subresource_dp.empty();
                var subresourcecount = data.length;
                subresource_dp.append("<option value='0'>All</option>");
                $.each(data, function(key, value) {
                    subresource_dp.append("<option value=\"" + value.subresource_id + "\">" + value.subresource_name + "</option>");
                });
            }
        });
    }
</script>

<script type="text/javascript">
$(document).ready(function(){
	ajaxTableLoad();
});
function ajaxTableLoad(is_filter=null){
	$('#sample_1').DataTable().destroy();
	$('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        buttons: [
            'excel'
        ],
        pageLength: 20,
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/form_via_form/FormViaFormReportController/pmScheduleReportAjax',
            'data': function(data){
            	var fromdate = $('input[name=fromdate').val();
				var todate = $('input[name=todate]').val();
				data.fromdate = fromdate;
	            data.todate = todate;
				if(is_filter){
	            	var plant_id = $('#plantId').val();
					var area_id = $("#areaId option:selected").val();
					var resource_id = $("#resourceId option:selected").val();
					var subresource_id = $("#subresourceId option:selected").val();
					var frequency_type = $("#frequency_type option:selected").val();
					var audit_type = $("#audit_type option:selected").val();
	            	data.plant_id = plant_id;
	            	data.area_id = area_id;
	            	data.resource_id = resource_id;
	            	data.subresource_id = subresource_id;
	            	data.frequency_type = frequency_type;
	            	data.audit_type = audit_type;
				}
           	}
        },
        'columns': [
            { data: 'fvf_main_form_name' },
            { data: 'plant_name' },
            { data: 'area_id' },
            { data: 'area_name' },
            { data: 'resource_id' },
            { data: 'resource_name' },
            { data: 'subresource_id' },
            { data: 'subresource_name' },
            { data: 'fvf_schedule_frequency' },
            //{ data: 'fvf_schedule_startdate' },
            //{ data: 'fvf_schedule_enddate' },
            { data: 'fvf_schedule_users' },
            { data: 'last_audit_date' },
            { data: 'last_audited_by' },
            { data: 'approver_users' },
            { data: 'approval_status' },
            {
                data:"",
                render: function (data, type, full, meta) {
                    var checked = "";
                    if(typeof full.last_audit.fvf_main_audit_id == 'undefined'){
                        return '';
                    }
                    return `<a href="${site_url}admin/formviaform/report/checksheetaudit/view/${full.last_audit.fvf_main_audit_id}" style="word-break: break-all;" target="_blank">${site_url}admin/formviaform/report/checksheetaudit/view/${full.last_audit.fvf_main_audit_id}</a>`;
                },
            }
        ]
    });
}
</script>