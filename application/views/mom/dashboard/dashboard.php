<?php $this->load->view("layout/header");?>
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
      /*min-width: 14%;*/
  }
  .m-portlet{
    margin-bottom: 0px;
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
    .content-wrap section{
        text-align: left;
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
  }
  a.m-widget24__stats:hover {
      text-decoration: none;
  }
  .table_thead{
    background: #059bff !important;
    color: #FFF !important;
  }
  div.dt-buttons{
    margin-bottom: 0px !important;
    margin-top: 15px !important;
  }
  .tabs-style-bar nav ul li.tab-current a{
    background: #26234d;
  }
  /*canvas#pie-chart, canvas#bar_chart{
    width: 750px !important;
    height: 750px !important;
  }*/
  canvas#userWiseAuditBar{
    /*width: 350px !important;*/
    /*height: 350px !important;*/
  }
  .importantRule { width: 350px !important;height: 350px !important; }
    div.m-portlet, div.box_element{
        border-radius: 10px !important;
    }
    div.box_element{
        border-bottom: 2px solid #e7ecea; 
        padding-right: 8px !important;
        padding-left: 8px !important;
        border: 1px solid #ebedf2 !important;
        margin-top: 5px;
        margin-bottom: 5px;
        margin-left: 9px;
        box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 20%);
        max-width: 15.85%;
        /*max-width: 24%;*/
    }
    div.graphBox{
        max-width: 48%;
        margin-left: auto;
        margin-right: auto;
    }
</style>
<div class="m-content" style="padding: 0px !important;">
    <div class="row">
        <div class="col-md-12">
            <?php if($module_data && $module_data->module_dashboard_status == '0'){ ?>
            <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
                <div class="tabs tabs-style-bar">
                    <nav>
                        <ul>
                            <li><a href="#section-bar-0" class="icon icon-box"><span>MOM Dashboard</span></a></li>
                        </ul>
                    </nav>
                    <div class="content-wrap">
                        <section id="section-bar-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet box_portlet" style="margin-top: 16px;padding-bottom: 20px;">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption row" style="display:flex;" >
                                                <div class="col-md-6 mt-3">
                                                    <div class="m-portlet__head-title">
                                                        <h3 class="m-portlet__head-text" style="font-size:15px !important;">
                                                            <?=$module_data->module_name;?>
                                                        </h3>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mt-3 text-right">
                                                    <form style="display: inline-flex;width: 45%;" method="get">
                                                        <input type="hidden" name="module_id" value="<?=$module_id;?>">
                                                        <input type='text' class="form-control" id="m_daterangepicker_1" name="daterange" value="<?=(isset($daterange) ? $daterange : '');?>" readonly placeholder="Select date range" style="background-color: #D3D3D3;color: #000;" />
                                                        <input type="hidden" id="start_date" name="start_date" value="">
                                                        <input type="hidden" id="end_date" name="end_date" value="">
                                                        <input type="submit" class="btn btn-secondary m-btn" style="font-weight: 500;background-color: #D3D3D3;color: #000;margin-left: 10px;" name="Apply" value="Apply">
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="m-portlet__head-tools">
                                            </div>
                                        </div>
                                        <div class="m-portlet__body  m-portlet__body--no-padding">
                                            <div class="row m-row--no-padding m-row--col-separator-xl " style="padding-left: 10px;padding-right: 10px;">
                                                <?php if(!empty($kpiList)) : ?>
                                                <?php foreach ($kpiList as $key => $row) : ?>
                                                <?php
                                                $dataCount = 0;
                                                    if($row->label_id == 5){
                                                        $dataCount = !empty($kpiData['compilation']) ? $kpiData['compilation'] : 0;
                                                    }if($row->label_id == 1){
                                                        $dataCount = !empty($kpiData['total_meeting_schedule']) ? $kpiData['total_meeting_schedule'] : 0;
                                                    }if($row->label_id == 2){
                                                        $dataCount = !empty($kpiData['total_meeting_done']) ? $kpiData['total_meeting_done'] : 0;
                                                    }if($row->label_id == 6){
                                                        $dataCount = !empty($kpiData['total_meeting_done']) ? $kpiData['total_meeting_done'] : 0;
                                                    }if($row->label_id == 3){
                                                        $dataCount = !empty($kpiData['total_group_involved']) ? $kpiData['total_group_involved'] : 0;
                                                    }if($row->label_id == 4){
                                                        $dataCount = !empty($kpiData['total_users_involved']) ? $kpiData['total_users_involved'] : 0;
                                                    }
                                                ?>
                                                <div class="col-md-12 col-lg-6 col-xl-2 box_element">
                                                    <div class="m-widget24">
                                                        <div class="m-widget24__item">
                                                            <h4 class="m-widget24__title" style="font-size: 13px !important;margin-left: 0;" >
                                                                <a href="javascript:void();" class="m-widget24__title" style="font-size:13px;" >
                                                                    <?=ucfirst($row->label_disp_name);?>
                                                                </a>
                                                            </h4>
                                                            <br>
                                                            <span class="m-widget24__stats m--font-info">
                                                                <a href="javascript:void(0);" class="m-widget24__stats m--font-info" >
                                                                    <?=$dataCount;?>
                                                                </a>
                                                            </span>
                                                            <div class="m--space-10"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                            <?php if(!empty($graphList)) : ?>
                                            <div class="row m-row--no-padding ">
                                            <?php foreach ($graphList as $key => $row) : ?>
                                                <div class="col-md-6 col-lg-6 col-xl-6 graphBox">
                                                    <div class="m-portlet box_portlet" style="margin-top: 16px;padding-bottom: 20px;">
                                                        <div class="m-portlet__head">
                                                            <div class="m-portlet__head-caption" >
                                                                <div class="m-portlet__head-title">
                                                                    <h3 class="m-portlet__head-text">
                                                                        <?=$row->label_disp_name;?>
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="m-portlet__body  m-portlet__body--no-padding">
                                                            <div class="row m-row--no-padding m-row--col-separator-xl ">
                                                                <p id="error_<?=$key + 1;?>" style="display:none;color: red;width: 100%;">No Data Found!</p>
                                                                <canvas id="graphids_<?=$key + 1;?>" width="600px" height="350px"></canvas>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
            <?php }else{ ?>
            <div class="AuditView">
                <div class="col-md-12 row"> Coming Soon...</div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chart.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/gauge.min.js"></script>
<!-- <script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script> -->
<script>
  (function() {
    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });

  })();
