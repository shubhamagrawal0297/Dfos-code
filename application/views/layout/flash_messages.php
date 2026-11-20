<?php
$flashSuccess = $this->session->flashdata('success');
$flashError = $this->session->flashdata('error');
$flashErrorMsg = isset($_GET['errormsg']) ? htmlspecialchars($_GET['errormsg'], ENT_QUOTES, 'UTF-8') : '';
$flashSuccessMsg = '';
if (!$flashSuccess && !empty($_GET['successMsg'])) {
    $flashSuccessMsg = htmlspecialchars(strip_tags(rawurldecode((string) $_GET['successMsg'])), ENT_QUOTES, 'UTF-8');
}
$hasFlash = $flashSuccess || $flashError || $flashErrorMsg || $flashSuccessMsg;
?>
<style>
    .sf-flash-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 16px auto;
        padding: 12px 16px 12px 18px;
        border-radius: 14px;
        border: 1px solid transparent;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        animation: sf-flash-slide-in 0.35s ease-out;
        box-sizing: border-box;
        width: 96%; /* @shiv.shankar - 20/11/2026 fix the length of the displayed area for flash message */
    }

    .sf-flow-page > .sf-flash-banner {
        margin-top: 0;
        margin-bottom: 18px;
    }

    @keyframes sf-flash-slide-in {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .sf-flash-banner__body {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
        min-width: 0;
    }

    .sf-flash-banner__icon {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 0;
    }

    .sf-flash-banner__icon svg {
        width: 16px;
        height: 16px;
        display: block;
        flex-shrink: 0;
    }

    .sf-flash-banner p {
        margin: 0 !important;
        padding: 0;
    }

    .sf-flash-banner__title {
        display: none;
    }

    .sf-flash-banner__message {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        word-break: break-word;
    }

    /* .sf-flash-banner__close {
        flex-shrink: 0;
        align-self: center;
        width: 28px;
        height: 28px;
        margin: 0;
        padding: 0;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: inherit;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        opacity: 0.55;
        transition: opacity 0.18s ease, background 0.18s ease;
    }

    .sf-flash-banner__close:hover {
        opacity: 1;
        background: rgba(15, 23, 42, 0.06);
    } */

    .sf-flash-banner__close {
        flex-shrink: 0;
        align-self: center;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        margin: 0;
        padding: 0;
        border: none;
        border-radius: 8px;
        background: transparent !important;
        font-size: 20px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        opacity: 0.75;
        transition: opacity 0.18s ease, background 0.18s ease;
    }

    .sf-flash-banner--success .sf-flash-banner__close {
        color: #065f46 !important;
    }

    .sf-flash-banner--error .sf-flash-banner__close {
        color: #991b1b !important;
    }

    .sf-flash-banner__close:hover {
        opacity: 1;
        background: rgba(15, 23, 42, 0.08) !important;
    }

    .sf-flash-banner--success {
        background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
        border-color: #a7f3d0;
        color: #065f46;
    }

    .sf-flash-banner--success .sf-flash-banner__icon {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #047857;
    }

    .sf-flash-banner--success .sf-flash-banner__message { color: #047857; }

    .sf-flash-banner--error {
        background: linear-gradient(135deg, #fef2f2 0%, #fff1f2 100%);
        border-color: #fecaca;
        color: #991b1b;
    }

    .sf-flash-banner--error .sf-flash-banner__icon {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #b91c1c;
    }

    .sf-flash-banner--error .sf-flash-banner__message { color: #b91c1c; }
</style>

<?php if ($hasFlash) : ?>

<?php if ($flashSuccess) : ?>
    <div class="sf-flash-banner sf-flash-banner--success alert-success" role="alert" aria-live="polite">
        <div class="sf-flash-banner__body">
            <span class="sf-flash-banner__icon" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.5 8.5L6.5 11.5L12.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <p class="sf-flash-banner__message"><?= $flashSuccess; ?></p>
        </div>
        <button type="button" class="sf-flash-banner__close" aria-label="Dismiss">&times;</button>
    </div>
<?php elseif ($flashSuccessMsg) : ?>
    <div class="sf-flash-banner sf-flash-banner--success alert-success" role="alert" aria-live="polite">
        <div class="sf-flash-banner__body">
            <span class="sf-flash-banner__icon" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.5 8.5L6.5 11.5L12.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <p class="sf-flash-banner__message"><?= $flashSuccessMsg; ?></p>
        </div>
        <button type="button" class="sf-flash-banner__close" aria-label="Dismiss">&times;</button>
    </div>
<?php endif; ?>

<?php if ($flashError) : ?>
    <div class="sf-flash-banner sf-flash-banner--error alert-danger" role="alert" aria-live="polite">
        <div class="sf-flash-banner__body">
            <span class="sf-flash-banner__icon" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 5.5V8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="8" cy="11" r="0.75" fill="currentColor"/>
                    <path d="M8 1.5L14.5 13.5H1.5L8 1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
            </span>
            <p class="sf-flash-banner__message"><?= $flashError; ?></p>
        </div>
        <button type="button" class="sf-flash-banner__close" aria-label="Dismiss">&times;</button>
    </div>
<?php endif; ?>

<?php if ($flashErrorMsg) : ?>
    <div class="sf-flash-banner sf-flash-banner--error alert-danger" role="alert" aria-live="polite">
        <div class="sf-flash-banner__body">
            <span class="sf-flash-banner__icon" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 5.5V8.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="8" cy="11" r="0.75" fill="currentColor"/>
                    <path d="M8 1.5L14.5 13.5H1.5L8 1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
            </span>
            <p class="sf-flash-banner__message"><?= $flashErrorMsg; ?></p>
        </div>
        <button type="button" class="sf-flash-banner__close" aria-label="Dismiss">&times;</button>
    </div>
<?php endif; ?>

<?php endif; ?>

<script>
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.sf-flash-banner__close');
        if (!btn) {
            return;
        }
        var banner = btn.closest('.sf-flash-banner');
        if (!banner) {
            return;
        }
        banner.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        banner.style.opacity = '0';
        banner.style.transform = 'translateY(-6px)';
        setTimeout(function() {
            if (banner.id === 'responseDiv') {
                banner.style.display = 'none';
                banner.style.opacity = '';
                banner.style.transform = '';
                banner.className = '';
                banner.innerHTML = '';
            } else {
                banner.remove();
            }
        }, 300);
    });
</script>
