<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

   foreach ($observation as $key => $value) 
   { 
   $total_observation=$value->total_observation;
   $total_deviation=$value->total_deviation;
   $nc_closed=$value->nc_closed;
   $nc_pending=$value->nc_pending;
   $nc_pending_gt_15=$value->nc_pending_gt_15;
   $total_critical_deviation=$value->total_critical_deviation;
   $critical_nc_closed=$value->critical_nc_closed;
   $critical_nc_pending=$value->critical_nc_pending;
   $critical_nc_pending_gt_15=$value->critical_nc_pending_gt_15;
   $total_checkpoints=$value->total_checkpoints;
   $adherence=$value->adherence;
   }
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="<?=site_url();?>assets/css/colorbox.css" />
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

	<!-- filter area : Kiran (03012020) -->
		<div class="row">
      		<div class="col-md-12 row">

      			<?php if($user_role == 4) { ?>
	      		<div class="col-md-4">
		      		<div class="form-group">
						Plant
						<select class="form-control m-select2" id="plantIdDashboard">
							<option>--Select Plant---</option>
							<?php
								$plant_data = $this->PlantModel->getPlantList($SITE_ID);
								foreach ($plant_data as $key => $value) {
							?>
								<option value="<?=$value->plant_id;?>"><?=$value->plant_name;?></option>
							<?php
								}
							?>

						</select>
					</div>
				</div>
				<?php } ?>

				<?php if($user_role == 4 || $user_role == 5) { ?>
				<div class="col-md-4">
		      		<div class="form-group">
						Area
						<select class="form-control m-select2" id="departmentList">
							<option>--Select Area---</option>
							<?php
								$department_data = $this->DepartmentModel->departmentListPlantWise($PLANT_ID);
								foreach ($department_data as $key => $value) {
							?>
								<option value="<?=$value->department_id;?>"><?=$value->department_name;?></option>
							<?php
								}
							?>
						</select>
					</div>
				</div>
				<?php } ?>

				<?php if($user_role == 4 || $user_role == 5) { ?>
				<div class="col-md-4">
		      		<div class="form-group">
						Location
						<select class="form-control m-select2" id="locationIdDashboard">
							<option>--Select Location---</option>
						</select>
					</div>
				</div>
				<?php } ?>

            <?php if($user_role == 6) { ?>
            <div class="col-md-4">
                  <div class="form-group">
                  Location
                  <select class="form-control m-select2" id="locationIdDashboard">
                     <option>--Select Location---</option>
                     <?php
                        $location_data = $this->LocationModel->getDepartmentAdminLocations($login_id);
                        foreach ($location_data as $key => $value) {
                     ?>
                        <option value="<?=$value->location_id;?>"><?=$value->location_name;?></option>
                     <?php
                        }
                     ?>
                  </select>
               </div>
            </div>
            <?php } ?>
				
	      	</div>
	  	</div>

  	<!-- end  -->

   <div class="card-box" align="center">
      <div class="row">
         <div class="col-sm-12 col-md-12 col-lg-3   ">
            <div class="card-box" style="background-color:#FF860D;padding:20px;  border-radius:10px;">
               <div class="bg-icon float-left"> <i class="flaticon-folder-2" style="color:#fff; font-size:2rem;"></i> 
               </div>
               <div class="text-right">
                  <a href="#" onclick="openColorBox(2);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Audit Adherence</span>
                  </a>
                  <br>
                  <span style="color:#FFF; font-size:24px;"><?php echo $adherence; ?> %</span> 
               </div>
            </div>
         </div>
         <div class="col-sm-12 col-md-12 col-lg-3 ">
            <div class="card-box" style="background-color:#26DA87;padding:20px; border-radius:10px;">
               <div class="bg-icon float-left"> <i class="flaticon-clipboard" style="color:#fff; font-size:2rem;"></i>
               </div>
               <div class="text-right">
                  <!--onclick="openColorBox(1);"-->
                  <a href="#" onclick="openColorBoxgraph(1)" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Check Points</span>
                  </a>
                  <br>
                  <span style="color:#FFF; font-size:24px;"><?php echo $total_checkpoints; ?></span>
               </div>
            </div>
         </div>
         <div class="col-sm-12 col-md-12 col-lg-3 ">
            <div class="card-box" style="padding:20px;border-radius:10px; background-color:#1F34F5;">
               <div class="bg-icon float-left"> <i class="flaticon-graph" style="color:#fff; font-size:2rem;"></i>
               </div>
               <div class="text-right">	<a href="#" onclick="openColorBox(5);" style="text-decoration:none; font-size:16px; color:#fff;"><span>Total Observations</span>
                  </a>
                  <br>
                  <span style="color:#FFF; font-size:24px;"><?php echo $total_observation; ?></span>
               </div>
            </div>
         </div>
         <div class="col-sm-12 col-md-12 col-lg-3  ">
            <div class="card-box " style="padding:20px;border-radius:10px;background-color:#F94476;">
               <div class="bg-icon float-left"> <i class="flaticon-diagram" style="color:#fff; font-size:2rem;"></i>
               </div>
               <div class="text-right">
                  <a href="#" onclick="openColorBox(6);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Critical Observation</span>
                  </a>
                  <br>
                  <span style="color:#FFF; font-size:24px;"><?php 
                     echo $total_critical_deviation;?></span>
               </div>
            </div>
         </div>
      </div>
      <br />
      <div class="row" align="center">
         <div class="col-sm-12 col-md-12 col-lg-3 ">
            <div class="card-box" style="background-color:#00a2ff;padding:20px;border-radius:10px;">
               <div class="bg-icon float-left"> <i class="flaticon-list-1" style="color:#fff; font-size:2rem;"></i>
               </div>
               <div class="text-right">
                  <a href="#" onclick="openColorBox(3);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Deviation</span>
                  <br>
                  <span style="color:#FFF; font-size:24px;"><?php echo $total_deviation; ?></span>
                  </a>
               </div>
            </div>
         </div>
         <div class="col-sm-12 col-md-12 col-lg-3   ">
            <div class="card-box" style="background-color:#FF860D;padding:20px;  border-radius:10px;">
               <div class="bg-icon float-left"> <i class="flaticon-folder-2" style="color:#fff; font-size:2rem;"></i> 
               </div>
               <div class="text-right">
                  <a href="#" onclick="openColorBox(2);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Closed NCs</span>
                  </a>
                  <br>
                  <span style="color:#FFF; font-size:24px;"><?php echo $nc_closed; ?></span> 
               </div>
            </div>
         </div>
         <div class="col-sm-12 col-md-12 col-lg-3 ">
            <div class="card-box" style="background-color:#26DA87;padding:20px; border-radius:10px;">
               <div class="bg-icon float-left"> <i class="flaticon-clipboard" style="color:#fff; font-size:2rem;"></i>
               </div>
               <div class="text-right">
                  <!--onclick="openColorBox(1);"-->
                  <a href="#" onclick="openColorBoxgraph(1)" style="text-decoration:none; font-size:16px; color:#fff;"> <span> Pending NCs</span>
                  </a>
                  <br>
                  <span style="color:#FFF; font-size:24px;"><?php echo $nc_pending; ?></span>
               </div>
            </div>
         </div>
         <div class="col-sm-12 col-md-12 col-lg-3 ">
            <div class="card-box" style="padding:20px;border-radius:10px; background-color:#1F34F5;">
               <div class="bg-icon float-left"> <i class="flaticon-graph" style="color:#fff; font-size:2rem;"></i>
               </div>
               <div class="text-right">	<a href="#" onclick="openColorBox(5);" style="text-decoration:none; font-size:16px; color:#fff;"><span>Pending NCs <font size="-2">(>15 Days)</font></span>
                  </a>
                  <br>
                  <span style="color:#FFF; font-size:24px;"><?php echo $nc_pending_gt_15; ?></span>
               </div>
            </div>
         </div>
      </div>
   </div>
   <br />
   <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-3  ">
         <div class="card-box " style="padding:20px;border-radius:10px;background-color:#F94476;">
            <div class="bg-icon float-left"> <i class="flaticon-diagram" style="color:#fff; font-size:2rem;"></i>
            </div>
            <div class="text-right">
               <a href="#" onclick="openColorBox(6);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Critical Deviation</span>
               </a>
               <br>
               <span style="color:#FFF; font-size:24px;"><?php 
                  echo $total_critical_deviation; ?></span>
            </div>
         </div>
      </div>
      <div class="col-sm-12 col-md-12 col-lg-3 ">
         <div class="card-box" style="background-color:#00a2ff;padding:20px;border-radius:10px;">
            <div class="bg-icon float-left"> <i class="flaticon-list-1" style="color:#fff; font-size:2rem;"></i>
            </div>
            <div class="text-right">
               <a href="#" onclick="openColorBox(3);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Critical NCs Closed</span>
               <br>
               <span style="color:#FFF; font-size:24px;"><?php echo $critical_nc_closed; ?></span>
               </a>
            </div>
         </div>
      </div>
      <div class="col-sm-12 col-md-12 col-lg-3   ">
         <div class="card-box" style="background-color:#FF860D;padding:20px;  border-radius:10px;">
            <div class="bg-icon float-left"> <i class="flaticon-folder-2" style="color:#fff; font-size:2rem;"></i> 
            </div>
            <div class="text-right">
               <a href="#" onclick="openColorBox(2);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Critical NCs Pending</span>
               </a>
               <br>
               <span style="color:#FFF; font-size:24px;"><?php echo $critical_nc_pending; ?></span> 
            </div>
         </div>
      </div>
      <div class="col-sm-12 col-md-12 col-lg-3 ">
         <div class="card-box" style="background-color:#26DA87;padding:20px; border-radius:10px;">
            <div class="bg-icon float-left"> <i class="flaticon-clipboard" style="color:#fff; font-size:2rem;"></i>
            </div>
            <div class="text-right">
               <!--onclick="openColorBox(1);"-->	<a href="#" onclick="openColorBoxgraph(1)" style="text-decoration:none; font-size:16px; color:#fff;"><span>Critical NCs Pend.<font size="-2">(>15 Days)</font></span
                  ></a>
               <br>
               <span style="color:#FFF; font-size:24px;"><?php echo $critical_nc_pending_gt_15; ?> </span>
            </div>
         </div>
      </div>
   </div>
   <br />
   <div class="m-portlet  m-portlet--mobile" id="graph0">
      <div class="m-stack__item m-brand  m-brand--skin-dark " style="width:100%; padding:5px; color:#fff; border-radius: 10px 10px 0px 0px; height:50px;">
         <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6"> <span style="font-size:16px;">Total NCs Trend Location Wise </span>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-3">
               <select class="form-control m-select2" name="loc0" id="loc0">
                  <option value="0">All Location</option>
                  <?php foreach ($location_list as $key=>$value) { ?>
                  <option value="<?=$value->location_id;?>">
                     <?=$value->location_name;?>
                  </option>
                  <?php } ?>
               </select>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-3">
               <select class="form-control m-select2" name="monthyear0" id="monthyear0">
                  <option value="">---Select Year----</option>
                  <?php foreach ($years_list as $key=>$value) { ?>
                  <option <?php if($value->month_year==date("Y")) echo "selected" ;?> >
                     <?=$value->month_year; ?>
                  </option>
                  <?php } ?>
               </select>
            </div>
         </div>
      </div>
      <div class="panel-body">
         <div id="chart-0" style="width: 100%; height: 400px;"></div>
      </div>
   </div>
   <div class="m-portlet  m-portlet--mobile" id="graph1">
      <div class="m-stack__item m-brand  m-brand--skin-dark " style="width:100%; padding:5px; color:#fff; border-radius: 10px 10px 0px 0px; height:50px;">
         <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6"> <span style="font-size:16px;">Planned Vs. Actual Checksheets Location Wise </span>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-3">
               <select class="form-control m-select2" name="loc1" id="loc1">
                  <option value="0">All Location</option>
                  <?php foreach ($location_list as $key=>$value) { ?>
                  <option value="<?=$value->location_id;?>">
                     <?=$value->location_name;?>
                  </option>
                  <?php } ?>
               </select>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-3">
               <select class="form-control m-select2" name="monthyear1" id="monthyear1">
                  <option value="">---Select Month----</option>
                  <?php foreach ($month_year_list as $key=>$value) { ?>
                  <option <?php if($value->month_year==date("m-Y")) echo "selected" ;?> >
                     <?=$value->month_year;?>
                  </option>
                  <?php } ?>
               </select>
            </div>
         </div>
      </div>
      <div class="panel-body">
         <div id="chart-1" style="width: 100%; height: 400px;"></div>
      </div>
   </div>
   <div class="m-portlet  m-portlet--mobile" id="graph2">
      <div class="m-stack__item m-brand  m-brand--skin-dark " style="width:100%; padding:5px; color:#fff; border-radius: 10px 10px 0px 0px; height:50px;">
         <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6">
               <span style="font-size:16px;">Planned Vs. Actual Checksheets User Wise</span>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-3">
               <select class="form-control m-select2" name="user1" id="user1">
                  <option value="0">All Users</option>
                  <?php foreach ($users_list as $key=>$value) { ?>
                  <option value="<?=$value->user_id;?>">
                     <?=$value->firstname." ".$value->lastname;?>
                  </option>
                  <?php } ?>
               </select>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-3">
               <select class="form-control m-select2" name="monthyear2" id="monthyear2">
                  <option value="">---Select Month----</option>
                  <?php foreach ($month_year_list as $key=>$value) { ?>
                  <option <?php if($value->month_year==date("m-Y")) echo "selected" ;?> >
                     <?=$value->month_year;?>
                  </option>
                  <?php } ?>
               </select>
            </div>
         </div>
      </div>
      <div class="panel-body">
         <div id="chart-2" style="width: 100%; height: 400px;"></div>
      </div>
   </div>
   <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-6 ">
         <div class="m-portlet  m-portlet--mobile" id="graph3">
            <div class="m-stack__item m-brand  m-brand--skin-dark " style="width:100%; padding:5px; color:#fff; border-radius: 10px 10px 0px 0px; height:50px;">
               <div class="row">
                  <div class="col-sm-12 col-md-12 col-lg-6"> <span style="font-size:16px;">Planned Vs. Actual</span>
                  </div>
                  <div class="col-sm-12 col-md-12 col-lg-3">
                     <select class="form-control m-select2" name="loc3" id="loc3">
                        <option value="0">All Location</option>
                        <?php foreach ($location_list as $key=>$value) { ?>
                        <option value="<?=$value->location_id;?>">
                           <?=$value->location_name;?>
                        </option>
                        <?php } ?>
                     </select>
                  </div>
                  <div class="col-sm-12 col-md-12 col-lg-3">
                     <select class="form-control m-select2" name="monthyear3" id="monthyear3">
                        <option value="">---Select Month----</option>
                        <?php foreach ($month_year_list as $key=>$value) { ?>
                        <option <?php if($value->month_year==date("m-Y")) echo "selected" ;?> >
                           <?=$value->month_year;?>
                        </option>
                        <?php } ?>
                     </select>
                  </div>
               </div>
            </div>
            <div class="panel-body">
               <div id="chart-3" style="width: 100%; height: 400px;"></div>
            </div>
         </div>
      </div>
      <div class="col-sm-12 col-md-12 col-lg-6 ">
         <div class="m-portlet  m-portlet--mobile" id="graph4">
            <div class="m-stack__item m-brand  m-brand--skin-dark " style="width:100%; padding:5px; color:#fff; border-radius: 10px 10px 0px 0px; height:50px;">
               <div class="row">
                  <div class="col-sm-12 col-md-12 col-lg-6">
                     <span style="font-size:16px;">Planned Vs. Actual</span>
                  </div>
                  <div class="col-sm-12 col-md-12 col-lg-3">
                     <select class="form-control m-select2" name="user4" id="user4">
                        <option value="0">All Users</option>
                        <?php foreach ($users_list as $key=>$value) { ?>
                        <option value="<?=$value->user_id;?>">
                           <?=$value->firstname." ".$value->lastname;?>
                        </option>
                        <?php } ?>
                     </select>
                  </div>
                  <div class="col-sm-12 col-md-12 col-lg-3">
                     <select class="form-control m-select2" name="monthyear4" id="monthyear4">
                        <option value="">---Select Month----</option>
                        <?php foreach ($month_year_list as $key=>$value) { ?>
                        <option <?php if($value->month_year==date("m-Y")) echo "selected" ;?> >
                           <?=$value->month_year;?>
                        </option>
                        <?php } ?>
                     </select>
                  </div>
               </div>
            </div>
            <div class="panel-body">
               <div id="chart-4" style="width: 100%; height: 400px;"></div>
            </div>
         </div>
      </div>
   </div>
   <!--<div class="m-portlet  m-portlet--mobile" id="graph3">
      <div class="m-stack__item m-brand  m-brand--skin-dark " style="width:100%; padding:5px; color:#fff; border-radius: 10px 10px 0px 0px; height:50px;">
      
      <div class="row">
      
               <div class="col-lg-6">
      
      <span style="font-size:16px;">Observation Status Location Wise</span></div>
      
      <div class="col-lg-3"> 
      
               <select class="form-control" name="loc3" id="loc3" >
      
                                        <option value="">---Select Location----</option>
      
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
      
      <select class="form-control" name="monthyear3" id="monthyear3">
      
                                        <option value="">---Select Month----</option>
      
                                        <?php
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
      
      </div>-->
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
                  <th colspan="2">Sorting Panel
                     <button class="btn default sorting_btn_table_notokaudit" style="float: right;line-height: 17px;">Apply</button>
                  </th>
               </tr>
            </thead>
            <tr>
               <td>From Date:</td>
               <td>
                  <div class="form-group">
                     <div class="col-md-12">
                        <input class="form-control form-control-inline datepicker" size="16" type="text" id="datepicker_fromdate" name="fromdate" placeholder="Date" required="required" value="" />
                     </div>
                  </div>
               </td>
            </tr>
            <tr>
               <td>To Date:</td>
               <td>
                  <div class="form-group">
                     <div class="col-md-12">
                        <input class="form-control form-control-inline date-picker" size="16" type="text" id="datepicker_todate" name="todate" placeholder="Date" required="required" value="" />
                     </div>
                  </div>
               </td>
            </tr>
            <tbody></tbody>
         </table>
         <div id="filter_div">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table class="table table-striped table-bordered table-hover" id="sample_1" width="100%">
               <thead>
                  <tr>
                     <th>Audit date</th>
                     <th>Auditor Name</th>
                     <th>Section Name</th>
                     <th>Location Name</th>
                     <th>Question</th>
                     <th>Answer</th>
                     <th>Answer Remark</th>
                     <th>Answer Image</th>
                     <th>Value</th>
                     <th>Description</th>
                     <th>Task Responsibility</th>
                     <th>Target Date</th>
                     <th>Counter Measure</th>
                     <th>Task Remark</th>
                     <th>Task Completion Date</th>
                     <th>Approve Status</th>
                     <th>Approve Date</th>
                  </tr>
               </thead>
               <tbody>
                  <?php if($audit_notok_list !='' ){ foreach ($audit_notok_list as $key=>$value) { 
                     ?>
                  <tr>
                     <td>
                        <?=date( "d/m/Y",strtotime($value->created_at));?>
                     </td>
                     <td>
                        <?=$value->firstname." ".$value->lastname;?>
                     </td>
                     <td>
                        <?=$value->section_name;?>
                     </td>
                     <td>
                        <?=$value->location_name;?>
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
                  <?php } } ?>
               </tbody>
            </table>
         </div>
         <!--end: Datatable -->
      </div>
   </div>
