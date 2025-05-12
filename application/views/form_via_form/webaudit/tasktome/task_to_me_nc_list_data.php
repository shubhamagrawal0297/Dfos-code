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

                            <?php if ($data->answer && false) { //nl2br added for new line @mitesh@25032025 ?>
                                <strong><?= $dynamic_labels->app_answer ?></strong> <?= nl2br($data->answer) ?><br>
                            <?php } ?>

                            <!-- @mitesh@31032025 DisplayPrefixInBold-->
                            <?php if($data->answer_json ){
                                ?>
                                <p>
                                    <?php 
                                    foreach($data->answer_json as $ans)
                                    {
                                        ?>
                                        <b><?=$ans->question_prefix?$ans->question_prefix:$dynamic_labels->app_answer?></b> <?=nl2br($ans->answer)?><br>
                                        <?php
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
                        </p>
                    </div>
                </div>
            </a>
        </div>
    <?php
    }
} else { ?>
    <div class="col-md-12">
        <p>
        <h4>No record found</h4>
        </p>
    </div>
<?php } ?>