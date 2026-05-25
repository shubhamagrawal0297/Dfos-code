<?php $this->load->view("layout/header"); ?>
<?php
if (!function_exists('service_ticket_history_images')) {
    function service_ticket_history_images($images)
    {
        if (empty($images)) {
            return array();
        }

        if (is_array($images)) {
            return array_values(array_filter($images));
        }

        $decoded_images = json_decode($images, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_images)) {
            return array_values(array_filter($decoded_images));
        }

        return array_values(array_filter(array_map('trim', explode(',', $images))));
    }
}

if (!function_exists('service_ticket_history_image_url')) {
    function service_ticket_history_image_url($image)
    {
        if (preg_match('/^https?:\/\//i', $image) || strpos($image, '/') === 0) {
            return $image;
        }

        return site_url($image);
    }
}

if (!function_exists('service_ticket_history_date')) {
    function service_ticket_history_date($date)
    {
        if (empty($date) || $date == '0000-00-00 00:00:00') {
            return '-';
        }

        return date('d M Y, h:i A', strtotime($date));
    }
}

if (!function_exists('service_ticket_history_status')) {
    function service_ticket_history_status($status)
    {
        if ((int) $status === 2) {
            return array('label' => 'Closed', 'class' => 'history-status-closed');
        }
        if ((int) $status === 3) {
            return array('label' => 'Padding', 'class' => 'history-status-open');
        }


        return array('label' => 'Reopened', 'class' => 'history-status-open');
    }
}

$ticket_history = isset($ticket_history) && is_array($ticket_history) ? $ticket_history : array();
$ticket_id = !empty($ticket_history) ? ($ticket_history[0]->service_ticket_no ?? '') : '';
?>

