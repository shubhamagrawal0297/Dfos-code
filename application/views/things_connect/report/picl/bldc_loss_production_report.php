<?php
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/fvf_gui_modern_ui.css">
<style type="text/css">
	.sf-dt-page {
		--sf-dt-border: #e2e8f0;
		--sf-dt-accent: #5670F1;
		--sf-dt-text: #0f172a;
		--sf-dt-muted: #64748b;
	}

	.sf-dt-page .sf-dt-report-panel {
		border: 1px solid var(--sf-dt-border);
		border-radius: 14px;
		background: #fff;
		box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
		margin-bottom: 18px;
		overflow: visible;
	}

	.sf-dt-page .sf-dt-report-panel__title {
		display: flex;
		align-items: center;
		gap: 12px;
		padding: 16px 20px;
		border-bottom: 1px solid #eef2f7;
		border-radius: 14px 14px 0 0;
		background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
	}

	.sf-dt-page .sf-dt-report-panel__title .sf-page-head {
		margin: 0;
	}

	.sf-dt-page .sf-dt-report-panel__title .sf-page-head__text {
		font-size: 16px !important;
		font-weight: 700 !important;
		color: #1e293b !important;
	}

	.sf-dt-page .sf-dt-report-panel__filters {
		padding: 16px 20px 18px;
		border-radius: 0 0 14px 14px;
		background: #fff;
	}

	.sf-dt-page .sf-dt-filter-row {
		display: grid;
		grid-template-columns: minmax(220px, 1fr) minmax(220px, 1fr) auto;
		align-items: end;
		gap: 14px 16px;
	}

	.sf-dt-page .sf-dt-field {
		margin: 0;
		min-width: 0;
	}

	.sf-dt-page .sf-dt-label {
		display: block;
		margin-bottom: 6px;
		font-size: 11px;
		font-weight: 700;
		letter-spacing: 0.06em;
		text-transform: uppercase;
		color: var(--sf-dt-muted);
	}

	.sf-dt-page .sf-dt-field-head {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 10px;
		margin-bottom: 6px;
		min-height: 18px;
	}

	.sf-dt-page .sf-dt-field-head .sf-dt-label {
		margin-bottom: 0;
	}

	.sf-dt-page .sf-dt-field .form-control,
	.sf-dt-page .sf-dt-field .select2-container--default .select2-selection--single,
	.sf-dt-page .sf-dt-field .select2-container--default .select2-selection--multiple,
	.sf-dt-page .sf-dt-date {
		height: 42px !important;
		min-height: 42px !important;
		max-height: 42px !important;
		border: 1px solid #dbe3ee !important;
		border-radius: 10px !important;
		background: #fff !important;
		box-shadow: none !important;
		box-sizing: border-box !important;
	}

	.sf-dt-page .sf-dt-field .select2-container {
		width: 100% !important;
	}

	.sf-dt-page .sf-dt-field .select2-container .select2-selection--single {
		display: flex !important;
		align-items: center !important;
		padding: 0 12px !important;
		position: relative !important;
	}

	.sf-dt-page .sf-dt-field .select2-container--default .select2-selection--single .select2-selection__rendered {
		position: relative !important;
		line-height: 40px !important;
		padding: 0 48px 0 0 !important;
		color: #334155 !important;
		font-size: 13px;
		width: 100%;
		box-sizing: border-box;
	}

	.sf-dt-page .sf-dt-field .select2-container--default .select2-selection--single .select2-selection__clear,
	.sf-dt-page .sf-dt-toolbar-filters .select2-container--default .select2-selection--single .select2-selection__clear {
		position: absolute !important;
		top: 50% !important;
		right: 28px !important;
		left: auto !important;
		bottom: auto !important;
		transform: translateY(-50%) !important;
		margin: 0 !important;
		float: none !important;
		font-size: 16px !important;
		line-height: 1 !important;
		height: 18px !important;
		width: 18px !important;
		display: inline-flex !important;
		align-items: center !important;
		justify-content: center !important;
		color: #64748b !important;
		cursor: pointer !important;
		z-index: 2;
	}

	.sf-dt-page .sf-dt-field .select2-container--default .select2-selection--single .select2-selection__arrow,
	.sf-dt-page .sf-dt-toolbar-filters .select2-container--default .select2-selection--single .select2-selection__arrow {
		top: 0 !important;
		bottom: 0 !important;
		height: 100% !important;
		width: 24px !important;
		right: 6px !important;
		margin: 0 !important;
		display: flex !important;
		align-items: center !important;
		justify-content: center !important;
	}

	.sf-dt-page .sf-dt-field .select2-container--default .select2-selection--single .select2-selection__arrow b,
	.sf-dt-page .sf-dt-toolbar-filters .select2-container--default .select2-selection--single .select2-selection__arrow b {
		position: static !important;
		top: auto !important;
		left: auto !important;
		margin: 0 !important;
		border-color: #64748b transparent transparent transparent !important;
	}

	.sf-dt-page .sf-dt-field .select2-container--default .select2-selection--multiple {
		height: auto !important;
		min-height: 42px !important;
		max-height: none !important;
		padding: 5px 8px !important;
	}

	.sf-dt-page .sf-dt-date {
		display: flex;
		align-items: center;
		gap: 8px;
		padding: 0 12px;
		color: #334155;
		font-size: 13px;
		font-weight: 600;
		cursor: pointer;
		white-space: nowrap;
	}

	.sf-dt-page .sf-dt-date:hover {
		border-color: #cbd5e1;
	}

	.sf-dt-page .sf-dt-date i.fa-calendar {
		color: var(--sf-dt-accent);
	}

	.sf-dt-page .sf-dt-date i.fa-caret-down {
		margin-left: auto;
		color: var(--sf-dt-muted);
	}

	.sf-dt-page .sf-dt-actions {
		display: inline-flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 10px;
		padding-bottom: 0;
	}

	.sf-dt-page .btn.applydatefilter,
	.sf-dt-page .sf-dt-apply {
		display: inline-flex !important;
		align-items: center;
		justify-content: center;
		height: 42px !important;
		padding: 0 18px !important;
		border: none !important;
		border-radius: 10px !important;
		background: var(--sf-dt-accent) !important;
		color: #fff !important;
		font-size: 13px !important;
		font-weight: 700 !important;
		text-transform: none !important;
		box-shadow: none !important;
		margin: 0 !important;
		width: auto !important;
	}

	.sf-dt-page .btn.applydatefilter:hover,
	.sf-dt-page .sf-dt-apply:hover {
		background: #4559d8 !important;
	}

	.sf-dt-page a.btn.action_btn.edit-row,
	.sf-dt-page button.btn.action_btn.edit-row {
		display: inline-flex !important;
		align-items: center;
		justify-content: center;
		width: 36px;
		height: 36px;
		padding: 0 !important;
		border-radius: 10px !important;
		border: 1.5px solid #E2E2E2 !important;
		background-color: #F8F8F8 !important;
		color: #475569 !important;
		box-shadow: none !important;
		vertical-align: middle;
		transition: background 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
	}

	.sf-dt-page a.btn.action_btn.edit-row:hover,
	.sf-dt-page button.btn.action_btn.edit-row:hover {
		background-color: #EEF2FF !important;
		border-color: #C7D2FE !important;
		box-shadow: 0 2px 6px rgba(86, 112, 241, 0.16) !important;
		color: var(--sf-dt-accent) !important;
	}

	#editRowModal .modal-content {
		margin-left: auto !important;
		border: none !important;
		border-radius: 12px !important;
		box-shadow: 0 20px 40px rgba(15, 23, 42, 0.18) !important;
		overflow: hidden;
		background: #fff;
	}

	#editRowModal .modal-header {
		display: flex;
		align-items: center;
		justify-content: space-between;
		background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--sf-dt-border);
		padding: 16px 20px;
	}

	#editRowModal .modal-title {
		font-weight: 700;
		color: var(--sf-dt-text);
		font-size: 1.05rem;
		margin: 0;
	}

	#editRowModal .modal-header .close {
		margin: 0;
		padding: 0;
		opacity: 1;
		font-size: 1.4rem;
		line-height: 1;
		color: #64748b;
	}

	#editRowModal .modal-body {
		padding: 20px;
		background: #fff;
	}

	.sf-dt-page .sf-list-page-header-card .sf-page-head {
		margin: 0;
		width: auto !important;
		max-width: 100%;
	}

	.sf-dt-page .sf-list-page-header-card .sf-page-head__text {
		font-size: 15px !important;
		font-weight: 700 !important;
		color: #45464E !important;
	}

	.sf-dt-page .sf-list-page-table-card.m-portlet {
		border: none !important;
		box-shadow: none !important;
		background: transparent !important;
		margin: 0 !important;
	}

	.sf-dt-page .sf-flow-table-area {
		padding: 0 !important;
		background: transparent !important;
	}

	.sf-dt-page .sf-flow-table-area.is-loading {
		position: relative;
		min-height: 240px;
	}

	.sf-dt-page .sf-flow-table-area.is-loading::before {
		content: "";
		position: absolute;
		inset: 0;
		z-index: 4;
		border-radius: 14px;
		background: #fff;
		border: 1px solid var(--sf-dt-border);
		box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
	}

	.sf-dt-page .sf-flow-table-area.is-loading::after {
		content: "";
		position: absolute;
		top: 50%;
		left: 50%;
		z-index: 5;
		width: 36px;
		height: 36px;
		margin: -18px 0 0 -18px;
		border: 3px solid #e2e8f0;
		border-top-color: #5670F1;
		border-radius: 50%;
		animation: sf-dt-spin 0.8s linear infinite;
	}

	.sf-dt-page .sf-flow-table-area.is-loading:has(.sf-dt-table-panel)::before,
	.sf-dt-page .sf-flow-table-area.is-loading:has(.sf-dt-table-panel)::after {
		display: none !important;
	}

	.sf-dt-page .sf-flow-table-area.is-loading .sf-dt-table-panel {
		position: relative;
		min-height: 180px;
	}

	.sf-dt-page .sf-flow-table-area.is-loading .sf-dt-table-panel::before {
		content: "";
		position: absolute;
		inset: 0;
		z-index: 4;
		background: rgba(255, 255, 255, 0.85);
	}

	.sf-dt-page .sf-flow-table-area.is-loading .sf-dt-table-panel::after {
		content: "";
		position: absolute;
		top: 50%;
		left: 50%;
		z-index: 5;
		width: 36px;
		height: 36px;
		margin: -18px 0 0 -18px;
		border: 3px solid #e2e8f0;
		border-top-color: #5670F1;
		border-radius: 50%;
		animation: sf-dt-spin 0.8s linear infinite;
	}

	@keyframes sf-dt-spin {
		to { transform: rotate(360deg); }
	}

	.sf-dt-page .sf-flow-table-area.is-loading .sf-dt-footer,
	.sf-dt-page .sf-flow-table-area.is-loading .dataTables_processing,
	.sf-dt-page .dataTables_processing {
		opacity: 0 !important;
		visibility: hidden !important;
		pointer-events: none !important;
		display: none !important;
	}

	body.sf-dt-table-loading #loading_ajax {
		display: none !important;
		visibility: hidden !important;
		opacity: 0 !important;
	}

	.sf-dt-page .sf-flow-table-main {
		border: 1px solid var(--sf-dt-border) !important;
		border-radius: 14px !important;
		background: #fff !important;
		box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
		overflow: hidden !important;
	}

	.sf-dt-page .sf-flow-table-main > .d-flex {
		display: flex !important;
		justify-content: space-between !important;
		align-items: center !important;
		flex-wrap: wrap;
		gap: 12px;
		padding: 16px 16px 14px !important;
		border-bottom: 1px solid #eef2f7 !important;
		margin: 0 !important;
		position: relative;
		z-index: 6;
		background: #fff;
	}

	.sf-dt-page .sf-flow-toolbar-right {
		display: inline-flex !important;
		align-items: center;
		gap: 10px;
		margin-left: auto !important;
		order: 3;
		float: none !important;
	}

	.sf-dt-page .sf-flow-toolbar-right .dt-buttons,
	.sf-dt-page .sf-flow-toolbar-right .sf-flow-dt-buttons {
		float: none !important;
		position: static !important;
		right: auto !important;
		left: auto !important;
		margin: 0 !important;
		display: inline-flex !important;
		flex-wrap: wrap;
		gap: 8px;
	}

	.sf-dt-page #sample_1_filter,
	.sf-dt-page .dataTables_filter {
		display: none !important;
	}

	.sf-dt-page #sf_dt_search {
		box-sizing: border-box !important;
		width: 100% !important;
		min-width: 220px !important;
		height: 40px !important;
		padding: 0 16px 0 48px !important;
		margin: 0 !important;
		border: 1px solid #dbe3ee !important;
		border-radius: 10px !important;
		background-color: #fff !important;
		background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
		background-repeat: no-repeat !important;
		background-position: 16px center !important;
		background-size: 16px 16px !important;
		font-size: 14px !important;
		color: #1f2937 !important;
	}

	.sf-dt-page #sf_dt_search:focus {
		outline: none;
		border-color: #93c5fd !important;
		box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
	}

	.sf-dt-page .sf-flow-toolbar-right .dt-button,
	.sf-dt-page .sf-flow-toolbar-right .buttons-excel,
	.sf-dt-page .sf-flow-toolbar-right .btn-custom,
	.sf-dt-page .sf-flow-toolbar-right .btn-custom-2 {
		display: inline-flex !important;
		align-items: center;
		justify-content: center;
		gap: 8px;
		height: 40px !important;
		min-width: auto !important;
		width: auto !important;
		padding: 0 16px !important;
		margin: 0 !important;
		border: 1px solid #dbe3ee !important;
		border-radius: 10px !important;
		background: #fff !important;
		color: #475569 !important;
		font-size: 13px !important;
		font-weight: 700 !important;
		text-transform: uppercase !important;
		box-shadow: none !important;
	}

	.sf-dt-page .sf-flow-toolbar-right .dt-button:hover,
	.sf-dt-page .sf-flow-toolbar-right .buttons-excel:hover,
	.sf-dt-page .sf-flow-toolbar-right .btn-custom:hover,
	.sf-dt-page .sf-flow-toolbar-right .btn-custom-2:hover {
		background: #f8fafc !important;
		border-color: #cbd5e1 !important;
		color: #334155 !important;
	}

	.sf-dt-page .sf-dt-toolbar-filters {
		display: flex !important;
		align-items: center;
		flex-wrap: wrap;
		gap: 10px;
		margin: 0 !important;
		order: 2;
		flex: 1 1 auto;
		min-width: 0;
	}

	.sf-dt-page .sf-dt-toolbar-filters.hidden {
		display: none !important;
	}

	.sf-dt-page .sf-dt-toolbar-filters .sf-dt-field {
		margin: 0;
		min-width: 180px;
		max-width: 260px;
		flex: 0 1 240px;
	}

	.sf-dt-page .sf-dt-toolbar-filters .sf-dt-field .sf-dt-label {
		display: none;
	}

	.sf-dt-page .sf-dt-toolbar-filters .sf-dt-date {
		min-width: 220px;
		width: 100%;
	}

	.sf-dt-page .sf-dt-toolbar-filters .select2-container {
		width: 100% !important;
		min-width: 160px;
	}

	.sf-dt-page .sf-dt-toolbar-filters .sf-dt-actions {
		padding-bottom: 0;
	}

	.sf-dt-page #sample_1.table-bordered,
	.sf-dt-page #sample_1.table-bordered thead th,
	.sf-dt-page #sample_1.table-bordered tbody td,
	.sf-dt-page #sample_1.table-bordered tfoot th {
		border-left: none !important;
		border-right: none !important;
	}

	.sf-dt-page #sample_1 thead th,
	.sf-dt-page .dataTables_scrollHead thead th {
		background: #f8fafc !important;
		color: #475569 !important;
		border-top: none !important;
		border-bottom: 1px solid var(--sf-dt-border) !important;
		font-size: 12px !important;
		font-weight: 700 !important;
		letter-spacing: 0.04em;
		text-transform: uppercase !important;
		padding: 14px 16px !important;
		vertical-align: middle !important;
		white-space: nowrap;
	}

	.sf-dt-page .dataTable > thead {
		background: #f8fafc !important;
		color: #475569 !important;
	}

	.sf-dt-page .dataTables_scrollHead {
		background: #fff;
		overflow: hidden !important;
		position: static !important;
	}

	.sf-dt-page .dataTables_scrollHead table {
		margin-bottom: 0 !important;
	}

	.sf-dt-page .dataTables_scrollBody {
		border-bottom: none !important;
		overflow: auto;
		max-height: 500px;
	}

	.sf-dt-page .dataTables_scrollBody thead,
	.sf-dt-page .dataTables_scrollBody thead tr {
		visibility: hidden !important;
		height: 0 !important;
		line-height: 0 !important;
		max-height: 0 !important;
	}

	.sf-dt-page .dataTables_scrollBody thead th,
	.sf-dt-page .dataTables_scrollBody thead td,
	.sf-dt-page .dataTables_scrollBody #sample_1 thead th,
	.sf-dt-page .dataTables_scrollBody table.dataTable thead th {
		padding: 0 !important;
		margin: 0 !important;
		border: none !important;
		border-top: none !important;
		border-bottom: none !important;
		height: 0 !important;
		min-height: 0 !important;
		max-height: 0 !important;
		line-height: 0 !important;
		font-size: 0 !important;
		overflow: hidden !important;
		color: transparent !important;
		background: transparent !important;
	}

	.sf-dt-page #sample_1 tbody td {
		max-width: 500px;
		min-width: 100px;
		white-space: normal;
		vertical-align: middle !important;
		padding: 14px 16px !important;
		border-top: none !important;
		border-bottom: 1px solid #eef2f7 !important;
		color: #334155 !important;
		font-size: 14px;
		background: transparent !important;
	}

	.sf-dt-page #sample_1 tbody td.sf-dt-line-name,
	.sf-dt-page #sample_1 thead th.sf-dt-line-name,
	.sf-dt-page .dataTables_scrollHead thead th.sf-dt-line-name,
	.sf-dt-page .dataTables_scrollBody tbody td.sf-dt-line-name {
		white-space: nowrap !important;
		min-width: 160px !important;
		max-width: none !important;
	}

	.sf-dt-page #sample_1 tbody tr:hover td {
		background: #f8fafc !important;
	}

	.sf-dt-page #sample_1.display tbody tr > .sorting_1,
	.sf-dt-page #sample_1.display tbody tr > .sorting_2,
	.sf-dt-page #sample_1.display tbody tr > .sorting_3,
	.sf-dt-page #sample_1.display tbody tr.odd > .sorting_1,
	.sf-dt-page #sample_1.display tbody tr.even > .sorting_1,
	.sf-dt-page #sample_1.display tbody tr:hover > .sorting_1 {
		background-color: transparent !important;
		background: transparent !important;
	}

	.sf-dt-page #sample_1 tfoot th {
		background: #f8fafc !important;
		color: #1e293b !important;
		font-weight: 700 !important;
		font-size: 13px !important;
		padding: 14px 16px !important;
		border-top: 1px solid var(--sf-dt-border) !important;
		border-bottom: none !important;
	}

	.sf-dt-page .dataTables_wrapper {
		margin-top: 0 !important;
		gap: 18px !important;
		position: relative;
	}

	.sf-dt-page .sf-dt-footer .dataTables_paginate .paginate_button.current,
	.sf-dt-page .sf-dt-footer .dataTables_paginate .paginate_button.current:hover,
	.sf-dt-page .sf-dt-footer .dataTables_paginate .paginate_button.active,
	.sf-dt-page .sf-dt-footer .dataTables_paginate .paginate_button.active:hover {
		background: #5670F1 !important;
		border-color: #5670F1 !important;
		color: #fff !important;
	}

	.sf-dt-page .sf-dt-footer .dataTables_paginate .paginate_button.active > a,
	.sf-dt-page .sf-dt-footer .dataTables_paginate .paginate_button.current > a {
		color: #fff !important;
	}

	@media screen and (max-width: 1200px) {
		.sf-dt-page .sf-dt-filter-row {
			grid-template-columns: 1fr 1fr;
		}

		.sf-dt-page .sf-dt-actions {
			grid-column: 1 / -1;
			justify-content: flex-end;
		}
	}

	@media screen and (max-width: 700px) {
		.sf-dt-page .sf-dt-filter-row {
			grid-template-columns: 1fr;
		}

		.sf-dt-page .sf-flow-table-main > .d-flex {
			flex-direction: column;
			align-items: stretch !important;
		}

		.sf-dt-page .sf-flow-toolbar-right {
			margin-left: 0 !important;
			width: 100%;
			justify-content: flex-end;
		}

		.sf-dt-page .sf-dt-toolbar-filters {
			width: 100%;
		}

		.sf-dt-page .sf-dt-toolbar-filters .sf-dt-field {
			max-width: none;
			flex: 1 1 100%;
		}
	}
