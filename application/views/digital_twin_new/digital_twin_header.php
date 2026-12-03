<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; 


    $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    $userRole = array(2,7);
    if (in_array($user_role, $userRole)) {
        $can_access_data_model_api = true;
        if($user_role == 7)
        {
            $can_access_data_model_api = false;

            $specialAccessData = $this->db->query("SELECT special_access FROM users WHERE user_id = ".$user_id)->row();
            if($specialAccessData && isset($specialAccessData->special_access) && $specialAccessData->special_access)
            {
                $specialAccessData = json_decode($specialAccessData->special_access);
                if(isset($specialAccessData->can_access_data_model_api) && $specialAccessData->can_access_data_model_api == 1)
                {
                    $can_access_data_model_api = true;
                }
                
            }
        }
    }

?>
<style type="text/css">
    .btn-twins{
        width: 100%;
        /* box-shadow: 1px 1px 5px 1px grey !important; */
        border-radius: 4px;
    }
    .dt-twin-nav {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow: hidden;
        box-sizing: border-box;
    }
    .dt-twin-nav .btn-div{
        flex: 1 0 auto;
        width: auto !important;
        min-width: max-content;
        margin: 0 !important;
    }
    .dt-twin-nav .btn-twin-header{
        display: flex !important;
        flex: 1 1 auto;
        flex-wrap: nowrap;
        align-items: center;
        gap: 10px;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: auto;
        overflow-y: hidden;
        overscroll-behavior-x: contain;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .dt-twin-nav .btn-twin-header::-webkit-scrollbar {
        display: none;
        width: 0;
        height: 0;
    }
    .dt-twin-nav .btn-twins {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        min-height: 40px;
        height: auto;
        padding: 8px 10px !important;
        white-space: nowrap;
        line-height: 1.2;
    }
    .btn.btn-default{
        background: #F8FAFC !important;
        border-color: transparent !important;
    }
    .btn-success{
        background-color: #5670F1 !important;
        border-color: transparent !important;
    }
    .dt-twin-nav .btn-div a { font-size: 14px; font-weight: 400; }
    .dt-twin-nav .btn-div a.btn-default { color: #6C7D91;}
    .dt-twin-nav .btn-div img.m-menu__link-icon { margin-right: 0; }
    @media (max-width: 767px) {
        .dt-twin-nav {
            padding: 12px !important;
        }
    }
</style>
<div class="row dt-twin-nav mb-0 p-4 bg-white ml-0 mr-0">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <?php if (!in_array($user_role, array(8))) : ?>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/users" class="btn btn-twins <?=$active_twin == 'man' ? 'btn-success': 'btn-default';?> ">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'man' ? 'profile_active.svg': 'profile.svg';?>" alt="Man Management" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    Man
                </a>
            </div>
            <!-- <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/subusers" class="btn btn-twins <?=$active_twin == 'subusers' ? 'btn-success': 'btn-default';?> ">APP USERS</a>
            </div> -->
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/machines" class="btn btn-twins <?=$active_twin == 'machine' ? 'btn-success' : 'btn-default';?>">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'machine' ? 'cpu_active.svg': 'cpu.svg';?>" alt="Machine Management" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    Machine
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/materials" class="btn  btn-twins <?=$active_twin == 'material' ? 'btn-success': 'btn-default';?>">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'material' ? 'box-search_active.svg': 'box-search.svg';?>" alt="Material Management" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    Material
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/areas" class="btn btn-twins <?=$active_twin == 'area' ? 'btn-success': 'btn-default';?>">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'area' ? 'map_active.svg': 'map.svg';?>" alt="Area Management" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    Area
                </a>
            </div>
            <div class="btn-div" style="display: block;">
                <a href="<?=site_url();?>admin/digital-twin-new/lines" class="btn btn-twins <?=$active_twin == 'line' ? 'btn-success': 'btn-default';?>">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'line' ? 'pharagraphspacing_active.svg': 'pharagraphspacing.svg';?>" alt="Line Management" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    Line
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/shift" class="btn btn-twins <?=$active_twin == 'shift' ? 'btn-success': 'btn-default';?>">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'shift' ? 'clock_active.svg': 'clock.svg';?>" alt="Shift Management" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    Shift
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/sap" class="btn btn-twins <?=$active_twin == 'sap' || $active_twin == 'bot' ? 'btn-success': 'btn-default';?>">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'sap' || $active_twin == 'bot' ? 'document-cloud_active.svg': 'document-cloud.svg';?>" alt="SAP" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    API <!-- @Nilesh@30092025#-commented by Nishat or deep 'Integration' -->
                </a>
            </div>
            <?php if ($can_access_data_model_api) : ?>
             <div class="btn-div">
                <a href="<?=site_url('admin/data/model/add');?>" class="btn btn-twins <?=$active_twin == 'data_model' ? 'btn-success': 'btn-default';?>">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'data_model' ? 'box-search_active.svg': 'box-search.svg';?>" alt="Data Model" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    Data Model
                </a>
            </div>
            <?php endif;?>
            <!-- <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/bot" class="btn btn-twins <?=$active_twin == 'bot' ? 'btn-success': 'btn-default';?>">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'bot' ? 'document-cloud_active.svg': 'document-cloud.svg';?>" alt="SAP" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    BOT
                </a>
            </div> -->
        <?php else : ?>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/machines" class="btn btn-twins <?=$active_twin == 'machine' ? 'btn-success' : 'btn-default';?>">
                    <img src="<?= site_url(); ?>assets/image_used/<?=$active_twin == 'machine' ? 'cpu_active.svg': 'cpu.svg';?>" alt="Machine Management" class="m-menu__link-icon" style="width: 16px; height: 16px;">
                    Machine
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="<?= site_url(); ?>assets/js/digital-twin-header-scroll.js"></script>