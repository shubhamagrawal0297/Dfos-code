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
                            </div>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- @kiran@31122025 - FR - Option to set dynamic information on audit QR code. -->
    <div class="modal fade" id="auditQRcodeModel">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header p-3">
                    <h4 class="modal-title">QR Preview</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="padding: 23px;cursor:pointer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Dynamic Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
    <!-- end -->

    <script type="text/javascript">
        var site_url = "<?= site_url(); ?>";
    </script>
    <script src="<?= site_url(); ?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
    <script src="<?= site_url(); ?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
    <?php
        $this->load->view("layout/image_preview");
    ?>
    
    <script>
        //@kiran@31122025 - FR - Option to set dynamic information on audit QR code.
        function showAuditQRcode(fvf_main_audit_id) {
            if(!fvf_main_audit_id){
                return;
            }
            $.ajax({
                url: site_url+"admin/form_via_form/FormViaFormReportController/getAuditQRcodeModal",
                method:'POST',
                data:{fvf_main_audit_id:fvf_main_audit_id},
                success:function(response){
                    $("#auditQRcodeModel .modal-body").html(response);
                    $("#auditQRcodeModel").modal('show');
                }
            });
        }
        //end@kiran
    </script>
</body>

</html>