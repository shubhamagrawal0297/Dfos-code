<table id="sample_2" class=" table-bordered display nowrap" style="width:100%;">
	<thead>
		<tr>
			<th title="Field #4">
				Action
			</th>
			<th title="Field #2">
				Gateway Name
			</th>
			
			<th title="Field #2">
				Gateway Unique ID
			</th>

			<th title="Field #2">
				Gateway IP
			</th>
			
			<th title="Field #2">
				Gateway Port
			</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if($gateway_list !=''){
				$i=1;
				foreach ($gateway_list as $key => $value) {
				   
		?>
		<tr>
			
			<td>
				<a href="<?=site_url();?>admin/gatewayEdit/edit/<?=$value->gateway_id;?>"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
				<a href="<?=site_url();?>admin/gateway/list/<?=$value->gateway_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
			</td>
			<td><?=$value->gateway_name;?></td>
			<td><?=$value->gateway_unique_id;?></td>
			<td><?=$value->gateway_ip;?></td>
			<td><?=$value->gateway_port;?></td>
			
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>
<?php $this->load->view("layout/DatatableJsCss");?>

<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script type="text/javascript">
    $('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            },
            {
                bSortable: false,
                aTargets: [ -2 ]
            },
            {
                bSortable: false,
                aTargets: [ -3 ]
            }
        ]
    });
</script>