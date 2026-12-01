<?php
$showLineFilter	= isset($showLineFilter) ? $showLineFilter : false;
$showAuditDateFilter = isset($showAuditDateFilter) ? $showAuditDateFilter : false;
$isDraftActivityList = isset($isDraftActivityList) ? $isDraftActivityList : false;
$is_allfilter = !empty($is_allfilter);
$inlineActivityFilter = !empty($inlineActivityFilter);
$activityFilterOpenOnLoad = false;
if ($inlineActivityFilter) {
	$inlineOpenKeys = array(
		'checksheet_name', 'ticket_no', 'main_answer', 'auditor_name',
		'resource_name', 'unique_no', 'audit_from_date', 'audit_to_date',
		'area', 'line'
	);
	foreach ($inlineOpenKeys as $inlineOpenKey) {
		if (isset($_GET[$inlineOpenKey]) && $_GET[$inlineOpenKey] !== '') {
			$activityFilterOpenOnLoad = true;
			break;
		}
	}
}

if($showLineFilter)
{
	$url = site_url() . "api/v3/formviaform/task-to-me/get-line-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
	$lineData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');
	if($lineData)
	{
		$linesData = $lineData->Root;
	}
}

$showAreaFilter = isset($showAreaFilter) ? $showAreaFilter : false;
$showRejectedFilter = isset($showRejectedFilter) ? $showRejectedFilter : false;
if($showAreaFilter)
{
	$url = site_url() . "api/v3/formviaform/task-to-me/get-area-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
	$areaData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');
	if($areaData)
	{
		$areasData = $areaData->Root;
	}
}

$mainFormAnswerLabel = 'Main Form Answer';
if (isset($dynamic_labels) && is_object($dynamic_labels) && !empty($dynamic_labels->main_form_answer)) {
	$mainFormAnswerLabel = $dynamic_labels->main_form_answer;
} elseif (!empty($this->module_id)) {
	$companyData = $this->session->userdata('company_data');
	$mainFormAnswerLabelData = $this->Sitefunction->dynamicLabelWithDisplay([
		'labelKey' => 'main_form_answer',
		'module_id' => $this->module_id,
		'company_id' => $companyData['company_id'] ?? 0
	]);
	if (!empty($mainFormAnswerLabelData->label_name)) {
		$mainFormAnswerLabel = $mainFormAnswerLabelData->label_name;
	}
}
?>

<style>
/* ── Filter Modal — professional redesign ────────────────────────── */
#exampleModal .modal-dialog {
    max-width: 600px;
    margin-top: 9%;
    margin-left: auto;
    margin-right: auto;
    margin-bottom: 20px;
    transform: none !important;
}
@media (max-width: 576px) {
    #exampleModal .modal-dialog {
        margin: 0;
        max-width: 100%;
        min-height: 100vh;
        align-items: flex-end;
        display: flex;
    }
    #exampleModal .modal-content {
        border-radius: 20px 20px 0 0 !important;
        min-height: 60vh;
    }
}
#exampleModal .modal-content {
    border-radius: 18px !important;
    border: none;
    box-shadow: 0 24px 64px rgba(0,0,0,0.18), 0 4px 16px rgba(0,0,0,0.08);
    overflow: visible;
}

/* Header */
#exampleModal .modal-header {
    background: #ffffff;
    border-bottom: 1px solid #F1F3F6;
    padding: 20px 24px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-radius: 18px 18px 0 0;
}
#exampleModal .fm-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}
#exampleModal .fm-icon-wrap {
    width: 38px;
    height: 38px;
    background: #EEF2FF;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #4F46E5;
    flex-shrink: 0;
}
#exampleModal .modal-title {
    font-size: 16px;
    font-weight: 700;
    color: #111827;
    margin: 0;
    line-height: 1.2;
}
#exampleModal .fm-subtitle {
    font-size: 12px;
    color: #9CA3AF;
    margin-top: 2px;
    font-weight: 400;
}
#exampleModal .fm-close-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1.5px solid #E5E7EB;
    background: #F9FAFB;
    color: #6B7280;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 16px;
    line-height: 1;
    transition: all 0.18s ease;
    flex-shrink: 0;
}
#exampleModal .fm-close-btn:hover {
    background: #FEE2E2;
    border-color: #FCA5A5;
    color: #B91C1C;
}

/* Body */
#exampleModal .modal-body {
    background: #F8F9FB;
    padding: 24px;
    overflow: visible;
    position: relative;
}

/* Field grid — 2 cols on desktop, 1 on mobile */
#exampleModal .fm-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
@media (max-width: 480px) {
    #exampleModal .fm-grid { grid-template-columns: 1fr; }
}
#exampleModal .fm-full { grid-column: 1 / -1; }

