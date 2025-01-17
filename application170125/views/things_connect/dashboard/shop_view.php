<?php 
$array_logo = array("name_logo"=>"yes","login_logo"=>"yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$name_logo = $logo_data['name_logo'];
$login_logo = $logo_data['login_logo'];
    // $this->load->view("layout/header");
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
    </head>
    <!-- end::Head -->
    <!-- end::Body -->
    <body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >

    <div id="loading_ajax"></div>
    
        <!-- begin:: Page -->
        <div class="m-grid m-grid--hor m-grid--root m-page">
            <!-- <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body"> -->
<link rel="stylesheet" href="<?=site_url()?>assets/externaljscss/percircle/percircle.css">
<style type="text/css">
    div.m-content{
        padding-left: 24px !important;
        padding-top: 12px !important;
    }
    div.graph_box{
        border: 1px solid #e4e4e4;
        border-radius: 10px;
        height: 100%;
    }
    div.box_element{
        width:90% !important;
        margin-left: auto;
        margin-right: auto;
        margin-top: 10px;
    }
    label.tital-label{
        color: #6a6666;
        margin-bottom: 0;
    }
    label.high-text{
        color: #FFFFFF;
        padding: 4px 14px;
        margin-bottom: 0;
    }
    #resource_id{
        /*width: 80%;*/
        display: none;
    }
    #gauge{
        /*width: 300px;*/
        text-align: center;
    }
    #gauge-text{
        top: -50px;
        position: relative;
        font-size: 25px;
        font-weight: bold;
    }
    span#datetimeView {
        border: 1px solid #00a963;
        padding: 7px 8px;
        background-color: #00a963;
        color: #fff;
        border-radius: 4px;
        box-shadow: 2px 2px 4px 1px #b8b8b8;
    }
    h2.m-widget24__title{
        color: #FFFFFF;
    }
    h4.m-widget24__title{
        color: #FFFFFF;
        font-size: 30px;
    }
    div.widget_box{
        background-color: #101D30;
        border-color: #101D30;
        padding: 12px;
        border-radius: 20px;
        margin: 8px;
    }
    p.text_deta{
        color: #FFFFFF;
        font-size: 25px;
    }
    .percircle.big {
        font-size: 350px;
    }
    .percircle{
        background-color: #494f56;
    }
    
    .percircle>span{
        color: #FFFFFF;
    }
    .active_plan:after{
        background-color: #385723;
    }
    .no_plan:after{
        background-color: #333F50;   
    }
    .not_running:after{
        background-color: #C00000;   
    }
    .active_class {
        background-color: #1d9910 !important;
    }
    .nonactive_class{
        background-color: #ff0000 !important;
    }
   /* .not_running.big{
        font-size: 240px;
    }*/
</style>

