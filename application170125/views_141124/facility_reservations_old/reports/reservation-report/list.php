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
						Reservation Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<table class="table table-bordered display nowrap" id="sample_1">
              	<thead>
                  <tr>
						<th>ID</th>
						<th>Reservation Date</th>
						<th>Reservation Time</th>
						<th>Hours Total</th>
						<th>Facility Name</th>
						<th>Answer</th>
						<th>Requested By</th>
						<th>Approved By</th>
						<th>Approve Status</th>
                  </tr>
              	</thead>
          	</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
$(document).ready(function(){
	ajaxTableLoad();
});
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
            'url':site_url+'admin/facilities/reports/reservations-filter',
            'data': function(data){
           	}
        },
        'columns': [
            {
                data:"",
                render: function (data, type, full, meta) {
                    return `<a href="${site_url}admin/facilities/reports/detail/${full.id}" target="_blank">${full.id}</a>`;
                },
            },
            { data: 'reservation_date' },
            { data: 'reservation_time' },
            { data: 'hours_total'},
            { data: 'facility_name' },
            { data: 'answer' },
            { data: 'requested_by'},
            { data: 'approved_by'},
            { data: 'approve_status_name'}
        ]
    });
}
</script>