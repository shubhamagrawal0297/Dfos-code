<?php
$this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$comingSoon = false;

if (!empty($mainFormList) && count($mainFormList) == 1) {
    $fvf_main_form_id = $mainFormList[0]->fvf_main_form_id;
    $url_link = site_url('admin/dashboard/form_via_form/form/audit/') . $fvf_main_form_id;
} else if (!empty($mainFormList) && count($mainFormList) > 1) {
    $url_link = site_url('admin/dashboard/form_via_form/form/list');
} else {
}
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<style type="text/css">
    .tabs-style-bar nav {
        background: none !important;
    }

    .tabs-style-bar nav ul li a {
        margin: 0 2px;
        padding-left: 10px;
        padding-right: 10px;
        line-height: 30px;
        border-radius: 4px;
        box-shadow: 2px 2px 4px 1px #ccc;
    }

    .tabs nav ul li {
        margin-top: 8px !important;
        flex: 0 !important;
        /*min-width: 14%;*/
        margin-right: 10px;
    }

    .tabs nav ul {
        justify-content: inherit !important;
    }

    .tabs-style-bar nav ul li a span {
        font-weight: 400;
    }

    .tabs-style-bar nav ul li a {
        text-decoration: none;
    }

    .content-wrap section {
        max-width: 100%;
    }

    .tabs nav ul {
        width: 100%;
        margin: 0;
        margin-left: 10px;
    }

    .tabs nav ul li {
        flex: 0 !important;
        /*min-width: 14%;*/
    }

    .m-portlet {
        margin-bottom: 0px;
    }

    .m-widget24 .m-widget24__item .m-widget24__title {
        margin-top: 20px;
    }

    .m-widget24__title {
        margin-bottom: 30px;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        /*background-color: #0071C0;*/
        /*color: #FFF;*/
    }

    .content-wrap section {
        text-align: left;
    }

    a.m-widget24__title {
        margin-top: 0px !important;
        margin-left: 0px !important;
        margin-bottom: 0px !important;
    }

    a.m-widget24__title:hover {
        text-decoration: none;
    }

    a.m-widget24__stats {
        margin-top: 0px !important;
        margin-left: 0px !important;
        margin-bottom: 0px !important;
        margin-right: 0px !important;
    }

    a.m-widget24__stats:hover {
        text-decoration: none;
    }

    .table_thead {
        background: #059bff !important;
        color: #FFF !important;
    }

    div.dt-buttons {
        margin-bottom: 0px !important;
        margin-top: 15px !important;
    }

    .tabs-style-bar nav ul li.tab-current a {
        background: <?= (!empty($selectedModule->dashboard_color) ? $selectedModule->dashboard_color : '#00a963'); ?>;
    }

    /*canvas#pie-chart, canvas#bar_chart{
    width: 750px !important;
    height: 750px !important;
  }*/
    canvas#supplier_product_control,
    canvas#process_control,
    canvas#system_control {
        width: 350px !important;
        height: 350px !important;
        margin-left: auto;
        margin-right: auto;
    }

    .importantRule {
        width: 350px !important;
        height: 350px !important;
    }

    div.kpi_box {
        max-width: 32.6%;
        /*padding-right: 8px !important;*/
        /*padding-left: 8px !important;*/
        border: 1px solid #ebedf2 !important;
        margin-top: 5px;
        margin-bottom: 5px;
        margin-left: 6px;
        box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 20%);
        border-radius: 10px !important;
    }

    div.graph_box {
        border-radius: 10px !important;
        box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 35%) !important;
    }

    a.linkBlock {
        margin-left: 6px;
        padding-top: 0px !important;
        border-radius: 4px;
        background-color: #f7f7f7 !important;
        color: #74777b;
        transition: background-color 0.2s, color 0.2s;
        padding-left: 10px;
        padding-right: 10px;
        line-height: 30px;
        box-shadow: 2px 2px 4px 1px #ccc;
        text-decoration: none !important;
        margin-top: 7px;
        line-height: 2 !important;
    }

    /* @maulik@05112024 - ## enable fullscreen mode*/
    .full-screen {
        height: 25px;
        width: 27px;
        position: fixed;
        top: 8rem;
        right: 20px;
        cursor: pointer;
        z-index: 1000;
    }

    /* @media (min-width: 993px) {
        .m-header--fixed .m-body {
            padding-top: 80px; 
        } 
    } */
    .m-demo {
        padding-left: 0px !important;
        padding-top: 0px !important;
    }
</style>

