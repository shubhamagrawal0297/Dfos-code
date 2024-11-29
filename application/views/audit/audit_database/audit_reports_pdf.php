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
			<img src="<?=site_url();?>/assets/image_used/logo_login.png" style="width: 12%;margin-top: 30px;margin-bottom: 30px;">
	  		<h2><?=$audit_report_list->checksheet_name;?></h2>
	  		<p>
	  			<span style="color: #5E6C89;font-size: 20px;">
	  				<?=date("d M, Y",strtotime($audit_report_list->audit_created_at));?> | <?=date("h:i A",strtotime($audit_report_list->audit_created_at));?>
	  			 	/ <?=$audit_report_list->firstname." ".$audit_report_list->lastname;?>
	  			 </span>
	  		</p>            
	  		<table class="table">
			    <tbody>
			      	<tr>
				        <td><strong>Site</strong></td>
				        <td></td>
				        <td></td>
				        <td align="right"><?=$audit_report_list->area_name;?></td>
			      	</tr>
			      	<tr>
				        <td><strong>Name of Workplace</strong></td>
				        <td></td>
				        <td></td>
				        <td align="right"><?=$audit_report_list->location_name;?></td>
			      	</tr>
			      	<tr>
				        <td><strong>Conducted on</strong></td>
				        <td></td>
				        <td></td>
				        <td align="right"><?=date("d M, Y",strtotime($audit_report_list->audit_created_at));?> | <?=date("h:i A",strtotime($audit_report_list->audit_created_at));?></td>
			      	</tr>
			      	<tr>
				        <td><strong>Prepared by</strong></td>
				        <td></td>
				        <td></td>
				        <td align="right"><?=$audit_report_list->firstname." ".$audit_report_list->lastname;?></td>
			      	</tr>
			    </tbody>
	  		</table>
	  	</div>
	</div>
	<div class="page-break"></div>
	<div class="container">
		<div class="jumbotron" style="background-color: #fff;">
	  		<h2><?=$audit_report_list->checksheet_name;?></h2>
	  		<table class="table">
	  			<tbody>
	  				<?php if(!empty($approver_view)) : $_sec_id = 0; $j = 1;?>
	  				<?php foreach ($approver_view as $key => $row) : ?>
	  					<?php if(!empty($row->section_id) && $row->section_id != $_sec_id) : $_sec_id = $row->section_id; ?>
	  						<tr style="background-color: #F7F7F7;">
	  							<th colspan="3" ><strong><?=$row->section_name;?></strong></th>
	  						</tr>
	  					<?php endif; ?>
	  				<tr>
	  					<td colspan="3">
	  						<p><strong>Question <?=$j++;?></strong> : <?=$row->question_name;?></p>
	  						<p><strong>Answer : </strong><?=$row->answer;?></p>
	  						<strong>Remark : </strong><?=$row->answer_remark;?>
	  					</td>
	  				</tr>
	  				<?php endforeach; ?>
	  				<?php endif; ?>
	  			</tbody>
	  		</table>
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
    $dompdf->stream($audit_report_list->checksheet_name.".pdf");
 ?>