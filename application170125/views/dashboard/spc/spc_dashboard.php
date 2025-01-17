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
    div.box_element{
        width: 23%;
        margin-top: 5px;
        margin-bottom: 5px;
        margin-left: auto;
        margin-right: auto;
        /*border: 1px solid #c2c2c2;*/
        background-color: #fff !important;
        box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 20%);
        border: 1px solid #ebedf2 !important;
        /*background-color: #36a3f7 !important;*/
    }
    .m-widget24__stats{
        /*color: #FFF;*/
    }
    h4.m-widget24__title{
        /*color: #FFF !important;*/
    }
    .selectTag{
        width: 28%;
        height: 44%;
        background-color: #36a3f7 !important;
        color: #FFF;
    }
    .selectTag > option{
        color: #FFF !important;
    }
    .m-portlet__head{
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
    h4.m-widget24__title{
        margin-top: 10px !important;
        margin-left: 10px !important;
    }
    /*filter style*/
    label.m-radio{
        padding-left: 15px;
    }
    .radio-custom:checked ~ label {
      color: blue;
    }
    .m-radio{
        margin-right: 0px !important;
        border: 1px solid #e2e8f0 !important;
        padding-right: 12px !important;
        border-radius: 8px !important;
        --bg-opacity: 0 !important;
        padding-top: 4px !important;
        padding-bottom: 4px !important;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 10%), 0 1px 2px 0 rgb(0 0 0 / 6%) !important;
        background-color: rgba(255,255,255,var(--bg-opacity)) !important;
        font-weight: 600;
        color: #575962;
    }
    .m-radio-inline{
        text-align: right;
        /*background-color: #edf2f7 !important;*/
        /*padding-top: 5px;
        margin-left: auto;
        display: table;
        margin-right: auto;
        padding-left: 16px;
        padding-right: 16px;
        border-radius: 9px;*/
    }
    /*end filter style*/
    div.filter_box{
        display: flex !important;
        margin-left: 0px;
        margin-right: 0px;
        margin-top: 14px;
    }
