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

	.ttm-nc-detail-page .ttm-nc-detail-header__actions .view-toggle-btn,
	.ttm-nc-detail-page .ttm-nc-detail-header__actions .nc-detail-action-report-btn,
	.ttm-nc-detail-page .ttm-nc-detail-header__actions .activity-detail-back-btn {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		min-height: 38px;
		height: 38px;
		border-radius: 10px;
		border: 1.5px solid #E2E2E2 !important;
		background: transparent !important;
		box-shadow: none;
		text-decoration: none !important;
		cursor: pointer;
		transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
		flex-shrink: 0;
	}

	.ttm-nc-detail-page .ttm-nc-detail-header__actions .nc-detail-action-report-btn,
	.ttm-nc-detail-page .ttm-nc-detail-header__actions .activity-detail-back-btn {
		padding: 8px 16px !important;
		width: auto !important;
		gap: 8px;
		color: #757575 !important;
		font-size: 13px !important;
		font-weight: 600 !important;
		line-height: 1 !important;
		white-space: nowrap;
	}

	.ttm-nc-detail-page .ttm-nc-detail-header__actions .view-toggle-btn {
		width: 38px;
		padding: 0;
	}

	.ttm-nc-detail-page .ttm-nc-detail-header__actions .view-toggle-btn:hover,
	.ttm-nc-detail-page .ttm-nc-detail-header__actions .nc-detail-action-report-btn:hover,
	.ttm-nc-detail-page .ttm-nc-detail-header__actions .activity-detail-back-btn:hover {
		background: #F8F8F8 !important;
		border-color: #BDBDBD !important;
		color: #424242 !important;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.10);
		text-decoration: none !important;
	}

	.ttm-nc-detail-page .ttm-nc-detail-header__actions .view-toggle-btn img {
		width: 18px;
		height: 18px;
		object-fit: contain;
		display: block;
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
						<?php if ($_SERVER['HTTP_HOST'] == HERO_URL && empty($hide_nc_view_toggle)): ?>
							<a id="table_view" title="Switch to Tabular View" href="#" class="view-toggle-btn">
								<img src="<?= site_url('assets/icons/table_view.png'); ?>" alt="Switch to Tabular View">
							</a>
						<?php endif; ?>
						<?php
						if ($_SERVER['HTTP_HOST'] == HERO_URL) {
							$selectedModuleId = $this->module_id;
							$moduleDepartment = $this->db->query("SELECT module_department FROM modules WHERE module_id = ($selectedModuleId)")->row();
							if ($moduleDepartment) {
								$modDept = $moduleDepartment->module_department;
								if (in_array($modDept, [2])) {
						?>
									<a target="_blank" rel="noopener noreferrer" class="nc-detail-action-report-btn" href="https://dfos.heromotocorp.com/dfos/admin/bold-report/view?reporturl=https://dfosreport.heromotocorp.com/reporting/site/site1/reports/252650af-d38c-4c7e-a88d-777ebd04246d/Hero_moto_corp/Hero%20Action%20Plan%20report?audit_id=<?= $audit_id ?>">Action Report</a>
						<?php
								}
							}
						}
						?>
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
			<div id="origional-view">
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
		</div>
	</div>
</div>

<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/DatatableJsCss'); ?>

<script>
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

<script>
	$(document).ready(function() {
		var url = new URL(window.location.href);
		url.searchParams.set('screen', 'tabular_view');
		$('#table_view').attr('href', url.toString());

		$('#table_view').on('click', function(e) {
			e.preventDefault();
			var loader = $('<div class="ajax-loader"></div>').appendTo('body');
			window.location.href = $('#table_view').attr('href');
			$.ajax({
				url: $('#table_view').attr('href'),
				type: 'GET',
				complete: function() {
					loader.remove();
				}
			});
		});
	});
</script>
