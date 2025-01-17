<?php $this->load->view("layout/header");?>
<style type="text/css">
    div.m-content{
        padding-left: 24px !important;
        padding-top: 12px !important;
    }
    div.graph_box{
        border: 1px solid #e4e4e4;
        border-radius: 10px;
        height: 100%;
        font-size: 12px;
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
    }
    #gauge{
        /*width: 300px;*/
        text-align: center;
    }
    #gauge-text{
        top: -50px;
        position: relative;
        font-size: 20px;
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
</style>
<!-- <div class="row">
    <div class="row col-md-12 m-section__content mt-4 pl-4 ml-4">
        <div class="col-md-10">
        <?php if(!empty($dashboard_list)) : ?>
        <?php foreach ($dashboard_list as $key => $row) { ?>
            <button type="button" rel="<?=$row->id;?>" style="border-color: <?=$row->dashboard_color;?>; background-color:<?=$row->dashboard_color;?>;" data-id="<?=$row->dashboard_id;?>" class="btn btn-success block_button" id="m_blockui_1_1"><?=$row->dashboard_disp_name;?></button>
        <?php } ?>
        <?php endif; ?>
        </div>
        <div class="col-md-2">
            <div class="form-group pr-4 mr-4" >
                <select class="form-control m-input" id="resource_id" >
                    <option value="">Select Resource</option>
                <?php if(!empty($machine_list)) : ?>
                    <?php foreach ($machine_list as $key => $value) : ?>
                        <option value="<?=$value->location_id;?>" <?=$resource_id == $value->location_id ? 'selected' : '';?> ><?=$value->location_name;?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
                </select>
            </div>
        </div>
    </div>
