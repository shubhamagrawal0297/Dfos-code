<?php
$sessionUser = $this->session->userdata('is_user_logged_in');
$ackUserId = (is_array($sessionUser) && !empty($sessionUser['USER_ID'])) ? (int) $sessionUser['USER_ID'] : 0;
$ackToken = '';
if ($ackUserId > 0) {
    $ackUser = $this->Sitefunction->getIdWiseData('users', 'user_id', $ackUserId);
    if (!empty($ackUser) && !empty($ackUser->Authorization)) {
        $ackToken = (string) $ackUser->Authorization;
    }
}
?>
<style>
    body.ack-popup-open { overflow: hidden; }
    .ack-popup-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 10060;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        box-sizing: border-box;
    }
    .ack-popup-overlay.is-open { display: flex; }
    .ack-popup-overlay .ann-popup {
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 16px;
        width: min(560px, 100%);
        height: auto;
        max-width: 100%;
        max-height: min(90vh, calc(100dvh - 32px));
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2);
        box-sizing: border-box;
    }
    .ack-popup-overlay .ann-popup__inner {
        display: flex;
        flex-direction: column;
        height: auto;
        max-height: min(90vh, calc(100dvh - 32px));
        padding: 24px 24px 20px;
        min-height: 0;
        box-sizing: border-box;
    }
    .ack-popup__icon {
        width: 56px;
        height: 56px;
        margin: 0 auto 12px;
        border-radius: 50%;
        background: #E8EEFE;
        color: #5B6CFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ack-popup__icon svg {
        display: block;
        width: 42px;
        height: 42px;
    }
    .ack-popup-overlay .ann-popup__title {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
        margin: 0 0 8px;
        flex-shrink: 0;
        text-align: center;
        overflow-wrap: anywhere;
    }
    .ack-popup-overlay .ann-popup__desc {
        font-size: 14px;
        line-height: 1.6;
        color: #4B5563;
        margin: 0 0 16px;
        white-space: pre-wrap;
        overflow: auto;
        flex: 0 1 auto;
        min-height: 0;
        padding-right: 4px;
        overflow-wrap: anywhere;
    }
    .ack-popup__footer {
        flex-shrink: 0;
        padding-top: 0;
    }
    @media (max-width: 640px) {
        .ack-popup-overlay {
            padding: 12px;
            align-items: center;
        }
        .ack-popup-overlay .ann-popup {
            width: 100%;
            border-radius: 14px;
            max-height: min(92vh, calc(100dvh - 24px));
        }
        .ack-popup-overlay .ann-popup__inner {
            padding: 20px 16px 16px;
            max-height: min(92vh, calc(100dvh - 24px));
        }
        .ack-popup-overlay .ann-popup__title {
            font-size: 18px;
        }
        .ack-popup-overlay .ann-popup__desc {
            font-size: 13px;
            margin: 0 0 12px;
        }
    }
    .ack-popup__check {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 0 0 16px;
        padding: 12px 14px;
        font-size: 14px;
        line-height: 1.45;
        color: #4B5563;
        cursor: pointer;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
    }
    .ack-popup__check input {
        width: 18px;
        height: 18px;
        margin: 2px 0 0;
        flex-shrink: 0;
        accent-color: #5B6CFF;
        background: #fff;
        border: 1px solid #CBD5E1;
        border-radius: 4px;
        appearance: auto;
    }
    .ack-popup__check span {
        min-width: 0;
        flex: 1 1 auto;
    }
    .ack-popup-overlay .ann-popup__actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ack-popup-overlay .ack-popup__submit-btn {
        border: none;
        background: #5570F1;
        color: #fff;
        border-radius: 8px;
        padding: 10px 18px;
        font-weight: 600;
        cursor: pointer;
        min-width: 120px;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ack-popup-overlay .ack-popup__submit-btn.is-disabled {
        background: #CBD5E1;
        cursor: not-allowed;
    }
</style>
<div class="ack-popup-overlay" id="ackPopupOverlay" aria-hidden="true">
    <div class="ann-popup" role="dialog" aria-modal="true" aria-labelledby="ackPopupTitle">
        <div class="ann-popup__inner">
            <div class="ack-popup__icon" aria-hidden="true">
                <svg width="50" height="50" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2 4.5 5.5v5.2c0 5.1 3.4 9.8 7.5 11.3 4.1-1.5 7.5-6.2 7.5-11.3V5.5L12 2z"></path>
                    <path d="M12 8.2c-1.1 0-2 .8-2 1.8v.9h-.5c-.5 0-.9.4-.9.9v2.4c0 .5.4.9.9.9h5c.5 0 .9-.4.9-.9v-2.4c0-.5-.4-.9-.9-.9H14v-.9c0-1-.9-1.8-2-1.8zm0 1.2c.4 0 .7.3.7.6v.9h-1.4v-.9c0-.3.3-.6.7-.6z" fill="#E8EEFE"></path>
                </svg>
            </div>
            <h3 class="ann-popup__title" id="ackPopupTitle"></h3>
            <p class="ann-popup__desc" id="ackPopupDesc"></p>
            <div class="ack-popup__footer">
                <label class="ack-popup__check">
                    <input type="checkbox" id="ackPopupCheckbox">
                    <span id="ackPopupCheckboxLabel"></span>
                </label>
                <div class="ann-popup__actions">
                    <button type="button" class="ack-popup__submit-btn is-disabled" id="ackPopupSubmit" aria-disabled="true"></button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    window.DFOS_ACK = {
        userId: <?= (int) $ackUserId; ?>,
        token: <?= json_encode($ackToken, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
    };
</script>
<script src="<?= site_url(); ?>assets/js/user_acknowledgement_popup.js?<?= time(); ?>"></script>