<div class="m-content" style="padding: 0px !important;background-color:#e5e5e5">
    <div class="row">
        <div class="col-md-12">
            <!-- <style type="text/css">
            .AuditView{
               background: white;
               padding: 16px;
               border-radius: 14px;
               margin-bottom: 15px;
               border-radius: 0;
            }
            .AuditView > strong{
               text-align: center;font-size: 15px;
            }
         </style> -->
            <!-- <div class="AuditView"> -->
            <!-- <?php
                    if (!$module_data) { ?>
          <div class="col-md-12 row"> Coming Soon...</div>
         <?php
                    } else {
                        $plantdash = [];
                        foreach ($module_data as $key => $value) {
                            $plantid = $value->plant_id;
                            if ($plantid != 0 && $plantid == $PLANT_ID) {
                                $plantdash[] = $plantid;
                            }
                            $plantcount = count($plantdash);
                        }

                        if ($plantcount != 0) {
                            foreach ($module_data as $key => $value) {
                                $link = $value->link;
                                $newlink = str_replace('$module_id', $module_id, $link);
                                $plantid = $value->plant_id;
                                if ($plantid == $PLANT_ID && $user_role == 5  && $module_id == $value->module_id) {  ?>
                            <div class="col-md-12 row">
                              <iframe frameborder=0 width="<?= $value->width; ?>" height="<?= $value->height; ?>" src="<?= $newlink; ?>"></iframe>
                            </div>
                    <?php }
                            }
                        } else {
                            foreach ($module_data as $key => $value) {
                                $link = $value->link;
                                $newlink = str_replace('$module_id', $module_id, $link);
                                $plantid = $value->plant_id;
                                if ($plantid == 0) {  ?>
                           <div class="col-md-12 row">
                              <iframe frameborder=0 width="<?= $value->width; ?>" height="<?= $value->height; ?>" src="<?= $newlink; ?>"></iframe>
                           </div>
                   <?php }
                            }
                        }
                    }
                    ?> -->
            <?php if (empty($selectedModule) || $selectedModule->module_dashboard_status == '1' && !$module_data) :
                $comingSoon = true;
            ?>
                <div class="col-md-12 row" style="margin: 280px 0px 0px 539px;font-size: 43px;font-weight: 600;color:black;font-family:Avenir"> Coming Soon...</div>
                <div style="margin-left: 521px;font-weight: 500;color:black;font-family:Avenir">We are working hard to bring you something amazing. Stay tuned!</div>
            <?php else: ?>
                <div class="">
                    <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
                        <div class="tabs tabs-style-bar">
                            <nav>
                                <ul>
                                    <?php if (!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
                                        <li><a href="#section-bar-0" class="icon icon-box">
                                                <span><?= (!empty($selectedModule->dashboard_name) ? $selectedModule->dashboard_name : 'DFOS Dashboard'); ?></span>
                                            </a></li>
                                    <?php endif; ?>


                                    <!-- @shraddha -->
                                    <?php
                                    if ($module_data && count($module_data) > 0) { ?>
                                        <!-- <li> -->
                                        <select class="form-control m-input" style="width: 250px;margin-top: 10px;" id="selecDropdown" onchange="changeURLSelect(this.value,false,this)">

                                            <?php foreach ($module_data as $tkey => $tvalue) { ?>
                                                <option value="<?= $tvalue->url; ?>" rel="<?= $tkey + 1 ?>" data-new-tab="<?= $tvalue->disp_new_tab; ?>">
                                                    <a href="javascript:void(0)" onclick="functionchangeURL('<?= $tvalue->url; ?>')" target="_blank" class="icon icon-box">
                                                        <span><?= $tvalue->title; ?></span>
                                                    </a>
                                                </option>
                                            <?php }  ?>

                                        </select>
                                        <!-- @maulik@05112024 - ## enable fullscreen mode -->
                                        <div>
                                            <img id="fullscreenIcon" class="full-screen" src="<?= site_url() ?>assets/image_used/full-screen.png" alt="no img" title="Full Screen">
                                        </div>
                                        <!-- end -->
                                        <!-- </li> -->
                                    <?php } ?>
                                    <!-- end shraddha code -->
                                    <?php if (!empty($selectedModule) && $selectedModule->pm_dashboard_status == '1') : ?>
                                        <a href="<?= site_url('admin/form_via_form/pm/dashboard') ?>" class="linkBlock icon icon-box" onclick="location.href='<?= site_url('admin/form_via_form/pm/dashboard') ?>';"><span>PM Dashboard - Task Level</span></a>
                                    <?php endif; ?>
                                    <?php if (!empty($selectedModule) && $selectedModule->pm_machine_dashboard_status == '1') : ?>
                                        <a href="<?= site_url('admin/form_via_form/pm/machine/dashboard') ?>" class="linkBlock icon icon-box" onclick="location.href='<?= site_url('admin/form_via_form/pm/machine/dashboard') ?>';"><span>PM Dashboard - Machine Level</span></a>
                                    <?php endif; ?>
                                </ul>
                            </nav>

                            <div class="content-wrap">
                                <?php if (!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
                                    <section id="section-bar-0">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="m-portlet m-portlet--mobile">
                                                    <br>
                                                    <div class="col-md-12 row">
                                                        <div class="col-md-6">
                                                        </div>
                                                        <div class="col-md-6" style="text-align:right;">
                                                            <form style="display: inline-flex;" method="get">
                                                                <input type="hidden" name="module_id" value="<?= $module_id; ?>">

                                                                <select class="form-control m-input" name="year" style="width:44%;background-color: #D3D3D3;color: #000;">
                                                                    <option value="">Select Year</option>
                                                                    <?php
                                                                    for ($i = date('Y'); $i > date('Y', strtotime('-5 year')); $i--) {
                                                                        $selected_year = !empty($year) && $year > 0 ? $year : date("Y");

                                                                    ?>
                                                                        <option value="<?= $i; ?>" <?= ($selected_year == $i ? 'selected' : ''); ?>><?= $i; ?></option>
                                                                    <?php }
                                                                    ?>

                                                                </select>
                                                                <select class="form-control m-input" name="month" style="width:44%;margin-left: 10px;background-color: #D3D3D3;color: #000;">
                                                                    <option value="">Select Month</option>
                                                                    <?php for ($i = 0; $i < 12; $i++) {
                                                                        $timestamp = mktime(0, 0, 0, date('n') - $i, 1);
                                                                        $selected_month = !empty($month) && $month > 0 ? $month : date('m');
                                                                        $month_number = date('m', $timestamp);
                                                                    ?>
                                                                        <option value="<?= $month_number; ?>" <?= ($selected_month == $month_number ? 'selected' : ''); ?>><?= date('m', $timestamp); ?> - <?= date('F', $timestamp); ?></option>
                                                                    <?php } ?>
                                                                </select>

                                                                <input type="submit" class="btn btn-secondary m-btn" style="font-weight: 500;background-color: #D3D3D3;color: #000;margin-left: 10px;" name="Apply" value="Apply">
                                                                <!-- <div class="col-md-6"></div> -->
                                                            </form>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-12 row">
                                                        <?php if (!empty($labelListmeter) && $labelListmeter[0]->div_status == '0') : ?>
                                                            <div class="col-md-4">
                                                                <div class="m-portlet graph_box" style="margin-top: 16px;">
                                                                    <div class="m-portlet__head">
                                                                        <div class="m-portlet__head-caption">
                                                                            <div class="m-portlet__head-title">
                                                                                <h3 class="m-portlet__head-text">
                                                                                    <?= $labelListmeter[0]->div_display_label ?>
                                                                                </h3>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="m-portlet__body" style="height: 270px;">
                                                                        <center>
                                                                            <canvas id="bar-chart_1" height="200px" width="350px"></canvas>
                                                                            <p style="margin-top: -20px;margin-bottom: 0px;padding: 0px;"><?= (!empty($data_list) ? ceil($data_list->mttaCount) : 0); ?>(Min)</p>
                                                                        </center>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-8">
                                                            <?php else : ?>
                                                                <div class="col-md-12 pl-0 pr-0">
                                                                <?php endif; ?>
                                                                <br>
                                                                <!-- <div class="m-portlet" style="margin-top: 16px;"> -->
                                                                <!-- <div class="m-portlet__body  m-portlet__body--no-padding"> -->
                                                                <div class="row m-row--no-padding m-row--col-separator-xl" style="padding-left: 10px;padding-right: 10px;">
                                                                    <?php if (!empty($labelList)) : ?>
                                                                        <?php foreach ($labelList as $key => $row) : ?>
                                                                            <?php
                                                                            $font_color_code = !empty($row->font_color) ? $row->font_color : '#575962';
                                                                            $background_code = !empty($row->background_color) ? $row->background_color : '#fdffff';
                                                                            $text_aligne = "";
                                                                            $modal_ids = "";

                                                                            if ($row->div_id == 1) {
                                                                                $tot_count = !empty($data_list) ? $data_list->total_submission : 0;
                                                                            } else if ($row->div_id == 2) {
                                                                                $tot_count = !empty($data_list) ? $data_list->nc_marked : 0;
                                                                            } else if ($row->div_id == 3) {
                                                                                $tot_count = !empty($data_list) ? $data_list->open_nc : 0;
                                                                            } else if ($row->div_id == 4) {
                                                                                $tot_count = !empty($data_list) ? $data_list->closed_nc : 0;
                                                                            } else if ($row->div_id == 5) {
                                                                                $tot_count = !empty($data_list) ? $data_list->nc_open_lastdays : 0;
                                                                            } else if ($row->div_id == 6) {
                                                                                $tot_count = !empty($data_list) ? $data_list->critical_nc : 0;
                                                                            } else if ($row->div_id == 7) {
                                                                                $tot_count = !empty($data_list) ? $data_list->active_users : 0;
                                                                            } else if ($row->div_id == 8) {
                                                                                $tot_count = !empty($data_list) ? $data_list->approver_user : 0;
                                                                            } else if ($row->div_id == 9) {
                                                                                $tot_count = !empty($data_list) ? $data_list->submission_pending_approval : 0;
                                                                            } else if ($row->div_id == 10) {
                                                                                $tot_count = !empty($data_list) ? $data_list->submission_approved : 0;
                                                                            } else if ($row->div_id == 11) {
                                                                                $tot_count = (!empty($data_list) ? ceil($data_list->mtbfCount / 60) : 0);
                                                                                // if(!empty($data_list) && !empty($data_list->mtbfCount)){
                                                                                //   $tot_count = floor($data_list->mtbfCount / 60).':'.($data_list->mtbfCount -   floor($data_list->mtbfCount / 60) * 60);
                                                                                // }else{
                                                                                //   $tot_count = 0;
                                                                                // }

                                                                            } else if ($row->div_id == 12) {
                                                                                $tot_count = (!empty($data_list) ? ceil($data_list->mttrCount) : 0);
                                                                            } else if ($row->div_id == 21) {
                                                                                $tot_count = (!empty($data_list) && !empty($data_list->mainformSKU->total_sku_main_form) ? ceil($data_list->mainformSKU->total_sku_main_form) : 0);
                                                                                if (isset($data_list->mainformSKU->sku_list) && !empty($data_list->mainformSKU->sku_list)) {
                                                                                    $modal_ids = 'data-toggle="modal" data-target="#sku_main_form_model"';
                                                                                }
                                                                                // mttrCount
                                                                            } else if ($row->div_id == 22) {
                                                                                $tot_count = (!empty($data_list) && isset($data_list->subformSKU->total_sku_sub_form) ? ceil($data_list->subformSKU->total_sku_sub_form) : 0);
                                                                                if (isset($data_list->subformSKU->skuList) && !empty($data_list->subformSKU->skuList)) {
                                                                                    $modal_ids = 'data-toggle="modal" data-target="#sku_sub_form_model"';
                                                                                }
                                                                                // mttrCount
                                                                            } else if ($row->div_id == 24) {
                                                                                $tot_count = (!empty($data_list) ? ceil($data_list->mttaCount) : 0);
                                                                            } else if ($row->div_id == 26) {
                                                                                $tot_count = (!empty($data_list) ? ceil($data_list->scheduleCount) : 0);
                                                                                // $tot_count .= "/".(!empty($data_list) ? ceil($data_list->all_submition) : 0);
                                                                            } else if ($row->div_id == 28) {
                                                                                $month_name = !empty($month) && $month > 0 ? date('F', mktime(0, 0, 0, $month, 10)) : date('F');
                                                                                // echo $month_name;exit();
                                                                                // $month_name = date('F');
                                                                                $tot_count = $month_name;
                                                                                // $tot_count = (!empty($row->kpi_value) ? $row->kpi_value : 0);
                                                                                $text_aligne = !empty($row->textalignment) ? $row->textalignment : '';
                                                                            } else if ($row->div_id == 29) {
                                                                                $tot_count = (!empty($data_list) ? $data_list->openSubForm : 0);
                                                                            } else if ($row->div_id == 30) {
                                                                                $total_submission = !empty($data_list) ? $data_list->total_submission : 0;
                                                                                $multiplier = !empty($row->kpi_value) ? $row->kpi_value : 0;
                                                                                if ($total_submission < $multiplier) {
                                                                                    $tot_count = 0;
                                                                                } else {
                                                                                    $tot_count = floor($total_submission / $multiplier);
                                                                                }
                                                                                // $tot_count  = $multiplier;
                                                                                // echo $multiplier;exit();
                                                                                // $tot_count = !empty($data_list) ? $data_list->group_count : 0;

                                                                            } else if ($row->div_id == 32) {
                                                                                $tot_count = !empty($data_list) ? $data_list->mtbf_avg : 0;
                                                                            } else if ($row->div_id == 33) {
                                                                                $tot_count = !empty($data_list) ? $data_list->subnotsubmited : 0;
                                                                            } else if ($row->div_id == 37) {
                                                                                $total_submission = !empty($data_list) ? $data_list->total_submission : 0;
                                                                                $planned_audit = (!empty($data_list) ? $data_list->scheduleCount : 0);
                                                                                $tot_count = round($planned_audit - $total_submission);
                                                                            } else if ($row->div_id == 39) {
                                                                                $tot_count = !empty($data_list) ? $data_list->area_schedule : 0;
                                                                            } else if ($row->div_id == 40) {
                                                                                $tot_count = !empty($data_list) ? $data_list->resource_schedule : 0;
                                                                            } else if ($row->div_id == 43) {
                                                                                $tot_count = !empty($data_list) ? $data_list->area_actual : 0;
                                                                            } else if ($row->div_id == 44) {
                                                                                $tot_count = !empty($data_list) ? $data_list->resource_actual : 0;
                                                                            } else if ($row->div_id == 45) {
                                                                                $tot_count = !empty($data_list) ? $data_list->area_actual_panding : 0;
                                                                            } else if ($row->div_id == 46) {
                                                                                $tot_count = !empty($data_list) ? $data_list->resource_actual_panding : 0;
                                                                            } else {
                                                                                $tot_count = 0;
                                                                            }
                                                                            $link_report = !empty($row->link_report) ? $row->link_report : 'javascript:void(0)';
                                                                            $url_target = !empty($row->link_report) ? 'target="_blank"' : '';
                                                                            ?>

                                                                            <?php if ($row->div_id == 29 && !empty($data_list) && !empty($data_list->openSubFormList)) : ?>
                                                                                <?php foreach ($data_list->openSubFormList as $key_d => $row_d) : ?>
                                                                                    <div class="col-md-12 col-lg-6 col-xl-4 kpi_box" style="border-bottom: 2px solid #e7ecea; background-color: <?= $background_code; ?> !important;">
                                                                                        <div class="m-widget24">
                                                                                            <div class="m-widget24__item">
                                                                                                <h4 class="m-widget24__title">
                                                                                                    <a href="javascript:void(0);" data-toggle="modal" data-target="#subform_model_<?= $key_d; ?>" class="m-widget24__title" style="color: <?= $font_color_code; ?> !important;"><?= $row->div_display_label; ?> - <?= $row_d->fvf_sub_form_name ?></a>
                                                                                                </h4>
                                                                                                <br>
                                                                                                <span class="m-widget24__stats m--font-info">
                                                                                                    <a href="javascript:void(0);" class="m-widget24__stats m--font-info"><?= $row_d->total_main_audit ?></a>
                                                                                                </span>
                                                                                                <div class="m--space-10"></div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="modal fade" id="subform_model_<?= $key_d; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-lg" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="exampleModalLabel"><?= $row->div_display_label; ?> - <?= $row_d->fvf_sub_form_name ?></h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <span aria-hidden="true">&times;</span>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="table-responsive">
                                                                                                        <table class="table table-striped table-bordered table-sm boostrapTable" id="table_ids_<?= $key_d; ?>">
                                                                                                            <thead>
                                                                                                                <th>Sr.No</th>
                                                                                                                <?php foreach ($row_d->formquestions as $key => $value) : ?>
                                                                                                                    <th><?= $value->fvf_main_field_name; ?></th>
                                                                                                                <?php endforeach; ?>
                                                                                                            </thead>
                                                                                                            <tbody>
                                                                                                                <?php
                                                                                                                foreach ($row_d->formaudits as $key => $value) :
                                                                                                                    $auditor_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $value->user_id);
                                                                                                                ?>
                                                                                                                    <tr>
                                                                                                                        <td><?= $key + 1; ?></td>
                                                                                                                        <?php foreach ($row_d->formquestions as $keyQ => $value_q) :
                                                                                                                            $array_answer = array("fvf_main_audit_id" => $value->fvf_main_audit_id, "question_id" => $value_q->fvf_main_field_id);
                                                                                                                            $answer_data = $this->FormViaFormDashboardModel->dashboardReportDetailedReportFormAuditAnswers($array_answer);
                                                                                                                        ?>
                                                                                                                            <td>
                                                                                                                                <?php
                                                                                                                                if ($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image): ?>
                                                                                                                                    <img src="<?= site_url() . IMAGES_UPLOAD_DISPLAY_PATH; ?>form_via_form/answer_images/<?= $answer_data->answer_image; ?>" width="100" class="mb-3">
                                                                                                                                <?php else: ?>
                                                                                                                                    <?= $answer_data ? $answer_data->answer : ""; ?>
                                                                                                                                    <?= $answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;" . $answer_data->answer_remark . ")" : ""; ?>
                                                                                                                                <?php endif; ?>
                                                                                                                            </td>
                                                                                                                        <?php endforeach; ?>
                                                                                                                    </tr>
                                                                                                                <?php endforeach; ?>
                                                                                                                </tr>
                                                                                                            </tbody>
                                                                                                        </table>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                                    <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                <?php endforeach; ?>
                                                                            <?php else: ?>


                                                                                <div class="col-md-12 col-lg-6 col-xl-4 kpi_box" style="border-bottom: 2px solid #e7ecea;background-color: <?= $background_code; ?> !important;">
                                                                                    <div class="m-widget24">
                                                                                        <div class="m-widget24__item">
                                                                                            <h4 class="m-widget24__title">
                                                                                                <a href="<?= $link_report; ?>" <?= ($link_report == 'javascript:void(0)' ? $modal_ids : ''); ?> <?= $url_target; ?> class="m-widget24__title" style="color: <?= $font_color_code; ?> !important;">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </a>
                                                                                            </h4>
                                                                                            <br>
                                                                                            <?php if ($row->div_id == 28) : ?>
                                                                                                <p class="m--font-info" style="text-align: <?= $text_aligne; ?>;padding: 0px 23px;margin-top: -1.43rem;margin-bottom: -6px;">
                                                                                                    <a href="<?= $link_report; ?>" <?= ($link_report == 'javascript:void(0)' ? $modal_ids : ''); ?> <?= $url_target; ?> class="m-widget24__stats m--font-info" style="float: none;color: <?= $font_color_code; ?> !important;"><?= ($tot_count); ?>
                                                                                                    </a>
                                                                                                </p>
                                                                                            <?php else: ?>
                                                                                                <span class="m-widget24__stats m--font-info">
                                                                                                    <a href="<?= $link_report; ?>" <?= ($link_report == 'javascript:void(0)' ? $modal_ids : ''); ?> <?= $url_target; ?> class="m-widget24__stats m--font-info" style="color: <?= $font_color_code; ?> !important;">
                                                                                                        <!-- <?php if (isset($module_id) && $module_id == 386 && $row->div_id == 1) {
                                                                                                                    $avg_total_submition = ($tot_count / 14) ?>
                                                                            <span class="m--font-danger">
                                                                                <?= (round($avg_total_submition, 2)); ?>
                                                                            </span>/
                                                                        <?php } ?> -->

                                                                                                        <?= ($tot_count); ?>
                                                                                                        <?php if (isset($row->target) &&  !empty($row->target)) : ?>
                                                                                                            <span class="m--font-danger">
                                                                                                                /<?= $row->target; ?>
                                                                                                            </span>
                                                                                                        <?php endif; ?>
                                                                                                    </a>
                                                                                                </span>
                                                                                            <?php endif; ?>
                                                                                            <div class="m--space-10"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                            <!-- Modal -->
                                                                            <div class="modal fade" id="sku_main_form_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                                <div class="modal-dialog modal-lg" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="exampleModalLabel">SKU Used-Main Form</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <table class="table table-striped table-sm" id="sku_table">
                                                                                                <thead>
                                                                                                    <th>Answer</th>
                                                                                                    <th>Total Value</th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <?php if (isset($data_list->mainformSKU->sku_list) && !empty($data_list->mainformSKU->sku_list)) : ?>
                                                                                                        <?php foreach ($data_list->mainformSKU->sku_list as $key => $sku_row) : ?>
                                                                                                            <tr>
                                                                                                                <td><?= $sku_row->fvf_main_op_quest_answer; ?></td>
                                                                                                                <td><?= $sku_row->total_val; ?></td>
                                                                                                            </tr>
                                                                                                        <?php endforeach; ?>
                                                                                                    <?php endif; ?>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                            <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal fade" id="sku_sub_form_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                                <div class="modal-dialog modal-lg" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="exampleModalLabel">SKU Used-Sub Form</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <table class="table table-striped table-sm" id="sku_sub_table">
                                                                                                <thead>
                                                                                                    <th>Answer</th>
                                                                                                    <th>Total Value</th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <?php if (isset($data_list->subformSKU->skuList) && !empty($data_list->subformSKU->skuList)) : ?>
                                                                                                        <?php foreach ($data_list->subformSKU->skuList as $key => $sub_row) : ?>
                                                                                                            <tr>
                                                                                                                <td><?= $sub_row->fvf_sub_op_quest_answer; ?></td>
                                                                                                                <td><?= $sub_row->total_sku; ?></td>
                                                                                                            </tr>
                                                                                                        <?php endforeach; ?>
                                                                                                    <?php endif; ?>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                            <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php if ($row->div_id == 1 && !empty($data_list->subAuditList)) {
                                                                                foreach ($data_list->subAuditList as $key => $s_row) {
                                                                                    $sub_link_report = !empty($s_row->link_report) ? $s_row->link_report : 'javascript:void(0)';
                                                                                    $sub_url_target = !empty($s_row->link_report) ? 'target="_blank"' : '';
                                                                            ?>

                                                                                    <div class="col-md-12 col-lg-6 col-xl-4 kpi_box" style="border-bottom: 2px solid #e7ecea;background-color: <?= $background_code; ?> !important;">
                                                                                        <div class="m-widget24">
                                                                                            <div class="m-widget24__item">
                                                                                                <h4 class="m-widget24__title">
                                                                                                    <a href="<?= $sub_link_report; ?>" <?= $sub_url_target; ?> class="m-widget24__title" style="color: <?= $font_color_code; ?> !important;">
                                                                                                        <?= $s_row->div_display_label; ?>
                                                                                                    </a>
                                                                                                </h4>
                                                                                                <br>
                                                                                                <span class="m-widget24__stats m--font-info">
                                                                                                    <a href="<?= $sub_link_report; ?>" <?= $sub_url_target; ?> class="m-widget24__stats m--font-info" style="color: <?= $font_color_code; ?> !important;"><?= ($s_row->total_audit); ?>
                                                                                                        <?php if (isset($s_row->target) &&  !empty($s_row->target)) : ?>
                                                                                                            <span class="m--font-danger">
                                                                                                                /<?= $s_row->target; ?>
                                                                                                            </span>
                                                                                                        <?php endif; ?>
                                                                                                    </a>
                                                                                                </span>
                                                                                                <div class="m--space-10"></div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                            <?php }
                                                                            } ?>
                                                                        <?php endforeach; ?>
                                                                    <?php endif; ?>
                                                                    <?php if (!empty($data_list->mainFormKPI)) {

                                                                        foreach ($data_list->mainFormKPI as $ddkey => $d_row) {
                                                                            $sub_url_target = "";
                                                                            $sub_link_report = "javascript:void(0)";
                                                                    ?>
                                                                            <div class="col-md-12 col-lg-6 col-xl-4 kpi_box" style="border-bottom: 2px solid #e7ecea;background-color: <?= $background_code; ?> !important;">
                                                                                <div class="m-widget24">
                                                                                    <div class="m-widget24__item">
                                                                                        <h4 class="m-widget24__title">
                                                                                            <a href="<?= $sub_link_report; ?>" <?= $sub_url_target; ?> class="m-widget24__title" style="color: <?= $font_color_code; ?> !important;">
                                                                                                <?= $d_row->kpi_label; ?>
                                                                                            </a>
                                                                                        </h4>
                                                                                        <br>
                                                                                        <span class="m-widget24__stats m--font-info">
                                                                                            <a href="<?= $sub_link_report; ?>" <?= $sub_url_target; ?> class="m-widget24__stats m--font-info" style="color: <?= $font_color_code; ?> !important;">
                                                                                                <?= $d_row->kpi_value; ?>
                                                                                            </a>
                                                                                        </span>
                                                                                        <div class="m--space-10"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                    <?php }
                                                                    } ?>
                                                                    <?php if (isset($hiraKpi) && !empty($hiraKpi)) {

                                                                        foreach ($hiraKpi as $hkey => $h_row) {
                                                                            if (!empty($h_row['disp_value']) && $h_row['disp_value'] > 0) {
                                                                                $sub_url_target = "";
                                                                                $sub_link_report = "javascript:void(0)";
                                                                    ?>
                                                                                <div class="col-md-12 col-lg-6 col-xl-4 kpi_box" style="border-bottom: 2px solid #e7ecea;">
                                                                                    <div class="m-widget24">
                                                                                        <div class="m-widget24__item">
                                                                                            <h4 class="m-widget24__title">
                                                                                                <a href="<?= $sub_link_report; ?>" <?= $sub_url_target; ?> class="m-widget24__title" style="">
                                                                                                    <?= $h_row['disp_label']; ?>
                                                                                                </a>
                                                                                            </h4>
                                                                                            <br>
                                                                                            <span class="m-widget24__stats m--font-info">
                                                                                                <a href="<?= $sub_link_report; ?>" <?= $sub_url_target; ?> class="m-widget24__stats" style="">
                                                                                                    <?= $h_row['disp_value']; ?>
                                                                                                </a>
                                                                                            </span>
                                                                                            <div class="m--space-10"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                    <?php }
                                                                        }
                                                                    } ?>
                                                                </div>
                                                                <!-- </div> -->
                                                                <!-- </div> -->
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 row mb-3" style="margin-top: 5px;">
                                                                <?php if (!empty($labelListGraph)) : ?>
                                                                    <?php foreach ($labelListGraph as $key => $row): ?>
                                                                        <?php if ($row->div_id == 13) { ?>
                                                                            <div class="col-md-6">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="m-portlet__head-tools">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_user" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="userWiseAuditBar" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 14) { ?>
                                                                            <div class="col-md-6">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="m-portlet__head-tools">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <canvas id="monthWiseBarChart" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 15) { ?>
                                                                            <div class="col-md-6">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="m-portlet__head-tools">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_a" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="areaWiseAuditBar" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="284"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 16) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;height: 650px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body">
                                                                                        <p id="error_m" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="resourceBarChart" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="250px"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 17) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body">
                                                                                        <input type="hidden" name="report_type" value="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" id="report_type">
                                                                                        <?php if (!empty($tagList)) : ?>
                                                                                            <div>
                                                                                                <select class="form-control m-input" style="width: 35%;" id="global_tag_id">
                                                                                                    <option value="">Select Global Tags</option>
                                                                                                    <?php foreach ($tagList as $key => $row) : ?>
                                                                                                        <option value="<?= $row->global_tag_id; ?>" <?= ($tagList[0]->global_tag_id == $row->global_tag_id ? 'selected' : ''); ?>><?= $row->global_tag_name; ?></option>
                                                                                                    <?php endforeach; ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        <?php else : ?>
                                                                                            <p id="error_g">No Data Found!</p>
                                                                                        <?php endif; ?>

                                                                                        <div id="pie_box" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>">

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        <?php } else if ($row->div_id == 18) { ?>
                                                                            <div class="col-md-6">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="m-portlet__head-tools">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_man" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="barChartBreakdown" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="284"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 20) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body">
                                                                                        <?php if (!empty($tagListSubForm)) : ?>
                                                                                            <input type="hidden" name="report_type_sub" value="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" id="report_type_sub">
                                                                                            <div>
                                                                                                <select class="form-control m-input" style="width: 35%;" id="global_tag_sub_id">
                                                                                                    <option value="">Select Global Tags</option>
                                                                                                    <?php foreach ($tagListSubForm as $key => $row) : ?>
                                                                                                        <option value="<?= $row->global_tag_id; ?>" <?= ($tagListSubForm[0]->global_tag_id == $row->global_tag_id ? 'selected' : ''); ?>><?= $row->global_tag_name; ?></option>
                                                                                                    <?php endforeach; ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        <?php else : ?>
                                                                                            <p id="error_box">No Data Found!</p>
                                                                                        <?php endif; ?>
                                                                                        <div id="barBox">

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 25) { ?>
                                                                            <div class="col-md-6">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_d" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="dateWiseBarGraph" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="284"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 27) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;height: 600px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_sc" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="scheduleBarGraph" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="200px"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 36) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;height: 600px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_scu" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="scheduleuser_bargraph" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="200px"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 33) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: auto;">
                                                                                        <p id="error_checksheet_graph" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="checksheet_graph" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="284"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 34) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: auto;">
                                                                                        <p id="error_nc_graph" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="nc_graph" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="284"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                                <!--   <br><br><br><br><br><br><br><br><br><br> -->
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 38) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: auto;">
                                                                                        <p id="error_nc_stack_graph" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="nc_stack_graph" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="284"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                                <!--   <br><br><br><br><br><br><br><br><br><br> -->
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 35) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: auto;">
                                                                                        <p id="error_nc_trend_graph" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="nc_trend_graph" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="284"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                                <!--   <br><br><br><br><br><br><br><br><br><br> -->
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 41) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body">
                                                                                        <?php if (!empty($area_list_new)) : ?>
                                                                                            <div>
                                                                                                <select class="form-control m-input" style="width: 35%;" id="area_id">
                                                                                                    <option value="">Select Area</option>
                                                                                                    <?php foreach ($area_list_new as $akey => $arow) : ?>
                                                                                                        <option value="<?= $arow->department_id; ?>" <?= $area_list_new[1]->department_id == $arow->department_id ? 'selected' : ''; ?>><?= $arow->department_name; ?></option>
                                                                                                    <?php endforeach; ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        <?php else : ?>
                                                                                            <p id="error_box">No Data Found!</p>
                                                                                        <?php endif; ?>
                                                                                        <div id="resource_box">

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 42) { ?>
                                                                            <div class="col-md-12">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body">
                                                                                        <p id="error_score" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="area_graph" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="275"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 31) { ?>
                                                                            <div class="col-md-6">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_score" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="scoringGraph" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="600" height="284"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 47) { ?>
                                                                            <div class="col-md-6">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_supplier" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="supplier_product_control" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="300px" height="150px"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 48) { ?>
                                                                            <div class="col-md-6">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_process_control" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="process_control" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="300px" height="150px"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else if ($row->div_id == 49) { ?>
                                                                            <div class="col-md-6">
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <p id="error_system_controll" style="display: none;">No Data Found!</p>
                                                                                        <canvas id="system_control" rel="<?= isset($row->report_type) ? $row->report_type : '0'; ?>" width="300px" height="150px"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } else { ?>
                                                                            <div class="col-md-6">
                                                                                <!-- <p>test</p> -->
                                                                                <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                    <div class="m-portlet__head">
                                                                                        <div class="m-portlet__head-caption">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text">
                                                                                                    <?= $row->div_display_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="m-portlet__head-tools">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__body" style="height: 420px;">
                                                                                        <canvas id="<?= $graphIds; ?>"></canvas>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } ?>
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                                <?php if (!empty($graph_data->mainform_graph)) : ?>
                                                                    <?php foreach ($graph_data->mainform_graph as $mfg_key => $mfg_v) { ?>
                                                                        <div class="col-md-12">
                                                                            <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                <div class="m-portlet__head">
                                                                                    <div class="m-portlet__head-caption">
                                                                                        <div class="m-portlet__head-title">
                                                                                            <h3 class="m-portlet__head-text">
                                                                                                <?= $mfg_v->title; ?>
                                                                                            </h3>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="m-portlet__head-tools">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__body">
                                                                                    <p id="fvf_error_<?= $mfg_key; ?>" style="display: none;">No Data Found!</p>
                                                                                    <canvas id="fvf_mfg_<?= $mfg_key; ?>" width="1000" height="400"></canvas>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php } ?>
                                                                <?php endif; ?>
                                                                <?php if (isset($hira_graph) && $hira_graph == true && !empty($hira_graph_data)) : ?>
                                                                    <div class="col-md-12">
                                                                        <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                            <div class="m-portlet__head">
                                                                                <div class="m-portlet__head-caption">
                                                                                    <div class="m-portlet__head-title">
                                                                                        <h3 class="m-portlet__head-text">
                                                                                            Hira Graph
                                                                                        </h3>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__head-tools">
                                                                                </div>
                                                                            </div>
                                                                            <div class="m-portlet__body">
                                                                                <canvas id="fvf_hira_graph" width="1000" height="400"></canvas>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <?php if (!empty($labelListTabular)) : ?>
                                                                    <?php foreach ($labelListTabular as $key => $tRow) : ?>
                                                                        <?php if ($tRow->div_id == 19) {
                                                                            if (!empty($tabular_list->tatScoreList)) { ?>
                                                                                <div class="col-md-6">
                                                                                    <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                        <div class="m-portlet__head">
                                                                                            <div class="m-portlet__head-caption">
                                                                                                <div class="m-portlet__head-title">
                                                                                                    <h3 class="m-portlet__head-text">
                                                                                                        <?= $tRow->div_display_label; ?>
                                                                                                        <!-- TAT Scores Userwise -->
                                                                                                    </h3>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="m-portlet__body" style="height: 550px;padding-top: 0px;">
                                                                                            <table class="table table-striped" id="tatScoreTable">
                                                                                                <thead class="table_thead">
                                                                                                    <tr>
                                                                                                        <th class="m-datatable__cell m-datatable__cell--sort">User</th>
                                                                                                        <th class="m-datatable__cell m-datatable__cell--sort">TAT(in Min.)</th>
                                                                                                    </tr>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <?php if (!empty($tabular_list) && !empty($tabular_list->tatScoreList)) : ?>
                                                                                                        <?php foreach ($tabular_list->tatScoreList as $key => $trow) : ?>
                                                                                                            <tr>
                                                                                                                <td><?= $trow->username; ?></td>
                                                                                                                <td><?= ceil($trow->time_avg); ?></td>
                                                                                                            </tr>
                                                                                                        <?php endforeach; ?>
                                                                                                    <?php endif; ?>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                        <?php }
                                                                        } ?>
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                                <?php if (!empty($tag_graph)) : ?>
                                                                    <?php foreach ($tag_graph as $key => $value) : ?>
                                                                        <div class="col-md-4">
                                                                            <div class="m-portlet graph_box" style="margin-top: 5px;">
                                                                                <div class="m-portlet__head row" style="display:flex;">
                                                                                    <div class="col-md-6 mt-4">
                                                                                        <div class="m-portlet__head-caption ">
                                                                                            <div class="m-portlet__head-title">
                                                                                                <h3 class="m-portlet__head-text mt-2 dataTitle">
                                                                                                    <?= $value->graph_label; ?>
                                                                                                </h3>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-6 text-right mt-4" style="display:flex;">
                                                                                        <select class="form-control" onchange="functionFilterTagGraph(<?= $key; ?>,<?= $value->id; ?>)" id="fvf_main_form_id_<?= $key; ?>">
                                                                                            <option value="">Select Form</option>
                                                                                            <?php if (!empty($forms)) : ?>
                                                                                                <?php foreach ($forms as $fkey => $fvalue) : ?>
                                                                                                    <option value="<?= $fvalue->fvf_main_form_id; ?>" <?= $fvalue->fvf_main_form_id == $main_formid ? "selected" : ""; ?>><?= $fvalue->fvf_main_form_name; ?></option>
                                                                                                <?php endforeach; ?>
                                                                                            <?php endif; ?>
                                                                                        </select>
                                                                                    </div>
                                                                                    <div class="m-portlet__head-tools">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__body" id="div_box_<?= $key; ?>">
                                                                                    <p id="tag_error_<?= $key; ?>" style="display: none;">No Data Found!</p>
                                                                                    <canvas id="tag_graph_ids_<?= $key; ?>" width="750" height="300"></canvas>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="col-md-12 row" style="margin-top: 5px;">

                                                            </div>
                                                            <!--  <div class="col-md-12 row" style="margin-top: 5px;">
                                                   
                                                    <div class="col-md-6" style="display: none;">
                                                        <div class="m-portlet" style="margin-top: 5px;">
                                                            <div class="m-portlet__head">
                                                                <div class="m-portlet__head-caption">
                                                                    <div class="m-portlet__head-title">
                                                                        <h3 class="m-portlet__head-text">
                                                                            Machine wise Submission
                                                                        </h3>
                                                                    </div>
                                                                </div>
                                                                <div class="m-portlet__head-tools">
                                                                </div>
                                                            </div>
                                                            <div class="m-portlet__body">
                                                                <p id="error_m" style="display: none;">No Data Found!</p>
                                                                <canvas id="doughnut-chart" width="600" height="284"></canvas>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>  -->
                                                    </div>
                                                </div>
                                            </div>
                                    </section>
                                <?php endif; ?>
                                <?php
                                if ($module_data && count($module_data) > 0) {
                                    foreach ($module_data as $key => $value) {
                                        $section_url = "";
                                        if ($value->modules_url_id == 1390) {
                                            $section_url = $value->url . '?user_id=' . $this->user_id;
                                        } else {
                                            $section_url = $value->url;
                                        } //echo $section_url;
                                ?>

                                        <?php //if($tvalue->disp_new_tab == "0") { 
                                        ?>
                                        <!-- @shraddha- add dynamic class in section tag  -->
                                        <section id="section-bar-<?= $key + 1 ?>" class="<?php echo ($key == 0) ? 'content-current' : ''; ?>">
                                            <div class="row">
                                                <div class="col-md-12"><?php echo $section_url = $url[0]->url; ?>
                                                    <div class="m-portlet m-portlet--mobile">
                                                        <iframe frameborder=0 src="<?= $section_url; ?>" id="myIframe" style="width: 100%;height: <?= $value->height; ?>px;overflow-x: scroll;"></iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                <?php }
                                } //} 
                                //@gunjan@08082024 - add query for getting first dashboard url in ascending order
                                $res_s = $this->db->query("SELECT url FROM modules_url where module_id = $this->module_id and url_status!=1 and is_button_location is null  order by modules_url_id limit 1 ");
                                $url = $res_s->result();
                                ?>
                                <input type="hidden" id="iframeURL" value="<?php echo $url[0]->url; ?>">
                                <!--@end-->

                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Modal -->

