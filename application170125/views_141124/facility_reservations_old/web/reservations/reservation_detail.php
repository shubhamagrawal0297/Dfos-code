<?php $this->load->view("layout/header");?>

<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Reservation Detail
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-12">
        	<div class="card-body">
		        <form action="<?=site_url();?>admin/facilities/web/reservations/cancel-store" method="Post">
					<input type="hidden" name="id" value="<?=$reservationdata->id;?>">
					<input type="hidden" name="facility_id" value="<?=$reservationdata->facility_id;?>">
					<div class="row">
		                <div class="col-md-12">
		                	<div class="form-group m-form__group">
		                		<p><strong>Facility Name</strong> : <?=$reservationdata->facility_name;?></p> 
		                		<p><strong>Type</strong> : <?=$reservationdata->facility_type_name;?></p>
		                		<?php if(!empty($reservationdata->weekdays)){ 
		                			$getWeekDaysName = $this->FacilityModel->getWeekDaysName($reservationdata->weekdays);
		                			?>
		                			<p><strong>WeekDays</strong> : <?=$getWeekDaysName;?></p>
		                		<?php } ?>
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
		                	<?php if($reservationdata->is_cancel_btn): ?>
		                		<div class="form-group m-form__group">
			                        <button type="submit" value="3" name="approve_status" class="btn btn-danger" onclick="return confirm('Are you sure want to Cancel Reservation?')">Cancel Reservation</button>
			                    </div>
		                	<?php endif;?>
		                </div>
		            </div>
		        </form>
		    </div>
        </div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>