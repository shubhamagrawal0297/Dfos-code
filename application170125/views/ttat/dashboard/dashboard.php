<?php 
$user_id = $this->session->userdata("is_user_logged_in") ['USER_ID']; 
$this->load->view("layout/header"); 
?>

<!-- Access dashboad publically -->
<?php if(!$user_id):?>
    <style type="text/css">
        .m-aside-left--fixed .m-body{
            padding-left: 0px !important;
        }
        #m_aside_left{
            display: none;
        }
        .m-grid__item.m-grid__item--fluid.m-grid.m-grid--ver-desktop.m-grid--desktop.m-body{
            padding-top: 0px !important;
        }
        header{
            display: none;
        }
        footer{
            display: none;
        }
    </style>
<?php endif;?>
<!-- end -->

<style type="text/css">
.statusClass{
    border: 0;
    padding: 8px;
    border-radius: 50%;
    vertical-align: middle;
    margin: 5px;
    margin-left: 0;
}
.statusOnline{
    background: green;
}
.statusOffline{
    background: orange;
}
.dash_card{
    background: #00C0F1 !important;
}
</style>

<div class="m-content">
   <!-- begin::Row -->
    <div class="row">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Trucks</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chartWrapper">
                        <div id="map" style="width:100%;height:500px"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end::Row -->

    <!--begin::Row-->
    <div class="row mt-4">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom bg-gray-100 card-stretch gutter-b" style="padding:20px">
                <div class="card-body p-0 position-relative overflow-hidden">
                    <div class="card-spacer">
                        <div class="row">
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color:white;">
                                       <?=$vehicleDashboard->vehicleAtLoading;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES AT LOADING</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleAtUnLoading;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES AT UNLOADING</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleInTransit;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES IN TRANSIT</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleStopped_2hrs;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES STOPPED <span style="font-size:10px;">(MORE THAN 2 HRS)</span></a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->avgTrip;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">AVERAGE TTAT <span style="font-size:10px;">(HOURS)</span></a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->avgTrip_month;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">MTD TTAT <span style="font-size:10px;">(HOURS)</span></a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->avgTrip_year;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">YTD TTAT <span style="font-size:10px;">(HOURS)</span></a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->avgTrip_week;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">WTD TTAT <span style="font-size:10px;">(HOURS)</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->avgTrip_shreeji;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">AVG TIME <?=$destination_label;?> <span style="font-size:10px;">(MTD Hours)</span></a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->avgTrip_hul;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">AVG TIME <?=$source_label;?> <span style="font-size:10px;">(MTD Hours)</span></a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7 dash_card">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->current_stock_value;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">STOCK VALUE</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Row-->

    <!--begin::Row-->
    <div class="row mt-4">
        <div class="col-lg-12 col-xxl-12">
            <!--begin::Mixed Widget 1-->
            <div class="card card-custom bg-gray-100 card-stretch gutter-b" style="padding:20px">
                <!--begin::Body-->
                <div class="card-body p-0 position-relative overflow-hidden">
                    <!--begin::Stats-->
                    <div class="card-spacer">
                        <!--begin::Row-->
                        <div class="row m-0">
                            <?php foreach ($vehicleDashboard->vehicleInfo as $vehicle): ?>
                                <div class="col-md-4 mb-3">
                                    <div class="col-md-12 row px-6 py-8 rounded-xl mb-7" style="border: 2px solid grey;padding: 10px;">
                                        <div class="col-md-5">
                                            <!-- <div class="truckStatus">
                                                <?php if($vehicle->ignition): ?>
                                                    <button class="statusClass statusOnline"></button><span>Ignition on</span>
                                                <?php else: ?>
                                                    <button class="statusClass statusOffline"></button><span>Ignition off</span>
                                                <?php endif; ?>
                                            </div> -->
                                            <div class="truckimg">
                                                <img src="<?=site_url();?>assets/image_used/truck.png" width="75">
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <p><strong><?=$vehicle->name;?></strong></p>
                                            <p><strong>Number of Trips</strong> : <?=$vehicle->truckTripsCount;?> </p>
                                            <p><strong>Current location</strong> : 
                                                <span style="width: 100%;display: flex;"><?=$vehicle->current_location;?></span>  
                                            </p>
                                            <!-- <p><strong>Not moved for</strong> : <?=$vehicle->lastTimediff;?></p> -->
                                            <p><strong>Avg TTAT (Hrs)</strong> : <span><?=$vehicle->avgTripHr;?></span> </p>
                                        </div>
                                    </div>
                                </div>
                           <?php endforeach; ?>

                        </div>
                        <!--end::Row-->
                    </div>
                    <!--end::Stats-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::Mixed Widget 1-->
        </div>
    </div>
    <!--end::Row-->

    <div class="row mt-4">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom gutter-b" style="padding: 10px;">
                <div class="card-body">
                    <div class="card-box">
                        <div class="row">
                            <div class="col-md-4">
                                <label>From Date</label>
                                <div class="input-group date">
                                    <input type="text" class="form-control" value="<?=date('m/d/Y',strtotime($fromdate));?>" id="datefilter_fromdate" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>To Date</label>
                                <div class="input-group date">
                                    <input type="text" class="form-control" value="<?=date('m/d/Y',strtotime($todate));?>" id="datefilter_todate" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Apply</label>
                                <div class="input-group date">
                                    <button type="button" class="btn btn-primary" id="applyFilter">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Truck Trips</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div id="chart_5"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Truck Total Trips</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div id="chart_6"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Truck Kpis</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div id="chart_kpis"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="row mt-4">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">Trips</h3>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table-bordered display nowrap" id="sample_1">
                        <thead>
                            <tr>
                                <th>SR.NO</th>
                                <th>TRUCK</th>
                                <th>DATE</th>
                                <th>HUL OUT</th>
                                <th>SHREEJI IN</th>
                                <th>HUL IN</th>
                                <th>TIME TAKEN</th>
                                <th>REMARKS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php //$this->load->view("ttat/dashboard/triptable"); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> -->