</div> -->
<div class="m-content" style="display: <?=!empty($dashboard_list) ? 'block;' : 'none;';?>" >
    <?php $this->load->view('layout/audit_header',array("dashboard_list"=>$dashboard_list,"module_id"=>$module_id,"active_dashboard_id"=>4)); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head row " style="display:inline-flex;" >
                    <div class="col-md-7">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title mt-4" style="width:100%;">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text ">
                                    PERFORMANCE DASHBOARD                             
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 pt-4 text-right">
                        <div class="form-group" >
                            <select class="form-control m-input" id="resource_id" >
                                <!-- <option value="">Select Resource</option> -->
                            <?php if(!empty($machine_list)) : ?>
                                <?php foreach ($machine_list as $key => $value) : ?>
                                    <option value="<?=$value->location_id;?>" <?=$resource_id == $value->location_id ? 'selected' : '';?> ><?=$value->location_name;?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 text-right pt-4">
                        <span id="datetimeView" class="mt-4" style="background-color:#04d77f; border: 1px solid #04d77f;"><i class="fa fa-calendar" aria-hidden="true"></i> <?=date('d-m-Y H:i:s',strtotime(CURRENT_DATETIME));?></span>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row col-md-12 pl-1 pr-1">
                        <div class="col-md-3 pl-1 pr-1">
                            <div class="graph_box">
                                <label class="tital-label ml-2 pt-2">OEE</label>
                                <div id="gauge">
                                    <canvas id="gauge-canvas"></canvas>
                                    <div id="gauge-text"></div>
                                </div>
                                <!-- <canvas class="gauge_canvas" id="gauge_chart"></canvas> -->
                                <div class="text-center" style="position: relative;top: -40px;" >
                                    <label class="high-text" style="background-color:#56BD67;">A<br><span id="todayAviala"></span> %</label>
                                    <label class="high-text" style="background-color:#F5A84A;">P<br><span id="todayPerformance"></span> %</label>
                                    <label class="high-text" style="background-color:#EE4642;">Q<br><label id="todayQuality"></label> %</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="mt-1" style="border:2px solid green; background-color: #DBF2D8;" >
                                    <span class="mb-0">Today's</span>
                                    <span>Shot : <span id="shot"></span></span>
                                    <!-- Production (No's) -->
                                </div>
                                <div class="mt-1" style="border:2px solid red; background-color:#F7DFDC;" >
                                    <span class="mb-0">Today's</span>
                                    <span >Rejection (No's) : <span id="todayRejection"></span></span>
                                </div>
                                <div class="mt-1" style="border:2px solid grey;background-color: #DDDDDD;" >
                                    <span class="mb-0">Today's</span>
                                    <span >Downtime (Min) : <span id="todayDowntime"></span></span>
                                </div>
                                <div class="mt-1" style="border:2px solid #d4bb5e;background-color: #f4ff9c;" >
                                    <span class="mb-0">Today's</span>
                                    <span >Uptime (Min) : <span id="todayUptime"></span></span>
                                </div>
                                <div class="mt-1" style="border:2px solid #d4bb5e;background-color: #f4ff9c;" >
                                    <span class="mb-0">Plan</span>
                                    <span >Production Time : <span id="planProductionTime"></span></span>
                                </div>
                                <div class="mt-1" style="border:2px solid #d4bb5e;background-color: #f4ff9c;" >
                                    <span class="mb-0">Plan</span>
                                    <span >Production (Nos) : <span id="planProductionNos"></span></span>
                                </div>
                                <div class="mt-1" style="border:2px solid #d4bb5e;background-color: #f4ff9c;" >
                                    <span class="mb-0">Actual</span>
                                    <span >Production (Nos): <span id="planProductionAct"></span></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="box_element"><canvas id="week_analysis" width="300px" height="260px"></canvas></div>
                                <div class="text-right pr-4">
                                    <label style="color: #6a6666;">Day Wise Downtime Trend (Last 7 Days)</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="box_element"><canvas id="downtime_houly" width="300px" height="160px"></canvas></div>
                                <div class="text-right pr-4">
                                    <label style="color: #6a6666;">Hourly Downtime Trend (Current Day)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row col-md-12 pl-1 pr-1 mt-2">
                        <div class="col-md-4 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="box_element"><canvas id="oee_hourly" width="300px" height="200px"></canvas></div>
                                <div class="text-right pr-4">
                                    <label style="color: #6a6666;">Hourly OEE Trend (Current Day)</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="box_element"><canvas id="rejection_week_analysis" width="300px" height="260px"></canvas></div>
                                <div class="text-right pr-4">
                                    <label style="color: #6a6666;">Day Wise Rejection Trend (Last 7 Days)</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="box_element"><canvas id="rejection_hourly" width="300px" height="180px"></canvas></div>
                                <div class="text-right pr-4">
                                    <label style="color: #6a6666;">Hourly Rejection Trend (Current Day)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row col-md-12 pl-1 pr-1 mt-2">
                        <div class="col-md-6 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="box_element"><canvas id="hourlyuptimeTrend" width="600px" height="260px"></canvas></div>
                                <div class="text-right pr-4">
                                    <label style="color: #6a6666;">Day Wise Production Trend (Last 7 Days)</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="box_element" style="width:95% !important;" ><canvas id="production_hourly" width="600px" height="200px"></canvas></div>
                                <div class="text-right pr-4">
                                    <label style="color: #6a6666;">Hourly Production Trend (Current Day)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row col-md-12 data_list">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/externaljscss/chart/Chart.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/gauge.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>

<script type="text/javascript">
    $("#resource_id").select2({placeholder:'Select Resource'});
    $("#resource_id").on("change", function(){
        var resource_id = $(this).val();
        if(resource_id){
            var url = site_url+"admin/dashboard/things_connect?module_id="+"<?=$module_id;?>"+"&resource_id="+resource_id+"&dashboard=performance";
            window.location.replace(url);
        }
    });
    $(document).ready(function(){
        var location_id = "<?=$resource_id ?? 0;?>";
        if(location_id > 0){
            houly_chart_list(location_id);
            daily_chart_list(location_id);
        }else{
            alert("No resource Mapped with this module!");
        }
        $(".block_button").on("click", function (){
            var id = $(this).attr('rel');
            var dashboard_id = $(this).data('id');
            var audit_module_id = "<?=$audit_module_id;?>";
            var module_id = "<?=$module_id;?>";
            var resource_id = $("#resource_id").find("option:selected").val();
            if(dashboard_id == 5){
                var url = site_url+"admin/dashboard/iot?resource_id="+resource_id+"&view_type=dashboard&module_id="+audit_module_id;
                window.open(url, '_blank');
            }
            if(dashboard_id == 4){
                var url = site_url+"admin/dashboard/things_connect?module_id="+module_id+"&dashboard=performance";
                // alert(url);
                window.open(url,'_self');
            }
            if(dashboard_id == 1){
                var url = site_url+"admin/dashboard/things_connect/shop/dashboard?module_id="+module_id;
                window.open(url,'_self');
            }
            if(dashboard_id == 6){
                var url = site_url+"admin/things_connect/textile/dashboard?module_id="+module_id;
                window.open(url,'_self');
            }
            if(dashboard_id == 7){
                var url = site_url+"admin/things_connect/tax/performance/dashboard?module_id="+module_id;
                window.open(url,'_self');
            }
        });
    });
    function houly_chart_list(location_id){
        if(!location_id){
            return false;
        }
        $.ajax({
            type: "POST",
            url: site_url+"/admin/computervision/ThingsConnectController/hourlyChartList",
            data: {location_id:location_id},
            success:function(response){
                var chartList = JSON.parse(response);
                if(chartList == false){
                    return false;
                }
                var downtime_array = chartList.hourl_downtime;
                var rejection_array = chartList.hourl_rejection;
                var production_array = chartList.hourl_production;
                var oee_array = chartList.hourl_oee;
                var today_shot = chartList.today_shot;
                var today_rejection = chartList.today_rejection;
                var today_downtime = chartList.today_downtime;
                var today_uptime = chartList.today_uptime;
                var today_production_time = chartList.today_production_time;
                var today_production_nos = chartList.today_production_nos;
                var today_actual_prod = chartList.today_actual_prod;
                var today_availability = chartList.today_availability;
                var today_parformance = chartList.today_parformance;
                var today_quality = chartList.today_quality;
                var today_oee = chartList.today_oee;
                var oee_max = chartList.oee_max;
                $("#shot").text(today_shot);
                $("#todayRejection").text(today_rejection);
                $("#todayDowntime").text(today_downtime);
                $("#todayUptime").text(today_uptime);
                $("#planProductionTime").text(today_production_time);
                $("#planProductionNos").text(today_production_nos);
                $("#planProductionAct").text(today_actual_prod);
                $("#todayAviala").text(today_availability);
                $("#todayPerformance").text(today_parformance);
                $("#todayQuality").text(today_quality);
                // downtime ternd
                if(downtime_array.length > 0){
                    var downtime_count = [];
                    var downtime_percentage = [];
                    var downtime_hour = [];
                    var downtime_data = [];
                    for (let x in downtime_array) {
                        downtime_count.push(downtime_array[x].downtime);
                        downtime_percentage.push(downtime_array[x].downtime_parcentage);
                        downtime_hour.push(downtime_array[x].shift_hour);
                    }
                    var data_array = {
                        label : "Downtime percentage",
                        type: "line",
                        borderColor: "#000000",
                        data: downtime_percentage,
                        fill: false,
                        yAxisID: "y2"
                    };
                    downtime_data.push(data_array);

                    var data_array = {
                        label : "Downtime in minutes",
                        type: "bar",
                        backgroundColor: "#64B7EB",
                        data: downtime_count,
                        yAxisID: "y1"
                    };
                    downtime_data.push(data_array);
                    new Chart(document.getElementById("downtime_houly"), {
                        type: 'bar',
                        data: {
                            labels: downtime_hour,
                            datasets: downtime_data
                        },
                        options: {
                            plugins: {
                                labels: false
                            },
                            title: {
                                display: false,
                                text: 'Hourly Downtime Trend (Current Day)'
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        color: "rgba(0, 0, 0, 0)",
                                    }
                                }],
                                yAxes: [{
                                    gridLines: {
                                        display:false
                                    },   
                                    id: 'y1',
                                    type: 'linear',
                                    position: 'left',
                                    ticks: {
                                    },
                                }, {
                                    gridLines: {
                                        display:false
                                    },
                                    id: 'y2',
                                    type: 'linear',
                                    position: 'right',
                                    ticks: {
                                    },
                                }]
                            },
                            legend: { display: true,position: 'bottom', }
                        }
                    });
                }

                //rejection trend
                if(rejection_array.length > 0){
                    var rejection_count = [];
                    var rejection_percentage = [];
                    var rejection_hour = [];
                    var rejection_data = [];
                    for (let x in rejection_array) {
                        rejection_count.push(rejection_array[x].rejection_qty);
                        rejection_percentage.push(rejection_array[x].rejection_parcentage);
                        rejection_hour.push(rejection_array[x].shift_hour);
                    }
                    var data_array = {
                        label : "Rejection %",
                        type: "line",
                        borderColor: "#000000",
                        data: rejection_percentage,
                        fill: false,
                        yAxisID: "y2"
                    };
                    rejection_data.push(data_array);

                    var data_array = {
                        label : "Reject Quantity",
                        type: "bar",
                        backgroundColor: "#64B7EB",
                        data: rejection_count,
                        yAxisID: "y1"
                    };
                    rejection_data.push(data_array);
                    new Chart(document.getElementById("rejection_hourly"), {
                        type: 'bar',
                        data: {
                            labels: rejection_hour,
                            datasets: rejection_data
                        },
                        options: {
                            plugins: {
                                labels: false
                            },
                            title: {
                                display: false,
                                text: 'Hourly Rejection Trend (Current Day)'
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        color: "rgba(0, 0, 0, 0)",
                                    }
                                }],
                                yAxes: [{
                                    gridLines: {
                                        display:false
                                    },   
                                    id: 'y1',
                                    type: 'linear',
                                    position: 'left',
                                    ticks: {},
                                }, {
                                    gridLines: {
                                        display:false
                                    },
                                    id: 'y2',
                                    type: 'linear',
                                    position: 'right',
                                    ticks: {},
                                }]
                            },
                            legend: { display: true,position: 'bottom', }
                        }
                    });
                } 

                // production trend
                if(production_array.length > 0){
                    var production_count = [];
                    var actul_prouction = [];
                    var production_hour = [];
                    var production_data = [];
                    for (let x in production_array) {
                        production_count.push(production_array[x].plan_production);
                        actul_prouction.push(production_array[x].actual_production);
                        production_hour.push(production_array[x].shift_hour);
                    }
                    var data_array = {
                        label : "Planned Production",
                        type: "line",
                        borderColor: "#000000",
                        data: production_count,
                        fill: false,
                    };
                    production_data.push(data_array);

                    var data_array = {
                        label : "Actual Production",
                        type: "bar",
                        backgroundColor: "#64B7EB",
                        data: actul_prouction,
                    };
                    production_data.push(data_array);
                    new Chart(document.getElementById("production_hourly"), {
                        type: 'bar',
                        data: {
                            labels: production_hour,
                            datasets: production_data
                        },
                        options: {
                            plugins: {
                                labels: false
                            },
                            title: {
                                display: false,
                                text: 'Hourly Production Trend (Current Day)'
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        display:false
                                    }
                                }],
                                yAxes: [{
                                    gridLines: {
                                        display:false
                                    },
                                }]
                            },
                            legend: { display: true,position: 'bottom', }
                        }
                    });
                }

                // oee trend
                if(oee_array.length > 0){
                    var oee_count = [];
                    var oee_hour = [];
                    var oee_data = [];
                    for (let x in oee_array) {
                        oee_count.push(oee_array[x].oee_trend_data);
                        oee_hour.push(oee_array[x].shift_hour);
                    }
                    var data_array = {
                        label : "OEE",
                        type: "bar",
                        backgroundColor: "#64B7EB",
                        data: oee_count,
                        yAxisID: "y1"
                    };
                    oee_data.push(data_array);
                    new Chart(document.getElementById("oee_hourly"), {
                        type: 'bar',
                        data: {
                            labels: oee_hour,
                            datasets: oee_data
                        },
                        options: {
                            plugins: {
                                labels: false
                            },
                            title: {
                                display: false,
                                text: 'Hourly OEE Trend (Current Day)'
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        color: "rgba(0, 0, 0, 0)",
                                    }
                                }],
                                yAxes: [{
                                    gridLines: {
                                        display:false
                                    },   
                                    id: 'y1',
                                    type: 'linear',
                                    position: 'left',
                                    
                                }]
                            },
                            legend: { display: true,position: 'bottom', }
                        }
                    });
                }
                if(today_oee > 0){
                    var CustomTextRenderer = function(el){
                        this.el = el;
                        this.render = function(gauge){
                            this.el.innerHTML = gauge.displayedValue.toPrecision(4);
                        }
                    }

                    var opts = {
                        angle: 0.01, // The span of the gauge arc
                        lineWidth: 0.29, // The line thickness
                        radiusScale: 1, // Relative radius
                        pointer: {
                            length: 0, // // Relative to gauge radius
                            strokeWidth: 0, // The thickness
                            color: '#000000' // Fill color
                        },
                        decimals: 2,
                        limitMax: false,     // If false, max value increases automatically if value > maxValue
                        limitMin: false,     // If true, the min value of the gauge will be fixed
                        colorStart: '#FCE8CC',   // Colors
                        colorStop: '#FCE8CC',    // just experiment with them
                        strokeColor: '#E0E0E0',  // to see which ones work best for you
                        generateGradient: true,
                        highDpiSupport: true,     // High resolution support
                    };

                    // inherit TextRenderer through prototype chain
                    CustomTextRenderer.prototype = new TextRenderer();

                    var cs = new CustomTextRenderer(document.getElementById("gauge-text"));
                    var gauge = new Gauge(document.getElementById("gauge-canvas"));
                    // use custom text renderer
                    gauge.setOptions(opts);
                    gauge.setTextField(new CustomTextRenderer(document.getElementById("gauge-text")))
                    // set max gauge value
                    gauge.maxValue = oee_max;
                    // set min gauge value with method
                    // it resets starting state of the gauge
                    gauge.setMinValue(0);
                    gauge.animationSpeed = 33;
                    gauge.set(today_oee);
                }
            }
        });
    }
    function daily_chart_list(location_id){
        $.ajax({
            type: "POST",
            url: site_url+"/admin/computervision/ThingsConnectController/dailyChartList",
            data: {location_id:location_id},
            success:function(response){
                var chartList = JSON.parse(response);
                console.log(chartList);
                var production_array = chartList.production_array;
                var downtime_array = chartList.downtime_array;
                var rejection_array = chartList.rejection_array;
                if(production_array.length > 0){
                    var production_count = [];
                    var actul_prouction = [];
                    var production_date = [];
                    var production_data = [];
                    for (let x in production_array) {
                        production_count.push(production_array[x].plan_production);
                        actul_prouction.push(production_array[x].actual_production);
                        production_date.push(production_array[x].date_year);
                    }
                    // $("#planProductionAct").text(actul_prouction[actul_prouction.length-1]);
                    var data_array = {
                        label : "Planned Production",
                        type: "line",
                        borderColor: "#000000",
                        data: production_count,
                        fill: false,
                    };
                    production_data.push(data_array);

                    var data_array = {
                        label : "Actual Production",
                        type: "bar",
                        backgroundColor: "#64B7EB",
                        data: actul_prouction,
                    };
                    production_data.push(data_array);
                    new Chart(document.getElementById("hourlyuptimeTrend"), {
                        type: 'bar',
                        data: {
                            labels: production_date,
                            datasets: production_data
                        },
                        options: {
                            plugins: {
                                labels: false
                            },
                            title: {
                                display: false,
                                text: 'Day Wise Production Trend (Last 7 Days)'
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        display:false
                                    }
                                }],
                                yAxes: [{
                                    gridLines: {
                                        display:false
                                    },
                                }]   
                            },
                            legend: { display: true,position: 'bottom', }
                        }
                    });
                }
                if(downtime_array.length > 0){
                    var downtime = [];
                    var downtime_per = [];
                    var downtime_date = [];
                    var downtime_data = [];
                    for (let x in downtime_array) {
                        downtime.push(downtime_array[x].downtime);
                        downtime_per.push(downtime_array[x].downtime_parcentage);
                        downtime_date.push(downtime_array[x].date_year);
                    }
                    var data_array = {
                        label : "Downtime percentage",
                        type: "line",
                        borderColor: "#000000",
                        data: downtime_per,
                        yAxisID: "y2",
                        fill: false
                    };
                    downtime_data.push(data_array);
                    var data_array = {
                        label : "Downtime in minutes",
                        type: "bar",
                        backgroundColor: "#64B7EB",
                        data: downtime,
                        yAxisID: "y1",
                    };
                    downtime_data.push(data_array);
                    new Chart(document.getElementById("week_analysis"), {
                        type: 'bar',
                        data: {
                            labels: downtime_date,
                            datasets: downtime_data
                        },
                        options: {
                            plugins: {
                                labels: false
                            },
                            title: {
                                display: false,
                                text: 'Day Wise Downtime Trend (Last 7 Days)'
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        color: "rgba(0, 0, 0, 0)",
                                    }
                                }],
                                yAxes: [{
                                    gridLines: {
                                        display:false
                                    },
                                    id: 'y1',
                                    type: 'linear',
                                    position: 'left',
                                }, {
                                    gridLines: {
                                        display:false
                                    },
                                    id: 'y2',
                                    type: 'linear',
                                    position: 'right',
                                }]
                            },
                            legend: { display: true,position: 'bottom', }
                        }
                    });
                }
                if(rejection_array.length > 0){
                    var rejection_qty = [];
                    var rejection_per = [];
                    var rejection_date = [];
                    var rejection_data = [];
                    for (let x in rejection_array) {
                        rejection_qty.push(rejection_array[x].rejection_qty);
                        rejection_per.push(rejection_array[x].rejection_parcentage);
                        rejection_date.push(rejection_array[x].date_year);
                    }
                    var data_array = {
                        label : "Rejection %",
                        type: "line",
                        borderColor: "#000000",
                        data: rejection_per,
                        fill: false,
                        yAxisID: "y2"
                    };
                    rejection_data.push(data_array);

                    var data_array = {
                        label : "Reject Quantity",
                        type: "bar",
                        backgroundColor: "#64B7EB",
                        data: rejection_qty,
                        yAxisID: "y1"
                    };
                    rejection_data.push(data_array);
        
                    new Chart(document.getElementById("rejection_week_analysis"), {
                        type: 'bar',
                        data: {
                            labels: rejection_date,
                            datasets: rejection_data
                        },
                        options: {
                            plugins: {
                                labels: false
                            },
                            title: {
                                display: false,
                                text: 'Day Wise Rejection Trend (Last 7 Days)'
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        color: "rgba(0, 0, 0, 0)",
                                    }
                                }],
                                yAxes: [{
                                    gridLines: {
                                        display:false
                                    },   
                                    id: 'y1',
                                    type: 'linear',
                                    position: 'left',
                                }, {
                                    gridLines: {
                                        display:false
                                    },
                                    id: 'y2',
                                    type: 'linear',
                                    position: 'right',
                                }]
                            },
                            legend: { display: true,position: 'bottom', }
                        }
                    });
                }
            }
        });
    }

   
        // mixed graph script rejection Daily analysis
    <?php if(!empty($graph_list) && !empty($graph_list->rejection_daily)) : ?>
        var data_count = [];
        var data_percentage = [];
        var labels = [];
        var dataset_arr = [];
        <?php foreach ($graph_list->rejection_daily as $gkey => $gvalue): ?>
            labels.push("<?=$gvalue->shift_hour;?>");
            data_count.push("<?=$gvalue->rejection_qty;?>");
            data_percentage.push("<?=$gvalue->rejection_parcentage;?>");
        <?php endforeach ?>
        var data_array = {
            label : "Rejection %",
            type: "line",
            borderColor: "#000000",
            data: data_percentage,
            fill: false,
            yAxisID: "y2"
        };
        dataset_arr.push(data_array);

        var data_array = {
            label : "Reject Quantity",
            type: "bar",
            backgroundColor: "#64B7EB",
            data: data_count,
            yAxisID: "y1"
        };
        dataset_arr.push(data_array);
        
        new Chart(document.getElementById("rejection_daily_analysis"), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: dataset_arr
            },
            options: {
                plugins: {
                    labels: false
                },
                title: {
                    display: false,
                    text: 'Population growth (millions): Europe & Africa'
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            color: "rgba(0, 0, 0, 0)",
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            display:false
                        },   
                        id: 'y1',
                        type: 'linear',
                        position: 'left',
                        ticks: {
                            // fontColor: "#95c9fb",
                            // fontSize: 14,
                            // beginAtZero: true
                            // min: 160,
                            // max: 180
                        },
                    }, {
                        gridLines: {
                            display:false
                        },
                        id: 'y2',
                        type: 'linear',
                        position: 'right',
                        ticks: {
                            // fontColor: "#ED7D31",
                            // fontSize: 14,
                            // beginAtZero: true
                            // min: 60,
                            // max: 75
                        },
                    }]
                },
                legend: { display: true,position: 'bottom', }
            }
        });
    <?php endif;?>

    // mixed graph script production_analysis Daily analysis
    <?php if(!empty($graph_list) && !empty($graph_list->productive_data)) : ?>
        var data_count = [];
        var planned_prod = [];
        var labels = [];
        var dataset_arr = [];
        <?php foreach ($graph_list->productive_data as $gkey => $gvalue): ?>
            labels.push("<?=$gvalue->shift_hour;?>");
            data_count.push("<?=$gvalue->production_total;?>");
            planned_prod.push("<?=$gvalue->planned_prod;?>");
        <?php endforeach ?>
        var data_array = {
            label : "Planned Production",
            type: "line",
            borderColor: "#000000",
            data: planned_prod,
            fill: false,
            // yAxisID: "y2"
        };
        dataset_arr.push(data_array);

        var data_array = {
            label : "Actual Production",
            type: "bar",
            backgroundColor: "#64B7EB",
            data: data_count,
            // yAxisID: "y1"
        };
        dataset_arr.push(data_array);
        new Chart(document.getElementById("production_analysis"), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: dataset_arr
            },
            options: {
                plugins: {
                    labels: false
                },
                title: {
                    display: false,
                    text: 'Population growth (millions): Europe & Africa'
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            display:false
                            // color: "rgba(0, 0, 0, 0)",
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            display:false
                        },
                    }]   
                    /*yAxes: [{
                        gridLines: {
                            display:false
                        },   
                        id: 'y1',
                        type: 'linear',
                        position: 'left',
                        ticks: {
                            // fontColor: "#95c9fb",
                            // fontSize: 14,
                            // beginAtZero: true
                            // min: 160,
                            // max: 180
                        },
                    },
                    {
                        id: 'y2',
                        type: 'linear',
                        position: 'right',
                        ticks: {
                            // fontColor: "#ED7D31",
                            // fontSize: 14,
                            // beginAtZero: true
                            // min: 60,
                            // max: 75
                        },
                    }
                    ]*/
                },
                legend: { display: true,position: 'bottom', }
            }
        });
    <?php endif;?>

   
    // oee hourly trend Graph
    <?php if(!empty($graph_list) && !empty($graph_list->oee_trend)) : ?>
        var data_count = [];
        var data_percentage = [];
        var labels = [];
        var dataset_arr = [];
        <?php foreach ($graph_list->oee_trend as $gkey => $gvalue): ?>
            labels.push("<?=$gvalue->shift_hour;?>");
            data_count.push("<?=$gvalue->oee_trend_data;?>");
            // data_percentage.push("<?=$gvalue->rejection_parcentage;?>");
        <?php endforeach ?>

        var data_array = {
            label : "OEE",
            type: "bar",
            backgroundColor: "#64B7EB",
            data: data_count,
            yAxisID: "y1"
        };
        dataset_arr.push(data_array);
        new Chart(document.getElementById("hourlyoeeTrend"), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: dataset_arr
            },
            options: {
                plugins: {
                    labels: false
                },
                title: {
                    display: false,
                    text: 'Population growth (millions): Europe & Africa'
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            color: "rgba(0, 0, 0, 0)",
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            display:false
                        },   
                        id: 'y1',
                        type: 'linear',
                        position: 'left',
                        ticks: {
                            // fontColor: "#95c9fb",
                            // fontSize: 14,
                            // beginAtZero: true
                            // min: 160,
                            // max: 180
                        },
                    }
                    // {
                    //     id: 'y2',
                    //     type: 'linear',
                    //     position: 'right',
                    //     ticks: {
                    //         // fontColor: "#ED7D31",
                    //         // fontSize: 14,
                    //         // beginAtZero: true
                    //         // min: 60,
                    //         // max: 75
                    //     },
                    // }
                    ]
                },
                legend: { display: true,position: 'bottom', }
            }
        });
    <?php endif;?>

</script>