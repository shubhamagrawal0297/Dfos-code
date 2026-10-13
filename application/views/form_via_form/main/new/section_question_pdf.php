<!DOCTYPE html>
<html lang="en">
<head>
    <title><?=APP_TITLE;?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?=site_url();?>/assets/image_used/logo_login.png" />
    <style type="text/css">
        @page { margin: 24px 28px; }
        body {
            margin: 0;
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            color: #1f2937;
            font-size: 12px;
            line-height: 1.4;
        }
        .pdf-wrap {
            width: 100%;
        }
        .pdf-title {
            margin: 0 0 6px 0;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .pdf-subtitle {
            margin: 0 0 18px 0;
            font-size: 11px;
            color: #64748b;
        }
        .section-block {
            margin: 0 0 14px 0;
            border: 1px solid #cbd5e1;
            page-break-inside: avoid;
        }
        .section-block-main {
            border-color: #1e3a5f;
        }
        .section-block-sub {
            margin-left: 22px;
            border-color: #93c5fd;
            border-left-width: 4px;
            border-left-color: #3b82f6;
        }
        .section-head {
            padding: 8px 12px;
        }
        .section-head-main {
            background: #1e3a5f;
            color: #ffffff;
        }
        .section-head-sub {
            background: #eff6ff;
            color: #1e3a5f;
        }
        .section-title {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
        }
        .section-parent-note {
            display: block;
            margin-top: 4px;
            font-size: 10px;
            font-weight: 400;
            color: #64748b;
        }
        .section-head-main .section-parent-note {
            color: #cbd5e1;
        }
        .question-table {
            width: 100%;
            border-collapse: collapse;
        }
        .question-table td {
            padding: 8px 12px;
            border-top: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .question-empty {
            padding: 8px 12px;
            color: #94a3b8;
            font-size: 11px;
            font-style: italic;
        }
        .question-image {
            margin-top: 8px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="pdf-wrap">
        <h2 class="pdf-title"><?= htmlspecialchars($formdata->fvf_main_form_name, ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="pdf-subtitle">Form questions export — main sections and sub-sections</p>

        <div class="table-div">
            <?php foreach ($sections as $section):
                //@mitesh@24072026#sub_sectionPdfExport - Visual hierarchy for main vs nested sub-section blocks
                $isSubSection = !empty($section->is_sub_section) || !empty($section->parent_section_id);
                $sectionBlockClass = $isSubSection ? 'section-block section-block-sub' : 'section-block section-block-main';
                $sectionHeadClass = $isSubSection ? 'section-head section-head-sub' : 'section-head section-head-main';
                $parentSectionName = isset($section->parent_section_name) ? trim((string) $section->parent_section_name) : '';
                $questions = $this->Sitefunction->fetchData(
                    "form_via_form_main_fields",
                    array("fvf_section_id" => $section->fvf_section_id, "deleted_at" => "0000-00-00 00:00:00"),
                    "fvf_main_field_id,fvf_main_field_name,fvf_main_field_image"
                );
            ?>
            <div class="<?= $sectionBlockClass ?>">
                <div class="<?= $sectionHeadClass ?>">
                    <h4 class="section-title"><?= htmlspecialchars($section->fvf_section_name, ENT_QUOTES, 'UTF-8'); ?></h4>
                    <?php if ($isSubSection && $parentSectionName !== '') : ?>
                        <span class="section-parent-note">Under main section: <?= htmlspecialchars($parentSectionName, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                </div>
                <?php if (!empty($questions)) : ?>
                <table class="question-table">
                    <tbody>
                        <?php foreach ($questions as $question): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($question->fvf_main_field_name, ENT_QUOTES, 'UTF-8'); ?>
                                <?php
                                    if ($question->fvf_main_field_image):
                                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/question_image/" . $question->fvf_main_field_image;
                                        $question->fvf_main_field_image = file_exists($image_url) ? site_url() . $image_url : "";
                                        if ($question->fvf_main_field_image):
                                ?>
                                <div class="question-image">
                                    <img src="<?= $question->fvf_main_field_image; ?>" width="100" height="75">
                                </div>
                                <?php
                                        endif;
                                    endif;
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else : ?>
                <div class="question-empty">No questions in this section<?= $isSubSection ? '' : ' (questions may be under its sub-sections)'; ?>.</div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
