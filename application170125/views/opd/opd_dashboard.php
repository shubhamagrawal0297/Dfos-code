<?php 
	$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
	$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
	$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
	$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

	$this->load->view("layout/header");
?>
<style type="text/css">
	.dashboard_view {
		/*border: 2px solid;
		border-color:#006;*/
	    padding: 21px;
	    margin-left: 6%;
	    text-align: center;
	    margin-bottom: 3%;
	    cursor: pointer;
	    border-radius: 8%;
		margin-top: 4%;
	    color: white;
	    font-size: 16px;
	    text-transform: uppercase;
		background-color:#002d62;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--tab">
		<div class="row">
			<div class="col-md-12 row" style="margin-top: 16px;margin-left: 10px;">
				<div class="col-sm-4 col-md-4 col-lg-3">
					<div class="card-box" style="background-color:#52C0C0;padding:20px; border-radius:10px;">
						<div class="bg-icon float-left"> <i class="flaticon-users" style="color:#fff; font-size:2rem;"></i>
						</div>
						<div class="text-right">
							<!--onclick="openColorBox(1);"-->
							<a href="javascript:void(0)" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Number Of Visits</span>
							</a>
							<br>
							<span style="color:#FFF; font-size:24px;" id="total_visit"><?=(!empty($num_visit) ? $num_visit : 0);?></span>
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4 col-lg-3 ">
					<div class="card-box" style="background-color: #EE6082;padding:20px;border-radius:10px;">
						<div class="bg-icon float-left"> <i class="flaticon-clipboard" style="color:#fff; font-size:2rem;"></i>
						</div>
						<div class="text-right">
							<!--onclick="openColorBox(1);"-->
							<a href="javascript:void(0)" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total No Of Severe Cases</span>
							</a>
							<br>
							<span style="color:#FFF; font-size:24px;" id="severe_case"><?=(!empty($total_serious_case) ? $total_serious_case : 0);?></span>
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4 col-lg-6 ">
					<form method="get" action="<?=site_url('admin/dashboard/opd')?>" >
						<input type="hidden" name="module_id" value="<?=$module_id;?>">
						<div class="row">
							<div class="col-sm-4 col-md-4 col-lg-4 ">
								<select class="form-control m-input" autocomplete="off" name="month" id="month" style="margin-top: 30px;">
									<?php $currentMonth = date("m"); ?>			
									<option value="">--Select Month--</option>
									<option value='01' <?php if ($month == '01') echo 'selected';  ?>>Janaury</option>
									<option value='02' <?php if ($month == '02') echo 'selected'; ?>>February</option>
									<option value='03' <?php if ($month == '03') echo 'selected'; ?>>March</option>
									<option value='04' <?php if ($month == '04') echo 'selected'; ?>>April</option>
									<option value='05' <?php if ($month == '05') echo 'selected'; ?>>May</option>
									<option value='06' <?php if ($month == '06') echo 'selected'; ?>>June</option>
									<option value='07' <?php if ($month == '07') echo 'selected'; ?>>July</option>
									<option value='08' <?php if ($month == '08') echo 'selected'; ?>>August</option>
									<option value='09' <?php if ($month == '09') echo 'selected'; ?>>September</option>
									<option value='10' <?php if ($month == '10') echo 'selected'; ?>>October</option>
									<option value='11' <?php if ($month == '11') echo 'selected'; ?>>November</option>
									<option value='12' <?php if ($month == '12') echo 'selected'; ?>>December</option>
								</select>
							</div>				
							<div class="col-sm-4 col-md-4 col-lg-4">
								<select class="form-control m-input" autocomplete="off" name="year" id="year" style="margin-top: 30px;">
									<?php 
									$date_future = date("Y", strtotime('-5 year'));
									$date_year = date("Y");
									for($i = $date_year;$i > $date_future; $i--){ ?>
										<option value="<?=$i;?>" <?=($year == $i ? 'selected' : '');?> ><?=$i;?></option>
									<?php } ?>
								</select>
							</div>
							<div class="col-sm-4 col-md-4 col-lg-4">
								<input type="submit" value="Apply" id="filter_data" class="btn btn-success" style="margin-top: 30px;">
							</div>
						</div>
					</form>
				</div>
			</div>
			<div class="col-md-12" style="margin-top: 25px;">
				<div style="padding:20px; /*text-align:center;*/ margin:20px;">
					<p style="font-size: 15px;font-weight: 600;">Symptoms Wise Trend</p><br><br>
					<canvas id="sysmtoms"></canvas>
				</div>
			</div>
			<div class="col-md-12" style="margin-top: 25px;">
				<div style="padding:20px; /*text-align:center;*/ margin:20px;">
					<p style="font-size: 15px;font-weight: 600;">Patient Visit Record</p><br>
					<canvas id="department"></canvas>
				</div>
			</div>
			<div class="col-md-12" style="margin-top: 25px;">
				<div style="padding:20px; /* text-align:center; */ margin:20px;">
					<p style="font-size: 15px;font-weight: 600;">Department Wise Trend</p><br>
					<canvas id="revisit"></canvas>
				</div>
			</div>
			<div class="col-md-12">
				<div style="padding:20px;/* text-align:center; */margin:20px;">
					<p style="font-size: 15px;font-weight: 600;">Month Wise Visit</p><br>
					<canvas id="month_wise_visit"></canvas>
				</div>
			</div>
		</div>
	</div>
</div>


<?php $this->load->view("layout/footer");?>
<script type="text/javascript">
	function getRandomColor() {
        const colorsArray = ["rgba(255, 99, 132, 0.2)","rgba(54, 162, 235, 0.2)","rgba(255, 206, 86, 0.2)","rgba(75, 192, 192, 0.2)","rgba(153, 102, 255, 0.2)","rgba(255, 159, 64, 0.2)"];
        const random = Math.floor(Math.random() * colorsArray.length);
        return colorsArray[random];
    }
    function getRandomBorderColor(back_color){
        var objArray = {"rgba(255, 99, 132, 0.2)":"rgba(255, 99, 132, 1)", "rgba(54, 162, 235, 0.2)":"rgba(54, 162, 235, 1)","rgba(255, 206, 86, 0.2)":"rgba(255, 206, 86, 1)","rgba(75, 192, 192, 0.2)":"rgba(75, 192, 192, 1)","rgba(153, 102, 255, 0.2)":"rgba(153, 102, 255, 1)","rgba(255, 159, 64, 0.2)":"rgba(255, 159, 64, 1)"};
        return objArray[back_color];
    }
	// Bar chart
	var labels_list = [];
	var data_list = [];
	var background_color_arr = [];
	var border_color_arr = [];
	<?php if(!empty($symptoms_data)) : ?>
		<?php foreach ($symptoms_data as $key => $row) { ?>
			var back_ground_color = getRandomColor();
            var border_color = getRandomBorderColor(back_ground_color);
            background_color_arr.push(back_ground_color);
            border_color_arr.push(border_color);
			labels_list.push('<?=$row->tag_name;?>');
			data_list.push('<?=$row->total_visit;?>');
		<?php } ?>
	<?php endif; ?>
	new Chart(document.getElementById("sysmtoms"), {
	    type: 'bar',
	    data: {
	      labels: labels_list,
	      datasets: [
	        {
	          label: "Symptoms Wise Trend",
	          backgroundColor: background_color_arr,
	          borderColor : border_color_arr,
	          data: data_list
	        }
	      ]
	    },
	    options: {
	      	legend: { display: false },
	      	scales: {
	            xAxes: [{
	                    display: true,
	                    scaleLabel: {
	                        display: true,
	                        labelString: 'Symptoms'
	                    }
	                }],
	            yAxes: [{
	                    display: true,
	                    scaleLabel: {
	                        display: true,
	                        labelString: 'Symptoms Wise Count'
	                    },
	                    ticks: {
	                        beginAtZero: true
	                    }
	                }]
	        },

	      title: {
	        display: true,
	        text: 'Symptoms Wise Trend'
	      }
	    }
	});

	// Bar chart
	var emp_list = [];
	var emp_visit_count = [];
	var background_color_arr = [];
	var border_color_arr = [];
	<?php if(!empty($patient_visit)) : ?>
		<?php foreach ($patient_visit as $key => $row) { ?>
			var back_ground_color = getRandomColor();
            var border_color = getRandomBorderColor(back_ground_color);
            background_color_arr.push(back_ground_color);
            border_color_arr.push(border_color);
			emp_list.push('<?=$row->employee_name;?>');
			emp_visit_count.push('<?=$row->total_visit;?>');
		<?php } ?>
	<?php endif; ?>
	new Chart(document.getElementById("department"), {
	    type: 'bar',
	    data: {
	      labels: emp_list,
	      datasets: [
	        {
	          label: "Patient Visit Record",
	          backgroundColor: background_color_arr,
	          borderColor : border_color_arr,
	          data: emp_visit_count
	        }
	      ]
	    },
	    options: {
	      	legend: { display: false },
	      	scales: {
	            xAxes: [{
	                    display: true,
	                    scaleLabel: {
	                        display: true,
	                        labelString: 'Patients'
	                    }
	                }],
	            yAxes: [{
	                    display: true,
	                    scaleLabel: {
	                        display: true,
	                        labelString: 'Patient Wise Count'
	                    },
	                    ticks: {
	                        beginAtZero: true
	                    }
	                }]
	        },
	      	title: {
	        	display: true,
	        	text: 'Patient Visit Record'
	      	}
	    }
	});


	// revisit
	var dep_list = [];
	var dep_visit_count = [];
	var background_color_arr = [];
	var border_color_arr = [];
	<?php if(!empty($department_visit)) : ?>
		<?php foreach ($department_visit as $key => $row) { ?>
			var back_ground_color = getRandomColor();
            var border_color = getRandomBorderColor(back_ground_color);
            background_color_arr.push(back_ground_color);
            border_color_arr.push(border_color);
			dep_list.push('<?=$row->department_name;?>');
			dep_visit_count.push('<?=$row->total_visit;?>');
		<?php } ?>
	<?php endif; ?>
	new Chart(document.getElementById("revisit"), {
	    type: 'bar',
	    data: {
	      labels: dep_list,
	      datasets: [
	        {
	          label: "Department Wise Trend",
	          backgroundColor: background_color_arr,
	          borderColor: border_color_arr,
	          data: dep_visit_count
	        }
	      ]
	    },
	    options: {
	      	legend: { display: false },
	      	scales: {
	            xAxes: [{
	                    display: true,
	                    scaleLabel: {
	                        display: true,
	                        labelString: 'Departments'
	                    }
	                }],
	            yAxes: [{
	                    display: true,
	                    scaleLabel: {
	                        display: true,
	                        labelString: 'Department Wise Count'
	                    },
	                    ticks: {
	                        beginAtZero: true
	                    }
	                }]
	        },
	      	title: {
	        	display: true,
	        	text: 'Department Wise Trend'
	      	}
	    }
	});

	// month_wise_visit
	var month_list = [];
	var month_visit_count = [];
	var background_color_arr = [];
	var border_color_arr = [];
	<?php if(!empty($month_visit)) : ?>
		<?php foreach ($month_visit as $key => $row) { ?>
			var back_ground_color = getRandomColor();
            var border_color = getRandomBorderColor(back_ground_color);
            background_color_arr.push(back_ground_color);
            border_color_arr.push(border_color);
			month_list.push('<?=$row["year_month"];?>');
			month_visit_count.push('<?=$row["total_visit"];?>');
		<?php } ?>
	<?php endif; ?>
	new Chart(document.getElementById("month_wise_visit"), {
	    type: 'bar',
	    data: {
	      	labels: month_list,
	      	datasets: [
	        	{
	          		label: "Month Wise Visit",
	          		backgroundColor: background_color_arr,
	          		borderColor: border_color_arr,
	          		data: month_visit_count
	        	}
	     	]
	    },
	    options: {
	      	legend: { display: false },
	      	scales: {
	            xAxes: [{
	                    display: true,
	                    scaleLabel: {
	                        display: true,
	                        labelString: 'Month-Year'
	                    }
	                }],
	            yAxes: [{
	                    display: true,
	                    scaleLabel: {
	                        display: true,
	                        labelString: 'Total Visit Count'
	                    },
	                    ticks: {
	                        beginAtZero: true
	                    }
	                }]
	        },
	      	title: {
	        	display: true,
	        	text: 'Month Wise Visit'
	      	}
	    }
	});
</script>