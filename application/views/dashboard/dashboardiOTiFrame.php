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
  <link href="<?=site_url();?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
  <link href="<?=site_url();?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
  <link rel="shortcut icon" href="<?=$login_logo;?>" />
  <link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
  <style type="text/css">
    .row { margin-left: 0; margin-right: 0; padding: 8px; }
    h5 { text-align: center; }
    .m-portlet{
      /*margin-bottom: 0px;*/
    }
    .m-widget24 .m-widget24__item .m-widget24__title{
      margin-top: 20px;
    }
    .m-widget24__title{
      margin-bottom: 30px;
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
    a {
        color: #000 !important;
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
      .orange{     
        width: 15px;
        height: 15px;
        border-radius: 50px;
        background-color: #FFA500;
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
      .line li { display: inline-block; background-color: #efefef; margin: 1px; width: 7%; height: calc(2vh); }
      .redLine { background-color: red !important; }
      .orangeLine { background-color: orange !important; }
      .greenLine { background-color: green !important; }
      .viewmore { float: right; font-size: 12px; padding: 0 20px 5px; margin-top: -15px; }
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
</head>
<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >

  <div class="m-content" style="padding: 0px !important;">
    <div class="row">
      <div class="col-md-12">
        <?php 
        if($module_data && count($module_data) > 0 || !empty($selectedModule) && $selectedModule->module_dashboard_status == '0'){?>
        <div class="">

            <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
                <div class="tabs tabs-style-bar">
                    <div class="content-wrap">
                      <?php if(!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
                          <section id="section-bar-0">
                              <div class="">
                                  <div class="mt-1">
                                      <div class="m-portlet m-portlet--mobile">
                                          <br>
                                          <div class="col-md-12 row">
                                              <?php 
                                          if(!empty($location_list)) : 
                                              //echo '<pre>'; print_r($location_list);
                                              foreach ($location_list as $lKey => $lValue) :
                                                  $company_id = $lValue->company_id ?? 0;
                                                  $resourceParameter = $this->SitefunctionIot->iotDashboardResourceTopFillParameters(array('resource_id'=>$lValue->location_id,'module_id'=>$module_id));
                                                  $tag_status_color = $this->IOTModel->get_boolean_tag_status_kpi(array("resource_id"=>$lValue->location_id,"module_id"=>$module_id,"top_fill"=>"1"));
                                                  $blik_data = $this->IOTModel->calculateStatusBlink($lValue->location_id,$module_id);
                                                  $formulakpi = $this->SitefunctionIot->get_data_by_id("tbl_formula_based_kpi","resource_id",$lValue->location_id,"*",array("module_id"=>$module_id,"top_fill"=>"1","status"=>"1","deleted_at"=>"0000-00-00 00:00:00"),"kpi_order","asc");
                                                  $boolean_list = $this->IOTModel->get_top_fill_boolean_data($lValue->location_id);
                                                  $topfillSum = $this->SitefunctionIot->get_data_by_id("tbl_boolean_tag_kpi","resource_id",$lValue->location_id,"*",array('label_topfill'=>'1','kpi_status'=>'1'));
                                                
                                                  $topfill = $this->SitefunctionIot->get_data_by_id("tbl_top_fill_kpi","resource_id",$lValue->location_id,"disp_status,tag_id,divided_by,disp_label",array(),"","","","row");
                                                  $disp_label = "";
                                                  if(!empty($topfill) && $topfill->disp_status == '1'){
                                                    // $tagIds = "230";
                                                    $tagIds = $topfill->tag_id;
                                                    $divided_by = $topfill->divided_by;
                                                    $disp_label = $topfill->disp_label;
                                                    $tableName = "plc_floattable_".$lValue->location_id."_dashboard";
                                                    $tag_dta_avg = $this->IOTModel->getAvrageProduction($tableName,$tagIds);
                                                    if($divided_by > 0 && $tag_dta_avg != false ){
                                                      $prod_avg = round($tag_dta_avg / $divided_by,2);
                                                    }else{
                                                      $prod_avg = round($tag_dta_avg,2);
                                                    }
                                                  }
                                                  $resourceStatus = $this->IOTModel->checkResourceStatus($lValue->location_id);
                                                  if(!$resourceStatus){
                                                    $last_seen = $this->SitefunctionIot->checkLastSeenData($lValue->location_id);
                                                  }else{
                                                    $last_seen = false;
                                                  }
                                                  
                                                ?>
                                              <div class="col-md-4">
                                                <div class="m-portlet box_portlet ">
                                                      <h5 style="word-break: break-word; padding-top: 10px;">
                                                        <a href="<?= site_url()?>admin/iot/dashboard/new?resource_id=<?=$lValue->location_id?>&module_id=<?=$module_id;?>" target="_blank" ><?= $lValue->location_name; ?></a>
                                                      <?php if(!empty($resourceStatus) && $resourceStatus != false) { ?>
                                                    <!--     <div class="greenbtn" style="background-color: green;" ></div><label style="float: left;margin-top: -2px;color: green;margin-left: 3px;">Device<br/>Online</label> -->
                                                      <?php }else{ ?>
                                                        
                                                      <!--   <div class="greenbtn" style="background-color: red;" ></div><label style="float: left;margin-top: -2px;color: red;margin-left: 3px;">Device<br/>Offline</label> -->

                                                      <?php } ?>
                                                     <!--   <a href="<?= site_url()?>admin/dashboard/iot?type=mobile&resource_id=<?=$lValue->location_id?>&module_id=<?=$module_id;?>"><?= $lValue->location_name; ?></a> -->
                                                        <span>
                                                        <?php $totalTriggerCount = $this->db->query("SELECT count(*) as count FROM ank_trigger_push_notification where alarm_id IN (SELECT alarm_id FROM alarms where resource_id = ".$lValue->location_id.") and DATE_FORMAT(created_at, '%Y-%m-%d') = CURDATE() ")->row();?>
                                                        
                                                        <i class="fa fa-bell triggerCnt"><t><?= $totalTriggerCount->count;?></t></i>
                                                        
                                                        </span>

                                                      </h5>
                                                      <div class="row" style="margin-left: 0; margin-right: 0;">

                                                          <!-- <div class="col-md-4 mt-3 mb-5 machine_image">
                                                              <img src="<?= ($lValue->resource_photo) ? site_url().'uploads/resource/resource_photo/'.$lValue->resource_photo : ''?>" alt="" title="<?=$lValue->location_name?>" onerror="this.onerror=null;this.src='<?= site_url();?>assets/image_used/default-machine.jpg';" style="width: inherit;" />
                                                          </div> -->
                                                        <div class="col-md-12 mt-2machine_parameters">
                                                          <ul style="list-style: none; padding-left: 0px; font-size: 13px;">
                                                            <?php if(!empty($tag_status_color)) : ?>
                                                              <li style="text-align: left; padding: 3px 0px;display: flex;"> <?= $tag_status_color['kpi_label'] ?? '';?>: <?=$tag_status_color['kpi_value'] ?? '';?>  <div style="background-color:<?=$tag_status_color['background']?> !important; border-radius: 100%;    width: 16px;height: 16px;margin-left: auto;" ></div>
                                                                </li>
                                                            <?php endif; ?>
                                                          <?php 
                                                          if($resourceParameter):
                                                            // echo "<pre>"; print_r($resourceParameter);
                                                              foreach($resourceParameter as $pKey=>$pValue) {
                                                                  $resourceParameters = $this->ComputerVisionModel->resourceRawTableData(array('resource_id'=>$lValue->location_id, 'limit'=>1, 'start'=>0));
                                                                  // echo "<pre>";print_r($resourceParameters);
                                                                  $tagID = 'tag'.$pValue->tag_id;

                                                                  // $counterLimit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$pValue->tag_id);
                                                                  $counterLimit = $this->SitefunctionIot->get_data_by_id("analog_control_limits","tag_id",$pValue->tag_id,"tags,lower_limit,upper_limit,limit1,limit2",array(),"","","","row");
                                                                  $count_limit_test = "";
                                                                  if($counterLimit->tags){
                                                                    $tagCol = $counterLimit->tags;
                                                                    $tagLimitValue = $resourceParameters[0]->$tagCol;
                                                                    $lowerLimit = $tagLimitValue - (($tagLimitValue * $counterLimit->lower_limit)/100);
                                                                    $upperLimit = $tagLimitValue + (($tagLimitValue * $counterLimit->upper_limit)/100);
                                                                    $count_limit_test = "Lover Limit ".$lowerLimit." Upper Limit ".$upperLimit;
                                                                    $colorCode = 'red';
                                                                    if($company_id == 173){
                                                                        if( ($resourceParameters[0]->$tagID >= $lowerLimit) && ($resourceParameters[0]->$tagID <= $upperLimit) ) {
                                                                          $colorCode = 'fa fa-check green';
                                                                        }else{
                                                                          $colorCode = 'fa fa-check red';
                                                                        }
                                                                    }else{
                                                                        if( ($resourceParameters[0]->$tagID >= $lowerLimit) && ($resourceParameters[0]->$tagID <= $upperLimit) ) {
                                                                          $colorCode = 'fa fa-check orange';
                                                                          // $colorCode = 'fa fa-check green';
                                                                          //$textColor = 'white';
                                                                        }else if($resourceParameters[0]->$tagID <= $lowerLimit){
                                                                          $colorCode = 'fa fa-check green';
                                                                        }else{
                                                                          $colorCode = 'fa fa-check red';
                                                                        }
                                                                    }
                                                                    //$textColor = '#000';
                                                                    
                                                                  } else {
                                                                    $colorCode = 'red';
                                                                    //$textColor = '#000';
                                                                    if($company_id == 173){
                                                                        if($counterLimit->limit1 != NULL && $counterLimit->limit2 != NULL) {
                                                                            if( ($resourceParameters[0]->$tagID >= $counterLimit->limit1) && ($resourceParameters[0]->$tagID <= $counterLimit->limit2) ) {
                                                                                $colorCode = 'fa fa-check green';
                                                                            }else{
                                                                                $colorCode = 'fa fa-check red';
                                                                            }
                                                                        }
                                                                    }else{
                                                                      if($counterLimit->limit1 != NULL && $counterLimit->limit2 != NULL) {
                                                                        $count_limit_test = "Lover Limit ".$counterLimit->limit1." Upper Limit ".$counterLimit->limit2;
                                                                        if( ($resourceParameters[0]->$tagID >= $counterLimit->limit1) && ($resourceParameters[0]->$tagID <= $counterLimit->limit2) ) {
                                                                          $colorCode = 'fa fa-check orange';
                                                                          // $colorCode = 'fa fa-check green';
                                                                          //$textColor = 'white';
                                                                        }else if($resourceParameters[0]->$tagID <= $counterLimit->limit1){
                                                                          $colorCode = 'fa fa-check green';
                                                                        }else{
                                                                          $colorCode = 'fa fa-check red';
                                                                        }
                                                                      }
                                                                    }
                                                                    
                                                                  }
                                                                  if(!$counterLimit) {
                                                                    $colorCode = '';  
                                                                    //$textColor = '#000';
                                                                  }

                                                                  $countData = $this->db->query("SELECT count(*) as count FROM ank_trigger_push_notification as n 
                                                                  left join alarms as a ON n.alarm_id = a.alarm_id 
                                                                  left join ank_tags_label as l ON a.parameter_id = l.tag_id 
                                                                  where a.resource_id = ".$lValue->location_id." and l.isalarm = '1' and DATE_FORMAT(n.created_at, '%Y-%m-%d') = CURDATE() order by id desc")->row();
                                                                //$countData = 0;
                                                                  if($pValue->parameter_name == 'boolean'){
                                                                    // $alias_val = $this->Sitefunction->getIdWiseDataAllData("tbl_boolean_tag_alias","tag_id",$pValue->tag_id);
                                                                    $alias_val = $this->SitefunctionIot->get_data_by_id("tbl_boolean_tag_alias","tag_id",$pValue->tag_id,"actual_value,alias_value");
                                                                    $last_val = !empty($resourceParameters[0]->$tagID) ? $resourceParameters[0]->$tagID : 0;
                                                                    // print_r($last_val);
                                                                    // echo $last_val;
                                                                    if(!empty($alias_val))
                                                                    {
                                                                      foreach ($alias_val as $ak => $avalue) {
                                                                        if($avalue->actual_value == $last_val){
                                                                          $alias_val_tot = $avalue->alias_value;
                                                                          break;
                                                                        }else{
                                                                          $alias_val_tot =  'N/A';
                                                                        }
                                                                      }
                                                                    }else{
                                                                      $alias_val_tot = $last_val;
                                                                      // echo($alias_val_tot);exit();
                                                                    }
                                                                ?>

                                                                  <li style="text-align: left; padding: 3px 0px;"> <?=(!empty($pValue->tag_dashboard) ? $pValue->tag_dashboard : $pValue->default_label);?>: <?=(isset($alias_val_tot) ? $alias_val_tot : 0);?> 
                                                                    <div title="<?=$count_limit_test;?>" class="<?=$colorCode?>"></div> 
                                                                    <?php 
                                                                    $alarmData = $this->db->query("SELECT label_id,tag_id FROM ank_tags_label where tag_id = ".$pValue->tag_id." and isalarm = '1' ");
                                                                    if($alarmData->num_rows() > 0):?>
                                                                    <div class="fa fa-bell triggerCnt">
                                                                      <span class="cnt"><?= $countData->count;?></span>
                                                                    </div>
                                                                    <?php endif;?>
                                                                  </li>
                                                                  <?php
                                                                }else{ ?>
                                                                  <li style="text-align: left; padding: 3px 0px;"> <?=(!empty($pValue->tag_dashboard) ? $pValue->tag_dashboard : $pValue->default_label);?>: <?=$resourceParameters[0]->$tagID;?> 
                                                                    <div title="<?=$count_limit_test;?>" class="<?=$colorCode?>"></div> 
                                                                    <?php 
                                                                    $alarmData = $this->db->query("SELECT label_id,tag_id FROM ank_tags_label where tag_id = ".$pValue->tag_id." and isalarm = '1' ");
                                                                    if($alarmData->num_rows() > 0):?>
                                                                    <div class="fa fa-bell triggerCnt">
                                                                      <span class="cnt"><?= $countData->count;?></span>
                                                                    </div>
                                                                    <?php endif;?>
                                                                  </li>
                                                                <?php }
                                                              }
                                                          endif;?>
                                                          <?php if(isset($disp_label) && $disp_label != '' && !empty($topfill)) : ?>
                                                            <li style="text-align: left; padding: 3px 0px;"> <?= $disp_label;?>: <?=isset($prod_avg) && $prod_avg != false ? $prod_avg : 0;?>  
                                                              <div class="boxClass"></div> 
                                                            </li>
                                                          <?php endif; ?>
                                                          <?php 
                                                          if(!empty($topfillSum)){
                                                            foreach ($topfillSum as $top_key => $top_val) {
                                                              $operator_type = !empty($top_val->tag_formula) ? $top_val->tag_formula : 'sum';
                                                              $array_arg = array('resource_id'=>$lValue->location_id,'kpi_type'=>$top_val->kpi_type,'kpi_tag'=>'tag'.$top_val->tag_id,"operator_type"=>$operator_type);
                                                              $top_sumkpi = $this->IOTModel->getSumOfKpi($array_arg);
                                                              // echo $this->db->last_query().'<br>';
                                                              
                                                              ?>
                                                              <li style="text-align: left; padding: 3px 0px;"> <?= $top_val->display_label;?>: <?=isset($top_sumkpi) && $top_sumkpi != false ? $top_sumkpi : 0;?>  
                                                              <!-- <div class="boxClass"></div>  -->
                                                            </li>
                                                            <?php }
                                                          }
                                                          ?>
                                                          <?php if(!empty($formulakpi)) {
                                                            foreach ($formulakpi as $fkey => $fval) { 
                                                              $result_total = 0;
                                                              $tablenamen = "plc_floattable_".$fval->resource_id."_countbool"; 
                                                              $actual_tag = $fval->actual_production_tag;
                                                              $ideal__tag = $fval->ideal_production_tag;
                                                              if($fval->kpi_type == 'performance'){
                                                                $result_total = $this->IOTModel->performanceFormula($tablenamen,$actual_tag,$ideal__tag);
                                                              }
                                                              if($fval->kpi_type == 'availablity'){
                                                                  $result_total = $this->IOTModel->availablityFormula($tablenamen,$actual_tag,$fval->resource_id);
                                                              }
                                                              if($fval->kpi_type == 'quality'){
                                                                  $result_total = $this->IOTModel->qualityFormula($tablenamen,$actual_tag,$fval->resource_id);
                                                              }
                                                              if($fval->kpi_type == 'oee'){
                                                                  $result_total = $this->IOTModel->oeeFormula($tablenamen,$fval->resource_id,$fval->group_id);
                                                              }
                                                              if($fval->kpi_type == 'downtime'){
                                                                  $result_total = $this->IOTModel->downtimeFormula($tablenamen,$fval->resource_id);
                                                              }
                                                            ?>
                                                            <li style="text-align: left; padding: 3px 0px;"> <?= $fval->kpi_label;?>: <?=$result_total;?>  
                                                            </li>
                                                            <?php } } ?>
                                                            <?php if(!empty($boolean_list)) : ?>
                                                              <?php foreach ($boolean_list as $blkey => $bl_val) : ?>
                                                                <li style="text-align: left; padding: 3px 0px;"> <?= $bl_val['kpi_label'];?>: <?=$bl_val['kpi_value'];?>  
                                                                </li>
                                                              <?php endforeach; ?>
                                                            <?php endif; ?>
                                                            
                                                          </ul>
                                                      </div>
                                                    </div>

                                                    <div class="row">
                                                      <div class="col-md-12" >
                                                        <ul class="line" style="display: flex; padding-left: 24px;padding-right: 24px;padding-bottom: 8px;" >
                                                        <?php 
                                                        $chour = date('H', strtotime(date('Y-m-d H:i:s')));
                                                        $current_datetime = date('Y-m-d H:i:s', strtotime(date('Y-m-d')." ".$chour.":00:00"));
                                                        // $current_datetime = date('Y-m-d H:i:s', strtotime(date('Y-m-d')." ".$chour.":00:00") - (3600*24));
                                                        // echo $current_datetime;

                                                        for ($i=0; $i<=$chour; $i++) { 
                                                          $date = date('Y-m-d', strtotime($current_datetime));
                                                          // $hour = date('H', strtotime($current_datetime));
                                                          $hour = date('H', strtotime($i.":00:00"));
                                                          // echo $hour;
                                                          $current_datetime = date('Y-m-d H:i:s', strtotime($date." ".$hour.":00:00"));
                                                          // $current_datetime = date('Y-m-d H:i:s', strtotime($date." ".$hour.":00:00") + 3600);
                                                          $lineSpeed = $this->SitefunctionIot->linespeedGivenHourDataNew(array('resource_id'=>$lValue->location_id, 'date' => $date, 'hour'=>$hour));
                                                          // echo $this->db->last_query();
                                                          // $range = 0;
                                                          $color = "gray"; // echo "| ".$lineSpeed->limit_count;
                                                          $range = ($lineSpeed->limit_count) ? $lineSpeed->limit_count : '';
                                                          if($range){
                                                            $per = ($lineSpeed->total_count && $lineSpeed->total_count != 0 ) ? (($range/$lineSpeed->total_count)*100) : 0;
                                                            if($per > 95) {
                                                              $color = 'greenLine';
                                                            }

                                                            if($per >= 85 && $per <= 95) {
                                                                $color = 'orangeLine';
                                                            }

                                                            if($per < 85) {
                                                                $color = 'redLine';
                                                            }
                                                          }
                                                         
                                                         // if( ($lineSpeed->limit_count!=0 && $per!=0))
                                                          echo '<li class="'.$color.'" title="'.round($per,2).'" data-rel="'.$current_datetime.'"> </li>';
                                                        }
                                                        ?>
                                                      </div>
                                                    </div>
                                                </div>
                                              </div>
                                              <?php
                                              endforeach;
                                          else: ?>
                                          <h5>No Records Found</h5>
                                          <?php endif;?>
                                          </div>
                                          
                                      </div>
                                  </div>
                              </div>
                          </section>
                      <?php endif;?>
                        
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
</body>
</html>
