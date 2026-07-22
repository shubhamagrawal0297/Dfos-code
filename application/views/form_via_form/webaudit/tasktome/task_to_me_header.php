<style>
    /* @mitesh@20072026#TTM_Search - TTM header layout:
       row 1 = title | [search][view toggle][Pending][Completed][Filter]
       row 2 = tabs */
    .ttm-page-ui .activity-page-header__bottom {
        display: contents;
    }
    .ttm-page-ui .activity-page-header__tools-end {
        flex-wrap: nowrap;
        align-items: center;
    }
    .ttm-page-ui .activity-page-header__tools-end .activity-page-header__search-col {
        display: flex;
        align-items: center;
        flex: 1 1 auto;
        min-width: 240px;
        max-width: 420px;
        width: 320px;
        margin: 0;
        order: 0;
    }
    .ttm-page-ui .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.has-value),
    .ttm-page-ui .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.is-searched) {
        min-width: 360px;
        max-width: 520px;
        width: 460px;
        flex: 1 1 420px;
    }
    .ttm-page-ui .activity-page-header__tools-end .status-filter-group,
    .ttm-page-ui .activity-page-header__tools-end .filter-action-btn,
    .ttm-page-ui .activity-page-header__tools-end .clear-filter-btn,
    .ttm-page-ui .activity-page-header__tools-end .view-toggle-btn,
    .ttm-page-ui .activity-page-header__tools-end .filter-bar-divider {
        flex: 0 0 auto;
    }
    .ttm-page-ui .activity-page-header__bottom .ttm-tab-group {
        grid-column: 1 / -1;
        grid-row: 2;
        align-self: stretch;
        display: flex;
        flex-wrap: nowrap;
        gap: 8px;
        margin-bottom: 0;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        padding-bottom: 2px;
    }
    .ttm-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0 16px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        color: #6B7280;
        font-size: 13px;
        font-weight: 500;
        letter-spacing: 0.01em;
        transition: all 0.18s ease;
        white-space: nowrap;
        text-decoration: none;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        flex: 0 0 auto;
    }
    .ttm-tab:hover:not(.active) {
        background: #F9FAFB;
        border-color: #D1D5DB;
        color: #374151;
        text-decoration: none;
    }
    .ttm-tab.active {
        background: #EEF2FF;
        border-color: #818CF8;
        color: #1E40AF;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(79,70,229,0.14);
    }
    .status-filter-btn.rejected {
        border-color: #FECACA;
        color: #991B1B;
    }
    .status-filter-btn.rejected .filter-dot { background: #EF4444; }
    .status-filter-btn.rejected.active {
        background: #FEF2F2;
        border-color: #F87171;
        color: #991B1B;
    }
    .ttm-card-anchor { display: block; text-decoration: none; color: inherit; }
    .ttm-card-anchor:hover { text-decoration: none; color: inherit; }

    @media (max-width: 1199px) {
        .ttm-page-ui .activity-page-header__bottom .ttm-tab-group {
            grid-column: 1 / -1;
            grid-row: 3;
        }
        .ttm-page-ui .activity-page-header__tools-end .activity-page-header__search-col {
            max-width: 360px;
            width: 280px;
            min-width: 200px;
            flex: 1 1 240px;
            order: 0;
        }
        .ttm-page-ui .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.has-value),
        .ttm-page-ui .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.is-searched) {
            min-width: 280px;
            max-width: 420px;
            width: 340px;
            flex: 1 1 300px;
        }
    }

    @media (max-width: 767px) {
        .ttm-page-ui .activity-page-header__bottom {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }
        .ttm-page-ui .activity-page-header__tools-end {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            width: 100%;
            gap: 8px;
        }
        /* @mitesh@20072026#TTM_Search - Mobile: force search full-width even when Search/Clear visible (override desktop :has expand) */
        .ttm-page-ui .activity-page-header__tools-end .activity-page-header__search-col,
        .ttm-page-ui .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.has-value),
        .ttm-page-ui .activity-page-header__tools-end .activity-page-header__search-col:has(.activity-quick-search-wrap.is-searched) {
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            flex: 1 1 100% !important;
            order: 0;
        }
        /* @mitesh@20072026#TTM_Search - Mobile: Pending/Completed full row under search; Filter below — no overlap after search */
        .ttm-page-ui .activity-page-header__tools-end .status-filter-group {
            flex: 1 1 100%;
            min-width: 0;
            width: 100%;
            display: flex;
            flex-wrap: nowrap;
            align-items: stretch;
            gap: 6px;
            order: 2;
        }
        .ttm-page-ui .activity-page-header__tools-end .status-filter-btn {
            flex: 1 1 0;
            min-width: 0;
            width: auto;
            max-width: none;
            height: 38px;
            min-height: 38px;
            padding: 0 10px;
            justify-content: center;
            align-items: center;
            box-sizing: border-box;
            white-space: nowrap;
            font-size: 12.5px;
            line-height: 1;
        }
        .ttm-page-ui .activity-page-header__tools-end .status-filter-btn .filter-dot {
            flex-shrink: 0;
        }
        .ttm-page-ui .activity-page-header__tools-end .view-toggle-btn {
            flex: 0 0 auto;
            order: 1;
            height: 38px;
            min-height: 38px;
        }
        .ttm-page-ui .activity-page-header__tools-end .filter-bar-divider {
            display: none;
        }
        .ttm-page-ui .activity-page-header__tools-end .filter-action-btn,
        .ttm-page-ui .activity-page-header__tools-end .clear-filter-btn {
            flex: 0 0 auto;
            order: 3;
            align-self: center;
            height: 38px;
            min-height: 38px;
        }
        /* @mitesh@20072026#TTM_Search - Mobile: equal columns when 3+ status chips (All/Pending/Completed) */
        .ttm-page-ui .activity-page-header__tools-end:has(.status-filter-group > .status-filter-btn:nth-child(3)) .status-filter-group {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
        }
        .ttm-page-ui .activity-page-header__tools-end:has(.status-filter-group > .status-filter-btn:nth-child(3)) .status-filter-btn {
            flex: none;
            width: 100%;
            padding: 0 6px;
            font-size: 11.5px;
            gap: 4px;
        }
        .ttm-page-ui .activity-page-header__tools-end:has(.status-filter-group > .status-filter-btn:nth-child(4)) .status-filter-group {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
        .ttm-page-ui .activity-page-header__bottom .ttm-tab-group {
            grid-column: auto;
            grid-row: auto;
            width: 100%;
            flex-wrap: nowrap;
            overflow-x: auto;
        }
        .ttm-page-ui .ttm-tab {
            flex: 0 0 auto;
            min-height: 40px;
            height: auto;
            padding: 8px 12px;
            justify-content: center;
            white-space: nowrap;
            text-align: center;
            line-height: 1.3;
        }
    }
