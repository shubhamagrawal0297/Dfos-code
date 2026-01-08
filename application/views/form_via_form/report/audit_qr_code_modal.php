<!-- @kiran@31122025 - FR - Option to set dynamic information on audit QR code. -->
<style>
    #imagePreviewModal {
        z-index: 9999;
    }
    
    .image_upload_preview {
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    
    .timestamp-container {
        position: relative;
        width: 100%;
        text-align: center;
        padding: 15px 0;
        margin-top: -5px;
        font-family: Arial, sans-serif;
        font-weight: bold;
        font-size: 18px;
        color: white;
        border-radius: 0 0 4px 4px;
    }
    
    .preview-wrapper {
        display: inline-block;
        position: relative;
        width: 100%;
    }
    
    /* Month-wise background colors */
    .bg-january { background-color: #FF0000; }
    .bg-february { background-color: #00B050; }
    .bg-march { background-color: #673C37; }
    .bg-april { background-color: #0070C0; }
    .bg-may { background-color: #262626;}
    .bg-june { background-color: #FF9999; }
    .bg-july { background-color: #FF0000; }
    .bg-august { background-color: #00B050; }
    .bg-september { background-color: #673C37; }
    .bg-october { background-color: #0070C0; }
    .bg-november { background-color: #262626; }
    .bg-december { background-color: #FF9999; }
</style>

<div class="preview-wrapper">
    <img id="modalPreviewImage1" title="Preview" width="100%" class="image_upload_preview" src="<?= $audit_qrcode; ?>" alt="Preview">
    
    <?php
    // Store whether to show dynamic data in a JavaScript variable
    $show_dynamic_data = ($show_auditqr_dynamicdata == 1);
    
    if($show_dynamic_data) 
    {
        // Function to get week number of month
        function getWeekOfMonth($date) {
            $firstDayOfMonth = date("Y-m-01", strtotime($date));
            $dayOfMonth = date("d", strtotime($date));
            $firstDayWeekDay = date("N", strtotime($firstDayOfMonth));
            
            $weekOfMonth = ceil(($dayOfMonth + $firstDayWeekDay - 1) / 7);
            return $weekOfMonth;
        }
        
        // Function to get month abbreviation
        function getMonthAbbr($month) {
            $months = [
                1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
                5 => 'MAY', 6 => 'JUN', 7 => 'JUL', 8 => 'AUG',
                9 => 'SEP', 10 => 'OCT', 11 => 'NOV', 12 => 'DEC'
            ];
            return $months[$month];
        }
        
        // Function to get CSS class for month
        function getMonthBgClass($month) {
            $monthClasses = [
                1 => 'bg-january',
                2 => 'bg-february',
                3 => 'bg-march',
                4 => 'bg-april',
                5 => 'bg-may',
                6 => 'bg-june',
                7 => 'bg-july',
                8 => 'bg-august',
                9 => 'bg-september',
                10 => 'bg-october',
                11 => 'bg-november',
                12 => 'bg-december'
            ];
            return $monthClasses[$month] ?? 'bg-january';
        }
        
        if (!empty($audit_created_at)) {
            // Parse the timestamp
            $timestamp = strtotime($audit_created_at);
            $weekNumber = getWeekOfMonth($audit_created_at);
            $month = date('n', $timestamp); // Numeric month (1-12)
            $year = date('Y', $timestamp);
            
            $monthAbbr = getMonthAbbr($month);
            $monthClass = getMonthBgClass($month);
            
            // Format: "Week 1 JAN 2025"
            $formattedText = "Week $weekNumber $monthAbbr $year";
            
            echo '<div class="timestamp-container ' . $monthClass . '">' . $formattedText . '</div>';
        }
    }
    ?>
    
</div>

<button type="button" title="Download" class="btn btn-primary btn-sm mt-3 float-right downloadImageButton" onclick="downloadAuditImage()">
    <i class="fa fa-download"></i> Download
</button>

<script>
// PHP to JS variable
const showDynamicData = <?= $show_dynamic_data ? 'true' : 'false'; ?>;
const auditCreatedAt = '<?= !empty($audit_created_at) ? $audit_created_at : ''; ?>';
const dynamicText = '<?= isset($formattedText) ? addslashes($formattedText) : ''; ?>';
const monthClass = '<?= isset($monthClass) ? $monthClass : ''; ?>';

// Function to get month color from CSS class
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
    return monthColors[monthClass] || '#3498db'; // Default blue
}

function downloadAuditImage() {
    // Get the QR code image
    const qrCodeImg = document.getElementById('modalPreviewImage1');
    // Create a canvas element
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    
    // Wait for image to load
    qrCodeImg.onload = function() {
        // Set canvas dimensions
        const qrWidth = qrCodeImg.width;
        const qrHeight = qrCodeImg.height;
                
        if (showDynamicData && dynamicText) {
            // WITH dynamic data
            const timestampHeight = 75; // Fixed height for timestamp area
            canvas.width = qrWidth;
            canvas.height = qrHeight + timestampHeight;
            
            // Draw QR code
            ctx.drawImage(qrCodeImg, 0, 0, qrWidth, qrHeight);
            
            // Draw timestamp background with month color
            const bgColor = getMonthColor(monthClass);
            ctx.fillStyle = bgColor;
            ctx.fillRect(0, qrHeight, qrWidth, timestampHeight);
            
            // Draw timestamp text
            ctx.fillStyle = 'white';
            ctx.font = 'bold 20px Arial';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            
            const textX = qrWidth / 2;
            const textY = qrHeight + (timestampHeight / 2);
            
            ctx.fillText(dynamicText, textX, textY);
        } else {
            // WITHOUT dynamic data - just the QR code
            canvas.width = qrWidth;
            canvas.height = qrHeight;
            
            // Draw QR code only
            ctx.drawImage(qrCodeImg, 0, 0, qrWidth, qrHeight);
        }
        
        // Create download link
        const link = document.createElement('a');
        let timestampStr;
        
        if (auditCreatedAt) {
            // Use audit timestamp for filename
            const auditDate = new Date(auditCreatedAt);
            timestampStr = auditDate.getFullYear() + 
                         ('0' + (auditDate.getMonth() + 1)).slice(-2) +
                         ('0' + auditDate.getDate()).slice(-2) + '_' +
                         ('0' + auditDate.getHours()).slice(-2) +
                         ('0' + auditDate.getMinutes()).slice(-2) +
                         ('0' + auditDate.getSeconds()).slice(-2);
        } else {
            // Use current timestamp
            const now = new Date();
            timestampStr = now.getFullYear() + 
                         ('0' + (now.getMonth() + 1)).slice(-2) +
                         ('0' + now.getDate()).slice(-2) + '_' +
                         ('0' + now.getHours()).slice(-2) +
                         ('0' + now.getMinutes()).slice(-2) +
                         ('0' + now.getSeconds()).slice(-2);
        }
        
        link.download = `audit_qrcode_${timestampStr}.png`;
        link.href = canvas.toDataURL('image/png');
        
        // Trigger download
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };
    
    // If image is already loaded, trigger onload manually
    if (qrCodeImg.complete) {
        qrCodeImg.onload();
    }
}
</script>