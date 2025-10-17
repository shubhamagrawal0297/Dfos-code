<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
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
		<p>Kindly Find Plan Expiry data Below</p>
		<div style='overflow-x:auto;'>
			<table>
				<thead style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'>
					<tr>
						<th>Company Name</th>
                        <th>Module Name</th>
						<th>Machine Id</th>
						<th>Machine Name</th>
                        <th>Model Name</th>
						<th>Plan Production</th>
						<th>Plan Expiry Datetime</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					foreach ($locationList as $lkey => $lrow) { ?>
            		<tr>
            			<td><?=(!empty($lrow) ? $lrow->company_name : '');?></td>
                        <td><?=(!empty($module_name) ? $module_name : '');?></td>
            			<td><?=(!empty($lrow->location_id) ? $lrow->location_id : '');?></td>
            			<td><?=(!empty($lrow->location_name) ? $lrow->location_name : '');?></td>
            			<td><?=(!empty($lrow->model_name) ? $lrow->model_name : '');?></td>
            			<td><?=(!empty($lrow->total_plan_production) ? $lrow->total_plan_production : 0);?></td>
                        <td><?=(!empty($lrow->plan_end) ? $lrow->plan_end : "");?></td>
            		</tr>
            	<?php } ?>
				</tbody>
			</table>
		</div>
		<p>Thanks !</p>
	</div>
</body>
</html>