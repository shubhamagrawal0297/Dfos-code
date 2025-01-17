<table class="table table-responsive table-bordered display nowrap" id="sample_1">
	<thead>
		<tr>
			<th><?=$room_question_data->name;?></th>
			<?php foreach($dates as $date):?>
				<th><?=$date;?></th>
			<?php endforeach;?>
		</tr>
	</thead>
	<tbody>
		<?php foreach($rooms as $room):?>
			<tr>
				<td><?=$room->name;?></td>
				<?php
					foreach($dates as $date):
						$arg = (object)array("date"=>$date,"room_question_id"=>$room->question_id,"facility_id"=>$facility_id);
						$booking_data = $this->FacilityModel->getBookingReportDateBooking($arg);
				?>
					<td><?=$booking_data ? $booking_data->time_booking : '';?></td>
				<?php endforeach;?>
			</tr>
		<?php endforeach;?>
	</tbody>
</table>