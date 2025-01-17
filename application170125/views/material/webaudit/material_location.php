<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>

<div class="m-content">

	<div class="m-portlet m-portlet--mobile">

		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title" >
					
						
							<h3 class="m-portlet__head-text">
						        <?=$dylabels->resource_label;?>
					        </h3>
						</div>
						
			</div>		</div>

		<div class="m-portlet__body">
			<div style="text-align: right;">
				<a class="btn btn-primary" href="<?=site_url();?>admin/material/stockupdate"> Update Bulk Material</a>
			</div>
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th title="Field #2">
							<?=$dylabels->resource_label;?> Name
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
                                            
						if(isset($location_list) && $location_list !=''){
							foreach ($location_list as $key => $value) {
					?>
					<tr>
						<td>
							<a href="<?=site_url();?>admin/dash/material/list?location_id=<?=$value->location_id;?>"><?=$value->location_name;?></a>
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

<script type="text/javascript">
	$(".myChecksheetAudit").addClass("m-menu__item--active");
</script>
