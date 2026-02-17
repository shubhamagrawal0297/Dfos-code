<?php
$showLineFilter	= isset($showLineFilter) ? $showLineFilter : false;
$showAuditDateFilter = isset($showAuditDateFilter) ? $showAuditDateFilter : false;

if($showLineFilter)
{
	$url = site_url() . "api/v3/formviaform/task-to-me/get-line-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
	$lineData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');
	if($lineData)
	{
		$linesData = $lineData->Root;
	}
}

$showAreaFilter = isset($showAreaFilter) ? $showAreaFilter : false;
if($showAreaFilter)
{
	$url = site_url() . "api/v3/formviaform/task-to-me/get-area-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
	$areaData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');
	if($areaData)
	{
		$areasData = $areaData->Root;
	}
}
?>

<div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  	<div class="modal-dialog modal-lg" role="document">
    	<div class="modal-content">
      	<div class="modal-header">
        	<h5 class="modal-title" id="exampleModalLabel">Filter</h5>
        	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          		<span aria-hidden="true">&times;</span>
        	</button>
      	</div>
      	<div class="modal-body">
	  		<form id='filter'>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">CheckSheet Name</label>
					<div class="col-sm-9">
						<input type="text" name="checksheet_name" class="form-control" placeholder="CheckSheet Name" value="<?=(isset($_GET['checksheet_name']) ?$_GET['checksheet_name']:'')?>">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Ticket No.</label>
					<div class="col-sm-9">
						<input type="text" name="ticket_no" class="form-control" placeholder="Ticket No." value="<?=(isset($_GET['ticket_no']) ?$_GET['ticket_no']:'')?>">
					</div>
				</div>
				
				<?php
				if(isset($showAnserFilter) && $showAnserFilter)
				{
				?>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Main Form Answer</label>
					<div class="col-sm-9">
						<input type="text" name="main_answer" class="form-control" placeholder="Main Form Answer" value="<?=(isset($_GET['main_answer']) ?$_GET['main_answer']:'')?>">
					</div>
				</div>
				<?php
				}
				?>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Auditor Name</label>
					<div class="col-sm-9">
						<input type="text" name="auditor_name" class="form-control" placeholder="Auditor Name" value="<?=(isset($_GET['auditor_name']) ?$_GET['auditor_name']:'')?>">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Resource Name</label>
					<div class="col-sm-9">
						<?php
						if(isset($showResourceFilter) && $showResourceFilter)
						{
						?>
							<input type="text" name="resource_name" class="form-control" placeholder="Resource Name" value="<?=(isset($_GET['resource_name']) ?$_GET['resource_name']:'')?>">
						<?php
						}
						else
						{
							?>
							<input type="text" class="form-control" placeholder="Resource Name">
							<?php
						}
						?>
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Unique No</label>
					<div class="col-sm-9">
						<input type="text" name="unique_no" class="form-control" placeholder="Unique No" value="<?=(isset($_GET['unique_no']) ?$_GET['unique_no']:'')?>">
					</div>
				</div>

				<?php
				if($showAreaFilter)
				{
				?>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label"><?=$areaFilterLabel?></label>
					<div class="col-sm-9">
						<select name="area" class="form-control">
							<option value="">Select Area</option>
							<?php
							foreach($areasData as $area)
							{
							?>
							<option value="<?=$area->department_id?>" <?=(isset($_GET['area']) && $_GET['area'] == $area->department_id ?'selected':'')?>><?=$area->department_name?></option>
							<?php
							}
						?>
						</select>
					</div>
				</div>
				<?php
				}
				?>

				<?php
				if($showLineFilter)
				{
				?>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label"><?=$lineFilterLabel?></label>
					<div class="col-sm-9">
						<select name="line" class="form-control">
							<option value="">Select Line</option>
							<?php
							foreach($linesData as $line)
							{
							?>
							<option value="<?=$line->line_id?>" <?=(isset($_GET['line']) && $_GET['line'] == $line->line_id ?'selected':'')?>><?=$line->line_name?></option>
							<?php
							}
						?>
					</select>
				</div>
				</div>
				<?php
				}
				?>

				<?php
				if($showAuditDateFilter)
				{
				?>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label"><?=$auditDateFilterLabel?></label>
					<div class="col-sm-5">
						<input autocomplete="off" type="text" name="audit_from_date" class="form-control audit_date_filter" placeholder="Audit From Date" value="<?=(isset($_GET['audit_from_date']) ?$_GET['audit_from_date']:'')?>">
					</div>
					<div class="col-sm-4">
						<input autocomplete="off" type="text" name="audit_to_date" class="form-control audit_date_filter" placeholder="Audit To Date" value="<?=(isset($_GET['audit_to_date']) ?$_GET['audit_to_date']:'')?>">
					</div>
				</div>
				<?php
				}
				?>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Status</label>
					<?php
					if(isset($showAuditStatus) && $showAuditStatus)
					{
						?>
						<div class="col-sm-9">
							<select name="filter_status" class="form-control search_filter p-2" id="">
								<option value="1" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 1 ?'selected':'')?>>Pending</option>
								<option value="2" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 2 ?'selected':'')?>>Approved</option>
								<option value="3" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 3 ?'selected':'')?>>Rejected</option>
							</select>
						</div>
						<?php
					}
					else
					{
					?>
						<div class="col-sm-9">
							<select name="filter_status" class="form-control search_filter p-2" id="">
								<?php if($is_allfilter): //@kiran@30072024#ncsecondaryclosure ?>
									<option value="4" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 4 ?'selected':'')?>>All</option>
								<?php endif; //end@kiran@30072024#ncsecondaryclosure?>
								<option value="1" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 1 ?'selected':'')?>>Pending</option>
								<option value="2" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 2 ?'selected':'')?>>Completed</option>
							</select>
						</div>
					<?php
					}
					?>
				</div>
				<input type="hidden" name="clearfilter" value="1">
			</form>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="searchFilter()" class="btn btn-primary">Search</button>
      </div>
    </div>
  </div>
