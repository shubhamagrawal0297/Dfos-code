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
    <body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  style="background-color:#14141A;">

    <div id="loading_ajax"></div>
    
        <!-- begin:: Page -->
        <div class="m-grid m-grid--hor m-grid--root m-page">
            <!-- <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body"> -->
<link rel="stylesheet" href="<?=site_url()?>assets/externaljscss/percircle/percircle.css">
<style type="text/css">
    div.portlet--tab{
        background: #2F3B52;
    }
    div.m-content{
        background: #14141A;
    }
  
 
    p.text_deta{
        color: #FFFFFF;
        font-size: 3.5vw;
        font-weight: bolder;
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
    h1.font_label{
        font-weight: bold;
        color: #FFFFFF;
/*        font-size:4vw;*/
        font-size:3vw;
        text-transform: uppercase;
        text-align: center;
        margin-top: 16px;
    }

     h1.box_label{
        font-weight: bold;
        color: #FFFFFF;
/*        font-size:5vw;*/
        font-size: 4vw;
    }
    div.boxtext{
        background-color: #333F59;
        padding: 4px;
        border-radius: 10px;
        margin-top: 10px;
        width: 100%;
    }
    div.valbox{
        background-color: #1e2533b3;
        padding: 2px;
        font-size:20px;
    }
    @media (min-width: 1500px){
        .container {
            max-width: 1500px;
        }
    }
    @media (min-width: 1200px){
        .container {
            max-width: 1350px !important;
        }
    }
</style>
<div class="m-content container" >
    <div class="m-portlet m-portlet--tab pt-0" style="background-color:#14141A !important;padding: 10px;" >
        <div class="m-portlet__body  m-portlet__body--no-padding">
            <div class="row m-row--no-padding m-row--col-separator-xl">
                <?php if(!empty($performance_data) && $performance_data != false) : ?>
                    <?php 
                        $background = ($machine_data && $machine_data->planned_status == 'inactive' ? '#333F50' : ($machine_data->running_status == 'active' ? '#385723' : '#C00000'));
                        $active_classes = ($machine_data->running_status == 'inactive' ? 'nonactive_class' : ($machine_data->running_status == 'active' ? 'active_class' : 'nonactive_class'));
                        $machine_status = ($machine_data->planned_status == 'inactive' ? 'plan_inactive' : ($machine_data->running_status == 'active' ? 'active' : 'not_running'));
                         ?>
                        <div class="col-md-12 col-lg-12 col-xl-12 ">
                            <div class="row " style=" margin-left: 20px;"  >
                                <div class="row col-md-12 col-lg-12 mt-4" style="background-color:#333F59; border-radius: 10px;margin-left: 20px;max-width: 94%;">
                                    <div class="col-md-10">
                                        <p class="text_deta text-uppercase mb-0"  style="float: left;font-size: 3vw;"><?=(!empty($location_data->location_name) ? $location_data->location_name : '');?>
                                       
                                        </p>
                                    </div>
                                    <div class="col-md-2">
                                           <p class="text_deta mb-0"  style="float:right;font-size: 4rem;" ><?=date('H:i');?></p>
                                    </div>
                                </div>
                                <div class="row col-md-12 col-lg-12 mt-2 mb-4" style="border-radius: 10px; margin-left: 20px;">
                                    <div class="row col-md-6 ">
                                        <div class="row col-md-12 boxtext">
                                            <div class="col-md-7">
                                                <h1 class="font_label ">Target</h1>
                                            </div>
                                            <div class="col-md-5 valbox"  >
                                                <h1 class="box_label text-center " style="color:#1A9FF2;padding-top: 7px;" ><?=(!empty($performance_data->total_plan_production) ? round($performance_data->total_plan_production) : 0);?></h1>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row col-md-12 boxtext ">
                                            <div class="col-md-7">
                                                <h1 class="font_label ">OK</h1>
                                            </div>
                                            <div class="col-md-5 valbox"  >
                                                <h1 class="box_label text-center" style="color:#1FDA26;padding-top: 7px;" ><?=(!empty($performance_data) ? $performance_data->ok_production : 0);?></h1>
                                            </div>
                                        </div>
                                        <div class="row col-md-12 boxtext ">
                                            <div class="col-md-7">
                                                <h1 class="font_label ">Reject</h1>
                                            </div>
                                            <div class="col-md-5 valbox"  >
                                                <h1 class="box_label text-center" style="color:#FFFFFF;padding-top: 7px;" ><?=($performance_data && $performance_data->rejection ? $performance_data->rejection : 0);?></h1>
                                            </div>
                                        </div>
                                        <?php if(!empty($company_id) && $company_id != 131) : ?>
                                        <div class="row col-md-12 boxtext ">
                                            <div class="col-md-7">
                                                <h1 class="font_label ">Balance</h1>
                                            </div>
                                            <div class="col-md-5 valbox"  >
                                                <h1 class="box_label text-center" style="color:#D3D137;padding-top: 7px;" ><?=(isset($performance_data->total_plan_production) && isset($performance_data->ok_production) ? round($performance_data->total_plan_production - $performance_data->ok_production) : 0 ); ?></h1>
                                                
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if(!empty($company_id) && $company_id == 113) : ?>
                                        <div class="row col-md-12 boxtext ">
                                            <div class="col-md-7">
                                                <h1 class="font_label " >Availability</h1>
                                            </div>
                                            <div class="col-md-5 valbox"  >
                                                <h1 class="box_label text-center" style="color:#FFFFFF;padding-top: 7px;"><?=(!empty($performance_data) ? $performance_data->availability : 0);?>%</h1>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?php if(!empty($company_id) && $company_id != 131) : ?>
                                        <div class="row col-md-12 boxtext text-center" >
                                            <?php if(!empty($performance_data->model_image) && $performance_data->model_image != '') { ?>
                                                    <a href="<?=$performance_data->model_image;?>" style="margin-left: auto;margin-right: auto;" target="_blank" >
                                                        <img src="<?=$performance_data->model_image;?>" width="250" >
                                                    </a>
                                            <?php }else{ ?>
                                                <br/><br/><br/><br/><br/><br/><br/>
                                                <div class="col-md-6 valbox" style="background-color: #333F59;">
                                                    <img alt="" src="<?=site_url();?>assets/image_used/logo_name.png" height="100%;" width="100%;" style="display:none;"  >
                                                    
                                                </div>
                                                <div class="col-md-6 valbox" style="background-color: #333F59;">
                                                    <img alt="" src="<?=site_url();?>assets/image_used/logo_name.png" height="100%;" width="100%;"style="display:none;" 0 >
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <?php endif; ?>
                                        <div class="row col-md-12 boxtext"  >
                                            <div class="col-md-7">
                                                <h1 class="font_label ">Part Name</h1>
                                            </div>
                                            <div class="col-md-5 valbox"  >
                                              <h1 class="box_label text-center" style="color: <?=(!empty($performance_data->mould_name) ? '#1FDA26' : 'red');?>;" ><?=(!empty($performance_data->mould_name) ? $performance_data->mould_name : 'NA');?></h1>
                                            </div>
                                        </div>
                                        <div class="row col-md-12 boxtext" >
                                            <div class="col-md-7">
                                                <h1 class="font_label ">OEE</h1>
                                            </div>
                                            <div class="col-md-5 valbox"  >
                                                <h1 class="box_label text-center" style="color:#D3D137;" ><?=(!empty($performance_data) && !is_nan($performance_data->oee) ? $performance_data->oee : 0);?>%</h1>
                                            </div>
                                        </div>
                                        <div class="row col-md-12 boxtext" >
                                            <div class="col-md-7">
                                                <h1 class="font_label">STATUS</h1>
                                            </div>
                                            <div class="col-md-5 valbox" style="background-color: <?=$mstatus == 'Running' ? 'green' : 'red';?>;"  >
                                                 <h1 class="box_label text-center" style="color:#FFFFFF;font-size: 3vw;margin-top: 14px;" ><?=$mstatus;?></h1>
                                            </div>
                                        </div>
                                        <?php if(!empty($company_id) && $company_id == 113) : ?>
                                        <div class="row col-md-12 boxtext ">
                                            <div class="col-md-7">
                                                <h1 class="font_label ">Performance</h1>
                                            </div>
                                            <div class="col-md-5 valbox"  >
                                                <h1 class="box_label text-center" style="color:#FFFFFF;padding-top: 7px;"  ><?=(!empty($performance_data) ? $performance_data->performance : 0);?>%</h1>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php if(!empty($company_id) && $company_id == 131) : ?>
                                <div class="row col-md-12 col-lg-12 boxtext" style="border-radius: 10px;">
                                    <div class="col-md-9 boxtext mt-0">
                                        <h1 class="font_label ">Last Hour Production</h1>
                                    </div>
                                    <div class="col-md-2 valbox mt-0">
                                        <h1 class="box_label text-center"><?=$current_hour_production ?? 0;?></h1>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="row col-md-12">
                                    <br/><br/><br/>
                                </div>
                            </div>
                        </div>
                <?php endif; ?>
            </div>
        </div>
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

<script src="<?=site_url()?>assets/externaljscss/percircle/percircle.js"></script>
<script src="<?=site_url()?>assets/demo/default/custom/components/base/dropdown.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
    interval = setInterval(function() {
        var resource_id = "<?=$location_id;?>";
        var url = site_url+"admin/things_connect/shop/dashboard/view/new/"+resource_id;
        window.open(url,"_self");
    },30000);
});
</script>
</body>
    <!-- end::Body -->
</html>