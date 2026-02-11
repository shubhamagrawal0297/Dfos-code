<!-- @kiran@06022026#secondaryformnewui -->

<style>
/* ===============================
   FORM STATUS BOARD – FINAL UI
   =============================== */

/* Card Container */
.form-board-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 8px 0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
}

/* Table */
.form-status-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin: 0;
}

/* Header */
.form-status-table thead th {
    background: #f8fafc;
    font-size: 13px;
    font-weight: 600;
    color: #6b7280;
    padding: 16px 20px;
    border-bottom: 1px solid #e5e7eb;
}

/* Rows */
.form-status-table tbody tr {
    height: 78px;
}

.row-pending {
    background: #fffbea;
}

.row-normal {
    background: #ffffff;
}

/* Cells */
.form-status-table td {
    padding: 18px 20px;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
}

/* Form Name Cell */
.form-name-wrapper {
    display: flex;
    align-items: center;
    gap: 16px;
}

.form-title {
    font-size: 15px;
    font-weight: 600;
    color: #1f2937;
}

/* Icon Tile */
.form-icon {
    width: 35px;
    height: 35px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.form-icon > img{
    width: 20px;
    height: 20px;
}
.form-icon > i{
    font-size: 18px;
}

/* Icon Colors */
.form-icon.badge-pending {
    background: #fef3c7;
    color: #92400e;
}

.form-icon.badge-completed {
    background: #dcfce7;
    color: #065f46;
}

.form-icon.badge-disabled {
    background: #f1f5f9;
    color: #6b7280;
}

/* Status Badge */
.status-badge {
    padding: 8px 18px;
    font-size: 12px;
    font-weight: 700;
    border-radius: 999px;
    display: inline-block;
}

.badge-pending {
    background: #fde68a;
    color: #92400e;
}

.badge-completed {
    background: #bbf7d0;
    color: #065f46;
}

.badge-disabled {
    background: #e5e7eb;
    color: #6b7280;
}

/* Action Button */
.btn-open-form {
    background: #1e40af;
    color: #fff;
    padding: 8px 18px;
    font-size: 13px;
    border-radius: 6px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-open-form:hover {
    background: #1e3a8a;
    color: #fff;
}

/* ===============================
   HEADER ROW (TITLE + SEARCH)
   =============================== */

.form-board-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-bottom: 1px solid #e5e7eb;
}

.form-board-title {
    font-size: 15px;
    font-weight: 600;
    color: #1f2937;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* DataTable Search */
.dataTables_filter {
    margin: 0;
}

.dataTables_filter label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0;
}

.dataTables_filter input {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 8px 14px;
    font-size: 13px;
    width: 240px;
    outline: none;
}

table.dataTable thead th, table.dataTable thead td , tbody tr{
    border-bottom: 1px solid #e5e7eb !important;
}
table.dataTable.no-footer{
    border-bottom: 1px solid #e5e7eb !important;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .form-board-header {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }

    .dataTables_filter input {
        width: 100%;
    }
}
</style>

<div class="form-board-card">
    <!-- Table Header -->
    <div class="form-board-header">
        <div class="form-board-title">
            <div class="form-title form-icon" style="background: #3883F6;color: #fff">
                <i class="fa fa-bar-chart"></i>
            </div>
            <?=$main_form->fvf_main_form_name?>
        </div>
        <!-- DataTable search will move here automatically -->
        <div class="datatable-search-wrapper"></div>
    </div>
    <table id="formStatusTable" class="table form-status-table align-middle">
        <thead>
            <tr>
                <th style="width:55%">FORM NAME</th>
                <th style="width:20%">STATUS</th>
                <th style="width:25%">ACTION</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($secondaryFormList as $value): ?>

            <?php
            $status = (string)$value->secondary_audit_status;

            if ($status === '1') {
                $statusText  = 'PENDING';
                $statusClass = 'badge-pending';
                $rowClass    = 'row-pending';
            } elseif ($status === '2') {
                $statusText  = 'COMPLETED';
                $statusClass = 'badge-completed';
                $rowClass    = 'row-normal';
            } else {
                $statusText  = 'DISABLED';
                $statusClass = 'badge-disabled';
                $rowClass    = 'row-normal';
            }
            ?>

            <tr class="<?= $rowClass ?>">

                <!-- FORM NAME -->
                <td class="pl-4">
                    <div class="form-name-wrapper">
                        <div class="form-icon <?= $statusClass ?>">
                            <?php if($status == 1): ?>
                                <img src="<?= base_url() ?>assets/image_used/calendar-clock.png" alt="">
                            <?php elseif($status == 2): ?>
                                <i class="fa fa-check-circle"></i>
                            <?php else: ?>
                                <i class="fa fa-lock"></i>
                            <?php endif; ?>
                        </div>
                        <?php 
                        if ($status === '1') {
                            set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

                            $url_pending = site_url(
                                "admin/web/formviaform/main/formfields/".$value->fvf_main_form_id
                            )."?linked_mainaudit_id=".$value->linked_mainaudit_id."&redirect=tasktome_secondary&is_detailbtn_form=1";

                            if ($value->is_section_wise_audit) {
                                if ($value->is_section_show) {
                                    $url_pending = site_url(
                                        "admin/web/formviaform/main/section/".$value->fvf_main_form_id
                                    )."?linked_mainaudit_id=".$value->linked_mainaudit_id."&redirect=tasktome_secondary&is_detailbtn_form=1";
                                }
                                if ($value->fvf_section_id && !$value->is_section_show) {
                                    $url_pending .= "&fvf_section_id=".$value->fvf_section_id;
                                }
                            }

                            $url_pending .= "&backbtn=".base64_encode(current_url().'?'.$_SERVER['QUERY_STRING']);
                        ?>
                            <a href="<?= $url_pending ?>" class="form-title">
                                <?= $value->fvf_main_form_name ?>
                            </a>
                        <?php } else { ?>
                            <div class="form-title">
                                <?= $value->fvf_main_form_name ?>
                            </div>
                        <?php } ?>
                    </div>
                </td>

                <!-- STATUS -->
                <td>
                    <span class="status-badge <?= $statusClass ?>">
                        <?= $statusText ?>
                    </span>
                </td>

                <!-- ACTION -->
                <td>
                    <?php if ($status === '1'): ?>

                        <?php
                        set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

                        $url_pending = site_url(
                            "admin/web/formviaform/main/formfields/".$value->fvf_main_form_id
                        )."?linked_mainaudit_id=".$value->linked_mainaudit_id."&redirect=tasktome_secondary&is_detailbtn_form=1";

                        if ($value->is_section_wise_audit) {
                            if ($value->is_section_show) {
                                $url_pending = site_url(
                                    "admin/web/formviaform/main/section/".$value->fvf_main_form_id
                                )."?linked_mainaudit_id=".$value->linked_mainaudit_id."&redirect=tasktome_secondary&is_detailbtn_form=1";
                            }
                            if ($value->fvf_section_id && !$value->is_section_show) {
                                $url_pending .= "&fvf_section_id=".$value->fvf_section_id;
                            }
                        }

                        $url_pending .= "&backbtn=".base64_encode(current_url().'?'.$_SERVER['QUERY_STRING']);
                        ?>

                        <a href="<?= $url_pending ?>" class="btn-open-form">
                            <i class="fa fa-arrow-up-right-from-square"></i>
                            Open Form
                        </a>

                    <?php elseif ($status === '2'): ?>

                        <?php
                        $url_completed = site_url(
                            "admin/web/formviaform/main/auditedform/list/detail/".
                            $value->lastAuditData->fvf_main_audit_id
                        )."?is_screen=closure_form_audit";

                        if ($value->is_allow_multiple_audit) {
                            $url_completed = site_url(
                                "admin/web/formviaform/secondary/auditedforms/".$value->fvf_main_form_id
                            )."?linked_mainaudit_id=".$value->linked_mainaudit_id;
                        }
                        ?>

                        <a href="<?= $url_completed ?>" target="_blank" class="btn-open-form">
                            View
                        </a>

                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>
    </table>
</div>