<style>
    .service-history-page {
        color: #20283a;
    }

    .service-history-page .m-portlet {
        border: 1px solid #e8edf5;
        border-radius: 8px;
        box-shadow: 0 4px 18px rgba(32, 40, 58, 0.04);
    }

    .service-history-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 26px;
    }

    .service-history-title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #182034;
    }

    .service-history-subtitle {
        margin: 8px 0 0;
        color: #657086;
        font-size: 13px;
    }

    .service-history-subtitle strong {
        color: #2477ff;
        font-weight: 700;
    }

    .service-history-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 34px;
        padding: 7px 16px;
        border: 1px solid #7eadff;
        border-radius: 6px;
        background: #fff;
        color: #2477ff !important;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: none;
    }

    .service-history-back:hover,
    .service-history-back:focus {
        background: #f5f9ff;
        border-color: #4d91ff;
        color: #1565e8 !important;
        text-decoration: none;
    }

    .history-timeline {
        position: relative;
        padding-left: 34px;
    }

    .history-timeline:before {
        content: "";
        position: absolute;
        left: 9px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: #dde8f7;
    }

    .history-item {
        position: relative;
        margin-bottom: 22px;
        border: 1px solid #e2e9f4;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(32, 40, 58, 0.06);
    }

    .history-item:before {
        content: "";
        position: absolute;
        left: -32px;
        top: 17px;
        width: 14px;
        height: 14px;
        border: 4px solid #2580ff;
        border-radius: 50%;
        background: #fff;
        z-index: 1;
    }

    .history-item-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 58px;
        padding: 15px 20px;
        border-bottom: 1px solid #e8edf5;
    }

    .history-head-left {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .history-cycle {
        color: #1e2738;
        font-size: 14px;
        font-weight: 700;
    }

    .history-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 24px;
        padding: 4px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
    }

    .history-status-open {
        color: #a15a00;
        background: #fff2d8;
    }

    .history-status-closed {
        color: #15803d;
        background: #dff7e8;
    }

    .history-date {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #657086;
        font-size: 13px;
        font-weight: 500;
        text-align: right;
    }

    .history-date i {
        color: #71829f;
        font-size: 15px;
    }

    .history-item-body {
        padding: 16px 20px 20px;
    }

    .history-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0;
        padding: 3px 0 20px;
    }

    .history-detail {
        display: grid;
        grid-template-columns: 42px minmax(0, 1fr);
        gap: 14px;
        min-height: 118px;
        padding: 0 34px 0 0;
    }

    .history-detail + .history-detail {
        border-left: 1px solid #e1e8f3;
        padding: 0 0 0 38px;
    }

    .history-detail-no-icon {
        display: block;
    }

    .history-detail-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #edf4ff;
        color: #2477ff;
        font-size: 18px;
    }

    .history-label {
        margin-bottom: 8px;
        color: #20283a;
        font-size: 14px;
        font-weight: 700;
    }

    .history-text {
        margin: 0;
        color: #20283a;
        font-size: 13px;
        line-height: 1.55;
        word-break: break-word;
    }

    .history-muted {
        color: #7b8799;
    }

    .history-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        margin-top: 0;
        border: 1px solid #dbe7f8;
        border-radius: 7px;
        background: #fbfdff;
        overflow: hidden;
    }

    .history-meta {
        display: grid;
        grid-template-columns: 34px minmax(0, 1fr);
        gap: 12px;
        align-items: center;
        min-height: 64px;
        padding: 12px 20px;
    }

    .history-meta + .history-meta {
        border-left: 1px solid #dbe7f8;
    }

    .history-meta-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #f0f6ff;
        color: #2477ff;
        font-size: 18px;
    }

    .history-meta span {
        display: block;
        margin-bottom: 3px;
        color: #657086;
        font-size: 13px;
        line-height: 1.25;
    }

    .history-meta strong {
        display: block;
        color: #20283a;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.35;
        word-break: break-word;
    }

    .history-images {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }

    .history-image-link {
        display: block;
        width: 98px;
        height: 62px;
        border: 1px solid #dce5f1;
        border-radius: 7px;
        overflow: hidden;
        background: #f7faff;
        box-shadow: 0 5px 12px rgba(32, 40, 58, 0.08);
    }

    .history-image-link img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .history-no-image {
        margin-top: 12px;
        color: #7b8799;
        font-size: 13px;
    }

    .history-empty {
        padding: 42px 16px;
        border: 1px dashed #ccd5e3;
        border-radius: 8px;
        background: #fbfcfe;
        text-align: center;
    }

    .history-empty h4 {
        margin: 0 0 6px;
        color: #1f2937;
        font-size: 18px;
        font-weight: 600;
    }

    .history-empty p {
        margin: 0;
        color: #6c7d91;
    }

    @media (max-width: 767px) {
        .service-history-header,
        .history-item-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .history-timeline {
            padding-left: 24px;
        }

        .history-item:before {
            left: -27px;
        }

        .history-date {
            text-align: left;
        }

        .history-detail-grid,
        .history-meta-grid {
            grid-template-columns: 1fr;
        }

        .history-detail,
        .history-detail + .history-detail {
            border-left: 0;
            padding: 0;
        }

        .history-detail + .history-detail {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid #e1e8f3;
        }

        .history-meta + .history-meta {
            border-left: 0;
            border-top: 1px solid #dbe7f8;
        }
    }
</style>