/* Each field */
#exampleModal .fm-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
#exampleModal .fm-label {
    font-size: 11px;
    font-weight: 700;
    color: #6B7280;
    text-transform: none;
    letter-spacing: normal;
}
#exampleModal .fm-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
#exampleModal .fm-input-icon {
    position: absolute;
    left: 11px;
    color: #9CA3AF;
    pointer-events: none;
    flex-shrink: 0;
    display: flex;
}
#exampleModal .fm-input-wrap .form-control {
    border: 1.5px solid #E5E7EB;
    border-radius: 10px;
    background: #ffffff;
    height: 42px;
    padding: 0 12px 0 36px;
    font-size: 13.5px;
    color: #1F2937;
    box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
    width: 100%;
}
#exampleModal .fm-input-wrap .form-control:focus {
    border-color: #818CF8;
    box-shadow: 0 0 0 3px rgba(129,140,248,0.15);
    outline: none;
}
#exampleModal .fm-input-wrap .form-control::placeholder {
    color: #C4C9D4;
}
#exampleModal .fm-field.is-select-open {
    position: relative;
    z-index: 1072;
}
#exampleModal .fm-input-wrap.fm-select-wrap {
    position: relative;
    width: 100%;
    display: block;
    overflow: visible;
}
#exampleModal .fm-input-wrap.fm-select-wrap .select2-dropdown {
    z-index: 1073 !important;
}
/* Let Select2 replace the native select — do not pre-hide or positioning breaks */
#exampleModal .fm-input-wrap.fm-select-wrap select.select2-hidden-accessible {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
    white-space: nowrap !important;
    border: 0 !important;
}

/* ── Select2 inside modal ── */
#exampleModal .select2-container {
    width: 100% !important;
    display: block;
}
#exampleModal .fm-input-wrap.fm-select-wrap .select2-container {
    width: 100% !important;
}
#exampleModal .select2-container--open {
    z-index: 1070 !important;
}
#exampleModal .select2-container--default .select2-selection--single {
    height: 42px;
    border: 1.5px solid #E5E7EB;
    border-radius: 10px;
    background: #ffffff;
    box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
    display: flex;
    align-items: center;
    position: relative;
}
#exampleModal .select2-container--default.select2-container--open .select2-selection--single,
#exampleModal .select2-container--default .select2-selection--single:focus {
    border-color: #818CF8;
    box-shadow: 0 0 0 3px rgba(129,140,248,0.15);
    outline: none;
}
#exampleModal .select2-container--default .select2-selection--single .select2-selection__rendered {
    display: block !important;
    width: 100% !important;
    height: 42px !important;
    position: relative;
    color: #1F2937;
    font-size: 13.5px;
    line-height: 42px !important;
    padding: 0 52px 0 12px !important;
    margin: 0 !important;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
#exampleModal .select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: #C4C9D4;
    line-height: 42px !important;
}
#exampleModal .select2-container--default .select2-selection--single .select2-selection__rendered .select2-selection__clear {
    position: absolute;
    top: 50%;
    right: 30px;
    transform: translateY(-50%);
    float: none !important;
    margin: 0 !important;
    padding: 0;
    width: 18px;
    height: 18px;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    font-family: inherit !important;
    font-size: 16px;
    font-weight: 400;
    line-height: 1;
    color: #9CA3AF;
    cursor: pointer;
    z-index: 2;
}
#exampleModal .select2-container--default .select2-selection--single .select2-selection__rendered .select2-selection__clear::before {
    content: none !important;
}
#exampleModal .select2-container--default .select2-selection--single .select2-selection__rendered .select2-selection__clear:hover {
    color: #6B7280;
}
#exampleModal .select2-container--default .select2-selection--single .select2-selection__arrow {
    position: absolute;
    top: 0;
    right: 0;
    height: 42px !important;
    width: 28px !important;
    display: flex !important;
    align-items: center;
    justify-content: center;
}
#exampleModal .select2-container--default .select2-selection--single .select2-selection__arrow b {
    position: static;
    margin: 0;
    border-color: #9CA3AF transparent transparent transparent;
}
#exampleModal .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
    border-color: transparent transparent #818CF8 transparent;
}
/* Multiselect chips + remove icon */
#exampleModal .select2-container--default .select2-selection--multiple {
    min-height: 42px;
    border: 1.5px solid #E5E7EB;
    border-radius: 10px;
    background: #ffffff;
    box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
}
#exampleModal .select2-container--default.select2-container--open .select2-selection--multiple,
#exampleModal .select2-container--default .select2-selection--multiple:focus {
    border-color: #818CF8;
    box-shadow: 0 0 0 3px rgba(129,140,248,0.15);
    outline: none;
}
#exampleModal .select2-container--default .select2-selection--multiple .select2-selection__rendered {
    display: flex !important;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
    padding: 6px 32px 6px 10px !important;
    min-height: 40px;
    line-height: 1.4;
}
#exampleModal .select2-container--default .select2-selection--multiple .select2-selection__choice {
    display: inline-flex !important;
    align-items: center;
    gap: 4px;
    padding: 2px 8px 2px 10px !important;
    margin: 0 !important;
    background: #EEF2FF;
    border: 1px solid #C7D2FE !important;
    border-radius: 999px;
    font-size: 12.5px;
    color: #3730A3;
    line-height: 1.4;
}
#exampleModal .select2-container--default .select2-selection--multiple .select2-selection__choice .select2-selection__choice__remove {
    position: static !important;
    top: auto !important;
    margin: 0 2px 0 0 !important;
    padding: 0 2px;
    font-family: inherit !important;
    font-size: 14px;
    font-weight: 700;
    line-height: 1;
    color: #6366F1 !important;
    border: 0;
    cursor: pointer;
}
#exampleModal .select2-container--default .select2-selection--multiple .select2-selection__choice .select2-selection__choice__remove::before {
    content: none !important;
}
#exampleModal .select2-container--default .select2-selection--multiple .select2-selection__choice .select2-selection__choice__remove:hover {
    color: #4338CA !important;
}
#exampleModal .select2-container--default .select2-selection--multiple .select2-search--inline .select2-search__field {
    margin: 0 !important;
    height: 28px;
    line-height: 28px;
}
/* Dropdown panel */
#exampleModal .select2-dropdown {
    border: 1.5px solid #E5E7EB;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12), 0 2px 8px rgba(0,0,0,0.06);
    overflow: hidden;
    z-index: 1071 !important;
}
#exampleModal .select2-search--dropdown {
    padding: 8px 10px;
}
#exampleModal .select2-search--dropdown .select2-search__field {
    pointer-events: auto !important;
    width: 100% !important;
    border: 1.5px solid #E5E7EB;
    border-radius: 8px;
    padding: 6px 10px;
    font-size: 13.5px;
    line-height: 1.4;
    box-sizing: border-box;
}
#exampleModal .datepicker-dropdown {
    z-index: 1065 !important;
}
#exampleModal .select2-results__option {
    font-size: 13.5px;
    color: #374151;
    padding: 10px 14px;
    transition: background 0.14s ease;
}
#exampleModal .select2-results__option--highlighted[aria-selected] {
    background: #EEF2FF;
    color: #4338CA;
}
#exampleModal .select2-results__option[aria-selected="true"] {
    background: #E0E7FF;
    color: #3730A3;
    font-weight: 600;
}

