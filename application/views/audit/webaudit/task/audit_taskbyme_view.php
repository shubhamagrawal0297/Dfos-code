<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.Pending{
		color:orange;
	}
	.Submitted{
		color:blue;
	}
	.Completed{
		color:green;
	}
</style>
<div class="m-content">

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Assign Task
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
						<th title="Field #2">
							Question
						</th>
						<th>
							Task Responsibility
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($taskbyme_view) && $taskbyme_view !=''){
							foreach ($taskbyme_view as $key => $value) {
								$td_color_class = $value->task_status;
					?>
					<tr>
						<td>
							<a href="<?=site_url();?>admin/audit/taskbyme/assign_view/<?=$value->audit_id;?>" class="<?=$td_color_class;?>"><?=$value->question_name;?></a>
						</td>
						<td>
							<?=$value->task_responsibility_id;?>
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