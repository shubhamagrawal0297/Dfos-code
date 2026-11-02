<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Planned Expire Alert</title>
	<style>
		table {
			font-family: arial, sans-serif;
			border-collapse: collapse;
			width: 100%;
		}
		td, th {
			border: 1px solid #dddddd;
			text-align: left;
			padding: 10px;
		}
		tr:nth-child(even) {
			background-color: #dddddd;
		}
	</style>
</head>
<body>
	<div>
		<p>Dear Sir/Ma'am,</p>
		<p>Please find the Plan below, which is expiring soon.</p>
		<p>If you want to extend time for more production on the same plan then you can extend though DFOS web or mobile application, Else It will be stopped automatically.</p>
		<div style='overflow-x:auto;'>
			<table>
				<thead style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'>
					<tr>
						<th>SR.NO</th>
						<th>Machine Name</th>
						<th>Planned Date</th>
						<th>Planned Start Datetime</th>
						<th>Planned End Datetime</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$i = 0;
			        foreach ($location_list as $lkey => $lrow) {
			            $arg_array = array("location_id"=>$lrow->location_id,"fromdate"=>$fromdate,"todate"=>$todate);
			            $plant_list = $this->ThingsConnectModel->expirPlant($arg_array);
			            if(!$plant_list){
			                continue;
			            }
			            foreach ($plant_list as $pkey => $prow) {
			                $message .= "<tr>";
			                $message .= "<td>".$i."</td>";	
			                $message .= "<td>".$lrow->location_name."</td>";
			                $message .= "<td>".$prow->plan_date."</td>";
			                $message .= "<td>".$prow->plan_start."</td>";
			                $message .= "<td>".$prow->plan_end."</td>";
			                $message .= "</tr>";
			                $i++;
			                $notification_alert .= $lrow->location_name.",";
						?>
						<tr>
							<td><?=$i;?></td>
	            			<td><?=(!empty($lrow->location_name) ? $lrow->location_name : '');?></td>
	            			<td><?=$prow->plan_date ?? '';?></td>
	            			<td><?=$prow->plan_start ?? '';?></td>
	            			<td><?=$prow->plan_end ?? '';?></td>
	            		</tr>
						<?php 
			            }
			        }
            		?>
				</tbody>
			</table>
		</div>
		<p>Thanks !</p>
	</div>
</body>
</html>