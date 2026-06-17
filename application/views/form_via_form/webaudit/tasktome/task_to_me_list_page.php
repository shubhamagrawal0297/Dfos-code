<?php
/**
 * Shared Task To Me list page shell (Activity-list UI parity).
 * Expects $ttm_page_config array from each tab list view.
 */
$cfg = isset($ttm_page_config) && is_array($ttm_page_config) ? $ttm_page_config : [];

$listRowClass      = $cfg['list_row_class'] ?? 'nc_list';
$clearFilterUrl    = $cfg['clear_filter_url'] ?? '';
$filterAjaxPath    = $cfg['filter_ajax_path'] ?? '';
$pageSubtitle      = $cfg['page_subtitle'] ?? 'Manage your assigned tasks';
$showPendingCompleted = !empty($cfg['show_pending_completed']);
$showAllFilter     = !empty($cfg['show_all_filter']);
$showRejectedFilter = !empty($cfg['show_rejected_filter']);
$rejectedLabel     = $cfg['rejected_label'] ?? 'Rejected';
$completedLabel    = $cfg['completed_label'] ?? 'Completed';
$tableToggleUrl    = $cfg['table_toggle_url'] ?? '';
$dataPartial       = $cfg['data_partial'] ?? '';
$dataVars          = isset($cfg['data_vars']) && is_array($cfg['data_vars']) ? $cfg['data_vars'] : [];
$filterModalVars   = isset($cfg['filter_modal']) && is_array($cfg['filter_modal']) ? $cfg['filter_modal'] : [];
$activebtn         = $cfg['activebtn'] ?? '';
$dynamic_labels    = $cfg['dynamic_labels'] ?? null;
$no_header_enable  = $cfg['no_header_enable'] ?? 0;
$offset            = $cfg['offset'] ?? 0;
$is_more_data      = !empty($cfg['is_more_data']);

$isPending = true;
$isCompleted = false;
$isRejected = false;
$isAll = false;
if (isset($_GET['filter_status'])) {
    if ((string) $_GET['filter_status'] === '2') {
        $isPending = false;
        $isCompleted = true;
    } elseif ((string) $_GET['filter_status'] === '3') {
        $isPending = false;
        $isRejected = true;
    } elseif ((string) $_GET['filter_status'] === '1') {
        $isPending = true;
        $isCompleted = false;
        $isAll = false;
    } elseif ((string) $_GET['filter_status'] === '4') {
        $isAll = true;
        $isPending = false;
        $isCompleted = false;
    }
} elseif ($showAllFilter) {
    $isAll = true;
    $isPending = false;
}

