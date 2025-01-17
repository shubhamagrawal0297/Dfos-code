<?php $this->load->view("layout/header"); ?>
<style>
	.task-icon {
        margin-right: 9px;
        border-radius: 15px;
        width: 22px;
        padding: 4px;
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<?php
						//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
						$this->load->helper('custom'); //Load the custom helper
						// Get the previous URL from the cookie
						$backUrl = get_ttm_previous_url_cookie();
						// Check if the cookie exists and set a default value if it doesn't
						if (!$backUrl) {
							$backUrl = site_url() . 'admin/web/formviaform/tasktome/sub-form-list';
						}
						?>
						<a href="<?= $backUrl ?>" class="btn btn-secondary" style="background: #ccc">BACK</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Sub Form Detail #<?= $audit_id ?>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<?php if (!empty($other_data->is_detailbtn_form)): ?>
				<a href='<?= site_url() . "admin/web/formviaform/main/auditedform/detail/new/" . $audit_id . "?redirect=tasktome_sub" ?>' class="btn btn-dark float-right mb-2"> View Details</a>
			<?php endif; ?>
			<?php foreach ($subformlist as $key => $value) { ?>
				<?php
				// echo '<pre>';
				// print_r($value);
				$colmdclass = 'col-md-12';
				if ($value->is_allow_multiple_audit) {
					$colmdclass = 'col-md-11';
				} ?>
				<?php if (!$value->is_auditable_form && $value->audit_status == 'Pending') : ?>
					<a class="btn btn-primary col-md-12 subFormBtn" style="background: grey !important;pointer-events:none;color:white;margin-bottom:10px;"><?= $value->fvf_sub_form_name; ?></a>
				<?php endif; ?>

				<?php if ($value->audit_status == 'Completed') :
					$url_completed = site_url() . "admin/web/formviaform/subform/audits/" . $value->fvf_main_audit_id . "/" . $value->fvf_sub_form_id; ?>



					<a href="<?= $url_completed; ?>" target="_blank" class="<?php if ($value->is_subform_nc_marked == 1) {
																				echo "btn btn-primary " . $colmdclass . " subFormBtn detailc";
																			} else {
																				echo "btn btn-primary " . $colmdclass . " subFormBtn";
																			} ?>" style="background: green !important;color:white; margin-bottom:4px;;text-align:left;">
						<p><strong><?= $value->fvf_sub_form_name; ?></strong></p>
						<p><strong>Last Submitted By : </strong> <?= $value->lastAuditData->audited_by; ?></p>
						<p><strong>Last Submitted Date : </strong> <?= date("d M, Y h:i A", strtotime($value->lastAuditData->created_at)); ?></p>
					</a>
				<?php endif; ?>

				<?php
				$url_pending = site_url() . "admin/web/formviaform/sub/formfields/" . $value->fvf_sub_form_id . "?fvf_main_audit_id=" . $value->fvf_main_audit_id . "&fvf_main_form_id=" . $value->fvf_main_form_id . "&redirect=tasktome_sub";
				if ($value->is_auditable_form && $value->audit_status == "Pending") :
				?>
					<a href="<?= $url_pending; ?>" class="btn btn-primary <?= $colmdclass ?> subFormBtn" style="background: yellow !important;color:black;margin-bottom:10px;"><?= $value->fvf_sub_form_name; ?></a>
				<?php endif; ?>

				<?php
				if ($value->activity_tabstatus_code) {
				?>
					<img class="task-icon" style="background-color: <?= $value->activity_tabstatus_code ?>" src="<?= site_url(); ?>assets/image_used/task-square.svg" alt="">
				<?php
				}
				?>

				<?php if ($value->is_allow_multiple_audit) : ?>
					<a href="<?= $url_pending; ?>"><i class="fa fa-plus-circle" style="margin-top: -9px;margin-left: 3px;font-size: 35px;color: black;vertical-align: middle;"></i>
					<?php endif; ?>

				<?php } ?>
		</div>
	</div>
</div>
</div>

<?php $this->load->view("layout/footer"); ?>