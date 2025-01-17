function dashboardCheksheetWiseAuditCount()
{
    $.ajax({
        type: 'POST',
        url: site_url+"admin/DashboardController/CheksheetWiseAuditCount",
        data:{},
        success: function (data1)
        {
            jsonData = $.parseJSON(data1);
            
            var barPercentage = 0.4;
            if(jsonData.length < 3){
                var barPercentage = 0.1;
            }

            var labels = [];
            var audit = [];

            for (var i = 0; i < jsonData.length; i++) 
            {
                labels[i] = jsonData[i].name;
                audit[i] = jsonData[i].total_audit;           
            }
            
            $('#dashboard_checksheet_bar_graph').remove(); // this is my <canvas> element
            $('.dashboard_checksheet_bar_container').append('<canvas id="dashboard_checksheet_bar_graph" width="400" height="400"><canvas>');
            var ctx = document.getElementById("dashboard_checksheet_bar_graph").getContext("2d");

            var myChart = new Chart(ctx, {
            type: 'bar',
            scaleOverride : true,
            scaleSteps : 10,
            scaleStepWidth : 50,
            scaleStartValue : 0,
            labelLength: 15,
            multiTooltipTemplate: "<%= datasetLabel %> - <%= value %>",
            data: {
                labels: labels,
                datasets: [{
                    label: 'Audit Count',
                    backgroundColor:
                        'rgba(7, 188, 223)',
                    borderColor:'rgba(7, 188, 223)',
                    data: audit,
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero:true,
                            //stepSize: 3
                        },
                        scaleLabel: {
                            display: true,
                            labelString: 'Range'
                        },
                        gridLines: {//remove grid line on chart background
                            display:false
                        }
                    },],
                   xAxes: [{
                        ticks: {
                            autoSkip: false,
                            maxTicksLimit: 27,
                        },
                        barPercentage: barPercentage,
                        gridLines: {//remove grid line on chart background
                            display:false
                        }

                    }]
                },
                "animation": {
                    "duration": 1,
                    "onComplete": function () {
                        var chartInstance = this.chart,
                        ctx = chartInstance.ctx;

                        var fontColor = "white";
                        
                        ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'top';
                        ctx.fillStyle = fontColor;

                        this.data.datasets.forEach(function (dataset, i) {
                            var meta = chartInstance.controller.getDatasetMeta(i);
                            meta.data.forEach(function (bar, index) {
                                var data = dataset.data[index];                            
                                ctx.fillText(data, bar._model.x, bar._model.y -0);
                            });
                        });
                    }
                },
                responsive: true,
                maintainAspectRatio: false,
                legend:{
                    display:false   // Suppress interactive legend
                },
            }
        });

        }
    });
}

