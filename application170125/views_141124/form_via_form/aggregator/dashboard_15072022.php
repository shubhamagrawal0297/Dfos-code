<?php 
    $this->load->view("layout/header");
?>
<style type="text/css">
    .btn_dash{
        border: 0px;
    }
    .active_btn_section , .active_btn_filter{
        border: 3px solid #000 !important;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body p-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="m-portlet__body p-0">
                        <div class="row">
                            <div class="col-md-12 row">
                                <?php
                                    foreach($section_btns as $btns){
                                ?>
                                    <div class="col-md-2">
                                        <button class="btn btn-primary btn_dash mb-2 section_btn m-btn m-btn--custom btn-block <?=$section_btn == $btns['key'] ? 'active_btn_section' : '';?>" style="background: <?=$btns['background'];?>" rel="<?=$btns['key'];?>"><?=$btns['value'];?></button>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12 row">
                                <div class="col-md-2">
                                    <button class="btn btn-primary m-btn m-btn--custom mb-2 btn-block btn_dash filter_btn <?=$filter_btn == 'yearly' ? 'active_btn_filter' : '';?>" rel="yearly" style="background: #369095;">Yearly</button>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary m-btn m-btn--custom mb-2 btn-block btn_dash filter_btn <?=$filter_btn == 'monthly' ? 'active_btn_filter' : '';?>" rel="monthly" style="background: #369095;">Monthly</button>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <select class="form-control" id="area_ids" style="width:100%;">
                                        <option value="">All</option>
                                        <?php foreach($areas as $area):?>
                                            <option value="<?=$area->area_id;?>"><?=$area->area_name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary m-btn m-btn--custom btn-block" id="applyFilter">Apply Filter</button>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-4">
                            <div class="col-lg-7 col-xxl-7 intensity_chart_div">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <div id="intensity_chart"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 col-xxl-5 distribution_chart_div">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <div id="distribution_chart"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 col-xxl-5 intensity2_chart_div" style="display:none;">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <div id="intensity2_chart"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-7 col-xxl-7">
                                <div class="card card-custom gutter-b split_chart_div">
                                    <div class="card-body">
                                        <div id="split_chart"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 col-xxl-5 recycling_chart_div">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <div id="recycling_chart"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript" src="<?=site_url();?>assets/externaljscss/apexChart/apexcharts.js"></script>

<script type="text/javascript">
    $("#area_ids").select2();
    $(".section_btn").on('click',function(e){
        $('.section_btn').removeClass('active_btn_section');
        $(this).toggleClass("active_btn_section");
    });
    $(".filter_btn").on('click',function(e){
        $('.filter_btn').removeClass('active_btn_filter');
        $(this).toggleClass("active_btn_filter");
    });
</script>

<script type="text/javascript">

    const primary = '#6993FF';
    var colorArray = ['#FF6633', '#CD00CD', '#809900', '#FFFF99', '#00B3E6', 
      '#E6B333', '#3366E6', '#999966', '#99FF99', '#B34D4D',
      '#80B300', '#FF33FF', '#E6B3B3', '#6680B3'];

    var intensity_chart = '';
    var split_chart = '';
    var distribution_chart = '';
    var recycling_chart = '';
    var intensity_distribution_chart = ''; // 2nd intensity for ghg
    
    $(function() {
        fnIntensityChart('<?=$intensity_data;?>');
        fnSplitChart('<?=$split_data;?>');
        fnDistributionChart('<?=$distribution_data;?>');
        fnRecyclingChart('<?=$recycling_data;?>');
    });
    
    function fnIntensityChart(data_ar,is_update=null){
        
        var graphdata = JSON.parse(data_ar);
        var series_data = graphdata.count_data ?? [];
        var labels = graphdata.labels ?? [];
        var title = graphdata.title ?? '';
        var is_stacked = graphdata.is_stacked ?? false;
        
        if(is_update){
            intensity_chart.updateOptions({
                series:series_data,
                xaxis: {
                    categories: labels,
                },
                chart: {
                    stacked: is_stacked
                },
                yaxis: [
                    {
                        title: {
                            text: title
                        }
                    },
                    {
                        opposite: true
                    }
                ],
            });
            return;
        }
        
        $('#intensity_chart').empty();

        const apexChart = "#intensity_chart";

        var options = {
            series: series_data,
            chart: {
                height: 350,
                type: 'line',
                stacked: is_stacked,
                toolbar:{
                    show:false
                },
            },
            plotOptions: {
              bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
              },
            },
            dataLabels: {
                enabled: true
            },
            stroke: {
                width: [1, 1, 4]
            },
            colors: colorArray,
            xaxis: {
                categories: labels,
            },
            yaxis: [
                {
                    axisTicks: {
                        show: true,
                    },
                    axisBorder: {
                        show: true,
                        color: primary
                    },
                    labels: {
                        style: {
                            colors: [primary]
                        }
                    },
                    title: {
                        text: title,
                        style: {
                            color: primary,
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                {
                    opposite: true,
                }
            ],
            fill: {
              opacity: 1
            },
            tooltip: {
                fixed: {
                    enabled: true,
                    position: 'topLeft', // topRight, topLeft, bottomRight, bottomLeft
                    offsetY: 30,
                    offsetX: 60
                },
            },
            legend: {
                horizontalAlign: 'left',
                offsetX: 40
            }
        };

        intensity_chart = new ApexCharts(document.querySelector(apexChart), options);
        intensity_chart.render();
    }
    function fnSplitChart(data_ar,is_update=null){

        var graphdata = JSON.parse(data_ar);
        var series_data = graphdata.count_data ?? [];
        var labels = graphdata.labels ?? [];
        var title = graphdata.title ?? '';
        var is_stacked = graphdata.is_stacked ?? false;

        if(is_update){
            split_chart.updateOptions({
                series:series_data,
                xaxis: {
                    categories: labels,
                },
                chart: {
                    stacked: is_stacked
                },
                yaxis: [
                    {
                        title: {
                            text: title
                        }
                    },
                    {
                        opposite: true
                    }
                ],
            });
            return;
        }
        
        $('#split_chart').empty();
        const apexChart = "#split_chart";

        var options = {
            series: series_data,
            chart: {
                height: 350,
                type: 'line',
                stacked: is_stacked,
                toolbar:{
                    show:false
                },
            },
            plotOptions: {
              bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
              },
            },
            dataLabels: {
                enabled: true
            },
            stroke: {
                width: [1, 1, 4]
            },
            colors: colorArray,
            xaxis: {
                categories: labels,
            },
            yaxis: [
                {
                    axisTicks: {
                        show: true,
                    },
                    axisBorder: {
                        show: true,
                        color: primary
                    },
                    labels: {
                        style: {
                            colors: [primary]
                        }
                    },
                    title: {
                        text: title,
                        style: {
                            color: primary,
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                {
                    opposite: true
                }
            ],
            fill: {
              opacity: 1
            },
            tooltip: {
                fixed: {
                    enabled: true,
                    position: 'topLeft', // topRight, topLeft, bottomRight, bottomLeft
                    offsetY: 30,
                    offsetX: 60
                },
            },
            legend: {
                horizontalAlign: 'left',
                offsetX: 40
            }
        };
        
        split_chart = new ApexCharts(document.querySelector(apexChart), options);
        split_chart.render();
    }
    function fnDistributionChart(data_ar,is_update=null){

        var graphdata = JSON.parse(data_ar);
        var series_data = graphdata.count_data ?? [];
        var labels = graphdata.labels ?? [];
        var title = graphdata.title ?? '';
        var colors = graphdata.colors ?? [];

        if(is_update){
            distribution_chart.updateOptions({
                series:series_data,
                labels:labels,
                colors:colors,
                title:{
                    text:title
                }
            });
            return;
        }
        
        $('#distribution_chart').empty();
        const apexChart = "#distribution_chart";
        
        var options = {
            series: series_data,
            chart: {
              type: 'donut',
              width: 380,
            },
            labels:labels,
            colors:colors,
            title: {
              text: title
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        distribution_chart = new ApexCharts(document.querySelector(apexChart), options);
        distribution_chart.render();
    }
    function fnRecyclingChart(data_ar,is_update=null){

        var graphdata = JSON.parse(data_ar);
        var series_data = graphdata.count_data ?? [];
        var labels = graphdata.labels ?? [];
        var title = graphdata.title ?? '';
        var colors = graphdata.colors ?? [];

        if(is_update){
            recycling_chart.updateOptions({
                series:series_data,
                labels:labels,
                colors:colors,
                title:{
                    text:title
                }
            });
            return;
        }

        $('#recycling_chart').empty();
        const apexChart = "#recycling_chart";

        var options = {
            series: series_data,
            chart: {
              width: 380,
              type: 'donut',
            },
            labels:labels,
            colors:colors,
            title: {
              text: title
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        recycling_chart = new ApexCharts(document.querySelector(apexChart), options);
        recycling_chart.render();
    }
    function fnIntensity2Chart(data_ar,is_update=null){
        
        var graphdata = JSON.parse(data_ar);
        var series_data = graphdata.count_data ?? [];
        var labels = graphdata.labels ?? [];
        var title = graphdata.title ?? '';
        var is_stacked = graphdata.is_stacked ?? false;
        
        $('#intensity2_chart').empty();

        const apexChart = "#intensity2_chart";

        var options = {
            series: series_data,
            chart: {
                height: 350,
                type: 'line',
                stacked: false,
                toolbar:{
                    show:false
                },
            },
            plotOptions: {
              bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
              },
            },
            dataLabels: {
                enabled: true
            },
            stroke: {
                width: [1, 1, 4]
            },
            colors: colorArray,
            xaxis: {
                categories: labels,
            },
            yaxis: [
                {
                    axisTicks: {
                        show: true,
                    },
                    axisBorder: {
                        show: true,
                        color: primary
                    },
                    labels: {
                        style: {
                            colors: [primary]
                        }
                    },
                    title: {
                        text: title,
                        style: {
                            color: primary,
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                {
                    opposite: true
                }
            ],
            fill: {
              opacity: 1
            },
            tooltip: {
                fixed: {
                    enabled: true,
                    position: 'topLeft', // topRight, topLeft, bottomRight, bottomLeft
                    offsetY: 30,
                    offsetX: 60
                },
            },
            legend: {
                horizontalAlign: 'left',
                offsetX: 40
            }
        };

        intensity_distribution_chart = new ApexCharts(document.querySelector(apexChart), options);
        intensity_distribution_chart.render();
    }

</script>

<script type="text/javascript">
    $(document).on('click', '#applyFilter', function(e){
        e.preventDefault();
        var area_id = $("#area_ids").val();
        var section_btn = $(".active_btn_section").attr('rel');
        var filter_btn = $(".active_btn_filter").attr('rel');
        $.ajax({
            type: 'get',
            url: site_url+"admin/dashboard/aggregator-filter",
            async: true,
            cache: false,
            data : {area_id:area_id,section_btn:section_btn,filter_btn:filter_btn},
            success: function (data){

                $(".intensity_chart_div").show();
                $(".distribution_chart_div").show();
                $(".split_chart_div").show();
                $(".recycling_chart_div").show();

                $(".intensity2_chart_div").hide();
                
                var data_new = JSON.parse(data);

                if(section_btn == 'water' || section_btn == 'energy'){
                    fnIntensityChart(data_new.intensity_data,1);
                    fnDistributionChart(data_new.distribution_data,1);
                    fnSplitChart(data_new.split_data,1);
                    fnRecyclingChart(data_new.recycling_data,1);
                }
                
                if(section_btn == 'ghg'){
                    $(".distribution_chart_div").hide();
                    $(".recycling_chart_div").hide();
                    $(".intensity2_chart_div").show();
                    fnIntensityChart(data_new.intensity_data,1);
                    fnSplitChart(data_new.split_data,1);
                    fnIntensity2Chart(data_new.distribution_data,1);
                }
                
                if(section_btn == 'waste'){
                    $(".intensity_chart_div").hide();
                    $(".distribution_chart_div").hide();
                    $(".intensity2_chart_div").hide();
                    fnSplitChart(data_new.split_data,1);
                    fnRecyclingChart(data_new.recycling_data,1);
                }
                
                if(section_btn == 'training'){
                    $(".distribution_chart_div").hide();
                    $(".recycling_chart_div").hide();
                    $(".split_chart_div").hide();
                    $(".intensity2_chart_div").show();
                    fnIntensityChart(data_new.intensity_data,1);
                    fnIntensity2Chart(data_new.distribution_data,1);
                }
            }
        });
    });
</script>