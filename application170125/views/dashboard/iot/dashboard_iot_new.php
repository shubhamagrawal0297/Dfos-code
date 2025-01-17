<?php 
$array_logo = array("name_logo"=>"yes","login_logo"=>"yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$name_logo = $logo_data['name_logo'];
$login_logo = $logo_data['login_logo'];
?>
<!DOCTYPE html>
<html lang="en" >
    <!-- begin::Head -->
    <head>
        <meta charset="utf-8" />
        <title>
            <?=APP_TITLE;?> | Dashboard
        </title>
        <meta name="description" content="Latest updates and statistic charts">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta http-equiv="Cache-Control" content="no-cache" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <!--begin::Web font -->
        <script src="<?=site_url();?>assets/externaljscss/jquery/webfont.js"></script>
        <script>
          WebFont.load({
            google: {"families":["Montserrat:300,400,500,600,700","Roboto:300,400,500,600,700"]},
            active: function() {
                sessionStorage.fonts = true;
            }
          });
        </script>
        <!--end::Web font -->
        <!--begin::Base Styles -->
        <link href="<?=site_url();?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
        <link href="<?=site_url();?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
        <!--end::Base Styles -->
        <!-- <link rel="shortcut icon" href="<?=site_url();?>assets/image_used/favicon.png" /> -->
        <!-- <link rel="shortcut icon" href="<?=site_url();?>assets/image_used/logo_login.png" /> -->
        <link rel="shortcut icon" href="<?=$login_logo;?>" />
        <link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
        <link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
        <link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
        <link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />
        <style type="text/css">
  .tabs-style-bar nav{
    background: none !important;
  }
  .select2-container{
    text-align: left !important;
  }
  .tabs-style-bar nav ul li a {
    margin: 0 2px;
    padding-left: 10px;
    padding-right: 10px;
    line-height: 30px;
    border-radius: 4px;
    box-shadow: 2px 2px 4px 1px #ccc;
  }
  .tabs nav ul li{
    margin-top: 8px !important;
    flex: 0 !important;
    /*min-width: 14%;*/
    margin-right: 10px;
  }
  .tabs nav ul{
    justify-content: inherit !important;
  }
  .tabs-style-bar nav ul li a span{
    font-weight: 400;
  }
  .tabs-style-bar nav ul li a{
    text-decoration: none;
  }
  .content-wrap section{ max-width: 100%; }
  .tabs nav ul{
      width:100%;
      margin: 0;
      margin-left: 10px;
  }
  .tabs nav ul li{
      flex: 0 !important;
  }
  .m-portlet{
    /*margin-bottom: 0px;*/
  }
  .m-widget24 .m-widget24__item .m-widget24__title{
    margin-top: 20px;
    margin-left: 5px !important;
    margin-right: 5px !important;
  }
  .m-widget24__title{
    margin-bottom: 30px;
  }
    .table-striped tbody tr:nth-of-type(odd) {
        /*background-color: #0071C0;*/
        /*color: #FFF;*/
    }

    a.m-widget24__title{
        margin-top: 0px !important;
        margin-left: 0px !important;
        margin-bottom: 0px !important;

    }
    a.m-widget24__title:hover {
      text-decoration: none;
    }
    a.m-widget24__stats{
        margin-top: 0px !important;
        margin-left: 0px !important;
        margin-bottom: 0px !important;
        margin-right: 0px !important;
        font-size: 24px;
    }
    a.m-widget24__stats:hover {
        text-decoration: none;
    }
    h4.m-widget24__title{
        text-align: left;
        width: 100%;
    }
    div.box_element{
        border-bottom: 2px solid #e7ecea; 
        /*max-width: 15%;*/
       /* margin-left: 8px;
        margin-right: 8px;*/
        padding-right: 8px !important;
        padding-left: 8px !important;
        border: 1px solid #ebedf2 !important;
        margin-top: 5px;
        margin-bottom: 5px;
        margin-left: 9px;
        box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 20%);
    }
    .m-widget24 .m-widget24__item .m-widget24__title{
        font-size: 12px !important;
    }
    div.box_element_gauge{
        /*border-bottom: 2px solid #e7ecea; */
        /*max-width: 23%;*/
        /*margin-left: 12px;*/
        /*margin-right: 12px;*/
        /*border: 1px solid #ebedf2 !important;*/
        margin-top: 5px;
        margin-bottom: 5px;
        /*box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 20%);*/
    }
    select.graphChangeOption{
        width: 124px;
        float: right;
        border: none;
        /*margin-top: -48px;*/
    }
    .m-portlet .m-portlet__head .m-portlet__head-caption .m-portlet__head-title .m-portlet__head-text{
        font-size: 12px !important;
    }
    div.filter_option{
        width: 100% !important;
        display: flex;
        /*margin-right: 0px;*/
        /*margin-left: auto;*/
    }
    div.filter_option > div.form-group{
        margin-left: auto;
    }
    .selectOption{
        width: 0%;
    }
    input.date_filter{
        width: 180px !important;
        float: right;
        /*margin-top: -48px;*/
    }
    canvas.gauge_canvas{
        margin-left: auto;
        margin-right: auto;
    }
    .box_portlet{
        -webkit-box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 35%) !important;
        -moz-box-shadow: 0px 1px 15px 1px rgba(69, 65, 78, 35%) !important;
        box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 35%) !important;
    }
    .m-widget24 .m-widget24__item .m-widget24__stats{
        font-size: 20px !important;
        margin-right: 5px !important;
    }
    p.m-widget24__title{
        text-align: left !important;
    }
    .m-portlet .m-portlet__head .m-portlet__head-text{
        color: black !important;
    }
    .m-portlet .m-portlet__body{
        color: black !important;
    }
    .form-control[readonly], .form-control{
        color: black !important;
    }
    body{
        color: black !important;
    }
    span#datetimeView{
        border: 1px solid #00a963;
        padding: 7px 8px;
        background-color: #00a963;
        color: #fff;
        border-radius: 4px;
        box-shadow: 2px 2px 4px 1px #b8b8b8;
    }
    div.m-portlet, div.box_element{
        border-radius: 10px !important;
    }
    div.box_portlet > div.m-portlet__head{
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;

    }
    div.box_portlet > div.top_header_box{
        border-bottom-left-radius: 10px;
        border-bottom-right-radius: 10px;
    }
    .blink {
        animation: blinker 0.6s linear infinite;
        color: red;
        font-size: 30px;
        font-weight: bold;
        font-family: sans-serif;
    }
    @keyframes blinker {
        50% {
            opacity: 0;
        }
    }
