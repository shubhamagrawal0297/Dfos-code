<?php $this->load->view("layout/header");?>
<style type="text/css">
	.dataTables_length{
		margin-right: 15px;
	}
	.noborder{
		border-top: 0px !important;
		border-bottom: 0px !important;
	}
	.whitebg{
		background: #fff;
	}
	.no-bottom:not(:last-child){
		border-bottom: 0px !important;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Rework Process Total Report 
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<table class="table table-bordered display nowrap" id="sample_1">
              	<thead>
                  <tr>
                  	  <th>REWORK TYPE</th>
                      <th>QTY TOTAL</th>
                  </tr>
              	</thead>
              	<tbody>
              		<?php 
          				foreach($records as $row):
          					$row->rework_qty = floor(($row->rework_qty*100))/100;
              		?>
              			<tr>
              				<td><?=$row->rework_type;?></td>
              				<td><?=number_format((float)$row->rework_qty, 2, '.', '');?></td>
              			</tr>
              		<?php 
              			endforeach;
              		?>
              	</tbody>
          	</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
	$('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        buttons: [
            'excel'
        ],
        pageLength:30
    });
</script>