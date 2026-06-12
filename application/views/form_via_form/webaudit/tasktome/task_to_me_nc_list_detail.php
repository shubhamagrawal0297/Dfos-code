<?php
//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
	$backUrl = site_url() . 'admin/web/formviaform/tasktome/nc-audit-list';
} else {
	$backUrl = site_url() . 'admin/web/formviaform/tasktome/nc-audit-list';
}
$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_list_shared_styles');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
?>
<style>
	.active_btn {
		background: #007bff !important;
		color: #fff;
		border-color: #343a40 !important;
	}

	label {
		margin-bottom: inherit;
	}

	.btn.active {
		border: 2px solid #000 !important;
	}

	input[type="radio"] {
		display: none;
	}

	.hidden {
		display: none;
	}

	.dataTables_filter {
		margin-bottom: 5px !important;
	}

	input[type="radio"]:checked+label {
		border: 2px solid #000;
	}

	.ttm-nc-detail-page .ttm-nc-detail-header {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 16px;
		flex-wrap: wrap;
		width: 100%;
		padding-bottom: 14px;
		border-bottom: 1px solid #F1F5F9;
	}

	.ttm-nc-detail-page .ttm-nc-detail-header__text {
		min-width: 0;
		flex: 1;
	}

	.ttm-nc-detail-page .ttm-nc-detail-header__title {
		margin: 0;
		font-size: 22px;
		font-weight: 700;
		color: #1E293B;
		line-height: 1.25;
		letter-spacing: -0.02em;
	}

	.ttm-nc-detail-page .ttm-nc-detail-header__actions {
		display: flex;
		align-items: center;
		justify-content: flex-end;
		gap: 8px;
		flex-wrap: wrap;
		flex-shrink: 0;
		margin-left: auto;
	}

	.ttm-nc-detail-page .dt-more-container {
		display: none !important;
	}

	.ttm-nc-detail-page .submission-card .card-next-nc-secondary-btn {
		background: #ffc107;
		border-color: #e0a800;
		color: #212529;
	}

	.ttm-nc-detail-page .ttm-card-list .submission-card {
		cursor: default;
	}

	.ttm-nc-detail-page .nc-detail-action-report-btn {
		display: inline-flex;
		align-items: center;
		height: 38px;
		padding: 0 14px;
		border-radius: 9px;
		border: 1.5px solid #5570F1;
		background: #5570F1;
		color: #fff;
		font-size: 13.5px;
		font-weight: 500;
		text-decoration: none;
		white-space: nowrap;
	}

	.ttm-nc-detail-page .nc-detail-action-report-btn:hover {
		background: #4461E8;
		border-color: #4461E8;
		color: #fff;
		text-decoration: none;
	}

	.ttm-nc-detail-page .nc-detail-tabular-toggle-btn {
		display: inline-flex;
		align-items: center;
		height: 38px;
		padding: 0 14px;
		border-radius: 9px;
		border: 1.5px solid #5570F1;
		background: #fff;
		color: #5570F1;
		font-size: 13.5px;
		font-weight: 500;
		text-decoration: none;
		white-space: nowrap;
		cursor: pointer;
	}

	.ttm-nc-detail-page .nc-detail-tabular-toggle-btn:hover {
		background: rgba(85, 112, 241, 0.06);
		color: #4461E8;
		text-decoration: none;
	}

	#tabular-view .card-title {
		color: #111827;
	}

	#tabular-view a:hover {
		color: #283da7;
	}

	.modal-header .close {
		cursor: pointer;
	}