/* Date range row */
#exampleModal .fm-date-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}
@media (max-width: 360px) {
    #exampleModal .fm-date-row { grid-template-columns: 1fr; }
}

/* Divider */
#exampleModal .fm-divider {
    height: 1px;
    background: #E9EAEC;
    grid-column: 1 / -1;
    margin: 4px 0;
}

/* Footer */
#exampleModal .modal-footer {
    background: #ffffff;
    border-top: 1px solid #F1F3F6;
    padding: 16px 24px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    border-radius: 0 0 18px 18px;
}
#exampleModal .fm-reset-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 10px;
    border: 1.5px solid #E5E7EB;
    background: #F9FAFB;
    color: #6B7280;
    font-size: 13.5px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.18s ease;
}
#exampleModal .fm-reset-btn:hover {
    background: #F3F4F6;
    border-color: #D1D5DB;
    color: #374151;
}
#exampleModal .fm-search-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 28px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #4F46E5, #6366F1);
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(79,70,229,0.30);
}
#exampleModal .fm-search-btn:hover {
    background: linear-gradient(135deg, #4338CA, #4F46E5);
    box-shadow: 0 4px 14px rgba(79,70,229,0.40);
    transform: translateY(-1px);
}
#exampleModal .fm-search-btn:active {
    transform: translateY(0);
    box-shadow: 0 2px 6px rgba(79,70,229,0.25);
}

/* Activity list: same fields, inline under the filter bar (two rows) */
#exampleModal.activity-inline-filter {
    display: none;
    position: static;
    width: 100%;
    height: auto;
    overflow: visible;
    background: transparent;
}
#exampleModal.activity-inline-filter.is-open {
    display: block;
}
#exampleModal.activity-inline-filter .activity-inline-filter__inner {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px 14px;
    align-items: end;
    background: #ffffff;
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    padding: 12px 14px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.04);
}
#exampleModal.activity-inline-filter .modal-header {
    display: none;
}
#exampleModal.activity-inline-filter .modal-body,
#exampleModal.activity-inline-filter #filter,
#exampleModal.activity-inline-filter .fm-grid,
#exampleModal.activity-inline-filter .modal-footer {
    display: contents;
}
#exampleModal.activity-inline-filter .modal-footer {
    background: transparent;
    border: 0;
    padding: 0;
    border-radius: 0;
}
#exampleModal.activity-inline-filter .fm-reset-btn {
    display: none;
}
#exampleModal.activity-inline-filter .fm-field.fm-full:has(.fm-date-row) {
    grid-column: span 2;
}
#exampleModal.activity-inline-filter .fm-field.fm-full:not(:has(.fm-date-row)) {
    grid-column: auto;
}
#exampleModal.activity-inline-filter .fm-search-btn {
    width: 100%;
    height: 42px;
    justify-content: center;
    padding: 0 12px;
}
@media (max-width: 767px) {
    #exampleModal.activity-inline-filter .activity-inline-filter__inner {
        grid-template-columns: 1fr;
    }
    #exampleModal.activity-inline-filter .fm-field.fm-full:has(.fm-date-row) {
        grid-column: auto;
    }
}
.filter-action-btn.is-open {
    background: #EEF2FF;
    border-color: #818CF8;
    color: #4338CA;
}
/* ─────────────────────────────────────────────────────────────────── */
</style>

