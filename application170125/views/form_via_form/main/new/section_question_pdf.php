<!DOCTYPE html>
<html lang="en">
<head>
    <title><?=APP_TITLE;?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?=site_url();?>/assets/image_used/logo_login.png" />
    <link rel="stylesheet" href="<?=site_url();?>assets/externaljscss/jquery/bootstrap.min.css">
    <script src="<?=site_url();?>assets/externaljscss/jquery/bootstrap.min.js"></script>
    <style type="text/css">
        @page { margin: 0px; }
        body { margin: 0px; }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="container">
            <div class="jumbotron mt-2 pt-2" style="background-color: #fff;">
                <h2><?=$formdata->fvf_main_form_name;?></h2>
                <div class="table-div mt-5">
                    <?php foreach($sections as $section):?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th><h4><?=$section->fvf_section_name;?></h4></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_section_id"=>$section->fvf_section_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_field_id,fvf_main_field_name,fvf_main_field_image");
                                foreach($questions as $question):
                            ?>
                            <tr>
                                <td>
                                    <?=$question->fvf_main_field_name;?>
                                    <?php
                                        if($question->fvf_main_field_image):
                                            $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_image/".$question->fvf_main_field_image;
                                            $question->fvf_main_field_image = file_exists($image_url) ?  site_url().$image_url : "";
                                    ?>
                                    <br><br>
                                    <img src="<?=$question->fvf_main_field_image;?>" width="100" height="75">
                                    <?php
                                        endif;
                                    ?>
                                </td>
                            </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>