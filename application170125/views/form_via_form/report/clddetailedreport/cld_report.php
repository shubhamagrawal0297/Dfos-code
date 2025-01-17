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
	.lableName{
		font-size: 14px;
    	color: #1589C2;
	}
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">CLS Report</strong>
			</div>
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
							<div class="col-md-2">
								<label>Fromdate</label>
								<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate ? $fromdate : "";?>" placeholder="From Date" />
							</div>
							<div class="col-md-2">
								<label>Todate</label>
								<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate ? $todate : "";?>" placeholder="To Date" />
							</div>
							<div class="col-md-2">
								<button class="btn default applydatefilter mt-4">Apply</button>
							</div>
						</div>
						<div id="filter_div">
							<?php
								$data_arg = array("formaudits"=>$formaudits, "formquestions"=>$formquestions, "subformquestions"=>$subformquestions, "machinedata"=>$machinedata);
								$this->load->view('form_via_form/report/clddetailedreport/cld_report_filter',$data_arg);
							?>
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
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        //"paging": false,
    });
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
    

    $('.applydatefilter').on('click',function(e){
		e.preventDefault();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var fvf_main_form_id = '<?=$fvf_main_form_id?>';
		if(!fromdate || !todate){
			alert("Please Select Date");
		}
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/FormViaFormReportController/cldDetailedReportFilter",
			data : {fromdate:fromdate,todate:todate,fvf_main_form_id:fvf_main_form_id},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
</script>

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder:"--- Select Value ---"
    });
</script>

<script type="text/javascript">
	$(document).on('click', '.editAnswer', function(e){
		e.preventDefault();
		var ans_data = $(this).attr("rel");
		var data = JSON.parse(ans_data);
		if(data){
			$.ajax({
	            url : site_url+"admin/form_via_form/FormViaFormReportController/formReportAuditEditView",
	            type : 'get',
	            data : {answer_data:data},
	            success : function(data) {  
	            	$(".auditEditData").html(data);
					$("#auditEdit").modal('toggle');
	            }
	        });
		}
	});
</script>