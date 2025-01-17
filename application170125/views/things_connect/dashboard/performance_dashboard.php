<?php
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];
$company_name = $this->session->userdata("company_data")['company_name'];
$module_name = $this->session->userdata("is_user_logged_in")['module_name'];
$email = isset($this->session->userdata("is_user_logged_in")['USER_EMAIL']) ? $this->session->userdata("is_user_logged_in")['USER_EMAIL'] : ''; 
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$module_type = isset($this->session->userdata("is_user_logged_in")['module_type']) ? $this->session->userdata("is_user_logged_in")['module_type'] : "audit";
$selected_module = isset($this->session->userdata("is_user_logged_in")['selected_module']) ? $this->session->userdata("is_user_logged_in")['selected_module'] : "";

$array_logo = array("name_logo"=>"yes","login_logo"=>"yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$name_logo = $logo_data['name_logo'];
$login_logo = $logo_data['login_logo'];

?>
<!DOCTYPE html>
<html lang="en" >
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			<?=APP_TITLE;?> | Dashboard
		</title>
		<meta name="description" content="Latest updates and statistic charts">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta http-equiv="Cache-Control" content="no-cache" />
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!--begin::Web font -->
		<script src="<?=site_url();?>assets/externaljscss/jquery/webfont.js"></script>
		<script>
          WebFont.load({
            google: {"families":["Montserrat:300,400,500,600,700","Roboto:300,400,500,600,700"]},
            active: function() {
                sessionStorage.fonts = true;
            }
          });
		</script>
		<!--end::Web font -->
        <!--begin::Base Styles -->
		<link href="<?=site_url();?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
		<link href="<?=site_url();?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
		<!--end::Base Styles -->
		<link rel="shortcut icon" href="<?=$login_logo;?>" />
		<link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
		</style>
	</head>
	<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
		<p>Dashboard New</p>
		<!-- <div class="row col-md-12 pl-1 pr-1">
            <div class="col-md-3 pl-1 pr-1">
                <div class="graph_box">
                    <label class="tital-label ml-2 pt-2">OEE</label>
                    <canvas class="gauge_canvas" id="gauge_chart"></canvas>
                    <div class="text-center" >
                        <label class="high-text" style="background-color:#56BD67;">71.64</label>
                        <label class="high-text" style="background-color:#F5A84A;">94.62</label>
                        <label class="high-text" style="background-color:#EE4642;">100</label>
                    </div>
                    <div class="text-center">
                        <label class="high-text" style="color: #E0E0E0;" >A</label>
                        <label class="high-text" style="color: #E0E0E0;">P</label>
                        <label class="high-text" style="color: #E0E0E0;">Q</label>
                    </div>
                </div>
            </div>
            <div class="col-md-1 pl-1 pr-1">
                <div class="graph_box">
                    
                </div>
            </div>
            <div class="col-md-4 pl-1 pr-1">
                <div class="graph_box text-center">
                    <div class="box_element"><canvas id="week_analysis" width="300px" height="160px"></canvas></div>
                    <div class="text-right pr-4">
                        <label style="color: #6a6666;">DOWNTIME WEEKLY ANALYSIS</label>
                    </div>
                </div>
            </div>
            <div class="col-md-4 pl-1 pr-1">
                <div class="graph_box text-center">
                    <div class="box_element"><canvas id="daily_analysis" width="300px" height="160px"></canvas></div>
                    <div class="text-right pr-4">
                        <label style="color: #6a6666;">DOWNTIME DAILY ANALYSIS</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row col-md-12 pl-1 pr-1 mt-2">
            <div class="col-md-4 pl-1 pr-1">
                <div class="graph_box">
                    
                </div>
            </div>
            <div class="col-md-4 pl-1 pr-1">
                <div class="graph_box text-center">
                    <div class="box_element"><canvas id="rejection_week_analysis" width="300px" height="130px"></canvas></div>
                    <div class="text-right pr-4">
                        <label style="color: #6a6666;">REJECTION WEEKLY ANALYSIS</label>
                    </div>
                </div>
            </div>
            <div class="col-md-4 pl-1 pr-1">
                <div class="graph_box text-center">
                    <div class="box_element"><canvas id="rejection_daily_analysis" width="300px" height="130px"></canvas></div>
                    <div class="text-right pr-4">
                        <label style="color: #6a6666;">REJECTION DAILY ANALYSIS</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row col-md-12 pl-1 pr-1 mt-2">
            <div class="col-md-9 pl-1 pr-1">
                <div class="graph_box text-center">
                    <div class="box_element" style="width:95% !important;" ><canvas id="production_analysis" width="600px" height="100px"></canvas></div>
                    <div class="text-right pr-4">
                        <label style="color: #6a6666;">PRODUCTION DAILY ANALYSIS</label>
                    </div>
                </div>
            </div>
            <div class="col-md-3 pl-1 pr-1">
                <div class="graph_box"></div>
            </div>
        </div>
        <div class="row col-md-12 data_list">
            
        </div> 
 -->
		<!-- begin::Quick Nav -->

		<script type="text/javascript">
			var site_url = "<?=site_url();?>";
		</script>	
		
    	<!--begin::Base Scripts -->
		<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
		<!--end::Base Scripts -->   
        <!--begin::Page Snippets -->
		<script src="<?=site_url();?>assets/app/js/dashboard.js" type="text/javascript"></script>
		<!--end::Page Snippets -->

		<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

		<script src="<?=site_url();?>assets/js/validator/validation.js?<?=time();?>" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
		
		<script src="<?=site_url();?>assets/js/serverJS/serverAjaxCall.js?<?=time();?>" type="text/javascript"></script>

		<script src="<?=site_url();?>assets/externaljscss/chart/Chart.min.js"></script>
		<script src="<?=site_url();?>assets/externaljscss/chart/gauge.min.js"></script>
		<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>

		<script type="text/javascript">
			var resource_id = "<?=$resource_id;?>";
			getdowntimeWeekly(resource_id);
			getdowntimedaily(resource_id);
			 // Gauge script
		    // var opts = {
		    //     angle: 0.01, // The span of the gauge arc
		    //     lineWidth: 0.29, // The line thickness
		    //     radiusScale: 1, // Relative radius
		    //     pointer: {
		    //         length: 0, // // Relative to gauge radius
		    //         strokeWidth: 0, // The thickness
		    //         color: '#000000' // Fill color
		    //     },
		    //     limitMax: false,     // If false, max value increases automatically if value > maxValue
		    //     limitMin: false,     // If true, the min value of the gauge will be fixed
		    //     colorStart: '#FCE8CC',   // Colors
		    //     colorStop: '#FCE8CC',    // just experiment with them
		    //     strokeColor: '#E0E0E0',  // to see which ones work best for you
		    //     generateGradient: true,
		    //     highDpiSupport: true,     // High resolution support

		    //     staticLabels: {
		    //         font: "12px sans-serif",  // Specifies font
		    //         labels: [0, 62, 100],  // Print labels at these values
		    //         color: "#000000",  // Optional: Label text color
		    //         fractionDigits: 0  // Optional: Numerical precision. 0=round off.
		    //     },
		    // };
		    // var target = document.getElementById('gauge_chart'); // your canvas element
		    // var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
		    // gauge.maxValue = 100; // set max gauge value
		    // gauge.setMinValue(0);  // Prefer setter over gauge.minValue = 0
		    // gauge.animationSpeed = 33; // set animation speed (32 is default value)
		    // gauge.set(62); // set actual value

		   /* function getdowntimeWeekly(resource_id){
		        // var resource_id = $("#resource_id").find("option:selected").val();
		        if(resource_id){
		            $.ajax({
		                type:'get',
		                url: site_url+"/admin/computervision/ThingsConnectController/get_downtime_weekly",
		                data:{resource_id:resource_id},
		                success:function(response){
		                    var datalist = JSON.parse(response);
		                    var data_obj = datalist.data_obj;
		                    if(data_obj.length > 0){
		                        var data_count = [];
		                        var data_percentage = [];
		                        var labels = [];
		                        var dataset_arr = [];
		                        for (let x in data_obj) {
		                            labels.push(data_obj[x].date_year);
		                            data_count.push(data_obj[x].downtime);
		                            data_percentage.push(data_obj[x].downtime_parcentage);
		                        }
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
		                                    yAxes: [{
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
		                    }
		                } 
		            });
		        }
		    }
		    function getdowntimedaily(resource_id){
		        // var resource_id = $("#resource_id").find("option:selected").val();
		        if(resource_id){
		            $.ajax({
		                type:'get',
		                url: site_url+"/admin/computervision/ThingsConnectController/get_downtime_daily",
		                data:{resource_id:resource_id},
		                success:function(response){
		                    var datalist = JSON.parse(response);
		                    var data_obj = datalist.data_obj;
		                    if(data_obj.length > 0){
		                        var data_count = [];
		                        var data_percentage = [];
		                        var labels = [];
		                        var dataset_arr = [];
		                        for (let x in data_obj) {
		                            labels.push(data_obj[x].shift_hour);
		                            data_count.push(data_obj[x].downtime);
		                            data_percentage.push(data_obj[x].downtime_parcentage);
		                        }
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
		                                    yAxes: [{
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
		                    }
		                } 
		            });
		        }
		    }
		    // mixed graph script rejection Weekly analysis
		    new Chart(document.getElementById("rejection_week_analysis"), {
		        type: 'bar',
		        data: {
		            labels: ["1900", "1950", "1999", "2050"],
		            datasets: [{
		                    label: "Europe",
		                    type: "line",
		                    borderColor: "#000000",
		                    data: [408,547,675,500],
		                    fill: false
		                },{
		                    label: "Europe",
		                    type: "bar",
		                    backgroundColor: "#64B7EB",
		                    data: [408,547,675,525],
		                }
		            ]
		        },
		        options: {
		            plugins: {
		                labels: false
		            },
		            title: {
		                // position: 'bottom',
		                display: false,
		                text: 'Population growth (millions): Europe & Africa'
		            },
		            legend: { display: false }
		        }
		    });

		    // mixed graph script rejection Daily analysis
		    new Chart(document.getElementById("rejection_daily_analysis"), {
		        type: 'bar',
		        data: {
		            labels: ["1900", "1950", "1999", "2050"],
		            datasets: [{
		                    label: "Europe",
		                    type: "line",
		                    borderColor: "#000000",
		                    data: [10,25,47,17],
		                    fill: false
		                },{
		                    label: "Europe",
		                    type: "bar",
		                    backgroundColor: "#64B7EB",
		                    data: [10,27,50,30],
		                }
		            ]
		        },
		        options: {
		            plugins: {
		                labels: false
		            },
		            title: {
		                // position: 'bottom',
		                display: false,
		                text: 'Population growth (millions): Europe & Africa'
		            },
		            legend: { display: false }
		        }
		    }); 

		    // mixed graph script production_analysis Daily analysis
		    new Chart(document.getElementById("production_analysis"), {
		        type: 'bar',
		        data: {
		            labels: ["1900", "1950", "1999", "2050"],
		            datasets: [{
		                    label: "Europe",
		                    type: "line",
		                    borderColor: "#8e5ea2",
		                    data: [408,547,675,734],
		                    fill: false
		                }, {
		                    label: "Africa",
		                    type: "line",
		                    borderColor: "#3e95cd",
		                    data: [133,221,783,2478],
		                    fill: false
		                }, {
		                    label: "Europe",
		                    type: "bar",
		                    backgroundColor: "rgba(0,0,0,0.2)",
		                    data: [408,547,675,734],
		                }, {
		                    label: "Africa",
		                    type: "bar",
		                    backgroundColor: "rgba(0,0,0,0.2)",
		                    backgroundColorHover: "#3e95cd",
		                    data: [133,221,783,2478]
		                }
		            ]
		        },
		        options: {
		            plugins: {
		                labels: false
		            },
		            title: {
		                // position: 'bottom',
		                display: false,
		                text: 'Population growth (millions): Europe & Africa'
		            },
		            legend: { display: false }
		        }
		    });*/
		</script>
	</body>
</html>