</script>
<script type="text/javascript">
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
    // Chart.defaults.global.legend.labels.usePointStyle = true;
    <?php if(!empty($graphList)) : ?>
        <?php foreach ($graphList as $key => $row) : ?>
            var canvas_ids = "graphids_<?=$key + 1;?>";
            var error_ids = "#error_<?=$key + 1;?>";
            <?php if(!empty($monthGraph) && $row->label_id == 7 ) { ?>
                var dataarray = [];
                var labelarray = [];
                var dataset_arr = [];
                <?php foreach ($monthGraph as $dkey => $d_row) { ?>
                    dataarray.push("<?=$d_row['total_meeting_done'];?>");
                    labelarray.push("<?=$d_row['month_list'];?>");
                <?php } ?>
                var data_obj = {
                    label : 'Meeting Done',
                    backgroundColor: '#009933',
                    borderColor: '#009933',
                    borderWidth: 1,
                    data : dataarray,
                    fill: false
                };
                dataset_arr.push(data_obj);
                new Chart(document.getElementById(canvas_ids), {
                    type: 'line',
                    data: {
                        labels: labelarray,
                        datasets: dataset_arr,
                    },
                    options: {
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
            <?php }else if(!empty($monthCompilation) && $row->label_id == 8 ){?>
                var dataarray = [];
                var labelarray = [];
                var dataset_arr = [];
                <?php foreach ($monthCompilation as $dkey => $d_row) { ?>
                    dataarray.push("<?=$d_row['compilation'];?>");
                    labelarray.push("<?=$d_row['month_list'];?>");
                <?php } ?>
                var data_obj = {
                    label : 'Compliance %',
                    backgroundColor: '#ff0066',
                    borderColor: '#ff0066',
                    borderWidth: 1,
                    data : dataarray,
                    fill: false
                };
                dataset_arr.push(data_obj);
                new Chart(document.getElementById(canvas_ids), {
                    type: 'line',
                    data: {
                        labels: labelarray,
                        datasets: dataset_arr,
                    }
                });
            <?php }else{ ?>
                $(error_ids).show();
                // $('#'+canvas_ids).remove();
            <?php } ?>
        <?php endforeach; ?>
    <?php endif; ?>

</script>