</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $(document).ajaxStop(function () {
        $("#loading_ajax").hide();
    });
    $(document).ajaxStart(function () {
        $("#loading_ajax").show();
    });

    $("#datefilter_fromdate").datepicker({
        autoclose:true
    });
    $("#datefilter_todate").datepicker({
        autoclose:true
    });

    $('#sample_1').DataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });

</script>

<script src="https://maps.googleapis.com/maps/api/js?key=<?=GOOGLEMAP_API_KEY;?>"></script>

<script>
  var map;
  loadMaps();
  
  function loadMaps(){
      map = new google.maps.Map(document.getElementById('map'), {
          zoom: 17.5,
          mapTypeId: google.maps.MapTypeId.HYBRID,
      });
      var infowindow = new google.maps.InfoWindow();
      getTruckLocation();
  }

  var intervalId = window.setInterval(function(){
      //getTruckLocation();
  }, 10000);

  var intervalId = window.setInterval(function(){
      //location.reload();
  }, 60000);

  function getTruckLocation(){
      $("#loading_ajax").hide();
      $.ajax({
          type: 'get',
          url: site_url+"/admin/ttat/DashboardTTATController/map_truck_latlong",
          data : {},
          beforeSend: function(){
              $("#loading_ajax").hide();
          },
          success: function (data){
              var jsonData = $.parseJSON(data);
              showTrucks(jsonData);
          }
      });
  }

  function showTrucks(data){
      
      var marker = [];
      var i;
      
      map.setCenter(new google.maps.LatLng(data[0][1], data[0][2]));

      var icon = {
          url: site_url+'assets/image_used/truck.png', // url
          scaledSize: new google.maps.Size(50, 50), // scaled size
          origin: new google.maps.Point(0,0), // origin
          anchor: new google.maps.Point(0, 0), // anchor
      };


      for (i = 0; i < data.length; i++) {  

          marker = new google.maps.Marker({
              position: new google.maps.LatLng(data[i][1], data[i][2]),
              icon: icon,
              map: map,
              label: {
                  text: data[i][0],
                  color: "black",
                  fontWeight: "normal",
                  fontSize: "12px"
              }
          });

          var infowindow = new google.maps.InfoWindow({
            content: name
          });

          google.maps.event.addListener(marker, 'click', (function(marker, i) {
              return function() {
                infowindow.setContent(data[i][0]);
                infowindow.open(map, marker);
              }
          })(marker, i));
      }
  }
</script>

<script type="text/javascript" src="<?=site_url();?>assets/externaljscss/apexChart/apexcharts.js"></script>

