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
	.Approved{
		background: green;
		color: white;
	}
	.Rejected{
		background: red;
		color:white;
	}
	.Pending{
		background: orange;
		color:black;
	}
</style>

<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        My Approvals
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
							Reservation Date
						</th>
						<th>
							Reservation Time
						</th>
						<th>
							Type
						</th>
						<th>
							Facility Name
						</th>
						<th>
							Reservation By
						</th>
						<th>
							Approved By 
						</th>
						<th>
							Approve Status
						</th>
					</tr>
				</thead>
				<tbody>
				<?php
					foreach ($reservations as $key => $value):
				?>
					<tr>
						<td><?=$value->id;?></td>
						<td><?=$value->reservation_date;?></td>
						<td><?=$value->reservation_time;?></td>
						<td><?=$value->facility_type_name;?></td>
						<td><?=$value->facility_name;?></td>
						<td><?=$value->reservation_by;?></td>
						<td><?=$value->approved_by_name;?></td>
						<td>
							<a href="<?=site_url();?>admin/facilities/web/reservations/approvals/detail/<?=$value->id;?>">
								<?=$value->approve_status == 0 ? 'Approve / Reject' : ($value->approve_status == 1 ? 'Approved' : 'Rejected');?>
							</a>
						</td>
					</tr>
				<?php
					endforeach;
				?>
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