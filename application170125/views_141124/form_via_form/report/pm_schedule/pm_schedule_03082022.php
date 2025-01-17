<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						PM Schedule Report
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
			<table class="table-responsive table-bordered display nowrap" id="sample_1">
              	<thead>
                  <tr>
                      <th>FORM NAME</th>
                      <th><?=strtoupper($infra_label->area);?> ID</th>
                      <th><?=strtoupper($infra_label->area);?></th>
                      <th><?=strtoupper($infra_label->resource);?> ID</th>
                      <th><?=strtoupper($infra_label->resource);?></th>
                      <th><?=strtoupper($infra_label->subresource);?></th>
                      <th>FREQUENCY</th>
                      <th>PLAN FROM</th>
                      <th>PLAN TO</th>
                      <th>PM DONE-DATE</th>
                      <th>USERS</th>
                      <th>APPROVERS</th>
                      <th>DETAILS</th>
                  </tr>
              	</thead>
              	<tbody>
                  	<?php
						$this->load->view('form_via_form/report/pm_schedule/pm_schedule_filter');
					?>
              	</tbody>
          	</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
	$("#formId").select2({
		placeholder:"Select Form"
	})
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "ordering": false,
    });
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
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
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/pm-schedule-filter",
			data : {fromdate:fromdate,todate:todate,plant_id:plant_id,area_id:area_id,resource_id:resource_id,subresource_id:subresource_id},
			success: function (data){
				$('#sample_1').DataTable().destroy();
                $('#sample_1').find('tbody').empty();
                $('#sample_1').find('tbody').append(data);
                $('#sample_1').DataTable({
			        dom: 'Bfrtip',
			        order: [],
			        "paging":false,
			        buttons: [
			            {extend: 'excel', text: 'Export to Excel'}	//'excel'
			        ],
			        "ordering": false,
			    }).draw();
			}
		});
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
            data : {area_ids:[area_id]},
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