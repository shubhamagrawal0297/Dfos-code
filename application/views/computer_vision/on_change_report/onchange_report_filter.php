<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
		<?php
		$tablehr = array();
		//echo '<pre>'; print_r($raw_header);die();
		foreach ($raw_header as $hkey => $hvalue) {
			if($hkey > 1) {
				if(is_array($selTag) && in_array($hvalue->Field, $selTag)) {
					$tag_id = substr($hvalue->Field, 3);
					$ank_tags = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tag_id);
					$tagName = ($ank_tags) ? $ank_tags->tag_type : $hvalue->Field;	

					echo '<th>'. $tagName.'</th>';
					$tablehr[] =array("data"=>$hvalue->Field);
				}
			} else {
				$tagName = $hvalue->Field;	
				echo '<th>'. $tagName.'</th>';
				$tablehr[] =array("data"=>$hvalue->Field);
			}
		}
		$encodehr = json_encode($tablehr);
		?>
		</tr>
	</thead>
	<tbody>
		<?php 
		foreach ($raw_data as $key => $value) {?>
			<tr>
			<?php 
			foreach ($raw_header as $hkey => $hvalue) {
				$column = $hvalue->Field;
				if($hkey > 1) {
					if(is_array($selTag) && in_array($hvalue->Field, $selTag)) {?>
						<th><?= $value->$column;?></th>
						<?php
					}
				} else {
					echo '<th>'.$value->$column.'</th>';
				}
			}?>
			</tr>
			<?php
		} ?>
	</tbody>
</table>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "oLanguage": {
	        "sEmptyTable": "No Data Found"
	    }
    });
</script>