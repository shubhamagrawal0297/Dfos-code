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
				<div class="row">
	                <div class="col-md-12">
	                	<div class="form-group m-form__group">
	                		<p><strong>Facility Name</strong> : <?=$reservationdata->facility_name;?></p> 
	                		<p><strong>Type</strong> : <?=$reservationdata->facility_type_name;?></p>
	                		<p><strong>Reservation by</strong> : <?=$reservationdata->reservation_by;?></p>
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
	                		<p><strong>Approved By</strong> : <?=$reservationdata->approved_by_name;?>
 	                		<p><strong>Approve Status</strong> : <?=$reservationdata->approve_status_name;?></p>
	                	</div>
	                </div>
	            </div>
		    </div>
        </div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>