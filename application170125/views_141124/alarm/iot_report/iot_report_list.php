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
				<div class="col-md-3">
					<h5><?=(!empty($module_label) ? $module_label : '');?></h5>
				</div>
			</div>
			<div class="datefilter row mb-3">
				<!-- <div class="col-md-2">
					<label>Fromdate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate;?>" placeholder="From Date" />
				</div> -->
				<div class="col-md-4">
					<label>Date</label>
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<label>Resource</label>
						<select class="form-control m-input" name="resource_id" id="resource_id">
							<?php if(!empty($location_list)) : ?>
								<?php foreach ($location_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($location_list) && $location_list[0]->location_id == $l_row->location_id ? 'selected' : '');?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label>Tag</label>
						<select class="form-control m-input m-select2" name="tag_id[]" id="tag_id" multiple>
							<?php if(!empty($tag_list)) : ?>
								<?php foreach ($tag_list as $tkey => $t_row)  : ?>
									<option value="tag<?=($t_row->tag_id);?>" <?=(!empty($tag_list) && $tag_list[0]->tag_id == $t_row->tag_id ? 'selected' : '');?> ><?=($t_row->tag_type);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<?php if($module_label == 'IOT Performance Report'):?>
				<div class="col-md-2 mt-5">
					<div class="form-group">
						<input type="checkbox" name="is_limit_count" value="1" />
						<label>Limit Count</label>
					</div>
				</div>
				<?php endif;?>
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
	$("#resource_id").select2({placeholder:"Select Resource"});
	var message_txt = "";
	<?php if(!empty($report_type) && $report_type == 'analog'){ ?>
		message_txt = "No Analogue Tags Found!";
	<?php } else{ ?>
		message_txt = "No Counter tags Found!";
	<?php } ?>
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": message_txt
	    }
    });

    $('#tag_id').select2({
		placeholder:"Select Tags"
    });

    //$('#datepicker_fromdate').datepicker();
    //$('#datepicker_todate').datepicker();

    var start = moment().set('hour', 0).set('minute',0);	//moment().subtract(29, 'days');	//To pass default one month
    var end = moment().set('hour', 23);

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
        // console.log('start :'+start.format('MM/DD/YYYY HH'));
        // console.log('end :'+end.format('MM/DD/YYYY HH'));

        $('#fromdate').attr('value', start.format('MM/DD/YYYY HH'));
        $('#todate').attr('value', end.format('MM/DD/YYYY HH'));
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
	$(document).on('click', '.colEdit', function(){
    	$('.editableCol').hide();
    	$('.actualVal').show();
    	$('i').removeClass('colSave');
    	$('i').addClass('colEdit');
    	$('i').removeClass('fa-check');
    	$('i').addClass('fa-edit');

    	$(this).parent('td').find('.actualVal').hide();
    	$(this).parent('td').find('.editableCol').show();

    	$(this).parent('td').find('i').removeClass('fa-edit');
    	$(this).parent('td').find('i').addClass('fa-check');

    	$(this).parent('td').find('i').removeClass('colEdit');
    	$(this).parent('td').find('i').addClass('colSave');
    });
    $(document).on('click', '.colSave', function(){
    	var value = $(this).parent('td').find('[name="remark"]').val();
    	var id = $(this).parent('td').find('.editableCol').attr('data-id');
    	if(value) {
    		editManualData(id,value);	
    	}
    });
    function editManualData(id,val) {
    	$('[data-rel="'+id+'"]').find('.actualVal').text(val);
    	$('[data-rel="'+id+'"]').find('i').removeClass('colSave');
    	$('[data-rel="'+id+'"]').find('i').addClass('colEdit');
    	$('[data-rel="'+id+'"]').find('i').removeClass('fa-check');
    	$('[data-rel="'+id+'"]').find('i').addClass('fa-edit');
    	var resource_id = $('[name="resource_id"]').val();
    	$.ajax({
            type: 'get',
            data: {'resource_id':resource_id, 'id':id, 'value':val},
            url: site_url+"admin/alarms/iot/IOTReportController/editRemarkDashboard",
            success: function (data) {
            	console.log(data);
            	$('.editableCol').hide();
            	$('.actualVal').show();
            }
        });
    }

	function filterReport(){
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var report_type = "<?=(!empty($report_type) ? $report_type : 'counter');?>";
		var resource_id = $("#resource_id").find("option:selected").val();
		var tag_id = $("#tag_id").val();

		var is_limit_count = 0;
		<?php if($module_label == 'IOT Performance Report'):?>
		if($('[name="is_limit_count"]').prop('checked')) {
			is_limit_count = 1;
		}
		<?php endif;?>
		$.ajax({
			type: 'GET',
			url: site_url+"admin/alarms/iot/IOTReportController/IOTReportFilter",
			data : {fromdate:fromdate,todate:todate,resource_id:resource_id,report_type:report_type,tag_id:tag_id,is_limit:is_limit_count},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}

	$(document).on('change', '#resource_id', function() {
		var resource_id = $(this).val();
		var report_type = "<?=(!empty($report_type) ? $report_type : 'counter');?>";
		if(resource_id) {
			$.ajax({
				type: 'GET',
				url: site_url+"admin/computervision/ComputerVisionController/getResourceTagList",
				data : {resource_id:resource_id,report_type:report_type},
				success: function (data){
					$('#tag_id').empty();
					$.each(JSON.parse(data), function(key, value) {
						// var selected = "";
						// if(key == 0){
						// 	var selected = "selected";
						// }
						//$('#tag_id').append("<option value=\"tag"+ value.tag_id + "\" "+selected+">" + value.tag_type+ "</option>");
						$('#tag_id').append("<option value=\"tag"+ value.tag_id + "\" >" + value.tag_type+ "</option>");
					});
				}
			});
		}
	});
</script>