</div>

<!-- // start@mitesh@28042025#filter_btn_ttm -->
<script>
	$(function(){
		$(".audit_date_filter").datepicker({
			format: 'dd-mm-yyyy',
			autoclose: true,
			todayHighlight: true,
			todayBtn: true,
			//startDate: new Date(),
			container: '#exampleModal',
			clearBtn: true,
		});

		$(".filter-btn").click(function(){
			$("#filter [name='filter_status']").val($(this).data('value'));
			$("#loading_ajax").show();
			searchFilter();
		});
	});

	function makeFilterBtnActive()
	{
		let filterStatusValue = $("#filter [name='filter_status']").val();
		$(".filter-btn").removeClass('filter-btn-selected');
		$(`.filter-btn[data-value='${filterStatusValue}']`).addClass('filter-btn-selected');
	}

	function hideClearButton(formDataArray)
	{
		// List of field names to ignore (like hidden fields)
		var ignoreFields = ['clearfilter'];

		// Filter out empty values and hidden fields
		var filledFields = formDataArray.filter(function(item) {
			return item.value !== '' && !ignoreFields.includes(item.name);
		});

		console.log(filledFields[0].name);
		// Check if only 'filter_status' has a value
		if (
			filledFields.length === 1 &&
			filledFields[0].name === 'filter_status'
		) {
			$('#clear_filter').hide();
			
			// Step 1: Get the current query string from the URL
			var queryParams = new URLSearchParams(window.location.search);

			// Step 2: Set or update 'clearfilter' to 0
			queryParams.set('clearfilter', '0');

			// Step 3: Build the new URL
			var newUrl = window.location.origin + window.location.pathname + '?' + queryParams.toString();

			// Step 4: Push the updated URL to the browser history
			window.history.pushState({ path: newUrl }, '', newUrl);
		}
	}

	$(document).on('change', '[name="area"]', function(){
		var areaId = $(this).val() ? $(this).val() : '';
		
		$.ajax({
			url: site_url + 'api/v3/formviaform/task-to-me/get-line-list?user_id=<?=$this->user_id?>&module_id=<?=$this->module_id?>&area_id=' + areaId,
			type: 'GET',
			success: function(response) {
				var lines = response.Root;
				var lineSelect = $('select[name="line"]');
				lineSelect.empty();
				lineSelect.append('<option value="">Select Line</option>');
				lines.forEach(function(line) {
					lineSelect.append('<option value="' + line.line_id + '">' + line.line_name + '</option>');
				});
			},
			error: function() {
				console.error('Failed to fetch lines for the selected area.');
			}
		});
		
	});
</script>
<!-- // end@mitesh@28042025#filter_btn_ttm -->