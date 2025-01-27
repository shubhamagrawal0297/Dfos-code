<?php 
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<style type="text/css">
	table#sample_1{
		font-size: 12px !important;
		table-layout: fixed;
		white-space: normal;
	}
	#sample_1 tbody td{
        max-width: 750px !important; 
        min-width: 60px !important;
        white-space: normal;
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<?=$company_id == 66 ? 'Fixture Calibration Report' : 'Maintenance Schedule Report';?>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="row">
				<div class="form-group col-md-3">
					<label>Year</label>
					<select class="form-control" id="FilterYear">
						<?php for($i = date("Y")-3; $i <= date("Y")+1; $i++){
						?>
							<option value="<?=$i;?>" <?=$year == $i ? "selected" : "";?>><?=$i;?></option>
						<?php } ?>
					</select>
				</div>
				<div class="form-group col-md-3">
					<label>Month</label>
					<select class="form-control m-input" name="month" id="filterMonth" >
						<option value="">All</option>
					    <?php for ($i = 0; $i < 12; $i++) {
					        $time = strtotime(sprintf('%d months', $i));   
					        $label = date('F', $time);   
					        $value = date('m', $time);
					     ?>
					     	<option value="<?=$value?>" <?=$month = $value ? 'selected' : '';?> ><?=$label;?></option>;
					    <?php } ?>
					</select>
				</div>
				<div class="form-group col-md-3">
					<label>Area</label>
					<select class="form-control" id="FilterArea">
						<option value="">All</option>
						<?php foreach ($area_list as $key => $value) { ?>
							<option value="<?=$value->department_id;?>" ><?=$value->department_name;?></option>
						<?php } ?>
					</select>
				</div>
				<div class="form-group col-md-1" >
					<input type="Submit" class="btn btn-blueButton filterApply mt-4" name="Apply" value="Apply">
				</div>
			</div>
			<div class="FilterDiv">
				<?php
					$data_arg = array("schedulelist"=>$schedulelist,"year"=>$year);
					$this->load->view('form_via_form/report/schedule_maintenance/schedule_maintenance_filter',$data_arg);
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
        "ordering": false,
        "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>
<script type="text/javascript">
	$(".filterApply").on("click",function(e){
		filterYearMonth();
	});
	$('#FilterYear').on('change',function(e){
		e.preventDefault();
		// filterYearMonth();
	});
	function filterYearMonth(){
		var filterYear = $("#FilterYear option:selected").val();
		var filterMonth = $("#filterMonth option:selected").val();
		var area_id = $("#FilterArea option:selected").val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/schedulemaitenance/filter",
			data : {filterYear:filterYear,filterMonth:filterMonth,area_id:area_id},
			success: function (data){
				$(".FilterDiv").html(data);
			}
		});
	}
</script>