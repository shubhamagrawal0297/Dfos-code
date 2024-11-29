<?php $this->load->view("layout/header");?>
      <script type="text/javascript" src="<?=site_url();?>assets/fusioncharts/api/js/fusioncharts.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/fusioncharts/api/js/themes/fusioncharts.theme.fint.js?cacheBust=66"></script>
<?php 
require_once('assets/fusioncharts/wrappers/php-wrapper/fusioncharts.php');
?>
<style type="text/css">
	.iframe_chart{
		width: 100%;
	}
	.chart {
	  width: 100%; 
	}
</style>


<div class="m-content">
    
	<div class="row">
		<div class="col-lg-6">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head" style="background-color:#DBDBDB; ">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text"  style=" color:#000;">
								Location-wise Total Tasks Assigned
							</h3>
						</div>
					</div>
				</div>
				<?php
		
     	if ($graph1) {
	// The `$arrData` array holds the chart attributes and data
        	$arrData = array(
        "chart" => array(
        "caption" => "",
        "showValues" => "1",
		"rotateValues" => "1", 
		"rotateLabels" => "1",
        "slantLabels" => "1",
		"exportEnabled" => "1",
        "xAxisName" => "Locations",
        "yAxisName" => "Task Assigned",
        "theme" => "fint",
		"labelFontBold"=>"1",
		"xAxisNameFontSize"=> "15",
		"yAxisNameFontSize"=> "15",
        "subcaptionFontSize"=> "20",
		"captionFontSize" => "20",
		 "placeValuesInside"=> "1",
        "rotateValues"=> "0",
        "valueFont"=> "Arial",
        "valueFontColor"=> "#000",
        "valueFontSize"=> "12",
        "valueFontBold"=> "1",
        "valueFontItalic"=> "0",
        "valueFontAlpha"=> "90",
		"palettecolors"=>"00CCFF",
		"plotGradientColor"=>"0066FF",
		"usePlotGradientColor"=>"1",
		//"useRoundEdges"=>"1",
              	)
           	);
        	$arrData["data"] = array();
				foreach($graph1 as $r1):
                $name=$r1->name;
				$total_audit=$r1->total_audit;
           	array_push($arrData["data"], array(
              	"label" => $name,
              	"value" => $total_audit
              	)
           	);
        	endforeach; 
	  
	  
        	/*JSON Encode the data to retrieve the string containing the JSON representation of the data in the array. */
        	$jsonEncodedData = json_encode($arrData);
//echo $jsonEncodedData;
	/*Create an object for the column chart using the FusionCharts PHP class constructor. Syntax for the constructor is ` FusionCharts("type of chart", "unique chart id", width of the chart, height of the chart, "div id to render the chart", "data format", "data source")`. Because we are using JSON data to render the chart, the data format will be `json`. The variable `$jsonEncodeData` holds all the JSON data for the chart, and will be passed as the value for the data source parameter of the constructor.*/
$columnChart = new FusionCharts("column2D", "myFirstChart" , '95%', 400, "chart-1", "json", $jsonEncodedData);

        	// Render the chart
        	$columnChart->render();
        	// Close the database connection
        	//$dbhandle->close();
     	}
	