function CheksheetWiseNotOkPoints()
{
    $.ajax({
        type: 'POST',
        url: site_url+"admin/DashboardController/CheksheetWiseNotOkPoints",
        data:{},
        success: function (data1)
        {
            jsonData = $.parseJSON(data1);
            
            var barPercentage = 0.4;
            if(jsonData.length < 3){
                var barPercentage = 0.1;
            }

            var labels = [];
            var audit = [];

            for (var i = 0; i < jsonData.length; i++) 
            {
                labels[i] = jsonData[i].name;
                audit[i] = jsonData[i].total_audit;           
            }
            
            $('#dashboard_checksheet_notok_graph').remove(); // this is my <canvas> element
            $('.dashboard_checksheet_notok_container').append('<canvas id="dashboard_checksheet_notok_graph" width="400" height="400"><canvas>');
            var ctx = document.getElementById("dashboard_checksheet_notok_graph").getContext("2d");

            var myChart = new Chart(ctx, {
            type: 'bar',
            scaleOverride : true,
            scaleSteps : 10,
            scaleStepWidth : 50,
            scaleStartValue : 0,
            labelLength: 15,
            multiTooltipTemplate: "<%= datasetLabel %> - <%= value %>",
            data: {
                labels: labels,
                datasets: [{
                    label: 'Audit Count',
                    backgroundColor:
                        'rgba(7, 188, 223)',
                    borderColor:'rgba(7, 188, 223)',
                    data: audit,
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero:true,
                            //stepSize: 3
                        },
                        scaleLabel: {
                            display: true,
                            labelString: 'Range'
                        },
                        gridLines: {//remove grid line on chart background
                            display:false
                        }
                    },],
                   xAxes: [{
                        ticks: {
                            autoSkip: false,
                            maxTicksLimit: 27,
                        },
                        barPercentage: barPercentage,
                        gridLines: {//remove grid line on chart background
                            display:false
                        }

                    }]
                },
                "animation": {
                    "duration": 1,
                    "onComplete": function () {
                        var chartInstance = this.chart,
                        ctx = chartInstance.ctx;

                        var fontColor = "white";
                        
                        ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'top';
                        ctx.fillStyle = fontColor;

                        this.data.datasets.forEach(function (dataset, i) {
                            var meta = chartInstance.controller.getDatasetMeta(i);
                            meta.data.forEach(function (bar, index) {
                                var data = dataset.data[index];                            
                                ctx.fillText(data, bar._model.x, bar._model.y -0);
                            });
                        });
                    }
                },
                responsive: true,
                maintainAspectRatio: false,
                legend:{
                    display:false   // Suppress interactive legend
                },
            }
        });

        }
    });
}

function UserWiseAuditsCount()
{
    $.ajax({
        type: 'POST',
        url: site_url+"admin/DashboardController/UserWiseAuditsCount",
        data:{},
        success: function (data1)
        {
            jsonData = $.parseJSON(data1);
            
            var barPercentage = 0.4;
            if(jsonData.length < 3){
                var barPercentage = 0.1;
            }

            var labels = [];
            var audit = [];

            for (var i = 0; i < jsonData.length; i++) 
            {
                labels[i] = jsonData[i].name;
                audit[i] = jsonData[i].total_audit;           
            }
            
            $('#dashboard_userwise_audit_graph').remove(); // this is my <canvas> element
            $('.dashboard_userwise_audit_container').append('<canvas id="dashboard_userwise_audit_graph" width="400" height="400"><canvas>');
            var ctx = document.getElementById("dashboard_userwise_audit_graph").getContext("2d");

            var myChart = new Chart(ctx, {
            type: 'bar',
            scaleOverride : true,
            scaleSteps : 10,
            scaleStepWidth : 50,
            scaleStartValue : 0,
            labelLength: 15,
            multiTooltipTemplate: "<%= datasetLabel %> - <%= value %>",
            data: {
                labels: labels,
                datasets: [{
                    label: 'Audit Count',
                    backgroundColor:
                        'rgba(7, 188, 223)',
                    borderColor:'rgba(7, 188, 223)',
                    data: audit,
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero:true,
                            //stepSize: 3
                        },
                        scaleLabel: {
                            display: true,
                            labelString: 'Range'
                        },
                        gridLines: {//remove grid line on chart background
                            display:false
                        }
                    },],
                   xAxes: [{
                        ticks: {
                            autoSkip: false,
                            maxTicksLimit: 27,
                        },
                        barPercentage: barPercentage,
                        gridLines: {//remove grid line on chart background
                            display:false
                        }

                    }]
                },
                "animation": {
                    "duration": 1,
                    "onComplete": function () {
                        var chartInstance = this.chart,
                        ctx = chartInstance.ctx;

                        var fontColor = "white";
                        
                        ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'top';
                        ctx.fillStyle = fontColor;

                        this.data.datasets.forEach(function (dataset, i) {
                            var meta = chartInstance.controller.getDatasetMeta(i);
                            meta.data.forEach(function (bar, index) {
                                var data = dataset.data[index];                            
                                ctx.fillText(data, bar._model.x, bar._model.y -0);
                            });
                        });
                    }
                },
                responsive: true,
                maintainAspectRatio: false,
                legend:{
                    display:false   // Suppress interactive legend
                },
            }
        });

        }
    });
}


