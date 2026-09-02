<!-- #@mitesh@31082026#Announcements -->
<?php
$annAutoPopup = !empty($ann_auto_popup);
$annModulePopupId = (int) ($ann_module_popup_id ?? 0);
$annSessionUser = $this->session->userdata('is_user_logged_in');
$annSessionModuleId = (is_array($annSessionUser) && !empty($annSessionUser['module_id'])) ? (int) $annSessionUser['module_id'] : 0;
?>
<style>
    body.ann-popup-open { overflow: hidden; }
    .ann-popup-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 10050;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }
    .ann-popup {
        background: #fff;
        border-radius: 16px;
        width: 100%;
        max-height: 90vh;
        overflow: auto;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2);
    }
    .ann-popup--small { max-width: 420px; }
    .ann-popup--medium { max-width: 560px; }
    .ann-popup--large { max-width: 760px; }
    .ann-popup--fullscreen { max-width: 92vw; height: 90vh; }
    .ann-popup__inner { padding: 24px; }
    .ann-popup__image { width: 100%; max-height: 280px; object-fit: cover; border-radius: 12px; margin-bottom: 16px; }
    .ann-popup__video { position: relative; padding-bottom: 56.25%; height: 0; margin-bottom: 16px; border-radius: 12px; overflow: hidden; }
    .ann-popup__video iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .ann-popup__video-el { width: 100%; border-radius: 12px; margin-bottom: 16px; }
    .ann-popup__pdf {
        height: 420px;
        margin-bottom: 8px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #E8ECF5;
    }
    .ann-popup__pdf iframe { width: 100%; height: 100%; border: 0; }
    .ann-popup__pdf-link {
        display: inline-block;
        margin-bottom: 16px;
        font-weight: 600;
        color: #5570F1;
        text-decoration: none;
    }
    .ann-popup__title { font-size: 22px; font-weight: 700; color: #111827; margin: 0 0 10px; }
    .ann-popup__desc { font-size: 14px; line-height: 1.6; color: #4B5563; margin: 0 0 20px; white-space: pre-wrap; }
    .ann-popup__actions { display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap; }
    .ann-popup__cta {
        display: inline-flex;
        align-items: center;
        padding: 10px 18px;
        border-radius: 8px;
        background: #F8FAFC;
        color: #334155;
        font-weight: 600;
        text-decoration: none;
    }
    .ann-popup__close-btn {
        border: none;
        background: #5570F1;
        color: #fff;
        border-radius: 8px;
        padding: 10px 18px;
        font-weight: 600;
        cursor: pointer;
    }
    .ann-header-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 320px;
        max-height: 420px;
        overflow: auto;
        background: #fff;
        border: 1px solid #E8ECF5;
        border-radius: 12px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.16);
        z-index: 10040;
        padding: 8px 0;
    }
    .ann-header-dropdown.is-open { display: block; }
    .ann-header-dropdown__title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #6C7D91;
        padding: 8px 16px 10px;
    }
    .ann-header-dropdown__item {
        display: block;
        width: 100%;
        text-align: left;
        border: 0;
        background: transparent;
        padding: 10px 16px;
        cursor: pointer;
    }
    .ann-header-dropdown__item:hover { background: #F8FAFC; }
    .ann-header-dropdown__name {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        margin-bottom: 2px;
    }
    .ann-header-dropdown__meta {
        display: block;
        font-size: 12px;
        color: #6C7D91;
    }
    .ann-header-dropdown__empty {
        padding: 20px 16px 16px;
        text-align: center;
    }
    .ann-header-dropdown__empty-title {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        margin-bottom: 4px;
    }
    .ann-header-dropdown__empty-text {
        display: block;
        font-size: 12px;
        color: #6C7D91;
        line-height: 1.4;
    }
    #annHeaderItem { position: relative; }
</style>
<script>
    window.DFOS_ANN = {
        autoPopup: <?= $annAutoPopup ? 'true' : 'false'; ?>,
        modulePopupId: <?= (int) $annModulePopupId; ?>,
        sessionModuleId: <?= (int) $annSessionModuleId; ?>
    };
</script>
<script src="<?= site_url(); ?>assets/js/announcement_popup.js?<?= time(); ?>"></script>
