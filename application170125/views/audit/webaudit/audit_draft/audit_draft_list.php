<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.Pending{
		color: orange;
	}
	.Approved{
		color:green;
	}
	.Rejected{
		color:red;
	}
</style>
<div class="m-content">

	<div class="m-portlet m-portlet--mobile">

		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						My Drafts
					</h3>
				</div>
			</div>
		</div>

		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>Checksheet Name</th>
						<th>Audit Id</th>
						<th>Audited By</th>
						<th>Audit Date</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($myaudit_list) && $myaudit_list !=''){

							foreach ($myaudit_list as $key => $value) {

								if(isset($value->is_section_wise_audit) && $value->is_section_wise_audit == 1){
									$url_redirect = site_url()."admin/audit/section/list?checksheet_id=".$value->checksheet_id."&location_id=".$value->location_id."&department_id=".$value->department_id."&section_id=".$value->section_id."&audit_unique_id=".$value->audit_unique_id;
								}else{
									$url_redirect = site_url()."admin/audit/draft/view/".$value->audit_unique_id;
								}
					?>
					<tr>
						<td><a href="<?=$url_redirect;?>" style="color: #1B7EBC;"><?=$value->checksheet_name;?></a></td>
						<td><a href="<?=$url_redirect;?>" style="color: #1B7EBC;"><?=$value->audit_unique_id;?></a></td>
						<td><?=$value->firstname." ".$value->lastname;?></td>
						<td><?=date("d M, Y",strtotime($value->created_at));?> | <?=date("h:i A",strtotime($value->created_at));?></td>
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