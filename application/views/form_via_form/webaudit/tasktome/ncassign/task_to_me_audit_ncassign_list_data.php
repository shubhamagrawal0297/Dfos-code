<?php
//@kiran@09092025#ncassigntab_itc
if ($approvals) {
    foreach ($approvals as $data) { ?>
        <div class="col-md-6 mt-2 ">
            <?php
                $urlClick = site_url()."admin/web/formviaform/approval/audit-detail/{$data->fvf_main_audit_id}?adata={$data->adata}&screen=ttm";
                //@kiran@09092025#ncassigntab_itc
                if(isset($is_nc_assign_list) && $is_nc_assign_list === true){
                    $backUrl = site_url()."admin/web/formviaform/tasktome/nc-assign-audit-list";
                    $urlClick = site_url()."admin/web/formviaform/tasktome/nc-assign-audit-list/detail/{$data->fvf_main_audit_id}?adata={$data->adata}&screen=ttm&backUrl=$backUrl";
                }
                //end@kiran
            ?>
            <a href="<?=$urlClick;?>" class="card-link">
                <div class="card">
                    <?php
                    $approveStatus = '';
                    if ($data->approve_status == 0) {
                        $approveStatus = 'pending';
                    } else if ($data->approve_status == 1) {
                        $approveStatus = 'completed';
                    } else if ($data->approve_status == 2) {
                        $approveStatus = 'rejected';
                    }
                    ?>
                    <div class="card-body <?= $approveStatus; ?>">
                        <h4 class="card-title"><?= $data->fvf_main_form_name ?></h4>
                        <p class="card-text">
                            <?php if ($data->resource_name) { ?>
                                <strong><?= $data->resource_label ?></strong> <?= $data->resource_name ?><br>
                            <?php } ?>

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

                            <?php if ($data->sku_name) { ?>
                                <strong> <?= $data->sku_label ?></strong> <?= $data->sku_name ?><br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->proxy_date_list) && $data->proxyDate) { #@mitesh@04092024 
                            ?>
                                <strong><?= $dynamic_labels->proxy_date_list ?></strong> <?= $data->proxyDate ?><br>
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
                                                            onclick="event.preventDefault();event.stopPropagation();showDetails('<?= $img; ?>',true,'TTM - Audit Approval Screen')"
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
    <div class="col-md-12">
        <p>
        <h4>No record found</h4>
        </p>
    </div>
<?php } ?>