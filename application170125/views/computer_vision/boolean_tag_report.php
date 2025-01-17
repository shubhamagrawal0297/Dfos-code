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
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        IOT Boolean Report
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-3">
					<h5><?=(!empty($module_label) ? $module_label : '');?></h5>
				</div>
			</div>
			<div class="datefilter row mb-3">
				<div class="col-md-2">
					<label>Date</label>
					<div class='input-group date' id='datefilter'>
						<input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=date('d-m-Y');?>" readonly  placeholder="DD-MM-YYYY"/>
						<span class="input-group-addon">
							<i class="la la-calendar"></i>
						</span>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<label>Resource</label>
						<select class="form-control m-input" name="resource_id" id="resource_id">
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($machine_list) && $machine_list[0]->location_id == $l_row->location_id ? 'selected' : '');?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-2">
					<label>Boolean Tags</label>
					<select class="form-control m-input" name="tag_id" id="tag_id">
						<option value=""> -- Select Tag -- </option>
						<?php if(!empty($tag_list)) : ?>
							<?php foreach ($tag_list as $tkey => $t_row)  : ?>
								<option value="tag<?=($t_row->tag_id);?>" <?=(!empty($tag_list) && $tag_list[0]->tag_id == $t_row->tag_id ? 'selected' : '');?> ><?=($t_row->tag_type);?></option>
							<?php endforeach;?>
						<?php endif; ?>
					</select>
				</div>
				<div class="col-md-2">
					<label>Shift</label>
					<select class="form-control m-input m-select2" name="shift" id="shift" multiple>
						<option value=""> -- Select Shift -- </option>
						<?php if(!empty($shift_list)) : ?>
							<?php foreach ($shift_list as $skey => $s_row)  : ?>
								<option value="<?=($s_row->shift_id);?>" ><?=($s_row->shift_name);?>(<?=(date('h:i a',strtotime($s_row->start_time)));?> - <?=(date('h:i a',strtotime($s_row->end_time)));?>)</option>
							<?php endforeach;?>
						<?php endif; ?>
					</select>
				</div>
				<div class="col-md-3" style="display: contents;">
					<div class="form-group mt-4">
						<label class="mt-2"><input type="checkbox" name="disp_total" value="1" class="form-group ml-3 disp_total"  /> Display Total</label>
					</div>
					<div class="form-group mt-4">
						<label class="mt-2"><input type="checkbox" name="disp_tag_data" value="1" class="form-group ml-3 disp_tag_data"  /> Display Tag Data</label>
					</div>
				</div>
				<div class="col-md-1 mt-2">
					<button class="btn default applydatefilter mt-4">Apply</button>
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
	$("#shift").select2({
		placeholder:"Select Shift"
	});
	$("#resource_id").select2({
		placeholder:"Select Resource."
	});
	$("#tag_id").select2();
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>
<script type="text/javascript">
	//== Class definition

	var BootstrapDatepicker = function () {
	    
	    //== Private functions
	    var demos = function () {
	        // input group layout 
	        $('#datefilter').datepicker({
	        	format: 'dd-mm-yyyy',
			    changeMonth: true,
				changeYear: true,
	        	todayBtn: "linked",
	        	clearBtn: true,
	            todayHighlight: true,
	            orientation: "bottom left",
	            templates: {
	                leftArrow: '<i class="la la-angle-left"></i>',
	                rightArrow: '<i class="la la-angle-right"></i>'
	            }
	        });
	    }

	    return {
	        // public functions
	        init: function() {
	            demos(); 
	        }
	    };
	}();

	jQuery(document).ready(function() {    
	    BootstrapDatepicker.init();
	});

	$('document').ready(function(){
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	$(document).on('change', '#resource_id', function() {
		var resource_id = $(this).val();
		if(resource_id) {
			$.ajax({
				type: 'GET',
				url: site_url+"admin/computervision/ComputerVisionController/getResourceTagList",
				data : {resource_id:resource_id, report_type:'boolean'},
				success: function (data){
					$('#tag_id').empty();
					$.each(JSON.parse(data), function(key, value) {
						$('#tag_id').append("<option value=\"tag"+ value.tag_id + "\" >" + value.tag_type+ "</option>");
					});
				}
			});
		}
	});
	function filterReport(){
		var resource_id = $("#resource_id").find("option:selected").val();
		var tag_id = $("#tag_id").find("option:selected").val();
		var fromdate = $('input[name=formdate').val();
		var todate = $('input[name=formdate]').val();
		var shift = $("#shift").val();
		if($('input[name=disp_total]').is(":checked")){
			var disp_total = 1;
		}else{
			var disp_total = 0;
		}
		if($('input[name=disp_tag_data]').is(":checked")){
			var disp_tag_data = 1;
		}else{
			var disp_tag_data = 0;
		}
		if(resource_id && tag_id) {
			$.ajax({
				type: 'get',
				url: site_url+"admin/computervision/ComputerVisionController/BooleanTagDataReportFilter",
				data : {resource_id:resource_id, tag_id:tag_id,fromdate:fromdate,todate:todate,shift:shift,disp_total:disp_total,disp_tag_data:disp_tag_data},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
		
	}
</script>