<div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">UserWise Audit</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn btn-primary"></button> -->
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>

<?php
if (!$comingSoon) {
?>

    <?php $this->load->view("layout/DatatableJsCss"); ?>
    <script src="<?= site_url(); ?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
    <script src="<?= site_url(); ?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
    <script src="<?= site_url(); ?>assets/externaljscss/chart/chart.js"></script>
    <script src="<?= site_url(); ?>assets/externaljscss/chart/gauge.min.js"></script>
    <script src="<?= site_url(); ?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>

    <script type="text/javascript">
        // @shraddha
        function changeURLSelectBackup(elm) {
            if (elm.value) {
                if (isNaN(elm.value)) {
                    //here elm.value = url
                    // var attrVal = $(elm).attr('rel');
                    var index_id = $(elm).find("option:selected").attr('rel');

                    $("#section-bar-" + index_id).parents(".content-wrap").find(".content-current").removeClass("content-current");
                    $("#section-bar-" + index_id).addClass("content-current");
                    window.open(elm.value, '_blank', 'noopener, noreferrer');
                } else {
                    //here elm.value = tkey id
                    $("#section-bar-" + elm.value).parents(".content-wrap").find(".content-current").removeClass("content-current");
                    $("#section-bar-" + elm.value).addClass("content-current");
                }
            }
        }

        //@gunjan@08082024 -function for change url on basis of select dropdown
        //@maulik@27082024 -pass value parameter for open report url in new tab based on disp_new_tab value
        function changeURLSelect(elm, hasRun, value) {
            var selectedOption = value.options[value.selectedIndex];
            var url = selectedOption.value;
            var newTab = selectedOption.getAttribute('data-new-tab');

            if (newTab === "1") {
                // Open in a new tab
                window.open(url, '_blank', 'noopener,noreferrer');
            } // end@maulik@27082024 
            dashboardUrl(elm, hasRun);
        }
        //end

        //@gunjan@08082024 - call a function on load with first select dropdown value for iframe
        var iframeURL = $('#iframeURL').val(); // get first url value in hidden textfeild
        window.onload = function() {
            if (!localStorage.getItem('firstLoadDone')) { //first value of select dropdown will be call only of first time page load
                localStorage.removeItem('currentUrl');
                // Function runs only on the first page load
                dashboardUrl(iframeURL, false);

                // Set the flag in localStorage to indicate the function has run
                localStorage.setItem('firstLoadDone', 'true');
            } else { // after first load session currentUrl value will be load while refreshing the page.
                var currentUrl = localStorage.getItem('currentUrl');

                if (currentUrl) {
                    var iframeURL1 = currentUrl;
                } else {
                    iframeURL1 = $('#iframeURL').val();
                }

                dashboardUrl(iframeURL1, false);
            }

        };

        // delete currentUrl which store in localStorage on click of anchor tag
        document.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                localStorage.removeItem('currentUrl');
            });
        });

        // function dashboardUrl1(iframeURL)
        // { 
        //     if(iframeURL)
        //     {  
        //         $('#myIframe').attr('src', iframeURL);

        //     }
        // }
        function dashboardUrl(iframeURL, hasRun) // function to call dashboard url as per first load and as per select dropdown
        {
            if (!hasRun) {
                hasRun = true;
                $('#myIframe').attr('src', iframeURL);
                localStorage.currentUrl = iframeURL;
            }
        }
        //end
    </script>
    <script type="text/javascript">
        function randomColorStatics() {
            const colorsArray = ["#b30000", "#7c1158", "#4421af", "#1a53ff", "#0d88e6", "#00b7c7", "#5ad45a", "#8be04e", "#ebdc78", "#012749", "#198038", "#ee538b", "#8a3800", "#002d9c", "#9b19f5", "#ffa300"];
            const random = Math.floor(Math.random() * colorsArray.length);
            return colorsArray[random];
        }

        function functionchangeURL(url) {
            window.open(url, '_blank');
        }
    </script>
    <script type="text/javascript">
        $("table.boostrapTable").dataTable();
        $('#tatScoreTable').dataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [{
                    extend: 'excel',
                    text: 'Export to Excel'
                } //'excel'
            ],
            aoColumnDefs: [{
                bSortable: false,
                aTargets: [-1]
            }]
        });
        $('#sku_table, #sku_sub_table').dataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [{
                    extend: 'excel',
                    text: 'Export to Excel'
                } //'excel'
            ],
        });

        function getRandomColor() {
            const colorsArray = ["rgba(255, 99, 132, 0.2)", "rgba(54, 162, 235, 0.2)", "rgba(255, 206, 86, 0.2)", "rgba(75, 192, 192, 0.2)", "rgba(153, 102, 255, 0.2)", "rgba(255, 159, 64, 0.2)"];
            const random = Math.floor(Math.random() * colorsArray.length);
            return colorsArray[random];
        }

        function getRandomBorderColor(back_color) {
            var objArray = {
                "rgba(255, 99, 132, 0.2)": "rgba(255, 99, 132, 1)",
                "rgba(54, 162, 235, 0.2)": "rgba(54, 162, 235, 1)",
                "rgba(255, 206, 86, 0.2)": "rgba(255, 206, 86, 1)",
                "rgba(75, 192, 192, 0.2)": "rgba(75, 192, 192, 1)",
                "rgba(153, 102, 255, 0.2)": "rgba(153, 102, 255, 1)",
                "rgba(255, 159, 64, 0.2)": "rgba(255, 159, 64, 1)"
            };
            return objArray[back_color];
        }

        function newrandomcolor() {
            const color_list = ["#003399", "#ff0066", "#009933", "#663300", "#00ff00", "#669999", "#003300", "#996633", "#660033"];
            const random = Math.floor(Math.random() * color_list.length);
            return color_list[random];
        }
    </script>
    <script>
        (function() {
            if ($('.tabs').length) {
                [].slice.call(document.querySelectorAll('.tabs')).forEach(function(el) {
                    console.log(el);
                    new CBPFWTabs(el);
                });
            }
        })();
    </script>
    <script type="text/javascript">
        /*
    var BootstrapDaterangepicker = function () {
        var demos = function () {
            $('#m_daterangepicker_1').daterangepicker({
                buttonClasses: 'm-btn btn',
                applyClass: 'btn-primary',
                cancelClass: 'btn-secondary'
            }, function(start, end, label) {
                $('#m_daterangepicker_1 .form-control').val( start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
                $("#start_date").val(start.format('MM/D/YYYY'));
                $("#end_date").val(end.format('MM/D/YYYY'));
            });
        }
        return {
            init: function() {
                demos(); 
            }
        };
    }();
    jQuery(document).ready(function() {    
        BootstrapDaterangepicker.init();
    });
    */
        function getRandomColor() {
            const colorsArray = ["rgba(255, 99, 132, 0.2)", "rgba(54, 162, 235, 0.2)", "rgba(255, 206, 86, 0.2)", "rgba(75, 192, 192, 0.2)", "rgba(153, 102, 255, 0.2)", "rgba(255, 159, 64, 0.2)"];
            const random = Math.floor(Math.random() * colorsArray.length);
            return colorsArray[random];
        }

        function getRandomBorderColor(back_color) {
            var objArray = {
                "rgba(255, 99, 132, 0.2)": "rgba(255, 99, 132, 1)",
                "rgba(54, 162, 235, 0.2)": "rgba(54, 162, 235, 1)",
                "rgba(255, 206, 86, 0.2)": "rgba(255, 206, 86, 1)",
                "rgba(75, 192, 192, 0.2)": "rgba(75, 192, 192, 1)",
                "rgba(153, 102, 255, 0.2)": "rgba(153, 102, 255, 1)",
                "rgba(255, 159, 64, 0.2)": "rgba(255, 159, 64, 1)"
            };
            return objArray[back_color];
        }
    </script>
    <script type="text/javascript">
        <?php if (!empty($tag_graph)) : ?>
            <?php foreach ($tag_graph as $key => $tagval) : ?>
                var graph_id = "tag_graph_ids_" + "<?= $key; ?>";
                var tag_error = "#tag_error_" + "<?= $key; ?>";
                <?php if (!empty($tagval->question_list)) : ?>
                    var year_labels = [];
                    var data_labels = [];
                    var dataList_obj = [];
                    var label_string = "<?= $tagval->question_list->question_name; ?>";
                    <?php if (!empty($tagval->question_list->ans_object)) : ?>
                        <?php foreach ($tagval->question_list->ans_object as $key => $tag_dat) : ?>
                            year_labels.push("<?= (!empty($tag_dat->month_year) ? $tag_dat->month_year : ''); ?>");
                            data_labels.push(<?= (!empty($tag_dat->answer) ? $tag_dat->answer : 0); ?>);
                        <?php endforeach; ?>
                    <?php endif; ?>
                    var back_ground_color = randomColorStatics();
                    var data_obj = {
                        label: label_string,
                        backgroundColor: back_ground_color,
                        borderColor: back_ground_color,
                        borderWidth: 1,
                        data: data_labels,
                        fill: false
                    };
                    dataList_obj.push(data_obj);
                    new Chart(document.getElementById(graph_id), {
                        type: 'bar',
                        data: {
                            labels: year_labels,
                            datasets: dataList_obj
                        },
                        options: {
                            legend: {
                                display: false
                            },
                            title: {
                                display: false,
                                text: ''
                            },
                        }
                    });
                <?php else : ?>
                    $(tag_error).show();
                    $("canvas#" + graph_id).remove();
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        function functionFilterTagGraph(index_item = "0", labels_id) {
            var graph_id = "tag_graph_ids_" + index_item;
            var div_box = "div_box_" + index_item;
            $("canvas#" + graph_id).remove();
            var tag_error = "#tag_error_" + index_item;
            var selectd_form_id = "#fvf_main_form_id_" + index_item;
            var fvf_main_form_id = $(selectd_form_id).find("option:selected").val();
            if (fvf_main_form_id == undefined && fvf_main_form_id == "") {
                alert("Please select main form!");
                return false;
            }
            $.ajax({
                url: site_url + "admin/form_via_form/DashboardFormViaFormController/filterTagGraph",
                type: "get",
                data: {
                    fvf_main_form_id: fvf_main_form_id,
                    labels_id: labels_id
                },
                success: function(response) {
                    var TagData = JSON.parse(response);
                    if (TagData != false) {
                        $("div#" + div_box).append('<canvas id="' + graph_id + '" width="750" height="300" ></canvas>');
                        var questionList = TagData.question_list;
                        if (questionList != false && questionList !== undefined) {
                            $(tag_error).hide();
                            var year_labels = [];
                            var data_labels = [];
                            var dataList_obj = [];
                            var label_string = questionList.question_name;
                            var answer_obj = questionList.ans_object;
                            for (var i in answer_obj) {
                                year_labels.push(answer_obj[i].month_year);
                                data_labels.push(answer_obj[i].answer);
                            }
                            var back_ground_color = randomColorStatics();
                            var data_obj = {
                                label: label_string,
                                backgroundColor: back_ground_color,
                                borderColor: back_ground_color,
                                borderWidth: 1,
                                data: data_labels,
                                fill: false
                            };
                            dataList_obj.push(data_obj);
                            new Chart(document.getElementById(graph_id), {
                                type: 'bar',
                                data: {
                                    labels: year_labels,
                                    datasets: dataList_obj
                                },
                                options: {
                                    legend: {
                                        display: false
                                    },
                                    title: {
                                        display: false,
                                        text: ''
                                    },
                                }
                            });
                        } else {
                            $("canvas#" + graph_id).remove();
                            $(tag_error).show();
                        }
                    }
                }
            });
        }
    </script>
    <script type="text/javascript">
        <?php
        function searchForId($id, $array)
        {
            foreach ($array as $key => $val) {
                if ($val->div_id == $id) {
                    return true;
                    exit();
                }
            }
            return false;
        }
        ?>


        /*Resource wise Schedule planned vs Actual*/
        <?php $area_auditschedule = searchForId('42', $labelListGraph);
        if ($area_auditschedule == true) { ?>
            areaWiseSchedulePlannedVsActual();
        <?php } ?>;

        $("#area_id").on("change", function() {
            $("canvas#resourcewiseplannedVsactual").remove();
            resourceWiseSchedulPlannedVsAcual();
        });
        $(document).ready(function() {
            <?php if (!empty($area_list_new)) : ?>
                resourceWiseSchedulPlannedVsAcual();
            <?php endif; ?>
        });

        function resourceWiseSchedulPlannedVsAcual() {
            var area_id = $("#area_id").val();
            var start_date = "<?= (!empty($start_date) ? $start_date : ''); ?>";
            var end_date = "<?= (!empty($end_date) ? $end_date : ''); ?>";
            var month = "<?= (!empty($month) ? $month : ''); ?>";
            var year = "<?= (!empty($year) ? $year : ''); ?>";
            $.ajax({
                url: site_url + "admin/form_via_form/DashboardFormViaFormController/resourceWisePlannedVsActual",
                type: "get",
                data: {
                    area_id: area_id,
                    start_date: start_date,
                    end_date: end_date,
                    month: month,
                    year: year
                },
                success: function(data) {
                    var jdata = $.parseJSON(data);
                    $("div#resource_box").append('<canvas id="resourcewiseplannedVsactual" width="600px" height="200px"></canvas>');
                    var resourceList = [];
                    var plannedAduit = [];
                    var actualAudit = [];
                    var dataset_arr = [];
                    for (var i in jdata) {
                        resourceList.push(jdata[i].location_name);
                        plannedAduit.push(jdata[i].planned_audit);
                        actualAudit.push(jdata[i].actual_audit);
                    }
                    var data_obj = {
                        label: 'Planned Audit',
                        backgroundColor: '#EBE534',
                        borderColor: '#EBE534',
                        borderWidth: 1,
                        data: plannedAduit,
                        fill: false
                    };
                    dataset_arr.push(data_obj);
                    var back_ground_color = randomColorStatics();
                    var border_color = back_ground_color;
                    var data_obj = {
                        label: 'Actual Audit',
                        backgroundColor: '#13D433',
                        borderColor: '#13D433',
                        borderWidth: 1,
                        data: actualAudit,
                        fill: false
                    };
                    dataset_arr.push(data_obj);
                    new Chart(document.getElementById("resourcewiseplannedVsactual"), {
                        type: 'bar',
                        data: {
                            labels: resourceList,
                            datasets: dataset_arr
                        },
                        options: {
                            legend: {
                                display: false
                            },
                            title: {
                                display: false,
                                text: 'Hira Graph'
                            },
                            responsive: true,
                            scales: {
                                x: {
                                    stacked: true,
                                },
                                y: {
                                    stacked: true
                                }
                            }
                        }
                    });
                }
            });
        }

        function areaWiseSchedulePlannedVsActual() {
            var start_date = "<?= (!empty($start_date) ? $start_date : ''); ?>";
            var end_date = "<?= (!empty($end_date) ? $end_date : ''); ?>";
            var month = "<?= (!empty($month) ? $month : ''); ?>";
            var year = "<?= (!empty($year) ? $year : ''); ?>";
            $.ajax({
                url: site_url + "admin/form_via_form/DashboardFormViaFormController/areaWisePlannedVsActual",
                type: "get",
                data: {
                    start_date: start_date,
                    end_date: end_date,
                    month: month,
                    year: year
                },
                success: function(data) {
                    if (data != "false") {
                        var jdata = $.parseJSON(data);
                        var department_name = [];
                        var plannedAduit = [];
                        var actualAudit = [];
                        var dataset_arr = [];
                        for (var i in jdata) {
                            department_name.push(jdata[i].department_name);
                            plannedAduit.push(jdata[i].planned_audit);
                            actualAudit.push(jdata[i].actual_audit);
                        }
                        var data_obj = {
                            label: 'Planned Audit',
                            backgroundColor: '#EBE534',
                            borderColor: '#EBE534',
                            borderWidth: 1,
                            data: plannedAduit,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                        var back_ground_color = randomColorStatics();
                        var border_color = back_ground_color;
                        var data_obj = {
                            label: 'Actual Audit',
                            backgroundColor: '#13D433',
                            borderColor: '#13D433',
                            borderWidth: 1,
                            data: actualAudit,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                        new Chart(document.getElementById("area_graph"), {
                            type: 'bar',
                            data: {
                                labels: department_name,
                                datasets: dataset_arr
                            },
                            options: {
                                legend: {
                                    display: false
                                },
                                title: {
                                    display: false,
                                    text: 'Hira Graph'
                                },
                                responsive: true,
                                scales: {
                                    x: {
                                        stacked: true,
                                    },
                                    y: {
                                        stacked: true
                                    }
                                }
                            }
                        });
                    }
                }
            });
        }
        /*end */

        <?php if (isset($hira_graph) && $hira_graph == true && !empty($hira_graph_data)) : ?>

            var labels = [];
            var total_sub = [];
            var lab_xaxix = [];
            var data_y = [];
            var dataset_arr = [];
            var insignificant_risk = [];
            var significant_risk = [];
            var intolerable_risk = [];
            var tolerable_risk = [];
            <?php foreach ($hira_graph_data as $Hkey => $Hrow) { ?>

                labels.push("<?= $Hrow['category']; ?>");
                insignificant_risk.push("<?= $Hrow['insignificant_risk']; ?>");
                intolerable_risk.push("<?= $Hrow['intolerable_risk']; ?>");
                tolerable_risk.push("<?= $Hrow['tolerable_risk']; ?>");
                significant_risk.push("<?= $Hrow['significant_risk']; ?>");
            <?php } ?>
            var back_ground_color = randomColorStatics();
            var border_color = back_ground_color;
            var data_obj = {
                label: 'Insignificant risk',
                backgroundColor: '#002443',
                borderColor: '#002443',
                borderWidth: 1,
                data: insignificant_risk,
                fill: false
            };
            dataset_arr.push(data_obj);
            var back_ground_color = randomColorStatics();
            var border_color = back_ground_color;
            var data_obj = {
                label: 'Intolerable risk',
                backgroundColor: '#00288C',
                borderColor: '#00288C',
                borderWidth: 1,
                data: intolerable_risk,
                fill: false
            };
            dataset_arr.push(data_obj);
            var back_ground_color = randomColorStatics();
            var border_color = back_ground_color;
            var data_obj = {
                label: 'Tolerable risk',
                backgroundColor: '#A10000',
                borderColor: '#A10000',
                borderWidth: 1,
                data: tolerable_risk,
                fill: false
            };
            dataset_arr.push(data_obj);

            var data_obj = {
                label: 'Significant risk',
                backgroundColor: '#D811F2',
                borderColor: '#D811F2',
                borderWidth: 1,
                data: significant_risk,
                fill: false
            };
            dataset_arr.push(data_obj);

            new Chart(document.getElementById("fvf_hira_graph"), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: dataset_arr
                },
                options: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Hira Graph'
                    },
                    responsive: true,
                    scales: {
                        x: {
                            stacked: true,
                        },
                        y: {
                            stacked: true
                        }
                    }
                }
            });
        <?php endif; ?>

        <?php


        $userListArray = array();
        $userAuditArray = array();
        $userId = array();
        $monthyearArray = array();
        $monthAuditArray = array();
        $machineAudit = array();
        $machineResource = array();

        $areaAudit = array();
        $areaDepartment = array();
        $area_ids = array();

        $manAudit = array();
        $manName = array();

        $datelistArray = array();
        $audit_datewiseArray = array();

        $task_responsibility_id = array();
        $task_user_id = array();
        $location_id = array();

        $checksheetName = array();
        $checksheet_total_schedule = array();
        $checksheet_total_submition = array();
        $fvf_main_form_id_submition = array();
        $fvf_schedule_id = array();

        $monthLabel = array();
        $score_percent = array();
        // scheduleBarGraph

        ?>
        <?php if (!empty($graph_data->scoringList)) : ?>
            <?php foreach ($graph_data->scoringList as $key => $row) : ?>
                <?php
                $monthLabel[] = date("F-Y", strtotime($row->created_at));
                $score_percent[] = (!empty($row->score_percent) ? $row->score_percent : 0);
                ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($graph_data->scheduleList)) : ?>
            <?php foreach ($graph_data->scheduleList as $key => $row) : ?>
                <?php
                $checksheetName[] =  $row->fvf_main_form_name;
                $checksheet_total_schedule[] =  $row->total_schedule;
                $checksheet_total_submition[] =  $row->total_submition;
                $fvf_main_form_id_submition[] =  $row->fvf_main_form_id;
                $fvf_schedule_id[] =  $row->fvf_schedule_id;
                ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!empty($graph_data->dateWiseAudit)) : ?>
            <?php foreach ($graph_data->dateWiseAudit as $key => $row) : ?>
                <?php
                $datelistArray[] =  $row->date_list;
                $audit_datewiseArray[] =  $row->total_audit;
                ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($graph_data->userAuditList)) : ?>
            <?php foreach ($graph_data->userAuditList as $key => $row) : ?>
                <?php
                $userAuditArray[] =  $row->total_audit;
                $userListArray[] =  $row->username;
                $userId[] = $row->user_id;
                ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($graph_data->useraudit_type)) { ?>
            var useraudit_type = "<?= $graph_data->useraudit_type; ?>";
        <?php } else { ?>
            var useraudit_type = "bar";
        <?php } ?>

        <?php if (!empty($graph_data->que_mainform_type)) { ?>
            var que_mainform_type = "<?= $graph_data->que_mainform_type; ?>";
        <?php } else { ?>
            var que_mainform_type = "bar";
        <?php } ?>

        <?php if (!empty($graph_data->que_subform_type)) { ?>
            var que_subform_type = "<?= $graph_data->que_subform_type; ?>";
        <?php } else { ?>
            var que_subform_type = "bar";
        <?php } ?>

        <?php if (!empty($graph_data->monthAuditList)) : ?>
            <?php foreach ($graph_data->monthAuditList as $key => $row) : ?>
                <?php
                if (!empty($row->total_audit)) {
                    $monthAuditArray[] =  $row->total_audit;
                    $monthyearArray[] =  $row->year_month;
                }
                ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!empty($graph_data->machineAudit)) : ?>
            <?php foreach ($graph_data->machineAudit as $key => $row) : ?>
                <?php
                $machineAudit[] =  $row->total_audit;
                $machineResource[] =  $row->location_name;
                $location_id[] =  $row->location_id;
                ?>
            <?php endforeach; ?>
        <?php else : ?>
            $("#error_m").show();
        <?php endif; ?>
        <?php if (!empty($graph_data->userbreakdownAudit)) : ?>
            <?php foreach ($graph_data->userbreakdownAudit as $key => $row) : ?>
                <?php
                $manAudit[] =  $row->total_audit;
                $manName[] =  $row->username;
                $task_responsibility_id[] = $row->task_responsibility_id;
                $task_user_id[] = $row->user_id;
                ?>
            <?php endforeach; ?>
        <?php else : ?>
            $("#error_man").show();
        <?php endif; ?>

        <?php if (!empty($graph_data->areaAudit)) : ?>
            <?php foreach ($graph_data->areaAudit as $key => $row) : ?>
                <?php
                $areaAudit[] =  $row->total_audit;
                $areaDepartment[] =  $row->department_name;
                $area_ids[] =  $row->department_id;
                ?>
            <?php endforeach; ?>
        <?php else : ?>
            $("#error_a").show();
        <?php endif; ?>


        var monthLable = <?= json_encode($monthyearArray); ?>;
        var auditData = <?= json_encode($monthAuditArray); ?>;
        var machineAudit = <?= json_encode($machineAudit); ?>;
        var machineResource = <?= json_encode($machineResource); ?>;
        var location_id = <?= json_encode($location_id); ?>;
        var areaAudit = <?= json_encode($areaAudit); ?>;
        var area_ids = <?= json_encode($area_ids); ?>;
        var areaDepartment = <?= json_encode($areaDepartment); ?>;
        var labelsArray = <?= json_encode($userListArray); ?>;
        var userId = <?= json_encode($userId); ?>;
        var dataArray = <?= json_encode($userAuditArray); ?>;
        var manName = <?= json_encode($manName); ?>;
        var manAudit = <?= json_encode($manAudit); ?>;
        var task_user_id = <?= json_encode($task_user_id); ?>;
        var task_responsibility_id = <?= json_encode($task_responsibility_id); ?>;
        var datelistArray = <?= json_encode($datelistArray); ?>;
        var audit_datewiseArray = <?= json_encode($audit_datewiseArray); ?>;

        var checksheetName = <?= json_encode($checksheetName); ?>;
        var checksheet_total_schedule = <?= json_encode($checksheet_total_schedule); ?>;
        var checksheet_total_submition = <?= json_encode($checksheet_total_submition); ?>;
        var fvf_main_form_id_submition = <?= json_encode($fvf_main_form_id_submition); ?>;
        var fvf_schedule_id = <?= json_encode($fvf_schedule_id); ?>;

        // start Checksheet Wise NC Trend
        if ($("#nc_trend_graph").length) {
            <?php $chartStatus = searchForId('35', $labelListGraph); ?>;
            <?php if (!empty($graph_data->checksheet_wise_nc) && $chartStatus == true) { ?>
                var labels = [];
                var total_sub = [];
                var lab_xaxix = [];
                var data_y = [];
                var dataset_arr = [];
                var nc_open = [];
                var nc_closed = [];
                var nc_pending = [];
                <?php foreach ($graph_data->checksheet_wise_nc as $nc_key => $nc_row) { ?>

                    labels.push("<?= $nc_row->fvf_main_form_name; ?>");
                    nc_open.push("<?= $nc_row->nc_open; ?>");
                    nc_closed.push("<?= $nc_row->nc_closed; ?>");
                    nc_pending.push("<?= $nc_row->nc_pending; ?>");
                <?php } ?>
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: 'NC Raised',
                    backgroundColor: '#002443',
                    borderColor: '#002443',
                    borderWidth: 1,
                    data: nc_open,
                    fill: false
                };
                dataset_arr.push(data_obj);
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: 'NC Closed',
                    backgroundColor: '#00288C',
                    borderColor: '#00288C',
                    borderWidth: 1,
                    data: nc_closed,
                    fill: false
                };
                dataset_arr.push(data_obj);
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: 'NC Pending',
                    backgroundColor: '#A10000',
                    borderColor: '#A10000',
                    borderWidth: 1,
                    data: nc_pending,
                    fill: false
                };
                dataset_arr.push(data_obj);
                new Chart(document.getElementById("nc_trend_graph"), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: dataset_arr
                    },
                    options: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Checksheet Wise NC Trend'
                        }
                    }
                });
            <?php } else { ?>
                $("#error_nc_trend_graph").show();
            <?php } ?>
        }

        if ($("#supplier_product_control").length) {
            <?php $chartStatus = searchForId('47', $labelListGraph); ?>;
            <?php if ($chartStatus == true) : ?>
                new Chart(document.getElementById("supplier_product_control"), {
                    type: 'radar',
                    data: {
                        labels: ["QGFI", "PDI", "Product Layout", "Product Testing", "Product Traceability", "NC Control", "Instrument System"],
                        datasets: [{
                            label: 'Product',
                            data: [100, 80, 60, 40, 20, 88, 90],
                            fill: true,
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            borderColor: 'rgb(255, 99, 132)',
                            pointBackgroundColor: 'rgb(255, 99, 132)',
                            pointBorderColor: '#fff',
                            pointHoverBackgroundColor: '#fff',
                            pointHoverBorderColor: 'rgb(255, 99, 132)'
                        }]

                    },
                    options: {
                        responsive: true,
                        scaleBeginAtZero: true,
                        title: {
                            display: false,
                            text: 'Product Control'
                        },
                        legend: {
                            display: true,
                            position: 'left'
                        }
                    }
                });
            <?php endif; ?>
        }
        // process controll
        if ($("#process_control").length) {
            <?php $chartStatus = searchForId('48', $labelListGraph); ?>;
            <?php if ($chartStatus == true) : ?>
                new Chart(document.getElementById("process_control"), {
                    type: 'radar',
                    data: {
                        labels: ["PQCS & PFMEA", "Process Monitoring", "Process Qualification", "Process Capability", "Process Standard", "Audit Management", "Supplier Management"],
                        datasets: [{
                            label: 'Product Control',
                            data: [90, 85, 70, 50, 20, 88, 100],
                            fill: true,
                            backgroundColor: 'rgba(179,181,198,0.2)',
                            borderColor: 'rgba(179,181,198,1)',
                            pointBackgroundColor: 'rgba(179,181,198,1)',
                            pointBorderColor: '#fff',
                            pointHoverBackgroundColor: '#fff',
                            pointHoverBorderColor: 'rgb(255, 99, 132)'
                        }]

                    },
                    options: {
                        responsive: true,
                        scaleBeginAtZero: true,
                        title: {
                            display: false,
                            text: 'Product Control'
                        },
                        legend: {
                            display: true,
                            position: 'left'
                        }
                    }
                });
            <?php endif; ?>
        }
        // System controll
        if ($("#system_control").length) {
            <?php $chartStatus = searchForId('47', $labelListGraph); ?>;
            <?php if ($chartStatus == true) : ?>
                new Chart(document.getElementById("system_control"), {
                    type: 'radar',
                    data: {
                        labels: ["Management Commitment", "Change Management", "New Product Development", "Human Resource", "Tool Maintenance", "Machine Maintenance", "Production Scheduling", "Inventory Management"],
                        datasets: [{
                            label: 'System Control',
                            data: [95, 80, 60, 40, 100, 88, 80, 100],
                            fill: true,
                            backgroundColor: 'rgba(60,186,159,0.2)',
                            borderColor: 'rgba(60,186,159,1)',
                            pointBackgroundColor: 'rgba(60,186,159,1)',
                            pointBorderColor: '#fff',
                            pointHoverBackgroundColor: '#fff',
                            pointHoverBorderColor: 'rgba(60,186,159)'
                        }]

                    },
                    options: {
                        responsive: true,
                        scaleBeginAtZero: true,
                        title: {
                            display: true,
                            text: 'Product Control'
                        },
                        legend: {
                            display: true,
                            position: 'left'
                        }
                    }
                });
            <?php endif; ?>
        }

        // end Checksheet Wise NC Trend
        if ($("#nc_graph").length) {
            <?php $chartStatus = searchForId('34', $labelListGraph); ?>;
            <?php if (!empty($graph_data->nc_trends) && $chartStatus == true) : ?>
                var labels = [];
                var total_sub = [];
                var lab_xaxix = [];
                var data_y = [];
                var dataset_arr = [];
                var nc_open = [];
                var nc_closed = [];
                var nc_pending = [];
                var j_count = 1;
                <?php foreach ($graph_data->nc_trends as $key => $row) : ?>
                    labels.push("<?= $row->year_month; ?>");
                    nc_open.push("<?= $row->nc_open; ?>");
                    nc_closed.push("<?= $row->nc_closed; ?>");
                    nc_pending.push("<?= $row->nc_pending; ?>");
                    j_count++;
                <?php endforeach; ?>
                // var back_ground_color = getRandomColor();
                // var border_color = getRandomBorderColor(back_ground_color); 
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: 'NC Raised',
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data: nc_open,
                    fill: false
                };
                dataset_arr.push(data_obj);
                // var back_ground_color = getRandomColor();
                // var border_color = getRandomBorderColor(back_ground_color);
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: 'NC Closed',
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data: nc_closed,
                    fill: false
                };
                dataset_arr.push(data_obj);
                // var back_ground_color = getRandomColor();
                // var border_color = getRandomBorderColor(back_ground_color);
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: 'NC Pending',
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data: nc_pending,
                    fill: false
                };
                dataset_arr.push(data_obj);
                new Chart(document.getElementById("nc_graph"), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: dataset_arr
                    },
                    options: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Month Wise NC Trend'
                        }
                    }
                });
                $("#error_nc_graph").hide();
            <?php else : ?>
                $("#error_nc_graph").show();
            <?php endif; ?>
        }
        // end Checksheet Wise NC Trend
        if ($("#nc_stack_graph").length) {
            <?php $chartStatus = searchForId('38', $labelListGraph); ?>;
            <?php if (!empty($graph_data->nc_trends) && $chartStatus == true) : ?>
                var labels = [];
                var total_sub = [];
                var lab_xaxix = [];
                var data_y = [];
                var dataset_arr = [];
                var nc_open = [];
                var nc_closed = [];
                var nc_pending = [];
                var j_count = 1;
                <?php foreach ($graph_data->nc_trends as $key => $row) : ?>
                    labels.push("<?= $row->year_month; ?>");
                    nc_open.push("<?= $row->nc_open; ?>");
                    nc_closed.push("<?= $row->nc_closed; ?>");
                    nc_pending.push("<?= $row->nc_pending; ?>");
                    j_count++;
                <?php endforeach; ?>
                // var back_ground_color = getRandomColor();
                // var border_color = getRandomBorderColor(back_ground_color); 
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: 'NC Raised',
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data: nc_open,
                    fill: false
                };
                dataset_arr.push(data_obj);
                // var back_ground_color = getRandomColor();
                // var border_color = getRandomBorderColor(back_ground_color);
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: 'NC Closed',
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data: nc_closed,
                    fill: false
                };
                dataset_arr.push(data_obj);
                // var back_ground_color = getRandomColor();
                // var border_color = getRandomBorderColor(back_ground_color);
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: 'NC Pending',
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data: nc_pending,
                    fill: false
                };
                dataset_arr.push(data_obj);
                new Chart(document.getElementById("nc_stack_graph"), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: dataset_arr
                    },
                    options: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Month Wise NC Trend'
                        },
                        responsive: true,
                        scales: {
                            x: {
                                stacked: true,
                            },
                            y: {
                                stacked: true
                            }
                        }
                    }
                });
                $("#error_nc_stack_graph").hide();
            <?php else : ?>
                $("#error_nc_stack_graph").show();
            <?php endif; ?>
        }
        if ($("#checksheet_graph").length) {
            <?php $chartStatus = searchForId('33', $labelListGraph); ?>;
            <?php if (!empty($graph_data->checksheetSubmition) && $chartStatus == true) : ?>
                var labels = [];
                var total_sub = [];
                var lab_xaxix = [];
                var data_y = [];
                var dataset_arr = [];
                var lables_x = [];
                <?php foreach ($graph_data->checksheetSubmition as $key => $row) : ?>
                    labels.push("<?= $row->fvf_main_form_name; ?>");
                    data_y.push("<?= $row->total_submission; ?>");

                    lables_x.push("<?= $row->fvf_main_form_name; ?>");
                    // data_y = "<?= $row->total_submission; ?>";


                <?php endforeach; ?>
                // var back_ground_color = getRandomColor();
                // var border_color = getRandomBorderColor(back_ground_color);
                var back_ground_color = randomColorStatics();
                var border_color = back_ground_color;
                var data_obj = {
                    label: "Checksheet wise submission",
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data: data_y,
                    fill: false
                };
                dataset_arr.push(data_obj);
                new Chart(document.getElementById("checksheet_graph"), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: dataset_arr
                    },
                    options: {
                        legend: {
                            display: false
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        title: {
                            display: false,
                            text: 'Checksheet wise submission'
                        }
                    }
                });
                $("#error_checksheet_graph").hide();
            <?php else : ?>
                $("#error_checksheet_graph").show();
            <?php endif; ?>
        }
        if ($("#scoringGraph").length) {
            // scoringGraph
            <?php $chartStatus = searchForId('31', $labelListGraph); ?>;
            <?php if (!empty($monthLabel) && !empty($score_percent) && !empty($chartStatus)) : ?>
                // Bar chart
                var monthLabel = <?= json_encode($monthLabel); ?>;
                var score_percent = <?= json_encode($score_percent); ?>;
                new Chart(document.getElementById("scoringGraph"), {
                    type: 'bar',
                    data: {
                        labels: monthLabel,
                        datasets: [{
                            label: "Scoring %",
                            data: score_percent,
                            backgroundColor: [
                                '#b30000',
                                '#7c1158',
                                '#4421af',
                                '#1a53ff',
                                '#0d88e6',
                                '#00b7c7',
                                '#5ad45a'
                            ],
                            borderColor: [
                                '#b30000',
                                '#7c1158',
                                '#4421af',
                                '#1a53ff',
                                '#0d88e6',
                                '#00b7c7',
                                '#5ad45a'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Scoring % Graph'
                        }
                        // onClick: function(evt) {
                        //     const points = this.getElementsAtEventForMode(evt, 'nearest', { intersect: true }, true);
                        //     if (points.length) {
                        //         const firstPoint = points[0];
                        //         var task_responsibility_id_ = task_responsibility_id[firstPoint.index];
                        //         var task_user_id_ = task_user_id[firstPoint.index];
                        //         var element_graph_ype = $("#barChartBreakdown").attr('rel');
                        //         if(element_graph_ype == 2){
                        //             window.open(site_url+"admin/dashboard/report/checksheetaudit/list?task_responsibility_id="+task_responsibility_id_);
                        //         }else{
                        //             var url_redirect = "<?= $url_link; ?>";
                        //             window.open(url_redirect+"?task_responsibility_id="+task_responsibility_id_);
                        //         }   
                        //     }
                        // }
                    }
                });
            <?php else: ?>
                $("#error_score").show();
            <?php endif; ?>
        }
        if ($("#scheduleBarGraph").length) {
            <?php if (!empty($checksheetName) && !empty($checksheet_total_schedule) && !empty($checksheet_total_submition)) : ?>
                <?php $chartStatus = searchForId('27', $labelListGraph);
                if ($chartStatus) { ?>;

                    // scheduleBarGraph
                    new Chart(document.getElementById("scheduleBarGraph"), {
                        type: 'bar',
                        data: {
                            labels: checksheetName,
                            datasets: [{
                                label: "Total Schedule",
                                data: checksheet_total_schedule,
                                backgroundColor: ['#b30000'],
                                borderColor: ['#b30000'],
                                borderWidth: 1
                            }, {
                                label: "Total Audit",
                                data: checksheet_total_submition,
                                backgroundColor: ['#ebdc78'],
                                borderColor: ['#ebdc78'],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            title: {
                                display: true,
                                text: 'Checksheet Wise Planned/Actual Audits'
                            },
                            onClick: function(evt) {
                                const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                    intersect: true
                                }, true);
                                if (points.length) {
                                    const firstPoint = points[0];
                                    var fvf_main_form_id = fvf_main_form_id_submition[firstPoint.index];
                                    var fvf_scheduleId = fvf_schedule_id[firstPoint.index];
                                    var element_graph_ype = $("#scheduleBarGraph").attr('rel');
                                    if (element_graph_ype == 2) {
                                        window.open(site_url + "admin/dashboard/report/checksheetaudit/list?fvf_main_form_id=" + fvf_main_form_id + "&fvf_schedule_id=" + fvf_scheduleId);
                                    } else {
                                        var url_redirect = "<?= $url_link; ?>";
                                        window.open(site_url + "admin/dashboard/form_via_form/form/audit/" + fvf_main_form_id + "?fvf_schedule_id=" + fvf_scheduleId);
                                    }
                                }
                            }
                        }
                    });
                <?php } ?>
            <?php else : ?>
                $("#error_sc").show();
            <?php endif; ?>
        }
        if ($("#scheduleuser_bargraph").length) {

            var labelList = [];
            var user_ids = [];
            var total_schedule_count = [];
            var total_submition_count = [];
            var dataset_arr = [];
            var pending_audit = [];
            <?php if (!empty($graph_data->schedules_data_user)) : ?>
                <?php $chartStatus = searchForId('36', $labelListGraph);
                if ($chartStatus) {
                    $userarraylist = array();
                    $ids_id = array();
                    foreach ($graph_data->schedules_data_user as $uskey => $us_row) { ?>
                        labelList.push("<?= (!empty($us_row->fvf_main_form_name) ? $us_row->fvf_main_form_name : ''); ?>");
                        total_schedule_count.push(<?= (!empty($us_row->total_schedule) ? $us_row->total_schedule : 0); ?>);
                        total_submition_count.push(<?= (!empty($us_row->total_submition) ? $us_row->total_submition : 0); ?>);
                        pending_audit.push(<?= $us_row->total_schedule - $us_row->total_submition; ?>);
                    <?php if (!empty($us_row->userauditdata)) {

                            foreach ($us_row->userauditdata as $user_key => $user_row) {
                                $user_audit_count = 0;
                                if (!in_array($user_row->user_id, $ids_id)) {
                                    $ids_id[$user_key]['userids'] = $user_row->user_id;
                                    $ids_id[$user_key]['username'] = $user_row->username;
                                }
                                $userarraylist[] = array(
                                    "user_id" => $user_row->user_id,
                                    "username" => $user_row->username,
                                    "user_audit_count" => $user_row->user_audit,
                                );
                            }
                        }
                    } ?>
                    var data_obj = {
                        label: 'Total Schedule',
                        stack: '1',
                        data: total_schedule_count,
                        backgroundColor: '#b30000',
                        borderColor: '#b30000',
                        borderWidth: 1,
                    };
                    dataset_arr.push(data_obj);
                    var data_obj = {
                        label: 'Total Audit',
                        stack: '2',
                        data: total_submition_count,
                        backgroundColor: '#ebdc78',
                        borderColor: '#ebdc78',
                        borderWidth: 1,
                    };
                    dataset_arr.push(data_obj);
                    var data_obj = {
                        label: 'Total Audit Pending',
                        stack: '2',
                        data: pending_audit,
                        backgroundColor: '#05734c',
                        borderColor: '#05734c',
                        borderWidth: 1,
                    };
                    dataset_arr.push(data_obj);
                    <?php foreach ($ids_id as $idskey => $ids) { ?>
                        var usercount = [];
                        <?php
                        foreach ($userarraylist as $pkey => $pvalue) {
                            if ($ids['userids'] == $pvalue['user_id']) { ?>
                                usercount.push(<?= (!empty($pvalue['user_audit_count']) ? $pvalue['user_audit_count'] : 0); ?>);
                        <?php
                            }
                        }
                        ?>
                        var back_ground_color = newrandomcolor();
                        var data_obj = {
                            label: '<?= $ids["username"]; ?>',
                            stack: '3',
                            data: usercount,
                            backgroundColor: back_ground_color,
                            borderColor: back_ground_color,
                            borderWidth: 1,
                        };
                        dataset_arr.push(data_obj);
                    <?php
                    }
                    ?>


                    // scheduleBarGraph
                    new Chart(document.getElementById("scheduleuser_bargraph"), {
                        type: 'bar',
                        data: {
                            labels: labelList,
                            datasets: dataset_arr
                        },
                        options: {
                            title: {
                                display: true,
                                text: 'Checksheet Wise Planned/Actual Audits'
                            },
                            interaction: {
                                intersect: false,
                            },
                            responsive: true,
                            scales: {
                                x: {
                                    stacked: true,
                                },
                                y: {
                                    stacked: true
                                }
                            }
                        }
                    });
                <?php } ?>
            <?php else : ?>
                $("#error_scu").show();
            <?php endif; ?>
        }
        if ($("#monthWiseBarChart").length) {
            <?php if (!empty($monthyearArray) && !empty($monthAuditArray)) : ?>
                // Bar chart
                <?php $chartStatus = searchForId('14', $labelListGraph);
                if ($chartStatus) { ?>;
                    new Chart(document.getElementById("monthWiseBarChart"), {
                        type: 'bar',
                        data: {
                            labels: monthLable,
                            datasets: [{
                                label: "Month Audit",
                                data: auditData,
                                backgroundColor: [
                                    '#ffa300',
                                    '#9b19f5',
                                    '#002d9c',
                                    '#8a3800',
                                    '#ee538b',
                                    '#198038',
                                    '#012749'
                                ],
                                borderColor: [
                                    '#ffa300',
                                    '#9b19f5',
                                    '#002d9c',
                                    '#8a3800',
                                    '#ee538b',
                                    '#198038',
                                    '#012749'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            legend: {
                                display: false
                            },
                            tooltips: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return tooltipItem.yLabel;
                                    }
                                }
                            },
                            title: {
                                display: false,
                                text: 'Month Wise Audit'
                            },
                            onClick: function(evt) {
                                const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                    intersect: true
                                }, true);
                                if (points.length) {
                                    const firstPoint = points[0];
                                    var monthYear = this.data.labels[firstPoint.index];
                                    var value = this.data.datasets[firstPoint.datasetIndex].data[firstPoint.index];
                                    var element_graph_ype = $("#monthWiseBarChart").attr('rel');
                                    if (element_graph_ype == 2) {
                                        window.open(site_url + "admin/dashboard/report/checksheetaudit/list?monthYear=" + monthYear);
                                    } else {
                                        var url_redirect = "<?= $url_link; ?>";
                                        window.open(url_redirect + "?monthYear=" + monthYear);
                                    }
                                }
                            }
                        }
                    });
                <?php } ?>
            <?php endif; ?>
        }
        if ($("#barChartBreakdown").length) {
            <?php if (!empty($manAudit) && !empty($manName)) : ?>
                // Bar chart
                <?php $chartStatus = searchForId('18', $labelListGraph);
                if ($chartStatus) { ?>;
                    new Chart(document.getElementById("barChartBreakdown"), {
                        type: 'bar',
                        data: {
                            labels: manName,
                            datasets: [{
                                label: "NC Closed",
                                data: manAudit,
                                backgroundColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                borderColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                // backgroundColor: [
                                //   'rgba(255, 99, 132, 0.5)',
                                //   'rgba(255, 159, 64, 0.5)',
                                //   'rgba(255, 205, 86, 0.5)',
                                //   'rgba(75, 192, 192, 0.5)',
                                //   'rgba(54, 162, 235, 0.5)',
                                //   'rgba(153, 102, 255, 0.5)',
                                //   'rgba(201, 203, 207, 0.5)'
                                // ],
                                // borderColor: [
                                //   'rgb(255, 99, 132)',
                                //   'rgb(255, 159, 64)',
                                //   'rgb(255, 205, 86)',
                                //   'rgb(75, 192, 192)',
                                //   'rgb(54, 162, 235)',
                                //   'rgb(153, 102, 255)',
                                //   'rgb(201, 203, 207)'
                                // ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            legend: {
                                display: false
                            },
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            title: {
                                display: false,
                                text: 'User wise Breakdown closed'
                            },
                            onClick: function(evt) {
                                const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                    intersect: true
                                }, true);
                                if (points.length) {
                                    const firstPoint = points[0];
                                    var task_responsibility_id_ = task_responsibility_id[firstPoint.index];
                                    var task_user_id_ = task_user_id[firstPoint.index];
                                    var element_graph_ype = $("#barChartBreakdown").attr('rel');
                                    if (element_graph_ype == 2) {
                                        window.open(site_url + "admin/dashboard/report/checksheetaudit/list?task_responsibility_id=" + task_responsibility_id_);
                                    } else {
                                        var url_redirect = "<?= $url_link; ?>";
                                        window.open(url_redirect + "?task_responsibility_id=" + task_responsibility_id_);
                                    }
                                }
                            }
                        }
                    });
                <?php } ?>
            <?php endif; ?>
        }
        if ($("#resourceBarChart").length) {
            <?php if (!empty($machineResource) && !empty($machineAudit)) : ?>
                <?php $chartStatus = searchForId('16', $labelListGraph);
                if ($chartStatus) { ?>;
                    new Chart(document.getElementById("resourceBarChart"), {
                        type: 'bar',
                        data: {
                            labels: machineResource,
                            datasets: [{
                                label: "Resource Audit",
                                data: machineAudit,
                                backgroundColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                borderColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                // backgroundColor: [
                                //   'rgba(255, 99, 132, 0.5)',
                                //   'rgba(255, 159, 64, 0.5)',
                                //   'rgba(255, 205, 86, 0.5)',
                                //   'rgba(75, 192, 192, 0.5)',
                                //   'rgba(54, 162, 235, 0.5)',
                                //   'rgba(153, 102, 255, 0.5)',
                                //   'rgba(201, 203, 207, 0.5)'
                                // ],
                                // borderColor: [
                                //   'rgb(255, 99, 132)',
                                //   'rgb(255, 159, 64)',
                                //   'rgb(255, 205, 86)',
                                //   'rgb(75, 192, 192)',
                                //   'rgb(54, 162, 235)',
                                //   'rgb(153, 102, 255)',
                                //   'rgb(201, 203, 207)'
                                // ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            legend: {
                                display: false
                            },
                            title: {
                                display: true,
                                text: 'Resource wise Submission'
                            },
                            onClick: function(evt) {
                                const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                    intersect: true
                                }, true);
                                if (points.length) {
                                    const firstPoint = points[0];
                                    var resource_id = location_id[firstPoint.index];
                                    var element_graph_ype = $("#resourceBarChart").attr('rel');
                                    if (element_graph_ype == 2) {
                                        window.open(site_url + "admin/dashboard/report/checksheetaudit/list?resource_id=" + resource_id);
                                    } else {
                                        var url_redirect = "<?= $url_link; ?>";
                                        window.open(url_redirect + "?resource_id=" + resource_id);
                                    }
                                }
                            }
                        }
                    });
                <?php } ?>
            <?php endif; ?>
        }
        if ($("#dateWiseBarGraph").length) {
            <?php if (!empty($datelistArray) && !empty($audit_datewiseArray)) : ?>
                <?php $chartStatus = searchForId('25', $labelListGraph);
                if ($chartStatus) { ?>;
                    new Chart(document.getElementById("dateWiseBarGraph"), {
                        type: 'bar',
                        data: {
                            labels: datelistArray,
                            datasets: [{
                                label: "Month Audit",
                                data: audit_datewiseArray,
                                backgroundColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                borderColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            legend: {
                                display: false
                            },
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            title: {
                                display: false,
                                text: 'Date Wise Audit'
                            },
                            onClick: function(evt) {
                                const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                    intersect: true
                                }, true);
                                // console.log(datelistArray);
                                // console.log(audit_datewiseArray);
                                if (points.length) {
                                    const firstPoint = points[0];
                                    var selected_date = this.data.labels[firstPoint.index];
                                    // var value = this.data.datasets[firstPoint.datasetIndex].data[firstPoint.index];
                                    var element_graph_ype = $("#dateWiseBarGraph").attr('rel');
                                    if (element_graph_ype == 2) {
                                        window.open(site_url + "admin/dashboard/report/checksheetaudit/list?filter_date=" + selected_date);
                                    } else {
                                        var url_redirect = "<?= $url_link; ?>";
                                        window.open(url_redirect + "?filter_date=" + selected_date);
                                    }
                                }
                            }
                        }
                    });
                <?php } ?>
            <?php else: ?>
                $("#error_d").show();
            <?php endif; ?>
        }
        <?php if (!empty($areaAudit) && !empty($areaDepartment)) : ?>
            <?php $chartStatus = searchForId('15', $labelListGraph);
            if ($chartStatus) { ?>;
                new Chart(document.getElementById("areaWiseAuditBar"), {
                    type: 'bar',
                    data: {
                        labels: areaDepartment,
                        datasets: [{
                            label: "Area Audit",
                            data: areaAudit,
                            backgroundColor: [
                                '#b30000',
                                '#7c1158',
                                '#4421af',
                                '#1a53ff',
                                '#0d88e6',
                                '#00b7c7',
                                '#5ad45a'
                            ],
                            borderColor: [
                                '#b30000',
                                '#7c1158',
                                '#4421af',
                                '#1a53ff',
                                '#0d88e6',
                                '#00b7c7',
                                '#5ad45a'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Area wise Submission'
                        },
                        onClick: function(evt) {
                            const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                intersect: true
                            }, true);
                            if (points.length) {
                                const firstPoint = points[0];
                                var department_id = area_ids[firstPoint.index];
                                var element_graph_ype = $("#areaWiseAuditBar").attr('rel');
                                if (element_graph_ype == 2) {
                                    window.open(site_url + "admin/dashboard/report/checksheetaudit/list?department_id=" + department_id);
                                } else {
                                    var url_redirect = "<?= $url_link; ?>";
                                    window.open(url_redirect + "?department_id=" + department_id);
                                }
                            }
                        }
                    }
                });
            <?php } ?>
        <?php endif; ?>
        $("#global_tag_id").on("change", function() {
            $("canvas#pie-chart").remove();
            previewPiachart();
        });
        // bar sub forms
        $("#global_tag_sub_id").on("change", function() {
            $("canvas#bar_chart").remove();
            previewSubFormchart();
        });

        $(document).ready(function() {
            <?php if (!empty($tagList)) : ?>
                previewPiachart();
            <?php endif; ?>
            <?php if (!empty($tagListSubForm)) : ?>
                previewSubFormchart();
            <?php endif; ?>
        });

        function previewSubFormchart() {
            if ($("#global_tag_sub_id").length) {
                var global_tag_id = $("#global_tag_sub_id").val();
                var start_date = "<?= (!empty($start_date) ? $start_date : ''); ?>";
                var end_date = "<?= (!empty($end_date) ? $end_date : ''); ?>";
                var month = "<?= (!empty($month) ? $month : ''); ?>";
                var year = "<?= (!empty($year) ? $year : ''); ?>";
                var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
                $.post(site_url + "admin/form_via_form/DashboardFormViaFormController/dashboardSubFormGraphData", {
                        global_tag_id: global_tag_id,
                        start_date: start_date,
                        end_date: end_date,
                        month: month,
                        year: year,
                        'csrf_token': csrf_token
                    },
                    function(data) {
                        var jdata = $.parseJSON(data);
                        $("div#barBox").append('<canvas id="bar_chart" width="600px" height="200px"></canvas>');
                        var answerArray = [];
                        var auditArray = [];
                        var global_tag_id_new = [];
                        for (var i in jdata) {
                            answerArray.push(jdata[i].answer);
                            auditArray.push(jdata[i].total_audit);
                            global_tag_id_new.push(jdata[i].global_tag_id);
                        }
                        new Chart(document.getElementById("bar_chart"), {
                            type: que_subform_type,
                            data: {
                                labels: answerArray,
                                datasets: [{
                                    label: "Tag Audit",
                                    data: auditArray,
                                    backgroundColor: [
                                        '#b30000',
                                        '#7c1158',
                                        '#4421af',
                                        '#1a53ff',
                                        '#0d88e6',
                                        '#00b7c7',
                                        '#5ad45a'
                                    ],
                                    borderColor: [
                                        '#b30000',
                                        '#7c1158',
                                        '#4421af',
                                        '#1a53ff',
                                        '#0d88e6',
                                        '#00b7c7',
                                        '#5ad45a'
                                    ],
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                legend: {
                                    display: false
                                },
                                title: {
                                    display: true,
                                    text: 'Question Answer Level Submission - SubForm'
                                },
                                onClick: function(evt) {
                                    const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                        intersect: true
                                    }, true);
                                    if (points.length) {
                                        const firstPoint = points[0];
                                        var ans = answerArray[firstPoint.index];
                                        var global_tag_id = global_tag_id_new[firstPoint.index];

                                        // var element_graph_ype = $("#pie_box").attr('rel');
                                        var element_graph_ype = $("#report_type_sub").val();

                                        if (element_graph_ype == 2) {
                                            window.open(site_url + "admin/dashboard/report/checksheetaudit/list?global_tag_id=" + global_tag_id + "&answer=" + ans);
                                        } else {
                                            var url_redirect = "<?= $url_link; ?>";
                                            window.open(url_redirect + "?global_tag_id=" + global_tag_id + "&answer=" + ans);
                                        }
                                    }
                                }
                            }
                        });
                    });
            } else {
                return false;
            }
        }

        function previewPiachart() {
            if ($("#global_tag_id").length) {
                var global_tag_id = $("#global_tag_id").val();
                var start_date = "<?= (!empty($start_date) ? $start_date : ''); ?>";
                var end_date = "<?= (!empty($end_date) ? $end_date : ''); ?>";
                var month = "<?= (!empty($month) ? $month : ''); ?>";
                var year = "<?= (!empty($year) ? $year : ''); ?>";
                var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
                $.post(site_url + "admin/form_via_form/DashboardFormViaFormController/dashboardGraphData", {
                        global_tag_id: global_tag_id,
                        start_date: start_date,
                        end_date: end_date,
                        month: month,
                        year: year,
                        'csrf_token': csrf_token
                    },
                    function(data) {
                        if (data != '' && data != '[]') {
                            $("div#pie_box").append('<canvas id="pie-chart" width="400" height="200" ></canvas>');
                            var jdata = $.parseJSON(data);
                            var gloable_answer = [];
                            var gloable_total_audit = [];
                            var answer = [];
                            var global_tag_id_new = [];
                            for (var i in jdata) {
                                gloable_answer.push(jdata[i].answer);
                                gloable_total_audit.push(jdata[i].total_audit);
                                answer.push(jdata[i].answer);
                                global_tag_id_new.push(jdata[i].global_tag_id);
                            }
                            new Chart(document.getElementById("pie-chart"), {
                                type: que_mainform_type,
                                data: {
                                    labels: gloable_answer,
                                    datasets: [{
                                        label: "Tag Audit",
                                        // backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
                                        data: gloable_total_audit,
                                        backgroundColor: [
                                            '#b30000',
                                            '#7c1158',
                                            '#4421af',
                                            '#1a53ff',
                                            '#0d88e6',
                                            '#00b7c7',
                                            '#5ad45a'
                                        ],
                                        borderColor: [
                                            '#b30000',
                                            '#7c1158',
                                            '#4421af',
                                            '#1a53ff',
                                            '#0d88e6',
                                            '#00b7c7',
                                            '#5ad45a'
                                        ],
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    legend: {
                                        display: false
                                    },
                                    title: {
                                        display: true,
                                        text: 'Question Answer Level Submission (Based on Global Tags)'
                                    },
                                    onClick: function(evt) {
                                        const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                            intersect: true
                                        }, true);
                                        if (points.length) {
                                            const firstPoint = points[0];
                                            var ans = answer[firstPoint.index];
                                            var global_tag_id = global_tag_id_new[firstPoint.index];


                                            // var element_graph_ype = $("#pie_box").attr('rel');
                                            var element_graph_ype = $("#report_type").val();

                                            if (element_graph_ype == 2) {
                                                window.open(site_url + "admin/dashboard/report/checksheetaudit/list?global_tag_id=" + global_tag_id + "&answer=" + ans);
                                            } else {
                                                var url_redirect = "<?= $url_link; ?>";
                                                window.open(url_redirect + "?global_tag_id=" + global_tag_id + "&answer=" + ans);
                                            }
                                        }
                                    }
                                }
                            });

                        } else {

                        }

                    });
            } else {
                return false;
            }
        }

        <?php if (!empty($userListArray) && !empty($userAuditArray)) : ?>
            // bar chart 
            <?php $chartStatus = searchForId('13', $labelListGraph);
            if ($chartStatus) { ?>;
                if (useraudit_type == 'doughnut') {
                    $('#userWiseAuditBar').addClass('importantRule');
                }
                // alert(useraudit_type);
                if (useraudit_type == 'bar') {
                    new Chart(document.getElementById("userWiseAuditBar"), {
                        type: useraudit_type,
                        data: {
                            labels: labelsArray,
                            datasets: [{
                                label: "User Audit",
                                data: dataArray,
                                backgroundColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                borderColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            legend: {
                                display: true,
                                position: 'right'
                            },
                            title: {
                                display: true,
                                text: 'User Wise Audit'
                            },
                            plugins: {
                                labels: false
                                // legend: {
                                //     position: 'right'
                                // }
                            },
                            onClick: function(evt) {
                                const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                    intersect: true
                                }, true);
                                if (points.length) {
                                    const firstPoint = points[0];
                                    var user_id_dta = userId[firstPoint.index];
                                    var element_graph_ype = $("#userWiseAuditBar").attr('rel');
                                    if (element_graph_ype == 2) {
                                        window.open(site_url + "admin/dashboard/report/checksheetaudit/list?user_id=" + user_id_dta);
                                    } else {
                                        var url_redirect = "<?= $url_link; ?>";
                                        window.open(url_redirect + "?user_id=" + user_id_dta);
                                    }
                                }
                            }

                        }
                    });
                } else {
                    new Chart(document.getElementById("userWiseAuditBar"), {
                        type: useraudit_type,
                        data: {
                            labels: labelsArray,
                            datasets: [{
                                label: "User Audit",
                                data: dataArray,
                                backgroundColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                borderColor: [
                                    '#b30000',
                                    '#7c1158',
                                    '#4421af',
                                    '#1a53ff',
                                    '#0d88e6',
                                    '#00b7c7',
                                    '#5ad45a'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            legend: {
                                display: true,
                                position: 'right'
                            },
                            title: {
                                display: true,
                                text: 'User Wise Audit'
                            },
                            plugins: {
                                // labels: false
                                legend: {
                                    position: 'right'
                                }
                            },
                            onClick: function(evt) {
                                const points = this.getElementsAtEventForMode(evt, 'nearest', {
                                    intersect: true
                                }, true);
                                if (points.length) {
                                    const firstPoint = points[0];
                                    var user_id_dta = userId[firstPoint.index];
                                    var element_graph_ype = $("#userWiseAuditBar").attr('rel');
                                    if (element_graph_ype == 2) {
                                        window.open(site_url + "admin/dashboard/report/checksheetaudit/list?user_id=" + user_id_dta);
                                    } else {
                                        var url_redirect = "<?= $url_link; ?>";
                                        window.open(url_redirect + "?user_id=" + user_id_dta);
                                    }
                                }
                            }

                        }
                    });
                }

            <?php } ?>
        <?php else: ?>
            $("#error_user").show();
        <?php endif; ?>
    </script>
    <!-- <style type="text/css">
    canvas#userWiseAuditBar{
        width: 350px !important;
        height: 350px !important;
    }
</style> -->
    <script type="text/javascript">
        <?php if (!empty($graph_data->useraudit_type)) { ?>
            var useraudit_type = "<?= $graph_data->useraudit_type; ?>";
        <?php } else { ?>
            var useraudit_type = "bar";
        <?php } ?>
        <?php if (!empty($labelListmeter) && $labelListmeter[0]->div_status == '0') : ?>
            <?php if ((!empty($data_list) && $data_list->mttaCount > 0)) {
                $max_val = ((ceil($data_list->mttaCount) / 5) + ceil($data_list->mttaCount));
            } else {
                $max_val = 10;
            } ?>
            var max_count = <?= (!empty($max_val) ? ceil($max_val) : 0); ?>;
            // guage chart
            var opts = {
                angle: 0, // The span of the gauge arc
                lineWidth: 0.19, // The line thickness
                radiusScale: 1, // Relative radius
                pointer: {
                    length: 0.62, // // Relative to gauge radius
                    strokeWidth: 0.031, // The thickness
                    color: '#000000' // Fill color
                },
                staticLabels: {
                    font: "16px sans-serif", // Specifies font
                    labels: [0, max_count], // Print labels at these values
                    color: "#000000", // Optional: Label text color
                    fractionDigits: 0 // Optional: Numerical precision. 0=round off.
                },

                limitMax: false, // If false, max value increases automatically if value > maxValue
                limitMin: false, // If true, the min value of the gauge will be fixed
                colorStart: '#109618', // Colors
                colorStop: '#DC3912', // just experiment with them
                strokeColor: '#FF9900', // to see which ones work best for you
                generateGradient: true,
                highDpiSupport: true, // High resolution support

            };
            var target = document.getElementById('bar-chart_1'); // your canvas element
            var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
            gauge.maxValue = max_count; // set max gauge value
            gauge.setMinValue(0); // Prefer setter over gauge.minValue = 0
            gauge.animationSpeed = 36; // set animation speed (32 is default value)
            gauge.set(<?= (!empty($data_list) ? ceil($data_list->mttaCount) : 0); ?>); // set actual value

        <?php endif; ?>
    </script>
    <script type="text/javascript">
        <?php if (!empty($graph_data->mainform_graph)) : ?>
            <?php foreach ($graph_data->mainform_graph as $mfgkey => $mfg) { ?>
                var canvas_ids = "fvf_mfg_<?= $mfgkey; ?>";
                var graph_titale = "<?= $mfg->title; ?>";
                var error_ids = "#fvf_error_<?= $mfgkey; ?>";
                var dataset_arr2 = [];
                var lables_h = [];
                var i_countar = 0;
                <?php if (!empty($mfg->dataArray)) { ?>
                    <?php foreach ($mfg->dataArray as $key => $row) { ?>
                        var k_counter = 0;
                        var lables_xt = "<?= $row->form_label; ?>";
                        var data_yy = [];
                        <?php foreach ($row->formData as $key => $d_row) { ?>
                            k_counter++;
                            data_yy.push("<?= $d_row->answer; ?>");
                            if (i_countar == 0) {
                                lables_h.push("<?= $d_row->created_at; ?>");
                                // lables_h.push("<?= $d_row->shift_hour; ?>");
                            }
                        <?php } ?>
                        i_countar++;
                        var back_ground_color = randomColorStatics();
                        var border_color = back_ground_color;

                        var data_obj_t = {
                            label: lables_xt,
                            backgroundColor: back_ground_color,
                            borderColor: border_color,
                            borderWidth: 1,
                            data: data_yy,
                            fill: false
                        };
                        dataset_arr2.push(data_obj_t);

                    <?php } ?>
                    new Chart(document.getElementById(canvas_ids), {
                        type: 'line',
                        data: {
                            labels: lables_h,
                            datasets: dataset_arr2,
                        },
                        options: {
                            title: {
                                display: false,
                                text: graph_titale
                            },
                            plugins: {
                                labels: false
                            },
                            // legend: {
                            //     display: false
                            // },
                            scales: {
                                yAxes: [{
                                    scaleLabel: {
                                        display: false,
                                        labelString: "Temperature"
                                    }
                                }],
                                xAxes: [{
                                    scaleLabel: {
                                        display: false,
                                        labelString: "Hours "
                                    }
                                }]
                            },
                        }
                    });
                <?php } else { ?>
                    $(error_ids).show();
                <?php } ?>
            <?php } ?>
        <?php endif; ?>
    </script>

    <!-- @maulik@05112024 - ## enable fullscreen mode -->
    <!-- refactored code -->
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const fullscreenIcon = document.getElementById('fullscreenIcon');
            const header = document.getElementById('pageHeader');
            const sidebar = document.getElementById('m_aside_left');
            const fullscreenStyleId = 'fullscreenIconTopStyle';

            // Function to toggle fullscreen mode
            function toggleFullscreen() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().catch(err => {
                        alert(`Error attempting to enable full-screen mode: ${err.message} (${err.name})`);
                    });
                } else {
                    document.exitFullscreen();
                }
            }

            // Function to handle fullscreen mode state changes
            function handleFullscreenChange() {
                if (fullscreenIcon) {
                    const isFullscreen = !!document.fullscreenElement;

                    // Update icon and tooltip based on fullscreen state
                    fullscreenIcon.src = isFullscreen ?
                        "<?= site_url() ?>assets/image_used/exit-full-screen.png" :
                        "<?= site_url() ?>assets/image_used/full-screen.png";
                    fullscreenIcon.title = isFullscreen ? "Exit Full Screen" : "Full Screen";

                    // Toggle header and sidebar visibility, and add/remove padding style
                    header.style.display = isFullscreen ? "none" : "";
                    sidebar.style.display = isFullscreen ? "none" : "";

                    // Manage injected style for top position
                    let styleElement = document.getElementById(fullscreenStyleId);
                    if (isFullscreen) {
                        if (!styleElement) {
                            styleElement = document.createElement('style');
                            styleElement.id = fullscreenStyleId;
                            styleElement.innerHTML = `
                        #fullscreenIcon {
                            top: 2rem !important;
                        }
                    `;
                            document.head.appendChild(styleElement);
                        }
                        $('.m-aside-left--fixed .m-body').addClass('m-demo');
                    } else {
                        if (styleElement) styleElement.remove();
                        $('.m-aside-left--fixed .m-body').removeClass('m-demo');
                    }
                }

                // Attach event listeners
                fullscreenIcon.addEventListener('click', toggleFullscreen);
                document.addEventListener('fullscreenchange', handleFullscreenChange);
            }
        });
    </script>
