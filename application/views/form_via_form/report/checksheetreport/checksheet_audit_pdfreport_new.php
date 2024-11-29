<?php
//@kiran@19-5-23 check is this kohler local server
$domain_name = parse_url(base_url(), PHP_URL_HOST);
if ($domain_name == 'inauw027') :
	$is_kohler = 1;
endif;

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title><?= APP_TITLE; ?> | Audit Report PDF</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="shortcut icon" href="https://devn.dfos.co/app/assets/image_used/logo_login.png" />
	<!-- <link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap.min.css"> -->
	<style>
		@page {
			margin: 0px;
			padding: 0px;
		}

		body {
			margin: 0px;
			/* line-height: 1; */
			font-family: 'Noto Sans', sans-serif !important;
		}

		.page-break {
			page-break-after: always;
		}

		/* table>tbody>tr>td>p {
			margin-top: 3px;
			margin-bottom: 10px;
		} */
	</style>

	<style>
		.container {
			max-width: 1140px;
			width: 100%;
			padding-right: 15px;
			padding-left: 15px;
			margin-right: auto;
			margin-left: auto;
		}

		.row {
			display: flex;
			-ms-flex-wrap: wrap;
			flex-wrap: wrap;
			margin-right: -15px;
			margin-left: -15px;
		}

		.col-md-12 {
			position: relative;
			width: 100%;
			/* padding-right: 30px;
			padding-left: 20px; */
			padding-right: 30px;
			padding-left: 20px;
		}

		.mt-2 {
			margin-top: 0.5rem !important;
		}

		.mt-1 {
			margin-bottom: 0.25rem !important;
		}

		.mb-1 {
			font-family: "Noto Sans", sans-serif;
			font-size: 1rem;
			font-weight: 400;
			/* line-height: 1; */
			color: #212529;
			text-align: left;
		}

		/* .table {
			width: 100%;
			margin-bottom: 1rem;
			color: #212529;
			border-collapse: collapse;
		} */

		/* .table td {
			padding: 0.75rem;
			vertical-align: top;
			border-top: 1px solid #dee2e6;
		} */

		.jumbotron {
			padding: 2rem 3rem;
			border-radius: 0.3rem;
		}

		p {
			margin-top: 12px !important;
			margin-bottom: 0px !important;
			font-size: 15px;
			font-family: "Noto Sans", sans-serif;
			/* line-height: 1; */
		}
	</style>
</head>

