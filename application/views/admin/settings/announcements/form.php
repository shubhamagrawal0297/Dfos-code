<?php
$ann = !empty($announcement) ? $announcement : [];
$contentTypes = !empty($ann['content_type']) ? array_map('trim', explode(',', $ann['content_type'])) : ['text'];
$targetRoles = !empty($ann['target_role']) ? array_map('trim', explode(',', $ann['target_role'])) : ['all'];
$targetUserIds = !empty($ann['target_user_ids']) ? array_map('trim', explode(',', $ann['target_user_ids'])) : [];
$moduleIds = !empty($ann['module_ids']) ? array_map('trim', explode(',', $ann['module_ids'])) : [];
$users = !empty($users) ? $users : [];
$roles = !empty($roles) ? $roles : [];
$modules = !empty($modules) ? $modules : [];
$moduleTypes = !empty($moduleTypes) ? $moduleTypes : [];
$designations = !empty($designations) ? $designations : [];
$departments = !empty($departments) ? $departments : [];
$isEdit = !empty($ann['id']);
$videoUrl = (string) ($ann['video_url'] ?? '');
$isLocalVideo = $videoUrl !== '' && strpos($videoUrl, 'http://') !== 0 && strpos($videoUrl, 'https://') !== 0;
$localVideoSrc = $isLocalVideo ? site_url(IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . $videoUrl) : '';
$remoteVideoUrl = $isLocalVideo ? '' : $videoUrl;
$videoSource = $isLocalVideo ? 'file' : 'url';