function UserWiseTaskAssignedTaskClosedCount()
{
    $.ajax({
        type: 'POST',
        url: site_url+"admin/DashboardController/UserWiseTaskAssignedTaskClosedCount",
        data:{},
        success: function (data1)
        {
            jsonData = $.parseJSON(data1);
            
            var barPercentage = 0.4;
            if(jsonData.length < 3){
                var barPercentage = 0.1;
            }

            var labels = [];
            var task_assigned_count = [];
            var task_closed_count = [];

            for (var i = 0; i < jsonData.length; i++) 
            {
                labels[i] = jsonData[i].name;
                task_assigned_count[i] = jsonData[i].task_assigned_count;
                task_closed_count[i] = jsonData[i].task_closed_count;       
            }
            
            $('#dashboard_userwise_TaskassignedTaskClosed_graph').remove(); // this is my <canvas> element
            $('.dashboard_userwise_TaskassignedTaskClosed_container').append('<canvas id="dashboard_userwise_TaskassignedTaskClosed_graph" width="400" height="400"><canvas>');
            var ctx = document.getElementById("dashboard_userwise_TaskassignedTaskClosed_graph").getContext("2d");
            
            var myChart = new Chart(ctx, {
            type: 'bar',
            scaleOverride : true,
            scaleSteps : 10,
            scaleStepWidth : 50,
            scaleStartValue : 0,
            labelLength: 15,
            multiTooltipTemplate: "<%= datasetLabel %> - <%= value %>",
            data: {
                labels: labels,
                datasets: [{
                    label: 'Audit Count',
                    backgroundColor:
                        'rgba(7, 188, 223)',
                    borderColor:'rgba(7, 188, 223)',
                    data: task_assigned_count,
                },
                {
                    label: 'Audit Count',
                    backgroundColor:
                        'rgba(7, 188, 223)',
                    borderColor:'rgba(7, 188, 228)',
                    data: task_closed_count,
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero:true,
                            //stepSize: 3
                        },
                        scaleLabel: {
                            display: true,
                            labelString: 'Range'
                        },
                        gridLines: {//remove grid line on chart background
                            display:false
                        }
                    },],
                   xAxes: [{
                        ticks: {
                            autoSkip: false,
                            maxTicksLimit: 27,
                        },
                        barPercentage: barPercentage,
                        gridLines: {//remove grid line on chart background
                            display:false
                        }

                    }]
                },
                "animation": {
                    "duration": 1,
                    "onComplete": function () {
                        var chartInstance = this.chart,
                        ctx = chartInstance.ctx;

                        var fontColor = "white";
                        
                        ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'top';
                        ctx.fillStyle = fontColor;

                        this.data.datasets.forEach(function (dataset, i) {
                            var meta = chartInstance.controller.getDatasetMeta(i);
                            meta.data.forEach(function (bar, index) {
                                var data = dataset.data[index];                            
                                ctx.fillText(data, bar._model.x, bar._model.y -0);
                            });
                        });
                    }
                },
                responsive: true,
                maintainAspectRatio: false,
                legend:{
                    display:false   // Suppress interactive legend
                },
            }
        });

        }
    });
}


