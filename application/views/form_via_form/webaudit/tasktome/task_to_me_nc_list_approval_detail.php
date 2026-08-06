<?php
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url() . 'admin/web/formviaform/tasktome/nc-audit-list';
}
$data = !empty($nc_list) ? $nc_list[0] : null;

if (!function_exists('ttm_nc_status_text_color')) {
    function ttm_nc_status_text_color($backgroundColor)
    {
        $normalized = strtolower(ltrim(trim((string) $backgroundColor), '#'));
        $greenBackgrounds = ['28a745', '198754', '10b981', '059669', '2e7d32', '4caf50'];

        return in_array($normalized, $greenBackgrounds, true) ? '#ffffff' : '#111827';
    }
}

$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/datatable_custom.css">
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<style>
    a:hover { text-decoration: none; }

    .hidden {
        display: none;
    }

    .m-body .m-content.ttm-nc-approval-tabular-page {
        padding: 3px 0 0;
        background: #F2F3F8 !important;
    }

    .ttm-nc-approval-tabular-page .activity-detail-portlet {
        background: transparent;
        border: none;
        box-shadow: none;
        overflow: visible;
        margin-bottom: 0;
    }

    .ttm-nc-approval-tabular-page .activity-detail-portlet > .m-portlet__head.activity-detail-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 16px 18px 14px !important;
        margin-bottom: 18px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .ttm-nc-approval-tabular-page .activity-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }

    .ttm-nc-approval-tabular-page .activity-detail-portlet > .m-portlet__body.activity-detail-body {
        padding: 0 !important;
        background: transparent;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__text {
        min-width: 0;
        flex: 1;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__subtitle {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748B;
        line-height: 1.45;
        word-break: break-word;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        flex-shrink: 0;
        margin-left: auto;
    }

    .ttm-nc-approval-tabular-page .nc-detail-action-report-btn,
    .ttm-nc-approval-tabular-page .nc-detail-dynamic-btn {
        display: inline-flex;
        align-items: center;
        height: 38px;
        padding: 0 14px;
        border-radius: 9px;
        border: 1.5px solid #5570F1;
        background: #5570F1;
        color: #fff;
        font-size: 13.5px;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
    }

    .ttm-nc-approval-tabular-page .nc-detail-action-report-btn:hover,
    .ttm-nc-approval-tabular-page .nc-detail-dynamic-btn:hover {
        background: #4461E8;
        border-color: #4461E8;
        color: #fff;
        text-decoration: none;
    }

    .ttm-nc-approval-tabular-page .sf-flow-table-area {
        --sf-flow-row-gutter: 12px;
        --sf-flow-section-gap: 18px;
        padding: 0 !important;
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
    }

    .ttm-nc-approval-tabular-page .sf-flow-table-area .dataTables_wrapper {
        gap: var(--sf-flow-section-gap, 18px);
    }

    .ttm-nc-approval-tabular-page .sf-dt-table-panel,
    .ttm-nc-approval-tabular-page .sf-dt-table-panel .dataTables_scroll,
    .ttm-nc-approval-tabular-page .sf-dt-table-panel .dataTables_scrollBody {
        border: none !important;
        box-shadow: none;
    }

    .ttm-nc-approval-tabular-page .sf-dt-table-panel table.dataTable {
        border: none !important;
    }

    .ttm-nc-approval-tabular-page #sample_1 > thead,
    .ttm-nc-approval-tabular-page #sample_1 thead th,
    .ttm-nc-approval-tabular-page .dataTables_scrollHead thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        border-color: #e2e8f0 !important;
    }

    .ttm-nc-approval-tabular-page #sample_1 thead th.th-status,
    .ttm-nc-approval-tabular-page .dataTables_scrollHead thead th.th-status {
        text-align: center;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td {
        padding: 14px 12px !important;
        font-size: 13px;
        font-weight: 400;
        color: #374151;
        line-height: 1.5;
        vertical-align: top;
        border-color: #eef2f7 !important;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-checkbox {
        width: 56px;
        min-width: 56px;
        max-width: 56px;
        text-align: center;
        vertical-align: middle;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-question,
    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-answer,
    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-wrap {
        white-space: normal !important;
        min-width: 180px;
        max-width: 360px;
        word-break: break-word;
        overflow-wrap: anywhere;
        overflow: hidden !important;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-question {
        min-width: 220px;
        max-width: 420px;
        color: #1F2937;
        font-weight: 500;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-answer {
        min-width: 200px;
        max-width: 380px;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-status {
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody td.td-status .ttm-nc-status-pill {
        margin: 0 auto;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody tr:hover td {
        background: #f8fafc !important;
    }

    .ttm-nc-approval-tabular-page table.dataTable tbody tr[style*="background-color"]:hover td {
        filter: brightness(0.98);
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-actions {
        display: none;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 18px;
        padding: 16px 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-actions.is-visible {
        display: flex;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 120px;
        height: 40px;
        padding: 0 20px;
        border-radius: 9px;
        border: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn--approve {
        background: #10B981;
        color: #fff;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.24);
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn--approve:hover {
        background: #059669;
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn--reject {
        background: #EF4444;
        color: #fff;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.22);
    }

    .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn--reject:hover {
        background: #DC2626;
    }

    .ttm-nc-approval-tabular-page .dataTables_wrapper > .d-flex {
        justify-content: flex-start !important;
        align-items: center !important;
        padding-left: var(--sf-flow-row-gutter, 12px) !important;
    }

    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter {
        float: none !important;
        margin: 0 !important;
        text-align: left !important;
    }

    .ttm-nc-approval-tabular-page #sample_1_filter label {
        position: relative !important;
        display: block !important;
        width: 100%;
        max-width: 320px;
        margin: 0 !important;
    }

    .ttm-nc-approval-tabular-page #sample_1_filter img {
        display: none !important;
    }

    .ttm-nc-approval-tabular-page #sample_1_filter input[type="search"],
    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter input[type="search"] {
        box-sizing: border-box !important;
        width: 260px !important;
        min-width: 260px !important;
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

    .ttm-nc-approval-tabular-page #sample_1_filter input[type="search"]::placeholder,
    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter input[type="search"]::placeholder {
        color: #94a3b8;
    }

    .ttm-nc-approval-tabular-page #sample_1_filter input[type="search"]:focus,
    .ttm-nc-approval-tabular-page .dataTables_wrapper .dataTables_filter input[type="search"]:focus {
        outline: none;
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    @media (max-width: 767px) {
        .m-body .m-content.ttm-nc-approval-tabular-page {
            padding: 16px 12px;
        }

        .ttm-nc-approval-tabular-page .ttm-nc-detail-header {
            flex-direction: column;
            align-items: stretch;
        }

        .ttm-nc-approval-tabular-page .ttm-nc-detail-header__actions {
            margin-left: 0;
            justify-content: flex-start;
        }

        .ttm-nc-approval-tabular-page .ttm-nc-bulk-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .ttm-nc-approval-tabular-page .ttm-nc-bulk-btn {
            width: 100%;
        }
    }
</style>
<script>document.body.classList.add('activity-page-ui', 'sf-flow-page', 'ttm-nc-approval-tabular-page');</script>
<div class="m-content sf-flow-page ttm-nc-approval-tabular-page">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet rounded-12">
        <div class="m-portlet__head activity-detail-head">
            <div class="m-portlet__head-caption">
                <div class="ttm-nc-detail-header">
                    <div class="ttm-nc-detail-header__text">
                        <h1 class="ttm-nc-detail-header__title">NC Audit List Details</h1>
                        <?php if ($data && !empty($data->form_name)) { ?>
                            <p class="ttm-nc-detail-header__subtitle"><?= $data->form_name ?></p>
                        <?php } ?>
                    </div>
                    <div class="ttm-nc-detail-header__actions">
                        <?php
                        if ($dynamic_button) {
                            foreach ($dynamicButtonData as $dynamic_button_data) {
                                ?>
                                <a target="<?= $dynamic_button_data->disp_new_tab == 0 ? '_self' : '_blank' ?>" class="nc-detail-dynamic-btn" href="<?= $dynamic_button_data->button_url ?>"><?= $dynamic_button_data->button_name ?></a>
                                <?php
                            }
                        }
                        if ($_SERVER['HTTP_HOST'] == HERO_URL) {
                            $selectedModuleId = $this->module_id;
                            $moduleDepartment = $this->db->query("SELECT module_department FROM modules WHERE module_id = ($selectedModuleId)")->row();
                            if ($moduleDepartment) {
                                $modDept = $moduleDepartment->module_department;
                                if (in_array($modDept, [2])) {
                                    ?>
                                    <a target="_blank" class="nc-detail-action-report-btn" href="https://dfos.heromotocorp.com/dfos/admin/bold-report/view?reporturl=https://dfosreport.heromotocorp.com/reporting/site/site1/reports/252650af-d38c-4c7e-a88d-777ebd04246d/Hero_moto_corp/Hero%20Action%20Plan%20report?audit_id=<?= $audit_id ?>">Action Report</a>
                                    <?php
                                }
                            }
                        }
                        ?>
                        <a href="<?= $backUrl ?>" class="activity-detail-back-btn">
                            <span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body activity-detail-body">
            <?php $this->load->view('layout/flash_messages'); ?>
            <div id="tabular-view">
                <form action="<?= site_url(); ?>admin/web/formviaform/auditStatus" method="post">
                    <div class="sf-flow-table-area sf-flow-table-area--loading" id="nc_approval_table_container">
                        <div id="nc_approval_table_skeleton" class="sf-flow-table-skeleton" aria-hidden="true">
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                            <div class="sf-flow-table-skeleton__row"></div>
                        </div>
                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="sf-id-cell sf-id-cell--head">
                                            <input type="checkbox" name="" class="selectAllCheckbox" id="selectAll" title="Select All">
                                            <span class="sf-id-cell__label">Select</span>
                                        </div>
                                    </th>
                                    <th><?= $dynamic_labels->app_question ? $dynamic_labels->app_question : 'Question' ?></th>
                                    <?php
                                    //@mitesh@11022026#AnswerRemarkColumn
                                    if ($_SERVER['HTTP_HOST'] == HERO_URL) {
                                        ?>
                                        <th>Process No</th>
                                        <?php
                                    }
                                    ?>
                                    <?php if ($data && $data->answer !== '') { ?>
                                        <th><?= $dynamic_labels->app_answer ? $dynamic_labels->app_answer : 'Answer';  ?></th>
                                    <?php } ?>
                                    <!-- @mitesh@10022026#AnswerRemarkColumn -->
                                    <th><?= ($_SERVER['HTTP_HOST'] == HERO_URL) ? 'NC Observation' : 'Answer Remark'; ?></th>
                                    <?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
                                        <th><?= $dynamic_labels->submitted_by_list ?></th>
                                    <?php } ?>
                                    <?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
                                        <th><?= $dynamic_labels->audit_date_list ?></th>
                                    <?php } ?>
                                    <?php
                                    if (!empty($nc_list) && $nc_list[0]->nc_form_id != '') {
                                        $this->db->select("fvf_main_field_name");
                                        $this->db->from('form_via_form_main_fields');
                                        $this->db->where('fvf_main_form_id', $nc_list[0]->nc_form_id);
                                        $query = $this->db->get();
                                        $closureFormQuestions = $query->result();
                                        $questionNumRows = $query->num_rows();
                                        foreach ($closureFormQuestions as $row) { ?>
                                            <th><?php echo $row->fvf_main_field_name; ?></th>
                                        <?php }
                                    } ?>
                                    <th class="th-status">NC Closure Status</th>
                                    <th class="th-status">Sent for Approval Status</th>
                                    <th class="th-status">Approval Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1;
                                foreach ($nc_list as $data) :

                                    $moduleId = $this->Sitefunction->fetchData("form_via_form_main_audit_answers", array("fvf_main_ans_id" => $data->fvf_main_form_id))[0] ?? "";

                                    $this->db->select("a.fvf_main_audit_id,ans.*");
                                    $this->db->from('form_via_form_main_audits a');
                                    $this->db->join('form_via_form_main_audit_answers ans', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
                                    $this->db->where('nc_id', $data->answer_id);
                                    $this->db->order_by('a.fvf_main_audit_id', 'DESC');
                                    $query = $this->db->get();
                                    $auditDetails1 = $query->result();
                                    $numRows = $query->num_rows();
                                    ?>
                                    <tr style="<?php
                                    if ($data->process_cate_auditcolor != "") {
                                        echo "background-color: $data->process_cate_auditcolor;";
                                    } else {
                                        if ($data->task_status == 1) {
                                            //echo "background-color: #ffc107;";
                                        } elseif ($data->task_status == 2) {
                                            //echo "background-color: #28a745;";
                                        }
                                    }
                                    ?>color:black;">
                                        <td class="td-checkbox">
                                            <?php if ($data->show_checkbox == 1) { ?>
                                                <input type="checkbox" name="approveAudit[]" class="rowCheckbox" id="approveAudit<?= $i ?>" onclick="checkBox()" value="<?php echo $data->answer_id; ?>">
                                            <?php } ?>
                                            <input type="hidden" name="userId" value="<?php echo $data->user_id; ?>">
                                        </td>
                                        <td class="td-question"><?= $data->question_name ?></td>
                                        <?php
                                        if ($_SERVER['HTTP_HOST'] == HERO_URL) {
                                            $sectionName = $data->fvf_section_name ?? '';
                                            $sectionName = explode("-", $sectionName);
                                            $processNo = isset($sectionName[0]) ? trim($sectionName[0]) : "-";
                                            ?>
                                            <td><?= is_numeric($processNo) ? $processNo : '-'; ?></td>
                                            <?php
                                        }
                                        ?>
                                        <?php if ($data->answer !== '') { ?>
                                            <td class="td-answer"><?= $data->answer ?></td>
                                        <?php } ?>
                                        <!-- @mitesh@10022026-#AnswerRemarkColumn -->
                                        <td class="td-wrap"><?= $data->answer_remark ?? ''; ?></td>
                                        <?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
                                            <td><?= $data->audited_by ?></td>
                                        <?php } ?>
                                        <?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
                                            <td><?= (new DateTime($data->audit_date))->format('d F Y \a\t h:i a') ?></td>
                                        <?php } ?>
                                        <?php
                                        $statusText = '';
                                        $backgroundColor = '';

                                        if ($data->process_cate_auditcolor != "") {
                                            $backgroundColor = $data->process_cate_auditcolor;
                                        } else {
                                            if ($data->task_status == 1) {
                                                $statusText = 'Pending';
                                                $backgroundColor = '#ffc107';
                                            } elseif ($data->task_status == 2) {
                                                if ($_SERVER['HTTP_HOST'] == HERO_URL) {
                                                    $statusText = 'Submitted';
                                                    $backgroundColor = '#90ee90';
                                                } else {
                                                    $statusText = 'Completed';
                                                    $backgroundColor = '#28a745';
                                                }
                                            }
                                        }
                                        if ($data->is_remark_checked == 1) {
                                            $sentForApprovalStatus = 'Sent for approval';
                                            $sentForApprovalStatusbackgroundColor = '#9AB9EB';
                                        } else {
                                            $sentForApprovalStatus = 'Closed';
                                            $sentForApprovalStatusbackgroundColor = '#28a745';
                                        }

                                        if ($data->nc_approve_status == 1) {
                                            $approveStatus = 'Approved';
                                            $approveStatusbackgroundColor = '#28a745';
                                        } elseif ($data->nc_approve_status == 2) {
                                            $approveStatus = 'Reject';
                                            $approveStatusbackgroundColor = '#f4516c';
                                        } elseif ($data->nc_approve_status == 3) {
                                            $approveStatus = 'Return';
                                            $approveStatusbackgroundColor = '#ffc107';
                                        } else {
                                            $approveStatus = 'Pending';
                                            $approveStatusbackgroundColor = '#ffc107';
                                        }

                                        $closureStatusTextColor = ttm_nc_status_text_color($backgroundColor);
                                        $sentForApprovalStatusTextColor = ttm_nc_status_text_color($sentForApprovalStatusbackgroundColor);
                                        $approveStatusTextColor = ttm_nc_status_text_color($approveStatusbackgroundColor);
                                        ?>
                                        <?php $i = 0;
                                        for ($k = 1; $k <= $questionNumRows; $k++) {
                                            if ($auditDetails1[$i]->answer != '') {
                                                $ans = $auditDetails1[$i]->answer;
                                            } else {
                                                $ans = '';
                                            } ?>
                                            <td class="td-wrap"><?php echo $ans; ?></td>
                                            <?php $i++;
                                        } ?>
                                        <td class="td-status">
                                            <span class="btn btn-status ttm-nc-status-pill" style="background-color: <?= $backgroundColor; ?>; color: <?= $closureStatusTextColor; ?>;"><?= $statusText; ?></span>
                                        </td>
                                        <td class="td-status">
                                            <span class="btn btn-status ttm-nc-status-pill" style="background-color: <?= $sentForApprovalStatusbackgroundColor; ?>; color: <?= $sentForApprovalStatusTextColor; ?>;"><?= $sentForApprovalStatus; ?></span>
                                        </td>
                                        <td class="td-status">
                                            <span class="btn btn-status ttm-nc-status-pill" style="background-color: <?= $approveStatusbackgroundColor; ?>; color: <?= $approveStatusTextColor; ?>;"><?= $approveStatus; ?></span>
                                        </td>
                                    </tr>
                                    <?php $i++;
                                endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="ttm-nc-bulk-actions" id="ttmNcBulkActions">
                        <input type="submit" value="Approve" name="action" id="approvalButton" class="ttm-nc-bulk-btn ttm-nc-bulk-btn--approve">
                        <input type="submit" value="Reject" name="action" id="rejectButton" class="ttm-nc-bulk-btn ttm-nc-bulk-btn--reject">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal', ['showAnserFilter' => false, 'showResourceFilter' => false]); ?>

<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/DatatableJsCss'); ?>

<script>
function wrapNcApprovalDataTableFooter(tableSelector) {
    var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
    if (!$wrapper.length) {
        return;
    }

    var $scroll = $wrapper.children('.dataTables_scroll').first();
    if ($scroll.length && !$scroll.parent().hasClass('sf-dt-table-panel')) {
        $scroll.wrap('<div class="sf-dt-table-panel"></div>');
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

function syncNcApprovalTableHorizontalScroll(tableSelector) {
    var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
    if (!$wrapper.length) {
        return;
    }

    var $scrollBody = $wrapper.find('.dataTables_scrollBody');
    var $scrollHead = $wrapper.find('.dataTables_scrollHead');

    if (!$scrollBody.length || !$scrollHead.length) {
        return;
    }

    $scrollHead.scrollLeft($scrollBody.scrollLeft());
    $scrollBody.off('scroll.ncApprovalSync').on('scroll.ncApprovalSync', function() {
        $scrollHead.scrollLeft(this.scrollLeft);
    });
}

var ncApprovalTableSkeletonHidden = false;

function hideNcApprovalTableSkeleton() {
    if (ncApprovalTableSkeletonHidden) {
        return;
    }
    ncApprovalTableSkeletonHidden = true;
    $('#nc_approval_table_skeleton').remove();
    $('#nc_approval_table_container').removeClass('sf-flow-table-area--loading');
}

function checkBox() {
    //@bhavesh-25022026 Select-all sync for approval tabular view
    if ($.fn.DataTable.isDataTable('#sample_1')) {
        var visibleRows = $('#sample_1').DataTable().rows({ page: 'current' }).nodes();
        var getCheckedBoxes = $(visibleRows).find('input.rowCheckbox').filter(':checked').length;
        var visibleCheckboxes = $(visibleRows).find('input.rowCheckbox').length;

        if (visibleCheckboxes === 0) {
            $('#selectAll').hide();
        } else {
            $('#selectAll').show();
        }

        if (getCheckedBoxes === 0) {
            $('#approvalButton').hide();
            $('#rejectButton').hide();
            $('#ttmNcBulkActions').removeClass('is-visible');
        } else {
            $('#approvalButton').show();
            $('#rejectButton').show();
            $('#ttmNcBulkActions').addClass('is-visible');
        }

        var total = $('input.rowCheckbox', visibleRows).length;
        var checked = $('input.rowCheckbox:checked', visibleRows).length;
        $('#selectAll').prop('checked', total > 0 && total === checked);
    } else {
        $('#approvalButton').show();
        $('#rejectButton').show();
        $('#ttmNcBulkActions').addClass('is-visible');
    }
}

$('#selectAll').click(function() {
    $('.rowCheckbox').prop('checked', this.checked);
    checkBox();
});

var dynamicLabel = JSON.parse('<?= json_encode($dynamic_labels); ?>');

function searchFilter() {
    var filter_search = $('.search_filter').val();
    if (filter_search != undefined || filter_search != '') {
        var offset = 0;
    }
    $('.loadMore').attr('rel', 0);
    formList();
}

var xhr;

function formList() {
    if (xhr && xhr.readyState !== 4) {
        xhr.abort();
    }
    var filter_status = $('.search_filter').val();
    var offset = $('.loadMore').attr('rel');
    if (offset == 0) {
        document.querySelector('.nc_list').innerHTML = '';
    }

    var formDataArray = $('#filter').serializeArray();
    var formDataObject = {};
    $.each(formDataArray, function(index, item) {
        formDataObject[item.name] = item.value;
    });

    xhr = $.ajax({
        type: 'POST',
        url: site_url + 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncAuditTaskListDetailFilter',
        data: {
            audit_id: <?= (int) $audit_id ?>,
            offset: offset,
            filter: formDataObject
        },
        success: function(data) {
            data = JSON.parse(data);
            document.querySelector('.nc_list').insertAdjacentHTML('beforeend', data.view);

            $('.loadMore').attr('rel', data.offset);
            if (!data.is_more_data) {
                $('.loadMore').hide();
            } else {
                $('.loadMore').show();
            }
            if (formDataObject) {
                $('#clear_filter').show();
            }
            $('#exampleModal').modal('hide');
        }
    });
}

window.addEventListener('pageshow', function() {
    if (event.persisted || (window.performance && window.performance.navigation.type == 2)) {
        var filter_status = $('.search_filter').val();
        if (filter_status == 2) {
            searchFilter();
            $('.search_filter').val(filter_status).trigger('change');
        }
    }
});
</script>

<script>
    $(document).ready(function() {
        var url = new URL(window.location.href);
        var screenParam = url.searchParams.get('screen');

        if (screenParam === 'tabular_view') {
            $('#table_view').text('Switch to Normal View');
            url.searchParams.delete('screen');
            $('#table_view').attr('href', url.toString());
        } else {
            $('#table_view').text('Switch to Tabular View');
            url.searchParams.set('screen', 'tabular_view');
            $('#table_view').attr('href', url.toString());
        }

        $('#table_view').on('click', function(e) {
            e.preventDefault();

            var url = new URL(window.location.href);
            var screenParam = url.searchParams.get('screen');
            var loader = $('<div class="ajax-loader"></div>').appendTo('body');

            if (screenParam === 'tabular_view') {
                url.searchParams.delete('screen');
                $('#table_view').text('Switch to Tabular View');
            } else {
                url.searchParams.set('screen', 'tabular_view');
                $('#table_view').text('Switch to Normal View');
            }

            $('#table_view').attr('href', url.toString());
            window.location.href = url.toString();
            $.ajax({
                url: url.toString(),
                type: 'GET',
                success: function(data) {},
                complete: function() {
                    loader.remove();
                }
            });
        });

        $('#sample_1').DataTable({
            order: [],
            paging: true,
            ordering: false,
            scrollX: true,
            scrollCollapse: true,
            autoWidth: false,
            dom: '<"d-flex justify-content-start align-items-center"f>rtlip',
            buttons: [],
            pageLength: 10,
            lengthChange: true,
            language: {
                search: '',
                searchPlaceholder: 'Search',
                lengthMenu: '_MENU_ items per page',
                info: '_START_ - _END_ of _TOTAL_ items'
            },
            initComplete: function() {
                wrapNcApprovalDataTableFooter('#sample_1');

                var $filter = $('#sample_1_filter');
                $filter.find('label').contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                $filter.find('img').remove();

                var $searchInput = $filter.find('input[type="search"]');
                $searchInput.attr('placeholder', 'Search');

                this.api().columns.adjust();
                syncNcApprovalTableHorizontalScroll('#sample_1');
                hideNcApprovalTableSkeleton();
            },
            drawCallback: function() {
                wrapNcApprovalDataTableFooter('#sample_1');
                this.api().columns.adjust();
                syncNcApprovalTableHorizontalScroll('#sample_1');
                hideNcApprovalTableSkeleton();
            }
        });

        $(window).on('resize.ncApprovalTable', function() {
            if ($.fn.DataTable.isDataTable('#sample_1')) {
                $('#sample_1').DataTable().columns.adjust();
                syncNcApprovalTableHorizontalScroll('#sample_1');
            }
        });
    });
</script>
