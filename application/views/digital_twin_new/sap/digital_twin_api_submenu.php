<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<div class="row mb-0 p-4 bg-white ml-0 mr-0" style="margin-top: 20px;">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <div class="btn-div">
            <a href="<?=site_url();?>admin/digital-twin-new/sap" class="btn btn-twins <?=$active_twin == 'sap' ? 'btn-success': 'btn-default';?> ">
                SAP
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url()?>admin/digital-twin-new/bot" class="btn btn-twins <?=$active_twin == 'bot' ? 'btn-success' : 'btn-default';?>">
                BOT
            </a>
        </div>
    </div>
</div>