<div class="m-content service-history-page">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__body">
                    <div class="service-history-header">
                        <div>
                            <h3 class="service-history-title">Service Ticket History</h3>
                            <p class="service-history-subtitle">
                                <?php if (!empty($ticket_id)) { ?>
                                    Ticket ID: <strong><?= html_escape($ticket_id); ?></strong>
                                <?php } else { ?>
                                    Reopen and closure activity for this service ticket.
                                <?php } ?>
                            </p>
                        </div>
                        <a class="service-history-back" href="<?= site_url('admin/raise/ticket'); ?>">
                            <i class="fa fa-angle-left"></i>
                            <span>Back</span>
                        </a>
                    </div>

                    <?php if (empty($ticket_history)) { ?>
                        <div class="history-empty">
                            <h4>No history found</h4>
                            <p>This ticket does not have any reopen or closure history yet.</p>
                        </div>
                    <?php } else { ?>
                        <div class="history-timeline">
                            <?php foreach ($ticket_history as $index => $history) {
                                $new_status = count($ticket_history) == 1 && $history->ticket_status == 1 ? 3 : $history->ticket_status;
                                $status = service_ticket_history_status($new_status ?? 1);
                                $reopen_images = service_ticket_history_images($history->reopen_images ?? '');
                                $close_images = service_ticket_history_images($history->close_images ?? '');
                            ?>
                                <div class="history-item">
                                    <div class="history-item-head">
                                        <div class="history-head-left">
                                            <span class="history-status <?= $status['class']; ?>"><?= $status['label']; ?></span>
                                            <span class="history-cycle">History #<?= count($ticket_history) - $index; ?></span>
                                        </div>
                                        <div class="history-date">
                                            <i class="fa fa-calendar-o"></i>
                                            <span><?= service_ticket_history_date($history->created_at ?? ''); ?></span>
                                        </div>
                                    </div>
                                    <div class="history-item-body">
                                        <div class="history-detail-grid">
                                            <div class="history-detail">
                                                <div class="history-detail-icon">
                                                    <i class="fa fa-commenting-o"></i>
                                                </div>
                                                <div>
                                                    <div class="history-label">Reopen Description</div>
                                                    <p class="history-text <?= empty($history->reopen_description) ? 'history-muted' : ''; ?>">
                                                        <?= !empty($history->reopen_description) ? nl2br(html_escape($history->reopen_description)) : 'No reopen description added.'; ?>
                                                    </p>
                                                    <?php if (!empty($reopen_images)) { ?>
                                                        <div class="history-images">
                                                            <?php foreach ($reopen_images as $image) {
                                                                $image_url = service_ticket_history_image_url($image);
                                                            ?>
                                                                <a class="history-image-link" href="javascript:void(0);">
                                                                    <img src="<?= html_escape($image_url); ?>" onclick="showDetails('<?= html_escape($image_url); ?>')" alt="Reopen Image">
                                                                </a>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } else { ?>
                                                        <div class="history-no-image">No reopen images uploaded.</div>
                                                    <?php } ?>
                                                </div>
                                            </div>

                                            <div class="history-detail history-detail-no-icon">
                                                <div>
                                                    <div class="history-label">Closure Remark</div>
                                                    <p class="history-text <?= empty($history->close_description) ? 'history-muted' : ''; ?>">
                                                        <?= !empty($history->close_description) ? nl2br(html_escape($history->close_description)) : 'No Closure Remark added.'; ?>
                                                    </p>
                                                    <?php if (!empty($close_images)) { ?>
                                                        <div class="history-images">
                                                            <?php foreach ($close_images as $image) {
                                                                $image_url = service_ticket_history_image_url($image);
                                                            ?>
                                                                <a class="history-image-link" href="javascript:void(0);">
                                                                    <img src="<?= html_escape($image_url); ?>" onclick="showDetails('<?= html_escape($image_url); ?>')" alt="Closure Image">
                                                                </a>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } else { ?>
                                                        <div class="history-no-image">No Closure images uploaded.</div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="history-meta-grid">
                                            <div class="history-meta">
                                                <div class="history-meta-icon">
                                                    <i class="fa fa-user-o"></i>
                                                </div>
                                                <div>
                                                    <span>Issue Reported To</span>
                                                    <!-- <strong><?= !empty($history->issue_related_to) ? html_escape($history->issue_related_to) : '-'; ?></strong> -->
                                                    <strong><?= !empty($service_ticket_data->user_name) ? html_escape($service_ticket_data->user_name) : '-'; ?></strong>
                                                </div>
                                            </div>
                                            <!-- <div class="history-meta">
                                                <span>Acknowledgement Count</span>
                                                <strong><?= html_escape($history->acknowledgement_count ?? 0); ?></strong>
                                            </div> -->
                                            <div class="history-meta">
                                                <div class="history-meta-icon">
                                                    <i class="fa fa-calendar-o"></i>
                                                </div>
                                                <div>
                                                    <span>Closure Date</span>
                                                    <strong><?=($history->ticket_status == 2 ? service_ticket_history_date($history->updated_at ?? '') : '-'); ?></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/image_preview"); ?>