$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_list_shared_styles');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
?>
<style>
    .ttm-page-ui .dt-more-container { display: none !important; }
    /* Keep view toggle + status chips + Filter on one row (secondary form, etc.) */
    @media (min-width: 768px) {
        .ttm-page-ui .activity-page-header__tools.filter-bar {
            flex-wrap: nowrap;
        }
        .ttm-page-ui .activity-page-header__tools-end {
            flex-wrap: nowrap;
            justify-content: flex-end;
        }
        .ttm-page-ui .activity-page-header__tools-end .view-toggle-btn,
        .ttm-page-ui .activity-page-header__tools-end .status-filter-group,
        .ttm-page-ui .activity-page-header__tools-end .filter-bar-divider,
        .ttm-page-ui .activity-page-header__tools-end .filter-action-btn,
        .ttm-page-ui .activity-page-header__tools-end .clear-filter-btn {
            flex-shrink: 0;
        }
        .ttm-page-ui .activity-page-header__tools-end .clear-filter-btn {
            align-self: center;
        }
    }
    .ttm-page-ui .activity-page-header__tools-end {
        align-items: center;
        gap: 8px;
    }
    .ttm-page-ui .card-footer-row .card-secondary-form-btn {
        margin-left: 0;
    }
    .ttm-page-ui .ttm-card-list .submission-card {
        cursor: default;
    }

    /* Mobile-only TTM layout (desktop unchanged) */
    @media (max-width: 767px) {
        .ttm-page-ui .m-content.activity-page-content {
            padding-left: 12px;
            padding-right: 12px;
        }
        .ttm-page-ui .activity-page-header {
            gap: 10px;
        }
        .ttm-page-ui .activity-page-header__intro {
            padding-bottom: 10px;
        }
        .ttm-page-ui .activity-page-header__tools.filter-bar {
            padding-bottom: 10px;
        }
        .ttm-page-ui .activity-page-header__tools-end {
            flex-wrap: wrap;
            align-items: center;
            width: 100%;
            gap: 8px;
        }
        .ttm-page-ui .activity-page-header__tools-end .view-toggle-btn {
            flex: 0 0 auto;
        }
        .ttm-page-ui .activity-page-header__tools-end .status-filter-group {
            flex: 1 1 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            width: 100%;
        }
        .ttm-page-ui .activity-page-header__tools-end .status-filter-btn {
            flex: 1 1 calc(50% - 3px);
            min-width: 0;
            justify-content: center;
            padding-left: 8px;
            padding-right: 8px;
        }
        .ttm-page-ui .activity-page-header__tools-end .filter-action-btn,
        .ttm-page-ui .activity-page-header__tools-end .clear-filter-btn {
            flex: 0 0 auto;
            align-self: center;
        }
        .ttm-page-ui .ttm-card-list > .col-md-6,
        .ttm-page-ui .ttm-card-list > .shimmer-card-col {
            padding-top: 6px;
            padding-bottom: 6px;
        }
        .ttm-page-ui .submission-card .card-inner {
            padding: 14px;
        }
        .ttm-page-ui .submission-card .card-header-row {
            display: grid;
            grid-template-columns: 30px minmax(0, 1fr) auto;
            align-items: center;
            column-gap: 10px;
            row-gap: 6px;
        }
        .ttm-page-ui .submission-card .card-header-row::after {
            display: none;
        }
        .ttm-page-ui .submission-card .card-header-row .card-form-icon {
            grid-column: 1;
            grid-row: 1;
        }
        .ttm-page-ui .submission-card .card-header-row .card-title-marquee {
            grid-column: 2;
            grid-row: 1;
            max-width: none;
        }
        .ttm-page-ui .submission-card .card-header-row .card-status-badge {
            grid-column: 3;
            grid-row: 1;
            order: unset;
            margin-top: 0;
            align-self: center;
        }
        .ttm-page-ui .submission-card .card-footer-bar {
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 10px;
        }
        .ttm-page-ui .submission-card .card-footer-row {
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
            width: auto;
            flex: 1 1 auto;
            min-width: 0;
            max-width: 100%;
        }
        .ttm-page-ui .submission-card .card-footer-bar > .card-action-btn {
            margin-left: auto;
            align-self: center;
            flex-shrink: 0;
        }
        .ttm-page-ui .submission-card .card-secondary-form-btn {
            max-width: 100%;
        }
        .ttm-page-ui .submission-card .card-secondary-form-btn span {
            display: inline-block;
            max-width: 46vw;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            vertical-align: bottom;
        }
    }
