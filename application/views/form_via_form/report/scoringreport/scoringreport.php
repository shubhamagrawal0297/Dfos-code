<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Scoring Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="row mb-3">
				<div class="col-md-2">
					<label>Fromdate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate ? date("m/d/Y",strtotime($fromdate)) : "";?>" placeholder="From Date" />
				</div>
				<div class="col-md-2">
					<label>Todate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate ? date("m/d/Y",strtotime($todate)) : "";?>" placeholder="To Date" />
				</div>
				<div class="col-md-2">
					<button class="btn btn-primary applydatefilter mt-4">Apply</button>
				</div>
			</div>
			<div id="filter_div">
				<?php
					$array_pass = array("areas"=>$areas,"fromdate"=>$fromdate,"todate"=>$todate);
					$this->load->view('form_via_form/report/scoringreport/scoringreport_filter',$array_pass);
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
        "paging":false,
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
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/scoringreport/filter",
			data : {fromdate:fromdate,todate:todate},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
</script>