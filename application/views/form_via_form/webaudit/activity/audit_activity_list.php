<?php $this->load->view("layout/header"); ?>
<style>
    /* Remove underline on hover for anchor tags */
    a:hover {
        text-decoration: none;
    }
	pre {
        font-family: inherit;
		font-size: inherit;
		color:inherit;
		margin-bottom:0px;
    }
	/* @mitesh@10062025#Activity_List_Image_Preview */
	strong,b{
		color: #000000bd;
	}

    /* Filter bar */
    .filter-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
        width: 100%;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    /* View mode toggle — card ↔ tabular */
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

    /* Status chips — each button stands alone */
    .status-filter-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        padding: 0;
        box-shadow: none;
        border-radius: 0;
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

    /* All — active. Full border so .filter-btn-selected (black) does not show after click. */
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

    /* Pending — inactive hint */
    .status-filter-btn.pending {
        border-color: #FDE68A;
        color: #92400E;
    }
    .status-filter-btn.pending .filter-dot { background: #F59E0B; }
    .status-filter-btn.pending:hover:not(.active) {
        background: #FFFBEB;
        border-color: #FCD34D;
    }
    .status-filter-btn.pending.active,
    .status-filter-btn.pending.filter-btn-selected {
        background: #FEF3C7;
        border: 1.5px solid #F59E0B;
        color: #92400E;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(245,158,11,0.20);
    }
    .status-filter-btn.pending.active .filter-dot { background: #D97706; }

    /* Completed — inactive hint */
    .status-filter-btn.completed {
        border-color: #A7F3D0;
        color: #065F46;
    }
    .status-filter-btn.completed .filter-dot { background: #10B981; }
    .status-filter-btn.completed:hover:not(.active) {
        background: #ECFDF5;
        border-color: #6EE7B7;
    }
    .status-filter-btn.completed.active,
    .status-filter-btn.completed.filter-btn-selected {
        background: #D1FAE5;
        border: 1.5px solid #10B981;
        color: #065F46;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(16,185,129,0.18);
    }
    .status-filter-btn.completed.active .filter-dot { background: #059669; }

    /* Divider between status chips and Filter */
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
    .filter-action-btn.active {
        background: #EEF2FF;
        border-color: #818CF8;
        color: #4338CA;
    }

    /* Clear Filter button */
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
    /* Match header inset: body padding + row negative margin + col padding */
    .m-portlet.activity-portlet > .m-portlet__body > .row.nc_list {
        margin-left: calc(-1 * var(--activity-col-gutter));
        margin-right: calc(-1 * var(--activity-col-gutter));
    }
    .m-portlet.activity-portlet > .m-portlet__body > .row:not(.nc_list) {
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
        /* border-bottom: 1px solid #F1F5F9; */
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
        /* border-bottom: 1px solid #F1F5F9; */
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

    /* ── Equal-height card grid ── */
    .nc_list {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        row-gap: 4px;
    }
    .nc_list > .col-md-6,
    .nc_list > .shimmer-card-col {
        display: flex;
        flex-direction: column;
        padding-top: 10px;
        padding-bottom: 10px;
    }
    .nc_list .card-link {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        width: 100%;
        min-height: 100%;
    }
    .nc_list .submission-card {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        width: 100%;
        min-height: 100%;
    }
    .nc_list .card-inner {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
    }
    .nc_list .card-fixed-top-row {
        flex: 0 0 auto;
    }
    .nc_list .card-body-row:not(.card-body-row--dynamic) {
        flex: 1 1 auto;
    }
    .nc_list .card-body-row--dynamic {
        flex: 0 0 auto;
    }
    .nc_list .card-footer-bar {
        margin-top: auto;
        padding-top: 16px;
    }
    .nc_list > .shimmer-card-col .shimmer-card {
        flex: 1 1 auto;
        width: 100%;
    }

    /* ── Submission cards ── */
    .submission-card {
        position: relative;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #E9EAEC;
        border-left-width: 4px;
        border-left-color: #F59E0B;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
        overflow: hidden;
        transition: box-shadow 0.22s ease, transform 0.22s ease;
        margin-bottom: 0;
    }
    .submission-card.is-completed {
        border-left-color: #10B981;
    }
    .submission-card.is-draft {
        border-left-color: #10B981;
    }
    .submission-card.card-custom-color {
        border-left-color: var(--card-accent-color, #10B981);
    }
    .submission-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.10), 0 1px 4px rgba(0,0,0,0.06);
        transform: translateY(-2px);
    }
    .card-status-strip {
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 4px;
        width: auto;
        bottom: auto;
        background: linear-gradient(90deg, #F59E0B, #FBBF24);
        border-radius: 14px 14px 0 0;
    }
    .submission-card.is-completed .card-status-strip {
        background: linear-gradient(90deg, #10B981, #34D399);
    }
    .submission-card.is-draft .card-status-strip {
        background: linear-gradient(90deg, #10B981, #6EE7B7);
    }
    .card-inner {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 100%;
        padding: 18px;
    }
    .submission-card.is-draft .card-inner {
        background: #F0FDF4;
    }
    .submission-card.is-completed .card-inner {
        background: #ffffff;
    }
    /* Header row */
    .card-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
        padding-bottom: 0;
    }
    .card-header-row .card-title-marquee {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        position: relative;
    }
    .card-header-row .card-title-marquee::before,
    .card-header-row .card-title-marquee::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 20px;
        z-index: 1;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.25s ease;
    }
    .card-header-row .card-title-marquee::before {
        left: 0;
        background: linear-gradient(to right, #ffffff 15%, rgba(255,255,255,0));
    }
    .card-header-row .card-title-marquee::after {
        right: 0;
        background: linear-gradient(to left, #ffffff 15%, rgba(255,255,255,0));
    }
    .submission-card.is-draft .card-title-marquee::before {
        background: linear-gradient(to right, #F0FDF4 15%, rgba(240,253,244,0));
    }
    .submission-card.is-draft .card-title-marquee::after {
        background: linear-gradient(to left, #F0FDF4 15%, rgba(240,253,244,0));
    }
    .submission-card.card-custom-color .card-title-marquee::before {
        background: linear-gradient(to right, #ffffff 15%, rgba(255,255,255,0));
    }
    .submission-card.card-custom-color .card-title-marquee::after {
        background: linear-gradient(to left, #ffffff 15%, rgba(255,255,255,0));
    }
    .card-header-row .card-title-marquee.is-overflow::before,
    .card-header-row .card-title-marquee.is-overflow::after {
        opacity: 0;
    }
    .card-header-row .card-title-marquee .card-title {
        font-size: 15px;
        font-weight: 700;
        color: #1E3A5F;
        margin: 0;
        overflow: visible;
        text-overflow: unset;
        white-space: nowrap;
    }
    .card-header-row .card-title-marquee .card-title-text {
        display: inline-block;
        white-space: nowrap;
        will-change: transform;
    }
    .card-header-row .card-title-marquee.is-overflow .card-title {
        padding-left: 2px;
        padding-right: 2px;
        box-sizing: border-box;
    }
    .card-header-row .card-title-marquee.is-overflow .card-title-text {
        animation: card-title-marquee-scroll linear infinite;
        animation-delay: 1.2s;
        padding-right: 6px;
    }
    .card-header-row .card-title-marquee.is-overflow:hover .card-title-text {
        animation-play-state: paused;
    }
    @keyframes card-title-marquee-scroll {
        0%, 6%    { transform: translateX(0); }
        50%, 56%  { transform: translateX(var(--marquee-distance, 0)); }
        100%      { transform: translateX(0); }
    }
    @media (prefers-reduced-motion: reduce) {
        .card-header-row .card-title-marquee.is-overflow .card-title-text {
            animation: none;
        }
        .card-header-row .card-title-marquee.is-overflow .card-title {
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }
    /* Body: stacked fields + QR */
    .card-body-row {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 0;
        flex: 1 1 auto;
    }
    .card-body-fields {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0;
        min-height: auto;
    }
    .card-fields-stack {
        display: flex;
        flex-direction: column;
        gap: 14px;
        width: 100%;
    }
    .card-fixed-top-row {
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }
    .card-fixed-top-row--qr-only {
        justify-content: flex-end;
    }
    .card-fixed-top-row--before-footer {
        padding-bottom: 16px;
    }
    .card-fixed-top {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-width: 0;
    }
    .card-fixed-fields-stack {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .card-meta-inner-divider {
        height: 1px;
        background: #E5E7EB;
        margin: 14px 0;
    }
    .card-body-row--dynamic {
        margin-top: 16px;
        padding: 14px 0 16px;
        border-top: 1px solid #E5E7EB;
        flex: 0 0 auto;
    }
    .card-fields-stack--dynamic {
        width: 100%;
    }
    .card-fields-stack--dynamic > .card-stack-field:last-child,
    .card-fields-stack--dynamic > .card-dynamic-answers-wrap:last-child {
        margin-bottom: 0;
    }
    .card-stack-field {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }
    .card-stack-field .meta-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #B45309;
        text-transform: none;
        letter-spacing: normal;
        line-height: 1.35;
    }
    .submission-card.is-completed .card-stack-field .meta-label {
        color: #059669;
    }
    .submission-card.is-draft .card-stack-field .meta-label {
        color: #059669;
    }
    .submission-card.card-custom-color .card-stack-field .meta-label {
        color: #4B5563;
    }
    .submission-card.card-custom-color.card-cate-pass .card-stack-field .meta-label {
        color: #065F46;
    }
    .submission-card.card-custom-color.card-cate-fail .card-stack-field .meta-label {
        color: #991B1B;
    }
    .card-stack-field .meta-value {
        font-size: 13.5px;
        font-weight: 700;
        color: #111827;
        line-height: 1.45;
        word-break: break-word;
    }
    .card-stack-field .meta-value.mono {
        font-family: 'SF Mono', 'Fira Code', 'Courier New', monospace;
        font-size: 12.5px;
        color: #374151;
    }
    .card-stack-field .meta-value pre {
        margin: 0;
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
        white-space: pre-wrap;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    .card-stack-field .meta-value--images {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .card-body-qr {
        flex-shrink: 0;
        padding-top: 0;
        align-self: flex-start;
        margin-left: auto;
    }
    .card-qr-link {
        display: block;
        line-height: 0;
    }
    .card-qr-link img {
        display: block;
        width: 80px;
        height: 80px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        background: #fff;
    }
    /* Dynamic answers — 2-column grid (like Submitted By / Audit Date), 4 visible then View more */
    .card-dynamic-answers-wrap {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
        flex-shrink: 0;
        min-height: auto;
    }
    .card-dynamic-answers-panel {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 20px;
        width: 100%;
        flex-shrink: 0;
        min-height: auto;
    }
    .card-dynamic-answers-panel .card-stack-field {
        min-width: 0;
    }
    .card-dynamic-answers-panel.is-collapsible.is-collapsed .card-stack-field:nth-child(n+5) {
        display: none;
    }
    .card-dynamic-answers-panel.is-collapsible.is-expanded .card-stack-field {
        display: flex;
    }
    .card-view-more-btn {
        align-self: flex-start;
        display: none;
        align-items: center;
        gap: 4px;
        padding: 0;
        border: none;
        background: transparent;
        color: #2563EB;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        line-height: 1.4;
    }
    .card-dynamic-answers-wrap.is-collapsible .card-view-more-btn {
        display: inline-flex;
    }
    .card-view-more-btn:hover {
        color: #1D4ED8;
        text-decoration: underline;
    }
    .card-view-more-btn::after {
        content: '';
        display: inline-block;
        width: 0;
        height: 0;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        border-top: 5px solid currentColor;
        transition: transform 0.2s ease;
    }
    .card-dynamic-answers-wrap.is-expanded .card-view-more-btn::after {
        transform: rotate(180deg);
    }
    /* Footer bar */
    .card-footer-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-top: 16px;
        margin-top: auto;
        border-top: 1px solid #E5E7EB;
        flex-shrink: 0;
    }
    .card-fixed-top-row--before-footer + .card-footer-bar,
    .card-body-row--dynamic + .card-footer-bar {
        padding-top: 16px;
    }
    .card-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 20px;
    }
    .card-meta-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }
    .card-meta-item .meta-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #B45309;
        text-transform: none;
        letter-spacing: normal;
        line-height: 1.35;
    }
    .submission-card.is-completed .card-meta-item .meta-label {
        color: #059669;
    }
    .submission-card.is-draft .card-meta-item .meta-label {
        color: #059669;
    }
    .submission-card.card-custom-color .card-meta-item .meta-label {
        color: #4B5563;
    }
    .submission-card.card-custom-color.card-cate-pass .card-meta-item .meta-label {
        color: #065F46;
    }
    .submission-card.card-custom-color.card-cate-fail .card-meta-item .meta-label {
        color: #991B1B;
    }
    .card-meta-item .meta-value {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        line-height: 1.45;
        word-break: break-word;
    }
    .card-footer-bar > .card-action-btn {
        flex-shrink: 0;
        white-space: nowrap;
    }
    .card-form-icon {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #FEF3C7;
        color: #D97706;
    }
    .submission-card.is-completed .card-form-icon {
        background: #D1FAE5;
        color: #059669;
    }
    .submission-card.is-draft .card-form-icon {
        background: #D1FAE5;
        color: #065F46;
    }
    .submission-card.card-custom-color .card-form-icon {
        background: color-mix(in srgb, var(--card-accent-color) 22%, #ffffff);
        color: #374151;
    }
    .submission-card.card-custom-color.card-cate-pass .card-form-icon {
        color: #047857;
    }
    .submission-card.card-custom-color.card-cate-fail .card-form-icon {
        color: #B91C1C;
    }
    .card-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #111827;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        flex: 1;
        min-width: 0;
    }
    .card-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.02em;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .card-status-badge .badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }
    .badge-pending { background: #FEF3C7; color: #92400E; }
    .badge-pending .badge-dot { background: #F59E0B; }
    .badge-completed { background: #D1FAE5; color: #065F46; }
    .badge-completed .badge-dot { background: #10B981; }
    .card-ticket-duration-row {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 4px;
        margin-top: 6px;
        width: 100%;
        min-width: 0;
    }
    .card-ticket-duration-line1 {
        display: flex;
        flex-wrap: nowrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px 12px;
        width: 100%;
        min-width: 0;
    }
    .card-ticket-duration-line1:has(.card-ticket-id-group):not(:has(.card-ticket-right-col)) {
        justify-content: flex-start;
    }
    .card-ticket-duration-line1:has(.card-ticket-right-col):not(:has(.card-ticket-id-group)) {
        justify-content: flex-end;
    }
    .card-ticket-right-col {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: flex-start;
        gap: 4px;
        flex: 0 1 auto;
        min-width: 0;
        max-width: 62%;
        margin-left: auto;
    }
    .card-ticket-right-col .card-duration-col {
        margin-left: 0;
        max-width: 100%;
        width: auto;
    }
    .card-ticket-right-col .card-score-line {
        width: auto;
        max-width: 100%;
        justify-content: flex-end;
        align-self: flex-end;
    }
    .card-ticket-id-group {
        display: inline-flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 6px;
        min-width: 0;
        flex: 0 1 auto;
        max-width: 100%;
    }
    .card-ticket-id-group .card-ticket-id {
        flex-shrink: 0;
    }
    .card-ticket-id-group .copy-audit-id-btn {
        flex-shrink: 0;
    }
    .card-score-line {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        width: auto;
        max-width: 100%;
        min-width: 0;
        flex: 0 0 auto;
    }
    .card-score-icon {
        color: #059669;
        flex-shrink: 0;
    }
    .card-score-inline {
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        gap: 4px;
        flex: 1 1 auto;
        min-width: 0;
        margin: 0;
        text-align: left;
        white-space: nowrap;
    }
    .card-score-label {
        font-size: 12.5px;
        color: #6B7280;
        font-weight: 600;
        letter-spacing: 0.02em;
        line-height: 1.35;
        white-space: nowrap;
        margin: 0;
    }
    .card-score-value {
        font-family: 'SF Mono', 'Fira Code', ui-monospace, Menlo, Monaco, Consolas, 'Courier New', monospace;
        font-size: 12.5px;
        font-weight: 700;
        color: #1E3A5F;
        font-variant-numeric: tabular-nums;
        letter-spacing: 0.03em;
        line-height: 1.35;
        white-space: nowrap;
        margin: 0;
    }
    .card-ticket-id {
        font-size: 12.5px;
        color: #6B7280;
        font-weight: 600;
        letter-spacing: 0.02em;
    }
    .card-duration-col {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        flex: 0 1 auto;
        min-width: 0;
        max-width: 62%;
        flex-wrap: nowrap;
        margin-left: auto;
    }
    .card-ticket-duration-line1 .card-ticket-id-group:only-child {
        margin-right: auto;
    }
    .card-duration-col .card-ticket-id {
        white-space: nowrap;
        margin: 0;
        flex-shrink: 0;
    }
    .card-duration-value {
        font-family: 'SF Mono', 'Fira Code', ui-monospace, Menlo, Monaco, Consolas, 'Courier New', monospace;
        font-size: 12.5px;
        font-weight: 700;
        color: #1E3A5F;
        font-variant-numeric: tabular-nums;
        letter-spacing: 0.03em;
        line-height: 1.35;
        white-space: nowrap;
        flex-shrink: 0;
        margin: 0;
    }
    .card-label-row {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }
    .card-field-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        color: #B45309;
    }
    .submission-card.is-completed .card-field-icon,
    .submission-card.is-completed .card-stack-field .card-field-icon,
    .submission-card.is-completed .card-meta-item .card-field-icon {
        color: #059669;
    }
    .submission-card.is-draft .card-field-icon,
    .submission-card.is-draft .card-stack-field .card-field-icon,
    .submission-card.is-draft .card-meta-item .card-field-icon {
        color: #059669;
    }
    .submission-card.card-custom-color .card-field-icon,
    .submission-card.card-custom-color .card-stack-field .card-field-icon,
    .submission-card.card-custom-color .card-meta-item .card-field-icon {
        color: #6B7280;
    }
    .submission-card.card-custom-color.card-cate-pass .card-field-icon,
    .submission-card.card-custom-color.card-cate-pass .card-stack-field .card-field-icon,
    .submission-card.card-custom-color.card-cate-pass .card-meta-item .card-field-icon {
        color: #047857;
    }
    .submission-card.card-custom-color.card-cate-fail .card-field-icon,
    .submission-card.card-custom-color.card-cate-fail .card-stack-field .card-field-icon,
    .submission-card.card-custom-color.card-cate-fail .card-meta-item .card-field-icon {
        color: #B91C1C;
    }
    .card-field-icon--ticket {
        color: #9CA3AF;
    }
    .card-stack-field--value-only .card-label-row:empty {
        display: none;
    }
    .copy-audit-id-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 5px;
        border: 1px solid transparent;
        background: transparent;
        color: #C4C9D4;
        cursor: pointer;
        padding: 0;
        transition: all 0.18s ease;
        flex-shrink: 0;
        position: relative;
    }
    .copy-audit-id-btn:hover {
        background: #EEF2FF;
        border-color: #C7D2FE;
        color: #4F46E5;
    }
    .copy-audit-id-btn.copied {
        background: #D1FAE5;
        border-color: #6EE7B7;
        color: #059669;
    }
    .copy-audit-id-btn .copy-tooltip {
        position: absolute;
        bottom: calc(100% + 5px);
        left: 50%;
        transform: translateX(-50%);
        background: #1F2937;
        color: #fff;
        font-size: 10.5px;
        font-weight: 500;
        padding: 3px 8px;
        border-radius: 5px;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.15s ease;
        letter-spacing: 0;
    }
    .copy-audit-id-btn .copy-tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 4px solid transparent;
        border-top-color: #1F2937;
    }
    .copy-audit-id-btn:hover .copy-tooltip,
    .copy-audit-id-btn.copied .copy-tooltip {
        opacity: 1;
    }
    .card-divider {
        height: 1px;
        background: #FCD34D;
        margin: 12px 0 14px;
    }
    /* Pending cards — amber divider below header */
    .submission-card:not(.is-completed):not(.is-draft):not(.card-custom-color) .card-divider {
        background: #FCD34D;
    }
    /* Completed cards — green divider */
    .submission-card.is-completed .card-divider {
        background: #A7F3D0;
    }
    /* Draft cards — green divider */
    .submission-card.is-draft .card-divider {
        background: #A7F3D0;
    }
    .card-footer-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        flex: 1;
        min-width: 0;
    }
    .card-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 8px;
        border: 1.5px solid #E2E2E2;
        background: #F8F8F8;
        color: #616161;
        font-size: 12.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.18s ease;
        text-decoration: none;
    }
    .card-action-btn:hover {
        background: #EFEFEF;
        border-color: #BDBDBD;
        color: #212121;
        box-shadow: 0 2px 6px rgba(0,0,0,0.09);
        text-decoration: none;
    }
    .card-action-btn:active {
        background: #E5E5E5;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.10);
    }
    .card-action-btn--primary {
        background: #EBF3FB;
        border-color: #90BCE8;
        color: #1E6BAD;
    }
    .card-action-btn--primary:hover {
        background: #D6E9F8;
        border-color: #1E6BAD;
        color: #145591;
        box-shadow: 0 2px 6px rgba(30,107,173,0.16);
    }
    .card-action-btn--danger {
        background: #FEF2F2;
        border-color: #FCA5A5;
        color: #B91C1C;
    }
    .card-action-btn--danger:hover {
        background: #FEE2E2;
        border-color: #B91C1C;
        color: #991B1B;
        box-shadow: 0 2px 6px rgba(185,28,28,0.14);
    }
    .card-extras {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    /* ── Shimmer skeleton ── */
    @keyframes shimmer-sweep {
        0%   { background-position: -200% 0; }
        100% { background-position:  200% 0; }
    }
    .shimmer-card {
        position: relative;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #EEEFF1;
        border-left: 4px solid #EEEFF1;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        overflow: hidden;
        margin-bottom: 0;
        padding: 18px;
    }
    .shimmer-card::before {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 4px;
        background: #EEEFF1;
        border-radius: 14px 14px 0 0;
    }
    .sh {
        border-radius: 6px;
        background: linear-gradient(90deg, #F3F4F6 25%, #EAEBEE 50%, #F3F4F6 75%);
        background-size: 200% 100%;
        animation: shimmer-sweep 1.4s ease-in-out infinite;
    }
    .sh-icon  { width: 30px; height: 30px; border-radius: 7px; flex-shrink: 0; }
    .sh-title { height: 15px; flex: 1; border-radius: 4px; }
    .sh-badge { height: 22px; width: 78px; border-radius: 20px; flex-shrink: 0; }
    .sh-ticket { height: 11px; width: 55px; border-radius: 4px; margin: 6px 0 0 0; }
    .sh-divider { height: 1px; background: #F3F4F6; margin: 10px 0; }
    .sh-meta  { height: 34px; border-radius: 6px; }
    .sh-fixed { height: 72px; width: 140px; border-radius: 6px; flex-shrink: 0; }
    .sh-btn   { height: 32px; width: 78px; border-radius: 8px; }
    .nc_list > .shimmer-loading-message-col {
        flex: 0 0 100%;
        max-width: 100%;
        padding-top: 6px;
        padding-bottom: 2px;
    }
    .shimmer-loading-message {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #E9EAEC;
    }
    .shimmer-loading-message__text {
        font-size: 13px;
        font-weight: 600;
        color: #64748B;
        letter-spacing: 0.02em;
    }
    .shimmer-loading-message__dots {
        display: inline-flex;
        gap: 4px;
        align-items: center;
    }
    .shimmer-loading-message__dots span {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #94A3B8;
        animation: shimmer-loading-dot 1.2s ease-in-out infinite;
    }
    .shimmer-loading-message__dots span:nth-child(2) { animation-delay: 0.15s; }
    .shimmer-loading-message__dots span:nth-child(3) { animation-delay: 0.3s; }
    @keyframes shimmer-loading-dot {
        0%, 80%, 100% { opacity: 0.35; transform: translateY(0); }
        40% { opacity: 1; transform: translateY(-2px); }
    }

    /* ── Infinite-scroll sentinel ── */
    #scrollSentinel { height: 1px; }
    /* Hide the legacy Load More button — JS still uses it for state tracking */
    .dt-more-container { display: none !important; }

    /* ── Custom-color card variant (process_cate_auditcolor) ── */
    .submission-card.card-custom-color {
        background-color: #ffffff !important;
        border: 1px solid #E9EAEC !important;
        border-left-width: 4px !important;
        border-left-color: var(--card-accent-color, #10B981) !important;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04) !important;
    }
    .submission-card.card-custom-color.card-cate-pass {
        background-color: #F0FDF4 !important;
        border-color: #D1FAE5 !important;
        border-left-color: var(--card-accent-color, #10B981) !important;
    }
    .submission-card.card-custom-color.card-cate-fail {
        background-color: #FEF2F2 !important;
        border-color: #FECACA !important;
        border-left-color: var(--card-accent-color, #EF4444) !important;
    }
    .submission-card.card-custom-color .card-inner {
        background: transparent !important;
    }
    .submission-card.card-custom-color .card-status-strip {
        background: var(--card-accent-color, #10B981) !important;
    }
    .submission-card.card-custom-color .card-divider {
        background: color-mix(in srgb, var(--card-accent-color) 45%, #ffffff) !important;
    }
    .submission-card.card-custom-color.card-cate-pass .card-title-marquee::before {
        background: linear-gradient(to right, #F0FDF4 15%, rgba(240,253,244,0));
    }
    .submission-card.card-custom-color.card-cate-pass .card-title-marquee::after {
        background: linear-gradient(to left, #F0FDF4 15%, rgba(240,253,244,0));
    }
    .submission-card.card-custom-color.card-cate-fail .card-title-marquee::before {
        background: linear-gradient(to right, #FEF2F2 15%, rgba(254,242,242,0));
    }
    .submission-card.card-custom-color.card-cate-fail .card-title-marquee::after {
        background: linear-gradient(to left, #FEF2F2 15%, rgba(254,242,242,0));
    }
    @media (max-width: 768px) {
        .m-portlet.activity-portlet {
            --activity-gutter-x: 16px;
            --activity-col-gutter: 10px;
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
        .card-header-row {
            flex-wrap: wrap;
            align-items: flex-start;
            row-gap: 6px;
            column-gap: 10px;
        }
        .card-header-row .card-form-icon {
            flex: 0 0 auto;
        }
        .card-header-row .card-title-marquee {
            flex: 1 1 0;
            min-width: 0;
            max-width: calc(100% - 40px);
            overflow: hidden;
        }
        .card-header-row .card-title-marquee .card-title {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: clip;
        }
        .card-header-row .card-title-marquee .card-title-text {
            white-space: nowrap;
        }
        .card-header-row .card-title-marquee.is-overflow .card-title-text {
            animation: card-title-marquee-scroll linear infinite;
        }
        .card-header-row::after {
            content: "";
            flex: 0 0 100%;
            width: 0;
            height: 0;
            order: 2;
        }
        .card-header-row .card-status-badge {
            flex: 0 0 auto;
            width: auto;
            max-width: none;
            margin-left: 0;
            margin-top: 2px;
            order: 3;
            align-self: flex-start;
        }
        .activity-portlet .submission-card .card-ticket-duration-line1 {
            display: block;
            width: 100%;
        }
        .activity-portlet .submission-card .card-ticket-duration-line1 > .card-ticket-id-group {
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            flex: none;
            margin-left: 0;
            margin-right: 0;
            margin-bottom: 6px;
            box-sizing: border-box;
        }
        .activity-portlet .submission-card .card-ticket-duration-line1 > .card-ticket-id-group:only-child {
            margin-bottom: 0;
        }
        .activity-portlet .submission-card .card-ticket-right-col {
            display: block;
            width: 100%;
            max-width: 100%;
            margin-left: 0;
            align-items: flex-start;
        }
        .activity-portlet .submission-card .card-ticket-right-col .card-duration-col,
        .activity-portlet .submission-card .card-ticket-right-col .card-score-line {
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin-left: 0;
            margin-right: 0;
            margin-bottom: 6px;
            justify-content: flex-start;
            align-self: auto;
            box-sizing: border-box;
        }
        .activity-portlet .submission-card .card-ticket-right-col .card-score-line:last-child,
        .activity-portlet .submission-card .card-ticket-right-col .card-duration-col:last-child {
            margin-bottom: 0;
        }
        .activity-portlet .submission-card .card-ticket-right-col .card-duration-col {
            flex-wrap: wrap;
            gap: 6px;
        }
        .card-score-inline {
            white-space: normal;
            flex-wrap: wrap;
        }
        .card-meta-grid,
        .card-meta-grid--fixed-top {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .card-dynamic-answers-panel {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .card-body-row {
            flex-direction: column;
        }
        .card-body-qr {
            align-self: flex-end;
        }
        .card-footer-bar {
            flex-direction: column;
            align-items: flex-start;
            justify-content: flex-start;
            gap: 10px;
        }
        .card-footer-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            width: 100%;
            flex: 0 0 auto;
        }
        .card-footer-bar > .card-action-btn {
            align-self: flex-start;
            width: max-content;
            max-width: 100%;
        }
        .nc_list > .col-md-6,
        .nc_list > .shimmer-card-col {
            flex: 0 0 100%;
            max-width: 100%;
            width: 100%;
        }
    }
    .card-audit-align {
        display: flex;
        flex-direction: column;
        min-width: 0;
        width: 100%;
    }
    @media (min-width: 769px) {
        .submission-card:not(:has(.card-body-qr)) .card-audit-align {
            display: grid;
            grid-template-columns: minmax(0, 1fr) max-content;
            column-gap: 20px;
            align-items: start;
        }
        .submission-card:not(:has(.card-body-qr)) .card-audit-align:has(.card-fixed-top-row--before-footer) {
            margin-bottom: 16px;
        }
        .submission-card:not(:has(.card-body-qr)) .card-ticket-duration-row,
        .submission-card:not(:has(.card-body-qr)) .card-ticket-duration-line1,
        .submission-card:not(:has(.card-body-qr)) .card-fixed-top-row,
        .submission-card:not(:has(.card-body-qr)) .card-fixed-top,
        .submission-card:not(:has(.card-body-qr)) .card-fixed-fields-stack,
        .submission-card:not(:has(.card-body-qr)) .card-meta-grid--fixed-top {
            display: contents;
        }
        .submission-card:not(:has(.card-body-qr)) .card-divider,
        .submission-card:not(:has(.card-body-qr)) .card-audit-align .card-stack-field {
            grid-column: 1 / -1;
        }
        .submission-card:not(:has(.card-body-qr)) .card-audit-align .card-stack-field {
            margin-top: 14px;
        }
        .submission-card:not(:has(.card-body-qr)) .card-ticket-id-group {
            grid-column: 1;
            margin-top: 6px;
            max-width: 100%;
        }
        .submission-card:not(:has(.card-body-qr)) .card-ticket-right-col {
            grid-column: 2;
            justify-self: stretch;
            align-items: flex-start;
            width: auto;
            max-width: none;
            margin-top: 6px;
            margin-left: 0;
        }
        .submission-card:not(:has(.card-body-qr)) .card-ticket-right-col .card-duration-col {
            justify-content: flex-start;
            width: auto;
            max-width: none;
            margin-left: 0;
        }
        .submission-card:not(:has(.card-body-qr)) .card-meta-grid--fixed-top > .card-meta-item:not(.card-meta-item--audit-date) {
            grid-column: 1;
            min-width: 0;
        }
        .submission-card:not(:has(.card-body-qr)) .card-meta-item--audit-date {
            grid-column: 2;
            justify-self: stretch;
            min-width: 0;
        }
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
					title="Switch to Tabular View"
					href="<?= site_url('admin/web/formviaform/main/auditedforms-table-view?is_uiSwitch=2' . ((int) $activity_type === 2 ? '&is_draft=1' : '')); ?>"
					class="view-toggle-btn">
					<img src="<?= site_url('assets/icons/table_view.png'); ?>" alt="Switch to Tabular View">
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
				<a href="<?=site_url().'admin/web/formviaform/main/auditedforms'.($activity_type == 2 ? '?is_draft=1' : '');?>" type="button" class="clear-filter-btn" id="clear_filter" style="display: none;">
					<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
						<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
					</svg>
					Clear Filter
				</a>
				<span class="filter-bar-divider" aria-hidden="true"></span>
				<?php $this->load->view("form_via_form/webaudit/activity/activity_list_header",['activebtn'=>$activebtn,'table_view'=>false,'dynamic_labels'=>$dynamic_labels]); ?>
				</div>
					</div>
				</div>
				<div id="activityInlineFilterSlot" class="activity-inline-filter-slot"></div>
			</div>
			</div>
		</div>
        <div class="m-portlet__body">
			<div class="row nc_list">
				<?php
					$this->load->view('form_via_form/webaudit/activity/audit_activity_list_cards',[
						'activity_list'=>$activity_list,
						'dynamic_labels'=>$dynamic_labels,
						'activity_type'=>$activity_type
					]);
				?>
			</div>
			<div class="dt-more-container mt-2">
				<center><button class="loadMore btn btn-primary" style="<?=(!$is_more_data)?'display:none;':''?>"  onclick ='formList(<?=$activity_type?>)' rel = <?=$offset?>>Load More</button></center>
			</div>
			<!-- Infinite-scroll sentinel — observed by IntersectionObserver below -->
			<div id="scrollSentinel"></div>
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

	// ── Form name marquee (overflow only) ─────────────────────────────
	// Same pace as My Forms: one direction is 44% of the cycle at 36px/s.
	function cardTitleMarqueeDuration(distance) {
		var travelShare = 0.44;
		var pixelsPerSecond = 36;
		var duration = (distance / pixelsPerSecond) / travelShare;
		return Math.max(28, duration).toFixed(1) + 's';
	}
	function refreshCardTitleMarquee(scope) {
		var root = scope || document;
		root.querySelectorAll('.card-title-marquee').forEach(function(wrap) {
			var text = wrap.querySelector('.card-title-text');
			if (!text) return;
			wrap.classList.remove('is-overflow');
			text.style.removeProperty('--marquee-distance');
			text.style.removeProperty('animation-duration');
			text.style.transform = '';
			var overflowPx = text.scrollWidth - wrap.clientWidth;
			if (overflowPx > 2) {
				var distance = Math.ceil(overflowPx) + 8;
				wrap.classList.add('is-overflow');
				text.style.setProperty('--marquee-distance', '-' + distance + 'px');
				text.style.setProperty('animation-duration', cardTitleMarqueeDuration(distance));
			}
		});
	}
	var cardTitleMarqueeResizeTimer;
	$(window).on('resize', function() {
		clearTimeout(cardTitleMarqueeResizeTimer);
		cardTitleMarqueeResizeTimer = setTimeout(function() {
			scheduleCardTitleMarqueeRefresh();
			refreshCardDynamicAnswersCollapse();
		}, 150);
	});
	function scheduleCardTitleMarqueeRefresh(scope) {
		refreshCardTitleMarquee(scope);
		requestAnimationFrame(function() {
			refreshCardTitleMarquee(scope);
			if (window.matchMedia('(max-width: 768px)').matches) {
				setTimeout(function() { refreshCardTitleMarquee(scope); }, 280);
			}
		});
	}
	$(function() {
		scheduleCardTitleMarqueeRefresh();
		refreshCardDynamicAnswersCollapse();
	});
	// ─────────────────────────────────────────────────────────────────

	// ── Dynamic answers collapse (4 items = 2x2 grid, then View more) ───
	var CARD_ANSWER_VISIBLE_COUNT = 4;

	function refreshCardDynamicAnswersCollapse(scope) {
		var root = scope || document;
		root.querySelectorAll('.card-dynamic-answers-wrap').forEach(function(wrap) {
			var panel = wrap.querySelector('.card-dynamic-answers-panel');
			var btn = wrap.querySelector('.card-view-more-btn');
			if (!panel || !btn) return;

			panel.classList.remove('is-collapsible', 'is-collapsed', 'is-expanded');
			wrap.classList.remove('is-collapsible', 'is-expanded');
			btn.hidden = true;
			btn.textContent = 'View more';

			var fields = panel.querySelectorAll(':scope > .card-stack-field');
			if (fields.length > CARD_ANSWER_VISIBLE_COUNT) {
				wrap.classList.add('is-collapsible');
				panel.classList.add('is-collapsible', 'is-collapsed');
				btn.hidden = false;
			}
		});
	}

	function toggleCardDynamicAnswers(btn, e) {
		if (e) {
			e.preventDefault();
			e.stopPropagation();
		}
		var wrap = btn.closest('.card-dynamic-answers-wrap');
		if (!wrap || !wrap.classList.contains('is-collapsible')) return false;
		var panel = wrap.querySelector('.card-dynamic-answers-panel');
		if (!panel) return false;
		var isCollapsed = panel.classList.contains('is-collapsed');
		if (isCollapsed) {
			panel.classList.remove('is-collapsed');
			panel.classList.add('is-expanded');
			wrap.classList.add('is-expanded');
			btn.textContent = 'View less';
		} else {
			panel.classList.add('is-collapsed');
			panel.classList.remove('is-expanded');
			wrap.classList.remove('is-expanded');
			btn.textContent = 'View more';
		}
		return false;
	}
	// ─────────────────────────────────────────────────────────────────
	
	// ── Copy audit ID ─────────────────────────────────────────────────
	function copyAuditId(btn) {
		var value = btn.getAttribute('data-copy-value');
		var tooltip = btn.querySelector('.copy-tooltip');
		navigator.clipboard.writeText(value).then(function() {
			btn.classList.add('copied');
			if (tooltip) tooltip.textContent = 'Copied!';
			setTimeout(function() {
				btn.classList.remove('copied');
				if (tooltip) tooltip.textContent = 'Copy';
			}, 2000);
		}).catch(function() {
			// Fallback for older browsers
			var ta = document.createElement('textarea');
			ta.value = value;
			ta.style.cssText = 'position:fixed;opacity:0;pointer-events:none;';
			document.body.appendChild(ta);
			ta.select();
			document.execCommand('copy');
			document.body.removeChild(ta);
			btn.classList.add('copied');
			if (tooltip) tooltip.textContent = 'Copied!';
			setTimeout(function() {
				btn.classList.remove('copied');
				if (tooltip) tooltip.textContent = 'Copy';
			}, 2000);
		});
	}
	// ─────────────────────────────────────────────────────────────────

	// ── Shimmer helpers ──────────────────────────────────────────────
	function _shimmerLoadingMessageHTML(message) {
		return '<div class="col-12 shimmer-loading-message-col">'
			+ '<div class="shimmer-loading-message" role="status" aria-live="polite">'
			+   '<span class="shimmer-loading-message__text">' + message + '</span>'
			+   '<span class="shimmer-loading-message__dots" aria-hidden="true"><span></span><span></span><span></span></span>'
			+ '</div></div>';
	}
	function _shimmerCardHTML() {
		return '<div class="col-md-6 shimmer-card-col">'
			+ '<div class="shimmer-card">'
			+   '<div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">'
			+     '<div class="sh sh-icon"></div>'
			+     '<div class="sh sh-title" style="flex:1;height:16px;"></div>'
			+     '<div class="sh sh-badge"></div>'
			+   '</div>'
			+   '<div class="sh sh-ticket"></div>'
			+   '<div class="sh-divider"></div>'
			+   '<div style="display:flex;gap:14px;">'
			+     '<div style="flex:1;display:flex;flex-direction:column;gap:14px;">'
			+       '<div class="sh sh-meta"></div>'
			+       '<div class="sh sh-meta"></div>'
			+       '<div class="sh sh-meta"></div>'
			+       '<div class="sh sh-meta"></div>'
			+     '</div>'
			+     '<div class="sh" style="width:80px;height:80px;border-radius:8px;flex-shrink:0;"></div>'
			+   '</div>'
			+   '<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px;padding-top:14px;border-top:1px solid #E5E7EB;">'
			+     '<div class="sh sh-meta"></div>'
			+     '<div class="sh sh-meta"></div>'
			+   '</div>'
			+   '<div style="display:flex;justify-content:space-between;margin-top:14px;padding-top:14px;border-top:1px solid #E5E7EB;">'
			+     '<div class="sh sh-btn"></div>'
			+     '<div class="sh" style="width:90px;height:14px;border-radius:4px;"></div>'
			+   '</div>'
			+ '</div></div>';
	}
	function showShimmer(count, message) {
		var html = '';
		if (message) {
			html += _shimmerLoadingMessageHTML(message);
		}
		for (var i = 0; i < count; i++) { html += _shimmerCardHTML(); }
		document.querySelector('.nc_list').insertAdjacentHTML('beforeend', html);
	}
	function removeShimmers() {
		document.querySelectorAll('.shimmer-card-col, .shimmer-loading-message-col').forEach(function(el){ el.remove(); });
	}
	// ─────────────────────────────────────────────────────────────────

	// Infinite-scroll state — mirrors .loadMore show/hide
	var isLoading   = false;
	var hasMoreData = <?=json_encode((bool)$is_more_data)?>;

	var xhr;
	function formList(activity_type){
		if (isLoading) return;          // block concurrent calls
		if (xhr && xhr.readyState !== 4) {
			xhr.abort();
		}

		var filter_status = $('.search_filter').val();
		var offset = $('.loadMore').attr('rel');
		if(offset == 0){
			document.querySelector('.nc_list').innerHTML = '';
		}

		// Show shimmer skeleton before network request
		isLoading = true;
		showShimmer(
			offset == 0 ? 4 : 2,
			offset == 0 ? 'Loading records' : 'Loading more records'
		);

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

		xhr = $.ajax({
			type: 'POST',
			global: false,
			url: site_url+'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityListFilter',
			data:{offset:offset,activity_type:activity_type,filter:formDataObject,general_search:generalSearch,newUrl:newUrl},
			success:function(data){
				$("#loading_ajax").hide();

				// start@mitesh@28042025#filter_btn_ttm
				makeFilterBtnActive();
				// end@mitesh@28042025#filter_btn_ttm

				data = JSON.parse(data);

				removeShimmers(); // swap skeletons for real cards
				document.querySelector('.nc_list').insertAdjacentHTML('beforeend',data.view);//@mitesh-24062024-Bind view that came from api so no need to redneer via javascript
				var listRoot = document.querySelector('.nc_list');
				scheduleCardTitleMarqueeRefresh(listRoot);
				refreshCardDynamicAnswersCollapse(listRoot);

				bindActivityListActions(activity_type);

				$('.loadMore').attr('rel',data.offset);
				if(!data.is_more_data){
					$('.loadMore').hide();
					hasMoreData = false;
				} else {
					$('.loadMore').show();
					hasMoreData = true;
				}

				isLoading = false; // ready for next scroll trigger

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

		var observer = new IntersectionObserver(function(entries) {
			entries.forEach(function(entry) {
				if (entry.isIntersecting && hasMoreData && !isLoading) {
					formList(activityListType);
				}
			});
		}, { rootMargin: '300px 0px' });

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
					window.location.href=`<?=site_url();?>admin/web/formviaform/main/delete_draft/${auditId}`;
				}
			});
		});
	}

	$(function(){
		bindActivityListActions(activityListType);
	});
</script>
<script>
	// #@mitesh@07102025#ActivityScreenTableView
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
	applyActivityViewSwitchQuery('2');
	var activityViewSwitchLink = document.getElementById('switchToTabularView');
	if (activityViewSwitchLink) {
		activityViewSwitchLink.addEventListener('click', function () {
			applyActivityViewSwitchQuery('2');
		});
	}
</script>
<!-- Added by @mitesh@24072024 -->
<script src="<?=site_url();?>assets/externaljscss/gui-flow/sweetalert2@9.js"></script> 
<?php
//@mitesh@10062025#Activity_List_Image_Preview
$this->load->view("layout/image_preview");
?>