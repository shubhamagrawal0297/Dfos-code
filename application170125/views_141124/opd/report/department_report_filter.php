<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
<thead>
	<tr>
		<th>#No</th>
		<th>Date Of Visit</th>
		<th>Full Name</th>
		<th>Employee Id</th>
		<th>Symptoms</th>
		<th>Medicines Furnished</th>
		<th>Remark Input</th>
		<th>Department</th>
		<th>Height</th>
		<th>Weight</th>
		<th>Blood Pressure</th>
	</tr>
</thead>
<tbody>
	<?php if(!empty($report_list)) {
		foreach ($report_list as $key => $row) {
			$tagList = "";
			$md_list = "";
			if(!empty($row->tag_ids)){
				$tglist = explode(",",$row->tag_ids);
				$i = 1;
				$ij = count($tglist);
				foreach ($tglist as $tkey => $trow) {
					$opd_tags = $this->Sitefunction->getIdWiseData("opd_tags","tag_id",$trow);

					if($i < $ij){
						$tagList .= $opd_tags->tag_name.",";
					}else{
						$tagList .= $opd_tags->tag_name;
					}
					$i++;
				}
			}
			if(!empty($row->medicine_ids)){
				$mdList = explode(",",$row->medicine_ids);
				$j = 1;
				$tcount = count($mdList);
				foreach ($mdList as $mkey => $mrow) {
					$opd_md = $this->Sitefunction->getIdWiseData("opd_medicines","medicine_id",$mrow);
					if($j < $tcount){
						$md_list .= $opd_md->medicine_name.",";
					}else{
						$md_list .= $opd_md->medicine_name;
					}
					$j++;
				}
			} 
			$departments = $this->Sitefunction->getIdWiseData("departments","department_id",$row->department_id);
			$department_name = !empty($departments) && $departments->department_name ? $departments->department_name : ''; 
			?>
			<tr>
				<td><?=$key+1;?></td>
				<td><?=$row->created_at;?></td>
				<td><?=$row->firstname;?> <?=$row->lastname;?></td>
				<td><?=$row->employee_id_no;?></td>
				<td><?=$tagList;?></td>
				<td><?=$md_list;?></td>
				<td><?=$row->remark;?></td>
				<td><?=$department_name;?></td>
				<td><?=$row->height;?></td>
				<td><?=$row->weight;?></td>
				<td><?=$row->blood_pressure;?></td>
			</tr>
		<?php 
		}
	}?>
</tbody>
</table>
<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
</script>