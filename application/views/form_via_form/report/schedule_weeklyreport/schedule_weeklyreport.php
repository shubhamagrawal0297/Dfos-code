<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Cleaning & Disinfection Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="row">
				<div class="form-group col-md-4">
					<label>Week</label>
					<select class="form-control" id="FilterWeek">
						<?php for($i = 1; $i <= $current_week; $i++){
						?>
							<option value="<?=$i;?>" <?=$i == $current_week ? "selected" : "";?>><?=$i;?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			<div class="FilterDiv">
				<?php
					$data_arg = array("schedulelist"=>$schedulelist,"current_week"=>$current_week);
					$this->load->view('form_via_form/report/schedule_weeklyreport/schedule_weeklyreport_filter',$data_arg);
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
	$('#FilterWeek').on('change',function(e){
		e.preventDefault();
		filterWeekly();
	});
	function filterWeekly(){
		var filterWeek = $("#FilterWeek option:selected").val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/scheduleweekly/filter",
			data : {filterWeek:filterWeek},
			success: function (data){
				$(".FilterDiv").html(data);
			}
		});
	}
</script>