<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Section Performance Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			
			<div class="datefilter row mb-3">
				<div class="col-md-4">
					<label>Forms</label>
					<select class="form-control" id="formId">
						<?php foreach ($forms as $key => $value):?>
							<option value="<?=$value->fvf_main_form_id;?>"><?=$value->fvf_main_form_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
				<div class="col-md-2">
					<label>Fromdate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate;?>" placeholder="From Date" />
				</div>
				<div class="col-md-2">
					<label>Todate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate;?>" placeholder="To Date" />
				</div>
				<div class="col-md-2">
					<button class="btn default applyFilter mt-4">Apply Filter</button>
				</div>
			</div>

			<div id="filter_div">
				<?php
					$array_pass = array("audits"=>$audits,"form_sections"=>$form_sections,"form_name"=>$form_name);
					$this->load->view('form_via_form/report/sectionperformance_report/sectionperformance_report_filter',$array_pass);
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
	$('.applyFilter').on('click',function(e){
		
		e.preventDefault();

		var form_id = $("#formId option:selected").val();
		var form_name = $("#formId option:selected").text();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();

		if(!form_id){
			return;
		}

		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/sectionperformance/filter",
			data : {form_id:form_id,form_name:form_name,fromdate:fromdate,todate:todate},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
</script>