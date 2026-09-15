<?php $this->load->view("layout/header");?>

<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
	$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"combine_checksheetaudit_report"));
	$id = array_search('resource', array_column($report_columns, 'report_column_type'));
    $value1 = $report_columns[$id];
	$resource_clm = new stdClass();
    $resource_clm->columnName = $value1->report_column_name;
    $resource_clm->is_display = $value1->is_display;
	$id_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"id");
	$audit_date_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audit_date");
	$report_pdf_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"report_pdf");
	$checksheet_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"checksheet");
	$site_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"site");
	$plant_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"plant");
	$area_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"area");
	$audited_by_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audited_by");
	$auditor_signature_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"auditor_signature");
	$approval_status_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"approval_status");
	$nc_status_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"nc_status");
	$qrcode_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audit_qr_code");
	$form_unique_number_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"form_unique_number");
	$image_zip_download_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"image_zip_download");
?>

<style type="text/css">
	.dataTables_length{
		margin-right: 15px;
	}
</style>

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

	/* Status Color*/
	.Pending{
		background: orange;
	}
	.Approved{
		background:green;
		color: white;
	}
	.Rejected{
		background:red;
	}
	.contain_nc{
		background: red;
	}
	.allok{
		background: green;
		color:white;
	}
	table.dataTable thead th, table.dataTable thead td {
	    padding: 10px 18px;
	    border-bottom: 1px solid #111;
	    background: #1e3e9e;
	    color: #fff;
	}
	/* end*/
</style>
<div class="m-content">
	<a href="<?=site_url();?>admin/formviaform/checksheet-audit/forms?type=checksheetaudit" class="btn btn-secondary mb-2">Back</a>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-2">
					<label>Fromdate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate;?>" placeholder="From Date" />
				</div>
				<div class="col-md-2">
					<label>Todate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate;?>" placeholder="To Date" />
				</div>
				<div class="col-md-2">
					<button class="btn default applydatefilter mt-4">Apply</button>
				</div>
			</div>
			<div id="filter_div">
				<?php $this->load->view('layout/flash_messages.php'); ?>
				<table class="table-bordered display nowrap" id="sample_1" style="width:100%;">
					<thead>
						<tr>
							<th><?=$id_clm->columnName;?></th>
							<th><?=$checksheet_clm->columnName;?></th>
							<th><?=$audit_date_clm->columnName;?></th>
							<th>Resource</th>
							<th><?=$report_pdf_clm->columnName;?></th>
							<th><?=$site_clm->columnName;?></th>
							<th><?=$plant_clm->columnName;?></th>
							<th><?=$area_clm->columnName;?></th>
							<th><?=$audited_by_clm->columnName;?></th>
							<th><?=$auditor_signature_clm->columnName;?></th>
							<th><?=$approval_status_clm->columnName;?></th>
							<th><?=$nc_status_clm->columnName;?></th>
							<th><?=$qrcode_clm->columnName;?></th>
							<th><?=$form_unique_number_clm->columnName;?></th>
							<th><?=$image_zip_download_clm->columnName;?></th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
