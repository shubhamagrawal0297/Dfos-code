<?php
//@kiran@25062024#ncapprovalweb 
if ($ncApprovals) {
    foreach ($ncApprovals as $data) {
?>
        <div class="col-md-6 mt-2 ">
            <?php
            $redirectUrl = site_url() . 'admin/web/formviaform/tasktome/nc-approval-detail?audit_id=' . $data->fvf_main_audit_id . "&nc_id=" . $data->fvf_main_ans_id;
            ?>
            <a href="<?= $redirectUrl; ?>" class="card-link">
                <div class="card">
                    <!-- <div class="card-body <?= ($data->process_cate_auditcolor == '' ? ($data->nc_approve_status == '1' ? 'completed' : ($data->nc_approve_status == '2' ? 'rejected' : 'pending')) : '') ?>" style='<?= ($data->process_cate_auditcolor != "" ? "background-color:$data->process_cate_auditcolor;" : "") ?>'> --> <!-- @gunjan@07102024 - code commented by gunjan -->
                <!-- @gunjan@07102024 - Show red bar in case of audit reject by is_remark _checked column -->
                <div class="card-body 
                <?= 
                // First, check if $data->process_cate_auditcolor is empty
                ($data->process_cate_auditcolor == '' 
                    // Then check if $data->is_remark_checked == 3, set it to 'rejected'
                    ? ($data->is_remark_checked == '3' 
                        ? 'rejected' 
                        // Otherwise, check $data->nc_approve_status for completed/pending/rejected statuses
                        : ($data->nc_approve_status == '1' 
                            ? 'completed' 
                            : ($data->nc_approve_status == '2' 
                                ? 'rejected' 
                                : 'pending'
                            )
                        )
                    ) 
                    // No action when $data->process_cate_auditcolor is not empty
                    : ''
                ) 
                ?>" style='<?= 
                    // If $data->process_cate_auditcolor is not empty, apply the background color
                    ($data->process_cate_auditcolor != "" 
                        ? "background-color:$data->process_cate_auditcolor;" 
                        : ""
                    ) 
                ?>'>
                <!--@end -->
                        <h4 class="card-title"><?= $data->fvf_main_form_name ?></h4>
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
                                <strong><?= $dynamic_labels->app_question ?></strong> <?= $data->fvf_main_field_name ?><br>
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
                                <strong><?= $dynamic_labels->ticket_no_list ?></strong> <?= $data->fvf_main_audit_id ?> <br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->audit_date_list)) { ?>
                                <strong><?= $dynamic_labels->audit_date_list ?></strong> <?= (new DateTime($data->created_at))->format('d F Y \a\t h:i a') ?>
                            <?php } ?>
                        </p>
                    </div>
                </div>
            </a>
        </div>
    <?php }
} else { ?>
    <!-- @kiran@16092025 - No record found image in task to me  -->
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
        </div> 
    </div>
    <!-- end -->
<?php } ?>