</style>

    </head>
    <body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
    <div id="loading_ajax"></div>
    <div class="m-grid m-grid--hor m-grid--root m-page">
        <!-- <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body"> -->
            <!-- BEGIN: Left Aside -->
            <button class="m-aside-left-close m-aside-left-close--skin-dark" id="m_aside_left_close_btn">
                <i class="la la-close"></i>
            </button>
            <div class="m-content" style="padding: 0px !important;">
                <div class="row">
                    <div class="col-md-12">
                      <?php 
                      if($module_data && count($module_data) > 0 || !empty($selectedModule) && $selectedModule->module_dashboard_status == '0'){?>
                        <div class="">

                            <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
                                <div class="tabs tabs-style-bar">
                                    <nav style="display: flex;">
                                        <ul>
                                            <?php if(!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
                                                <li style="display: none;" ><a href="#section-bar-0" class="icon icon-box">
                                                    <span><?=(!empty($selectedModule->dashboard_name) ? $selectedModule->dashboard_name : 'DFOS Dashboard');?></span>
                                                </a></li>
                                            <?php endif; ?>
                                            <?php
                                              foreach ($module_data as $tkey => $tvalue) {?>
                                                <li><a href="#section-bar-<?=$tkey+1?>" class="icon icon-box" onclick="refreshIframe(<?=$tvalue->modules_url_id;?>);">
                                                  <span><?= $tvalue->title?></span>
                                                  </a>
                                                </li>
                                            <?php }?>
                                        </ul>
                                      <?php if(!empty($selectedModule) && $selectedModule->resource_list == '1') : ?>
                                        <div class="form-group" style="width:200px;margin-top: 10px;margin-right: 15px;">
                                            <select class="m-input form-control m-select2" id="resource_id">
                                                <option value="">Select Resource</option>
                                                <?php if(!empty($location_list)) : ?>
                                                    <?php foreach ($location_list as $lk => $lv) : ?>
                                                        <option value="<?=$lv->location_id;?>" <?=($resource_id == $lv->location_id ? 'selected' : '');?> ><?=$lv->location_name;?></option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    <?php endif; ?>
                                    </nav>
                                    <div class="iotFilterdiv" id="iotFilterdiv">
                                    <div class="content-wrap">
                                    <?php if(!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
                                        <section id="section-bar-0">
                                            <div class="row" style="display:none;" >
                                                <div class="col-md-12">
                                                    <div class="m-portlet box_portlet" style="margin-bottom:0px;background-image: linear-gradient(to right, #fff, <?=(!empty($selectedModule->dashboard_background_color) ? $selectedModule->dashboard_background_color : '#fff')?>);">
                                                        <div class="m-portlet__head top_header_box">
                                                            <div class="row" style="margin-top: 14px;margin-bottom: auto;">
                                                            <div class="col-md-6" style="padding:0px;">
                                                                <div class="m-portlet__head-caption">
                                                                    <div class="m-portlet__head-title">
                                                                        <h3 class="m-portlet__head-text" style="font-size:16px !important;">
                                                                           <?=(!empty($selectedModule) ? $selectedModule->module_name.' / ' : 'DFOS Dashboard');?> 
                                                                           <?=(!empty($selectedModule) ? $selectedModule->dashboard_name.' / ' : 'DFOS Dashboard');?> 
                                                                           <?=(!empty($locationList) ? $locationList->location_name : '');?>
                                                                        </h3>
                                                                    </div>
                                                                    
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6" style="padding:0px;text-align: right;">
                                                                <span id="datetimeView"><i class="fa fa-calendar" aria-hidden="true"></i> <?=date('d-m-Y H:i:s',strtotime(CURRENT_DATETIME));?></span>
                                                                <label>Auto Refresh</label>
                                                                <span class="m-switch m-switch--outline m-switch--success">
                                                                    <label style="margin-bottom: -7px;">
                                                                        <!-- checked="checked" -->
                                                                        <input type="checkbox" id="autoAction"  name="">
                                                                        <span></span>
                                                                    </label>
                                                                </span>
                                                                <!-- <label><input type="checkbox" id="autoAction" value="">Auto Refresh</label> -->
                                                                <a href="javascript:void(0);" onclick='printDiv();' class="btn btn-secondary" style="margin-top: -10px;" ><i class="fa fa-print" aria-hidden="true"></i> pdf</a>
                                                                <a href="<?=site_url('admin/dashboard/audit');?>" class="btn btn-secondary" style="margin-top: -10px;" ><i class="fa fa-arrow-circle-up"></i> Back</a>
                                                            </div>
                                                            </div>
                                                            <div class="m-portlet__head-tools">
                                                            </div>
                                                        </div>
                                                        <div class="m-portlet__body  m-portlet__body--no-padding">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if(!empty($groupLabel)) : ?>
                                                <?php foreach ($groupLabel as $gkey => $grow) {
                                                    if(!empty($grow)) {
                                                        $background_color = !empty($grow->background_color) && $grow->background_color != '' ? $grow->background_color : '';
                                                ?>
                                                <div class="row" style="margin-top: 5px;">
                                                    <div class="col-md-12">
                                                        <div class="m-portlet box_portlet" style="margin-top: 16px;padding-bottom: 20px;">
                                                            <div class="m-portlet__head" style="background-color: <?=$background_color;?>;">
                                                                <div class="m-portlet__head-caption">
                                                                    <div class="m-portlet__head-title">
                                                                        <h3 class="m-portlet__head-text" style="font-size:15px !important;">
                                                                            <?=$grow->group_name;?>
                                                                        </h3>
                                                                    </div>
                                                                </div>
                                                                <div class="m-portlet__head-tools">
                                                                </div>
                                                            </div>
                                                            <div class="m-portlet__body  m-portlet__body--no-padding">
                                                                <div class="row m-row--no-padding m-row--col-separator-xl " style="padding-left: 10px;padding-right: 10px;">
                                                                    <!--  -->
                                                                    <?php if(!empty($grow->labelList)) : ?>
                                                                    <?php foreach ($grow->labelList as $key => $row) :
                                                                        $backcolor = "";
                                                                        $font_color = "";
                                                                        $col_resize = "";
                                                                        $tagTrgat = "";
                                                                        $max_size = "";
                                                                        $tagLink = 'javascript:void(0)';
                                                                        if(!empty($row['tag_link']) && $row['tag_link'] != ''){
                                                                            $tagLink = $row['tag_link'];
                                                                            $tagTrgat = 'target="_blank"';
                                                                        }
                                                                        if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'small'){
                                                                            $col_resize = "col-xl-2";
                                                                        }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'large'){
                                                                            $col_resize = "col-xl-3";
                                                                        }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'extra_large'){
                                                                            $col_resize = "col-xl-4";
                                                                        }else{
                                                                            $col_resize = "col-xl-2";
                                                                            $max_size = 'max-width: 15.66667%;';
                                                                        }
                                                                        if($row['val'] == 'N/A'){
                                                                            $backcolor = "";
                                                                            $font_color = "";
                                                                        }else{
                                                                            if(empty($row['label_limit']) && empty($row['label_limit_max'])){
                                                                                $backcolor = "#ffffff";
                                                                                $font_color = "#000";
                                                                            }else{
                                                                                if($row['val'] > $row['label_limit'] && $row['val'] < $row['label_limit_max'])
                                                                                {
                                                                                    $backcolor = "#8fff98"; //green
                                                                                    $font_color = "#000";
                                                                                }
                                                                                else if($row['val'] < $row['label_limit'])
                                                                                {
                                                                                    $backcolor = "#fca3a2";  //red
                                                                                    $font_color = "#000";
                                                                                }
                                                                                else if($row['val'] > $row['label_limit_max'])
                                                                                {
                                                                                    $backcolor = "#fca3a2"; //red
                                                                                    $font_color = "#000";

                                                                                }else{
                                                                                    $backcolor = "#ffffff";
                                                                                    $font_color = "#000";
                                                                                }
                                                                            }

                                                                            
                                                                        }
                                                                    ?>

                                                                    <div class="col-md-12 col-lg-6 <?=$col_resize;?> box_element" style="background-color: <?=$backcolor;?> ! important;<?=$max_size;?>">
                                                                        <div class="m-widget24">
                                                                            <div class="m-widget24__item">
                                                                                <!-- <p class="m-widget24__title"> -->
                                                                                <h4 class="m-widget24__title">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title" style="color: <?=$font_color;?>;">
                                                                                    <?=ucfirst($row['col']);?>
                                                                                    </a>
                                                                                </h4>
                                                                                <!-- </p> -->
                                                                                <br>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" style="color: <?=$font_color;?> !important;" >
                                                                                        <?=$row['val'];?>
                                                                                    </a>
                                                                                </span>
                                                                                <div class="m--space-10"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif;?>
                                                                   
                                                                    <?php if(!empty($grow->boolean_kpi)) : ?>
                                                                    <?php foreach ($grow->boolean_kpi as $key => $row) :
                                                                        $kpi_backcolor = $row['tag_color'];
                                                                        $tagTrgat = "";
                                                                        $tagLink = 'javascript:void(0)';
                                                                    ?>

                                                                    <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="background-color: <?=$kpi_backcolor;?> ! important;">
                                                                        <div class="m-widget24">
                                                                            <div class="m-widget24__item">
                                                                                <h4 class="m-widget24__title">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title">
                                                                                    <?=ucfirst($row['kpi_label']);?>
                                                                                    </a>
                                                                                </h4>
                                                                                <!-- </p> -->
                                                                                <br>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" >
                                                                                        <?=$row['kpi_value'];?>
                                                                                    </a>
                                                                                </span>
                                                                                <div class="m--space-10"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif;?>

                                                                    <!-- spc kpi -->
                                                                    <?php if(!empty($grow->spcKpi)) : ?>
                                                                    <?php foreach ($grow->spcKpi as $key => $spc_row) :
                                                                        // $kpi_backcolor = $spc_row['tag_color'];
                                                                        $kpi_backcolor = "";
                                                                        $tagTrgat = "";
                                                                        $tagLink = 'javascript:void(0)';
                                                                        $max_size = 'max-width: 15.66667%;';
                                                                    ?>

                                                                    <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="background-color: <?=$kpi_backcolor;?> ! important; <?=$max_size;?>">
                                                                        <div class="m-widget24">
                                                                            <div class="m-widget24__item">
                                                                                <h4 class="m-widget24__title">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title">
                                                                                    <?=ucfirst($spc_row['label']);?>
                                                                                    </a>
                                                                                </h4>
                                                                                <!-- </p> -->
                                                                                <br>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" >
                                                                                        <?=$spc_row['kpi_value'];?>
                                                                                    </a>
                                                                                </span>
                                                                                <div class="m--space-10"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif;?>
                                                                    <!-- end spc kpi -->
                                                                    <?php if(!empty($grow->complexList)) : $max_size = 'max-width: 15.66667%;'; ?>
                                                                    <?php foreach ($grow->complexList as $kkey => $krow) : ?>
                                                                        <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="<?=$max_size;?>" >
                                                                        <div class="m-widget24">
                                                                            <div class="m-widget24__item">
                                                                                <h4 class="m-widget24__title">
                                                                                    <a href="javascript:void(0)"  class="m-widget24__title"  >
                                                                                    <?=ucfirst($krow['kpi_lbl']);?>
                                                                                    </a>
                                                                                </h4>
                                                                                <br>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="javascript:void(0)" class="m-widget24__stats m--font-info" >
                                                                                        <?=$krow['kpi_val'];?>
                                                                                    </a>
                                                                                </span>
                                                                                <div class="m--space-10"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif; ?>
                                                                     <?php if(!empty($grow->list_boolean)) : ?>
                                                                    <?php foreach ($grow->list_boolean as $key => $row) :
                                                                        $backcolor = "";
                                                                        $font_color = "";
                                                                        $col_resize = "";
                                                                        $tagTrgat = "";
                                                                        $tagLink = 'javascript:void(0)';
                                                                        if(!empty($row['tag_link']) && $row['tag_link'] != ''){
                                                                            $tagLink = $row['tag_link'];
                                                                            $tagTrgat = 'target="_blank"';
                                                                        }
                                                                        if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'small'){
                                                                            $col_resize = "col-xl-2";
                                                                            $max_size = 'max-width: 15.66667%;';
                                                                        }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'large'){
                                                                            $col_resize = "col-xl-3";
                                                                        }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'extra_large'){
                                                                            $col_resize = "col-xl-4";
                                                                        }else{
                                                                            $col_resize = "col-xl-2";
                                                                            $max_size = 'max-width: 15.66667%;';
                                                                        }
                                                                         if($row['val'] == 'N/A'){
                                                                            $backcolor = "";
                                                                            $font_color = "";
                                                                        }else{
                                                                            if(empty($row['label_limit']) && empty($row['label_limit_max'])){
                                                                                $backcolor = "#ffffff";
                                                                                $font_color = "#000";
                                                                            }else{
                                                                                if($row['val'] > $row['label_limit'] && $row['val'] < $row['label_limit_max'])
                                                                                {
                                                                                    $backcolor = "#8fff98"; //green
                                                                                    $font_color = "#000";
                                                                                }
                                                                                else if($row['val'] < $row['label_limit'])
                                                                                {
                                                                                    $backcolor = "#fca3a2";  //red
                                                                                    $font_color = "#000";
                                                                                }
                                                                                else if($row['val'] > $row['label_limit_max'])
                                                                                {
                                                                                    $backcolor = "#fca3a2";
                                                                                    $font_color = "#000";
                                                                                }
                                                                                else {
                                                                                    $backcolor = "#ffffff";
                                                                                    $font_color = "#000";
                                                                                }
                                                                            }

                                                                            
                                                                            // if($row['label_limit'] == 0 && $row['label_limit_max'] == 0){
                                                                            //     $backcolor = "#ffffff";
                                                                            //     $font_color = "#000";
                                                                            // }
                                                                        }
                                                                    ?>

                                                                    <div class="col-md-12 col-lg-6 <?=$col_resize;?> box_element" style="background-color: <?=$backcolor;?> ! important; <?=$max_size;?> ">
                                                                        <div class="m-widget24">
                                                                            <div class="m-widget24__item">
                                                                                <!-- <p class="m-widget24__title"> -->
                                                                                <h4 class="m-widget24__title">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title" style="color: <?=$font_color;?>;">
                                                                                    <?=ucfirst($row['col']);?>
                                                                                    </a>
                                                                                </h4>
                                                                                <!-- </p> -->
                                                                                <br>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" style="color: <?=$font_color;?> !important;" >
                                                                                        <?=$row['val'];?>
                                                                                    </a>
                                                                                </span>
                                                                                <div class="m--space-10"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif;?>

                                                                    <?php if(!empty($grow->booleanKPINew)) : ?>
                                                                    <?php foreach ($grow->booleanKPINew as $bbkey => $bbrow) :
                                                                        $tagTrgat = "";
                                                                        $tagLink = 'javascript:void(0)';
                                                                        $max_size = 'max-width: 15.66667%;';
                                                                    ?>

                                                                    <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="<?=$max_size;?>" >
                                                                        <div class="m-widget24">
                                                                            <div class="m-widget24__item">
                                                                                <h4 class="m-widget24__title">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title">
                                                                                    <?=ucfirst($bbrow['kpi_label']);?>
                                                                                    </a>
                                                                                </h4>
                                                                                <!-- </p> -->
                                                                                <br>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" >
                                                                                        <?=!empty($bbrow['kpi_val']) ? $bbrow['kpi_val'] : 0;?>
                                                                                    </a>
                                                                                </span>
                                                                                <div class="m--space-10"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif;?>
                                                                    <!-- formula basis kpi -->
                                                                    <?php if(!empty($grow->formulakpi)) : ?>
                                                                    <?php foreach ($grow->formulakpi as $fkey => $frow) :
                                                                        $tagTrgat = "";
                                                                        $tagLink = 'javascript:void(0)';
                                                                        $max_size = 'max-width: 15.66667%;';
                                                                    ?>

                                                                    <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="<?=$max_size;?>" >
                                                                        <div class="m-widget24">
                                                                            <div class="m-widget24__item">
                                                                                <h4 class="m-widget24__title">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title">
                                                                                    <?=ucfirst($frow['kpi_label']);?>
                                                                                    </a>
                                                                                </h4>
                                                                                <br>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" >
                                                                                        <?=!empty($frow['kpi_value']) ? $frow['kpi_value'] : 0;?>
                                                                                    </a>
                                                                                </span>
                                                                                <div class="m--space-10"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif;?>
                                                                    <!-- end -->

                                                                    <!-- unit economic kpi -->
                                                                    <?php if(!empty($grow->unitkpiList)) : ?>
                                                                    <?php foreach ($grow->unitkpiList as $fkey => $frow) :
                                                                        $tagTrgat = "";
                                                                        $tagLink = 'javascript:void(0)';
                                                                        $max_size = 'max-width: 15.66667%;';
                                                                    ?>

                                                                    <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="<?=$max_size;?>" >
                                                                        <div class="m-widget24">
                                                                            <div class="m-widget24__item">
                                                                                <h4 class="m-widget24__title">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title">
                                                                                    <?=ucfirst($frow['kpi_label']);?>
                                                                                    </a>
                                                                                </h4>
                                                                                <br>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" >
                                                                                        <?=!empty($frow['kpi_data']) ? $frow['kpi_data'] : 0;?>
                                                                                    </a>
                                                                                </span>
                                                                                <div class="m--space-10"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif;?>
                                                                    <!-- end -->

                                                                    <?php if(!empty($grow->gaugeList)) : ?>
                                                                    <div class="row m-row--no-padding m-row--col-separator-xl " style="margin-top: 5px;width: 100%;">
                                                                    <?php foreach ($grow->gaugeList as $g_key => $g_val) : ?>
                                                                    <?php 
                                                                        $is_live = isset($g_val['is_live']) && $g_val['is_live'] == '1' ? true : false;
                                                                        $gtrgatLink = "";
                                                                        $glinkUrl = 'javascript:void(0)';
                                                                        if(!empty($g_val['tag_link']) && $g_val['tag_link'] != ''){
                                                                            $glinkUrl = $g_val['tag_link'];
                                                                            $gtrgatLink = 'target="_blank"';
                                                                        }
                                                                    ?>
                                                                        <div class="col-md-6 col-lg-6 col-xl-2 box_element">
                                                                            <div class="m-widget24" >
                                                                                <?php if(isset($is_live) && $is_live == true) :?>
                                                                                <div class="text-right">
                                                                                    <label class="blink" style="color:red;">live</label>
                                                                                </div>
                                                                                <?php endif;?>
                                                                                <h6 class="m-portlet__head-text mb-0">
                                                                                    <a href="<?=$glinkUrl;?>" <?=$gtrgatLink;?>  class="m-widget24__title" style="color: black;"><?=ucfirst($g_val['col']);?></a>
                                                                                </h4>
                                                                                <canvas class="gauge_canvas" id="gauge_chart_<?=$g_key;?>_<?=$grow->group_id;?>" width="180px" height="80px" style="display:<?=(!empty($g_val['val']) && $g_val['val'] > 0 ? 'block;' : 'none;')?>" ></canvas>
                                                                                <?php if(empty($g_val['val']) || $g_val['val'] == 'N/A') : ?>
                                                                                <p id="error_<?=$g_key;?>" style="display:<?=(!empty($g_val['val']) && $g_val['val'] > 0 ? 'none;' : 'block')?>;color: red;margin-bottom: 0px;">No Data Found!</p>
                                                                                <br>
                                                                                <?php endif;?>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="javascript:void(0)" class="m-widget24__stats m--font-info">
                                                                                        <?=(!empty($g_val['val']) && $g_val['val'] > 0 ? round($g_val['val'],2) : $g_val['val'] );?> 
                                                                                    </a>
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                    </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <div class="row" style="margin-top: 5px;padding-left: 10px;padding-right: 10px;width: 100%;">
                                                                    <?php if(!empty($grow->chartList)) : ?>
                                                                    <?php foreach ($grow->chartList as $g_key => $g_row) : ?>
                                                                    <?php 
                                                                    $is_live = isset($g_row['is_live']) && $g_row['is_live'] == '1' ? true : false;
                                                                    $trgatLink = "";
                                                                    $linkUrl = 'javascript:void(0)';
                                                                    if(!empty($g_row['tag_link']) && $g_row['tag_link'] != ''){
                                                                        $linkUrl = $g_row['tag_link'];
                                                                        $trgatLink = 'target="_blank"';
                                                                    }
                                                                    ?>
                                                                    <?php if($g_row['graph_type'] == 'graph2') {
                                                                        $graph_type = $g_row['graph_trend_second_type'];
                                                                    }else{
                                                                        $graph_type = $g_row['graph_trend_type'];
                                                                    } ?>
                                                                    <div class="col-md-4">
                                                                        <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                                                            <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                                                                <div class="m-portlet__head-caption">
                                                                                    <div class="m-portlet__head-title" style="margin-top:10px;">
                                                                                        <h3 class="m-portlet__head-text">
                                                                                            <a href="<?=$linkUrl;?>" <?=$trgatLink;?>  class="m-widget24__title" style="color: black;">
                                                                                            <?=ucfirst($g_row['graph_label']);?>
                                                                                            </a>
                                                                                           <!--  <?=$g_row['graph_label'];?> -->
                                                                                            <!-- <a href="javascript:void(0);" class="btn" onclick="functionChartZoomView('<?=$g_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>','<?=$g_row['graph_name']?>')" style="padding:0px;" ><i class="fa fa-arrows-alt" aria-hidden="true"></i></a> -->
                                                                                        </h3>
                                                                                        
                                                                                    </div>

                                                                                    <!-- <br> -->
                                                                                    <div class="filter_option">
                                                                                    <?php if($g_row['graph_type'] == 'graph1') : ?>
                                                                                        <div class="form-group" style="display:none;">
                                                                                            <select class="form-control m-input graphChangeOption" onchange="functionGraphFilter(this,'<?=$g_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>');" id="filter_date_<?=$g_key;?>" >
                                                                                                <option value="today">Today</option>
                                                                                                <option value="yesterday">Yesterday</option>
                                                                                            </select>
                                                                                        </div>
                                                                                    <?php endif; ?>
                                                                                    <?php if($g_row['graph_type'] == 'graph2') : ?>
                                                                                    <div class="form-group">
                                                                                    <div class='input-group' style="width:150px;display: none;">
                                                                                        <input type='text' name="start_date" id='m_daterangepicker_<?=$g_key;?>_<?=$grow->group_id;?>' onchange="functionDateFilter(this,'<?=$g_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>')"  class="form-control m-input date_filter" readonly placeholder="YYYY-MM-DD" value="" style="width: 60px !important;" />
                                                                                        <span class="input-group-addon">
                                                                                            <i class="la la-calendar-check-o"></i>
                                                                                        </span>
                                                                                    </div>
                                                                                    </div>
                                                                                    <?php endif; ?>
                                                                                    <?php if(isset($g_row['change_option']) && $g_row['change_option'] == true) :?>
                                                                                        <div class="form-group selectOption">
                                                                                            <select class="form-control m-input graphChangeOption" onchange="functionGraphChange(this,'<?=$g_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>');" id="graph_type_<?=$g_key;?>_<?=$grow->group_id;?>" >
                                                                                                <option value="">Select Graph Type</option>
                                                                                                <option value="line" <?=(isset($graph_type) && $graph_type == 'line' ? 'selected' : '');?> >Line Graph</option>
                                                                                                <option value="bar" <?=(isset($graph_type) && $graph_type == 'bar' ? 'selected' : '');?> >Bar Graph</option>
                                                                                                <!-- <option value="pie">Pie Graph</option> -->
                                                                                            </select>
                                                                                        </div>
                                                                                    <?php endif;?>
                                                                                    </div>
                                                                                </div>
                                                                                <?php if(isset($is_live) && $is_live == true) :?>
                                                                                    <label class="blink" style="color:red;margin-right: -10px;">live</label>
                                                                                <?php endif;?>
                                                                                <br>
                                                                                <div class="m-portlet__head-tools">
                                                                                </div>
                                                                            </div>
                                                                            <div class="m-portlet__body" id="box_<?=$g_key;?>_<?=$grow->group_id;?>">
                                                                                <canvas id="graph_trend_<?=$g_key;?>_<?=$grow->group_id;?>" width="600px" height="350px"></canvas>
                                                                                <p id="error_<?=$g_key;?>" style="display:none;color: red;">No Data Found!</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    
                                                                    <?php endif; ?>
                                                                    <?php if(!empty($grow->group_chart)) : ?>
                                                                    <?php foreach ($grow->group_chart as $c_key => $c_row) : ?>
                                                                    <div class="col-md-4">
                                                                        <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                                                            <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                                                                <div class="m-portlet__head-caption">
                                                                                    <div class="m-portlet__head-title" style="margin-top:10px;">
                                                                                        <h3 class="m-portlet__head-text">
                                                                                            <?=$c_row['graph_label'];?>
                                                                                            <!-- <a href="javascript:void(0);" class="btn" onclick="functionZoomView(<?=$resource_id?>,<?=$c_row['chart_id']?>,<?=$grow->group_id;?>)" style="padding:0px;" >
                                                                                           <i class="fa fa-arrows-alt" aria-hidden="true"></i>

                                                                                            </a> -->
                                                                                        </h3>
                                                                                    </div>
                                                                                    <div class="filter_option">
                                                                                        <div class="form-group" style="margin-top:16px;">
                                                                                            <div class='input-group' style="width:150px;margin-right: 0px; margin-left: auto;">
                                                                                                <input type='text' name="start_date" id='m_daterangepicker_<?=$c_key;?>_<?=$grow->group_id;?>' onchange="functionGroupGraphFilter(this,'<?=$c_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$c_row['chart_id']?>,<?=$grow->group_id;?>)"  class="form-control m-input date_filter" readonly placeholder="YYYY-MM-DD" value="" style="width: 60px !important;" />
                                                                                                <span class="input-group-addon">
                                                                                                    <i class="la la-calendar-check-o"></i>
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="m-portlet__head-tools">
                                                                                </div>
                                                                            </div>
                                                                            <div class="m-portlet__body" id="groupBox_<?=$c_key;?>_<?=$grow->group_id;?>">
                                                                                <canvas id="graph_group_trend_<?=$c_key;?>_<?=$grow->group_id;?>" width="600px" height="350px"></canvas>
                                                                                <p id="error_<?=$c_key;?>" style="display:none;color: red;">No Data Found!</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif; ?>
                                                                     <!-- Unit Economics Graph -->
                                                                    <?php if(!empty($grow->unitgraph)) : ?>
                                                                    <?php foreach ($grow->unitgraph as $ug_key => $ug_row) : ?>
                                                                    <div class="col-md-4">
                                                                        <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                                                            <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                                                                <div class="m-portlet__head-caption">
                                                                                    <div class="m-portlet__head-title" style="margin-top:10px;">
                                                                                        <h3 class="m-portlet__head-text">
                                                                                            <?=$ug_row['graph_title'];?>
                                                                                           <!--  <a href="<?=site_url('admin/dashboard/iot/graph/view');?>?id=<?=$ug_row['id'];?>&resource_id=<?=$resource_id?>" class="btn" style="padding:0px;" target="_blank" >
                                                                                           <i class="fa fa-arrows-alt" aria-hidden="true"></i>
                                                                                            </a> -->
                                                                                        </h3>
                                                                                    </div>
                                                                                    <div class="filter_option">
                                                                                        <div class="form-group" style="margin-top:16px;">
                                                                                            <div class='input-group' style="width:150px;margin-right: 0px; margin-left: auto;">
                                                                                                <input type='text' name="start_date" id='m_daterangepicker' onchange="functionFilterUnitGraph(this,<?=$resource_id?>,<?=$ug_row['id'];?>,<?=$ug_key;?>)"  class="form-control m-input date_filter" readonly placeholder="YYYY-MM-DD" value="" style="width: 60px !important;" />
                                                                                                <span class="input-group-addon">
                                                                                                    <i class="la la-calendar-check-o"></i>
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!-- <br> -->
                                                                                </div>
                                                                                <div class="m-portlet__head-tools">
                                                                                </div>
                                                                            </div>
                                                                            <div class="m-portlet__body" id="unitgraphBox_<?=$ug_key;?>">
                                                                                <canvas id="unit_graph_<?=$ug_key;?>" width="600px" height="350px"></canvas>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endforeach; ?>
                                                                    <?php endif; ?>
                                                                        </div>
                                                                    <!-- end -->
                                                                    <?php if(!empty($grow->limit_graph)) : ?>
                                                                            <!-- <?php // foreach ($grow->limit_graph as $l_key => $l_row) : ?> -->
                                                                                <div class="col-md-4">
                                                                                    <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                                                                        <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                                                                            <div class="m-portlet__head-caption">
                                                                                                <div class="m-portlet__head-title" style="margin-top:10px;">
                                                                                                    <h3 class="m-portlet__head-text">
                                                                                                        <?=$grow->limit_graph['label'];?>
                                                                                                    </h3>
                                                                                                </div>
                                                                                                <div class="filter_option">
                                                                                                    <div class="form-group" style="margin-top:16px;">
                                                                                                        <div class='input-group' style="width:150px;margin-right: 0px; margin-left: auto;">
                                                                                                            <input type='text' name="start_date" id='m_daterangepicker' onchange="functionFilterLimitGraph(this,<?=$resource_id?>,<?=$grow->limit_graph['label_id']?>,<?=$grow->group_id;?>)"  class="form-control m-input date_filter" readonly placeholder="YYYY-MM-DD" value="" style="width: 60px !important;" />
                                                                                                            <span class="input-group-addon">
                                                                                                                <i class="la la-calendar-check-o"></i>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <!-- <br> -->
                                                                                                
                                                                                            </div>
                                                                                            <br>
                                                                                            <div class="m-portlet__head-tools">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="m-portlet__body" id="limitgraphbox">
                                                                                            <canvas id="limit_graph_<?=$grow->group_id;?>" width="600px" height="350px"></canvas>
                                                                                            <!-- <p id="error_<?=$l_key;?>" style="display:none;color: red;">No Data Found!</p> -->
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            <!-- <?php //endforeach; ?> -->
                                                                    <?php endif; ?>

                                                                   
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php 
                                                } 
                                            }  ?>
                                            <?php endif;?>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="m-portlet m-portlet--mobile">
                                                        <div class="col-md-12 row">
                                                            <div class="col-md-12">
                                                                <div class="m-portlet" style="margin-top: 16px; box-shadow: none;">
                                                                    <div class="m-portlet__body  m-portlet__body--no-padding">
                                                                        <div class="row m-row--no-padding m-row--col-separator-xl " style="padding-left: 10px;padding-right: 10px;">
                                                                            <!--  -->
                                                                            <?php if(!empty($headerList)) : ?>
                                                                            <?php foreach ($headerList as $key => $row) : 
                                                                                $backcolor = "";
                                                                                $font_color = "";
                                                                                $col_resize = "";
                                                                                $tagTrgat = "";
                                                                                $tagLink = 'javascript:void(0)';
                                                                                if(!empty($row['tag_link']) && $row['tag_link'] != ''){
                                                                                    $tagLink = $row['tag_link'];
                                                                                    $tagTrgat = 'target="_blank"';
                                                                                }
                                                                                if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'small'){
                                                                                    $col_resize = "col-xl-2";
                                                                                    $max_size = 'max-width: 15.66667%;';

                                                                                }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'large'){
                                                                                    $col_resize = "col-xl-3";
                                                                                }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'extra_large'){
                                                                                    $col_resize = "col-xl-4";
                                                                                }else{
                                                                                    $col_resize = "col-xl-2";
                                                                                    $max_size = 'max-width: 15.66667%;';
                                                                                }
                                                                                if($row['val'] == 'N/A'){
                                                                                    $backcolor = "";
                                                                                    $font_color = "";
                                                                                }else{
                                                                                    if(empty($row['label_limit']) && empty($row['label_limit_max'])){
                                                                                        $backcolor = "#ffffff";
                                                                                        $font_color = "#000";
                                                                                    }else{
                                                                                        if($row['val'] > $row['label_limit'] && $row['val'] < $row['label_limit_max'])
                                                                                        {
                                                                                           $backcolor = "#8fff98"; //green
                                                                                            $font_color = "#000";
                                                                                        }
                                                                                        else if($row['val'] < $row['label_limit'])
                                                                                        {
                                                                                            $backcolor = "#fca3a2";  //red
                                                                                            $font_color = "#000";
                                                                                        }
                                                                                        else if($row['val'] > $row['label_limit_max'])
                                                                                        {
                                                                                            $backcolor = "#fca3a2"; //red
                                                                                            $font_color = "#000";
                                                                                        }
                                                                                        else{
                                                                                            $backcolor = "#ffffff";
                                                                                            $font_color = "#000";
                                                                                        }

                                                                                    }
                                                                                }
                                                                                
                                                                                ?>

                                                                            <div class="col-md-12 col-lg-6 <?=$col_resize;?> box_element" style="background-color: <?=$backcolor;?> ! important; <?=$max_size;?>">
                                                                                <div class="m-widget24">
                                                                                    <div class="m-widget24__item">
                                                                                        <h4 class="m-widget24__title">
                                                                                            <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__title" style="color: <?=$font_color;?>;" >
                                                                                            <?=ucfirst($row['col']);?><!-- <?=$row['label_limit']?> / <?=$row['label_limit_max']?> -->
                                                                                            </a>
                                                                                        </h4>
                                                                                        <br>
                                                                                        <span class="m-widget24__stats m--font-info">
                                                                                            <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" style="color: <?=$font_color;?> !important;" >
                                                                                                <?=$row['val'];?>
                                                                                            </a>
                                                                                        </span>
                                                                                        <div class="m--space-10"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php endforeach; ?>
                                                                            <?php endif;?>

                                                                            <!-- spc kpi -->
                                                                            <?php if(!empty($spc_list)) : ?>
                                                                            <?php foreach ($spc_list as $key => $spc_row) :
                                                                                // $kpi_backcolor = $spc_row['tag_color'];
                                                                                $kpi_backcolor = "";
                                                                                $tagTrgat = "";
                                                                                $tagLink = 'javascript:void(0)';
                                                                                $max_size = 'max-width: 15.66667%;';
                                                                            ?>
                                                                            <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="background-color: <?=$kpi_backcolor;?> ! important; <?=$max_size;?>">
                                                                                <div class="m-widget24">
                                                                                    <div class="m-widget24__item">
                                                                                        <h4 class="m-widget24__title">
                                                                                            <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title">
                                                                                            <?=ucfirst($spc_row['label']);?>
                                                                                            </a>
                                                                                        </h4>
                                                                                        <!-- </p> -->
                                                                                        <br>
                                                                                        <span class="m-widget24__stats m--font-info">
                                                                                            <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" >
                                                                                                <?=$spc_row['kpi_value'];?>
                                                                                            </a>
                                                                                        </span>
                                                                                        <div class="m--space-10"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php endforeach; ?>
                                                                            <?php endif;?>
                                                                            <!-- end spc kpi -->

                                                                            <?php if(!empty($booleankpi)) : ?>
                                                                            <?php foreach ($booleankpi as $key => $row) :
                                                                                $kpi_backcolor = $row['tag_color'];
                                                                                $tagTrgat = "";
                                                                                $tagLink = 'javascript:void(0)';
                                                                                $max_size = 'max-width: 15.66667%;';
                                                                            ?>

                                                                            <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="background-color: <?=$kpi_backcolor;?> ! important; <?=$max_size;?>">
                                                                                <div class="m-widget24">
                                                                                    <div class="m-widget24__item">
                                                                                        <h4 class="m-widget24__title">
                                                                                            <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title">
                                                                                            <?=ucfirst($row['kpi_label']);?>
                                                                                            </a>
                                                                                        </h4>
                                                                                        <!-- </p> -->
                                                                                        <br>
                                                                                        <span class="m-widget24__stats m--font-info">
                                                                                            <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" >
                                                                                                <?=$row['kpi_value'];?>
                                                                                            </a>
                                                                                        </span>
                                                                                        <div class="m--space-10"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php endforeach; ?>
                                                                            <?php endif;?>
                                                                            <?php if(!empty($calculationKPI)) : ?>
                                                                            <?php foreach ($calculationKPI as $bbkey => $bbrow) :
                                                                                $tagTrgat = "";
                                                                                $tagLink = 'javascript:void(0)';
                                                                                $max_size = 'max-width: 15.66667%;';
                                                                            ?>

                                                                            <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="<?=$max_size;?>" >
                                                                                <div class="m-widget24">
                                                                                    <div class="m-widget24__item">
                                                                                        <h4 class="m-widget24__title">
                                                                                            <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title">
                                                                                            <?=ucfirst($bbrow['kpi_label']);?>
                                                                                            </a>
                                                                                        </h4>
                                                                                        <!-- </p> -->
                                                                                        <br>
                                                                                        <span class="m-widget24__stats m--font-info">
                                                                                            <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" >
                                                                                                <?=!empty($bbrow['kpi_val']) ? $bbrow['kpi_val'] : 0;?>
                                                                                            </a>
                                                                                        </span>
                                                                                        <div class="m--space-10"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php endforeach; ?>
                                                                            <?php endif;?>
                                                                            <?php if(!empty($complex_kpi)) : $max_size = 'max-width: 15.66667%;'; ?>
                                                                            <?php foreach ($complex_kpi as $kkey => $krow) : ?>
                                                                                <div class="col-md-12 col-lg-6 col-xl-2 box_element" style="<?=$max_size;?>">
                                                                                <div class="m-widget24">
                                                                                    <div class="m-widget24__item">
                                                                                        <h4 class="m-widget24__title">
                                                                                            <a href="javascript:void(0)"  class="m-widget24__title"  >
                                                                                            <?=ucfirst($krow['kpi_lbl']);?>
                                                                                            </a>
                                                                                        </h4>
                                                                                        <br>
                                                                                        <span class="m-widget24__stats m--font-info">
                                                                                            <a href="javascript:void(0)" class="m-widget24__stats m--font-info" >
                                                                                                <?=$krow['kpi_val'];?>
                                                                                            </a>
                                                                                        </span>
                                                                                        <div class="m--space-10"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php endforeach; ?>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 row" style="margin-top: 5px;">
                                                            <?php if(!empty($gaugeList)) : ?>
                                                                <?php foreach ($gaugeList as $g_key => $g_val) : ?>
                                                                    <?php 
                                                                        $is_live = isset($g_val['is_live']) && $g_val['is_live'] == '1' ? true : false;
                                                                        $gtrgatLink = "";
                                                                        $glinkUrl = 'javascript:void(0)';
                                                                        if(!empty($g_val['tag_link']) && $g_val['tag_link'] != ''){
                                                                            $glinkUrl = $g_val['tag_link'];
                                                                            $gtrgatLink = 'target="_blank"';
                                                                        }
                                                                    ?>
                                                                    <div class="col-md-3">
                                                                        <div class="m-portlet box_portlet" style="margin-top: 5px;margin-left: 5px;margin-right: 5px;">
                                                                            <div class="m-portlet__head">
                                                                                <div class="m-portlet__head-caption">
                                                                                    <div class="m-portlet__head-title">
                                                                                        <h6 class="m-portlet__head-text">
                                                                                            <!-- <?=$g_val['col'];?> -->
                                                                                            <a href="<?=$glinkUrl;?>" <?=$gtrgatLink;?>  class="m-widget24__title" style="color: black;"><?=ucfirst($g_val['col']);?></a>
                                                                                        </h3>
                                                                                    </div>
                                                                                </div>
                                                                                <?php if(isset($is_live) && $is_live == true) :?>
                                                                                    <label class="blink" style="color:red;margin-right: -24px;">live</label>
                                                                                <?php endif;?>
                                                                                <div class="m-portlet__head-tools">
                                                                                </div>
                                                                            </div>
                                                                            <div class="m-portlet__body">
                                                                                <canvas class="gauge_canvas" id="gauge_chart_<?=$g_key;?>" width="180px" height="80px" style="display:<?=(!empty($g_val['val']) && $g_val['val'] > 0 ? 'block;' : 'none;')?>" ></canvas>
                                                                                <?php if(empty($g_val['val']) || $g_val['val'] == 'N/A') : ?>
                                                                                <p id="error_<?=$g_key;?>" style="display:<?=(!empty($g_val['val']) && $g_val['val'] > 0 ? 'none;' : 'block')?>;color: red;margin-bottom: 0px;">No Data Found!</p>

                                                                                <br>
                                                                                <?php endif;?>
                                                                                <span class="m-widget24__stats m--font-info">
                                                                                    <a href="javascript:void(0)" class="m-widget24__stats m--font-info">
                                                                                        <?=(!empty($g_val['val']) && $g_val['val'] > 0 ? round($g_val['val'],2) : $g_val['val'] );?> 
                                                                                    </a>
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="col-md-12 row" style="margin-top: 5px;">
                                                            <?php if(!empty($graphLabelArray)) : ?>
                                                            <?php foreach ($graphLabelArray as $g_key => $g_row) : ?>
                                                            <?php 
                                                            $is_live = isset($g_row['is_live']) && $g_row['is_live'] == '1' ? true : false;
                                                            $trgatLink = "";
                                                            $linkUrl = 'javascript:void(0)';
                                                            if(!empty($g_row['tag_link']) && $g_row['tag_link'] != ''){
                                                                $linkUrl = $g_row['tag_link'];
                                                                $trgatLink = 'target="_blank"';
                                                            }
                                                            ?>
                                                            <?php if($g_row['graph_type'] == 'graph2') {
                                                                $graph_type = $g_row['graph_trend_second_type'];
                                                            }else{
                                                                $graph_type = $g_row['graph_trend_type'];
                                                            } ?>
                                                            <div class="col-md-4">
                                                                <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                                                    <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                                                        <div class="m-portlet__head-caption">
                                                                            <div class="m-portlet__head-title" style="margin-top:10px;">
                                                                                <h3 class="m-portlet__head-text">
                                                                                    <!-- <?=$g_row['graph_label'];?> -->
                                                                                    <a href="<?=$linkUrl;?>" <?=$trgatLink;?>  class="m-widget24__title" style="color: black;"><?=ucfirst($g_row['graph_label']);?></a>
                                                                                    <!-- <a href="javascript:void(0);" class="btn" onclick="functionChartZoomView('<?=$g_key;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>','<?=$g_row['graph_name']?>')" style="padding:0px;" ><i class="fa fa-arrows-alt" aria-hidden="true"></i></a> -->
                                                                                </h3>
                                                                            </div>
                                                                            <div class="filter_option">
                                                                            <?php if($g_row['graph_type'] == 'graph1') : ?>
                                                                                <div class="form-group" style="display:none;" >
                                                                                    <select class="form-control m-input graphChangeOption" onchange="functionGraphFilter(this,<?=$g_key;?>,<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>');" id="filter_date_<?=$g_key;?>" >
                                                                                        <option value="today">Today</option>
                                                                                        <option value="yesterday">Yesterday</option>
                                                                                    </select>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                            <?php if($g_row['graph_type'] == 'graph2') : ?>
                                                                            <div class="form-group">
                                                                            <div class='input-group' style="width:150px;margin-right: 25px;display: none;">
                                                                                <input type='text' name="start_date" id='m_daterangepicker_<?=$g_key;?>' onchange="functionDateFilter(this,<?=$g_key;?>,<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>')"  class="form-control m-input date_filter" readonly placeholder="YYYY-MM-DD" value="" style="width: 60px !important;" />
                                                                                <span class="input-group-addon">
                                                                                    <i class="la la-calendar-check-o"></i>
                                                                                </span>
                                                                            </div>
                                                                            </div>
                                                                            <?php endif; ?>
                                                                            <?php if(isset($g_row['change_option']) && $g_row['change_option'] == true) :?>
                                                                                <div class="form-group selectOption">
                                                                                    <select class="form-control m-input graphChangeOption" onchange="functionGraphChange(this,<?=$g_key;?>,<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>');" id="graph_type_<?=$g_key;?>" >
                                                                                        <option value="">Select Graph Type</option>
                                                                                        <option value="line" <?=(isset($graph_type) && $graph_type == 'line' ? 'selected' : '');?> >Line Graph</option>
                                                                                        <option value="bar" <?=(isset($graph_type) && $graph_type == 'bar' ? 'selected' : '');?> >Bar Graph</option>
                                                                                       <!--  <option value="pie" <?=(isset($graph_type) && $graph_type == 'pie' ? 'selected' : '');?> >Pie Graph</option> -->
                                                                                    </select>
                                                                                </div>
                                                                            <?php endif;?>
                                                                            </div>
                                                                        </div>
                                                                        <?php if(isset($is_live) && $is_live == true) :?>
                                                                            <label class="blink" style="color:red;margin-right: -10px;">live</label>
                                                                        <?php endif;?>
                                                                        <div class="m-portlet__head-tools">
                                                                        </div>
                                                                    </div>
                                                                    <div class="m-portlet__body" id="box_<?=$g_key;?>">
                                                                        <canvas id="graph_trend_<?=$g_key;?>" width="600px" height="350px"></canvas>
                                                                        <p id="error_<?=$g_key;?>" style="display:none;color: red;">No Data Found!</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php endforeach; ?>
                                                            <?php endif; ?>
                                                            <?php if(!empty($group_chart_list)) : ?>
                                                            <?php foreach ($group_chart_list as $key => $row) { ?>
                                                            <div class="col-md-4">
                                                                <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                                                    <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                                                        <div class="m-portlet__head-caption">
                                                                            <div class="m-portlet__head-title">
                                                                                <h3 class="m-portlet__head-text">
                                                                                    <?=$row['graph_label'];?>
                                                                                    <!-- <a href="javascript:void(0);" class="btn" onclick="functionZoomView(<?=$resource_id?>,<?=$row['chart_id']?>,<?=$row->group_id;?>)" style="padding:0px;" >
                                                                                    <i class="fa fa-arrows-alt" aria-hidden="true"></i></a> -->
                                                                                </h3>
                                                                            </div>
                                                                        </div>
                                                                        <div class="m-portlet__head-tools">
                                                                        </div>
                                                                    </div>
                                                                    <div class="m-portlet__body" id="box_<?=$key;?>">
                                                                        <canvas id="chart_group_view_<?=$key;?>" width="600px" height="350px"></canvas>
                                                                       <!--  <p id="chart_error_<?=$key;?>" style="display:none;color: red;">No Data Found!</p> -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php } ?>
                                                            <?php endif; ?>
                                                            <?php if(!empty($piearray)) : ?>
                                                            <div class="col-md-4">
                                                                <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                                                    <div class="m-portlet__head">
                                                                        <div class="m-portlet__head-caption">
                                                                            <div class="m-portlet__head-title">
                                                                                <h3 class="m-portlet__head-text">
                                                                                    Losses Counter Tag
                                                                                </h3>
                                                                            </div>
                                                                        </div>
                                                                        <div class="m-portlet__head-tools">
                                                                        </div>
                                                                    </div>
                                                                    <div class="m-portlet__body" id="box_<?=$g_key;?>">
                                                                        <canvas id="losses_graph" width="600px" height="350px"></canvas>
                                                                        <p id="error_losses_graph" style="display:none;color: red;">No Data Found!</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    <?php endif;?>
                                      <?php
                                      foreach ($module_data as $key => $value) {
                                        ?>
                                          <section id="section-bar-<?=$key+1?>">
                                              <div class="row">
                                                  <div class="col-md-12">
                                                      <div class="m-portlet m-portlet--mobile">
                                                          <iframe name="iframe<?=$value->modules_url_id;?>" frameborder=0 src="<?=$value->url;?>" style="width: 100%;height: <?=$value->height;?>px;"></iframe>                                                    
                                                      </div>
                                                  </div>
                                              </div>
                                          </section><?php
                                      }
                                      ?>
                                    </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <?php }else{?>
                        <div class="col-md-12 row"> Coming Soon...</div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <!-- </div> -->
    </div>
</div>
<script type="text/javascript">
    var site_url = "<?=site_url();?>";
</script>   

<!--begin::Base Scripts -->
<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
<!--end::Base Scripts -->   
<!--begin::Page Snippets -->
<script src="<?=site_url();?>assets/app/js/dashboard.js" type="text/javascript"></script>
<!--end::Page Snippets -->

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/validator/validation.js?<?=time();?>" type="text/javascript"></script>
<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/serverJS/serverAjaxCall.js?<?=time();?>" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/Chart.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/gauge.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>
<script>
  (function() {

    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });

  })();
