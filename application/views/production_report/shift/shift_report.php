<?php 
	$loomtotal = 0;$kgtotal = 0;
	$shifta_total = 0;$shifta_kg = 0;
	$shiftb_total = 0;$shiftb_kg = 0;
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
	thead#tblHead{
        position: sticky;
        top: 0;
    }
    div.datefilter{
    	background-color: #041564;
    	color: #ffffff;
    }
    .AuditView{
		background: white;
	    padding: 16px;
	    margin-bottom: 15px;
	}
	#table_shift > thead{
		background: #041564 !important;
		color: #ffffff;
	}

</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView">
				<div class="AuditData row">
					<div class="col-md-12">
						<div class="datefilter row mb-3" >
							<div class="col-md-4">
								<h5 class="m-portlet__head-text mt-3">Loom Total Production : <span id="loomtotal"></span></h5>
							</div>
							<div class="col-md-5"></div>
							<div class="col-md-2">
								<input class="form-control form-control-inline mt-2 mb-2" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?= !empty($today) ? date('m/d/Y',strtotime($today)) : date('m/d/Y');?>" placeholder="Date" />
							</div>
							<div class="col-md-1">
								<button class="btn default applydatefilter mt-2 mb-2">Apply</button>
							</div>
						</div>
						<div class="datefilter row mb-3" >
							<div class="col-md-3">
								<h5 class="m-portlet__head-text mt-3 mb-3">A-Shift(6:30 AM to 6:30 PM) : <span id="shifta_total"></span></h5>
							</div>
							<div class="col-md-6"></div>
							<div class="col-md-3">
								<h5 class="m-portlet__head-text mt-3 mb-3">B-Shift(6:30 PM to 6:30 AM) : <span id="shiftb_total"></span></h5>
							</div>
						</div>
						<div id="filter_div" style="overflow-x: auto;max-height:550px;">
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
    $('#table_shift').dataTable({
    	"paging":   false,
    	"info":     false,
        order: [],
        // dom: 'Bfrtip',
        // buttons: [
        //     {extend: 'excel', text: 'Export to Excel'}	//'excel'
        // ],
        //"paging": false,
    });
    
    
    

    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
    
    $(document).ready(function(){
    	updateReport();
    });

    $('.applydatefilter').on('click',function(e){
		e.preventDefault();
		updateReport();
		
	});
	function updateReport(){
		var shift_id = <?=$shift_id;?>;
		var fromdate = $('input[name=fromdate').val();
		var fvf_main_form_id = '<?=$fvf_main_form_id?>';
		if(!fromdate){
			alert("Please Select Date");
			return false;
		}
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/FormViaFormReportController/shiftProductionReportFilter",
			data : {fromdate:fromdate,fvf_main_form_id:fvf_main_form_id},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}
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
    $("#product_type").on("change",function (){
    	// $("#location_id").val('').change();
    });
    $("#location_id").on("change",function (){
    	$("#product_type").val('').change();
    });
</script>