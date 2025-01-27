<?php $this->load->view("layout/header");
/*$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];*/
foreach ($observation as $key => $value) { 
$total_observation=$value->total_observation;
$pending_observation=$value->pending_observation;
$critical_observation=$value->critical_observation;
$critical_pening_observation=$value->critical_pening_observation;
 }
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">
<!--  Google Charts  -->
<script src="<?=site_url();?>assets/js/google_charts/jquery.min.js"></script>
<script src="<?=site_url();?>assets/js/google_charts/bootstrap.min.js"></script>

<!--  /Google Charts  -->
<style type="text/css">
	.iframe_chart{
		width: 100%;
	}
	.chart {
	  width: 100%; 
	}
</style>
<div class="m-content">
<div class="card-box"  align="center">
<div class="row" >
<div class="col-sm-12 col-md-12 col-lg-4 " >
 <div class="card-box" style="background-color:#26DA87;padding:20px; border-radius:10px;">
  <div class="bg-icon float-left">
   <i class="flaticon-clipboard" style="color:#fff; font-size:3rem;"></i>
  </div>
  <div class="text-right">
  <a href="<?php  //echo base_url('Dashboard/tags_list/?tagtypeid=2&t=1');  ?>" style="text-decoration:none; font-size:20px; color:#fff;">     <span>Section Audit Adherence</span></a>
  <br>
<span style="color:#FFF; font-size:24px;">12<?php /*foreach ($total_observation as $key => $value) { echo $value->section_audit_adherence; }*/?></span>
  </div>
</div>
</div>

<div class="col-sm-12 col-md-12 col-lg-4   ">
                    <div class="card-box"  style="background-color:#FF860D;padding:20px;  border-radius:10px;">
                            <div class="bg-icon float-left"> <i class="flaticon-folder-2"  style="color:#fff; font-size:3rem;"></i>  </div>
                            <div class="text-right">
                                <a href="<?php  //echo base_url('Dashboard/tags_list/?tagtypeid=3&t=1');  ?>" style="text-decoration:none; font-size:20px; color:#fff;">  <span>Total Observation</span></a>
<br>
<span style="color:#FFF; font-size:24px;"><?php echo $total_observation; ?></span>                            </div>

                        </div>

              </div>

<div class="col-sm-12 col-md-12 col-lg-4 ">
                    <div class="card-box" style="background-color:#00a2ff;padding:20px;border-radius:10px;">

                            <div class="bg-icon float-left">

                                   <i class="flaticon-list-1" style="color:#fff; font-size:3rem;"></i>

                            </div>

                            <div class="text-right">

                               <a href="<?php  //echo base_url('Dashboard/tags_list/?tagtypeid=1&t=1');  ?>" style="text-decoration:none; font-size:20px; color:#fff;">   <span>Pending Observation</span><br>
<span style="color:#FFF; font-size:24px;"><?php echo $pending_observation; ?></span>
</a>
                            </div>

                        </div>

                    </div>
           </div><br />
<div class="row" align="center">

 <div class="col-sm-12 col-md-12 col-lg-4 ">

                        <div class="card-box" style="background-color:#C24FDF;padding:20px;border-radius:10px;">

                            <div class="bg-icon float-left">
                            <i class="flaticon-analytics" style="color:#fff; font-size:3rem;"></i>
                            </div>

                            <div class="text-right">

 <a href="<?php  //echo base_url('Dashboard/tags_list/?tagtypeid=2&t=1');  ?>" style="text-decoration:none; font-size:20px; color:#fff;"> <span>Critical Observations</span></a>
<br>
<span style="color:#FFF; font-size:24px;"><?php echo $critical_observation; ?></span>

                            </div>

                        </div>

                    </div>

                     <div  class="col-sm-12 col-md-12 col-lg-4 ">

                    <div class="card-box" style="padding:20px;border-radius:10px; background-color:#1F34F5;">

                            <div class="bg-icon float-left" >
                            <i class="flaticon-graph" style="color:#fff; font-size:3rem;"></i>
                            </div>

                            <div class="text-right">

                                <a href="<?php  //echo base_url('Dashboard/tags_list/?tagtypeid=3&t=1');  ?>" style="text-decoration:none; font-size:20px; color:#fff;">  <span>Pending Critical Observation</span></a>