<?php if ($inlineActivityFilter) { ?>
<div id="exampleModal" class="activity-inline-filter<?= $activityFilterOpenOnLoad ? ' is-open' : '' ?>" data-open-on-load="<?= $activityFilterOpenOnLoad ? '1' : '0' ?>" hidden role="region" aria-label="Filter">
    <div class="activity-inline-filter__inner">
<?php } else { ?>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
<?php } ?>

            <!-- Header -->
            <div class="modal-header">
                <div class="fm-header-left">
                    <span class="fm-icon-wrap">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                        </svg>
                    </span>
                    <div>
                        <h5 class="modal-title" id="exampleModalLabel">Filter</h5>
                        <div class="fm-subtitle">Narrow down your results</div>
                    </div>
                </div>
                <button type="button" class="fm-close-btn" data-dismiss="modal" aria-label="Close">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <form id='filter'>
                    <div class="fm-grid">

                        <!-- CheckSheet Name -->
                        <div class="fm-field">
                            <label class="fm-label">CheckSheet Name</label>
                            <div class="fm-input-wrap">
                                <span class="fm-input-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/>
                                        <line x1="16" y1="13" x2="8" y2="13"/>
                                        <line x1="16" y1="17" x2="8" y2="17"/>
                                    </svg>
                                </span>
                                <input type="text" name="checksheet_name" class="form-control" placeholder="e.g. Safety Audit" value="<?= htmlspecialchars((string) (isset($_GET['checksheet_name']) ? $_GET['checksheet_name'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>

                        <!-- Ticket No -->
                        <div class="fm-field">
                            <label class="fm-label">Ticket No.</label>
                            <div class="fm-input-wrap">
                                <span class="fm-input-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/>
                                        <line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/>
                                    </svg>
                                </span>
                                <input type="text" name="ticket_no" class="form-control" placeholder="e.g. 86472" value="<?= htmlspecialchars((string) (isset($_GET['ticket_no']) ? $_GET['ticket_no'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>

                        <?php if(isset($showAnserFilter) && $showAnserFilter){ ?>
                        <!-- Main Form Answer -->
                        <div class="fm-field">
                            <label class="fm-label"><?= $mainFormAnswerLabel ?></label>
                            <div class="fm-input-wrap">
                                <span class="fm-input-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                </span>
                                <input type="text" name="main_answer" class="form-control" placeholder="<?= $mainFormAnswerLabel ?>" value="<?= htmlspecialchars((string) (isset($_GET['main_answer']) ? $_GET['main_answer'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                        <?php } ?>

                        <!-- Auditor Name -->
                        <div class="fm-field">
                            <label class="fm-label">Auditor Name</label>
                            <div class="fm-input-wrap">
                                <span class="fm-input-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                        <circle cx="12" cy="7" r="4"/>
                                    </svg>
                                </span>
                                <input type="text" name="auditor_name" class="form-control" placeholder="Auditor name" value="<?= htmlspecialchars((string) (isset($_GET['auditor_name']) ? $_GET['auditor_name'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>

                        <?php if(isset($showResourceFilter) && $showResourceFilter){ ?>
                        <!-- Resource Name -->
                        <div class="fm-field">
                            <label class="fm-label">Resource Name</label>
                            <div class="fm-input-wrap">
                                <span class="fm-input-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                                    </svg>
                                </span>
                                <input type="text" name="resource_name" class="form-control" placeholder="Resource name" value="<?= htmlspecialchars((string) (isset($_GET['resource_name']) ? $_GET['resource_name'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                        <?php } ?>

                        <!-- Unique No -->
                        <div class="fm-field">
                            <label class="fm-label">Unique No</label>
                            <div class="fm-input-wrap">
                                <span class="fm-input-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                    </svg>
                                </span>
                                <input type="text" name="unique_no" class="form-control" placeholder="Unique number" value="<?= htmlspecialchars((string) (isset($_GET['unique_no']) ? $_GET['unique_no'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>

                        <?php if($showAreaFilter){ ?>
                        <!-- Area -->
                        <div class="fm-field">
                            <label class="fm-label"><?=$areaFilterLabel?></label>
                            <div class="fm-input-wrap fm-select-wrap">
                                <select name="area" class="form-control" data-sf-manual-select2="1">
                                    <option value="">Select Area</option>
                                    <?php foreach($areasData as $area){ ?>
                                        <option value="<?=$area->department_id?>" <?=(isset($_GET['area']) && $_GET['area'] == $area->department_id ?'selected':'')?>><?=$area->department_name?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if($showLineFilter){ ?>
                        <!-- Line -->
                        <div class="fm-field">
                            <label class="fm-label"><?=$lineFilterLabel?></label>
                            <div class="fm-input-wrap fm-select-wrap">
                                <select name="line" class="form-control" data-sf-manual-select2="1">
                                    <option value="">Select Line</option>
                                    <?php foreach($linesData as $line){ ?>
                                        <option value="<?=$line->line_id?>" <?=(isset($_GET['line']) && $_GET['line'] == $line->line_id ?'selected':'')?>><?=$line->line_name?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if($showAuditDateFilter){ ?>
                        <!-- Audit Date range — full width -->
                        <div class="fm-field fm-full">
                            <label class="fm-label"><?=$auditDateFilterLabel?></label>
                            <div class="fm-date-row">
                                <div class="fm-input-wrap">
                                    <span class="fm-input-icon">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                                            <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                    </span>
                                    <input autocomplete="off" type="text" name="audit_from_date" class="form-control audit_date_filter" placeholder="From date" value="<?= htmlspecialchars((string) (isset($_GET['audit_from_date']) ? $_GET['audit_from_date'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                                <div class="fm-input-wrap">
                                    <span class="fm-input-icon">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                                            <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                    </span>
                                    <input autocomplete="off" type="text" name="audit_to_date" class="form-control audit_date_filter" placeholder="To date" value="<?= htmlspecialchars((string) (isset($_GET['audit_to_date']) ? $_GET['audit_to_date'] : ''), ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if(!$isDraftActivityList){ ?>
                        <!-- Status — full width (hidden on draft activity list) -->
                        <div class="fm-field fm-full">
                            <label class="fm-label">Status</label>
                            <div class="fm-input-wrap fm-select-wrap">
                                <?php if(isset($showAuditStatus) && $showAuditStatus){ ?>
                                    <select name="filter_status" class="form-control search_filter p-2" data-sf-manual-select2="1" id="">
                                        <option value="1" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 1 ?'selected':'')?>>Pending</option>
                                        <option value="2" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 2 ?'selected':'')?>>Approved</option>
                                        <option value="3" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 3 ?'selected':'')?>>Rejected</option>
                                    </select>
                                <?php } else { ?>
                                    <select name="filter_status" class="form-control search_filter p-2" data-sf-manual-select2="1" id="">
                                        <?php if($is_allfilter): //@kiran@30072024#ncsecondaryclosure ?>
                                            <option value="4" <?=(!isset($_GET['filter_status']) || (string)$_GET['filter_status'] === '4' ?'selected':'')?>>All</option>
                                        <?php endif; //end@kiran@30072024#ncsecondaryclosure ?>
                                        <option value="1" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 1 ?'selected':'')?>>Pending</option>
                                        <option value="2" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 2 ?'selected':'')?>>Completed</option>
                                        <?php if($showRejectedFilter): ?>
                                            <option value="3" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 3 ?'selected':'')?>>Rejected</option>
                                        <?php endif; ?>
                                    </select>
                                <?php } ?>
                            </div>
                        </div>
                        <?php } ?>

                        <input type="hidden" name="clearfilter" value="1">
                    </div><!-- /.fm-grid -->
                </form>
            </div><!-- /.modal-body -->

            <!-- Footer -->
            <div class="modal-footer">
                <button type="button" class="fm-reset-btn" data-dismiss="modal">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                    Cancel
                </button>
                <button type="button" class="fm-search-btn" onclick="return runFilterSearch();">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    Search
                </button>
            </div>

