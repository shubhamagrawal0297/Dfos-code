<div class="m-content">
   <!-- begin::Row -->
    <div class="row">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom gutter-b">
                <div class="card-header">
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
</div>
<script type="text/javascript">
var site_url = "<?=site_url();?>";
</script>
<!--begin::Base Scripts -->
<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
<!--end::Base Scripts -->   
<script src="https://maps.googleapis.com/maps/api/js?key=<?=GOOGLEMAP_API_KEY;?>"></script>
<script>
var map;
var latitude = "<?=$latlong_data->latitude;?>";
var longitude = "<?=$latlong_data->longitude;?>";
loadMaps();
function loadMaps(){
    map = new google.maps.Map(document.getElementById('map'), {
      zoom: 13,
      mapTypeId: google.maps.MapTypeId.HYBRID,
    });
    var infowindow = new google.maps.InfoWindow({
        content: name
    });
  
    var marker = [];

    map.setCenter(new google.maps.LatLng(latitude, longitude));

    var icon = {
      url: site_url+'assets/image_used/truck.png', // url
      scaledSize: new google.maps.Size(50, 50), // scaled size
      origin: new google.maps.Point(0,0), // origin
      anchor: new google.maps.Point(0, 0), // anchor
    };

    marker = new google.maps.Marker({
      position: new google.maps.LatLng(latitude, longitude),
      icon: icon,
      map: map
    });

    marker.addListener("click", () => {
        var content = `Latitude : ${latitude} , Longitude : ${longitude}`;
        infowindow.setContent(content);
        infowindow.open({
          anchor: marker,
          map,
          shouldFocus: false,
        });
    });
}

</script>