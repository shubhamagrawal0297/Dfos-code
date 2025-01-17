<?php
	$total_scheduled_ar = array(); 
	$total_actual_ar = array();
	foreach($meetings as $key => $mtng):
?>
<tr>
	<td><?=$key+1;?></td>
	<td><?=$mtng->name;?></td>
	<td><?=$mtng->group_name;?></td>
	<td><?=$mtng->group_guide_name;?></td>
	<td><?=$mtng->group_leader_name;?></td>
	<td><?=$mtng->leader_area;?></td>
	<!-- <td><?=$mtng->project_name;?></td> -->
	<td><?=$mtng->project_status;?></td>
	<?php 
		foreach($mtng->weeks_ar as $wkey => $week):
			if($week){
				$total_scheduled_ar[$wkey][] = 1;
			}
			if($week == 'yes'){
				$total_actual_ar[$wkey][] = 1;
			}
	?>
		<td><?=strtoupper($week);?></td>
		<?php if(count($mtng->weeks_ar) == 4 && $wkey == 4):?>
			<th></th>
		<?php endif;?>
	<?php endforeach;?>
	<td><?=$mtng->total_scheduled;?></td>
	<td><?=$mtng->total_actual;?></td>
	<td><?=$mtng->compliance;?></td>
</tr>
<?php endforeach;?>

<?php if($meetings):?>
<tr>
	<td class="borderremove" style="border-bottom: 0;"></td>
	<td class="borderremove" style="border-bottom: 0;"></td>
	<td class="borderremove" style="border-bottom: 0;"></td>
	<td class="borderremove" style="border-bottom: 0;"></td>
	<th class="borderremove" style="border-bottom: 0;">TOTAL</th>
	<th>SCHEDULED</th>
	<td></td>
	<td></td>
	<?php 
		for($w=1;$w<=5;$w++):
	?>
	    <th>
	    	<?php 
	    		$total_scheduled = count($total_scheduled_ar[$w]);
			?>
			<?=$total_scheduled;?>
		</th>
	<?php endfor;?>
	<th></th>
	<th></th>
	<th></th>
</tr>
<tr>
	<td class="borderremove" style="border-top: 0;"></td>
	<td class="borderremove" style="border-bottom: 0;"></td>
	<td class="borderremove" style="border-bottom: 0;"></td>
	<td class="borderremove" style="border-bottom: 0;"></td>
	<td class="borderremove" style="border-top: 0;"></td>
	<th>ACTUAL</th>
	<td></td>
	<td></td>
	<?php
		for($w=1;$w<=5;$w++):
    		$total_actual = count($total_actual_ar[$w]);
	?>
	    <th><?=$total_actual;?></th>
	<?php endfor;?>
	<th></th>
	<th></th>
	<th></th>
</tr>
<?php endif;?>