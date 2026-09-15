<?php $this->load->view("layout/header");?>
<style>
	.modal-lg {
		max-width: 900px;
	}
	.datepicker{
		z-index:9999 !important;
	}

</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Approve/Reject
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-12">
        	<div class="card-body">
		        <form action="<?=site_url();?>admin/facilities/web/reservations/approval-store" method="Post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<input type="hidden" name="id" value="<?=$reservationdata->id;?>">
					<input type="hidden" name="facility_id" value="<?=$reservationdata->facility_id;?>">
					<div class="row">
		                <div class="col-md-12">
		                	<div class="form-group m-form__group">
		                		<p><strong>Facility Name</strong> : <?=$reservationdata->facility_name;?></p> 
		                		<!-- <p><strong>Type</strong> : <?=$reservationdata->facility_type_name;?></p> -->
		                		<p><strong>Reservation by</strong> : <?=$reservationdata->reservation_by;?></p>
		                		<?php if($reservationdata->resource_name):?>
		                			<p><strong>Resource Name</strong> : <?=$reservationdata->resource_name;?></p>
		                		<?php endif;?>
		                		<p><strong>Reservation Date</strong> : <?=$reservationdata->reservation_date;?></p>
		                		<?php if($reservationdata->reservation_time):?>
		                			<p><strong>Reservation Time</strong><?=$reservationdata->reservation_time;?></p>
		                		<?php endif;?>
		                		<?php 
		                			if($reservationdata->answer_object):
		                				foreach($reservationdata->answer_object as $answerob):
		                		?>
		                			<p><strong><?=$answerob->question_name;?></strong> : <?=$answerob->answer;?></p>
		                		<?php
		                				endforeach;
		                			endif;
		                		?>
		                		<p><strong>Approve Status</strong> : <?=$reservationdata->approve_status_name;?></p>
		                	</div>
		                	<?php if($reservationdata->is_apr_rjc_btn):?>
		                	<div class="form-group m-form__group">
		                		<label>Remark</label>
		                		<textarea name="approver_remark" class="form-control"></textarea>
		                	</div>
		                    <div class="form-group m-form__group">
		                        <button type="submit" value="1" name="approve_status" class="btn btn-success">Approve</button>
		                        <button type="submit" value="2" name="approve_status" class="btn btn-danger">Reject</button>
		                    </div>
		                	<?php endif;?>
		                	<?php if($reservationdata->is_reopen_apr_btn): ?>
		                		<div class="form-group m-form__group">
			                        <button type="submit" value="3" name="approve_status" class="btn btn-danger" onclick="return confirm('Are you sure want to Reopen?')">Reopen Approval</button>
			                    </div>
		                	<?php endif;?>
		                	<!-- if edit button is enable  #vipin@25Apr2023 -->
		                	<?php if($reservationdata->is_edit_btn): ?>
		                		<?php 
		                		$start_date = date('m/d/Y',strtotime($reservationdata->date_start));
		                		$end_date = date('m/d/Y',strtotime($reservationdata->date_end));
		                		?>
			                	<!-- to edit date and time of booking #vipin@20Apr2023 -->
			                	<button type="button" class="btn btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg">Edit Date</button>
			                	<?php $reservationdate  = explode('-', $reservationdata->reservation_date);
								 $reservationtime  = explode('-', $reservationdata->reservation_time);
								 $start_date_arr = explode('/',trim($reservationdate[0]));
								 $end_date_arr = explode('/',trim($reservationdate[1]));
								 // $start_date = $start_date_arr[1].'/'.$start_date_arr[0].'/'.$start_date_arr[2];
								 // $end_date = $end_date_arr[1].'/'.$end_date_arr[0].'/'.$end_date_arr[2];

								  ?>
							<?php endif;?>
		                </div>
		            </div>
		        </form>
		    </div>
        </div>
	</div>
</div>
<!-- modal to edit date and time of booking #vipin@20Apr2023 -->
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<form method="Post" action="<?=site_url();?>admin/facilities/web/reservations/edit-booking-date">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<input type="hidden" name="id" value="<?=$reservationdata->id;?>">
					<input type="hidden" name="facility_id" value="<?=$reservationdata->facility_id;?>">
				<div class="col-md-12 mb-4 mt-3" style="display:flex;">
					<div class="col-md-3">
						<div class="form-group m-form__group row">
							<label>Start-date</label>
							<input type="text" class="form-control" name="date_start" id="datestart" value="<?=$start_date;?>">
						</div>
					</div>
					<div class="col-md-3 enddatediv">
						<div class="form-group m-form__group">
							<label>End-date</label>
							<input type="text" class="form-control" name="date_end" id="dateend" value="<?=$end_date?>">
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group m-form__group">
							<label>Start-time</label>
							<input type="text" class="form-control" name="time_start" id="timestart" placeholder="Time Start" value="<?=$reservationtime[0]?>">
						</div>
					</div>
					<div class="col-md-3 endtimediv">
						<div class="form-group m-form__group row">
							<label>End-time</label>
							<input type="text" class="form-control" name="time_end" id="timeend" placeholder="Time End" value="<?=$reservationtime[1]?>">
						</div>
					</div>
				</div>
				<div class="col-md-12 mb-4 mt-3" style="display:flex;">
					<input type="submit" name="Edit" value="Edit" class="btn btn-primary">
				</div>
			</form>
		</div>
	</div>
</div>
<!-- End modal to edit date and time of booking #vipin@20Apr2023 -->
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
	$("#datestart").datepicker();
    $("#dateend").datepicker();
    $("#timestart").timepicker();
    $("#timeend").timepicker();
</script>