</style>
<?php if (!empty($no_header_enable) && (int) $no_header_enable === 1) { return; } ?>
<div class="activity-page-header__bottom">
    <div class="ttm-tab-group">
        <?php if (isset($dynamic_labels->tab_nc)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-list" class="ttm-tab <?= $activebtn == 'nc-list' ? 'active' : '' ?>"><?= $dynamic_labels->tab_nc ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_secondaryform)) { ?>
            <?php
            $secondary_form_view_type = $this->session->userdata('secondary_form_view_type');
            $secondary_form_url = site_url() . "admin/web/formviaform/tasktome/secondary-form-list";
            if ($secondary_form_view_type && $secondary_form_view_type == "table_view") {
                $secondary_form_url = site_url() . "admin/web/formviaform/tasktome/secondary-form-list-table-view";
            }
            ?>
            <a href="<?= $secondary_form_url; ?>" class="ttm-tab <?= $activebtn == 'secondary-form-list' ? 'active' : '' ?>"><?= $dynamic_labels->tab_secondaryform ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_subform)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/sub-form-list" class="ttm-tab <?= $activebtn == 'sub-form-list' ? 'active' : '' ?>"><?= $dynamic_labels->tab_subform ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_nc_audit)) { ?>
            <?php
            $nc_audit_view_type = $this->session->userdata('nc_audit_view_type');
            $nc_audit_url = site_url() . "admin/web/formviaform/tasktome/nc-audit-list";
            if ($nc_audit_view_type && $nc_audit_view_type == "table_view") {
                $nc_audit_url = site_url() . "admin/web/formviaform/tasktome/nc-audit-list-table-view";
            }
            ?>
            <a href="<?= $nc_audit_url; ?>" class="ttm-tab <?= $activebtn == 'nc-audit-list' ? 'active' : '' ?>"><?= $dynamic_labels->tab_nc_audit ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_audit_approval)) { ?>
            <?php
            $audit_approval_view_type = $this->session->userdata('audit_approval_view_type');
            $audit_approval_url = site_url() . "admin/web/formviaform/tasktome/approval/audit-list";
            if ($audit_approval_view_type && $audit_approval_view_type == "table_view") {
                $audit_approval_url = site_url() . "admin/web/formviaform/tasktome/approval/audit-list-table-view";
            }
            ?>
            <a href="<?= $audit_approval_url; ?>" class="ttm-tab <?= $activebtn == 'audit_approvals' ? 'active' : '' ?>"><?= $dynamic_labels->tab_audit_approval ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_nc_approval)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-approval-list" class="ttm-tab <?= $activebtn == 'nc_approvals' ? 'active' : '' ?>"><?= $dynamic_labels->tab_nc_approval ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_nc_audit_approval)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-audit-approval-list" class="ttm-tab <?= $activebtn == 'nc-audit-approval-list' ? 'active' : '' ?>"><?= $dynamic_labels->tab_nc_audit_approval ?></a>
        <?php } ?>
        <?php if (isset($dynamic_labels->tab_nc_assign)) { ?>
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-assign-audit-list" class="ttm-tab <?= $activebtn == 'nc-assign-list' ? 'active' : '' ?>"><?= $dynamic_labels->tab_nc_assign ?></a>
        <?php } ?>
    </div>
</div>
<script>
/* //@mitesh@20072026#TTM_Search - Mobile only: scroll active TTM tab into view on load
   so later tabs (e.g. NC Approval Audits) are not clipped off-screen. Desktop untouched. */
(function () {
    function scrollActiveTtmTabIntoView() {
        if (!window.matchMedia || !window.matchMedia('(max-width: 767px)').matches) {
            return;
        }
        var group = document.querySelector('.ttm-tab-group');
        var active = group ? group.querySelector('.ttm-tab.active') : null;
        if (!group || !active) {
            return;
        }
        var groupRect = group.getBoundingClientRect();
        var activeRect = active.getBoundingClientRect();
        var delta = (activeRect.left + activeRect.width / 2) - (groupRect.left + groupRect.width / 2);
        group.scrollLeft += delta;
    }
    function run() {
        requestAnimationFrame(function () {
            requestAnimationFrame(scrollActiveTtmTabIntoView);
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
})();
</script>