<br>
<span style="color:#FFF; font-size:24px;"><?php echo $critical_pening_observation; ?></span>

                            </div>

                        </div>

              </div>

                    <div class="col-sm-12 col-md-12 col-lg-4  ">

                    <div class="card-box " style="padding:20px;border-radius:10px;background-color:#F94476;" >

                            <div class="bg-icon float-left" >
                             <i class="flaticon-diagram"  style="color:#fff; font-size:3rem;"></i>
                            </div>

                            <div class="text-right">

                               <a href="<?php  //echo base_url('Dashboard/tags_list/?tagtypeid=1&t=1');  ?>" style="text-decoration:none; font-size:20px; color:#fff;">   <span>Observation Ageing (>15 Days)</span></a>
<br>
<span style="color:#FFF; font-size:24px;">12<?php 
// echo $observation_ageing; ?></span>
                            </div>

                        </div>

                    </div>
           </div>
     </div>   
       <br />
<div class="m-portlet  m-portlet--mobile" id="graph1">
<div class="m-stack__item m-brand  m-brand--skin-dark " style="width:100%; padding:5px; color:#fff; border-radius: 10px 10px 0px 0px; height:50px;">
 <div class="row">
 <div class="col-sm-12 col-md-12 col-lg-6">
   <span style="font-size:20px;">Planned Vs. Actual Checksheets Location Wise </span></div>
 <div class="col-sm-12 col-md-12 col-lg-3"> 
              <select class="form-control m-select2" name="loc1" id="loc1" >
	                                 <!--   <option value="">---Select Location----</option>-->
	                                    <?php
	                                    foreach ($location_list as $key => $value) {
	                                    ?>
	                                        <option value="<?=$value->location_id;?>"><?=$value->location_name;?></option>
	                                    <?php
	                                    }
	                                    ?>
          </select>
   </div>
   <div class="col-sm-12 col-md-12 col-lg-3">
<select class="form-control m-select2" name="monthyear1" id="monthyear1">
	                             <!--       <option value="">---Select Month----</option>
	-->                                    <?php
	                                    foreach ($month_year_list as $key => $value) {
	                                    ?>
                <option><?=$value->month_year;?></option>
	                                    <?php
	                                    }
	                                    ?>
	                        </select>
   </div>
   </div>
</div>
      <div class="panel-body">
         <div id="chart-1" style="width: 100%; height: 400px;"></div>
      </div>
</div>
<div class="m-portlet  m-portlet--mobile" id="graph2">
				<div  class="m-stack__item m-brand  m-brand--skin-dark " style="width:100%; padding:5px; color:#fff; border-radius: 10px 10px 0px 0px; height:50px;">
				<div class="row"><div class="col-sm-12 col-md-12 col-lg-6">
<span style="font-size:20px;">Planned Vs. Actual Checksheets User Wise</span></div>
 <div class="col-sm-12 col-md-12 col-lg-3"> 
              <select class="form-control m-select2" name="user1" id="user1" >
	                             <!--       <option value="">---Select Users----</option>
	-->                                    <?php
	                                    foreach ($users_list as $key => $value) {
	                                    ?>
	                                        <option value="<?=$value->user_id;?>"><?=$value->firstname." ".$value->lastname;?></option>
	                                    <?php
	                                    }
	                                    ?>
	                        </select>
                  </div><div class="col-sm-12 col-md-12 col-lg-3">
<select class="form-control m-select2" name="monthyear2" id="monthyear2">
	   <!--                                 <option value="">---Select Month----</option>
	-->                                    <?php
	                                    foreach ($month_year_list as $key => $value) {
	                                    ?>
	                                        <option><?=$value->month_year;?></option>
	                                    <?php
	                                    }
	                                    ?>
	                        </select>
                            </div>
                  </div>
</div>
			 <div class="panel-body">
                <div id="chart-2" style="width: 100%; height: 400px;"></div>
            </div><!-- <div align="center" id="chart-2">Graph will render here</div>-->
</div>
<div class="m-portlet  m-portlet--mobile" id="graph3">
			<div class="m-stack__item m-brand  m-brand--skin-dark " style="width:100%; padding:5px; color:#fff; border-radius: 10px 10px 0px 0px; height:50px;">
			<div class="row">
            <div class="col-lg-6">
