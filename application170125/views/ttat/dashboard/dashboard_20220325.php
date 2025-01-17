<?php $this->load->view("layout/header"); ?>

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
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: green !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->avgTrip;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">AVERAGE TTAT (HOURS)</a>
                                </div>
                            </div>
                            <div class="col-md-3  mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: orange !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color:white;">
                                       <?=$vehicleDashboard->vehicleMotion;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES IN MOTION</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: green !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleStopped;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES STOPPED</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: green !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleIdle;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES IDLE</a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: green !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleOffline;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES OFFLINE</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: green !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleAtVendor;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES AT VENDOR</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: orange !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color:white;">
                                       <?=$vehicleDashboard->vehicleAtLoading;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES AT LOADING</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: green !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleAtUnLoading;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES AT UNLOADING</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: green !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleAtGate;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES AT GATE</a>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <div class="bg-light-warning px-3 py-3 rounded-xl mr-7 mb-7" style="background-color: green !important;">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2" style="font-size: 30px;color: white;">
                                       <?=$vehicleDashboard->vehicleInTransit;?>
                                    </span>
                                    <a href="#" class="text-warning font-weight-bold" style="color: white !important;font-size: 1rem;">VEHICLES IN TRANSIT</a>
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
                                <div class="col-md-6">
                                    <div class="col-md-12 row px-6 py-8 rounded-xl mb-7" style="border: 2px solid grey;padding: 10px;">
                                        <div class="col-md-6">
                                            <div class="truckStatus">
                                                <?php if($vehicle->ignition): ?>
                                                    <button class="statusClass statusOnline"></button><span>Ignition on</span>
                                                <?php else: ?>
                                                    <button class="statusClass statusOffline"></button><span>Ignition off</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="truckimg">
                                                <img src="<?=site_url();?>assets/image_used/truck.png" width="100">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong><?=$vehicle->name;?></strong></p>
                                            <!-- <p><strong>Status</strong> : {{ $vehicle->ignition ? 'In Transit' : 'Stopped' }}</p> -->
                                            <p><strong>Number of Trips</strong> : <?=$vehicle->truckTripsCount;?> </p>
                                            <p><strong>Current location</strong> : <?=$vehicle->current_location;?>  </p>

                                            <?php
                                                $lastTimestamp = new DateTime($vehicle->lastTimestamp);
                                                $currentTimestamp = new DateTime(date('Y-m-d H:i:s'));
                                                $timediff = $currentTimestamp->diff($lastTimestamp);
                                                $lastimediff = $timediff->format('%H:%I');
                                            ?>

                                            <p><strong>Not moved for</strong> : <?=$lastimediff;?></p>
                                            <p><strong>Average TTAT (Hrs)</strong> : <?=$vehicle->avgTripHr;?> </p>
                                            <!-- <p><a href="" class="btn btn-sm btn-primary">View more</a></p> -->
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

    <!-- <div class="row mt-4">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom gutter-b" style="padding: 10px;">
                <div class="card-body">
                    <div class="card-box">
                        <div class="row">
                            <div class="col-md-4">
                                <label>From Date</label>
                                <div class="input-group date">
                                    <input type="text" class="form-control" value="<?=date('m/d/Y');?>" id="datefilter_fromdate" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>To Date</label>
                                <div class="input-group date">
                                    <input type="text" class="form-control" value="<?=date('m/d/Y');?>" id="datefilter_todate" />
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
                            <?php $this->load->view("ttat/dashboard/triptable"); ?>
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

<script type="text/javascript">
    $('#applyFilter').click(function(e) { 
        e.preventDefault();
        var fromdate = $("#datefilter_fromdate").val();
        var todate = $("#datefilter_todate").val();
        $.ajax({
            type: 'get',
            url: site_url+"/admin/ttat/DashboardTTATController/dashboardTripTableFilter",
            data : {fromdate:fromdate,todate:todate},
            success: function (data){
                $('#sample_1').DataTable().destroy();
                $('#sample_1').find('tbody').empty();
                $('#sample_1').find('tbody').append(data);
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
                }).draw();
            }
        });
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
      getTruckLocation();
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