<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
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
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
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
					<label>Form Type</label>
					<select class="form-control form-control-inline" id="checksheet_type" name="checksheet_type">
						<option value="main_form">Main Form</option>
						<option value="secondary_form">Secondary Form</option>
						<option value="sub_form">Sub Form</option>
					</select>
					<!-- <input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate;?>" placeholder="To Date" /> -->
				</div>
				<div class="col-md-2">
					<button class="btn default applydatefilter mt-4">Apply</button>
				</div>
				<?php if(in_array($user_role, array(5)) || in_array($user_role, array(2))):?>
				<div class="col-md-4">
					<label>Users</label>
					<select class="form-control m-input m-select2 DynamicSelect" id="user_ids" multiple="">
						<?php if(!empty($users)) : ?>
							<?php foreach ($users as $uk => $uv) : ?>
								<option value="<?=$uv->user_id;?>"><?=$uv->name;?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>
				<div class="col-md-2">
					<br>
					<button class="btn btn-blueButton sendMailReport" style="margin-top:8px;" >Send Mail Report</button>
				</div>
				<?php endif;?>
			</div>
			<div id="filter_div">
				<?php
					$data_arg = array("audit_list"=>$audit_list);
					$this->load->view('form_via_form/report/ncreport/ncreport_list_filter',$data_arg);
				?>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    var table = $('#sample_1').DataTable( {
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    } );
    $('.check_columns').click(function() {
	    var column = table.column( $(this).attr('data-column') );
        column.visible( ! column.visible() );
	});
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
    $('.DynamicSelect').select2();
</script>
<script type="text/javascript">
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var checksheet_type = $('#checksheet_type').val();
		var form_type = "<?=(isset($form_type) ? $form_type : '');?>";
		if(!fromdate || !todate){
			alert("Please Select Date");
		}
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/ncreport/filter",
			data : {fromdate:fromdate,todate:todate,type:form_type,checksheet_type:checksheet_type},  
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
	$(".sendMailReport").on("click", function(e){
		e.preventDefault();
		var userids = $("#user_ids").val();
		// alert(userids);

		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var form_type = "<?=(isset($form_type) ? $form_type : '');?>";
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/FormViaFormReportController/sendMainReport",
			data : {fromdate:fromdate,todate:todate,type:form_type,userids:userids},
			success: function (data){
				var jsonrespons = JSON.parse(data);
				alert(jsonrespons);
				console.log(jsonrespons);
				// location.reload();
				// $("#filter_div").html(data);
			}
		});
	});
</script>