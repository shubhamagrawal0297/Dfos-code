<?php
if ($secondary_form_list) {
    foreach ($secondary_form_list as $data) {
?>
        <div class="col-md-6 mt-2">
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/secondary-form-detail?audit_id=<?= $data->fvf_main_audit_id ?>&form_id=<?= $data->fvf_main_form_id ?>&filter_status=<?= $filter_status ?>" class="card-link">
                <div class="card">
                    <div class="card-body <?= (isset($filter_status) && $filter_status && $filter_status == 2) ? 'completed' : (($data->process_cate_auditcolor == '' ? 'pending' : '')) ?>" style='<?= ($data->process_cate_auditcolor != "" ? "background-color:$data->process_cate_auditcolor;" : "") ?>'>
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

                            <!-- @mitesh@31032025 DisplayPrefixInBold-->
                            <?php if($data->answer_json){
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
                                <strong><?= $dynamic_labels->audit_date_list ?></strong> <?= (new DateTime($data->created_at))->format('d F Y \a\t h:i a') ?>
                            <?php } ?>

                            <?php if($data->answer_json ){
                                ?>
                                    <?php 
                                    foreach($data->answer_json as $ans)
                                    {
                                        ?>
                                        <?php
                                        if($ans->fvf_main_field_type=="MultipleImage")
                                        {   //@mitesh@10062025#Activity_List_Image_Preview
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
                                                            onclick="event.preventDefault();event.stopPropagation();showDetails('<?= $img; ?>',true,'TTM - Seconday Form List Screen')"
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
                                ?>
                                <?php
                                ?>
                            <?php } ?>

                            <!-- //@kiran@07012026#ttmsecondarytabformbutton -->
                            <?php
                                if (isset($data->secondaryFormData) && $data->secondaryFormData) { 
                                    if($data->secondaryFormData->is_section_wise_audit == 1 && $data->secondaryFormData->is_section_show == 1){
                                        $redirectionUrl = site_url() . "admin/web/formviaform/main/section/" . $data->secondaryFormData->form_id . "?linked_mainaudit_id=" . $data->fvf_main_audit_id . "&redirect=tasktome_secondary&is_detailbtn_form=1&backbtn=" . base64_encode(site_url(). 'admin/web/formviaform/tasktome/secondary-form-list' . '?' . $_SERVER['QUERY_STRING']);
                                    }else{
                                        $redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $data->secondaryFormData->form_id . "?linked_mainaudit_id=" . $data->fvf_main_audit_id . "&is_detailbtn_form=1&backbtn=" . base64_encode(site_url(). 'admin/web/formviaform/tasktome/secondary-form-list' . '?' . $_SERVER['QUERY_STRING']);
                                        if($data->secondaryFormData->fvf_section_id){
                                            $redirectionUrl .= "&fvf_section_id=" . $data->secondaryFormData->fvf_section_id;
                                        }
                                    }
                                    //@kiran@16012026#sectionwiseusersecondaryform
                                    if($data->secondaryFormData->fvf_main_audit_id){
                                        $redirectionUrl .= "&fvf_main_audit_id=" . $data->secondaryFormData->fvf_main_audit_id;
                                    }
                                    //end@kiran@16012026#sectionwiseusersecondaryform
                            ?>
                                <?php 
                                if($data->secondaryFormData->open_url_status == 0) {
                                ?>
                                <div class="col-md-12 row mt-2">
                                    <a href="<?=$redirectionUrl?>" class="btn btn-warning">
                                        <b><?=$data->secondaryFormData->labelData->label_name?></b>
                                        <?=$data->secondaryFormData->form_name ?>
                                    </a>
                                </div>
                                <?php } ?>
                            <?php } ?>
                            <!-- end@kiran@07012026#ttmsecondarytabformbutton -->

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