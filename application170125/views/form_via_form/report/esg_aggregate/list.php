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
	.sectionbg{
		background: lightgrey;
		color: #000;
	}
	.blackbg{
		background: #111C31;
		color: #fff;
	}
	.activetype{
		border: 2px solid black;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
	        <div class="m-portlet__head-caption">
	          <div class="m-portlet__head-title">
	            <h3 class="m-portlet__head-text">
	              ESG Aggregate Report
	            </h3>
	          </div>
	        </div>
	    </div>
		<div class="m-portlet__body">
			<div id="filter_div">
				<?php $this->load->view("form_via_form/report/esg_aggregate/list_filter");?>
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
        sort:false,
        paginate:false,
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
		var form_id = $("#formId option:selected").val();
		var year = $("#FilterYear option:selected").val();
		var form_name = $("#formId option:selected").text();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/esg-complied-filter",
			data : {year:year,form_id:form_id,form_name:form_name,type:'<?=$type;?>'},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
</script>