<!-- #@bhavesh@09022026#Audit Approval Table View -->
<?php if(!empty($approvals)): ?>
    <?php foreach($approvals as $data): ?>
        <tr>
            <?php if($data->approve_status == 0): // Show checkbox only for pending approvals ?>
            <td>
                <input type="checkbox" class="approval_checkbox rowCheckbox" name="approval_checkbox[]" value="<?=$data->fvf_main_audit_id?>">
            </td>
            <?php endif; ?>
            <td>
                <?php
                $statusClass = $data->approve_status == 2 ? 'rejected' : ($data->approve_status == 1 ? 'completed' : ($data->approve_status == 0 ? 'pending' : '')); // Add a default case for unexpected values
                ?>
                <a href="<?= site_url(); ?>admin/web/formviaform/approval/audit-detail/<?= $data->fvf_main_audit_id ?>?adata=<?= $data->adata ?>&screen=ttm" target="_blank">
                    <b class="<?= $statusClass ?>"><?=$data->fvf_main_form_name?></b>
                </a>
            </td>
            <td>
                <?=$data->fvf_main_audit_id?>
            </td>
            <td>
                <?=(new DateTime($data->audit_date))->format('d M Y \<\b\r\>\a\t h:i a')?>
            </td>
            <td>
                <!-- <a target="_blank" href="<?=site_url().'admin/checksheet/audit/qrcode/scanner/'.$data->fvf_main_audit_id;?>"  onclick="event.stopPropagation()"><img src="<?=$data->auditQRcode;?>" width="50px">
                </a> -->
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
                <br>
                <?php if ($data->resource_name) { ?>
                    <strong><?= $data->resource_label ?></strong> <?= $data->resource_name ?><br>
                <?php } ?>
                <?php if ($data->sku_name) { ?>
                    <strong> <?= $data->sku_label ?></strong> <?= $data->sku_name ?><br>
                <?php } ?>
                <?php if(isset($dynamic_labels->proxy_date_list)): ?>
                    <strong><?=$dynamic_labels->proxy_date_list?></strong> <?=$data->proxyDate?><br>
                <?php endif; ?>
            </td>
            <td>
                <?=$data->audited_by?>
            </td>
            <td>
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
            </td>
            <!-- <td>

            </td> -->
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
