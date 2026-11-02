<!-- @kiran@06022026#secondaryformnewui -->
<?php $this->load->view("layout/header"); ?>
<?php
$backUrl = get_ttm_previous_url_cookie();
if (!$backUrl) {
    $backUrl = site_url().'admin/web/formviaform/tasktome/secondary-form-list';
}
$buttonData = [
    'module_id' => $module_id ?? '',
    'form_id'   => $form_id ?? '',
    'audit_id'  => $audit_id ?? '',
    'nc_id'     => $nc_id ?? '',
    'section_id' => $section_id ?? ''
];
?>
<style>
    .m-body .m-content.ttm-secondary-detail-page {
        padding: 24px 24px 20px;
        background: #F8FAFC;
    }
    .m-portlet.ttm-secondary-detail-portlet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 0;
        border: 1px solid #E9EAEC;
    }
    .m-portlet.ttm-secondary-detail-portlet > .m-portlet__head.ttm-secondary-detail-head {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 24px 28px 20px !important;
        border-bottom: 1px solid #E9EAEC;
        background: #ffffff;
    }
    .m-portlet.ttm-secondary-detail-portlet > .m-portlet__head .m-portlet__head-caption {
        display: block !important;
        width: 100%;
        padding: 0 !important;
    }
    .ttm-secondary-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .ttm-secondary-detail-header__text {
        min-width: 0;
        flex: 1;
        order: 1;
    }
    .ttm-secondary-detail-header__title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .ttm-secondary-detail-header__id {
        display: inline-block;
        margin-top: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: 0.01em;
    }
    .ttm-secondary-detail-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        min-height: 32px;
        border-radius: 6px;
        border: 1px solid #5570F1;
        background: transparent;
        color: #5570F1;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        flex-shrink: 0;
        margin-left: auto;
        order: 2;
    }
    .ttm-secondary-detail-back-btn:hover {
        background: rgba(85, 112, 241, 0.06);
        border-color: #5570F1;
        color: #4461E8;
        text-decoration: none;
    }
    .ttm-secondary-detail-back-btn__chev {
        font-size: 15px;
        line-height: 1;
        font-weight: 400;
    }
    .m-portlet.ttm-secondary-detail-portlet > .m-portlet__body.ttm-secondary-detail-body {
        padding: 20px 28px 28px !important;
        background: #F8FAFC;
    }
    .ttm-secondary-detail-portlet .ttm-secondary-detail-dynamic-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        width: 100%;
        margin-bottom: 16px;
    }
    .ttm-secondary-detail-portlet .dynamic-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        margin: 0;
        padding: 0;
        width: 100%;
    }
    .ttm-secondary-detail-portlet .dynamic-buttons .btn-dynamic,
    .ttm-secondary-detail-portlet .dynamic-buttons .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 32px;
        padding: 6px 14px;
        margin: 0 !important;
        float: none !important;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
        box-shadow: none;
    }
    @media (max-width: 767px) {
        .m-body .m-content.ttm-secondary-detail-page {
            padding: 16px 12px;
        }
        .m-portlet.ttm-secondary-detail-portlet > .m-portlet__head.ttm-secondary-detail-head {
            padding: 18px 16px 16px !important;
        }
        .m-portlet.ttm-secondary-detail-portlet > .m-portlet__body.ttm-secondary-detail-body {
            padding: 16px !important;
        }
        .ttm-secondary-detail-header__title {
            font-size: 20px;
        }
        .ttm-secondary-detail-header {
            flex-direction: column;
            align-items: stretch;
        }
        .ttm-secondary-detail-header__text {
            order: 1;
        }
        .ttm-secondary-detail-back-btn {
            order: 2;
            margin-left: 0;
            align-self: flex-start;
        }
        .ttm-secondary-detail-portlet .ttm-secondary-detail-dynamic-actions,
        .ttm-secondary-detail-portlet .dynamic-buttons {
            justify-content: flex-start;
        }
    }
</style>

