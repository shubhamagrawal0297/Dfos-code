<?php
$array_logo = array("name_logo" => "yes", "login_logo" => "yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$name_logo  = $logo_data['name_logo'];
$login_logo = $logo_data['login_logo'];
$auditQRcode = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?= APP_TITLE; ?> | Audit Scanner</title>
    <meta name="description" content="Latest updates and statistic charts">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Cache-Control" content="no-cache" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <script src="<?= site_url(); ?>assets/externaljscss/jquery/webfont.js"></script>
    <script>
        WebFont.load({
            google: { "families": ["Montserrat:300,400,500,600,700", "Roboto:300,400,500,600,700"] },
            active: function() { sessionStorage.fonts = true; }
        });
    </script>
    <link href="<?= site_url(); ?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
    <link href="<?= site_url(); ?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="<?= $login_logo; ?>" />
    <link href="<?= site_url(); ?>assets/css/custom.css?<?= time(); ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?= site_url() ?>assets/externaljscss/percircle/percircle.css">

    <style>
        /* ── Page reset ── */
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            background: #F3F4F8;
            font-family: 'Roboto', 'Montserrat', sans-serif;
            color: #1F2937;
            min-height: 100vh;
        }

        /* ── Centered page wrapper ── */
        .qr-page {
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 40px 16px 60px;
        }

        /* ── Main card ── */
        .qr-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08), 0 1px 6px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 860px;
            overflow: hidden;
        }

        /* ── Card header ── */
        .qr-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 28px 20px;
            border-bottom: 1px solid #F1F3F6;
            background: #FAFAFA;
        }
        .qr-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            flex: 1;
            min-width: 0;
        }
        .qr-header-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }
        .qr-header-icon {
            width: 42px;
            height: 42px;
            background: #EEF2FF;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #4F46E5;
            flex-shrink: 0;
            line-height: 0;
        }
        .qr-header-icon svg {
            display: block;
        }
        .qr-header-title {
            font-size: 17px;
            font-weight: 700;
            color: #111827;
            margin: 0;
            line-height: 1.25;
        }
        .qr-header-subtitle {
            font-size: 12.5px;
            color: #9CA3AF;
            font-weight: 400;
            margin: 0;
            line-height: 1.3;
        }
        .qr-audit-id-badge {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            background: #F3F4F6;
            border: 1.5px solid #E5E7EB;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            letter-spacing: 0.02em;
            flex-shrink: 0;
        }

        /* ── Card body — two-column layout ── */
        .qr-card-body {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 0;
        }
        @media (max-width: 640px) {
            .qr-card-body { grid-template-columns: 1fr; }
            .qr-right-panel { border-left: none; border-top: 1px solid #F1F3F6; }
        }

        /* ── Left panel — detail fields ── */
        .qr-left-panel {
            padding: 24px 28px;
        }
        .qr-section-label {
            font-size: 11px;
            font-weight: 700;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 16px;
        }

        /* Each field row */
        .qr-field {
            padding: 14px 0;
            border-bottom: 1px solid #F3F4F6;
        }
        .qr-field:last-child { border-bottom: none; }
        .qr-field-label {
            font-size: 11.5px;
            font-weight: 600;
            color: #6B7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }
        .qr-field-value {
            font-size: 14px;
            font-weight: 400;
            color: #1F2937;
            line-height: 1.5;
            word-break: break-word;
        }
        /* Relational / sub-question */
        .qr-rel-question {
            margin-top: 10px;
            padding: 10px 14px;
            background: #F8F9FB;
            border-radius: 8px;
            border-left: 3px solid #C7D2FE;
        }
        .qr-rel-label {
            font-size: 11px;
            font-weight: 600;
            color: #6B7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }
        .qr-rel-value {
            font-size: 13.5px;
            color: #374151;
        }

        /* Image thumbnails */
        .qr-image-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 6px;
        }
        .qr-image-row img {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 8px;
            border: 1.5px solid #E5E7EB;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .qr-image-row img:hover {
            transform: scale(1.04);
            box-shadow: 0 4px 14px rgba(0,0,0,0.12);
        }

        /* Attachment link */
        .qr-attachment-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            border: 1.5px solid #C7D2FE;
            background: #EEF2FF;
            color: #4338CA;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.18s ease;
        }
        .qr-attachment-link:hover {
            background: #E0E7FF;
            text-decoration: none;
            color: #3730A3;
        }

        /* Answer image / attachment sub-rows */
        .qr-answer-sub-label {
            font-size: 11px;
            color: #9CA3AF;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 10px 0 6px;
        }

        /* ── Right panel — QR code ── */
        .qr-right-panel {
            border-left: 1px solid #F1F3F6;
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            gap: 16px;
            background: #FAFAFA;
        }
        .qr-code-stack {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            width: 100%;
        }
        .qr-panel-label {
            font-size: 11px;
            font-weight: 700;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            text-align: center;
            width: 100%;
            margin: 0;
        }
        .qr-code-wrap {
            background: #ffffff;
            border-radius: 14px;
            border: 1.5px solid #E9EAEC;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            padding: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .qr-code-wrap img {
            width: 190px;
            height: 190px;
            display: block;
            border-radius: 4px;
            cursor: pointer;
        }

        /* Month-wise timestamp strip — business logic unchanged, only visual container */
        .timestamp-container {
            width: 100%;
            text-align: center;
            padding: 10px 16px;
            font-weight: 700;
            font-size: 14px;
            color: #ffffff;
            border-radius: 10px;
            letter-spacing: 0.04em;
        }
        /* Month colors — preserved exactly */
        .bg-january   { background-color: #FF0000; }
        .bg-february  { background-color: #00B050; }
        .bg-march     { background-color: #673C37; }
        .bg-april     { background-color: #0070C0; }
        .bg-may       { background-color: #262626; }
        .bg-june      { background-color: #FF9999; }
        .bg-july      { background-color: #FF0000; }
        .bg-august    { background-color: #00B050; }
        .bg-september { background-color: #673C37; }
        .bg-october   { background-color: #0070C0; }
        .bg-november  { background-color: #262626; }
        .bg-december  { background-color: #FF9999; }

        /* Empty state */
        .qr-empty {
            text-align: center;
            padding: 40px 20px;
            color: #9CA3AF;
            font-size: 14px;
        }
    </style>
</head>

<body>
<div id="loading_ajax"></div>

<div class="qr-page">
    <div class="qr-card">

        <!-- ── Header ── -->
        <div class="qr-card-header">
            <div class="qr-header-left">
                <span class="qr-header-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                        <path d="M14 14h1v1h-1z M16 14h1v1h-1z M14 16h1v1h-1z M16 16h3v3h-3z"/>
                    </svg>
                </span>
                <div class="qr-header-text">
                    <p class="qr-header-title">Audit QR Detail</p>
                    <p class="qr-header-subtitle">Scan result — submission information</p>
                </div>
            </div>
            <div class="qr-audit-id-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/>
                    <line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/>
                </svg>
                Audit ID: <?= $fvf_main_audit_id; ?>
            </div>
        </div>

        <!-- ── Body ── -->
        <div class="qr-card-body">

            <!-- Left: audit detail fields -->
            <div class="qr-left-panel">
                <p class="qr-section-label">Submission Details</p>

                <?php
                $auditQRcode    = $api_response->Root->other_data->auditQRcode;
                $auditDetails   = $api_response->Root->audit_detail;

                foreach ($auditDetails as $auditKey => $auditValue) {
                    $questions_answer = $auditValue->question_answers;
                    foreach ($questions_answer as $keyQ => $value_q) {
                ?>
                    <div class="qr-field">
                        <div class="qr-field-label"><?= $value_q->fvf_main_field_name; ?></div>
                        <div class="qr-field-value">
                            <?php
                            if ($value_q->fvf_main_field_type == "MultipleImage" && $value_q->answer && $value_q->answer != "NA") {
                                $answerImages = explode(",", $value_q->answer);
                                echo '<div class="qr-image-row">';
                                foreach ($answerImages as $img) {
                                    echo '<img title="Click here to preview" class="cursor_pointer" onclick="showDetails(\'' . $img . '\')" src="' . $img . '">';
                                }
                                echo '</div>';
                            } elseif ($value_q->fvf_main_field_type == "Attachment" && $value_q->answer && $value_q->answer != "NA") {
                                echo '<a class="qr-attachment-link" target="_blank" href="' . $value_q->answer . '">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                    View Attachment
                                </a>';
                            } else {
                                echo $value_q->answer;
                            }

                            if ($value_q->answer_image) {
                                $answerImages = explode(",", $value_q->answer_image);
                                echo '<p class="qr-answer-sub-label">Answer Image</p>';
                                echo '<div class="qr-image-row">';
                                foreach ($answerImages as $img) {
                                    echo '<img src="' . $img . '" title="Click here to preview" class="cursor_pointer" onclick="showDetails(\'' . $img . '\')">';
                                }
                                echo '</div>';
                            }

                            if ($value_q->answer_attachment) {
                                echo '<p class="qr-answer-sub-label">Answer Attachment</p>';
                                echo '<a class="qr-attachment-link" target="_blank" href="' . $value_q->answer_attachment_fileurl . '">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                    View Answer Attachment
                                </a>';
                            }

                            if (isset($value_q->option_audit) && $value_q->option_audit) {
                                foreach ($value_q->option_audit as $relQuestion) {
                                    echo '<div class="qr-rel-question">
                                        <div class="qr-rel-label">' . $relQuestion->opt_question_name . '</div>
                                        <div class="qr-rel-value">' . $relQuestion->fvf_main_op_quest_answer . '</div>
                                    </div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                <?php
                    }
                }
                ?>
            </div>

            <!-- Right: QR code + timestamp -->
            <div class="qr-right-panel">
                <div class="qr-code-stack">
                    <p class="qr-panel-label">QR Code</p>
                    <div class="qr-code-wrap">
                        <img
                            src="<?= $auditQRcode; ?>"
                            title="Click here to preview"
                            class="cursor_pointer"
                            onclick="showAuditQRcode('<?= $auditValue->fvf_main_audit_id; ?>')"
                        >
                    </div>
                </div>

                <?php
                // @kiran@31122025 - FR - Option to set dynamic information on audit QR code.
                $show_dynamic_data = ($show_auditqr_dynamicdata == 1);
                if ($show_dynamic_data) {
                    function getWeekOfMonth($date) {
                        $firstDayOfMonth = date("Y-m-01", strtotime($date));
                        $dayOfMonth      = date("d", strtotime($date));
                        $firstDayWeekDay = date("N", strtotime($firstDayOfMonth));
                        return ceil(($dayOfMonth + $firstDayWeekDay - 1) / 7);
                    }
                    function getMonthAbbr($month) {
                        $months = [
                            1=>'JAN',2=>'FEB',3=>'MAR',4=>'APR',5=>'MAY',6=>'JUN',
                            7=>'JUL',8=>'AUG',9=>'SEP',10=>'OCT',11=>'NOV',12=>'DEC'
                        ];
                        return $months[$month];
                    }
                    function getMonthBgClass($month) {
                        $monthClasses = [
                            1=>'bg-january',2=>'bg-february',3=>'bg-march',4=>'bg-april',
                            5=>'bg-may',6=>'bg-june',7=>'bg-july',8=>'bg-august',
                            9=>'bg-september',10=>'bg-october',11=>'bg-november',12=>'bg-december'
                        ];
                        return $monthClasses[$month] ?? 'bg-january';
                    }

                    if (!empty($audit_created_at)) {
                        $timestamp     = strtotime($audit_created_at);
                        $weekNumber    = getWeekOfMonth($audit_created_at);
                        $month         = date('n', $timestamp);
                        $year          = date('Y', $timestamp);
                        $monthAbbr     = getMonthAbbr($month);
                        $monthClass    = getMonthBgClass($month);
                        $formattedText = "Week $weekNumber $monthAbbr $year";

                        echo '<div class="timestamp-container ' . $monthClass . '">' . $formattedText . '</div>';
                    }
                }
                // end@kiran@31122025
                ?>
            </div>

        </div><!-- /.qr-card-body -->
    </div><!-- /.qr-card -->
</div><!-- /.qr-page -->

<script type="text/javascript">
    var site_url = "<?= site_url(); ?>";
</script>
<script src="<?= site_url(); ?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
<?php $this->load->view("layout/image_preview"); ?>
</body>
</html>
