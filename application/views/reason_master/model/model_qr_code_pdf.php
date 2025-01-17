<?php 
$this->load->library('pdf');
$dompdf = new Dompdf\Dompdf();
ob_start();
?>
<style type="text/css">
	@page { margin: 0px; }
	body { margin: 0px; }
	.page-break {
	    page-break-after: always;
	}
	td > p{
		margin-top: 3px;
		margin-bottom: 2px;
	}
</style>
<!DOCTYPE html>
<html lang="en">
<head>
	<title><?=APP_TITLE;?> | Model QR-Code PDF</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" href="<?=site_url();?>/assets/image_used/favicon.png" />
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>
	<?php if(!empty($mould_list)) : ?>
		<?php foreach ($mould_list as $key => $value): ?>
			<div class="container">
				<div class="jumbotron" style="background-color: #fff;">
			  		<h2>Model/Product/SKU : <?=$value->mould_name ?? '';?></h2>
			  		<?php if(!empty($value->location_name))  : ?>
			  			<br>
			  			<h2>Resources : <?=$value->location_name;?></h2>
					<?php endif;?>
			  		<br /><br />
			  		<div class="text-center">
			  			<?php if(!empty($value->model_qrcode)) : ?>
			  				<img src="<?=$value->model_qrcode;?>">
			  			<?php endif;?>
			  		</div>
			  	</div>
			</div>
			<div class="page-break"></div>
		<?php endforeach ?>
	<?php endif; ?>
	
</body>
</html>

<?php
	$html = ob_get_clean();
    $dompdf->loadHtml($html);
	$dompdf->set_option('isRemoteEnabled', true);
    $dompdf->setPaper('A4', 'portrait'); /*landscape*/
    $dompdf->render();
    $pdf = $dompdf->output();
    $dompdf->stream("model-qrcode.pdf");
 ?>