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
    .status-filter-btn:hover:not(.active) {
        background: #F9FAFB;
        border-color: #D1D5DB;
        color: #374151;
        box-shadow: 0 2px 4px rgba(0,0,0,0.07);
    }

    /* All — active */
    .status-filter-btn.active {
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
    .status-filter-btn.pending.active {
        background: #FEF3C7;
        border-color: #F59E0B;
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
    .status-filter-btn.completed.active {
        background: #D1FAE5;
        border-color: #10B981;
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
    .m-portlet.activity-portlet > .m-portlet__body > .row.nc_list,
    .m-portlet.activity-portlet > .m-portlet__body > .row.ttm-card-list {
        margin-left: calc(-1 * var(--activity-col-gutter));
        margin-right: calc(-1 * var(--activity-col-gutter));
    }
    .m-portlet.activity-portlet > .m-portlet__body > .row:not(.nc_list):not(.ttm-card-list) {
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

    /* ── Equal-height card grid ── */
    .nc_list,
    .ttm-card-list {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        row-gap: 4px;
    }
    .nc_list > .col-md-6,
    .nc_list > .shimmer-card-col,
    .ttm-card-list > .col-md-6,
    .ttm-card-list > .shimmer-card-col {
        display: flex;
        flex-direction: column;
        padding-top: 10px;
        padding-bottom: 10px;
    }
    .nc_list .card-link,
    .ttm-card-list .card-link {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        width: 100%;
        min-height: 100%;
    }
    .nc_list .submission-card,
    .ttm-card-list .submission-card {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        width: 100%;
        min-height: 100%;
    }
    .nc_list .card-inner,
    .ttm-card-list .card-inner {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
    }
    .nc_list .card-fixed-top-row,
    .ttm-card-list .card-fixed-top-row {
        flex: 0 0 auto;
    }
    .nc_list .card-body-row:not(.card-body-row--dynamic),
    .ttm-card-list .card-body-row:not(.card-body-row--dynamic) {
        flex: 1 1 auto;
    }
    .nc_list .card-body-row--dynamic,
    .ttm-card-list .card-body-row--dynamic {
        flex: 0 0 auto;
    }
    .nc_list .card-footer-bar,
    .ttm-card-list .card-footer-bar {
        margin-top: auto;
        padding-top: 16px;
    }
    .nc_list > .shimmer-card-col .shimmer-card,
    .ttm-card-list > .shimmer-card-col .shimmer-card {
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
    .submission-card.is-rejected {
        border-left-color: #EF4444;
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
    .submission-card.is-rejected .card-status-strip {
        background: linear-gradient(90deg, #EF4444, #F87171);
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
    .submission-card.is-rejected .card-inner {
        background: #FEF2F2;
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
    .submission-card.is-rejected .card-title-marquee::before {
        background: linear-gradient(to right, #FEF2F2 15%, rgba(254,242,242,0));
    }
    .submission-card.is-rejected .card-title-marquee::after {
        background: linear-gradient(to left, #FEF2F2 15%, rgba(254,242,242,0));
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
        0%, 18%   { transform: translateX(0); }
        42%, 58%  { transform: translateX(var(--marquee-distance, 0)); }
        82%, 100% { transform: translateX(0); }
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
    .submission-card.is-rejected .card-stack-field .meta-label {
        color: #B91C1C;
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
    /* Dynamic answers collapse — height-based (~6 answer lines), toggled in JS */
    .card-dynamic-answers-wrap {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
        flex-shrink: 0;
        min-height: auto;
    }
    .card-dynamic-answers-panel {
        display: flex;
        flex-direction: column;
        gap: 14px;
        width: 100%;
        flex-shrink: 0;
        min-height: auto;
    }
    .card-dynamic-answers-panel.is-collapsible.is-collapsed {
        max-height: var(--card-answers-collapsed-max, 142px);
        overflow: hidden;
        position: relative;
    }
    .card-dynamic-answers-panel.is-collapsible.is-collapsed .card-stack-field {
        flex-shrink: 0;
    }
    .card-dynamic-answers-panel.is-collapsible.is-expanded {
        max-height: none;
        overflow: visible;
    }
    .card-dynamic-answers-panel.is-collapsible.is-collapsed::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 24px;
        background: linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,0.96));
        pointer-events: none;
    }
    .submission-card.is-draft .card-dynamic-answers-panel.is-collapsible.is-collapsed::after {
        background: linear-gradient(to bottom, rgba(240,253,244,0), rgba(240,253,244,0.96));
    }
    .submission-card.card-custom-color .card-dynamic-answers-panel.is-collapsible.is-collapsed::after {
        background: linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,0.96));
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
    .submission-card.is-rejected .card-meta-item .meta-label {
        color: #B91C1C;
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
        margin-left: auto;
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
    .submission-card.is-rejected .card-form-icon {
        background: #FEE2E2;
        color: #DC2626;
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
    .badge-rejected { background: #FEE2E2; color: #991B1B; }
    .badge-rejected .badge-dot { background: #EF4444; }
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
        overflow: visible;
        color: #B45309;
    }
    .card-field-icon svg {
        display: block;
        overflow: visible;
    }
    .card-field-icon--question {
        width: 15px;
        height: 15px;
    }
    .submission-card.is-completed .card-field-icon,
    .submission-card.is-completed .card-stack-field .card-field-icon,
    .submission-card.is-completed .card-meta-item .card-field-icon {
        color: #059669;
    }
    .submission-card.is-rejected .card-field-icon,
    .submission-card.is-rejected .card-stack-field .card-field-icon,
    .submission-card.is-rejected .card-meta-item .card-field-icon {
        color: #DC2626;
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
    .submission-card:not(.is-completed):not(.is-draft):not(.is-rejected):not(.card-custom-color) .card-divider {
        background: #FCD34D;
    }
    /* Completed cards — green divider */
    .submission-card.is-completed .card-divider {
        background: #A7F3D0;
    }
    /* Rejected cards — red divider */
    .submission-card.is-rejected .card-divider {
        background: #FECACA;
    }
    /* Draft cards — green divider */
    .submission-card.is-draft .card-divider {
        background: #A7F3D0;
    }
    .card-footer-row {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        flex-wrap: wrap;
        flex: 0 1 auto;
        min-width: 0;
        margin: 0;
        padding: 0;
    }
    .card-footer-row:empty {
        display: none;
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
    button.card-action-btn {
        margin: 0;
        font: inherit;
        line-height: inherit;
        appearance: none;
        -webkit-appearance: none;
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
    .card-action-btn.card-secondary-form-btn {
        background: #FEF3C7;
        border-color: #F59E0B;
        color: #B45309;
        font-weight: 600;
    }
    .card-action-btn.card-secondary-form-btn:hover {
        background: #FFFBEB;
        border-color: #FBBF24;
        color: #B45309;
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.14);
    }
    .submission-card.is-completed .card-action-btn.card-secondary-form-btn {
        background: #D1FAE5;
        border-color: #10B981;
        color: #065F46;
    }
    .submission-card.is-completed .card-action-btn.card-secondary-form-btn:hover {
        background: #A7F3D0;
        border-color: #059669;
        color: #047857;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.18);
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
    .nc_list > .shimmer-loading-message-col,
    .ttm-card-list > .shimmer-loading-message-col {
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
    .submission-card.card-custom-color.card-cate-pass .card-dynamic-answers-panel.is-collapsible.is-collapsed::after {
        background: linear-gradient(to bottom, rgba(240,253,244,0), rgba(240,253,244,0.96));
    }
    .submission-card.card-custom-color.card-cate-fail .card-dynamic-answers-panel.is-collapsible.is-collapsed::after {
        background: linear-gradient(to bottom, rgba(254,242,242,0), rgba(254,242,242,0.96));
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
        .nc_list > .shimmer-card-col,
        .ttm-card-list > .col-md-6,
        .ttm-card-list > .shimmer-card-col {
            flex: 0 0 100%;
            max-width: 100%;
            width: 100%;
        }
    }
</style>
