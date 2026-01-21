<?php 
    foreach ($req_data as $key => $value) { ?>
        <div class="questions-name">
            <a href="<?=$value['url'];?>" <?=$value['is_tblank'];?> style="text-decoration: none;">
                <div class="question">
                    <img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" />
                    <span><strong><?=$value['fvf_main_form_name'];?></strong></span>
                </div>
            </a>
        </div>
    <?php } ?>