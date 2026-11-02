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
		<p>Kindly Find Device Offline Below</p>
		<div style='overflow-x:auto;'>
			<table>
				<thead style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'>
					<tr>
						<th>Company Name</th>
						<th>Machine Name</th>
						<th>Device Offline Since</th>
						<th>Device Location</th>
						<th>Machine Id</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					foreach ($locationList as $lkey => $lrow) {
            			$resourceStatus = $this->IOTModel->checkResourceStatus($lrow->location_id);
			            if($resourceStatus){
			                continue;
			            }
			            $last_seen = $this->IOTModel->checkLastSeenData($lrow->location_id);
			            if(!$last_seen){
			                continue;
			            }
            			$active_status = true;
            			$company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$lrow->company_id);
            		?>
            		<tr>
            			<td><?=(!empty($company_data) ? $company_data->company_name : '');?></td>
            			<td><?=(!empty($lrow->location_name) ? $lrow->location_name : '');?></td>
            			<td><?=(!empty($last_seen->created_at) ? $last_seen->created_at : '');?></td>
            			<td><?=(!empty($lrow->asset_current_location) ? $lrow->asset_current_location : '');?></td>
            			<td><?=(!empty($lrow->location_id) ? $lrow->location_id : '');?></td>
            		</tr>
            	<?php } ?>
				</tbody>
			</table>
		</div>
		<p>Thanks !</p>
	</div>
</body>
</html>