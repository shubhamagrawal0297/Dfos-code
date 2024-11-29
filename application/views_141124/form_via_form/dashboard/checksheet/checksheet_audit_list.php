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
		<div class="m-portlet__body">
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
					$data_arg = array("audit_list"=>$audit_list);
					$this->load->view('form_via_form/dashboard/checksheet/checksheet_audit_list_filter',$data_arg);
				?>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
</script>
<script type="text/javascript">
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var audit_user_id = "<?=(isset($audit_user_id) ? $audit_user_id : '')?>";
		var department_id = "<?=(isset($department_id) ? $department_id : '')?>";
		var resource_id = "<?=(isset($resource_id) ? $resource_id : '')?>";
		var fvf_main_form_id = "<?=(isset($fvf_main_form_id) ? $fvf_main_form_id : '')?>";
		var fvf_schedule_id = "<?=(isset($fvf_schedule_id) ? $fvf_schedule_id : '')?>";
		var global_tag_id = "<?=(isset($global_tag_id) ? $global_tag_id : '')?>";
		var answer = "<?=(isset($answer) ? $answer : '')?>";
		if(!fromdate || !todate){
			alert("Please Select Date");
		}
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/DashboardFormViaFormController/dashboardChecksheetAuditFilter",
			data : {fromdate:fromdate,todate:todate,audit_user_id:audit_user_id,department_id:department_id,resource_id:resource_id,fvf_main_form_id:fvf_main_form_id,fvf_schedule_id:fvf_schedule_id,global_tag_id:global_tag_id,answer:answer},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
</script>