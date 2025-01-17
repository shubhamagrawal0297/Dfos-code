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
<div class="row">
    <div class="row col-md-12 m-section__content mt-4 pl-4 ml-4">
        <div class="col-md-10">
            <!-- admin/dashboard/iot?resource_id=2090&view_type=dashboard -->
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
</div>
<div class="m-content" style="display: <?=!empty($dashboard_list) ? 'block;' : 'none;';?>" >
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head row " style="display:inline-flex;" >
                    <div class="col-md-6">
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
                    <div class="col-md-6 text-right pt-4">
                        <span id="datetimeView" class="mt-4" style="background-color:#04d77f; border: 1px solid #04d77f;"><i class="fa fa-calendar" aria-hidden="true"></i> <?=CURRENT_DATETIME;?></span>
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
                                    <label class="high-text" style="background-color:#56BD67;">A<br><?=!empty($graph_list) && !empty($graph_list->availability_total) ? $graph_list->availability_total : 0;?> %</label>
                                    <label class="high-text" style="background-color:#F5A84A;">P<br><?=!empty($graph_list) && !empty($graph_list->parformance_today) ? $graph_list->parformance_today : 0;?> %</label>
                                    <label class="high-text" style="background-color:#EE4642;">Q<br><?=!empty($graph_list) && !empty($graph_list->total_qualilty) ? $graph_list->total_qualilty : 0;?> %</label>
                                </div>
                           <!--      <div class="text-center">
                                    <label class="high-text pl-4 pr-4" style="color: #E0E0E0;">A</label>
                                    <label class="high-text pl-4 pr-4" style="color: #E0E0E0;">P</label>
                                    <label class="high-text pl-4 pr-4" style="color: #E0E0E0;">Q</label>
                                </div> -->
                            </div>
                        </div>
                        <div class="col-md-1 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="mt-1" style="border:2px solid green; background-color: #DBF2D8;" >
                                    <span class="mb-0">Today's</span>
                                    <span>Shot : <?=!empty($graph_list) && !empty($graph_list->today_production) ? $graph_list->today_production : 0;?></span>
                                    <!-- Production (No's) -->
                                </div>
                                <div class="mt-1" style="border:2px solid red; background-color:#F7DFDC;" >
                                    <span class="mb-0">Today's</span>
                                    <span >Rejection (No's) : <?=!empty($graph_list) && !empty($graph_list->today_rejection) ? $graph_list->today_rejection : 0;?></span>
                                </div>
                                <div class="mt-1" style="border:2px solid grey;background-color: #DDDDDD;" >
                                    <span class="mb-0">Today's</span>
                                    <span >Downtime (Min) : 
                                        <?=!empty($graph_list) && !empty($graph_list->total_downtime_mt) ? $graph_list->total_downtime_mt : 0;?></span>
                                        <!-- <?=!empty($graph_list) && !empty($graph_list->today_downtime) ? $graph_list->today_downtime : 0;?></span> -->
                                </div>
                                <div class="mt-1" style="border:2px solid #d4bb5e;background-color: #f4ff9c;" >
                                    <span class="mb-0">Today's</span>
                                    <span >Uptime (Min) : <?=!empty($graph_list) && !empty($graph_list->uptime) ? $graph_list->uptime : 0;?></span>
                                </div>
                                <div class="mt-1" style="border:2px solid #d4bb5e;background-color: #f4ff9c;" >
                                    <span class="mb-0">Plan</span>
                                    <span >Production Time : <?=!empty($graph_list) && !empty($graph_list->plan_production_time) ? $graph_list->plan_production_time : 0;?></span>
                                </div>
                                <div class="mt-1" style="border:2px solid #d4bb5e;background-color: #f4ff9c;" >
                                    <span class="mb-0">Plan</span>
                                    <span >Production (Nos) : <?=!empty($graph_list) && !empty($graph_list->plan_production_nos) ? $graph_list->plan_production_nos : 0;?></span>
                                </div>
                                <div class="mt-1" style="border:2px solid #d4bb5e;background-color: #f4ff9c;" >
                                    <span class="mb-0">Actual</span>
                                    <span >Production (Nos): <?=!empty($graph_list) && !empty($graph_list->actual_productionn_count) ? $graph_list->actual_productionn_count : 0;?></span>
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
                        <div class="col-md-5 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="box_element"><canvas id="daily_analysis" width="300px" height="160px"></canvas></div>
                                <div class="text-right pr-4">
                                    <label style="color: #6a6666;">Hourly Downtime Trend (Current Day)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row col-md-12 pl-1 pr-1 mt-2">
                        <div class="col-md-4 pl-1 pr-1">
                            <div class="graph_box text-center">
                                <div class="box_element"><canvas id="hourlyoeeTrend" width="300px" height="200px"></canvas></div>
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
                                <div class="box_element"><canvas id="rejection_daily_analysis" width="300px" height="180px"></canvas></div>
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
                                <div class="box_element" style="width:95% !important;" ><canvas id="production_analysis" width="600px" height="200px"></canvas></div>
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
    $("#resource_id").on("change", function(){
        var resource_id = $(this).val();
        if(resource_id){
            var url = site_url+"admin/dashboard/things_connect?module_id="+"<?=$module_id;?>"+"&resource_id="+resource_id+"&dashboard=performance";
            window.location.replace(url);

            // location.reload(url);
            // window.location(url);

            // alert(url);
        }
    });
    $(document).ready(function(){
        <?php if(!empty($dashboard_list)) : ?>
            // getdowntimeWeekly();
            // getdowntimedaily();
        <?php endif; ?>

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
        });
    });


    function fnBarChart(data_ar,htmlid,is_update=null){
        var graphdata = JSON.parse(data_ar);

        var bar_data = [];
        var line_data = [];
        var chart_labels = [];
        var dataset_array = [];
    }



    var gauge_val = parseFloat('<?=!empty($graph_list) && !empty($graph_list->oee_total) ? $graph_list->oee_total : 0;?>'); 
    var oee_max = parseFloat('<?=!empty($graph_list) && !empty($graph_list->oee_max) ? $graph_list->oee_max : 0;?>'); 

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

        // staticLabels: {
        //     font: "12px sans-serif",  // Specifies font
        //     labels: [0, gauge_val, oee_max],  // Print labels at these values
        //     color: "#000000",  // Optional: Label text color
        //     fractionDigits: 0.00  // Optional: Numerical precision. 0=round off.
        // },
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
    gauge.set(gauge_val);


    <?php if(!empty($graph_list) && !empty($graph_list->weekly_graph)) : ?>
        var data_count = [];
        var data_percentage = [];
        var labels = [];
        var dataset_arr = [];
        <?php foreach ($graph_list->weekly_graph as $gkey => $gvalue): ?>
            labels.push("<?=(date('d',strtotime($gvalue->date_year)));?>");
            data_count.push("<?=$gvalue->downtime;?>");
            data_percentage.push("<?=$gvalue->downtime_parcentage;?>");
        <?php endforeach ?>
        var data_array = {
            label : "Downtime percentage",
            type: "line",
            borderColor: "#000000",
            data: data_percentage,
            yAxisID: "y2",
            fill: false
        };
        dataset_arr.push(data_array);
        var data_array = {
            label : "Downtime in minutes",
            type: "bar",
            backgroundColor: "#64B7EB",
            data: data_count,
            yAxisID: "y1",
        };
        dataset_arr.push(data_array);
        new Chart(document.getElementById("week_analysis"), {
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
    <?php else : ?>
    <?php endif;?>

    <?php if(!empty($graph_list) && !empty($graph_list->daily_graph)) : ?>
        var data_count = [];
        var data_percentage = [];
        var labels = [];
        var dataset_arr = [];
        <?php foreach ($graph_list->daily_graph as $gkey => $gvalue): ?>
            labels.push("<?=$gvalue->shift_hour;?>");
            data_count.push("<?=$gvalue->downtime;?>");
            data_percentage.push("<?=$gvalue->downtime_parcentage;?>");
        <?php endforeach ?>
        var data_array = {
            label : "Downtime percentage",
            type: "line",
            borderColor: "#000000",
            data: data_percentage,
            fill: false,
            yAxisID: "y2"
        };
        dataset_arr.push(data_array);

        var data_array = {
            label : "Downtime in minutes",
            type: "bar",
            backgroundColor: "#64B7EB",
            data: data_count,
            yAxisID: "y1"
        };
        dataset_arr.push(data_array);
        // console.log(dataset_arr);
        new Chart(document.getElementById("daily_analysis"), {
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

    // mixed graph script rejection Weekly analysis
    <?php if(!empty($graph_list) && !empty($graph_list->rejection_data)) : ?>
        var data_count = [];
        var data_percentage = [];
        var labels = [];
        var dataset_arr = [];
        <?php foreach ($graph_list->rejection_data as $gkey => $gvalue): ?>
            labels.push("<?=$gvalue->date_year;?>");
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
        
        new Chart(document.getElementById("rejection_week_analysis"), {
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

    // hourly uptime trend Graph
    <?php if(!empty($graph_list) && !empty($graph_list->shift_wise_prod)) : ?>
        var data_count = [];
        var planned_production = [];
        var labels = [];
        var dataset_arr = [];
        <?php foreach ($graph_list->shift_wise_prod as $gkey => $gvalue): ?>
            labels.push("<?=$gvalue->date_year;?>");
            data_count.push("<?=$gvalue->shift_prod_sum;?>");
            planned_production.push("<?=$gvalue->planned_production;?>");
        <?php endforeach ?>
        var data_array = {
            label : "Total Planned Production",
            type: "line",
            borderColor: "#000000",
            data: planned_production,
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
        new Chart(document.getElementById("hourlyuptimeTrend"), {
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
        // var data_array = {
        //     label : "Rejection %",
        //     type: "line",
        //     borderColor: "#000000",
        //     data: data_percentage,
        //     fill: false,
        //     yAxisID: "y2"
        // };
        // dataset_arr.push(data_array);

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