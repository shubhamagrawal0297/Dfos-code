<!-- @mitesh@09012026#secondaryformtabularview -->
<?php if(!empty($secondary_form_list)): ?>
    <?php foreach($secondary_form_list as $data): 
        ?>
        <tr style='<?= ($data->process_cate_auditcolor != "" ? "background-color:$data->process_cate_auditcolor;" : "") ?>'>
            <td>
                <?php 
                $statusClass = (isset($filter_status) && $filter_status && $filter_status == 2) ? 'completed' : (($data->process_cate_auditcolor == '' ? 'pending' : '')); 
                ?>
                <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/secondary-form-detail?audit_id=<?= $data->fvf_main_audit_id ?>&form_id=<?= $data->fvf_main_form_id ?>&filter_status=<?= $filter_status ?>">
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

                <?php if(isset($dynamic_labels->tag_serial_id_list) && isset($data->tag_serial_id) && $data->tag_serial_id): ?>
                    <br><strong><?=$dynamic_labels->tag_serial_id_list?></strong> <?=$data->tag_serial_id?>
                <?php endif; ?>

                <?php if($data->resource_label && $data->resource_name): ?>
                    <strong><?=$data->resource_label?></strong> <?=$data->resource_name?>
                <?php endif; ?>
                
                <?php if($data->sku_label && $data->sku_name): ?>
                    <strong><?=$data->sku_label?></strong> <?=$data->sku_name?>
                <?php endif; ?>
            </td>
            <td>
                <?=$data->audited_by?>
            </td>
            <td>
                <?php if($data->answer_json): ?>
                    <?php foreach($data->answer_json as $ans): 
                        ?>
                        <?php if($ans->fvf_main_field_type != "MultipleImage"): ?>
                            <b><?=$ans->question_prefix ? $ans->question_prefix : $dynamic_labels->app_answer?></b>
                            <?php
                            if($ans->fvf_main_field_type == "Attachment")
                            {
                                $answerString = explode(",",$ans->answer);
                                foreach($answerString as $ansStr)
                                {
                                    echo "<br>".$ansStr;
                                }
                            }
                            else
                            { 
                                echo nl2br($ans->answer);
                            }
                            ?><br>
                        <?php endif; ?>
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
                                            onclick="event.preventDefault();event.stopPropagation();showDetails('<?= $img; ?>',true,'TTM - NC List Screen')"
                                        />
                                        <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php
                            }
                        ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </td>
            <td>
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
                <div class="col-md-12 row mt-4">
                    <a href="<?=$redirectionUrl?>" class="btn btn-warning">
                        <b><?=$data->secondaryFormData->labelData->label_name?></b>
                        <?=$data->secondaryFormData->form_name ?>
                    </a>
                </div>
                <?php 
                } 
                ?>
                <!-- end@kiran@07012026#ttmsecondarytabformbutton -->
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