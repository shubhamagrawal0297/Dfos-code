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

        return array('label' => 'Reopened', 'class' => 'history-status-open');
    }
}

$ticket_history = isset($ticket_history) && is_array($ticket_history) ? $ticket_history : array();
$ticket_id = !empty($ticket_history) ? ($ticket_history[0]->service_ticket_no ?? '') : '';
?>

<style>
    .service-history-page {
        color: #2f3a4a;
    }

    .service-history-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .service-history-title {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
    }

    .service-history-subtitle {
        margin: 5px 0 0;
        color: #6c7d91;
        font-size: 13px;
    }

    .service-history-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 8px 14px;
        border-radius: 6px;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
    }

    .history-timeline {
        position: relative;
        padding-left: 28px;
    }

    .history-timeline:before {
        content: "";
        position: absolute;
        left: 8px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: #dfe5ef;
    }

    .history-item {
        position: relative;
        margin-bottom: 18px;
        border: 1px solid #e5eaf1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(31, 41, 55, 0.04);
    }

    .history-item:before {
        content: "";
        position: absolute;
        left: -25px;
        top: 22px;
        width: 12px;
        height: 12px;
        border: 3px solid #5670F1;
        border-radius: 50%;
        background: #fff;
        z-index: 1;
    }

    .history-item-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px;
        border-bottom: 1px solid #edf1f6;
    }

    .history-head-left {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .history-cycle {
        color: #6c7d91;
        font-size: 13px;
        font-weight: 600;
    }

    .history-status {
        display: inline-flex;
        align-items: center;
        min-height: 26px;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
    }

    .history-status-open {
        color: #9a3412;
        background: #fff4e8;
    }

    .history-status-closed {
        color: #166534;
        background: #eaf8ef;
    }

    .history-date {
        color: #6c7d91;
        font-size: 13px;
        text-align: right;
    }

    .history-item-body {
        padding: 18px;
    }

    .history-section {
        margin-bottom: 18px;
    }

    .history-section-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .history-section:last-child {
        margin-bottom: 0;
    }

    .history-label {
        margin-bottom: 7px;
        color: #1f2937;
        font-size: 14px;
        font-weight: 600;
    }

    .history-text {
        margin: 0;
        color: #4b5563;
        line-height: 1.55;
        word-break: break-word;
    }

    .history-muted {
        color: #8a98aa;
    }

    .history-meta-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }

    .history-meta {
        padding: 12px;
        border: 1px solid #edf1f6;
        border-radius: 6px;
        background: #fbfcfe;
    }

    .history-meta span {
        display: block;
        margin-bottom: 4px;
        color: #6c7d91;
        font-size: 12px;
    }

    .history-meta strong {
        color: #2f3a4a;
        font-size: 13px;
        font-weight: 600;
    }

    .history-images {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .history-image-link {
        display: block;
        width: 82px;
        height: 82px;
        border: 1px solid #e0e7f1;
        border-radius: 6px;
        overflow: hidden;
        background: #f7f9fc;
    }

    .history-image-link img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .history-no-image {
        margin-top: 10px;
        color: #8a98aa;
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

        .history-date {
            text-align: left;
        }

        .history-meta-grid {
            grid-template-columns: 1fr;
        }

        .history-section-grid {
            grid-template-columns: 1fr;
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
                        <a class="service-history-back btn btn-secondary" href="<?= site_url('admin/raise/ticket'); ?>">Back</a>
                    </div>

                    <?php if (empty($ticket_history)) { ?>
                        <div class="history-empty">
                            <h4>No history found</h4>
                            <p>This ticket does not have any reopen or closure history yet.</p>
                        </div>
                    <?php } else { ?>
                        <div class="history-timeline">
                            <?php foreach ($ticket_history as $index => $history) {
                                $status = service_ticket_history_status($history->ticket_status ?? 1);
                                $reopen_images = service_ticket_history_images($history->reopen_images ?? '');
                                $close_images = service_ticket_history_images($history->close_images ?? '');
                            ?>
                                <div class="history-item">
                                    <div class="history-item-head">
                                        <div class="history-head-left">
                                            <span class="history-status <?= $status['class']; ?>"><?= $status['label']; ?></span>
                                            <span class="history-cycle">History #<?= count($ticket_history) - $index; ?></span>
                                        </div>
                                        <div class="history-date"><?= service_ticket_history_date($history->created_at ?? ''); ?></div>
                                    </div>
                                    <div class="history-item-body">
                                        <div class="history-section-grid">
                                            <div class="history-section">
                                                <div class="history-label">Reopen Description</div>
                                                <p class="history-text <?= empty($history->reopen_description) ? 'history-muted' : ''; ?>">
                                                    <?= !empty($history->reopen_description) ? nl2br(html_escape($history->reopen_description)) : 'No reopen description added.'; ?>
                                                </p>
                                                <?php if (!empty($reopen_images)) { ?>
                                                    <div class="history-images">
                                                        <?php foreach ($reopen_images as $image) {
                                                            $image_url = service_ticket_history_image_url($image);
                                                        ?>
                                                            <a class="history-image-link" href="javascript:void(0);" >
                                                                <img src="<?= html_escape($image_url); ?>" onclick="showDetails('<?= html_escape($image_url); ?>')" alt="Reopen Image">
                                                            </a>
                                                        <?php } ?>
                                                    </div>
                                                <?php } else { ?>
                                                    <div class="history-no-image">No reopen images uploaded.</div>
                                                <?php } ?>
                                            </div>

                                            <div class="history-section">
                                                <div class="history-label">Closure Remark</div>
                                                <p class="history-text <?= empty($history->close_description) ? 'history-muted' : ''; ?>">
                                                    <?= !empty($history->close_description) ? nl2br(html_escape($history->close_description)) : 'No Closure Remark added.'; ?>
                                                </p>
                                                <?php if (!empty($close_images)) { ?>
                                                    <div class="history-images">
                                                        <?php foreach ($close_images as $image) {
                                                            $image_url = service_ticket_history_image_url($image);
                                                        ?>
                                                            <a class="history-image-link" href="javascript:void(0);" >
                                                                <img src="<?= html_escape($image_url); ?>" onclick="showDetails('<?= html_escape($image_url); ?>')" alt="Closure Image">
                                                            </a>
                                                        <?php } ?>
                                                    </div>
                                                <?php } else { ?>
                                                    <div class="history-no-image">No Closure images uploaded.</div>
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <div class="history-meta-grid">
                                            <div class="history-meta">
                                                <span>Issue Related To</span>
                                                <strong><?= !empty($history->issue_related_to) ? html_escape($history->issue_related_to) : '-'; ?></strong>
                                            </div>
                                            <!-- <div class="history-meta">
                                                <span>Acknowledgement Count</span>
                                                <strong><?= html_escape($history->acknowledgement_count ?? 0); ?></strong>
                                            </div> -->
                                            <div class="history-meta">
                                                <span>Closure Date</span>
                                                <strong><?=($history->ticket_status == 2 ? service_ticket_history_date($history->updated_at ?? '') : '-'); ?></strong>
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