</script>
<script type="text/javascript">
//var fvf_main_form_id = '<?=$fvf_main_form_id;?>';
$(document).ready(function(){
	ajaxTableLoad();
});
function ajaxTableLoad(is_filter=null){
	$('#sample_1').DataTable().destroy();
	var table = $('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        buttons: [
            'excel'
        ],
        scrollCollapse: true,
    scrollY: '50vh',
    scrollX: '50vh',
        pageLength: 20,
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/form_via_form/FormViaFormReportController/combineChecksheetAuditListFilter',
            'data': function(data){
            	var fromdate = $('input[name=fromdate]').val();
				var todate = $('input[name=todate]').val();
				data.fromdate = fromdate;
	            data.todate = todate;
	            //data.fvf_main_form_id = fvf_main_form_id;
           	}
        },
        'columns': [
            {
                data:"",
                render: function (data, type, full, meta) {
                    return `<a href="${site_url}admin/formviaform/report/checksheetaudit/view//${full.fvf_main_audit_id}">${full.fvf_main_audit_id}</a>`;
                },
            },
            { data: 'fvf_main_form_name' },
            { data: 'audited_date' },
            { data: 'resource_name' },
            {
                data:"",
                render: function (data, type, full, meta) {
                    return `<a href="${site_url}admin/formviaform/report/checksheetaudit/pdfreport/${full.fvf_main_audit_id}" class="btn btn-primary" target="_blank">Export PDF</a>`;
                },
            },
        	{ data: 'site_name'},
        	{ data: 'plant_name'},
        	{ data: 'area_name'},
            { data: 'audited_by' },
            { data: 'auditor_signature_url' },
            { data: 'approve_status_name' },
            { data: 'nc_status_name' },
            { data: 'is_qrcode' },
            { data: 'form_unique_number'},
            {
            	data:"",
                render: function (data, type, full, meta) {
                	//if(full.form_unique_number){
					//@kiran@22072025 - form_unique_number condition removed as it is not mandatory
                	return `<a class="btn btn-primary" href="${site_url}admin/formviaform/report/checksheet-combined/img-zip-download?audit_id=${full.fvf_main_audit_id}">Export-Images</a>`;
                	// }else{
                	// 	return "";
                	// }
                }
            }
        ]
    });

	var id_clm = '<?=$id_clm->is_display;?>';
	var checksheet_clm = '<?=$checksheet_clm->is_display;?>';
	var audit_date_clm = '<?=$audit_date_clm->is_display;?>';
	var resource_clm = '<?=$resource_clm->is_display;?>';
	var report_pdf_clm = '<?=$report_pdf_clm->is_display;?>';
	var site_clm = '<?=$site_clm->is_display;?>';
	var plant_clm = '<?=$plant_clm->is_display;?>';
	var area_clm = '<?=$area_clm->is_display;?>';
	var audited_by_clm = '<?=$audited_by_clm->is_display;?>';
	var auditor_signature_clm = '<?=$auditor_signature_clm->is_display;?>';
	var approval_status_clm = '<?=$approval_status_clm->is_display;?>';
	var nc_status_clm = '<?=$nc_status_clm->is_display;?>';
	var qrcode_clm = '<?=$qrcode_clm->is_display;?>';
	var form_unique_number_clm = '<?=$form_unique_number_clm->is_display;?>';
	var image_zip_download_clm = '<?=$image_zip_download_clm->is_display;?>';
    if(id_clm == 0){
    	table.api().columns( [0] ).visible( false );    
    }
    if(checksheet_clm == 0){
    	table.api().columns( [1] ).visible( false );    
    }
    if(audit_date_clm == 0){
    	table.api().columns( [2] ).visible( false );    
    }
    if(resource_clm == 0){
    	table.api().columns( [3] ).visible( false );    
    }
    if(report_pdf_clm == 0){
    	table.api().columns( [4] ).visible( false );    
    }
    if(site_clm == 0){
    	table.api().columns( [5] ).visible( false );    
    }
    if(plant_clm == 0){
    	table.api().columns( [6] ).visible( false );    
    }
    if(area_clm == 0){
    	table.api().columns( [7] ).visible( false );    
    }
    if(audited_by_clm == 0){
    	table.api().columns( [8] ).visible( false );    
    }
    if(auditor_signature_clm == 0){
    	table.api().columns( [9] ).visible( false );    
    }
    if(approval_status_clm == 0){
    	table.api().columns( [10] ).visible( false );    
    }
    if(nc_status_clm == 0){
    	table.api().columns( [11] ).visible( false );    
    }
    if(qrcode_clm == 0){
    	table.api().columns( [12] ).visible( false );    
    }
    if(form_unique_number_clm == 0){
    	table.api().columns( [13] ).visible( false );    
    }
    if(image_zip_download_clm == 0){
    	table.api().columns( [14] ).visible( false );
    }
}
</script>
<script type="text/javascript">
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		var fromdate = $('input[name=fromdate]').val();
		var todate = $('input[name=todate]').val();
		if(!fromdate || !todate){
			alert("Please Select Date");
		}
		ajaxTableLoad();
	});
</script>