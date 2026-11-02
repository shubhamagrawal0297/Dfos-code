<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.Pending{
		color: orange;
	}
	.Approved{
		color:green;
	}
	.Rejected{
		color:red;
	}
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
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">Assign Task</strong>
			</div>
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/audit/taskbyme/assign/insert" enctype="multipart/form-data">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<input type="hidden" name="audit_id" value="<?=$audit_data->audit_id;?>">
				<input type="hidden" name="audit_unique_id" value="<?=$audit_data->audit_unique_id;?>">
			<?php
				if($audit_data !='') {
			?>
			<div class="AuditView">
				<p><strong>Que 1.</strong> : <?=$audit_data->question_name;?></p>
				<p><strong>Answer</strong> : <?=$audit_data->answer;?></p>
				<p><strong>Remark</strong> : <?=$audit_data->answer_remark;?></p>
				<hr>
				<p>
				<?php if($audit_data->answer_image !=''){ ?>
					<strong>Answer Image</strong>  : <img style="border: 1px solid black;" src="<?=site_url()."uploads/answer_image/".$audit_data->answer_image;?>" width="100" height="100">
				<?php } ?> </p>

				<?php if($audit_data->task_status ==0 && $audit_data->cw_unique_id == "") { ?>

					<p><strong style="color: blue;">Add Details</strong></p>

					<p><strong>Suggested Counter Measure</strong></p>
					<p><input type="text" name="task_counter_measure" class="form-control" required="" value="<?=$audit_data->task_counter_measure;?>"></p>
					<p><strong>Target Date</strong></p>
					<p><input type="text" name="task_target_date" class="form-control m_datepicker_targetDate" value="<?=$audit_data->task_target_date !='0000-00-00' ? $audit_data->task_target_date : '';?>" required=""></p>
					<p><strong>Responsibility</strong></p>
					<p>
						<select name="task_responsibility_id" class="form-control m-select2" id="task_responsibility_id" required="">
							<option value=""></option>
							<?php
								foreach ($responsibility_list as $key => $value) {
							?>
							<option value="<?=$value->user_id;?>" <?=$audit_data->task_responsibility_id == $value->user_id ? 'selected' : '';?>><?=$value->name;?></option>
							<?php
								}
							?>
						</select>
					</p>
					<p><strong>Task Image</strong></p>
					<p><input type="file" accept="image/*" name="task_image" class="form-control" onchange="readImageUpload(this);"><img id="imagepreview" src="" alt="" /></p>
					
				<?php }else{ ?>

					<p><strong style="color: blue;">Details</strong></p>
					<p><strong>Suggested Counter Measure</strong></p>
					<p><?=$audit_data->task_counter_measure;?></p>
					<p><strong>Target Date</strong></p>
					<p><?=$audit_data->task_target_date !='0000-00-00' ? date("d M, Y",strtotime($audit_data->task_target_date)): '';?></p>
					<p><strong>Responsibility</strong></p>
					<p><?=$audit_data->task_responsibility_id ? $audit_data->task_responsibility_id : "Not assigned.";?></p>
					
					<p><strong>Task Image</strong></p>
					<p><?php $task_image = $audit_data->task_image !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."task_image/".$audit_data->task_image : '';?>

					<?php if($task_image !=''){ ?>
						<img style="border: 1px solid black;" src="<?=$task_image;?>" width="100" height="100">
					<?php } ?> 
					
				<?php }?>

				<?php if($audit_data->task_status ==0 && $audit_data->cw_unique_id == "") { ?>
				<div class="col-12" style="margin-top: 20px;">
	                <button type="Submit" class="btn btn-success">
	                    Submit
	                </button>
	                <a href="<?=site_url();?>audit/taskbyme/list" class="btn btn-secondary">
	                    Cancel
	                </a>
	            </div>
	        	<?php } ?>
			</div>

			<?php
				}
			?>

			</form>
		</div>
	</div>
</div>

			
<?php $this->load->view("layout/footer");?>

<script type="text/javascript">
	$('#task_responsibility_id').select2({
		placeholder:"Select Task User"
    });
	$(document).on('focus', '.m_datepicker_targetDate',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });
</script>

<script type="text/javascript">
	$(".TaskByme").addClass("m-menu__item--active");
</script>