<span style="font-size:20px;">Observation Status Location Wise</span></div>
 <div class="col-lg-3"> 
            <select class="form-control m-select2" name="loc3" id="loc3" >
	                                <!--    <option value="">---Select Location----</option>-->
	                                    <?php
	                                    foreach ($location_list as $key => $value) {
	                                    ?>
	                                        <option value="<?=$value->location_id;?>"><?=$value->location_name;?></option>
	                                    <?php
	                                    }
	                                    ?>
	                        </select>
              </div>
              <div class="col-sm-12 col-md-12 col-lg-3">
<select class="form-control m-select2" name="monthyear3" id="monthyear3">
	                               <!--     <option value="">---Select Month----</option>
	-->                                    <?php
	                                    foreach ($month_year_list as $key => $value) {
	                                    ?>
	                                        <option><?=$value->month_year;?></option>
	                                    <?php
	                                    }
	                                    ?>
	                        </select>
                            </div>
              </div>
</div>
		  <div class="panel-body">
                <div id="chart-3" style="width: 100%; height: 400px;"></div>
            </div>
</div>

		<div class="m-portlet m-portlet--mobile">
			<div class="m-portlet__head">
				<div class="m-portlet__head-caption">
					<div class="m-portlet__head-title">
						<span class="m-portlet__head-icon m--hide">
							<i class="la la-gear"></i>
						</span>
						<h3 class="m-portlet__head-text">
							Audit Deviation List
						</h3>
					</div>
				</div>
			</div>
			<div class="m-portlet__body">
				<table class="table table-striped table-bordered table-hover" id="" style="width:30%">
                    <thead>
                        <tr>
                            <th colspan="2">Sorting Panel<button class="btn default sorting_btn_table_notokaudit" style="float: right;line-height: 17px;">Apply</button></th>
                        </tr>
                    </thead>
                        <tr>
                            <td>From Date:
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <input class="form-control form-control-inline datepicker" size="16" type="text" id="datepicker_fromdate" name="fromdate" placeholder="Date" required="required" value="" />
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>To Date:
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <input class="form-control form-control-inline date-picker" size="16" type="text" id="datepicker_todate" name="todate" placeholder="Date" required="required" value="" />
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <tbody>
                    </tbody>
                </table>
				<div id="filter_div">
					<div class="form-group">
		                <span class="btn btn-blueButton resetFilter">Reset</span>
		            </div>
					<table class="table table-striped table-bordered table-hover" id="sample_1" width="100%">
						<thead>
							<tr>
				                <th>
				                  Audit date
				                </th>
								<th>
									Section Name
								</th>
								<th>
									Question
								</th>
								<th>
									Answer
								</th>
								<th>
									Answer Remark
								</th>
								<th>
									Answer Image
								</th>
								<th>
									Value
								</th>
								<th>
									Description
								</th>
								<th>
									Task Responsibility
								</th>
								<th>
									Target Date
								</th>
								<th>
									Counter Measure
								</th>
								<th>
									Task Remark
								</th>
								<th>
									Task Completion Date
								</th>
								<th>
									Approve Status
								</th>
								<th>
									Approve Date
								</th>
							</tr>
						</thead>
						<tbody>
							<?php
								if($audit_notok_list !=''){

									foreach ($audit_notok_list as $key => $value) {
							?>
							<tr>
				                <td>
				                  <?=date("d/m/Y",strtotime($value->created_at));?>
				                </td>
								<td>
									<?=$value->section_name;?>
								</td>
								<td>
									<?=$value->question_name;?>
								</td>
								<td>
									<?=$value->answer;?>
								</td>
								<td>
									<?=$value->answer_remark;?>
								</td>
								<td>
									<?php if($value->answer_image !=''){ ?>
									<img src="<?=site_url();?>uploads/answer_image/<?=$value->answer_image;?>" width="100">
									<?php } ?>
								</td>
								<td>
									<?=$value->is_value_comment;?>
								</td>
								<td>
									<?=$value->answer_description;?>
								</td>
								<th>
									<?=$value->task_responsibility_id;?>
								</th>
								<th>
									<?=$value->task_target_date !='0000-00-00' ? $value->task_target_date : "";?>
								</th>
								<th>
									<?=$value->task_counter_measure;?>
								</th>
								<th>
									<?=$value->task_remark;?>
								</th>
								<th>
									<?=$value->task_completion_date !='0000-00-00' ? $value->task_completion_date : "";?>
								</th>
								<th>
									<?=$value->approve_status;?>
								</th>
								<th>
									<?=$value->approve_date;?>
								</th>
							</tr>
							<?php
									}
								}
							?>
						</tbody>
					</table>
				</div>
				<!--end: Datatable -->
			</div>
		</div>