<?php if ($inlineActivityFilter) { ?>
    </div>
</div>
<?php } else { ?>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /#exampleModal -->
<?php } ?>

<!-- // start@mitesh@28042025#filter_btn_ttm -->
<script>
	(function () {
		var panel = document.getElementById('exampleModal');
		var slot = document.getElementById('activityInlineFilterSlot');
		if (!panel || !slot || !panel.classList.contains('activity-inline-filter')) {
			return;
		}
		slot.appendChild(panel);
		panel.hidden = false;
		if (panel.getAttribute('data-open-on-load') === '1') {
			panel.classList.add('is-open');
		}
	})();

	function setActivityInlineFilterOpen(isOpen) {
		var $panel = $('#exampleModal.activity-inline-filter');
		if (!$panel.length) {
			return;
		}
		$panel.toggleClass('is-open', isOpen);
		$('#filterBtn').toggleClass('is-open', isOpen).attr('aria-expanded', isOpen ? 'true' : 'false');
		if (isOpen && typeof initFilterModalSelect2 === 'function') {
			initFilterModalSelect2($panel);
		}
	}

	$(document).on('click', '#filterBtn', function (e) {
		if (!$('#exampleModal').hasClass('activity-inline-filter')) {
			return;
		}
		e.preventDefault();
		e.stopPropagation();
		setActivityInlineFilterOpen(!$('#exampleModal').hasClass('is-open'));
	});
	function withTtmCsrfToken(postData) {
		var hash = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : '';
		if (typeof window.applyCsrfToPostData === 'function') {
			return window.applyCsrfToPostData(postData, hash);
		}
		postData = postData || {};
		postData.csrf_token = hash;
		return postData;
	}
	window.withTtmCsrfToken = withTtmCsrfToken;

	function parseAuditFilterDate(str) {
		if (!str) return null;
		var parts = String(str).split('-');
		if (parts.length !== 3) return null;
		var day = parseInt(parts[0], 10);
		var month = parseInt(parts[1], 10) - 1;
		var year = parseInt(parts[2], 10);
		if (isNaN(day) || isNaN(month) || isNaN(year)) return null;
		var d = new Date(year, month, day);
		if (d.getFullYear() !== year || d.getMonth() !== month || d.getDate() !== day) {
			return null;
		}
		return d;
	}

	function syncAuditDateFilterConstraints() {
		var $from = $('#filter [name="audit_from_date"]');
		var $to = $('#filter [name="audit_to_date"]');
		if (!$from.length || !$to.length) return;

		var fromVal = $.trim($from.val());
		var toVal = $.trim($to.val());

		if (fromVal) {
			$to.datepicker('setStartDate', fromVal);
		} else {
			$to.datepicker('setStartDate', null);
		}
		if (toVal) {
			$from.datepicker('setEndDate', toVal);
		} else {
			$from.datepicker('setEndDate', null);
		}
	}

	function validateAuditDateFilter() {
		var $from = $('#filter [name="audit_from_date"]');
		var $to = $('#filter [name="audit_to_date"]');
		if (!$from.length || !$to.length) return true;

		var fromVal = $.trim($from.val());
		var toVal = $.trim($to.val());
		if (!fromVal || !toVal) return true;

		var fromD = parseAuditFilterDate(fromVal);
		var toD = parseAuditFilterDate(toVal);
		if (!fromD || !toD) return true;

		if (fromD.getTime() > toD.getTime()) {
			if (typeof toastr !== 'undefined') {
				toastr.error('To date cannot be earlier than From date.');
			} else {
				alert('To date cannot be earlier than From date.');
			}
			return false;
		}
		return true;
	}

	/** //@mitesh@20072026#TTM_Search - Listing quick search uses general_search POST only (modal #filter unchanged). */
	function getActivityGeneralSearchValue() {
		if (!$('#activityQuickSearch').length) {
			return '';
		}
		return $.trim($('#activityQuickSearch').val());
	}

	function applyActivityQuickSearch() {
		window.activityFilterAppliedViaPopup = false;
		$('.loadMore').attr('rel', 0);
		if (typeof searchFilter === 'function') {
			var activityType = (typeof activityListType !== 'undefined') ? activityListType : undefined;
			searchFilter(activityType);
		}
	}

	function initActivityQuickSearchPrev() {
		var $input = $('#activityQuickSearch');
		if ($input.length) {
			$input.data('prevQuickSearch', $.trim($input.val()));
		}
	}

	function onActivityQuickSearchInput() {
		var $input = $('#activityQuickSearch');
		if (!$input.length) {
			return;
		}
		var val = $.trim($input.val());
		var prev = $input.data('prevQuickSearch');
		if (typeof prev === 'undefined') {
			prev = val;
		}
		if (typeof syncActivityQuickSearchActions === 'function') {
			syncActivityQuickSearchActions();
		}
		if (val === '' && prev !== '') {
			applyActivityQuickSearch();
		}
		$input.data('prevQuickSearch', val);
	}

	$(function() {
		initActivityQuickSearchPrev();
	});
	$(document).on('input keyup paste cut', '#activityQuickSearch', onActivityQuickSearchInput);

	function runFilterSearch() {
		if (!validateAuditDateFilter()) {
			return false;
		}
		window.activityFilterAppliedViaPopup = true;
		if ($('#activityQuickSearch').length) {
			$('#activityQuickSearch').val('');
			if (typeof syncActivityQuickSearchActions === 'function') {
				syncActivityQuickSearchActions();
			}
		}
		if (typeof searchFilter === 'function') {
			var activityType = (typeof activityListType !== 'undefined') ? activityListType : undefined;
			searchFilter(activityType);
		}
		return false;
	}

	$(function(){
		var $auditFrom = $('#filter [name="audit_from_date"]');
		var $auditTo = $('#filter [name="audit_to_date"]');
		if ($auditFrom.length) {
			$auditFrom.add($auditTo).datepicker({
				format: 'dd-mm-yyyy',
				autoclose: true,
				todayHighlight: true,
				todayBtn: true,
				container: '#exampleModal',
				clearBtn: true,
			});
			$auditFrom.on('changeDate clearDate', function() {
				syncAuditDateFilterConstraints();
				var fromVal = $.trim($auditFrom.val());
				var toVal = $.trim($auditTo.val());
				if (fromVal && toVal && parseAuditFilterDate(fromVal) > parseAuditFilterDate(toVal)) {
					$auditTo.datepicker('update', '');
					$auditTo.val('');
				}
				syncAuditDateFilterConstraints();
			});
			$auditTo.on('changeDate clearDate', function(e) {
				var fromVal = $.trim($auditFrom.val());
				var picked = e.date;
				if (fromVal && picked) {
					var fromD = parseAuditFilterDate(fromVal);
					if (fromD && picked < fromD) {
						if (typeof toastr !== 'undefined') {
							toastr.error('To date cannot be earlier than From date.');
						} else {
							alert('To date cannot be earlier than From date.');
						}
						$auditTo.datepicker('update', '');
						$auditTo.val('');
					}
				}
				syncAuditDateFilterConstraints();
			});
			syncAuditDateFilterConstraints();
		}

		$(".filter-btn").click(function(){
			window.activityFilterAppliedViaPopup = false;
			// Set value + notify Select2 to update its display
			$("#filter [name='filter_status']").val($(this).data('value')).trigger('change');
			var activityType = (typeof activityListType !== 'undefined') ? activityListType : undefined;
			searchFilter(activityType);
		});
	});

	// ── Select2 init — must run after modal is visible so dimensions are correct ──
	function destroyFilterModalSelect2($modal) {
		$modal.find('select').each(function() {
			var $select = $(this);
			if ($select.hasClass('select2-hidden-accessible')) {
				$select.select2('destroy');
			}
		});
	}

	function hideFilterModalDatepickers() {
		$('#exampleModal .audit_date_filter').each(function() {
			var $input = $(this);
			if ($input.data('datepicker')) {
				$input.datepicker('hide');
			}
		});
	}

	function initFilterModalSelect2($modal) {
		var $fallbackParent = $modal.find('.modal-body');
		if (!$fallbackParent.length) {
			$fallbackParent = $modal.find('.modal-content');
		}

		var selectConfigs = [
			{
				selector: '[name="filter_status"]',
				options: { minimumResultsForSearch: -1 }
			},
			{
				selector: '[name="area"]',
				options: { placeholder: 'Select Area', allowClear: true, minimumResultsForSearch: 10 }
			},
			{
				selector: '[name="line"]',
				options: { placeholder: 'Select Line', allowClear: true, minimumResultsForSearch: 10 }
			}
		];

		selectConfigs.forEach(function(config) {
			var $select = $modal.find(config.selector);
			if (!$select.length) {
				return;
			}

			if ($select.hasClass('select2-hidden-accessible')) {
				$select.select2('destroy');
			}

			var $dropdownParent = $select.closest('.fm-input-wrap');
			if (!$dropdownParent.length) {
				$dropdownParent = $fallbackParent;
			}

			$select.select2($.extend({
				dropdownParent: $dropdownParent,
				width: '100%',
			}, config.options));
		});
	}

	$('#exampleModal').on('select2:opening select2:open', 'select', function() {
		hideFilterModalDatepickers();
		$(this).closest('.fm-field').addClass('is-select-open');
	});

	$('#exampleModal').on('select2:close', 'select', function() {
		$(this).closest('.fm-field').removeClass('is-select-open');
	});

	$('#exampleModal').on('mousedown', '.select2-container, .select2-dropdown', function(e) {
		e.stopPropagation();
		hideFilterModalDatepickers();
	});

	$('#exampleModal').on('shown.bs.modal', function() {
		initFilterModalSelect2($(this));
	});

	$('#exampleModal').on('hidden.bs.modal', function() {
		if ($(this).hasClass('activity-inline-filter')) {
			return;
		}
		destroyFilterModalSelect2($(this));
	});

	$(function () {
		if ($('#exampleModal.activity-inline-filter.is-open').length) {
			setActivityInlineFilterOpen(true);
		}
	});

	function makeFilterBtnActive()
	{
		let filterStatusValue = $("#filter [name='filter_status']").val();
		$(".filter-btn").removeClass('filter-btn-selected');
		$(`.filter-btn[data-value='${filterStatusValue}']`).addClass('filter-btn-selected');

		// Sync redesigned status chips (All / Pending / Completed)
		if ($('.status-filter-btn').length) {
			$('.status-filter-btn').removeClass('active');
			$(`.status-filter-btn[data-value='${filterStatusValue}']`).addClass('active');
		}
	}

	function setClearFilterQueryParam(value)
	{
		var queryParams = new URLSearchParams(window.location.search);
		queryParams.set('clearfilter', String(value));
		var newUrl = window.location.origin + window.location.pathname + '?' + queryParams.toString();
		window.history.pushState({ path: newUrl }, '', newUrl);
	}

	function showClearFilterButton()
	{
		if ($('#clear_filter').length) {
			$('#clear_filter').css('display', 'inline-flex');
		}
	}

	function shouldHideClearFilterForGeneralSearch(filledFields)
	{
		if (!$('#activityQuickSearch').length) {
			return false;
		}
		if (window.activityFilterAppliedViaPopup) {
			return false;
		}
		if (!getActivityGeneralSearchValue()) {
			return false;
		}

		var modalFilterFields = [
			'checksheet_name', 'ticket_no', 'main_answer', 'auditor_name',
			'resource_name', 'unique_no', 'area', 'line', 'audit_from_date', 'audit_to_date'
		];
		for (var i = 0; i < filledFields.length; i++) {
			if (filledFields[i].name === 'filter_status' || filledFields[i].name === 'clearfilter') {
				continue;
			}
			if (modalFilterFields.indexOf(filledFields[i].name) !== -1 && filledFields[i].value !== '') {
				return false;
			}
		}
		return true;
	}

	var ACTIVITY_MODAL_FILTER_FIELD_NAMES = [
		'checksheet_name', 'ticket_no', 'main_answer', 'auditor_name',
		'resource_name', 'unique_no', 'area', 'line', 'audit_from_date', 'audit_to_date'
	];

	function isActivityMobileView() {
		return window.matchMedia && window.matchMedia('(max-width: 767px)').matches;
	}

	function getActivityFilledFilterFields(formDataArray) {
		var ignoreFields = ['clearfilter'];
		return (formDataArray || []).filter(function(item) {
			return item.value !== '' && ignoreFields.indexOf(item.name) === -1;
		});
	}

	function hasActivityModalFilterFields(filledFields) {
		for (var i = 0; i < filledFields.length; i++) {
			if (ACTIVITY_MODAL_FILTER_FIELD_NAMES.indexOf(filledFields[i].name) !== -1) {
				return true;
			}
		}
		return false;
	}

	/** Activity list: desktop = prior rules; mobile = Clear Filter only after modal filter search. */
	function updateActivityClearFilterVisibility(formDataArray) {
		if (!$('#clear_filter').length) {
			return;
		}

		formDataArray = formDataArray || $('#filter').serializeArray();
		var filledFields = getActivityFilledFilterFields(formDataArray);

		if (!filledFields.length) {
			$('#clear_filter').hide();
			setClearFilterQueryParam(0);
			return;
		}

		if (shouldHideClearFilterForGeneralSearch(filledFields)) {
			$('#clear_filter').hide();
			setClearFilterQueryParam(0);
			return;
		}

		if ($('#activityQuickSearch').length && isActivityMobileView()) {
			if (hasActivityModalFilterFields(filledFields)) {
				showClearFilterButton();
			} else {
				$('#clear_filter').hide();
				setClearFilterQueryParam(0);
			}
			return;
		}

		if (
			filledFields.length === 1 &&
			filledFields[0].name === 'filter_status'
		) {
			$('#clear_filter').hide();
			setClearFilterQueryParam(0);
			return;
		}

		showClearFilterButton();
	}

	function isTtmListingPage() {
		return document.body.classList.contains('ttm-page-ui')
			|| (window.location.pathname && window.location.pathname.indexOf('/tasktome/') !== -1);
	}

	function hideClearButton(formDataArray) {
		/* @mitesh@20072026#TTM_Search - TTM uses own clear-visibility; Activity keeps its rules (incl. mobile + general_search).
		   TTM must not use that path — it was hiding Clear Filter after modal search. */
		if ($('#activityQuickSearch').length
			&& typeof updateActivityClearFilterVisibility === 'function'
			&& !isTtmListingPage()) {
			updateActivityClearFilterVisibility(formDataArray);
			return;
		}

		if (!$('#clear_filter').length) {
			return;
		}

		var filledFields = getActivityFilledFilterFields(formDataArray);

		if (!filledFields.length) {
			$('#clear_filter').hide();
			return;
		}

		if (shouldHideClearFilterForGeneralSearch(filledFields)) {
			$('#clear_filter').hide();
			return;
		}

		if (
			filledFields.length === 1 &&
			filledFields[0].name === 'filter_status'
		) {
			$('#clear_filter').hide();
			return;
		}

		if (hasActivityModalFilterFields(filledFields)) {
			showClearFilterButton();
			return;
		}

		showClearFilterButton();
	}

	/** Keep modal status select in sync with the active All/Pending/Completed chip. */
	function syncTtmFilterStatusFromActiveChip() {
		if (!isTtmListingPage()) {
			return;
		}
		var $active = $('.status-filter-btn.active').first();
		if (!$active.length) {
			return;
		}
		var statusVal = $active.data('value');
		if (statusVal === undefined || statusVal === null || statusVal === '') {
			return;
		}
		var $statusSelect = $("#filter [name='filter_status']");
		if ($statusSelect.length) {
			$statusSelect.val(String(statusVal));
		}
	}

	$(function() {
		syncTtmFilterStatusFromActiveChip();
	});

	$(document).on('click', '#clear_filter', function(e) {
		if (!isTtmListingPage()) {
			return;
		}
		e.preventDefault();
		e.stopImmediatePropagation();

		var href = $(this).attr('href');
		if (!href) {
			return;
		}

		/* Reset modal + quick search so a soft reload cannot re-send old filters */
		var $filterForm = $('#filter');
		if ($filterForm.length) {
			$filterForm.find('input[type="text"], input[type="hidden"]').each(function() {
				if (this.name === 'clearfilter') {
					this.value = '1';
					return;
				}
				if (this.name === 'filter_status') {
					return;
				}
				$(this).val('');
			});
			$filterForm.find('select').each(function() {
				if (this.name === 'filter_status') {
					return;
				}
				$(this).val('').trigger('change');
			});
		}
		if ($('#activityQuickSearch').length) {
			$('#activityQuickSearch').val('').data('prevQuickSearch', '');
		}
		syncTtmFilterStatusFromActiveChip();

		var sep = href.indexOf('?') === -1 ? '?' : '&';
		window.location.assign(href + sep + 'clearfilter=0');
	});

	$(document).on('change', '[name="area"]', function(){
		var areaId = $(this).val() ? $(this).val() : '';
		
		$.ajax({
			url: site_url + 'api/v3/formviaform/task-to-me/get-line-list?user_id=<?=$this->user_id?>&module_id=<?=$this->module_id?>&area_id=' + areaId,
			type: 'GET',
			success: function(response) {
				var lines = response.Root;
				var lineSelect = $('select[name="line"]');
				lineSelect.empty();
				lineSelect.append('<option value="">Select Line</option>');
				lines.forEach(function(line) {
					lineSelect.append('<option value="' + line.line_id + '">' + line.line_name + '</option>');
				});
				// Notify Select2 to rebuild its options list
				lineSelect.trigger('change');
			},
			error: function() {
				console.error('Failed to fetch lines for the selected area.');
			}
		});
		
	});
</script>
<!-- // end@mitesh@28042025#filter_btn_ttm -->