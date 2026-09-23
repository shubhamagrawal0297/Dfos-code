<?php
//@mitesh@16092026#MismatchPqcsViewReport - view/download only; Report/Download same as upload_excel_new viewer
$this->load->view("layout/header");
$redirect_url = $this->input->get('redirect');
//@mitesh@16092026#MismatchPqcsViewReport - Back to Mismatch list (or referer)
if (!empty($redirect_url)) {
    $back_url = urldecode($redirect_url);
} elseif (!empty($_SERVER['HTTP_REFERER'])) {
    $back_url = $_SERVER['HTTP_REFERER'];
} else {
    $back_url = site_url('admin/formviaform/gui/flow');
}
$showPqcs1 = ((int) $auditCount > 0);
$showPqcs2 = ((int) $mainFormAuditCount > 0);
?>
<style type="text/css">
    .pqcs-wizard-page {
        max-width: none;
        width: 100%;
        margin: 0 0 24px;
        box-sizing: border-box;
    }
    .pqcs-page-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
        width: 100%;
    }
    .pqcs-page-head h4 {
        margin: 0;
        color: #1e3a8a;
        font-weight: 700;
        font-size: 20px;
        text-align: left;
        flex: 1 1 auto;
        min-width: 0;
    }
    .pqcs-page-head__actions {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-left: auto;
        flex-shrink: 0;
    }
    .pqcs-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        height: auto;
        min-height: 32px;
        border-radius: 6px;
        border: 1px solid #5570F1;
        background: transparent;
        color: #5570F1;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        text-transform: none;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        box-shadow: none;
        flex-shrink: 0;
        margin: 0;
    }
    .pqcs-back-btn:hover {
        background: rgba(85, 112, 241, 0.06);
        border-color: #5570F1;
        color: #4461E8;
        text-decoration: none;
    }
    .pqcs-back-btn__chev {
        font-size: 15px;
        line-height: 1;
        font-weight: 400;
    }
    .pqcs-step-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 16px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }
    .pqcs-step-card__head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 18px;
        background: #f8fafc;
    }
    .pqcs-step-card__title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }
    .pqcs-step-card__sub {
        margin: 2px 0 0;
        font-size: 12px;
        color: #6b7280;
    }
    .pqcs-step-card__actions {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        margin: 0;
        justify-content: flex-end;
        flex-shrink: 0;
    }
    .pqcs-step-card__actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 36px;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        margin: 0;
        box-shadow: none;
        text-decoration: none;
        line-height: 1.2;
    }
    .pqcs-step-card__actions .btn svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }
    .pqcs-step-card__actions .btn-success,
    .pqcs-step-card__actions a.btn.btn-success {
        background: #2563eb !important;
        border: 1px solid #2563eb !important;
        color: #fff !important;
    }
    .pqcs-step-card__actions .btn-success:hover,
    .pqcs-step-card__actions a.btn.btn-success:hover {
        background: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        color: #fff !important;
    }
    .pqcs-step-card__actions .btn-primary,
    .pqcs-step-card__actions a.btn.btn-primary {
        background: #1e3a8a !important;
        border: 1px solid #1e3a8a !important;
        color: #fff !important;
    }
    .pqcs-step-card__actions .btn-primary:hover,
    .pqcs-step-card__actions a.btn.btn-primary:hover {
        background: #172554 !important;
        border-color: #172554 !important;
        color: #fff !important;
    }
</style>

<?php $this->load->view("layout/flash_messages"); ?>
<div class="m-content pqcs-wizard-page">
    <div class="pqcs-page-head">
        <h4><?= htmlspecialchars($form_data->fvf_main_form_name, ENT_QUOTES, 'UTF-8'); ?></h4>
        <div class="pqcs-page-head__actions">
            <a href="<?= htmlspecialchars($back_url, ENT_QUOTES, 'UTF-8'); ?>" class="pqcs-back-btn">
                <span class="pqcs-back-btn__chev" aria-hidden="true">&lt;</span>
                Back
            </a>
        </div>
    </div>

    <?php if ($showPqcs1) { ?>
    <div class="pqcs-step-card">
        <div class="pqcs-step-card__head">
            <div>
                <h5 class="pqcs-step-card__title">PQCS 1</h5>
                <p class="pqcs-step-card__sub">View or download the PQCS 1 file.</p>
            </div>
            <div class="pqcs-step-card__actions">
                <a href="<?= $staticReports['hero_pqcs1_sample']; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 7h8M8 12h8M8 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 3.75h9.5L18 6.25V20.25a.75.75 0 0 1-.75.75H6.75A.75.75 0 0 1 6 20.25V3.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    Report
                </a>
                <?php
                $file_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx";
                if (file_exists($file_path)) {
                    $file_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS1.xlsx");
                    ?>
                    <a class="btn btn-primary" target="_blank" rel="noopener noreferrer" href="<?= $file_url ?>">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 4v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 11l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        Download
                    </a>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
    <?php } ?>

    <?php if ($showPqcs2) { ?>
    <div class="pqcs-step-card">
        <div class="pqcs-step-card__head">
            <div>
                <h5 class="pqcs-step-card__title">PQCS 2</h5>
                <p class="pqcs-step-card__sub">View or download the PQCS 2 file.</p>
            </div>
            <div class="pqcs-step-card__actions">
                <a href="<?= $staticReports['PQCS_2_Satyam_Auto']; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 7h8M8 12h8M8 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 3.75h9.5L18 6.25V20.25a.75.75 0 0 1-.75.75H6.75A.75.75 0 0 1 6 20.25V3.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    Report
                </a>
                <?php
                $file2_path = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx";
                if (file_exists($file2_path)) {
                    $file2_url = site_url("uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/PQCS2.xlsx");
                    echo '<a class="btn btn-primary" target="_blank" rel="noopener noreferrer" href="' . $file2_url . '"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 4v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 11l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 19h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> Download</a>';
                }
                ?>
            </div>
        </div>
    </div>
    <?php } ?>

    <?php if (isset($staticReports['pqcs_combined_report']) && $department == "HMCL" && $showPqcs2) { ?>
    <div class="pqcs-step-card">
        <div class="pqcs-step-card__head">
            <div>
                <h5 class="pqcs-step-card__title">Combined Report</h5>
                <p class="pqcs-step-card__sub">Open the combined PQCS report.</p>
            </div>
            <div class="pqcs-step-card__actions">
                <a href="<?= $staticReports['pqcs_combined_report']; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success pqcs-combined-report">
                    Combined Report
                </a>
            </div>
        </div>
    </div>
    <?php } ?>
</div>
<?php $this->load->view("layout/footer"); ?>
