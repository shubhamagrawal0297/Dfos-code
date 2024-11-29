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
                    	Daily Downtime Report 
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
                <div class="col-md-5"></div>
				<div class="col-md-4">
					<div class="form-group">
						<!-- <label>Resource</label> -->
						<select class="form-control m-input" name="resource_id" id="resource_id" > <!--multiple -->
							<?php if(!empty($machine_list)) : ?>
								<?php foreach ($machine_list as $key => $l_row)  : ?>
									<option value="<?=($l_row->location_id);?>" <?=(!empty($resource_id) && $resource_id == $l_row->location_id ? "selected" : '');?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
								<?php endforeach;?>
							<?php endif; ?>
						</select>
						<!-- <label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label> -->
					</div>
				</div>
                <div class="col-md-2">
					<!-- <label>Date</label> -->
					<div class='input-group date' id='datefilter'>
						<input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=(!empty($fromdate) ? date('d-m-Y',strtotime($fromdate)) : date('d-m-Y') );?>" readonly  placeholder="DD-MM-YYYY"/>
						<span class="input-group-addon">
							<i class="la la-calendar"></i>
						</span>
					</div>
				</div>
				<div class="col-md-1">
					<div class="form-group">
						<button class="btn default applydatefilter ml-4">Apply</button>
					</div>
				</div>
			</div>
			<div id="filter_div" class="table-responsive"></div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
	$("#resource_id").select2({placeholder:"Select Resources"});
	// $("#checkAll").click(function(){
	//     if($(this).prop('checked') == true ){
	//         $("#resource_id > option").prop("selected", "selected");
    //         $("#resource_id").trigger("change");
	//     }else{
	//     	$("#resource_id").val('').change();
	//     }
	// });
</script>
<script type="text/javascript">
    $("#datefilter").datepicker({
    	format: 'dd-mm-yyyy',
	    changeMonth: true,
		changeYear: true,
	  	// startDate: new Date(new_startdate),
	  	// endDate: new Date(new_enddate),
	  	keyboardNavigation: false,
	  	forceParse: false,
	  	calendarWeeks: true,
	  	autoclose: true
	});

	$('document').ready(function(){
		filterReport();
	});
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	function filterReport()
    {
		var resource_id = $("#resource_id").val();
		var fromdate = $('input[name=formdate').val();
		if(resource_id) {
			$.ajax({
				type: 'get',
				url: site_url+"admin/computervision/ThingsConnectReportController/dailyDowntimeReportFilter",
				data : {resource_id:resource_id,fromdate:fromdate},
				// tag_id:tag_id
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
    }
</script>