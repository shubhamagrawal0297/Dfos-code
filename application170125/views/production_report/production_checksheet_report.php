<?php $this->load->view("layout/header");?>
<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    /*border-radius: 14px;*/
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
	.lableName{
		font-size: 14px;
    	color: #1589C2;
	}
	thead#tblHead{
        position: sticky;
        top: 0;
    }
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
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
							<div class="col-md-4">
								<h3 class="m-portlet__head-text mt-2">Production Report <?=$shift_id == 10 ? 'Shift-A' : ($shift_id == 11 ? 'Shift-B' : ''); ?></h3>
							</div>
							<div class="col-md-2 pt-4">
								<select class="form-control m-select2 m-input ProductSelect" id="product_type" multiple>
									<?php if(!empty($product_list)) : ?>
										<?php foreach ($product_list as $pkey => $pvalue) : ?>
											<option value="<?=$pvalue->product_type;?>"><?=$pvalue->product_type;?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<div class="col-md-3 pt-4">
								<label><strong>OR</strong></label>&nbsp;&nbsp;&nbsp;&nbsp;
								<select class="form-control m-select2 m-input DynamicSelect" id="location_id" style="width:80%;" multiple>
									<?php if(!empty($resource_list)) : ?>
										<?php foreach ($resource_list as $key => $value) : ?>
											<option value="<?=$value->location_id;?>"><?=$value->location_id;?> - <?=$value->location_name;?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<div class="col-md-2">
								<input class="form-control form-control-inline mt-4" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?= !empty($today) ? date('m/d/Y',strtotime($today)) : date('m/d/Y');?>" placeholder="Date" />
							</div>
							<div class="col-md-1">
								<button class="btn default applydatefilter mt-4">Apply</button>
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
    $('#sample_1').dataTable({
    	"paging":   false,
    	"info":     false,
        order: [],
        dom: 'Bfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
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
		var location_id = $("#location_id").val();
		var product_type = $("#product_type").val();
		// var todate = $('input[name=todate]').val();
		var fvf_main_form_id = '<?=$fvf_main_form_id?>';
		if(location_id.length > 0 && product_type.length > 0){
			alert("Please select a product type or resource at that time!");
			return false;
		}
		if(!fromdate){
			alert("Please Select Date");
			return false;
		}
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/FormViaFormReportController/productionReportfilterNew",
			data : {fromdate:fromdate,fvf_main_form_id:fvf_main_form_id,shift_id:shift_id,location_id:location_id,product_type:product_type},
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