google.charts.load('current', {packages:['corechart']});
//google.charts.setOnLoadCallback();

////Graph0/////////////////////////
google.charts.setOnLoadCallback(ncTrendLocationWise);
function ncTrendLocationWise(monthyear0, loc0, title)
{
    var temp_title = title + ' ' + monthyear0;
    $.ajax({
        url:site_url+"admin/DashboardController/fetch_graph0_data", //data post
        method:"POST",
        data:{monthyear0:monthyear0,loc0:loc0},  //dropdown
        dataType:"JSON",   //data format
        success:function(data)  //if condition
        {
            drawNcVsClosedLocationWise(data, temp_title);
        }
    })
}

function drawNcVsClosedLocationWise(chart_data, chart_main_title)
{
    var jsonData = chart_data;
    var data = new google.visualization.DataTable();
    data.addColumn('string', 'Month');
    data.addColumn('number', 'ncobservation');
	data.addColumn('number', 'ncclosed');

    $.each(jsonData, function(i, jsonData){
        var name = jsonData.name;
        var ncobservation = parseInt($.trim(jsonData.ncobservation));
		var ncclosed = parseInt($.trim(jsonData.ncclosed));
        data.addRows([[name, ncobservation, ncclosed]]);
    });

    var options = {
        //title:chart_main_title,
        hAxis: {
            title: "Month"
        },
        vAxis: {
            title: 'Trend'
        },
        chartArea:{width:'90%',height:'75%'},
		//seriesType: 'bars',
		bar: {groupWidth: "40"},
        legend: { position: "none" },
		vAxis: {
               gridlines: {
                color: 'transparent'
				},
				format: '0',
				minValue: '0'
			}
    };
    var chart = new google.visualization.ColumnChart(document.getElementById('chart-0'));
    chart.draw(data, options);
}

$(document).ready(function(){                 // On load function
    $('#monthyear0,#loc0').change(function(){
       var loc0 =$('#loc0').val(); 
       var monthyear0 =$('#monthyear0').val();
        if(loc0 != '' && monthyear0 != '')
        {
            ncTrendLocationWise(monthyear0, loc0, 'Observation Vs. Closed NCs Location Wise For ');
        }
		/*else{
            alert("Please Select Location & Month !");
        }*/
    });
});
////End of Graph0/////////////////////////

////Graph1/////////////////////////
google.charts.setOnLoadCallback(ChecksheetLocationWise);
function ChecksheetLocationWise(monthyear1, loc1, title)
{
    var temp_title = title + ' ' + monthyear1;
    $.ajax({
        url:site_url+"admin/DashboardController/fetch_graph1_data", //data post
        method:"POST",
        data:{monthyear1:monthyear1,loc1:loc1},  //dropdown
        dataType:"JSON",   //data format
        success:function(data)  //if condition
        {
            drawPlannedvsActualCsLocationWise(data, temp_title);
        }
    })
}

function drawPlannedvsActualCsLocationWise(chart_data, chart_main_title)
{
    var jsonData = chart_data;
    var data = new google.visualization.DataTable();
    data.addColumn('string', 'Checksheets');
    data.addColumn('number', 'Planned');
	data.addColumn('number', 'Actual');

    $.each(jsonData, function(i, jsonData){
        var name = jsonData.name;
        var planned = parseInt($.trim(jsonData.planned));
		var actual = parseInt($.trim(jsonData.actual));
        data.addRows([[name, planned, actual]]);
    });

    var options = {
        //title:chart_main_title,
        hAxis: {
            title: "Checksheets"
        },
        vAxis: {
            title: 'Submission'
        },
        chartArea:{width:'90%',height:'75%'},
		//seriesType: 'bars',
		bar: {groupWidth: "40"},
        legend: { position: "none" },
		vAxis: {
               gridlines: {
                color: 'transparent'
				},
				format: '0',
				minValue: '0'
			}
    };
    var chart = new google.visualization.ColumnChart(document.getElementById('chart-1'));
    chart.draw(data, options);
}

$(document).ready(function(){                 // On load function
    $('#monthyear1,#loc1').change(function(){
       var loc1 =$('#loc1').val(); 
       var monthyear1 =$('#monthyear1').val();
        if(loc1 != '' && monthyear1 != '')
        {
            ChecksheetLocationWise(monthyear1, loc1, 'Planned Vs. Actual CheckSheet Location Wise For ');
        }
		/*else{
            alert("Please Select Location & Month !");
        }*/
    });
});
////End of Graph1/////////////////////////

////Graph2/////////////////////////
google.charts.setOnLoadCallback(ChecksheetUserWise);
function ChecksheetUserWise(monthyear2, user1, title)
{
    var temp_title = title + ' ' + monthyear2;
    $.ajax({
        url:site_url+"admin/DashboardController/fetch_graph2_data",
        method:"POST",
        data:{monthyear2:monthyear2,user1:user1},
        dataType:"JSON",
        success:function(data)
        {
            drawPlannedvsActualCsUserWise(data, temp_title);
        }
    })
}

function drawPlannedvsActualCsUserWise(chart_data, chart_main_title)
{
    var jsonData = chart_data;
    var data = new google.visualization.DataTable();
    data.addColumn('string', 'Checksheets');
    data.addColumn('number', 'Planned');
	data.addColumn('number', 'Actual');

    $.each(jsonData, function(i, jsonData){
        var name = jsonData.name;
        var planned = parseInt($.trim(jsonData.planned));
		var actual = parseInt($.trim(jsonData.actual));
        data.addRows([[name, planned, actual]]);
    });

    var options = {
        //title:chart_main_title,
        hAxis: {
            title: "Checksheets"
        },
        vAxis: {
            title: 'Submission'
        },
        chartArea:{width:'90%',height:'75%'},
		bar: {groupWidth: "40"},
        legend: { position: "none" },
		vAxis: {
               gridlines: {
                color: 'transparent'
				},
				format: '0',
				minValue: '0'
			}
	};
    var chart = new google.visualization.ColumnChart(document.getElementById('chart-2'));
    chart.draw(data, options);
}