</div>

<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript" src="<?=site_url();?>assets/js/google_charts/loader.js"></script>
<script type="text/javascript">
	$('#user1').select2({
		placeholder:"Select User"
    });  
	$('#loc1, #loc3').select2({
		placeholder:"Select Location"
    });  
	$('#monthyear1, #monthyear2, #monthyear3').select2({
		placeholder:"Select Month"
    });

google.charts.load('current', {packages:['corechart', 'bar']});
google.charts.setOnLoadCallback();

////Graph1/////////////////////////
function ChecksheetLocationWise(monthyear1, loc1, title)
{
    var temp_title = title + ' ' + monthyear1;
    $.ajax({
        url:"<?php echo base_url(); ?>admin/DashboardController/fetch_graph1_data",
        method:"GET",
        data:{monthyear1:monthyear1,loc1:loc1},
        dataType:"JSON",
        success:function(data)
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
    data.addColumn('number', 'Planned Count');

    $.each(jsonData, function(i, jsonData){
        var name = jsonData.name;
        var planned = parseInt($.trim(jsonData.planned));
        data.addRows([[name, planned]]);
    });

    var options = {
        //title:chart_main_title,
        hAxis: {
            title: "Checksheets"
        },
        vAxis: {
            title: 'Submission'
        },
        chartArea:{width:'80%',height:'75%'},
		//seriesType: 'bars',
		bar: {groupWidth: "5%"},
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

$(document).ready(function(){
    $('#monthyear1,#loc1').change(function(){
       var loc1 =$('#loc1').val();; 
       var monthyear1 =$('#monthyear1').val();
        if(loc1 != '' && monthyear1 != '')
        {
            ChecksheetLocationWise(monthyear1, loc1, 'Actual CheckSheet Location Wise For ');
        }
		/*else{
            alert("Please Select Location & Month !");
        }*/
    });
});

$(document).ready(function(){
    $('#monthyear1,#loc1').ready(function(){
       var loc1 =$('#loc1').val();; 
       var monthyear1 =$('#monthyear1').val();
        if(loc1 != '' && monthyear1 != '')
        {
            ChecksheetLocationWise(monthyear1, loc1, 'Actual CheckSheet Location Wise For ');
        }
		/*else{
            alert("Please Select Location & Month !");
        }*/
    });
});
////End of Graph1/////////////////////////
////Graph2/////////////////////////
function ChecksheetUserWise(monthyear2, user1, title)
{
    var temp_title = title + ' ' + monthyear2;

    $.ajax({
        url:"<?php echo base_url(); ?>admin/DashboardController/fetch_graph2_data",
        method:"GET",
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
    data.addColumn('number', 'Planned Count');

    $.each(jsonData, function(i, jsonData){
        var name = jsonData.name;
        var planned = parseInt($.trim(jsonData.planned));
        data.addRows([[name, planned]]);
    });

    var options = {
        //title:chart_main_title,
        hAxis: {
            title: "Checksheets"
        },
        vAxis: {
            title: 'Submission'
        },
        chartArea:{width:'80%',height:'75%'},
		bar: {groupWidth: "5%"},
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
       var user1 =$('#user1').val();; 
       var monthyear2 =$('#monthyear2').val();
        if(user1 != '' && monthyear2 != '')
        {
            ChecksheetUserWise(monthyear2, user1, 'Actual CheckSheet User Wise For ');
        }
		/*else{
            alert("Please Select User & Month !");
        }*/
    });
});

$(document).ready(function(){
    $('#monthyear2,#user1').ready(function(){
       var user1 =$('#user1').val();; 
       var monthyear2 =$('#monthyear2').val();
        if(user1 != '' && monthyear2 != '')
        {
            ChecksheetUserWise(monthyear2, user1, 'Actual CheckSheet User Wise For ');
        }
		/*else{
            alert("Please Select User & Month !");
        }*/
    });
});
////End Of Graph2/////////////////////////
////Graph3/////////////////////////
function ObservationLocationWise(monthyear3, loc3, title)
{
    var temp_title = title + ' ' + monthyear3;
    $.ajax({
        url:"<?php echo base_url(); ?>admin/DashboardController/fetch_graph3_data",
        method:"GET",
        data:{monthyear3:monthyear3,loc3:loc3},
        dataType:"JSON",
        success:function(data)
        {
            drawObservationLocationWise(data, temp_title);
        }
    })
}

function drawObservationLocationWise(chart_data, chart_main_title)
{
    var jsonData = chart_data;
    var data = new google.visualization.DataTable();
    data.addColumn('string', 'Checksheets');
    data.addColumn('number', 'Submission');

    $.each(jsonData, function(i, jsonData){
        var name = jsonData.name;
        var actual = parseInt($.trim(jsonData.actual));
        data.addRows([[name, actual]]);
    });

    var options = {
       // title:chart_main_title,
        hAxis: {
            title: "NC Points"
        },
        vAxis: {
            title: 'Submission'
        },
        chartArea:{width:'80%',height:'75%'},
		bar: {groupWidth: "5%"},
		vAxis: {
               gridlines: {
                color: 'transparent'
				},
				format: '0',
				minValue: '0'
			}
	};
    var chart = new google.visualization.ColumnChart(document.getElementById('chart-3'));
	chart.draw(data, options);
}

$(document).ready(function(){
    $('#monthyear3,#loc3').change(function(){
       var loc3 =$('#loc3').val(); 
       var monthyear3 =$('#monthyear3').val();
        if(loc3 != '' && monthyear3 != '')
        {
            ObservationLocationWise(monthyear3, loc3, 'Observation Location Wise For ');
        }
		/*else{
            alert("Please Select Location & Month !");
        }*/
    });
});
$(document).ready(function(){
    $('#monthyear3,#loc3').ready(function(){
       var loc3 =$('#loc3').val(); 
       var monthyear3 =$('#monthyear3').val();
        if(loc3 != '' && monthyear3 != '')
        {
            ObservationLocationWise(monthyear3, loc3, 'Observation Location Wise For ');
        }
		/*else{
            alert("Please Select Location & Month !");
        }*/
    });
});
////End Of Graph3/////////////////////////
////Graph4/////////////////////////



////End Of Graph4/////////////////////////
</script>
<!-- datatable export -->
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js "></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js "></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>

    <!-- datatable old required js -->
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/TableTools/js/dataTables.tableTools.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/Scroller/js/dataTables.scroller.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/plugins/bootstrap/dataTables.bootstrap.js"></script>

<!--  end  -->

<script type="text/javascript">
    $('#sample_1').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
	        {
	            extend: 'excel',
	            text: 'Export to excel',
	            key: {
	                key: 'p',
	                altkey: true
	            }
	        }
	    ]
    } );

    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	order: [],
	        dom: 'lBfrtip',
	        "scrollX": true,
	        buttons: [
		        {
		            extend: 'excel',
		            text: 'Export to excel',
		            key: {
		                key: 'p',
		                altkey: true
		            }
		        }
		    ]
	    });
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>
<script type="text/javascript">
	$('#datepicker_fromdate').datepicker();
	$('#datepicker_todate').datepicker();
</script>

<script type="text/javascript">

    $('.sorting_btn_table_notokaudit').on('click',function(e){

        e.preventDefault();

        var fromdate = jQuery('input[name=fromdate').val();
        var todate = jQuery('input[name=todate]').val();

        if(fromdate !='' && todate !='')
        {
            $.ajax({
                type: 'GET',
                url: site_url+"admin/DashboardController/dashboardDeviationFilter",
                data : {fromdate:fromdate,todate:todate},
                success: function (data)
                {
                    $("#filter_div").html(data);
                }
            });
        }
        else{
            alert("Please Select Date");
        }
    });    
</script>