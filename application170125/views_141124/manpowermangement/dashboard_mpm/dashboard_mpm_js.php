<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>
<script type="text/javascript">
  $('#plantIdDashboard').select2({
    placeholder:"Select Plant"
  });  
  $('#departmentList').select2({
    placeholder:"Select Area"
  });
  $('#locationIdDashboard').select2({
    placeholder:"Select Resource"
  });
  $('#filter_date').datepicker();
  $("#departmentList").on("change",function(e){
    e.preventDefault();
    var department_id = $(this).val();
    getLocationListDashboard(department_id);
  });
  function getLocationListDashboard(department_id)
  {
    $.ajax({
        url : site_url+"admin/settings/infra/infraSettings/LocationController/locationListFromDepartment",
        type : 'GET',
        data : {department_id:department_id},
        cache: false,
        timeout: 20000,
        success : function(data) { 
          $('#locationIdDashboard').find('option').remove();
          $('#locationIdDashboard').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
            if(data && data !='' && data !='false'){
             var data = JSON.parse(data);
             $.each(data, function(key, value) {   
                  $('#locationIdDashboard').append($("<option></option>")
                                 .attr("value",value.location_id)
                                 .text(value.location_name)); 
             });
            }
        },
        error : function(request,error)
        {
            $("#loading_ajax").hide();
            return;
        }
    });

    return false;
  }

  function ajaxCall(data)
  {
    var data;
    $.ajax({
      url : site_url+"admin/manpower/DashboardMpmController/dashboard_mpm_filter",
      type : 'GET',
      data : data,
      cache: false,
      async:false,
      timeout: 20000,
      beforeSend:function(){
        $("#loading_ajax").show();
      },
      success : function(data_res) {
        data = JSON.parse(data_res);
        $("#loading_ajax").hide();
      }
    });
    return data;
  }
</script>

<script type="text/javascript">

  function consolidateattendance_chart(jsonData)
  {
    var data = [];
    for (var i = 0; i < jsonData.length; i++) {
       data.push({y:jsonData[i].location_name,a:jsonData[i].total_attendance,b:jsonData[i].total_present});
    }
    
    if(jsonData.length < 2){
       var barSizeRatio = 0.06;
    }else if(jsonData.length > 1){
       var barSizeRatio = 0.2;
    }else{
       var barSizeRatio = 0.3;
    }

    new Morris.Bar({
       element: 'consolidateattendance_chart',
       data: data,
       xkey: 'y',
       ykeys: ['a','b'],
       barSizeRatio: barSizeRatio,
       labels: ['Total Attendance','Total Present'],
       resize: true,
       redraw: true
    });;
  }
</script>

<script type="text/javascript">
  $("#ApplyBtn").on("click",function(e){
    e.preventDefault();
    dashboardFilter("filter");
  });
  $("#shift").on("change",function(e){
    e.preventDefault();
    dashboardFilter("filter");
  });
  function dashboardFilter(typecall)
  {
    var plant_id = $('#plantIdDashboard').find(":selected").val();
    var department_id = $('#departmentList').find(":selected").val();
    var location_id = $('#locationIdDashboard').find(":selected").val();
    var shift = $('#shift').find(":selected").val();

    var date = $('#filter_date').val();

    var data_arg = {date:date,plant_id:plant_id,department_id:department_id,location_id:location_id,shift:shift};
    var data_res = ajaxCall(data_arg);
    $("#consolidateattendance_chart").empty();
    var json_new = JSON.parse(data_res.consolidateattendance_data);
    consolidateattendance_chart(json_new);
  }
</script>