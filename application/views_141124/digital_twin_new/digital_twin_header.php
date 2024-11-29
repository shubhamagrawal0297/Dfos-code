<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<style type="text/css">
    .btn-twins{
        width: 100%;
        box-shadow: 1px 1px 5px 1px grey !important;
    }
    .btn-div{
        width: 15%;
        margin-right: 10px;
    }
    .btn-twin-header{
        display: flex;
    }
    @media only screen and (max-width: 600px) {
      .btn-twin-header {
        display: block;
      }
      .btn-div{
        width: 100%;
        margin-bottom: 10px;
      }
    }
</style>
<div class="row mb-3">
    <div class="col-md-12 btn-twin-header">
        <?php if (!in_array($user_role, array(8))) : ?>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/users" class="btn btn-twins <?=$active_twin == 'man' ? 'btn-success': 'btn-default';?> ">MAN</a>
            </div>
            <!-- <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/subusers" class="btn btn-twins <?=$active_twin == 'subusers' ? 'btn-success': 'btn-default';?> ">APP USERS</a>
            </div> -->
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/machines" class="btn btn-twins <?=$active_twin == 'machine' ? 'btn-success' : 'btn-default';?>">MACHINE</a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/materials" class="btn  btn-twins <?=$active_twin == 'material' ? 'btn-success': 'btn-default';?>">MATERIAL</a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/areas" class="btn btn-twins <?=$active_twin == 'area' ? 'btn-success': 'btn-default';?>">AREA</a>
            </div>
            <div class="btn-div" style="display: block;">
                <a href="<?=site_url();?>admin/digital-twin-new/lines" class="btn btn-twins <?=$active_twin == 'line' ? 'btn-success': 'btn-default';?>">LINE</a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/shift" class="btn btn-twins <?=$active_twin == 'shift' ? 'btn-success': 'btn-default';?>">SHIFT</a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/sap" class="btn btn-twins <?=$active_twin == 'sap' ? 'btn-success': 'btn-default';?>">SAP</a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/bot" class="btn btn-twins <?=$active_twin == 'bot' ? 'btn-success': 'btn-default';?>">BOT</a>
            </div>
        <?php else : ?>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/machines" class="btn btn-twins <?=$active_twin == 'machine' ? 'btn-success' : 'btn-default';?>">MACHINE</a>
            </div>
        <?php endif; ?>
    </div>
</div>