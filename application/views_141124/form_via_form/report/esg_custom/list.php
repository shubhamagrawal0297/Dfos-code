<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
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
	.yellowbg{
		background: #f9a53c;
		color: #000;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
	        <div class="m-portlet__head-caption">
	          <div class="m-portlet__head-title">
	            <h3 class="m-portlet__head-text">
	              ESG Custom Report
	            </h3>
	          </div>
	        </div>
	    </div>
		<div class="m-portlet__body">
			<div class="row mb-3">
				<div class="col-md-4">
					<label>Forms</label>
					<select class="form-control" id="formId" style="width: 100%;">
						<?php foreach ($forms as $key => $value):?>
							<option value="<?=$value->fvf_main_form_id;?>" <?=$value->fvf_main_form_id == $form_id ? "selected" : "";?>><?=$value->fvf_main_form_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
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

			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<?php foreach($rpt_clms as $section):?>
							<th style="border:0;border-left:1px solid white;border-bottom:1px solid white; "><?=$section->section_name;?></th>
							<?php for($i=1;$i<count($section->questions);$i++):?>
								<th style="border:0;border-bottom:1px solid white;"></th>
							<?php endfor;?>
						<?php endforeach;?>
					</tr>
				</thead>
				<tbody>
					<?php $this->load->view("form_via_form/report/esg_custom/list_filter");?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        sort:false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel',header: true,filename: "ESG_monitoring_report.xls"}	//'excel'
        ],
    });
    $("#formId").select2({
    	placeholder:"Select Form",
    });
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
</script>

<script type="text/javascript">
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var form_id = $("#formId option:selected").val();
		var form_name = $("#formId option:selected").text();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/esg-custom-filter",
			data : {fromdate:fromdate,todate:todate,form_id:form_id,form_name:form_name},
			success: function (data){
				$('#sample_1').DataTable().destroy();
                $('#sample_1').find('tbody').empty();
                $('#sample_1').find('tbody').append(data);
                $('#sample_1').DataTable({
                    dom: 'Bfrtip',
			        order: [],
			        sort:false,
			        buttons: [
			            {extend: 'excel', text: 'Export to Excel'}	//'excel'
			        ],
                }).draw();
			}
		});
	});
</script>