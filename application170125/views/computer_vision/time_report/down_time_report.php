<?php $this->load->view("layout/header");?>

<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}

	/* Status Color*/
	.Pending{
		background: orange;
	}
	.Approved{
		background:green;
		color: white;
	}
	.Rejected{
		background:red;
	}
	.contain_nc{
		background: red;
	}
	.allok{
		background: green;
		color:white;
	}
	/* end*/
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width:100%;">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($report_data) && $report_data->report_name != '' ? $report_data->report_name : 'IOT Down Time Report');?>
                    </h3>
                    <a href="<?=site_url('admin/iot/production/mis/daily/report')?>" class="btn btn-blueButton mt-3" style="float: right;"  >Back</a>
                </div>
            </div>
        </div>
		<div class="m-portlet__body pt-2">
			<div class="datefilter row">
				<div class="col-md-5"></div>
				<div class="col-md-2">
					<label>Fromdate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=(!empty($fromdate) ? date('m/d/Y',strtotime($fromdate)) : date('m/d/Y'));?>" placeholder="From Date" />
				</div>
				<div class="col-md-2">
					<label>Todate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=(!empty($todate) ? date('m/d/Y',strtotime($todate)) : date('m/d/Y'));?>" placeholder="To Date" />
				</div>
				<!-- <div class="col-md-2"> -->
					<!-- <label>Date</label> -->
					<!-- <div class='input-group date' id='datefilter'>
						<input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=(!empty($fromdate) ? date('m/d/Y',strtotime($fromdate)) : date('m/d/Y'));?>" readonly  placeholder="MM/DD/YYYY"/>
						<span class="input-group-addon">
							<i class="la la-calendar"></i>
						</span>
					</div> -->

					
				<!-- </div> -->
				<div class="col-md-2">
					<div class="form-group">
						<label>Resource</label>
						<select class="form-control m-input" name="resource_id" id="resource_id">
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($resource_id) && $resource_id == $machine_list[0]->location_id ? 'selected' : ($machine_list[0]->location_id == $l_row->location_id ? 'selected' : ''));?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<!-- <div class="col-md-2">
					<select class="form-control m-input " name="shift" id="shift">
						<option value="">All Shift</option>
						<?php if(!empty($shift_list)) : ?>
							<?php foreach ($shift_list as $skey => $s_row)  : ?>
								<option value="<?=($s_row->shift_id);?>" <?=(!empty($shift_id) && $shift_id == $s_row->shift_id ? 'selected' : '');?> ><?=($s_row->shift_name);?>(<?=(date('h:i a',strtotime($s_row->start_time)));?> - <?=(date('h:i a',strtotime($s_row->end_time)));?>)</option>
							<?php endforeach;?>
						<?php endif; ?>
					</select>
				</div> -->
				<div class="col-md-1 mt-4">
					<button class="btn default applydatefilter mt-2">Apply</button>
				</div>
			</div>
			<div id="filter_div">
				
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
</script>
<script type="text/javascript">
    // input group layout 
    // $('#datefilter').datepicker({
    // 	'dateFormat': 'dd-mm-yy',
    // 	todayBtn: "linked",
    // 	clearBtn: true,
    //     todayHighlight: true,
    //     orientation: "bottom left",
    //     templates: {
    //         leftArrow: '<i class="la la-angle-left"></i>',
    //         rightArrow: '<i class="la la-angle-right"></i>'
    //     }
    // });
	$('document').ready(function(){
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	function filterReport(){
		var resource_id = $("#resource_id").find("option:selected").val();
		// var tag_id = $("#tag_id").find("option:selected").val();
		// var fromdate = $('input[name=formdate').val();
		// var todate = $('input[name=formdate]').val();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var rid = "<?=$rid;?>";
		
		var shift = $("#shift").val();
		if(resource_id) {
			$.ajax({
				type: 'get',
				url: site_url+"admin/computervision/ComputerVisionController/downTimeReportFilter",
				data : {rid:rid,resource_id:resource_id,shift_id:shift,fromdate:fromdate,todate:todate},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
		
	}
</script>