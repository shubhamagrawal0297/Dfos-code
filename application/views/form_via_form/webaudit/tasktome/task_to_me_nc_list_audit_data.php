<?php
if ($nc_list) {
    foreach ($nc_list as $data) {
        //@kiran@30072024#ncsecondaryclosure
        $statusClass = "";
        if ($data->task_status == 2) {
            $statusClass = "completed";
        } elseif ($data->task_status == 1 || $data->task_status == 0) {
            $statusClass = "pending";
        } elseif ($data->task_status == 3) {
            $statusClass = "disable";
        }
        //end//@kiran@30072024#ncsecondaryclosure

        $redirectionUrl = site_url() . 'admin/web/formviaform/tasktome/nc-audit-list-detail/' . $data->audit_id;
        if($_SERVER['HTTP_HOST'] == HERO_URL) //@mitesh@11022026#AnswerRemarkColumn - Default Tabular view for Hero only
        {
            $redirectionUrl.="?screen=tabular_view";
        }

?>
        <div class="col-md-6 mt-2 ">
            <a href="<?= $redirectionUrl; ?>" class="card-link">
                <div class="card">
                    <?php
                    //@mitesh@06022025
                    $cardBGColor = $cardBGColor = $data->process_cate_auditcolor ? $data->process_cate_auditcolor : '';
                    ?>
                    <div class="card-body <?= $statusClass ?>" style='<?= ($cardBGColor != "" ? "background-color:$cardBGColor;" : "") ?>'>
                        <h4 class="card-title"><?= $data->form_name ?></h4>
                        <p class="card-text">
                            <?php if ($data->resource_name) { ?>
                                <strong><?= $data->resource_label ?></strong> <?= $data->resource_name ?><br>
                            <?php } ?>

                            <?php if ($data->sku_name) { ?>
                                <strong><?= $data->sku_label ?></strong> <?= $data->sku_name ?><br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->proxy_date_list) && $data->proxyDate) { #@mitesh@04092024 
                            ?>
                                <strong><?= $dynamic_labels->proxy_date_list ?></strong> <?= $data->proxyDate ?><br>
                            <?php } ?>

                            <!-- @mitesh@31032025 DisplayPrefixInBold-->
                            <!-- @mitesh@31032025 DisplayPrefixInBold-->
                            <?php if($data->answer_json ){
                                ?>
                                <p>
                                    <?php 
                                    foreach($data->answer_json as $ans)
                                    {
                                        if($ans->fvf_main_field_type!="MultipleImage")
                                        {   //@mitesh@10062025#Activity_List_Image_Preview
                                            ?>
                                            <b><?=$ans->question_prefix?$ans->question_prefix:$dynamic_labels->app_answer?></b> <?=nl2br($ans->answer)?><br>
                                            <?php
                                        }
                                    }
                                ?>
                                </p>
                                <?php
                                ?>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->ticket_no_list)) { ?>
                                <strong><?= $dynamic_labels->ticket_no_list ?></strong> <?= $data->fvf_main_audit_id ?> <br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->submitted_by_list)) { ?>
                                <strong><?= $dynamic_labels->submitted_by_list ?></strong> <?= $data->audited_by ?> <br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->audit_date_list)) { ?>
                                <strong><?= $dynamic_labels->audit_date_list ?></strong> <?= (new DateTime($data->audit_date))->format('d F Y \a\t h:i a') ?>
                            <?php } ?>

                            <?php if($data->answer_json ){ //@mitesh@10062025#Activity_List_Image_Preview
                                ?>
                                    <?php 
                                    foreach($data->answer_json as $ans)
                                    {
                                        ?>
                                        <?php
                                        if($ans->fvf_main_field_type=="MultipleImage")
                                        {
                                            $images = explode(",",$ans->answer);
                                            ?>
                                            <p><b><?=$ans->question_prefix?$ans->question_prefix:$dynamic_labels->app_answer?></b></p>
                                            <div style="display: flex; overflow-x: auto; max-width: 100%;" class="mb-2">
                                                
                                                <div style="display: flex; gap: 10px; padding-right: 10px;">
                                                    <?php
                                                    foreach($images as $img)
                                                    {
                                                        if($img)
                                                        {
                                                        ?>
                                                        <img 
                                                            src="<?=$img?>" 
                                                            alt="Image" 
                                                            width="20" 
                                                            height="20"
                                                            title="Click here to preview"
                                                            class="cursor_pointer"
                                                            style="border-radius:4px"
                                                            onclick="event.preventDefault();event.stopPropagation();showDetails('<?= $img; ?>',true,'TTM - NC Audit List Screen')"
                                                        />
                                                        <?php
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                    }
                                } 
                            ?>

                            <?php
                            if ($data->nc_card_color) {
                            ?>
                                <a href="javascript:void(0)" class="btn btn-sm mt-5" 
                                    style="
                                        float: right;
                                        background-color: <?=$data->nc_card_color?>;
                                        border-radius: 25px;
                                        font-size: 13px">
                                    <i class="fa fa-check-circle"></i>
                                </a>
                            <?php
                            }
                            ?>
                        </p>
                    </div>
                </div>
            </a>
        </div>
    <?php }
} else {
    ?>
    <!-- @kiran@16092025 - No record found image in task to me  -->
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
        </div> 
    </div>
    <!-- end -->
<?php } ?>