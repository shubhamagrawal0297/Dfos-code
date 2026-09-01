<!-- @mitesh@09012026#secondaryformtabularview -->
<?php $this->load->view("layout/header"); ?>
<script>document.body.classList.add('activity-page-ui', 'ttm-page-ui');</script>
<?php
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');

$filterBtnClass = 'active';
$isPending = true;
$isCompleted = false;
if (isset($_GET['filter_status']) && (string) $_GET['filter_status'] === '2') {
    $isPending = false;
    $isCompleted = true;
}
?>
<style>
    a:hover { text-decoration: none; }
	pre {
        font-family: inherit;
		font-size: inherit;
		color: inherit;
		margin-bottom: 0;
    }
	strong, b { color: #000000bd; }

    /* ── Filter bar (parity with auditedforms-table-view) ── */
    .filter-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
        width: 100%;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }
    .view-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        padding: 0;
        cursor: pointer;
        transition: all 0.18s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        flex-shrink: 0;
        margin-right: auto;
        text-decoration: none;
    }
    .view-toggle-btn:hover {
        background: #F9FAFB;
        border-color: #9CA3AF;
        box-shadow: 0 2px 5px rgba(0,0,0,0.09);
        text-decoration: none;
    }
    .view-toggle-btn img {
        width: 22px;
        height: 22px;
        object-fit: contain;
        display: block;
    }
    .status-filter-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .status-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 18px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        color: #6B7280;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        white-space: nowrap;
        line-height: 1;
    }
    .status-filter-btn:hover:not(.active):not(.filter-btn-selected) {
        background: #F9FAFB;
        border-color: #D1D5DB;
        color: #374151;
        box-shadow: 0 2px 4px rgba(0,0,0,0.07);
    }
    .status-filter-btn.active,
    .status-filter-btn.filter-btn-selected {
        background: #EEF2FF;
        border-color: #818CF8;
        color: #1E40AF;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(79,70,229,0.14);
    }
    .filter-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }
    .status-filter-btn.pending {
        border-color: #FDE68A;
        color: #92400E;
    }
    .status-filter-btn.pending .filter-dot { background: #F59E0B; }
    .status-filter-btn.pending:hover:not(.active):not(.filter-btn-selected) {
        background: #FFFBEB;
        border-color: #FCD34D;
    }
    .status-filter-btn.pending.active,
    .status-filter-btn.pending.filter-btn-selected {
        background: #FEF3C7;
        border-color: #F59E0B;
        color: #92400E;
        box-shadow: 0 1px 4px rgba(245,158,11,0.20);
    }
    .status-filter-btn.pending.active .filter-dot,
    .status-filter-btn.pending.filter-btn-selected .filter-dot { background: #D97706; }
    .status-filter-btn.completed {
        border-color: #A7F3D0;
        color: #065F46;
    }
    .status-filter-btn.completed .filter-dot { background: #10B981; }
    .status-filter-btn.completed:hover:not(.active):not(.filter-btn-selected) {
        background: #ECFDF5;
        border-color: #6EE7B7;
    }
    .status-filter-btn.completed.active,
    .status-filter-btn.completed.filter-btn-selected {
        background: #D1FAE5;
        border-color: #10B981;
        color: #065F46;
        box-shadow: 0 1px 4px rgba(16,185,129,0.18);
    }
    .status-filter-btn.completed.active .filter-dot,
    .status-filter-btn.completed.filter-btn-selected .filter-dot { background: #059669; }
    .filter-bar-divider {
        width: 1px;
        height: 28px;
        background: #E5E7EB;
        margin: 0 4px;
        flex-shrink: 0;
    }
    .filter-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0 18px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        color: #374151;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.18s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        white-space: nowrap;
        line-height: 1;
    }
    .filter-action-btn:hover {
        background: #F9FAFB;
        border-color: #9CA3AF;
        color: #111827;
        box-shadow: 0 2px 5px rgba(0,0,0,0.09);
    }
    .clear-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 16px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #FCA5A5;
        background: #FEF2F2;
        color: #DC2626;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .clear-filter-btn:hover {
        background: #FEE2E2;
        border-color: #F87171;
        color: #B91C1C;
        box-shadow: 0 2px 6px rgba(220,38,38,0.12);
        text-decoration: none;
    }
    .clear-filter-btn svg { flex-shrink: 0; }

    .m-body .m-content.activity-page-content {
        padding: 24px 24px 20px;
    }
    .m-portlet.activity-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 0;
        --activity-gutter-x: 32px;
    }
    .m-portlet.activity-portlet > .m-portlet__head.activity-page-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 32px var(--activity-gutter-x) 22px !important;
        border-bottom: 1px solid #E9EAEC;
        width: 100%;
        overflow: visible;
    }
    .m-portlet.activity-portlet > .m-portlet__head.activity-page-head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
        vertical-align: initial;
    }
    .m-portlet.activity-portlet > .m-portlet__body {
        padding: 28px var(--activity-gutter-x) 32px !important;
    }
    .m-portlet.activity-portlet > .m-portlet__body > .row {
        margin-left: 0;
        margin-right: 0;
    }
    .activity-page-header {
        width: 100%;
        display: grid;
        grid-template-columns: max-content minmax(0, 1fr);
        column-gap: 20px;
        row-gap: 14px;
        align-items: center;
    }
    .activity-page-header__top {
        display: contents;
    }
    .activity-page-header__intro {
        grid-column: 1;
        grid-row: 1;
        min-width: 0;
        align-self: center;
        padding-bottom: 14px;
        border-bottom: 1px solid #F1F5F9;
    }
    .activity-page-header__title {
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        margin: 0 0 4px;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .activity-page-header__subtitle {
        font-size: 13px;
        font-weight: 400;
        color: #64748B;
        margin: 0;
        line-height: 1.45;
    }
    .activity-page-header__tools.filter-bar {
        grid-column: 2;
        grid-row: 1;
        margin-bottom: 0;
        width: 100%;
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        align-self: center;
        padding-bottom: 14px;
        border-bottom: 1px solid #F1F5F9;
        flex-wrap: wrap;
    }
    .activity-page-header__tools-end {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        min-width: 0;
        width: 100%;
    }
    .activity-page-header__tools-end .view-toggle-btn {
        margin-right: 0;
    }
    /* @mitesh@20072026#TTM_Search - Match card-view: search inline before Pending/Completed, tabs below */
    .activity-page-header__tools.filter-bar {
        flex-wrap: nowrap;
    }
    .activity-page-header__tools-end {
        flex-wrap: nowrap;
    }
    .activity-page-header__tools-end .activity-page-header__search-col {
        display: flex;
        align-items: center;
        flex: 1 1 auto;
        min-width: 240px;
        max-width: 420px;
        width: 320px;
        order: 0;
    }
    .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.has-value),
    .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.is-searched) {
        min-width: 360px;
        max-width: 520px;
        width: 460px;
        flex: 1 1 420px;
    }
    .activity-page-header__tools-end .status-filter-group,
    .activity-page-header__tools-end .filter-action-btn,
    .activity-page-header__tools-end .clear-filter-btn,
    .activity-page-header__tools-end .view-toggle-btn,
    .activity-page-header__tools-end .filter-bar-divider {
        flex: 0 0 auto;
    }
    .activity-page-header__bottom .ttm-tab-group {
        grid-column: 1 / -1;
        grid-row: 2;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        align-self: stretch;
    }

    @media (max-width: 1199px) {
        .activity-page-header {
            grid-template-columns: 1fr;
        }
        .activity-page-header__intro {
            grid-column: 1;
            grid-row: 1;
        }
        .activity-page-header__tools.filter-bar {
            grid-column: 1;
            grid-row: 2;
            width: 100%;
            justify-content: flex-start;
            flex-wrap: nowrap;
        }
        .activity-page-header__tools-end {
            justify-content: flex-start;
            flex-wrap: nowrap;
        }
        .activity-page-header__tools-end .activity-page-header__search-col {
            max-width: 360px;
            width: 280px;
            min-width: 200px;
            flex: 1 1 240px;
            order: 0;
        }
        .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.has-value),
        .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.is-searched) {
            min-width: 280px;
            max-width: 420px;
            width: 340px;
            flex: 1 1 300px;
        }
        .activity-page-header__bottom .ttm-tab-group {
            grid-column: 1 / -1;
            grid-row: 3;
        }
    }

    @media (max-width: 767px) {
        .m-portlet.activity-portlet {
            --activity-gutter-x: 16px;
        }
        .m-portlet.activity-portlet > .m-portlet__head.activity-page-head {
            padding-top: 20px !important;
            padding-bottom: 16px !important;
        }
        .activity-page-header {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        .activity-page-header__top {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }
        .activity-page-header__intro,
        .activity-page-header__tools.filter-bar {
            width: 100%;
            padding-bottom: 12px;
            border-bottom: 1px solid #F1F5F9;
        }
        .activity-page-header__tools.filter-bar {
            justify-content: flex-start;
            align-items: flex-start;
        }
        .activity-page-header__tools.filter-bar {
            flex-wrap: wrap;
        }
        .activity-page-header__tools-end {
            justify-content: flex-start;
            flex-wrap: wrap;
            width: 100%;
        }
        /* @mitesh@20072026#TTM_Search - Mobile: keep search full-width after Search/Clear appear */
        .activity-page-header__tools-end .activity-page-header__search-col,
        .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.has-value),
        .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.is-searched) {
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            flex: 1 1 100% !important;
            order: 0;
        }
        .activity-page-header__tools-end .status-filter-group {
            flex: 1 1 100%;
            width: 100%;
            min-width: 0;
        }
        .activity-page-header__tools-end .filter-bar-divider {
            display: none;
        }
        .activity-page-header__title {
            font-size: 20px;
        }
    }

    /* ── Data table (parity with auditedforms-table-view) ── */
    .table-container {
        overflow-y: auto;
        height: 70vh;
        position: relative;
        width: 100%;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #E9EAEC;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
    }
    .activity-table {
        margin-bottom: 0;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .activity-table thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #F9FAFB;
        font-size: 11px;
        font-weight: 700;
        text-transform: none;
        letter-spacing: normal;
        color: #6B7280;
        padding: 13px 16px;
        border: none;
        border-bottom: 1px solid #E5E7EB;
        white-space: nowrap;
        box-shadow: 0 1px 0 #E5E7EB;
    }
    .activity-table tbody td {
        padding: 14px 16px;
        font-size: 13px;
        font-weight: 400;
        color: #374151;
        line-height: 1.5;
        border: none;
        border-bottom: 1px solid #F3F4F6;
        vertical-align: top !important;
        max-width: 400px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .activity-table tbody td:nth-child(4),
    .activity-table tbody td:nth-child(6),
    .activity-table tbody td:nth-child(7) {
        white-space: normal;
        max-width: 320px;
    }
    .activity-table tbody td.td-form-name {
        white-space: normal;
        overflow: visible;
        text-overflow: unset;
        max-width: 200px;
        min-width: 0;
        word-break: break-word;
        overflow-wrap: anywhere;
        line-height: 1.45;
    }
    .activity-table tbody td.td-form-name a {
        display: block;
        color: #1E6BAD;
        font-weight: 600;
        text-decoration: none;
    }
    .activity-table tbody td.td-form-name a:hover {
        color: #145591;
        text-decoration: none;
    }
    .activity-table .tbl-form-name-text {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        overflow: hidden;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    .activity-table .tbl-form-name-text b {
        display: inline;
        font-weight: 600;
    }
    .activity-table tbody td.td-audit-details,
    .activity-table tbody td.td-answer-col {
        vertical-align: top !important;
    }
    .activity-table .tbl-cell-stack {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 12px;
    }
    .activity-table .tbl-qr-link {
        flex-shrink: 0;
        line-height: 0;
    }
    .activity-table .tbl-meta-stack {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        width: 100%;
    }
    .activity-table .tbl-meta-item {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
        width: 100%;
    }
    .activity-table .meta-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #9CA3AF;
        line-height: 1.3;
    }
    .activity-table .meta-value {
        font-size: 13px;
        font-weight: 500;
        color: #1F2937;
        line-height: 1.45;
        word-break: break-word;
    }
    .activity-table tbody tr.row-custom-color .meta-label {
        color: rgba(0, 0, 0, 0.52);
    }
    .activity-table tbody tr.row-custom-color .meta-value {
        color: #111827;
    }
    .activity-table tbody tr.row-custom-color strong,
    .activity-table tbody tr.row-custom-color b {
        color: inherit;
    }
    .activity-table tbody tr.row-cate-pass td {
        background-color: #F0FDF4 !important;
    }
    .activity-table tbody tr.row-cate-fail td {
        background-color: #FEF2F2 !important;
    }
    .activity-table tbody tr.row-custom-color td:first-child {
        box-shadow: inset 4px 0 0 var(--row-accent-color, #10B981);
    }
    .activity-table tbody tr:not(.row-custom-color):hover td {
        background: #FAFBFC;
    }
    .activity-table tbody tr.row-custom-color:hover td {
        background-color: inherit;
    }
    .activity-table tbody tr.row-cate-pass:hover td {
        background-color: #ECFDF5 !important;
    }
    .activity-table tbody tr.row-cate-fail:hover td {
        background-color: #FEE2E2 !important;
    }
    .activity-table tbody tr:last-child td {
        border-bottom: none;
    }
    .activity-table tbody td a:not(.btn) {
        color: #1E6BAD;
        font-weight: 600;
    }
    .activity-table tbody td a:not(.btn):hover {
        color: #145591;
    }
    .activity-table b.pending {
        border-radius: 3px;
        border-top: none !important;
        border-bottom: 3px solid #F59E0B;
        padding-bottom: 2px;
        display: inline-block;
    }
    .activity-table b.completed {
        border-radius: 3px;
        border-top: none !important;
        border-bottom: 3px solid #10B981;
        padding-bottom: 2px;
        display: inline-block;
    }
    .activity-table .ttm-next-secondary-form-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid rgba(245, 158, 11, 0.32);
        background: rgba(254, 243, 199, 0.45);
        color: #92400E !important;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1.4;
        text-decoration: none;
        white-space: normal;
        max-width: 100%;
        transition: background 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }
    .activity-table tbody td a.ttm-next-secondary-form-link:hover {
        background: rgba(254, 243, 199, 0.72);
        border-color: rgba(245, 158, 11, 0.48);
        color: #92400E !important;
        text-decoration: none;
        box-shadow: 0 1px 3px rgba(245, 158, 11, 0.12);
    }
    .activity-table .ttm-next-secondary-form-link b {
        color: inherit;
        font-weight: 700;
    }
    .activity-table tbody tr.row-custom-color .ttm-next-secondary-form-link {
        color: #92400E;
    }
    #scrollSentinel { height: 1px; }
    .dt-more-container { display: none !important; }

    @keyframes shimmer-sweep {
        0%   { background-position: -200% 0; }
        100% { background-position:  200% 0; }
    }
    .sh {
        border-radius: 6px;
        background: linear-gradient(90deg, #F3F4F6 25%, #EAEBEE 50%, #F3F4F6 75%);
        background-size: 200% 100%;
        animation: shimmer-sweep 1.4s ease-in-out infinite;
    }
    .shimmer-table-row td {
        padding: 14px 16px;
        border-bottom: 1px solid #F3F4F6;
    }
    .sh-cell { height: 14px; border-radius: 4px; }
    .sh-cell--sm  { width: 48px; }
    .sh-cell--md  { width: 120px; }
    .sh-cell--lg  { width: 180px; }

    @media (max-width: 767px) {
        .table-container {
            height: auto;
            max-height: 70vh;
        }
    }
</style>
<div class="m-content activity-page-content">
<?php $this->load->view('layout/flash_messages'); ?>
	<div class="m-portlet m-portlet--mobile activity-portlet">
		<div class="m-portlet__head activity-page-head">
			<div class="m-portlet__head-caption">
				<div class="activity-page-header">
					<div class="activity-page-header__top">
						<div class="activity-page-header__intro">
							<h1 class="activity-page-header__title">Task To Me</h1>
							<p class="activity-page-header__subtitle">Complete assigned secondary form tasks</p>
						</div>
						<div class="filter-bar activity-page-header__tools">

					<div class="activity-page-header__tools-end">
					<?php /* @mitesh@20072026#TTM_Search - Quick search before view toggle / status filters */ ?>
					<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_quick_search'); ?>
					<a id="switchToTabularView" title="Switch to Normal View" href="<?= site_url('admin/web/formviaform/tasktome/secondary-form-list?is_uiSwitch=1') ?>" class="view-toggle-btn">
						<img src="<?= site_url('assets/icons/card_view.png'); ?>" alt="Switch to Card View">
					</a>
					<div class="status-filter-group">
						<button type="button" data-value="1" class="filter-btn status-filter-btn pending <?= $isPending ? $filterBtnClass : '' ?>">
							<span class="filter-dot"></span> Pending
						</button>
						<button type="button" data-value="2" class="filter-btn status-filter-btn completed <?= $isCompleted ? $filterBtnClass : '' ?>">
							<span class="filter-dot"></span> Completed
						</button>
					</div>
					<span class="filter-bar-divider" aria-hidden="true"></span>
					<button type="button" class="filter-action-btn" data-toggle="modal" data-target="#exampleModal" id="filterBtn">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
							<polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
						</svg>
						Filter
					</button>
					<a href="<?= site_url('admin/web/formviaform/tasktome/secondary-form-list-table-view') ?>" type="button" class="clear-filter-btn" id="clear_filter" style="display: none;">
						<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
							<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
						</svg>
						Clear Filter
					</a>
					</div>

						</div>
					</div>
					<?php $this->load->view("form_via_form/webaudit/tasktome/task_to_me_header", ['activebtn' => $activebtn]); ?>
				</div>
			</div>
		</div>
        <div class="m-portlet__body">
			<div class="row p-0 secondary_form_list" style="width:100%">
				<?php
					//@mitesh@27062024-Common view for secondary form list in case of normal page load and after appluing ajax call
					$this->load->view('form_via_form/webaudit/tasktome/task_to_me_secondary_form_data_table_view',[
						'secondary_form_list' => $secondary_form_list,
						'dynamic_labels' => $dynamic_labels,
						'filter_status' => $filter_status ?? 1,
						'showNextSecondaryFormColumn' => $showNextSecondaryFormColumn ?? false,
						'nextSecondaryFormColumnLabel' => $nextSecondaryFormColumnLabel ?? '',
					]);
				?>
			</div>
			<div class="dt-more-container mt-2">
				<button class="loadMore btn btn-primary" style="display:none;" rel="<?= (int) $offset ?>"></button>
			</div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>

<!-- Filter Modal -->
 <!-- @mitesh@28042025#filter_btn_ttm - Add modal view below footer  -->
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal', [
    'showAnserFilter' => true,
    'showResourceFilter' => true,
    'showLineFilter' => $showLineFilter ?? false,
    'lineFilterLabel' => $lineFilterLabel ?? '',
    'showAuditDateFilter' => $showAuditDateFilter ?? false,
    'auditDateFilterLabel' => $auditDateFilterLabel ?? '',
    'dynamic_labels' => $dynamic_labels,
]); ?>
<!-- /.Filter Modal -->

