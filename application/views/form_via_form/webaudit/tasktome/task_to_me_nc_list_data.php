<?php
if ($nc_list) {
    foreach ($nc_list as $data) { ?>
        <div class="col-md-6 mt-2 ">
            <?php
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-detail?audit_id=' . $data->audit_id . '&nc_id=' . $data->answer_id . '&nc_audit_id=' . $data->audit_id;
            if (isset($data->is_closureform_pending) && $data->is_closureform_pending == 1) //@mitesh@24062024-redirect to closure form question listing page
            {
                //@mitesh@17092024 - code commented as its create issue in set_cookie function
                // set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
                $backBtnUrlEncoded = isset($backBtnUrl)?base64_encode($backBtnUrl):(base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']));
                $redirectUrl = site_url() . 'admin/web/formviaform/main/formfields/' . $data->nc_form_id . '?nc_id=' . $data->answer_id . '&redirect=tasktome_nc&reference_screen_name=ttmnclist&nc_audit_id=' . $data->audit_id."&backbtn=" . $backBtnUrlEncoded;
            }
            ?>
            <a href="<?= $redirectUrl; ?>" class="card-link">
                <div class="card">
                    <div class="card-body <?= ($data->process_cate_auditcolor == '' ? ($data->task_status == '3' ? 'disable' : ($data->task_status == '2' ? 'completed' : 'pending')) : '') ?>" style='<?= ($data->process_cate_auditcolor != "" ? "background-color:$data->process_cate_auditcolor;" : "") ?>'>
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

                            <?php if ($dynamic_labels->app_question) { ?>
                                <strong><?= $dynamic_labels->app_question ?></strong> <?= $data->question_name ?><br>
                            <?php } ?>

                            <!-- //@kiran@03072025#feature_answer_remark_label_web -->
                            <?php if ($data->answer_remark) { ?>
                                <strong><?= $data->answer_remark_label ? $data->answer_remark_label : 'Remark - ' ?></strong> <?= $data->answer_remark ?><br>
                            <?php } ?>
                            <!-- end@kiran -->

                            <!-- @mitesh@31032025 DisplayPrefixInBold-->

                            <!-- @mitesh@10062025#Activity_List_Image_Preview -->
                            <?php if($data->answer_json ){
                                ?>
                                <p>
                                    <?php 
                                    foreach($data->answer_json as $ans)
                                    {
                                        if($ans->fvf_main_field_type!="MultipleImage")
                                        {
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

                            <?php if (isset($dynamic_labels->submitted_by_list)) { ?>
                                <strong><?= $dynamic_labels->submitted_by_list ?></strong> <?= $data->audited_by ?> <br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->ticket_no_list)) { ?>
                                <strong><?= $dynamic_labels->ticket_no_list ?></strong> <?= $data->audit_id ?> <br>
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
                                                            onclick="event.preventDefault();event.stopPropagation();showDetails('<?= $img; ?>',true,'TTM - NC List Screen')"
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
                        </p>
                    </div>
                </div>
            </a>
        </div>
    <?php
    }
} else { ?>
    <!-- @kiran@16092025 - No record found image in task to me  -->
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
        </div> 
    </div>
    <!-- end -->
<?php } ?>