</div>
<?php $this->load->view("layout/footer");?>
<!---Google Charts JS -->
<script type="text/javascript" src="<?=site_url();?>assets/js/google_charts/loader.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/js/serverJS/chart_dashboard.js"></script>
<!---End of Google Charts JS -->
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

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<!--  end  -->
<script type="text/javascript">
   $('#plantIdDashboard').select2({
      placeholder:"Select Plant"
    });  
   $('#departmentList').select2({
      placeholder:"Select Area"
    });
    $('#locationIdDashboard').select2({
      placeholder:"Select Location"
    });
    $('#loc0, #loc1, #loc3').select2({
      placeholder:"Select Location"
    });  
    $('#monthyear0, #monthyear1, #monthyear2, #monthyear3, #monthyear4').select2({
      placeholder:"Select Month"
    });    
    $('#user1, #user4').select2({
      placeholder:"Select User"
    });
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
<script src="<?=site_url();?>assets/js/popupjs/jquery.colorbox-min.js"></script>
<script src="<?=site_url();?>assets/js/popupjs/jquery.colorbox.js"></script>

<script type="text/javascript">
	$("#plantIdDashboard").on("change",function(e){
		e.preventDefault();
		var plant_id = $(this).val();
		getDepartmentList(plant_id);
	});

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
		    	$('#locationIdDashboard').append($("<option></option>").attr("value",'').text("---Select Location---"));              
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


</script>
<script type="text/javascript">
   $(".dashboardMenu").addClass("m-menu__item--active");
</script>