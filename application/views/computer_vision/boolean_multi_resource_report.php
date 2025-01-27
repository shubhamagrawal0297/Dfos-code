<?php 
	$this->load->view("layout/header");
	$current_time = date('H:i:s');
?>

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
                        Multi Resources Boolean Report
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body" style="padding-top: 6px;">
			<div class="datefilter row">
				<div class="col-md-2">
					<label>Date</label>
					<div class='input-group date' id='datefilter'>
						<input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=date('m/d/Y');?>" readonly  placeholder="MM/DD/YYYY"/>
						<span class="input-group-addon">
							<i class="la la-calendar"></i>
						</span>
					</div>
				</div>
				<div class="col-md-5">
					<div class="form-group">
						<label>Resource</label>
						<select class="form-control m-input m-select2" name="resource_id" id="resource_id" multiple >
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
						<label><input type="checkbox" id="checkAll" name="checkAll" checked > Select All</label>
					</div>
				</div>
				<div class="col-md-3">
					<label>Shift</label>
					<select class="form-control m-input m-select2" name="shift" id="shift" multiple>
						<option value=""> -- Select Shift -- </option>
						<?php if(!empty($shift_list)) : ?>
							<?php foreach ($shift_list as $skey => $s_row)  : ?>
								<?php 
									$begintime = date("H:i:s",strtotime($s_row->start_time));
                                	$endtime = date("H:i:s",strtotime($s_row->end_time));
								?>
								<option value="<?=($s_row->shift_id);?>" <?=($current_time >= $begintime && $current_time <= $endtime ? "selected" : "" );?> ><?=($s_row->shift_name);?>(<?=(date('h:i a',strtotime($s_row->start_time)));?> - <?=(date('h:i a',strtotime($s_row->end_time)));?>)</option>
							<?php endforeach;?>
						<?php endif; ?>
					</select>
				</div>
				<div class="col-md-2 mt-2">
					<!-- <div class="form-group mt-4">
						<label class=""><input type="checkbox" name="disp_total" value="1" class="form-group ml-3 disp_total"  /> Display Total</label>
					</div> -->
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
		placeholder:"Select Resources"
	});
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });

    //== Class definition
	var BootstrapDatepicker = function () {
	    //== Private functions
	    var demos = function () {
	        // input group layout 
	        $('#datefilter').datepicker({
	        	'dateFormat': 'dd-mm-yy',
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

    $("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#resource_id > option").prop("selected", "selected");
            $("#resource_id").trigger("change");
	    }else{
	    	$("#resource_id").val('').change();
	    }
	});

	$('document').ready(function(){
		$("#resource_id > option").prop("selected", "selected");
        $("#resource_id").trigger("change");
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	function filterReport(){
		// var resource_id = $("#resource_id").find("option:selected").val();
		var resource_id = $("#resource_id").val();
		var fromdate = $('input[name=formdate').val();
		var todate = $('input[name=formdate]').val();
		// if($('input[name=disp_total]').is(":checked")){
		// 	var disp_total = 1;
		// }else{
		// 	var disp_total = 0;
		// }
		var shift = $("#shift").val();
		$.ajax({
			type: 'get',
			url: site_url+"admin/computervision/ComputerVisionController/booleanMultiResourceReportFilter",
			data : {resource_id:resource_id,fromdate:fromdate,todate:todate,shift:shift},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}
</script>