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
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($module_label) ? $module_label : '');?> / <?=!empty($resource_data) ? $resource_data->location_name : '' ?>
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-9" style="display:flex;">
					<?php if(!empty($report_list) && !empty($report_list->tag_id)) : ?>
					<label for="tag_val"><strong><?=(!empty($report_list) && $report_list->tag_name != '' ? $report_list->tag_name : '');?></strong></label>&nbsp;&nbsp;&nbsp;&nbsp;
					<select class="form-control m-input" id="tag_val" name="tag_val" style="width: 24%;" >
						<option value="">Select Tag Value</option>
						<?php if(!empty($filter_data) && $filter_data != false) : ?>
							<?php foreach ($filter_data as $f_k => $f_r) : ?>
								<option value="<?=$f_r->filter_val;?>" <?=(!empty($selected_val) && $selected_val == $f_r->filter_val ? 'selected' : '');?> ><?=$f_r->filter_val;?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php endif; ?>
				</div>
				<div class="col-md-3">
					<!-- <label>Date</label> -->
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
				</div>
			</div>
			<div id="filter_div" class="table-responsive">
				<table id="sample_1" class=" table-bordered display nowrap" style="width:100%">
                    <thead>
                        <tr>
                           	<?php if(!empty($headerList)) : ?>
                           		<?php foreach ($headerList as $hkey => $hval) : ?>
                           			<th><?=$hval;?></th>
                           		<?php endforeach; ?>
                           	<?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                    	<?php if(!empty($plc_address)) : ?>
                			<tr>
                			<?php if(!empty($keyArray)) : ?>
                				<?php foreach ($keyArray as $akey => $aval) : ?>
                					<td><?=(isset($plc_address[$aval]) && $plc_address[$aval] != '' ? $plc_address[$aval] : '');?></td>
                				<?php endforeach; ?>
                			<?php endif; ?>
                			</tr>
                    	<?php endif; ?>
                    	<?php if(!empty($dataArray)) : ?>
                    		<?php foreach ($dataArray as $kkey => $krow) : ?>
                    			<tr>
                    			<?php if(!empty($keyArray)) : $ij_count = 0; ?>
                    				<?php foreach ($keyArray as $akey => $aval) : ?>
                    					<?php if($aval == 'created_at') {
			                            $ij_count++;
			                            if($ij_count == 1){ ?>
			                                <td><?=(isset($krow->$aval) && $krow->$aval != '' ? date('Y-m-d',strtotime($krow->$aval)) : '');?></td>
			                            <?php }else{ ?>
			                                <td><?=(isset($krow->$aval) && $krow->$aval != '' ? date('H:i:s',strtotime($krow->$aval)) : '');?></td>
			                            <?php } ?>
			                        <?php }else{ ?>
			                            <td><?=(isset($krow->$aval) && $krow->$aval != '' ? $krow->$aval : '');?></td>
			                        <?php }?>
                    				<?php endforeach; ?>
                    			<?php endif; ?>
                    			</tr>
                    		<?php endforeach; ?>
                    	<?php endif; ?>
                    </tbody>
                </table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
	var l_count = 0;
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
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        console.log('start :'+start.format('MM/DD/YYYY HH'));
        console.log('end :'+end.format('MM/DD/YYYY HH'));

        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
        if(l_count > 0){
        	var tag_val = $('#tag_val').find(":selected").val();
        	filterReport(tag_val);
        }
        l_count++;
    }

    $('#datepicker_todate').daterangepicker({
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

    $("#tag_val").on("change", function(){
    	var tag_val = $(this).val();
    	filterReport(tag_val);
    });

	function filterReport(tag_val = ""){
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var report_id = "<?=$report_id;?>";
		$.ajax({
			type: 'GET',
			url: site_url+"admin/alarms/iot/IOTReportController/filterCustomReport",
			data : {fromdate:fromdate,todate:todate,report_id:report_id,filter_value:tag_val},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}
</script>