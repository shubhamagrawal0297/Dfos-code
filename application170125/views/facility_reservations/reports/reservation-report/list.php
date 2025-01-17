<?php 
	$this->load->view("layout/header");
	$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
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
			<table class="table table-responsive table-bordered display nowrap" id="sample_1">
              	<thead>
                  <tr>
						<th>ID</th>
						<th>Created At</th>
						<th>Reservation Date</th>
						<th>Reservation Time</th>
						<th>Hours Total</th>
						<th>Facility Name</th>
						<th>Answer</th>
						<th>Requested By</th>
						<th>Approved By</th>
						<th>Approve Status</th>
							<th>Action</th>
                  </tr>
              	</thead>
          	</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
var login_user_role = `<?=$user_role;?>`;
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
            { data: 'created_at' },
            { data: 'reservation_date' },
            { data: 'reservation_time' },
            { data: 'hours_total'},
            { data: 'facility_name' },
            { data: 'answer' },
            { data: 'requested_by'},
            { data: 'approved_by'},
            { data: 'approve_status_name'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    if (login_user_role == 2) {
                    	html_action +=  `<i class="fa fa-trash-o deleteIcon control_icons" onclick="deleteReservation(${detail.id})"></i>`;
                    }
                    return html_action;
                },
            },
        ]
    });
	if (login_user_role !=2) {//user-role as company-admin
	    $('#sample_1').dataTable().fnSetColumnVis(10, false);
	}
}
function deleteReservation(id){
    var is_confirm = confirm('Are you sure want to delete?');
    if(!is_confirm){
        return;
    }
    $.ajax({
      type: 'get',
      url: site_url+'admin/facilities/reports/reservation-delete/'+id,
      success:function(data){
        $('#sample_1').DataTable().ajax.reload(null, false);
      }
    });
}
</script>