function UserWiseTaskAssignedByMeCount()
{
    $.ajax({
        type: 'POST',
        url: site_url+"admin/DashboardController/UserWiseTaskAssignedByMeCount",
        data:{},
        success: function (data1)
        {
            jsonData = $.parseJSON(data1);
            
            var barPercentage = 0.4;
            if(jsonData.length < 3){
                var barPercentage = 0.1;
            }

            var labels = [];
            var task_assigned_count = [];

            for (var i = 0; i < jsonData.length; i++) 
            {
                labels[i] = jsonData[i].name;
                task_assigned_count[i] = jsonData[i].task_assigned_count;           
            }
            
            $('#dashboard_userwise_taskbyme_graph').remove(); // this is my <canvas> element
            $('.dashboard_userwise_taskbyme_container').append('<canvas id="dashboard_userwise_taskbyme_graph" width="400" height="400"><canvas>');
            var ctx = document.getElementById("dashboard_userwise_taskbyme_graph").getContext("2d");

            var myChart = new Chart(ctx, {
            type: 'bar',
            scaleOverride : true,
            scaleSteps : 10,
            scaleStepWidth : 50,
            scaleStartValue : 0,
            labelLength: 15,
            multiTooltipTemplate: "<%= datasetLabel %> - <%= value %>",
            data: {
                labels: labels,
                datasets: [{
                    label: 'Audit Count',
                    backgroundColor:
                        'rgba(7, 188, 223)',
                    borderColor:'rgba(7, 188, 223)',
                    data: task_assigned_count,
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero:true,
                            //stepSize: 3
                        },
                        scaleLabel: {
                            display: true,
                            labelString: 'Range'
                        },
                        gridLines: {//remove grid line on chart background
                            display:false
                        }
                    },],
                   xAxes: [{
                        ticks: {
                            autoSkip: false,
                            maxTicksLimit: 27,
                        },
                        barPercentage: barPercentage,
                        gridLines: {//remove grid line on chart background
                            display:false
                        }

                    }]
                },
                "animation": {
                    "duration": 1,
                    "onComplete": function () {
                        var chartInstance = this.chart,
                        ctx = chartInstance.ctx;

                        var fontColor = "white";
                        
                        ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'top';
                        ctx.fillStyle = fontColor;

                        this.data.datasets.forEach(function (dataset, i) {
                            var meta = chartInstance.controller.getDatasetMeta(i);
                            meta.data.forEach(function (bar, index) {
                                var data = dataset.data[index];                            
                                ctx.fillText(data, bar._model.x, bar._model.y -0);
                            });
                        });
                    }
                },
                responsive: true,
                maintainAspectRatio: false,
                legend:{
                    display:false   // Suppress interactive legend
                },
            }
        });

        }
    });
}

//UserWiseTaskAssignedByMeCount();
//UserWiseTaskAssignedTaskClosedCount();
//UserWiseAuditsCount();
//CheksheetWiseNotOkPoints();
//dashboardCheksheetWiseAuditCount();

/* ========================== Google Chart Start  =============================== */

function CheksheetWiseAuditCount_GooglePie()
{
    /*$.ajax({
        type: "POST",
        url: site_url+"admin/DashboardController/CheksheetWiseAuditCount_Google",
        data: {},
        success: function (data_return)
        {
            var data_array = JSON.parse(data_return);
            var data = google.visualization.arrayToDataTable(data_array)*/

            var data = google.visualization.arrayToDataTable([
                ["Checksheet", "Audit", { role: "style" } ],
                ["Safety", 8.94, "silver"],
                ["Safety Store", 10.49, "silver"],
                ["Safety Toilet", 19.30, "silver"],
                ["Safety Test", 21.45, "color: silver"]
            ]);

            var options = {
              title: '',
              is3D: true,
              colors: ['#00C6AF','silver','#0C5979','#8BCCDD']
            };
            var chart = new google.visualization.PieChart(document.getElementById('checksheetWiseAuditCount_Pie'));
            chart.draw(data, options);
        /*}
    });*/
}