</script>

<script type="text/javascript">
  function refreshIframe(id) {
    var ifr = document.getElementsByName('iframe'+id)[0];
    ifr.src = ifr.src;
  }
</script>
<script type="text/javascript">
    var BootstrapDaterangepicker = function () {
         var demos = function () {
            // minimum setup
            $('#m_daterangepicker_1, #m_daterangepicker_1_modal').daterangepicker({
                buttonClasses: 'm-btn btn',
                applyClass: 'btn-primary',
                cancelClass: 'btn-secondary'
            });
            $('.date_filter').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                // minYear: 1901,
                // maxYear: parseInt(moment().format('YYYY'),10)
            }, function(start, end, label) {
                // $('#m_daterangepicker_2 .form-control').val( start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
                $("#start_date").val(start.format('D/MM/YYYY'));
                // $("#end_date").val(end.format('D/MM/YYYY'));
            });
        }
        return {
        // public functions
            init: function() {
                demos(); 
                // validationDemos();
            }
        };
    }();
    jQuery(document).ready(function() {    
        BootstrapDaterangepicker.init();
    });
</script>
<script type="text/javascript">
    function printDiv() 
    {
        window.print();
    }

    $("#resource_id").select2({placeholder:'Select Resource'});
    $("#resource_id").on("change", function(){
        var resource_id = $(this).find(":selected").val();
        if(resource_id){
            // location.reload();
            window.location.replace(site_url+'admin/dashboard/iot?resource_id='+resource_id);
        }
    });
