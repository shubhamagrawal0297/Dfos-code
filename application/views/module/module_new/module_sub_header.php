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
</style>
<?php
$current_uri = uri_string();



$offline_alert_url = "admin/module/offline/machine/alert/". ($module_id ?? 0);
$plan_alert_url = "admin/module/plan/expiry/alert/". ($module_id ?? 0);
$module_cr = "admin/module/cr/view/". ($module_id ?? 0);
$module_id = $this->uri->segment(6) ? $this->uri->segment(6) : ($this->uri->segment(5) ? $this->uri->segment(5) : $this->uri->segment(4)); // 5th segment is 1790
?>

<div class="row mb-0 p-4 bg-white ml-0 mr-0 mt-20">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <div class="btn-div">
            <a href="<?= site_url(); ?>admin/module/info/<?= $module_id ?>" class="btn btn-twins 
        <?= strpos($current_uri, 'admin/module/info/') === 0
            ? 'btn-success' : 'btn-default'; ?>">
                Module List
            </a>
        </div>
        <div class="btn-div">
            <a href="<?= site_url(); ?>admin/module/edit/<?= $module_id ?>" class="btn btn-twins <?= strpos($current_uri, 'admin/module/edit/') === 0 && strpos($current_uri, 'admin/module/edit/dashboard/label/') != 0 ? 'btn-success' : 'btn-default'; ?>">
                Module Edit
            </a>
        </div>
        <div class="btn-div">
            <a href="<?= site_url(); ?>admin/module/details/<?= $module_id ?>" class="btn btn-twins <?= strpos($current_uri, 'admin/module/details/') === 0 ? 'btn-success' : 'btn-default'; ?>">
                Module Details
            </a>
        </div>
        <div class="btn-div">
            <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-twins 
        <?= (
            strpos($current_uri, 'admin/module/list/controls/') === 0 || $current_uri == $offline_alert_url || $current_uri == $plan_alert_url || $current_uri == $module_cr ||
            strpos($current_uri, 'admin/formviaform/notification/template') === 0
            || strpos($current_uri, 'admin/module/shift') === 0
            || strpos($current_uri, 'admin/settings/reportcolumndynamic/') === 0
            || strpos($current_uri, 'admin/settings/dynamiclabel/') === 0
            || strpos($current_uri, 'admin/module/barcode-conditions/add/') === 0
            || strpos($current_uri, 'admin/module/module-subscription/') === 0
            || strpos($current_uri, 'admin/settings/group/add/') === 0
            || strpos($current_uri, 'admin/module/auto/mailer/report/send/') === 0
            || strpos($current_uri, 'admin/module/weld/insight/graph/list/') === 0
            || strpos($current_uri, 'admin/module/offline/machine/alert/') === 0
            || strpos($current_uri, 'admin/module/plan/expiry/alert/') === 0
            || strpos($current_uri, 'admin/module/edit/dashboard/label/') === 0
        ) ? 'btn-success' : 'btn-default'; ?>">
                Module Control
            </a>
        </div>



    </div>
</div>