<style type="text/css">
	.borderremove {
		border-left: 0 !important;
		border-right: 0  !important;
	}
</style>
<?php
	$months = array();
	if(!empty($month)){
		$months[] = date('M', mktime(0,0,0,$month, 1, date('Y'))); 
	}else{
		for ($m=1; $m<=12; $m++) {
			$months[] = date('M', mktime(0,0,0,$m, 1, date('Y')));
		}
	}

	function getWeekDates($start_date,$end_date){
		$date = date_create($start_date);
		$end = date_create($end_date);
		$dates = [];
		while($date < $end){
			$key = $date->format('M-d');
			$start_weekdate = $date->format('Y-m-d');
			$end_weekdate = $date->modify('next Sunday')->format('Y-m-d');
			
			if(	date("m",strtotime($start_weekdate)) != date("m",strtotime($end_weekdate)) ) {
				$last_date_month=date("Y-m-t", strtotime($start_weekdate));
				$end_weekdate = $last_date_month;
			}

			$dates[$key] = [
				'start' => $start_weekdate,
				'end'   => $end_weekdate
			];
			$date->modify('next Monday'); 
		}
		return $dates;
	}

?>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th class="borderremove" style="border-bottom: 0;"></th>
			<th class="borderremove" style="border-bottom: 0;"></th>
			<?php 
				foreach ($months as $key => $value):
					$monthyear =  $value." ".$year;
					$start_date = date('Y-m-d',strtotime('first day of '.$monthyear));
					$end_date = date('Y-m-d',strtotime('last day of '.$monthyear));
					$weekdates = getWeekDates($start_date,$end_date);
					$week = 1;
					foreach ($weekdates as $keyA => $dates):
			?>
					<?php if($key== 0 && $week == 1):?>
						<th style="border-right: 0;">Month</th>
					<?php else:?>
						<th class="borderremove"></th>
					<?php endif;?>
			<?php 
					$week++;
					endforeach;
				endforeach;
			?>
		</tr>
		
	</thead>
	<tbody>
		
		<tr style="background: #111C31;color: white;">
			<th class="borderremove" style="border-top: 0;"></th>
			<th class="borderremove" style="border-top: 0;"></th>
			<?php 
				foreach ($months as $keyM => $value_month):
					$monthyear =  $value_month."-".$year;
					$start_date = date('Y-m-d',strtotime('first day of '.$monthyear));
					$end_date = date('Y-m-d',strtotime('last day of '.$monthyear));
					$weekdates = getWeekDates($start_date,$end_date);
					$week = 1;
					foreach ($weekdates as $keyA => $dates):
			?>
				<?php if($week == 1):?>
					<th style="border-right: 0;"><?=$monthyear;?></th>
				<?php else:?>
					<th class="borderremove"></th>
				<?php endif;?>		
			<?php 
					$week++;
					endforeach;
				endforeach;
			?>
		</tr>
		<tr style="background: #111C31;color: white;">
			<th>
				Sr.No
			</th>
			<th>
				M/C Name
			</th>
			<?php 
				$week_count = 0;
				foreach ($months as $keyM => $value_month):
					$monthyear =  $value_month."-".$year;
					$start_date = date('Y-m-d',strtotime('first day of '.$monthyear));
					$end_date = date('Y-m-d',strtotime('last day of '.$monthyear));
					$weekdates = getWeekDates($start_date,$end_date);
					$week = 1;
					foreach ($weekdates as $keyA => $dates):
						$week_count++;
			?>
						<th style="width: 5px;">W<?=$week_count;?></th>
						<!-- <?=$week;?> -->
			<?php 
					$week++;
					endforeach;
				endforeach;
			?>
		</tr>

	<?php
		$weekLastReport = array();
		foreach ($schedulelist as $key => $value) {
	?>
		<tr>
			<td><?=$key+1;?></td>
			<td><?=$value->fvf_main_form_name;?></td>
			<?php
				foreach ($months as $keyM => $value_month):
					$date =  $value_month."-".$year;
					$start_date = date('Y-m-d',strtotime('first day of '.$date));
					$end_date = date('Y-m-d',strtotime('last day of '.$date));
					$weekdates = getWeekDates($start_date,$end_date);
					$week = 1;
					foreach ($weekdates as $keyD => $dates):

						$scheduledata = "";//@kiran@20-5-2023 
						
						if(date("Y-m",strtotime($dates['start'])) >= date("Y-m",strtotime($value->fvf_schedule_startdate))) {
							$array_sd = array("start_date"=>$dates['start'],"end_date"=>$dates['end'],"schedule_data"=>$value);
							$scheduledata = $this->FormViaFormReportModel->checkAnyActiveSchedule($array_sd);
						}

						$weekLastReport[$value_month][$keyD][] = $scheduledata && $scheduledata->isaudited ? "Total Done" : ($scheduledata ? "Total Not Done" : "");
			?>
					<?php if($scheduledata && $scheduledata->isaudited):?>
						<td style="background: green;color: white;"><strong>Done</strong></td>
					<?php elseif($scheduledata):?>
						<td style="background: red;color: white;"><span>Not Done</span></td>
					<?php else:?>
						<td></td>
					<?php endif;?>
			<?php 
					$week++;
					endforeach;
				endforeach;
			?>
		</tr>
	<?php
		}
	?>
	<tr>
		<td></td>
		<td><strong>Total : </strong></td>
		<?php foreach($weekLastReport as $keyM => $vmonth):?>
			<?php
				foreach ($vmonth as $key => $value_week): 
					$count_value = array_count_values($value_week);
			?>
				<td width="50">
					<?php foreach ($count_value as $keyCn => $count) : ?>
						<?php if($keyCn):?>
							<strong style="color: <?=$keyCn == 'Total Done' ? 'green' : 'red';?>"><?=$keyCn;?></strong> : <?=$count;?><br><br>
						<?php endif;?>
					<?php endforeach; ?>
				</td>

			<?php endforeach;?>
		<?php endforeach;?>
	</tr>
	</tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "ordering": false,
        "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>