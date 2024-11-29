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
		margin-bottom: 10px;
	}
</style>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>TechFiles QA | Audit Report PDF</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" href="<?=site_url();?>/assets/image_used/favicon.png" />
	<link rel="stylesheet" href="<?=site_url();?>assets/externaljscss/jquery//bootstrap.min.css">
	<script src="<?=site_url();?>assets/externaljscss/jquery//jquery.min.js"></script>
	<script src="<?=site_url();?>assets/externaljscss/jquery/popper.min.js"></script>
	<script src="<?=site_url();?>assets/externaljscss/jquery/bootstrap.min.js"></script>
</head>
<body>
	<div class="container">
		<div class="jumbotron" style="background-color: #fff;">
			<div class="row">
				<div class="col-md-2" style="width: 30%;float: left;">
					<img src="<?=site_url();?>/assets/image_used/logo_login.png" width="100">
				</div>
				<div class="col-md-10" style="width: 70%;">
					<p class="mb-1"><strong>Checksheet</strong> : <?=$main_audit->fvf_main_form_name;?></p>
					<p class="mb-1"><strong>Audit Date</strong>: <?=date("d M, Y h:i A",strtotime($main_audit->created_at));?></p>
					<p class="mb-1"><strong>Audited By</strong> : <?=$main_audit->audited_by;?></p>
					<p class="mb-1"><strong>Overall score: 
						<?php $array_score = array("fvf_main_audit_id"=>$main_audit->fvf_main_audit_id); 
							echo $this->FormViaFormReportModel->fvfAuditOverallScore($array_score);
						?>
					</strong></p>
				</div>
			</div>
		</div>
		<!-- <div class="page-break"></div> -->
		<div class="container">
			<div class="jumbotron" style="background-color: #fff;">
				<h2><?=$main_audit->fvf_main_form_name;?></h2>
				<table class="table">
					<tbody>
						<?php 
						$temp_section = 0;
						foreach ($main_formdata as $key => $row) : 
						?>
							<tr>
								<td colspan="3">
									<p>
										<strong>Section</strong> : <?=$row->fvf_section_name;?> 
									</p>
									
									<?php 
										$array_score = array("fvf_main_audit_id"=>$main_audit->fvf_main_audit_id,"fvf_section_id"=>$row->fvf_section_id); 
										if(!$temp_section):
										$section_score = $this->FormViaFormReportModel->fvfAuditOverallScore($array_score);
										?>
										<p><strong style="color:blue;">Section Score </strong>: <strong><?=$section_score;?></strong></p>
									<?php endif;?>
									<?php
										if($temp_section && $row->fvf_section_id == $temp_section):elseif($temp_section):
											$section_score = $this->FormViaFormReportModel->fvfAuditOverallScore($array_score);
										?>
										<p><strong style="color:blue;">Section Score </strong>: <strong><?=$section_score;?></strong></p>
									<?php endif; 
										$temp_section = $row->fvf_section_id;
									?>

									<p><strong>Question <?=$key+1;?></strong> : <?=$row->fvf_main_field_name;?></p>
									<p><strong>Answer : </strong><?=$row->answer;?></p>
									<p><strong>Answer Image : </strong><p>
									<?php if($row->answer_image):?>
										<p style="margin-left:10px;"><img src="uploads/form_via_form/answer_images/<?=$row->answer_image;?>" width="50"></p>
									<?php endif;?>
									<p><strong>Remark : </strong><?=$row->answer_remark;?></p>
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
$dompdf->setPaper('A4', 'portrait'); //landscape
$dompdf->render();
$pdf = $dompdf->output();
$dompdf->stream($main_audit->fvf_main_form_name.".pdf");
?>