?>
<div align="center" id="chart-1">Graph will render here</div>
			</div>
		</div>
		<div class="col-lg-6">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head" style="background-color:#DBDBDB;">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text" style=" color:#000;">
								Location-wise Total Tasks Completed

							</h3>
						</div>
					</div>
				</div>
			<?php
		
     	if ($graph2) {
	// The `$arrData` array holds the chart attributes and data
        	$arrData = array(
        	    "chart" => array(
        "caption" => "",
        "showValues" => "1",
		"rotateValues" => "1", 
		"rotateLabels" => "1",
        "slantLabels" => "1",
		"exportEnabled" => "1",
        "xAxisName" => "Locations",
        "yAxisName" => "Task Completed",
        "theme" => "fint",
		"labelFontBold"=>"1",
		"xAxisNameFontSize"=> "15",
		"yAxisNameFontSize"=> "15",
        "subcaptionFontSize"=> "20",
		"captionFontSize" => "20",
		 "placeValuesInside"=> "0",
        "rotateValues"=> "0",
        "valueFont"=> "Arial",
        "valueFontColor"=> "#fff",
        "valueFontSize"=> "12",
        "valueFontBold"=> "1",
        "valueFontItalic"=> "0",
        "valueFontAlpha"=> "90",
		"palettecolors"=>"0099FF",
		"lineThickness"=> "3",
		//"palettecolors"=>"5d62b5,29c3be,f2726f"
              	)
           	);
        	$arrData["data"] = array();
				foreach($graph2 as $r1):
                $name=$r1->name;
				$total_audit=$r1->total_audit;
           	array_push($arrData["data"], array(
              	"label" => $name,
              	"value" => $total_audit
              	)
           	);
        	endforeach; 
	  
	  
        	/*JSON Encode the data to retrieve the string containing the JSON representation of the data in the array. */
        	$jsonEncodedData = json_encode($arrData);
//echo $jsonEncodedData;
	/*Create an object for the column chart using the FusionCharts PHP class constructor. Syntax for the constructor is ` FusionCharts("type of chart", "unique chart id", width of the chart, height of the chart, "div id to render the chart", "data format", "data source")`. Because we are using JSON data to render the chart, the data format will be `json`. The variable `$jsonEncodeData` holds all the JSON data for the chart, and will be passed as the value for the data source parameter of the constructor.*/
$columnChart = new FusionCharts("line", "mySecondChart" , '95%', 400, "chart-2", "json", $jsonEncodedData);

        	// Render the chart
        	$columnChart->render();
        	// Close the database connection
        	//$dbhandle->close();
     	}
	
?>
<div align="center" id="chart-2">Graph will render here</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-12">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head" style="background-color:#039;">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text" style=" color:#fff;">
								Location-wise No. of Checksheets Submission</h3>
						</div>
					</div>
				</div>
					<?php
		
     	if ($graph3) {
	// The `$arrData` array holds the chart attributes and data
        	$arrData = array(
        "chart" => array(
        "caption" => "",
        "showValues" => "1",
		"rotateValues" => "1", 
		"rotateLabels" => "1",
        "slantLabels" => "1",
		"exportEnabled" => "1",
        "xAxisName" => "Locations",
        "yAxisName" => "Audit Submission",
        "theme" => "fint",
		"labelFontBold"=>"1",
		"xAxisNameFontSize"=> "15",
		"yAxisNameFontSize"=> "15",
        "subcaptionFontSize"=> "20",
		"captionFontSize" => "20",
		 "placeValuesInside"=> "1",
        "rotateValues"=> "0",
        "valueFont"=> "Arial",
        "valueFontColor"=> "#fff",
        "valueFontSize"=> "12",
        "valueFontBold"=> "1",
        "valueFontItalic"=> "0",
        "valueFontAlpha"=> "90",
		"palettecolors"=>"00CCFF",
		"plotGradientColor"=>"0066FF",
		"usePlotGradientColor"=>"1"
              	)
           	);
        	$arrData["data"] = array();
				foreach($graph3 as $r1):
                $name=$r1->name;
				$total_audit=$r1->total_audit;
           	array_push($arrData["data"], array(
              	"label" => $name,
              	"value" => $total_audit
              	)
           	);
        	endforeach; 
	  
	  

        	/*JSON Encode the data to retrieve the string containing the JSON representation of the data in the array. */
        	$jsonEncodedData = json_encode($arrData);
//echo $jsonEncodedData;
	/*Create an object for the column chart using the FusionCharts PHP class constructor. Syntax for the constructor is ` FusionCharts("type of chart", "unique chart id", width of the chart, height of the chart, "div id to render the chart", "data format", "data source")`. Because we are using JSON data to render the chart, the data format will be `json`. The variable `$jsonEncodeData` holds all the JSON data for the chart, and will be passed as the value for the data source parameter of the constructor.*/
$columnChart = new FusionCharts("bar2d", "myThirdChart" , '95%', 400, "chart-3", "json", $jsonEncodedData);

        	// Render the chart
        	$columnChart->render();
        	// Close the database connection
        	//$dbhandle->close();
     	}
	
