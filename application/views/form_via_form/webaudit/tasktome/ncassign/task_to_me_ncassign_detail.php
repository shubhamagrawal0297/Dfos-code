<!-- //@kiran@09092025#ncassigntab_itc -->
<?php
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url() . "admin/web/formviaform/approval/audit-list?activebtn={$approval_data->activebtn}";
    if ($screen == 'ttm') {
        $backUrl = site_url() . "admin/web/formviaform/tasktome/approval/audit-list";
    }
}
if (!empty($_GET['backUrl'])) {
    $backUrl = $_GET['backUrl'];
}

$this->load->view('layout/header');
$this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles');
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<?php $this->load->view('form_via_form/webaudit/tasktome/ncassign/sf_ncassign_modal_styles'); ?>
<style>
    a:hover { text-decoration: none; }
    pre {
        font-family: inherit;
        font-size: inherit;
        color: inherit;
        margin-bottom: 0;
    }
    strong, b { color: #111827; }

    .m-body .m-content.nc-assign-detail-page {
        padding: 3px 0px 0px;
        background: #F2F3F8 !important;
    }
    .nc-assign-detail-page .activity-detail-portlet {
        background: transparent;
        border: none;
        box-shadow: none;
        overflow: visible;
        margin-bottom: 0;
    }
    .nc-assign-detail-page .activity-detail-portlet > .m-portlet__head.activity-detail-head {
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
    .nc-assign-detail-page .activity-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }
    .nc-assign-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .nc-assign-detail-header__text {
        min-width: 0;
        flex: 1;
        order: 1;
    }
    .nc-assign-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .nc-assign-detail-header__id {
        display: inline-block;
        margin-top: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: 0.01em;
    }
    .nc-assign-detail-header__actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        margin-left: auto;
        order: 2;
        flex-wrap: wrap;
    }
    .nc-assign-detail-page .activity-detail-portlet > .m-portlet__body.activity-detail-body {
        padding: 0 !important;
        background: transparent;
    }
    .nc-assign-summary {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 18px;
        padding: 16px 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .nc-assign-summary__row {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 13.5px;
        line-height: 1.5;
        color: #374151;
    }
    .nc-assign-summary__label {
        font-weight: 700;
        color: #1E293B;
        white-space: nowrap;
    }
    .nc-assign-summary__value {
        font-weight: 600;
        color: #059669;
    }
    .nc-assign-summary__note {
        color: #64748B;
    }

    .nc-assign-detail-page .sf-flow-table-area {
        --sf-flow-row-gutter: 12px;
        padding: 0 !important;
        background: transparent;
    }
    .nc-assign-detail-page #sample_1 > thead,
    .nc-assign-detail-page #sample_1 thead th,
    .nc-assign-detail-page .dataTables_scrollHead thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        border-color: #e2e8f0 !important;
    }
    .nc-assign-detail-page table.dataTable tbody td {
        padding: 14px 12px !important;
        font-size: 13px;
        font-weight: 400;
        color: #374151;
        line-height: 1.5;
        vertical-align: top;
        border-color: #eef2f7 !important;
    }
    .nc-assign-detail-page table.dataTable tbody td.td-question {
        white-space: normal;
        min-width: 280px;
        max-width: 420px;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
    .nc-assign-detail-page table.dataTable tbody tr:hover td {
        background: #FAFBFC;
    }
    .nc-assign-detail-page table.dataTable tbody td.Approved,
    .nc-assign-detail-page table.dataTable tbody td.Rejected,
    .nc-assign-detail-page table.dataTable tbody td.Pending {
        background: #ffffff !important;
        font-weight: 600;
    }
    .nc-assign-detail-page table.dataTable tbody td.Approved {
        color: #065F46;
    }
    .nc-assign-detail-page table.dataTable tbody td.Rejected {
        color: #991B1B;
    }
    .nc-assign-detail-page table.dataTable tbody td.Pending {
        color: #92400E;
    }
    .nc-assign-detail-page table.dataTable tbody tr:hover td.Approved,
    .nc-assign-detail-page table.dataTable tbody tr:hover td.Rejected,
    .nc-assign-detail-page table.dataTable tbody tr:hover td.Pending {
        background: #FAFBFC !important;
    }

    .nc-assign-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 32px;
        padding: 0 12px;
        border-radius: 8px;
        border: 1.5px solid #90BCE8;
        background: #EBF3FB;
        color: #1E6BAD;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
        transition: all 0.18s ease;
        box-shadow: none;
    }
    .nc-assign-action-btn:hover,
    .nc-assign-action-btn:focus {
        background: #D6E9F8;
        border-color: #1E6BAD;
        color: #145591;
        box-shadow: 0 2px 6px rgba(30,107,173,0.16);
        outline: none;
    }
    .nc-assign-action-btn--primary {
        border-color: #5570F1;
        background: #5570F1;
        color: #ffffff;
    }
    .nc-assign-action-btn--primary:hover,
    .nc-assign-action-btn--primary:focus {
        background: #4461E8;
        border-color: #4461E8;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(85,112,241,0.22);
    }
    .nc-assign-detail-page .apr-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        margin-left: 6px;
        border-radius: 8px;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        color: #374151;
        font-size: 14px;
        vertical-align: middle;
        transition: all 0.18s ease;
    }
    .nc-assign-detail-page .apr-detail-btn:hover {
        background: #F9FAFB;
        border-color: #9CA3AF;
        color: #111827;
        text-decoration: none;
    }

    /* DataTables toolbar — left-aligned search (matches GUI flow page) */
    .nc-assign-detail-page .dataTables_wrapper > .d-flex {
        justify-content: flex-start !important;
        align-items: center !important;
        padding-left: var(--sf-flow-row-gutter, 12px) !important;
    }
    .nc-assign-detail-page .dataTables_wrapper .dataTables_filter {
        float: none !important;
        margin: 0 !important;
        text-align: left !important;
    }
    .nc-assign-detail-page #sample_1_filter label {
        position: relative !important;
        display: block !important;
        width: 100%;
        max-width: 320px;
        margin: 0 !important;
    }
    .nc-assign-detail-page #sample_1_filter img {
        display: none !important;
    }
    .nc-assign-detail-page #sample_1_filter input[type="search"],
    .nc-assign-detail-page .dataTables_wrapper .dataTables_filter input[type="search"] {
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
    .nc-assign-detail-page #sample_1_filter input[type="search"]::placeholder,
    .nc-assign-detail-page .dataTables_wrapper .dataTables_filter input[type="search"]::placeholder {
        color: #94a3b8;
    }
    .nc-assign-detail-page #sample_1_filter input[type="search"]:focus,
    .nc-assign-detail-page .dataTables_wrapper .dataTables_filter input[type="search"]:focus {
        outline: none;
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    .nc-assign-detail-page #ncapprovaldetailmodel .approval-detail-data > div {
        margin-bottom: 0;
    }

    @media (max-width: 767px) {
        .m-body .m-content.nc-assign-detail-page {
            padding: 16px 12px;
        }
        .nc-assign-detail-page .activity-detail-portlet > .m-portlet__head.activity-detail-head,
        .nc-assign-detail-page .activity-detail-portlet > .m-portlet__body.activity-detail-body {
            padding: 16px !important;
        }
        .nc-assign-detail-header {
            flex-direction: column;
            align-items: stretch;
        }
        .nc-assign-detail-header__actions {
            margin-left: 0;
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>
<script>document.body.classList.add('activity-page-ui', 'sf-flow-page', 'nc-assign-detail-page');</script>

<div class="m-content sf-flow-page nc-assign-detail-page">
    <div class="m-portlet m-portlet--mobile activity-detail-portlet">
        <div class="m-portlet__head activity-detail-head">
            <div class="m-portlet__head-caption">
                <div class="nc-assign-detail-header">
                    <div class="nc-assign-detail-header__text">
                        <h1 class="nc-assign-detail-header__title">NC Assign Detail</h1>
                        <span class="nc-assign-detail-header__id">#<?= (int) $audit_id ?></span>
                    </div>
                    <div class="nc-assign-detail-header__actions">
                        <a href="<?= htmlspecialchars((string) $backUrl, ENT_QUOTES, 'UTF-8'); ?>" class="activity-detail-back-btn">
                            <span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body activity-detail-body">
            <?php $this->load->view('layout/flash_messages'); ?>

            <div class="nc-assign-summary">
                <div class="nc-assign-summary__row">
                    <span class="nc-assign-summary__label">Obtained Percentage :</span>
                    <span class="nc-assign-summary__value"><?= $obtained_score_percentage ?? 0; ?> %</span>
                </div>
                <div class="nc-assign-summary__row">
                    <span class="nc-assign-summary__label">Note:</span>
                    <span class="nc-assign-summary__note">Assign NC is mandatory for the checkpoints with an obtained score of less than max score.</span>
                </div>
            </div>

            <div class="sf-flow-table-area" id="nc_assign_table_container">
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>Section</th>
                                <th>Question</th>
                                <th>Detail</th>
                                <th>Max score</th>
                                <th>Score Obtained</th>
                                <th>Observation</th>
                                <th>NC assign</th>
                                <th>Action Remark</th>
                                <th>Target Date</th>
                                <?php foreach ($closureform_questions as $cquestion) : ?>
                                    <th><?= $cquestion->fvf_main_field_name; ?></th>
                                <?php endforeach; ?>
                                <th>NC status</th>
                                <th width="100">Quality approval</th>
                                <th width="100">Operation approval</th>
                                <th width="100">Campus approval</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            function stripSpecialChars($string) {
                                return preg_replace('/[^a-zA-Z0-9\s\.\,\-]/', '', $string);
                            }
                            foreach ($answers as $answerData) :
                                if ($answerData->ops_approval_data) {
                                    $answerData->ops_approval_data->nc_approver_remark = stripSpecialChars($answerData->ops_approval_data->nc_approver_remark);
                                }
                                if ($answerData->answer_remark) {
                                    $answerData->answer_remark = stripSpecialChars($answerData->answer_remark);
                                }
                                if ($answerData->fvf_main_field_name) {
                                    $answerData->fvf_main_field_name = stripSpecialChars($answerData->fvf_main_field_name);
                                }
                                if ($answerData->answer) {
                                    $answerData->answer = stripSpecialChars($answerData->answer);
                                }
                                if ($answerData->task_remark) {
                                    $answerData->task_remark = stripSpecialChars($answerData->task_remark);
                                }
                                $answerJson = json_encode($answerData);
                            ?>
                                <tr>
                                    <td><?= $answerData->fvf_section_name ?></td>
                                    <td class="td-question"><?= $answerData->fvf_main_field_name ?></td>
                                    <td>
                                        <button class="btn btn-sm nc-assign-action-btn view-detail-btn" type="button" rel="<?= $answerData->fvf_main_ans_id; ?>" data-auditid="<?= $answerData->fvf_main_audit_id; ?>">View Detail</button>
                                    </td>
                                    <td><?= $answerData->fvf_max_question_number ?></td>
                                    <td><?= $answerData->answer; ?></td>
                                    <td><?= $answerData->answer_remark ?></td>
                                    <td>
                                        <?php if ($answerData->is_ncassign_btn == 1) : ?>
                                            <button class="btn btn-sm nc-assign-action-btn nc-assign-action-btn--primary assignNCBtn" type="button" rel="<?= $answerData->fvf_main_ans_id; ?>" data-rel='<?= $answerJson; ?>'>Assign NC</button>
                                        <?php else : ?>
                                            <?= $answerData->task_responsibility_name; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $answerData->task_remark; ?></td>
                                    <td><?= $answerData->task_target_date != '0000-00-00' ? $answerData->task_target_date : ''; ?></td>
                                    <?php foreach ($closureform_questions as $cquestion) : ?>
                                        <td>
                                            <?php
                                            if (isset($answerData->closure_audit_ans) && !empty($answerData->closure_audit_ans)) :
                                                echo isset($answerData->closure_audit_ans->{$cquestion->fvf_main_field_id}->answer) ? $answerData->closure_audit_ans->{$cquestion->fvf_main_field_id}->answer : '';
                                            endif;
                                            ?>
                                        </td>
                                    <?php endforeach; ?>
                                    <td><?= $answerData->nc_status_name; ?></td>
                                    <td class="<?= $answerData->qps_apr_status_name; ?>">
                                        <?php if ($answerData->is_qps_apr_btn == 1) : ?>
                                            <button class="btn btn-sm nc-assign-action-btn nc-assign-action-btn--primary approveNCbtn" type="button" rel="<?= $answerData->fvf_main_ans_id; ?>" data-rel='<?= $answerJson; ?>' data-type="qps_approval">Approve/Reject</button>
                                        <?php else : ?>
                                            <?= $answerData->qps_apr_status_name; ?>
                                            <?php if (isset($answerData->qps_approval_data) && $answerData->qps_approval_data) : ?>
                                                <a class="apr-detail-btn" data-rel='<?= json_encode($answerData->qps_approval_data); ?>' data-toggle="modal" data-target="#ncapprovaldetailmodel"><i class="fa fa-eye"></i></a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="<?= $answerData->ops_apr_status_name; ?>">
                                        <?php if ($answerData->is_ops_apr_btn == 1) : ?>
                                            <button class="btn btn-sm nc-assign-action-btn nc-assign-action-btn--primary approveNCbtn" type="button" rel="<?= $answerData->fvf_main_ans_id; ?>" data-rel='<?= $answerJson; ?>' data-type="ops_approval">Approve/Reject</button>
                                        <?php else : ?>
                                            <?= $answerData->ops_apr_status_name; ?>
                                            <?php if (isset($answerData->ops_approval_data) && $answerData->ops_approval_data) : ?>
                                                <a class="apr-detail-btn" data-rel='<?= json_encode($answerData->ops_approval_data); ?>' data-toggle="modal" data-target="#ncapprovaldetailmodel"><i class="fa fa-eye"></i></a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="<?= $answerData->cps_apr_status_name; ?>">
                                        <?= $answerData->cps_apr_status_name; ?>
                                        <?php if (isset($answerData->cps_approval_data) && $answerData->cps_approval_data) : ?>
                                            <a class="apr-detail-btn" data-rel='<?= json_encode($answerData->cps_approval_data); ?>' data-toggle="modal" data-target="#ncapprovaldetailmodel"><i class="fa fa-eye"></i></a>
                                        <?php endif; ?>
                                        <?php if ($answerData->is_cps_apr_btn == 1) : ?>
                                            <button class="btn btn-sm nc-assign-action-btn nc-assign-action-btn--primary approveNCbtn mt-2" type="button" rel="<?= $answerData->fvf_main_ans_id; ?>" data-rel='<?= $answerJson; ?>' data-factory='<?= json_encode($factoryAuditData); ?>' data-type="cps_approval">Approve/Reject</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
</div>

<div id="modalContainer">
    <!-- Modal content will be loaded here via AJAX -->
</div>

<div class="modal fade sf-formname-modal sf-ncassign-modal" id="ncapprovaldetailmodel" tabindex="-1" role="dialog" aria-labelledby="ncapprovaldetailmodelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content sf-formname-modal__content">
            <div class="modal-header sf-formname-modal__header">
                <div class="sf-formname-modal__header-inner">
                    <div class="sf-formname-modal__icon">
                        <img src="<?= site_url(); ?>assets/image_used/status.svg" width="20" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-formname-modal__title" id="ncapprovaldetailmodelLabel">Approval Detail</h3>
                        <p class="sf-formname-modal__subtitle">Review NC approval information for this checkpoint</p>
                    </div>
                </div>
                <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sf-formname-modal__body">
                <div class="approval-detail-data sf-ncassign-modal__detail-grid">
                    <!-- JS based -->
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/DatatableJsCss'); ?>
<script>
    function wrapNcAssignDataTableFooter(tableSelector) {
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

    $(document).ready(function() {
        $('.select2').select2();
        $('#sample_1').DataTable({
            paging: true,
            ordering: false,
            scrollX: true,
            scrollCollapse: true,
            dom: '<"d-flex justify-content-start align-items-center"f>rtlip',
            language: {
                search: '',
                searchPlaceholder: 'Search',
                lengthMenu: '_MENU_ records'
            },
            pageLength: 10,
            initComplete: function() {
                wrapNcAssignDataTableFooter('#sample_1');

                var $filter = $('#sample_1_filter');
                $filter.find('label').contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                $filter.find('img').remove();

                var $searchInput = $filter.find('input[type="search"]');
                $searchInput.attr('placeholder', 'Search');
            }
        });
    });
</script>
<script>
    $(".assignNCBtn").on('click', function(e) {
        e.preventDefault();
        let modalContainer = $('#modalContainer');
        modalContainer.html('');

        let answer_id = $(this).attr('rel');
        let answerJsonData = $(this).attr('data-rel');

        if (!answer_id) {
            alert('Invalid answer ID.');
            return;
        }

        let urlcall = '<?= site_url() ?>admin/web/formviaform/tasktome/ncassign/get_assign_nc_modal/' + answer_id;

        $.ajax({
            url: urlcall,
            type: 'POST',
            data: { answerJson: answerJsonData },
            success: function(response) {
                $("body").append(response);
                $('#assignncmodal_' + answer_id).modal('show');
                $('#assignncmodal_' + answer_id).on('hidden.bs.modal', function () {
                    $(this).remove();
                });
            },
            error: function() {
                alert('Failed to load the modal. Please try again.');
            }
        });
    });

    $(".approveNCbtn").on('click', function(e) {
        e.preventDefault();
        let modalContainer = $('#modalContainer');
        modalContainer.html('');
        let answer_id = $(this).attr('rel');
        let apr_type = $(this).attr('data-type');
        let answerJsonData = $(this).attr('data-rel');
        let factoryauditdata = $(this).attr('data-factory');
        if (!answer_id) {
            alert('Invalid answer ID.');
            return;
        }
        let urlcall = '<?= site_url() ?>admin/web/formviaform/tasktome/ncassign/get_appprove_nc_modal/' + answer_id;
        $.ajax({
            url: urlcall,
            type: 'POST',
            data: { answerJson: answerJsonData, factoryauditdata: factoryauditdata, apr_type: apr_type },
            success: function(response) {
                $("body").append(response);
                $('#approvencmodal_' + answer_id).modal('show');
                $('#approvencmodal_' + answer_id).on('hidden.bs.modal', function () {
                    $(this).remove();
                });
            },
            error: function() {
                alert('Failed to load the modal. Please try again.');
            }
        });
    });

    $(".apr-detail-btn").on('click', function(e) {
        e.preventDefault();
        let aprdata = $(this).attr('data-rel');
        if (aprdata) {
            let data = JSON.parse(aprdata);
            let html = '';
            html += '<div class="sf-ncassign-modal__detail-item"><strong>Question</strong> <span class="sf-ncassign-modal__detail-value">' + data.fvf_main_field_name + '</span></div>';
            html += '<div class="sf-ncassign-modal__detail-item"><strong>Approval status</strong> <span class="sf-ncassign-modal__detail-value">' + data.nc_approve_status_name + '</span></div>';
            html += '<div class="sf-ncassign-modal__detail-item"><strong>Approved By</strong> <span class="sf-ncassign-modal__detail-value">' + data.nc_approved_by + '</span></div>';
            html += '<div class="sf-ncassign-modal__detail-item"><strong>Remark</strong> <span class="sf-ncassign-modal__detail-value">' + data.nc_approver_remark + '</span></div>';
            html += '<div class="sf-ncassign-modal__detail-item"><strong>Approved at</strong> <span class="sf-ncassign-modal__detail-value">' + data.approved_at + '</span></div>';
            $('.approval-detail-data').html(html);
        } else {
            $('.approval-detail-data').html('<div>No approval data available.</div>');
        }
    });

    $(".view-detail-btn").on('click', function(e) {
        e.preventDefault();
        let modalContainer = $('#modalContainer');
        modalContainer.html('');
        let answer_id = $(this).attr('rel');
        let fvf_main_audit_id = $(this).attr('data-auditid');
        if (!answer_id) {
            alert('Invalid answer ID.');
            return;
        }
        let urlcall = '<?= site_url() ?>admin/web/formviaform/tasktome/get_answerdetail_model/' + answer_id;
        $.ajax({
            url: urlcall,
            type: 'POST',
            data: { fvf_main_audit_id: fvf_main_audit_id },
            success: function(response) {
                $("body").append(response);
                $('#answerdetailmodal_' + answer_id).modal('show');
                $('#answerdetailmodal_' + answer_id).on('hidden.bs.modal', function () {
                    $(this).remove();
                });
            },
            error: function() {
                alert('Failed to load the modal. Please try again.');
            }
        });
    });
</script>
