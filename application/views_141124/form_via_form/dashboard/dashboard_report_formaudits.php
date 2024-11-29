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
				<strong style="text-align: center;font-size: 15px;">Breakdown Report View / <?=(isset($form_type) && $form_type == 'close_nc' ? 'Task Closed Report' : 'Task Open Report');?></strong>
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
								<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate;?>" placeholder="From Date" />
							</div>
							<div class="col-md-2">
								<label>Todate</label>
								<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate;?>" placeholder="To Date" />
							</div>
							<div class="col-md-2">
								<button class="btn default applydatefilter mt-4">Apply</button>
							</div>
						</div>
						<div id="filter_div">
							<?php
								$data_arg = array("formaudits"=>$formaudits, "formquestions"=>$formquestions, "subformquestions"=>$subformquestions, "machinedata"=>$machinedata,"form_type"=>$form_type);
								
								$this->load->view('form_via_form/dashboard/dashboard_report_formaudits_filter',$data_arg);
							?>
						</div>
						
						<hr><br>

						<a href="<?=site_url();?>admin/formviaform/report/detailed/mtbfreport/<?=$form_id;?>" class="btn btn-primary mt-4">MTBF Report</a>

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
		var fvf_sub_form_id = '<?=(isset($fvf_sub_form_id) ? $fvf_sub_form_id : '');?>';
		var audit_user_id = '<?=(isset($audit_user_id) ? $audit_user_id : '');?>';
		var form_type = "<?=(isset($form_type) && $form_type != '' ? $form_type : '');?>";
		var department_id = "<?=(isset($department_id) && $department_id != '' ? $department_id : '');?>";
		var task_responsibility_id = "<?=(isset($task_responsibility_id) && $task_responsibility_id != '' ? $task_responsibility_id : '');?>";
		var fvf_schedule_id = "<?=(isset($fvf_schedule_id) && $fvf_schedule_id != '' ? $fvf_schedule_id : '');?>";
		var resource_id = "<?=(isset($resource_id) && $resource_id != '' ? $resource_id : '');?>";
		var global_tag_id = "<?=(isset($global_tag_id) && $global_tag_id != '' ? $global_tag_id : '');?>";
		var answer = "<?=(isset($answer) && $answer != '' ? $answer : '');?>";
		if(!fromdate || !todate){
			alert("Please Select Date");
		}
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/DashboardFormViaFormController/dashboardReportformauditsFilter",
			data : {fromdate:fromdate,todate:todate,fvf_main_form_id:fvf_main_form_id,fvf_sub_form_id:fvf_sub_form_id,form_type:form_type,audit_user_id:audit_user_id,department_id:department_id,task_responsibility_id:task_responsibility_id,resource_id:resource_id,fvf_schedule_id:fvf_schedule_id,global_tag_id:global_tag_id,answer:answer},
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