<!-- #@mitesh@07102025#ActivityScreenTableView -->
<?php $this->load->view("layout/header"); ?>
<style>
    a:hover { text-decoration: none; }
	pre {
        font-family: inherit;
		font-size: inherit;
		color: inherit;
		margin-bottom: 0;
    }
	strong, b { color: #000000bd; }

    /* ── Filter bar (matches card view) ── */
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
    }
    .status-filter-btn:focus,
    .status-filter-btn:focus-visible {
        outline: none;
    }
    .status-filter-btn:hover:not(.active) {
        background: #F9FAFB;
        border-color: #D1D5DB;
        color: #374151;
        box-shadow: 0 2px 4px rgba(0,0,0,0.07);
    }
    .status-filter-btn.active,
    .status-filter-btn.filter-btn-selected {
        background: #EEF2FF;
        border: 1.5px solid #818CF8;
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
        border: 1.5px solid #F59E0B;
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
        border: 1.5px solid #10B981;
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

    /* ── Activity portlet — unified gutters (override global m-portlet padding) ── */
    .m-portlet.activity-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 0;
        --activity-gutter-x: 32px;
        --activity-col-gutter: 15px;
    }
    .m-portlet.activity-portlet > .m-portlet__head.activity-page-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 32px var(--activity-gutter-x) 22px !important;
        border-bottom: 1px solid #E9EAEC;
        width: 100%;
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
    }
    .activity-page-header__tools-end {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        min-width: 0;
    }
    .activity-page-header__tools-end .view-toggle-btn {
        margin-right: 0;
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
            column-gap: 0;
        }
        .activity-page-header__top {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }
        .activity-page-header__intro {
            grid-column: auto;
            grid-row: auto;
            width: 100%;
            padding-bottom: 12px;
            border-bottom: 1px solid #F1F5F9;
        }
        .activity-page-header__tools.filter-bar {
            grid-column: auto;
            grid-row: auto;
            width: 100%;
            justify-content: flex-start;
            align-items: flex-start;
            flex-wrap: wrap;
            padding-bottom: 12px;
            border-bottom: 1px solid #F1F5F9;
        }
        .activity-page-header__tools-end {
            justify-content: flex-start;
            align-items: flex-start;
            flex-wrap: wrap;
            width: 100%;
            gap: 8px;
        }
        .activity-page-header__tools-end .filter-bar-divider {
            display: none;
        }
        .activity-page-header__tools-end .filter-action-btn,
        .activity-page-header__tools-end .clear-filter-btn {
            flex: 0 0 auto;
            width: auto;
            max-width: none;
            margin-left: 0 !important;
            justify-content: center;
            align-self: flex-start;
        }
        .activity-page-header__tools-end .clear-filter-btn {
            margin-left: 0;
        }
        .activity-page-header__title {
            font-size: 20px;
        }
        .table-container {
            height: auto;
            max-height: 70vh;
        }
    }

    /* ── Data table ── */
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
        vertical-align: top;
        max-width: 400px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .activity-table tbody td:nth-child(5),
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
    .activity-table tbody td.td-answer-col,
    .activity-table tbody td.td-actions {
        vertical-align: top;
    }

    /* Cell stacks — matches card view meta layout */
    .tbl-cell-stack {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 12px;
    }
    .tbl-qr-link {
        flex-shrink: 0;
        line-height: 0;
    }
    .tbl-meta-stack {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        width: 100%;
    }
    .tbl-meta-item {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
        width: 100%;
    }
    .tbl-meta-item--answer {
        margin-bottom: 8px;
    }
    .tbl-meta-item--answer:last-child {
        margin-bottom: 0;
    }
    .activity-table .meta-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #9CA3AF;
        text-transform: none;
        letter-spacing: normal;
        line-height: 1.3;
    }
    .activity-table .meta-value {
        font-size: 13px;
        font-weight: 500;
        color: #1F2937;
        line-height: 1.45;
        word-break: break-word;
    }
    .activity-table .meta-value.mono {
        font-family: 'SF Mono', 'Fira Code', 'Courier New', monospace;
        font-size: 12.5px;
        color: #374151;
        letter-spacing: 0.02em;
    }
    .activity-table .meta-value pre {
        margin: 0;
        padding: 0;
        background: transparent;
        border: none;
        font-family: inherit;
        font-size: inherit;
        color: inherit;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .tbl-image-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding-top: 2px;
    }
    .tbl-action-group {
        display: inline-flex;
        align-items: flex-start;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .activity-table tbody tr.row-custom-color .meta-label {
        color: rgba(0, 0, 0, 0.52);
    }
    .activity-table tbody tr.row-custom-color .meta-value,
    .activity-table tbody tr.row-custom-color .meta-value.mono {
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
    .activity-table tbody td.text-center {
        white-space: nowrap;
        max-width: none;
    }
    .activity-table tbody td a:not(.btn) {
        color: #1E6BAD;
        font-weight: 600;
    }
    .activity-table tbody td a:not(.btn):hover {
        color: #145591;
    }
    .activity-table tbody td.td-status {
        white-space: nowrap;
        max-width: none;
        width: 1%;
    }
    .activity-table .tbl-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.02em;
        white-space: nowrap;
        line-height: 1.35;
    }
    .activity-table .tbl-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }
    .activity-table .tbl-status-badge.badge-pending {
        background: #FEF3C7;
        color: #92400E;
    }
    .activity-table .tbl-status-badge.badge-pending .tbl-status-dot {
        background: #F59E0B;
    }
    .activity-table .tbl-status-badge.badge-completed {
        background: #D1FAE5;
        color: #065F46;
    }
    .activity-table .tbl-status-badge.badge-completed .tbl-status-dot {
        background: #10B981;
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

    /* Row action buttons */
    .activity-table .btn.btn-sm {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1;
        transition: all 0.18s ease;
        box-shadow: none;
    }
    .activity-table .btn.btn-sm.btn-primary {
        background: #EBF3FB;
        border: 1.5px solid #90BCE8;
        color: #1E6BAD;
    }
    .activity-table .btn.btn-sm.btn-primary:hover {
        background: #D6E9F8;
        border-color: #1E6BAD;
        color: #145591;
        box-shadow: 0 2px 6px rgba(30,107,173,0.16);
    }
    .activity-table .btn.btn-sm.btn-danger {
        background: #FEF2F2;
        border: 1.5px solid #FCA5A5;
        color: #B91C1C;
    }
    .activity-table .btn.btn-sm.btn-danger:hover {
        background: #FEE2E2;
        border-color: #B91C1C;
        color: #991B1B;
        box-shadow: 0 2px 6px rgba(185,28,28,0.14);
    }

    /* ── Shimmer skeleton (table rows) ── */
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
    .sh-cell--action { width: 32px; height: 32px; border-radius: 8px; margin: 0 auto; }

    /* ── Infinite-scroll sentinel ── */
    #scrollSentinel { height: 1px; }
    /* Hide legacy Load More — JS still uses .loadMore for offset state */
    .dt-more-container { display: none !important; }

    /* Empty state */
    .activity-empty-state {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 24px;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #E9EAEC;
    }
    .activity-empty-state img {
        max-width: 280px;
        height: auto;
        opacity: 0.85;
    }

</style>
<?php $this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles'); ?>

<div class="m-content activity-page-content">
<?php $this->load->view("layout/flash_messages"); ?>
	
	<div class="m-portlet m-portlet--mobile activity-portlet">
		<div class="m-portlet__head activity-page-head">
			<div class="m-portlet__head-caption">
				<div class="activity-page-header">
					<div class="activity-page-header__top">
						<div class="activity-page-header__intro">
							<h1 class="activity-page-header__title"><?=htmlspecialchars(isset($activity_page_title) && $activity_page_title !== '' ? $activity_page_title : 'Activity', ENT_QUOTES, 'UTF-8')?></h1>
							<p class="activity-page-header__subtitle"><?=((int)$activity_type === 2) ? 'Track and manage all your drafts' : 'Track and manage all your submissions'?></p>
						</div>
						<div class="filter-bar activity-page-header__tools">

					<div class="activity-page-header__tools-end">
					<a id="switchToTabularView"
						title="Switch to Normal View"
						href="<?= site_url('admin/web/formviaform/main/auditedforms?is_uiSwitch=1' . ((int) $activity_type === 2 ? '&is_draft=1' : '')); ?>"
						class="view-toggle-btn">
						<img src="<?= site_url('assets/icons/card_view.png'); ?>" alt="Switch to Card View">
					</a>
					<!-- //@kiran@17022026#activityworkflowfilter -->
					<?php
					if($activity_type != 2)
					{
						$isPending = false;
						$isCompleted = false;
						$isAll = true;
						if(isset($_GET["filter_status"]) && $_GET["filter_status"] == "2")
						{
							$isPending = false;
							$isCompleted = true;
							$isAll = false;
						}
						elseif(isset($_GET["filter_status"]) && $_GET["filter_status"] == "1")
						{
							$isPending = true;
							$isCompleted = false;
							$isAll = false;
						}
					?>
					<div class="status-filter-group">
						<button type="button" data-value="4" class="filter-btn status-filter-btn <?=$isAll?'active':''?>">All</button>
						<button type="button" data-value="1" class="filter-btn status-filter-btn pending <?=$isPending?'active':''?>">
							<span class="filter-dot"></span> Pending
						</button>
						<button type="button" data-value="2" class="filter-btn status-filter-btn completed <?=$isCompleted?'active':''?>">
							<span class="filter-dot"></span> Completed
						</button>
					</div>
					<span class="filter-bar-divider" aria-hidden="true"></span>
					<?php } ?>
					<!-- end@kiran -->

					<button type="button" class="filter-action-btn" id="filterBtn" aria-expanded="false" aria-controls="exampleModal">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
							<polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
						</svg>
						Filter
					</button>
					<a href="<?=site_url().'admin/web/formviaform/main/auditedforms-table-view'.($activity_type == 2 ? '?is_draft=1' : '');?>" type="button" class="clear-filter-btn" id="clear_filter" style="display: none;">
						<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
							<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
						</svg>
						Clear Filter
					</a>
					<span class="filter-bar-divider" aria-hidden="true"></span>
					<?php $this->load->view("form_via_form/webaudit/activity/activity_list_header",['activebtn'=>$activebtn,'table_view'=>true,'dynamic_labels'=>$dynamic_labels]); ?>
					</div>

						</div>
					</div>
					<div id="activityInlineFilterSlot" class="activity-inline-filter-slot"></div>
				</div>
			</div>
		</div>
        <div class="m-portlet__body">
			<div class="row">
				<?php
					$this->load->view('form_via_form/webaudit/activity/audit_activity_list_table_view_data',[
						'activity_list'=>$activity_list,
						'dynamic_labels'=>$dynamic_labels,
						'activity_type'=>$activity_type
					]);
				?>
			</div>
			<div class="dt-more-container mt-2">
				<button class="loadMore btn btn-primary" style="display:none;" rel="<?=$offset?>"></button>
			</div>
        </div>
    </div>
</div>

<!-- Modal -->
<!-- <div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  	<div class="modal-dialog modal-lg" role="document">
    	<div class="modal-content">
      	<div class="modal-header">
        	<h5 class="modal-title" id="exampleModalLabel">Filter</h5>
        	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          		<span aria-hidden="true">&times;</span>
        	</button>
      	</div>
      	<div class="modal-body">
	  		<form id='filter'>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">CheckSheet Name</label>
					<div class="col-sm-9">
						<input type="text" name="checksheet_name" class="form-control" placeholder="CheckSheet Name">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Ticket No.</label>
					<div class="col-sm-9">
						<input type="text" name="ticket_no" class="form-control" placeholder="Ticket No.">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label"><?= isset($dynamic_labels->main_form_answer) ? $dynamic_labels->main_form_answer : 'Main Form Answer' ?></label>
					<div class="col-sm-9">
						<input type="text" name="main_answer" class="form-control" placeholder="<?= isset($dynamic_labels->main_form_answer) ? $dynamic_labels->main_form_answer : 'Main Form Answer' ?>">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Auditor Name</label>
					<div class="col-sm-9">
						<input type="text" name="auditor_name" class="form-control" placeholder="Auditor Name">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Resource Name</label>
					<div class="col-sm-9">
						<input type="text" name="resource_name" class="form-control" placeholder="Resource Name">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Unique No</label>
					<div class="col-sm-9">
						<input type="text" name="unique_no" class="form-control" placeholder="Unique No">
					</div>
				</div>
			</form>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="searchFilter('<?=$activity_type?>')" class="btn btn-primary">Search</button>
      </div>
    </div>
  </div>
</div> -->

<?php $this->load->view("layout/footer"); ?>
<?php
$auditDateFilterLabel = (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '')
    ? $dynamic_labels->audit_date_list
    : 'Audit Date';
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal', [
    'is_allfilter' => true,
    'showAnserFilter' => true,
    'showResourceFilter' => true,
    'showAuditDateFilter' => true,
    'auditDateFilterLabel' => $auditDateFilterLabel,
    'isDraftActivityList' => ($activity_type == 2),
    'dynamic_labels' => $dynamic_labels,
    'inlineActivityFilter' => true,
]);
?>

