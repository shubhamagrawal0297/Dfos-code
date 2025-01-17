
<table class="m-datatable" id="html_table" width="100%">
	<thead>
		<tr>
			<th title="Field #2">
				Checksheet Name
			</th>
			<th>
				Location Name
			</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if(isset($schedule_list) && $schedule_list !=''){
				foreach ($schedule_list as $key => $value) {
		?>
		<tr>
			<td>
				<?php if($value->schedule_audit_status == 'Completed' || $value->schedule_audit_status == 'Skip') { ?>
				<a class="<?=$value->schedule_audit_status;?>" onclick="return checksheetAuditDisable('<?=$value->schedule_audit_status;?>')"><?=$value->checksheet_name;?></a>
				<?php }else{ ?>
				<a class="<?=$value->schedule_audit_status;?>" href="<?=site_url();?>admin/audit/question/list?schedule_id=<?=$value->schedule_id;?>&checksheet_id=<?=$value->checksheet_id;?>&schedule_date=<?=$date;?>"><?=$value->checksheet_name;?></a>
				<?php } ?>
			</td>
			<td><?=$value->location_name;?></td>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>