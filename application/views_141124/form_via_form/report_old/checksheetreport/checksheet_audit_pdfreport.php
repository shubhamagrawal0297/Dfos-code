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
	<title>TechFiles QA | Audit Report PDF</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" href="<?=site_url();?>/assets/image_used/favicon.png" />
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>
	<div class="container">
		<div class="jumbotron" style="background-color: #fff;">
			<div class="row">
				<div class="col-md-2" style="width: 30%;float: left;">
					<img src="<?=site_url();?>/assets/image_used/logo_login.png" width="100">
				</div>
				<div class="col-md-10" style="width: 70%;">
					<p><strong>Checksheet</strong> : <?=$main_audit->fvf_main_form_name;?></p>
					<p><strong>Audit Date</strong>: <?=date("d M, Y h:i A",strtotime($main_audit->created_at));?></p>
					<p><strong>Audited By</strong> : <?=$main_audit->audited_by;?></p>
				</div>
			</div>
		</div>
		<!-- <div class="page-break"></div> -->
		<div class="container">
			<div class="jumbotron" style="background-color: #fff;">
				<h2><?=$main_audit->fvf_main_form_name;?></h2>
				<table class="table">
					<tbody>
						<?php foreach ($main_formdata as $key => $row) : ?>
							<tr>
								<td colspan="3">
									<p><strong>Section</strong> : <?=$row->fvf_section_name;?></p>
									<p><strong>Question <?=$key+1;?></strong> : <?=$row->fvf_main_field_name;?></p>
									<p><strong>Answer : </strong><?=$row->answer;?></p>
									<strong>Remark : </strong><?=$row->answer_remark;?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</body>
</html>

<?php
$html = ob_get_clean();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait'); /*landscape*/
$dompdf->render();
$pdf = $dompdf->output();
$dompdf->stream($main_audit->fvf_main_form_name.".pdf");
?>