<div>

	<?php if (!empty($nc_details) && !empty($nc_details->nc_detail)) {
		foreach ($nc_details->nc_detail as $nc_detail) { ?>
			<?php if (!empty($nc_detail->fvf_section_name)) { ?>
				<p><strong>Section Name : </strong><?= $nc_detail->fvf_section_name; ?></p>
			<?php } ?>
			<?php if (!empty($nc_detail->fvf_main_field_name)) { ?>
				<p><strong><?= $dynamic_labels->app_question ?></strong> <?= $nc_detail->fvf_main_field_name; ?></p>
			<?php } ?>
			<?php if (!empty($nc_detail->answer)) { ?>
				<p><strong><?= $dynamic_labels->app_answer ?></strong> <?= $nc_detail->answer; ?></p>
			<?php } ?>
			<?php if ($nc_detail->answer_image_url): //@kiran@13062024 - Answer image show issue 
							?>
				<p>
					<strong>Answer Image : </strong><br>
					<?php
					$multi_ans = explode(',', $nc_detail->answer_image_url);
					foreach ($multi_ans as $img_url):
						?>
						<img style="cursor: pointer;" title="Click here to preview" onclick="showDetails('<?= $img_url; ?>')"
							src="<?= $img_url; ?>" width="100">
						<?php
					endforeach;
					?>
				</p>
			<?php endif; ?>
			<?php if (!empty($nc_detail->answer_remark)) { //@mitesh@21082024 - dynamic label binding ?>
				<!-- <p><strong>Remark : </strong><?= $nc_detail->answer_remark; ?></p> -->
				<!-- @kiran@03072025#feature_answer_remark_label_web -->
				<p><strong><?=$nc_detail->answer_remark_label ? $nc_detail->answer_remark_label : 'Remark :';?> </strong><?= $nc_detail->answer_remark; ?></p>
				<!-- end -->
			<?php } ?>
			<?php if (!empty($nc_detail->task_remark)) { //@mitesh@21082024 - dynamic label binding ?>
				<p><strong>Task Remarks : </strong><?= $nc_detail->task_remark; ?></p>
			<?php } ?>
			<?php if (!empty($nc_detail->task_status_name)) { ?>
				<p><strong>Task Status : </strong><?= $nc_detail->task_status_name; ?></p>
			<?php } ?>
			<?php if (!empty($nc_detail->task_target_date)) { ?>
				<p><strong>Task Target Date : </strong><?= $nc_detail->task_target_date; ?></p>
			<?php } ?>
			<?php if (!empty($nc_detail->task_responsibility_name)) { ?>
				<p><strong>Task Responsibility : </strong><?= $nc_detail->task_responsibility_name; ?></p>
			<?php } ?>
			<?php if (!empty($nc_detail->task_assigned_by)) { ?>
				<p><strong>Task Assign By : </strong><?= $nc_detail->task_assigned_by; ?></p>
			<?php } ?>
			<?php if (!empty($nc_detail->task_completion_date)) { ?>
				<p><strong>Task Completion Date : </strong><?= $nc_detail->task_completion_date; ?></p>
			<?php } ?>
			<?php if (!empty($nc_detail->task_completion_image)) { ?>
				<img title="Click here to preview" onclick="showDetails('<?= $nc_detail->task_completion_image; ?>')"
					style="border: 1px solid black;cursor: pointer;" src="<?= $nc_detail->task_completion_image; ?>" width="100"
					height="100">
			<?php } ?>

			<?php if ($nc_detail->ncform_obj->is_nc_detail_btn) { ?>
				<?php if ($nc_detail->ncform_obj->is_allow_multiple_audit) {

					set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

					?>
					<div class="col-md-12">
						<a href="<?= site_url(); ?>admin/web/formviaform/nc/auditedforms/<?= $nc_detail->ncform_obj->nc_id; ?>"
							class="btn btn-success col-md-7 mt-2" style="display: inline-grid;text-align: left;">
							<span><?= $nc_detail->ncform_obj->nc_form_name; ?></span>
							<span class="mt-2">Total Submission: <?= $nc_detail->ncform_obj->total_audit; ?></span>
						</a>
						<a href="<?= site_url(); ?>admin/web/formviaform/main/formfields/<?= $nc_detail->ncform_obj->nc_form_id; ?>?nc_id=<?= $nc_detail->ncform_obj->nc_id; ?>&backbtn=<?= base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']) ?>"
							class="col-md-1"><i class="fa fa-plus-circle" style="font-size: 37px;color: black;"></i></a>
					</div>
				<?php } else { ?>
					<a href="<?= site_url(); ?>admin/web/formviaform/main/auditedform/list/detail/<?= $nc_detail->ncform_obj->nc_audit_id; ?>?is_screen=closure_form_audit"
						target="_blank" class="btn btn-primary">NC Submission Detail</a>
				<?php } ?>
			<?php } ?>

			<?php if ($value->nc_approve_data->nc_approve_status_name) { ?>
				<p class="mt-2"><strong>NC approve status : </strong><?= $value->nc_approve_data->nc_approve_status_name; ?></p>
			<?php }
			if ($value->nc_approve_data->nc_approver_remark) { ?>
				<p><strong>NC approval remark : </strong><?= $value->nc_approve_data->nc_approver_remark; ?></p>
			<?php }
			if ($value->nc_approve_data->nc_approved_by) { ?>
				<p><strong>NC approved by : </strong><?= $value->nc_approve_data->nc_approved_by; ?></p>
			<?php } ?>

			<?php
			//@mitesh@21082024 - commented code below as there is no code lines inside if condition
			// if ($nc_detail->task_status == '2' && !empty($nc_detail->ncform_obj)) {
			// } 
			?>


		<?php }
	}
	?>
</div>