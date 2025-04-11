<?php foreach ($nc_list as $data) { ?>
    <div class="col-md-6 mt-2 ">
        <?php
        $redirectUrl = site_url().'admin/web/formviaform/tasktome/nc-approval-detail?audit_id='.$data->audit_id.'&nc_id='.$data->answer_id.'&nc_audit_id='.$data->audit_id; 
        // $redirectUrl = site_url().'admin/web/formviaform/tasktome/nc-detail?audit_id='.$data->audit_id.'&nc_id='.$data->answer_id.'&nc_audit_id='.$data->audit_id;
        // if(isset($data->is_closureform_pending) && $data->is_closureform_pending == 1) //@mitesh@24062024-redirect to closure form question listing page
        // {
        //     $redirectUrl = site_url().'admin/web/formviaform/main/formfields/'.$data->nc_form_id.'?nc_id='.$data->answer_id.'&redirect=tasktome_nc&reference_screen_name=ttmnclist&nc_audit_id='.$data->audit_id;
        // }
        ?>

        <!-- <a href="<?php if($data->is_remark_checked=='1' || $data->is_remark_checked=='0'){ echo $redirectUrl; } else{echo "javascript:void(0)"; } ?>" class="card-link"> -->
            <a href="<?php echo $redirectUrl; ?>" class="card-link">
            <div class="card">
                <!-- <div class="card-body <?= ($data->process_cate_auditcolor == '' ? ($data->is_remark_checked == '3' ? 'disable' : ($data->is_remark_checked == '2' ? 'completed' : 'pending')) : '') ?>" style='<?= ($data->process_cate_auditcolor != "" ? "background-color:$data->process_cate_auditcolor;" : "") ?>'> -->
                <div class="card-body <?= ($data->process_cate_auditcolor == '' ? 
        ($data->is_remark_checked == '3' ? 'disable' : 
            ($data->is_remark_checked == '1' ? 'sentForApproval' : 
                ($data->is_remark_checked == '2' ? 'completed' : 'pending'))) 
        : '') ?>" 
    style='<?= ($data->process_cate_auditcolor != "" ? 
        "background-color:$data->process_cate_auditcolor;" : "") ?>'>
                    <h4 class="card-title"><?= $data->form_name ?></h4>
                    <p class="card-text">
                        <?php if ($data->resource_name !== NULL && $data->resource_name !== '') { ?>
                            <strong><?= $data->resource_label ?></strong> <?= $data->resource_name ?><br>
                        <?php } ?>
                        <?php if ($data->sku_name !== NULL && $data->sku_name !== '') { ?>
                            <strong><?= $data->sku_label ?></strong> <?= $data->sku_name ?><br>
                        <?php } ?>

                        <strong><?= $dynamic_labels->app_question ?></strong> <?= $data->question_name ?><br>
                        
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
<?php } ?>

<!-- @kiran@26042024#norecordmsgnewui -->
<?php if (empty($nc_list)) : ?>
    <div class="col-md-12">
        <p>
        <h4>No record found</h4>
        </p>
    </div>
<?php endif; ?>