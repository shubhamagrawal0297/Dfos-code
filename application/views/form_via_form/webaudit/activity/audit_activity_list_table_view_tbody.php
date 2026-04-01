<!-- #@mitesh@07102025#ActivityScreenTableView -->
<?php if(!empty($activity_list)): ?>
    <?php foreach($activity_list as $data): ?>
        
        <tr style='<?=($data->process_cate_auditcolor != ""? "background-color:$data->process_cate_auditcolor;":"")?>'>
            <td>
                <?php
                $statusClass = $data->process_cate_auditcolor == '' 
                    ? ($data->audit_workflow_status == '2' ? 'completed' : 'pending') 
                    : '';
                ?>
                <a href="<?=$activity_type == 2 ? site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id : site_url()."admin/web/formviaform/main/auditedform/list/detail/".$data->fvf_main_audit_id;?>?view=tabular" target="_blank">
                    <b class="<?= $statusClass ?>"><?=$data->fvf_main_form_name?></b>
                </a>
            </td>
            <td>
                <?=$data->fvf_main_audit_id?>
            </td>
            <td>
                <?=(new DateTime($data->created_at))->format('d M Y \<\b\r\>\a\t h:i a')?>
            </td>
            <td>
                <a target="_blank" href="<?=site_url().'admin/checksheet/audit/qrcode/scanner/'.$data->fvf_main_audit_id;?>"  onclick="event.stopPropagation()"><img src="<?=$data->auditQRcode;?>" width="50px">
                </a>
                <br>
                <?php if(isset($dynamic_labels->proxy_date_list)): ?>
                    <strong><?=$dynamic_labels->proxy_date_list?></strong> <?=$data->proxyDate?><br>
                <?php endif; ?>

                <?php if(isset($dynamic_labels->submission_duration_list)): ?>
                    <strong><?=$dynamic_labels->submission_duration_list?></strong> <?=$data->audit_duration?> <br>
                <?php endif; ?>

                <?php if(isset($dynamic_labels->tag_serial_id_list) && isset($data->tag_serial_id) && $data->tag_serial_id): ?>
                    <br><strong><?=$dynamic_labels->tag_serial_id_list?></strong> <?=$data->tag_serial_id?>
                <?php endif; ?>

                <?php if($data->resource_label && $data->resource_name): ?>
                    <strong><?=$data->resource_label?></strong> <?=$data->resource_name?>
                <?php endif; ?>
            </td>
            <td>
                <?=$data->audited_by?>
            </td>
            <td>
                <!-- @mitesh@31032025 DisplayPrefixInBold-->
                <?php if($data->answer_json ){
                    ?>
                        <?php 
                       
                        foreach($data->answer_json as $ans)
                        {
                            ?>
                            
                            <!-- @Nilesh@12032026##- question-answer added in tabular view in activity screen  -->
                            <?php
                                if($ans->fvf_main_field_type != "MultipleImage")
                                {  
                                ?>
                                    <b><?=$ans->question_prefix?$ans->question_prefix:$dynamic_labels->app_answer?></b>
                                    <?=nl2br($ans->answer)?><br>
                                <?php
                                }
                              
                            ?>
                            <!-- @end@Nilesh -->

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
                                                style="border-radius:4px;cursor:pointer"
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
            </td>
            <td class="text-center">
                <a title="View Details" class="btn btn-sm btn-primary" href="<?=$activity_type == 2 ? site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id : site_url()."admin/web/formviaform/main/auditedform/list/detail/".$data->fvf_main_audit_id;?>?view=tabular" target="_blank">
                    <i class="fa fa-eye"></i>
                </a>
                <?php if($activity_type == 2): ?>
                    <a title="Delete Draft" href="javascript:void(0)" title="Delete Draft" class="btn btn-sm btn-danger delete-draft-btn" data-audit-id="<?=$data->fvf_main_audit_id?>">
                        <i class="fa fa-trash"></i>
                    </a>
                <?php elseif($activity_type == 1 || $activity_type == 3): ?>
                    <?php if($data->is_clone_icon == 1): ?>
                        <a title="Clone Audit" target="_blank" href="<?=site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id."?fvf_main_audit_id=".$data->fvf_main_audit_id."&view=tabular&is_clone_icon=1&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-copy"></i>
                        </a>
                    <?php endif; ?>

                    <?php if($data->enable_audit_resubmission == 1): ?>
                        <a title="Re-Submit Audit" target="_blank" href="<?=site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id."?fvf_main_audit_id=".$data->fvf_main_audit_id."&view=tabular&is_clone_icon=1&is_resubmit_icon=1&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-repeat"></i>
                        </a>
                    <?php endif; ?>

                    <?php if($data->enable_edit_auditing == 1): ?>
                        <a title="Edit Audit" target="_blank" href="<?=site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id."?is_audit_edit=1&view=tabular";?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-edit"></i>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="10">
            <div class="col-md-12">
                <div class="no-record-div">
                    <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
                </div> 
            </div>
        </td>
    </tr>
<?php endif; ?>
