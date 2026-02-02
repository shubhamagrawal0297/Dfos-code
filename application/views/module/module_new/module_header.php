<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<style type="text/css">
    .btn-twins {
        width: 100%;
        /* box-shadow: 1px 1px 5px 1px grey !important; */
        border-radius: 4px;
    }

    .btn-div {
        /* width: 15%; */
        width: 100%;
        /* Standard fallback */
        width: -webkit-fill-available;
        /* Chrome, Safari */
        width: -moz-available;
        /* Firefox */
        width: stretch;
        /* Older Safari */
        margin-right: 10px;
    }

    .btn-div:last-child {
        margin-right: 0;
    }

    .btn-twin-header {
        display: flex;
    }

    .btn.btn-default {
        background: #F8FAFC !important;
        border-color: transparent !important;
    }

    .btn-success {
        background-color: #5670F1 !important;
        border-color: transparent !important;
    }

    .btn-div a {
        font-size: 14px;
        font-weight: 400;
    }

    .btn-div a.btn-default {
        color: #6C7D91;
    }

    .btn-div img.m-menu__link-icon {
        margin-right: 5px;
    }

    @media only screen and (max-width: 600px) {
        .btn-twin-header {
            display: block;
        }

        .btn-div {
            width: 100%;
            margin-bottom: 10px;
        }
    }

    /* @Nilesh@27012026#-responsive new ui  */
    @media screen and (min-width: 320px) and (max-width: 750px) {
        .btn-twin-header{
            overflow-x: auto;
        }
    }
    /* @Nilesh@end */
</style>
<?php

$offline_alert_url = "admin/module/offline/machine/alert/" . ($module_id ?? 0);
$plan_alert_url = "admin/module/plan/expiry/alert/" . ($module_id ?? 0);
$module_cr = "admin/module/cr/view/" . ($module_id ?? 0);

$modules_list =  array('module_edit', 'module_list', 'moddule_info', 'module_detail', 'module_controls');
$module_info_report = array('module_view');



?>

<div class="row mb-0 p-4  bg-white ml-0 mr-0" style="padding-bottom: 20px;">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <div class="btn-div">

            <a href="<?= site_url(); ?>admin/module/list/new" class="btn btn-twins 
            <?= in_array($active_module, $modules_list) ? 'btn-success' : 'btn-default'; ?>">
                Module List
            </a>

        </div>

        <div class="btn-div">
            <a href="<?= site_url(); ?>admin/module/info/data/view" class="btn btn-twins  <?= in_array($active_module, $module_info_report) ? 'btn-success' : 'btn-default'; ?>">
                Module Info Report
            </a>
        </div>


    </div>
</div>