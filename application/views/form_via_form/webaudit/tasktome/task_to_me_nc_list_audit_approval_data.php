<?php
if ($nc_list) {
    foreach ($nc_list as $data) { ?>
        <div class="col-md-6 mt-2 ">
            <!-- <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-audit-list-detail/<?= $data->audit_id ?>" class="card-link"> -->
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-audit-approval-list-detail/<?= $data->audit_id ?>?screen=tabular_view" class="card-link">
                <div class="card">
                    <div class="card-body <?= (isset($_GET['filter_status']) && $_GET['filter_status'] && $_GET['filter_status'] == 2) ? 'completed' : ($data->process_cate_auditcolor == '' ? ($data->task_status == '3' ? 'disable' : ($data->task_status == '2' ? 'completed' : 'pending')) : '') ?>" style='<?= ($data->process_cate_auditcolor != "" ? "background-color:$data->process_cate_auditcolor;" : "") ?>'>
                        <h4 class="card-title"><?= $data->form_name ?></h4>
                        <p class="card-text">
                            <?php
                            if ($data->resource_name) { ?>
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

                            <?php if (isset($dynamic_labels->ticket_no_list)) { ?>
                                <strong><?= $dynamic_labels->ticket_no_list ?></strong> <?= $data->fvf_main_audit_id ?> <br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->submitted_by_list)) { ?>
                                <strong><?= $dynamic_labels->submitted_by_list ?></strong> <?= $data->audited_by ?> <br>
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
} else {
    ?>
    <!-- @kiran@16092025 - No record found image in task to me  -->
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
        </div> 
    </div>
    <!-- end -->
<?php
}
?>