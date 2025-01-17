<?php $this->load->view("layout/header");?>
<style type="text/css">
	.dataTables_length{
		margin-right: 15px;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Booking Report : <?=$facility_data->name;?>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="row">
				<div class="form-group col-md-4">
					<label>Year</label>
					<select class="form-control" id="FilterYear">
						<?php for($i = date("Y"); $i <=date("Y"); $i++){
						?>
							<option value="<?=$i;?>" <?=$filterYear == $i ? "selected" : "";?>><?=$i;?></option>
						<?php } ?>
					</select>
				</div>
				<div class="form-group col-md-4">
					<label>Month</label>
					<select class="form-control" id="FilterMonth">
						<?php for ($m=1; $m<=12; $m++) {
				     		$month = date('F', mktime(0,0,0,$m, 1, date('Y')));
						?>
							<option value="<?=$m;?>" <?=$filterMonth == $m ? "selected" : "";?>><?=$month;?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			<div id="filter_div">
          		<?php $this->load->view("facility_reservations/reports/booking-report/list-filter");?>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
$('#sample_1').dataTable({
    order: [],
    dom: 'lBfrtip',
    buttons: [
        'excel'
    ],
    pageLength: 20,
    "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
    "bSort":false,
});
$('#FilterMonth').on('change',function(e){
	e.preventDefault();
	filterYearMonth();
});
$('#FilterYear').on('change',function(e){
	e.preventDefault();
	filterYearMonth();
});
function filterYearMonth(){
	let filterYear = $("#FilterYear option:selected").val();
	let filterMonth = $("#FilterMonth option:selected").val();
	$.ajax({
		type: 'post',
		url: site_url+"admin/facilities/reports/booking-reports/filter",
		data : {filterMonth:filterMonth,filterYear:filterYear,facility_id:'<?=$facility_id;?>',room_question_id:'<?=$room_question_data->id;?>'},
		success: function (data){
			$("#filter_div").html(data);
			$('#sample_1').dataTable({
			    order: [],
			    dom: 'lBfrtip',
			    buttons: [
			        'excel'
			    ],
			});
		}
	});
}
</script>