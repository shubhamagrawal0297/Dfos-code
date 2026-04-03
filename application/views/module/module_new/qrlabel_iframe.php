<!DOCTYPE html>
<html>
<head>
    <title>QR Label <?= $qr_data->qr_file_name; ?></title>
    <style>
        body, html { margin: 0; padding: 0; height: 100%; overflow: hidden; }
        .iframe-container { width: 100%; height: 100vh; border: none; }
        .error-msg { padding: 20px; text-align: center; font-family: sans-serif; }
    </style>
</head>
<body>

<?php if (!empty($qr_data->qr_label_url)): ?>
    <iframe src="<?= $qr_data->qr_label_url; ?>" class="iframe-container"></iframe>

<?php elseif (!empty($qr_data->qr_label_file)): ?>
    <?php 
        $file_path = base_url("uploads/qr_label/" . $qr_data->qr_label_file); 
    ?>
    <iframe src="<?= $file_path; ?>" class="iframe-container"></iframe>

<?php else: ?>
    <div class="error-msg">
        <h3>No content available to display.</h3>
    </div>
<?php endif; ?>

</body>
</html>