<div class="m-content ttm-secondary-detail-page">
    <div class="m-portlet m-portlet--mobile ttm-secondary-detail-portlet">
        <div class="m-portlet__head ttm-secondary-detail-head">
            <div class="m-portlet__head-caption">
                <div class="ttm-secondary-detail-header">
                    <div class="ttm-secondary-detail-header__text">
                        <h1 class="ttm-secondary-detail-header__title">Secondary Form List</h1>
                        <span class="ttm-secondary-detail-header__id">#<?= $audit_id ?></span>
                    </div>
                    <a href="<?= $backUrl; ?>" class="ttm-secondary-detail-back-btn">
                        <span class="ttm-secondary-detail-back-btn__chev" aria-hidden="true">&lt;</span>
                        Back
                    </a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body ttm-secondary-detail-body">
            <?php $this->load->view(
                "form_via_form/webaudit/tasktome/new-design/secondary/secondary_dynamic_button",
                compact('secondary_dynamic_buttons', 'linked_mainaudit_id', 'fvf_main_audit_id')
            ); ?>

            <?php if ($filter_status == 1) {
                $this->load->view(
                    "form_via_form/webaudit/tasktome/new-design/secondary/secondary_forms",
                    compact(
                        'filter_status',
                        'secondaryFormList',
                        'main_form',
                        'dynamic_labels',
                        'other_data'
                    )
                );
            } ?>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<style>
    /* Post-DataTables overrides — scoped to this page only */
    .ttm-secondary-form-board .dataTables_wrapper {
        margin-top: 0 !important;
        padding: 0 !important;
        clear: both;
    }
    .ttm-secondary-form-board .dataTables_wrapper .top {
        display: none !important;
    }
    .ttm-secondary-form-board .dataTables_filter {
        margin: 0 !important;
        float: none !important;
        text-align: right !important;
    }
    .ttm-secondary-form-board .dataTables_filter label {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin: 0 !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #64748B !important;
    }
    .ttm-secondary-form-board .dataTables_filter input[type="search"] {
        width: 220px !important;
        height: auto !important;
        margin-left: 0 !important;
        padding: 8px 12px !important;
        border: 1px solid #E9EAEC !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        font-size: 13px !important;
        color: #1F2937 !important;
        box-shadow: none !important;
    }
    .ttm-secondary-form-board .dataTables_filter input[type="search"]:focus {
        border-color: #5570F1 !important;
        box-shadow: 0 0 0 3px rgba(85, 112, 241, 0.12) !important;
        outline: none !important;
    }
    .ttm-secondary-form-board #formStatusTable.dataTable {
        width: 100% !important;
        margin: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
    }
    .ttm-secondary-form-board #formStatusTable.dataTable thead th,
    .ttm-secondary-form-board #formStatusTable.dataTable thead td {
        background: #F8FAFC !important;
        border-bottom: 1px solid #E9EAEC !important;
        border-top: none !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        color: #64748B !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        padding: 12px 20px !important;
        vertical-align: middle !important;
    }
    .ttm-secondary-form-board #formStatusTable.dataTable thead th:nth-child(2),
    .ttm-secondary-form-board #formStatusTable.dataTable thead th:nth-child(3) {
        text-align: center !important;
    }
    .ttm-secondary-form-board #formStatusTable.dataTable tbody tr,
    .ttm-secondary-form-board #formStatusTable.dataTable.stripe tbody tr.odd,
    .ttm-secondary-form-board #formStatusTable.dataTable.display tbody tr.odd,
    .ttm-secondary-form-board #formStatusTable.dataTable.stripe tbody tr.even,
    .ttm-secondary-form-board #formStatusTable.dataTable.display tbody tr.even {
        background: #ffffff !important;
    }
    .ttm-secondary-form-board #formStatusTable.dataTable tbody td {
        padding: 18px 24px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #E9EAEC !important;
        border-top: none !important;
        font-size: 14px !important;
        color: #1F2937 !important;
        background: transparent !important;
        white-space: normal !important;
    }
    .ttm-secondary-form-board #formStatusTable.dataTable tbody tr:last-child td {
        border-bottom: none !important;
    }
    .ttm-secondary-form-board #formStatusTable.dataTable tbody td:nth-child(2),
    .ttm-secondary-form-board #formStatusTable.dataTable tbody td:nth-child(3) {
        text-align: center !important;
    }
    .ttm-secondary-form-board #formStatusTable.dataTable tbody tr.clickable-row:hover,
    .ttm-secondary-form-board #formStatusTable.dataTable tbody tr.clickable-row:hover > td {
        background: #F8FAFC !important;
    }
    .ttm-secondary-form-board #formStatusTable.dataTable.no-footer {
        border-bottom: none !important;
    }
</style>

<script src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
var dynamicVariables = {
    module_id  : <?= json_encode($buttonData['module_id']) ?>,
    form_id    : <?= json_encode($buttonData['form_id']) ?>,
    audit_id   : <?= json_encode($buttonData['audit_id']) ?>,
    nc_id      : <?= json_encode($buttonData['nc_id']) ?>,
    section_id : <?= json_encode($buttonData['section_id']) ?>
};
replaceDynamicVariable(dynamicVariables);

$(document).ready(function () {
    $('.api-button').on('click', function () {
        callAPI($(this).data('url'));
    });
});

$(document).ready(function () {
    $(document).on('click', '.clickable-row', function (e) {
        if ($(e.target).closest('a, button').length) {
            return;
        }
        var url = $(this).data('href');
        if (url) {
            window.location.href = url;
        }
    });
});

$(document).ready(function () {
    if (!$('#formStatusTable').length) {
        return;
    }
    var table = $('#formStatusTable').DataTable({
        responsive: false,
        searching: true,
        ordering: false,
        lengthChange: false,
        info: false,
        paging: true,
        pageLength: 100,
        stripeClasses: [],
        dom: '<"top"f>rt<"bottom"p>',
        initComplete: function () {
            var $filter = $('#formStatusTable_wrapper .dataTables_filter');
            if ($filter.length) {
                $('.datatable-search-wrapper').empty().append($filter);
            }
            $('#formStatusTable_wrapper .top').remove();
        }
    });
});
</script>
