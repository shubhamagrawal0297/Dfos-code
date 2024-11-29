<?php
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
    <link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery//bootstrap.min.css">

    <script src="<?= site_url(); ?>assets/externaljscss/jquery//jquery.min.js"></script>
    <script src="<?= site_url(); ?>assets/externaljscss/jquery/popper.min.js"></script>
    <script src="<?= site_url(); ?>assets/externaljscss/jquery/bootstrap.min.js"></script>

</head>
<style type="text/css">
    @page {
        margin: 0px;
    }

    body {
        margin: 0px;
    }

    .page-break {
        page-break-after: always;
    }

    td>p {
        margin-top: 3px;
        margin-bottom: 10px;
    }
</style>

<body>
    <div class="container">
        <div class="jumbotron mb-0 pb-0" style="background-color: #fff;" style="padding-bottom: 0px;margin-bottom: 0px;">
            <div class="row col-md-12">
                <div class="col-md-12" style="width: 100%;text-align: right;float: none;">
                    <?php
                    $height = 100;
                    if (isset($is_kohler)) {
                        $height = 50;
                        $logo_url = site_url() . "assets/image_used/company_logos/kohler_logo.png";
                    } else {
                        $logo = $this->FormViaFormReportModel->getLogoDetail($company_id);
                        $logo_company = IMAGES_UPLOAD_DISPLAY_PATH . "company_logos/" . $logo;
                        if (!empty($logo) && file_exists($logo_company)) {
                            $logo_url = site_url() . '/uploads/company_logos/' . $logo;
                        } else {
                            $logo_url = site_url() . "assets/image_used/logo_name.png";
                        }
                    }
                    ?>
                    <img src="<?= $logo_url; ?>" width="100" height="<?= $height; ?>">
                </div>
                <div class="col-md-12 mt-2" style="width: 100%;">
                    <p class="mb-1" style="width:75%"><strong>Checksheet</strong> : <?= $main_audit->fvf_main_form_name; ?></p>
                    <p class="mb-1"><strong>Audit Date</strong>: <?= date("d M, Y h:i A", strtotime($main_audit->created_at)); ?></p>
                    <p class="mb-1"><strong>Submitted By</strong> : <?= $main_audit->audited_by; ?></p>
                    <?php if ($main_audit->control_number) : ?>
                        <p class="mb-1"><strong>Control Number</strong> : <?= $main_audit->control_number; ?></p>
                    <?php endif; ?>

                    <?php
                    $array_arg = array("site_id" => $main_audit->site_id, "plant_id" => $main_audit->plant_id, "area_id" => $main_audit->area_id, "resource_id" => $main_audit->resource_id, "subresource_id" => $main_audit->subresource_id, "sku_id" => $main_audit->sku_id);
                    $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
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

                    <!-- <p class=""><strong>Overall score: </strong>
						<?php $array_score = array("fvf_main_audit_id" => $main_audit->fvf_main_audit_id);
                        echo $this->FormViaFormReportModel->fvfAuditOverallScore($array_score);
                        ?>
					</p> -->
                    <?php
                    if ($main_audit->form_unique_number) :
                        if (isset($is_kohler)) :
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
        <p>Hello!!! यह क्या है</p>
        <!-- <div class="page-break"></div> -->
        <div class="container">
            <div class=" jumbotron mt-2 pt-2" style="background-color: #fff;">
                <h2><?= $main_audit->fvf_main_form_name; ?></h2>
                <table class="table">
                    <tbody>
                        <?php
                        $temp_section = 0;
                        foreach ($main_formdata as $key => $row) :
                        ?>
                            <tr>
                                <td colspan="3">
                                    <p>
                                        <strong>Section</strong> : <?= $row->fvf_section_name; ?>
                                    </p>

                                    <!-- <?php
                                            $array_score = array("fvf_main_audit_id" => $main_audit->fvf_main_audit_id, "fvf_section_id" => $row->fvf_section_id);
                                            if (!$temp_section) :
                                                $section_score = $this->FormViaFormReportModel->fvfAuditOverallScore($array_score);
                                            ?>
										<p><strong style="color:blue;">Section Score </strong>: <strong><?= $section_score; ?></strong></p>
									<?php endif; ?> -->
                                    <!-- <?php
                                            if ($temp_section && $row->fvf_section_id == $temp_section) : elseif ($temp_section) :
                                                $section_score = $this->FormViaFormReportModel->fvfAuditOverallScore($array_score);
                                            ?>
										<p><strong style="color:blue;">Section Score </strong>: <strong><?= $section_score; ?></strong></p>
									<?php endif;
                                            $temp_section = $row->fvf_section_id;
                                    ?> -->

                                    <p><strong>Question <?= $key + 1; ?></strong> : <?= $row->fvf_main_field_name; ?></p>

                                    <p><strong>Answer : </strong><?= $row->answer; ?></p>
                                    <p><strong>Answer Image : </strong>

                                    <p>
                                        <?php
                                        if ($row->fvf_main_field_type == "MultipleImage" && $row->answer) :
                                            $images_ans = explode(',', $row->answer);
                                            foreach ($images_ans as $valueans_img) :
                                                $a_url = $this->ImageUpload->getAnswerImageUrl($valueans_img, $main_audit->created_at);
                                                if ($a_url) :
                                        ?>
                                    <p style="margin-left:10px;"><img src="<?= $a_url; ?>" width="200" height="150"></p>
                        <?php
                                                endif;
                                            endforeach;
                                        endif;
                        ?>

                        <?php
                            if ($row->answer_image) :
                                $images_ans = explode(',', $row->answer_image);
                                foreach ($images_ans as $valueans_img) :
                                    $a_url = $this->ImageUpload->getAnswerImageUrl($valueans_img, $main_audit->created_at);
                                    if ($a_url) :
                        ?>
                                    <p style="margin-left:10px;"><img src="<?= $a_url; ?>" width="200" height="150"></p>
                        <?php
                                    endif;
                                endforeach;
                            endif;
                        ?>

                        <p><strong>Remark : </strong><?= $row->answer_remark; ?></p>

                        <!-- NC detail @kiran -->
                        <?php
                            if ($row->task_status > 1) :
                                $taskuser_data = $this->Sitefunction->fetchData("users", array("user_id" => $row->task_responsibility_id), "CONCAT(firstname,' ',lastname) as name")[0] ?? "";
                        ?>
                            <p><strong>NC closed by</strong> : <?= $taskuser_data->name ?? ""; ?></p>
                            <p><strong>NC remark</strong> : <?= $row->task_remark; ?></p>
                            <p><strong>NC completion date</strong> : <?= $row->task_completion_date ? date('d M, Y', strtotime($row->task_completion_date)) : ''; ?></p>
                            <p><strong>NC completion image</strong> : <img src="<?= site_url(); ?>uploads/form_via_form/task_images/<?= $row->task_completion_image; ?>" width="100"></p>
                        <?php endif; ?>
                        <!-- End -->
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