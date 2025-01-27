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
	.editableCol { display: none; float: left; margin-right: 10px; }
	span.editableCol input { width: 80%; }
	.colEdit,.colSave { margin-top: 5px; float: right; cursor: pointer; }
	span.actualVal {
	    margin-right: 10px;
	    width: 60px;
	    display: block;
	    float: left;
	}
	/* end*/
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-4">
					<h5>Multi Resource Performance Report</h5>
				</div>
			</div>
			<div class="datefilter row mb-3">
				<div class="col-md-4">
					<label>Date</label>
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="<?=(!empty($search_data) && $search_data->formdate != '' ? date('d-m-Y',strtotime($search_data->formdate)) : '');?>" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="<?=(!empty($search_data) && $search_data->todate != '' ? date('d-m-Y',strtotime($search_data->todate)) : '');?>"  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<label>Resource</label>
						<select class="form-control m-input m-select2" name="resource_id" id="resource_id" multiple >
							<?php if(!empty($location_list)) : ?>
								<?php 
								if(!empty($search_data) && $search_data->resources_ids != ''){
									$searchids = explode(",", $search_data->resources_ids);
								}else{
									$searchids = array();
								}
								?>
								<?php foreach ($location_list as $key => $l_row)  : ?>
									<!--  <?=(!empty($location_list) && $location_list[0]->location_id == $l_row->location_id ? 'selected' : '');?>  -->
									<option value="<?=($l_row->location_id);?>" <?=(!empty($searchids) && in_array($l_row->location_id,$searchids) ? 'selected' : !empty($location_list) && $location_list[0]->location_id == $l_row->location_id ? 'selected' : '');?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label>Tag</label>
						<select class="form-control m-input m-select2" name="tag_id[]" id="tag_id" multiple>
							<?php if(!empty($dataTagList) && $dataTagList != false){
								if(!empty($search_data) && $search_data->tag_ids != ''){
									$tagids = explode(",", $search_data->tag_ids);
								}else{
									$tagids = array();
								}
								foreach ($dataTagList as $tkey => $trow) { ?>
									<option value="tag<?=$trow->tag_id;?>" <?=((!empty($tagids) && in_array('tag'.$trow->tag_id,$tagids)) ? 'selected' : (!empty($dataTagList) && $dataTagList[0]->tag_id == $trow->tag_id ? 'selected' : '' ));?> ><?=$trow->tag_type;?></option>
								<?php }
							} ?>
						</select>
						<label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group mt-4">
						<div class="form-check form-check-inline mt-2">
						  	<input class="form-check-input" type="radio" name="filter_report_type" id="inlineRadio1" value="hourly" checked /><label class="form-check-label pl-0" for="inlineRadio1">Hourly</label>
						</div>
						<div class="form-check form-check-inline mt-2 ml-4">
						  	<input class="form-check-input" type="radio" name="filter_report_type" id="inlineRadio2" value="date" /><label class="form-check-label pl-0" for="inlineRadio2">Date</label>
						</div>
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
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": "No Analogue Tags Found!"
	    }
    });

    $('#tag_id').select2({
		placeholder:"Select Tags"
    });
    $('#resource_id').select2({
		placeholder:"Select Tags"
    });
    $("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#tag_id > option").prop("selected", "selected");
            $("#tag_id").trigger("change");
	    }else{
	    	$("#tag_id").val('').change();
	    }
	});

    //$('#datepicker_fromdate').datepicker();
    //$('#datepicker_todate').datepicker();

    var start = moment().set('hour', 0).set('minute',0);	//moment().subtract(29, 'days');	//To pass default one month
    var end = moment().set('hour', 23);

    var date_count = 0;
    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
        // console.log('start :'+start.format('MM/DD/YYYY HH'));
        // console.log('end :'+end.format('MM/DD/YYYY HH'));
        if(date_count == 0){
        	<?php if(!empty($search_data) && $search_data->formdate != '' && $search_data->todate != '') { ?>
	        	$('#fromdate').attr('value', "<?=date('m/d/Y H',strtotime($search_data->formdate));?>");
	        	$('#todate').attr('value', "<?=date('m/d/Y H',strtotime($search_data->todate));?>");
	        <?php unset($search_data); 
	    	}else{ ?>
	        	$('#fromdate').attr('value', start.format('MM/DD/YYYY HH'));
	        	$('#todate').attr('value', end.format('MM/DD/YYYY HH'));
	        <?php } ?>
	        date_count++;
        }else{
        	$('#fromdate').attr('value', start.format('MM/DD/YYYY HH'));
        	$('#todate').attr('value', end.format('MM/DD/YYYY HH'));
        }

        // $('#fromdate').attr('value', start.format('MM/DD/YYYY HH'));
        // $('#todate').attr('value', end.format('MM/DD/YYYY HH'));
    }

    $('#datepicker_todate').daterangepicker({
    	format: 'dd-mm-yyyy',
	    changeMonth: true,
		changeYear: true,
    	timePicker: true,
    	timePicker24Hour: true,
    	timePickerSeconds: false,
    	timePickerIncrement:30,
    	alwaysShowCalendars: true,
        startDate: start,
        endDate: end,
        autoUpdateInput: false,
        locale: {
		  	cancelLabel: 'Clear'
		},
        ranges: {
           'Today': [moment().set('hour', 0), moment().set('hour', 23)],
           'Yesterday': [moment().subtract(1, 'days').set('hour',0), moment().subtract(1, 'days').set('hour',23)],
           'Last 7 Days': [moment().subtract(6, 'days').set('hour', 0), moment().set('hour', 23)],
           'Last 30 Days': [moment().subtract(29, 'days').set('hour', 0), moment().set('hour', 23)],
           'This Month': [moment().startOf('month').set('hour', 0), moment().endOf('month').set('hour', 23)],
           'Last Month': [moment().subtract(1, 'month').startOf('month').set('hour', 0), moment().subtract(1, 'month').endOf('month').set('hour', 23)]
        }
    }, cb);

    cb(start, end);
</script>
<script type="text/javascript">
	$('document').ready(function(){
		// alert("htest-----");
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});

	function filterReport(){
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var report_type = "analog";
		var resource_id = $("#resource_id").val();
		var tag_id = $("#tag_id").val();
		var filter_type = $('input[name="filter_report_type"]:checked').val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/alarms/iot/IOTReportController/IOTPerformanceMultipleReportFilter",
			data : {fromdate:fromdate,todate:todate,resource_id:resource_id,report_type:report_type,tag_id:tag_id,filter_type:filter_type},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}

	$(document).on('change', '#resource_id', function() {
		var resource_id = $(this).val();
		// console.log(resource_id);
		var report_type = "counter";
		$('#tag_id').empty();
		if(resource_id && resource_id.length  != 0) {
			$.ajax({
				type: 'GET',
				url: site_url+"admin/alarms/iot/IOTReportController/getTagListResourceWiseMultiple",
				data : {resource_id:resource_id,report_type:report_type},
				success: function (data){
					
					$.each(JSON.parse(data), function(key, value) {
						$('#tag_id').append("<option value=\"tag"+ value.tag_id + "\" >" + value.tag_type+ "</option>");
					});
				}
			});
		}
	});
</script>