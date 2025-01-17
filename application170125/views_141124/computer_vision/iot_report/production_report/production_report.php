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
								<input class="form-control form-control-inline mt-4" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="MM/DD/YYYY" placeholder="Date" />
							</div>
							<div class="col-md-1">
								<button class="btn default applydatefilter mt-4">Apply</button>
							</div>
						</div>
						<div id="filter_div" class="table-responsive">
							<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
								<thead>
									
								</thead>
							</table>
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
	
	$(document).ready(function(){
		update_header('default');
	});
	function newexportaction(e, dt, button, config) {
        var self = this;
        var oldStart = dt.settings()[0]._iDisplayStart;
        dt.one('preXhr', function (e, s, data) {
            // Just this once, load all data from the server...
            data.start = 0;
            data.length = 2147483647;
            dt.one('preDraw', function (e, settings) {
                // Call the original action function
                if (button[0].className.indexOf('buttons-copy') >= 0) {
                    $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
                } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                    $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                         $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                         $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
                 } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                     $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                         $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                         $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
                 } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                     $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                         $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                         $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
                 } else if (button[0].className.indexOf('buttons-print') >= 0) {
                     $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
                 }
                 dt.one('preXhr', function (e, s, data) {
                     // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                     // Set the property to what it was before exporting.
                     settings._iDisplayStart = oldStart;
                     data.start = oldStart;
                 });
                 // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                 setTimeout(dt.ajax.reload, 0);
                 // Prevent rendering of the full data to the DOM
                 return false;
             });
         });
         // Requery the server with the new one-time export settings
         dt.ajax.reload();
    }
    function update_header(action_type = ''){
    	if(typeof table != 'undefined'){
    		table.destroy(true);
    		$('#sample_1').DataTable().clear().destroy();
    		var html_table = '<table id="sample_1" class="table-bordered display nowrap" style="width:100%"><thead></thead></table>';
    		$("#filter_div").html(html_table);
    	}
    	if(action_type == 'product'){
    		$("#location_id").val('').change();
    	}
    	if(action_type == 'location'){
    		$("#product_type").val('').change();
    	}
    	var fromdate = $('input[name=fromdate').val();
		var location_id = $("#location_id").val();
		var product_type = $("#product_type").val();
		var shift_id = <?=$shift_id;?>;
		var columns = [];
    	$.ajax({
			type: 'get',
			url: site_url+"admin/computervision/IOTReportControllerNew/get_pheader",
			data : {fromdate:fromdate,location_id:location_id,product_type:product_type},
			success: function (rep){
				var header_html = JSON.parse(rep);
				columns.push({data: "srno",title: "Sr.No"});
				for (var i in header_html) {
					columns.push({data: header_html[i].fvf_main_field_id, 
	                title: header_html[i].fvf_main_field_name});
				}
				columns.push({data: "product_output",title: "Product Wise Output"});
				columns.push({data: "actual_production",title: "Actual Production"});
				columns.push({data: "actual_runtime",title: "Actual Runtime"});
				columns.push({data: "target_runtime",title: "Target Run Time"});
				table = $('#sample_1').DataTable({ 
					"searching": false,
					"ordering": false,
			        "processing": true,
			        "serverSide": true, 
			        // "order": [],
			        "dom": 'Blfrtip',
                    "buttons": [
                        {
                            "extend": 'excel',
                            "text": 'Export to Excel',
                            "titleAttr": 'Excel',
                            "action": newexportaction
                        },
                    ],
			        "ajax": {
			            "url": site_url+"admin/computervision/IOTReportControllerNew/get_production_data",
			            "type": "GET",
			            "data": function ( data ) {
			                data.resource_id = $("#location_id").val();
			                data.product_type = $("#product_type").val();
			                data.fromdate = $('input[name=fromdate').val();
			                data.quarter_table = $("#quarter_table").val();
			                data.shift_id = shift_id;
			            }
			        },
			        columns: columns,
			        "columnDefs": [{ 
			            "targets": [ 0 ], 
			            "orderable": false, 
			        },],
			    });
			}
		});
	}
	$("#product_type").on("change",function(){
		// update_header('product');
	});
	$("#location_id").on("change",function (){
    	// update_header('location');
    	$("#product_type").val('').change();
    });
    
    $('.applydatefilter').on('click',function(e){
		e.preventDefault();
		update_header('filter');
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
	$('.DynamicSelect').select2({
		placeholder:"Select Resources",
		allowClear: true
    });
    $('.ProductSelect').select2({
		placeholder:"Select Product type",
		allowClear: true
    });
    
</script>