function CheksheetWiseAuditCount_GoogleBar()
{
    /*$.ajax({
        type: "POST",
        url: site_url+"admin/DashboardController/CheksheetWiseAuditCount_Google",
        data: {},
        success: function (data_return)
        {
            var data_array = JSON.parse(data_return);
            var data = google.visualization.arrayToDataTable(data_array)*/

            var data = google.visualization.arrayToDataTable([
                ["Checksheet", "Audit", { role: "style" } ],
                ["Safety", 8.94, "#00C6AF"],
                ["Safety Store", 10.49, "#00C6AF"],
                ["Safety Toilet", 19.30, "#00C6AF"],
                ["Safety Test", 21.45, "color: #00C6AF"]
            ]);

            var options = {
              title: '',
              bars: 'horizontal',
              is3D: true,
              colors: ['#00C6AF']
            };
            var chart = new google.visualization.ColumnChart(document.getElementById('checksheetWiseAuditCount_Bar'));
            chart.draw(data, options);
        /*}
    });*/
}

function CheksheetWiseNotOkPoints_GoogleDonut()
{
    /*$.ajax({
        type: "POST",
        url: site_url+"admin/DashboardController/CheksheetWiseNotOkPoints",
        data: {},
        success: function (data_return)
        {
            var data_array = JSON.parse(data_return);
            var data = google.visualization.arrayToDataTable(data_array)*/

            var data = google.visualization.arrayToDataTable([
                ["Checksheet", "Audit", { role: "style" } ],
                ["Safety", 8.94, "silver"],
                ["Safety Store", 10.49, "silver"],
                ["Safety Toilet", 19.30, "silver"],
                ["Safety Test", 21.45, "color: silver"]
            ]);

            var options = {
              title: '',
              pieHole: 0.4,
              colors: ['#00C6AF','silver','#0C5979','#8BCCDD']
            };
            var chart = new google.visualization.PieChart(document.getElementById('checksheetWiseNotokCount_Donut'));
            chart.draw(data, options);
        /*}
    });*/
}

function CheksheetWiseNotOkPoints_GoogleBar()
{
    /*$.ajax({
        type: "POST",
        url: site_url+"admin/DashboardController/CheksheetWiseNotOkPoints",
        data: {},
        success: function (data_return)
        {
            var data_array = JSON.parse(data_return);
            var data = google.visualization.arrayToDataTable(data_array)*/

            var data = google.visualization.arrayToDataTable([
                ["Checksheet", "Audit", { role: "style" } ],
                ["Safety", 8.94, "#8BCCDD"],
                ["Safety Store", 10.49, "#8BCCDD"],
                ["Safety Toilet", 19.30, "#8BCCDD"],
                ["Safety Test", 21.45, "color: #8BCCDD"]
            ]);

            var options = {
              title: '',
              pieHole: 0.4,
              is3D:true,
              colors: ['#8BCCDD']
            };
            var chart = new google.visualization.BarChart(document.getElementById('checksheetWiseNotokCount_bar'));
            chart.draw(data, options);
        /*}
    });*/
}

function UserWiseAuditsCount_GoogleBar()
{
    /*$.ajax({
        type: "POST",
        url: site_url+"admin/DashboardController/UserWiseAuditsCount",
        data: {},
        success: function (data_return)
        {
            var data_array = JSON.parse(data_return);
            var data = google.visualization.arrayToDataTable(data_array);*/

            var data = google.visualization.arrayToDataTable([
                ["User", "Audit", { role: "style" } ],
                ["Nishant", 8.94, "#0C5979"],
                ["Deep", 10.49, "#0C5979"],
                ["Kiran", 19.30, "#0C5979"],
                ["Rajat", 21.45, "color: #0C5979"]
            ]);

            var options = {
                title: "",
                bar: {groupWidth: "40%"},
                legend: { position: 'top', maxLines: 3 },
                is3D: true,
                colors: ['#0C5979']
            };
            var chart = new google.visualization.ColumnChart(document.getElementById('UserWiseAuditsCount_bar'));
            chart.draw(data, options);
            
        /*}
    });*/
}