</style>
<script>document.body.classList.add('activity-page-ui', 'ttm-page-ui');</script>
<div class="m-content activity-page-content">
<?php $this->load->view('layout/flash_messages'); ?>
    <div class="m-portlet m-portlet--mobile activity-portlet">
        <div class="m-portlet__head activity-page-head">
            <div class="m-portlet__head-caption">
                <div class="activity-page-header">
                    <div class="activity-page-header__top">
                        <div class="activity-page-header__intro">
                            <h1 class="activity-page-header__title">Task To Me</h1>
                            <p class="activity-page-header__subtitle"><?= htmlspecialchars($pageSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <div class="filter-bar activity-page-header__tools">
                            <div class="activity-page-header__tools-end">
                                <?php if ($tableToggleUrl !== '') { ?>
                                <a id="switchToTabularView" title="Switch to Tabular View" href="<?= htmlspecialchars($tableToggleUrl, ENT_QUOTES, 'UTF-8') ?>" class="view-toggle-btn">
                                    <img src="<?= site_url('assets/icons/table_view.png'); ?>" alt="Switch to Tabular View">
                                </a>
                                <?php } ?>

                                <?php if ($showAllFilter || $showPendingCompleted || $showRejectedFilter) { ?>
                                <div class="status-filter-group">
                                    <?php if ($showAllFilter) { ?>
                                    <button type="button" data-value="4" class="filter-btn status-filter-btn <?= $isAll ? 'active' : '' ?>">All</button>
                                    <?php } ?>
                                    <?php if ($showPendingCompleted || $showRejectedFilter) { ?>
                                    <button type="button" data-value="1" class="filter-btn status-filter-btn pending <?= $isPending ? 'active' : '' ?>">
                                        <span class="filter-dot"></span> Pending
                                    </button>
                                    <?php } ?>
                                    <?php if ($showPendingCompleted) { ?>
                                    <button type="button" data-value="2" class="filter-btn status-filter-btn completed <?= $isCompleted ? 'active' : '' ?>">
                                        <span class="filter-dot"></span> <?= htmlspecialchars($completedLabel, ENT_QUOTES, 'UTF-8') ?>
                                    </button>
                                    <?php } ?>
                                    <?php if ($showRejectedFilter) { ?>
                                    <button type="button" data-value="3" class="filter-btn status-filter-btn rejected <?= $isRejected ? 'active' : '' ?>">
                                        <span class="filter-dot"></span> <?= htmlspecialchars($rejectedLabel, ENT_QUOTES, 'UTF-8') ?>
                                    </button>
                                    <?php } ?>
                                </div>
                                <span class="filter-bar-divider" aria-hidden="true"></span>
                                <?php } ?>

                                <button type="button" class="filter-action-btn" data-toggle="modal" data-target="#exampleModal" id="filterBtn">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                    </svg>
                                    Filter
                                </button>
                                <?php if ($clearFilterUrl !== '') { ?>
                                <a href="<?= htmlspecialchars($clearFilterUrl, ENT_QUOTES, 'UTF-8') ?>" type="button" class="clear-filter-btn" id="clear_filter" style="display: none;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                                    </svg>
                                    Clear Filter
                                </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_header', ['activebtn' => $activebtn, 'no_header_enable' => $no_header_enable, 'dynamic_labels' => $dynamic_labels]); ?>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="row ttm-card-list <?= htmlspecialchars($listRowClass, ENT_QUOTES, 'UTF-8') ?>">
                <?php
                if ($dataPartial) {
                    $this->load->view($dataPartial, $dataVars);
                }
                ?>
            </div>
            <div class="dt-more-container mt-2">
                <center><button class="loadMore btn btn-primary" style="<?= $is_more_data ? '' : 'display:none;' ?>" onclick="formList()" rel="<?= (int) $offset ?>">Load More</button></center>
            </div>
            <div id="scrollSentinel"></div>
        </div>
    </div>
</div>

<?php $this->load->view('layout/footer'); ?>

<?php
$filterModalVars = array_merge([
    'showAnserFilter' => false,
    'showResourceFilter' => false,
    'showRejectedFilter' => $showRejectedFilter,
], $filterModalVars);
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal', $filterModalVars);
?>

<?php
$this->load->view('form_via_form/webaudit/tasktome/task_to_me_list_scripts', [
    'filter_ajax_path' => $filterAjaxPath,
    'list_row_class' => $listRowClass,
    'is_more_data' => $is_more_data,
]);
$this->load->view('layout/image_preview');
?>