$(document).ready(function(){
    $('#monthyear2,#user1').change(function(){
       var user1 =$('#user1').val(); 
       var monthyear2 =$('#monthyear2').val();
        if(user1 != '' && monthyear2 != '')
        {
            ChecksheetUserWise(monthyear2, user1, 'Planned Vs. Actual CheckSheet User Wise For ');
        }
    });
});
////End Of Graph2//////////////////////////

/// Graph3////////////////////////////////
google.charts.setOnLoadCallback(aVpLocationWise);
function aVpLocationWise(monthyear3, loc3, title)
{
    var temp_title = title + ' ' + monthyear3;
    $.ajax({
        url:site_url+"admin/DashboardController/fetch_graph3_data",
        method:"POST",
        data:{monthyear3:monthyear3,loc3:loc3},
        dataType:"JSON",
        success:function(data)
        {
            drawaVpLocationWise(data, temp_title);
        }
    })
}

function drawaVpLocationWise(chart_data, chart_main_title)
{
    var jsonData = chart_data;
	var data = new google.visualization.DataTable();
    data.addColumn('string', 'Location');
    data.addColumn('number', 'count');

    $.each(jsonData, function(i, jsonData){
        var labels = jsonData.labels;
        var values = parseInt($.trim(jsonData.values));
        data.addRows([[labels, values]]);
    });

var options = {
          title: 'Planned Vs. Actual  CheckSheet % Location Wise',
          is3D: true,
        };
    var chart = new google.visualization.PieChart(document.getElementById('chart-3'));
    chart.draw(data, options);
}

$(document).ready(function(){
    $('#monthyear3,#loc3').change(function(){
       var loc3 =$('#loc3').val(); 
       var monthyear3 =$('#monthyear3').val();
        if(loc3 != '' && monthyear3 != '')
        {
            aVpLocationWise(monthyear3, loc3, 'Planned Vs. Actual CheckSheet Location Wise For ');
        }
    });
});
////End Of Graph3/////////////////////////

////Graph4///////////////////////////////
google.charts.setOnLoadCallback(aVpUserWise);
function aVpUserWise(monthyear4, user4, title)
{
    var temp_title = title + ' ' + monthyear4;
    $.ajax({
        url:site_url+"admin/DashboardController/fetch_graph4_data",
        method:"POST",
        data:{monthyear4:monthyear4,user4:user4},
        dataType:"JSON",
        success:function(data)
        {
            drawaVpUserWise(data, temp_title);
        }
    })
}

function drawaVpUserWise(chart_data, chart_main_title)
{
    var jsonData = chart_data;
	var data = new google.visualization.DataTable();
    data.addColumn('string', 'User');
    data.addColumn('number', 'count');

    $.each(jsonData, function(i, jsonData){
        var labels = jsonData.labels;
        var values = parseInt($.trim(jsonData.values));
        data.addRows([[labels, values]]);
    });

var options = {
          title: 'Planned Vs. Actual  CheckSheet % User Wise',
          is3D: false,
		  slices: {  1: {offset: 0.2},
                     2: {offset: 0.3}
          },
        };
    var chart = new google.visualization.PieChart(document.getElementById('chart-4'));
    chart.draw(data, options);
}

$(document).ready(function(){
    $('#monthyear4,#user4').change(function(){
       var loc4 =$('#user4').val(); 
       var monthyear4 =$('#monthyear4').val();
        if(loc4 != '' && monthyear4 != '')
        {
            aVpUserWise(monthyear4, loc4, 'Planned Vs. Actual CheckSheet User Wise For ');
        }
    });
});
////End Of Graph4/////////////////////////

////Graph1 popup///////////////////////////////
google.charts.setOnLoadCallback(graph1PopupChart);
    function graph1PopupChart() {
      var jsonData1 = $.ajax({
		  type: 'GET',
          url: site_url+"admin/DashboardController/dashboard_popup_graph1",
          dataType:"JSON",
          async: false
          }).responseText;
         //alert(jsonData1)
      // Create our data table out of JSON data loaded from server.
	  var jsonData=[{"name":"Planned Vs. Actual","actual":"5","planned":"24"}]
	//  alert(jsonData)
	 // var jsonData=jsonData1
      var data = new google.visualization.DataTable();
	   data.addColumn('string', 'name');
	   data.addColumn('number', 'planned');
	   data.addColumn('number', 'actual');

       $.each(jsonData, function(i, jsonData){
             var name = jsonData.name;
             var planned = parseInt($.trim(jsonData.planned));
		     var actual = parseInt($.trim(jsonData.actual));
             data.addRows([[name, planned, actual]]);
         });
	   
      var options = {
        //title:chart_main_title,
        hAxis: {
            title: ""
        },
        vAxis: {
            title: 'Submission'
        },
        chartArea:{width:'90%',height:'75%'},
		//seriesType: 'bars',
		bar: {groupWidth: "40"},
        legend: { position: "none" },
		vAxis: {
               gridlines: {
                color: 'transparent'
				},
				format: '0',
				minValue: '0'
			}
       };
      // Instantiate and draw our chart, passing in some options.
      var chart = new google.visualization.ColumnChart(document.getElementById('popupgraphdiv1'));
      chart.draw(data, options);
    }

////End Of Graph1 popup/////////////////////////