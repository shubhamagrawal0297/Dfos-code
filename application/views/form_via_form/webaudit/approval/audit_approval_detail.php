<?php $this->load->view("layout/header"); ?>
<style>
	.view-detailbtn {
		background-color: black;
		color: white;
	}
	.dynamic-buttons>a {
		margin-right: 10px;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<?php
					//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
					// Get the previous URL from the cookie
					$backUrl = get_ttm_previous_url_cookie();
					// Check if the cookie exists and set a default value if it doesn't
					if (!$backUrl) {
						$backUrl = site_url() . "admin/web/formviaform/approval/audit-list?activebtn={$approval_data->activebtn}";
						if ($screen == 'ttm') {
							$backUrl = site_url() . "admin/web/formviaform/tasktome/approval/audit-list";
						}
					}
					?>
					<h3 class="m-portlet__head-text">
						<a href="<?= $backUrl; ?>" class="btn btn-secondary" style="background: #ccc">BACK</a> <span class="ml-2">Audit Approve/Reject</span>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<!-- //@kiran@26052024 - Feature - All the steps of the activity above Audit Approval Screen  -->
			<div class="">
				<div class="row">
					<div class="col-md-12 mb-2">
						<div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5" role="tablist">
							<?php $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details", [
								'main_form' => $main_form->main_form,
								'secondary_forms' => $main_form->secondary_forms,
								'dynamic_labels' => $dynamic_labels,
								'showExpandIcon' => true //@bhavesh@31122025 - To hide expand icon
							]); ?>
						</div>
					</div>
				</div>
			</div>
			<!-- end@kiran@26052024 -->

			<div class="col-md-12">
				<form action="<?= site_url(); ?>admin/web/formviaform/approval/audit-store" method="Post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<input type="hidden" name="fvf_main_audit_id" value="<?= $fvf_main_audit_id; ?>">
					<div class="row">
						<div class="col-md-12">

							<!-- @Maulik @27-05-2024 secondary dynamic report button -->
							<div class="dynamic-buttons">
								<?php if (!empty($approvals_dynamic_buttons)) : ?>
									<?php foreach ($approvals_dynamic_buttons as $approval_button) : ?>
										<!-- #M0307@maulik@03072024 - API button -->
										<?php
										//@kiran@05072024#botforbutton - BOT button 
										if ($approval_button->button_url_type == 2) :
										?>
											<a href='javascript:void(0)' data-id="<?= $approval_button->modules_url_id ?>" class="btn btn-dark float-right btn-dynamic ml-3 mr-3 botApibutton"> <?= $approval_button->title ?></a>
										<?php elseif ($approval_button->disp_new_tab == 2) : ?>
											<a href='javascript:void(0)' data-url="<?= $approval_button->url ?>" class="btn btn-dark float-right btn-dynamic api-button"> <?= $approval_button->title ?> </a>
										<?php else : ?>
											<a href='<?= $approval_button->url ?>' class="btn btn-dark float-right" <?= $approval_button->disp_new_tab == 1 ? 'target="_blank"' : '' ?>> <?= $approval_button->title ?> </a>
										<?php endif; ?>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>
							<!-- End -->

							<div class="form-group m-form__group">
								<p><strong>Form</strong> : <?= $approval_data->fvf_main_form_name; ?></p>
								<p><strong>Audited by</strong> : <?= $approval_data->audited_by; ?></p>
								<p><strong>Audit Date</strong> : <?= $approval_data->audit_date; ?></p>
								<?php if ($approval_data->approve_status) : ?>
									<p><strong>Approve Status</strong> : <?= $approval_data->approve_status_name; ?></p>
									<p><strong>Approved By</strong> : <?= $approval_data->approved_by; ?></p>
									<p><strong>Approval Remark</strong> : <?= $approval_data->approver_remark; ?></p>
									<p><strong>Approval Date</strong> : <?= $approval_data->approve_date; ?></p>
								<?php endif; ?>
							</div>
							<?php if (!$approval_data->approve_status) : ?>
								<div class="form-group m-form__group">
									<label>Remark</label>
									<textarea name="approver_remark" class="form-control"></textarea>
								</div>
								<div class="form-group m-form__group">
									<button type="submit" value="1" name="approve_status" class="btn btn-success">Approve</button>
									<button type="submit" value="2" name="approve_status" class="btn btn-danger">Reject</button>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer"); ?>

<!-- #Maulik@18062024 - dynamic variable -->
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
	var dynamicVariables = {
		module_id: <?= json_encode(isset($module_id) ? $module_id : ''); ?>,
		form_id: <?= json_encode(isset($approval_data->fvf_main_form_id) ? $approval_data->fvf_main_form_id : ''); ?>,
		audit_id: <?= json_encode(isset($fvf_main_audit_id) ? $fvf_main_audit_id : ''); ?>,
		nc_id: <?= json_encode(isset($nc_id) ? $nc_id : ''); ?>,
		// #M0407@maulik@04072024 - add section id dynamic
		section_id: <?= json_encode(isset($section_id) ? $section_id : ''); ?>
	};

	replaceDynamicVariable(dynamicVariables);
</script>
<!-- #M0307@maulik@03072024 - call api url in background and redirect same url and show sweet alert -->
<script>
	$(document).ready(function() {
		$('.api-button').click(function() {
			var url = $(this).data('url');
			callAPI(url); // function for calling api url in background
		});
	});
	$(document).on('click', '.expandAll', function() {console.log('clicked');
		$('.show .m-accordion__item-head.collapsed').each(function() {
			$(this).removeClass('collapsed');
			$(this).next('.m-accordion__item-body').addClass('show');
		});
		$(this).find('text').text('Collapse All');
		$(this).removeClass('expandAll').addClass('collapsedAll');
	});

	$(document).on('click', '.collapsedAll', function() {
		$('.show .m-accordion__item-head').each(function() {
			if (!$(this).hasClass('collapsed')) {
				$(this).click();
			}
		});
		$(this).find('text').text('Expand All');
		$(this).removeClass('collapsedAll').addClass('expandAll');
	});
</script>
<!-- end#M0307@maulik -->