<?php 
    foreach ($req_data as $key => $value) { ?>
        <div class="questions-name">
            <a href="<?=$value['url'];?>" <?=$value['is_tblank'];?> style="text-decoration: none;">
                <div class="question">
                    <img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" />
                    <span class="<?=(($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1))? 'form-name':'full-name'?>"><strong title="<?=$value['fvf_main_form_name'];?>"><?=$value['fvf_main_form_name'];?></strong>
                    </span>
                    <?php if($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1):?>
                        <span style="float:right;padding-top: 0.7rem">
                            <strong class="last-submit-date">Last Submitted On :</strong> <span style="color:#45464E"><?=date("d/m/Y, h:i A",strtotime($value['last_audited_date']));?></span>
                        </span>
                    <?php endif;?>
                </div>
            </a>
        </div>
    <?php } ?>