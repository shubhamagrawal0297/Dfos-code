<?php 
    $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; 
    $stationMasterDynamicLabel = $this->Sitefunction->dynamicLabelAdmin(array('labelKey' => 'station_master'));
?>
<style type="text/css">
    .btn-twins{
        width: 100%;
        /* box-shadow: 1px 1px 5px 1px grey !important; */
        border-radius: 4px;
    }
    .btn-div{
        /* width: 15%; */
        width: 100%; /* Standard fallback */
        width: -webkit-fill-available; /* Chrome, Safari */
        width: -moz-available; /* Firefox */
        width: stretch; /* Older Safari */
        margin-right: 10px;
    }
    .btn-div:last-child {
        margin-right: 0;
    }
    .btn-twin-header{
        display: flex;
    }
    .btn.btn-default{
        background: #F8FAFC !important;
        border-color: transparent !important;
    }
    .btn-success{
        background-color: #5670F1 !important;
        border-color: transparent !important;
    }
    .btn-div a { font-size: 14px; font-weight: 400; } 
    .btn-div a.btn-default { color: #6C7D91;}
    .btn-div img.m-menu__link-icon { margin-right: 5px; }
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
<div class="row mb-0 p-4 bg-white ml-0 mr-0" style="overflow-x: auto;">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <?php if (!in_array($user_role, array(8))) : ?>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/reason/master" class="btn btn-twins <?=$active_tab == 'rejection_reason' ? 'btn-success': 'btn-default';?> ">
                   <!-- <img src="<?= site_url(); ?>assets/image_used/<?=$active_tab == 'rejection_reason' ? 'box-search_active.svg': 'box-search.svg';?>" alt="<?= $stationMasterDynamicLabel ?>" class="m-menu__link-icon" style="width: 16px; height: 16px;"> -->
                    Rejection Reason
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/reason/master/downtime/reason/add" class="btn btn-twins <?=$active_tab == 'downtime_reason' ? 'btn-success' : 'btn-default';?>">
                    <!-- <img src="<?= site_url(); ?>assets/image_used/<?=$active_tab == 'downtime_reason' ? 'cpu_active.svg': 'cpu.svg';?>" alt="Downtime Reason" class="m-menu__link-icon" style="width: 16px; height: 16px;"> -->
                    Downtime Reason
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/station/master/add" class="btn  btn-twins <?=$active_tab == 'station_master' ? 'btn-success': 'btn-default';?>">
                    <!-- <img src="<?= site_url(); ?>assets/image_used/<?=$active_tab == 'station_master' ? 'profile_active.svg': 'profile.svg';?>" alt="Rejection Reason" class="m-menu__link-icon" style="width: 16px; height: 16px;"> -->
                    <?= $stationMasterDynamicLabel ?>
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/model/add" class="btn btn-twins <?=$active_tab == 'add_model' ? 'btn-success': 'btn-default';?>">
                    <!-- <img src="<?= site_url(); ?>assets/image_used/<?=$active_tab == 'add_model' ? 'map_active.svg': 'map.svg';?>" alt="Add Model Planning" class="m-menu__link-icon" style="width: 16px; height: 16px;"> -->
                    Add Model Planning
                </a>
            </div>
            <div class="btn-div" style="display: block;">
                <a href="<?=site_url();?>admin/model/interlock-mapping" class="btn btn-twins <?=$active_tab == 'inter_lock_map' ? 'btn-success': 'btn-default';?>">
                    <!-- <img src="<?= site_url(); ?>assets/image_used/<?=$active_tab == 'inter_lock_map' ? 'pharagraphspacing_active.svg': 'pharagraphspacing.svg';?>" alt="Interlock Mapping" class="m-menu__link-icon" style="width: 16px; height: 16px;"> -->
                    Interlock Mapping
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/department/master/add" class="btn btn-twins <?=$active_tab == 'department' ? 'btn-success': 'btn-default';?>">
                    <!-- <img src="<?= site_url(); ?>assets/image_used/<?=$active_tab == 'department' ? 'clock_active.svg': 'clock.svg';?>" alt="Department Master" class="m-menu__link-icon" style="width: 16px; height: 16px;"> -->
                    Department Master
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>