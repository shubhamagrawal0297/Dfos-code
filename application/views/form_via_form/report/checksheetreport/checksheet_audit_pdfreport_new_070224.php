<?php

$this->load->library('pdf');

$options = new Dompdf\Options();
$options->setsetDefaultFont('DejaVu Sans');
$dompdf = new Dompdf\Dompdf($options);
ob_start();
define("DOMPDF_UNICODE_ENABLED", true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<style>
		@font-face {
			font-family: 'DejaVu Sans';
			src: url('<?=APPPATH?>fonts/DejaVuSans.ttf') format('truetype');
		}
		.en{
			font: normal 25px DejaVu Sans;
		}

		@font-face {
			font-family: 'Amiri';
			src: url('<?=APPPATH?>fonts/Amiri-Regular.ttf');
		}
		.ar{
			font: normal 12px Amiri;
		}	

		
		@font-face {
			font-family: 'Hind';
			src: url('<?=APPPATH?>fonts/hind_normal_3fba1f90604a484f35d02200926d2b7a.ttf');
		}
		.hi{
			font: normal 12px Hind;
		}	
	</style>
</head>
<body>
	<div class="en">Welcome</div>
	<div class="hi">स्वागत</div>
	<div class="ar">مرحباً</div>
</body>
</html>

<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
$html = ob_get_clean();
// echo $html;die;
$dompdf->loadHtml($html);
// $options = new Dompdf\Options();
// require_once("dompdf/autoload.inc.php");
// $fontFile = 'https://devn.dfos.co/app/assets/vendors/base/fonts/devanagari/NotoSansDevanagari-Regular.ttf';
// $options->set('defaultFont', $fontFile);
// $options->set('isHtml5ParserEnabled', true);
// $options->set('isPhpEnabled', true);

// Set font directory
// $options->set('defaultFont', 'NotoSansDevanagari');
// $options->set('fontDir', APPPATH . 'fonts/');
// $options->set('fontCache', APPPATH . 'cache/');
// $options->set('defaultFont', $fontFile);

// $dompdf->setOptions($options);


$dompdf->setPaper('A4', 'portrait'); //landscape
$dompdf->render();

$dompdf->stream($main_audit->fvf_main_form_name . ".pdf");
?>