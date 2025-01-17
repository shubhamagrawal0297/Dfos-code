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
	table#sample_1 thead th#locationName{
		min-width: 200px !important;
	}
	table#sample_1 tbody td#locationName{
		min-width: 200px !important;
	}
	/* end*/
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-3">
					<h5>Daily Production Report</h5>
				</div>
			</div>
			<div class="datefilter row mb-3">
				<div class="col-md-9"></div>
				<div class="col-md-2">
					<select class="form-control m-input" id="monthCheck">
						<?php for ($m=1; $m<=12; $m++) {
     						$month = date('F', mktime(0,0,0,$m, 1, date('Y')));
     						$month_value = date('m', mktime(0,0,0,$m, 1, date('Y')));
     						?>
     						<option value="<?=$month_value;?>" <?=($month_value == date('m') ? 'selected' : '');?> ><?=$month;?></option>
     					<?php } ?>
					</select>
				</div>
				<div class="col-md-1">
					<button class="btn default applydatefilter">Apply</button>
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
	// $('#datefilter').datepicker({
 //    	'dateFormat': 'dd-mm-yy',
 //    	todayBtn: "linked",
 //    	clearBtn: true,
 //        todayHighlight: true,
 //        orientation: "bottom left",
 //        templates: {
 //            leftArrow: '<i class="la la-angle-left"></i>',
 //            rightArrow: '<i class="la la-angle-right"></i>'
 //        }
 //    });
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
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
		var fromdate = $('input[name=formdate').val();
		var monthCheck = $("#monthCheck").find("option:selected").val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/FormViaFormReportController/dailyProductionReportFilter",
			data : {monthSelected:monthCheck},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}

	$(document).on('change', '#resource_id', function() {
		var resource_id = $(this).val();
		// console.log(resource_id);
		var report_type = "analog";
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