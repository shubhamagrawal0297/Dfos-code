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
				<strong style="text-align: center;font-size: 15px;">Task Submit</strong>
			</div>
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/audit/tasktome/task/insert" enctype="multipart/form-data">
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
				<p><strong>Suggested Counter Measure</strong> : <?=$audit_data->task_counter_measure;?></p>
				<p><strong>Target Date</strong> : <?=$audit_data->task_target_date;?></p>
				<p><strong>Task Image : </strong></p>
				<p><?php $task_image = $audit_data->task_image !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."task_image/".$audit_data->task_image : '';?>
				
				<?php if($task_image !=''){ ?>
					<img style="border: 1px solid black;" src="<?=$task_image;?>" width="100" height="100">
				<?php } ?> 

				<hr>
				<?php if($audit_data->task_status ==0 || $audit_data->task_status ==1) { ?>
					<p><strong style="color: blue;">Add Task Details</strong></p>

					<p><strong>Task Remark</strong></p>
					<p><input type="text" name="task_remark" class="form-control" required="" value="<?=$audit_data->task_remark;?>"></p>
					<p><strong>Target Completion Date</strong></p>
					<p><input type="text" name="task_completion_date" class="form-control m_datepicker_targetDate" value="<?=$audit_data->task_completion_date !='0000-00-00' ? $audit_data->task_completion_date : '';?>" required=""></p>
					<p><strong>Task Completion Image</strong></p>
					<p><input type="file" accept="image/*" name="task_completion_image" class="form-control" onchange="readImageUpload(this);"><img id="imagepreview" src="" alt="" /></p>
					
				<?php }else{ ?>
					<p><strong style="color: blue;">Task Details</strong></p>

					<p><strong>Task Remark</strong></p>
					<p><?=$audit_data->task_remark;?></p>
					<p><strong>Target Completion Date</strong></p>
					<p><?=$audit_data->task_completion_date !='0000-00-00' ? date("d M, Y",strtotime($audit_data->task_completion_date)): '';?></p>

					<p><?php $task_completion_image = $audit_data->task_completion_image !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."task_image/".$audit_data->task_completion_image : '';?>

					<?php if($task_completion_image !=''){ ?>
						<img style="border: 1px solid black;" src="<?=$task_completion_image;?>" width="100" height="100">
					<?php } ?> 
					
				<?php }?>
				
				<?php if($audit_data->task_status < 2) { ?>
				<div class="col-12" style="margin-top: 20px;">
	                <button type="Submit" class="btn btn-success">
	                    Submit
	                </button>
	                <a href="<?=site_url();?>audit/tasktome/list" class="btn btn-secondary">
	                    Cancel
	                </a>
	            </div>
	        	<?php } ?>

	        	<!-- General Task form data -->
	        	<?php 
	        	$data_task['taskform_answer'] = $taskform_answer;
	        	$data_task['task_id'] = $audit_data->audit_id;
	        	$data_task['task_type'] = "audit";
	        	$this->load->view("audit_dash_module/general_task/general_task_view",$data_task);
	        	?>
	        	<!-- end -->
		        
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
	$(document).on('focus', '.m_datepicker_targetDate',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });
</script>
<script type="text/javascript">
	$(".TaskTome").addClass("m-menu__item--active");
</script>