<div class="m-content" >
    <div class="m-portlet m-portlet--tab">
        <div class="m-portlet__body  m-portlet__body--no-padding">
            <div class="row m-row--no-padding m-row--col-separator-xl">
                <?php if(!empty($machine_data) && $machine_data != false) : ?>
                    <?php 
                        $background = ($machine_data->planned_status == 'inactive' ? '#333F50' : ($machine_data->running_status == 'active' ? '#385723' : '#C00000'));
                        $active_classes = ($machine_data->running_status == 'inactive' ? 'nonactive_class' : ($machine_data->running_status == 'active' ? 'active_class' : 'nonactive_class'));
                        $machine_status = ($machine_data->planned_status == 'inactive' ? 'plan_inactive' : ($machine_data->running_status == 'active' ? 'active' : 'not_running'));
                         ?>
                        <div class="col-md-12 col-lg-12 col-xl-12" id="popupmodel_<?=$machine_data->location_id;?>" >
                            <div class="row widget_box" style="background-color:  <?=$background;?>;border-color: <?=$background;?>; min-height: 350px;" >
                                <div class="col-md-12 col-lg-12">
                                    <h4 class="m-widget24__title"><?=(!empty($machine_data->location_name) ? $machine_data->location_name : '');?> 
                                       <!-- <div class="m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-left m-dropdown--align-push" data-dropdown-toggle="hover" aria-expanded="true" style="float:right;top: -4px;" >
                                            <a href="javascript:void(0)" class="m-portlet__nav-link m-dropdown__toggle btn m-btn m-btn--link pr-0 pt-0">
                                                <i class="la la-ellipsis-v" style="color:#FFF;font-size: 30px;"></i>
                                            </a>
                                            <div class="m-dropdown__wrapper">
                                                <span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"></span>
                                                <div class="m-dropdown__inner">
                                                    <div class="m-dropdown__body">
                                                        <div class="m-dropdown__content">
                                                            <ul class="m-nav">
                                                              
                                                                <li class="m-nav__item">
                                                                    <a href="<?=site_url('admin/mould/add/')?><?=$machine_data->location_id;?>" target="_blank" class="m-nav__link"><i class="m-nav__link-icon fa fa-folder-open-o"></i><span class="m-nav__link-text">Matrix</span></a>
                                                                </li>
                                                                <li class="m-nav__item">
                                                                    <a href="<?=site_url('admin/iot/hourly/production/report')?>?resource_id=<?=$machine_data->location_id;?>" target="_blank" class="m-nav__link"><i class="m-nav__link-icon fa fa-folder-open-o"></i><span class="m-nav__link-text">Rejection</span></a>
                                                                </li>
                                                                <li class="m-nav__item">
                                                                    <a href="<?=site_url('admin/iot/hourly/downtime/report');?>?resource_id=<?=$machine_data->location_id;?>" target="_blank" class="m-nav__link"><i class="m-nav__link-icon fa fa-folder-open-o"></i><span class="m-nav__link-text">Downtime</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                    </h4>
                                    <h4 class="m-widget24__title">Plan SKU: <?=(!empty($machine_data->active_model) ? $machine_data->active_model->mould_name : '');?></h4>
                                    <hr style="background-color: #fff;">
                                </div>
                                <div class="col-md-9 col-lg-9">
                                    <?php if($machine_status == 'active') : ?>
                                        <p class="text_deta">Planned Production (Nos): <?=(!empty($machine_data->active_production) ? round($machine_data->active_production['plnned_production_count']) : 0);?></p>
                                        <p class="text_deta">Actual Production (Nos): <?=(!empty($machine_data->active_production) ? $machine_data->active_production['actual_production_count'] : 0);?></p>
                                        <p class="text_deta">Difference: <?=(isset($machine_data->active_production['plnned_production_count']) && isset($machine_data->active_production['actual_production_count']) ? $machine_data->active_production['plnned_production_count'] - $machine_data->active_production['actual_production_count'] : 0 ); ?></p>
                                        <p class="text_deta">Rejection (Nos): <?=(!empty($machine_data->active_production) ? $machine_data->active_production['plnned_rejected_qty'] : 0);?></p>
                                        <p class="text_deta">Net Production (Nos): <?=(!empty($machine_data->active_production) ? $machine_data->active_production['net_production_count'] : 0);?></p>
                                        <p class="text_deta">A:<?=$machine_data->active_production['availability_total'];?>, P:<?=$machine_data->active_production['parformance_today'];?>, Q:<?=$machine_data->active_production['total_quality'];?></p>
                                        <p class="text_deta">uptime:<?=$machine_data->active_production['total_today_uptime'];?>, plan production time:<?=$machine_data->active_production['total_running_time'];?></p>
                                    <?php endif; ?>
                                    <?php if($machine_status == 'not_running') : ?>
                                        <p class="text_deta">Today's Downtime : <?=(!empty($machine_data->downtime) ? $machine_data->downtime : 0);?> Min</p>
                                        <p class="text_deta">Planned Production (Nos): <?=(!empty($machine_data->active_production) ? round($machine_data->active_production['plnned_production_count']) : 0);?></p>
                                        <p class="text_deta">Actual Production (Nos): <?=(!empty($machine_data->active_production) ? $machine_data->active_production['actual_production_count'] : 0);?></p>
                                        <p class="text_deta">Difference: <?=(isset($machine_data->active_production['plnned_production_count']) && isset($machine_data->active_production['actual_production_count']) ? $machine_data->active_production['plnned_production_count'] - $machine_data->active_production['actual_production_count'] : 0 ); ?></p>
                                        <p class="text_deta">Rejection (Nos): <?=(!empty($machine_data->active_production) ? $machine_data->active_production['plnned_rejected_qty'] : 0);?></p>
                                        <p class="text_deta">Net Production (Nos): <?=(!empty($machine_data->active_production) ? $machine_data->active_production['net_production_count'] : 0);?></p>
                                        <p class="text_deta">A:<?=$machine_data->active_production['availability_total'];?>, P:<?=$machine_data->active_production['parformance_today'];?>, Q:<?=$machine_data->active_production['total_quality'];?></p>
                                        <p class="text_deta">uptime:<?=$machine_data->active_production['total_today_uptime'];?>, plan production time:<?=$machine_data->active_production['total_running_time'];?></p>
                                    <?php endif; ?>
                                    <?php if($machine_status == 'plan_inactive') : ?>
                                        <h4 class="m-widget24__title">No Plan Available</h4>
                                        <h4 class="m-widget24__title">Actual Shot : <?=(!empty($machine_data->actual_shot) ? $machine_data->actual_shot : 0);?></h4>
                                        <p class="text_deta">&nbsp;</p>
                                        <p class="text_deta">&nbsp;</p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-3 col-lg-3 text-center">
                                    <?php if($machine_status == 'active') : ?>
                                        <div id="bluecircle" data-percent="<?=(!empty($machine_data->active_production) && !is_nan($machine_data->active_production['oee_total']) ? $machine_data->active_production['oee_total'] : 0);?>" class="big active_plan"></div>
                                    <?php endif; ?>
                                    <?php if($machine_status == 'plan_inactive') : ?>
                                        <div id="no_plan" data-percent="<?=(!empty($machine_data->active_production) && !is_nan($machine_data->active_production['oee_total']) ? $machine_data->active_production['oee_total'] : 0);?>" class="big no_plan"></div>
                                    <?php endif; ?>
                                    <?php if($machine_status == 'not_running') : ?>
                                        <div id="not_running" data-percent="<?=(!empty($machine_data->active_production) && !is_nan($machine_data->active_production['oee_total']) ? $machine_data->active_production['oee_total'] : 0);?>" class="big not_running"></div>
                                    <?php endif; ?>
                                    
                                </div>
                                <div class="col-md-10 col-lg-10">
                                    <p class="text_deta">Data Last Updated at: <?=(!empty($machine_data->last_active_status) ? $machine_data->last_active_status->created_at : '');?></p>
                                </div>
                                <div class="col-md-1 col-lg-1">
                                    <p class="text_deta">OEE%</p>
                                </div>
                                <div class="col-md-1 col-lg-1 text-right">
                                    <span class="m-badge m-badge--success <?=$active_classes;?>"></span>
                                </div>
                            </div>
                        </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php //$this->load->view("layout/footer");?>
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

<script src="<?=site_url()?>assets/externaljscss/percircle/percircle.js"></script>
<script src="<?=site_url()?>assets/demo/default/custom/components/base/dropdown.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
    interval = setInterval(function() {
        var resource_id = "<?=$resource_id;?>";
        var url = site_url+"admin/things_connect/shop/dashboard/view/new/"+resource_id;
        window.open(url,"_self");
    },60000);
});
</script>
<script type="text/javascript">
    $(document).ready(function(){
        $("[id$='bluecircle']").percircle({progressBarColor: "#FFFFFF"});
        $("[id$='no_plan']").percircle({progressBarColor: "#FFFFFF"});
        $("[id$='not_running']").percircle({progressBarColor: "#FFFFFF"});
    });
</script>
<script type="text/javascript">
    var timeout = 3000; // in miliseconds (3*1000)
    var timeout_ermsg = 5000;
    $('.alert-success').delay(timeout).fadeOut(300);
    $('.alert-danger').delay(timeout_ermsg).fadeOut(300);
    $('.alert_msg_ajax').delay(timeout).fadeOut(300);
</script>
</body>
    <!-- end::Body -->
</html>