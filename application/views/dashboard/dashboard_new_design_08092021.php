<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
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
    ul.line { list-style: none; padding: 0 }
    .line li { display: inline-block; background-color: #efefef; margin: 1px; width: 7%; height: calc(2vh); }
    .redLine { background-color: red !important; }
    .orangeLine { background-color: orange !important; }
    .greenLine { background-color: green !important; }
    .viewmore { float: right; font-size: 12px; padding: 0 20px 5px; margin-top: -15px; }
    .triggerCnt { float: right; margin-right: 6px; margin-top: 4px; }
    .triggerCnt .cnt { display: block; width: 18px; height: 18px; background-color: red; border-radius: 50px; margin-top: -25px; margin-left: 8px; color: #fff; font-size: 9px; line-height: 18px; text-align: center; }
    .triggerCnt t { background-color: red; color: #fff; padding: 5px; border-radius: 10px; font-size: 10px; margin-right: 5px; }
</style>

<div class="m-content" style="padding: 0px !important;">
  <div class="row">
    <div class="col-md-12">
      <?php 
      if($module_data && count($module_data) > 0 || !empty($selectedModule) && $selectedModule->module_dashboard_status == '0'){?>
      <div class="">

          <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
              <div class="tabs tabs-style-bar">
                  <nav>
                      <ul>
                         <?php if(!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
                            <li><a href="#section-bar-0" class="icon icon-box">
                                <span><?=(!empty($selectedModule->dashboard_name) ? $selectedModule->dashboard_name : 'DFOS Dashboard');?></span>
                            </a></li>
                            <?php endif; ?>
                          <?php
                          foreach ($module_data as $tkey => $tvalue) {?>
                          <li><a href="#section-bar-<?=$tkey+1?>" class="icon icon-box" onclick="refreshIframe(<?=$tvalue->modules_url_id;?>);">
                              <span><?= $tvalue->title?></span>
                              </a>
                          </li><?php
                          }
                          ?>
                      </ul>
                  </nav>
                  <div class="content-wrap">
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
                                                
                                              ?>
                                            <div class="col-md-4">
                                              <div class="m-portlet box_portlet ">
                                                
                                                    <h5 style="word-break: break-word; padding-top: 10px;"><a href="<?= site_url('admin/dashboard/iot/dashboard')?>?resource_id=<?=$lValue->location_id?>"><?= $lValue->location_name; ?></a>
                                                      <span>
                                                      <?php $totalTriggerCount = $this->db->query("SELECT count(*) as count FROM ank_trigger_push_notification where alarm_id IN (SELECT alarm_id FROM alarms where resource_id = ".$lValue->location_id.") and DATE_FORMAT(created_at, '%Y-%m-%d') = CURDATE() ")->row();?>
                                                      <a href="<?= site_url()?>admin/alarm/list">
                                                      <i class="fa fa-bell triggerCnt"><t><?= $totalTriggerCount->count;?></t></i>
                                                      </a>
                                                      </span>
                                                    </h5>
                                                    <div class="row" style="margin-left: 0; margin-right: 0;">
                                                      <div class="col-md-4 mt-3 mb-5 machine_image">
                                                        <a href="<?= site_url('admin/dashboard/iot/dashboard')?>?resource_id=<?=$lValue->location_id?>">
                                                          <img src="<?= ($lValue->resource_photo) ? site_url().'uploads/resource/resource_photo/'.$lValue->resource_photo : ''?>" alt="" title="<?=$lValue->location_name?>" onerror="this.onerror=null;this.src='<?= site_url();?>assets/image_used/default-machine.jpg';" style="width: -webkit-fill-available;" />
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
                                                                ?>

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
                                                                  <?php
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
                                                    $current_datetime = date('Y-m-d H:i:s', strtotime(date('Y-m-d')." ".$chour.":00:00") - (3600*12));

                                                    for ($i=1; $i<=12; $i++) { 
                                                      $date = date('Y-m-d', strtotime($current_datetime));
                                                      $hour = date('H', strtotime($current_datetime));
                                                      $current_datetime = date('Y-m-d H:i:s', strtotime($date." ".$hour.":00:00") + 3600);
                                                      $lineSpeed = $this->ComputerVisionModel->linespeedGivenHourData(array('resource_id'=>$lValue->location_id, 'date' => $date, 'hour'=>$hour));
                                                      $range = 0;
                                                      $color = "";
                                                      if($lineSpeed){
                                                        $range = ($lineSpeed->limit_count) ? $lineSpeed->limit_count : ''; 
                                                        if($range > 55) {
                                                          $color = 'greenLine';
                                                        }

                                                        if($range >= 50 && $range <= 55) {
                                                            $color = 'orangeLine';
                                                        }

                                                        if($range < 50) {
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
<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script src="<?=site_url();?>assets/externaljscss/chart/gauge.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/Chart.min.js"></script>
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
    $("#resource_id").on("change", function(){
        $('form#filterForm').submit();
    });
</script>

<script type="text/javascript">
    function getRandomColor() {
        const colorsArray = ["rgba(255, 99, 132, 0.2)","rgba(54, 162, 235, 0.2)","rgba(255, 206, 86, 0.2)","rgba(75, 192, 192, 0.2)","rgba(153, 102, 255, 0.2)","rgba(255, 159, 64, 0.2)"];
        const random = Math.floor(Math.random() * colorsArray.length);
        return colorsArray[random];
    }
    function getRandomBorderColor(back_color){
        var objArray = {"rgba(255, 99, 132, 0.2)":"rgba(255, 99, 132, 1)", "rgba(54, 162, 235, 0.2)":"rgba(54, 162, 235, 1)","rgba(255, 206, 86, 0.2)":"rgba(255, 206, 86, 1)","rgba(75, 192, 192, 0.2)":"rgba(75, 192, 192, 1)","rgba(153, 102, 255, 0.2)":"rgba(153, 102, 255, 1)","rgba(255, 159, 64, 0.2)":"rgba(255, 159, 64, 1)"};
        return objArray[back_color];
    }

    <?php if(!empty($graphLabelArray)) : ?>
        <?php foreach ($graphLabelArray as $g_key => $g_row) : ?>
            var canvas_ids = "graph_trend_<?=$g_key;?>";
            var graph_titale = '<?=$g_row['graph_label'];?>';
            <?php if($g_row['graph_type'] == 'graph2') { ?>
                var graph_type = '<?=$g_row['graph_trend_second_type'];?>';
            <?php }else{ ?>
                var graph_type = '<?=$g_row['graph_trend_type'];?>';
            <?php }?>
            <?php if($g_row['type'] == 'single') : ?>
                var x_arr = [];
                var lab_xaxix = [];
                var data_y = [];
                var dataset_arr = [];
                var lables_x = '<?=$g_row['label'];?>';

                <?php foreach ($g_row['data'] as $key => $d_row) { ?>
                    data_y.push("<?=$d_row->tdata;?>");
                    lab_xaxix.push("<?=$d_row->x_axis;?>");
                   /* lab_xaxix.push("<?=date("H:i",strtotime($d_row->created_at));?>");*/
                <?php } ?>
                var back_ground_color = getRandomColor();
                var border_color = getRandomBorderColor(back_ground_color);
                var data_obj = {
                    label : lables_x,
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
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
                        var back_ground_color = getRandomColor();
                        var border_color = getRandomBorderColor(back_ground_color);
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
                            labels: {
                                render: () => {}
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
                        var back_ground_color = getRandomColor();
                        var border_color = getRandomBorderColor(back_ground_color);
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
                    <?php if(!empty($g_row['analog_limit'])) : ?>
                        var arrayLength = lables_h.length;

                        <?php foreach ($g_row['analog_limit'] as $key => $row) { ?>
                            var data_yy = [];
                            var lables_xt = "<?=$row['label'];?>";
                            for (var i = 0; i < arrayLength; i++) {
                                data_yy.push("<?=$row['value'];?>");
                            } 
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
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
                                labels: {
                                    render: () => {}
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

                <?php endif;?>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif;?>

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
            type:'post',
            url:site_url+"admin/DashboardController/filterDashboarGraph",
            data:{resource_id:resource_id,label_id:label_id,dataType:dataType,graph_default:graph_default,graph_type:graph_type,filter_date:filter_date},
            global: false,
            success:function(dataRespons){
                $("canvas#"+graph_ids).remove();
                var graphData = JSON.parse(dataRespons);
                if(typeof graphData !== 'undefined' && graphData != null){
                    $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="600px" height="350px"></canvas>');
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
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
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
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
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
                                        legend: { display: false },
                                        plugins: {
                                          labels: {
                                            render: () => {}
                                          }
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
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        scales: {
                                            yAxes: [{
                                                scaleLabel: {
                                                    display: true,
                                                    labelString: "Temperature"
                                                }
                                             }],
                                            xAxes: [{
                                                scaleLabel: {
                                                    display: true,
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
        var box_ids = "box_"+graph_ids_index;
        var type_ids = "#graph_type_"+graph_ids_index;
        var filter_date = $(graphArray).find("option:selected").val();
        var graph_type_temp = $(type_ids).find("option:selected").val();
        var graph_type = (graph_type_temp && graph_type_temp != 'undefined' ? graph_type_temp : 'line');
        // alert(graph_type);

        $.ajax({
            type:'post',
            url:site_url+"admin/DashboardController/filterDashboarGraph",
            data:{resource_id:resource_id,label_id:label_id,dataType:dataType,graph_default:graph_default,filter_date:filter_date,graph_type:graph_type},
            global: false,
            success:function(dataRespons){
                $("canvas#"+graph_ids).remove();
                var graphData = JSON.parse(dataRespons);
                if(typeof graphData !== 'undefined' && graphData != null){
                    // console.log(graphData);
                    $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="600px" height="350px"></canvas>');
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
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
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
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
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
                                        legend: { display: false },
                                        plugins: {
                                          labels: {
                                            render: () => {}
                                          }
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
        var graph_ids = "graph_trend_"+graph_ids_index;
        var box_ids = "box_"+graph_ids_index;
        var type_ids = "#graph_type_"+graph_ids_index;
        var filter_date = $(graphArray).val();
        var graph_type_temp = $(type_ids).find("option:selected").val();
        var graph_type = (graph_type_temp && graph_type_temp != 'undefined' ? graph_type_temp : 'line');
        $.ajax({
            type:'post',
            url:site_url+"admin/DashboardController/filterDashboarGraph",
            data:{resource_id:resource_id,label_id:label_id,dataType:dataType,graph_default:graph_default,filter_date:filter_date,graph_type:graph_type},
            global: false,
            success:function(dataRespons){
                $("canvas#"+graph_ids).remove();
                var graphData = JSON.parse(dataRespons);
                if(typeof graphData !== 'undefined' && graphData != null){
                    $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="600px" height="350px"></canvas>');
                    console.log(graphData);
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
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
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
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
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
                                        legend: { display: false },
                                        plugins: {
                                          labels: {
                                            render: () => {}
                                          }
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
                                var back_ground_color = getRandomColor();
                                var border_color = getRandomBorderColor(back_ground_color);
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
                                if(value['analog_limit']){
                                    var arrayLength = lables_h.length;
                                    
                                    $.each(value['analog_limit'], function(ankey, anvalue) {
                                        // console.log(anvalue);
                                        var data_yy = [];
                                        var lables_xt = anvalue.label;
                                        for (var i = 0; i < arrayLength; i++) {
                                            data_yy.push(anvalue.value);
                                        } 
                                        var back_ground_color = getRandomColor();
                                        var border_color = getRandomBorderColor(back_ground_color);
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
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        plugins: {
                                            labels: {
                                                render: () => {}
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
                            if(graph_type == 'bar'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'bar',
                                    data: {
                                        labels: lables_h,
                                        datasets: dataset_arr2
                                    },
                                    options: {
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        plugins: {
                                            labels: {
                                                render: () => {}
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
                        font: "16px sans-serif",  // Specifies font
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