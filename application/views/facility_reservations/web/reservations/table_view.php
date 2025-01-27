<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head row" style="display:flex;" >
            <div class="m-portlet__head-caption col-md-8">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Reservations List
                    </h3>
                </div>
            </div>
            <div class="col-md-4">
            	<div class="datefilter row mb-3">
					<div class="col-md-9">
						<input class="form-control form-control-inline mt-4" value="<?=date('m-Y');?>" type="text" id="datepicker_fromdate" name="fromdate" placeholder="From Date" />
					</div>
					<div class="col-md-3">
						<button class="btn default applydatefilter mt-4">Apply</button>
					</div>
				</div>
            </div>
        </div>
		<div class="m-portlet__body" id="filter_div">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr> 
						<!-- <th>Id</th> -->
                        <th>Date</th>
						<th>Facility Name</th>
						<th>Reservation By</th>
						<th>Approved By</th>
						<th>Coordinator Remark</th>
						<th>Start Time</th>
						<th>End Time</th>
						<th>Question Answer</th>
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($reservations)) : ?>
						<?php foreach ($reservations as $key => $value): ?>
							<?php 
							if($value->approve_status == 0){
								$bcolor = "background: #F7C033 !important;";
							} else if($value->approve_status == 1){
								$bcolor = "background: #59B054 !important;";
							}else{
								$bcolor = "background: #EA4334 !important;";
							}
							?>
							<tr>
								<!-- <td><?=$value->id;?></td> -->
								<td><?=date('d/m/Y',strtotime($value->time_start));?></td>
								<td style="<?=$bcolor;?> color: #FFFFFF;">
									<?php if($value->is_approval == 1){?>
										<a href="<?=site_url('admin/facilities/web/reservations/approvals/detail/')?><?=$value->id;?>">
											<?=$value->facility_name ?? '';?>
										</a>
									<?php } else{ ?>
										<?=$value->facility_name ?? '';?>
									<?php }?>
								</td>
								<td><?=$value->reservation_by ?? '';?></td>
								<td><?=$value->approved_by ?? '';?></td>
								<td><?=$value->coordinator_remark ?? '';?></td>
								<td><?=date('H:i:s',strtotime($value->time_start));?></td>
								<td><?=date('H:i:s',strtotime($value->time_end));?></td>
								<td>
									<?=$value->audit_answers[0]->question_name ?? ''?> - <?=$value->audit_answers[0]->answer ?? ''?>
								</td>
							</tr>
						<?php endforeach ?>
					<?php endif; ?>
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
            'excel','pdf'
        ],
        "drawCallback": function( settings ) {
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });

    var d = new Date();
    $('#datepicker_fromdate').datepicker({
        format: 'mm-yyyy',
        viewMode: "months", 
    	minViewMode: "months",
    	endDate: "0m",
    	defaultDate: new Date(d.getYear(),d.getMonth()),
    });

    $('.applydatefilter').on('click',function(e){
    	$('#sample_1').DataTable().destroy();
		e.preventDefault();
		var fromdate = $('input[name=fromdate').val();
		if(!fromdate){
			alert("Please Select Date");
		}
		$.ajax({
			type: 'get',
			url: site_url+"admin/facility_reservations/web/FacilityWebController/tableViewFilter",
			data : {fromdate:fromdate},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});

</script>
