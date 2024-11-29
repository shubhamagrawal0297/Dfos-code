<?php
	$dylabels = $this->Sitefunction->getDynamicLables();
?>
<div id="filter_div">
	<div class="form-group">
        <span class="btn btn-blueButton resetFilter">Reset</span>
    </div>
	<table class="table table-striped table-bordered table-hover" id="sample_1" width="100%">
		<thead>
			<tr>
				<th title="Field #2">
					<?=$dylabels->resource_label;?>
				</th>
			</tr>
		</thead>
		<tbody>
			<?php
				if($location_list !=''){

					foreach ($location_list as $key => $value) {
			?>
			<tr>
				<td>
					<a href="<?=site_url();?>admin/audit/detail/<?=$value->location_id;?>"><?=$value->location_name;?></a>
				</td>
			<?php
					}
				}
			?>
		</tbody>
	</table>
</div>

<script type="text/javascript">
    $('#sample_1').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
	        {
	            extend: 'excel',
	            text: 'Export to excel',
	            key: {
	                key: 'p',
	                altkey: true
	            }
	        }
	    ]
    });

    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	order: [],
	        dom: 'lBfrtip',
	        "scrollX": true,
	        buttons: [
		        {
		            extend: 'excel',
		            text: 'Export to excel',
		            key: {
		                key: 'p',
		                altkey: true
		            }
		        }
		    ]
	    });
    });
</script>