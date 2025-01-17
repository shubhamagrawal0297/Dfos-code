<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						MTTR Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="row">
				<div class="form-group col-md-4">
					<label>Year</label>
					<select class="form-control" id="FilterYear">
						<option value="">All</option>
						<?php for($i = date("Y")-3; $i <=date("Y"); $i++){
						?>
							<option value="<?=$i;?>" <?=$filterYear == $i ? "selected" : "";?>><?=$i;?></option>
						<?php } ?>
					</select>
				</div>
				<div class="form-group col-md-4">
					<label>Month</label>
					<select class="form-control" id="FilterMonth">
						<option value="">All</option>
						<?php for ($m=1; $m<=12; $m++) {
				     		$month = date('F', mktime(0,0,0,$m, 1, date('Y')));
						?>
							<option value="<?=$m;?>" <?=$filterMonth == $m ? "selected" : "";?>><?=$month;?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			<div class="FilterDiv">
				<?php
					$data_arg = array("machines"=>$machines, "module_id"=>$module_id,"filterMonth"=>$filterMonth,"filterYear"=>$filterYear);
					$this->load->view('form_via_form/report/mttrreport/mttrreport_filter',$data_arg);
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
</script>
<script type="text/javascript">
	$('#FilterMonth').on('change',function(e){
		e.preventDefault();
		filterYearMonth();
	});
	$('#FilterYear').on('change',function(e){
		e.preventDefault();
		filterYearMonth();
	});
	function filterYearMonth(){
		var filterYear = $("#FilterYear option:selected").val();
		var filterMonth = $("#FilterMonth option:selected").val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/mttr/filter",
			data : {filterYear:filterYear,filterMonth:filterMonth},
			success: function (data){
				$(".FilterDiv").html(data);
			}
		});
	}
</script>