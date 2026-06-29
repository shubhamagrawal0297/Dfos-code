<!-- @kiran@31122025 - FR - Option to set dynamic information on audit QR code. -->
<style>
    #auditQRcodeModel .qr-preview-modal__frame {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        max-width: 320px;
        margin: 0 auto;
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
    }

    #auditQRcodeModel .qr-preview-modal__image {
        display: block;
        width: 100%;
        height: auto;
        max-width: 100%;
        margin: 0;
        padding: 12px;
        box-sizing: border-box;
        object-fit: contain;
        background: #ffffff;
        border: none;
        border-radius: 0;
    }

    #auditQRcodeModel .qr-preview-modal__timestamp {
        width: 100%;
        text-align: center;
        padding: 12px 10px;
        margin: 0;
        font-family: inherit;
        font-weight: 700;
        font-size: 15px;
        letter-spacing: 0.02em;
        color: #ffffff;
        line-height: 1.35;
        box-sizing: border-box;
    }

    #auditQRcodeModel .bg-january { background-color: #FF0000; }
    #auditQRcodeModel .bg-february { background-color: #00B050; }
    #auditQRcodeModel .bg-march { background-color: #673C37; }
    #auditQRcodeModel .bg-april { background-color: #0070C0; }
    #auditQRcodeModel .bg-may { background-color: #262626; }
    #auditQRcodeModel .bg-june { background-color: #FF9999; }
    #auditQRcodeModel .bg-july { background-color: #FF0000; }
    #auditQRcodeModel .bg-august { background-color: #00B050; }
    #auditQRcodeModel .bg-september { background-color: #673C37; }
    #auditQRcodeModel .bg-october { background-color: #0070C0; }
    #auditQRcodeModel .bg-november { background-color: #262626; }
    #auditQRcodeModel .bg-december { background-color: #FF9999; }

    #auditQRcodeModel .qr-preview-modal__loading {
        text-align: center;
        padding: 24px 12px;
        font-size: 13px;
        color: #64748B;
    }
</style>

<?php
$show_dynamic_data = ($show_auditqr_dynamicdata == 1);
$formattedText = '';
$monthClass = '';

if ($show_dynamic_data && !empty($audit_created_at)) {
    if (!function_exists('getWeekOfMonth')) {
        function getWeekOfMonth($date) {
            $firstDayOfMonth = date("Y-m-01", strtotime($date));
            $dayOfMonth = date("d", strtotime($date));
            $firstDayWeekDay = date("N", strtotime($firstDayOfMonth));
            return (int) ceil(($dayOfMonth + $firstDayWeekDay - 1) / 7);
        }
    }
    if (!function_exists('getMonthAbbr')) {
        function getMonthAbbr($month) {
            $months = [
                1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
                5 => 'MAY', 6 => 'JUN', 7 => 'JUL', 8 => 'AUG',
                9 => 'SEP', 10 => 'OCT', 11 => 'NOV', 12 => 'DEC'
            ];
            return $months[$month] ?? 'JAN';
        }
    }
    if (!function_exists('getMonthBgClass')) {
        function getMonthBgClass($month) {
            $monthClasses = [
                1 => 'bg-january', 2 => 'bg-february', 3 => 'bg-march', 4 => 'bg-april',
                5 => 'bg-may', 6 => 'bg-june', 7 => 'bg-july', 8 => 'bg-august',
                9 => 'bg-september', 10 => 'bg-october', 11 => 'bg-november', 12 => 'bg-december'
            ];
            return $monthClasses[$month] ?? 'bg-january';
        }
    }

    $timestamp = strtotime($audit_created_at);
    $weekNumber = getWeekOfMonth($audit_created_at);
    $month = (int) date('n', $timestamp);
    $year = date('Y', $timestamp);
    $monthAbbr = getMonthAbbr($month);
    $monthClass = getMonthBgClass($month);
    $formattedText = "Week $weekNumber $monthAbbr $year";
}
?>

<div class="qr-preview-modal__frame">
    <img
        id="modalPreviewImage1"
        title="QR Code"
        class="qr-preview-modal__image"
        src="<?= htmlspecialchars($audit_qrcode, ENT_QUOTES, 'UTF-8') ?>"
        alt="Audit QR Code"
    >
    <?php if ($show_dynamic_data && $formattedText !== '') { ?>
        <div class="qr-preview-modal__timestamp <?= htmlspecialchars($monthClass, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($formattedText, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php } ?>
</div>

<script>
const showDynamicData = <?= $show_dynamic_data ? 'true' : 'false' ?>;
const auditCreatedAt = <?= json_encode(!empty($audit_created_at) ? $audit_created_at : '') ?>;
const dynamicText = <?= json_encode($formattedText) ?>;
const monthClass = <?= json_encode($monthClass) ?>;

function getMonthColor(monthClass) {
    const monthColors = {
        'bg-january': '#FF0000',
        'bg-february': '#00B050',
        'bg-march': '#673C37',
        'bg-april': '#0070C0',
        'bg-may': '#262626',
        'bg-june': '#FF9999',
        'bg-july': '#FF0000',
        'bg-august': '#00B050',
        'bg-september': '#673C37',
        'bg-october': '#0070C0',
        'bg-november': '#262626',
        'bg-december': '#FF9999'
    };
    return monthColors[monthClass] || '#3498db';
}

function downloadAuditImage() {
    const qrCodeImg = document.getElementById('modalPreviewImage1');
    if (!qrCodeImg || !qrCodeImg.src) {
        return;
    }

    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');

    const drawAndDownload = function() {
        const qrWidth = qrCodeImg.naturalWidth || qrCodeImg.width;
        const qrHeight = qrCodeImg.naturalHeight || qrCodeImg.height;

        if (showDynamicData && dynamicText) {
            const timestampHeight = 75;
            canvas.width = qrWidth;
            canvas.height = qrHeight + timestampHeight;
            ctx.drawImage(qrCodeImg, 0, 0, qrWidth, qrHeight);
            ctx.fillStyle = getMonthColor(monthClass);
            ctx.fillRect(0, qrHeight, qrWidth, timestampHeight);
            ctx.fillStyle = 'white';
            ctx.font = 'bold 20px Arial';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(dynamicText, qrWidth / 2, qrHeight + (timestampHeight / 2));
        } else {
            canvas.width = qrWidth;
            canvas.height = qrHeight;
            ctx.drawImage(qrCodeImg, 0, 0, qrWidth, qrHeight);
        }

        const link = document.createElement('a');
        let timestampStr;
        if (auditCreatedAt) {
            const auditDate = new Date(auditCreatedAt);
            timestampStr = auditDate.getFullYear() +
                ('0' + (auditDate.getMonth() + 1)).slice(-2) +
                ('0' + auditDate.getDate()).slice(-2) + '_' +
                ('0' + auditDate.getHours()).slice(-2) +
                ('0' + auditDate.getMinutes()).slice(-2) +
                ('0' + auditDate.getSeconds()).slice(-2);
        } else {
            const now = new Date();
            timestampStr = now.getFullYear() +
                ('0' + (now.getMonth() + 1)).slice(-2) +
                ('0' + now.getDate()).slice(-2) + '_' +
                ('0' + now.getHours()).slice(-2) +
                ('0' + now.getMinutes()).slice(-2) +
                ('0' + now.getSeconds()).slice(-2);
        }

        link.download = 'audit_qrcode_' + timestampStr + '.png';
        link.href = canvas.toDataURL('image/png');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    if (qrCodeImg.complete && qrCodeImg.naturalWidth) {
        drawAndDownload();
    } else {
        qrCodeImg.onload = drawAndDownload;
    }
}
</script>
