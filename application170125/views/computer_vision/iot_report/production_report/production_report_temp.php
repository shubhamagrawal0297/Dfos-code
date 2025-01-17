<?php $this->load->view("layout/header");?>
<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    /*border-radius: 14px;*/
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
	.lableName{
		font-size: 14px;
    	color: #1589C2;
	}
	thead#tblHead{
        position: sticky;
        top: 0;
    }
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView">
				<div class="AuditData row">
					<div class="col-md-12">
						<style type="text/css">
							.borderremove {
								border-left: 0 !important;
								border-right: 0  !important;
							}
							.questiontd{
								background: green;
								color: white;
							}
						</style>
						<div class="datefilter row mb-3">
							<div class="col-md-12">
								<h3 class="m-portlet__head-text mt-2">Production Report <?=$shift_id == 10 ? 'Shift-A' : ($shift_id == 11 ? 'Shift-B' : ''); ?></h3>
							</div>
						</div>
						<div class="datefilter row mb-3">
							<div class="col-md-2"></div>
							<div class="col-md-2 pt-4">
								<select class="form-control m-select2 m-input ProductSelect" id="product_type" multiple>
									<?php if(!empty($product_list)) : ?>
										<?php foreach ($product_list as $pkey => $pvalue) : ?>
											<option value="<?=$pvalue->product_type;?>"><?=$pvalue->product_type;?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<div class="col-md-3 pt-4">
								<label><strong>OR</strong></label>&nbsp;&nbsp;&nbsp;&nbsp;
								<select class="form-control m-select2 m-input DynamicSelect" id="location_id" style="width:80%;" multiple>
									<?php if(!empty($resource_list)) : ?>
										<?php foreach ($resource_list as $key => $value) : ?>
											<option value="<?=$value->location_id;?>"><?=$value->location_id;?> - <?=$value->location_name;?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<div class="col-md-2 pt-4">
								<!-- <label>Quarter</label> -->
								<select class="form-control m-input" id="quarter_table" style="width:100%;margin-left: 5px;" >
			                        <!-- <option value="">Select Quarter</option> -->
			                        <option value="current_q" selected >Current Quarter</option>
			                        <?php if(!empty($quarter_data)){
			                            foreach ($quarter_data as $qtkey => $qtval) { 
			                                $printQ = "";
			                                if($qtval->qtr_q == 'q1'){
			                                    $printQ = "Q1-January,February,March-".$qtval->qtr_year;
			                                }else if($qtval->qtr_q == 'q2'){
			                                    $printQ = "Q2-April,May,June-".$qtval->qtr_year;
			                                }else if($qtval->qtr_q == 'q3'){
			                                    $printQ = "Q3-July,August,September-".$qtval->qtr_year;
			                                }else{
			                                    $printQ = "Q4-October,November,December-".$qtval->qtr_year;
			                                }
			                             ?>
			                                <option value="<?=$qtval->qua_table;?>" data-id="<?=$qtval->qtr_q;?>" data-id2="<?=$qtval->qtr_year;?>" ><?=$printQ;?></option>
			                            <?php }
			                        } ?>
			                    </select>
							</div>
							<div class="col-md-2">
								<input class="form-control form-control-inline mt-4" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="" placeholder="MM/DD/YYYY" />
							</div>
							<div class="col-md-1">
								<button class="btn default applydatefilter mt-4">Apply</button>
							</div>
						</div>
						<div id="filter_div" class="table-responsive">
						</div>
						<hr><br>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder:"Select Resources",
		allowClear: true
    });
    $('.ProductSelect').select2({
		placeholder:"Select Product type",
		allowClear: true
    });
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Excel'}  //'excel'
        ],
    });
</script>
<script type="text/javascript">
	
	$(document).ready(function(){
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	$("#product_type").on("change",function(){
		// update_header('product');
	});
	$("#location_id").on("change",function (){
    	// update_header('location');
    	$("#product_type").val('').change();
    });
    var today = new Date();
    var quarter = Math.floor((today.getMonth() + 3) / 3);
    if(quarter == 4){
        var start_data = '01.10.'+today.getFullYear();
        var end_data = '31.12.'+today.getFullYear();
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
        
    }else if(quarter == 3){
        var start_data = '01.07.'+today.getFullYear;
        var end_data = '30.09.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
    }else if(quarter == 2){
        var start_data = '01.04.'+today.getFullYear;
        var end_data = '30.06.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");

    }else{
        var start_data = '01.01.'+today.getFullYear;
        var end_data = '31.03.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
    }

    $("#datepicker_fromdate").datepicker({
	  	startDate: new Date(new_startdate),
	  	endDate: new Date(new_enddate),
	  	keyboardNavigation: false,
	  	forceParse: false,
	  	calendarWeeks: true,
	  	autoclose: true
	});
   	$("#quarter_table").on("change", function(){
   		$("#datepicker_fromdate").datepicker('destroy');
		var quarter_hour = $(this).find(":selected").data('id');
        var quarter_year = $(this).find(":selected").data('id2');
        var start_data = moment();   //moment().subtract(29, 'days');    //To pass default one month
        var end_data = moment();
        if(quarter_hour == 'q4'){
            var start_data = '01.10.'+quarter_year;
            var end_data = '31.12.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else if(quarter_hour == 'q3'){
            var start_data = '01.07.'+quarter_year;
            var end_data = '30.09.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else if(quarter_hour == 'q2'){
            var start_data = '01.04.'+quarter_year;
            var end_data = '30.06.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else if(quarter_hour == 'q1'){
            var start_data = '01.01.'+quarter_year;
            var end_data = '31.03.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else{
            var today = new Date();
            var quarter = Math.floor((today.getMonth() + 3) / 3);
            if(quarter == 4){
                var start_data = '01.10.'+today.getFullYear();
                var end_data = '31.12.'+today.getFullYear();
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }else if(quarter == 3){
                var start_data = '01.07.'+today.getFullYear;
                var end_data = '30.09.'+today.getFullYear;
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }else if(quarter == 2){
                var start_data = '01.04.'+today.getFullYear;
                var end_data = '30.06.'+today.getFullYear;
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }else{
                var start_data = '01.01.'+today.getFullYear;
                var end_data = '31.03.'+today.getFullYear;
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }
        }
        $("#datepicker_fromdate").datepicker({
        	setDate: new Date(start_data),
		  	startDate: new Date(new_startdate),
		  	endDate: new Date(new_enddate),
		  	keyboardNavigation: false,
		  	forceParse: false,
		  	calendarWeeks: true,
		  	autoclose: true
		});
	});
</script>
<script type="text/javascript">
    function filterReport(){
		var resource_id = $("#location_id").val();
		var product_type = $("#product_type").val();
		var fromdate = $('input[name=fromdate').val();
		var quarter_table = $("#quarter_table").val();
		var shift_id = shift_id;
		if(resource_id) {
			$.ajax({
				type: 'get',
				url: site_url+"admin/computervision/IOTReportControllerNew/production_report_temp_filter",
				data : {resource_id:resource_id, fromdate:fromdate,quarter_table:quarter_table,shift_id:shift_id,product_type:product_type},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
		
	}
</script>