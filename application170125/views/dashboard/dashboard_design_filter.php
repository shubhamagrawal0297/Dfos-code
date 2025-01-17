<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<!-- dashboard_design_filter.php -->
<?php if(!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
<section id="section-bar-0">
<div class="row">
<div class="col-md-12">
    <div class="m-portlet m-portlet--mobile">
        <br>
        <div class="col-md-12 row">
            <?php 
        if(!empty($location_list)) : 
            //echo '<pre>'; print_r($location_list);
            foreach ($location_list as $lKey => $lValue) :
                $resourceParameter = $this->ModuleModel->iotDashboardResourceTopFillParameters(array('resource_id'=>$lValue->location_id));
                $topfill = $this->Sitefunction->getIdWiseData("tbl_top_fill_kpi","resource_id",$lValue->location_id);
                $disp_label = "";
                if(!empty($topfill) && $topfill->disp_status == '1'){
                  // $tagIds = "230";
                  $tagIds = $topfill->tag_id;
                  $disp_label = $topfill->disp_label;
                  $tableName = "plc_floattable_".$lValue->location_id."_dashboard";
                  $prod_avg = $this->IOTModel->getAvrageProduction($tableName,$tagIds);
                }
                
                $resourceStatus = $this->IOTModel->checkResourceStatus($lValue->location_id);
              ?>
            <div class="col-md-4">
              <div class="m-portlet box_portlet ">
                
                    <h5 style="word-break: break-word; padding-top: 10px;">
                      <?php if(!empty($resourceStatus) && $resourceStatus != false) { ?>
                        <div class="greenbtn" style="background-color: green;" ></div><label style="font-size: 10px !important;float: left;margin-top: -2px;color: green;margin-left: 3px;">Device<br/>Online</label>
                      <?php }else{ ?>
                        
                        <div class="greenbtn" style="background-color: red;" ></div><label style="font-size: 10px !important;float: left;margin-top: -2px;color: red;margin-left: 3px;">Device<br/>Offline</label>

                      <?php } ?>
                      <!-- <button class="btn btn-default" style="float:left;"></button> -->
                      <a href="<?= site_url()?>admin/dashboard/iot?resource_id=<?=$lValue->location_id?>&view_type=dashboard"><?= $lValue->location_name; ?></a>
                      <span>
                      <?php $totalTriggerCount = $this->db->query("SELECT count(*) as count FROM ank_trigger_push_notification where alarm_id IN (SELECT alarm_id FROM alarms where resource_id = ".$lValue->location_id.") and DATE_FORMAT(created_at, '%Y-%m-%d') = CURDATE() ")->row();?>
                      <a href="<?= site_url()?>admin/alarm/list?resource_id=<?=$lValue->location_id;?>">
                      <i class="fa fa-bell triggerCnt"><t><?= $totalTriggerCount->count;?></t></i>
                      </a>
                      </span>
                    </h5>
                    <div class="row" style="margin-left: 0; margin-right: 0;">
                      <div class="col-md-4 mt-3 mb-5 machine_image">
                        <a href="<?= site_url()?>admin/dashboard/iot?resource_id=<?=$lValue->location_id?>">
                          <img src="<?= ($lValue->resource_photo) ? site_url().'uploads/resource/resource_photo/'.$lValue->resource_photo : ''?>" alt="" title="<?=$lValue->location_name?>" id="resourceImg" onerror="this.onerror=null;this.src='<?= site_url();?>assets/image_used/default-machine.jpg';" style="width: -webkit-fill-available;" />
                        </a>
                      </div>
                      <div class="col-md-8 mt-2 mb-2 machine_parameters">
                          
                          <ul style="list-style: none; padding-left: 0px; font-size: 13px;">
                          <?php 
                          if($resourceParameter):
                              foreach($resourceParameter as $pKey=>$pValue) {
                                  $resourceParameters = $this->ComputerVisionModel->resourceRawTableData(array('resource_id'=>$lValue->location_id, 'limit'=>1, 'start'=>0));
                                  // echo "<pre>";print_r($resourceParameters);
                                  $tagID = 'tag'.$pValue->tag_id;

                                  $counterLimit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$pValue->tag_id);
                                  if($counterLimit->tags){
                                    $tagCol = $counterLimit->tags;
                                    $tagLimitValue = $resourceParameters[0]->$tagCol;
                                    $lowerLimit = $tagLimitValue - (($tagLimitValue * $counterLimit->lower_limit)/100);
                                    $upperLimit = $tagLimitValue + (($tagLimitValue * $counterLimit->upper_limit)/100);

                                    $colorCode = 'red';
                                    //$textColor = '#000';
                                    if( ($resourceParameters[0]->$tagID >= $lowerLimit) && ($resourceParameters[0]->$tagID <= $upperLimit) ) {
                                      $colorCode = 'fa fa-check green';
                                      //$textColor = 'white';
                                    }
                                  } else {
                                  $colorCode = 'red';
                                    //$textColor = '#000';
                                    if($counterLimit->limit1 != NULL && $counterLimit->limit2 != NULL) {
                                      if( ($resourceParameters[0]->$tagID >= $counterLimit->limit1) && ($resourceParameters[0]->$tagID <= $counterLimit->limit2) ) {
                                        $colorCode = 'fa fa-check green';
                                        //$textColor = 'white';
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
                                    $alias_val = $this->Sitefunction->getIdWiseDataAllData("tbl_boolean_tag_alias","tag_id",$pValue->tag_id);
                                    $last_val = !empty($resourceParameters[0]->$tagID) ? $resourceParameters[0]->$tagID : 0;
                                    if(!empty($alias_val))
                                    {
                                      foreach ($alias_val as $ak => $avalue) {
                                        if($avalue->actual_value == $last_val){
                                          $alias_val = $avalue->alias_value;
                                          break;
                                        }else{
                                          $alias_val =  'N/A';
                                        }
                                      }
                                    }
                                ?>

                                  <li style="text-align: left; padding: 3px 0px;"> <?= $pValue->default_label;?>: <?=(isset($alias_val) ? $alias_val : 0);?> 
                                    <div class="<?=$colorCode?>"></div> 
                                    <?php 
                                    $alarmData = $this->db->query("SELECT * FROM ank_tags_label where tag_id = ".$pValue->tag_id." and isalarm = '1' ");
                                    if($alarmData->num_rows() > 0):?>
                                    <div class="fa fa-bell triggerCnt">
                                      <span class="cnt"><?= $countData->count;?></span>
                                    </div>
                                    <?php endif;?>
                                  </li>
                                  <?php
                                }else{ ?>
                                  <li style="text-align: left; padding: 3px 0px;"> <?= $pValue->default_label;?>: <?=$resourceParameters[0]->$tagID;?> 
                                    <div class="<?=$colorCode?>"></div> 
                                    <?php 
                                    $alarmData = $this->db->query("SELECT * FROM ank_tags_label where tag_id = ".$pValue->tag_id." and isalarm = '1' ");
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
                          </ul>
                      </div>
                    </div>

                <div class="row">
                  <div class="col-md-12">
                    <ul class="line">
                    <?php 
                    $chour = date('H', strtotime(date('Y-m-d H:i:s')));
                    $current_datetime = date('Y-m-d H:i:s', strtotime(date('Y-m-d')." ".$chour.":00:00") - (3600*24));

                    for ($i=1; $i<=24; $i++) { 
                      $date = date('Y-m-d', strtotime($current_datetime));
                      $hour = date('H', strtotime($current_datetime));
                      $current_datetime = date('Y-m-d H:i:s', strtotime($date." ".$hour.":00:00") + 3600);
                      $lineSpeed = $this->ComputerVisionModel->linespeedGivenHourData(array('resource_id'=>$lValue->location_id, 'date' => $date, 'hour'=>$hour));
                      $range = 0;
                      $color = "";
                      if($lineSpeed){
                        $range = ($lineSpeed->limit_count) ? $lineSpeed->limit_count : '';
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
                      
                      echo '<li class="'.$color.'" data-rel="'.$current_datetime.'"> </li>';
                    }
                    ?>
                  </div>
                  <div class="col-md-12">
                    <span class="viewmore"><a target="_blank" href="<?= site_url()?>admin/dashboard/iot/linespeed?resource_id=<?=$lValue->location_id?>">View more</a></span>
                  </div>
                </div>
              </div>
            </div>
            <?php
            endforeach;
        endif; ?>
        </div>
        
    </div>
</div>
</div>
</section>
<?php endif;?>
<?php if(!empty($selectedModule) && $selectedModule->spc_dashboard_status == '1') : ?>
<section id="section-bar-1">
<div class="row">
<div class="col-md-12">
<div class="m-portlet m-portlet--mobile">
  <br>
  <div class="col-md-12 row">
      <?php 
  if(!empty($location_list)) : 
      //echo '<pre>'; print_r($location_list);
      foreach ($location_list as $lKey => $lValue) :
          $resourceParameter = $this->ModuleModel->iotDashboardResourceTopFillParameters(array('resource_id'=>$lValue->location_id));
          // echo "<pre>";print_r($resourceParameter);
          $resourceStatus = $this->IOTModel->checkResourceStatus($lValue->location_id);
        ?>
      <div class="col-md-4">
        <div class="m-portlet box_portlet ">
          
              <h5 style="word-break: break-word; padding-top: 10px;">
                <?php if(!empty($resourceStatus) && $resourceStatus != false) { ?>
                  <div class="greenbtn" style="background-color: green;" ></div><label style="font-size: 10px !important;float: left;margin-top: -2px;color: green;margin-left: 3px;">Device<br/>Online</label>
                <?php }else{ ?>
                  
                  <div class="greenbtn" style="background-color: red;" ></div><label style="font-size: 10px !important;float: left;margin-top: -2px;color: red;margin-left: 3px;">Device<br/>Offline</label>

                <?php } ?>
                <!-- <button class="btn btn-default" style="float:left;"></button> -->
                <a href="<?= site_url('admin/spc/dashboard')?>?resource_id=<?=$lValue->location_id?>&view_type=dashboard"><?= $lValue->location_name; ?></a>
                <span>
                <?php $totalTriggerCount = $this->db->query("SELECT count(*) as count FROM ank_trigger_push_notification where alarm_id IN (SELECT alarm_id FROM alarms where resource_id = ".$lValue->location_id.") and DATE_FORMAT(created_at, '%Y-%m-%d') = CURDATE() ")->row();?>
                <a href="<?= site_url()?>admin/alarm/list?resource_id=<?=$lValue->location_id;?>">
                <i class="fa fa-bell triggerCnt"><t><?= $totalTriggerCount->count;?></t></i>
                </a>
                </span>
              </h5>
              <div class="row" style="margin-left: 0; margin-right: 0;">
                <div class="col-md-4 mt-3 mb-5 machine_image">
                  <a href="<?= site_url('admin/spc/dashboard')?>?resource_id=<?=$lValue->location_id?>&view_type=dashboard">
                    <img src="<?=site_url('assets/image_used')?>default_spc_image.png" id="resourceImg" onerror="this.onerror=null;this.src='<?=site_url()?>assets/image_used/default_spc_image.png';" style="width: -webkit-fill-available;width: 93px !important;">
                   <!--  <img src="<?= ($lValue->resource_photo) ? site_url().'uploads/resource/resource_photo/'.$lValue->resource_photo : ''?>" alt="" title="<?=$lValue->location_name?>" id="resourceImg" onerror="this.onerror=null;this.src='<?= site_url();?>assets/image_used/default-machine.jpg';" style="width: -webkit-fill-available;" /> -->
                  </a>
                </div>
                <div class="col-md-8 mt-2 mb-2 machine_parameters">
                    
                    <ul style="list-style: none; padding-left: 0px; font-size: 13px;">
                    <?php 
                    if($resourceParameter):
                        foreach($resourceParameter as $pKey=>$pValue) {
                            $resourceParameters = $this->ComputerVisionModel->resourceRawTableData(array('resource_id'=>$lValue->location_id, 'limit'=>1, 'start'=>0));
                            $tagID = 'tag'.$pValue->tag_id;

                            $counterLimit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$pValue->tag_id);
                          if($counterLimit->tags){
                            $tagCol = $counterLimit->tags;
                            $tagLimitValue = $resourceParameters[0]->$tagCol;
                            $lowerLimit = $tagLimitValue - (($tagLimitValue * $counterLimit->lower_limit)/100);
                            $upperLimit = $tagLimitValue + (($tagLimitValue * $counterLimit->upper_limit)/100);

                            $colorCode = 'red';
                            //$textColor = '#000';
                            if( ($resourceParameters[0]->$tagID >= $lowerLimit) && ($resourceParameters[0]->$tagID <= $upperLimit) ) {
                              $colorCode = 'fa fa-check green';
                              //$textColor = 'white';
                            }
                          } else {
                            $colorCode = 'red';
                            //$textColor = '#000';
                            if($counterLimit->limit1 != NULL && $counterLimit->limit2 != NULL) {
                              if( ($resourceParameters[0]->$tagID >= $counterLimit->limit1) && ($resourceParameters[0]->$tagID <= $counterLimit->limit2) ) {
                                $colorCode = 'fa fa-check green';
                                //$textColor = 'white';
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
                            $alias_val = $this->Sitefunction->getIdWiseDataAllData("tbl_boolean_tag_alias","tag_id",$pValue->tag_id);
                            $last_val = !empty($resourceParameters[0]->$tagID) ? $resourceParameters[0]->$tagID : 0;
                            if(!empty($alias_val))
                            {
                              foreach ($alias_val as $ak => $avalue) {
                                if($avalue->actual_value == $last_val){
                                  $alias_val = $avalue->alias_value;
                                  break;
                                }else{
                                  $alias_val =  'N/A';
                                }
                              }
                            }
                          ?>
                            <li style="text-align: left; padding: 3px 0px;"> <?= $pValue->default_label;?>: <?=(isset($alias_val) ? $alias_val : 0);?> 
                              <div class="<?=$colorCode?>"></div> 
                              <?php 
                              $alarmData = $this->db->query("SELECT * FROM ank_tags_label where tag_id = ".$pValue->tag_id." and isalarm = '1' ");
                              if($alarmData->num_rows() > 0):?>
                              <div class="fa fa-bell triggerCnt">
                                <span class="cnt"><?= $countData->count;?></span>
                              </div>
                              <?php endif;?>
                            </li>
                            <?php }else{ ?>
                              <li style="text-align: left; padding: 3px 0px;"> <?= $pValue->default_label;?>: <?=$resourceParameters[0]->$tagID;?> 
                              <div class="<?=$colorCode?>"></div> 
                              <?php 
                              $alarmData = $this->db->query("SELECT * FROM ank_tags_label where tag_id = ".$pValue->tag_id." and isalarm = '1' ");
                              if($alarmData->num_rows() > 0):?>
                              <div class="fa fa-bell triggerCnt">
                                <span class="cnt"><?= $countData->count;?></span>
                              </div>
                              <?php endif;?>
                            </li>
                           <?php  }
                        }
                    endif;?>
                    </ul>
                </div>
              </div>

          <div class="row">
            <div class="col-md-12">
              <ul class="line">
              <?php 
              $chour = date('H', strtotime(date('Y-m-d H:i:s')));
              $current_datetime = date('Y-m-d H:i:s', strtotime(date('Y-m-d')." ".$chour.":00:00") - (3600*24));

              for ($i=1; $i<=24; $i++) { 
                $date = date('Y-m-d', strtotime($current_datetime));
                $hour = date('H', strtotime($current_datetime));
                $current_datetime = date('Y-m-d H:i:s', strtotime($date." ".$hour.":00:00") + 3600);
                $lineSpeed = $this->ComputerVisionModel->linespeedGivenHourData(array('resource_id'=>$lValue->location_id, 'date' => $date, 'hour'=>$hour));
                $range = 0;
                $color = "";
                if($lineSpeed){
                  $range = ($lineSpeed->limit_count) ? $lineSpeed->limit_count : '';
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
                
                echo '<li class="'.$color.'" data-rel="'.$current_datetime.'"> </li>';
              }
              ?>
            </div>
            <div class="col-md-12">
              <span class="viewmore"><a target="_blank" href="<?= site_url()?>admin/dashboard/iot/linespeed?resource_id=<?=$lValue->location_id?>">View more</a></span>
            </div>
          </div>
        </div>
      </div>
      <?php
      endforeach;
  endif; ?>
  </div>
  
</div>
</div>
</div>
</section>
<?php endif; ?>