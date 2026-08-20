<!-- #@bhavesh@09022026#Audit Approval Table View -->
<?php if(!empty($approvals)): ?>
    <?php foreach($approvals as $data): ?>
        <tr>
            <?php if($data->approve_status == 0): // Show checkbox only for pending approvals ?>
            <td class="td-checkbox-col">
                <input type="checkbox" class="approval_checkbox rowCheckbox" name="approval_checkbox[]" value="<?=$data->fvf_main_audit_id?>">
            </td>
            <?php endif; ?>
            <td class="td-form-name">
                <?php
                $statusClass = $data->approve_status == 2 ? 'rejected' : ($data->approve_status == 1 ? 'completed' : ($data->approve_status == 0 ? 'pending' : ''));
                ?>
                <a href="<?= site_url(); ?>admin/web/formviaform/approval/audit-detail/<?= $data->fvf_main_audit_id ?>?adata=<?= $data->adata ?>&screen=ttm" target="_blank" rel="noopener noreferrer" title="<?= htmlspecialchars($data->fvf_main_form_name, ENT_QUOTES, 'UTF-8') ?>">
                    <span class="tbl-form-name-text"><b class="<?= $statusClass ?>"><?=$data->fvf_main_form_name?></b></span>
                </a>
            </td>
            <td>
                <?=$data->fvf_main_audit_id?>
            </td>
            <td>
                <?=(new DateTime($data->audit_date))->format('d M Y \<\b\r\>\a\t h:i a')?>
            </td>
            <td class="td-audit-details">
                <div class="tbl-meta-stack">
                    <?php if ($data->resource_label && $data->resource_name): ?>
                        <div class="tbl-meta-item">
                            <span class="meta-label"><?= $data->resource_label ?></span>
                            <span class="meta-value"><?= $data->resource_name ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($data->sku_label && $data->sku_name): ?>
                        <div class="tbl-meta-item">
                            <span class="meta-label"><?= $data->sku_label ?></span>
                            <span class="meta-value"><?= $data->sku_name ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($dynamic_labels->proxy_date_list) && isset($data->proxyDate) && trim((string) $data->proxyDate) !== ''): ?>
                        <div class="tbl-meta-item">
                            <span class="meta-label"><?= $dynamic_labels->proxy_date_list ?></span>
                            <span class="meta-value"><?= $data->proxyDate ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </td>
            <td class="td-submitted-by">
                <?=$data->audited_by?>
            </td>
            <td class="td-answer-col">
                <?php 
                if($data->answer_json ){
                ?>
                    <?php 
                    foreach($data->answer_json as $ans)
                    {
                        if($ans->fvf_main_field_type!="MultipleImage")
                        {
                            ?>
                            <b><?=$ans->question_prefix?$ans->question_prefix:$dynamic_labels->app_answer?></b> <?=nl2br($ans->answer)?><br>
                            <?php
                        }

                        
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
                }  else {
                    echo 'No data to show';
                }?>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="7">
            <div class="col-md-12">
                <div class="no-record-div">
                    <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
                </div> 
            </div>
        </td>
    </tr>
<?php endif; ?>