<script type="text/javascript">
    const primary = '#6993FF';
    var colorArray = ['#FF6633', '#CD00CD', '#809900', '#FFFF99', '#00B3E6', 
      '#E6B333', '#3366E6', '#999966', '#99FF99', '#B34D4D',
      '#80B300', '#FF33FF', '#E6B3B3', '#6680B3', '#66991A', 
      '#FF99E6', '#CCFF1A', '#FF1A66', '#E6331A', '#33FFCC',
      '#66994D', '#B366CC', '#4D8000', '#B33300', '#CC80CC', 
      '#66664D', '#991AFF', '#E666FF', '#4DB3FF', '#1AB399',
      '#E666B3', '#33991A', '#CC9999', '#B3B31A', '#00E680', 
      '#4D8066', '#809980', '#E6FF80', '#1AFF33', '#999933',
      '#FF3380', '#CCCC00', '#66E64D', '#4D80CC', '#9900B3', 
      '#E64D66', '#4DB380', '#FF4D4D', '#99E6E6', '#6666FF'];

    truckTripsDateWise('<?=json_encode($trips_graph);?>');
    truckTotalTripsDateWise('<?=json_encode($truck_trips_graph);?>');
    fnTotalTrips('<?=json_encode($vehicleDashboard->total_trips_graph);?>')

    function truckTripsDateWise (graphdata) {

        var jsonData = JSON.parse(graphdata);

        var alldata = [];
        
        for (var i = 0; i < jsonData.length; i++) {
            var optionObj = {
                name:jsonData[i].truck_name,
                type: 'column',
            };
            if(jsonData[i].color_code){
                optionObj.color = jsonData[i].color_code
            }
            var optionAnsArray = [];
            if(jsonData[i].trip_counts && jsonData[i].trip_counts.length){
                for (var j = 0; j < jsonData[i].trip_counts.length; j++) {
                    var frObj = {
                        x : jsonData[i].trip_counts[j].label_name,
                        y : jsonData[i].trip_counts[j].total
                    };
                    optionAnsArray.push(frObj);
                }
                optionObj.data = optionAnsArray;
            }
            alldata.push(optionObj);
        }
        
        $('#chart_5').empty();

        const apexChart = "#chart_5";
        var options = {
            series: alldata,
            chart: {
                height: 400,
                type: 'bar',
                stacked: false,
                toolbar:{
                    show:false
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
                //categories: labels,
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
                        text: "Truck-trips counts",
                        style: {
                            color: primary,
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                }
            ],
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

        var chart = new ApexCharts(document.querySelector(apexChart), options);
        chart.render();
    }

    function truckTotalTripsDateWise (graphdata) {

        var jsonData = JSON.parse(graphdata);

        var trucks = [];
        var truck_trips = [];
        var alldata = [];

        for (var i = 0; i < jsonData.length; i++) {

            trucks.push(jsonData[i].truck_name);

            var optionObj = {
                name:jsonData[i].truck_name,
                type: 'column',
            };
            if(jsonData[i].color_code){
                optionObj.color = jsonData[i].color_code
            }
            var frObj = [{
                x : jsonData[i].truck_name,
                y : jsonData[i].total
            }];
            optionObj.data = frObj;
            alldata.push(optionObj);
        }
        
        $('#chart_6').empty();

        const apexChart = "#chart_6";
        var options = {
            series: alldata,
            chart: {
                height: 400,
                type: 'bar',
                stacked: false,
                toolbar:{
                    show:false
                },
            },
            plotOptions: {
                bar: {
                    columnWidth: '100%'
                }
            },
            dataLabels: {
                enabled: true
            },
            stroke: {
                width: [1, 1, 4]
            },
            colors: colorArray,
            xaxis: {
                categories: trucks,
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
                        text: "Truck-trips counts",
                        style: {
                            color: primary,
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                }
            ],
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

        var chart = new ApexCharts(document.querySelector(apexChart), options);
        chart.render();
    }

    function fnTotalTrips(graphdata){

        var jsonData = JSON.parse(graphdata);

        var alldata = [];
        var kpis = [];

        for (var i = 0; i < jsonData.length; i++) {
            
            kpis.push(jsonData[i].kpi_name);
            
            var optionObj = {
                name:jsonData[i].kpi_name,
                type: 'column',
            };
            var frObj = [{
                x : jsonData[i].kpi_name,
                y : jsonData[i].total
            }];

            optionObj.data = frObj;
            alldata.push(optionObj);
        }
        
        $('#chart_kpis').empty();

        const apexChart = "#chart_kpis";
        var options = {
            series: alldata,
            chart: {
                height: 400,
                type: 'bar',
                stacked: false,
                toolbar:{
                    show:false
                },
            },
            plotOptions: {
                bar: {
                    columnWidth: '100%'
                }
            },
            dataLabels: {
                enabled: true
            },
            stroke: {
                width: [1, 1, 4]
            },
            colors: colorArray,
            xaxis: {
                categories: kpis,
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
                        text: "Total Trips",
                        style: {
                            color: primary,
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                }
            ],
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

        var chart = new ApexCharts(document.querySelector(apexChart), options);
        chart.render();
    }

</script>

<script type="text/javascript">
    $('#applyFilter').click(function(e) {
        e.preventDefault();
        var fromdate = $("#datefilter_fromdate").val();
        var todate = $("#datefilter_todate").val();
        $.ajax({
            type: 'get',
            url: site_url+"/admin/ttat/dashboard/filter",
            data : {fromdate:fromdate,todate:todate},
            success: function (data){
                var data_new = JSON.parse(data);
                truckTripsDateWise(data_new.trips_graph);
                truckTotalTripsDateWise(data_new.truck_trips_graph);
            }
        });
    });
</script>