?>
<div align="center" id="chart-3">Graph will render here</div>			</div>
		</div>
	</div>
    
    	<div class="row">
		<div class="col-lg-12">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head" style="background-color:#DBDBDB;">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text" style=" color:#000;">Checksheet-wise no. of submissions

						  </h3>
						</div>
					</div>
				</div>
					<?php
		
     	if ($graph4) {
	// The `$arrData` array holds the chart attributes and data
        	$arrData = array(
        "chart" => array(
        "caption" => "",
        "showValues" => "1",
		"rotateValues" => "1", 
		"rotateLabels" => "1",
        "slantLabels" => "1",
		"exportEnabled" => "1",
        "xAxisName" => "Checksheet",
        "yAxisName" => "Audit Submission",
        "theme" => "fint",
		"labelFontBold"=>"1",
		"xAxisNameFontSize"=> "15",
		"yAxisNameFontSize"=> "15",
        "subcaptionFontSize"=> "20",
		"captionFontSize" => "20",
		 "placeValuesInside"=> "1",
        "rotateValues"=> "0",
        "valueFont"=> "Arial",
        "valueFontColor"=> "#000",
        "valueFontSize"=> "12",
        "valueFontBold"=> "1",
        "valueFontItalic"=> "0",
        "valueFontAlpha"=> "90",
		"palettecolors"=>"00CCFF",
		"plotGradientColor"=>"0066FF",
		"usePlotGradientColor"=>"1"
              	)
           	);
        	$arrData["data"] = array();
				foreach($graph4 as $r1):
                $name=$r1->name;
				$total_audit=$r1->total_audit;
           	array_push($arrData["data"], array(
              	"label" => $name,
              	"value" => $total_audit
              	)
           	);
        	endforeach; 
	  
	  
        	/*JSON Encode the data to retrieve the string containing the JSON representation of the data in the array. */
        	$jsonEncodedData = json_encode($arrData);
//echo $jsonEncodedData;
	/*Create an object for the column chart using the FusionCharts PHP class constructor. Syntax for the constructor is ` FusionCharts("type of chart", "unique chart id", width of the chart, height of the chart, "div id to render the chart", "data format", "data source")`. Because we are using JSON data to render the chart, the data format will be `json`. The variable `$jsonEncodeData` holds all the JSON data for the chart, and will be passed as the value for the data source parameter of the constructor.*/
$columnChart = new FusionCharts("area2D", "myFourthChart" , '95%', 400, "chart-4", "json", $jsonEncodedData);

        	// Render the chart
        	$columnChart->render();
        	// Close the database connection
        	//$dbhandle->close();
     	}
	
?>
<div align="center" id="chart-4">Graph will render here</div>
			</div>
		</div>
</div>



	<div class="row">
		<div class="col-lg-12">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--tab">
			  <div class="m-portlet__head" style="background-color:#039;">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text" style=" color:#fff;">User-wise Checksheet Submission</h3>
						</div>
					</div>
				</div>
				<?php
		
     	if ($graph5) {
	// The `$arrData` array holds the chart attributes and data
        	$arrData = array(
        "chart" => array(
        "caption" => "",
        "showValues" => "1",
		"rotateValues" => "1", 
		"rotateLabels" => "1",
        "slantLabels" => "1",
		"exportEnabled" => "1",
        "xAxisName" => "User",
        "yAxisName" => "Audit submission",
        "theme" => "fint",
		"labelFontBold"=>"1",
		"xAxisNameFontSize"=> "15",
		"yAxisNameFontSize"=> "15",
        "subcaptionFontSize"=> "20",
		"captionFontSize" => "20",
		 "placeValuesInside"=> "1",
        "rotateValues"=> "0",
        "valueFont"=> "Arial",
        "valueFontColor"=> "#000",
        "valueFontSize"=> "12",
        "valueFontBold"=> "1",
        "valueFontItalic"=> "0",
        "valueFontAlpha"=> "90",
		"palettecolors"=>"00CCFF",
		"plotGradientColor"=>"0066FF",
		"usePlotGradientColor"=>"1"
              	)
           	);
        	$arrData["data"] = array();
				foreach($graph5 as $r1):
                $name=$r1->name;
				$total_audit=$r1->total_audit;
           	array_push($arrData["data"], array(
              	"label" => $name,
              	"value" => $total_audit
              	)
           	);
        	endforeach; 
	  
	  
        	/*JSON Encode the data to retrieve the string containing the JSON representation of the data in the array. */
        	$jsonEncodedData = json_encode($arrData);
//echo $jsonEncodedData;
	/*Create an object for the column chart using the FusionCharts PHP class constructor. Syntax for the constructor is ` FusionCharts("type of chart", "unique chart id", width of the chart, height of the chart, "div id to render the chart", "data format", "data source")`. Because we are using JSON data to render the chart, the data format will be `json`. The variable `$jsonEncodeData` holds all the JSON data for the chart, and will be passed as the value for the data source parameter of the constructor.*/
$columnChart = new FusionCharts("pareto2d", "myFifthChart" , '95%', 400, "chart-5", "json", $jsonEncodedData);

        	// Render the chart
        	$columnChart->render();
        	// Close the database connection
        	//$dbhandle->close();
     	}
	
