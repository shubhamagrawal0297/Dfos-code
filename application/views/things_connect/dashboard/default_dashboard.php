<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$module_active_status = 0;
?>

<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<style type="text/css">
  .tabs-style-bar nav{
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
        max-width: 23%;
        margin-left: 12px;
        margin-right: 12px;
        border: 1px solid #ebedf2 !important;
        margin-top: 5px;
        margin-bottom: 5px;
        box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 20%);
    }
    select.graphChangeOption{
        width: 180px;
        float: right;
        margin-top: -48px;
    }
    div.filter_option{
        width: 66% !important;
        margin-right: 0px;
        margin-left: auto;
    }
    div.filter_option > div.form-group{
        margin-left: auto;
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
        font-size: 26px !important;
    }
    a:hover { text-decoration: none; }
    .fa.fa-check.green{     
      width: 15px;
      height: 15px;
      border-radius: 50px;
      background-color: darkgreen;
      display: inline-block;
      float: right;
      text-align: center;
      line-height: 16px;
      color: #fff; 
      margin-top: 2px;
      font-size: 10px;
    }
    .red{     
      width: 15px;
      height: 15px;
      border-radius: 50px;
      background-color: red;
      display: inline-block;
      float: right;
      text-align: center;
      line-height: 16px;
      color: #fff; 
    }
    .boxClass{     
      width: 15px;
      height: 15px;
      border-radius: 50px;
      background-color: green;
      display: inline-block;
      float: right;
      text-align: center;
      line-height: 16px;
      color: #fff; 
    }
    ul.line { list-style: none; padding: 0 }
    .line li { display: inline-block; background-color: #efefef; margin: 1px; width: 3%; height: calc(2vh); }
    .redLine { background-color: red !important; }
    .orangeLine { background-color: orange !important; }
    .greenLine { background-color: green !important; }
    .gray { background-color: #efefef !important; }
    .viewmore { float: right; font-size: 12px; padding: 0 14px 5px; margin-top: -15px; }
    .triggerCnt { float: right; margin-right: 6px; margin-top: 4px; }
    .triggerCnt .cnt { display: block; width: 18px; height: 18px; background-color: red; border-radius: 50px; margin-top: -25px; margin-left: 8px; color: #fff; font-size: 9px; line-height: 18px; text-align: center; }
    .triggerCnt t { background-color: red; color: #fff; padding: 5px; border-radius: 10px; font-size: 10px; margin-right: 5px; }
    a {
        color: #000 !important;
    }
    body{
      color: #000 !important;
    }
    @media (min-width:320px)  {
      img#resourceImg{
        width: 140px !important;
      }
    }
    @media (min-width:480px){
      img#resourceImg{
        width: 140px !important;
      }
    }
    div.greenbtn{
      float: left;
      background-color: green;
      width: 16px;
      height: 16px;
      border-radius: 100%;
      margin-left: 5px;
      margin-top: -14px;
    }
    span#datetimeView{
      border: 1px solid #00a963;
      padding: 7px 8px;
      background-color: #00a963;
      color: #fff;
      border-radius: 4px;
      box-shadow: 2px 2px 4px 1px #b8b8b8;
    }
    /*@media only screen and (min-device-width: 480px){
      img#resourceImg{
        width: 200px !important;
      }
    }*/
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
    .action_btn{
      background: none !important;
    }
    .action_btn > i{
      color: #00a963 !important;
      float: left;
      margin-left: 10px;
    }
</style>

<div class="m-content" style="padding: 0px !important;">
  <div class="row">
    <div class="col-md-12">
      <?php 
      if($module_data && count($module_data) > 0){?>
      <div class="" id="active_div">
          <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
              <div class="tabs tabs-style-bar">
                  <nav style="width: 50%;float: left;">
                      <ul>
                        <?php
                          foreach ($module_data as $tkey => $tvalue) {?>
                            <?php if(!empty($tvalue->url_status) && $tvalue->url_status == '1') { $module_active_status++; ?>
                          <li><a href="#section-bar-<?=$tkey+1?>" class="icon icon-box" style="background-color:<?=!empty($selectedModule->dashboard_color) ? $selectedModule->dashboard_color : '#00a963';?>;" onclick="refreshIframe(<?=$tvalue->modules_url_id;?>);">
                              <span><?= $tvalue->title?></span>
                              </a>
                          </li>
                        <?php }
                          }
                          ?>
                      </ul>
                  </nav>
                  <div class="mt-4 mr-4" style="float: right;width: 35%;text-align: right;">
                    <span id="datetimeView" style="background-color:<?=!empty($selectedModule->dashboard_color) ? $selectedModule->dashboard_color : '#00a963';?>; border: 1px solid <?=!empty($selectedModule->dashboard_color) ? $selectedModule->dashboard_color : '#00a963';?>;" ><i class="fa fa-calendar" aria-hidden="true"></i> <?=CURRENT_DATETIME;?></span>
                  </div>
                  
                  <div style="clear:both;"></div>
                  <div class="content-wrap" id="content_filter_div">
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
      <?php }else{?>
        <div class="col-md-12 row"> Coming Soon...</div>
      <?php } ?>
    </div>
  </div>
</div>
<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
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