</style>
<div class="m-content sf-flow-page sf-dt-page">
	<div class="m-portlet m-portlet--mobile sf-list-page-header-card">
		<div class="m-portlet__head sf-list-page-head">
			<div class="m-portlet__head-caption">
				<div class="sf-list-page-head__inner">
					<div class="m-portlet__head-title">
						<h3 class="m-portlet__head-text sf-page-head">
							<span class="sf-page-head__icon">
								<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt="">
							</span>
							<span class="sf-page-head__text">BLDC Loss Production Report</span>
						</h3>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="m-portlet m-portlet--mobile rounded-12 sf-list-page-table-card">
		<div class="m-portlet__body pt-0 sf-flow-table-area is-loading">
			<?php $this->load->view("layout/flash_messages"); ?>
			<div class="hidden sf-dt-toolbar-filters date_filter datefilter">
				<div class="form-group sf-dt-field mb-0 sf-dt-search-field">
					<label class="sf-dt-label">Search</label>
					<input type="text" id="sf_dt_search" class="form-control" placeholder="Search" autocomplete="off" />
				</div>
				<div class="form-group sf-dt-field mb-0">
					<label class="sf-dt-label">Date</label>
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="<?=(!empty($search_data->formdate) && $search_data->formdate != '' ? date('d-m-Y',strtotime($search_data->formdate)) : '');?>" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="<?=(!empty($search_data) && $search_data->todate != '' ? date('d-m-Y',strtotime($search_data->todate)) : '');?>" />
					<div id="datepicker_todate" class="sf-dt-date">
						<i class="fa fa-calendar"></i>
						<span></span>
						<i class="fa fa-caret-down"></i>
					</div>
				</div>
				<div class="form-group sf-dt-field mb-0">
					<label class="sf-dt-label">Line</label>
					<select class="form-control m-input" id="line_id" name="line_id">
						<option value="">Select Line</option>
						<?php if(!empty($line_list)): ?>
							<?php foreach($line_list as $line): ?>
								<option value="<?= htmlspecialchars((string) $line->line_value, ENT_QUOTES, 'UTF-8'); ?>" <?= (!empty($search_data->line_id) && (string) $search_data->line_id === (string) $line->line_value ? 'selected' : ''); ?>><?= htmlspecialchars((string) $line->disp_name, ENT_QUOTES, 'UTF-8'); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>
				<div class="form-group sf-dt-field mb-0">
					<label class="sf-dt-label">Shift</label>
					<select class="form-control m-input" id="shift_id" name="shift_id">
						<option value="">Select Shift</option>
						<?php if(!empty($shift_list)): ?>
							<?php foreach($shift_list as $shift): ?>
								<option value="<?= htmlspecialchars((string) $shift->shift_value, ENT_QUOTES, 'UTF-8'); ?>" <?= (!empty($search_data->shift) && (string) $search_data->shift === (string) $shift->shift_value ? 'selected' : ''); ?>><?= htmlspecialchars((string) $shift->disp_name, ENT_QUOTES, 'UTF-8'); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>
				<div class="sf-dt-actions">
					<button type="button" class="btn default applydatefilter sf-dt-apply">Apply</button>
				</div>
			</div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>Sr No</th>
						<th>Production Date</th>
						<th>Shift</th>
						<th>Section</th>
						<th>Line Name</th>
						<th>Model</th>
						<th>Loss Start Time</th>
						<th>Loss End Time</th>
						<th>Total Loss Time</th>
						<th>Loss Category</th>
						<th>Loss Reason</th>
						<th>Department</th>
						<th>Remarks</th>
						<th>Action</th>
					</tr>
				</thead>
				<tfoot>
					<tr>
						<th>Total :</th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
						<th></th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