?>
<div align="center" id="chart-5">Graph will render here</div>
			</div>
		</div>
</div>

<div class="row">
		<div class="col-lg-6">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--tab">
			  <div class="m-portlet__head" style="background-color:#DBDBDB;">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text" style=" color:#000;">User-wise Tasks assigned
</h3>
						</div>
					</div>
				</div>
			<?php
		
     	if ($graph6) {
	// The `$arrData` array holds the chart attributes and data
        	$arrData = array(
        "chart" => array(
        "caption" => "",
        "theme" => "fint",
		"use3DLighting"=> "0",
        "showPercentValues"=> "1",
        "decimals"=> "1",
        "useDataPlotColorForLabels"=> "1",
              	)
           	);
        	$arrData["data"] = array();
				foreach($graph6 as $r1):
                $name=$r1->name;
				$total_audit=$r1->total_audit;
           	array_push($arrData["data"], array(
              	"label" => $name,
              	"value" => $total_audit
              	)
           	);
        	endforeach; 
	  
	  
        	/*JSON Encode the data to retrieve the string containing the JSON representation of the data in the array. */
        	$jsonEncodedData = json_encode($arrData);
//echo $jsonEncodedData;
	/*Create an object for the column chart using the FusionCharts PHP class constructor. Syntax for the constructor is ` FusionCharts("type of chart", "unique chart id", width of the chart, height of the chart, "div id to render the chart", "data format", "data source")`. Because we are using JSON data to render the chart, the data format will be `json`. The variable `$jsonEncodeData` holds all the JSON data for the chart, and will be passed as the value for the data source parameter of the constructor.*/
$columnChart = new FusionCharts("pie2D", "mySixthChart" , '95%', 400, "chart-6", "json", $jsonEncodedData);

        	// Render the chart
        	$columnChart->render();
        	// Close the database connection
        	//$dbhandle->close();
     	}
	
?>
<div align="center" id="chart-6">Graph will render here</div>
			</div>
		</div>
		<div class="col-lg-6">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--tab">
			  <div class="m-portlet__head" style="background-color:#DBDBDB;">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text" style=" color:#000;">User-wise Completed Tasks
</h3>
						</div>
					</div>
				</div>
					<?php
		
     	if ($graph7) {
	// The `$arrData` array holds the chart attributes and data
        	$arrData = array(
        "chart" => array(
        "caption" => "",
           "theme" => "fint",
		  "decimals"=>"0",
              	)
           	);
        	$arrData["data"] = array();
				foreach($graph7 as $r1):
                $name=$r1->name;
				$total_audit=$r1->total_audit;
           	array_push($arrData["data"], array(
              	"label" => $name,
              	"value" => $total_audit
              	)
           	);
        	endforeach; 
	  
	  
        	/*JSON Encode the data to retrieve the string containing the JSON representation of the data in the array. */
        	$jsonEncodedData = json_encode($arrData);
//echo $jsonEncodedData;
	/*Create an object for the column chart using the FusionCharts PHP class constructor. Syntax for the constructor is ` FusionCharts("type of chart", "unique chart id", width of the chart, height of the chart, "div id to render the chart", "data format", "data source")`. Because we are using JSON data to render the chart, the data format will be `json`. The variable `$jsonEncodeData` holds all the JSON data for the chart, and will be passed as the value for the data source parameter of the constructor.*/
$columnChart = new FusionCharts("doughnut2D", "mySeventhChart" , '95%', 400, "chart-7", "json", $jsonEncodedData);

        	// Render the chart
        	$columnChart->render();
        	// Close the database connection
        	//$dbhandle->close();
     	}
	
?>
<div align="center" id="chart-7">Graph will render here</div>
			</div>
		</div>
	</div>

<!-- <div class="row">
		<div class="col-lg-12">
			<iframe frameborder=0 class="iframe_chart" height="600" src="https://analytics.zoho.com/open-view/1438621000000023266/f2bdef0f90167be23a6d7bac3089b90d"></iframe>
		</div>
	</div> -->
</div>
			
<?php $this->load->view("layout/footer");?>