if (!function_exists('announcement_dt_value')) {
    function announcement_dt_value($value) {
        if (empty($value) || $value === '0000-00-00 00:00:00') {
            return '';
        }
        return date('Y-m-d H:i', strtotime($value));
    }
}
?>
<?php $this->load->view("layout/header"); ?>
<style>
    .ann-dropzone {
        position: relative;
        min-height: 168px;
        padding: 36px 12px 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        background: #F8FAFC;
        transition: border-color .15s ease, background .15s ease;
    }
    .ann-dropzone.is-dragover { border-color: #5570F1; background: #EEF2FF; }
    .ann-dropzone__label {
        position: absolute;
        top: 10px;
        left: 12px;
        margin: 0;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        color: #1F2937;
        pointer-events: none;
    }
    .ann-dropzone__icon {
        width: 36px;
        height: 36px;
        margin: 0 0 8px;
        flex-shrink: 0;
        color: #5570F1;
    }
    .ann-dropzone .m-dropzone__msg-title { font-size: 14px; }
    .ann-dropzone .m-dropzone__msg-title span { color: #5570F1; font-weight: 600; }
    .ann-dropzone__preview { margin-top: 12px; width: 100%; }
    .ann-dropzone__preview img,
    .ann-dropzone__preview video { max-width: 100%; max-height: 160px; border-radius: 8px; border: 1px solid #E1E2E9; }
    .ann-dropzone__filename { font-size: 12px; color: #6C7D91; margin-top: 6px; }
    .ann-dropzone__filename a { color: #5570F1; font-weight: 600; }
    .select2-container { width: 100% !important; }
    .ann-form .select2-container--default .select2-selection--multiple {
        min-height: 38px;
    }
    .ann-form .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        flex-wrap: wrap;
        align-items: center;
        overflow: visible !important;
        white-space: normal !important;
        text-overflow: clip !important;
        padding: 4px 8px !important;
    }
    .ann-form .select2-container--default .select2-selection--multiple .select2-selection__placeholder {
        float: none !important;
        margin-top: 0 !important;
        position: static !important;
        left: auto !important;
        padding-left: 4px;
        line-height: 28px;
        color: #6C7D91;
    }
    .ann-form .select2-container--default .select2-selection--multiple .select2-search--inline {
        float: none !important;
        flex: 1 1 12rem;
        margin: 0;
    }
    .ann-form .select2-container--default .select2-selection--multiple .select2-search--inline .select2-search__field {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 4px !important;
        height: 28px;
        line-height: 28px;
    }
    .ann-form .select2-container--default .select2-selection--multiple .select2-selection__choice {
        float: none;
        margin-top: 2px;
        margin-bottom: 2px;
    }
    .ann-form .m-checkbox-inline .m-checkbox {
        display: inline-block;
        padding-left: 36px;
        margin-right: 28px;
        margin-bottom: 0;
        line-height: 24px;
    }
    .ann-form .m-checkbox-inline .m-checkbox > span {
        width: 24px;
        height: 24px;
        border-radius: 8px;
        top: 0;
    }
    .ann-form .m-radio-inline .m-radio {
        display: inline-block;
        padding-left: 36px;
        margin-right: 28px;
        margin-bottom: 0;
        line-height: 24px;
    }
    .ann-form .m-radio-inline .m-radio > span {
        width: 24px;
        height: 24px;
        top: 0;
    }
    .ann-content-box {
        border: 1px solid #E8ECF5;
        border-radius: 12px;
        background: #F8FAFC;
        padding: 16px 18px 10px;
        margin-bottom: 8px;
    }
    .ann-content-box__note,
    .ann-content-box__hint {
        display: block;
        font-size: 12px;
        color: #6C7D91;
    }
    .ann-content-box__note {
        margin: 4px 0 10px;
    }
    .ann-content-box__hint {
        margin: 6px 0 14px;
    }
    .ann-media-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        grid-template-rows: auto 1fr auto;
        column-gap: 16px;
        row-gap: 10px;
        align-items: stretch;
    }
    .ann-media-head,
    .ann-media-foot {
        min-width: 0;
    }
    .ann-media-head .form-label { margin-bottom: 6px; }
    .ann-media-grid > .ann-dropzone,
    .ann-media-grid > .ann-video-panels {
        width: 100%;
        min-height: 168px;
        align-self: stretch;
    }
    .ann-video-panels {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .ann-video-panels .ann-video-panel,
    .ann-video-panels .ann-dropzone,
    .ann-video-panels .ann-url-box {
        flex: 1 1 auto;
        width: 100%;
        height: 100%;
        min-height: 168px;
    }
    .ann-url-box {
        position: relative;
        min-height: 168px;
        padding: 36px 12px 16px;
        border: 1px dashed #CFD3D4;
        border-radius: 8px;
        background: #F8FAFC;
    }
    .ann-media-foot { margin-top: 0; }
    .ann-content-box .m-radio-inline .m-radio {
        margin-right: 16px;
        font-size: 13px;
    }
    @media (max-width: 767px) {
        .ann-media-grid {
            grid-template-columns: 1fr;
            grid-template-rows: none;
        }
        .ann-media-head:empty,
        .ann-media-foot:empty { display: none; }
    }
    .ann-target-users-row {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .ann-target-users-row__select {
        flex: 1 1 72%;
        min-width: 0;
    }
    .ann-target-users-row__btn {
        flex: 0 0 28%;
        max-width: 180px;
    }
    .ann-bulk-users-btn {
        width: 100% !important;
        min-width: 0 !important;
        height: 38px !important;
        padding: 8px 10px !important;
        font-size: 12px !important;
        text-transform: none;
        letter-spacing: 0;
        white-space: nowrap;
    }
    .ann-bulk-select-all {
        margin: 0;
    }
    .ann-bulk-modal .m-checkbox.ann-bulk-check {
        display: inline-flex;
        align-items: center;
        position: relative;
        padding-left: 32px;
        margin: 0;
        min-height: 22px;
        line-height: 22px;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        white-space: nowrap;
    }
    .ann-bulk-modal .m-checkbox.ann-bulk-check > span {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        border: 1.5px solid #CFD3D4;
        background: #fff;
        top: 0;
        left: 0;
    }
    .ann-bulk-modal .m-checkbox.ann-bulk-check > input:checked ~ span {
        border-color: #5570F1;
        background-color: #5570F1;
    }
    .ann-bulk-modal .m-checkbox.ann-bulk-check > input:checked ~ span:after {
        border-color: #fff;
    }
    .ann-bulk-table td .ann-bulk-check {
        padding-left: 22px;
        font-size: 0;
    }
    .ann-bulk-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 10060;
        background: rgba(15, 23, 42, 0.55);
        padding: 12px;
    }
    .ann-bulk-modal.is-open { display: flex; align-items: stretch; justify-content: center; }
    .ann-bulk-modal__dialog {
        width: 100%;
        height: 100%;
        max-width: none;
        background: #fff;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
    }
    .ann-bulk-modal__header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 24px 12px;
        border-bottom: 1px solid #EEF2F6;
    }
    .ann-bulk-modal__title { font-size: 20px; font-weight: 700; color: #111827; margin: 0; }
    .ann-bulk-modal__subtitle { font-size: 13px; color: #6C7D91; margin: 4px 0 0; }
    .ann-bulk-modal__close {
        border: 0;
        background: #F8FAFC;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        font-size: 22px;
        line-height: 1;
        color: #475569;
        cursor: pointer;
    }
    .ann-bulk-modal__body { padding: 16px 24px; overflow: auto; flex: 1; min-height: 0; }
    .ann-bulk-filter {
        background: #F8FAFC;
        border: 1px solid #EEF2F6;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 16px;
    }
    .ann-bulk-filter__actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 12px;
    }
    .ann-bulk-filter .select2-container {
        width: 100% !important;
    }
    .ann-bulk-filter .select2-container--default .select2-selection--multiple {
        min-height: 38px;
        overflow: hidden;
    }
    .ann-bulk-filter .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: block;
        padding-right: 8px;
    }
    .ann-bulk-filter .select2-container--default .select2-selection--multiple .select2-selection__placeholder {
        overflow: visible;
        text-overflow: clip;
        white-space: nowrap;
        color: #6C7D91;
    }
    .ann-bulk-note {
        background: #EEF2FF;
        color: #3D56D6;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 12px;
        margin-top: 12px;
    }
    .ann-bulk-users__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .ann-bulk-search { margin-bottom: 12px; }
    .ann-bulk-table-wrap {
        flex: 1;
        min-height: 240px;
        height: calc(100vh - 340px);
        overflow: auto;
        border: 1px solid #EEF2F6;
        border-radius: 12px;
    }
    .ann-bulk-table { width: 100%; margin: 0; }
    .ann-bulk-table th {
        background: #F8FAFC;
        font-size: 12px;
        font-weight: 700;
        color: #6C7D91;
        padding: 10px 12px;
        position: sticky;
        top: 0;
        z-index: 1;
        vertical-align: middle;
    }
    .ann-bulk-table td { font-size: 13px; padding: 10px 12px; color: #1F2937; vertical-align: middle; }
    .ann-bulk-table tbody tr:hover { background: #F8FAFC; }
    .ann-bulk-empty { text-align: center; color: #6C7D91; padding: 28px 12px; }
    .ann-bulk-modal__footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 24px;
        border-top: 1px solid #EEF2F6;
        background: #fff;
    }
</style>
<div class="m-content ann-form-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width:100%;">
                    <h3 class="m-portlet__head-text">
                        <span style="float:left;margin-top:8px;"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                        <a href="<?= site_url('admin/settings/announcements'); ?>" class="btn ann-btn" style="float:right;">Back</a>
                    </h3>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <?= validation_errors('<div class="sf-flash-banner sf-flash-banner--error"><p class="sf-flash-banner__message">', '</p></div>'); ?>
            <form class="m-form m-form--fit m-form--label-align-right ann-form" method="post" action="<?= $action; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Title <span id="alert">*</span></label>
                                <input class="form-control m-input" type="text" name="title" required maxlength="255" value="<?= htmlspecialchars($ann['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter title">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Show Frequency <span id="alert">*</span></label>
                                <select class="form-control m-input m-select2 ann-select2" name="show_frequency" data-placeholder="Select frequency" required>
                                    <?php foreach (['once' => 'Once', 'always' => 'Always', 'daily' => 'Daily', 'weekly' => 'Weekly'] as $val => $label): ?>
                                        <option value="<?= $val; ?>" <?= (($ann['show_frequency'] ?? 'once') === $val) ? 'selected' : ''; ?>><?= $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea class="form-control m-input" name="description" rows="4" placeholder="Enter description"><?= htmlspecialchars($ann['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="ann-content-box">
                                <div class="form-group mb-0">
                                    <label class="form-label">Content Type <span id="alert">*</span></label>
                                    <small class="ann-content-box__note">The content types selected here will be displayed to users in the announcement popup.</small>
                                    <div class="m-checkbox-inline mt-1">
                                        <?php foreach (['text' => 'Text', 'image' => 'Image', 'pdf' => 'PDF', 'video' => 'Video'] as $val => $label): ?>
                                            <label class="m-checkbox m-checkbox--brand">
                                                <input type="checkbox" name="content_type[]" value="<?= $val; ?>" <?= in_array($val, $contentTypes, true) ? 'checked' : ''; ?>>
                                                <?= $label; ?>
                                                <span></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <small class="ann-content-box__hint">Select Image, PDF, or Video above, then add the matching file or link in the box below.</small>
                                </div>
                                <div class="ann-media-grid">
                                    <div class="ann-media-head"></div>
                                    <div class="ann-media-head"></div>
                                    <div class="ann-media-head">
                                        <label class="form-label">Video source</label>
                                        <div class="m-radio-inline mt-1">
                                            <label class="m-radio m-radio--brand">
                                                <input type="radio" name="video_source" value="url" <?= $videoSource === 'url' ? 'checked' : ''; ?>>
                                                Video link
                                                <span></span>
                                            </label>
                                            <label class="m-radio m-radio--brand">
                                                <input type="radio" name="video_source" value="file" <?= $videoSource === 'file' ? 'checked' : ''; ?>>
                                                Upload video file
                                                <span></span>
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-1">Only one source is used. Choose a video link or a file upload.</small>
                                    </div>
                                    <div class="m-dropzone ann-dropzone" data-input="#ann_image_input" data-preview="#ann_image_preview" data-kind="image">
                                        <span class="ann-dropzone__label">Image</span>
                                        <input type="file" name="image" id="ann_image_input" accept="image/*" hidden>
                                        <svg class="ann-dropzone__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M16 8l-4-4m0 0L8 8m4-4v12" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <h3 class="m-dropzone__msg-title">Drop image here or <span>browse</span></h3>
                                        <span class="m-dropzone__msg-desc">Supports jpg, jpeg, png, gif, webp</span>
                                        <div class="ann-dropzone__preview" id="ann_image_preview">
                                            <?php if (!empty($ann['image'])): ?>
                                                <img src="<?= site_url(IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . $ann['image']); ?>" alt="Current image">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="m-dropzone ann-dropzone" data-input="#ann_pdf_input" data-preview="#ann_pdf_preview" data-kind="pdf">
                                        <span class="ann-dropzone__label">PDF</span>
                                        <input type="file" name="pdf" id="ann_pdf_input" accept="application/pdf" hidden>
                                        <svg class="ann-dropzone__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M16 8l-4-4m0 0L8 8m4-4v12" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <h3 class="m-dropzone__msg-title">Drop PDF here or <span>browse</span></h3>
                                        <span class="m-dropzone__msg-desc">Supports pdf</span>
                                        <div class="ann-dropzone__preview" id="ann_pdf_preview">
                                            <?php if (!empty($ann['pdf'])): ?>
                                                <div class="ann-dropzone__filename">
                                                    <a href="<?= htmlspecialchars(site_url(IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . $ann['pdf']), ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener"><?= htmlspecialchars($ann['pdf'], ENT_QUOTES, 'UTF-8'); ?></a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="ann-video-panels">
                                        <div class="ann-video-panel" id="ann_video_file_panel" <?= $videoSource === 'url' ? 'style="display:none;"' : ''; ?>>
                                            <div class="m-dropzone ann-dropzone" data-input="#ann_video_input" data-preview="#ann_video_preview" data-kind="video">
                                                <span class="ann-dropzone__label">Video</span>
                                                <input type="file" name="video_file" id="ann_video_input" accept="video/mp4,video/webm,video/ogg,video/quicktime" hidden>
                                                <svg class="ann-dropzone__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M16 8l-4-4m0 0L8 8m4-4v12" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <h3 class="m-dropzone__msg-title">Drop video here or <span>browse</span></h3>
                                                <span class="m-dropzone__msg-desc">Supports mp4, webm, ogg, mov</span>
                                                <div class="ann-dropzone__preview" id="ann_video_preview">
                                                    <?php if ($isLocalVideo): ?>
                                                        <video src="<?= htmlspecialchars($localVideoSrc, ENT_QUOTES, 'UTF-8'); ?>" controls></video>
                                                        <div class="ann-dropzone__filename"><?= htmlspecialchars($videoUrl, ENT_QUOTES, 'UTF-8'); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ann-video-panel" id="ann_video_url_panel" <?= $videoSource === 'file' ? 'style="display:none;"' : ''; ?>>
                                            <div class="ann-url-box">
                                                <span class="ann-dropzone__label">Video</span>
                                                <input class="form-control m-input" type="text" name="video_url" id="ann_video_url" value="<?= htmlspecialchars($remoteVideoUrl, ENT_QUOTES, 'UTF-8'); ?>" placeholder="YouTube, Vimeo or MP4 URL">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ann-media-foot"></div>
                                    <div class="ann-media-foot"></div>
                                    <div class="ann-media-foot">
                                        <div class="m-checkbox-inline">
                                            <label class="m-checkbox m-checkbox--brand">
                                                <input type="checkbox" name="autoplay" value="1" <?= ((int) ($ann['autoplay'] ?? 0) === 1) ? 'checked' : ''; ?>>
                                                Autoplay
                                                <span></span>
                                            </label>
                                        </div>
                                        <small class="text-muted d-block">When enabled, the video plays automatically in the announcement popup.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Popup Size</label>
                                <select class="form-control m-input m-select2 ann-select2" name="popup_size" data-placeholder="Select size">
                                    <?php foreach (['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large', 'fullscreen' => 'Fullscreen'] as $val => $label): ?>
                                        <option value="<?= $val; ?>" <?= (($ann['popup_size'] ?? 'medium') === $val) ? 'selected' : ''; ?>><?= $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Close Button Label</label>
                                <input class="form-control m-input" type="text" name="button_label" value="<?= htmlspecialchars($ann['button_label'] ?? 'Got it', ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">CTA Label</label>
                                <input class="form-control m-input" type="text" name="cta_label" value="<?= htmlspecialchars($ann['cta_label'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Learn more">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">CTA URL</label>
                                <input class="form-control m-input" type="url" name="cta_url" value="<?= htmlspecialchars($ann['cta_url'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Sort Order</label>
                                <input class="form-control m-input" type="number" name="sort_order" value="<?= (int) ($ann['sort_order'] ?? 0); ?>">
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label class="form-label">Target Role</label>
                                <select class="form-control m-input m-select2 ann-select2" id="ann_target_role" name="target_role[]" multiple data-placeholder="Select roles">
                                    <option value="all" <?= in_array('all', $targetRoles, true) ? 'selected' : ''; ?>>All roles</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= (int) $role->role_id; ?>" <?= in_array((string) $role->role_id, $targetRoles, true) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($role->role_name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">If nothing is selected it is treated as all roles. Choose specific roles to limit who sees it.</small>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="form-group">
                                <label class="form-label">Target Users</label>
                                <div class="ann-target-users-row">
                                    <div class="ann-target-users-row__select">
                                        <select class="form-control m-input m-select2 ann-select2" id="target_user_ids" name="target_user_ids[]" multiple data-placeholder="Search by name, email or ID">
                                            <?php foreach ($users as $user): ?>
                                                <?php
                                                    $userId = (string) $user->user_id;
                                                    $userLabel = trim($user->firstname . ' ' . $user->lastname) . ' | ' . $user->email . ' | ID: ' . $userId;
                                                ?>
                                                <option value="<?= (int) $user->user_id; ?>" <?= in_array($userId, $targetUserIds, true) ? 'selected' : ''; ?>>
                                                    <?= htmlspecialchars($userLabel, ENT_QUOTES, 'UTF-8'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="ann-target-users-row__btn">
                                        <button type="button" class="btn ann-btn ann-bulk-users-btn" id="ann_bulk_users_btn">Bulk Selection</button>
                                    </div>
                                </div>
                                <small class="text-muted">Leave empty to show to all users in the selected roles.</small>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Module Selection</label>
                                <div class="ann-target-users-row">
                                    <div class="ann-target-users-row__select">
                                        <select class="form-control m-input m-select2 ann-select2" id="module_ids" name="module_ids[]" multiple data-placeholder="Select modules">
                                            <?php foreach ($modules as $module): ?>
                                                <?php $modId = (string) $module->module_id; ?>
                                                <option value="<?= (int) $module->module_id; ?>" <?= in_array($modId, $moduleIds, true) ? 'selected' : ''; ?>>
                                                    <?= htmlspecialchars($module->module_name . ' | ID: ' . $modId, ENT_QUOTES, 'UTF-8'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="ann-target-users-row__btn">
                                        <button type="button" class="btn ann-btn ann-bulk-users-btn" id="ann_bulk_modules_btn">Bulk Selection</button>
                                    </div>
                                </div>
                                <small class="text-muted">Leave empty to show after login / on the home dashboard. If modules are selected, the popup appears after that module is chosen.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Date</label>
                                <input class="form-control m-input ann-datetimepicker" type="text" name="start_date" value="<?= htmlspecialchars(announcement_dt_value($ann['start_date'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="yyyy-mm-dd hh:ii" autocomplete="off" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Date</label>
                                <input class="form-control m-input ann-datetimepicker" type="text" name="end_date" value="<?= htmlspecialchars(announcement_dt_value($ann['end_date'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="yyyy-mm-dd hh:ii" autocomplete="off" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12 text-right">
                                <a href="<?= site_url('admin/settings/announcements'); ?>" class="btn ann-btn">Cancel</a>
                                <button type="submit" class="btn ann-btn"><?= $isEdit ? 'Update' : 'Submit'; ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="ann-bulk-modal" id="ann_bulk_modal" aria-hidden="true">
    <div class="ann-bulk-modal__dialog">
        <div class="ann-bulk-modal__header">
            <div>
                <h3 class="ann-bulk-modal__title">Bulk User Selection</h3>
                <p class="ann-bulk-modal__subtitle">Filter and select users. Selected users are added to Target Users.</p>
            </div>
            <button type="button" class="ann-bulk-modal__close" id="ann_bulk_close" aria-label="Close">&times;</button>
        </div>
        <div class="ann-bulk-modal__body">
            <div class="ann-bulk-filter">
                <div class="ann-bulk-filter__title">Filter Users</div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group mb-0">
                            <label class="form-label">Role</label>
                            <select class="form-control" id="ann_bulk_role" multiple data-placeholder="Select role">
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= (int) $role->role_id; ?>"><?= htmlspecialchars($role->role_name, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-0">
                            <label class="form-label">Designation</label>
                            <select class="form-control" id="ann_bulk_designation" multiple data-placeholder="Select designation">
                                <?php foreach ($designations as $row): ?>
                                    <option value="<?= htmlspecialchars($row->user_designation, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($row->user_designation, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-0">
                            <label class="form-label">Department</label>
                            <select class="form-control" id="ann_bulk_department" multiple data-placeholder="Select department">
                                <?php foreach ($departments as $row): ?>
                                    <option value="<?= htmlspecialchars($row->department, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($row->department, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="ann-bulk-filter__actions">
                    <button type="button" class="btn ann-btn" id="ann_bulk_apply_filter" style="min-width:auto;text-transform:none;letter-spacing:0;">Apply Filter</button>
                </div>
                <div class="ann-bulk-note">Role, designation and department only filter this list. They are not saved on the announcement.</div>
            </div>
            <div class="ann-bulk-users__head">
                <strong>Users</strong>
            </div>
            <input class="form-control m-input ann-bulk-search" type="text" id="ann_bulk_search" placeholder="Search by name, email or ID">
            <div class="ann-bulk-table-wrap">
                <table class="table table-hover ann-bulk-table">
                    <thead>
                        <tr>
                            <th style="width:140px;">
                                <label class="m-checkbox m-checkbox--brand ann-bulk-check ann-bulk-select-all">
                                    <input type="checkbox" id="ann_bulk_select_all">
                                    Select All
                                    <span></span>
                                </label>
                            </th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Designation</th>
                            <th>Department</th>
                        </tr>
                    </thead>
                    <tbody id="ann_bulk_user_rows">
                        <tr><td colspan="6" class="ann-bulk-empty">Loading users...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="ann-bulk-modal__footer">
            <button type="button" class="btn ann-btn" id="ann_bulk_cancel">Cancel</button>
            <button type="button" class="btn ann-btn" id="ann_bulk_confirm">Add Selected</button>
        </div>
    </div>
</div>
<div class="ann-bulk-modal" id="ann_bulk_module_modal" aria-hidden="true">
    <div class="ann-bulk-modal__dialog">
        <div class="ann-bulk-modal__header">
            <div>
                <h3 class="ann-bulk-modal__title">Bulk Module Selection</h3>
                <p class="ann-bulk-modal__subtitle">Filter and select modules. Selected modules are added to Module Selection.</p>
            </div>
            <button type="button" class="ann-bulk-modal__close" id="ann_bulk_module_close" aria-label="Close">&times;</button>
        </div>
        <div class="ann-bulk-modal__body">
            <div class="ann-bulk-filter">
                <div class="ann-bulk-filter__title">Filter Modules</div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label class="form-label">Module Type</label>
                            <select class="form-control" id="ann_bulk_module_type" multiple data-placeholder="Select module type">
                                <?php foreach ($moduleTypes as $type): ?>
                                    <option value="<?= htmlspecialchars($type->module_name, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?= htmlspecialchars($type->display_module_name, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label class="form-label">Status</label>
                            <select class="form-control" id="ann_bulk_module_status" multiple data-placeholder="Select status">
                                <option value="0">Active</option>
                                <option value="1">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="ann-bulk-filter__actions">
                    <button type="button" class="btn ann-btn" id="ann_bulk_module_apply_filter" style="min-width:auto;text-transform:none;letter-spacing:0;">Apply Filter</button>
                </div>
                <div class="ann-bulk-note">Module type and status only filter this list. They are not saved on the announcement.</div>
            </div>
            <div class="ann-bulk-users__head">
                <strong>Modules</strong>
            </div>
            <input class="form-control m-input ann-bulk-search" type="text" id="ann_bulk_module_search" placeholder="Search by name, type or ID">
            <div class="ann-bulk-table-wrap">
                <table class="table table-hover ann-bulk-table">
                    <thead>
                        <tr>
                            <th style="width:140px;">
                                <label class="m-checkbox m-checkbox--brand ann-bulk-check ann-bulk-select-all">
                                    <input type="checkbox" id="ann_bulk_module_select_all">
                                    Select All
                                    <span></span>
                                </label>
                            </th>
                            <th>Module Name</th>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="ann_bulk_module_rows">
                        <tr><td colspan="5" class="ann-bulk-empty">Loading modules...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="ann-bulk-modal__footer">
            <button type="button" class="btn ann-btn" id="ann_bulk_module_cancel">Cancel</button>
            <button type="button" class="btn ann-btn" id="ann_bulk_module_confirm">Add Selected</button>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<style>
    .ann-form-page .m-portlet__head {
        padding-left: 24px !important;
        padding-right: 24px !important;
    }
    .ann-form-page .m-form__actions {
        padding-right: 24px !important;
        text-align: right;
    }
    .ann-form-page .m-form__actions .ann-btn {
        margin-left: 10px;
        margin-right: 0 !important;
        float: none !important;
    }
    .ann-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 110px;
        width: auto !important;
        height: 38px !important;
        padding: 8px 18px !important;
        border-radius: 8px !important;
        border: 1px solid rgba(85, 112, 241, 0.45) !important;
        background: rgba(85, 112, 241, 0.12) !important;
        color: #5570F1 !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        box-shadow: none !important;
        transition: background .15s ease, border-color .15s ease, color .15s ease;
    }
    .ann-btn img {
        width: 16px;
        height: 16px;
        margin-right: 8px;
        filter: invert(37%) sepia(72%) saturate(1844%) hue-rotate(213deg) brightness(98%) contrast(93%);
    }
    .ann-btn:hover,
    .ann-btn:focus {
        background: rgba(85, 112, 241, 0.22) !important;
        border-color: #5570F1 !important;
        color: #3d56d6 !important;
        text-decoration: none;
    }
    .ann-form .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        flex-wrap: wrap;
        align-items: center;
        overflow: visible !important;
        white-space: normal !important;
        text-overflow: clip !important;
        padding: 4px 8px !important;
    }
    .ann-form .select2-container--default .select2-selection--multiple .select2-selection__placeholder {
        float: none !important;
        margin-top: 0 !important;
        position: static !important;
        left: auto !important;
        padding-left: 4px;
        line-height: 28px;
    }
    .ann-form .select2-container--default .select2-selection--multiple .select2-search--inline {
        float: none !important;
        flex: 1 1 12rem;
        margin: 0;
    }
    .ann-form .select2-container--default .select2-selection--multiple .select2-search--inline .select2-search__field {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 4px !important;
        height: 28px;
        line-height: 28px;
    }
    .datetimepicker.dropdown-menu {
        position: absolute !important;
        float: none;
        margin: 0 0 2px;
        z-index: 1060 !important;
    }
</style>
<script>
    $(function () {
        if ($.fn.select2) {
            $('.ann-select2').each(function () {
                var $el = $(this);
                if ($el.hasClass('select2-hidden-accessible')) {
                    return;
                }
                var options = {
                    width: '100%',
                    placeholder: $el.data('placeholder') || 'Select',
                    allowClear: !!$el.prop('multiple')
                };
                if ($el.prop('multiple')) {
                    options.closeOnSelect = false;
                }
                $el.select2(options);
            });
            bindTargetRoleExclusive($('#ann_target_role'));
        }

        bindAnnDatetimePickers();

        function bindTargetRoleExclusive($el) {
            if (!$el.length) {
                return;
            }
            var syncing = false;
            $el.on('change', function () {
                if (syncing) {
                    return;
                }
                var values = $el.val() || [];
                if (values.length === 0) {
                    syncing = true;
                    $el.val(['all']).trigger('change');
                    syncing = false;
                    return;
                }
                if (values.indexOf('all') === -1 || values.length === 1) {
                    return;
                }
                syncing = true;
                $el.val(values.filter(function (value) {
                    return value !== 'all';
                })).trigger('change');
                syncing = false;
            });
            $el.on('select2:select', function (e) {
                if (!e.params || !e.params.data || e.params.data.id !== 'all') {
                    return;
                }
                syncing = true;
                $el.val(['all']).trigger('change');
                syncing = false;
            });
        }

        function hideOtherAnnPickers($keep) {
            $('.ann-datetimepicker').each(function () {
                if ($keep && this === $keep[0]) {
                    return;
                }
                var other = $(this).data('datetimepicker');
                if (other) {
                    other.hide();
                }
            });
        }

        function protectPickerFromInstantClose(picker) {
            if (!picker || picker._annOutsideUnbound) {
                return;
            }
            picker._annOutsideUnbound = true;
            if (picker.clickedOutside) {
                $(document).off('mousedown touchend', picker.clickedOutside);
            }
        }

        function openAnnPicker($input) {
            var picker = $input.data('datetimepicker');
            if (!picker) {
                return;
            }
            hideOtherAnnPickers($input);
            picker.show();
        }

        function bindAnnDatetimePickers() {
            if (!$.fn.datetimepicker) {
                return;
            }
            $('.ann-datetimepicker').each(function () {
                var $input = $(this);
                if (!$input.data('datetimepicker')) {
                    $input.datetimepicker({
                        todayHighlight: true,
                        autoclose: true,
                        todayBtn: true,
                        clearBtn: true,
                        pickerPosition: 'top-right',
                        format: 'yyyy-mm-dd hh:ii',
                        container: 'body',
                        zIndex: 1060
                    });
                }
                protectPickerFromInstantClose($input.data('datetimepicker'));
            });
            $('.ann-datetimepicker').off('.annDt').on('mousedown.annDt touchstart.annDt touchend.annDt click.annDt', function (e) {
                e.stopPropagation();
                if (e.type === 'mousedown' || e.type === 'click') {
                    openAnnPicker($(this));
                }
            });
            $(document).off('.annDtPicker').on('mousedown.annDtPicker touchend.annDtPicker', function (e) {
                if ($(e.target).closest('.datetimepicker, .ann-datetimepicker').length) {
                    return;
                }
                $('.ann-datetimepicker').each(function () {
                    var picker = $(this).data('datetimepicker');
                    if (picker) {
                        picker.hide();
                    }
                });
            });
        }

        function isAcceptedFile(file, kind) {
            if (!file) {
                return false;
            }
            if (kind === 'pdf') {
                return file.type === 'application/pdf' || /\.pdf$/i.test(file.name || '');
            }
            if (!file.type) {
                return false;
            }
            return kind === 'image' ? file.type.indexOf('image/') === 0 : file.type.indexOf('video/') === 0;
        }

        function assignFile($input, file) {
            if (!file || !$input.length || !$input[0] || !window.DataTransfer) {
                return;
            }
            var dt = new DataTransfer();
            dt.items.add(file);
            $input[0].files = dt.files;
        }

        function renderPreview($preview, file, kind) {
            $preview.empty();
            if (!file) {
                return;
            }
            if (kind === 'image' || kind === 'video') {
                var url = URL.createObjectURL(file);
                if (kind === 'image') {
                    $preview.append($('<img>', { src: url, alt: file.name }));
                } else {
                    $preview.append($('<video>', { src: url, controls: true }));
                }
            }
            $preview.append($('<div class="ann-dropzone__filename"></div>').text(file.name));
        }

        function bindDropzone($zone) {
            var inputSel = $zone.data('input');
            var previewSel = $zone.data('preview');
            var kind = $zone.data('kind');
            var $input = $(inputSel);

            $zone.on('click', function (e) {
                if ($(e.target).is('input, video, img, a')) {
                    return;
                }
                $input.trigger('click');
            });
            $zone.on('dragover dragenter', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $zone.addClass('is-dragover');
            });
            $zone.on('dragleave', function () {
                $zone.removeClass('is-dragover');
            });
            $zone.on('drop', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $zone.removeClass('is-dragover');
                var files = e.originalEvent.dataTransfer.files;
                if (!files || !files.length || !isAcceptedFile(files[0], kind)) {
                    return;
                }
                assignFile($input, files[0]);
                renderPreview($(previewSel), files[0], kind);
            });
            $input.on('change', function () {
                if (this.files && this.files[0]) {
                    renderPreview($(previewSel), this.files[0], kind);
                }
            });
        }

        $('.ann-dropzone').each(function () {
            bindDropzone($(this));
        });

        function syncVideoSource() {
            var source = $('input[name="video_source"]:checked').val();
            var isFile = source === 'file';
            $('#ann_video_file_panel').toggle(isFile);
            $('#ann_video_url_panel').toggle(!isFile);
        }

        $(document).on('change', 'input[name="video_source"]', syncVideoSource);

        $('form.ann-form').on('submit', function () {
            var source = $('input[name="video_source"]:checked').val();
            if (source === 'url') {
                $('#ann_video_input').val('');
            } else {
                $('#ann_video_url').val('');
            }
        });

        var bulkSelected = {};
        var bulkTimer = null;
        var usersUrl = <?= json_encode(site_url('admin/settings/announcements/users')); ?>;

        function initBulkSelect2() {
            if (!$.fn.select2) {
                return;
            }
            $('#ann_bulk_role, #ann_bulk_designation, #ann_bulk_department').each(function () {
                var $el = $(this);
                if ($el.hasClass('select2-hidden-accessible')) {
                    return;
                }
                $el.select2({
                    width: '100%',
                    placeholder: $el.data('placeholder') || 'Select',
                    allowClear: true,
                    dropdownParent: $('#ann_bulk_modal .ann-bulk-modal__dialog')
                });
            });
        }

        function userLabel(user) {
            return (user.name || '') + ' | ' + (user.email || '') + ' | ID: ' + user.user_id;
        }

        function syncSelectedFromDropdown() {
            bulkSelected = {};
            $('#target_user_ids option:selected').each(function () {
                bulkSelected[String(this.value)] = $(this).text();
            });
        }

        function renderBulkRows(users) {
            var $body = $('#ann_bulk_user_rows');
            $body.empty();
            if (!users.length) {
                $body.append('<tr><td colspan="6" class="ann-bulk-empty">No users found.</td></tr>');
                $('#ann_bulk_select_all').prop('checked', false);
                return;
            }
            var allChecked = true;
            users.forEach(function (user) {
                var id = String(user.user_id);
                var checked = Object.prototype.hasOwnProperty.call(bulkSelected, id);
                if (!checked) {
                    allChecked = false;
                }
                var $tr = $('<tr></tr>');
                var $cb = $('<input type="checkbox" class="ann-bulk-user-cb">').val(id).prop('checked', checked);
                $cb.data('label', userLabel(user));
                var $check = $('<label class="m-checkbox m-checkbox--brand ann-bulk-check"></label>');
                $check.append($cb).append('<span></span>');
                $tr.append($('<td></td>').append($check));
                $tr.append($('<td></td>').text(user.name || ''));
                $tr.append($('<td></td>').text(user.email || ''));
                $tr.append($('<td></td>').text(user.role_name || ''));
                $tr.append($('<td></td>').text(user.designation || ''));
                $tr.append($('<td></td>').text(user.department || ''));
                $body.append($tr);
            });
            $('#ann_bulk_select_all').prop('checked', allChecked);
        }

        function syncSelectAllState() {
            var $boxes = $('#ann_bulk_user_rows .ann-bulk-user-cb');
            if (!$boxes.length) {
                $('#ann_bulk_select_all').prop('checked', false);
                return;
            }
            $('#ann_bulk_select_all').prop('checked', $boxes.length === $boxes.filter(':checked').length);
        }

        function loadBulkUsers() {
            $('#ann_bulk_user_rows').html('<tr><td colspan="6" class="ann-bulk-empty">Loading users...</td></tr>');
            $.ajax({
                type: 'GET',
                url: usersUrl,
                dataType: 'json',
                traditional: true,
                data: {
                    role: $('#ann_bulk_role').val() || [],
                    designation: $('#ann_bulk_designation').val() || [],
                    department: $('#ann_bulk_department').val() || [],
                    search: $.trim($('#ann_bulk_search').val() || '')
                },
                success: function (res) {
                    renderBulkRows((res && res.users) ? res.users : []);
                },
                error: function () {
                    $('#ann_bulk_user_rows').html('<tr><td colspan="6" class="ann-bulk-empty">Unable to load users.</td></tr>');
                }
            });
        }

        function openBulkModal() {
            syncSelectedFromDropdown();
            initBulkSelect2();
            $('#ann_bulk_modal').addClass('is-open').attr('aria-hidden', 'false');
            $('body').addClass('ann-popup-open');
            loadBulkUsers();
        }

        function closeBulkModal() {
            $('#ann_bulk_modal').removeClass('is-open').attr('aria-hidden', 'true');
            $('body').removeClass('ann-popup-open');
        }

        function applyBulkSelection() {
            var $select = $('#target_user_ids');
            Object.keys(bulkSelected).forEach(function (id) {
                if (!$select.find('option[value="' + id + '"]').length) {
                    $select.append($('<option></option>').val(id).text(bulkSelected[id]));
                }
            });
            $select.val(Object.keys(bulkSelected)).trigger('change');
            closeBulkModal();
        }

        $('#ann_bulk_users_btn').on('click', openBulkModal);
        $('#ann_bulk_close, #ann_bulk_cancel').on('click', closeBulkModal);
        $('#ann_bulk_confirm').on('click', applyBulkSelection);
        $('#ann_bulk_apply_filter').on('click', loadBulkUsers);
        $('#ann_bulk_search').on('keyup', function () {
            clearTimeout(bulkTimer);
            bulkTimer = setTimeout(loadBulkUsers, 300);
        });
        $('#ann_bulk_user_rows').on('change', '.ann-bulk-user-cb', function () {
            var id = String(this.value);
            if (this.checked) {
                bulkSelected[id] = $(this).data('label');
            } else {
                delete bulkSelected[id];
            }
            syncSelectAllState();
        });
        $('#ann_bulk_select_all').on('change', function () {
            var checked = this.checked;
            $('#ann_bulk_user_rows .ann-bulk-user-cb').each(function () {
                this.checked = checked;
                var id = String(this.value);
                if (checked) {
                    bulkSelected[id] = $(this).data('label');
                } else {
                    delete bulkSelected[id];
                }
            });
        });
        $('#target_user_ids').on('change', function () {
            if ($('#ann_bulk_modal').hasClass('is-open')) {
                return;
            }
            syncSelectedFromDropdown();
        });

        var moduleBulkSelected = {};
        var moduleBulkTimer = null;
        var modulesUrl = <?= json_encode(site_url('admin/settings/announcements/modules')); ?>;

        function initModuleBulkSelect2() {
            if (!$.fn.select2) {
                return;
            }
            $('#ann_bulk_module_type, #ann_bulk_module_status').each(function () {
                var $el = $(this);
                if ($el.hasClass('select2-hidden-accessible')) {
                    return;
                }
                $el.select2({
                    width: '100%',
                    placeholder: $el.data('placeholder') || 'Select',
                    allowClear: true,
                    dropdownParent: $('#ann_bulk_module_modal .ann-bulk-modal__dialog')
                });
            });
        }

        function moduleBulkLabel(mod) {
            return (mod.module_name || '') + ' | ID: ' + mod.module_id;
        }

        function syncModuleSelectedFromDropdown() {
            moduleBulkSelected = {};
            $('#module_ids option:selected').each(function () {
                moduleBulkSelected[String(this.value)] = $(this).text();
            });
        }

        function renderModuleBulkRows(modules) {
            var $body = $('#ann_bulk_module_rows');
            $body.empty();
            if (!modules.length) {
                $body.append('<tr><td colspan="5" class="ann-bulk-empty">No modules found.</td></tr>');
                $('#ann_bulk_module_select_all').prop('checked', false);
                return;
            }
            var allChecked = true;
            modules.forEach(function (mod) {
                var id = String(mod.module_id);
                var checked = Object.prototype.hasOwnProperty.call(moduleBulkSelected, id);
                if (!checked) {
                    allChecked = false;
                }
                var $tr = $('<tr></tr>');
                var $cb = $('<input type="checkbox" class="ann-bulk-module-cb">').val(id).prop('checked', checked);
                $cb.data('label', moduleBulkLabel(mod));
                var $check = $('<label class="m-checkbox m-checkbox--brand ann-bulk-check"></label>');
                $check.append($cb).append('<span></span>');
                $tr.append($('<td></td>').append($check));
                $tr.append($('<td></td>').text(mod.module_name || ''));
                $tr.append($('<td></td>').text(id));
                $tr.append($('<td></td>').text(mod.module_type_label || mod.module_type || ''));
                $tr.append($('<td></td>').text(mod.status_label || ''));
                $body.append($tr);
            });
            $('#ann_bulk_module_select_all').prop('checked', allChecked);
        }

        function syncModuleSelectAllState() {
            var $boxes = $('#ann_bulk_module_rows .ann-bulk-module-cb');
            if (!$boxes.length) {
                $('#ann_bulk_module_select_all').prop('checked', false);
                return;
            }
            $('#ann_bulk_module_select_all').prop('checked', $boxes.length === $boxes.filter(':checked').length);
        }

        function loadBulkModules() {
            $('#ann_bulk_module_rows').html('<tr><td colspan="5" class="ann-bulk-empty">Loading modules...</td></tr>');
            $.ajax({
                type: 'GET',
                url: modulesUrl,
                dataType: 'json',
                traditional: true,
                data: {
                    module_type: $('#ann_bulk_module_type').val() || [],
                    status: $('#ann_bulk_module_status').val() || [],
                    search: $.trim($('#ann_bulk_module_search').val() || '')
                },
                success: function (res) {
                    renderModuleBulkRows((res && res.modules) ? res.modules : []);
                },
                error: function () {
                    $('#ann_bulk_module_rows').html('<tr><td colspan="5" class="ann-bulk-empty">Unable to load modules.</td></tr>');
                }
            });
        }

        function openModuleBulkModal() {
            syncModuleSelectedFromDropdown();
            initModuleBulkSelect2();
            $('#ann_bulk_module_modal').addClass('is-open').attr('aria-hidden', 'false');
            $('body').addClass('ann-popup-open');
            loadBulkModules();
        }

        function closeModuleBulkModal() {
            $('#ann_bulk_module_modal').removeClass('is-open').attr('aria-hidden', 'true');
            $('body').removeClass('ann-popup-open');
        }

        function applyModuleBulkSelection() {
            var $select = $('#module_ids');
            Object.keys(moduleBulkSelected).forEach(function (id) {
                if (!$select.find('option[value="' + id + '"]').length) {
                    $select.append($('<option></option>').val(id).text(moduleBulkSelected[id]));
                }
            });
            $select.val(Object.keys(moduleBulkSelected)).trigger('change');
            closeModuleBulkModal();
        }

        $('#ann_bulk_modules_btn').on('click', openModuleBulkModal);
        $('#ann_bulk_module_close, #ann_bulk_module_cancel').on('click', closeModuleBulkModal);
        $('#ann_bulk_module_confirm').on('click', applyModuleBulkSelection);
        $('#ann_bulk_module_apply_filter').on('click', loadBulkModules);
        $('#ann_bulk_module_search').on('keyup', function () {
            clearTimeout(moduleBulkTimer);
            moduleBulkTimer = setTimeout(loadBulkModules, 300);
        });
        $('#ann_bulk_module_rows').on('change', '.ann-bulk-module-cb', function () {
            var id = String(this.value);
            if (this.checked) {
                moduleBulkSelected[id] = $(this).data('label');
            } else {
                delete moduleBulkSelected[id];
            }
            syncModuleSelectAllState();
        });
        $('#ann_bulk_module_select_all').on('change', function () {
            var checked = this.checked;
            $('#ann_bulk_module_rows .ann-bulk-module-cb').each(function () {
                this.checked = checked;
                var id = String(this.value);
                if (checked) {
                    moduleBulkSelected[id] = $(this).data('label');
                } else {
                    delete moduleBulkSelected[id];
                }
            });
        });
        $('#module_ids').on('change', function () {
            if ($('#ann_bulk_module_modal').hasClass('is-open')) {
                return;
            }
            syncModuleSelectedFromDropdown();
        });
    });
</script>
