<?php
//@kiran@21072026#fvfMobilePreviewSectionList
$form_name = isset($formData->fvf_main_form_name) ? $formData->fvf_main_form_name : 'Section List';
$section_list = isset($section_list) ? $section_list : [];
$form_id = isset($form_id) ? (int)$form_id : 0;
$current_section_id = isset($current_section_id) ? (int)$current_section_id : 0;
?>
<style>
    .mobile-preview-layout {
        display: flex;
        align-items: center;
        width: 100%;
        height: 100%;
        min-height: 0;
        flex: 1;
    }
    .mobile-preview-phone {
        width: 390px;
        max-width: 100%;
        /*@kiran@21072026#fvfMobilePreviewZoom - Laid out ~1.43x larger internally (so more content fits before
        scrolling, mimicking browser zoom at 70%), then scaled back down visually via zoom:0.7 below. Only the
        phone is affected - the rest of the popup and page stay at normal 100% size.*/
        /*@kiran@21072026#fvfMobilePreviewTaller - Notes footer + header removed and popup is now a full-height
        right-docked panel (no outer margin), so there's a lot more room; the budget below was raised accordingly
        (50px padding-only reserve, 1300px cap) so the phone renders taller.*/
        height: 1300px;
        height: min(1300px, calc((100vh - 50px) / 0.7));
        max-height: 1300px;
        max-height: min(1300px, calc((100vh - 50px) / 0.7));
        zoom: 0.7;
        border: 6px solid #6b7280;
        border-radius: 32px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
        display: flex;
        flex-direction: column;
        pointer-events: auto;
        margin: 0 auto;
        flex-shrink: 0;
    }
    .mobile-preview-phone-top,
    .mobile-preview-phone-bottom {
        flex-shrink: 0;
    }
    .mobile-preview-status-bar {
        background: #283593;
        color: #fff;
        font-size: 11px;
        padding: 6px 14px;
        display: flex;
        justify-content: space-between;
    }
    .mobile-preview-header {
        background: #283593;
        color: #fff;
        padding: 10px 12px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .mobile-preview-header-title {
        flex: 1;
        text-align: center;
        font-size: 15px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .mobile-preview-header-btn {
        border: none;
        color: #fff;
        background: transparent;
        border-radius: 4px;
        font-size: 16px;
        padding: 4px 8px;
        min-width: 24px;
        cursor: default;
    }
    .mobile-preview-scroll-area {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
        background: #fff;
        overscroll-behavior: contain;
        touch-action: pan-y;
    }
    .mobile-preview-scroll-area::-webkit-scrollbar {
        width: 4px;
    }
    .mobile-preview-scroll-area::-webkit-scrollbar-thumb {
        background: rgba(40, 53, 147, 0.35);
        border-radius: 999px;
    }
    .mobile-preview-section-list-search-wrap {
        padding: 12px 14px 4px;
        background: #fff;
    }
    .mobile-preview-section-list-search {
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 10px 12px;
        color: #94a3b8;
        font-size: 13px;
    }
    /*@kiran@21072026#fvfMobilePreviewConsistentSpacing - Same 14px left/right inset as the search bar above
    (and as the question cards on the section-detail screen), so spacing lines up consistently everywhere.*/
    .mobile-preview-section-list-items {
        padding: 8px 14px 16px;
    }
    .mobile-preview-section-item {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #e5e7eb;
        border-left: 4px solid #f5b400;
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 10px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .mobile-preview-section-item:hover {
        background: #f8fafc;
    }
    .mobile-preview-section-icon {
        flex-shrink: 0;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f5b400;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        overflow: hidden;
    }
    /*@kiran@22072026#fvfMobilePreviewSectionImage - Section image replaces default icon when available*/
    .mobile-preview-section-icon.has-image {
        background: #fff;
        border: 1px solid #e2e8f0;
        padding: 0;
    }
    .mobile-preview-section-icon.has-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .mobile-preview-section-name {
        flex: 1;
        font-size: 14px;
        font-weight: 500;
        color: #111827;
        word-break: break-word;
    }
    .mobile-preview-section-badge {
        flex-shrink: 0;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #f5b400;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
    }
    .mobile-preview-section-empty {
        margin: 24px 12px;
        text-align: center;
        color: #64748b;
        font-size: 14px;
        font-style: italic;
    }
    .mobile-preview-section-no-match {
        margin: 16px 12px;
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
        display: none;
    }
</style>

<div class="mobile-preview-layout" data-preview-mode="section-list" data-form-id="<?= $form_id; ?>" data-current-section-id="<?= $current_section_id; ?>">
    <div class="mobile-preview-phone">
        <div class="mobile-preview-phone-top">
            <div class="mobile-preview-status-bar">
                <span><?= date('g:i'); ?></span>
                <span>Mobile Preview</span>
                <span>100%</span>
            </div>

            <div class="mobile-preview-header">
                <span class="mobile-preview-header-btn"><i class="la la-angle-left"></i></span>
                <div class="mobile-preview-header-title">Section List</div>
                <span class="mobile-preview-header-btn" style="visibility:hidden;"><i class="la la-angle-left"></i></span>
            </div>

            <div class="mobile-preview-section-list-search-wrap">
                <div class="mobile-preview-section-list-search">
                    <i class="fa fa-search"></i>
                    <input type="text" class="mobile-preview-section-search-input" placeholder="Search Here" style="border:none;outline:none;flex:1;font-size:13px;color:#111827;">
                </div>
            </div>
        </div>

        <div class="mobile-preview-scroll-area" tabindex="0">
            <?php if (!empty($section_list)) : ?>
                <div class="mobile-preview-section-list-items">
                    <?php foreach ($section_list as $section) :
                        $sectionImage = !empty($section['section_image']) ? $section['section_image'] : '';
                    ?>
                        <div class="mobile-preview-section-item" data-section-id="<?= (int)$section['section_id']; ?>" data-section-name="<?= htmlspecialchars(strtolower($section['section_name'])); ?>">
                            <?php if ($sectionImage !== '') : ?>
                                <span class="mobile-preview-section-icon has-image">
                                    <img src="<?= htmlspecialchars($sectionImage); ?>" alt="">
                                </span>
                            <?php else : ?>
                                <span class="mobile-preview-section-icon"><i class="fa fa-list-alt"></i></span>
                            <?php endif; ?>
                            <span class="mobile-preview-section-name"><?= htmlspecialchars($section['section_name']); ?></span>
                            <span class="mobile-preview-section-badge"><i class="fa fa-clock-o"></i></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mobile-preview-section-no-match">No matching sections found.</div>
            <?php else : ?>
                <div class="mobile-preview-section-empty">
                    No sections to preview. Add sections and questions first.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php //end@kiran@21072026#fvfMobilePreviewSectionList ?>
