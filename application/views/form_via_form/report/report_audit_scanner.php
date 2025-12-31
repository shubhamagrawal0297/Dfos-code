<?php
$array_logo = array("name_logo" => "yes", "login_logo" => "yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$name_logo = $logo_data['name_logo'];
$login_logo = $logo_data['login_logo'];
$auditQRcode = "";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>
        <?= APP_TITLE; ?> | Audit Scanner
    </title>
    <meta name="description" content="Latest updates and statistic charts">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Cache-Control" content="no-cache" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!--begin::Web font -->
    <script src="<?= site_url(); ?>assets/externaljscss/jquery/webfont.js"></script>
    <script>
        WebFont.load({
            google: {
                "families": ["Montserrat:300,400,500,600,700", "Roboto:300,400,500,600,700"]
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>
    <link href="<?= site_url(); ?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
    <link href="<?= site_url(); ?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="<?= $login_logo; ?>" />
    <link href="<?= site_url(); ?>assets/css/custom.css?<?= time(); ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?= site_url() ?>assets/externaljscss/percircle/percircle.css">
    <style type="text/css">
        .m-portlet .m-portlet__body {
            color: #000000;
            font-size: 16px;
        }

        body {
            background-color: #ffffff;
        }

        .m-portlet {
            box-shadow: none;
        }

        img {
            cursor: pointer;
        }

        .f-14 {
            font-size: 14px;
        }

        /* Month-wise background colors */
        .bg-january { background-color: #FF0000; }
        .bg-february { background-color: #00B050; }
        .bg-march { background-color: #673C37; }
        .bg-april { background-color: #0070C0; }
        .bg-may { background-color: ; #262626;}
        .bg-june { background-color: #FF9999; }
        .bg-july { background-color: #FF0000; }
        .bg-august { background-color: #00B050; }
        .bg-september { background-color: #673C37; }
        .bg-october { background-color: #0070C0; }
        .bg-november { background-color: #262626; }
        .bg-december { background-color: #FF9999; }
        .timestamp-container {
            position: relative;
            width: 100%;
            text-align: center;
            padding: 15px 0;
            margin-top: -5px;
            font-family: Arial, sans-serif;
            font-weight: bold;
            font-size: 18px;
            color: white;
            border-radius: 0 0 4px 4px;
        }
        /* end week,day display */
    </style>
</head>

<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">
    <div id="loading_ajax"></div>
    <div class="m-grid m-grid--hor m-grid--root m-page">
        <div class="m-content">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__body ">
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6 row pt-4 pb-4" style="background-color:#F7F7F7;border:1px solid #F7F7F7; border-radius: 10px;">
                            <div class="col-md-6">
                                <p><strong>Audit ID : </strong><?= $fvf_main_audit_id; ?></p>

                                <?php
                                $auditQRcode = $api_response->Root->other_data->auditQRcode;
                                $auditDetails = $api_response->Root->audit_detail;

                                foreach ($auditDetails as $auditKey => $auditValue) {
                                    $questions_answer = $auditValue->question_answers;
                                    foreach ($questions_answer as $keyQ => $value_q) {
                                ?>
                                        <p>
                                            <strong><?= $value_q->fvf_main_field_name . " : "; ?>
                                            </strong>
                                        <div class="row col-md-12 mt-2 f-14">
                                            <?php
                                            if ($value_q->fvf_main_field_type == "MultipleImage" && $value_q->answer && $value_q->answer != "NA") { //If answer type is image then show images
                                                $answerImages = explode(",", $value_q->answer);
                                                foreach ($answerImages as $img) {
                                            ?>
                                                    <span class="pt-2 pr-2"><img title="Click here to preview" class="cursor_pointer" onclick="showDetails('<?= $img; ?>')" src="<?= $img; ?>" width="100"></span>
                                                <?php
                                                }
                                            } else if ($value_q->fvf_main_field_type == "Attachment" && $value_q->answer && $value_q->answer != "NA") { //If answer type is attachment then show <a> tag
                                                ?>
                                                <a target="_blank" href="<?= $value_q->answer ?>">View Attachment</a>
                                            <?php
                                            } else { //For the rest of the answer type Print Answer Value
                                                echo $value_q->answer;
                                            }
                                            if ($value_q->answer_image) {
                                                $answerImages = explode(",", $value_q->answer_image);
                                            ?>
                                                <span class='mt-3 row col-md-12 '>
                                                    <p class=''>Answer Image : </p>
                                                    <?php
                                                    foreach ($answerImages as $img) {
                                                    ?>
                                                        <span class="pt-2 pr-2 row col-md-12"><img src="<?= $img; ?>" width="100" title="Click here to preview" class="cursor_pointer" onclick="showDetails('<?= $img; ?>')"></span>
                                                    <?php
                                                    }
                                                    ?>
                                                </span>
                                            <?php
                                            }
                                            if ($value_q->answer_attachment) {
                                            ?>
                                                <span class='mt-3 row col-md-12'>
                                                    <p class=''>Answer Attachment : </p>
                                                    <a target="_blank" href="<?= $value_q->answer_attachment_fileurl ?>">View Answer Attachment</a>
                                                </span>
                                            <?php
                                            }

                                            if (isset($value_q->option_audit) && $value_q->option_audit) {
                                                foreach($value_q->option_audit as $relQuestion)
                                                {
                                            ?>
                                                <div class="relational_question col-12 p-0 mt-2">
                                                    <strong>
                                                        <?= $relQuestion->opt_question_name . " : "; ?>
                                                    </strong>
                                                    <br>
                                                    <?=$relQuestion->fvf_main_op_quest_answer;?>
                                                </div>
                                            <?php
                                            }
                                            }
                                            ?>


                                        </div>
                                        <hr>
                                        </p>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                            <div class="col-md-6 text-center">
                                <img src="<?= $auditQRcode; ?>" style="width: 85%;" title="Click here to preview" class="cursor_pointer" onclick="showAuditQRcode('<?= $auditValue->fvf_main_audit_id; ?>')">

                                <?php
                                // @kiran@31122025 - FR - Option to set dynamic information on audit QR code.
                                // Store whether to show dynamic data in a JavaScript variable
                                $show_dynamic_data = ($show_auditqr_dynamicdata == 1);
                                if($show_dynamic_data) 
                                {
                                    // Function to get week number of month
                                    function getWeekOfMonth($date) {
                                        $firstDayOfMonth = date("Y-m-01", strtotime($date));
                                        $dayOfMonth = date("d", strtotime($date));
                                        $firstDayWeekDay = date("N", strtotime($firstDayOfMonth));
                                        
                                        $weekOfMonth = ceil(($dayOfMonth + $firstDayWeekDay - 1) / 7);
                                        return $weekOfMonth;
                                    }
                                    
                                    // Function to get month abbreviation
                                    function getMonthAbbr($month) {
                                        $months = [
                                            1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
                                            5 => 'MAY', 6 => 'JUN', 7 => 'JUL', 8 => 'AUG',
                                            9 => 'SEP', 10 => 'OCT', 11 => 'NOV', 12 => 'DEC'
                                        ];
                                        return $months[$month];
                                    }
                                    
                                    // Function to get CSS class for month
                                    function getMonthBgClass($month) {
                                        $monthClasses = [
                                            1 => 'bg-january',
                                            2 => 'bg-february',
                                            3 => 'bg-march',
                                            4 => 'bg-april',
                                            5 => 'bg-may',
                                            6 => 'bg-june',
                                            7 => 'bg-july',
                                            8 => 'bg-august',
                                            9 => 'bg-september',
                                            10 => 'bg-october',
                                            11 => 'bg-november',
                                            12 => 'bg-december'
                                        ];
                                        return $monthClasses[$month] ?? 'bg-january';
                                    }
                                    
                                    if (!empty($audit_created_at)) {
                                        // Parse the timestamp
                                        $timestamp = strtotime($audit_created_at);
                                        $weekNumber = getWeekOfMonth($audit_created_at);
                                        $month = date('n', $timestamp); // Numeric month (1-12)
                                        $year = date('Y', $timestamp);
                                        
                                        $monthAbbr = getMonthAbbr($month);
                                        $monthClass = getMonthBgClass($month);
                                        
                                        // Format: "Week 1 JAN 2025"
                                        $formattedText = "Week $weekNumber $monthAbbr $year";
                                        
                                        echo '<div class="timestamp-container ' . $monthClass . '" style = "margin:0 auto;width:85%;">' . $formattedText . '</div>';
                                    }
                                }
                                // end@kiran@31122025
                                ?>
                                
                            </div>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        var site_url = "<?= site_url(); ?>";
    </script>
    <script src="<?= site_url(); ?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
    <script src="<?= site_url(); ?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
    <?php
        $this->load->view("layout/image_preview");
    ?>
</body>

</html>