</style>
<script>document.body.classList.add('activity-page-ui', 'ttm-page-ui', 'ttm-nc-detail-page');</script>
<div class="m-content activity-page-content">
	<div class="m-portlet m-portlet--mobile activity-portlet">
		<div class="m-portlet__head activity-page-head">
			<div class="m-portlet__head-caption">
				<div class="ttm-nc-detail-header">
					<div class="ttm-nc-detail-header__text">
						<h1 class="ttm-nc-detail-header__title">NC Audit List Details</h1>
					</div>
					<div class="ttm-nc-detail-header__actions">
						<?php
						if ($_SERVER['HTTP_HOST'] == HERO_URL) {
							$selectedModuleId = $this->module_id;
							$moduleDepartment = $this->db->query("SELECT module_department FROM modules WHERE module_id = ($selectedModuleId)")->row();
							if ($moduleDepartment) {
								$modDept = $moduleDepartment->module_department;
								if (in_array($modDept, [2])) {
						?>
									<a target="_blank" class="nc-detail-action-report-btn" href="https://dfos.heromotocorp.com/dfos/admin/bold-report/view?reporturl=https://dfosreport.heromotocorp.com/reporting/site/site1/reports/252650af-d38c-4c7e-a88d-777ebd04246d/Hero_moto_corp/Hero%20Action%20Plan%20report?audit_id=<?= $audit_id ?>">Action Report</a>
						<?php
								}
							}
						}
						if ($_SERVER['HTTP_HOST'] == HERO_URL):
						?>
							<a type="button" class="nc-detail-tabular-toggle-btn" id="table_view">Switch to Tabular View</a>
						<?php endif; ?>
						<a href="<?= $backUrl ?>" class="activity-detail-back-btn">
							<span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>
							Back
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<?php $this->load->view('layout/flash_messages'); ?>
			<div id="origional-view" style="<?= ($screen === 'tabular_view') ? 'display:none;' : '' ?>">
				<div class="row ttm-card-list nc_list">
					<?php
					$this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_detail_data', [
						'nc_list' => $nc_list,
						'dynamic_labels' => $dynamic_labels,
					]);
					?>
				</div>
				<div class="dt-more-container mt-2">
					<center><button class="loadMore btn btn-primary" style="<?= (!$is_more_data) ? 'display:none;' : '' ?>" onclick="formList()" rel="<?= (int) $offset ?>">Load More</button></center>
				</div>
				<div id="scrollSentinel"></div>
			</div>
			<?php //$this->load->view("layout/flash_messages"); //@kiran@27062024 
			?>
			<div id="tabular-view" style="<?= ($screen === 'tabular_view') ? '' : 'display:none;' ?>">
				<h4 class="card-title"><?= $data->form_name ?></h4>
				<form action="<?= site_url(); ?>admin/web/formviaform/auditApprove" method="post">
					<table id="sample_1" class=" table-responsive table-bordered display nowrap dataTable no-footer" style="width: 100%;" role="grid">
						<thead>
							<tr>
								<th></th>
								<!-- @gunjan@23072024 - fetch dynamic SKU and Resource name headers  -->
								<!-- <?php if ($data->resource_name !== NULL && $data->resource_name !== '') { ?>
								<th><?= $data->resource_label ?></th>
							<?php } ?>
							<?php if ($data->sku_name !== NULL && $data->sku_name !== '') { ?>
								<th><?= $data->sku_label ?></th>
							<?php } ?> -->
								<?php if ($nc_list[0]->resource_name !== NULL && $nc_list[0]->resource_name !== '') { ?>
									<th><?= $nc_list[0]->resource_label ?></th>
								<?php } ?>
								<?php if ($nc_list[0]->sku_name !== NULL && $nc_list[0]->sku_name !== '') { ?>
									<th><?= $nc_list[0]->sku_label ?></th>
								<?php } ?>
								<!--@end -->
								<th><?= $dynamic_labels->app_question ?></th>
								<?php if (isset($dynamic_labels->app_answer) && $dynamic_labels->app_answer !== ''  && $data->answer !== '') { ?>
									<th><?= $dynamic_labels->app_answer ?></th>
								<?php } ?>
								<?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
									<th><?= $dynamic_labels->submitted_by_list ?></th>
								<?php } ?>
								<?php if (isset($dynamic_labels->ticket_no_list) && $dynamic_labels->ticket_no_list !== '') { ?>
									<th><?= $dynamic_labels->ticket_no_list ?></th>
								<?php } ?>
								<?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
									<th><?= $dynamic_labels->audit_date_list ?></th>
								<?php } ?>
								<!--@gunjan@24062024-Add status-->
								<th>NC Closure Status</th>
								<th>Sent for Approval Status</th>
								<th>Approval Status</th>
								<!--@end -->
							</tr>
						</thead>
						<tbody>
							<?php $i = 1;
							foreach ($nc_list as $data) : //echo "<pre>"; print_r($data);
								//$approvers_array = explode(',', $data->fvf_nc_approvers);

								//@gunjan@25062024-Add is_remak_checked column on basis of main ans id
								// $approvalData = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_ans_id"=>$data->answer_id))[0] ?? "";
								// $NcApproverData = $this->Sitefunction->fetchData("form_via_form_nc_approvers",array("fvf_main_ans_id"=>$data->answer_id))[0] ?? "";
								//@end 
							?>
								<tr style="<?php
											if ($data->process_cate_auditcolor != "") {
												echo "background-color: $data->process_cate_auditcolor;";
											} else {
												if ($data->task_status == 1) {
													echo "background-color: #ffc107;";
												} elseif ($data->task_status == 2) {
													echo "background-color: #28a745;";
												}
											}
											?>color:black;">
									<!--@gunjan@24062024-Checkbox for multiple select-->
									<td>
										<?php //if($data->task_status == 2 && $data->is_remark_checked == 0 && $data->fvf_nc_approvers != 0) { 
										?>
										<?php if ($data->show_checkbox == 1) { ?>
											<input type="checkbox" name="approveAudit[]" id="approveAudit<?= $i ?>" onclick="checkBox()" value="<?php echo $data->answer_id; ?>">
										<?php } ?>
										<!-- <input type="checkbox" name="approveAudit[]" id="approveAudit" value="<?php echo $data->answer_id; ?>"> -->
									</td>
									<?php if ($data->resource_name !== NULL && $data->resource_name !== '') { ?>
										<td><?= $data->resource_name ?></td>
									<?php } ?>
									<?php if ($data->sku_name !== NULL && $data->sku_name !== '') { ?>
										<td><?= $data->sku_name ?></td>
									<?php } ?>
									<td>
										<?php
										$redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-detail?audit_id=' . $data->audit_id . '&nc_id=' . $data->answer_id . '&screen=' . ($screen === "tabular_view" ? 'tabular_view' : 'nc-audit-list-detail');
										if (isset($data->is_closureform_pending) && $data->is_closureform_pending == 1) //@mitesh@24062024-redirect to closure form question listing page
										{
											set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
											$redirectUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $data->nc_form_id . '?nc_id=' . $data->answer_id . '&redirect=tasktome_nc&reference_screen_name=ttmnclist&nc_audit_id=' . $data->audit_id . '&screen=' . ($screen === "tabular_view" ? 'tabular_view' : 'nc-audit-list-detail')."&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
										}
										?>
										<a href="<?= $redirectUrl; ?>" style="color:#283da7;"><?= $data->question_name ?></a>
									</td>
									
									<!-- @uditprajapati@13062024-Add answer column in table -->
									<?php if($data->answer) {?>
									<td>
									<?= $data->answer ?>
									</td>
									<?php } ?>

									<?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
										<td><?= $data->audited_by ?></td>
									<?php } ?>

									<?php if (isset($dynamic_labels->ticket_no_list) && $dynamic_labels->ticket_no_list !== '') { ?>
										<td><?= $data->audit_id ?></td>
									<?php } ?>

									<?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
										<td><?= (new DateTime($data->audit_date))->format('d F Y \a\t h:i a') ?></td>
									<?php } ?>
									<?php
									// @Maulik@17062024 add status field and color based on task_status
									$statusText = '';
									$backgroundColor = '';

									if ($data->process_cate_auditcolor != "") {
										$backgroundColor = $data->process_cate_auditcolor;
									} else {
										if ($data->task_status == 1) {
											$statusText = 'Pending';
											$backgroundColor = '#ffc107';
										} elseif ($data->task_status == 2) {
											$statusText = 'Completed';
											$backgroundColor = '#28a745';
										}
									}
									//@gunjan@28062024-Staus background color as per is_remark_checked column
									if ($data->is_remark_checked == 1) {
										$sentForApprovalStatus = 'Sent for approval';
										$sentForApprovalStatusbackgroundColor = '#9AB9EB';
									} elseif ($data->is_remark_checked == 0) {
										$sentForApprovalStatus = 'Pending';
										$sentForApprovalStatusbackgroundColor = '#ffc107';
									} elseif ($data->is_remark_checked == 3) //@gunjan@13082024 - add is_remark_checked=3 for pending status
									{
										$sentForApprovalStatus = 'Pending';
										$sentForApprovalStatusbackgroundColor = '#ffc107';
									} else {
										$sentForApprovalStatus = 'Closed';
										$sentForApprovalStatusbackgroundColor = '#28a745';
									}
									//@end

									//@gunjan@15072024-Staus background color as per nc_approve_status column
									if ($data->nc_approve_status == 1) {
										$approveStatus = 'Approved';
										$approveStatusbackgroundColor = '#28a745';
									} elseif ($data->nc_approve_status == 2) {
										$approveStatus = 'Reject';
										$approveStatusbackgroundColor = '#f4516c';
									} elseif ($data->nc_approve_status == 3) {
										$approveStatus = 'Return';
										$approveStatusbackgroundColor = '#ffc107';
									} else {
										$approveStatus = 'Pending';
										$approveStatusbackgroundColor = '#ffc107';
									}

									if ($data->is_remark_checked == 3) //@gunjan@13082024 - add is_remark_checked=3 for approver status
									{
										$approveStatus = 'Reject';
										$approveStatusbackgroundColor = '#f4516c';
									}
									//@end
									?>

									<!--@gunjan@25062024-Add is_remak_checked and task_status column-->
									<td style="background-color: <?= $backgroundColor; ?>; color: black;">
										<?= $statusText; ?>
									</td>

									<td style="background-color: <?= $sentForApprovalStatusbackgroundColor; ?>; color: black;">
										<?= $sentForApprovalStatus; ?>
									</td>

									<td style="background-color: <?= $approveStatusbackgroundColor; ?>; color: black;">
										<?= $approveStatus; ?>
									</td>

									<!-- @end -->
								</tr>
							<?php $i++;
							endforeach; ?>
						</tbody>
					</table>

					<input type="submit" value="Send for approval" id="approvalButton" class="btn btn-primary text-white" style="display:none;">
				</form>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/DatatableJsCss'); ?>