<script>
	var activityListType = <?= (int)$activity_type ?>;

	$(function(){
		var gs = typeof getActivityGeneralSearchValue === 'function' ? getActivityGeneralSearchValue() : '';
		if (!gs && typeof URLSearchParams !== 'undefined') {
			gs = $.trim(new URLSearchParams(window.location.search).get('general_search') || '');
			if (gs && $('#activityQuickSearch').length) {
				$('#activityQuickSearch').val(gs);
				syncActivityQuickSearchActions();
			}
		}
		var formDataArray = $('#filter').serializeArray();
		if (typeof updateActivityClearFilterVisibility === 'function') {
			updateActivityClearFilterVisibility(formDataArray);
		} else {
			hideClearButton(formDataArray);
		}
		if (gs) {
			searchFilter(activityListType);
		}
		if (typeof initActivityQuickSearchPrev === 'function') {
			initActivityQuickSearchPrev();
		}
	});

	$(document).on('click', '.status-filter-btn', function() {
		$('.status-filter-btn').removeClass('active');
		$(this).addClass('active');
	});

	$(document).on('click', '#exampleModal .fm-search-btn', function() {
		window.activityFilterAppliedViaPopup = true;
	});

	function syncActivityQuickSearchActions() {
		var $wrap = $('.activity-quick-search-wrap');
		if (!$wrap.length) {
			return;
		}
		var hasVal = $.trim($('#activityQuickSearch').val()) !== '';
		var urlGs = '';
		if (typeof URLSearchParams !== 'undefined') {
			urlGs = $.trim(new URLSearchParams(window.location.search).get('general_search') || '');
		}
		$wrap.toggleClass('has-value', hasVal);
		$wrap.toggleClass('is-searched', urlGs !== '');
	}

	$(function() { syncActivityQuickSearchActions(); });
	$(document).on('click', '#activityQuickSearchClear', function(e) {
		e.preventDefault();
		e.stopPropagation();
		$('#activityQuickSearch').val('').data('prevQuickSearch', '').trigger('focus');
		syncActivityQuickSearchActions();
		applyActivityQuickSearch();
	});
	$(document).on('click', '#activityQuickSearchSubmit', function(e) {
		e.preventDefault();
		e.stopPropagation();
		applyActivityQuickSearch();
	});

	$(document).on('keydown', '#activityQuickSearch', function(e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			applyActivityQuickSearch();
		}
	});

	var dynamicLabel = JSON.parse('<?=json_encode($dynamic_labels); ?>');
	function searchFilter(activityType){
		if (activityType === undefined || activityType === null || activityType === '') {
			activityType = activityListType;
		}
		activityType = parseInt(activityType, 10);
		var filter_search = $('.search_filter').val();//$('.search_filter').checked();
		if(filter_search != undefined || filter_search != ''){
			var offset = 0;
		}
		$('.loadMore').attr('rel',0)
		formList(activityType);
	}

	function bindActivityListActions(activityType) {
		activityType = parseInt(activityType, 10);
		if (activityType === 1 || activityType === 3) {
			cloneAudit();
		} else if (activityType === 2) {
			deleteDraft();
		}
	}
	
	// ── Shimmer helpers ──────────────────────────────────────────────
	function _shimmerRowHTML() {
		return '<tr class="shimmer-table-row">'
			+ '<td><div class="sh sh-cell sh-cell--md"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--sm"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--md"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--lg"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--sm"></div></td>'
			+ '<td><div class="sh sh-cell sh-cell--lg"></div></td>'
			+ '<td class="text-center"><div class="sh sh-cell sh-cell--action"></div></td>'
			+ '</tr>';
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
	// ─────────────────────────────────────────────────────────────────

	// Infinite-scroll state — mirrors .loadMore rel attr
	var isLoading   = false;
	var hasMoreData = <?=json_encode((bool)$is_more_data)?>;

	var xhr;
	function formList(activity_type){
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

		//@mitesh-04062024 - Bind filter data in URL (modal filter only; general_search is separate)
		var generalSearch = typeof getActivityGeneralSearchValue === 'function' ? getActivityGeneralSearchValue() : '';
		var formDataArray = $('#filter').serializeArray();
		var formDataObject = {};
		$.each(formDataArray, function(index, item) {
            formDataObject[item.name] = item.value;
        });

		var queryString = $.param(formDataObject);
		if (generalSearch) {
			queryString += (queryString ? '&' : '') + 'general_search=' + encodeURIComponent(generalSearch);
		}
		//@Nilesh@27112026## - A filter search was replacing the address and dropping My Drafts.
		if (parseInt(activity_type, 10) === 2) {
			queryString += (queryString ? '&' : '') + 'is_draft=1';
		}
		var newUrl = window.location.origin + window.location.pathname + '?' + queryString;
		// Update the Browser URL
		window.history.pushState({ path: newUrl }, '', newUrl);
		if (typeof syncActivityQuickSearchActions === 'function') {
			syncActivityQuickSearchActions();
		}
		//End-@mitesh-04062024 - Bind filter data in URL

		xhr =  $.ajax({
			type: 'POST',
			global: false,
			url: site_url+'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityListFilter',
			data:{offset:offset,activity_type:activity_type,filter:formDataObject,general_search:generalSearch,newUrl:newUrl,tableView:true},   
			success:function(data){
				$("#loading_ajax").hide();

				// start@mitesh@28042025#filter_btn_ttm
				makeFilterBtnActive();
				// end@mitesh@28042025#filter_btn_ttm

				data = JSON.parse(data);

				removeShimmers();
				var tbody = document.querySelector('.activity_list_data');
				if (tbody) tbody.insertAdjacentHTML('beforeend', data.view);//@mitesh-24062024-Bind view that came from api so no need to redneer via javascript

				bindActivityListActions(activity_type);
				
				$('.loadMore').attr('rel',data.offset);
				if(!data.is_more_data){
					hasMoreData = false;
				} else {
					hasMoreData = true;
				}

				isLoading = false;

				if (!$('#exampleModal').hasClass('activity-inline-filter')) {
					$('#exampleModal').modal('hide');
				}

				// @mitesh@28042025#filter_btn_ttm
				if (typeof updateActivityClearFilterVisibility === 'function') {
					updateActivityClearFilterVisibility(formDataArray);
				} else {
					hideClearButton(formDataArray);
				}
			},
			error: function() {
				$("#loading_ajax").hide();
				removeShimmers();
				isLoading = false;
			}
		});

	}

	// ── Infinite scroll via IntersectionObserver ──────────────────────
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
					formList(activityListType);
				}
			});
		}, observerOptions);

		observer.observe(sentinel);
	});
	// ─────────────────────────────────────────────────────────────────

	window.addEventListener('pageshow', function() {
		if (event.persisted || (window.performance && window.performance.navigation.type == 2)) {
            var filter_status = $('.search_filter').val();
            if(filter_status == 2){
                searchFilter(activityListType);
				$('.search_filter').val(filter_status).trigger('change');
            }
        }
	});

	function cloneAudit()
	{
		$('.clone-icon-btn').unbind('click');
		$('.clone-icon-btn').on('click', function(e) {
			e.stopPropagation();
		});
	}

	function deleteDraft()
	{
		$('.delete-draft-btn').unbind('click');
		$('.delete-draft-btn').on('click', function(e) {
			e.stopPropagation();
			let auditId = $(this).data('audit-id');
			Swal.fire({
				title: ' ',
				html: '<span class="dfos-confirm-badge">Delete draft</span><p class="dfos-confirm-title">Are you sure?</p><p class="dfos-confirm-text">This action cannot be undone.<br>The draft will be <strong>permanently</strong> removed.</p>',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Yes, Delete it',
				cancelButtonText: 'Cancel',
				allowOutsideClick: false,
				buttonsStyling: false,
				customClass: {
					popup: 'dfos-confirm-popup',
					confirmButton: 'dfos-confirm-btn dfos-confirm-btn--danger',
					cancelButton: 'dfos-confirm-btn dfos-confirm-btn--cancel'
				}
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href=`<?=site_url();?>admin/web/formviaform/main/delete_draft/${auditId}?table_view=1`;
				}
			});
		});
	}

	$(function(){
		bindActivityListActions(activityListType);
	});
</script>
<script>
    function applyActivityViewSwitchQuery(switchValue) {
        var switchLink = document.getElementById('switchToTabularView');
        if (!switchLink) {
            return;
        }
        var params = new URLSearchParams(window.location.search);
        params.delete('is_uiSwitch');
        params.set('is_uiSwitch', switchValue);
        //@Nilesh@27112026## - Stay on My Drafts and keep the filter query when the view changes.
        if (typeof activityListType !== 'undefined' && parseInt(activityListType, 10) === 2) {
            params.set('is_draft', '1');
        } else {
            params.delete('is_draft');
        }
        switchLink.href = switchLink.href.split('?')[0] + '?' + params.toString();
    }
    applyActivityViewSwitchQuery('1');
    var activityViewSwitchLink = document.getElementById('switchToTabularView');
    if (activityViewSwitchLink) {
        activityViewSwitchLink.addEventListener('click', function () {
            applyActivityViewSwitchQuery('1');
        });
    }
</script>
<!-- Added by @mitesh@24072024 -->
<script src="<?=site_url();?>assets/externaljscss/gui-flow/sweetalert2@9.js"></script> 
<?php
//@mitesh@10062025#Activity_List_Image_Preview
$this->load->view("layout/image_preview");
?>
