<?php 
    foreach ($req_data as $key => $value) { ?>
        <div class="questions-name">
            <a href="<?=$value['url'];?>" <?=$value['is_tblank'];?> style="text-decoration: none;">
                <div class="question">
                    <img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" />
                    <span class="<?=(($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1))? 'form-name':'full-name'?>"><strong title="<?=$value['fvf_main_form_name'];?>"><?=$value['fvf_main_form_name'];?></strong>
                    </span>
                    <?php if(
                        (isset($value['workflow_approve_status']) && $value['workflow_approve_status'] == 15)
                        || ($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1)
                    ): ?>
                        <span class="form-meta-right">
                            <?php if($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1): ?>
                                <span class="last-submit-wrap">
                                    <strong class="last-submit-date">Last Submitted On :</strong> <span style="color:#45464E"><?=date("d/m/Y, h:i A",strtotime($value['last_audited_date']));?></span>
                                </span>
                            <?php endif; ?>
                            <?php if(isset($value['workflow_approve_status']) && $value['workflow_approve_status'] == 15): ?>
                                <span class="form-uat-badge"><?= htmlspecialchars($value['uat_status_text'] ?? 'Under UAT'); ?></span>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                </div>
            </a>
        </div>
    <?php } ?>
