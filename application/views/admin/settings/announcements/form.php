<?php
$ann = !empty($announcement) ? $announcement : [];
$contentTypes = !empty($ann['content_type']) ? array_map('trim', explode(',', $ann['content_type'])) : ['text'];
$targetRoles = !empty($ann['target_role']) ? array_map('trim', explode(',', $ann['target_role'])) : ['all'];
$targetUserIds = !empty($ann['target_user_ids']) ? array_map('trim', explode(',', $ann['target_user_ids'])) : [];
$users = !empty($users) ? $users : [];
$roles = !empty($roles) ? $roles : [];
$isEdit = !empty($ann['id']);
$videoUrl = (string) ($ann['video_url'] ?? '');
$isLocalVideo = $videoUrl !== '' && strpos($videoUrl, 'http://') !== 0 && strpos($videoUrl, 'https://') !== 0;
$localVideoSrc = $isLocalVideo ? site_url(IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . $videoUrl) : '';
$remoteVideoUrl = $isLocalVideo ? '' : $videoUrl;
$videoSource = $isLocalVideo || $remoteVideoUrl === '' ? 'file' : 'url';

if (!function_exists('announcement_dt_value')) {
    function announcement_dt_value($value) {
        if (empty($value) || $value === '0000-00-00 00:00:00') {
            return '';
        }
        return date('Y-m-d\TH:i', strtotime($value));
    }
}
?>
<?php $this->load->view("layout/header"); ?>
<style>
    .ann-dropzone {
        min-height: 168px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #F8FAFC;
        transition: border-color .15s ease, background .15s ease;
    }
    .ann-dropzone.is-dragover { border-color: #5570F1; background: #EEF2FF; }
    .ann-dropzone__icon { width: 36px; height: 36px; margin-bottom: 8px; color: #5570F1; }
    .ann-dropzone .m-dropzone__msg-title { font-size: 14px; }
    .ann-dropzone .m-dropzone__msg-title span { color: #5570F1; font-weight: 600; }
    .ann-dropzone__preview { margin-top: 12px; width: 100%; }
    .ann-dropzone__preview img,
    .ann-dropzone__preview video { max-width: 100%; max-height: 160px; border-radius: 8px; border: 1px solid #E1E2E9; }
    .ann-dropzone__filename { font-size: 12px; color: #6C7D91; margin-top: 6px; }
    .select2-container { width: 100% !important; }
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
    .ann-video-panel { margin-top: 12px; }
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
                            <div class="form-group">
                                <label class="form-label">Content Type <span id="alert">*</span></label>
                                <div class="m-checkbox-inline mt-1">
                                    <?php foreach (['text' => 'Text', 'image' => 'Image', 'video' => 'Video'] as $val => $label): ?>
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="content_type[]" value="<?= $val; ?>" <?= in_array($val, $contentTypes, true) ? 'checked' : ''; ?>>
                                            <?= $label; ?>
                                            <span></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Image</label>
                                <div class="m-dropzone ann-dropzone" data-input="#ann_image_input" data-preview="#ann_image_preview" data-kind="image">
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
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Video source</label>
                                <div class="m-radio-inline mt-1">
                                    <label class="m-radio m-radio--brand">
                                        <input type="radio" name="video_source" value="file" <?= $videoSource === 'file' ? 'checked' : ''; ?>>
                                        Upload video file
                                        <span></span>
                                    </label>
                                    <label class="m-radio m-radio--brand">
                                        <input type="radio" name="video_source" value="url" <?= $videoSource === 'url' ? 'checked' : ''; ?>>
                                        Video link
                                        <span></span>
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-1">Only one source is used. Choose a file upload or a video link.</small>
                                <div class="ann-video-panel" id="ann_video_file_panel" <?= $videoSource === 'url' ? 'style="display:none;"' : ''; ?>>
                                    <div class="m-dropzone ann-dropzone" data-input="#ann_video_input" data-preview="#ann_video_preview" data-kind="video">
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
                                    <input class="form-control m-input" type="text" name="video_url" id="ann_video_url" value="<?= htmlspecialchars($remoteVideoUrl, ENT_QUOTES, 'UTF-8'); ?>" placeholder="YouTube, Vimeo or MP4 URL">
                                </div>
                                <div class="m-checkbox-inline mt-3">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" name="autoplay" value="1" <?= ((int) ($ann['autoplay'] ?? 0) === 1) ? 'checked' : ''; ?>>
                                        Autoplay
                                        <span></span>
                                    </label>
                                </div>
                                <small class="text-muted d-block">When enabled, the video plays automatically in the announcement popup.</small>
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Target Role</label>
                                <select class="form-control m-input m-select2 ann-select2" name="target_role[]" multiple data-placeholder="Select roles">
                                    <option value="all" <?= in_array('all', $targetRoles, true) ? 'selected' : ''; ?>>All roles</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= (int) $role->role_id; ?>" <?= in_array((string) $role->role_id, $targetRoles, true) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($role->role_name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Leave "All roles" selected to show to everyone.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Target Users</label>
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
                                <small class="text-muted">Leave empty to show to all users in the selected roles.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Date</label>
                                <input class="form-control m-input" type="datetime-local" name="start_date" value="<?= announcement_dt_value($ann['start_date'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Date</label>
                                <input class="form-control m-input" type="datetime-local" name="end_date" value="<?= announcement_dt_value($ann['end_date'] ?? ''); ?>">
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
        }

        function isAcceptedFile(file, kind) {
            if (!file || !file.type) {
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
            var url = URL.createObjectURL(file);
            if (kind === 'image') {
                $preview.append($('<img>', { src: url, alt: file.name }));
            } else {
                $preview.append($('<video>', { src: url, controls: true }));
            }
            $preview.append($('<div class="ann-dropzone__filename"></div>').text(file.name));
        }

        function bindDropzone($zone) {
            var inputSel = $zone.data('input');
            var previewSel = $zone.data('preview');
            var kind = $zone.data('kind');
            var $input = $(inputSel);

            $zone.on('click', function (e) {
                if ($(e.target).is('input, video, img')) {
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
    });
</script>