</div>

<div class="modal fade" id="editRowModal" tabindex="-1" role="dialog" aria-labelledby="editRowModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="editRowModalLabel">Edit Loss Details</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="loss_data_model_div"></div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer");?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss");?>
<?php $this->load->view("layout/image_preview"); ?>
<script type="text/javascript">
	function wrapSfDtDataTableFooter(tableSelector) {
		var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
		if (!$wrapper.length) {
			return;
		}

		var $scroll = $wrapper.children('.dataTables_scroll').first();
		if ($scroll.length && !$scroll.parent().hasClass('sf-dt-table-panel')) {
			$scroll.wrap('<div class="sf-dt-table-panel"></div>');
		}

		var $table = $wrapper.children(tableSelector).first();
		if ($table.length && !$table.parent().hasClass('sf-dt-table-panel')) {
			$table.wrap('<div class="sf-dt-table-panel"></div>');
		}

		var $main = $wrapper.children('.sf-flow-table-main').first();
		if (!$main.length) {
			$main = $('<div class="sf-flow-table-main"></div>');
			$wrapper.prepend($main);
		}

		$wrapper.children('.d-flex').appendTo($main);
		$wrapper.children('.sf-dt-table-panel').appendTo($main);

		var $footer = $wrapper.children('.sf-dt-footer').first();
		if (!$footer.length) {
			$footer = $('<div class="sf-dt-footer" aria-label="Table pagination"></div>');
			$wrapper.append($footer);
		}

		var $meta = $footer.children('.sf-dt-footer__meta').first();
		if (!$meta.length) {
			$meta = $('<div class="sf-dt-footer__meta"></div>');
			$footer.prepend($meta);
		}

		$wrapper.children('.dataTables_length').appendTo($meta);
		$wrapper.children('.dataTables_info').appendTo($meta);
		$wrapper.children('.dataTables_paginate').appendTo($footer);
	}

	function parseLossTimeToSeconds(timeStr) {
		if (timeStr == null || timeStr === '') {
			return 0;
		}
		var parts = String(timeStr).trim().split(':');
		if (parts.length < 3) {
			return 0;
		}
		var hours = parseInt(parts[0], 10) || 0;
		var minutes = parseInt(parts[1], 10) || 0;
		var seconds = parseFloat(parts[2]) || 0;
		return Math.round((hours * 3600) + (minutes * 60) + seconds);
	}

	function formatSecondsAsLossTime(totalSeconds) {
		totalSeconds = Math.round(Number(totalSeconds) || 0);
		if (totalSeconds < 0) {
			totalSeconds = 0;
		}
		var hours = Math.floor(totalSeconds / 3600);
		var minutes = Math.floor((totalSeconds % 3600) / 60);
		var seconds = totalSeconds % 60;
		return String(hours).padStart(2, '0') + ':' +
			String(minutes).padStart(2, '0') + ':' +
			String(seconds).padStart(2, '0');
	}

	function updateTotalLossTimeFooter(api, rows, columnIndex) {
		if (!api) {
			return;
		}
		var totalSeconds = 0;
		var i;
		var rowCount = rows && rows.length ? rows.length : 0;
		for (i = 0; i < rowCount; i++) {
			totalSeconds += parseLossTimeToSeconds(rows[i] ? rows[i].loss_time : '');
		}
		var html = formatSecondsAsLossTime(totalSeconds);
		$(api.column(columnIndex).footer()).html(html);
		$(api.table().container()).find('.dataTables_scrollFootInner tfoot tr:first th').eq(columnIndex).html(html);
	}

	function refreshTotalLossTimeFooter(tableSelector, columnIndex) {
		if (!$.fn.dataTable.isDataTable(tableSelector)) {
			return;
		}
		var api = $(tableSelector).DataTable();
		updateTotalLossTimeFooter(api, api.rows({ page: 'current' }).data(), columnIndex);
	}

	function initFilterSelect2($field, placeholder) {
		if (!$field.length) {
			return;
		}
		if ($field.hasClass('select2-hidden-accessible')) {
			$field.select2('destroy');
		}
		$field.select2({
			placeholder: placeholder,
			allowClear: true,
			width: '100%',
			dropdownParent: $('body')
		});
	}

	function initLineSelect2() {
		initFilterSelect2($('#line_id'), 'Select Line');
		initFilterSelect2($('#shift_id'), 'Select Shift');
	}

	function setupSfDtToolbar() {
		var $wrapper = $('#sample_1_wrapper');
		if (!$wrapper.length) {
			return;
		}

		var $toolbar = $wrapper.children('.sf-flow-table-main').find('> .d-flex').first();
		if (!$toolbar.length) {
			$toolbar = $wrapper.find('.d-flex').first();
		}
		if (!$toolbar.length) {
			return;
		}

		var $dateFilter = $('.date_filter').first();
		if ($toolbar.find('.date_filter').length && $toolbar.find('.sf-flow-toolbar-right').length) {
			$dateFilter.removeClass('hidden');
			return;
		}

		if ($('#line_id').hasClass('select2-hidden-accessible')) {
			$('#line_id').select2('destroy');
		}
		if ($('#shift_id').hasClass('select2-hidden-accessible')) {
			$('#shift_id').select2('destroy');
		}

		$dateFilter = $dateFilter.detach();
		var $btnContainer = $wrapper.find('div.dt-buttons').detach().addClass('sf-flow-dt-buttons');
		var $rightGroup = $('<div class="sf-flow-toolbar-right"></div>');
		$rightGroup.append($btnContainer);

		$toolbar.empty();
		$toolbar.append($dateFilter).append($rightGroup);

		$dateFilter.removeClass('hidden');
		initLineSelect2();
	}

	initLineSelect2();

	var fromDateVal = $('#fromdate').val();
	var toDateVal = $('#todate').val();
	var start = fromDateVal ? (fromDateVal.includes('-') ? moment(fromDateVal, 'DD-MM-YYYY') : moment(fromDateVal, 'MM/DD/YYYY')) : moment().subtract('days');
	var end = toDateVal ? (toDateVal.includes('-') ? moment(toDateVal, 'DD-MM-YYYY') : moment(toDateVal, 'MM/DD/YYYY')) : moment().set('hour', 23);
	var productionTable;

	function cb(start, end) {
		$('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
		$('#fromdate').attr('value', start.format('MM/DD/YYYY'));
		$('#todate').attr('value', end.format('MM/DD/YYYY'));
	}

	$('#datepicker_todate').daterangepicker({
		autoUpdateInput: false,
		startDate: start,
		endDate: end,
		alwaysShowCalendars: true,
		locale: {
			format: 'DD-MM-YYYY',
			cancelLabel: 'Clear'
		}
	}, cb);
	cb(start, end);

	$('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
	$('#fromdate').attr('value', start.format('MM/DD/YYYY'));
	$('#todate').attr('value', end.format('MM/DD/YYYY'));

	$(document).on('click', '.applydatefilter', function(e) {
		e.preventDefault();
		functionReportDrow();
	});

	var sfDtSearchTimer = null;
	$(document).off('input.sfDtSearch', '#sf_dt_search').on('input.sfDtSearch', '#sf_dt_search', function() {
		var searchVal = this.value;
		clearTimeout(sfDtSearchTimer);
		sfDtSearchTimer = setTimeout(function() {
			if (!$.fn.dataTable.isDataTable('#sample_1')) {
				return;
			}
			$('#sample_1').DataTable().search(searchVal).draw();
		}, 400);
	});

	$(document).on('click', '.edit-row', function(e) {
		e.preventDefault();
		var row_id = $(this).attr('rel');
		if (!row_id) {
			return;
		}

		$.ajax({
			type: 'GET',
			url: '<?= site_url('admin/things_connect/ThingsConnectReportController/getProductionLossData'); ?>',
			data: {
				row_id: row_id,
				loss_type: 2
			},
			success: function(response) {
				if (!response) {
					alert("Failed to load ticket details.");
					return;
				}

				$(".loss_data_model_div").html(response);

				var fromDateVal = $('#fromdate').val();
				var toDateVal = $('#todate').val();
				var lineIdVal = $('#line_id').val();
				var shiftVal = $('#shift_id').val();
				var $form = $(".loss_data_model_div").find('form');
				if ($form.length) {
					$form.attr('action', '<?= site_url('admin/bldc/loss/production/report/update'); ?>');
					$form.append('<input type="hidden" name="filter_fromdate" value="' + $('<div>').text(fromDateVal).html() + '">');
					$form.append('<input type="hidden" name="filter_todate" value="' + $('<div>').text(toDateVal).html() + '">');
					$form.append('<input type="hidden" name="filter_line_id" value="' + $('<div>').text(lineIdVal).html() + '">');
					$form.append('<input type="hidden" name="filter_shift" value="' + $('<div>').text(shiftVal).html() + '">');
				}

				$("#editRowModal").modal('toggle');
			}
		});
	});

	$(document).ready(function() {
		functionReportDrow();
	});

	function setSfDtTableLoading(isLoading) {
		var $area = $('.sf-dt-page .sf-flow-table-area');
		if (!$area.length) {
			return;
		}
		if (isLoading) {
			$area.addClass('is-loading');
			$('body').addClass('sf-dt-table-loading');
			$("#loading_ajax").hide();
		} else {
			$area.removeClass('is-loading');
			$('body').removeClass('sf-dt-table-loading');
			$("#loading_ajax").hide();
		}
	}

	$(document).ajaxStart(function () {
		if ($('.sf-dt-page .sf-flow-table-area').hasClass('is-loading')) {
			$("#loading_ajax").hide();
		}
	});

	$(document).ajaxSend(function () {
		if ($('.sf-dt-page .sf-flow-table-area').hasClass('is-loading')) {
			$("#loading_ajax").hide();
		}
	});

	$(document).on('preXhr.dt', '#sample_1', function() {
		setSfDtTableLoading(true);
	});

	$(document).on('xhr.dt', '#sample_1', function() {
		setSfDtTableLoading(false);
	});

	function functionReportDrow() {
		var csrf_name = '<?= $this->security->get_csrf_token_name(); ?>';
		var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
		var $tableArea = $('.sf-flow-table-area');

		setSfDtTableLoading(true);

		if ($.fn.DataTable.isDataTable('#sample_1')) {
			if ($('#line_id').hasClass('select2-hidden-accessible')) {
				$('#line_id').select2('destroy');
			}
			if ($('#shift_id').hasClass('select2-hidden-accessible')) {
				$('#shift_id').select2('destroy');
			}
			$tableArea.prepend($('.date_filter'));
			$('#sample_1').DataTable().clear().destroy();
		}

		productionTable = $('#sample_1').DataTable({
			order: [],
			dom: '<"d-flex justify-content-between align-items-center"B>rtlip',
			scrollY: '500px',
			scrollX: true,
			scrollCollapse: true,
			search: {
				search: $('#sf_dt_search').val() || ''
			},
			buttons: [
				{
					extend: 'excelHtml5',
					text: 'Excel',
					className: 'buttons-excel',
					titleAttr: 'Excel',
					footer: true,
					exportOptions: {
						columns: ':not(:last-child)'
					}
				},
			],
			language: {
				search: "",
				searchPlaceholder: "Search",
				lengthMenu: '_MENU_ items per page',
				info: '_START_ - _END_ of _TOTAL_ items',
				processing: ''
			},
			pageLength: 10,
			lengthMenu: [10, 50, 100, 200, 500],
			bSort: false,
			processing: true,
			serverSide: true,
			ordering: false,
			serverMethod: 'post',
			ajax: {
				url: site_url + 'admin/bldc/loss/production/report/filter',
				data: function(data) {
					data.line_id = $("#line_id").val() || '';
					data.shift = $("#shift_id").val() || '';
					data.fromdate = $('input[name="fromdate"]').val();
					data.todate = $('input[name="todate"]').val();
					data[csrf_name] = csrf_token;
				},
				beforeSend: function() {
					setSfDtTableLoading(true);
				},
				complete: function() {
					setSfDtTableLoading(false);
					if ($.fn.dataTable.isDataTable('#sample_1')) {
						$('#sample_1').DataTable().columns.adjust();
						refreshTotalLossTimeFooter('#sample_1', 8);
					}
				}
			},
			columns: [
				{
					data: null,
					orderable: false,
					searchable: false,
					render: function(data, type, row, meta) {
						return meta.row + meta.settings._iDisplayStart + 1;
					}
				},
				{ data: 'Production_date' },
				{ data: 'cus_shift' },
				{ data: 'section' },
				{
					data: 'line_name',
					className: 'sf-dt-line-name',
					createdCell: function(td) {
						td.style.setProperty('white-space', 'nowrap', 'important');
					}
				},
				{ data: 'model' },
				{ data: 'loss_start_time' },
				{ data: 'loss_end_time' },
				{ data: 'loss_time' },
				{ data: 'loss_category' },
				{ data: 'loss_reason' },
				{ data: 'department' },
				{ data: 'remarks' },
				{
					data: null,
					orderable: false,
					searchable: false,
					render: function(data, type, row) {
						var rowId = String(row.id == null ? '' : row.id).replace(/\D/g, '');
						if (!rowId) {
							return '';
						}
						return '<button type="button" class="btn btn-sm action_btn edit-row" rel="' + rowId + '" title="Edit"><i class="fa fa-edit"></i></button>';
					}
				}
			],
			footerCallback: function(row, data) {
				updateTotalLossTimeFooter(this.api(), data || [], 8);
			},
			initComplete: function() {
				wrapSfDtDataTableFooter('#sample_1');
				setupSfDtToolbar();
				setSfDtTableLoading(false);
				setTimeout(function() {
					wrapSfDtDataTableFooter('#sample_1');
					setupSfDtToolbar();
					if ($.fn.dataTable.isDataTable('#sample_1')) {
						$('#sample_1').DataTable().columns.adjust();
						refreshTotalLossTimeFooter('#sample_1', 8);
					}
				}, 50);
			},
			drawCallback: function() {
				wrapSfDtDataTableFooter('#sample_1');
				refreshTotalLossTimeFooter('#sample_1', 8);
				setSfDtTableLoading(false);
			}
		});
	}
</script>
