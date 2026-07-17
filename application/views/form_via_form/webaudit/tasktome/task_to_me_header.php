<style>
    .activity-page-header__bottom {
        display: contents;
    }
    .activity-page-header__bottom .ttm-tab-group {
        grid-column: 1 / -1;
        grid-row: 2;
        align-self: stretch;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 0;
        width: 100%;
        min-width: 0;
        max-width: 100%;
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
    /* At <=1199px the shared styles move the status-filter bar to grid row 2;
       re-assert row 3 for the tab group here because this stylesheet loads
       later and its base grid-row: 2 rule would otherwise win, making the
       tabs overlap the Pending/Completed/Filter buttons. */
    @media (max-width: 1199px) {
        .activity-page-header__bottom .ttm-tab-group {
            grid-row: 3;
        }
    }
    @media (max-width: 767px) {
        .activity-page-header__bottom .ttm-tab-group {
            grid-column: 1 / -1;
            grid-row: auto;
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .ttm-tab {
            flex: 1 1 calc(50% - 4px);
            min-width: 0;
            min-height: 40px;
            height: auto;
            padding: 8px 10px;
            justify-content: center;
            white-space: normal;
            text-align: center;
            line-height: 1.3;
        }
    }
    @media (max-width: 767px) {
        .ttm-page-ui .activity-page-header__bottom {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }
        .ttm-page-ui .activity-page-header__bottom .ttm-tab-group {
            grid-column: auto;
            grid-row: auto;
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }
        .ttm-page-ui .ttm-tab {
            flex: none;
            width: 100%;
            min-height: 40px;
            height: auto;
            padding: 8px 10px;
            justify-content: center;
            min-width: 0;
            white-space: normal;
            text-align: center;
            line-height: 1.3;
        }
        .ttm-page-ui .ttm-tab-group .ttm-tab:last-child:nth-child(odd) {
            grid-column: 1 / -1;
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
