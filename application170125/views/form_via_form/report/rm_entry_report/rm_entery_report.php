<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	th{
		text-align: center;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
	        <div class="m-portlet__head-caption">
	            <div class="m-portlet__head-title">
	                <span class="m-portlet__head-icon m--hide">
	                    <i class="la la-gear"></i>
	                </span>
	                <h3 class="m-portlet__head-text">
	                    RM-Entry Report
	                </h3>
	            </div>
	        </div>
	    </div>
		<div class="m-portlet__body table-responsive">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr> 
						<th colspan="2">Tajmahel</th>
                        <th>Date</th>
						<th colspan="2">Entry Quntity</th>
						<th colspan="2">Stock Quntity</th>
						<th colspan="2">Issued Quntity</th>
						<th colspan="2">Remains Quntity</th>
					</tr>
					<tr>
						<th>Sr No.</th>
						<th>Lot No.</th>
						<th>Mfg Date</th>
						<th>Bags</th>
						<th>Qty in Kg</th>
						<th>Bags</th>
						<th>Qty in Kg</th>
						<th>Issued bag</th>
						<th>Issued qty(Kg)</th>
						<th>Remains bag</th>
						<th>Remains qty(Kg)</th>
					</tr>
				</thead>
				<tbody>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>		
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>