<?php /* @mitesh@20072026#TTM_Search - Quick search scripts */ ?>
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_quick_search_scripts'); ?>

<script>
	$(function(){
		<?php
		if(isset($_GET['clearfilter']) && $_GET['clearfilter'] == 1)
		{
			?>
			$('#clear_filter').css('display', 'inline-flex');
			<?php
		}
		?>
	});

	$(document).on('click', '.status-filter-btn', function() {
		$('.status-filter-btn').removeClass('active');
		$(this).addClass('active');
	});

	var dynamicLabel = JSON.parse('<?=json_encode($dynamic_labels); ?>');
	function searchFilter(){
		var filter_search = $('.search_filter').val();
		if(filter_search != undefined || filter_search != ''){
			var offset = 0;
		}
		$('.loadMore').attr('rel',0);
		formList();
	}

	var showNextSecondaryFormColumn = <?= json_encode(!empty($showNextSecondaryFormColumn)) ?>;
	function _shimmerRowHTML() {
		var row = '<tr class="shimmer-table-row">'
			+ '<td><div class="sh sh-cell sh-cell--lg"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--sm"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--md"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--lg"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--md"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--lg"></div></td>';
		if (showNextSecondaryFormColumn) {
			row += '<td><div class="sh sh-cell sh-cell--md"></div></td>';
		}
		return row + '</tr>';
	}
	function showShimmer(count) {
		var tbody = document.querySelector('.activity_list_data');
		if (!tbody) return;
		var html = '';
		for (var i = 0; i < count; i++) { html += _shimmerRowHTML(); }
		tbody.insertAdjacentHTML('beforeend', html);
	}
	function removeShimmers() {
		document.querySelectorAll('.shimmer-table-row').forEach(function(el){ el.remove(); });
	}

	var isLoading = false;
	var hasMoreData = <?= json_encode((bool) $is_more_data) ?>;
	var xhr;
	function formList(){
		if (isLoading) return;
		if (xhr && xhr.readyState !== 4) {
			xhr.abort();
		}
		var filter_status = $('.search_filter').val();
		var offset = $('.loadMore').attr('rel');
		if(offset == 0){
			var tbody = document.querySelector('.activity_list_data');
			if (tbody) tbody.innerHTML = '';
		}

		isLoading = true;
		showShimmer(offset == 0 ? 4 : 2);

		var formDataArray = $('#filter').serializeArray();
		var formDataObject = {};
		$.each(formDataArray, function(index, item) {
			if (item.name === 'clearfilter') {
				return;
			}
            formDataObject[item.name] = item.value;
        });

		//@mitesh@20072026#TTM_Search - Pass listing quick search with table-view AJAX filter
		var generalSearch = typeof getTtmGeneralSearchForRequest === 'function'
			? getTtmGeneralSearchForRequest()
			: (typeof getActivityGeneralSearchValue === 'function' ? getActivityGeneralSearchValue() : '');

		var queryString = $.param(formDataObject);
		if (typeof appendGeneralSearchToUrl === 'function') {
			queryString = appendGeneralSearchToUrl(queryString, generalSearch);
		} else if (generalSearch) {
			//@mitesh@20072026#TTM_Search - Keep general_search in URL separately from modal filter
			queryString += (queryString ? '&' : '') + 'general_search=' + encodeURIComponent(generalSearch);
		}
		var hasModalFilter = false;
		if (typeof hasActivityModalFilterFields === 'function' && typeof getActivityFilledFilterFields === 'function') {
			hasModalFilter = hasActivityModalFilterFields(getActivityFilledFilterFields(formDataArray));
		} else {
			['checksheet_name','ticket_no','main_answer','auditor_name','resource_name','unique_no','area','line','audit_from_date','audit_to_date'].forEach(function(k) {
				if (formDataObject[k]) hasModalFilter = true;
			});
		}
		if (hasModalFilter) {
			queryString += (queryString ? '&' : '') + 'clearfilter=1';
		}
		var newUrl = window.location.origin + window.location.pathname + (queryString ? '?' + queryString : '');
		window.history.pushState({ path: newUrl }, '', newUrl);
		if (typeof syncActivityQuickSearchActions === 'function') {
			syncActivityQuickSearchActions();
		}

		var postData = {
			offset: offset,
			filter: formDataObject,
			general_search: generalSearch,
			newUrl: newUrl,
			tableView: 1
		};
		if (typeof withTtmCsrfToken === 'function') {
			postData = withTtmCsrfToken(postData);
		}

		xhr =  $.ajax({
			type: 'POST',
			global: false,
			url: site_url+'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/secondaryFormTaskListFilter',
			data: postData,
			success:function(data){
				removeShimmers();
				data = JSON.parse(data);
				if(data.status == 'success')
				{
					$(".secondary_form_list").show();
					makeFilterBtnActive();
					if(!$('.activity_list_data').length)
					{
						window.location.reload();
					}
					var tbody = document.querySelector('.activity_list_data');
					if (tbody) {
						tbody.insertAdjacentHTML('beforeend', data.view);
					}
					$('.loadMore').attr('rel',data.offset);
					hasMoreData = !!data.is_more_data;

					if(formDataObject)
					{
						$('#clear_filter').css('display', 'inline-flex');
					}

					hideClearButton(formDataArray);
				}
				else
				{
					$(".secondary_form_list").show();
				}
				isLoading = false;
				$('#exampleModal').modal('hide');
			},
			error: function() {
				removeShimmers();
				isLoading = false;
			}
		});

	}

	$(function(){
		var sentinel = document.getElementById('scrollSentinel');
		if (!sentinel || !window.IntersectionObserver) return;

		var scrollRoot = document.querySelector('.table-container');
		var observerOptions = { rootMargin: '200px 0px' };
		if (scrollRoot) {
			observerOptions.root = scrollRoot;
		}

		var observer = new IntersectionObserver(function(entries) {
			entries.forEach(function(entry) {
				if (entry.isIntersecting && hasMoreData && !isLoading) {
					formList();
				}
			});
		}, observerOptions);

		observer.observe(sentinel);
	});

	window.addEventListener('pageshow', function() {
		if (event.persisted || (window.performance && window.performance.navigation.type == 2)) {
            var filter_status = $('.search_filter').val();
            if(filter_status == 2){
                searchFilter();
				$('.search_filter').val(filter_status).trigger('change');
            }
        }
	});

	// $('.search_filter').select2({
	// 	minimumResultsForSearch: Infinity
	// });
</script>

<script>
document.getElementById('switchToTabularView').addEventListener('click', function (e) {
    const baseUrl = this.getAttribute('href');
    const queryString = window.location.search; // gets latest query string
	queryString = ""; //@kiran@11022026#tableviewuisession
    if (queryString) {
        e.preventDefault();
        window.location.href = baseUrl + queryString;
    }
});
</script>

<?php
//@mitesh@10062025#Activity_List_Image_Preview
$this->load->view("layout/image_preview");
?>