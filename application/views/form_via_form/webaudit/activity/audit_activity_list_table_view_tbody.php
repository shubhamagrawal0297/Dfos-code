<!-- #@mitesh@07102025#ActivityScreenTableView -->
<?php if(!empty($activity_list)): ?>
    <?php foreach($activity_list as $data): ?>
        
        <?php
            $rowCustomClasses = [];
            $rowCustomStyle = '';
            if ($data->process_cate_auditcolor != '') {
                $rowCustomClasses[] = 'row-custom-color';
                $processCateTone = activity_process_cate_tone($data->process_cate_auditcolor);
                if ($processCateTone === 'pass') {
                    $rowCustomClasses[] = 'row-cate-pass';
                } elseif ($processCateTone === 'fail') {
                    $rowCustomClasses[] = 'row-cate-fail';
                }
                $rowCustomStyle = 'style="--row-accent-color:' . htmlspecialchars($data->process_cate_auditcolor, ENT_QUOTES, 'UTF-8') . ';"';
            }
        ?>
        <tr class="<?=implode(' ', $rowCustomClasses)?>" <?=$rowCustomStyle?>>
            <td class="td-form-name">
                <?php
                $statusClass = $data->process_cate_auditcolor == '' 
                    ? ($data->audit_workflow_status == '2' ? 'completed' : 'pending') 
                    : '';
                //@mitesh@21092026#ShowUiNumberInActivity
                $activityFormDisplayName = activity_form_display_name($data->fvf_main_form_name, $data);
                ?>
                <a href="<?=$activity_type == 2 ? site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id : site_url()."admin/web/formviaform/main/auditedform/list/detail/".$data->fvf_main_audit_id;?>?view=tabular" target="_blank" rel="noopener noreferrer" title="<?=htmlspecialchars($activityFormDisplayName, ENT_QUOTES, 'UTF-8')?>">
                    <span class="tbl-form-name-text"><b class="<?= $statusClass ?>"><?=htmlspecialchars($activityFormDisplayName, ENT_QUOTES, 'UTF-8')?></b></span>
                </a>
            </td>
            <td class="td-status">
                <?php $isWorkflowCompleted = (string) $data->audit_workflow_status === '2'; ?>
                <span class="tbl-status-badge <?= $isWorkflowCompleted ? 'badge-completed' : 'badge-pending' ?>">
                    <span class="tbl-status-dot"></span>
                    <?= $isWorkflowCompleted ? 'Completed' : 'Pending' ?>
                </span>
            </td>
            <td>
                <?=$data->fvf_main_audit_id?>
            </td>
            <td>
                <?=(new DateTime($data->created_at))->format('d M Y \<\b\r\>\a\t h:i a')?>
            </td>
            <td class="td-audit-details">
                <div class="tbl-cell-stack">
                    <?php if(!empty($data->auditQRcode)): ?>
                        <a target="_blank" rel="noopener noreferrer" href="<?=site_url().'admin/checksheet/audit/qrcode/scanner/'.$data->fvf_main_audit_id;?>" class="tbl-qr-link" onclick="event.stopPropagation()">
                            <img src="<?=$data->auditQRcode;?>" width="50" height="50" alt="QR Code" class="tbl-qr-img" style="border-radius:4px;display:block;" onerror="this.parentElement.remove();">
                        </a>
                    <?php endif; ?>
                    <div class="tbl-meta-stack">
                        <?php if(isset($dynamic_labels->submission_duration_list)): ?>
                            <div class="tbl-meta-item">
                                <span class="meta-label"><?=$dynamic_labels->submission_duration_list?></span>
                                <span class="meta-value mono"><?=$data->audit_duration?></span>
                            </div>
                        <?php endif; ?>

                        <?php if(isset($dynamic_labels->proxy_date_list)): ?>
                            <div class="tbl-meta-item">
                                <span class="meta-label"><?=$dynamic_labels->proxy_date_list?></span>
                                <span class="meta-value"><?=$data->proxyDate?></span>
                            </div>
                        <?php endif; ?>

                        <?php if(isset($dynamic_labels->tag_serial_id_list) && isset($data->tag_serial_id) && $data->tag_serial_id): ?>
                            <div class="tbl-meta-item">
                                <span class="meta-label"><?=$dynamic_labels->tag_serial_id_list?></span>
                                <span class="meta-value"><?=$data->tag_serial_id?></span>
                            </div>
                        <?php endif; ?>

                        <?php if($data->resource_label && $data->resource_name): ?>
                            <div class="tbl-meta-item">
                                <span class="meta-label"><?=$data->resource_label?></span>
                                <span class="meta-value"><?=$data->resource_name?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </td>
            <td class="td-submitted-by">
                <?=$data->audited_by?>
            </td>
            <td class="td-answer-col">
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
                                    <div class="tbl-meta-item tbl-meta-item--answer">
                                        <span class="meta-label"><?=$ans->question_prefix?$ans->question_prefix:$dynamic_labels->app_answer?></span>
                                        <span class="meta-value"><pre><?=nl2br($ans->answer)?></pre></span>
                                    </div>
                                <?php
                                }
                              
                            ?>
                            <!-- @end@Nilesh -->

                            <?php
                            if($ans->fvf_main_field_type=="MultipleImage")
                            {   //@mitesh@10062025#Activity_List_Image_Preview
                                $images = explode(",",$ans->answer);
                                ?>
                                <div class="tbl-meta-item tbl-meta-item--answer">
                                    <span class="meta-label"><?=$ans->question_prefix?$ans->question_prefix:$dynamic_labels->app_answer?></span>
                                    <div class="tbl-image-row">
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
            <td class="text-center td-actions">
                <div class="tbl-action-group">
                <a title="<?=($activity_type == 2) ? 'Open Draft' : 'View Details'?>" class="btn btn-sm btn-primary" href="<?=$activity_type == 2 ? site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id : site_url()."admin/web/formviaform/main/auditedform/list/detail/".$data->fvf_main_audit_id;?>?view=tabular" target="_blank" rel="noopener noreferrer">
                    <i class="fa fa-eye"></i>
                </a>
                <?php if($activity_type == 2): ?>
                    <a title="Delete Draft" href="javascript:void(0)" title="Delete Draft" class="btn btn-sm btn-danger delete-draft-btn" data-audit-id="<?=$data->fvf_main_audit_id?>">
                        <i class="fa fa-trash"></i>
                    </a>
                <?php elseif($activity_type == 1 || $activity_type == 3): ?>
                    <?php if($data->is_clone_icon == 1): ?>
                        <a title="Clone Audit" target="_blank" rel="noopener noreferrer" href="<?=site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id."?fvf_main_audit_id=".$data->fvf_main_audit_id."&view=tabular&is_clone_icon=1&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-copy"></i>
                        </a>
                    <?php endif; ?>

                    <?php if($data->enable_audit_resubmission == 1): ?>
                        <a title="Re-Submit Audit" target="_blank" rel="noopener noreferrer" href="<?=site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id."?fvf_main_audit_id=".$data->fvf_main_audit_id."&view=tabular&is_clone_icon=1&is_resubmit_icon=1&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-repeat"></i>
                        </a>
                    <?php endif; ?>

                    <?php if($data->enable_edit_auditing == 1): ?>
                        <?php //@mitesh@17062026#AuditEditLoadPreviousAnswers - Changed: use section-wise Edit URL (formlist rules) instead of always draft/section/list so previous answers load correctly ?>
                        <a title="Edit Audit" target="_blank" rel="noopener noreferrer" href="<?=activity_audit_edit_url($data, 'view=tabular');?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-edit"></i>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="10">
            <div class="activity-empty-state no-record-div">
                <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" alt="No records found" />
            </div>
        </td>
    </tr>
<?php endif; ?>
