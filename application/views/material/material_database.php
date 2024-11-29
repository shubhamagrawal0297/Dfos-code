<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.green_color{
		background-color: green;
		color: white;
	}
	.red_color{
		background-color: red;
		color: white;
	}
</style>

<div class="m-content">

	<div class="m-portlet m-portlet--mobile">

		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Material Database
					</h3>
				</div>
			</div>
		</div>

		<div class="m-portlet__body">
			<!--begin: Search Form -->
			<?php $this->load->view("layout/flash_messages"); ?>
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">

				<thead>
					<tr>
						<th>
							#
						</th>
						<th>
							Material
						</th>
						<th>
							Available
						</th>
						<th>
							Unit
						</th>
						<th>
							Material Type
						</th>
						<th>
							Plant
						</th>
						<th>
							<?=$dylabels->resource_label;?>
						</th>
						<th>
							Minimum Qty
						</th>
						<th>
							Maximum Qty
						</th>
						<th>
							Updted On
						</th>
						<th>
							Range
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($mm_database_list) && $mm_database_list !=''){
							foreach ($mm_database_list as $key => $value) {
								$available_stock_data = $this->MaterialModel->getAvailableStockMaterialWise($value->material_id);

								if($available_stock_data->available_stock > $value->minimum_quantity && $available_stock_data->available_stock < $value->maximum_quantity){
									$range_status = "In Range";
									$range_color = "green_color";
								}else{
									$range_status = "Out Range";
									$range_color = "red_color";
								}
					?>
					<tr>
						<td>
							<?=$key+1;?>
						</td>
						<td>
							<?=$value->material_name;?>
						</td>
						<td class="<?=$range_color;?>">
							<?=$available_stock_data->available_stock;?>
						</td>
						<td>
							<?=$value->unit;?>
						</td>
						<td>
							<?=$value->material_type;?>
						</td>
						<td>
							<?=$value->plant_name;?>
						</td>
						<td>
							<?=$value->location_name;?>
						</td>
						<td>
							<?=$value->minimum_quantity;?>
						</td>
						<td>
							<?=$value->maximum_quantity;?>
						</td>
						<td>
							<?=$available_stock_data->material_updated_date;?>
						</td>
						<td class="<?=$range_color;?>">
							<strong class="<?=$range_color;?>"><?=$range_status;?></strong>
						</td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	dom: 'Bfrtip',
	        order: [],
	        buttons: [
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
	        ],
	        aoColumnDefs: [
	            {
	                bSortable: false,
	                aTargets: [ -1 ]
	            }
	        ]
	    });
    });
</script>