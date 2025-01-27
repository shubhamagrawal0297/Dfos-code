<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>
				Sr.No
			</th>
			<th>
				Checksheet Name
			</th>
			<th>
				Audit Date
			</th>
			<th>
				Area Name
			</th>
			<!-- Dynamic Sections -->
			<?php foreach ($form_sections as $key => $value) : ?>
				<th>
					<?=$value->fvf_section_name;?>
				</th>
			<?php endforeach;?>
			<!-- End -->
			<th>
				Total Score
			</th>
		</tr>
	</thead>
	<tbody>
	<?php
		foreach ($audits as $key => $value) {
	?>
		<tr>
			<td><?=$key+1;?></td>
			<td><?=$form_name;?></td>
			<td><?=date("d/m/Y H:i A",strtotime($value->created_at));?></td>
			<td><?=$value->area_name;?></td>
			
			<!-- Dynamic Sections -->
			<?php 
				$total_score = 0;
				foreach ($form_sections as $keyS => $value_s) :
					$array_sc = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"fvf_section_id"=>$value_s->fvf_section_id);
					$section_score = $this->FormViaFormReportModel->fvfAuditOverallScore($array_sc); 
					$total_score += $section_score;
			?>
				<td>
					<?=$section_score;?>
				</td>
			<?php endforeach;?>
			<!-- End -->

			<td><?=$total_score;?></td>
		</tr>
	<?php
		}
	?>
	</tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>