function UserWiseTaskAssignedTaskClosedCount_GoogleArea()
{
    /*$.ajax({
        type: "POST",
        url: site_url+"admin/DashboardController/UserWiseTaskAssignedTaskClosedCount",
        data: {},
        success: function (data_return)
        {
            var data_array = JSON.parse(data_return);
            var data = google.visualization.arrayToDataTable(data_array)*/

            var data = google.visualization.arrayToDataTable([
                ["User", "Audit", { role: "style" } ],
                ["Nishant", 8.94, "#0C5979"],
                ["Deep", 10.49, "#0C5979"],
                ["Kiran", 19.30, "#0C5979"],
                ["Rajat", 21.45, "color: #0C5979"]
            ]);

            var options = {
              title: '',
              hAxis: {title: 'Name',  titleTextStyle: {color: '#333'}},
              vAxis: {minValue: 0},
              is3D: true
            };

            var chart = new google.visualization.AreaChart(document.getElementById('UserWiseTaskAssignClosed_googleArea'));
            chart.draw(data, options);
       /* }
    });*/
}

function UserWiseTaskAssignedByMeCount_GoogleLine()
{
    /*$.ajax({
        type: "POST",
        url: site_url+"admin/DashboardController/UserWiseTaskAssignedByMeCount",
        data: {},
        success: function (data_return)
        {
            var data_array = JSON.parse(data_return);
            var data = google.visualization.arrayToDataTable(data_array)*/

            var data = google.visualization.arrayToDataTable([
                ["User", "Audit", { role: "style" } ],
                ["Nishant", 8.94, "#0C5979"],
                ["Deep", 10.49, "#0C5979"],
                ["Kiran", 19.30, "#0C5979"],
                ["Rajat", 21.45, "color: #0C5979"]
            ]);

            var options = {
              title: '',
              hAxis: {title: 'Name',  titleTextStyle: {color: '#333'}},
              vAxis: {minValue: 0},
              is3D: true
            };

            var chart = new google.visualization.LineChart(document.getElementById('UserWiseTaskAssignedByMe_googleLine'));
            chart.draw(data, options);
        /*}
    });*/
}

$(document).ready( function() {

	/* CheksheetWiseAuditCount */
	google.charts.load('current', {'packages':['corechart']});
	google.charts.setOnLoadCallback(CheksheetWiseAuditCount_GooglePie);

	google.charts.load('current', {'packages':['corechart']});
	google.charts.setOnLoadCallback(CheksheetWiseAuditCount_GoogleBar);
	/* end */

	/* Checksheet wise notok point */

	google.charts.load('current', {'packages':['corechart']});
	google.charts.setOnLoadCallback(CheksheetWiseNotOkPoints_GoogleDonut);

	google.charts.load('current', {'packages':['corechart']});
	google.charts.setOnLoadCallback(CheksheetWiseNotOkPoints_GoogleBar);

	/* end */

	/* User Wise total audit submmited  */
	google.charts.load('current', {'packages':['corechart']});
	google.charts.setOnLoadCallback(UserWiseAuditsCount_GoogleBar);
	/* */

	/* User Wise Task assigne and Task Closed  */
	google.charts.load('current', {'packages':['corechart']});
	google.charts.setOnLoadCallback(UserWiseTaskAssignedTaskClosedCount_GoogleArea);
	/* end */


	/* User Wise Task assigned Count */
	google.charts.load('current', {'packages':['corechart']});
	google.charts.setOnLoadCallback(UserWiseTaskAssignedByMeCount_GoogleLine);
	/* end */

});


$(window).resize(function(){
  CheksheetWiseAuditCount_GooglePie();
  CheksheetWiseAuditCount_GoogleBar();
  CheksheetWiseNotOkPoints_GoogleBar();
  CheksheetWiseNotOkPoints_GoogleDonut();
  UserWiseAuditsCount_GoogleBar();
  UserWiseTaskAssignedTaskClosedCount_GoogleArea();
  UserWiseTaskAssignedByMeCount_GoogleLine();
});


/* ==================================== End  ========================================*/