</script>
<script type="text/javascript">
    Chart.defaults.global.legend.labels.usePointStyle = true;

    function getRandomColor() {
        const colorsArray = ["rgba(255, 99, 132, 0.2)","rgba(54, 162, 235, 0.2)","rgba(255, 206, 86, 0.2)","rgba(75, 192, 192, 0.2)","rgba(153, 102, 255, 0.2)","rgba(255, 159, 64, 0.2)"];
        const random = Math.floor(Math.random() * colorsArray.length);
        return colorsArray[random];
    }
    function getRandomBorderColor(back_color){
        var objArray = {"rgba(255, 99, 132, 0.2)":"rgba(255, 99, 132, 1)", "rgba(54, 162, 235, 0.2)":"rgba(54, 162, 235, 1)","rgba(255, 206, 86, 0.2)":"rgba(255, 206, 86, 1)","rgba(75, 192, 192, 0.2)":"rgba(75, 192, 192, 1)","rgba(153, 102, 255, 0.2)":"rgba(153, 102, 255, 1)","rgba(255, 159, 64, 0.2)":"rgba(255, 159, 64, 1)"};
        return objArray[back_color];
    }
    function limitcolor(){
        return "rgba(255, 0, 0)";
    }
    function working_color(index){
        const limit_arr = ["#FFA500","#ff0000","#CC0099","#6A1B9A","#5499C7","#80B3FF"];
        return limit_arr[index];
    }
    function randomColorNew(indexitem = 0) {
        const listof_color = ["#D98880","#C39BD3","#85C1E9","#7DCEA0","#F8C471","#808B96","#1E8449","#9A7D0A","#FFEE58","#80DEEA","#0000CC","#CCCC99","#00838F","#CC0099","#6A1B9A","#5499C7","#80B3FF"];
        return listof_color[indexitem];
    }

    <?php if(!empty($graphLabelArray)) : ?>
        <?php foreach ($graphLabelArray as $g_key => $g_row) : ?>
            var canvas_ids = "graph_trend_<?=$g_key;?>";
            var graph_titale = "<?=$g_row['graph_label'];?>";
            <?php if($g_row['graph_type'] == 'graph2') { ?>
                var graph_type = "<?=$g_row['graph_trend_second_type'];?>";
            <?php }else{ ?>
                var graph_type = "<?=$g_row['graph_trend_type'];?>";
            <?php }?>
            <?php if($g_row['type'] == 'single') : ?>
                var x_arr = [];
                var lab_xaxix = [];
                var data_y = [];
                var dataset_arr = [];
                var lables_x = "<?=$g_row['label'];?>";

                <?php foreach ($g_row['data'] as $key => $d_row) { ?>
                    data_y.push("<?=$d_row->tdata;?>");
                    lab_xaxix.push("<?=$d_row->x_axis;?>");
                   /* lab_xaxix.push("<?=date("H:i",strtotime($d_row->created_at));?>");*/
                <?php } ?>
                var background_color = randomColorNew(1);
                // var back_ground_color = getRandomColor();

                // var border_color = getRandomBorderColor(back_ground_color);
                var data_obj = {
                    label : lables_x,
                    backgroundColor: background_color,
                    borderColor: background_color,
                    borderWidth: 1,
                    data : data_y,
                    fill: false
                };
                dataset_arr.push(data_obj);
                <?php if(!empty($g_row['analog_limit'])) : ?>
                    var arrayLength = lab_xaxix.length;

                    <?php foreach ($g_row['analog_limit'] as $key => $row) { ?>
                        var data_y = [];
                        var lables_x = "<?=$row['label'];?>";
                        for (var i = 0; i < arrayLength; i++) {
                            data_y.push("<?=$row['value'];?>");
                        } 
                        var limit_color = working_color("<?=$key;?>");
                        var back_ground_color = limitcolor();
                        var border_color = limitcolor();
                        var data_obj = {
                            label : lables_x,
                            backgroundColor: limit_color,
                            borderColor: limit_color,
                            borderWidth: 1,
                            data : data_y,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                    <?php } ?>
                <?php endif;?>
                <?php if(!empty($g_row['analoglimit'])) : ?>
                    <?php foreach ($g_row['analoglimit'] as $key => $row) { ?>
                        var data_y = [];
                        var lables_x = "<?=$row['label'];?>";
                        <?php foreach ($row['value'] as $key => $d_row) { ?>
                            data_y.push("<?=$d_row;?>");
                        <?php } ?>
                        var limit_color = working_color("<?=$key;?>");
                        var back_ground_color = limitcolor();
                        var border_color = limitcolor();
                        var data_obj = {
                            label : lables_x,
                            backgroundColor: limit_color,
                            borderColor: limit_color,
                            borderWidth: 1,
                            data : data_y,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                    <?php } ?>
                <?php endif;?>
                new Chart(document.getElementById(canvas_ids), {
                    type: graph_type,
                    data: {
                        labels: lab_xaxix,
                        datasets: dataset_arr,
                    },
                    options: {
                        title: {
                            display: false,
                            text: graph_titale
                        },
                        plugins: {
                            labels: false
                            // legend: {
                            //     display: true,
                            //     position: 'top',
                            // }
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
            <?php else : ?>
                <?php if($g_row['type'] == 'multiple' && !empty($g_row['dataArray'])) : ?>
                    var dataset_arr2 = [];
                    var x_arr = [];
                    var lables_h = [];
                    var i_countar = 0;
                    <?php foreach ($g_row['dataArray'] as $key => $row) { ?>
                        var k_counter = 0;
                        var lables_xt = "<?=$row['label'];?>";
                        x_arr.push("<?=$row['label'];?>");
                        var data_yy = [];

                        <?php foreach ($row['data'] as $key => $d_row) { ?>
                            k_counter++;
                            data_yy.push("<?=$d_row->tdata;?>");
                            if(i_countar == 0){
                                lables_h.push("<?=$d_row->x_axis;?>");
                                // lables_h.push("<?=$d_row->shift_hour;?>");
                            }
                        <?php } ?>
                        i_countar++;
                        var background_color = randomColorNew(i_countar);
                        // var back_ground_color = getRandomColor();
                        // var border_color = getRandomBorderColor(back_ground_color);
                        var data_obj_t = {
                            label : lables_xt,
                            backgroundColor: background_color,
                            borderColor: background_color,
                            borderWidth: 1,
                            data : data_yy,
                            fill: false
                        };
                        dataset_arr2.push(data_obj_t);

                    <?php } ?>
                    <?php if(!empty($g_row['analog_limit'])) : ?>
                        var arrayLength = lables_h.length;

                        <?php foreach ($g_row['analog_limit'] as $key => $row) { ?>
                            var data_yy = [];
                            var lables_xt = "<?=$row['label'];?>";
                            for (var i = 0; i < arrayLength; i++) {
                                data_yy.push("<?=$row['value'];?>");
                            } 
                            var limit_color = working_color("<?=$key;?>");
                            var back_ground_color = limitcolor();
                            var border_color = limitcolor();
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: limit_color,
                                borderColor: limit_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        <?php } ?>
                    <?php endif;?>
                    new Chart(document.getElementById(canvas_ids), {
                        type: graph_type,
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
                                // legend: {
                                //     display: true,
                                //     position: 'top',
                                // }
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

                <?php endif;?>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif;?>
    <?php if(!empty($group_chart_list)) : ?>
        <?php foreach ($group_chart_list as $key => $grow) { ?>
            var canvas_ids_chart = "chart_group_view_<?=$key;?>";
            var graph_titale = "<?=$grow['graph_label'];?>";
            var second_scale = "<?=$grow['second_scale'];?>";
            var dataset_arr2 = [];
            var x_arr = [];
            var lables_h = [];
            var i_countar = 0;
            <?php foreach ($grow['dataArray'] as $key => $row) { ?>
                var k_counter = 0;
                var lables_xt = "<?=$row['label'];?>";
                x_arr.push("<?=$row['label'];?>");
                var data_yy = [];

                <?php foreach ($row['data'] as $key => $d_row) { ?>
                    k_counter++;
                    data_yy.push("<?=$d_row->tdata;?>");
                    if(i_countar == 0){
                        lables_h.push("<?=$d_row->x_axis;?>");
                    }
                <?php } ?>
                i_countar++;
                var background_color = randomColorNew(i_countar);
                // var back_ground_color = getRandomColor();
                // var border_color = getRandomBorderColor(back_ground_color);
                var data_obj_t = {
                    label : lables_xt,
                    backgroundColor: background_color,
                    borderColor: background_color,
                    borderWidth: 1,
                    data : data_yy,
                    fill: false
                };
                dataset_arr2.push(data_obj_t);

            <?php } ?>
            <?php if(!empty($grow['limit'])) : ?>
                var arrayLength = lables_h.length;

                <?php foreach ($grow['limit'] as $key => $row) { ?>
                    var data_yy = [];
                    var lables_xt = "<?=$row['label'];?>";
                    for (var i = 0; i < arrayLength; i++) {
                        data_yy.push("<?=$row['value'];?>");
                    } 
                    var back_ground_color = limitcolor();
                    var border_color = limitcolor();
                    var data_obj_t = {
                        label : lables_xt,
                        backgroundColor: back_ground_color,
                        borderColor: border_color,
                        borderWidth: 1,
                        data : data_yy,
                        fill: false
                    };
                    dataset_arr2.push(data_obj_t);
                <?php } ?>
            <?php endif;?>
            new Chart(document.getElementById(canvas_ids_chart), {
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
                        // labels: false
                        legend: {
                            display: true,
                            position: 'top',
                        }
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
        <?php } ?>
    <?php endif; ?>

</script>
<script type="text/javascript">
    function functionGraphChange(graphArray,graph_ids_index = "",resource_id = 0,label_id = 0,dataType = "",graph_default = ""){
        var graph_ids = "graph_trend_"+graph_ids_index;
        var box_ids = "box_"+graph_ids_index;
        var m_daterangepicker = "#m_daterangepicker_"+graph_ids_index;
        var m_datepicker = $(m_daterangepicker).val();
        var filter_ids = "#filter_date_"+graph_ids_index;
        var filter_date_m = $(filter_ids).find("option:selected").val();
        var filter_date = (filter_date_m && filter_date_m != 'undefined' ? filter_date_m : m_datepicker);
        // m_daterangepicker_
        var graph_type_temp = $(graphArray).find("option:selected").val();
        var graph_type = (graph_type_temp && graph_type_temp != 'undefined' ? graph_type_temp : 'line');
        // alert(filter_date);
        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/filterDashboarGraph",
            data:{resource_id:resource_id,label_id:label_id,dataType:dataType,graph_default:graph_default,graph_type:graph_type,filter_date:filter_date},
            global: false,
            success:function(dataRespons){
                $("canvas#"+graph_ids).remove();
                var graphData = JSON.parse(dataRespons);
                if(typeof graphData !== 'undefined' && graphData != null){
                    // $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="600px" height="350px"></canvas>');
                    $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="296px" height="172px"></canvas>');
                    $.each(graphData, function(key, value) {
                        var graph_titale = value['graph_label']
                        if(value['type'] == 'single'){
                            var x_arr = [];
                            var lab_xaxix = [];
                            var data_y = [];
                            var dataset_arr = [];
                            var lables_x = value['label'];
                            var dataobj=  value['data'];
                            for (let x in dataobj) {
                                data_y.push(dataobj[x].tdata);
                                var mydate = new Date(dataobj[x].created_at);
                                var hour = mydate.getHours();
                                var minutes = mydate.getMinutes();
                                lab_xaxix.push(dataobj[x].x_axis);
                                // lab_xaxix.push(hour+":"+minutes);
                            }
                            var background_color = randomColorNew(1);
                            // var back_ground_color = getRandomColor();
                            // var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_y,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                            if(value['analog_limit']){
                                var arrayLength = lab_xaxix.length;
                                $.each(value['analog_limit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    for (var i = 0; i <= arrayLength; i++) {
                                        data_y.push(anvalue['value']);
                                    } 
                                    var back_ground_color = limitcolor();
                                    var border_color = limitcolor();
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        // type: "line",
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(value['analoglimit']){
                                $.each(value['analoglimit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    var dataobj=  anvalue['value'];
                                    for (let x in dataobj) {
                                        data_y.push(dataobj[x]);
                                    }
                                    var back_ground_color = limitcolor();
                                    var border_color = limitcolor();
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(graph_type == 'bar'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'bar',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            labels: false
                                            // legend: {
                                            //     display: true,
                                            //     position: 'top',
                                            // }
                                        },
                                        title: {
                                            display: true,
                                            text: graph_titale
                                        },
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
                            }
                            
                            if(graph_type == 'line'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'line',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr,
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            // labels: false
                                            legend: {
                                                display: true,
                                                position: 'top',
                                            }
                                        },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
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
                            }
                        }else{

                        }
                    });
                }
            }
        });
        // alert(graph_ids+" resource_id = "+resource_id+" type ="+graph_type);
    }
    function functionGraphFilter(graphArray,graph_ids_index = "",resource_id = 0,label_id = 0,dataType = "",graph_default = ""){
        var graph_ids = "graph_trend_"+graph_ids_index;
        // alert(graph_ids);
        var box_ids = "box_"+graph_ids_index;
        var type_ids = "#graph_type_"+graph_ids_index;
        var filter_date = $(graphArray).find("option:selected").val();
        var graph_type_temp = $(type_ids).find("option:selected").val();
        var graph_type = (graph_type_temp && graph_type_temp != 'undefined' ? graph_type_temp : 'line');
        // alert(graph_type);
        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/filterDashboarGraph",
            data:{resource_id:resource_id,label_id:label_id,dataType:dataType,graph_default:graph_default,filter_date:filter_date,graph_type:graph_type},
            global: false,
            success:function(dataRespons){
                $("canvas#"+graph_ids).remove();
                var graphData = JSON.parse(dataRespons);
                if(typeof graphData !== 'undefined' && graphData != null){
                    // console.log(graphData);
                    $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="296px" height="172px"></canvas>');
                    // $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="600px" height="350px"></canvas>');
                    $.each(graphData, function(key, value) {
                        var graph_titale = value['graph_label']
                        if(value['type'] == 'single'){
                            var x_arr = [];
                            var lab_xaxix = [];
                            var data_y = [];
                            var dataset_arr = [];
                            var lables_x = value['label'];
                            var dataobj=  value['data'];
                            for (let x in dataobj) {
                                data_y.push(dataobj[x].tdata);
                                var mydate = new Date(dataobj[x].created_at);
                                var hour = mydate.getHours();
                                var minutes = mydate.getMinutes();
                                // lab_xaxix.push(hour+":"+minutes);
                                lab_xaxix.push(dataobj[x].x_axis);
                            }
                            var background_color = randomColorNew(1);
                            // var back_ground_color = getRandomColor();
                            // var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_y,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                            if(value['analog_limit']){
                                var arrayLength = lab_xaxix.length;
                                $.each(value['analog_limit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    for (var i = 0; i <= arrayLength; i++) {
                                        data_y.push(anvalue['value']);
                                    } 
                                    var back_ground_color = limitcolor();
                                    var border_color = limitcolor();
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        // type: "line",
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(value['analoglimit']){
                                $.each(value['analoglimit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    var dataobj=  anvalue['value'];
                                    for (let x in dataobj) {
                                        data_y.push(dataobj[x]);
                                    }
                                    // for (var i = 0; i <= arrayLength; i++) {
                                    //     data_y.push(anvalue['value']);
                                    // } 
                                    var back_ground_color = limitcolor();
                                    var border_color = limitcolor();
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        // type: "line",
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(graph_type == 'bar'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'bar',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            labels: false
                                            // legend: {
                                            //     display: true,
                                            //     position: 'top',
                                            // }
                                        },
                                        title: {
                                            display: true,
                                            text: graph_titale
                                        },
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
                            }
                            
                            if(graph_type == 'line'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'line',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr,
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            // labels: false
                                            legend: {
                                                display: true,
                                                position: 'top',
                                            }
                                        },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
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
                            }
                        }else{

                        }
                    });
                }
            }
        });
        // alert(graph_ids+" resource_id = "+resource_id+" type ="+graph_type);
    }

    var pageLoaded = 0;
    $(document).ready(function(){
        setTimeout(function () {
            pageLoaded++; 
        }, 3000);
    });
    function functionDateFilter(graphArray,graph_ids_index = "",resource_id = 0,label_id = 0,dataType = "",graph_default = ""){
        if(pageLoaded == 0){
            return false;
        }
        // return false;
        var graph_ids = "graph_trend_"+graph_ids_index;

        var box_ids = "box_"+graph_ids_index;
        var type_ids = "#graph_type_"+graph_ids_index;
        var filter_date = $(graphArray).val();
        var graph_type_temp = $(type_ids).find("option:selected").val();
        var graph_type = (graph_type_temp && graph_type_temp != 'undefined' ? graph_type_temp : 'line');
        $("canvas#"+graph_ids).remove();

        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/filterDashboarGraph",
            data:{resource_id:resource_id,label_id:label_id,dataType:dataType,graph_default:graph_default,filter_date:filter_date,graph_type:graph_type},
            global: false,
            success:function(dataRespons){
                // alert(graph_ids);
                
                // return false;
                var graphData = JSON.parse(dataRespons);
                // console.log(graphData);
                if(typeof graphData !== 'undefined' && graphData != null){
                    $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="296px" height="172px"></canvas>');
                    // $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="600px" height="350px"></canvas>');
                    $.each(graphData, function(key, value) {

                        var graph_titale = value['graph_label']
                        var lables_h = [];
                        if(value['type'] == 'single'){
                            var x_arr = [];
                            var lab_xaxix = [];
                            var data_y = [];
                            var dataset_arr = [];
                            var lables_x = value['label'];
                            var dataobj=  value['data'];
                            for (let x in dataobj) {
                                data_y.push(dataobj[x].tdata);
                                var mydate = new Date(dataobj[x].created_at);
                                var hour = mydate.getHours();
                                var minutes = mydate.getMinutes();
                                // lab_xaxix.push(hour+":"+minutes);
                                lab_xaxix.push(dataobj[x].x_axis);
                            }
                            var background_color = randomColorNew(1);
                            // var back_ground_color = getRandomColor();
                            // var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_y,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                            if(value['analog_limit']){
                                var arrayLength = lab_xaxix.length;
                                $.each(value['analog_limit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    for (var i = 0; i <= arrayLength; i++) {
                                        data_y.push(anvalue['value']);
                                    } 
                                    var back_ground_color = limitcolor();
                                    var border_color = limitcolor();
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        // type: "line",
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(value['analoglimit']){
                                $.each(value['analoglimit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    var dataobj=  anvalue['value'];
                                    for (let x in dataobj) {
                                        data_y.push(dataobj[x]);
                                    }
                                    var back_ground_color = limitcolor();
                                    var border_color = limitcolor();
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(graph_type == 'bar'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'bar',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            labels: false
                                            // legend: {
                                            //     display: true,
                                            //     position: 'top',
                                            // }
                                        },
                                        title: {
                                            display: true,
                                            text: graph_titale
                                        },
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
                            }
                            
                            if(graph_type == 'line'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'line',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr,
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            // labels: false
                                            legend: {
                                                display: true,
                                                position: 'top',
                                            }
                                        },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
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
                            }
                        }else{
                            var dataset_arr2 = [];
                            var x_arr = [];
                            var i_countar = 0;
                            var dataobj=  value['dataArray'];
                            for (let x in dataobj) {
                                var k_counter = 0;
                                var lables_xt = dataobj[x].label;
                                x_arr.push(dataobj[x].label);
                                var data_yy = [];
                                var rowData = dataobj[x].data;
                                for(let y in rowData){
                                    k_counter++;
                                    data_yy.push(rowData[y].tdata);
                                    if(i_countar == 0){
                                        // lables_h.push(rowData[y].shift_hour);
                                        lables_h.push(rowData[y].x_axis);
                                    }
                                }
                                i_countar++;
                                // console.log(lables_h);
                                var background_color = randomColorNew(i_countar);
                                // var back_ground_color = getRandomColor();
                                // var border_color = getRandomBorderColor(back_ground_color);
                                var data_obj_t = {
                                    label : lables_xt,
                                    backgroundColor: background_color,
                                    borderColor: background_color,
                                    borderWidth: 1,
                                    data : data_yy,
                                    fill: false
                                };
                                dataset_arr2.push(data_obj_t);
                                
                            }
                            if(value['analog_limit']){
                                var arrayLength = lables_h.length;
                                
                                $.each(value['analog_limit'], function(ankey, anvalue) {
                                    // console.log(anvalue);
                                    var data_yy = [];
                                    var lables_xt = anvalue.label;
                                    for (var i = 0; i < arrayLength; i++) {
                                        data_yy.push(anvalue.value);
                                    } 
                                    var back_ground_color = limitcolor();
                                    var border_color = limitcolor();
                                    var data_obj_t = {
                                        label : lables_xt,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_yy,
                                        fill: false
                                    };
                                    dataset_arr2.push(data_obj_t);
                                });
                            }
                           
                            // console.log(lables_h);
                            if(graph_type == 'line'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'line',
                                    data: {
                                        labels: lables_h,
                                        datasets: dataset_arr2,
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            // labels: false
                                            legend: {
                                                display: true,
                                                position: 'top',
                                            }
                                        },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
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
                            }
                            if(graph_type == 'bar'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'bar',
                                    data: {
                                        labels: lables_h,
                                        datasets: dataset_arr2
                                    },
                                    options: {
                                        // legend: { display: false },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        plugins: {
                                            labels: false
                                            // legend: {
                                            //     display: true,
                                            //     position: 'top',
                                            // }
                                        },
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
                            }
                        }
                    });
                }
            }
        });
    }

    function functionGroupGraphFilter(filterDate,graph_ids_index = "",resource_id = 0,chart_id = 0,group_id = 0){
        if(pageLoaded == 0){
            return false;
        }
        var graph_ids = "graph_group_trend_"+graph_ids_index;
        // console.log(graph_ids);
        var boxDiv = "groupBox_"+graph_ids_index;
        var fromdate = $(filterDate).val();
        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/filterCombinedGraph",
            data:{resource_id:resource_id,chart_id:chart_id,group_id:group_id,fromdate:fromdate},
            global: false,
            success:function(dataRespons)
            {
                $("canvas#"+graph_ids).remove();
                var graphData = JSON.parse(dataRespons);
                // console.log(graphData[0]);
                if(typeof graphData[0] !== 'undefined' && graphData[0] != null)
                {
                    $("div#"+boxDiv).append('<canvas id="'+graph_ids+'"></canvas>');
                    /*new func*/
                    var graph_titale = graphData[0].graph_label;
                    var second_scale = graphData[0].second_scale;
                    var dataset_arr2 = [];
                    var x_arr = [];
                    var lables_h = [];
                    var i_countar = 0;
                    var dataobj =  graphData[0].dataArray;
                    var total_tags = dataobj.length;
                    for (let x in dataobj) {
                        var k_counter = 0;
                        var lables_xt = dataobj[x].label;
                        x_arr.push(dataobj[x].label);
                        var data_yy = [];
                        var rowData = dataobj[x].data;
                        for(let y in rowData){
                            k_counter++;
                            data_yy.push(rowData[y].tdata);
                            if(i_countar == 0){
                                lables_h.push(rowData[y].x_axis);
                            }
                        }
                        i_countar++;
                        var background_color = randomColorNew(i_countar);
                        var yaxisIds = 'y'+i_countar;
                        // var back_ground_color = getRandomColor();
                        // var border_color = getRandomBorderColor(back_ground_color);

                        if(total_tags >= 2 && second_scale == '1'){
                            if(i_countar > 2){
                                var yaxixs_val = "y1";
                            }else{
                                var yaxixs_val = yaxisIds;
                            }
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_yy,
                                yAxisID: yaxixs_val,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        }else{
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        }
                    } 

                    var graph_limit = graphData[0].limit;
                    if(graph_limit){
                        var arrayLength = lables_h.length;
                        // var rowData = graph_limit.data;
                        for(let y in graph_limit){
                            var data_yy = [];
                            var lables_xt = graph_limit[y].label;
                            for (var i = 0; i < arrayLength; i++) {
                                data_yy.push(graph_limit[y].value);
                            }
                            var back_ground_color = limitcolor();
                            var border_color = limitcolor();
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        }

                    }
                    // console.log(graph_limit);

                    // console.log(dataset_arr2);
                    if(total_tags >= 2 && second_scale == '1'){
                        new Chart(document.getElementById(graph_ids), {
                            type: 'line',
                            data: {
                                labels: lables_h,
                                datasets: dataset_arr2,
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                plugins: {
                                    // labels: false
                                    legend: {
                                        display: true,
                                        position: 'top',
                                    }
                                },
                                scales: {
                                    yAxes: [{
                                        id: 'y1',
                                        type: 'linear',
                                        position: 'left',
                                    }, {
                                        id: 'y2',
                                        type: 'linear',
                                        position: 'right',
                                    }]
                                }
                            }
                        });
                    }else{
                        new Chart(document.getElementById(graph_ids), {
                            type: 'line',
                            data: {
                                labels: lables_h,
                                datasets: dataset_arr2,
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                plugins: {
                                    // labels: false
                                    legend: {
                                        display: true,
                                        position: 'top',
                                    }
                                },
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
                    }
                }
            }
        });
    }
    function functionFilterLimitGraph(filterDate,resource_id,label_id,group_id){
        if(pageLoaded == 0){
            return false;
        }
        var fromdate = $(filterDate).val();
        var graph_ids = "limit_graph_"+group_id;

        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/limitGraphFilter",
            data:{resource_id:resource_id,group_id:group_id,fromdate:fromdate,label_id:label_id},
            global: false,
            success:function(dataRespons)
            {
                $("canvas#"+graph_ids).remove();
                var graphData = JSON.parse(dataRespons);
                if(typeof graphData !== 'undefined' && graphData.length != 0)
                {
                    $("div#limitgraphbox").append('<canvas id="'+graph_ids+'"></canvas>');
                    /*new func*/
                    var graph_titale = graphData.label;
                    var lab_xaxix = [];
                    var data_y = [];
                    var dataset_arr = [];
                    var lables_x = 'limit count';
                    var dataobj =  graphData.data;
                    for (let x in dataobj) {
                        data_y.push(dataobj[x].tdata);
                        lab_xaxix.push(dataobj[x].x_axis);
                    }
                    var background_color = randomColorNew(i_countar);
                    // var back_ground_color = getRandomColor();
                    // var border_color = getRandomBorderColor(back_ground_color);
                    var data_obj = {
                        label : lables_x,
                        backgroundColor: background_color,
                        borderColor: background_color,
                        borderWidth: 1,
                        data : data_y,
                        fill: false
                    };
                    dataset_arr.push(data_obj);

                    new Chart(document.getElementById(graph_ids), {
                        type: 'line',
                        data: {
                            labels: lab_xaxix,
                            datasets: dataset_arr,
                        },
                        options: {
                            responsive: true,
                            title: {
                                display: false,
                                text: graph_titale
                            },
                            plugins: {
                                // labels: false
                                legend: {
                                    display: true,
                                    position: 'top',
                                }
                            },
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
                }
            }
        });
    }
    function functionZoomView(resource_id = 0,chart_id = 0,group_id = 0){
        var url = site_url+"admin/dashboard/iot/view?resource_id="+resource_id+"&chart_id="+chart_id+"&group_id="+group_id+"&type=groupGraph&view_type=dashboard";
        window.open(url, '_blank');
    }
    function functionChartZoomView(graph_ids_index,resource_id = 0,label_id = 0,dataType = "",graph_default = "",graph_name = ""){
        var type_ids = "#graph_type_"+graph_ids_index;
        var graph_type_temp = $(type_ids).find("option:selected").val();
        var graph_type = (graph_type_temp && graph_type_temp != 'undefined' ? graph_type_temp : 'line');
        var url = site_url+"admin/dashboard/iot/view?resource_id="+resource_id+"&label_id="+label_id+"&graph_default="+graph_default+"&dataType="+dataType+"&graph_type="+graph_type+"&graph_name="+graph_name+"&view_type=dashboard";
        // alert(url);
        window.open(url, '_blank');
    }
    function functionFilterUnitGraph(filterDate,resource_id,graph_id,ids){
        if(pageLoaded == 0){
            return false;
        }
        var graph_ids = "unit_graph_"+ids;
        var boxDiv = "unitgraphBox_"+ids;
        var fromdate = $(filterDate).val();
        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/filterUnitGraph",
            data:{graph_id:graph_id,resource_id:resource_id,fromdate:fromdate},
            global: false,
            success:function(dataRespons)
            {
                $("canvas#"+graph_ids).remove();
                var graphData = JSON.parse(dataRespons);

                // console.log(graphData);
                if(typeof graphData !== 'undefined' && graphData != null)
                {
                    $("div#"+boxDiv).append('<canvas id="'+graph_ids+'"></canvas>');
                    /*new func*/
                    var graph_titale = graphData.graph_title;
                    // console.log(graph_titale);
                    var dataset_arr2 = [];
                    var x_arr = [];
                    var lables_h = [];
                    var i_countar = 0;
                    var dataobj =  graphData.dataList;
                    // console.log(dataobj);
                    var k_counter = 0;
                    var lables_xt = graphData.columns_label;
                    // var lables_xt = "Legend's Label";
                    var data_yy = [];
                    for(let y in dataobj){
                        lables_h.push(dataobj[y].shift_date);
                        if(dataobj[y].data != null){
                            data_yy.push(dataobj[y].data);
                        }else{
                            data_yy.push(0);
                        }
                    }
                    var background_color = randomColorNew(1);
                    // var back_ground_color = getRandomColor();
                    // var border_color = getRandomBorderColor(back_ground_color);
                    var data_obj_t = {
                        label : lables_xt,
                        backgroundColor: background_color,
                        borderColor: background_color,
                        borderWidth: 1,
                        data : data_yy,
                        fill: false
                    };
                    dataset_arr2.push(data_obj_t);
                    // console.log(dataset_arr2);
                  
                    new Chart(document.getElementById(graph_ids), {
                        type: 'line',
                        data: {
                            labels: lables_h,
                            datasets: dataset_arr2,
                        },
                        options: {
                            responsive: true,
                            title: {
                                display: false,
                                text: graph_titale
                            },
                            plugins: {
                                // labels: false
                                legend: {
                                    display: true,
                                    position: 'top',
                                }
                            },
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
                }
            }
        });
    }
</script>
<script type="text/javascript" src="https://bernii.github.io/gauge.js/dist/gauge.min.js" ></script>
<script type="text/javascript">
    function getRandomColorGauge() {
        const colorsArray = ["#30B32D","#FFDD00","#F03E3E","#0074CC","#eb09d1","#09cdeb"];
        const random = Math.floor(Math.random() * colorsArray.length);
        return colorsArray[random];
    }
    <?php if(!empty($gaugeList)) : ?>
        <?php foreach ($gaugeList as $key => $row) { ?>
            <?php if(!empty($row['val']) && $row['val'] > 0 ) : ?>
            var ids = "gauge_chart_<?=$key?>";
            var val = parseFloat("<?=(!empty($row['val']) ? $row['val'] : 0);?>");
            var min_val = parseFloat("<?=(!empty($row['min_val']) ? $row['min_val'] : 0);?>");
            var max_val = parseFloat("<?=(!empty($row['max_val']) ? $row['max_val'] : 0);?>");
            var active_color = "";
            if(val < min_val){
                active_color = "#008000";
            }else if(val >= min_val && val <= max_val){
                // active_color = "#42f560";
                active_color = "#FFA500";
            }else{
                active_color = "#ff0000";
                // active_color = "#F03E3E";
            }
            // var max_val =  (val + ((val*20)/100));
            var random_color = getRandomColorGauge();
            var opts = {
                    angle: 0, // The span of the gauge arc
                    lineWidth: 0.2, // The line thickness
                    radiusScale: 1, // Relative radius
                    pointer: {
                        length: 0.55, // // Relative to gauge radius
                        strokeWidth: 0.049, // The thickness
                        color: '#000000' // Fill color
                    },
                    limitMax: false,     // If false, max value increases automatically if value > maxValue
                    limitMin: false,     // If true, the min value of the gauge will be fixed
                    colorStart: '#f56358',   // Colors
                    colorStop: active_color,    // just experiment with them
                    strokeColor: '#E0E0E0',  // to see which ones work best for you
                    generateGradient: true,
                    highDpiSupport: true,     // High resolution support
                      // renderTicks is Optional
                    renderTicks: {
                        divisions: 7,
                        divWidth: 1.5,
                        divLength: 0.88,
                        divColor: '#333333',
                        subDivisions: 6,
                        subLength: 0.42,
                        subWidth: 1.3,
                        subColor: '#666666'
                    },
                    staticLabels: {
                        font: "8px sans-serif",  // Specifies font
                        labels: [min_val, val, max_val],  // Print labels at these values
                        color: "#000000",  // Optional: Label text color
                        fractionDigits: 0  // Optional: Numerical precision. 0=round off.
                    },

                  
                };
                var target = document.getElementById(ids); // your canvas element
                var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                gauge.maxValue = max_val; // set max gauge value
                gauge.setMinValue(min_val);  // Prefer setter over gauge.minValue = 0
                gauge.animationSpeed = 45; // set animation speed (32 is default value)
                gauge.set(val); // set actual value
            <?php endif;?>
        <?php } ?>
    <?php endif;?>
</script>
<script type="text/javascript">
<?php if(!empty($groupLabel)) : ?>
    <?php foreach ($groupLabel as $gkey => $grow) { ?>
        <?php if(!empty($grow->gaugeList)) : ?>
            <?php foreach ($grow->gaugeList as $key => $row) : ?>
                <?php if(!empty($row['val']) && $row['val'] > 0 ) : ?>
                var ids = "gauge_chart_<?=$key?>_<?=$grow->group_id;?>";
                var val = parseFloat("<?=(!empty($row['val']) ? $row['val'] : 0);?>");
                var min_val = parseFloat("<?=(!empty($row['min_val']) ? $row['min_val'] : 0);?>");
                var max_val = parseFloat("<?=(!empty($row['max_val']) ? $row['max_val'] : 0);?>");
                var active_color = "";
                if(val >= min_val && val <= max_val){
                    active_color = "#42f560";
                }else{
                    active_color = "#F03E3E";
                }
                // var max_val =  (val + ((val*20)/100));
                var random_color = getRandomColorGauge();
                var opts = {
                    angle: 0, // The span of the gauge arc
                    lineWidth: 0.2, // The line thickness
                    radiusScale: 1, // Relative radius
                    pointer: {
                        length: 0.55, // // Relative to gauge radius
                        strokeWidth: 0.049, // The thickness
                        color: '#000000' // Fill color
                    },
                    limitMax: false,     // If false, max value increases automatically if value > maxValue
                    limitMin: false,     // If true, the min value of the gauge will be fixed
                    colorStart: '#f56358',   // Colors
                    colorStop: active_color,    // just experiment with them
                    strokeColor: '#E0E0E0',  // to see which ones work best for you
                    generateGradient: true,
                    highDpiSupport: true,     // High resolution support
                      // renderTicks is Optional
                    renderTicks: {
                        divisions: 7,
                        divWidth: 1.5,
                        divLength: 0.88,
                        divColor: '#333333',
                        subDivisions: 6,
                        subLength: 0.42,
                        subWidth: 1.3,
                        subColor: '#666666'
                    },
                    staticLabels: {
                        font: "8px sans-serif",  // Specifies font
                        labels: [min_val, val, max_val],  // Print labels at these values
                        color: "#000000",  // Optional: Label text color
                        fractionDigits: 0  // Optional: Numerical precision. 0=round off.
                    },

                  
                };
                var target = document.getElementById(ids); // your canvas element
                var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                gauge.maxValue = max_val; // set max gauge value
                gauge.setMinValue(min_val);  // Prefer setter over gauge.minValue = 0
                gauge.animationSpeed = 45; // set animation speed (32 is default value)
                gauge.set(val); // set actual value
                <?php endif;?>
            <?php endforeach; ?>
        <?php endif;?>
        <?php if(!empty($grow->chartList)) : ?>
            <?php foreach ($grow->chartList as $g_key => $g_row) : ?>
                var canvas_ids = "graph_trend_<?=$g_key;?>_<?=$grow->group_id;?>";
                var graph_titale = "<?=$g_row['graph_label'];?>";
                <?php if($g_row['graph_type'] == 'graph2') { ?>
                    var graph_type = "<?=$g_row['graph_trend_second_type'];?>";
                <?php }else{ ?>
                    var graph_type = "<?=$g_row['graph_trend_type'];?>";
                <?php }?>
                // var graph_type = 'bar';
                <?php if($g_row['type'] == 'single') : ?>
                    var x_arr = [];
                    var lab_xaxix = [];
                    var data_y = [];
                    var dataset_arr = [];
                    var lables_x = "<?=$g_row['label'];?>";

                    <?php foreach ($g_row['data'] as $key => $d_row) { ?>
                        data_y.push("<?=$d_row->tdata;?>");
                        lab_xaxix.push("<?=$d_row->x_axis;?>");
                       /* lab_xaxix.push("<?=date("H:i",strtotime($d_row->created_at));?>");*/
                    <?php } ?>
                    // var back_ground_color = getRandomColor();
                    // var border_color = getRandomBorderColor(back_ground_color);
                    var background_color = randomColorNew(1);
                    var data_obj = {
                        label : lables_x,
                        backgroundColor: background_color,
                        borderColor: background_color,
                        borderWidth: 1,
                        data : data_y,
                        fill: false
                    };
                    dataset_arr.push(data_obj);
                    <?php if(!empty($g_row['analog_limit'])) : ?>
                        var arrayLength = lab_xaxix.length;
                        <?php foreach ($g_row['analog_limit'] as $key => $row) { ?>
                            var data_y = [];
                            var lables_x = "<?=$row['label'];?>";
                            for (var i = 0; i < arrayLength; i++) {
                                data_y.push("<?=$row['value'];?>");
                            } 
                            var back_ground_color = limitcolor();
                            var border_color = limitcolor();
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_y,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                        <?php } ?>
                    <?php endif;?>
                    <?php if(!empty($g_row['analoglimit'])) : ?>
                        <?php foreach ($g_row['analoglimit'] as $key => $row) { ?>
                            var data_y = [];
                            var lables_x = "<?=$row['label'];?>";
                            <?php foreach ($row['value'] as $key => $d_row) { ?>
                                data_y.push("<?=$d_row;?>");
                            <?php } ?>
                            var back_ground_color = limitcolor();
                            var border_color = limitcolor();
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_y,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                        <?php } ?>
                    <?php endif;?>
                    // alert('single');
                    new Chart(document.getElementById(canvas_ids), {
                        type: graph_type,
                        data: {
                            labels: lab_xaxix,
                            datasets: dataset_arr,
                        },
                        options: {
                            plugins: {
                                labels: false
                                // legend: {
                                //     display: true,
                                //     position: 'top',
                                // }
                            },
                            title: {
                                display: false,
                                text: graph_titale
                            },
                            
                            
                            // plugins: {
                            //     legend: {
                            //         labels: {
                            //             font: {
                            //                 size: 14
                            //             }
                            //         }
                            //     }
                            // },
                            // scales: {
                            //     yAxes: [{
                            //         scaleLabel: {
                            //             display: false,
                            //             labelString: "Temperature"
                            //         }
                            //      }],
                            //     xAxes: [{
                            //         scaleLabel: {
                            //             display: false,
                            //             labelString: "Hours "
                            //         }
                            //     }]
                            // },
                        }
                    });
                <?php else : ?>
                    <?php if($g_row['type'] == 'multiple' && !empty($g_row['dataArray'])) : ?>
                        var dataset_arr2 = [];
                        var x_arr = [];
                        var lables_h = [];
                        var i_countar = 0;
                        <?php foreach ($g_row['dataArray'] as $key => $row) { ?>
                            var k_counter = 0;
                            var lables_xt = "<?=$row['label'];?>";
                            x_arr.push("<?=$row['label'];?>");
                            var data_yy = [];

                            <?php foreach ($row['data'] as $key => $d_row) { ?>
                                k_counter++;
                                data_yy.push("<?=$d_row->tdata;?>");
                                if(i_countar == 0){
                                    lables_h.push("<?=$d_row->x_axis;?>");
                                    // lables_h.push("<?=$d_row->shift_hour;?>");
                                }
                            <?php } ?>
                            i_countar++;
                            var background_color = randomColorNew(i_countar);
                            // var back_ground_color = getRandomColor();
                            // var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);

                        <?php } ?>
                        <?php if(!empty($g_row['analog_limit'])) : ?>
                            var arrayLength = lables_h.length;

                            <?php foreach ($g_row['analog_limit'] as $key => $row) { ?>
                                var data_yy = [];
                                var lables_xt = "<?=$row['label'];?>";
                                for (var i = 0; i < arrayLength; i++) {
                                    data_yy.push("<?=$row['value'];?>");
                                } 
                                var back_ground_color = limitcolor();
                                var border_color = limitcolor();
                                var data_obj_t = {
                                    label : lables_xt,
                                    backgroundColor: back_ground_color,
                                    borderColor: border_color,
                                    borderWidth: 1,
                                    data : data_yy,
                                    fill: false
                                };
                                dataset_arr2.push(data_obj_t);
                            <?php } ?>
                        <?php endif;?>
                        // alert('multiple');
                        // console.log(dataset_arr2);
                        new Chart(document.getElementById(canvas_ids), {
                            type: graph_type,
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
                                    labels: false,
                                    // legend: {
                                    //     display: true,
                                    //     position: 'top',
                                    // }
                                },

                                // plugins: {
                                //     legend: {
                                //         labels: {
                                //             font: {
                                //                 size: 14
                                //             }
                                //         }
                                //     }
                                // },
                                // scales: {
                                //     yAxes: [{
                                //         scaleLabel: {
                                //             display: false,
                                //             labelString: "Temperature"
                                //         }
                                //      }],
                                //     xAxes: [{
                                //         scaleLabel: {
                                //             display: false,
                                //             labelString: "Hours "
                                //         }
                                //     }]
                                // },
                            }
                        });

                    <?php endif;?>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if(!empty($grow->group_chart)) : ?>
            <?php foreach ($grow->group_chart as $c_key => $c_row) : ?>
                var canvas_ids = "graph_group_trend_<?=$c_key;?>_<?=$grow->group_id;?>";
                var graph_titale = "<?=$c_row['graph_label'];?>";
                var second_scale = "<?=$c_row['second_scale'];?>";
                console.log("second_scale => "+second_scale);
                <?php if(!empty($c_row['dataArray'])) : ?>
                    var dataset_arr2 = [];
                    var x_arr = [];
                    var lables_h = [];
                    var i_countar = 0;
                    var total_tags = "<?=count($c_row['dataArray']);?>";
                    <?php foreach ($c_row['dataArray'] as $key => $row) { ?>
                        var k_counter = 0;
                        var lables_xt = "<?=$row['label'];?>";
                        x_arr.push("<?=$row['label'];?>");
                        var data_yy = [];

                        <?php foreach ($row['data'] as $key => $d_row) { ?>
                            k_counter++;
                            data_yy.push("<?=$d_row->tdata;?>");
                            if(i_countar == 0){
                                lables_h.push("<?=$d_row->x_axis;?>");
                            }
                        <?php } ?>
                        i_countar++;
                        var background_color = randomColorNew(i_countar);
                        var yaxisIds = 'y'+i_countar;
                        // var back_ground_color = getRandomColor();
                        // var border_color = getRandomBorderColor(back_ground_color);
                        if(total_tags >= 2 && second_scale == 1){
                            if(i_countar > 2){
                                var yaxixs_val = "y1";
                            }else{
                                var yaxixs_val = yaxisIds;
                            }
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_yy,
                                yAxisID: yaxixs_val,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        
                        }else{
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        }
                    <?php } ?>
                    <?php if(!empty($c_row['limit'])) : ?>
                        var arrayLength = lables_h.length;
                        <?php foreach ($c_row['limit'] as $key => $row) { ?>
                            var data_yy = [];
                            var lables_xt = "<?=$row['label'];?>";
                            for (var i = 0; i < arrayLength; i++) {
                                data_yy.push("<?=$row['value'];?>");
                            } 
                            var back_ground_color = limitcolor();
                            var border_color = limitcolor();
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        <?php } ?>
                    <?php endif;?>
                    if(total_tags >= 2 && second_scale == 1){
                        new Chart(document.getElementById(canvas_ids), {
                            type: 'line',
                            data: {
                                labels: lables_h,
                                datasets: dataset_arr2,
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                plugins: {
                                    // labels: false
                                    legend: {
                                        display: true,
                                        position: 'top',
                                    }
                                },
                                scales: {
                                    yAxes: [{
                                        id: 'y1',
                                        type: 'linear',
                                        position: 'left',
                                    }, {
                                        id: 'y2',
                                        type: 'linear',
                                        position: 'right',
                                    }]
                                }
                            }
                        });
                    }else{
                        new Chart(document.getElementById(canvas_ids), {
                            type: 'line',
                            data: {
                                labels: lables_h,
                                datasets: dataset_arr2,
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                plugins: {
                                    // labels: false
                                    legend: {
                                        display: true,
                                        position: 'top',
                                    }
                                },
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
                    }
                       
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if(!empty($grow->unitgraph)) : ?>
            <?php foreach ($grow->unitgraph as $ug_key => $ug_row) : ?>
                var canvas_ids = "unit_graph_<?=$ug_key;?>";
                var graph_titale = "<?=$ug_row['graph_title'];?>";
                var lables_xt = "<?=$ug_row['columns_label'];?>";
                // var lables_xt = "Legend's Label";
                <?php // if(!empty($ug_row['dataList'])) : ?>
                    var dataset_arr2 = [];
                    var x_arr = [];
                    var lables_h = [];
                    var i_countar = 0;
                    /*var lables_xt = "<?=$ug_row['columns_label'];?>";*/
                    <?php foreach ($ug_row['dataList'] as $key => $row) { ?>
                        data_yy.push("<?=$row->data;?>");
                        lables_h.push("<?=$row->shift_date;?>");
                        
                    <?php } ?>
                    var background_color = randomColorNew(1);
                    // var back_ground_color = getRandomColor();
                    // var border_color = getRandomBorderColor(back_ground_color);
                    var data_obj_t = {
                        label : lables_xt,
                        backgroundColor: background_color,
                        borderColor: background_color,
                        borderWidth: 1,
                        data : data_yy,
                        fill: false
                    };
                    dataset_arr2.push(data_obj_t);
                    new Chart(document.getElementById(canvas_ids), {
                        type: 'line',
                        data: {
                            labels: lables_h,
                            datasets: dataset_arr2,
                        },
                        options: {
                            responsive: true,
                            title: {
                                display: false,
                                text: graph_titale
                            },
                            plugins: {
                                // labels: false
                                legend: {
                                    display: true,
                                    position: 'top',
                                }
                            },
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
                <?php //endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if(!empty($grow->limit_graph)) : ?>
            var canvas_ids = "limit_graph_<?=$grow->group_id;?>";
            var graph_titale = "<?=$grow->limit_graph['label'];?>";
            var x_arr = [];
            var lab_xaxix = [];
            var data_y = [];
            var dataset_arr = [];
            var lables_x = 'limit count';

            <?php foreach ($grow->limit_graph['data'] as $key => $d_row) { ?>
                data_y.push("<?=$d_row->tdata;?>");
                lab_xaxix.push("<?=$d_row->x_axis;?>");
            <?php } ?>
            // var back_ground_color = getRandomColor();
            // var border_color = getRandomBorderColor(back_ground_color);
            var background_color = randomColorNew(1);
            var data_obj = {
                label : lables_x,
                backgroundColor: background_color,
                borderColor: background_color,
                borderWidth: 1,
                data : data_y,
                fill: false
            };
            dataset_arr.push(data_obj);
            new Chart(document.getElementById(canvas_ids), {
                type: 'line',
                data: {
                    labels: lab_xaxix,
                    datasets: dataset_arr,
                },
                options: {
                    title: {
                        display: false,
                        text: graph_titale
                    },
                    plugins: {
                        // labels: false
                        legend: {
                            display: true,
                            position: 'top',
                        }
                    },
                }
            });
        <?php endif; ?>   
    <?php } ?>
<?php endif;?>
</script>
<script type="text/javascript">
    <?php if(!empty($piearray)) { ?>
        var label_arr = [];
        var score_arr = [];
        <?php foreach ($piearray as $key => $value) { ?>
            label_arr.push("<?=$value['label']?>");
            score_arr.push("<?=$value['data_total']?>");
        <?php  } ?>
        new Chart(document.getElementById("losses_graph"), {
            type: 'pie',
            data: {
              labels: label_arr,
              datasets: [{
                label: "losses counter",
                backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
                data: score_arr
              }]
            },
            options: {
              title: {
                display: false,
                text: ''
              }
            }
        });
    <?php }else{ ?>
        $("#error_losses_graph").show();
    <?php } ?>
</script>
<script type="text/javascript">
    // $("#autoAction")
    $('#autoAction').change(function(e) {
        e.preventDefault();
        if(this.checked) {
            $(this).prop("checked");
            var resource_id = "<?=$resource_id;?>";
            window.setInterval(function() {
                reloadIFrame(resource_id)
            }, 30000);
        }
        e.preventDefault();
        // $('#autoAction').val(this.checked);        
    });
    function reloadIFrame(resource_id){
        
        $.ajax({
            type:'get',
            url:site_url+"admin/DashboardController/DashboardIotFilter",
            data:{resource_id:resource_id},
            // dataType: 'JSON',
            global: false,
            success:function(res){
                // console.log(dataRespons);
                // var graphData = JSON.parse(dataRespons);
                $("div#iotFilterdiv").html(res);
                
            }
        });
    }
</script>
</body>
    <!-- end::Body -->
</html>