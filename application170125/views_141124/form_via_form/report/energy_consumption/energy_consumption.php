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
						Energy Consumption Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="row mb-3">
				<div class="col-md-2">
					<label>Forms</label>
					<select class="form-control" id="formId" style="width: 100%;">
						<option value=""></option>
						<?php foreach ($forms as $key => $value):?>
							<option value="<?=$value->fvf_main_form_id;?>" <?=$value->fvf_main_form_id == $fvf_main_form_id ? "selected" : "";?>><?=$value->fvf_main_form_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
				<div class="col-md-2">
					<label>Todate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=date('m/d/Y');?>" placeholder="To Date" />
				</div>
			</div>
			<table class="table table-bordered display nowrap" id="sample_1">
              	<thead>
                  <tr>
                      <th>HTSC NO</th>
                      <th>Today Reading : <?=date('d-M-Y');?></th>
                      <th>Yesterday Reading : <?=date('d-M-Y',strtotime("-1 days"));?></th>
                      <th>Difference</th>
                      <th>Consumption</th>
                  </tr>
              	</thead>
          	</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
	$("#formId").select2({
		placeholder:"Select Form"
	});
</script>
<script type="text/javascript">
	$('#formId').on('change',function(e){
		e.preventDefault();
		ajaxTableLoad(1);
	});

	$('#datepicker_todate').on('change',function(e){
		e.preventDefault();
		ajaxTableLoad(1);
	});
</script>
<script type="text/javascript">
$(document).ready(function(){
	ajaxTableLoad();
});

$('#datepicker_todate').datepicker();
function ajaxTableLoad(is_filter=null){
	$('#sample_1').DataTable().destroy();
	$('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        buttons: [
            'excel'
        ],
        pageLength: 20,
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/formviaform/report/energy-consumption-report-filter',
            'data': function(data){
            	var form_id = $("#formId option:selected").val();
				data.form_id = form_id;
				date = $("#datepicker_todate").val();;
				data.filter_date = date.replace(/(\d\d)\/(\d\d)\/(\d{4})/, "$3-$1-$2");;
           	}
        },
        "drawCallback": function (settings) { 
        	var response = settings.json;
        	$('#sample_1 thead th:eq(1)').html(response.fromdate)
        	$('#sample_1 thead th:eq(2)').html(response.todate)
    },
        'columns': [
            { data: 'question_name' },
            { data: 'totay_reading' },
            { data: 'yesterday_reading' },
            { data: 'difference' },
            { data: 'consumption' }
        ]
    });
}
</script>