<script>
	function checkBox() {
		$('#approvalButton').show();
	}
	var dynamicLabel = JSON.parse('<?= json_encode($dynamic_labels); ?>');
</script>

<?php
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_scripts', [
	'filter_ajax_path' => 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncAuditTaskListDetailFilter',
	'list_row_class' => 'nc_list',
	'is_more_data' => $is_more_data,
	'ajax_extra_data' => ['audit_id' => (int) $audit_id],
]);
$this->load->view('layout/image_preview');
?>

<!-- @Maulik@12062024 - Tabular view -->
<script>
	$(document).ready(function() {
		var url = new URL(window.location.href);
		var screenParam = url.searchParams.get('screen');

		// Set the initial button text and href based on the URL parameter
		if (screenParam === 'tabular_view') {
			$('#table_view').text('Switch to Normal View');
			url.searchParams.delete('screen');
			$('#table_view').attr('href', url.toString());
		} else {
			$('#table_view').text('Switch to Tabular View');
			url.searchParams.set('screen', 'tabular_view');
			$('#table_view').attr('href', url.toString());
		}

		// Handle button click event
		$('#table_view').on('click', function(e) {
			e.preventDefault(); // Prevent default link behavior

			var url = new URL(window.location.href);
			var screenParam = url.searchParams.get('screen');
			// Show the loader
			var loader = $('<div class="ajax-loader"></div>').appendTo('body');

			// Toggle the screen parameter
			if (screenParam === 'tabular_view') {
				url.searchParams.delete('screen');
				$('#table_view').text('Switch to Tabular View');
			} else {
				url.searchParams.set('screen', 'tabular_view');
				$('#table_view').text('Switch to Normal View');
			}

			// Update the href attribute and reload the page
			$('#table_view').attr('href', url.toString());
			window.location.href = url.toString();
			$.ajax({
				url: url.toString(),
				type: 'GET',
				success: function(data) {},
				complete: function() {
					// Hide the loader
					loader.remove();
				}
			});
		});

		var dataTable = $('#sample_1').DataTable({
			order: [],
			dom: 'lBfrtip',
			buttons: [],
			pageLength: 10,
			lengthChange: false,
			ordering: false,
		});
	});
</script>