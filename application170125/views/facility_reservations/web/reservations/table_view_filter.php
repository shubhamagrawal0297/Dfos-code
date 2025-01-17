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
</script>