<?php
}
?>








<!-- normal code -->
<!-- <script type="text/javascript">
    document.getElementById('fullscreenIcon').addEventListener('click', function () {
        if (!document.fullscreenElement) {
            // Enter fullscreen mode
            document.documentElement.requestFullscreen().catch(err => {
                alert(`Error attempting to enable full-screen mode: ${err.message} (${err.name})`);
            });
        } else {
            // Exit fullscreen mode
            document.exitFullscreen();
        }
    });

    // Listen for fullscreen state changes to toggle the icon
    // document.addEventListener('fullscreenchange', function () {
    //     const fullscreenIcon = document.getElementById('fullscreenIcon');
    //     const header = document.getElementById('pageHeader'); // Select the header element
    //     const sidebar = document.getElementById('m_aside_left');
    //     const bodyContainer = document.querySelector('.m-header--fixed .m-body');

    //     if (document.fullscreenElement) {
    //         // Change to exit fullscreen icon
    //         fullscreenIcon.src = "<?= site_url() ?>assets/image_used/exit-full-screen.png";
    //         fullscreenIcon.title = "Exit Full Screen";
    //         fullscreenIcon.style.top = "2rem !important";
    //         header.style.display = "none"; // Hide the header
    //         sidebar.style.display = "none"; // Hide the sidebar
    //         $('.m-aside-left--fixed .m-body').addClass('m-demo');
    //     } else {
    //         // Change back to enter fullscreen icon
    //         fullscreenIcon.src = "<?= site_url() ?>assets/image_used/full-screen.png";
    //         fullscreenIcon.title = "Full Screen";
    //         fullscreenIcon.style.top = "";
    //         header.style.display = ""; // Show the header (empty string resets it to default)
    //         sidebar.style.display = "";
    //         $('.m-aside-left--fixed .m-body').removeClass('m-demo');
    //     }
    // });

    document.addEventListener('fullscreenchange', function () {
        const fullscreenIcon = document.getElementById('fullscreenIcon');
        const header = document.getElementById('pageHeader'); // Select the header element
        const sidebar = document.getElementById('m_aside_left');
        const fullscreenStyleId = 'fullscreenIconTopStyle';

        if (document.fullscreenElement) {
            // Change to exit fullscreen icon
            fullscreenIcon.src = "<?= site_url() ?>assets/image_used/exit-full-screen.png";
            fullscreenIcon.title = "Exit Full Screen";
            
            // Inject a CSS rule to set top: 2rem !important
            let styleElement = document.getElementById(fullscreenStyleId);
            if (!styleElement) {
                styleElement = document.createElement('style');
                styleElement.id = fullscreenStyleId;
                styleElement.innerHTML = `
                    #fullscreenIcon {
                        top: 2rem !important;
                    }
                `;
                document.head.appendChild(styleElement);
            }

            // Hide header and sidebar
            header.style.display = "none";
            sidebar.style.display = "none";
            $('.m-aside-left--fixed .m-body').addClass('m-demo');
        } else {
            // Change back to enter fullscreen icon
            fullscreenIcon.src = "<?= site_url() ?>assets/image_used/full-screen.png";
            fullscreenIcon.title = "Full Screen";

            // Remove the injected style rule for top
            const styleElement = document.getElementById(fullscreenStyleId);
            if (styleElement) {
                styleElement.remove();
            }

            // Show header and sidebar
            header.style.display = "";
            sidebar.style.display = "";
            $('.m-aside-left--fixed .m-body').removeClass('m-demo');
        }
    });
</script> -->
<!-- end -->