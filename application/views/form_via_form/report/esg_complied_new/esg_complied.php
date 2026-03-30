<?php $this->load->view("layout/header");?>
<style type="text/css">
	.question-bg{
		background-color: #111C31;
		color: #fff;
	}
	.section-bg{
		background-color: lightgrey;
		font-weight: bold;
	}
	.question-hide-bg{
		background-color: #f9a53c;
		color: #000;
	}
	.active-type{
		border:2px solid black;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
	          	<div class="m-portlet__head-title" style="width:100%;">
	            	<h3 class="m-portlet__head-text"><strong>ESG Complied Report</strong></h3>
	          	</div>
	      	</div>
		</div>
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<div class="row mb-3">
				<div class="row col-md-12 mb-2">
					<div class="col-md-6">
						<a href="<?=site_url();?>admin/formviaform/report/esg-complied?type=1" class="btn btn-primary <?=$active_type == 1 ? 'active-type' : '';?>">YTD</a>
						<a href="<?=site_url();?>admin/formviaform/report/esg-complied?type=2" class="btn btn-primary <?=$active_type == 2 ? 'active-type' : '';?>">YOY</a>
					</div>
					<?php if(!empty($forms)):?>
					<div class="col-md-6">
						
						<!-- //@kiran@17052024 -->
						<a href="#" class="btn btn-secondary ml-4" style="float: right;" data-toggle="modal" data-target="#freshSyncModel" title="Press this when someone change the formula of question.">Fresh Sync</a>

						<a href="<?=site_url();?>cronjob/formviaform/esg-yearly/hide-question-insert" class="btn btn-success" style="float:right;color:white;margin-left: 20px;"  onclick="return confirm('Are you sure you want to new sync?')" onclick="$('#loading_ajax').show();" title="Press this when someone performs an audit OR someone change a answer of existing audited audit.">Sync Aggregate Dashboard</a> <!-- This  will truncate all data of yearly table and re-insert with calculation -->
						<a href="<?=site_url();?>admin/formviaform/report/esg-complied/sync-data" class="btn btn-success" style="float: right;" onclick="$('#loading_ajax').show();" title="Press this when someone performs an audit OR someone change a answer of existing audited audit.">Sync Audits</a>
					</div>
					<?php endif;?>
				</div>
				<div class="col-md-3">
					<label>Checksheets</label>
					<select class="form-control" id="checksheetId" style="width: 100%;">
						<?php foreach ($forms as $key => $value):?>
							<option value="<?=$value->fvf_main_form_id;?>" data-rel="<?=$value->fvf_main_areas;?>" <?=$value->fvf_main_form_id == $selected_form_id ? 'selected' : '';?>><?=$value->fvf_main_form_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
				<div class="col-md-3">
					<label>Areas</label>
					<select class="form-control" id="areaId" style="width: 100%;">
						<option value="0">All</option>
						<?php foreach ($areas as $key => $value):?>
							<option value="<?=$value->area_id;?>" <?=$value->area_id == $selected_area_id ? 'selected' : '';?>><?=$value->area_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
				<?php if($active_type == 1):?>
				<div class="col-md-3">
					<label>Year</label>
					<select class="form-control" id="yearId">
						<?php foreach($years as $key => $year): ?>
							<option value="<?=$year;?>" <?=$selected_year == $year ? "selected" : "";?>><?=$year;?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<?php endif;?>
				<div class="col-md-2">
					<button class="btn btn-primary mt-4" id="applyFilter">Apply</button>
				</div>
				<div class="col-md-12 mt-3">
					<table id="sample_1" class="table table-responsive table-bordered display nowrap">
						<?php
							if($active_type == 1):
								$this->load->view('form_via_form/report/esg_complied_new/esg_complied_filter_monthly');
							else:
								$this->load->view('form_via_form/report/esg_complied_new/esg_complied_filter_yearly');
							endif;
						?>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- //@kiran@17052024 - Fresh sync -->
<div class="modal fade modal-filter" id="freshSyncModel" tabindex="-1" role="dialog" aria-labelledby="modal-filter" aria-hidden="true">
  <div class="modal-dialog " role="document">
     <div class="modal-content">
        <div class="modal-header modal-header-product header-flex">
           <div class="p-10">
              <h5>Fresh Sync</h5>
           </div>
           <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form method="get" action="<?=site_url();?>admin/formviaform/report/freshSync" id="freshSyncForm">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
				<input type="hidden" name="form_id" value="<?=$forms[0]->fvf_main_form_id;?>" />
				<div class="row">
					<div class="form-group col-md-12">
						<span>Note: Press this when someone changes the formula of a question. After the fresh sync is done, please click on the sync audits button to update the latest data. The selected audits for the month and year will be synced based on the audit proxy date.</span>
					</div>
					<div class="form-group col-md-4">
						<select class="form-control" name="fy_year" required>
							<option value="">Year</option>
							<?php foreach($years as $year):?>
								<option value="<?=$year;?>"><?=$year;?></option>
							<?php endforeach;?>
						</select>
					</div>
					<div class="form-group col-md-4">
						<select class="form-control" name="fy_month" required>
							<option value="">Month</option>
							<?php
								for ($month = 3; $month <= 14; $month++) {
									// Calculate the month and year
									$currentMonth = ($month % 12) + 1; // Adjust for March to loop back to April
									$currentYear = floor(($month - 1) / 12);
									// Format the month and add it to the list
									$formattedMonth = date('M', mktime(0, 0, 0, $currentMonth, 1, $currentYear));
									$months_new[] = $formattedMonth;
								}
								foreach($months_new as $month):
									$keym = date('m',strtotime($month));
									echo "<option value='{$keym}'>{$month}</option>";
								endforeach;
							?>
						</select>
					</div>
					<div class="form-group col-md-4">
						<button type="submit" class="btn btn-success">Submit</button>
					</div>
				</div>
			</form>
        </div>
     </div>
  </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	$("#checksheetId").select2();
	$("#yearId").select2();
	$("#areaId").select2();
	$("#sample_1").dataTable({
		dom: 'Bfrtip',
        order: [],
        sort:false,
        paginate:false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel',header: true,filename: "ESG_monitoring_report.xls"}	//'excel'
        ],
	});
	$("#checksheetId").change(function(e){
		var form_id = $(this).val();
		var form_areas = $(this).find(":selected").attr('data-rel');
		if(!form_id)return false;
		$.ajax({
			type: 'POST',
			url: site_url+"admin/form_via_form/esg-report/FormEsgController/getFormAreas",
			data : {form_id:form_id,form_areas:form_areas},
			success: function (data){
				var area_dp = $("#areaId");
                area_dp.empty();
                var resourcecount = data.length;
                if(resourcecount != 1){
                	area_dp.append("<option value=\"\"></option>");
                }
                $.each(data, function(key, value) {
                    area_dp.append(`<option value='${value.area_id}' ${key == 0 ? 'selected' : ''}>${value.area_name}</option>`);
                });
			}
		});
	});
	$("#applyFilter").click(function(e){
		var form_id = $("#checksheetId").find(":selected").val();
		var area_id = $("#areaId").find(":selected").val();
		var year = $("#yearId").find(":selected").val();
		var active_type = `<?=$active_type;?>`;
		if(!form_id){
			return false;
		}
		$.ajax({
			type: 'POST',
			url: site_url+"admin/form_via_form/esg-report/FormEsgController/compliedReportFilter",
			data : {form_id:form_id,area_id:area_id,year:year,active_type:active_type},
			success: function (data){
				$('#sample_1').DataTable().clear().destroy();
				$("#sample_1").html(data);
				$("#sample_1").dataTable({
					dom: 'Bfrtip',
			        order: [],
			        sort:false,
			        paginate:false,
			        buttons: [
			            {extend: 'excel', text: 'Export to Excel',header: true,filename: "ESG_monitoring_report.xls"}	//'excel'
			        ],
				});
			}
		});
	});
</script>
<script type="text/javascript">
	$(document).ready(function() {
		$('#freshSyncForm').on('submit', function(event) {
			var isValid = true;
			$('#freshSyncForm').find('[required]').each(function() {
				if ($(this).val() === '') {
					isValid = false;
					return false; // Exit the loop
				}
			});
			if (isValid) {
				//@kiran@14062024 - Fresh sync should work with selected checksheet from drodpown of checksheet
				$('#freshSyncForm input[name="form_id"]').val($('#checksheetId').val());
				//end
				$('#loading_ajax').show();
			} else {
				event.preventDefault();
				alert('Please fill out all required fields.');
			}
		});
	});
</script>