<body>
	<div class="container">
		<div class="jumbotron mb-0 pb-0" style="background-color: #fff; padding-bottom: 0px;margin-bottom: 0px;padding-right:10px;">
			<div class="row col-md-12">
				<div class="col-md-12" style="width: 100%;text-align: right;float: none;">
					<?php
					$logoUrl = '';
					if ($is_kohler) {
						$height = 50;
						$logoUrl = site_url() . "assets/image_used/company_logos/kohler_logo.png";
					} else {
						$logo = $this->FormViaFormReportModel->getLogoDetail($company_id);
						$logoCompany = IMAGES_UPLOAD_DISPLAY_PATH . "company_logos/" . $logo;
						$logoUrl = (!empty($logo) && file_exists($logoCompany)) ? site_url() . '/uploads/company_logos/' . $logo : site_url() . "assets/image_used/logo_name.png";
					}
					?>
					<img src="<?= $logoUrl; ?>" width="100" height="<?= $height ?? 100; ?>">
				</div>
				<div class="col-md-12 mt-2" style="width: 100%;">
					<p class="mb-1" style="width:75%"><strong>Checksheet</strong> : <?= $main_audit->fvf_main_form_name; ?></p>
					<p class="mb-1"><strong>Audit Date</strong>: <?= date("d M, Y h:i A", strtotime($main_audit->created_at)); ?></p>
					<p class="mb-1"><strong>Submitted By</strong> : <?= $main_audit->audited_by; ?></p>
					<?php if ($main_audit->control_number) : ?>
						<p class="mb-1"><strong>Control Number</strong> : <?= $main_audit->control_number; ?></p>
					<?php endif; ?>
					<?php
					$arrayArg = array("site_id" => $main_audit->site_id, "plant_id" => $main_audit->plant_id, "area_id" => $main_audit->area_id, "resource_id" => $main_audit->resource_id, "subresource_id" => $main_audit->subresource_id, "sku_id" => $main_audit->sku_id);
					$infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($arrayArg);
					?>
					<?php if (!empty($main_audit->site_id) && !empty($infra_data->site_name)) : ?>
						<p class="mb-1"><strong>Site </strong>: <?= $infra_data->site_name; ?></p>
					<?php endif; ?>
					<?php if (!empty($main_audit->plant_id) && !empty($infra_data->plant_name)) : ?>
						<p class="mb-1"><strong>Plant </strong>: <?= $infra_data->plant_name; ?></p>
					<?php endif; ?>
					<?php if (!empty($main_audit->area_id) && !empty($infra_data->area_name)) : ?>
						<p class="mb-1"><strong>Area </strong>: <?= $infra_data->area_name; ?></p>
					<?php endif; ?>
					<?php if (!empty($main_audit->resource_question) && !empty($main_audit->resource_id) && !empty($infra_data->resource_name)) : ?>
						<p class="mb-1"><strong><?= $main_audit->resource_question; ?> </strong>: <?= $infra_data->resource_name; ?></p>
					<?php endif; ?>
					<?php if (!empty($main_audit->subresource_question) && !empty($main_audit->subresource_id) && !empty($infra_data->subresource_name)) : ?>
						<p class="mb-1"><strong><?= $main_audit->subresource_question; ?> </strong>: <?= $infra_data->subresource_name; ?></p>
					<?php endif; ?>
					<?php if (!empty($main_audit->sku_id) && !empty($infra_data->sku_name)) : ?>
						<p class="mb-1"><strong>SKU </strong>: <?= $infra_data->sku_name; ?></p>
					<?php endif; ?>

					<?php if ($main_audit->form_unique_number) :
						if ($is_kohler) :
							$afterRemove_18 = substr($main_audit->form_unique_number, 18);
							$finalNumber = substr($afterRemove_18, 0, 10); //get only 10 character
							$main_audit->form_unique_number = $finalNumber;
						endif;
					?>
						<p><strong>Scanned Number</strong> : <?= $main_audit->form_unique_number; ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<div class="container">
			<div class="jumbotron mb-0 pb-0" style="background-color: #fff; padding-bottom: 0px;margin-bottom: 0px;padding-right:10px;">
				<h1 style="font-weight:500;font-size:25px;font-family: 'Noto Sans', sans-serif"><?= $main_audit->fvf_main_form_name; ?></h1>
				<!-- <table class="table"> -->
				<!-- <tbody> -->
				<div class="row col-md-12">
					<div class="col-md-12 mt-2" style="width: 100%;">
						<?php foreach ($main_formdata as $key => $row) : ?>
							<!-- <tr> -->
							<!-- <td colspan="3"> -->
							<div style="border-top: 1px solid #dee2e6;margin-bottom:10px;">
								<p class="mb-1"><strong>Section</strong> : <?= $row->fvf_section_name; ?></p>
								<p class="mb-1"><strong>Question <?= $key + 1; ?></strong> : <?= $row->fvf_main_field_name; ?></p>
								<p class="mb-1"><strong>Answer : </strong><?= $row->answer; ?></p>
								<p class="mb-1"><strong>Answer Image : </strong></p>
								<?php if ($row->fvf_main_field_type == "MultipleImage" && $row->answer) :
									$imagesAns = explode(',', $row->answer);
									foreach ($imagesAns as $valueAnsImg) :
										$aUrl = $this->ImageUpload->getAnswerImageUrl($valueAnsImg, $main_audit->created_at);
										if ($aUrl) :
								?>
											<p class="mb-1" style="padding:5px;"><img src=" <?= $aUrl; ?>" width="200" height="150"></p>
										<?php
										endif;
									endforeach;
								endif;

								if ($row->answer_image) :
									$imagesAns = explode(',', $row->answer_image);
									foreach ($imagesAns as $valueAnsImg) :
										$aUrl = $this->ImageUpload->getAnswerImageUrl($valueAnsImg, $main_audit->created_at);
										if ($aUrl) :
										?>
											<p class="mb-1"><img src=" <?= $aUrl; ?>" width="200" height="150"></p>
								<?php
										endif;
									endforeach;
								endif;
								?>
								<p class="mb-1"><strong>Remark : </strong><?= $row->answer_remark; ?></p>
								<?php if ($row->task_status > 1) :
									$taskUserData = $this->Sitefunction->fetchData("users", array("user_id" => $row->task_responsibility_id), "CONCAT(firstname,' ',lastname) as name")[0] ?? "";
								?>
									<p class="mb-1"><strong>NC closed by</strong> : <?= $taskUserData->name ?? ""; ?></p>
									<p class="mb-1"><strong>NC remark</strong> : <?= $row->task_remark; ?></p>
									<p class="mb-1"><strong>NC completion date</strong> : <?= $row->task_completion_date ? date('d M, Y', strtotime($row->task_completion_date)) : ''; ?></p>
									<p class="mb-1"><strong>NC completion image</strong> : <img src=" <?= site_url(); ?>uploads/form_via_form/task_images/<?= $row->task_completion_image; ?>" width="100"></p>
								<?php endif; ?>
								<!-- </td> -->
								<!-- </tr> -->
							</div>
						<?php endforeach; ?>
							<!-- <div class="page-break"></div> -->
					</div>
				</div>
				<!-- </tbody> -->
				<!-- </table> -->
			</div>
		</div>
	</div>
</body>

</html>