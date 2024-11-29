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
                <div class="m-portlet__head-title" style="width:100%;" >
                    <h3 class="m-portlet__head-text">
                    	<?=!empty($report_data) ? $report_data->report_name : 'Hourly Production Planning'; ?>
                    </h3>
                    <a style="float: right;" href="<?=site_url('admin/mould/add/');?><?=$resource_id;?>" class="btn btn-blueButton mt-3"> Back</a>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-3"></div>
				<div class="col-md-4"></div>
				<div class="col-md-2">
					<!-- <label>Date</label> -->
					<div class='input-group date' id='datefilter'>
						<input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=(!empty($fromdate) ? date('d-m-Y',strtotime($fromdate)) : date('d-m-Y') );?>" readonly  placeholder="DD-MM-YYYY"/>
						<span class="input-group-addon">
							<i class="la la-calendar"></i>
						</span>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<!-- <label>Resource</label> -->
						<select class="form-control m-input" name="resource_id" id="resource_id">
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($resource_id) && $resource_id == $l_row->location_id ? "selected" : (!empty($machine_list) && $machine_list[0]->location_id == $l_row->location_id ? 'selected' : ''));?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<!-- <div class="col-md-2">
					<select class="form-control m-input" name="tag_id" id="tag_id">
						<option value=""> -- Select Boolean Tag -- </option>
						<?php if(!empty($tag_list)) : ?>
							<?php foreach ($tag_list as $tkey => $t_row)  : ?>
								<option value="tag<?=($t_row->tag_id);?>" <?=(!empty($tag_id) && $tag_id == $t_row->tag_id ? 'selected' : (!empty($tag_list) && $tag_list[0]->tag_id == $t_row->tag_id ? 'selected' : ''));?>><?=($t_row->tag_type);?></option>
							<?php endforeach;?>
						<?php endif; ?>
					</select>
				</div>
				<div class="col-md-2">
					<select class="form-control m-input" name="shift" id="shift">
						<option value=""> -- All Shift -- </option>
						<?php if(!empty($shift_list)) : ?>
							<?php foreach ($shift_list as $skey => $s_row)  : ?>
								<option value="<?=($s_row->shift_id);?>" ><?=($s_row->shift_name);?>(<?=(date('h:i a',strtotime($s_row->start_time)));?> - <?=(date('h:i a',strtotime($s_row->end_time)));?>)</option>
							<?php endforeach;?>
						<?php endif; ?>
					</select>
				</div> -->
				<!-- <div class="col-md-2">
					
				</div> -->
				<div class="col-md-1">
					<div class="form-group">
						<!-- <label class="mt-2"><input type="checkbox" name="disp_total" value="1" class="form-group ml-3 disp_total"  /> Display Total</label> -->
						<!-- <label class="mt-2 counter_option" style="display: <?=!empty($tag_list) ? 'contents' : 'none';?>;" ><input type="checkbox" name="disp_counter" value="1" class="form-group ml-3 disp_counter"  /> Display Tag Data</label> -->
						<button class="btn default applydatefilter ml-4">Apply</button>
					</div>
				</div>
			</div>
			<div id="filter_div" class="table-responsive" >
				
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	// $("#shift").select2({
	// 	placeholder:"Select Shift"
	// });
</script>
<script type="text/javascript">
    $('#datefilter').datepicker({
    	format: 'dd-mm-yyyy',
    	todayBtn: "linked",
    	clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });
	$("#tag_id").on("change", function(){
		if($(this).val()){
			// alert($(this).val());
			$(".counter_option").show();
		}else{
			$(".counter_option").hide();
		}
	});

	$('document').ready(function(){
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	/*$(document).on('change', '#resource_id', function() {
		var resource_id = $(this).val();
		if(resource_id) {
			$.ajax({
				type: 'GET',
				url: site_url+"admin/computervision/ComputerVisionController/getBooleanTagVirtualOn",
				data : {resource_id:resource_id, report_type:'boolean'},
				success: function (data){
					$('#tag_id').empty();
					$.each(JSON.parse(data), function(key, value) {
						$('#tag_id').append("<option value=\"tag"+ value.tag_id + "\" >" + value.tag_type+ "</option>");
					});
				}
			});
		}
	});*/
	function filterReport(){
		var resource_id = $("#resource_id").find("option:selected").val();
		var fromdate = $('input[name=formdate').val();
		if(resource_id) {
			$.ajax({
				type: 'get',
				url: site_url+"admin/computervision/ThingsConnectReportController/plan_production_filter",
				data : {resource_id:resource_id,fromdate:fromdate},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
		
	}
</script>