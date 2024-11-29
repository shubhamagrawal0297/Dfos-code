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
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Form Report - Facilities
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>
							ID
						</th>
						<th>
							Form Name
						</th>
						<!-- @kiran booking report link -->
						<th>
							Booking-Report
						</th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ($forms as $key => $value):?>
				<tr>
					<td><a href="<?=site_url();?>admin/facilities/reports/form-report/form-bookings/<?=$value->id;?>"><?=$value->id;?></a></td>
					<td><?=$value->name;?></td>
					<!-- @kiran open booking report on click here -->
					<td><a href="<?=site_url();?>admin/facilities/reports/booking-reports/form-bookings/<?=$value->id;?>" class="btn btn-secondary">View booking-report</a></td>
				</tr>
				<?php endforeach; ?>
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
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>