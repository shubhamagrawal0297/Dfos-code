<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
				<thead>
					<tr>
						<th title="Field #2">
							Name
						</th>
						<th title="Field #4">
							Action
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($company_list !=''){
							foreach ($company_list as $key => $value) {
					?>
					<tr>
						<td>
							<?=$value->company_name;?>
						</td>
						<td>
							<div class="form-group m-form__group row">
								<div class="col-lg-9 col-md-9 col-sm-12">
									<input data-switch="true" type="checkbox" class="company_subscribe_status_change"  name="company_status" data-on-text="Active" data-handle-width="70" data-off-text="InActive" rel="<?=$value->company_id;?>" <?=$value->email_subscribe == 1 ? 'checked="checked"' : '';?> data-on-color="brand" >
								</div>
							</div>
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

<!-- datatable export -->
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js "></script>

    <!-- datatable old required js -->
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/TableTools/js/dataTables.tableTools.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/Scroller/js/dataTables.scroller.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/plugins/bootstrap/dataTables.bootstrap.js"></script>

<!--  end  -->

<script type="text/javascript">
    $('#html_table').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "paging": false,
        "scrollX": true,
    });

    $(document).on('click', '.resetFilter', function(){
    	$('#html_table').DataTable().destroy();

    	$("#html_table").DataTable({
	      	order: [],
	        dom: 'lBfrtip',
	        "paging": false,
	        "scrollX": true,
	    });
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>