</style>
<div class="m-content">
    <!--begin:: Widgets/Stats-->
    <div class="row">
        <div class="col-md-12">
            <!-- style="margin-bottom:0px;background-image: linear-gradient(to right, #fff, #36a3f7" -->
            <div class="m-portlet box_portlet"  style="margin-bottom:0px;background-image: linear-gradient(to right, #fff, <?=(!empty($selectedModule->dashboard_background_color) ? $selectedModule->dashboard_background_color : '#fff')?>);">
                <div class="m-portlet__head ">
                    <div class="row" style="margin-top: 24px;margin-bottom: auto;">
                    <div class="col-md-6">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <h3 class="m-portlet__head-text" style="font-size:16px !important;">
                                   <?=(!empty($selectedModule) ? $selectedModule->module_name.' / ' : 'SPC Dashboard');?> 
                                   SPC Dashboard /
                                   <?=(!empty($locationList) ? $locationList->location_name : '');?>
                                </h3>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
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
    <br><br>
    <div class="m-portlet ">
        <?php if(!empty($analogtagList) && $analogtagList != false) { ?>
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption row filter_box">
                <div class="col-md-4" style="padding-left:0px;display: flex;">
                    <input type="hidden" name="resource_id" id="resource_id" value="<?=$resource_id;?>" >
                    <label for="tagFilter" style="margin-top:6px;" >Select Tag</label>&nbsp;&nbsp;
                    <select class="form-control m-input selectTag" name="tagFilter">
                        <option value="">Select Tag</option>
                        <?php if(!empty($analogtagList)) : ?>
                            <?php foreach ($analogtagList as $key => $row) : ?>
                                <option value="<?=$row->tag_id;?>" <?=(!empty($tag_id) && $tag_id == $row->tag_id ? 'selected' : '');?> ><?=$row->tag_id;?> - <?=$row->tag_type;?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <div class="m-form__group form-group">
                        <div class="m-radio-inline">
                            <label class="m-radio" for="pickup-1" style="color: #36a3f7;" >
                                <input type="radio" id="pickup-1" class="radio-custom input-group-field" checked="checked" name="filterhours" value="today">
                                Today
                                <span style="display:none;" ></span>
                            </label>
                            <label class="m-radio" for="pickup-2">
                                <input type="radio" id="pickup-2" class="radio-custom input-group-field" name="filterhours" value="yesterday">
                                Yesterday
                                <span style="display:none;"></span>
                            </label>
                            <label class="m-radio" for="pickup-3">
                                <input type="radio" id="pickup-3" class="radio-custom input-group-field" name="filterhours" value="3d">
                                3D
                                <span style="display:none;"></span>
                            </label>
                            <label class="m-radio" for="pickup-4">
                                <input type="radio" id="pickup-4" class="radio-custom input-group-field" name="filterhours" value="1w">
                                1W
                                <span style="display:none;"></span>
                            </label>
                            <label class="m-radio" for="pickup-5">
                                <input type="radio" id="pickup-5" class="radio-custom input-group-field" name="filterhours" value="1m">
                                1M
                                <span style="display:none;"></span>
                            </label>
                            <!-- <label class="m-radio" for="pickup-6">
                                <input type="radio" id="pickup-6" class="radio-custom input-group-field" name="filterhours" value="custom">
                                Custom
                                <span style="display:none;"></span>
                            </label> -->
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <input type='text' class="form-control" id="m_daterangepicker_1" name="daterange" value="" readonly placeholder="Select date range" style="background-color: #D3D3D3;color: #000;" />
                    <input type="hidden" id="start_date" name="start_date" value="">
                    <input type="hidden" id="end_date" name="end_date" value="">
                </div>
            </div>
        </div>
        <div class="m-portlet__body  m-portlet__body--no-padding">
            <div class="row m-row--no-padding " style="padding-bottom: 20px;padding-top: 20px;"> 
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                CP
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="cp_val">
                               <?=(isset($spcKpiLabel['cp_value']) ? $spcKpiLabel['cp_value'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title" >
                                CPK-U
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="cpk_u">
                                <?=(isset($spcKpiLabel['cpk_u_value']) ? $spcKpiLabel['cpk_u_value'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                CPK-L
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="cpk_l">
                                <?=(isset($spcKpiLabel['cpk_l_value']) ? $spcKpiLabel['cpk_l_value'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                CPK-A
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="cpk_a">
                                <?=(isset($spcKpiLabel['cpk_a_value']) ? $spcKpiLabel['cpk_a_value'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                Standard Dev.
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="std_dev">
                                <?=(isset($spcKpiLabel['squer_root']) ? $spcKpiLabel['squer_root'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title" >
                                Parameter name-selected
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="pater_name">
                                <?=(!empty($tag_selected) && $tag_selected->tag_type != '' ? $tag_selected->tag_type : '');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                LSL
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="lsl">
                                <?=(isset($spcKpiLabel['lower_limit']) ? $spcKpiLabel['lower_limit'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                USL
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="usl">
                                <?=(isset($spcKpiLabel['upper_limit']) ? $spcKpiLabel['upper_limit'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                Sample Size
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="sample_size">
                                <?=(isset($spcKpiLabel['sample_count']) ? $spcKpiLabel['sample_count'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                Minimum
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="minimum">
                                <?=(isset($spcKpiLabel['tag_min_val']) ? $spcKpiLabel['tag_min_val'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                Maximum
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="maximum">
                                <?=(isset($spcKpiLabel['tag_max_val']) ? $spcKpiLabel['tag_max_val'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
                <div class="box_element">
                    <div class="m-widget24">
                        <div class="m-widget24__item">
                            <h4 class="m-widget24__title">
                                Average
                            </h4>
                            <br><br>
                            <span class="m-widget24__stats m--font-info" id="avg">
                                <?=(isset($spcKpiLabel['tag_avg_val']) ? $spcKpiLabel['tag_avg_val'] : '0');?>
                            </span>
                        </div>
                    </div>
                </div>  
            </div>

        </div>
        <?php }else{ ?>
            <p class="pt-4 pb-4"><strong>No Tags Activated for SPC !</strong></p>
        <?php } ?>
    </div>
    <?php if(!empty($analogtagList) && $analogtagList != false) : ?>
    <div class="m-portlet ">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text" style="font-size:16px !important;">
                        X-Bar Chart
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body" id="canvas_box">
            <!-- <div class="row m-row--no-padding " style="padding-bottom: 20px;padding-top: 20px;">  -->
                <canvas id="line_graph" width="800" height="250"></canvas>
            <!-- </div> -->
        </div>
    </div>
    <?php endif; ?>
    <!--end:: Widgets/Stats--> 
</div>

<?php $this->load->view("layout/footer");?>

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
    window.onload = function () {
        [].forEach.call(document.querySelectorAll(".radio-custom"), function (el) {
            el.addEventListener("click", function () {
                [].forEach.call(document.querySelectorAll(".m-radio"), function(label){
                    label.style.color = "#575962";
                });
                document.querySelector("label[for='" + this.id + "']").style.color = "#36a3f7";
            });
        });
    }
    function printDiv() 
    {
        window.print();
    }
    function getRandomColor() {
        const colorsArray = ["rgba(255, 99, 132, 0.2)","rgba(54, 162, 235, 0.2)","rgba(255, 206, 86, 0.2)","rgba(75, 192, 192, 0.2)","rgba(153, 102, 255, 0.2)","rgba(255, 159, 64, 0.2)"];
        const random = Math.floor(Math.random() * colorsArray.length);
        return colorsArray[random];
    }
    function getRandomBorderColor(back_color){
        var objArray = {"rgba(255, 99, 132, 0.2)":"rgba(255, 99, 132, 1)", "rgba(54, 162, 235, 0.2)":"rgba(54, 162, 235, 1)","rgba(255, 206, 86, 0.2)":"rgba(255, 206, 86, 1)","rgba(75, 192, 192, 0.2)":"rgba(75, 192, 192, 1)","rgba(153, 102, 255, 0.2)":"rgba(153, 102, 255, 1)","rgba(255, 159, 64, 0.2)":"rgba(255, 159, 64, 1)"};
        return objArray[back_color];
    }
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
                var tag_id = $('.selectTag').find(":selected").val();
                functionFilterDashboard(tag_id);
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
    $(".selectTag").on("change", function(){
        var tag_id = $(this).val();
        var daywisefilter = $('input[name="filterhours"]:checked').val();
        // alert(daywisefilter);
        functionFilterDashboard(tag_id,daywisefilter);
    });

    $('input[type=radio][name=filterhours]').change(function() {
        var daywisefilter = $('input[name="filterhours"]:checked').val();
        var tag_id = $('.selectTag').find(":selected").val();
        functionFilterDashboard(tag_id,daywisefilter);
        // filterIOTReport(daywisefilter);
    });

    function functionFilterDashboard(tag_id = 0,daywisefilter = ""){
        var resource_id = $("#resource_id").val();
        var start_date = $("#start_date").val();
        var end_date = $("#end_date").val();
        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/spcReportFilter",
            data:{resource_id:resource_id,tag_id:tag_id,daywisefilter:daywisefilter,start_date:start_date,end_date:end_date},
            global: false,
            success:function(dataRespons)
            {
                $("canvas#line_graph").remove();
                var graphData = JSON.parse(dataRespons);
                // console.log(graphData.x_bar);
                if(typeof graphData.spcKpiLabel !== 'undefined' && graphData.spcKpiLabel != null){
                    $("#cp_val").text(graphData.spcKpiLabel.cp_value)
                    $("#cpk_u").text(graphData.spcKpiLabel.cpk_u_value)
                    $("#cpk_l").text(graphData.spcKpiLabel.cpk_l_value)
                    $("#cpk_a").text(graphData.spcKpiLabel.cpk_a_value)
                    $("#std_dev").text(graphData.spcKpiLabel.squer_root)
                    $("#pater_name").text(graphData.spcKpiLabel.selected_tag)
                    $("#lsl").text(graphData.spcKpiLabel.lower_limit)
                    $("#usl").text(graphData.spcKpiLabel.upper_limit)
                    $("#sample_size").text(graphData.spcKpiLabel.sample_count)
                    $("#minimum").text(graphData.spcKpiLabel.tag_min_val)
                    $("#maximum").text(graphData.spcKpiLabel.tag_max_val)
                    $("#avg").text(graphData.spcKpiLabel.tag_avg_val)
                }
                if(typeof graphData.x_bar !== 'undefined' && graphData.x_bar != null){
                    $("div#canvas_box").append('<canvas id="line_graph" width="800" height="250"></canvas>');
                    // console.log(graphData.x_bar.bar_data);
                    var x_arr = [];
                    var lab_xaxix = [];
                    var data_y = [];
                    var dataset_arr = [];
                    var lables_x = "X-bar";
                    var dataobj=  graphData.x_bar.bar_data;
                    for (let x in dataobj) {
                        data_y.push(dataobj[x].y_axis);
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
                    // console.log(data_obj);
                    dataset_arr.push(data_obj);
                    var lower_limit=  graphData.x_bar.lower_limit;
                    var upper_limit=  graphData.x_bar.upper_limit;
                    var x_bar_avg=  graphData.x_bar.x_bar_avg;
                    var tag_avg=  graphData.x_bar.tag_avg;
                    if(lower_limit){
                        var arrayLength = lab_xaxix.length;
                        var data_y = [];
                        var lables_x = "LSL";
                        for (var i = 0; i < arrayLength; i++) {
                            data_y.push(lower_limit);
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
                    }
                    if(upper_limit){
                        var arrayLength = lab_xaxix.length;
                        var data_y = [];
                        var lables_x = "USL";
                        for (var i = 0; i < arrayLength; i++) {
                            data_y.push(upper_limit);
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
                    }
                    if(tag_avg != ''){
                        var arrayLength = lab_xaxix.length;
                        var data_y = [];
                        var lables_x = "Average";
                        for (var i = 0; i < arrayLength; i++) {
                            data_y.push(tag_avg);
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
                    }
                    new Chart(document.getElementById('line_graph'), {
                        type: 'line',
                        data: {
                            labels: lab_xaxix,
                            datasets: dataset_arr,
                        },
                        options: {
                            title: {
                                display: false,
                                text: 'X-Bar Chart'
                            },
                            plugins: {
                                labels: false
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
                $("#loading_ajax").hide();
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
    }
</script>
<script type="text/javascript">
    <?php if(!empty($x_bar)) : ?>
        <?php if(!empty($x_bar['bar_data'])) : ?>
            var x_arr = [];
            var lab_xaxix = [];
            var data_y = [];
            var dataset_arr = [];
            var lables_x = "X-bar";
            <?php foreach ($x_bar['bar_data'] as $key => $row) : ?>
                data_y.push("<?=$row->y_axis;?>");
                lab_xaxix.push("<?=$row->x_axis;?>");
            <?php endforeach; ?>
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
            <?php if(!empty($x_bar['lower_limit'])) : ?>
                var arrayLength = lab_xaxix.length;
                var data_y = [];
                var lables_x = "LSL";
                for (var i = 0; i < arrayLength; i++) {
                    data_y.push("<?=$x_bar['lower_limit'];?>");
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
            <?php endif;?>
            <?php if(!empty($x_bar['upper_limit'])) : ?>
                var arrayLength = lab_xaxix.length;
                var data_y = [];
                var lables_x = "USL";
                for (var i = 0; i < arrayLength; i++) {
                    data_y.push("<?=$x_bar['upper_limit'];?>");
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
            <?php endif;?>
            <?php if(!empty($x_bar['tag_avg'])) : ?>
                var arrayLength = lab_xaxix.length;
                var data_y = [];
                var lables_x = "Average";
                for (var i = 0; i < arrayLength; i++) {
                    data_y.push("<?=$x_bar['tag_avg'];?>");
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
            <?php endif;?>
            new Chart(document.getElementById('line_graph'), {
                type: 'line',
                data: {
                    labels: lab_xaxix,
                    datasets: dataset_arr,
                },
                options: {
                    title: {
                        display: false,
                        text: 'X-Bar Chart'
                    },
                    plugins: {
                        labels: false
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
        <?php endif; ?>
    <?php endif; ?>
</script>