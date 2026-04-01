<?php foreach($activity_list as $data)
{ 
    if($activity_type == 2)
    { //Draft Audit
        $url = site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id;
    }
    else
    {
        $url = site_url()."admin/web/formviaform/main/auditedform/list/detail/".$data->fvf_main_audit_id;
    }
?>
<div class="col-md-6 mt-2 ">
    <div onclick="window.open('<?=$url?>','_blank')" class="card-link">
    <!-- <div onclick="window.location.href = '<?=$url?>'" class="card-link"> -->
        <div class="card">
            <div class="card-body <?=($data->process_cate_auditcolor == ''? ($data->audit_workflow_status == '2'? 'completed':'pending'):'')?>" style='<?=($data->process_cate_auditcolor != ""? "background-color:$data->process_cate_auditcolor;":"")?>'>
            <div style="float: right;display: inline-grid;">
                <?php if(isset($dynamic_labels->audit_qr_list)): ?>
                    <!-- <a target="_blank" href="<?=$data->auditQRcode;?>"  onclick="event.stopPropagation()"><img src="<?=$data->auditQRcode;?>" width="100px" style="float:right" ></a> -->
                    <a target="_blank" href="<?=site_url().'admin/checksheet/audit/qrcode/scanner/'.$data->fvf_main_audit_id;?>"  onclick="event.stopPropagation()"><img src="<?=$data->auditQRcode;?>" width="100px" style="float:right" ></a>
                <?php endif;?>
                <?php if($data->is_total_score == 1){ ?>
                    <span style="float:right;">Total Score: <?=$data->actual_max_score?></span>
                <?php } ?>
            </div>
                <?php if($data->is_clone_icon == '1' && $activity_type != 2){ ?>
                <!-- //@kiran@29042024-clone icon removed from here and js in bottom
                    <a href="<?=site_url()?>admin/web/formviaform/main/audit-clone/<?=$data->fvf_main_audit_id?>/<?=$data->fvf_main_form_id?>" onclick="if (!confirm('Are you sure want to clone?')) { event.stopPropagation(); return false; } else { event.stopPropagation();}" class="btn btn-light-primary font-weight-bold float-right">
                    <i class="fa fa-clone" style="cursor:pointer;font-size: 20px;"></i>
                </a> -->
                <?php } ?>
                <h4 class="card-title"><?=$data->fvf_main_form_name?></h4>
                <p class="card-text">
                    <?php if($data->resource_label && $data->resource_name){ ?>
                        <strong><?=$data->resource_label?></strong> <?=$data->resource_name?> <br>
                    <?php } ?>

                    <!-- @mitesh@31032025 DisplayPrefixInBold-->
                    <?php if($data->answer_json ){
                        ?>
                        <p>
                            <?php 
                            foreach($data->answer_json as $ans)
                            {
                                ?>
                                <?php
                                if($ans->fvf_main_field_type!="MultipleImage")
                                {   //@mitesh@10062025#Activity_List_Image_Preview
                                ?>
                                    <b><?=$ans->question_prefix?$ans->question_prefix:$dynamic_labels->app_answer?></b>
                                    <?=nl2br($ans->answer)?><br>
                                <?php
                                }
                            }
                        ?>
                        </p>
                        <?php
                        ?>
                    <?php } ?>

                    <?php if(isset($dynamic_labels->proxy_date_list)){ ?>
                        <strong><?=$dynamic_labels->proxy_date_list?></strong> <?=$data->proxyDate?><br>
                    <?php } ?>

                    <?php if(isset($dynamic_labels->submission_duration_list)){ ?>
                        <strong><?=$dynamic_labels->submission_duration_list?></strong> <?=$data->audit_duration?> <br>
                    <?php } ?>

                    <?php if(isset($dynamic_labels->submitted_by_list)){ ?>
                        <strong><?=$dynamic_labels->submitted_by_list?></strong> <?=$data->audited_by?> <br>
                    <?php } ?>

                    <?php if(isset($dynamic_labels->ticket_no_list)){ ?>
                        <strong><?=$dynamic_labels->ticket_no_list?></strong> <?=$data->fvf_main_audit_id?>
                    <?php } ?>

                    <?php if(isset($dynamic_labels->tag_serial_id_list) && isset($data->tag_serial_id) && $data->tag_serial_id){ ?>
                    <br><strong><?=$dynamic_labels->tag_serial_id_list?></strong> <?=$data->tag_serial_id?>
                    <?php } ?>

                    <?php if(isset($dynamic_labels->audit_date_list)){ ?>
                    <br><strong><?=$dynamic_labels->audit_date_list?></strong> <?=(new DateTime($data->created_at))->format('d F Y \a\t h:i a')?>
                    <?php } ?>

                    <!-- @mitesh@31032025 DisplayPrefixInBold-->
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
                                                    onclick="event.stopPropagation();showDetails('<?= $img; ?>',true,'Activity Screen')"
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

                    <div class="mt-2">
                        <?php if(($activity_type == 1 || $activity_type == 3) && $data->is_clone_icon == 1){ //Audited audit List - Show clone icon if assigned to checksheet ?>
                        <br>
                        <?php
                        $redirectionUrl = site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id."?fvf_main_audit_id=".$data->fvf_main_audit_id."&is_clone_icon=1&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                        set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
                        ?>
                        <a href="<?=$redirectionUrl?>" title="Clone Audit" class="btn btn-sm btn-primary clone-icon-btn" onclick="event.stopPropagation();">
                            <i class="fa fa-copy"></i>
                        </a>
                        <?php } elseif($activity_type == 2){ //Draft Audit List - Show Delete Draft icon ?>
                        <br>
                        <a href="javascript:void(0)" title="Delete Draft" class="btn btn-sm btn-danger delete-draft-btn" data-audit-id="<?=$data->fvf_main_audit_id?>"><i class="fa fa-trash"></i></a>
                        <?php } ?>

                        <?php //@kiran@06062025#allowauditresubmit - 386658
                        if($data->enable_audit_resubmission == 1):
                            $resubmitUrl = site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id."?fvf_main_audit_id=".$data->fvf_main_audit_id."&is_clone_icon=1&is_resubmit_icon=1&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                        ?>
                            <a target="_blank" href="<?=$resubmitUrl?>" title="Re-submit Audit" class="btn btn-sm btn-primary clone-icon-btn">
                                <i class="fa fa-repeat"></i>
                                <span>Re-submit</span>
                            </a>
                        <?php endif;?>

                        <?php
                        #start@mitesh@05042025#FeatureAuditEdit
                        if(($data->enable_edit_auditing == 1) && ($activity_type == 1 || $activity_type == 3) )
                        {
                            $url = site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id."?is_audit_edit=1";
                        ?>
                            <a target="_blank" href="<?=$url?>" title="Edit Audit" class="btn btn-sm btn-primary clone-icon-btn" onclick="event.stopPropagation();">
                                <i class="fa fa-edit"></i>
                            </a>
                        <?php
                        }
                        #end@mitesh@05042025#FeatureAuditEdit
                        ?>
                    </div>
                </p>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<!-- @kiran@26042024#norecordmsgnewui -->
<?php if(empty($activity_list)):?>
    <!-- @kiran@16092025 - No record found image in task to me  -->
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
        </div> 
    </div>
    <!-- end -->
<?php endif;?>